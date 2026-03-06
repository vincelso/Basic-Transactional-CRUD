<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require 'database.php';
require 'functions.php';
requireLogin();

$isAdmin = ($_SESSION['role'] === 'admin');
$uid     = $_SESSION['user_id'];
$id      = (int)($_GET['id'] ?? 0);


$stmt = $pdo->prepare("SELECT user_id FROM transactions WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch();

if (!$row) { redirectTo("read.php"); }
if (!$isAdmin && $row['user_id'] != $uid) { redirectTo("read.php"); }

$stmt = $pdo->prepare("DELETE FROM transactions WHERE id = ?");
$stmt->execute([$id]);

redirectTo("read.php?deleted=1");
?>