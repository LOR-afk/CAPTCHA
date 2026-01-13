<?php
session_start();
require_once __DIR__ . '/config.php';

if (!empty($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f5f6fa; margin:0; }
    .card { width: 360px; margin: 7vh auto; background:#fff; padding: 22px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,.08); }
    .title { margin:0 0 6px; }
    .sub { margin:0 0 18px; color:#666; font-size: 14px; }
    .row { margin-bottom: 12px; }
    label { display:block; font-size: 14px; margin-bottom: 6px; }
    input { width:100%; padding: 10px; border:1px solid #ddd; border-radius: 8px; font-size: 14px; }
    button { width:100%; padding: 10px; border:0; border-radius: 8px; background:#2f6fed; color:#fff; font-weight:600; cursor:pointer; }
    .error { background:#ffe9e9; color:#a40000; padding:10px; border-radius: 8px; margin-bottom: 12px; display:none; }
    .footer { margin-top: 10px; font-size: 12px; color:#666; text-align:center; }
  </style>

  <!-- reCAPTCHA -->
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
  <div class="card">
    <h2 class="title">Client Portal</h2>
    <p class="sub">Login to continue</p>

    <?php if (!empty($_GET['err'])): ?>
      <div class="error" style="display:block;">
        <?= htmlspecialchars($_GET['err']) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="login.php">
      <div class="row">
        <label>Username</label>
        <input name="username" autocomplete="username" required>
      </div>

      <div class="row">
        <label>Password</label>
        <input type="password" name="password" autocomplete="current-password" required>
      </div>

      <div class="row">
        <div class="g-recaptcha" data-sitekey="<?= htmlspecialchars(RECAPTCHA_SITE_KEY) ?>"></div>
      </div>

      <button type="submit">Login</button>
    </form>

    <div class="footer">WRPlumb Simple Auth Demo</div>
  </div>
</body>
</html>
