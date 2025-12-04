<?php
require_once '../config/database.php';
header('Content-Type: application/json');

// 1. CHECK ĐĂNG NHẬP
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => false, 'msg' => 'Vui lòng đăng nhập!']);
    exit;
}

// 2. CHECK COOLDOWN (CHỐNG SPAM HỦY) - LOGIC QUAN TRỌNG
if (isset($_SESSION['cancel_cooldown']) && time() < $_SESSION['cancel_cooldown']) {
    $wait = $_SESSION['cancel_cooldown'] - time();
    echo json_encode(['status' => false, 'msg' => "Bạn vừa hủy nhiệm vụ. Vui lòng chờ $wait giây để nhận nhiệm vụ mới!"]);
    exit;
}

$user_id = $_SESSION['user_id'];
$mission_id = isset($_POST['mission_id']) ? (int)$_POST['mission_id'] : 0;

if ($mission_id == 0) {
    echo json_encode(['status' => false, 'msg' => 'Dữ liệu không hợp lệ!']);
    exit;
}

// 3. KIỂM TRA XEM ĐÃ CÓ LINK CŨ CHƯA (Tính năng lưu link)
$stmt = $conn->prepare("SELECT short_link FROM mission_keys WHERE user_id = ? AND mission_id = ?");
$stmt->bind_param("ii", $user_id, $mission_id);
$stmt->execute();
$res_exist = $stmt->get_result();

if ($res_exist->num_rows > 0) {
    $row = $res_exist->fetch_assoc();
    // Nếu link cũ ngon lành thì trả về luôn, đỡ tốn API
    if (!empty($row['short_link'])) {
        echo json_encode(['status' => true, 'url' => $row['short_link'], 'msg' => 'Đã lấy lại link cũ']);
        exit;
    }
    // Nếu có record nhưng lỗi link (trống) thì xóa đi làm lại
    $conn->query("DELETE FROM mission_keys WHERE user_id = $user_id AND mission_id = $mission_id");
}

// 4. LẤY THÔNG TIN NHIỆM VỤ
$sql = "SELECT * FROM missions WHERE id = $mission_id AND status = 1";
$res = $conn->query($sql);

if ($res->num_rows == 0) {
    echo json_encode(['status' => false, 'msg' => 'Nhiệm vụ không tồn tại hoặc đã bị khóa!']);
    exit;
}

$mission = $res->fetch_assoc();
$api_url_template = $mission['link_original']; // Link API mẫu
$api_token = $mission['link_short'];           // Token API
$limit = $mission['daily_limit'];

// 5. CHECK GIỚI HẠN NGÀY
$today = date('Y-m-d');
$check_limit = $conn->query("SELECT COUNT(*) as c FROM history WHERE user_id = $user_id AND mission_id = $mission_id AND DATE(created_at) = '$today'")->fetch_assoc()['c'];

if ($check_limit >= $limit) {
    echo json_encode(['status' => false, 'msg' => 'Bạn đã hết lượt làm nhiệm vụ này trong hôm nay!']);
    exit;
}

// 6. TẠO MÃ RANDOM & LINK ĐÍCH
$random_key = substr(md5(uniqid(rand(), true)), 0, 8); // VD: a1b2c3d4
$target_url = "https://vietrust.site/getkey.php?key=" . $random_key;

// 7. GỌI API RÚT GỌN LINK
// Thay thế {token} và {link} trong URL mẫu bằng dữ liệu thật
$requestUrl = str_replace('{token}', $api_token, $api_url_template);
$requestUrl = str_replace('{link}', urlencode($target_url), $requestUrl);

// Curl gọi API
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $requestUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 15); // Timeout 15s
$response = curl_exec($ch);
$curl_error = curl_error($ch);
curl_close($ch);

if ($response === false) {
    echo json_encode(['status' => false, 'msg' => 'Lỗi kết nối đến web rút gọn: ' . $curl_error]);
    exit;
}

// Xử lý JSON trả về
$json = json_decode($response, true);
$shortenedUrl = false;

// Support nhiều kiểu trả về của các web rút gọn khác nhau
if (isset($json['shortenedUrl'])) $shortenedUrl = $json['shortenedUrl'];
elseif (isset($json['url'])) $shortenedUrl = $json['url'];
elseif (isset($json['short_url'])) $shortenedUrl = $json['short_url'];
elseif (filter_var($response, FILTER_VALIDATE_URL)) $shortenedUrl = trim($response); // Trả về text thuần

if ($shortenedUrl) {
    // 8. LƯU VÀO DATABASE (Gắn Key + Link với User)
    $stmt = $conn->prepare("INSERT INTO mission_keys (user_id, mission_id, key_code, short_link) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $user_id, $mission_id, $random_key, $shortenedUrl);

    if ($stmt->execute()) {
        echo json_encode(['status' => true, 'url' => $shortenedUrl]);
    } else {
        echo json_encode(['status' => false, 'msg' => 'Lỗi hệ thống không lưu được mã!']);
    }
} else {
    // Debug: Gửi lại tin nhắn lỗi từ API để Admin biết đường sửa
    $api_msg = isset($json['message']) ? $json['message'] : 'API không trả về link';
    echo json_encode(['status' => false, 'msg' => 'Lỗi API Rút gọn: ' . $api_msg]);
}
?>
