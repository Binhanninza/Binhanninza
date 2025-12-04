<?php
require_once '../config/database.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) { echo json_encode(['status'=>false, 'msg'=>'Login plz!']); exit; }

// 1. CHECK COOLDOWN
if (isset($_SESSION['cancel_cooldown']) && time() < $_SESSION['cancel_cooldown']) {
    echo json_encode(['status' => false, 'msg' => "Từ từ thôi!"]); exit;
}

$user_id = $_SESSION['user_id'];
$mid = isset($_POST['mission_id']) ? (int)$_POST['mission_id'] : 0;
$reason = isset($_POST['reason']) ? $_POST['reason'] : '';
$note = isset($_POST['note']) ? $_POST['note'] : '';

// 2. LƯU BÁO CÁO
$stmt = $conn->prepare("INSERT INTO reports (user_id, mission_id, reason, note) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiss", $user_id, $mid, $reason, $note);

if ($stmt->execute()) {
    // 3. XÓA KEY + TRỪ 3 UY TÍN
    $conn->query("DELETE FROM mission_keys WHERE user_id = $user_id AND mission_id = $mid");
    
    // Trừ uy tín (Không cho âm)
    $conn->query("UPDATE users SET reputation = GREATEST(0, reputation - 3) WHERE id = $user_id");
    
    // Set phạt 30s
    $_SESSION['cancel_cooldown'] = time() + 30;

    echo json_encode(['status' => true, 'msg' => 'Đã hủy và trừ 3 UT']);
} else {
    echo json_encode(['status' => false, 'msg' => 'Lỗi SQL']);
}
?>
