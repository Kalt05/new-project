<?php
session_start();
require_once 'config.php';

// Verificar autenticación
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Procesar logout
if (isset($_POST['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Yutong</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="nav-container">
                <div class="logo">
                    <span>Yutong Admin</span>
                </div>
                <form method="POST" class="nav-menu">
                    <button type="submit" name="logout" class="btn-primary">
                        <i data-lucide="log-out"></i>
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="container" style="padding-top: 100px;">
        <h1 class="section-title">Panel de Administración</h1>
        
        <div class="admin-tabs">
            <button class="tab-btn active" data-tab="viajes">Gestión de Viajes</button>
            <button class="tab-btn" data-tab="reservaciones">Reservaciones</button>
        </div>
        
        <div id="viajes" class="tab-content active">
            <h2>Gestión de Viajes Disponibles</h2>
            
            <form id="add-trip-form" class="reservation-form-container">
                <h3>Agregar Nuevo Viaje</h3>
                <div class="form-group">
                    <label for="fecha">Fecha:</label>
                    <input type="date" id="fecha" name="fecha" required>
                </div>
                <div class="form-group">
                    <label for="provincia">Provincia:</label>
                    <select id="provincia" name="provincia" required>
                        <option value="Habana">Habana</option>
                        <option value="Ciego de Avila">Ciego de Avila</option>
                        <option value="Provincias Orientales">Provincias Orientales</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="asientos">Asientos Disponibles:</label>
                    <input type="number" id="asientos" name="asientos" min="1" required>
                </div>
                <button type="submit" class="btn-primary">
                    <i data-lucide="plus"></i>
                    Agregar Viaje
                </button>
            </form>
            
            <div class="trips-table-container" style="margin-top: 2rem;">
                <h3>Viajes Programados</h3>
                <table class="trips-table">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Provincia</th>
                            <th>Asientos</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="admin-trips-table">
                        <!-- Los viajes se cargan dinámicamente -->
                    </tbody>
                </table>
            </div>
        </div>
        
        <div id="reservaciones" class="tab-content">
            <h2>Reservaciones Realizadas</h2>
            <div class="trips-table-container">
                <table class="trips-table">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>CI</th>
                            <th>Fecha Viaje</th>
                            <th>Provincia</th>
                            <th>Estado</th>
                            <th>Fecha Reserva</th>
                        </tr>
                    </thead>
                    <tbody id="admin-reservations-table">
                        <!-- Las reservaciones se cargan dinámicamente -->
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script src="../js/admin.js"></script>
    <script>
        lucide.createIcons();
        
        // Funcionalidad de pestañas
        document.querySelectorAll('.tab-btn').forEach(button => {
            button.addEventListener('click', function() {
                // Remover clase active de todos los botones y contenidos
                document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
                
                // Agregar clase active al botón clickeado
                this.classList.add('active');
                
                // Mostrar el contenido correspondiente
                const tabId = this.getAttribute('data-tab');
                document.getElementById(tabId).classList.add('active');
                
                // Cargar datos si es necesario
                if (tabId === 'viajes') {
                    loadAdminTrips();
                } else if (tabId === 'reservaciones') {
                    loadAdminReservations();
                }
            });
        });
        
        // Cargar datos iniciales
        loadAdminTrips();
    </script>
</body>
</html>
