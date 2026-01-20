@php
	use Illuminate\Support\Facades\Storage;
@endphp

<div class="contenedor-editar-informacion">
	<h1 class="titulo2 titulo-editar-informacion">Editar Terapias</h1>
	<p class="texto3">Este apartado te permite editar las terapias que el usuario con rol visitante puede ver.</p>
	
	<div class="agregar-informacion">
		<button type="button" class="boton-agregar boton-agregar-terapia" onclick="window.showNewTherapyForm()">Agregar Terapia</button>
	</div>

	<!-- Formulario para agregar nueva terapia (inicialmente oculto) -->
	<div id="form-nueva-terapia" style="display: none;" class="form-editar-informacion">
		<div class="espacio-agregar-terapia" style="border: 1px solid #ddd; border-radius: 8px; padding: 20px; background: #f9f9f9;">
			<h3 class="titulo-agregar-terapia">Nueva Terapia:</h3>
			<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
				<!-- Sección de Edición -->
				<div class="therapy-edit-section">
					<h4 style="margin-bottom: 15px; color: #3E5C76; border-bottom: 2px solid #4285F4; padding-bottom: 5px;">Editar Terapia</h4>
					<div class="area-agregar-informacion area-agregar-nombre">
						<label for="name-therapy-new" class="texto-agregar-informacion">Nombre:</label>
						<input type="text" name="name" id="name-therapy-new" class="input-agregar-informacion input-agregar-titulo" required oninput="window.updateTherapyPreviewNew()">
					</div>
					<div class="area-agregar-informacion area-agregar-imagen">
						<label for="image-therapy-new" class="texto-agregar-informacion">Imagen:</label>
						<input type="file" name="image" id="image-therapy-new" class="input-agregar-informacion input-agregar-imagen" accept="image/jpeg,image/jpg,image/png" onchange="window.handleImagePreviewNew(this)">
						<small style="display: block; margin-top: 5px; color: #666;">Formatos permitidos: JPG, JPEG, PNG. Tamaño máximo: 2MB</small>
					</div>
					<div class="area-agregar-informacion area-agregar-descripcion">
						<label for="description-therapy-new" class="texto-agregar-informacion">Descripción:</label>
						<textarea name="description" id="description-therapy-new" class="input-agregar-informacion input-agregar-descripcion" oninput="window.updateTherapyPreviewNew()"></textarea>
					</div>
					<button type="button" class="boton-guardar-cambios" onclick="window.createTherapy()">Guardar Nueva Terapia</button>
					<button type="button" class="boton-agregar" style="background: #dc3545; margin-top: 10px;" onclick="document.getElementById('form-nueva-terapia').style.display='none'">Cancelar</button>
				</div>
				
				<!-- Sección de Previsualización -->
				<div class="therapy-preview-section">
					<h4 style="margin-bottom: 15px; color: #3E5C76; border-bottom: 2px solid #4285F4; padding-bottom: 5px;">Previsualización (Cómo se verá en visitante)</h4>
					<div class="treatment-preview-card" id="preview-therapy-new">
						<div class="treatment-preview-content">
							<div class="treatment-preview-image-container" id="preview-image-container-new" style="display: none;">
								<img src="" alt="" class="treatment-preview-image" id="preview-image-new">
							</div>
							<div class="treatment-preview-text-content">
								<h4 class="treatment-preview-name" id="preview-name-new">Nombre del Tratamiento</h4>
								<p class="treatment-preview-description" id="preview-description-new">Descripción del tratamiento...</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Lista de terapias existentes -->
	<div id="lista-terapias" style="margin-top: 20px;">
		@if($therapies->count() > 0)
			@foreach($therapies as $therapy)
			<div class="espacio-agregar-terapia" data-therapy-id="{{ $therapy->id }}" style="margin-bottom: 30px; border: 1px solid #ddd; border-radius: 8px; padding: 20px; background: #f9f9f9;">
				<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
					<h3 class="titulo-agregar-terapia">{{ $therapy->name }}</h3>
					<div>
						<button type="button" class="boton-agregar" style="background: #28a745; margin-right: 5px;" onclick="window.toggleTherapyStatus({{ $therapy->id }}, {{ $therapy->is_active ? 'false' : 'true' }})">
							{{ $therapy->is_active ? 'Desactivar' : 'Activar' }}
						</button>
						<button type="button" class="boton-agregar" style="background: #dc3545;" onclick="window.deleteTherapy({{ $therapy->id }})">Eliminar</button>
					</div>
				</div>
				
				<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
					<!-- Sección de Edición -->
					<div class="therapy-edit-section">
						<h4 style="margin-bottom: 15px; color: #3E5C76; border-bottom: 2px solid #4285F4; padding-bottom: 5px;">Editar Terapia</h4>
						<div class="area-agregar-informacion area-agregar-nombre">
							<label class="texto-agregar-informacion">Nombre:</label>
							<input type="text" id="name-therapy-{{ $therapy->id }}" value="{{ $therapy->name }}" class="input-agregar-informacion input-agregar-titulo" oninput="window.updateTherapyPreview({{ $therapy->id }})">
						</div>
						<div class="area-agregar-informacion area-agregar-imagen">
							<label class="texto-agregar-informacion">Imagen:</label>
							@if($therapy->image_path)
								<div style="margin-bottom: 10px;">
									<img src="{{ Storage::url($therapy->image_path) }}" alt="{{ $therapy->name }}" id="current-image-{{ $therapy->id }}" style="max-width: 200px; max-height: 150px; border-radius: 5px; border: 1px solid #ddd;">
								</div>
							@endif
							<input type="file" id="image-therapy-{{ $therapy->id }}" class="input-agregar-informacion input-agregar-imagen" accept="image/jpeg,image/jpg,image/png" onchange="window.handleImagePreview({{ $therapy->id }}, this)">
							<small style="display: block; margin-top: 5px; color: #666;">Formatos permitidos: JPG, JPEG, PNG. Tamaño máximo: 2MB</small>
						</div>
						<div class="area-agregar-informacion area-agregar-descripcion">
							<label class="texto-agregar-informacion">Descripción:</label>
							<textarea id="description-therapy-{{ $therapy->id }}" class="input-agregar-informacion input-agregar-descripcion" oninput="window.updateTherapyPreview({{ $therapy->id }})">{{ $therapy->description ?? '' }}</textarea>
						</div>
						<button type="button" class="boton-guardar-cambios" onclick="window.updateTherapy({{ $therapy->id }})">Guardar Cambios</button>
					</div>
					
					<!-- Sección de Previsualización -->
					<div class="therapy-preview-section">
						<h4 style="margin-bottom: 15px; color: #3E5C76; border-bottom: 2px solid #4285F4; padding-bottom: 5px;">Previsualización (Cómo se verá en visitante)</h4>
						<div class="treatment-preview-card" id="preview-therapy-{{ $therapy->id }}">
							<div class="treatment-preview-content">
								@if($therapy->image_path)
									<div class="treatment-preview-image-container">
										<img src="{{ Storage::url($therapy->image_path) }}" alt="{{ $therapy->name }}" class="treatment-preview-image" id="preview-image-{{ $therapy->id }}">
									</div>
								@else
									<div class="treatment-preview-image-container" id="preview-image-container-{{ $therapy->id }}" style="display: none;">
										<img src="" alt="" class="treatment-preview-image" id="preview-image-{{ $therapy->id }}">
									</div>
								@endif
								<div class="treatment-preview-text-content">
									<h4 class="treatment-preview-name" id="preview-name-{{ $therapy->id }}">{{ $therapy->name }}</h4>
									<p class="treatment-preview-description" id="preview-description-{{ $therapy->id }}">{{ $therapy->description ?? '' }}</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			@endforeach
		@else
			<p class="texto3" style="text-align: center; padding: 20px;">No hay terapias disponibles. Agrega una nueva terapia usando el botón arriba.</p>
		@endif
	</div>
