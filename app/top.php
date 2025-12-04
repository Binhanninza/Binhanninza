<?php
require_once '../config/database.php';
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }
require_once '../includes/header.php';
?>

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Vinh danh /</span> Bảng xếp hạng</h4>

        <div class="row">
            <div class="col-md-12">
                <div class="card mb-4 bg-primary text-white overflow-hidden" style="background: linear-gradient(45deg, #696cff, #8592a3);">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="text-white mb-2">🏆 ĐUA TOP ĐẠI GIA</h4>
                            <p class="mb-0 op-8">Phần thưởng hấp dẫn cho Top 3 mỗi tuần!</p>
                        </div>
                        <i class='bx bx-trophy display-3 text-warning'></i>
                    </div>
                </div>

                <div class="card">
                    <h5 class="card-header border-bottom">Top 10 Thành viên xuất sắc</h5>
                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Hạng</th>
                                    <th>Thành viên</th>
                                    <th>Uy Tín</th>
                                    <th>Tổng tài sản</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Lấy top 10 người giàu nhất, lấy thêm cột AVATAR
                                $sql_top = "SELECT username, money, reputation, avatar FROM users ORDER BY money DESC LIMIT 10";
                                $res_top = $conn->query($sql_top);
                                $rank = 1;

                                if ($res_top->num_rows > 0) {
                                    while ($row = $res_top->fetch_assoc()) {
                                        // Icon huy chương
                                        $medal = '';
                                        if($rank == 1) $medal = '🥇';
                                        elseif($rank == 2) $medal = '🥈';
                                        elseif($rank == 3) $medal = '🥉';
                                        else $medal = '<span class="badge bg-label-secondary rounded-pill">'.$rank.'</span>';
                                        
                                        // Xử lý Avatar (nếu lỗi lấy ảnh mặc định)
                                        $avt_show = !empty($row['avatar']) ? $row['avatar'] : '/assets/img/avatars/1.png';
                                        
                                        // Ẩn tên (Vinh***)
                                        $name_show = substr($row['username'], 0, 3) . '***';

                                        echo "<tr>
                                            <td><div class='fs-4'>$medal</div></td>
                                            <td>
                                                <div class='d-flex align-items-center'>
                                                    <div class='avatar avatar-sm me-2'>
                                                        <img src='$avt_show' class='rounded-circle' style='width:100%; height:100%; object-fit:cover;'>
                                                    </div>
                                                    <strong>$name_show</strong>
                                                </div>
                                            </td>
                                            <td><span class='badge bg-label-warning'>{$row['reputation']} UT</span></td>
                                            <td class='fw-bold text-success'>".number_format($row['money'])." đ</td>
                                        </tr>";
                                        $rank++;
                                    }
                                } else {
                                    echo "<tr><td colspan='4' class='text-center py-4'>Chưa có dữ liệu</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php require_once '../includes/footer.php'; ?>
