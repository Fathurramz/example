<?php
require __DIR__ . '/../config/db.php';
if (empty($_SESSION['admin_id'])) { header('Location: ../login.php'); exit; }
$db = get_db();

if ($db && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['scope'])) {
  if ($_POST['scope'] === 'category') {
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
      $name = trim((string)$_POST['name']);
      $type = $_POST['type'] === 'Non-IT' ? 'Non-IT' : 'IT';
      $slug = strtolower(trim(preg_replace('/[^a-z0-9-]+/i', '-', $name), '-'));
      $stmt = $db->prepare('INSERT INTO service_categories(name, type, slug) VALUES(?,?,?)');
      $stmt->bind_param('sss', $name, $type, $slug);
      $stmt->execute();
      $stmt->close();
    }
    if ($action === 'delete') {
      $id = (int)$_POST['id'];
      $stmt = $db->prepare('DELETE FROM service_categories WHERE id = ?');
      $stmt->bind_param('i', $id);
      $stmt->execute();
      $stmt->close();
    }
    header('Location: services.php'); exit;
  }

  if ($_POST['scope'] === 'service') {
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
      $categoryId = (int)$_POST['category_id'];
      $title = trim((string)$_POST['title']);
      $desc = trim((string)$_POST['description']);
      $priceMin = (int)($_POST['price_min'] ?? 0);
      $priceMax = (int)($_POST['price_max'] ?? 0);
      $isActive = isset($_POST['is_active']) ? 1 : 0;
      $stmt = $db->prepare('INSERT INTO services(category_id, title, description, price_min, price_max, is_active) VALUES(?,?,?,?,?,?)');
      $stmt->bind_param('issiii', $categoryId, $title, $desc, $priceMin, $priceMax, $isActive);
      $stmt->execute();
      $stmt->close();
    }
    if ($action === 'delete') {
      $id = (int)$_POST['id'];
      $stmt = $db->prepare('DELETE FROM services WHERE id = ?');
      $stmt->bind_param('i', $id);
      $stmt->execute();
      $stmt->close();
    }
    header('Location: services.php'); exit;
  }
}

$categories = [];
$services = [];
if ($db) {
  $cres = $db->query('SELECT id, name, type FROM service_categories ORDER BY type, name');
  while ($row = $cres->fetch_assoc()) { $categories[] = $row; }
  $sres = $db->query('SELECT s.id, s.title, s.price_min, s.price_max, s.is_active, c.name AS category FROM services s JOIN service_categories c ON c.id = s.category_id ORDER BY s.id DESC');
  while ($row = $sres->fetch_assoc()) { $services[] = $row; }
  $db->close();
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kelola Layanan</title>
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
        <li><a href="services.php">Layanan</a></li>
        <li><a href="templates.php">Template</a></li>
        <li><a href="orders.php">Pesanan</a></li>
        <li><a href="portfolio.php">Portofolio</a></li>
        <li><a href="../logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
  <main class="section">
    <div class="container">
      <h2 data-reveal>Kategori Layanan</h2>
      <div class="card" data-reveal>
        <form class="form" method="post" style="margin-bottom:12px;">
          <input type="hidden" name="scope" value="category">
          <input type="hidden" name="action" value="create">
          <div style="display:grid; grid-template-columns: 1fr 160px 120px; gap:12px;">
            <input class="input" name="name" placeholder="Nama kategori" required>
            <select class="select" name="type"><option value="IT">IT</option><option value="Non-IT">Non-IT</option></select>
            <button class="button" type="submit">Tambah</button>
          </div>
        </form>
        <table>
          <thead><tr><th>Nama</th><th>Tipe</th><th>Aksi</th></tr></thead>
          <tbody>
            <?php foreach ($categories as $c): ?>
              <tr>
                <td><?php echo e($c['name']); ?></td>
                <td><?php echo e($c['type']); ?></td>
                <td>
                  <form method="post" onsubmit="return confirm('Hapus kategori ini? Akan menghapus layanan terkait.');" style="display:inline;">
                    <input type="hidden" name="scope" value="category">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?php echo (int)$c['id']; ?>">
                    <button class="button" style="background:#ef4444; color:#fff;">Hapus</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <h2 data-reveal>Layanan</h2>
      <div class="card" data-reveal>
        <form class="form" method="post" style="margin-bottom:12px;">
          <input type="hidden" name="scope" value="service">
          <input type="hidden" name="action" value="create">
          <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px;">
            <div>
              <label style="color:#e2e8f0; font-weight:600;">Kategori</label>
              <select class="select" name="category_id">
                <?php foreach ($categories as $c): ?>
                  <option value="<?php echo (int)$c['id']; ?>"><?php echo e($c['name']); ?> (<?php echo e($c['type']); ?>)</option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label style="color:#e2e8f0; font-weight:600;">Judul</label>
              <input class="input" name="title" required>
            </div>
            <div style="grid-column: span 2;">
              <label style="color:#e2e8f0; font-weight:600;">Deskripsi</label>
              <textarea class="textarea" name="description" rows="3"></textarea>
            </div>
            <div>
              <label style="color:#e2e8f0; font-weight:600;">Harga Minimum</label>
              <input class="input" name="price_min" type="number" min="0" value="0">
            </div>
            <div>
              <label style="color:#e2e8f0; font-weight:600;">Harga Maksimum</label>
              <input class="input" name="price_max" type="number" min="0" value="0">
            </div>
            <div style="grid-column: span 2; display:flex; align-items:center; gap:10px;">
              <input type="checkbox" id="is_active" name="is_active" checked>
              <label for="is_active" style="color:#e2e8f0;">Aktif</label>
            </div>
          </div>
          <button class="button" type="submit">Tambah Layanan</button>
        </form>

        <table>
          <thead><tr><th>Judul</th><th>Kategori</th><th>Harga</th><th>Status</th><th>Aksi</th></tr></thead>
          <tbody>
            <?php foreach ($services as $s): ?>
              <tr>
                <td><?php echo e($s['title']); ?></td>
                <td><?php echo e($s['category']); ?></td>
                <td>Rp <?php echo number_format((int)$s['price_min'],0,',','.'); ?> - Rp <?php echo number_format((int)$s['price_max'],0,',','.'); ?></td>
                <td><?php echo $s['is_active'] ? 'aktif' : 'nonaktif'; ?></td>
                <td>
                  <form method="post" onsubmit="return confirm('Hapus layanan ini?');" style="display:inline;">
                    <input type="hidden" name="scope" value="service">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?php echo (int)$s['id']; ?>">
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


