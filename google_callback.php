<?php
// google_callback.php
session_start();
require_once 'db.php';
require_once 'google_config.php';

if (isset($_GET['code'])) {
    $code = $_GET['code'];

    // 1. Trao đổi 'code' lấy 'access_token'
    $token_params = [
        'code'          => $code,
        'client_id'     => GOOGLE_CLIENT_ID,
        'client_secret' => GOOGLE_CLIENT_SECRET,
        'redirect_uri'  => GOOGLE_REDIRECT_URI,
        'grant_type'    => 'authorization_code'
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, GOOGLE_TOKEN_URL);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($token_params));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    $token_data = json_decode($response, true);

    if (isset($token_data['access_token'])) {
        $access_token = $token_data['access_token'];

        // 2. Lấy thông tin user từ Google
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, GOOGLE_USERINFO_URL);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $access_token]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $user_info_response = curl_exec($ch);
        curl_close($ch);

        $google_user = json_decode($user_info_response, true);

        if (isset($google_user['email'])) {
            $email = $google_user['email'];
            $google_id = $google_user['sub']; // ID duy nhất của Google
            $full_name = $google_user['name'] ?? '';
            $avatar = $google_user['picture'] ?? '';

            // 3. Kiểm tra xem user đã tồn tại chưa (qua google_id hoặc email)
            $stmt = $pdo->prepare("SELECT * FROM users WHERE google_id = ? OR email = ?");
            $stmt->execute([$google_id, $email]);
            $user = $stmt->fetch();

            if ($user) {
                // Nếu tìm thấy bằng email nhưng chưa có google_id -> Cập nhật liên kết
                if (!$user['google_id']) {
                    $upd = $pdo->prepare("UPDATE users SET google_id = ?, avatar_path = IFNULL(avatar_path, ?) WHERE id = ?");
                    $upd->execute([$google_id, $avatar, $user['id']]);
                }
            } else {
                // 4. Tạo tài khoản mới nếu chưa tồn tại
                // Tạo username ngẫu nhiên dựa trên email
                $username = strstr($email, '@', true) . '_' . substr(bin2hex(random_bytes(3)), 0, 4);
                
                // Mật khẩu cho tài khoản Google sẽ là một chuỗi ngẫu nhiên (không dùng để đăng nhập truyền thống)
                $temp_password = password_hash(bin2hex(random_bytes(16)), PASSWORD_BCRYPT);

                $ins = $pdo->prepare("INSERT INTO users (username, password, email, full_name, avatar_path, google_id, role) VALUES (?, ?, ?, ?, ?, ?, 'user')");
                $ins->execute([$username, $temp_password, $email, $full_name, $avatar, $google_id]);
                
                // Lấy lại thông tin user vừa tạo
                $stmt = $pdo->prepare("SELECT * FROM users WHERE google_id = ?");
                $stmt->execute([$google_id]);
                $user = $stmt->fetch();
            }

            // 5. Đăng nhập vào Session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_role'] = $user['role'];

            // Chuyển hướng về trang chủ
            header('Location: index.php');
            exit;
        }
    }
}

// Nếu có lỗi hoặc không có code, quay về trang chủ
header('Location: index.php?error=google_login_failed');
exit;
?>
