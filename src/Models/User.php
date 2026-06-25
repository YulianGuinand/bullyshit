<?php

namespace App\Models;

class User extends Model
{
  protected static string $table = 'users';
  protected static string $primaryKey = 'user_id';

  public static function getMostFragileUsers(int $limit = 10): array
  {
    $db = self::initDb();
    $sql = "SELECT u.*, 
                   COALESCE(made.total, 0) as burns_made,
                   COALESCE(received.total, 0) as burns_received,
                   (COALESCE(made.total, 0) / GREATEST(COALESCE(received.total, 0), 1)) as ratio
            FROM " . static::$table . " u
            LEFT JOIN (SELECT roaster_id, COUNT(*) as total FROM clashes GROUP BY roaster_id) made ON u.user_id = made.roaster_id
            LEFT JOIN (SELECT victim_id, COUNT(*) as total FROM clashes GROUP BY victim_id) received ON u.user_id = received.victim_id
            ORDER BY ratio ASC, burns_received DESC
            LIMIT " . (int)$limit;
    $stmt = $db->query($sql);
    return $stmt->fetchAll();
  }

  public static function getMostSavageUsers(int $limit = 10): array
  {
    $db = self::initDb();
    $sql = "SELECT u.*, 
                   COALESCE(made.total, 0) as burns_made,
                   COALESCE(received.total, 0) as burns_received,
                   (COALESCE(made.total, 0) / GREATEST(COALESCE(received.total, 0), 1)) as ratio
            FROM " . static::$table . " u
            LEFT JOIN (SELECT roaster_id, COUNT(*) as total FROM clashes GROUP BY roaster_id) made ON u.user_id = made.roaster_id
            LEFT JOIN (SELECT victim_id, COUNT(*) as total FROM clashes GROUP BY victim_id) received ON u.user_id = received.victim_id
            ORDER BY ratio DESC, burns_made DESC
            LIMIT " . (int)$limit;
    $stmt = $db->query($sql);
    return $stmt->fetchAll();
  }

  public static function getUserStats(string $userId): array
  {
    $db = self::initDb();

    $stmt1 = $db->prepare("SELECT COUNT(*) FROM clashes WHERE roaster_id = :id");
    $stmt1->execute(['id' => $userId]);
    $totalBurns = $stmt1->fetchColumn() ?: 0;

    $stmtRecv = $db->prepare("SELECT COUNT(*) FROM clashes WHERE victim_id = :id");
    $stmtRecv->execute(['id' => $userId]);
    $burnsReceived = $stmtRecv->fetchColumn() ?: 0;

    $stmt2 = $db->prepare("SELECT COUNT(DISTINCT victim_id) FROM clashes WHERE roaster_id = :id");
    $stmt2->execute(['id' => $userId]);
    $casualties = $stmt2->fetchColumn() ?: 0;

    $ratio = $totalBurns / max(1, $burnsReceived);

    $sqlRank = "
      SELECT COUNT(*) + 1 as `rank` 
      FROM (
        SELECT (COALESCE(made.total, 0) / GREATEST(COALESCE(received.total, 0), 1)) as user_ratio
        FROM users u
        LEFT JOIN (SELECT roaster_id, COUNT(*) as total FROM clashes GROUP BY roaster_id) made ON u.user_id = made.roaster_id
        LEFT JOIN (SELECT victim_id, COUNT(*) as total FROM clashes GROUP BY victim_id) received ON u.user_id = received.victim_id
      ) as ratios
      WHERE user_ratio > :my_ratio
    ";
    $stmt3 = $db->prepare($sqlRank);
    $stmt3->execute(['my_ratio' => $ratio]);
    $globalRank = $stmt3->fetchColumn() ?: 1;

    $burnStreak = 15;

    return [
      'totalBurns' => $totalBurns,
      'burnsReceived' => $burnsReceived,
      'ratio' => round($ratio, 2),
      'burnStreak' => $burnStreak,
      'casualties' => $casualties,
      'globalRank' => $globalRank,
    ];
  }
}
