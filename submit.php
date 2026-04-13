<?php
// submit.php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  exit('Method not allowed');
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $message === '') {
  http_response_code(400);
  exit('Missing fields');
}

// Demo: in real life, send email / save to DB
// mail(...) or insert into database

echo "<!doctype html><html><head><meta charset='utf-8'><title>Đã nhận</title></head>
<body style='font-family:system-ui;padding:24px'>
  <h2>✅ Đã nhận tin nhắn!</h2>
  <p>Xin cảm ơn {$name}. Chúng tôi sẽ liên hệ qua email: {$email}</p>
  <a href='index.php'>Quay lại</a>
</body></html>";