</div>

<script>
// Función para mostrar el formulario de nueva terapia
window.showNewTherapyForm = function() {
	const form = document.getElementById('form-nueva-terapia');
	
	// Limpiar valores
	document.getElementById('name-therapy-new').value = '';
	document.getElementById('image-therapy-new').value = '';
	document.getElementById('description-therapy-new').value = '';
	
	form.style.display = 'block';
	form.scrollIntoView({ behavior: 'smooth' });
};

// Función para crear nueva terapia
window.createTherapy = function() {
	const name = document.getElementById('name-therapy-new').value.trim();
	if (!name) {
		alert('El nombre es obligatorio');
		return;
	}
	
	const formData = new FormData();
	formData.append('name', name);
	formData.append('description', document.getElementById('description-therapy-new').value.trim());
	
	const imageFile = document.getElementById('image-therapy-new').files[0];
	if (imageFile) {
		formData.append('image', imageFile);
	}
	
	const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
	
	fetch('/admin/terapias', {
		method: 'POST',
		headers: {
			'X-CSRF-TOKEN': token,
			'X-Requested-With': 'XMLHttpRequest',
			'Accept': 'application/json'
		},
		body: formData
	})
	.then(response => response.json())
	.then(data => {
		if (data.success || !data.error) {
			// Recargar la vista
			if (window.loadContentFromServer) {
				window.loadContentFromServer('/admin/terapias?ajax=1');
			} else {
				location.reload();
			}
		} else {
			alert('Error: ' + (data.message || data.error || 'Error desconocido'));
		}
	})
	.catch(error => {
		console.error('Error:', error);
		alert('Error al crear la terapia');
	});
};

