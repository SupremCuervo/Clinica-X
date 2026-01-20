<div class="user-detail">
	<div class="user-detail-header">
		<h2 class="user-detail-title">Información del Usuario</h2>
		<div class="user-detail-actions">
			<button type="button" class="boton-regresar-usuario" onclick="if(typeof window.loadUsuariosTabla === 'function') { window.loadUsuariosTabla(); } else { window.location.href='{{ route('admin.usuarios.index') }}'; }">
				<i class="fa-solid fa-arrow-left"></i> Regresar
			</button>
		</div>
	</div>
	
	<div class="user-detail-section">
		<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
			<h3 class="user-detail-section-title" style="margin-bottom: 0;">Información Personal</h3>
			<button type="button" class="boton-editar-personal" onclick="window.toggleEditPersonal()">
				<i class="fa-solid fa-pencil"></i> Editar
			</button>
		</div>
		<div id="personal-view" class="user-detail-grid">
			<div class="user-detail-item">
				<strong>ID:</strong> #{{ $user->id }}
			</div>
			<div class="user-detail-item">
				<strong>Nombre:</strong> {{ $user->name ?? 'N/A' }}
			</div>
			<div class="user-detail-item">
				<strong>Email:</strong> {{ $user->email ?? 'N/A' }}
			</div>
			<div class="user-detail-item">
				<strong>Teléfono:</strong> {{ $user->phone ?? 'N/A' }}
			</div>
			<div class="user-detail-item">
				<strong>Rol:</strong> {{ $user->role->label() }}
			</div>
			<div class="user-detail-item">
				<strong>Estado:</strong>
				@php
					$statusLabel = match($user->status) {
						'active' => 'Activo',
						'inactive' => 'Inactivo',
						'suspended' => 'Suspendido',
						default => 'Activo',
					};
					$statusClass = $user->status ?? 'active';
				@endphp
				<span class="badge badge-{{ $statusClass }}">{{ $statusLabel }}</span>
			</div>
			<div class="user-detail-item">
				<strong>Fecha de Registro:</strong> {{ $user->created_at ? $user->created_at->format('d/m/Y H:i:s') : 'N/A' }}
			</div>
			@if($user->profile_image)
			<div class="user-detail-item full-width">
				<strong>Foto de Perfil:</strong>
				<div style="margin-top: 10px;">
					<img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" style="max-width: 150px; border-radius: 50%;">
				</div>
			</div>
			@endif
		</div>
		<div id="personal-edit" class="personal-edit-form" style="display: none;">
			<form action="{{ route('admin.usuarios.update', $user->id) }}" method="POST" id="form-edit-personal">
				@csrf
				@method('PUT')
				<div class="edit-form-grid">
					<div class="edit-form-field">
						<label for="edit-name">Nombre:</label>
						<input type="text" id="edit-name" name="name" value="{{ old('name', $user->name ?? '') }}" required>
					</div>
					<div class="edit-form-field">
						<label for="edit-email">Email:</label>
						<input type="email" id="edit-email" name="email" value="{{ old('email', $user->email ?? '') }}" required>
					</div>
					<div class="edit-form-field">
						<label for="edit-phone">Teléfono:</label>
						<input type="text" id="edit-phone" name="phone" value="{{ old('phone', $user->phone ?? '') }}">
					</div>
				</div>
				<div class="edit-form-actions">
					<button type="submit" class="boton-guardar-personal">Guardar</button>
					<button type="button" class="boton-cancelar-personal" onclick="window.toggleEditPersonal()">Cancelar</button>
				</div>
			</form>
		</div>
	</div>
	
	@if($user->employee)
	<div class="user-detail-section">
		<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
			<h3 class="user-detail-section-title" style="margin-bottom: 0;">Información Profesional</h3>
			<button type="button" class="boton-editar-profesional" onclick="window.toggleEditProfesional()">
				<i class="fa-solid fa-pencil"></i> Editar Profesional
			</button>
		</div>
		<div id="profesional-view" class="user-detail-grid">
			<div class="user-detail-item">
				<strong>Especialidad:</strong> {{ $user->employee->specialty ?? 'N/A' }}
			</div>
			<div class="user-detail-item">
				<strong>Cédula Profesional:</strong> {{ $user->employee->professional_license ?? 'N/A' }}
			</div>
			<div class="user-detail-item">
				<strong>RFC:</strong> {{ $user->employee->rfc ?? 'N/A' }}
			</div>
			<div class="user-detail-item">
				<strong>CURP:</strong> {{ $user->employee->curp ?? 'N/A' }}
			</div>
			<div class="user-detail-item">
				<strong>Grado Máximo de Estudios:</strong> {{ $user->employee->max_education_level ?? 'N/A' }}
			</div>
			<div class="user-detail-item">
				<strong>Año de Titulación:</strong> {{ $user->employee->graduation_year ?? 'N/A' }}
			</div>
			<div class="user-detail-item">
				<strong>Años de Experiencia:</strong> {{ $user->employee->years_of_experience ?? 'N/A' }}
			</div>
			<div class="user-detail-item">
				<strong>Número de Empleado:</strong> {{ $user->employee->employee_number ?? 'N/A' }}
			</div>
			@if($user->employee->postgraduate_certifications)
			<div class="user-detail-item full-width">
				<strong>Postgrados y Certificaciones:</strong>
				<div style="margin-top: 5px;">{{ $user->employee->postgraduate_certifications }}</div>
			</div>
			@endif
			@if($user->employee->specific_experience)
			<div class="user-detail-item full-width">
				<strong>Experiencia Específica:</strong>
				<div style="margin-top: 5px;">{{ $user->employee->specific_experience }}</div>
			</div>
			@endif
			@if($user->employee->therapeutic_approach)
			<div class="user-detail-item full-width">
				<strong>Enfoque Terapéutico:</strong>
				<div style="margin-top: 5px;">{{ $user->employee->therapeutic_approach }}</div>
			</div>
			@endif
			@if($user->employee->consultation_schedule)
			<div class="user-detail-item">
				<strong>Horario de Consulta:</strong> {{ $user->employee->consultation_schedule }}
			</div>
			@endif
			@if($user->employee->consultation_schedule)
			<div class="user-detail-item">
				<strong>Horario de Consulta:</strong> {{ $user->employee->consultation_schedule }}
			</div>
			@endif
			@if($user->employee->office_location)
			<div class="user-detail-item">
				<strong>Ubicación de Consultorio:</strong> {{ $user->employee->office_location }}
			</div>
			@endif
			@if($user->employee->publications_research)
			<div class="user-detail-item full-width">
				<strong>Publicaciones e Investigaciones:</strong>
				<div style="margin-top: 5px;">{{ $user->employee->publications_research }}</div>
			</div>
			@endif
		</div>
		<div id="profesional-edit" class="profesional-edit-form" style="display: none;">
			@include('especialista.perfil-profesional-inline', ['user' => $user])
		</div>
	</div>
	@endif
