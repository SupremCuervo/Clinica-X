<div class="contenedor-pacientes">
    <h2 class="titulo-seccion">Pacientes Guardados</h2>

    @if(session('success'))
        <div id="statusMessage" class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if($patients->count() > 0)
        <div class="table-container">
            <table class="patients-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Responsable</th>
                        <th>Tratamiento</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($patients as $patient)
                    <tr>
                        <td>#{{ $patient->id }}</td>
                        <td>{{ $patient->full_name ?? $patient->name ?? 'N/A' }}</td>
                        <td>
                            @php
                                try {
                                    $responsableName = ($patient->responsable && $patient->responsable->user) 
                                        ? $patient->responsable->user->name 
                                        : 'Sin responsable';
                                } catch (\Exception $e) {
                                    $responsableName = 'Sin responsable';
                                }
                            @endphp
                            {{ $responsableName }}
                        </td>
                        <td>{{ $patient->treatment ? $patient->treatment->name : 'Sin tratamiento' }}</td>
                        <td>
                            <div class="actions-buttons">
                                <button type="button" class="btn-view" onclick="viewPatient({{ $patient->id }})" data-patient-id="{{ $patient->id }}">
                                    Ver
                                </button>
                                <button type="button" class="btn-delete" onclick="deletePatient({{ $patient->id }}, this)" data-patient-id="{{ $patient->id }}">
                                    Eliminar
                                </button>
                                <a href="{{ route('visitante.pacientes.download', $patient->id) }}" target="_blank" class="btn-download">
                                    Descargar
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty-state">
            <p>No tienes pacientes guardados aún.</p>
            <p>Ve a "Consultar Pacientes" para guardar pacientes.</p>
        </div>
    @endif
</div>

<!-- Modal para ver paciente completo -->
<div id="patientModal" class="patient-modal" style="display: none;">
    <div class="patient-modal-content">
        <span class="patient-modal-close" onclick="closePatientModal()">&times;</span>
        <div id="patientModalBody"></div>
    </div>
</div>

<script>
function viewPatient(patientId) {
    // Mostrar modal con indicador de carga
    const modal = document.getElementById('patientModal');
    const modalBody = document.getElementById('patientModalBody');
    modal.style.display = 'flex';
    modalBody.innerHTML = '<div style="text-align: center; padding: 40px;"><i class="fa-solid fa-spinner fa-spin" style="font-size: 48px; color: #4285F4;"></i><p style="margin-top: 20px; color: #3E5C76;">Cargando información del paciente...</p></div>';
    
    fetch(`/visitante/pacientes-guardados/${patientId}/ver?ajax=1`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'text/html',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
        }
    })
    .then(response => {
        if (!response.ok) {
            if (response.status === 403) {
                throw new Error('No tienes acceso a este paciente');
            } else if (response.status === 404) {
                throw new Error('Paciente no encontrado');
            } else {
                throw new Error('Error al cargar la información del paciente');
            }
        }
        return response.text();
    })
    .then(html => {
        modalBody.innerHTML = html;
    })
    .catch(error => {
        console.error('Error:', error);
        modalBody.innerHTML = `
            <div style="text-align: center; padding: 40px;">
                <i class="fa-solid fa-exclamation-triangle" style="font-size: 48px; color: #dc3545; margin-bottom: 20px;"></i>
                <p style="color: #dc3545; font-size: 18px; margin-bottom: 20px;">${error.message}</p>
                <button onclick="closePatientModal()" class="boton-regresar-paciente" style="margin-top: 20px;">
                    <i class="fa-solid fa-times"></i> Cerrar
                </button>
            </div>
        `;
    });
}

function closePatientModal() {
    document.getElementById('patientModal').style.display = 'none';
}

function deletePatient(patientId, buttonElement) {
    if (confirm('¿Estás seguro de que deseas eliminar este paciente de tu lista?')) {
        // Deshabilitar el botón mientras se procesa
        const deleteButton = buttonElement || document.querySelector(`button[onclick*="${patientId}"]`);
        const originalText = deleteButton.innerHTML;
        deleteButton.disabled = true;
        deleteButton.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Eliminando...';
        
        fetch(`/visitante/pacientes-guardados/${patientId}/eliminar`, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            }
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(data => {
                    throw new Error(data.message || 'Error al eliminar el paciente');
                }).catch(() => {
                    throw new Error('Error al eliminar el paciente');
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Mostrar mensaje de éxito
                const successMessage = document.createElement('div');
                successMessage.className = 'alert alert-success';
                successMessage.textContent = data.message || 'Paciente eliminado correctamente';
                successMessage.style.position = 'fixed';
                successMessage.style.top = '20px';
                successMessage.style.right = '20px';
                successMessage.style.zIndex = '9999';
                successMessage.style.padding = '15px 20px';
                successMessage.style.borderRadius = '5px';
                successMessage.style.backgroundColor = '#28a745';
                successMessage.style.color = 'white';
                successMessage.style.boxShadow = '0 4px 12px rgba(0,0,0,0.2)';
                document.body.appendChild(successMessage);
                
                // Recargar después de un breve delay
                setTimeout(() => {
                    location.reload();
                }, 1000);
            } else {
                deleteButton.disabled = false;
                deleteButton.innerHTML = originalText;
                alert(data.message || 'Error al eliminar el paciente');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            deleteButton.disabled = false;
            deleteButton.innerHTML = originalText;
            alert('Error al eliminar el paciente: ' + error.message);
        });
    }
}

// Cerrar modal al hacer clic fuera de él
window.onclick = function(event) {
    const modal = document.getElementById('patientModal');
    if (event.target == modal) {
        closePatientModal();
    }
}
</script>

<style>
.patient-modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.5);
    justify-content: center;
    align-items: center;
}

.patient-modal-content {
    background-color: #fefefe;
    margin: auto;
    padding: 30px;
    border: 1px solid #888;
    border-radius: 10px;
    width: 90%;
    max-width: 800px;
    max-height: 90vh;
    overflow-y: auto;
    position: relative;
}

.patient-modal-close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
    position: absolute;
    right: 20px;
    top: 15px;
    cursor: pointer;
}

.patient-modal-close:hover,
.patient-modal-close:focus {
    color: #000;
    text-decoration: none;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusMessage = document.getElementById('statusMessage');
    if (statusMessage) {
        setTimeout(function() {
            statusMessage.style.transition = 'opacity 0.5s';
            statusMessage.style.opacity = '0';
            setTimeout(function() {
                statusMessage.remove();
            }, 500);
        }, 3000);
    }
});
</script>