// Función para actualizar terapia existente
window.updateTherapy = function(therapyId) {
	const name = document.getElementById(`name-therapy-${therapyId}`).value.trim();
	if (!name) {
		alert('El nombre es obligatorio');
		return;
	}
	
	const formData = new FormData();
	formData.append('name', name);
	formData.append('description', document.getElementById(`description-therapy-${therapyId}`).value.trim());
	formData.append('_method', 'PUT');
	
	const imageFile = document.getElementById(`image-therapy-${therapyId}`).files[0];
	if (imageFile) {
		formData.append('image', imageFile);
	}
	
	const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
	
	fetch(`/admin/terapias/${therapyId}`, {
		method: 'POST',
		headers: {
			'X-CSRF-TOKEN': token,
			'X-Requested-With': 'XMLHttpRequest',
			'Accept': 'application/json'
		},
		body: formData
	})
	.then(response => response.json())
	.then(data => {
		if (data.success || !data.error) {
			// Recargar la vista
			if (window.loadContentFromServer) {
				window.loadContentFromServer('/admin/terapias?ajax=1');
			} else {
				location.reload();
			}
		} else {
			alert('Error: ' + (data.message || data.error || 'Error desconocido'));
		}
	})
	.catch(error => {
		console.error('Error:', error);
		alert('Error al actualizar la terapia');
	});
};

// Función para eliminar terapia
window.deleteTherapy = function(therapyId) {
	if (!confirm('¿Estás seguro de que deseas eliminar esta terapia?')) {
		return;
	}
	
	const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
	
	fetch(`/admin/terapias/${therapyId}`, {
		method: 'DELETE',
		headers: {
			'Content-Type': 'application/json',
			'X-CSRF-TOKEN': token,
			'X-Requested-With': 'XMLHttpRequest',
			'Accept': 'application/json'
		}
	})
	.then(response => response.json())
	.then(data => {
		if (data.success || !data.error) {
			// Recargar la vista
			if (window.loadContentFromServer) {
				window.loadContentFromServer('/admin/terapias?ajax=1');
			} else {
				location.reload();
			}
		} else {
			alert('Error: ' + (data.message || data.error || 'Error desconocido'));
		}
	})
	.catch(error => {
		console.error('Error:', error);
		alert('Error al eliminar la terapia');
	});
};

// Función para activar/desactivar terapia
window.toggleTherapyStatus = function(therapyId, isActive) {
	const action = isActive ? 'activar' : 'desactivar';
	if (!confirm(`¿Estás seguro de que deseas ${action} esta terapia?`)) {
		return;
	}
	
	const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
	
	fetch(`/admin/terapias/${therapyId}`, {
		method: 'PUT',
		headers: {
			'Content-Type': 'application/json',
			'X-CSRF-TOKEN': token,
			'X-Requested-With': 'XMLHttpRequest',
			'Accept': 'application/json'
		},
		body: JSON.stringify({
			is_active: isActive
		})
	})
	.then(response => response.json())
	.then(data => {
		if (data.success || !data.error) {
			// Recargar la vista
			if (window.loadContentFromServer) {
				window.loadContentFromServer('/admin/terapias?ajax=1');
			} else {
				location.reload();
			}
		} else {
			alert('Error: ' + (data.message || data.error || 'Error desconocido'));
		}
	})
	.catch(error => {
		console.error('Error:', error);
		alert('Error al cambiar el estado de la terapia');
	});
};

