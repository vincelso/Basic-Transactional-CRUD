<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Setup — POS System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="background:#f7f8fc;padding:2rem;font-family:'Plus Jakarta Sans',sans-serif;">
<div style="max-width:520px;margin:0 auto;">
<h2 style="margin-bottom:1rem;font-size:1.3rem;">POS System — Database Setup</h2>

<?php
$host     = "localhost";
$username = "root";
$password = "";

try {
    
    $pdo = new PDO("mysql:host=$host;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    
    $pdo->exec("CREATE DATABASE IF NOT EXISTS pos_system CHARACTER SET utf8 COLLATE utf8_unicode_ci");
    echo "<p style='color:#059669'>✔ Database <strong>pos_system</strong> ready.</p>";

    $pdo->exec("USE pos_system");

    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id         INT           NOT NULL AUTO_INCREMENT,
            name       VARCHAR(100)  NOT NULL,
            email      VARCHAR(150)  NOT NULL UNIQUE,
            password   VARCHAR(255)  NOT NULL,
            role       ENUM('admin','user') NOT NULL DEFAULT 'user',
            last_login DATETIME      NULL,
            created_at DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB
    ");
    echo "<p style='color:#059669'>✔ Table <strong>users</strong> created.</p>";

    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS transactions (
            id         INT            NOT NULL AUTO_INCREMENT,
            user_id    INT            NOT NULL,
            item       VARCHAR(150)   NOT NULL,
            category   VARCHAR(80)    NOT NULL DEFAULT 'General',
            price      DECIMAL(10,2)  NOT NULL,
            qty        INT            NOT NULL,
            total      DECIMAL(10,2)  NOT NULL,
            created_at DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            CONSTRAINT chk_price CHECK (price >= 0),
            CONSTRAINT chk_qty   CHECK (qty   >  0),
            CONSTRAINT chk_total CHECK (total >= 0)
        ) ENGINE=InnoDB
    ");
    echo "<p style='color:#059669'>✔ Table <strong>transactions</strong> created with CHECK constraints.</p>";

    $adminPw = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT IGNORE INTO users (name, email, password, role) VALUES (?, ?, ?, 'admin')");
    $stmt->execute(['Administrator', 'admin@pos.com', $adminPw]);
    echo "<p style='color:#059669'>✔ Default admin created — <strong>admin@pos.com</strong> / <strong>admin123</strong></p>";

    echo "<hr style='margin:1rem 0;border-color:#e4e7f0'>";
    echo "<p style='color:#475569;font-size:0.875rem;margin-bottom:1rem;'>Setup complete! Delete or rename this file before going live.</p>";
    echo "<a href='login.php' style='background:#4f46e5;color:#fff;padding:0.55rem 1.2rem;border-radius:8px;font-weight:600;font-size:0.875rem;'>Go to Login &rarr;</a>";

} catch (PDOException $e) {
    echo "<p style='color:#dc2626'>✘ Error: " . e($e->getMessage()) . "</p>";
}

function e($v) { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
?>
</div>
</body>
</html>