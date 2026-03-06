<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require 'database.php';
require 'functions.php';
requireLogin();

$isAdmin = ($_SESSION['role'] === 'admin');
$uid     = $_SESSION['user_id'];


$search  = trim($_GET['search'] ?? '');


$perPage = 8;
$page    = max(1, (int)($_GET['page'] ?? 1));
$offset  = ($page - 1) * $perPage;


$where  = $isAdmin ? "WHERE 1=1" : "WHERE t.user_id = $uid";
$params = [];

if ($search !== '') {
    $where   .= " AND (t.item LIKE ? OR t.category LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM transactions t $where");
$countStmt->execute($params);
$totalRows  = (int)$countStmt->fetchColumn();
$totalPages = (int)ceil($totalRows / $perPage);

$dataStmt = $pdo->prepare(
    "SELECT t.*, u.name AS cashier
     FROM transactions t
     JOIN users u ON t.user_id = u.id
     $where
     ORDER BY t.created_at DESC
     LIMIT $perPage OFFSET $offset"
);
$dataStmt->execute($params);
$rows = $dataStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transactions — POSPro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require 'navbar.php'; ?>
<div class="container">

    <div class="page-header">
        <div>
            <h1>Transactions</h1>
            <p><?= number_format($totalRows) ?> record<?= $totalRows !== 1 ? 's' : '' ?> found<?= $search ? " for &ldquo;".e($search)."&rdquo;" : '' ?>.</p>
        </div>
        <a href="create.php" class="btn btn-primary">+ New Sale</a>
    </div>

    <?php if (!empty($_GET['created'])): ?>
    <div class="alert alert-success">✔ Transaction recorded successfully.</div>
    <?php endif; ?>
    <?php if (!empty($_GET['updated'])): ?>
    <div class="alert alert-success">✔ Transaction updated successfully.</div>
    <?php endif; ?>
    <?php if (!empty($_GET['deleted'])): ?>
    <div class="alert alert-info">🗑 Transaction deleted.</div>
    <?php endif; ?>

    <div class="toolbar">
        <form method="get" style="display:flex;gap:0.5rem;align-items:center;flex:1;max-width:380px;">
            <div class="search-box" style="flex:1;max-width:100%;">
                <span class="search-icon">🔍</span>
                <input type="text" name="search" placeholder="Search item or category…" value="<?= e($search) ?>">
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Search</button>
            <?php if ($search): ?><a href="read.php" class="btn btn-ghost btn-sm">Clear</a><?php endif; ?>
        </form>
    </div>

    <?php if (empty($rows)): ?>
    <div class="empty-state">
        <span class="icon">🧾</span>
        <p><?= $search ? "No transactions match your search." : "No transactions yet." ?></p>
        <a href="create.php" class="btn btn-primary">Add First Sale</a>
    </div>
    <?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <?php if ($isAdmin): ?><th>Cashier</th><?php endif; ?>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
            <tr>
                <td class="cell-id">#<?= $row['id'] ?></td>
                <td class="cell-name"><?= e($row['item']) ?></td>
                <td style="font-size:0.8rem;color:var(--text-mid)"><?= e($row['category']) ?></td>
                <td class="cell-price"><?= peso($row['price']) ?></td>
                <td><?= $row['qty'] ?></td>
                <td class="cell-total"><?= peso($row['total']) ?></td>
                <?php if ($isAdmin): ?>
                <td style="font-size:0.8rem;color:var(--text-mid)"><?= e($row['cashier']) ?></td>
                <?php endif; ?>
                <td style="font-size:0.78rem;color:var(--muted);white-space:nowrap"><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                <td>
                    <?php $canEdit = ($isAdmin || $row['user_id'] == $uid); ?>
                    <?php if ($canEdit): ?>
                    <div class="td-actions">
                        <a href="update.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success">Edit</a>
                        <a href="delete.php?id=<?= $row['id'] ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Delete this transaction? This cannot be undone.')">Delete</a>
                    </div>
                    <?php else: ?>
                    <span style="font-size:0.75rem;color:var(--muted)">—</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <span>Page <?= $page ?> of <?= $totalPages ?></span>
            <div class="pagination-links">
                <?php
                $qs = $search ? "&search=".urlencode($search) : '';
                ?>
                <a href="?page=1<?= $qs ?>"         class="page-btn <?= $page <= 1 ? 'disabled' : '' ?>">&laquo;</a>
                <a href="?page=<?= $page-1 ?><?= $qs ?>" class="page-btn <?= $page <= 1 ? 'disabled' : '' ?>">&lsaquo;</a>
                <?php for ($i = max(1,$page-2); $i <= min($totalPages,$page+2); $i++): ?>
                <a href="?page=<?= $i ?><?= $qs ?>" class="page-btn <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
                <?php endfor; ?>
                <a href="?page=<?= $page+1 ?><?= $qs ?>" class="page-btn <?= $page >= $totalPages ? 'disabled' : '' ?>">&rsaquo;</a>
                <a href="?page=<?= $totalPages ?><?= $qs ?>" class="page-btn <?= $page >= $totalPages ? 'disabled' : '' ?>">&raquo;</a>
            </div>
        </div>
        <?php endif; ?>

    </div>
    <?php endif; ?>

</div>
</body>
</html>