// Función para actualizar la previsualización de una terapia existente
window.updateTherapyPreview = function(therapyId) {
	const nameInput = document.getElementById(`name-therapy-${therapyId}`);
	const descriptionInput = document.getElementById(`description-therapy-${therapyId}`);
	const previewName = document.getElementById(`preview-name-${therapyId}`);
	const previewDescription = document.getElementById(`preview-description-${therapyId}`);
	
	if (nameInput && previewName) {
		previewName.textContent = nameInput.value || 'Nombre del Tratamiento';
	}
	
	if (descriptionInput && previewDescription) {
		previewDescription.textContent = descriptionInput.value || 'Descripción del tratamiento...';
	}
};

// Función para actualizar la previsualización de nueva terapia
window.updateTherapyPreviewNew = function() {
	const nameInput = document.getElementById('name-therapy-new');
	const descriptionInput = document.getElementById('description-therapy-new');
	const previewName = document.getElementById('preview-name-new');
	const previewDescription = document.getElementById('preview-description-new');
	
	if (nameInput && previewName) {
		previewName.textContent = nameInput.value || 'Nombre del Tratamiento';
	}
	
	if (descriptionInput && previewDescription) {
		previewDescription.textContent = descriptionInput.value || 'Descripción del tratamiento...';
	}
};

// Función para manejar la previsualización de imagen al seleccionar archivo (terapia existente)
window.handleImagePreview = function(therapyId, input) {
	if (input.files && input.files[0]) {
		const reader = new FileReader();
		reader.onload = function(e) {
			const previewImage = document.getElementById(`preview-image-${therapyId}`);
			const previewContainer = document.getElementById(`preview-image-container-${therapyId}`);
			if (previewImage) {
				previewImage.src = e.target.result;
				if (previewContainer) {
					previewContainer.style.display = 'block';
				}
			}
		};
		reader.readAsDataURL(input.files[0]);
	}
};

// Función para manejar la previsualización de imagen al seleccionar archivo (nueva terapia)
window.handleImagePreviewNew = function(input) {
	if (input.files && input.files[0]) {
		const reader = new FileReader();
		reader.onload = function(e) {
			const previewImage = document.getElementById('preview-image-new');
			const previewContainer = document.getElementById('preview-image-container-new');
			if (previewImage) {
				previewImage.src = e.target.result;
				if (previewContainer) {
					previewContainer.style.display = 'block';
				}
			}
		};
		reader.readAsDataURL(input.files[0]);
	}
};
</script>

<style>
.therapy-edit-section,
.therapy-preview-section {
	background: white;
	padding: 15px;
	border-radius: 8px;
	border: 1px solid #e0e0e0;
}

.treatment-preview-card {
	background: white;
	border-radius: 8px;
	box-shadow: 0 2px 4px rgba(0,0,0,0.1);
	overflow: hidden;
}

.treatment-preview-content {
	display: flex;
	flex-direction: row;
	align-items: center;
	justify-content: center;
	gap: 20px;
	padding: 20px;
}

.treatment-preview-image-container {
	flex-shrink: 0;
	width: 200px;
	height: 200px;
	overflow: hidden;
	border-radius: 8px;
	background: #f5f5f5;
	display: flex;
	align-items: center;
	justify-content: center;
}

.treatment-preview-image {
	width: 100%;
	height: 100%;
	object-fit: cover;
	display: block;
}

.treatment-preview-image-container:empty::before {
	content: 'Sin imagen';
	color: #999;
	font-size: 14px;
}

.treatment-preview-text-content {
	flex: 1;
	display: flex;
	flex-direction: column;
	min-width: 0;
	text-align: center;
}

.treatment-preview-name {
	font-size: 20px;
	font-weight: bold;
	color: #3E5C76;
	margin-bottom: 10px;
	margin-top: 0;
}

.treatment-preview-description {
	color: #666;
	line-height: 1.6;
	margin: 0;
}

@media (max-width: 1200px) {
	.therapy-edit-section,
	.therapy-preview-section {
		grid-column: 1 / -1;
	}
}
</style>

