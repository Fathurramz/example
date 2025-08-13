<?php
require __DIR__ . '/config/db.php';
$db = get_db();
$siteName = get_setting('site_name', 'JokiGoC');
$waNumber = get_setting('wa_number', '081270934893');

$category = isset($_GET['cat']) ? trim((string)$_GET['cat']) : '';
$templates = [];
if ($db) {
  $sql = 'SELECT t.id, t.title, t.slug, t.price, t.thumbnail_path, c.name AS category
          FROM templates t LEFT JOIN template_categories c ON c.id = t.category_id
          WHERE t.status = "published"';
  $params = [];
  if ($category !== '') {
    $sql .= ' AND c.slug = ?';
    $stmt = $db->prepare($sql);
    $stmt->bind_param('s', $category);
  } else {
    $stmt = $db->prepare($sql);
  }
  $stmt->execute();
  $res = $stmt->get_result();
  while ($row = $res->fetch_assoc()) { $templates[] = $row; }
  $stmt->close();
  $db->close();
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Katalog Template - <?php echo e($siteName); ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body data-wa="<?php echo e($waNumber); ?>">
  <div class="nav">
    <div class="container nav-inner">
      <div class="brand">
        <div class="logo"></div>
        <div><?php echo e($siteName); ?></div>
      </div>
      <ul>
        <li><a href="index.php#jasa">Jasa</a></li>
        <li><a href="template.php">Template</a></li>
        <li><a href="index.php#portofolio">Portofolio</a></li>
        <li><a href="order.php">Order</a></li>
        <li><a href="contact.php">Kontak</a></li>
      </ul>
    </div>
  </div>

  <main class="section">
    <div class="container">
      <h2 data-reveal>Katalog Template</h2>
      <?php if (empty($templates)): ?>
        <p data-reveal class="" style="color:#94a3b8">Belum ada template yang dipublikasikan.</p>
      <?php else: ?>
        <div class="grid">
          <?php foreach ($templates as $t): ?>
            <a class="card" data-reveal href="template_detail.php?slug=<?php echo e($t['slug']); ?>">
              <?php if (!empty($t['thumbnail_path'])): ?>
                <img src="<?php echo e($t['thumbnail_path']); ?>" alt="<?php echo e($t['title']); ?>" style="border-radius:12px; margin-bottom:10px;">
              <?php endif; ?>
              <span class="badge">Rp <?php echo number_format((int)$t['price'], 0, ',', '.'); ?></span>
              <h3 style="margin-top:8px; color:#fff;"><?php echo e($t['title']); ?></h3>
              <p><?php echo e($t['category'] ?? 'Umum'); ?></p>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <footer class="footer">
    <div class="container">
      <div>© <?php echo date('Y'); ?> <?php echo e($siteName); ?>. All rights reserved.</div>
    </div>
  </footer>

  <script src="assets/js/app.js"></script>
  </body>
  </html>


