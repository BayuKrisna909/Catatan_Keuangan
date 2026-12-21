<?php
declare(strict_types=1);
require_once __DIR__ . '/config/app.php';
if (!empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $stmt = $pdo->prepare('SELECT id, name, email, password_hash FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['user_name'] = $user['name'];
        header('Location: index.php'); exit;
    }
    $error = 'Email atau password tidak sesuai.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login - Catatan Keuangan</title><link rel="stylesheet" href="assets/style.css"></head><body class="auth-body">
<div class="auth-card"><a class="brand" href="login.php"><span class="brand-icon">₿</span> CatatanKeuangan</a><p class="eyebrow">SELAMAT DATANG KEMBALI</p><h1>Login akunmu</h1><p class="muted">Masuk untuk melihat catatan keuanganmu.</p>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="auth-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Email<input type="email" name="email" placeholder="nama@email.com" required></label><label>Password<input type="password" name="password" placeholder="Masukkan password" required></label><button class="btn btn-primary" type="submit">Login</button></form>
<p class="auth-switch">Belum punya akun? <a href="register.php">Daftar sekarang</a></p></div></body></html>
