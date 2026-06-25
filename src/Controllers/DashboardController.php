<?php

namespace App\Controllers;

use App\Helpers\Validator;
use App\Models\Clashe;
use App\Models\User;
use Exception;

class DashboardController
{
  public function index(): void
  {
    $filter = $_GET['filter'] ?? 'trending';
    $clashes = Clashe::findAllWithUsers($filter);
    $userCount = \count(User::findAll());
    $pitStats = Clashe::getDashboardStats();
    $topSavages = Clashe::getTopSavages(3);

    require_once __DIR__ . "/../Views/(protected)/dashboard/index.php";
  }

  public function createClash(): void
  {
    require_once __DIR__ . "/../Views/(protected)/dashboard/clash/create.php";
  }
  public function saveClash(): void
  {
    $rules = [
      'roaster_pseudo' => 'required|min:3|starts_with:@',
      'pseudo' => 'required|min:3|starts_with:@',
      'punchline' => 'required|min:10'
    ];

    $inputs = Validator::validate($_POST, $rules, '/dashboard/clash/create');

    try {
      $victim = User::where(["pseudo" => substr($inputs["pseudo"], 1)]);
      $roaster = User::where(['pseudo' => substr($inputs["roaster_pseudo"], 1)]);

      unset($inputs["roaster_pseudo"]);
      unset($inputs["pseudo"]);

      if (!$victim || !$roaster) {
        throw new Exception("User not found.");
      }

      $inputs["victim_id"] = $victim[0]["user_id"];
      $inputs["roaster_id"] = $roaster[0]["user_id"];

      $clashId = Clashe::create($inputs, "clash_id");

      $_SESSION["user"] = User::find($_SESSION["user"]["user_id"]);

      if ($clashId === false) throw new Exception("Unable to create clash");

      $_SESSION['success'] = "Your burn has been created successfully !";
      header('Location: /dashboard');
      exit;
    } catch (Exception $e) {
      $_SESSION['old'] = $_POST;

      $_SESSION['errors'] = [$e->getMessage()];

      header('Location: /dashboard/clash/create');
      exit;
    }
  }

  public function removeClash(): void
  {
    $rules = [
      'clash_id' => 'required',
    ];

    $inputs = Validator::validate($_POST, $rules, '/dashboard');

    try {
      $clash = Clashe::where($inputs)[0];

      if (!$clash) {
        throw new Exception("Clash not found.");
      }

      $userId = $_SESSION['user']["user_id"];
      if ($userId !== $clash["roaster_id"]) {
        throw new Exception("You are not allowed.");
      }

      $_SESSION["user"] = User::find($userId);

      if (!Clashe::remove($clash["clash_id"])) {
        throw new Exception("Somethink went wrong.");
      }

      $_SESSION['success'] = ["Clash delete successfully !"];

      header('Location: /dashboard');
    } catch (Exception $e) {
      $_SESSION['errors'] = [$e->getMessage()];

      header('Location: /dashboard');
    } finally {
      exit;
    }
  }

  public function showClash(string $id): void
  {
    try {
      $clash = Clashe::find($id);

      if (!$clash) {
        throw new Exception("Clash not found.");
      }

      $roaster = User::find($clash["roaster_id"]);
      if (!$roaster) {
        throw new Exception("Roaster not found.");
      }

      $victim = User::find($clash["victim_id"]);
      if (!$victim) {
        throw new Exception("Victim not found.");
      }

      require_once __DIR__ . "/../Views/(protected)/dashboard/clash/update.php";
    } catch (Exception $e) {
      $_SESSION['errors'] = [$e->getMessage()];

      header('Location: /dashboard');
      exit();
    }
  }

  public function update(): void
  {
    $rules = [
      'clash_id' => 'required',
      'roaster_pseudo' => 'required|min:3|starts_with:@',
      'pseudo' => 'required|min:3|starts_with:@',
      'punchline' => 'required|min:10'
    ];

    $inputs = Validator::validate($_POST, $rules, '/dashboard/clash/' . $_POST["clash_id"]);

    try {
      $victim = User::where(["pseudo" => substr($inputs["pseudo"], 1)]);
      $roaster = User::where(['pseudo' => substr($inputs["roaster_pseudo"], 1)]);

      unset($inputs["roaster_pseudo"]);
      unset($inputs["pseudo"]);

      if (!$victim || !$roaster) {
        throw new Exception("User not found.");
      }

      $inputs["victim_id"] = $victim[0]["user_id"];
      $inputs["roaster_id"] = $roaster[0]["user_id"];

      $clashId = Clashe::update($inputs["clash_id"], $inputs);

      if ($clashId !== false) {
        $_SESSION['success'] = "Your burn has been updated successfully !";
        header('Location: /dashboard');
        exit;
      }
    } catch (Exception $e) {
      $_SESSION['old'] = $_POST;

      $_SESSION['errors'] = [$e->getMessage()];

      header('Location: /dashboard/clash/' . $_POST["clash_id"]);
      exit;
    }
  }

