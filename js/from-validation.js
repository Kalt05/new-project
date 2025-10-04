// Validación del formulario y envío a WhatsApp
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('reservation-form');
    const whatsappBtn = document.getElementById('whatsapp-reservation');
    
    // Validación del formulario
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (validateForm()) {
            saveReservation();
        }
    });
    
    // Botón de WhatsApp
    whatsappBtn.addEventListener('click', function() {
        if (validateForm()) {
            sendWhatsAppMessage();
        }
    });
});

function validateForm() {
    const nombre = document.getElementById('nombre').value.trim();
    const ci = document.getElementById('ci').value.trim();
    const fecha = document.getElementById('fecha-viaje').value;
    const provincia = document.getElementById('provincia').value;
    
    // Validaciones básicas
    if (!nombre) {
        showError('Por favor, ingrese su nombre completo');
        return false;
    }
    
    if (!ci) {
        showError('Por favor, ingrese su número de CI');
        return false;
    }
    
    if (!fecha) {
        showError('Por favor, seleccione una fecha de viaje');
        return false;
    }
    
    if (!provincia) {
        showError('Por favor, seleccione una provincia de destino');
        return false;
    }
    
    // Validar que la fecha esté entre las disponibles
    const fechaInput = document.getElementById('fecha-viaje');
    const selectedDate = new Date(fecha);
    const minDate = new Date(fechaInput.min);
    const maxDate = new Date(fechaInput.max);
    
    if (selectedDate < minDate || selectedDate > maxDate) {
        showError('La fecha seleccionada no está disponible. Por favor, elija una fecha entre las disponibles.');
        return false;
    }
    
    return true;
}

function showError(message) {
    // Crear o mostrar notificación de error
    let errorDiv = document.getElementById('form-error');
    
    if (!errorDiv) {
        errorDiv = document.createElement('div');
        errorDiv.id = 'form-error';
        errorDiv.style.cssText = `
            background: #ff4444;
            color: white;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            text-align: center;
        `;
        
        const form = document.getElementById('reservation-form');
        form.insertBefore(errorDiv, form.firstChild);
    }
    
    errorDiv.textContent = message;
    
    // Auto-ocultar después de 5 segundos
    setTimeout(() => {
        errorDiv.remove();
    }, 5000);
}

function saveReservation() {
    const formData = new FormData(document.getElementById('reservation-form'));
    
    // En una implementación real, esto enviaría los datos al servidor
    fetch('php/save-reservation.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showConfirmationModal();
        } else {
            showError('Error al guardar la reservación: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('Error de conexión. Por favor, intente nuevamente.');
    });
}

function sendWhatsAppMessage() {
    const nombre = document.getElementById('nombre').value.trim();
    const ci = document.getElementById('ci').value.trim();
    const fecha = document.getElementById('fecha-viaje').value;
    const provincia = document.getElementById('provincia').value;
    
    const formattedDate = new Date(fecha).toLocaleDateString('es-ES', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
    
    const message = `¡Hola! 👋\n\nMe gustaría hacer una reservación con Yutong:\n\n📝 *Datos del Pasajero:*\n• 🧑‍💼 Nombre: ${nombre}\n• 🆔 CI: ${ci}\n\n🚌 *Detalles del Viaje:*\n• 📅 Fecha: ${formattedDate}\n• 🗺️ Destino: ${provincia}\n\nPor favor, confirmen mi reservación. ¡Gracias! 🙏`;
    
    const encodedMessage = encodeURIComponent(message);
    const phoneNumber = '5359199787';
    const whatsappUrl = `https://wa.me/${phoneNumber}?text=${encodedMessage}`;
    
    window.open(whatsappUrl, '_blank');
}
