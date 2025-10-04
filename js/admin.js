// Funcionalidades del panel de administración
document.addEventListener('DOMContentLoaded', function() {
    // Formulario para agregar viaje
    const addTripForm = document.getElementById('add-trip-form');
    
    if (addTripForm) {
        addTripForm.addEventListener('submit', function(e) {
            e.preventDefault();
            addNewTrip();
        });
    }
    
    // Cargar datos iniciales
    loadAdminTrips();
    loadAdminReservations();
});

function addNewTrip() {
    const formData = new FormData(document.getElementById('add-trip-form'));
    
    fetch('trips-management.php?action=add', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Viaje agregado exitosamente');
            document.getElementById('add-trip-form').reset();
            loadAdminTrips();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error de conexión');
    });
}

function loadAdminTrips() {
    fetch('trips-management.php?action=get')
    .then(response => response.json())
    .then(data => {
        const tableBody = document.getElementById('admin-trips-table');
        
        if (!tableBody) return;
        
        tableBody.innerHTML = '';
        
        data.forEach(trip => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${trip.fecha}</td>
                <td>${trip.provincia}</td>
                <td>${trip.asientos_disponibles}</td>
                <td>${trip.activo ? 'Activo' : 'Inactivo'}</td>
                <td>
                    <button class="btn-primary" onclick="toggleTrip(${trip.id}, ${!trip.activo})">
                        ${trip.activo ? 'Desactivar' : 'Activar'}
                    </button>
                    <button class="filter-btn" onclick="deleteTrip(${trip.id})" style="background: #ff4444;">
                        Eliminar
                    </button>
                </td>
            `;
            tableBody.appendChild(row);
        });
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

function loadAdminReservations() {
    fetch('trips-management.php?action=get_reservations')
    .then(response => response.json())
    .then(data => {
        const tableBody = document.getElementById('admin-reservations-table');
        
        if (!tableBody) return;
        
        tableBody.innerHTML = '';
        
        data.forEach(reservation => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${reservation.nombre_completo}</td>
                <td>${reservation.numero_ci}</td>
                <td>${reservation.fecha_viaje}</td>
                <td>${reservation.provincia_destino}</td>
                <td>${reservation.estado}</td>
                <td>${reservation.creado_en}</td>
            `;
            tableBody.appendChild(row);
        });
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

function toggleTrip(tripId, newState) {
    const formData = new FormData();
    formData.append('trip_id', tripId);
    formData.append('activo', newState);
    
    fetch('trips-management.php?action=toggle', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadAdminTrips();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error de conexión');
    });
}

function deleteTrip(tripId) {
    if (!confirm('¿Está seguro de que desea eliminar este viaje?')) {
        return;
    }
    
    const formData = new FormData();
    formData.append('trip_id', tripId);
    
    fetch('trips-management.php?action=delete', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadAdminTrips();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error de conexión');
    });
}