  public function voteClash(): void
  {
    $rules = [
      'clash_id' => 'required',
      'vote_type' => 'required',
    ];
    $inputs = Validator::validate($_POST, $rules, '/dashboard');

    try {
      $userId = $_SESSION['user']['user_id'];
      $clashId = $inputs['clash_id'];
      $voteType = $inputs['vote_type'];

      if (!in_array($voteType, ['BURN', 'BAND'])) {
        throw new Exception("Invalid vote type.");
      }

      $db = \App\Config\Database::getInstance()->getConnection();
      
      $stmt = $db->prepare("SELECT * FROM damage_meters WHERE user_id = :user_id AND clash_id = :clash_id");
      $stmt->execute(['user_id' => $userId, 'clash_id' => $clashId]);
      $existingVote = $stmt->fetch();

      if ($existingVote) {
        if ($existingVote['vote_type'] === $voteType) {
          $del = $db->prepare("DELETE FROM damage_meters WHERE vote_id = :vote_id");
          $del->execute(['vote_id' => $existingVote['vote_id']]);
        } else {
          $upd = $db->prepare("UPDATE damage_meters SET vote_type = :vote_type WHERE vote_id = :vote_id");
          $upd->execute(['vote_type' => $voteType, 'vote_id' => $existingVote['vote_id']]);
        }
      } else {
        $ins = $db->prepare("INSERT INTO damage_meters (clash_id, user_id, vote_type) VALUES (:clash_id, :user_id, :vote_type)");
        $ins->execute(['clash_id' => $clashId, 'user_id' => $userId, 'vote_type' => $voteType]);
      }

      header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/dashboard'));
    } catch (Exception $e) {
      $_SESSION['errors'] = [$e->getMessage()];
      header('Location: /dashboard');
    }
    exit;
  }

  public function hallOfShame(): void
  {
    $savageUsers = User::getMostSavageUsers(10);
    $fragileUsers = User::getMostFragileUsers(10);
    require_once __DIR__ . "/../Views/(protected)/dashboard/hall-of-shame.php";
  }

  public function myBurns(): void
  {
    $userId = $_SESSION['user']['user_id'];
    $user = User::find($userId);
    $_SESSION["user"] = $user;
    $stats = User::getUserStats($userId);
    $count = \count(User::findAll());

    $db = \App\Config\Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT DISTINCT v.pseudo FROM clashes c JOIN users v ON c.victim_id = v.user_id WHERE c.roaster_id = :id LIMIT 2");
    $stmt->execute(['id' => $userId]);
    $recentVictims = $stmt->fetchAll();

    $stmt = $db->prepare("SELECT c.*, v.pseudo as victim_pseudo FROM clashes c JOIN users v ON c.victim_id = v.user_id WHERE c.roaster_id = :id ORDER BY c.created_at DESC LIMIT 10");
    $stmt->execute(['id' => $userId]);
    $myClashes = $stmt->fetchAll();

    require_once __DIR__ . "/../Views/(protected)/dashboard/my-burns.php";
  }

  public function settings(): void
  {
    require_once __DIR__ . "/../Views/(protected)/dashboard/settings.php";
  }

  public function updateSettings(): void
  {
    $rules = [
      'pseudo' => 'required|min:3|starts_with:@',
      'email' => 'required',
    ];
    $inputs = Validator::validate($_POST, $rules, '/dashboard/settings');

    try {
      $userId = $_SESSION['user']['user_id'];

      $updateData = [
        'email' => $inputs['email'],
        'pseudo' => substr($inputs['pseudo'], 1)
      ];

      if (!empty($_POST['password'])) {
        $updateData['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
      }

      User::update($userId, $updateData);

      $_SESSION['user']['email'] = $updateData['email'];
      $_SESSION['user']['pseudo'] = $updateData['pseudo'];
      $_SESSION['success'] = "Settings updated successfully!";
      header('Location: /dashboard/settings');
    } catch (Exception $e) {
      $_SESSION['errors'] = [$e->getMessage()];
      header('Location: /dashboard/settings');
    }
    exit;
  }
}
