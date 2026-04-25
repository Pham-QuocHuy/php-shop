<?php
// google_config.php

/**
 * Đọc file .env thủ công (không cần thư viện)
 * Dùng được ngay, không cần composer
 */
function load_env(string $path): void
{
    if (!file_exists($path)) {
        throw new RuntimeException(".env file not found at: $path");
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // Bỏ qua comment
        if (str_starts_with(trim($line), '#'))
            continue;

        if (str_contains($line, '=')) {
            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);

            // Bỏ dấu nháy nếu có
            $value = trim($value, '"\'');

            // Chỉ set nếu chưa tồn tại (biến môi trường server ưu tiên hơn)
            if (!isset($_ENV[$key]) && !getenv($key)) {
                putenv("$key=$value");
                $_ENV[$key] = $value;
            }
        }
    }
}

// Load .env từ thư mục gốc project
load_env(__DIR__ . '/.env');

/**
 * Helper an toàn — báo lỗi rõ ràng nếu thiếu biến
 */
function env(string $key, ?string $default = null): string
{
    $value = getenv($key) ?: ($_ENV[$key] ?? $default);

    if ($value === null) {
        throw new RuntimeException("Missing required environment variable: $key");
    }

    return $value;
}

// Định nghĩa constants từ .env
define('GOOGLE_CLIENT_ID', env('GOOGLE_CLIENT_ID'));
define('GOOGLE_CLIENT_SECRET', env('GOOGLE_CLIENT_SECRET'));
define('GOOGLE_REDIRECT_URI', env('GOOGLE_REDIRECT_URI'));

define('GOOGLE_SCOPES', 'email profile');
define('GOOGLE_AUTH_URL', 'https://accounts.google.com/o/oauth2/v2/auth');
define('GOOGLE_TOKEN_URL', 'https://oauth2.googleapis.com/token');
define('GOOGLE_USERINFO_URL', 'https://www.googleapis.com/oauth2/v3/userinfo');