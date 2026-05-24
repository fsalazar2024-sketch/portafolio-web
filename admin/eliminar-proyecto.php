<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_admin();
require_once __DIR__ . '/../includes/db.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['error' => 'Método no permitido.']);
  exit;
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
  http_response_code(400);
  echo json_encode(['error' => 'ID inválido.']);
  exit;
}

$res = query(
  'DELETE FROM proyectos WHERE id = ?',
  [$id]
);

if ($res === false) {
  http_response_code(500);
  echo json_encode(['error' => 'No se pudo eliminar el proyecto.']);
  exit;
}

echo json_encode(['ok' => true]);
