<?php include 'app/views/templates/header.php'; ?>
<main>
    <div class="profile-container">
        <?php if (isset($user)): ?>
            <div class="profile-header">
                <div class="profile-cover"></div>
                <div class="profile-avatar-container">
                    <img class="profile-avatar"
                        src="<?php echo isset($user->anhDaiDien) && !empty($user->anhDaiDien) ? $user->anhDaiDien : '/DA_ADMIN_TEST/app/uploads/users/default.png'; ?>"
                        alt="Ảnh đại diện của <?php echo htmlspecialchars($user->hoTen); ?>">
                </div>
                <h1 class="profile-name"><?php echo htmlspecialchars($user->hoTen); ?></h1>
                <div class="profile-stats">
                    <div class="profile-stat">
                        <span class="stat-value"><?php echo htmlspecialchars($user->diemTichLuy); ?></span>
                        <span class="stat-label">Điểm tích lũy</span>
                    </div>
                </div>
            </div>

            <div class="profile-content">
                <div class="profile-section info-section">
                    <div class="section-header">
                        <h2>Thông tin cá nhân</h2>
                        <div class="profile-actions">
                            <a href="/DA_ADMIN_TEST/account/edit" class="btn-edit">
                                <i class="fas fa-edit"></i> Chỉnh sửa
                            </a>
                            <a href="/DA_ADMIN_TEST/account/changePassword" class="btn-password">
                                <i class="fas fa-key"></i> Đổi mật khẩu
                            </a>
                        </div>
                    </div>
                    <div class="info-content">
                        <div class="info-item">
                            <div class="info-icon"><i class="fas fa-calendar-alt"></i></div>
                            <div class="info-data">
                                <span class="info-label">Ngày sinh</span>
                                <span class="info-value"><?php echo htmlspecialchars($user->ngaySinh); ?></span>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                            <div class="info-data">
                                <span class="info-label">Địa chỉ</span>
                                <span class="info-value"><?php echo htmlspecialchars($user->diaChi); ?></span>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon"><i class="fas fa-envelope"></i></div>
                            <div class="info-data">
                                <span class="info-label">Email</span>
                                <span class="info-value"><?php echo htmlspecialchars($user->email); ?></span>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon"><i class="fas fa-phone"></i></div>
                            <div class="info-data">
                                <span class="info-label">Số điện thoại</span>
                                <span class="info-value"><?php echo htmlspecialchars($user->soDienThoai); ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="profile-section transaction-section">
                    <h2>Lịch sử giao dịch</h2>
                    <?php if (isset($transactions) && count($transactions) > 0): ?>
                        <table class="transaction-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Người nhận</th>
                                    <th>Ngày đặt</th>
                                    <th>Hình thức</th>
                                    <th>TT đơn hàng</th>
                                    <th>TT thanh toán</th>
                                    <th>Tổng tiền</th>
                                    <th>Mã vận đơn</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($transactions as $transaction): ?>
                                    <tr>
                                        <!-- ID (order_id) -->
                                        <td>#<?php echo htmlspecialchars($transaction->order_id); ?></td>

                                        <!-- Người nhận -->
                                        <td><?php echo htmlspecialchars($transaction->nguoiNhan ?? ''); ?></td>

                                        <!-- Ngày đặt -->
                                        <td><?php echo htmlspecialchars($transaction->order_date); ?></td>

                                        <!-- Hình thức (phuongThucThanhToan) -->
                                        <td>
                                            <?php
                                            echo !empty($transaction->phuongThucThanhToan)
                                                ? htmlspecialchars($transaction->phuongThucThanhToan)
                                                : 'Offline';
                                            ?>
                                        </td>

                                        <!-- TT đơn hàng (trangThaiDonHang) -->
                                        <td>
                                            <span class="bg-trangthai"><?php echo htmlspecialchars($transaction->trangThaiDonHang ?? 'Chưa xác định'); ?></span>
                                        </td>

                                        <!-- TT thanh toán (trangThaiThanhToan) -->
                                        <td>
                                            <span class="bg-trangthai"><?php echo htmlspecialchars($transaction->trangThaiThanhToan ?? 'Chưa thanh toán'); ?></span>
                                        </td>

                                        <!-- Tổng tiền (total_amount) -->
                                        <td><?php echo number_format($transaction->total_amount, 0, ',', '.'); ?> VNĐ</td>

                                        <!-- Mã vận đơn (maVanDon) -->
                                        <td><span class="bg-vandon"><?php echo htmlspecialchars($transaction->maVanDon ?? ''); ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-icon"><i class="fas fa-shopping-cart"></i></div>
                            <p>Hiện chưa có giao dịch nào.</p>
                            <a href="/DA_ADMIN_TEST/Shop" class="btn-shop">Mua sắm ngay</a>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        <?php endif; ?>
    </div>
</main>

