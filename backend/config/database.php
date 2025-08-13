<?php
class DB {
  public static function connection(): PDO {
    static $db = null;
    if ($db === null) {
      $db = new PDO(
        'mysql:host=localhost;port=3307;dbname=ali_control;charset=utf8',
        'root',
        $_ENV['DB_PASSWORD'] ?? 'AliControl2025*'  // Fallback seguro
      );
      $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
    return $db;
  }
}