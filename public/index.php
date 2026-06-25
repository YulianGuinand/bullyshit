<?php

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

use Dotenv\Dotenv;

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv::createUnsafeImmutable(__DIR__ . "/../");
$dotenv->safeLoad();

$router = new AltoRouter();

$router->addMatchTypes([
  'uuid' => '[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}'
]);

$routesConfig = [
  // PUBLIC
  [
    'prefix' => '',
    'middlewares' => [],
    'routes' => [
      ['GET', '/', 'HomeController#index', 'home'],
      ['GET', '/sign-up', 'AuthController#signUp', 'sign-up'],
      ['POST', '/sign-up', 'AuthController#register', 'register'],
      ['GET', '/sign-in', 'AuthController#signIn', 'sign-in'],
      ['POST', '/sign-in', 'AuthController#login', 'login'],
    ]
  ],
  // AUTH
  [
    'prefix' => '',
    'middlewares' => ['AuthMiddleware'],
    'routes' => [
      ['GET', '/dashboard', 'DashboardController#index', 'dashboard'],
      ['GET', '/dashboard/clash/create', 'DashboardController#createClash', 'clash'],

      ['GET', '/dashboard/clash/[uuid:id]', 'DashboardController#showClash', 'showClash'],

      ['POST', '/dashboard/clash/create', 'DashboardController#saveClash', 'saveClash'],
      ['POST', '/dashboard/clash/update', 'DashboardController#update', 'update'],
      ['POST', '/dashboard/clash/delete', 'DashboardController#removeClash', 'removeClash'],
      ['POST', '/dashboard/clash/vote', 'DashboardController#voteClash', 'voteClash'],
      
      ['GET', '/dashboard/hall-of-shame', 'DashboardController#hallOfShame', 'hall-of-shame'],
      ['GET', '/dashboard/my-burns', 'DashboardController#myBurns', 'my-burns'],
      ['GET', '/dashboard/settings', 'DashboardController#settings', 'settings'],
      ['POST', '/dashboard/settings', 'DashboardController#updateSettings', 'updateSettings'],
      
      ['POST', '/log-out', 'AuthController#logout', 'logout'],
    ]
  ],
  // ADMIN
  [
    'prefix' => '/admin',
    'middlewares' => ['AuthMiddleware', 'AdminMiddleware'],
    'routes' => [
      ['GET', '/shame-list', 'AdminController#shame', 'admin-shame'],
    ]
  ]
];

foreach ($routesConfig as $group) {
  foreach ($group['routes'] as $route) {
    [$method, $url, $target, $name] = $route;

    $fullUrl = rtrim($group['prefix'] . $url, '/');
    $fullUrl = $fullUrl === '' ? '/' : $fullUrl;

    $router->map($method, $fullUrl, [
      'target' => $target,
      'middlewares' => $group['middlewares']
    ], $name);
  }
}

$match = $router->match();

if (is_array($match)) {
  // Middlewares
  $routeData = $match['target'];

  if (isset($routeData['middlewares']) && is_array($routeData['middlewares'])) {
    foreach ($routeData['middlewares'] as $middleware) {
      $middlewareClass = "App\\Middlewares\\$middleware";

      if (class_exists($middlewareClass)) {
        $middlewareInstance = new $middlewareClass();
        $middlewareInstance->handle();
      }
    }
  }

  // Contrôleur
  [$controller, $action] = explode('#', $routeData['target']);
  $controllerName = "App\\Controllers\\$controller";

  if (class_exists($controllerName)) {
    $obj = new $controllerName();

    if (is_callable([$obj, $action])) {
      call_user_func_array([$obj, $action], $match['params']);
    } else {
      echo "Erreur : La méthode $action n'existe pas dans $controllerName";
    }
  } else {
    echo "Erreur : Le contrôleur $controllerName n'existe pas";
  }
} else {
  header("HTTP/1.0 404 Not Found");
  echo 'Erreur 404 - Page introuvable';
}
