
<link rel="stylesheet" href="/public/assets/css/profile.css?v=<?= time() ?>" />
<aside class="profile-sidebar">
    <div class="profile-avatar">
        <img src="/public/assets/images/avt.png" alt="Avatar" class="avatar-img" />
        <h3 class="user-name"><?= htmlspecialchars($_SESSION['user_fullname'] ?? 'Khách hàng') ?></h3>
        <p class="user-email"><?= htmlspecialchars($_SESSION['user_email'] ?? '') ?></p>
    </div>

    <nav class="profile-menu">
        <a href="/profile/index" class="menu-item <?= (isset($active_tab) && $active_tab == 'info') ? 'active' : '' ?>">
            <span>Thông tin cá nhân</span>
        </a>
        <a href="/profile/orders" class="menu-item <?= (isset($active_tab) && $active_tab == 'orders') ? 'active' : '' ?>">
            <span>Đơn hàng của tôi</span>
        </a>
        <a href="/profile/refunds" class="menu-item <?= (isset($active_tab) && $active_tab == 'refunds') ? 'active' : '' ?>">
            <span>Hoàn tiền / Trả hàng</span>
        </a>
        <a href="/profile/vouchers" class="menu-item <?= (isset($active_tab) && $active_tab == 'vouchers') ? 'active' : '' ?>">
            <span>Mã giảm giá</span>
        </a>

        <a href="/profile/addresses" class="menu-item <?= (isset($active_tab) && $active_tab == 'addresses') ? 'active' : '' ?>">
            <span>Địa chỉ giao hàng</span>
        </a>
        
        <a href="/profile/password" class="menu-item <?= (isset($active_tab) && $active_tab == 'password') ? 'active' : '' ?>">
            <span>Đổi mật khẩu</span>
        </a>
        <a href="/account/logout" id="logout-btn" class="menu-item text-danger">
            <span>Đăng xuất</span>
        </a>
    </nav>
</aside>