<?php

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<nav>
    <div class="nav-left">
        <div class="nav-brand">
            <div class="brand-icon">🛒</div>
            POS<span>Pro</span>
        </div>
        <div class="nav-links">
            <a href="dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
            <a href="read.php"      class="<?= $currentPage === 'read.php'      ? 'active' : '' ?>">Transactions</a>
            <a href="create.php"    class="<?= $currentPage === 'create.php'    ? 'active' : '' ?>">+ New Sale</a>
            <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="users.php"     class="<?= $currentPage === 'users.php'     ? 'active' : '' ?>">Users</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="nav-right">
        <div class="nav-user">
            <div class="nav-avatar"><?= initials($_SESSION['name']) ?></div>
            <span><?= e($_SESSION['name']) ?></span>
            <span class="nav-role-badge <?= $_SESSION['role'] === 'admin' ? 'badge-admin' : 'badge-user' ?>">
                <?= $_SESSION['role'] ?>
            </span>
        </div>
        <a href="logout.php" class="btn btn-ghost btn-sm">Sign out</a>
    </div>
</nav>