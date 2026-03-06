<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!empty($_SESSION['user_id'])) { header("Location: dashboard.php"); exit(); }

require 'database.php';
require 'functions.php';

$errors = [];
$name = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm  = trim($_POST['confirm']  ?? '');

    if (!validateNotEmpty($name))             $errors[] = "Full name is required.";
    if (!validateEmail($email))               $errors[] = "Enter a valid email address.";
    if (strlen($password) < 6)               $errors[] = "Password must be at least 6 characters.";
    if ($password !== $confirm)              $errors[] = "Passwords do not match.";

    if (empty($errors)) {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
            $stmt->execute([$name, $email, $hash]);
            redirectTo("login.php?registered=1");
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
    <title>Register — POS System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">

        <div class="auth-logo">
            <div class="logo-icon">🛒</div>
            <div class="logo-text">POS<span>Pro</span></div>
        </div>

        <h2>Create account</h2>
        <p class="auth-sub">Join POSPro to start managing transactions.</p>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <span>⚠</span>
            <ul style="margin:0;padding-left:1rem;">
                <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <form method="post" autocomplete="off">
            <div class="form-group" style="margin-bottom:0.9rem;">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Juan dela Cruz" value="<?= e($name) ?>" required>
            </div>
            <div class="form-group" style="margin-bottom:0.9rem;">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="you@email.com" value="<?= e($email) ?>" required>
            </div>
            <div class="form-group" style="margin-bottom:0.9rem;">
                <label>Password</label>
                <input type="password" name="password" placeholder="Min. 6 characters" required>
            </div>
            <div class="form-group" style="margin-bottom:1.1rem;">
                <label>Confirm Password</label>
                <input type="password" name="confirm" placeholder="Repeat password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Create Account</button>
        </form>

        <div class="auth-footer">
            Already have an account? <a href="login.php">Sign in</a>
        </div>

    </div>
</div>
</body>
</html>