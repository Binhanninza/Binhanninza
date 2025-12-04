<?php
require_once '../config/database.php';
require_once 'header.php';

if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM reports WHERE id = " . (int)$_GET['delete']);
    header("Location: reports.php"); exit;
}
?>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">Báo cáo lỗi từ thành viên</h4>

        <div class="card">
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead><tr><th>ID</th><th>User</th><th>Nhiệm vụ</th><th>Lý do</th><th>Ghi chú</th><th>Xử lý</th></tr></thead>
                    <tbody>
                        <?php
                        $sql = "SELECT r.*, u.username, m.name as mission_name 
                                FROM reports r 
                                JOIN users u ON r.user_id = u.id 
                                JOIN missions m ON r.mission_id = m.id 
                                ORDER BY r.id DESC";
                        $res = $conn->query($sql);
                        
                        if ($res && $res->num_rows > 0) {
                            while ($row = $res->fetch_assoc()) {
                                echo "<tr>
                                    <td>#{$row['id']}</td>
                                    <td>{$row['username']}</td>
                                    <td>{$row['mission_name']}</td>
                                    <td><span class='badge bg-label-danger'>{$row['reason']}</span></td>
                                    <td>{$row['note']}</td>
                                    <td><a href='?delete={$row['id']}' class='btn btn-sm btn-outline-secondary'><i class='bx bx-check'></i> Đã xem</a></td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center py-4'>Sạch bóng quân thù! Không có báo cáo nào.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
