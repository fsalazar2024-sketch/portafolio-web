<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔍 Diagnóstico del formulario de contacto</h1>";

require_once __DIR__ . '/includes/db.php';

echo "<h2>1. Conexión a BD</h2>";
try {
    $conn = db();
    echo "✅ Conexión exitosa<br>";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
    exit;
}

echo "<h2>2. Tabla mensajes</h2>";
$result = query("SHOW TABLES LIKE 'mensajes'");
if ($result && $result->num_rows > 0) {
    echo "✅ Tabla 'mensajes' existe<br>";
    
    $result2 = query("DESCRIBE mensajes");
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Campo</th><th>Tipo</th><th>Nulo</th></tr>";
    while ($row = $result2->fetch_assoc()) {
        echo "<tr><td>{$row['Field']}</td><td>{$row['Type']}</td><td>{$row['Null']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "❌ Tabla 'mensajes' NO existe<br>";
    echo "<br>Ejecuta este SQL:<br>";
    echo "<pre>
CREATE TABLE mensajes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL,
    asunto VARCHAR(100) NOT NULL,
    mensaje TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
    </pre>";
}

echo "<h2>3. Prueba de inserción directa</h2>";
$test_nombre = "Test " . date('His');
$test_correo = "test@test.com";
$test_asunto = "Prueba";
$test_mensaje = "Mensaje de prueba";

$result = query(
    "INSERT INTO mensajes (nombre, correo, asunto, mensaje) VALUES (?, ?, ?, ?)",
    [$test_nombre, $test_correo, $test_asunto, $test_mensaje]
);

if ($result !== false) {
    echo "✅ Inserción de prueba EXITOSA<br>";
    
    $result2 = query("SELECT * FROM mensajes ORDER BY id DESC LIMIT 1");
    if ($result2 && $row = $result2->fetch_assoc()) {
        echo "Último mensaje guardado: ID {$row['id']} - {$row['nombre']}<br>";
    }
} else {
    echo "❌ Inserción de prueba FALLÓ<br>";
    echo "Error: " . ($conn->error ?? "desconocido") . "<br>";
}

echo "<h2>4. Prueba del endpoint api/contacto.php</h2>";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "http://" . $_SERVER['HTTP_HOST'] . "/portafolio-web/api/contacto.php");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'nombre' => 'Prueba CURL',
    'correo' => 'curl@test.com',
    'asunto' => 'Test desde debug',
    'mensaje' => 'Este es un mensaje de prueba'
]));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Status: $http_code<br>";
echo "Respuesta: " . htmlspecialchars($response) . "<br>";
?>