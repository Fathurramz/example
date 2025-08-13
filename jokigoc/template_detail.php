<?php
require __DIR__ . '/config/db.php';
$db = get_db();
$siteName = get_setting('site_name', 'JokiGoC');
$waNumber = get_setting('wa_number', '081270934893');
$slug = isset($_GET['slug']) ? trim((string)$_GET['slug']) : '';
$tpl = null;
if ($db && $slug !== '') {
  $stmt = $db->prepare('SELECT id, title, description, price, thumbnail_path, preview_path, file_path FROM templates WHERE slug = ? LIMIT 1');
  $stmt->bind_param('s', $slug);
  $stmt->execute();
  $res = $stmt->get_result();
  $tpl = $res->fetch_assoc();
  $stmt->close();
  $db->close();
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $tpl ? e($tpl['title']) : 'Template'; ?> - <?php echo e($siteName); ?></title>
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
      <?php if (!$tpl): ?>
        <p style="color:#94a3b8">Template tidak ditemukan.</p>
      <?php else: ?>
        <h2 data-reveal><?php echo e($tpl['title']); ?></h2>
        <div class="grid">
          <div class="card" style="grid-column: span 7;" data-reveal>
            <?php if (!empty($tpl['preview_path'])): ?>
              <img src="<?php echo e($tpl['preview_path']); ?>" alt="Preview" style="border-radius:12px;">
            <?php elseif (!empty($tpl['thumbnail_path'])): ?>
              <img src="<?php echo e($tpl['thumbnail_path']); ?>" alt="Preview" style="border-radius:12px;">
            <?php endif; ?>
          </div>
          <div class="card" style="grid-column: span 5;" data-reveal>
            <span class="badge">Rp <?php echo number_format((int)$tpl['price'], 0, ',', '.'); ?></span>
            <p style="margin-top:10px;"><?php echo nl2br(e($tpl['description'] ?? '')); ?></p>
            <div class="cta" style="margin-top:16px;">
              <a class="btn" href="#" onclick="openWhatsAppPrefilled('Halo Admin, saya ingin membeli template: <?php echo e($tpl['title']); ?> (Rp <?php echo number_format((int)$tpl['price'], 0, ',', '.'); ?>)'); return false;">Beli via WhatsApp</a>
              <?php if (!empty($tpl['file_path'])): ?>
                <a class="btn secondary" href="<?php echo e($tpl['file_path']); ?>" download>Download Contoh</a>
              <?php endif; ?>
            </div>
          </div>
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