</div>

<style>
.user-detail {
	padding: 20px;
}

.user-detail-title {
	font-size: 28px;
	font-weight: bold;
	margin-bottom: 30px;
	color: #192a38;
	text-align: center;
}

.user-detail-section {
	margin-bottom: 30px;
	background: white;
	padding: 20px;
	border-radius: 8px;
	box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.user-detail-section-title {
	font-size: 20px;
	font-weight: bold;
	margin-bottom: 15px;
	color: #3E5C76;
	border-bottom: 2px solid #4285F4;
	padding-bottom: 10px;
}

.user-detail-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
	gap: 15px;
}

.user-detail-item {
	padding: 10px;
	background: #f8f9fa;
	border-radius: 5px;
	font-size: 16px;
}

.user-detail-item.full-width {
	grid-column: 1 / -1;
}

.user-detail-item strong {
	color: #3E5C76;
	margin-right: 10px;
}

.badge {
	padding: 4px 12px;
	border-radius: 12px;
	font-size: 14px;
	font-weight: bold;
}

.badge-active {
	background: #28a745;
	color: white;
}

.badge-inactive {
	background: #dc3545;
	color: white;
}

.badge-suspended {
	background: #ffc107;
	color: #333;
}

.user-detail-header {
	display: flex;
	justify-content: space-between;
	align-items: center;
	margin-bottom: 30px;
	flex-wrap: wrap;
	gap: 15px;
}

