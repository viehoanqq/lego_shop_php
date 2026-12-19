<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="<?= htmlspecialchars(app_url(''), ENT_QUOTES, 'UTF-8') ?>">
    <script>
        window.appUrl = function (path) {
            const base = document.querySelector('base');
            const value = String(path);
            const basePath = new URL(base.href).pathname;
            if (value.startsWith(basePath)) return value;
            const target = new URL(value.replace(/^\/+/, ''), base.href);
            return target.pathname + target.search + target.hash;
        };
    </script>
    <title>Admin Login - LEGO World Store</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="public/assets/vendor/fontawesome/css/all.min.css" />
    <link rel="stylesheet" href="public/assets/css/admin.css">
</head>
<body class="admin-body">

<div class="login-admin-wrapper">
    <div class="login-admin-header">
        <img src="public/assets/images/logo.png" class="admin-logo" alt="LEGO Logo">
        <h2>ADMIN PANEL</h2>
        <p>Control panel login</p>
    </div>

    <div class="login-admin-form">
        <?php if(isset($error)): ?>
            <p style="color: #ff6b6b; font-size: 13px; text-align: center; margin-bottom: 20px;">
                <i class="fa-solid fa-circle-exclamation"></i> <?= $error ?>
            </p>
        <?php endif; ?>

        <form action="admin/login" method="POST">
            <div class="admin-form-group">
                <i class="fa-solid fa-user"></i>
                <input type="text" name="username" placeholder="admin" required autocomplete="off">
            </div>
            
            <div class="admin-form-group">
                <i class="fa-solid fa-key"></i>
                <input type="password" name="password" placeholder="••••••••••••" required>
            </div>

            <button type="submit" class="btn-admin-login">Login</button>
        </form>
    </div>

    <div class="ocean">
        <div class="wave"></div>
        <div class="wave"></div>
    </div>
</div>

</body>
</html>