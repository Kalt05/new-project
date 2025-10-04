<?php
// Configuración de la base de datos
define('DB_HOST', 'fdb1033.awardspace.net');
define('DB_USER', '4691565_yutongreskalt');
define('DB_PASS', 'Kevin1541@');
define('DB_NAME', '4691565_yutongreskalt');

// Configuración de email
define('ADMIN_EMAIL', 'kevinlaratorres1@gmail.com');

// Crear conexión a la base de datos
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Error de conexión: " . $conn->connect_error);
    }
    
    return $conn;
}

// Inicializar tablas si no existen
function initializeDatabase() {
    $conn = getDBConnection();
    
    // Tabla de administradores
    $sql = "CREATE TABLE IF NOT EXISTS administradores (
        id INT AUTO_INCREMENT PRIMARY KEY,
        usuario VARCHAR(50) UNIQUE NOT NULL,
        password_hash VARCHAR(255) NOT NULL,
        email VARCHAR(100),
        creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    $conn->query($sql);
    
    // Tabla de viajes disponibles
    $sql = "CREATE TABLE IF NOT EXISTS viajes_disponibles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        fecha DATE NOT NULL,
        provincia VARCHAR(100) NOT NULL,
        asientos_disponibles INT NOT NULL,
        activo BOOLEAN DEFAULT TRUE,
        creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_viaje (fecha, provincia)
    )";
    
    $conn->query($sql);
    
    // Tabla de reservaciones
    $sql = "CREATE TABLE IF NOT EXISTS reservaciones (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre_completo VARCHAR(255) NOT NULL,
        numero_ci VARCHAR(20) NOT NULL,
        fecha_viaje DATE NOT NULL,
        provincia_destino VARCHAR(100) NOT NULL,
        estado ENUM('pendiente', 'confirmada', 'cancelada') DEFAULT 'pendiente',
        creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    $conn->query($sql);
    
    // Crear administrador por defecto si no existe
    $sql = "SELECT id FROM administradores WHERE usuario = 'admin'";
    $result = $conn->query($sql);
    
    if ($result->num_rows == 0) {
        $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
        $sql = "INSERT INTO administradores (usuario, password_hash, email) VALUES ('admin', '$password_hash', '" . ADMIN_EMAIL . "')";
        $conn->query($sql);
    }
    
    $conn->close();
}

// Ejecutar inicialización
initializeDatabase();
?>
