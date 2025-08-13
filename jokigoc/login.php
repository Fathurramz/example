<?php
require __DIR__ . '/config/db.php';
$siteName = get_setting('site_name', 'JokiGoC');
$waNumber = get_setting('wa_number', '081270934893');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = isset($_POST['username']) ? trim((string)$_POST['username']) : '';
  $password = isset($_POST['password']) ? (string)$_POST['password'] : '';
  $db = get_db();
  if ($db) {
    $stmt = $db->prepare('SELECT id, username, password_hash, role FROM admins WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
      if (password_verify($password, $row['password_hash'])) {
        $_SESSION['admin_id'] = (int)$row['id'];
        $_SESSION['admin_name'] = $row['username'];
        $_SESSION['admin_role'] = $row['role'];
        header('Location: admin/dashboard.php');
        exit;
      }
    }
    $error = 'Login gagal. Periksa username/password.';
    $stmt->close();
    $db->close();
  } else {
    $error = 'Koneksi database gagal.';
  }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Admin - <?php echo e($siteName); ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body data-wa="<?php echo e($waNumber); ?>">
  <main class="section" style="min-height:100vh; display:grid; place-items:center;">
    <div class="container" style="max-width:520px;">
      <div class="card" data-reveal>
        <h2 style="margin-top:0;">Login Admin</h2>
        <?php if ($error): ?>
          <div style="color:#ef9ca9; margin-bottom:8px;"><?php echo e($error); ?></div>
        <?php endif; ?>
        <form method="post" class="form">
          <div>
            <label for="username" style="color:#e2e8f0; font-weight:600;">Username</label>
            <input id="username" name="username" type="text" class="input" required>
          </div>
          <div>
            <label for="password" style="color:#e2e8f0; font-weight:600;">Password</label>
            <input id="password" name="password" type="password" class="input" required>
          </div>
          <button class="button" type="submit">Masuk</button>
        </form>
      </div>
    </div>
  </main>
  <script src="assets/js/app.js"></script>
</body>
</html>


