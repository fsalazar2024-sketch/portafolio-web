<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_admin();
require_once __DIR__ . '/../includes/db.php';

header('Content-Type: application/json; charset=utf-8');

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
  http_response_code(400);
  echo json_encode(['error' => 'ID inválido']);
  exit;
}

$res = query('SELECT id, titulo, descripcion, imagen, demo, github FROM proyectos WHERE id = ?', [$id]);
$row = $res ? $res->fetch_assoc() : null;

echo json_encode($row ?: ['error' => 'No encontrado']);