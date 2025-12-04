<?php
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }
require_once '../includes/header.php';

$user_id = $_SESSION['user_id'];
$msg = ""; $msg_type = "";

// Lấy tiền
$money = $conn->query("SELECT money FROM users WHERE id = $user_id")->fetch_assoc()['money'];

// Xử lý rút
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['withdraw'])) {
    $amount = (int)$_POST['amount'];
    $method = $_POST['method'];
    $acc_num = trim($_POST['account_number']);
    $acc_name = trim($_POST['account_name']);
    $min = isset($CMS['min_withdraw']) ? $CMS['min_withdraw'] : 10000;

    if ($amount < $min) { $msg = "Tối thiểu ".number_format($min)."đ"; $msg_type = "danger"; }
    elseif ($amount > $money) { $msg = "Không đủ tiền!"; $msg_type = "danger"; }
    elseif (empty($acc_num) || empty($acc_name)) { $msg = "Thiếu thông tin!"; $msg_type = "danger"; }
    else {
        $conn->query("UPDATE users SET money = money - $amount WHERE id = $user_id");
        $stmt = $conn->prepare("INSERT INTO withdraws (user_id, amount, method, account_number, account_name, status) VALUES (?, ?, ?, ?, ?, 0)");
        $stmt->bind_param("iisss", $user_id, $amount, $method, $acc_num, $acc_name);
        if ($stmt->execute()) { $msg = "Đã tạo lệnh rút thành công!"; $msg_type = "success"; $money -= $amount; }
        else { $conn->query("UPDATE users SET money = money + $amount WHERE id = $user_id"); $msg = "Lỗi hệ thống!"; $msg_type = "danger"; }
    }
}
?>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Tài chính /</span> Rút tiền</h4>

        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <h5 class="card-header bg-primary text-white"><i class='bx bx-money'></i> Tạo lệnh rút</h5>
                    <div class="card-body pt-4">
                        <?php if ($msg) echo "<div class='alert alert-$msg_type alert-dismissible' role='alert'>$msg<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>"; ?>
                        
                        <div class="d-flex align-items-center mb-4 p-3 rounded bg-label-secondary">
                            <div class="avatar avatar-md me-3"><span class="avatar-initial rounded bg-label-success"><i class='bx bx-wallet'></i></span></div>
                            <div><small class="d-block">Số dư khả dụng</small><h4 class="mb-0 text-success fw-bold"><?php echo number_format($money); ?> đ</h4></div>
                        </div>

                        <form method="POST">
                            <div class="mb-3"><label class="form-label fw-bold">Phương thức</label><select class="form-select" name="method"><option value="MOMO">Momo</option><option value="BANK">Ngân hàng</option><option value="ZALO">ZaloPay</option><option value="CARD">Thẻ cào</option></select></div>
                            <div class="mb-3"><label class="form-label fw-bold">Số tiền</label><div class="input-group"><input type="number" name="amount" class="form-control" placeholder="Min: <?php echo number_format($CMS['min_withdraw']); ?>" min="<?php echo $CMS['min_withdraw']; ?>" required><span class="input-group-text">VNĐ</span></div></div>
                            <div class="mb-3"><label class="form-label fw-bold">Số TK / SĐT</label><input type="text" name="account_number" class="form-control" required></div>
                            <div class="mb-3"><label class="form-label fw-bold">Tên chủ TK</label><input type="text" name="account_name" class="form-control" placeholder="VIET HOA KHONG DAU" required></div>
                            <button type="submit" name="withdraw" class="btn btn-primary w-100 fw-bold">RÚT TIỀN NGAY</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card mb-4 border border-warning"><div class="card-body"><h5 class="card-title text-warning"><i class='bx bx-error'></i> Lưu ý</h5><ul class="ps-3 mb-0 text-muted small"><li>Min rút: <strong><?php echo number_format($CMS['min_withdraw']); ?>đ</strong></li><li>Kiểm tra kỹ thông tin trước khi rút.</li><li>Xử lý trong 24h làm việc.</li></ul></div></div>
                
                <div class="card">
                    <h5 class="card-header border-bottom">Lịch sử giao dịch</h5>
                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover">
                            <thead><tr class="bg-light"><th>Tiền</th><th>Kênh</th><th>TT</th><th>Ngày</th></tr></thead>
                            <tbody>
                                <?php
                                $res = $conn->query("SELECT * FROM withdraws WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 5");
                                if ($res->num_rows > 0) {
                                    while ($r = $res->fetch_assoc()) {
                                        $st = ($r['status']==0)?'<span class="badge bg-warning">Chờ</span>':(($r['status']==1)?'<span class="badge bg-success">Xong</span>':'<span class="badge bg-danger">Hủy</span>');
                                        echo "<tr><td class='fw-bold text-dark'>-".number_format($r['amount'])."</td><td><small>{$r['method']}</small></td><td>$st</td><td><small>".date('d/m', strtotime($r['created_at']))."</small></td></tr>";
                                    }
                                } else { echo "<tr><td colspan='4' class='text-center py-3 text-muted'>Chưa có GD nào</td></tr>"; }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php require_once '../includes/footer.php'; ?>
