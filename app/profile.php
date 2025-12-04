<?php
require_once '../config/database.php';
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }
require_once '../includes/header.php';

$user_id = $_SESSION['user_id'];
$msg = ""; $msg_type = "";

// XỬ LÝ CẬP NHẬT TEXT (Email, Phone, Pass...)
if (isset($_POST['update_info'])) {
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $conn->query("UPDATE users SET email = '$email', phone = '$phone' WHERE id = $user_id");
    $msg = "Đã cập nhật thông tin!"; $msg_type = "success";
}

if (isset($_POST['change_pass'])) {
    $old = md5($_POST['old_pass']); $new = $_POST['new_pass']; $re = $_POST['re_pass'];
    $check = $conn->query("SELECT password FROM users WHERE id = $user_id")->fetch_assoc();
    if ($check['password'] !== $old) { $msg = "Mật khẩu cũ sai!"; $msg_type = "danger"; }
    elseif ($new !== $re) { $msg = "Mật khẩu mới không khớp!"; $msg_type = "danger"; }
    else {
        $hash = md5($new);
        $conn->query("UPDATE users SET password = '$hash' WHERE id = $user_id");
        $msg = "Đổi mật khẩu thành công!"; $msg_type = "success";
    }
}

// Lấy data mới nhất
$u = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();
?>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Cá nhân /</span> Hồ sơ</h4>

        <?php if ($msg) echo "<div class='alert alert-$msg_type alert-dismissible' role='alert'>$msg<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>"; ?>

        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <div class="position-relative d-inline-block">
                            <img src="<?php echo $u['avatar']; ?>" id="user-avatar-img" class="rounded-circle mb-3" style="width: 120px; height: 120px; object-fit: cover; border: 3px solid #696cff;">
                            
                            <label for="upload-avatar" class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle p-2 cursor-pointer shadow" style="cursor: pointer;">
                                <i class='bx bx-camera'></i>
                            </label>
                            <input type="file" id="upload-avatar" accept="image/*" style="display: none;">
                        </div>
                        
                        <div id="upload-progress" class="progress mt-2 mb-2 d-none" style="height: 5px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: 100%;"></div>
                        </div>
                        <p class="text-muted small" id="upload-status">Chạm vào icon máy ảnh để đổi Avatar</p>

                        <h5 class="mb-1 fw-bold"><?php echo htmlspecialchars($u['username']); ?></h5>
                        <div class="d-flex justify-content-center gap-2 mt-3">
                            <span class="badge bg-label-primary p-2"><i class='bx bx-wallet'></i> <?php echo number_format($u['money']); ?> đ</span>
                            <span class="badge bg-label-warning p-2"><i class='bx bx-star'></i> <?php echo $u['reputation']; ?> UT</span>
                        </div>
                    </div>
                    <hr class="my-0">
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($u['email']); ?>"></div>
                            <div class="mb-3"><label class="form-label">Số điện thoại</label><input type="text" class="form-control" name="phone" value="<?php echo htmlspecialchars($u['phone']); ?>"></div>
                            <button type="submit" name="update_info" class="btn btn-primary w-100">Cập nhật hồ sơ</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card mb-4">
                    <h5 class="card-header">Bảo mật</h5>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3"><label class="form-label">Mật khẩu cũ</label><input type="password" class="form-control" name="old_pass" required></div>
                            <div class="mb-3"><label class="form-label">Mật khẩu mới</label><input type="password" class="form-control" name="new_pass" required></div>
                            <div class="mb-3"><label class="form-label">Nhập lại mới</label><input type="password" class="form-control" name="re_pass" required></div>
                            <button type="submit" name="change_pass" class="btn btn-outline-danger w-100">Đổi mật khẩu</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // --- CẤU HÌNH API IMGBB ---
    // Đại ca vào https://api.imgbb.com/ để lấy Key miễn phí nhé
    const IMGBB_API_KEY = '836e8f5de24be3cc87d6e4b7204bcb6d'; // Thay key 

    $('#upload-avatar').change(function() {
        var file = this.files[0];
        if (!file) return;

        // Check dung lượng (Max 5MB)
        if (file.size > 5 * 1024 * 1024) { alert('Ảnh nặng quá đại ca ơi! Tối đa 5MB thôi.'); return; }

        var formData = new FormData();
        formData.append("image", file);

        // Hiệu ứng Loading
        $('#upload-progress').removeClass('d-none');
        $('#upload-status').text('Đang tải ảnh lên máy chủ...');

        // 1. Gửi ảnh sang ImgBB
        $.ajax({
            url: "https://api.imgbb.com/1/upload?key=" + IMGBB_API_KEY,
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                if (res.success) {
                    var imageUrl = res.data.url; // Lấy link ảnh trực tiếp
                    
                    // 2. Gửi link ảnh về Server mình để lưu DB
                    $.post('ajax_save_avatar.php', { avatar_url: imageUrl }, function(saveRes) {
                        var data = JSON.parse(saveRes);
                        if(data.status) {
                            $('#user-avatar-img').attr('src', imageUrl); // Đổi ảnh ngay lập tức
                            $('#upload-status').text('Đã cập nhật Avatar thành công!');
                            $('#upload-status').addClass('text-success');
                        } else {
                            alert('Lỗi lưu Database: ' + data.msg);
                        }
                        $('#upload-progress').addClass('d-none');
                    });
                } else {
                    alert('Lỗi ImgBB: ' + res.status);
                    $('#upload-progress').addClass('d-none');
                }
            },
            error: function() {
                alert('Lỗi kết nối đến ImgBB!');
                $('#upload-progress').addClass('d-none');
            }
        });
    });
</script>
<?php require_once '../includes/footer.php'; ?>
