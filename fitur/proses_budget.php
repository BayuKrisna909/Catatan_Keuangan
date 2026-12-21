<?php
    if ($action === 'save_budget') {
        $budgetAmount = filter_var($_POST['budget_amount'] ?? null, FILTER_VALIDATE_FLOAT);
        $budgetMonth = (string)($_POST['budget_month'] ?? $month);
        if ($budgetAmount === false || $budgetAmount < 0 || !preg_match('/^\d{4}-\d{2}$/', $budgetMonth)) {
            set_flash('Nominal atau bulan budget tidak valid.', 'error');
        } else {
            $stmt = $pdo->prepare('INSERT INTO budgets (user_id, budget_month, amount) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE amount = VALUES(amount)');
            $stmt->execute([$userId, $budgetMonth, $budgetAmount]);
            set_flash('Budget berhasil diperbarui.');
        }
        header('Location: index.php'); exit;
    }
