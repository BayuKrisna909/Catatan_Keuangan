    <article class="panel">
      <div class="panel-heading"><div><p class="eyebrow">PERENCANAAN</p><h2>Budget bulanan</h2></div></div>
      <form method="post" class="budget-form">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="save_budget">
        <label>Bulan<input type="month" name="budget_month" value="<?= e($selectedMonth) ?>" required></label>
        <label>Budget (Rp)<input type="number" name="budget_amount" min="0" step="1" value="<?= e((string)$budget) ?>" placeholder="2000000" required></label>
        <button class="btn btn-dark" type="submit">Simpan budget</button>
      </form>
      <div class="budget-summary"><div><span>Terpakai</span><strong><?= rupiah($expenseTotal) ?></strong></div><div><span>Anggaran</span><strong><?= rupiah($budget) ?></strong></div></div>
      <div class="progress"><span style="width:<?= $budgetPercent ?>%"></span></div>
      <p class="muted small"><?= $budget > 0 ? number_format($budgetPercent, 1, ',', '.') . '% dari budget digunakan.' : 'Atur budget untuk melihat progres penggunaan.' ?></p>
    </article>
