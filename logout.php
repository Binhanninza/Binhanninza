<?php
session_start();

// 1. Xóa sạch Session (Phiên làm việc hiện tại)
session_unset();
session_destroy();

// 2. XÓA LUÔN COOKIE "Lưu đăng nhập" (Quan trọng)
// Set thời gian về quá khứ (time() - 3600) để trình duyệt tự xóa
if (isset($_COOKIE['user_login'])) {
    setcookie('user_login', '', time() - 3600, '/');
    // Xóa luôn biến trong mảng cho chắc
    unset($_COOKIE['user_login']);
}

// 3. Đá về trang đăng nhập
header("Location: login.php");
exit();
?>
