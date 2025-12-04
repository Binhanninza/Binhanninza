<?php
require_once __DIR__ . '/../config/database.php';

$cur = basename($_SERVER['PHP_SELF']);
$menu_money = 0; $user_lv = 0; $my_avt = '/assets/img/avatars/1.png';

if (isset($_SESSION['user_id'])) {
    $uid_menu = $_SESSION['user_id'];
    $res_menu = $conn->query("SELECT money, lv, avatar FROM users WHERE id = $uid_menu");
    if ($res_menu && $res_menu->num_rows > 0) {
        $d = $res_menu->fetch_assoc();
        $menu_money = $d['money']; $user_lv = $d['lv'];
        if (!empty($d['avatar'])) $my_avt = $d['avatar'];
    }
}
?>
<!DOCTYPE html>
<html lang="vi" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="/assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title><?php echo isset($CMS['site_title']) ? $CMS['site_title'] : 'Hệ thống kiếm tiền'; ?></title>
    <link rel="icon" type="image/x-icon" href="/assets/img/favicon/favicon.ico" />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" />
    <link rel="stylesheet" href="/assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="/assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="/assets/css/demo.css" />
    <link rel="stylesheet" href="/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <script src="/assets/vendor/js/helpers.js"></script>
    <script src="/assets/js/config.js"></script>
    <script>if (localStorage.getItem('theme') === 'dark') { document.documentElement.classList.add('dark-mode'); }</script>
    <style>
        html.dark-mode body { background-color: #232333; color: #a3a4cc; }
        html.dark-mode .bg-menu-theme, html.dark-mode .bg-navbar-theme, html.dark-mode .footer { background-color: #2b2c40 !important; color: #a3a4cc; }
        html.dark-mode .card { background-color: #2b2c40; color: #a3a4cc; border:none; }
        html.dark-mode .form-control, html.dark-mode .form-select { background-color: #323349; border-color: #444564; color: #fff; }
        html.dark-mode .menu-link, html.dark-mode .nav-link { color: #a3a4cc; }
        html.dark-mode .dropdown-menu { background-color: #2b2c40; border-color: #444564; }
        html.dark-mode .swal2-popup { background-color: #2b2c40; color: #fff; }
    </style>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        
        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo">
            <a href="/index.php" class="app-brand-link"><span class="app-brand-text demo menu-text fw-bolder ms-2 text-uppercase">MMO TOOL</span></a>
            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
              <i class="bx bx-chevron-left bx-sm align-middle"></i>
            </a>
          </div>
          <div class="menu-inner-shadow"></div>
          
          <ul class="menu-inner py-1">
            <?php if ($user_lv == 9): ?>
            <li class="menu-item" style="background: #ffe0e3;"><a href="/admin/index.php" class="menu-link"><i class="menu-icon tf-icons bx bx-crown text-danger"></i><div class="text-danger fw-bold">Admin Panel</div></a></li>
            <li class="menu-header small text-uppercase"><span class="menu-header-text">Khu vực User</span></li>
            <?php endif; ?>
            
            <li class="menu-item <?php echo ($cur == 'index.php') ? 'active' : ''; ?>"><a href="/app/index.php" class="menu-link"><i class="menu-icon tf-icons bx bx-home-circle"></i><div>Trang chủ</div></a></li>
            <li class="menu-item <?php echo ($cur == 'mission.php') ? 'active' : ''; ?>"><a href="/app/mission.php" class="menu-link"><i class="menu-icon tf-icons bx bx-dollar-circle"></i><div>Kiếm tiền ngay</div></a></li>
            <li class="menu-item <?php echo ($cur == 'referral.php') ? 'active' : ''; ?>"><a href="/app/referral.php" class="menu-link"><i class="menu-icon tf-icons bx bx-share-alt"></i><div>Giới thiệu</div></a></li>
            <li class="menu-item <?php echo ($cur == 'top.php') ? 'active' : ''; ?>"><a href="/app/top.php" class="menu-link"><i class="menu-icon tf-icons bx bx-trophy"></i><div>Đua Top</div></a></li>
            <li class="menu-item <?php echo ($cur == 'wallet.php') ? 'active' : ''; ?>"><a href="/app/wallet.php" class="menu-link"><i class="menu-icon tf-icons bx bx-wallet"></i><div>Rút tiền</div></a></li>
            <li class="menu-item <?php echo ($cur == 'profile.php') ? 'active' : ''; ?>"><a href="/app/profile.php" class="menu-link"><i class="menu-icon tf-icons bx bx-user-circle"></i><div>Tài khoản</div></a></li>
            
            <li class="menu-header small text-uppercase"><span class="menu-header-text">Tài chính</span></li>
            <li class="menu-item disabled"><a href="javascript:void(0);" class="menu-link" style="cursor:default!important;"><i class="menu-icon tf-icons bx bx-coin-stack"></i><div class="fw-bold text-danger">Số dư: <?php echo number_format($menu_money); ?> đ</div></a></li>
          </ul>
        </aside>

        <div class="layout-page">
          <nav class="layout-navbar container-xxl navbar-detached navbar navbar-expand-xl align-items-center bg-navbar-theme" id="layout-navbar">
            
            <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
              <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                <i class="bx bx-menu bx-sm"></i>
              </a>
            </div>

            <div class="navbar-nav-right d-flex align-items-center justify-content-end" id="navbar-collapse">
              <div class="navbar-nav align-items-center me-auto"><span class="fw-bold text-primary fs-4 text-uppercase d-none d-sm-block">VIETRUST MMO</span></div>
              <ul class="navbar-nav flex-row align-items-center ms-md-auto">
                <li class="nav-item me-2 me-xl-0"><a class="nav-link style-switcher-toggle hide-arrow" href="javascript:void(0);" id="btn-theme-toggle"><i class="bx bx-moon bx-sm" id="icon-theme"></i></a></li>
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                  <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown"><div class="avatar avatar-online"><img src="<?php echo $my_avt; ?>" alt class="rounded-circle" style="width:100%;height:100%;object-fit:cover;" /></div></a>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="/app/profile.php"><i class="bx bx-user me-2"></i>Tài khoản</a></li><li><div class="dropdown-divider"></div></li><li><a class="dropdown-item" href="/logout.php"><i class="bx bx-power-off me-2"></i>Đăng xuất</a></li>
                  </ul>
                </li>
              </ul>
            </div>
          </nav>
