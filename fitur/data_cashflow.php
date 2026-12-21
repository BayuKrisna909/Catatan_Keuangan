<?php
$stmt = $pdo->prepare("SELECT DATE_FORMAT(MIN(transaction_date), '%d') AS day,
    COALESCE(SUM(CASE WHEN type='income' THEN amount ELSE 0 END),0) AS income,
    COALESCE(SUM(CASE WHEN type='expense' THEN amount ELSE 0 END),0) AS expense
    FROM transactions WHERE user_id = ? AND DATE_FORMAT(transaction_date, '%Y-%m') = ?
    GROUP BY DATE(transaction_date) ORDER BY DATE(transaction_date)");
$stmt->execute([$userId, $selectedMonth]);
$cashflow = $stmt->fetchAll();

