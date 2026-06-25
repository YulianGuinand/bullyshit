<?php

namespace App\Models;

use App\Config\Database;
use PDO;

abstract class Model
{
  protected static ?PDO $db = null;
  protected static string $table;
  protected static string $primaryKey = 'id';
  protected static function initDb(): PDO
  {
    if (self::$db === null) {
      self::$db = Database::getInstance()->getConnection();
    }
    return self::$db;
  }

  public static function findAll(): array
  {
    $db = self::initDb();
    $stmt = $db->query("SELECT * FROM " . static::$table . " ORDER BY created_at DESC");
    return $stmt->fetchAll();
  }

  public static function find(string $id): ?array
  {
    $db = self::initDb();
    $stmt = $db->prepare("SELECT * FROM " . static::$table . " WHERE " . static::$primaryKey . " = :id");
    $stmt->execute(['id' => $id]);

    $result = $stmt->fetch();
    return $result ?: null;
  }

  public static function remove(string $id): bool
  {
    $db = self::initDb();
    $stmt = $db->prepare("DELETE FROM " . static::$table . " WHERE " . static::$primaryKey . " = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->execute(['id' => $id]);
  }

  /**
   * RESEARCH
   * @param array $conditions Tableau des filtres ['colonne' => 'valeur']
   * @return array Un tableau contenant tous les résultats trouvés
   */
  public static function where(array $conditions): array
  {
    $db = self::initDb();

    if (empty($conditions)) {
      return static::findAll();
    }

    $clauses = array_map(fn($col) => "$col = :$col", array_keys($conditions));

    $sql = "SELECT * FROM " . static::$table . " WHERE " . implode(' AND ', $clauses);

    $stmt = $db->prepare($sql);

    $stmt->execute($conditions);

    return $stmt->fetchAll();
  }

  /**
   * RESEARCH OF ONE
   * @param array $conditions
   * @return array|null Le premier résultat ou null
   */
  public static function firstWhere(array $conditions): ?array
  {
    $results = static::where($conditions);
    return !empty($results) ? $results[0] : null;
  }

  /**
   * INSERTION
   * @param array $data Tableau des colonnes => valeurs (ex: ['pseudo' => 'Jean', 'email' => '...'])
   * @return string|bool L'ID généré ou false
   */
  public static function create(array $data, string $primaryKey)
  {
    $db = self::initDb();

    if (!isset($data[$primaryKey])) {
      $data[$primaryKey] = self::generateUuidV4();
    }

    $columns = array_keys($data);

    $placeholders = array_map(fn($col) => ":$col", $columns);

    $sql = "INSERT INTO " . static::$table . " (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $placeholders) . ")";

    $stmt = $db->prepare($sql);

    if ($stmt->execute($data)) {
      return $data[$primaryKey];
    }

    return false;
  }

  private static function generateUuidV4(): string
  {
    $data = random_bytes(16);

    $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
    $data[8] = chr(ord($data[8]) & 0x3f | 0x80);

    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
  }

  /**
   * UPDATE  
   * @param string $id L'ID de la ligne à modifier
   * @param array $data Les colonnes à modifier avec leurs nouvelles valeurs
   * @return bool
   */
  public static function update(string $id, array $data): bool
  {
    $db = self::initDb();

    $fields = array_map(fn($col) => "$col = :$col", array_keys($data));

    $sql = "UPDATE " . static::$table . " SET " . implode(', ', $fields) . " WHERE " . static::$primaryKey . " = :_id_system";

    $stmt = $db->prepare($sql);

    $data['_id_system'] = $id;

    return $stmt->execute($data);
  }
}
