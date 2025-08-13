<?php
require __DIR__ . '/config/db.php';
$siteName = get_setting('site_name', 'JokiGoC');
$waNumber = get_setting('wa_number', '081270934893');
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tentang Kami - <?php echo e($siteName); ?></title>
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
      <h2 data-reveal>Tentang <?php echo e($siteName); ?></h2>
      <div class="card" data-reveal>
        <p><?php echo e($siteName); ?> menyediakan layanan joki tugas IT & Non-IT, pembuatan website dan mobile apps, serta penjualan template profesional. Kami mengutamakan kualitas, kecepatan, dan komunikasi yang jelas.</p>
        <p>Visi kami adalah membantu klien mencapai tujuan lebih cepat dengan solusi yang rapi, modern, dan mudah dikembangkan.</p>
      </div>
      <div class="grid" style="margin-top:16px;">
        <div class="card" data-reveal><h3>Keunggulan</h3><p>Respons cepat, hasil profesional, harga fleksibel.</p></div>
        <div class="card" data-reveal><h3>Teknologi</h3><p>Stack modern, clean code, performa optimal.</p></div>
      </div>
    </div>
  </main>

  <footer class="footer"><div class="container">© <?php echo date('Y'); ?> <?php echo e($siteName); ?>. All rights reserved.</div></footer>
  <script src="assets/js/app.js"></script>
</body>
</html>


