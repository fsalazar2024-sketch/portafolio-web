<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

function require_login(): void {
  if (empty($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
  }
}

function require_admin(): void {
  require_login();
  if (empty($_SESSION['es_admin'])) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Acceso denegado.';
    exit;
  }
}

function login_user(string $usuario, bool $es_admin): void {
  $_SESSION['usuario'] = $usuario;
  $_SESSION['es_admin'] = $es_admin ? 1 : 0;
}

function logout(): void {
  $_SESSION = [];
  if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
      $params["path"], $params["domain"],
      $params["secure"], $params["httponly"]
    );
  }
  session_destroy();
}
