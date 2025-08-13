<?php
require __DIR__ . '/../config/db.php';
if (empty($_SESSION['admin_id'])) { header('Location: ../login.php'); exit; }
$db = get_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['status']) && $db) {
  $id = (int)$_POST['id'];
  $status = $_POST['status'];
  $allowed = ['new','process','done','cancel'];
  if (in_array($status, $allowed, true)) {
    $stmt = $db->prepare('UPDATE orders SET status = ? WHERE id = ?');
    $stmt->bind_param('si', $status, $id);
    $stmt->execute();
    $stmt->close();
  }
  header('Location: orders.php'); exit;
}

$orders = [];
if ($db) {
  $res = $db->query('SELECT id, order_code, order_type, customer_name, phone, email, status, created_at FROM orders ORDER BY id DESC');
  while ($row = $res->fetch_assoc()) { $orders[] = $row; }
  $db->close();
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kelola Pesanan</title>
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
      <h2 data-reveal>Daftar Pesanan</h2>
      <div class="card" data-reveal>
        <table>
          <thead>
            <tr><th>Kode</th><th>Jenis</th><th>Nama</th><th>Kontak</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr>
          </thead>
          <tbody>
            <?php foreach ($orders as $o): ?>
              <tr>
                <td><?php echo e($o['order_code']); ?></td>
                <td><?php echo e($o['order_type']); ?></td>
                <td><?php echo e($o['customer_name']); ?></td>
                <td><?php echo e($o['phone'] ?: $o['email']); ?></td>
                <td><?php echo e($o['status']); ?></td>
                <td><?php echo e($o['created_at']); ?></td>
                <td>
                  <form method="post" style="display:flex; gap:8px; align-items:center;">
                    <input type="hidden" name="id" value="<?php echo (int)$o['id']; ?>">
                    <select name="status" class="select">
                      <?php foreach (['new','process','done','cancel'] as $s): ?>
                        <option value="<?php echo $s; ?>" <?php echo $o['status'] === $s ? 'selected' : ''; ?>><?php echo $s; ?></option>
                      <?php endforeach; ?>
                    </select>
                    <button class="button" type="submit">Update</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
  <script src="../assets/js/app.js"></script>
</body>
</html>


