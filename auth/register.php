<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: ../dashboard.php');
    exit;
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once '../config/database.php';

    $name             = trim($_POST['name']);
    $email            = trim($_POST['email']);
    $password         = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'Semua field harus diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif ($password !== $confirm_password) {
        $error = 'Konfirmasi password tidak cocok.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Email sudah terdaftar.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            if ($stmt->execute([$name, $email, $hash])) {
                $success = 'Registrasi berhasil! Silakan login.';
            } else {
                $error = 'Terjadi kesalahan, coba lagi.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Sistem Manajemen Menu Kantin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="/Kantin/assets/css/neubrutalism.css" rel="stylesheet">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">

        <div class="auth-header">
            <div style="font-size: 3rem;"><i class="bi bi-person-plus-fill"></i></div>
            <h2>Daftar Akun</h2>
            <p>Buat akun penjual baru</p>
        </div>

        <div class="auth-body">
            <?php if ($error): ?>
                <div class="alert-neu alert-neu-danger">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert-neu alert-neu-success">
                    <i class="bi bi-check-circle-fill"></i>
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group-neu">
                    <label class="label-neu" for="name">Nama Lengkap</label>
                    <input class="input-neu" type="text" id="name" name="name" required
                           placeholder="Nama penjual..."
                           value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>">
                </div>

                <div class="form-group-neu">
                    <label class="label-neu" for="email">Email</label>
                    <input class="input-neu" type="email" id="email" name="email" required
                           placeholder="email@kantin.com"
                           value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                </div>

                <div class="form-group-neu">
                    <label class="label-neu" for="password">Password</label>
                    <input class="input-neu" type="password" id="password" name="password"
                           placeholder="Min. 6 karakter" required>
                </div>

                <div class="form-group-neu">
                    <label class="label-neu" for="confirm_password">Konfirmasi Password</label>
                    <input class="input-neu" type="password" id="confirm_password" name="confirm_password"
                           placeholder="Ulangi password" required>
                </div>

                <button type="submit" class="btn-neu btn-neu-primary" style="width:100%; justify-content:center; padding:14px;">
                    <i class="bi bi-person-check"></i> Daftar Sekarang
                </button>
            </form>
        </div>

        <div class="auth-footer">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </div>

    </div>
</div>
</body>
</html>
