<?php

namespace App\Config;

use PDO;
use PDOException;
use Exception;

class Database
{
  private static ?Database $instance = null;
  private PDO $connection;

  private function __construct()
  {
    $driver = $this->get_env_var('DATABASE_DRIVER');
    $host = $this->get_env_var('DATABASE_HOST');
    $db = $this->get_env_var('DATABASE_NAME');
    $user = $this->get_env_var('DATABASE_USER');
    $pass = $this->get_env_var('DATABASE_PASSWORD');
    $charset = "utf8mb4";

    $dsn = "$driver:host=$host;dbname=$db;charset=$charset";

    $options = [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false
    ];

    try {
      $this->connection = new PDO($dsn, $user, $pass, $options);
    } catch (PDOException $e) {
      die("Erreur lors de la connexion : " . $e->getMessage());
    }
  }

  public function __clone() {}
  public function __wakeup()
  {
    throw new Exception("Un Singleton ne peux pas être désérialisé.");
  }

  public static function getInstance(): Database
  {
    if (self::$instance === null) {
      self::$instance = new Database();
    }
    return self::$instance;
  }

  // accesseur lecture
  public function getConnection(): PDO
  {
    return $this->connection;
  }

  private function get_env_var(string $key, $default = null)
  {
    if (isset($_ENV[$key])) {
      return $_ENV[$key];
    }

    $value = getenv($key);
    if ($value !== false) {
      return $value;
    }

    return $default;
  }
}
