<?php
header('Content-Type: application/json');
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $ci = trim($_POST['ci'] ?? '');
    $fecha_viaje = $_POST['fecha_viaje'] ?? '';
    $provincia = trim($_POST['provincia'] ?? '');
    
    // Validaciones
    if (empty($nombre) || empty($ci) || empty($fecha_viaje) || empty($provincia)) {
        echo json_encode(['success' => false, 'message' => 'Todos los campos son obligatorios']);
        exit;
    }
    
    // Verificar que el viaje existe y tiene asientos disponibles
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT asientos_disponibles FROM viajes_disponibles WHERE fecha = ? AND provincia = ? AND activo = TRUE");
    $stmt->bind_param("ss", $fecha_viaje, $provincia);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'El viaje seleccionado no está disponible']);
        exit;
    }
    
    $viaje = $result->fetch_assoc();
    if ($viaje['asientos_disponibles'] <= 0) {
        echo json_encode(['success' => false, 'message' => 'No hay asientos disponibles para este viaje']);
        exit;
    }
    
    // Guardar reservación
    $stmt = $conn->prepare("INSERT INTO reservaciones (nombre_completo, numero_ci, fecha_viaje, provincia_destino) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $ci, $fecha_viaje, $provincia);
    
    if ($stmt->execute()) {
        // Actualizar asientos disponibles
        $new_asientos = $viaje['asientos_disponibles'] - 1;
        $stmt = $conn->prepare("UPDATE viajes_disponibles SET asientos_disponibles = ? WHERE fecha = ? AND provincia = ?");
        $stmt->bind_param("iss", $new_asientos, $fecha_viaje, $provincia);
        $stmt->execute();
        
        // Enviar email de notificación
        $asunto = "Nueva Reservación - Yutong Reservas";
        $mensaje = "
        Se ha realizado una nueva reservación:\n\n
        Nombre: $nombre\n
        CI: $ci\n
        Fecha de Viaje: $fecha_viaje\n
        Provincia: $provincia\n\n
        Fecha de Reservación: " . date('Y-m-d H:i:s') . "\n
        ";
        
        $headers = "From: sistema@yutongreservas.com\r\n";
        $headers .= "Reply-To: " . ADMIN_EMAIL . "\r\n";
        
        mail(ADMIN_EMAIL, $asunto, $mensaje, $headers);
        
        // Guardar en archivo de respaldo
        $backup_data = date('Y-m-d H:i:s') . " | $nombre | $ci | $fecha_viaje | $provincia\n";
        file_put_contents('reservaciones_backup.txt', $backup_data, FILE_APPEND | LOCK_EX);
        
        echo json_encode(['success' => true, 'message' => 'Reservación guardada exitosamente']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al guardar la reservación: ' . $conn->error]);
    }
    
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
}
?>
