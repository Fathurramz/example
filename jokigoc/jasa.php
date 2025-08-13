<?php
require __DIR__ . '/config/db.php';
$db = get_db();
$siteName = get_setting('site_name', 'JokiGoC');
$waNumber = get_setting('wa_number', '081270934893');

$categories = [];
$servicesByCat = [];
if ($db) {
  $cres = $db->query('SELECT id, name, type, slug FROM service_categories ORDER BY type, name');
  while ($row = $cres->fetch_assoc()) { $categories[] = $row; }
  $cres && $cres->close();

  $sres = $db->query('SELECT s.id, s.title, s.description, s.price_min, s.price_max, s.is_active, s.category_id FROM services s ORDER BY s.id DESC');
  while ($r = $sres->fetch_assoc()) { $servicesByCat[(int)$r['category_id']][] = $r; }
  $sres && $sres->close();
  $db->close();
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Jasa - <?php echo e($siteName); ?></title>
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
      <h2 data-reveal>Daftar Jasa</h2>

      <?php if (empty($categories)): ?>
        <p style="color:#94a3b8">Belum ada kategori jasa.</p>
      <?php else: ?>
        <div class="grid">
          <?php foreach ($categories as $cat): ?>
            <div class="card" data-reveal style="grid-column: span 6;">
              <div class="badge"><?php echo e($cat['type']); ?></div>
              <h3 style="margin-top:8px; color:#fff;"><?php echo e($cat['name']); ?></h3>
              <?php $items = $servicesByCat[(int)$cat['id']] ?? []; ?>
              <?php if (empty($items)): ?>
                <p style="color:#94a3b8">Belum ada layanan.</p>
              <?php else: ?>
                <ul style="margin:10px 0 0 16px; color:#e2e8f0;">
                  <?php foreach ($items as $svc): ?>
                    <li style="margin-bottom:6px;">
                      <strong><?php echo e($svc['title']); ?></strong>
                      <?php if ($svc['price_min'] || $svc['price_max']): ?>
                        <span style="color:#94a3b8;"> — Rp <?php echo number_format((int)($svc['price_min'] ?? 0),0,',','.'); ?><?php echo $svc['price_max']? ' - ' . number_format((int)$svc['price_max'],0,',','.') : '+'; ?></span>
                      <?php endif; ?>
                      <?php if (!empty($svc['description'])): ?>
                        <div style="color:#94a3b8; font-size:14px; margin-top:4px;"><?php echo e($svc['description']); ?></div>
                      <?php endif; ?>
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
              <div class="cta" style="margin-top:14px;">
                <a class="btn" href="order.php">Pesan</a>
              </div>
            </div>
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


