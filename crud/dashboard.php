<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require 'database.php';
require 'functions.php';
requireLogin();

$isAdmin = ($_SESSION['role'] === 'admin');
$uid     = $_SESSION['user_id'];


if ($isAdmin) {
    $totalSales  = $pdo->query("SELECT COALESCE(SUM(total),0) FROM transactions")->fetchColumn();
    $totalOrders = $pdo->query("SELECT COUNT(*) FROM transactions")->fetchColumn();
    $totalUsers  = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $todaySales  = $pdo->query("SELECT COALESCE(SUM(total),0) FROM transactions WHERE DATE(created_at)=CURDATE()")->fetchColumn();
} else {
    $stmt = $pdo->prepare("SELECT COALESCE(SUM(total),0) FROM transactions WHERE user_id=?");
    $stmt->execute([$uid]); $totalSales = $stmt->fetchColumn();
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM transactions WHERE user_id=?");
    $stmt->execute([$uid]); $totalOrders = $stmt->fetchColumn();
    $totalUsers = null;
    $stmt = $pdo->prepare("SELECT COALESCE(SUM(total),0) FROM transactions WHERE user_id=? AND DATE(created_at)=CURDATE()");
    $stmt->execute([$uid]); $todaySales = $stmt->fetchColumn();
}

// Recent 5 transactions
if ($isAdmin) {
    $recent = $pdo->query("SELECT t.*, u.name AS cashier FROM transactions t JOIN users u ON t.user_id=u.id ORDER BY t.created_at DESC LIMIT 5")->fetchAll();
} else {
    $stmt = $pdo->prepare("SELECT t.*, u.name AS cashier FROM transactions t JOIN users u ON t.user_id=u.id WHERE t.user_id=? ORDER BY t.created_at DESC LIMIT 5");
    $stmt->execute([$uid]); $recent = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — POSPro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require 'navbar.php'; ?>
<div class="container">

    <?php if (!empty($_COOKIE['last_login'])): ?>
    <div class="last-login-bar">
        🕐 Last login: <?= e($_COOKIE['last_login']) ?>
    </div>
    <?php endif; ?>

    <div class="page-header">
        <div>
            <h1>Dashboard</h1>
            <p>Hello, <?= e($_SESSION['name']) ?>! Here's your overview.</p>
        </div>
        <a href="create.php" class="btn btn-primary">+ New Sale</a>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon purple">💰</div>
            <div class="stat-info">
                <div class="stat-label">Total Sales</div>
                <div class="stat-value"><?= peso($totalSales) ?></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">🧾</div>
            <div class="stat-info">
                <div class="stat-label">Total Orders</div>
                <div class="stat-value"><?= number_format($totalOrders) ?></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon amber">📅</div>
            <div class="stat-info">
                <div class="stat-label">Today's Sales</div>
                <div class="stat-value"><?= peso($todaySales) ?></div>
            </div>
        </div>
        <?php if ($isAdmin): ?>
        <div class="stat-card">
            <div class="stat-icon red">👥</div>
            <div class="stat-info">
                <div class="stat-label">Total Users</div>
                <div class="stat-value"><?= number_format($totalUsers) ?></div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="page-header" style="margin-bottom:0.75rem;">
        <h1 style="font-size:1.1rem;">Recent Transactions</h1>
        <a href="read.php" class="btn btn-ghost btn-sm">View all &rarr;</a>
    </div>

    <?php if (empty($recent)): ?>
    <div class="empty-state">
        <span class="icon">🧾</span>
        <p>No transactions yet.</p>
        <a href="create.php" class="btn btn-primary">Record First Sale</a>
    </div>
    <?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item</th>
                    <th>Category</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <?php if ($isAdmin): ?><th>Cashier</th><?php endif; ?>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($recent as $row): ?>
            <tr>
                <td class="cell-id">#<?= $row['id'] ?></td>
                <td class="cell-name"><?= e($row['item']) ?></td>
                <td><span style="font-size:0.78rem;color:var(--text-mid)"><?= e($row['category']) ?></span></td>
                <td><?= $row['qty'] ?></td>
                <td class="cell-total"><?= peso($row['total']) ?></td>
                <?php if ($isAdmin): ?><td style="color:var(--text-mid);font-size:0.82rem;"><?= e($row['cashier']) ?></td><?php endif; ?>
                <td style="color:var(--muted);font-size:0.8rem;"><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

</div>
</body>
</html>