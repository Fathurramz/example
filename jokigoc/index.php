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
  <title><?php echo e($siteName); ?> - Joki & Template</title>
  <meta name="description" content="Jasa joki tugas IT & Non-IT, pembuatan website, mobile apps, serta penjualan template siap pakai.">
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
        <li><a href="#jasa">Jasa</a></li>
        <li><a href="#templates">Template</a></li>
        <li><a href="#portofolio">Portofolio</a></li>
        <li><a href="order.php">Order</a></li>
        <li><a href="contact.php">Kontak</a></li>
      </ul>
    </div>
  </div>

  <main>
    <section class="hero">
      <div class="glow"></div>
      <div class="container">
        <h1 data-reveal>Solusi Cepat Joki & Template Profesional</h1>
        <p data-reveal>Butuh proyek IT, tugas Non-IT, atau template siap pakai? Kami bantu dari ide sampai jadi, dengan kualitas profesional dan proses cepat.</p>
        <div class="cta" data-reveal>
          <a class="btn" href="#templates">Lihat Template</a>
          <a class="btn secondary" href="order.php">Pesan Jasa</a>
        </div>

        <div class="features">
          <div class="card" data-reveal>
            <div class="icon">⚡</div>
            <h3>Respons Cepat</h3>
            <p>Support WhatsApp dan progress terpantau.</p>
          </div>
          <div class="card" data-reveal>
            <div class="icon">🎯</div>
            <h3>Profesional</h3>
            <p>Hasil rapi, clean code, dan performa optimal.</p>
          </div>
          <div class="card" data-reveal>
            <div class="icon">🧩</div>
            <h3>Template Siap Pakai</h3>
            <p>Pilih, preview, langsung gunakan atau modifikasi.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="section" id="jasa">
      <div class="container">
        <h2 data-reveal>Kategori Jasa</h2>
        <div class="grid">
          <div class="card" data-reveal>
            <span class="badge">IT</span>
            <h3>Template & Desain</h3>
            <p>UI Kit, landing page, presentasi premium.</p>
          </div>
          <div class="card" data-reveal>
            <span class="badge">IT</span>
            <h3>Pembuatan Website</h3>
            <p>Company profile, e-commerce, custom system.</p>
          </div>
          <div class="card" data-reveal>
            <span class="badge">IT</span>
            <h3>Pembuatan Mobile Apps</h3>
            <p>Android/iOS hybrid, performa ringan.</p>
          </div>
          <div class="card" data-reveal>
            <span class="badge">IT</span>
            <h3>Joki Tugas IT</h3>
            <p>Algoritma, web, database, laporan teknis.</p>
          </div>
          <div class="card" data-reveal>
            <span class="badge">Non-IT</span>
            <h3>Joki Sekolah/Kuliah</h3>
            <p>Esai, rangkuman, penelitian ringan.</p>
          </div>
          <div class="card" data-reveal>
            <span class="badge">Non-IT</span>
            <h3>Pengetikan & Penerjemahan</h3>
            <p>Rapid typing, translate ID-EN/EN-ID.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="section" id="templates">
      <div class="container">
        <h2 data-reveal>Template Unggulan</h2>
        <p class="" data-reveal>Jelajahi katalog lengkap di halaman template.</p>
        <div class="cta" data-reveal>
          <a class="btn" href="template.php">Buka Katalog Template</a>
          <a class="btn secondary" href="order.php">Minta Kustom</a>
        </div>
      </div>
    </section>

    <section class="section" id="portofolio">
      <div class="container">
        <h2 data-reveal>Portofolio</h2>
        <p data-reveal>Contoh hasil pekerjaan terbaik kami.</p>
        <div class="grid">
          <div class="card" data-reveal>
            <h3>Website Toko</h3>
            <p>E-commerce modern dengan integrasi pembayaran.</p>
          </div>
          <div class="card" data-reveal>
            <h3>Aplikasi Mobile</h3>
            <p>App ringan untuk pemesanan layanan.</p>
          </div>
          <div class="card" data-reveal>
            <h3>Template Presentasi</h3>
            <p>Slide deck premium siap pakai.</p>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container">
      <div>© <?php echo date('Y'); ?> <?php echo e($siteName); ?>. All rights reserved.</div>
    </div>
  </footer>

  <script src="assets/js/app.js"></script>
</body>
</html>


