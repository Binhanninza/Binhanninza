<?php
require_once '../config/database.php';
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }
require_once '../includes/header.php';

$user_id = $_SESSION['user_id'];
$u = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();
$done_task = $conn->query("SELECT COUNT(*) FROM history WHERE user_id = $user_id")->fetch_row()[0];
?>

<style>
    /* 4 Ô THỐNG KÊ */
    .stat-box { background: #fff; border-radius: 15px; padding: 20px; margin-bottom: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); position: relative; overflow: hidden; border-top: 4px solid; }
    .stat-box .icon-box { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; color: #fff; position: absolute; right: 20px; top: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
    .stat-label { font-size: 13px; font-weight: 600; text-transform: uppercase; color: #888; margin-bottom: 5px; }
    .stat-value { font-size: 24px; font-weight: 800; margin: 0; }
    .box-1 { border-color: #ff5b5c; } .box-1 .icon-box { background: linear-gradient(135deg, #ff5b5c, #ff8e8f); }
    .box-2 { border-color: #39da8a; } .box-2 .icon-box { background: linear-gradient(135deg, #39da8a, #5ce2a0); }
    .box-3 { border-color: #fdac41; } .box-3 .icon-box { background: linear-gradient(135deg, #fdac41, #fec87e); }
    .box-4 { border-color: #696cff; } .box-4 .icon-box { background: linear-gradient(135deg, #696cff, #9395ff); }

    /* POST STYLE */
    .fb-post { background: #fff; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 20px; }
    .fb-header { padding: 15px; display: flex; align-items: center; }
    .fb-avatar { width: 40px; height: 40px; border-radius: 50%; margin-right: 10px; border: 2px solid #e7e7ff; object-fit: cover; }
    .fb-name { font-weight: 700; color: #333; font-size: 15px; }
    .fb-time { font-size: 12px; color: #999; }
    .fb-content { padding: 5px 15px 15px; font-size: 15px; color: #333; line-height: 1.5; }
    .fb-img { width: 100%; display: block; }
    .fb-stats { padding: 10px 15px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; color: #777; font-size: 13px; }
    .fb-actions { padding: 5px; display: flex; border-bottom: 1px solid #eee; }
    
    .fb-btn { flex: 1; text-align: center; padding: 10px; cursor: pointer; border-radius: 8px; color: #666; font-weight: 600; transition: 0.2s; border: none; background: none; font-size: 14px; }
    .fb-btn:hover { background: #f2f2f2; color: #696cff; }
    .fb-btn i { margin-right: 5px; font-size: 20px; position: relative; top: 3px; }
    
    /* Tim bay */
    .heart-anim { color: #ff3e1d !important; animation: heartBeat 0.4s ease-in-out; }
    @keyframes heartBeat { 0% { transform: scale(1); } 50% { transform: scale(1.4); } 100% { transform: scale(1); } }

    .fb-comments-area { padding: 15px; background: #f9f9f9; border-radius: 0 0 12px 12px; display: none; }
    .cmt-item { margin-bottom: 10px; display: flex; }
    .cmt-bubble { background: #e9e9eb; padding: 8px 12px; border-radius: 15px; margin-left: 8px; }
    .cmt-user { font-weight: bold; font-size: 13px; display: block; }
    .cmt-text { font-size: 14px; }
</style>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-2"><span class="text-muted fw-light">Xin chào,</span> <?php echo $u['username']; ?> 👋</h4>

        <div class="row">
            <div class="col-md-6 col-lg-3"><div class="stat-box box-1"><div class="stat-label">Số dư tài khoản</div><h3 class="stat-value text-danger"><?php echo number_format($u['money']); ?> đ</h3><div class="icon-box"><i class='bx bx-wallet'></i></div></div></div>
            <div class="col-md-6 col-lg-3"><div class="stat-box box-4"><div class="stat-label">Nhiệm vụ đã làm</div><h3 class="stat-value text-primary"><?php echo $done_task; ?></h3><div class="icon-box"><i class='bx bx-list-check'></i></div></div></div>
            <div class="col-md-6 col-lg-3"><div class="stat-box box-3"><div class="stat-label">Tên người dùng</div><h3 class="stat-value text-warning" style="font-size: 20px;"><?php echo $u['username']; ?></h3><div class="icon-box"><i class='bx bx-user'></i></div></div></div>
            <div class="col-md-6 col-lg-3"><div class="stat-box box-2"><div class="stat-label">Điểm tích lũy</div><h3 class="stat-value text-success"><?php echo number_format($u['exp']); ?></h3><div class="icon-box"><i class='bx bx-star'></i></div></div></div>
        </div>

        <hr class="my-4">

        <h5 class="fw-bold mb-3"><i class='bx bxs-news'></i> Bảng tin cộng đồng</h5>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <?php
                $posts = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");
                if($posts->num_rows > 0){
                    while($p = $posts->fetch_assoc()){
                        $cmt_count = $conn->query("SELECT COUNT(*) FROM comments WHERE post_id={$p['id']} AND status=1")->fetch_row()[0];
                ?>
                <div class="fb-post">
                    <div class="fb-header">
                        <img src="/assets/img/avatars/1.png" class="fb-avatar">
                        <div>
                            <div class="fb-name">Quản Trị Viên <i class='bx bxs-check-circle text-primary'></i></div>
                            <div class="fb-time"><?php echo date('H:i d/m', strtotime($p['created_at'])); ?></div>
                        </div>
                    </div>
                    <div class="fb-content"><?php echo nl2br(htmlspecialchars($p['content'])); ?></div>
                    <?php if($p['image']) echo '<img src="/'.$p['image'].'" class="fb-img">'; ?>
                    
                    <div class="fb-stats">
                        <span id="like-text-<?php echo $p['id']; ?>" class="text-primary fw-bold"><i class='bx bxs-like'></i> <?php echo number_format($p['likes']); ?></span>
                        <span><?php echo $cmt_count; ?> bình luận</span>
                    </div>

                    <div class="fb-actions">
                        <button class="fb-btn" id="btn-like-<?php echo $p['id']; ?>" onclick="spamLike(<?php echo $p['id']; ?>)">
                            <i class='bx bx-like'></i> Thích
                        </button>
                        <button class="fb-btn" onclick="$('#cmt-box-<?php echo $p['id']; ?>').slideToggle()">
                            <i class='bx bx-comment'></i> Bình luận
                        </button>
                    </div>

                    <div class="fb-comments-area" id="cmt-box-<?php echo $p['id']; ?>">
                        <?php 
                        // --- FIX QUAN TRỌNG: LẤY THÊM u.avatar ---
                        $cmts = $conn->query("SELECT c.*, u.username, u.avatar FROM comments c JOIN users u ON c.user_id=u.id WHERE c.post_id={$p['id']} AND c.status=1 ORDER BY c.id ASC");
                        
                        while($c = $cmts->fetch_assoc()){
                            // Xử lý avatar: Nếu không có thì dùng mặc định
                            $cmt_avt = !empty($c['avatar']) ? $c['avatar'] : '/assets/img/avatars/1.png';
                            
                            echo '<div class="cmt-item">
                                    <img src="'.$cmt_avt.'" class="fb-avatar" style="width:30px;height:30px;">
                                    <div class="cmt-bubble">
                                        <span class="cmt-user">'.$c['username'].'</span>
                                        <span class="cmt-text">'.htmlspecialchars($c['content']).'</span>
                                    </div>
                                  </div>';
                        }
                        ?>
                        <div class="d-flex mt-3">
                            <input type="text" class="form-control me-2" id="input-cmt-<?php echo $p['id']; ?>" placeholder="Viết bình luận...">
                            <button class="btn btn-primary p-2" onclick="sendComment(<?php echo $p['id']; ?>)"><i class='bx bx-send'></i></button>
                        </div>
                    </div>
                </div>
                <?php } } else { echo '<div class="text-center text-muted">Chưa có bài viết nào!</div>'; } ?>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
var lastClick = {}; 
function spamLike(pid) {
    var now = new Date().getTime();
    if (lastClick[pid] && (now - lastClick[pid] < 1000)) return;
    lastClick[pid] = now;

    var btn = $('#btn-like-' + pid);
    var countEl = $('#like-text-' + pid);
    var current = parseInt(countEl.text().replace(/\D/g,''));
    
    btn.addClass('text-primary');
    btn.find('i').removeClass('bx-like').addClass('bxs-like heart-anim');
    countEl.html("<i class='bx bxs-like'></i> " + (current + 1).toLocaleString());

    setTimeout(function() { btn.find('i').removeClass('heart-anim'); }, 500);
    $.post('ajax_social.php', { action: 'like', post_id: pid });
}

function sendComment(pid) {
    var content = $('#input-cmt-' + pid).val().trim();
    if(content == '') return;
    $.post('ajax_social.php', { action: 'comment', post_id: pid, content: content }, function(res) {
        var data = JSON.parse(res);
        alert(data.msg); 
        if(data.status) $('#input-cmt-' + pid).val('');
    });
}
</script>
<?php require_once '../includes/footer.php'; ?>
