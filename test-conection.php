<?php
// test-conexion.php
echo "<h2>Probando conexión a la base de datos...</h2>";

$host = 'localhost';
$user = '4691565_yutongreskalt';
$pass = 'Kevin1541@';
$db = '4691565_yutongreskalt';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    echo "<p style='color: red;'>❌ Error de conexión: " . $conn->connect_error . "</p>";
} else {
    echo "<p style='color: green;'>✅ ¡Conexión exitosa a la base de datos!</p>";
    
    // Probar creación de tablas
    require_once 'php/config.php';
    echo "<p>Tablas creadas/verificadas correctamente</p>";
    
    // Mostrar tablas existentes
    $result = $conn->query("SHOW TABLES");
    echo "<h3>Tablas en la base de datos:</h3>";
    while ($row = $result->fetch_array()) {
        echo "<p>- " . $row[0] . "</p>";
    }
}

$conn->close();
?>
