<?php
require __DIR__ . '/../config/db.php';
if (empty($_SESSION['admin_id'])) { header('Location: ../login.php'); exit; }
$db = get_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
  $action = $_POST['action'];
  if ($action === 'create' && $db) {
    $title = trim((string)$_POST['title']);
    $price = (int)($_POST['price'] ?? 0);
    $slug = strtolower(trim(preg_replace('/[^a-z0-9-]+/i', '-', $title), '-')) . '-' . substr(sha1((string)microtime(true)),0,6);
    $desc = trim((string)$_POST['description']);
    $thumb = null; $preview = null; $file = null;

    foreach ([['thumbnail','thumb'],['preview','preview'],['file','file']] as $spec) {
      $field = $spec[0]; $prefix = $spec[1];
      if (!empty($_FILES[$field]['name'])) {
        $fname = basename((string)$_FILES[$field]['name']);
        $safe = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/','_', $fname);
        $target = '../assets/uploads/' . $safe;
        if (!is_dir('../assets/uploads')) { @mkdir('../assets/uploads', 0775, true); }
        if (move_uploaded_file($_FILES[$field]['tmp_name'], $target)) {
          if ($field === 'thumbnail') $thumb = substr($target, 3);
          if ($field === 'preview') $preview = substr($target, 3);
          if ($field === 'file') $file = substr($target, 3);
        }
      }
    }
    $stmt = $db->prepare('INSERT INTO templates(title, slug, description, price, thumbnail_path, preview_path, file_path, status) VALUES(?,?,?,?,?,?,?,"published")');
    $stmt->bind_param('sssisss', $title, $slug, $desc, $price, $thumb, $preview, $file);
    $stmt->execute();
    $stmt->close();
    header('Location: templates.php'); exit;
  }

  if ($action === 'delete' && $db) {
    $id = (int)$_POST['id'];
    $stmt = $db->prepare('DELETE FROM templates WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    header('Location: templates.php'); exit;
  }
}

$templates = [];
if ($db) {
  $res = $db->query('SELECT id, title, price, slug FROM templates ORDER BY id DESC');
  while ($row = $res->fetch_assoc()) { $templates[] = $row; }
  $db->close();
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kelola Template</title>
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
      <h2 data-reveal>Tambah Template</h2>
      <div class="card" data-reveal>
        <form class="form" method="post" enctype="multipart/form-data">
          <input type="hidden" name="action" value="create">
          <div>
            <label style="color:#e2e8f0; font-weight:600;">Judul</label>
            <input class="input" name="title" required>
          </div>
          <div>
            <label style="color:#e2e8f0; font-weight:600;">Deskripsi</label>
            <textarea class="textarea" name="description" rows="4"></textarea>
          </div>
          <div style="display:grid; grid-template-columns: repeat(3,1fr); gap:12px;">
            <div>
              <label style="color:#e2e8f0; font-weight:600;">Harga</label>
              <input class="input" name="price" type="number" min="0" value="0">
            </div>
            <div>
              <label style="color:#e2e8f0; font-weight:600;">Thumbnail</label>
              <input class="input" name="thumbnail" type="file" accept="image/*">
            </div>
            <div>
              <label style="color:#e2e8f0; font-weight:600;">Preview</label>
              <input class="input" name="preview" type="file" accept="image/*,video/*">
            </div>
          </div>
          <div>
            <label style="color:#e2e8f0; font-weight:600;">File Template</label>
            <input class="input" name="file" type="file" accept=".zip,.rar,.pdf">
          </div>
          <button class="button" type="submit">Simpan</button>
        </form>
      </div>

      <h2 data-reveal>Daftar Template</h2>
      <div class="card" data-reveal>
        <table>
          <thead>
            <tr><th>Judul</th><th>Harga</th><th>Slug</th><th>Aksi</th></tr>
          </thead>
          <tbody>
            <?php foreach ($templates as $t): ?>
              <tr>
                <td><?php echo e($t['title']); ?></td>
                <td>Rp <?php echo number_format((int)$t['price'], 0, ',', '.'); ?></td>
                <td><?php echo e($t['slug']); ?></td>
                <td>
                  <form method="post" onsubmit="return confirm('Hapus template ini?');" style="display:inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?php echo (int)$t['id']; ?>">
                    <button class="button" style="background:#ef4444; color:#fff;">Hapus</button>
                  </form>
                  <a class="button" style="background:#22d3ee; color:#0b1020;" href="../template_detail.php?slug=<?php echo e($t['slug']); ?>" target="_blank">Lihat</a>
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


