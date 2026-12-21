<?php
declare(strict_types=1);
require_once __DIR__ . '/config/app.php';
if (!empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = 'Isi nama dan email yang valid. Password minimal 8 karakter.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Email sudah terdaftar. Silakan login.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
            $stmt->execute([$name, $email, $hash]);
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$pdo->lastInsertId();
            $_SESSION['user_name'] = $name;
            header('Location: index.php'); exit;
        }
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Daftar - Catatan Keuangan</title><link rel="stylesheet" href="assets/style.css"></head><body class="auth-body">
<div class="auth-card"><a class="brand" href="register.php"><span class="brand-icon">₿</span> CatatanKeuangan</a><p class="eyebrow">MULAI ATUR KEUANGAN</p><h1>Buat akun baru</h1><p class="muted">Daftar untuk menyimpan transaksi pribadimu.</p>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="auth-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Nama<input type="text" name="name" maxlength="100" placeholder="Nama kamu" required></label><label>Email<input type="email" name="email" placeholder="nama@email.com" required></label><label>Password<input type="password" name="password" minlength="8" placeholder="Minimal 8 karakter" required></label><button class="btn btn-primary" type="submit">Daftar</button></form>
<p class="auth-switch">Sudah punya akun? <a href="login.php">Login</a></p></div></body></html>
