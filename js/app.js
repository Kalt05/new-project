// Funcionalidades principales de la aplicación
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar la aplicación
    initApp();
});

function initApp() {
    // Cargar viajes disponibles
    loadAvailableTrips();
    
    // Configurar event listeners
    setupEventListeners();
    
    // Inicializar animaciones
    initAnimations();
}

function loadAvailableTrips() {
    // En una implementación real, esto haría una petición al servidor
    // Por ahora, simulamos datos de ejemplo
    const trips = [
        { fecha: '2024-03-15', provincia: 'Habana', asientos: 12 },
        { fecha: '2024-03-16', provincia: 'Ciego de Avila', asientos: 8 },
        { fecha: '2024-03-17', provincia: 'Provincias Orientales', asientos: 15 },
        { fecha: '2024-03-18', provincia: 'Habana', asientos: 10 },
        { fecha: '2024-03-19', provincia: 'Ciego de Avila', asientos: 5 }
    ];
    
    // Cargar provincias disponibles en el formulario
    const provincias = ['Habana', 'Ciego de Avila', 'Provincias Orientales'];
    const provinciaSelect = document.getElementById('provincia');
    
    provinciaSelect.innerHTML = '<option value="">Seleccione una provincia</option>';
    provincias.forEach(provincia => {
        const option = document.createElement('option');
        option.value = provincia;
        option.textContent = provincia;
        provinciaSelect.appendChild(option);
    });
    
    // Cargar fechas disponibles en el calendario
    const fechaInput = document.getElementById('fecha-viaje');
    const minDate = trips.reduce((min, trip) => trip.fecha < min ? trip.fecha : min, trips[0].fecha);
    const maxDate = trips.reduce((max, trip) => trip.fecha > max ? trip.fecha : max, trips[0].fecha);
    
    fechaInput.min = minDate;
    fechaInput.max = maxDate;
    
    // Mostrar viajes en la tabla
    displayTrips(trips);
}

function displayTrips(trips) {
    const tableBody = document.getElementById('trips-table-body');
    tableBody.innerHTML = '';
    
    trips.forEach(trip => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${formatDate(trip.fecha)}</td>
            <td>${trip.provincia}</td>
            <td>${trip.asientos}</td>
            <td>
                <button class="btn-primary select-trip" data-fecha="${trip.fecha}" data-provincia="${trip.provincia}">
                    <i data-lucide="calendar"></i>
                    Seleccionar
                </button>
            </td>
        `;
        tableBody.appendChild(row);
    });
    
    // Re-inicializar iconos
    lucide.createIcons();
    
    // Agregar event listeners a los botones de selección
    document.querySelectorAll('.select-trip').forEach(button => {
        button.addEventListener('click', function() {
            const fecha = this.getAttribute('data-fecha');
            const provincia = this.getAttribute('data-provincia');
            
            document.getElementById('fecha-viaje').value = fecha;
            document.getElementById('provincia').value = provincia;
            
            // Scroll suave al formulario
            document.getElementById('reservar').scrollIntoView({ 
                behavior: 'smooth' 
            });
        });
    });
}

function formatDate(dateString) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('es-ES', options);
}

function setupEventListeners() {
    // Filtros
    document.getElementById('fecha-filter').addEventListener('change', filterTrips);
    document.getElementById('provincia-filter').addEventListener('change', filterTrips);
    document.getElementById('clear-filters').addEventListener('click', clearFilters);
    
    // Botón de viajes disponibles
    document.getElementById('viajes-btn').addEventListener('click', function() {
        document.getElementById('viajes').scrollIntoView({ 
            behavior: 'smooth' 
        });
    });
    
    // Modal
    document.querySelector('.close-modal').addEventListener('click', closeModal);
    document.getElementById('modal-ok').addEventListener('click', closeModal);
    
    // Cerrar modal al hacer clic fuera
    window.addEventListener('click', function(event) {
        const modal = document.getElementById('confirmation-modal');
        if (event.target === modal) {
            closeModal();
        }
    });
}

function filterTrips() {
    const fechaFilter = document.getElementById('fecha-filter').value;
    const provinciaFilter = document.getElementById('provincia-filter').value;
    
    // En una implementación real, esto haría una petición al servidor
    // Por ahora, simulamos el filtrado
    console.log('Filtrando por:', { fechaFilter, provinciaFilter });
    
    // Aquí iría la lógica de filtrado real
}

function clearFilters() {
    document.getElementById('fecha-filter').value = '';
    document.getElementById('provincia-filter').value = '';
    filterTrips();
}

function initAnimations() {
    // Animación de contadores
    const counters = document.querySelectorAll('.stat-number');
    
    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-count'));
        const duration = 2000; // 2 segundos
        const step = target / (duration / 16); // 60 FPS
        
        let current = 0;
        const timer = setInterval(() => {
            current += step;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            counter.textContent = Math.floor(current);
        }, 16);
    });
    
    // Efecto typewriter
    const typewriterText = document.querySelector('.typewriter-text');
    const text = typewriterText.textContent;
    typewriterText.textContent = '';
    
    let i = 0;
    const typewriter = setInterval(() => {
        if (i < text.length) {
            typewriterText.textContent += text.charAt(i);
            i++;
        } else {
            clearInterval(typewriter);
        }
    }, 100);
}

function showConfirmationModal() {
    document.getElementById('confirmation-modal').style.display = 'block';
}

function closeModal() {
    document.getElementById('confirmation-modal').style.display = 'none';
}

// Exportar funciones para uso en otros archivos
window.showConfirmationModal = showConfirmationModal;
