<?php
session_start();
header('Content-Type: application/json');
require_once 'config.php';

// Verificar autenticación
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'add':
        addTrip();
        break;
    case 'get':
        getTrips();
        break;
    case 'toggle':
        toggleTrip();
        break;
    case 'delete':
        deleteTrip();
        break;
    case 'get_reservations':
        getReservations();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Acción no válida']);
}

function addTrip() {
    $fecha = $_POST['fecha'] ?? '';
    $provincia = $_POST['provincia'] ?? '';
    $asientos = intval($_POST['asientos'] ?? 0);
    
    if (empty($fecha) || empty($provincia) || $asientos <= 0) {
        echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
        return;
    }
    
    $conn = getDBConnection();
    
    // Verificar si ya existe un viaje para esa fecha y provincia
    $stmt = $conn->prepare("SELECT id FROM viajes_disponibles WHERE fecha = ? AND provincia = ?");
    $stmt->bind_param("ss", $fecha, $provincia);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Ya existe un viaje para esta fecha y provincia']);
        $conn->close();
        return;
    }
    
    $stmt = $conn->prepare("INSERT INTO viajes_disponibles (fecha, provincia, asientos_disponibles) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $fecha, $provincia, $asientos);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Viaje agregado exitosamente']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al agregar viaje: ' . $conn->error]);
    }
    
    $conn->close();
}

function getTrips() {
    $conn = getDBConnection();
    
    $sql = "SELECT * FROM viajes_disponibles ORDER BY fecha DESC, provincia";
    $result = $conn->query($sql);
    
    $trips = [];
    while ($row = $result->fetch_assoc()) {
        $trips[] = $row;
    }
    
    echo json_encode($trips);
    $conn->close();
}

function toggleTrip() {
    $trip_id = intval($_POST['trip_id'] ?? 0);
    $activo = $_POST['activo'] === 'true' ? 1 : 0;
    
    if ($trip_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID de viaje inválido']);
        return;
    }
    
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("UPDATE viajes_disponibles SET activo = ? WHERE id = ?");
    $stmt->bind_param("ii", $activo, $trip_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Estado actualizado']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al actualizar estado']);
    }
    
    $conn->close();
}

function deleteTrip() {
    $trip_id = intval($_POST['trip_id'] ?? 0);
    
    if ($trip_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID de viaje inválido']);
        return;
    }
    
    $conn = getDBConnection();
    
    // Verificar si hay reservaciones para este viaje
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM reservaciones WHERE fecha_viaje IN (SELECT fecha FROM viajes_disponibles WHERE id = ?) AND provincia_destino IN (SELECT provincia FROM viajes_disponibles WHERE id = ?)");
    $stmt->bind_param("ii", $trip_id, $trip_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $reservation_count = $result->fetch_assoc()['count'];
    
    if ($reservation_count > 0) {
        echo json_encode(['success' => false, 'message' => 'No se puede eliminar el viaje porque tiene reservaciones asociadas']);
        $conn->close();
        return;
    }
    
    $stmt = $conn->prepare("DELETE FROM viajes_disponibles WHERE id = ?");
    $stmt->bind_param("i", $trip_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Viaje eliminado']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al eliminar viaje']);
    }
    
    $conn->close();
}

function getReservations() {
    $conn = getDBConnection();
    
    $sql = "SELECT * FROM reservaciones ORDER BY creado_en DESC";
    $result = $conn->query($sql);
    
    $reservations = [];
    while ($row = $result->fetch_assoc()) {
        $reservations[] = $row;
    }
    
    echo json_encode($reservations);
    $conn->close();
}
?>
