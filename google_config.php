<?php
// google_config.php

// Google API Credentials
// Bạn cần thay thế Client ID và Client Secret sau khi lấy từ Google Cloud Console

define('GOOGLE_CLIENT_ID', getenv('GOOGLE_CLIENT_ID'));
define('GOOGLE_CLIENT_SECRET', getenv('GOOGLE_CLIENT_SECRET'));

// Redirect URI - Phải khớp chính xác với cấu hình trên Google Console
define('GOOGLE_REDIRECT_URI', 'http://localhost:8000/google_callback.php');

// Scopes - Yêu cầu quyền lấy thông tin email và profile cơ bản
define('GOOGLE_SCOPES', 'email profile');

// OAuth Endpoints
define('GOOGLE_AUTH_URL', 'https://accounts.google.com/o/oauth2/v2/auth');
define('GOOGLE_TOKEN_URL', 'https://oauth2.googleapis.com/token');
define('GOOGLE_USERINFO_URL', 'https://www.googleapis.com/oauth2/v3/userinfo');
?>