<?php

namespace App\Models;

class Clashe extends Model
{
  protected static string $table = 'clashes';
  protected static string $primaryKey = 'clash_id';
  public static function findAllWithUsers(string $filter = 'trending'): array
  {
    $db = self::initDb();

    $orderBy = "c.created_at DESC";
    if ($filter === 'most_brutal') {
      $orderBy = "c.count DESC";
    }

    $sql = "SELECT 
                    c.*,
                    r.pseudo AS roaster_pseudo,
                    v.pseudo AS victim_pseudo,
                    (SELECT COUNT(*) FROM damage_meters WHERE clash_id = c.clash_id AND vote_type = 'BURN') as burns,
                    (SELECT COUNT(*) FROM damage_meters WHERE clash_id = c.clash_id AND vote_type = 'BAND') as bands
                FROM " . static::$table . " c
                LEFT JOIN users r ON c.roaster_id = r.user_id
                LEFT JOIN users v ON c.victim_id = v.user_id
                ORDER BY " . $orderBy;

    $stmt = $db->query($sql);

    return $stmt->fetchAll();
  }

  public static function getDashboardStats(): array
  {
    $db = self::initDb();
    
    $today = date('Y-m-d');
    $stmt1 = $db->prepare("SELECT COUNT(*) as count FROM " . static::$table . " WHERE DATE(created_at) = :today");
    $stmt1->execute(['today' => $today]);
    $clashesToday = $stmt1->fetchColumn();

    $stmt2 = $db->query("SELECT SUM(count) as total FROM " . static::$table);
    $totalBurns = $stmt2->fetchColumn() ?: 0;

    $stmt3 = $db->query("SELECT COUNT(DISTINCT victim_id) as count FROM " . static::$table);
    $casualties = $stmt3->fetchColumn() ?: 0;

    return [
      'clashesToday' => $clashesToday,
      'totalBurns' => $totalBurns,
      'casualties' => $casualties,
    ];
  }

  public static function getTopSavages(int $limit = 3): array
  {
    $db = self::initDb();
    $sql = "SELECT u.pseudo, u.user_id, 
                   COALESCE(made.total, 0) as total_burns,
                   COALESCE(received.total, 0) as burns_received,
                   (COALESCE(made.total, 0) / GREATEST(COALESCE(received.total, 0), 1)) as ratio
            FROM users u
            LEFT JOIN (SELECT roaster_id, COUNT(*) as total FROM clashes GROUP BY roaster_id) made ON u.user_id = made.roaster_id
            LEFT JOIN (SELECT victim_id, COUNT(*) as total FROM clashes GROUP BY victim_id) received ON u.user_id = received.victim_id
            ORDER BY ratio DESC, total_burns DESC
            LIMIT " . (int)$limit;
    $stmt = $db->query($sql);
    return $stmt->fetchAll();
  }
}
