<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_admin();
require_once __DIR__ . '/../includes/db.php';

header('Content-Type: application/json; charset=utf-8');

$res = query(
  'SELECT id, titulo, descripcion, imagen, demo, github FROM proyectos ORDER BY id DESC'
);

$rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
echo json_encode(['ok' => true, 'data' => $rows]);
