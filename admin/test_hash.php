<?php
require_once __DIR__ . '/includes/db.php';

$nuevo_hash = password_hash('admin123', PASSWORD_DEFAULT);
echo "Nuevo hash para admin123: " . $nuevo_hash . "<br><br>";

$result = query("SELECT id, usuario, password_hash FROM usuarios WHERE usuario = 'admin'");
if ($result && $row = $result->fetch_assoc()) {
    echo "Usuario encontrado: " . $row['usuario'] . "<br>";
    echo "Hash guardado: " . $row['password_hash'] . "<br>";
    
    if (password_verify('admin123', $row['password_hash'])) {
        echo "✅ La contraseña 'admin123' es CORRECTA<br>";
    } else {
        echo "❌ La contraseña 'admin123' NO coincide<br>";
        echo "<br>Actualiza con este comando SQL:<br>";
        echo "UPDATE usuarios SET password_hash = '$nuevo_hash' WHERE usuario = 'admin';";
    }
} else {
    echo "❌ Usuario 'admin' no encontrado en BD";
}
?>