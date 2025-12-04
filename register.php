<?php
require_once 'config/database.php';

if (isset($_SESSION['user_id'])) { header("Location: app/index.php"); exit(); }

$swal_type = ""; $swal_title = ""; $swal_text = ""; $redirect_url = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($username) || empty($password)) {
        $swal_type = "error"; $swal_title = "Thất bại!"; $swal_text = "Nhập thiếu thông tin rồi!";
    } elseif ($password != $confirm_password) {
        $swal_type = "error"; $swal_title = "Lỗi!"; $swal_text = "Mật khẩu nhập lại không khớp!";
    } else {
        $check = $conn->query("SELECT id FROM users WHERE username = '$username'");
        if ($check->num_rows > 0) {
            $swal_type = "error"; $swal_title = "Chậm chân rồi!"; $swal_text = "Tài khoản này đã có người đăng ký.";
        } else {
            $pass_hash = md5($password);
            $ip = $_SERVER['REMOTE_ADDR'];
            $sql = "INSERT INTO users (username, password, money, ip_address, lv) VALUES ('$username', '$pass_hash', 0, '$ip', 1)";
            
            if ($conn->query($sql) === TRUE) {
                $swal_type = "success"; $swal_title = "Thành công!"; $swal_text = "Đăng ký thành công! Chuyển sang đăng nhập."; $redirect_url = "login.php";
            } else {
                $swal_type = "error"; $swal_title = "Lỗi hệ thống"; $swal_text = "Lỗi: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi" class="light-style customizer-hide" dir="ltr" data-theme="theme-default" data-assets-path="https://vietrust.site/assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Đăng ký | <?php echo $CMS['site_name']; ?></title>
    <link rel="icon" type="image/x-icon" href="https://vietrust.site/assets/img/favicon/favicon.ico" />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" />
    <link rel="stylesheet" href="https://vietrust.site/assets/vendor/css/core.css" />
    <link rel="stylesheet" href="https://vietrust.site/assets/vendor/css/theme-default.css" />
    <link rel="stylesheet" href="https://vietrust.site/assets/css/demo.css" />
    <link rel="stylesheet" href="https://vietrust.site/assets/vendor/css/pages/page-auth.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner">
                <div class="card">
                    <div class="card-body">
                        <div class="app-brand justify-content-center">
                            <a href="index.php" class="app-brand-link gap-2">
                                <span class="app-brand-text demo text-body fw-bolder text-uppercase"><?php echo $CMS['site_name']; ?></span>
                            </a>
                        </div>
                        <h4 class="mb-2">Đăng ký thành viên 🚀</h4>
                        <p class="mb-4">Tạo tài khoản để bắt đầu kiếm tiền ngay!</p>

                        <form id="formAuthentication" class="mb-3" action="" method="POST">
                            <div class="mb-3">
                                <label for="username" class="form-label">Tài khoản</label>
                                <input type="text" class="form-control" id="username" name="username" placeholder="Nhập tên tài khoản" autofocus required />
                            </div>
                            <div class="mb-3 form-password-toggle">
                                <label class="form-label">Mật khẩu</label>
                                <div class="input-group input-group-merge">
                                    <input type="password" id="password" class="form-control" name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" required />
                                    <span class="input-group-text cursor-pointer" onclick="togglePass('password', 'icon-pass')"><i class="bx bx-hide" id="icon-pass"></i></span>
                                </div>
                            </div>
                            <div class="mb-3 form-password-toggle">
                                <label class="form-label">Nhập lại mật khẩu</label>
                                <div class="input-group input-group-merge">
                                    <input type="password" id="confirm_password" class="form-control" name="confirm_password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" required />
                                    <span class="input-group-text cursor-pointer" onclick="togglePass('confirm_password', 'icon-confirm')"><i class="bx bx-hide" id="icon-confirm"></i></span>
                                </div>
                            </div>
                            <button class="btn btn-primary d-grid w-100">Đăng Ký</button>
                        </form>

                        <p class="text-center"><span>Đã có tài khoản?</span><a href="login.php"><span> Đăng nhập ngay</span></a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePass(inputId, iconId) {
            const input = document.getElementById(inputId); const icon = document.getElementById(iconId);
            if (input.type === "password") { input.type = "text"; icon.classList.remove("bx-hide"); icon.classList.add("bx-show"); } 
            else { input.type = "password"; icon.classList.remove("bx-show"); icon.classList.add("bx-hide"); }
        }
        <?php if ($swal_type != ""): ?>
        Swal.fire({ title: '<?php echo $swal_title; ?>', text: '<?php echo $swal_text; ?>', icon: '<?php echo $swal_type; ?>', showConfirmButton: false, timer: 1500 }).then(() => {
            <?php if ($swal_type == "success"): ?> window.location.href = '<?php echo $redirect_url; ?>';
            <?php else: ?> window.location.href = window.location.href; <?php endif; ?>
        });
        <?php endif; ?>
    </script>
</body>
</html>
