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
$titulo = trim((string)($_POST['titulo'] ?? ''));
$descripcion = trim((string)($_POST['descripcion'] ?? ''));
$imagen = trim((string)($_POST['imagen'] ?? ''));
$demo = trim((string)($_POST['demo'] ?? ''));
$github = trim((string)($_POST['github'] ?? ''));

if ($id <= 0 || $titulo === '' || $descripcion === '') {
  http_response_code(400);
  echo json_encode(['error' => 'ID, título y descripción son obligatorios.']);
  exit;
}

$res = query(
  'UPDATE proyectos SET titulo = ?, descripcion = ?, imagen = ?, demo = ?, github = ? WHERE id = ?',
  [$titulo, $descripcion, $imagen, $demo, $github, $id]
);

if ($res === false) {
  http_response_code(500);
  echo json_encode(['error' => 'No se pudo actualizar el proyecto.']);
  exit;
}

echo json_encode(['ok' => true]);
