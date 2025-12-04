<?php
require_once '../config/database.php';
require_once 'header.php';

// --- KHỞI TẠO BIẾN CHO FORM (Tránh lỗi Undefined) ---
$edit_mode = false;
$id_val = '';
$name_val = '';
// Link mẫu mặc định nếu thêm mới
$api_url_val = 'https://link1s.com/api?api={token}&url={link}'; 
$api_token_val = '';
$reward_val = '500';
$limit_val = '1';

// 1. XỬ LÝ: LẤY DỮ LIỆU ĐỂ SỬA (Khi bấm nút Sửa)
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $res = $conn->query("SELECT * FROM missions WHERE id = $edit_id");
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $edit_mode = true;
        $id_val = $row['id'];
        $name_val = $row['name'];
        $api_url_val = $row['link_original']; // Cột này chứa API URL
        $api_token_val = $row['link_short'];  // Cột này chứa Token
        $reward_val = $row['reward'];
        $limit_val = $row['daily_limit'];
    }
}

// 2. XỬ LÝ: LƯU DỮ LIỆU (THÊM MỚI HOẶC CẬP NHẬT)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_mission'])) {
    $name = trim($_POST['name']);
    $api_url = trim($_POST['api_url']);
    $api_token = trim($_POST['api_token']);
    $reward = (int)$_POST['reward'];
    $limit = (int)$_POST['daily_limit'];
    
    // Check xem là Cập nhật hay Thêm mới
    $is_update = isset($_POST['mission_id']) && !empty($_POST['mission_id']);

    if (empty($name) || empty($api_url) || empty($api_token)) {
        echo "<script>alert('Vui lòng nhập đầy đủ thông tin!');</script>";
    } else {
        if ($is_update) {
            // --- LOGIC CẬP NHẬT ---
            $id = (int)$_POST['mission_id'];
            $stmt = $conn->prepare("UPDATE missions SET name=?, link_original=?, link_short=?, reward=?, daily_limit=? WHERE id=?");
            $stmt->bind_param("sssiii", $name, $api_url, $api_token, $reward, $limit, $id);
            $msg = "Đã cập nhật nhiệm vụ #$id thành công!";
        } else {
            // --- LOGIC THÊM MỚI ---
            // Tạo dummy code vì logic mới không dùng code tĩnh nữa, nhưng DB vẫn cần
            $dummy_code = rand(100000, 999999); 
            $stmt = $conn->prepare("INSERT INTO missions (name, link_original, link_short, reward, daily_limit, code, status) VALUES (?, ?, ?, ?, ?, ?, 1)");
            $stmt->bind_param("sssiii", $name, $api_url, $api_token, $reward, $limit, $dummy_code);
            $msg = "Thêm nhiệm vụ mới thành công!";
        }
        
        if ($stmt->execute()) {
            // Chuyển hướng để tránh lỗi F5 bị lặp lại form (PRG Pattern)
            echo "<script>alert('$msg'); window.location.href='missions.php';</script>";
            exit;
        } else {
            echo "<script>alert('Lỗi Database: " . $conn->error . "');</script>";
        }
        $stmt->close();
    }
}

// 3. XỬ LÝ: XÓA NHIỆM VỤ
if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    $conn->query("DELETE FROM missions WHERE id = $del_id");
    header("Location: missions.php"); // Load lại trang ngay
    exit;
}
?>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Quản lý /</span> Nhiệm vụ API</h4>

        <div class="row">
            <div class="col-md-4">
                <div class="card mb-4">
                    <h5 class="card-header text-primary">
                        <?php echo $edit_mode ? '<i class="bx bx-edit"></i> Sửa nhiệm vụ #' . $id_val : '<i class="bx bx-plus-circle"></i> Thêm mới'; ?>
                    </h5>
                    <div class="card-body">
                        <form method="POST" action="">
                            <?php if ($edit_mode): ?>
                                <input type="hidden" name="mission_id" value="<?php echo $id_val; ?>">
                            <?php endif; ?>

                            <div class="mb-3">
                                <label class="form-label">Tên nhiệm vụ</label>
                                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($name_val); ?>" placeholder="VD: Vượt link 1s" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Link API (Mẫu)</label>
                                <input type="text" name="api_url" class="form-control" value="<?php echo htmlspecialchars($api_url_val); ?>" required>
                                <div class="form-text" style="font-size: 11px;">Giữ nguyên <code>{token}</code> và <code>{link}</code> trong URL.</div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold text-danger">API Token (Bảo mật)</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="bx bx-key"></i></span>
                                    <input type="password" name="api_token" class="form-control" value="<?php echo htmlspecialchars($api_token_val); ?>" placeholder="Nhập Token web rút gọn..." required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="form-label">Thưởng (VNĐ)</label>
                                    <input type="number" name="reward" class="form-control" value="<?php echo $reward_val; ?>" required>
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label">Limit/Ngày</label>
                                    <input type="number" name="daily_limit" class="form-control" value="<?php echo $limit_val; ?>" required>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" name="save_mission" class="btn btn-primary fw-bold">
                                    <?php echo $edit_mode ? 'LƯU THAY ĐỔI' : 'TẠO NHIỆM VỤ'; ?>
                                </button>
                                
                                <?php if ($edit_mode): ?>
                                    <a href="missions.php" class="btn btn-outline-secondary">Hủy bỏ / Thêm mới</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card">
                    <h5 class="card-header">Danh sách nhiệm vụ hiện có</h5>
                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover">
                            <thead>
                                <tr class="bg-light">
                                    <th>ID</th>
                                    <th>Tên nhiệm vụ</th>
                                    <th>Thưởng</th>
                                    <th>Limit</th>
                                    <th>Token (Ẩn)</th>
                                    <th>Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $res = $conn->query("SELECT * FROM missions ORDER BY id DESC");
                                if ($res && $res->num_rows > 0) {
                                    while ($row = $res->fetch_assoc()) {
                                        // Ẩn Token: Chỉ hiện 4 ký tự đầu + ***
                                        $hidden_token = substr($row['link_short'], 0, 4) . '•••••••••';
                                        
                                        echo "<tr>
                                            <td>{$row['id']}</td>
                                            <td><strong>{$row['name']}</strong></td>
                                            <td><span class='badge bg-label-success'>+" . number_format($row['reward']) . "</span></td>
                                            <td><span class='badge bg-label-info'>{$row['daily_limit']}</span></td>
                                            <td><code class='text-muted'>{$hidden_token}</code></td>
                                            <td>
                                                <div class='dropdown'>
                                                    <button type='button' class='btn p-0 dropdown-toggle hide-arrow' data-bs-toggle='dropdown'><i class='bx bx-dots-vertical-rounded'></i></button>
                                                    <div class='dropdown-menu'>
                                                        <a class='dropdown-item' href='?edit={$row['id']}'><i class='bx bx-edit-alt me-1'></i> Sửa</a>
                                                        <a class='dropdown-item text-danger' href='?delete={$row['id']}' onclick='return confirm(\"Bạn có chắc chắn muốn xóa nhiệm vụ này không?\")'><i class='bx bx-trash me-1'></i> Xóa</a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='6' class='text-center py-4 text-muted'>Chưa có nhiệm vụ nào. Hãy thêm mới!</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
