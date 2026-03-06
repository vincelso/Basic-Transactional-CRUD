<?php


function requireLogin() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}

function requireAdmin() {
    requireLogin();
    if ($_SESSION['role'] !== 'admin') {
        header("Location: dashboard.php");
        exit();
    }
}

function validateNotEmpty($value) {
    return trim($value) !== '';
}

function validateNumber($value) {
    return is_numeric($value) && (float)$value >= 0;
}

function validatePositive($value) {
    return is_numeric($value) && (float)$value > 0;
}

function validateEmail($value) {
    return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
}


function computeTotal($price, $qty) {
    return round((float)$price * (int)$qty, 2);
}


function redirectTo($url) {
    header("Location: $url");
    exit();
}


function parseDBError(PDOException $e) {
    $msg = $e->getMessage();
    if (str_contains($msg, 'chk_price'))    return "Database rejected: Price cannot be negative.";
    if (str_contains($msg, 'chk_qty'))      return "Database rejected: Quantity must be greater than zero.";
    if (str_contains($msg, 'chk_total'))    return "Database rejected: Total cannot be negative.";
    if (str_contains($msg, 'users.email'))  return "That email address is already registered.";
    return "A database error occurred. Please check your input.";
}


function e($val) {
    return htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
}


function peso($val) {
    return '&#8369;' . number_format((float)$val, 2);
}


function initials($name) {
    $parts = explode(' ', trim($name));
    $out   = strtoupper(substr($parts[0], 0, 1));
    if (count($parts) > 1) $out .= strtoupper(substr(end($parts), 0, 1));
    return $out;
}
?>