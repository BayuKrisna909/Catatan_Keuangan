<?php
declare(strict_types=1);
require_once __DIR__ . '/config/app.php';
require_login();

$userId = (int)$_SESSION['user_id'];
$month = date('Y-m');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    require __DIR__ . '/fitur/proses_transaksi.php';

    require __DIR__ . '/fitur/proses_budget.php';
}

$selectedMonth = (string)($_GET['month'] ?? $month);
if (!preg_match('/^\d{4}-\d{2}$/', $selectedMonth)) $selectedMonth = $month;

$stmt = $pdo->prepare("SELECT
    COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) AS income_total,
    COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) AS expense_total
    FROM transactions WHERE user_id = ? AND DATE_FORMAT(transaction_date, '%Y-%m') = ?");
$stmt->execute([$userId, $selectedMonth]);
$totals = $stmt->fetch();
$incomeTotal = (float)$totals['income_total'];
$expenseTotal = (float)$totals['expense_total'];
$balance = $incomeTotal - $expenseTotal;

require __DIR__ . '/fitur/data_budget.php';

require __DIR__ . '/fitur/data_transaksi.php';

require __DIR__ . '/fitur/data_cashflow.php';

$userName = (string)($_SESSION['user_name'] ?? 'Pengguna');
$flash = get_flash();
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Catatan Keuangan Harian</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php"><span class="brand-icon">₿</span> CatatanKeuangan</a>
  <div class="top-user"><span>Halo, <?= e($userName) ?></span><a class="logout" href="logout.php">Keluar</a></div>
</header>
<main class="container">
  <section class="welcome">
    <div><p class="eyebrow">DASHBOARD KEUANGAN</p><h1>Kelola keuanganmu dengan lebih mudah.</h1><p class="muted">Pantau pemasukan, pengeluaran, dan budget bulananmu.</p></div>
    <form method="get" class="month-filter"><label for="month">Periode</label><input type="month" id="month" name="month" value="<?= e($selectedMonth) ?>"><button class="btn btn-dark" type="submit">Tampilkan</button></form>
  </section>

  <?php if ($flash): ?><div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>

  <section class="stats">
    <article class="stat-card"><div class="stat-label">Saldo bulan ini</div><div class="stat-value"><?= rupiah($balance) ?></div><div class="stat-note">Pemasukan dikurangi pengeluaran</div></article>
    <article class="stat-card"><div class="stat-label">Total pemasukan</div><div class="stat-value positive"><?= rupiah($incomeTotal) ?></div><div class="stat-note">Bulan <?= e($selectedMonth) ?></div></article>
    <article class="stat-card"><div class="stat-label">Total pengeluaran</div><div class="stat-value negative"><?= rupiah($expenseTotal) ?></div><div class="stat-note">Bulan <?= e($selectedMonth) ?></div></article>
    <article class="stat-card"><div class="stat-label">Sisa budget</div><div class="stat-value"><?= rupiah($remainingBudget) ?></div><div class="stat-note"><?= $budget > 0 ? number_format($budgetPercent, 1, ',', '.') . '% budget terpakai' : 'Budget belum diatur' ?></div></article>
  </section>

  <section class="content-grid">
<?php require __DIR__ . '/fitur/form_transaksi.php'; ?>
<?php require __DIR__ . '/fitur/form_budget.php'; ?>
  </section>

<?php require __DIR__ . '/fitur/riwayat.php'; ?>

<?php require __DIR__ . '/fitur/cashflow.php'; ?>
  <footer>Catatan Keuangan Harian · Data tersimpan di database MySQL milikmu.</footer>
</main>
</body></html>
