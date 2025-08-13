<?php
require __DIR__ . '/../config/db.php';
if (empty($_SESSION['admin_id'])) { header('Location: ../login.php'); exit; }

$db = get_db();
$stats = ['orders'=>0,'templates'=>0];
if ($db) {
  $res = $db->query('SELECT COUNT(*) AS c FROM orders'); $stats['orders'] = $res ? (int)$res->fetch_assoc()['c'] : 0;
  $res = $db->query('SELECT COUNT(*) AS c FROM templates'); $stats['templates'] = $res ? (int)$res->fetch_assoc()['c'] : 0;
  $db->close();
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <div class="nav">
    <div class="container nav-inner">
      <div class="brand"><div class="logo"></div><div>Admin</div></div>
      <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="templates.php">Template</a></li>
        <li><a href="orders.php">Pesanan</a></li>
        <li><a href="../logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
  <main class="section">
    <div class="container">
      <h2 data-reveal>Ringkasan</h2>
      <div class="grid">
        <div class="card" data-reveal>
          <h3>Total Pesanan</h3>
          <p style="font-size:28px; color:#fff; font-weight:800;"><?php echo (int)$stats['orders']; ?></p>
        </div>
        <div class="card" data-reveal>
          <h3>Total Template</h3>
          <p style="font-size:28px; color:#fff; font-weight:800;"><?php echo (int)$stats['templates']; ?></p>
        </div>
      </div>
    </div>
  </main>
  <script src="../assets/js/app.js"></script>
</body>
</html>


