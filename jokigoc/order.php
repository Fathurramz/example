<?php
require __DIR__ . '/config/db.php';
$db = get_db();
$siteName = get_setting('site_name', 'JokiGoC');
$waNumber = get_setting('wa_number', '081270934893');

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $orderType = isset($_POST['order_type']) ? trim((string)$_POST['order_type']) : '';
  $name = isset($_POST['customer_name']) ? trim((string)$_POST['customer_name']) : '';
  $email = isset($_POST['email']) ? trim((string)$_POST['email']) : '';
  $phone = isset($_POST['phone']) ? trim((string)$_POST['phone']) : '';
  $notes = isset($_POST['notes']) ? trim((string)$_POST['notes']) : '';
  $preferred = isset($_POST['preferred']) ? trim((string)$_POST['preferred']) : 'wa';
  $serviceId = isset($_POST['service_id']) ? (int)$_POST['service_id'] : null;
  $templateId = isset($_POST['template_id']) ? (int)$_POST['template_id'] : null;

  if ($name === '') $errors[] = 'Nama wajib diisi';
  if ($phone === '' && $email === '') $errors[] = 'Isi minimal salah satu kontak (WA atau Email)';
  if (!in_array($orderType, ['service', 'template'], true)) $errors[] = 'Jenis order tidak valid';

  $attachmentPath = null;
  if (!empty($_FILES['attachment']['name'])) {
    $tmp = $_FILES['attachment']['tmp_name'];
    $fname = basename((string)$_FILES['attachment']['name']);
    $ext = strtolower(pathinfo($fname, PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','pdf','zip','rar'];
    if (!in_array($ext, $allowed, true)) {
      $errors[] = 'File tidak diizinkan';
    } else if ($_FILES['attachment']['size'] > 5 * 1024 * 1024) {
      $errors[] = 'Ukuran file maksimal 5MB';
    } else {
      $safeName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $fname);
      $target = 'assets/uploads/' . $safeName;
      if (!is_dir('assets/uploads')) { @mkdir('assets/uploads', 0775, true); }
      if (move_uploaded_file($tmp, $target)) { $attachmentPath = $target; }
    }
  }

  if (empty($errors) && $db) {
    $orderCode = strtoupper(substr(bin2hex(random_bytes(6)), 0, 10));
    $stmt = $db->prepare('INSERT INTO orders(order_code, order_type, service_id, template_id, customer_name, email, phone, notes, preferred_channel, attachment_path) VALUES(?,?,?,?,?,?,?,?,?,?)');
    $sid = $serviceId ?: null; $tid = $templateId ?: null;
    $stmt->bind_param('ssiiisssss', $orderCode, $orderType, $sid, $tid, $name, $email, $phone, $notes, $preferred, $attachmentPath);
    if ($stmt->execute()) {
      $success = true;
      $_SESSION['last_order_code'] = $orderCode;
      header('Location: order.php?success=1&code=' . urlencode($orderCode));
      exit;
    } else {
      $errors[] = 'Gagal menyimpan pesanan';
    }
    $stmt->close();
    $db->close();
  }
}

$siteTitle = 'Order Layanan - ' . $siteName;
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo e($siteTitle); ?></title>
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
      <h2 data-reveal>Form Pemesanan</h2>

      <?php if (!empty($_GET['success']) && isset($_GET['code'])): ?>
        <?php $code = e((string)$_GET['code']); ?>
        <div class="card" data-reveal>
          <p>Pesanan berhasil dikirim. Kode Order: <strong><?php echo $code; ?></strong></p>
          <div class="cta">
            <a class="btn" href="#" onclick="openWhatsAppPrefilled('Halo Admin, saya barusan membuat pesanan dengan kode: <?php echo $code; ?>'); return false;">Chat Admin</a>
          </div>
        </div>
      <?php endif; ?>

      <?php if (!empty($errors)): ?>
        <div class="card" data-reveal>
          <ul style="margin:0; padding-left:18px; color:#ef9ca9;">
            <?php foreach ($errors as $err): ?>
              <li><?php echo e($err); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form class="form" method="post" enctype="multipart/form-data" data-reveal>
        <div>
          <label for="order_type" style="color:#e2e8f0; font-weight:600;">Jenis Pesanan</label>
          <select id="order_type" name="order_type" class="select" required>
            <option value="service">Jasa (IT / Non-IT)</option>
            <option value="template">Template</option>
          </select>
        </div>
        <div>
          <label for="customer_name" style="color:#e2e8f0; font-weight:600;">Nama</label>
          <input id="customer_name" name="customer_name" type="text" class="input" required>
        </div>
        <div style="display:grid; grid-template-columns: repeat(2, 1fr); gap: 12px;">
          <div>
            <label for="phone" style="color:#e2e8f0; font-weight:600;">WhatsApp</label>
            <input id="phone" name="phone" type="text" class="input" placeholder="62xxxxxxxxxx">
          </div>
          <div>
            <label for="email" style="color:#e2e8f0; font-weight:600;">Email</label>
            <input id="email" name="email" type="email" class="input" placeholder="email@domain.com">
          </div>
        </div>
        <div>
          <label for="notes" style="color:#e2e8f0; font-weight:600;">Detail Pesanan</label>
          <textarea id="notes" name="notes" rows="5" class="textarea" placeholder="Jelaskan kebutuhan Anda..."></textarea>
        </div>
        <div>
          <label for="attachment" style="color:#e2e8f0; font-weight:600;">Lampiran (opsional)</label>
          <input id="attachment" name="attachment" type="file" class="input" accept=".jpg,.jpeg,.png,.pdf,.zip,.rar">
        </div>
        <div>
          <label for="preferred" style="color:#e2e8f0; font-weight:600;">Preferensi Komunikasi</label>
          <select id="preferred" name="preferred" class="select">
            <option value="wa">WhatsApp</option>
            <option value="email">Email</option>
          </select>
        </div>
        <button class="button" type="submit">Kirim Pesanan</button>
      </form>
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


