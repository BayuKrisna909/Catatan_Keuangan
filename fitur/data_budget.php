<?php
$stmt = $pdo->prepare('SELECT amount FROM budgets WHERE user_id = ? AND budget_month = ?');
$stmt->execute([$userId, $selectedMonth]);
$budget = (float)($stmt->fetchColumn() ?: 0);
$budgetPercent = $budget > 0 ? min(100, ($expenseTotal / $budget) * 100) : 0;
$remainingBudget = $budget - $expenseTotal;

