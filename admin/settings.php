<?php
require_once '../config/database.php';
require_once 'header.php';

// XỬ LÝ LƯU CẤU HÌNH
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_settings'])) {
    $site_name = trim($_POST['site_name']);
    $site_title = trim($_POST['site_title']);
    $site_desc = trim($_POST['site_description']);
    $site_keys = trim($_POST['site_keywords']);
    $min_withdraw = (int)$_POST['min_withdraw'];
    $tele_support = trim($_POST['tele_support']);
    $maintenance = isset($_POST['maintenance_mode']) ? 1 : 0;

    $stmt = $conn->prepare("UPDATE settings SET site_name=?, site_title=?, site_description=?, site_keywords=?, min_withdraw=?, tele_support=?, maintenance_mode=? WHERE id=1");
    $stmt->bind_param("ssssisi", $site_name, $site_title, $site_desc, $site_keys, $min_withdraw, $tele_support, $maintenance);

    if ($stmt->execute()) {
        echo "<script>alert('Đã lưu cấu hình hệ thống!'); window.location.href='settings.php';</script>";
    } else {
        echo "<script>alert('Lỗi: " . $conn->error . "');</script>";
    }
}
?>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Hệ thống /</span> Cài đặt chung</h4>

        <div class="row">
            <div class="col-md-12">
                <div class="card mb-4">
                    <h5 class="card-header">Cấu hình Website</h5>
                    <div class="card-body">
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Tên Website (Brand Name)</label>
                                        <input type="text" class="form-control" name="site_name" value="<?php echo htmlspecialchars($CMS['site_name']); ?>" required>
                                        <div class="form-text">Hiển thị ở Menu, Footer, Tiêu đề...</div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Link Hỗ trợ (Telegram)</label>
                                        <input type="text" class="form-control" name="tele_support" value="<?php echo htmlspecialchars($CMS['tele_support']); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-danger">Min Rút Tiền (VNĐ)</label>
                                        <input type="number" class="form-control" name="min_withdraw" value="<?php echo $CMS['min_withdraw']; ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check form-switch mb-2">
                                            <input class="form-check-input" type="checkbox" name="maintenance_mode" id="maintenance_mode" <?php echo ($CMS['maintenance_mode'] == 1) ? 'checked' : ''; ?>>
                                            <label class="form-check-label fw-bold text-warning" for="maintenance_mode">Bật chế độ BẢO TRÌ</label>
                                        </div>
                                        <div class="form-text">Khi bật, chỉ có Admin mới vào được web. User sẽ thấy thông báo bảo trì.</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Tiêu đề trang (Title SEO)</label>
                                        <input type="text" class="form-control" name="site_title" value="<?php echo htmlspecialchars($CMS['site_title']); ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Mô tả (Description)</label>
                                        <textarea class="form-control" name="site_description" rows="3"><?php echo htmlspecialchars($CMS['site_description']); ?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Từ khóa (Keywords)</label>
                                        <textarea class="form-control" name="site_keywords" rows="3"><?php echo htmlspecialchars($CMS['site_keywords']); ?></textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <button type="submit" name="save_settings" class="btn btn-primary me-2">Lưu Cấu Hình</button>
                                <button type="reset" class="btn btn-outline-secondary">Nhập lại</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
