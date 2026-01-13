<?php
session_start();
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$captcha  = $_POST['g-recaptcha-response'] ?? '';

if ($username === '' || $password === '') {
    header('Location: index.php?err=' . urlencode('Username and password are required.'));
    exit;
}

if ($captcha === '') {
    header('Location: index.php?err=' . urlencode('Captcha verification is required.'));
    exit;
}

// Verify CAPTCHA with Google
$verifyUrl = 'https://www.google.com/recaptcha/api/siteverify';
$query = http_build_query([
    'secret'   => RECAPTCHA_SECRET_KEY,
    'response' => $captcha,
    'remoteip' => $_SERVER['REMOTE_ADDR'] ?? null
]);

$resp = @file_get_contents($verifyUrl . '?' . $query);
if ($resp === false) {
    header('Location: index.php?err=' . urlencode('Captcha verification service unavailable.'));
    exit;
}

$captchaResult = json_decode($resp, true);
if (empty($captchaResult['success'])) {
    header('Location: index.php?err=' . urlencode('Captcha verification failed.'));
    exit;
}

// Validate user (demo "database")
$users = require __DIR__ . '/users.php';

if (!isset($users[$username])) {
    header('Location: index.php?err=' . urlencode('Invalid username or password.'));
    exit;
}

$user = $users[$username];

if (!password_verify($password, $user['password_hash'])) {
    header('Location: index.php?err=' . urlencode('Invalid username or password.'));
    exit;
}

// Login success
$_SESSION['user'] = [
    'username' => $username,
    'name' => $user['name']
];

header('Location: dashboard.php');
exit;
