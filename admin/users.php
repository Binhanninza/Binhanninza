<?php
require_once '../config/database.php';
require_once 'header.php';

// XỬ LÝ CHỈNH SỬA USER
if (isset($_POST['save_user'])) {
    $uid = (int)$_POST['user_id'];
    $money = (int)$_POST['money'];
    $reputation = (int)$_POST['reputation'];
    $lv = (int)$_POST['lv']; // 1: Member, 9: Admin, 0: Ban

    $conn->query("UPDATE users SET money=$money, reputation=$reputation, lv=$lv WHERE id=$uid");
    echo "<script>alert('Đã cập nhật thành viên #$uid'); window.location.href='users.php';</script>";
}

// XỬ LÝ XÓA USER (Cẩn thận nha đại ca)
if (isset($_GET['delete'])) {
    $uid = (int)$_GET['delete'];
    $conn->query("DELETE FROM users WHERE id=$uid");
    // Xóa sạch dữ liệu liên quan cho sạch DB
    $conn->query("DELETE FROM history WHERE user_id=$uid");
    $conn->query("DELETE FROM withdraws WHERE user_id=$uid");
    header("Location: users.php"); exit;
}
?>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">Quản lý Thành viên</h4>

        <div class="card">
            <h5 class="card-header">Danh sách User</h5>
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Số dư</th>
                            <th>Uy Tín</th>
                            <th>Level</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $users = $conn->query("SELECT * FROM users ORDER BY id DESC");
                        while ($row = $users->fetch_assoc()) {
                            $lv_badge = ($row['lv'] == 9) ? '<span class="badge bg-danger">ADMIN</span>' : (($row['lv'] == 0) ? '<span class="badge bg-dark">BANNED</span>' : '<span class="badge bg-primary">MEMBER</span>');
                            
                            echo "<tr>
                                <td>{$row['id']}</td>
                                <td>
                                    <div class='fw-bold'>{$row['username']}</div>
                                    <small class='text-muted'>{$row['email']}</small>
                                </td>
                                <td class='text-success fw-bold'>".number_format($row['money'])." đ</td>
                                <td><span class='badge bg-label-warning'>{$row['reputation']}</span></td>
                                <td>$lv_badge</td>
                                <td>
                                    <button class='btn btn-sm btn-info' onclick='editUser(".json_encode($row).")'><i class='bx bx-edit'></i> Sửa</button>
                                    <a href='?delete={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Xóa user này sẽ mất hết dữ liệu lịch sử. Chắc chưa?\")'><i class='bx bx-trash'></i></a>
                                </td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Chỉnh sửa thành viên</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <form method="POST">
                    <input type="hidden" name="user_id" id="edit_id">
                    <div class="mb-3"><label>Username</label><input type="text" class="form-control" id="edit_username" disabled></div>
                    <div class="mb-3"><label>Số dư (VNĐ)</label><input type="number" class="form-control" name="money" id="edit_money" required></div>
                    <div class="mb-3"><label>Uy Tín (0-100)</label><input type="number" class="form-control" name="reputation" id="edit_rep" max="100" required></div>
                    <div class="mb-3"><label>Trạng thái</label>
                        <select class="form-select" name="lv" id="edit_lv">
                            <option value="1">Thành viên thường</option>
                            <option value="9">Quản trị viên (Admin)</option>
                            <option value="0">Khóa tài khoản (Ban)</option>
                        </select>
                    </div>
                    <button type="submit" name="save_user" class="btn btn-primary w-100">Lưu thay đổi</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function editUser(data) {
    document.getElementById('edit_id').value = data.id;
    document.getElementById('edit_username').value = data.username;
    document.getElementById('edit_money').value = data.money;
    document.getElementById('edit_rep').value = data.reputation;
    document.getElementById('edit_lv').value = data.lv;
    new bootstrap.Modal(document.getElementById('editUserModal')).show();
}
</script>
<?php require_once '../includes/footer.php'; ?>
