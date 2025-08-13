<?php
require __DIR__ . '/config/db.php';
$siteName = get_setting('site_name', 'JokiGoC');
$waNumber = get_setting('wa_number', '081270934893');
$email = get_setting('email', 'admin@example.com');
$ig = get_setting('instagram', 'your_instagram');
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kontak - <?php echo e($siteName); ?></title>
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
      <h2 data-reveal>Kontak</h2>
      <div class="grid">
        <div class="card" data-reveal>
          <h3>WhatsApp</h3>
          <p><a href="#" onclick="openWhatsAppPrefilled('Halo Admin, saya ingin bertanya.'); return false;">+<?php echo e($waNumber); ?></a></p>
        </div>
        <div class="card" data-reveal>
          <h3>Email</h3>
          <p><a href="mailto:<?php echo e($email); ?>"><?php echo e($email); ?></a></p>
        </div>
        <div class="card" data-reveal>
          <h3>Instagram</h3>
          <p><a target="_blank" rel="noopener" href="https://instagram.com/<?php echo e($ig); ?>">@<?php echo e($ig); ?></a></p>
        </div>
      </div>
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


