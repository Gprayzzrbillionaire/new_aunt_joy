<?php
// public/db.php
$CFG = [
  'host' => 'localhost',
  'name' => 'new_aunt_joy_db',
  'user' => 'root',
  'pass' => '',
  'charset' => 'utf8mb4'
];

function db(): PDO {
  static $pdo = null;
  global $CFG;
  if ($pdo === null) {
    $dsn = "mysql:host={$CFG['host']};dbname={$CFG['name']};charset={$CFG['charset']}";
    try {
      $pdo = new PDO($dsn, $CFG['user'], $CFG['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
      ]);
    } catch (PDOException $e) {
      die('Database connection failed: ' . $e->getMessage());
    }
  }
  return $pdo;
}