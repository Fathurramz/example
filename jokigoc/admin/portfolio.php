<?php
require __DIR__ . '/../config/db.php';
if (empty($_SESSION['admin_id'])) { header('Location: ../login.php'); exit; }
$db = get_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $db) {
  $action = $_POST['action'];
  if ($action === 'create') {
    $title = trim((string)$_POST['title']);
    $type = $_POST['type'] === 'Non-IT' ? 'Non-IT' : 'IT';
    $desc = trim((string)$_POST['description']);
    $link = trim((string)$_POST['external_link']);
    $images = [];
    if (!empty($_FILES['images']['name'][0])) {
      if (!is_dir('../assets/uploads')) { @mkdir('../assets/uploads', 0775, true); }
      foreach ($_FILES['images']['name'] as $i => $name) {
        if (empty($name)) continue;
        $fname = basename((string)$name);
        $safe = time() . '_' . $i . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/','_', $fname);
        $target = '../assets/uploads/' . $safe;
        if (move_uploaded_file($_FILES['images']['tmp_name'][$i], $target)) {
          $images[] = substr($target, 3);
        }
      }
    }
    $imagesJson = $images ? json_encode($images) : null;
    $stmt = $db->prepare('INSERT INTO portfolio(title, type, description, images_json, external_link) VALUES(?,?,?,?,?)');
    $stmt->bind_param('sssss', $title, $type, $desc, $imagesJson, $link);
    $stmt->execute();
    $stmt->close();
    header('Location: portfolio.php'); exit;
  }
  if ($action === 'delete') {
    $id = (int)$_POST['id'];
    $stmt = $db->prepare('DELETE FROM portfolio WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    header('Location: portfolio.php'); exit;
  }
}

$items = [];
if ($db) {
  $res = $db->query('SELECT id, title, type, external_link, created_at FROM portfolio ORDER BY id DESC');
  while ($row = $res->fetch_assoc()) { $items[] = $row; }
  $db->close();
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kelola Portofolio</title>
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
        <li><a href="portfolio.php">Portofolio</a></li>
        <li><a href="../logout.php">Logout</a></li>
      </ul>
    </div>
  </div>

  <main class="section">
    <div class="container">
      <h2 data-reveal>Tambah Portofolio</h2>
      <div class="card" data-reveal>
        <form class="form" method="post" enctype="multipart/form-data">
          <input type="hidden" name="action" value="create">
          <div><label style="color:#e2e8f0; font-weight:600;">Judul</label><input class="input" name="title" required></div>
          <div>
            <label style="color:#e2e8f0; font-weight:600;">Kategori</label>
            <select class="select" name="type"><option value="IT">IT</option><option value="Non-IT">Non-IT</option></select>
          </div>
          <div><label style="color:#e2e8f0; font-weight:600;">Deskripsi</label><textarea class="textarea" name="description" rows="4"></textarea></div>
          <div><label style="color:#e2e8f0; font-weight:600;">Gambar (bisa banyak)</label><input class="input" name="images[]" type="file" accept="image/*" multiple></div>
          <div><label style="color:#e2e8f0; font-weight:600;">Link Eksternal (opsional)</label><input class="input" name="external_link" type="url"></div>
          <button class="button" type="submit">Simpan</button>
        </form>
      </div>

      <h2 data-reveal>Daftar Portofolio</h2>
      <div class="card" data-reveal>
        <table>
          <thead><tr><th>Judul</th><th>Tipe</th><th>Tanggal</th><th>Link</th><th>Aksi</th></tr></thead>
          <tbody>
            <?php foreach ($items as $it): ?>
              <tr>
                <td><?php echo e($it['title']); ?></td>
                <td><?php echo e($it['type']); ?></td>
                <td><?php echo e($it['created_at']); ?></td>
                <td><?php echo e($it['external_link'] ?: '-'); ?></td>
                <td>
                  <form method="post" onsubmit="return confirm('Hapus item ini?');">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?php echo (int)$it['id']; ?>">
                    <button class="button" style="background:#ef4444; color:#fff;">Hapus</button>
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


