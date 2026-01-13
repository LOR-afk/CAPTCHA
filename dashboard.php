<?php
session_start();

if (empty($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$user = $_SESSION['user'];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f5f6fa; margin:0; }
    .wrap { max-width: 900px; margin: 30px auto; padding: 0 16px; }
    .top { background:#fff; padding: 18px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,.08); display:flex; justify-content:space-between; align-items:center; }
    .cards { display:grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-top: 12px; }
    .card { background:#fff; padding: 16px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,.08); }
    a.btn { background:#2f6fed; color:#fff; text-decoration:none; padding:10px 12px; border-radius: 10px; font-weight:600; }
    @media (max-width: 700px) { .cards { grid-template-columns: 1fr; } }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="top">
      <div>
        <h2 style="margin:0;">Dashboard</h2>
        <div style="color:#666;">Welcome, <?= htmlspecialchars($user['name']) ?> (<?= htmlspecialchars($user['username']) ?>)</div>
      </div>
      <a class="btn" href="logout.php">Logout</a>
    </div>

    <div class="cards">
      <div class="card">
        <h3 style="margin:0 0 6px;">Appointments</h3>
        <div style="color:#666;">0 upcoming</div>
      </div>
      <div class="card">
        <h3 style="margin:0 0 6px;">Invoices</h3>
        <div style="color:#666;">0 pending</div>
      </div>
      <div class="card">
        <h3 style="margin:0 0 6px;">Profile</h3>
        <div style="color:#666;">Account in good standing</div>
      </div>
    </div>
  </div>
</body>
</html>
