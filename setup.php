<?php
// setup.php - chạy để tạo database và tài khoản admin
// Access via: http://localhost/Web_Cty/setup.php


$host     = 'localhost';
$dbname   = 'web_cty_db';
$username = 'root';
$password = '';

$errors   = [];
$done     = [];

try {
    // Connect without selecting a DB to create it first
    $pdo = new PDO("mysql:host=$host;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8 COLLATE utf8_unicode_ci");
    $done[] = "✅ Đã tạo database <strong>$dbname</strong>";

    // Switch to the DB
    $pdo->exec("USE `$dbname`");

    // Table: users
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        role ENUM('admin','user') DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    $done[] = "✅ Đã tạo bảng <strong>users</strong>";

    // Table: products
    $pdo->exec("CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        product_code VARCHAR(50) NOT NULL UNIQUE,
        name VARCHAR(255) NOT NULL,
        brand VARCHAR(100),
        specification VARCHAR(255),
        price DECIMAL(15,2) NOT NULL,
        image_path VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    $done[] = "✅ Đã tạo bảng <strong>products</strong>";

    // Table: feedback
    $pdo->exec("CREATE TABLE IF NOT EXISTS feedback (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100),
        email VARCHAR(100),
        message TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    $done[] = "✅ Đã tạo bảng <strong>feedback</strong>";

    // Table: cart
    $pdo->exec("CREATE TABLE IF NOT EXISTS cart (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        product_id INT NOT NULL,
        status ENUM('in_cart','removed') DEFAULT 'in_cart',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
    )");
    $done[] = "✅ Đã tạo bảng <strong>cart</strong>";

    // Create default admin account
    $adminUser = 'admin';
    $adminPass = password_hash('admin123', PASSWORD_BCRYPT);
    $adminMail = 'admin@webcty.vn';

    $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $check->execute([$adminUser]);

    if (!$check->fetch()) {
        $ins = $pdo->prepare("INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, 'admin')");
        $ins->execute([$adminUser, $adminPass, $adminMail]);
        $done[] = "✅ Đã tạo tài khoản Admin: <strong>admin</strong> / <strong>admin123</strong>";
    } else {
        $done[] = "ℹ️ Tài khoản admin đã tồn tại — bỏ qua.";
    }

} catch (PDOException $e) {
    $errors[] = "❌ Lỗi: " . htmlspecialchars($e->getMessage());
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Setup - Web Phạm Quốc Huy</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Outfit', sans-serif; background: #f1f5f9; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .card { background: #fff; border-radius: 20px; padding: 40px; max-width: 520px; width: 90%; box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        h1 { font-size: 1.8rem; margin-bottom: 8px; }
        .sub { color: #64748b; margin-bottom: 30px; font-size: 0.9rem; }
        .item { padding: 10px 14px; border-radius: 10px; margin-bottom: 10px; font-size: 0.95rem; }
        .item.ok { background: rgba(16,185,129,0.08); color: #065f46; }
        .item.err { background: rgba(239,68,68,0.08); color: #991b1b; }
        .cta { display: block; margin-top: 30px; padding: 14px; background: #0ea5e9; color: #fff; text-align: center; border-radius: 12px; font-weight: 700; text-decoration: none; }
        .cta:hover { background: #0284c7; }
        .warn { background: rgba(245,158,11,0.12); color: #78350f; padding: 14px; border-radius: 10px; margin-top: 16px; font-size: 0.88rem; font-weight: 600; }
    </style>
</head>
<body>
    <div class="card">
        <h1>🔧 Khởi tạo hệ thống</h1>
        <p class="sub">Web Phạm Quốc Huy &mdash; CNTT K22</p>

        <?php foreach ($done as $msg): ?>
            <div class="item ok"><?= $msg ?></div>
        <?php endforeach; ?>

        <?php foreach ($errors as $msg): ?>
            <div class="item err"><?= $msg ?></div>
        <?php endforeach; ?>

        <?php if (empty($errors)): ?>
            <div class="warn">
                ⚠️ <strong>Quan trọng:</strong> Hãy XÓA file <code>setup.php</code> ngay sau khi hoàn tất để bảo mật hệ thống!
            </div>
            <a class="cta" href="index.php">→ Vào trang chủ</a>
        <?php endif; ?>
    </div>
</body>
</html>
