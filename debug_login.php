<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔍 Diagnóstico de Login</h1>";

echo "<h2>1. Conexión a Base de Datos</h2>";
require_once __DIR__ . '/includes/db.php';

try {
    $conn = db();
    echo "✅ Conexión exitosa<br>";
} catch (Exception $e) {
    echo "❌ Error de conexión: " . $e->getMessage() . "<br>";
    exit;
}

echo "<h2>2. Tabla usuarios</h2>";
$result = query("SHOW TABLES LIKE 'usuarios'");
if ($result && $result->num_rows > 0) {
    echo "✅ Tabla 'usuarios' existe<br>";
} else {
    echo "❌ Tabla 'usuarios' NO existe<br>";
}

echo "<h2>3. Usuarios en la tabla</h2>";
$result = query("SELECT id, usuario, es_admin, LEFT(password_hash, 30) as hash_preview FROM usuarios");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "ID: {$row['id']} | Usuario: {$row['usuario']} | Admin: {$row['es_admin']} | Hash: {$row['hash_preview']}...<br>";
    }
} else {
    echo "❌ No hay usuarios registrados<br>";
}

echo "<h2>4. Prueba de verificación para 'admin123'</h2>";
$result = query("SELECT password_hash FROM usuarios WHERE usuario = 'admin' LIMIT 1");
if ($result && $row = $result->fetch_assoc()) {
    $hash = $row['password_hash'];
    echo "Hash almacenado: " . $hash . "<br>";
    echo "Longitud del hash: " . strlen($hash) . " caracteres (debe ser 60)<br>";
    
    if (password_verify('admin123', $hash)) {
        echo "<span style='color:green;font-weight:bold'>✅ password_verify() funciona CORRECTAMENTE</span><br>";
    } else {
        echo "<span style='color:red;font-weight:bold'>❌ password_verify() falla - Hash incorrecto</span><br>";
        
        // Generar hash correcto
        $nuevo_hash = password_hash('admin123', PASSWORD_DEFAULT);
        echo "<br>Hash correcto para 'admin123': <code>$nuevo_hash</code><br>";
        echo "<br>Ejecuta este SQL en phpMyAdmin:<br>";
        echo "<code>UPDATE usuarios SET password_hash = '$nuevo_hash' WHERE usuario = 'admin';</code><br>";
    }
} else {
    echo "❌ Usuario 'admin' no encontrado<br>";
}

echo "<h2>5. Prueba del endpoint api/login.php</h2>";
if (file_exists(__DIR__ . '/api/login.php')) {
    echo "✅ api/login.php existe<br>";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "http://" . $_SERVER['HTTP_HOST'] . "/portafolio-web/api/login.php");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['usuario' => 'admin', 'password' => 'admin123']));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, true);
    $response = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    echo "HTTP Status: $status<br>";
    echo "Respuesta completa:<br>";
    echo "<pre>" . htmlspecialchars($response) . "</pre>";
} else {
    echo "❌ api/login.php NO existe<br>";
}

echo "<hr>";
echo "<h2>🔧 Soluciones según diagnóstico:</h2>";
echo "<ul>";
echo "<li>Si la tabla no existe: Importa <code>database/bd.sql</code> en phpMyAdmin</li>";
echo "<li>Si no hay usuario admin: Ejecuta INSERT manualmente</li>";
echo "<li>Si el hash es incorrecto: Ejecuta el UPDATE sugerido</li>";
echo "<li>Si api/login.php no existe: Créalo con el código que te proporcioné</li>";
echo "</ul>";
?>