<?php
// Gọi database (đã bao gồm settings.php bên trong)
require_once 'config/database.php';

// Check cookie tự đăng nhập
if (!isset($_SESSION['user_id']) && isset($_COOKIE['user_login'])) {
    $uid_cookie = $_COOKIE['user_login'];
    $check_user = $conn->query("SELECT id, username FROM users WHERE id = '$uid_cookie'");
    if ($check_user && $check_user->num_rows > 0) {
        $row = $check_user->fetch_assoc();
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        header("Location: app/index.php"); exit();
    }
}

if (isset($_SESSION['user_id'])) { header("Location: app/index.php"); exit(); }

// Xử lý đăng nhập
$swal_type = ""; $swal_title = ""; $swal_text = ""; $redirect_url = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']) ? true : false;

    if (empty($username) || empty($password)) {
        $swal_type = "error"; $swal_title = "Thất bại!"; $swal_text = "Vui lòng nhập đầy đủ thông tin!";
    } else {
        $pass_hash = md5($password);
        $sql = "SELECT id, username FROM users WHERE username = '$username' AND password = '$pass_hash'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            if ($remember) setcookie('user_login', $row['id'], time() + (86400 * 30), "/");
            
            $swal_type = "success"; $swal_title = "Thành công!"; $swal_text = "Đăng nhập thành công!"; $redirect_url = "app/index.php";
        } else {
            $swal_type = "error"; $swal_title = "Lỗi!"; $swal_text = "Sai tài khoản hoặc mật khẩu!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi" class="light-style customizer-hide" dir="ltr" data-theme="theme-default" data-assets-path="https://vietrust.site/assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    
    <title>Đăng nhập | <?php echo $CMS['site_name']; ?></title>
    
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
                        <h4 class="mb-2">Chào mừng trở lại! 👋</h4>
                        <p class="mb-4">Đăng nhập để tiếp tục kiếm tiền.</p>

                        <form id="formAuthentication" class="mb-3" action="" method="POST">
                            <div class="mb-3">
                                <label for="email" class="form-label">Tài khoản</label>
                                <input type="text" class="form-control" id="email" name="username" placeholder="Nhập username" autofocus required />
                            </div>
                            <div class="mb-3 form-password-toggle">
                                <div class="d-flex justify-content-between"><label class="form-label" for="password">Mật khẩu</label></div>
                                <div class="input-group input-group-merge">
                                    <input type="password" id="password" class="form-control" name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" required />
                                    <span class="input-group-text cursor-pointer" onclick="togglePass()"><i class="bx bx-hide" id="icon-pass"></i></span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember-me" name="remember" />
                                    <label class="form-check-label" for="remember-me"> Lưu đăng nhập 30 ngày </label>
                                </div>
                            </div>
                            <div class="mb-3"><button class="btn btn-primary d-grid w-100" type="submit">Đăng Nhập</button></div>
                        </form>

                        <p class="text-center"><span>Chưa có tài khoản?</span><a href="register.php"><span> Đăng ký ngay</span></a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePass() {
            const input = document.getElementById('password'); const icon = document.getElementById('icon-pass');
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
