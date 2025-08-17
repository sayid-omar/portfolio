<?php
header('Content-Type: application/json; charset=utf-8');

// ============================
// CONFIG
// ============================
$TO_EMAIL = 'sayidomar.ios@gmail.com'; // <-- Ku beddel iimaylkaaga
$MAIL_ENABLED = true;             // Haddii php mail() kuu shaqaynayo, u beddel true
$SAVE_ENABLED = true;              // Kaydi fariimaha gudaha messages.json

// ============================
// INPUT
// ============================
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $message === '') {
  http_response_code(422);
  echo json_encode(['ok'=>false, 'error'=>'Missing required fields.']);
  exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  http_response_code(422);
  echo json_encode(['ok'=>false, 'error'=>'Invalid email.']);
  exit;
}

// Meta
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$ua = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
$time = date('c');

// ============================
// MAIL (optional)
// ============================
$mailed = false;
if ($MAIL_ENABLED) {
  $subject = "New contact from $name";
  $body = "Name: $name\nEmail: $email\nIP: $ip\nUA: $ua\n\nMessage:\n$message\n\n--\nSent: $time";
  $headers = "From: \"$name\" <$email>\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8\r\n";
  $mailed = @mail($TO_EMAIL, $subject, $body, $headers);
}

// ============================
$save_path = __DIR__ . '/messages.json';
$saved = false;
if ($SAVE_ENABLED) {
  $entry = [
    'time' => $time,
    'name' => $name,
    'email' => $email,
    'message' => $message,
    'ip' => $ip,
    'ua' => $ua
  ];
  $list = [];
  if (file_exists($save_path)) {
    $raw = file_get_contents($save_path);
    $list = json_decode($raw, true);
    if (!is_array($list)) $list = [];
  }
  $list[] = $entry;
  $saved = (bool)file_put_contents($save_path, json_encode($list, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
}

echo json_encode(['ok'=>true, 'mailed'=>$mailed, 'saved'=>$saved]);
