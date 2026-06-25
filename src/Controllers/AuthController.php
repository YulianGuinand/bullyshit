<?php

namespace App\Controllers;

use App\Helpers\Validator;
use App\Models\Clashe;
use App\Models\User;
use ErrorException;
use Exception;
use PDOException;
use Throwable;

class AuthController
{
  public function signUp()
  {
    require_once __DIR__ . "/../Views/(public)/sign-up.php";
  }
  public function signIn()
  {
    require_once __DIR__ . "/../Views/(public)/sign-in.php";
  }
  public function register()
  {
    $rules = [
      'pseudo'   => 'required|min:3',
      'email'    => 'required|email',
      'password' => 'required|min:8',
      'confirm'  => 'required|matches:password'
    ];

    $inputs = Validator::validate($_POST, $rules, '/sign-up');

    $inputs['password'] = password_hash($inputs['password'], PASSWORD_BCRYPT);

    unset($inputs['confirm']);

    try {
      $userId = User::create($inputs, "user_id");

      if ($userId === false) throw new Exception("Unable to create account");

      $user = User::firstWhere(['user_id' => $userId]);

      if ($user === null) throw new Exception("Something went wrong");

      $_SESSION['user'] = $user;

      $_SESSION['success'] = "Your account has been created successfully !";
      header('Location: /dashboard');
      exit;
    } catch (PDOException $e) {
      // Already used
      if ($e->getCode() === '23000' && str_contains($e->getMessage(), '1062')) {
        $_SESSION['old'] = $_POST;

        if (\str_contains($e->getMessage(), 'users.pseudo')) {
          $_SESSION['errors'] = ["This pseudo is already taken by another roast-master."];
        } elseif (\str_contains($e->getMessage(), 'users.email')) {
          $_SESSION['errors'] = ["This email address is already registered."];
        } else {
          $_SESSION['errors'] = ["This account data already exists."];
        }

        header('Location: /sign-up');
        exit;
      }

      throw $e;
    }
  }
  public function login()
  {
    $rules = [
      'pseudo'   => 'required|min:3',
      'password' => 'required|min:8',
    ];

    $inputs = Validator::validate($_POST, $rules, '/sign-in');

    try {
      $user = User::firstWhere([
        'pseudo' => $inputs['pseudo']
      ]);

      if (!$user) {
        throw new ErrorException("No roaster found.");
      }

      if (!password_verify($inputs['password'], $user['password'])) {
        throw new ErrorException("Password doesn't match.");
      }

      $_SESSION['user'] = $user;
      $_SESSION['success'] = "Welcome to the BullyShit";
      header('Location: /dashboard');
      exit;
    } catch (Exception $e) {
      $_SESSION['errors'] = [$e->getMessage()];

      header('Location: /sign-in');
      exit;
    }
  }

  public function logout()
  {
    unset($_SESSION["user"]);

    $_SESSION['success'] = "Log out successfully";
    header('Location: /');
    exit;
  }
}
