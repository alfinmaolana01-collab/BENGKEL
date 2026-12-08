<?php
require_once 'koneksi.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Pesan error dikirim dari proses_login.php lewat session
$error = $_SESSION['login_error'] ?? '';
$username_lama = $_SESSION['login_username'] ?? '';
unset($_SESSION['login_error'], $_SESSION['login_username']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Bengkel Jaya Motor</title>
    <link href="assets/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; display: flex; align-items: center; justify-content: center;
               background: linear-gradient(135deg, #212529 0%, #ff8c00 100%); }
        .kartu { width: 100%; max-width: 420px; }
        .btn-login { background: #ff8c00; border-color: #ff8c00; color: #212529; font-weight: 600; }
        .btn-login:hover { background: #e07b00; border-color: #e07b00; color: #212529; }
    </style>
</head>
<body>
<div class="card kartu shadow">
    <div class="card-body p-4">
        <h3 class="text-center text-dark mb-1">Login Page</h3>
        <p class="text-center text-muted mb-4">Bengkel Jaya Motor</p>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="login/proses_login.php" autocomplete="off">
            <div class="mb-3">
                <label class="form-label" for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" value="<?= e($username_lama) ?>" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-login w-100">Login</button>
        </form>
    </div>
</div>
</body>
</html>