.user-detail-actions {
	display: flex;
	gap: 15px;
	flex-wrap: wrap;
}

.boton-regresar-usuario {
	padding: 10px 20px;
	font-size: 16px;
	font-weight: bold;
	border-radius: 5px;
	text-decoration: none;
	display: inline-flex;
	align-items: center;
	gap: 8px;
	transition: transform 0.2s, box-shadow 0.2s;
	cursor: pointer;
	border: none;
}

.boton-editar-usuario {
	background: #3E5C76;
	color: white;
}

.boton-editar-usuario:hover {
	background: #2c3e50;
	transform: scale(1.05);
	box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.boton-regresar-usuario {
	background: #4285F4;
	color: white;
}

.boton-regresar-usuario:hover {
	background: #357ae8;
	transform: scale(1.05);
	box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.boton-regresar-usuario i {
	font-size: 14px;
}

.boton-editar-personal,
.boton-editar-profesional {
	padding: 8px 16px;
	font-size: 14px;
	font-weight: 500;
	border-radius: 5px;
	text-decoration: none;
	display: inline-flex;
	align-items: center;
	gap: 6px;
	transition: transform 0.2s, box-shadow 0.2s;
	cursor: pointer;
	border: none;
	background: #3E5C76;
	color: white;
}

.boton-editar-personal:hover,
.boton-editar-profesional:hover {
	background: #2c3e50;
	transform: scale(1.05);
	box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.boton-editar-personal i,
.boton-editar-profesional i {
	font-size: 12px;
}

.personal-edit-form,
.profesional-edit-form {
	background: #f8f9fa;
	padding: 20px;
	border-radius: 8px;
	margin-top: 15px;
}

.edit-form-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
	gap: 15px;
}

.edit-form-field {
	display: flex;
	flex-direction: column;
}

.edit-form-field label {
	font-size: 14px;
	font-weight: 500;
	color: #3E5C76;
	margin-bottom: 6px;
}

.edit-form-field input {
	padding: 10px;
	border: 1px solid #ddd;
	border-radius: 5px;
	font-size: 15px;
}

.edit-form-field input:focus {
	outline: none;
	border-color: #4285F4;
	box-shadow: 0 0 0 3px rgba(66, 133, 244, 0.1);
}

.edit-form-actions {
	display: flex;
	gap: 15px;
	justify-content: flex-end;
	margin-top: 20px;
	padding-top: 15px;
	border-top: 1px solid #ddd;
}

.boton-guardar-personal,
.boton-cancelar-personal {
	padding: 10px 25px;
	font-size: 15px;
	font-weight: bold;
	border-radius: 5px;
	border: none;
	cursor: pointer;
	transition: transform 0.2s, box-shadow 0.2s;
}

.boton-guardar-personal {
	background: #28a745;
	color: white;
}

.boton-guardar-personal:hover {
	background: #218838;
	transform: scale(1.05);
	box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.boton-cancelar-personal {
	background: #6c757d;
	color: white;
}

.boton-cancelar-personal:hover {
	background: #5a6268;
	transform: scale(1.05);
	box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}
</style>

<script>
// Definir funciones globalmente para que estén disponibles inmediatamente
window.toggleEditPersonal = function() {
	const view = document.getElementById('personal-view');
	const edit = document.getElementById('personal-edit');
	if (view && edit) {
		view.style.display = view.style.display === 'none' ? 'grid' : 'none';
		edit.style.display = edit.style.display === 'none' ? 'block' : 'none';
	}
};

window.toggleEditProfesional = function() {
	const view = document.getElementById('profesional-view');
	const edit = document.getElementById('profesional-edit');
	if (view && edit) {
		view.style.display = view.style.display === 'none' ? 'grid' : 'none';
		edit.style.display = edit.style.display === 'none' ? 'block' : 'none';
	}
};

// Función para inicializar los formularios
function initializeEditForms() {
	// Formulario de edición personal
	const formPersonal = document.getElementById('form-edit-personal');
	if (formPersonal) {
		formPersonal.addEventListener('submit', function(e) {
			e.preventDefault();
			
			// Construir FormData manualmente para asegurar que todos los campos estén incluidos
			const formData = new FormData();
			const nameField = this.querySelector('[name="name"]');
			const emailField = this.querySelector('[name="email"]');
			const phoneField = this.querySelector('[name="phone"]');
			const csrfField = this.querySelector('[name="_token"]');
			const methodField = this.querySelector('[name="_method"]');
			
			if (nameField) formData.append('name', nameField.value.trim());
			if (emailField) formData.append('email', emailField.value.trim());
			if (phoneField) formData.append('phone', phoneField.value.trim());
			if (csrfField) formData.append('_token', csrfField.value);
			if (methodField) formData.append('_method', methodField.value);
			
			const submitButton = this.querySelector('button[type="submit"]');
			const originalText = submitButton ? submitButton.textContent : '';
			
			if (submitButton) {
				submitButton.disabled = true;
				submitButton.textContent = 'Guardando...';
			}
			
			fetch(this.action, {
				method: 'POST',
				headers: {
					'X-Requested-With': 'XMLHttpRequest',
					'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
					'Accept': 'application/json',
				},
				body: formData
			})
			.then(response => {
				if (!response.ok) {
					return response.json().then(errorData => {
						throw new Error(JSON.stringify(errorData));
					});
				}
				return response.json();
			})
			.then(data => {
				if (data.message) {
					alert(data.message);
					// Recargar la vista
					if (typeof window.loadContentFromServer === 'function') {
						const userId = this.action.match(/\/usuarios\/(\d+)/)?.[1];
						if (userId) {
							window.loadContentFromServer(`/admin/usuarios/${userId}?ajax=1`);
						}
					} else {
						location.reload();
					}
				} else if (data.errors) {
					const errorMessages = Object.values(data.errors).flat();
					alert(errorMessages.join('\n'));
					if (submitButton) {
						submitButton.disabled = false;
						submitButton.textContent = originalText;
					}
				}
			})
			.catch(error => {
				console.error('Error:', error);
				alert('Error al guardar los cambios. Intenta nuevamente.');
				if (submitButton) {
					submitButton.disabled = false;
					submitButton.textContent = originalText;
				}
			});
		});
	}
	
	// Formulario de edición profesional
	const formProfesional = document.getElementById('profesionalFormInline');
	if (formProfesional) {
		formProfesional.addEventListener('submit', function(e) {
			e.preventDefault();
			const formData = new FormData(this);
			const submitButton = this.querySelector('button[type="submit"]');
			const originalText = submitButton ? submitButton.textContent : '';
			
			if (submitButton) {
				submitButton.disabled = true;
				submitButton.textContent = 'Guardando...';
			}
			
			// Agregar _method PUT si existe en el formulario
			const methodField = this.querySelector('input[name="_method"]');
			if (methodField && methodField.value === 'PUT') {
				formData.append('_method', 'PUT');
			}
			
			fetch(this.action, {
				method: 'POST',
				headers: {
					'X-Requested-With': 'XMLHttpRequest',
					'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
					'Accept': 'application/json',
				},
				body: formData
			})
			.then(response => response.json())
			.then(data => {
				if (data.message) {
					alert(data.message);
					// Recargar la vista
					if (typeof window.loadContentFromServer === 'function') {
						const userIdMatch = this.action.match(/\/especialistas\/(\d+)\/profesional/);
						const userId = userIdMatch ? userIdMatch[1] : null;
						if (userId) {
							window.loadContentFromServer(`/admin/usuarios/${userId}?ajax=1`);
						}
					} else {
						location.reload();
					}
				} else if (data.errors) {
					alert(Object.values(data.errors).flat().join(', '));
					if (submitButton) {
						submitButton.disabled = false;
						submitButton.textContent = originalText;
					}
				}
			})
			.catch(error => {
				console.error('Error:', error);
				alert('Error al guardar los cambios. Intenta nuevamente.');
				if (submitButton) {
					submitButton.disabled = false;
					submitButton.textContent = originalText;
				}
			});
		});
	}
}

// Ejecutar cuando el DOM esté listo
if (document.readyState === 'loading') {
	document.addEventListener('DOMContentLoaded', initializeEditForms);
} else {
	initializeEditForms();
}
</script>

