<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require 'database.php';
require 'functions.php';
requireAdmin(); 

$errors  = [];
$success = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_role'])) {
    $targetId   = (int)$_POST['user_id'];
    $targetRole = $_POST['role'] === 'admin' ? 'admin' : 'user';
    if ($targetId !== (int)$_SESSION['user_id']) { 
        $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->execute([$targetRole, $targetId]);
        $success = "User role updated.";
    } else {
        $errors[] = "You cannot change your own role.";
    }
}


if (isset($_GET['delete_user'])) {
    $targetId = (int)$_GET['delete_user'];
    if ($targetId !== (int)$_SESSION['user_id']) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$targetId]);
        $success = "User deleted.";
    } else {
        $errors[] = "You cannot delete your own account.";
    }
}

$users = $pdo->query("SELECT u.*, COUNT(t.id) AS tx_count FROM users u LEFT JOIN transactions t ON t.user_id = u.id GROUP BY u.id ORDER BY u.created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users — POSPro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require 'navbar.php'; ?>
<div class="container">

    <div class="page-header">
        <div>
            <h1>User Management</h1>
            <p><?= count($users) ?> registered user<?= count($users) !== 1 ? 's' : '' ?></p>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
    <div class="alert alert-error">⚠ <?= e($errors[0]) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
    <div class="alert alert-success">✔ <?= e($success) ?></div>
    <?php endif; ?>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Transactions</th>
                    <th>Last Login</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
                <td class="cell-id">#<?= $u['id'] ?></td>
                <td class="cell-name">
                    <div style="display:flex;align-items:center;gap:0.5rem;">
                        <div class="nav-avatar" style="width:28px;height:28px;font-size:0.7rem;"><?= initials($u['name']) ?></div>
                        <?= e($u['name']) ?>
                    </div>
                </td>
                <td style="color:var(--text-mid);font-size:0.85rem;"><?= e($u['email']) ?></td>
                <td>
                    <span class="nav-role-badge <?= $u['role']==='admin' ? 'badge-admin' : 'badge-user' ?>">
                        <?= $u['role'] ?>
                    </span>
                </td>
                <td style="font-weight:600;"><?= $u['tx_count'] ?></td>
                <td style="font-size:0.78rem;color:var(--muted);">
                    <?= $u['last_login'] ? date('M d, Y', strtotime($u['last_login'])) : 'Never' ?>
                </td>
                <td>
                    <?php if ($u['id'] != $_SESSION['user_id']): ?>
                    <div class="td-actions">
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                            <input type="hidden" name="role"    value="<?= $u['role']==='admin' ? 'user' : 'admin' ?>">
                            <button type="submit" name="change_role" class="btn btn-sm btn-success">
                                Make <?= $u['role']==='admin' ? 'User' : 'Admin' ?>
                            </button>
                        </form>
                        <a href="users.php?delete_user=<?= $u['id'] ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Delete user <?= e($u['name']) ?> and all their transactions?')">Delete</a>
                    </div>
                    <?php else: ?>
                    <span style="font-size:0.75rem;color:var(--muted)">You</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>
</body>
</html>