<?php
// google_login.php
require_once 'google_config.php';

// Tạo URL đăng nhập Google
$params = [
    'response_type' => 'code',
    'client_id'     => GOOGLE_CLIENT_ID,
    'redirect_uri'  => GOOGLE_REDIRECT_URI,
    'scope'         => GOOGLE_SCOPES,
    'access_type'   => 'online',
    'prompt'        => 'select_account'
];

$auth_url = GOOGLE_AUTH_URL . '?' . http_build_query($params);

// Chuyển hướng người dùng đến trang đăng nhập của Google
header('Location: ' . $auth_url);
exit;
?>
