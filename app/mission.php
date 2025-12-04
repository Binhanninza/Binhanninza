<?php
require_once '../config/database.php';

// 1. Check đăng nhập
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }
require_once '../includes/header.php';

$user_id = $_SESSION['user_id'];

// --- TÍNH THỜI GIAN PHẠT (COOLDOWN) ---
$cooldown_left = 0;
if (isset($_SESSION['cancel_cooldown']) && time() < $_SESSION['cancel_cooldown']) {
    $cooldown_left = $_SESSION['cancel_cooldown'] - time();
}

// --- XỬ LÝ POST: NHẬN THƯỞNG ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_code'])) {
    $mission_id = (int)$_POST['mission_id'];
    $input_code = trim($_POST['user_code']);
    
    // 1. Tìm trong bảng mission_keys
    $stmt = $conn->prepare("SELECT * FROM mission_keys WHERE user_id = ? AND mission_id = ? AND key_code = ?");
    $stmt->bind_param("iis", $user_id, $mission_id, $input_code);
    $stmt->execute();
    $key_res = $stmt->get_result();
    
    if ($key_res->num_rows > 0) {
        $key_info = $key_res->fetch_assoc();
        $m_info = $conn->query("SELECT reward FROM missions WHERE id = $mission_id")->fetch_assoc();
        
        // 2. CỘNG TIỀN + UY TÍN + EXP
        $conn->query("UPDATE users SET money = money + {$m_info['reward']}, reputation = LEAST(100, reputation + 1), exp = exp + 5 WHERE id = $user_id");
        
        // 3. GHI LỊCH SỬ
        $ip_log = !empty($key_info['ip_address']) ? $key_info['ip_address'] : 'Unknown';
        $hist_stmt = $conn->prepare("INSERT INTO history (user_id, mission_id, amount, ip_address, code, short_link) VALUES (?, ?, ?, ?, ?, ?)");
        $hist_stmt->bind_param("iiisss", $user_id, $mission_id, $m_info['reward'], $ip_log, $key_info['key_code'], $key_info['short_link']);
        $hist_stmt->execute();
        
        // 4. XÓA KEY TẠM
        $conn->query("DELETE FROM mission_keys WHERE user_id = $user_id AND mission_id = $mission_id");
        
        // 5. SET FLASH MESSAGE
        $_SESSION['flash_msg'] = "Tuyệt vời! +".number_format($m_info['reward'])."đ | +1 Uy tín | +5 EXP";
        $_SESSION['flash_type'] = "success";
        
    } else {
        $_SESSION['flash_msg'] = "Mã xác nhận không chính xác hoặc đã hết hạn!";
        $_SESSION['flash_type'] = "danger";
    }
    
    // Reload trang
    echo "<script>window.location.href='mission.php';</script>";
    exit();
}

// LẤY DỮ LIỆU HIỂN THỊ
$user = $conn->query("SELECT money, reputation, exp FROM users WHERE id = $user_id")->fetch_assoc();
$task_count = $conn->query("SELECT COUNT(*) as t FROM missions WHERE status = 1")->fetch_assoc()['t'];
?>

