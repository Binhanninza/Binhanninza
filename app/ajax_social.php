<?php
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) exit;
$uid = $_SESSION['user_id'];

if (isset($_POST['action'])) {
    $action = $_POST['action'];
    $pid = (int)$_POST['post_id'];

    if ($action == 'like') {
        // Tăng like trực tiếp (Spam like)
        $conn->query("UPDATE posts SET likes = likes + 1 WHERE id = $pid");
    }

    if ($action == 'comment') {
        $content = $conn->real_escape_string($_POST['content']);
        if (!empty($content)) {
            // Status = 0 (Chờ duyệt)
            $conn->query("INSERT INTO comments (post_id, user_id, content, status) VALUES ($pid, $uid, '$content', 0)");
            echo json_encode(['status' => true, 'msg' => 'Bình luận đã gửi! Vui lòng chờ Admin duyệt.']);
        } else {
            echo json_encode(['status' => false, 'msg' => 'Nội dung trống!']);
        }
    }
}
?>
