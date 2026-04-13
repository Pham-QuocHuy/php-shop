<?php
// auth.php - Handles all authentication logic (register, login, logout)
session_start();
require_once __DIR__ . '/db.php';

$action = $_POST['action'] ?? '';

if ($action === 'register') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!$username || !$email || !$password || !$confirm) {
        respond(false, 'Vui lòng điền đầy đủ thông tin.');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        respond(false, 'Email không hợp lệ.');
    }
    if (strlen($password) < 6) {
        respond(false, 'Mật khẩu phải có ít nhất 6 ký tự.');
    }
    if ($password !== $confirm) {
        respond(false, 'Xác nhận mật khẩu không khớp.');
    }

    // Check duplicate username / email
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);
    if ($stmt->fetch()) {
        respond(false, 'Tên đăng nhập hoặc email đã tồn tại.');
    }

    $hash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, 'user')");
    $stmt->execute([$username, $hash, $email]);

    respond(true, 'Đăng ký thành công! Vui lòng đăng nhập.');
}

if ($action === 'login') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$username || !$password) {
        respond(false, 'Vui lòng điền đầy đủ thông tin.');
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        respond(false, 'Tên đăng nhập hoặc mật khẩu không đúng.');
    }

    // Store user info in session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['user_role'] = $user['role'];

    respond(true, 'Đăng nhập thành công!', [
        'role' => $user['role'],
        'username' => $user['username'],
    ]);
}

if ($action === 'logout') {
    session_destroy();
    respond(true, 'Đã đăng xuất.');
}

// Helper function to return JSON response
function respond(bool $success, string $message, array $data = []): void
{
    header('Content-Type: application/json');
    echo json_encode(array_merge(['success' => $success, 'message' => $message], $data));
    exit;
}
?>