<style>
    /* CSS Variables for consistent theming */
    :root {
        --primary-color: #4a6cf7;
        --secondary-color: #6c757d;
        --success-color: #28a745;
        --warning-color: #ffc107;
        --danger-color: #dc3545;
        --info-color: #17a2b8;
        --light-color: #f8f9fa;
        --dark-color: #343a40;
        --background-color: #f8f9fc;
        --card-background: #ffffff;
        --text-color: #495057;
        --border-color: #e9ecef;
        --border-radius: 10px;
        --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        --transition: all 0.3s ease;
    }

    /* Main Container Styles */
    .profile-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    /* Profile Header Styles */
    .profile-header {
        position: relative;
        background-color: var(--card-background);
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding-bottom: 20px;
        margin-bottom: 30px;
        text-align: center;
    }

    .profile-cover {
        height: 200px;
        background: linear-gradient(135deg, #20B2AA 0%,rgb(66, 209, 201) 100%);
        border-radius: var(--border-radius) var(--border-radius) 0 0;
        opacity: 50%;
    }

    .profile-avatar-container {
        position: relative;
        margin-top: -75px;
        margin-bottom: 15px;
    }

    .profile-avatar {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        border: 5px solid var(--card-background);
        object-fit: cover;
        box-shadow: var(--box-shadow);
    }

    .profile-name {
        font-size: 24px;
        font-weight: 700;
        color: var(--dark-color);
        margin-bottom: 10px;
    }

    .profile-stats {
        display: flex;
        justify-content: center;
        margin-top: 15px;
    }

    .profile-stat {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .stat-value {
        font-size: 22px;
        font-weight: 700;
        color: var(--primary-color);
    }

    .stat-label {
        font-size: 14px;
        color: var(--secondary-color);
    }

    /* Profile Content Styles */
    .profile-content {
        display: grid;
        grid-template-columns: 1fr;
        gap: 30px;
    }

    @media (min-width: 768px) {
        .profile-content {
            grid-template-columns: 1fr 1fr;
        }
    }

    .profile-section {
        background-color: var(--card-background);
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding: 25px;
        height: fit-content;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid var(--border-color);
    }

    .section-header h2 {
        font-size: 18px;
        font-weight: 600;
        color: var(--dark-color);
        margin: 0;
    }

    /* Profile Info Styles */
    .info-content {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .info-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        background-color: rgba(74, 108, 247, 0.1);
        color: #20B2AA;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .info-data {
        display: flex;
        flex-direction: column;
    }

    .info-label {
        font-size: 13px;
        color: var(--secondary-color);
    }

    .info-value {
        font-size: 15px;
        font-weight: 500;
        color: var(--text-color);
    }

    /* Transaction Styles */
    .transaction-section {
        grid-column: 1 / -1;
    }

    .transaction-list {
        display: grid;
        gap: 20px;
    }

    .transaction-card {
        background-color: var(--card-background);
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius);
        padding: 15px;
        transition: var(--transition);
    }

    .transaction-card:hover {
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.08);
        transform: translateY(-2px);
    }

    .transaction-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }

    .transaction-id .label {
        font-size: 13px;
        color: var(--secondary-color);
        margin-right: 5px;
    }

    .transaction-id .value {
        font-weight: 600;
        color: var(--dark-color);
    }

    .transaction-status {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .transaction-status.đang-xử-lý,
    .transaction-status.processing {
        background-color: rgba(255, 193, 7, 0.1);
        color: var(--warning-color);
    }

    .transaction-status.hoàn-thành,
    .transaction-status.completed {
        background-color: rgba(40, 167, 69, 0.1);
        color: var(--success-color);
    }

    .transaction-status.đã-hủy,
    .transaction-status.cancelled {
        background-color: rgba(220, 53, 69, 0.1);
        color: var(--danger-color);
    }

    .transaction-details {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 15px;
    }

    .transaction-detail {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
    }

    .transaction-detail i {
        color: var(--secondary-color);
    }

    .transaction-actions {
        display: flex;
        justify-content: flex-end;
    }

    /* Button Styles */
    .btn-edit,
    .btn-password,
    .btn-view,
    .btn-shop {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 8px 15px;
        border-radius: 5px;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        transition: var(--transition);
        cursor: pointer;
    }

    .btn-edit {
        background-color: var(--primary-color);
        color: white;
        margin-right: 10px;
    }

    .btn-edit:hover {
        background-color: #3a5bd9;
    }

    .btn-password {
        background-color: var(--secondary-color);
        color: white;
    }

    .btn-password:hover {
        background-color: #5a6268;
    }

    .btn-view {
        background-color: var(--info-color);
        color: white;
    }

    .btn-view:hover {
        background-color: #138496;
    }

    .btn-shop {
        background-color: var(--primary-color);
        color: white;
        margin-top: 15px;
    }

    .btn-shop:hover {
        background-color: #3a5bd9;
    }

    /* Empty State Styles */
    .empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 40px 20px;
        text-align: center;
    }

    .empty-icon {
        font-size: 40px;
        color: var(--secondary-color);
        margin-bottom: 15px;
        opacity: 0.5;
    }

    .empty-state p {
        color: var(--secondary-color);
        margin-bottom: 20px;
    }

    /* Responsive Adjustments */
    @media (max-width: 767px) {
        .profile-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .btn-edit,
        .btn-password {
            width: 100%;
            justify-content: center;
            margin-right: 0;
        }

        .transaction-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }

        .transaction-status {
            align-self: flex-start;
        }
    }
    .transaction-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.transaction-table th,
.transaction-table td {
    border: 1px solid #ddd;
    padding: 8px 12px;
    text-align: left;
    vertical-align: middle;
}

.transaction-table th {
    background-color: #20B2AA;
    font-weight: 600;
    color:rgb(0, 0, 0);
}

.transaction-table tr:nth-child(even) {
    background-color: #fdfdfd;
}

.transaction-table td {
    color: #495057;
}

.transaction-table .status {
    font-weight: 600;
    text-transform: uppercase;
    padding: 4px 8px;
    border-radius: 4px;
}

/* Màu sắc minh họa cho cột trạng thái */
.transaction-table .status.processing {
    background-color: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

.transaction-table .status.completed {
    background-color: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.transaction-table .status.cancelled {
    background-color: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}
.bg-trangthai{
    background-color:rgb(64, 166, 234);
    color: white;
    padding: 5px 10px;
    border-radius: 5px;
    font-weight: bold;
}
.bg-vandon{
    background-color:rgb(30, 226, 82);
    color: white;
    padding: 5px 10px;
    border-radius: 5px;
    font-weight: bold;
}
</style>

<?php include 'app/views/templates/footer.php'; ?>