<style>
    .mission-card { transition: all 0.2s; border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); background: #fff; }
    .mission-card:hover { transform: translateY(-3px); box-shadow: 0 8px 15px rgba(0,0,0,0.1); }
    .mission-header { background: linear-gradient(45deg, #696cff, #8592a3); color: white; padding: 10px 15px; border-radius: 12px 12px 0 0; display: flex; justify-content: space-between; align-items: center; }
    .btn-disabled-custom { background-color: #f2f2f2 !important; border-color: #e0e0e0 !important; color: #a1a1a1 !important; cursor: not-allowed; font-size: 0.8rem; }
    .countdown-overlay { position: fixed; bottom: 20px; right: 20px; background: #ff3e1d; color: white; padding: 10px 20px; border-radius: 50px; font-weight: bold; box-shadow: 0 4px 15px rgba(255, 62, 29, 0.4); display: none; z-index: 9999; animation: pulse 1s infinite; }
    @keyframes pulse { 0% { transform: scale(1); } 50% { transform: scale(1.05); } 100% { transform: scale(1); } }
    .stat-mini { background: #fff; border-radius: 10px; padding: 10px; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
    .stat-mini h6 { font-size: 0.8rem; color: #888; margin-bottom: 5px; }
    .stat-mini h4 { font-size: 1.1rem; font-weight: 800; margin: 0; }
</style>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        
        <div class="row mb-4">
            <div class="col-4"><div class="stat-mini"><h6>Số dư</h6><h4 class="text-primary"><?php echo number_format($user['money']); ?></h4></div></div>
            <div class="col-4"><div class="stat-mini"><h6>Uy Tín</h6><h4 class="text-success"><?php echo number_format($user['reputation']); ?>%</h4></div></div>
            <div class="col-4"><div class="stat-mini"><h6>EXP</h6><h4 class="text-warning"><?php echo number_format($user['exp']); ?></h4></div></div>
        </div>

        <?php if (isset($_SESSION['flash_msg'])): ?>
            <div class="alert alert-<?php echo $_SESSION['flash_type']; ?> alert-dismissible shadow-sm border-0 mb-4" role="alert">
                <i class='bx <?php echo ($_SESSION['flash_type']=="success")?"bx-check-circle":"bx-error"; ?> me-2'></i>
                <?php echo $_SESSION['flash_msg']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['flash_msg']); unset($_SESSION['flash_type']); ?>
        <?php endif; ?>

        <h5 class="fw-bold py-2 mb-3"><i class='bx bx-list-check'></i> Danh sách nhiệm vụ (<?php echo $task_count; ?>)</h5>

        <div class="row">
            <?php
            $missions = $conn->query("SELECT * FROM missions WHERE status = 1 ORDER BY id DESC");
            if ($missions->num_rows > 0) {
                while ($row = $missions->fetch_assoc()) {
                    $mid = $row['id'];
                    $limit = $row['daily_limit'];
                    $today = date('Y-m-d');
                    
                    // Đếm số lần làm trong ngày
                    $done_today = $conn->query("SELECT COUNT(*) as c FROM history WHERE user_id = $user_id AND mission_id = $mid AND DATE(created_at) = '$today'")->fetch_assoc()['c'];
                    $is_locked = ($done_today >= $limit);
                    
                    // Check xem có đang làm dở không
                    $key_res = $conn->query("SELECT short_link FROM mission_keys WHERE user_id = $user_id AND mission_id = $mid");
                    $is_doing = ($key_res->num_rows > 0);
                    $link = $is_doing ? $key_res->fetch_assoc()['short_link'] : '';
            ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="mission-card h-100">
                        <div class="mission-header">
                            <span class="fw-bold text-truncate" style="max-width: 60%;"><i class='bx bx-rocket'></i> <?php echo $row['name']; ?></span>
                            <span class="badge bg-white text-primary rounded-pill">+<?php echo number_format($row['reward']); ?>đ</span>
                        </div>
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between mb-3 small text-muted">
                                <span><i class='bx bx-shield-quarter'></i> +1 UT / +5 EXP</span>
                                <span><?php echo $done_today . '/' . $limit; ?> lượt</span>
                            </div>

                            <?php if (!$is_locked): ?>
                                <div id="action-area-<?php echo $mid; ?>" style="<?php echo $is_doing ? 'display:none;' : ''; ?>">
                                    <button class="btn btn-primary w-100 btn-gen-link fw-bold" 
                                            data-id="<?php echo $mid; ?>" 
                                            data-name="<?php echo htmlspecialchars($row['name']); ?>">
                                        <i class='bx bx-play-circle'></i> LÀM NGAY
                                    </button>
                                </div>

                                <div id="form-box-<?php echo $mid; ?>" style="<?php echo $is_doing ? '' : 'display:none;'; ?>" class="mt-2 animate__animated animate__fadeIn">
                                    <a href="<?php echo $link; ?>" target="_blank" class="btn btn-outline-primary btn-sm w-100 mb-2 fw-bold" id="link-btn-<?php echo $mid; ?>">
                                        <i class='bx bx-link-external'></i> MỞ LẠI LINK
                                    </a>
                                    <form method="POST" class="d-flex gap-2">
                                        <input type="hidden" name="mission_id" value="<?php echo $mid; ?>">
                                        <input type="text" class="form-control form-control-sm" name="user_code" placeholder="Nhập mã..." required>
                                        <button type="submit" name="submit_code" class="btn btn-success btn-sm fw-bold">NHẬN</button>
                                    </form>
                                    <div class="text-center mt-2">
                                        <button type="button" class="btn btn-link btn-sm text-danger text-decoration-none" onclick="openReport(<?php echo $mid; ?>)">
                                            <i class='bx bx-error-circle'></i> Báo lỗi / Hủy bỏ
                                        </button>
                                    </div>
                                </div>
                            <?php else: ?>
                                <button class="btn btn-secondary w-100 disabled" disabled>Hết lượt hôm nay</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php } } else { echo '<div class="col-12 text-center text-muted py-5">Chưa có nhiệm vụ nào!</div>'; } ?>
        </div>
    </div>
<div id="cooldown-badge" class="countdown-overlay"><i class='bx bx-timer'></i> Chờ <span id="timer-val">30</span>s</div>

<div class="modal fade" id="reportModal" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title fw-bold">Báo cáo & Hủy (-3 UT)</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="alert alert-warning p-2 small"><i class='bx bx-error'></i> Hủy job sẽ bị trừ <b>3 điểm Uy Tín</b>!</div>
                <input type="hidden" id="report_mid">
                <label class="form-label fw-bold">Lý do hủy:</label>
                <div class="form-check mb-2"><input name="reason" class="form-check-input" type="radio" value="Link lỗi" id="r1" checked><label class="form-check-label" for="r1">Link lỗi / Die</label></div>
                <div class="form-check mb-2"><input name="reason" class="form-check-input" type="radio" value="Khó quá" id="r2"><label class="form-check-label" for="r2">Không thích làm</label></div>
                <div class="form-check"><input name="reason" class="form-check-input" type="radio" value="Khác" id="r3"><label class="form-check-label" for="r3">Khác</label></div>
                <textarea class="form-control mt-2" id="report_note" rows="2" placeholder="Ghi chú..." style="display:none;"></textarea>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-danger w-100" onclick="submitReport()">Xác nhận Hủy (-3 UT)</button></div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
var waitTime = <?php echo $cooldown_left; ?>;

$(document).ready(function() {
    if (waitTime > 0) startCooldown(waitTime);
    else {
        var activeForm = $('[id^="form-box-"]:visible');
        if (activeForm.length > 0) {
            var mid = activeForm.attr('id').replace('form-box-', '');
            var doingName = $('#btn-do-' + mid).data('name');
            lockAllButtons(doingName);
        }
    }
});

function startCooldown(seconds) {
    waitTime = seconds;
    $('#cooldown-badge').fadeIn();
    $('.btn-gen-link').prop('disabled', true).addClass('btn-disabled-custom').html('<i class="bx bx-time-five"></i> Đang chờ...');
    var interval = setInterval(function() {
        waitTime--;
        $('#timer-val').text(waitTime);
        if (waitTime <= 0) { clearInterval(interval); $('#cooldown-badge').fadeOut(); unlockAllButtons(); }
    }, 1000);
}

function lockAllButtons(jobName) {
    $('.btn-gen-link').each(function() { if ($(this).is(':visible')) { $(this).prop('disabled', true).addClass('btn-disabled-custom').html('<i class="bx bx-lock-alt"></i> Xong job "' + jobName + '" đã!'); } });
}
function unlockAllButtons() {
    $('.btn-gen-link').each(function() { $(this).prop('disabled', false).removeClass('btn-disabled-custom').html('<i class="bx bx-play-circle"></i> LÀM NGAY'); });
}

// BẤM NÚT LÀM NGAY
$('.btn-gen-link').click(function() {
    if (waitTime > 0) { alert('Chờ hết phạt đã đại ca!'); return; }
    var btn = $(this); var mid = btn.data('id'); var name = btn.data('name');
    
    lockAllButtons(name);
    btn.prop('disabled', true).removeClass('btn-disabled-custom').html('<i class="bx bx-loader bx-spin"></i> Đang tạo...');
    
    $.ajax({
        url: 'ajax_gen_link.php', type: 'POST', dataType: 'json', data: { mission_id: mid },
        success: function(res) {
            if (res.status) { 
                window.open(res.url, '_blank'); 
                $('#action-area-' + mid).hide(); 
                $('#form-box-' + mid).fadeIn(); 
                $('#link-btn-' + mid).attr('href', res.url); 
            } else { 
                alert(res.msg); location.reload(); 
            }
        },
        error: function() { alert('Lỗi mạng!'); location.reload(); }
    });
});

$('input[name="reason"]').change(function() { if ($(this).val() == 'Khác') $('#report_note').slideDown(); else $('#report_note').slideUp(); });
function openReport(id) { $('#report_mid').val(id); $('#reportModal').modal('show'); }

// BÁO CÁO / HỦY
function submitReport() {
    var mid = $('#report_mid').val(); var reason = $('input[name="reason"]:checked').val(); var note = $('#report_note').val();
    $.ajax({
        url: 'ajax_report.php', type: 'POST', dataType: 'json', data: { mission_id: mid, reason: reason, note: note },
        success: function(res) {
            if (res.status) {
                alert("Đã hủy và trừ 3 điểm Uy Tín!");
                $('#reportModal').modal('hide'); $('#form-box-' + mid).hide(); $('#action-area-' + mid).fadeIn();
                var btn = $('#btn-do-' + mid); btn.prop('disabled', false).html('<i class="bx bx-play-circle"></i> LÀM NGAY');
                startCooldown(30);
            } else { alert(res.msg); }
        }, error: function() { alert('Lỗi xử lý!'); }
    });
}
</script>
<?php require_once '../includes/footer.php'; ?>
