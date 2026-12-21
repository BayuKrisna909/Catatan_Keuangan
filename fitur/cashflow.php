  <section class="panel">
    <div class="panel-heading"><div><p class="eyebrow">CASH FLOW</p><h2>Arus kas harian</h2></div></div>
    <?php if (!$cashflow): ?><div class="empty">Data cash flow akan muncul setelah kamu mencatat transaksi.</div><?php else: ?>
    <div class="cashflow-list"><?php foreach ($cashflow as $day): ?><div class="cashflow-row"><strong><?= e($day['day']) ?></strong><div class="cashflow-bars"><div class="bar-income" style="width:<?= $incomeTotal > 0 ? min(100, ((float)$day['income'] / $incomeTotal) * 100) : 0 ?>%"></div><div class="bar-expense" style="width:<?= $expenseTotal > 0 ? min(100, ((float)$day['expense'] / $expenseTotal) * 100) : 0 ?>%"></div></div><div class="cashflow-values"><span class="positive">+<?= rupiah($day['income']) ?></span><span class="negative">−<?= rupiah($day['expense']) ?></span></div></div><?php endforeach; ?></div><p class="legend"><span class="dot income"></span> Pemasukan <span class="dot expense"></span> Pengeluaran</p>
    <?php endif; ?>
  </section>
