<?php
require __DIR__ . '/../config/db.php';
header('Content-Type: text/plain; charset=utf-8');

echo "DB CHECK\n";
$db = get_db();
if (!$db) { echo "Koneksi DB: GAGAL\n"; exit; }
echo "Koneksi DB: OK\n";

// database name info
$res = $db->query('SELECT DATABASE() AS db');
$row = $res ? $res->fetch_assoc() : null;
echo 'Database aktif: ' . ($row['db'] ?? 'unknown') . "\n";

// list admins
$admins = [];
$res = $db->query('SELECT id, username, password_hash FROM admins');
while ($r = $res->fetch_assoc()) { $admins[] = $r; }
echo 'Jumlah admin: ' . count($admins) . "\n";
foreach ($admins as $a) {
  $len = strlen($a['password_hash'] ?? '');
  $match = password_verify('Admin@123', $a['password_hash'] ?? '') ? 'MATCH' : 'NO_MATCH';
  echo "- username={$a['username']} hash_len={$len} verify(Admin@123)={$match}\n";
}

// quick reset via GET: ?reset=1 (optional & temporary)
if (isset($_GET['reset']) && $_GET['reset'] === '1') {
  $stmt = $db->prepare('UPDATE admins SET password_hash=? WHERE username=?');
  $hash = '$2y$10$4k1R9p8SRfZQ2aS9qj9X6eK8yFhE3o5nYqfD0M0rW2x8lU1L9V6wC'; // Admin@123
  $user = isset($_GET['user']) ? (string)$_GET['user'] : 'admin';
  $stmt->bind_param('ss', $hash, $user);
  $stmt->execute();
  echo "\nReset password untuk {$user} -> Admin@123 (rows={$stmt->affected_rows})\n";
}

// set custom password via GET: ?setpass=YourNewPass&user=admin
if (isset($_GET['setpass'])) {
  $newPass = (string)$_GET['setpass'];
  $userSet = isset($_GET['user']) ? (string)$_GET['user'] : 'admin';
  $newHash = password_hash($newPass, PASSWORD_BCRYPT);
  $stmt = $db->prepare('UPDATE admins SET password_hash=? WHERE username=?');
  $stmt->bind_param('ss', $newHash, $userSet);
  $stmt->execute();
  echo "\nSet password untuk {$userSet} -> (hash bcrypt) rows={$stmt->affected_rows}\n";
}

echo "\nCatatan: hapus file ini setelah selesai debug (tools/db_check.php).\n";


