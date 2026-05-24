<?php
session_start();

$valid_user = 'admin';
$valid_pass = 'admin123';

if ($_POST['usuario'] === $valid_user && $_POST['password'] === $valid_pass) {
    $_SESSION['usuario'] = $valid_user;
    $_SESSION['es_admin'] = 1;
    echo json_encode(['ok' => true]);
} else {
    echo json_encode(['error' => 'Credenciales inválidas']);
}
?>