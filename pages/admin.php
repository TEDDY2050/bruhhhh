<!-- <?php
// session_start();
// if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
//   header('Location: /Gamehub/pages/login.php?redirect=admin');
//   exit;
// }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard - GameHub</title>
  <link rel="stylesheet" href="/Gamehub/assets/css/base.css">
  <link rel="stylesheet" href="/Gamehub/assets/css/layout.css">
  <link rel="stylesheet" href="/Gamehub/assets/css/components.css">
  <style>
  .admin-wrap{width:min(1200px,94%);margin:20px auto;display:grid;gap:12px}
  .admin-card{background:#0f1219;border:1px solid #202538;border-radius:14px;padding:16px}
  .pill{display:inline-flex;align-items:center;gap:6px;background:#10131a;border:1px solid #232736;border-radius:999px;padding:6px 10px;color:#e7e9ee}
  .row{display:flex;gap:10px;flex-wrap:wrap}
  </style>
</head>
<body>
  <?php include __DIR__ . '/../partials/header.php'; ?>
  <main class="admin-wrap">
    <h1>Admin Dashboard</h1>
  <div class="row">
    <a class="pill" href="/Gamehub/api/auth_logout.php">Logout</a>
    <span class="pill">Role: admin</span>
  </div>
  <section class="admin-card">
    <h2>Overview</h2>
    echo htmlspecialchars($_SESSION['user_name'] ?? 'Admin')
    <p>Welcome, <?php ; ?>. This is a starter admin panel. You can add management tools here (games, users, stats).</p>
  </section>
  <section class="admin-card">
    <h2>Currently Logged-in Users</h2>
    <table style="width:100%;border-collapse:collapse">
      <tr>
        <th style="text-align:left;padding:6px">User</th>
        <th style="text-align:left;padding:6px">Email</th>
        <th style="text-align:left;padding:6px">Login Time</th>
      </tr>
      <?php
      // require_once __DIR__ . '/../config/db.php';
      // $sql = "SELECT u.name, u.email, s.login_time
      //         FROM user_sessions s
      //         JOIN users u ON s.user_id = u.id
      //         WHERE s.logout_time IS NULL
      //         ORDER BY s.login_time DESC";
      // $res = $mysqli->query($sql);
      // if ($res && $res->num_rows > 0) {
      //   while ($row = $res->fetch_assoc()) {
      //     echo '<tr>
      //       <td style="padding:6px">'.htmlspecialchars($row['name']).'</td>
      //       <td style="padding:6px">'.htmlspecialchars($row['email']).'</td>
      //       <td style="padding:6px">'.htmlspecialchars($row['login_time']).'</td>
      //     </tr>';
      //   }
      // } else {
      //   echo '<tr><td colspan="3" style="padding:6px">No users currently logged in.</td></tr>';
      // }
      ?>
    </table>
  </section>
</main>
  <?php 
  // include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
 -->

<?php
session_start();
require "db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}

// fetch all users
$stmt = $conn->query("SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC");
$users = $stmt->fetch_all(MYSQLI_ASSOC);
?>



<h2 style="color:#eebbc3;font-size:2em;margin-bottom:0.2em;">Admin Dashboard</h2>
<p style="color:#b8c1ec;font-size:1.1em;margin-bottom:1.5em;">
  Welcome, <span style="font-weight:bold;"><?= htmlspecialchars($_SESSION["name"]) ?></span> <span style="background:#eebbc3;color:#232946;padding:2px 10px;border-radius:999px;font-size:0.95em;margin-left:0.5em;">Admin</span>
</p>

<h3 style="color:#eebbc3;margin-top:2em;">Registered Users</h3>
<div style="overflow-x:auto;">
<table border="0" cellpadding="0" cellspacing="0" style="width:100%;border-collapse:collapse;background:#232946;border-radius:12px;box-shadow:0 4px 24px rgba(44,62,80,0.13);margin-bottom:2em;">
    <tr style="background:#16161a;">
        <th style="padding:14px 8px;color:#eebbc3;font-size:1em;text-align:left;">ID</th>
        <th style="padding:14px 8px;color:#eebbc3;font-size:1em;text-align:left;">Name</th>
        <th style="padding:14px 8px;color:#eebbc3;font-size:1em;text-align:left;">Email</th>
        <th style="padding:14px 8px;color:#eebbc3;font-size:1em;text-align:left;">Role</th>
        <th style="padding:14px 8px;color:#eebbc3;font-size:1em;text-align:left;">Signup Date</th>
    </tr>
    <?php foreach ($users as $i => $u): ?>
    <tr style="background:<?= $i%2==0 ? '#232946' : '#16161a' ?>;">
        <td style="padding:10px 8px;color:#fff;"><?= $u["id"] ?></td>
        <td style="padding:10px 8px;color:#b8c1ec;"><?= htmlspecialchars($u["name"]) ?></td>
        <td style="padding:10px 8px;color:#eebbc3;"><?= htmlspecialchars($u["email"]) ?></td>
        <td style="padding:10px 8px;">
          <span style="background:<?= $u["role"]==='admin'?'#eebbc3':'#b8c1ec' ?>;color:#232946;padding:2px 12px;border-radius:999px;font-size:0.97em;">
            <?= $u["role"] ?>
          </span>
        </td>
        <td style="padding:10px 8px;color:#fff;"><?= $u["created_at"] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
</div>

<a href="logout.php" style="display:inline-block;background:linear-gradient(90deg,#eebbc3 60%,#b8c1ec 100%);color:#232946;padding:10px 28px;border-radius:8px;font-weight:bold;text-decoration:none;box-shadow:0 2px 8px rgba(44,62,80,0.10);transition:background 0.2s;">Logout</a>
<style>
body {
  background: #16161a;
  color: #e7e9ee;
  font-family: 'Segoe UI', 'Arial', sans-serif;
}
@media (max-width: 700px) {
  table th, table td { padding: 8px 4px !important; font-size: 0.97em; }
}
</style>