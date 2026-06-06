<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: ../dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once '../config/database.php';

    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'Email dan password harus diisi.';
    } else {
        $stmt = $pdo->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_name']  = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            header('Location: ../dashboard.php');
            exit;
        } else {
            $error = 'Email atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sistem Manajemen Menu Kantin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="/Kantin/assets/css/neubrutalism.css" rel="stylesheet">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">

        <!-- Header -->
        <div class="auth-header">
            <div style="font-size: 3rem;"><i class="bi bi-shop"></i></div>
            <h2>Login Penjual</h2>
            <p>Sistem Manajemen Menu Kantin</p>
        </div>

        <!-- Body -->
        <div class="auth-body">
            <?php if ($error): ?>
                <div class="alert-neu alert-neu-danger">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group-neu">
                    <label class="label-neu" for="email">Email</label>
                    <input class="input-neu" type="email" id="email" name="email"
                           placeholder="penjual@kantin.com" required
                           value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                </div>

                <div class="form-group-neu">
                    <label class="label-neu" for="password">Password</label>
                    <input class="input-neu" type="password" id="password" name="password"
                           placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-neu btn-neu-primary" style="width:100%; justify-content:center; padding:14px;">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk
                </button>
            </form>

            <div style="margin-top:20px; border:3px solid #14142B; background:#FBDD00; padding:13px 16px; font-size:0.85rem; font-weight:600; line-height:1.8;">
                <strong><i class="bi bi-person-badge"></i> Akun Testing:</strong><br>
                Email: penjuala@kantin.com<br>
                Password: password123
            </div>
        </div>

        <!-- Footer -->
        <div class="auth-footer">
            Belum punya akun? <a href="register.php">Daftar di sini</a>
        </div>

    </div>
</div>
</body>
</html>
