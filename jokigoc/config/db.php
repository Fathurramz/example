<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

/**
 * Get MySQLi connection or null if not available.
 */
function get_db(): ?mysqli {
  $host = '127.0.0.1';
  $user = 'root';
  $pass = '';
  $name = 'jokigoc';
  $port = 3306;

  mysqli_report(MYSQLI_REPORT_OFF);
  $conn = @new mysqli($host, $user, $pass, $name, $port);
  if ($conn->connect_errno) {
    return null;
  }
  $conn->set_charset('utf8mb4');
  return $conn;
}

/**
 * Get setting value by key with default fallback
 */
function get_setting(string $key, string $default = ''): string {
  $db = get_db();
  if (!$db) {
    return $default;
  }
  $stmt = $db->prepare('SELECT value FROM settings WHERE `key` = ? LIMIT 1');
  if (!$stmt) {
    return $default;
  }
  $stmt->bind_param('s', $key);
  $stmt->execute();
  $stmt->bind_result($value);
  if ($stmt->fetch()) {
    $stmt->close();
    $db->close();
    return (string) $value;
  }
  $stmt->close();
  $db->close();
  return $default;
}

/**
 * Basic helper to escape HTML in templates
 */
function e(string $str): string {
  return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/**
 * Compute base URL of current script
 */
function base_url(): string {
  $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
  $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
  $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
  return $protocol . '://' . $host . ($scriptDir ? $scriptDir : '');
}

?>


