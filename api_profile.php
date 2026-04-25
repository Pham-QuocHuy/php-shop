<?php
// api_profile.php - AJAX backend for user profile updates
session_start();
require_once __DIR__ . '/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập.']);
    exit;
}

$user_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';

// ── 1. Cập nhật thông tin cá nhân ─────────────────────────
if ($action === 'update_profile') {
    $username_new = trim($_POST['username'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $birthday = $_POST['birthday'] ?? null;
    $gender = $_POST['gender'] ?? null;

    if (!$username_new || !$email) {
        echo json_encode(['success' => false, 'message' => 'Tên đăng nhập và Email không được để trống.']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Email không hợp lệ.']);
        exit;
    }

    // Kiểm tra trùng username (trừ chính mình)
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
    $stmt->execute([$username_new, $user_id]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Tên đăng nhập này đã tồn tại. Vui lòng chọn tên khác.']);
        exit;
    }

    // Kiểm tra trùng email (trừ chính mình)
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $stmt->execute([$email, $user_id]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Email này đã được sử dụng bởi tài khoản khác.']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("
            UPDATE users SET 
                username = ?,
                full_name = ?, 
                email = ?, 
                phone = ?, 
                birthday = ?, 
                gender = ? 
            WHERE id = ?
        ");
        $stmt->execute([$username_new, $full_name, $email, $phone, $birthday, $gender, $user_id]);
        
        // Cập nhật lại session
        $_SESSION['username'] = $username_new;

        echo json_encode(['success' => true, 'message' => 'Cập nhật hồ sơ thành công!']);
    } catch (Exception $e) {
        if ($e->getCode() == 23000) {
            echo json_encode(['success' => false, 'message' => 'Email hoặc tên đăng nhập đã được sử dụng.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()]);
        }
    }
    exit;
}

// ── 1.1 Đổi mật khẩu ─────────────────────────────────────
if ($action === 'change_password') {
    $old_password = $_POST['old_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!$old_password || !$new_password || !$confirm_password) {
        echo json_encode(['success' => false, 'message' => 'Vui lòng nhập đầy đủ thông tin mật khẩu.']);
        exit;
    }

    if ($new_password !== $confirm_password) {
        echo json_encode(['success' => false, 'message' => 'Mật khẩu mới và xác nhận mật khẩu không khớp.']);
        exit;
    }

    // Kiểm tra độ phức tạp: 8 ký tự, hoa, thường, số, ký tự đặc biệt
    $password_regex = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/';
    if (!preg_match($password_regex, $new_password)) {
        echo json_encode([
            'success' => false, 
            'message' => 'Mật khẩu mới phải có ít nhất 8 ký tự, bao gồm chữ hoa, chữ thường, số và ký tự đặc biệt.'
        ]);
        exit;
    }

    // Lấy mật khẩu cũ để kiểm tra
    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($old_password, $user['password'])) {
        echo json_encode(['success' => false, 'message' => 'Mật khẩu hiện tại không chính xác.']);
        exit;
    }

    try {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$hashed_password, $user_id]);

        echo json_encode(['success' => true, 'message' => 'Đổi mật khẩu thành công!']);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()]);
    }
    exit;
}

// ── 2. Cập nhật ảnh đại diện ───────────────────────────────
if ($action === 'update_avatar') {
    if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'Không có file nào được tải lên hoặc có lỗi xảy ra.']);
        exit;
    }

    $file = $_FILES['avatar'];
    $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    if (!in_array($file['type'], $allowed)) {
        echo json_encode(['success' => false, 'message' => 'Định dạng file không hỗ trợ.']);
        exit;
    }

    // Giới hạn 2MB
    if ($file['size'] > 2 * 1024 * 1024) {
        echo json_encode(['success' => false, 'message' => 'Dung lượng file tối đa là 2MB.']);
        exit;
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = "avatar_{$user_id}_" . time() . "." . $ext;
    $uploadDir = __DIR__ . '/uploads/avatars/';
    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $dest = $uploadDir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $dest)) {
        // Lấy avatar cũ để xóa (tùy chọn)
        $stmt = $pdo->prepare("SELECT avatar_path FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $oldPath = $stmt->fetchColumn();
        if ($oldPath && file_exists(__DIR__ . '/' . $oldPath)) {
            // unlink(__DIR__ . '/' . $oldPath); // Uncomment if you want to delete old avatars
        }

        $avatarPath = 'uploads/avatars/' . $filename;
        $stmt = $pdo->prepare("UPDATE users SET avatar_path = ? WHERE id = ?");
        $stmt->execute([$avatarPath, $user_id]);

        echo json_encode(['success' => true, 'avatar_path' => $avatarPath]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Lỗi khi lưu file.']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Hành động không hợp lệ.']);
?>
