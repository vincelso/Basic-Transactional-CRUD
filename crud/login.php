<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!empty($_SESSION['user_id'])) { header("Location: dashboard.php"); exit(); }

require 'database.php';
require 'functions.php';

$error = '';
$prefillEmail = '';


if (!empty($_COOKIE['remember_email'])) {
    $prefillEmail = $_COOKIE['remember_email'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');
    $remember = isset($_POST['remember']);

    if (!validateEmail($email) || !validateNotEmpty($password)) {
        $error = "Please enter a valid email and password.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['email']   = $user['email'];
            $_SESSION['role']    = $user['role'];

           
            $upd = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
            $upd->execute([$user['id']]);

           
            setcookie('last_login', date('M d, Y h:i A'), time() + (30 * 24 * 3600), '/');

            
            if ($remember) {
                setcookie('remember_email', $email, time() + (30 * 24 * 3600), '/');
            } else {
                setcookie('remember_email', '', time() - 3600, '/');
            }

            redirectTo("dashboard.php");
        } else {
            $error = "Incorrect email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — POS System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">

        <div class="auth-logo">
            <div class="logo-icon">🛒</div>
            <div class="logo-text">POS<span>Pro</span></div>
        </div>

        <h2>Welcome back</h2>
        <p class="auth-sub">Sign in to your account to continue.</p>

        <?php if (!empty($_GET['registered'])): ?>
        <div class="alert alert-success">✔ Account created! You can now sign in.</div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="alert alert-error">⚠ <?= e($error) ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group" style="margin-bottom:0.9rem;">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="you@email.com"
                       value="<?= e($prefillEmail) ?>" required autofocus>
            </div>
            <div class="form-group" style="margin-bottom:0.5rem;">
                <label>Password</label>
                <input type="password" name="password" placeholder="Your password" required>
            </div>

            <label class="checkbox-group">
                <input type="checkbox" name="remember" <?= !empty($prefillEmail) ? 'checked' : '' ?>>
                Remember me for 30 days
            </label>

            <div style="margin-top:1.25rem;">
                <button type="submit" class="btn btn-primary btn-block">Sign In</button>
            </div>
        </form>

        <div class="auth-footer">
            No account yet? <a href="register.php">Create one</a>
        </div>

    </div>
</div>
</body>
</html>