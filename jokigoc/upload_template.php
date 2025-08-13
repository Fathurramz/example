<?php
require __DIR__ . '/config/db.php';
if (empty($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
header('Location: admin/templates.php');
exit;


