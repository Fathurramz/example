<?php
require __DIR__ . '/config/db.php';
$db = get_db();
$siteName = get_setting('site_name', 'JokiGoC');
$waNumber = get_setting('wa_number', '081270934893');

$items = [];
if ($db) {
  $res = $db->query('SELECT id, title, type, description, images_json, external_link, created_at FROM portfolio ORDER BY id DESC');
  while ($row = $res->fetch_assoc()) { $items[] = $row; }
  $res && $res->close();
  $db->close();
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Portofolio - <?php echo e($siteName); ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body data-wa="<?php echo e($waNumber); ?>">
  <div class="nav">
    <div class="container nav-inner">
      <div class="brand"><div class="logo"></div><div><?php echo e($siteName); ?></div></div>
      <ul>
        <li><a href="index.php#jasa">Jasa</a></li>
        <li><a href="template.php">Template</a></li>
        <li><a href="portfolio.php">Portofolio</a></li>
        <li><a href="order.php">Order</a></li>
        <li><a href="contact.php">Kontak</a></li>
      </ul>
    </div>
  </div>

  <main class="section">
    <div class="container">
      <h2 data-reveal>Portofolio</h2>
      <?php if (empty($items)): ?>
        <p style="color:#94a3b8">Belum ada portofolio.</p>
      <?php else: ?>
        <div class="grid">
          <?php foreach ($items as $it): ?>
            <?php $imgs = []; if (!empty($it['images_json'])) { $decoded = json_decode($it['images_json'], true); if (is_array($decoded)) { $imgs = $decoded; } } ?>
            <div class="card" data-reveal style="grid-column: span 6;">
              <?php if (!empty($imgs)): ?>
                <img src="<?php echo e($imgs[0]); ?>" alt="<?php echo e($it['title']); ?>" style="border-radius:12px; margin-bottom:10px;">
              <?php endif; ?>
              <span class="badge"><?php echo e($it['type']); ?></span>
              <h3 style="margin-top:8px; color:#fff;"><?php echo e($it['title']); ?></h3>
              <p><?php echo nl2br(e($it['description'] ?? '')); ?></p>
              <?php if (!empty($it['external_link'])): ?>
                <div class="cta" style="margin-top:8px;"><a class="btn secondary" target="_blank" rel="noopener" href="<?php echo e($it['external_link']); ?>">Lihat Detail</a></div>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <footer class="footer"><div class="container">© <?php echo date('Y'); ?> <?php echo e($siteName); ?>. All rights reserved.</div></footer>
  <script src="assets/js/app.js"></script>
</body>
</html>


