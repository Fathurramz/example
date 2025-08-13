<?php
require __DIR__ . '/../config/db.php';
header('Content-Type: text/plain; charset=utf-8');

echo "SESSION CHECK\n";
echo 'session_status=' . session_status() . "\n";
echo 'session_id=' . session_id() . "\n";
echo 'admin_id=' . ($_SESSION['admin_id'] ?? 'null') . "\n";
echo 'admin_name=' . ($_SESSION['admin_name'] ?? 'null') . "\n";
echo 'admin_role=' . ($_SESSION['admin_role'] ?? 'null') . "\n";

echo "\nKunjungi /login.php untuk login, lalu refresh halaman ini.\n";
echo "Catatan: hapus file ini setelah debug (tools/session_check.php).\n";


