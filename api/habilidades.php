<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';

header('Content-Type: application/json; charset=utf-8');

$res = query(
  'SELECT id, tecnologia, nivel, icono FROM habilidades ORDER BY id DESC'
);

$rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
echo json_encode($rows);
?>