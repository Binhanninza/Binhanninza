<?php
require_once '../config/database.php';
require_once 'header.php';

// XỬ LÝ DUYỆT / HỦY
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action']; // 'approve' hoặc 'reject'

    // Lấy thông tin đơn
    $order = $conn->query("SELECT * FROM withdraws WHERE id = $id AND status = 0")->fetch_assoc();

    if ($order) {
        if ($action == 'approve') {
            // Duyệt đơn: Chỉ cần đổi status = 1 (Thành công)
            // (Lưu ý: Đại ca phải tự chuyển khoản thủ công bên ngoài nhé, code này chỉ cập nhật trạng thái thôi)
            $conn->query("UPDATE withdraws SET status = 1 WHERE id = $id");
            echo "<script>alert('Đã duyệt đơn rút tiền!'); window.location.href='withdraws.php';</script>";
        } 
        elseif ($action == 'reject') {
            // Hủy đơn: Đổi status = 2 VÀ HOÀN TIỀN LẠI CHO USER
            $conn->query("UPDATE withdraws SET status = 2 WHERE id = $id");
            $conn->query("UPDATE users SET money = money + {$order['amount']} WHERE id = {$order['user_id']}");
            echo "<script>alert('Đã hủy đơn và hoàn tiền lại cho user!'); window.location.href='withdraws.php';</script>";
        }
    }
}
?>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">Quản lý Rút tiền</h4>

        <div class="card">
            <h5 class="card-header">Yêu cầu rút tiền chờ xử lý</h5>
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#ID</th>
                            <th>User ID</th>
                            <th>Số tiền</th>
                            <th>Thông tin nhận</th>
                            <th>Trạng thái</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Lấy tất cả đơn, đơn chờ (status=0) xếp lên đầu
                        $res = $conn->query("SELECT * FROM withdraws ORDER BY status ASC, id DESC");
                        
                        if ($res->num_rows > 0) {
                            while ($row = $res->fetch_assoc()) {
                                $stt_badge = '';
                                $actions = '';

                                if ($row['status'] == 0) {
                                    $stt_badge = '<span class="badge bg-warning">Chờ duyệt</span>';
                                    $actions = '
                                        <a href="?action=approve&id='.$row['id'].'" class="btn btn-sm btn-success" onclick="return confirm(\'Xác nhận đã chuyển tiền?\')"><i class="bx bx-check"></i> Duyệt</a>
                                        <a href="?action=reject&id='.$row['id'].'" class="btn btn-sm btn-danger" onclick="return confirm(\'Hủy đơn và hoàn tiền?\')"><i class="bx bx-x"></i> Hủy</a>
                                    ';
                                } elseif ($row['status'] == 1) {
                                    $stt_badge = '<span class="badge bg-success">Thành công</span>';
                                    $actions = '<span class="text-muted"><i class="bx bx-check-double"></i> Hoàn tất</span>';
                                } else {
                                    $stt_badge = '<span class="badge bg-secondary">Đã hủy</span>';
                                    $actions = '<span class="text-muted">Đã hủy</span>';
                                }

                                echo "<tr>
                                    <td>#{$row['id']}</td>
                                    <td>User ID: {$row['user_id']}</td>
                                    <td class='text-danger fw-bold'>".number_format($row['amount'])." đ</td>
                                    <td>
                                        <div><strong>{$row['method']}</strong></div>
                                        <div>{$row['account_number']}</div>
                                        <small>{$row['account_name']}</small>
                                    </td>
                                    <td>$stt_badge</td>
                                    <td>$actions</td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center'>Không có dữ liệu</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
