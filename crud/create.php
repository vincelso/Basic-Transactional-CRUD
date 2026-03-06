<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require 'database.php';
require 'functions.php';
requireLogin();

$errors = [];
$item = $category = $price = $qty = '';

$categories = ['Food & Beverage', 'Electronics', 'Clothing', 'General', 'Health & Beauty', 'Office Supplies'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item     = trim($_POST['item']     ?? '');
    $category = trim($_POST['category'] ?? '');
    $price    = $_POST['price']         ?? '';
    $qty      = $_POST['qty']           ?? '';

    if (!validateNotEmpty($item))      $errors[] = "Item name is required.";
    if (!validateNotEmpty($category))  $errors[] = "Category is required.";
    if (!validateNumber($price))       $errors[] = "Price must be a non-negative number.";
    if (!validatePositive($qty))       $errors[] = "Quantity must be at least 1.";

    if (empty($errors)) {
        $total = computeTotal($price, $qty);
        try {
            $stmt = $pdo->prepare("INSERT INTO transactions (user_id, item, category, price, qty, total) VALUES (?,?,?,?,?,?)");
            $stmt->execute([$_SESSION['user_id'], $item, $category, $price, $qty, $total]);
            redirectTo("read.php?created=1");
        } catch (PDOException $e) {
            $errors[] = parseDBError($e);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Sale — POSPro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require 'navbar.php'; ?>
<div class="container">

    <div class="page-header">
        <div>
            <h1>New Sale</h1>
            <p>Record a new transaction into the system.</p>
        </div>
        <a href="read.php" class="btn btn-ghost">View Transactions</a>
    </div>

    <?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <span>⚠</span>
        <ul style="margin:0;padding-left:1rem;">
            <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <div class="card" style="max-width:560px;">
        <form method="post">
            <div class="form-grid">
                <div class="form-group form-full">
                    <label>Item Name</label>
                    <input type="text" name="item" placeholder="e.g. Wireless Mouse" value="<?= e($item) ?>" required>
                </div>
                <div class="form-group form-full">
                    <label>Category</label>
                    <select name="category" required>
                        <option value="">-- Select Category --</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= e($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Price (&#8369;)</label>
                    <input type="number" name="price" step="0.01" min="0" placeholder="0.00" value="<?= e($price) ?>" required>
                </div>
                <div class="form-group">
                    <label>Quantity</label>
                    <input type="number" name="qty" min="1" placeholder="1" value="<?= e($qty) ?>" required>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Transaction</button>
                <a href="read.php" class="btn btn-ghost">Cancel</a>
            </div>
        </form>
    </div>

</div>
</body>
</html>