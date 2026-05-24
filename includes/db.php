<?php
declare(strict_types=1);

function db(): mysqli {
  static $conn = null;
  if ($conn instanceof mysqli) return $conn;

  $host = 'localhost';
  $user = 'root';
  $pass = '';
  $name = 'portafolio';

  $conn = new mysqli($host, $user, $pass, $name);
  if ($conn->connect_errno) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'No se pudo conectar a la base de datos.']);
    exit;
  }

  $conn->set_charset('utf8mb4');
  return $conn;
}

function query(string $sql, array $params = []): mysqli_result|false {
  $con = db();
  $stmt = $con->prepare($sql);
  if (!$stmt) return false;

  if ($params) {
    $types = '';
    foreach ($params as $p) {
      $types .= is_int($p) ? 'i' : (is_float($p) ? 'd' : 's');
    }
    $stmt->bind_param($types, ...$params);
  }

  $stmt->execute();
  return $stmt->get_result();
}

function query_one(string $sql, array $params = []): ?array {
  $r = query($sql, $params);
  if (!$r) return null;
  $row = $r->fetch_assoc();
  return $row ?: null;
}