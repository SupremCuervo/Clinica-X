<div class="contenedor-editar-ayuda">
	<h1 class="titulo2 titulo-editar-ayuda">Editar Contenido de Ayuda</h1>
	<p class="texto3">Este apartado te permite editar el contenido de ayuda que se muestra a todos los usuarios del sistema (visitantes, terapeutas y administradores).</p>
	
	<div class="agregar-ayuda">
		<button type="button" class="boton-agregar boton-agregar-descripcion" onclick="window.showFormHelpContent('description')">Agregar Descripción</button>
		<button type="button" class="boton-agregar boton-agregar-contacto" onclick="window.showFormHelpContent('contact')">Agregar Contacto</button>
	</div>

	<!-- Formulario para agregar nuevo contenido (inicialmente oculto) -->
	<div id="form-nuevo-ayuda" style="display: none;" class="form-editar-ayuda">
		<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
			<!-- Sección de Edición -->
			<div class="help-edit-section">
				<h4 style="margin-bottom: 15px; color: #3E5C76; border-bottom: 2px solid #4285F4; padding-bottom: 5px;">Editar Contenido</h4>
				<form id="form-create-ayuda" action="{{ route('admin.ayuda.store') }}" method="POST" enctype="multipart/form-data">
					@csrf
					<div class="area-agregar-ayuda">
						<label for="content-type-new" class="texto-agregar-ayuda">Tipo de contenido:</label>
						<select id="content-type-new" name="content_type" class="input-agregar-ayuda" required onchange="window.updateHelpPreviewNew()">
							<option value="description">Descripción</option>
							<option value="contact">Contacto</option>
						</select>
					</div>
					<div class="area-agregar-ayuda area-agregar-titulo">
						<label for="titulo-new" class="texto-agregar-ayuda">Título:</label>
						<input type="text" name="title" id="titulo-new" class="input-agregar-ayuda input-agregar-titulo" oninput="window.updateHelpPreviewNew()">
					</div>
					<div class="area-agregar-ayuda area-agregar-descripcion">
						<label for="descripcion-new" class="texto-agregar-ayuda">Descripción:</label>
						<textarea name="description" id="descripcion-new" class="input-agregar-ayuda input-agregar-descripcion" oninput="window.updateHelpPreviewNew()"></textarea>
					</div>
					<div class="area-agregar-ayuda area-agregar-email">
						<label for="email-new" class="texto-agregar-ayuda">Correo Electrónico:</label>
						<input type="email" name="email" id="email-new" class="input-agregar-ayuda input-agregar-email" oninput="window.updateHelpPreviewNew()">
					</div>
					<div class="area-agregar-ayuda area-agregar-telefono">
						<label for="telefono-new" class="texto-agregar-ayuda">Teléfono:</label>
						<input type="text" name="phone" id="telefono-new" class="input-agregar-ayuda input-agregar-telefono" oninput="window.updateHelpPreviewNew()">
					</div>
					<div class="area-agregar-ayuda">
						<label for="content-order-new" class="texto-agregar-ayuda">Orden:</label>
						<input type="number" name="content_order" id="content-order-new" value="0" class="input-agregar-ayuda" min="0" required>
					</div>
					<div class="area-agregar-ayuda">
						<label class="texto-agregar-ayuda">
							<input type="checkbox" name="is_active" value="1" checked> Activo
						</label>
					</div>
					<button type="submit" class="boton-guardar-ayuda">Guardar</button>
					<button type="button" class="boton-cancelar-ayuda" onclick="window.hideFormHelpContent()">Cancelar</button>
				</form>
			</div>
			
			<!-- Sección de Previsualización -->
			<div class="help-preview-section">
				<h4 style="margin-bottom: 15px; color: #3E5C76; border-bottom: 2px solid #4285F4; padding-bottom: 5px;">Previsualización (Cómo se verá en visitante)</h4>
				<div class="help-preview-card" id="preview-help-new">
					<div class="help-preview-info" id="preview-description-new" style="display: none;">
						<h3 class="help-preview-title" id="preview-title-new">Título de la descripción</h3>
						<p class="help-preview-description" id="preview-description-new-text">Descripción del contenido...</p>
					</div>
					<div class="help-preview-contact-item" id="preview-contact-new" style="display: none;">
						<button class="help-preview-contact-button">
							<i class="fa-solid fa-envelope"></i>
							<span id="preview-title-contact-new">Contacto</span>
						</button>
						<p class="help-preview-contact-info" id="preview-email-new"></p>
						<p class="help-preview-contact-info" id="preview-phone-new"></p>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Lista de contenido existente -->
	<div class="lista-contenido-ayuda">
		@if($contents->count() > 0)
			@foreach($contents as $content)
			<div class="contenido-ayuda-item" id="content-{{ $content->id }}" style="border: 1px solid #ddd; border-radius: 8px; padding: 20px; background: #f9f9f9; margin-bottom: 30px;">
				<div class="contenido-ayuda-header">
					<h3 class="titulo-contenido-ayuda">{{ $content->title ?? 'Sin título' }} ({{ $content->content_type }})</h3>
					<div class="contenido-ayuda-actions">
						<button type="button" class="boton-editar-ayuda" onclick="window.toggleEditHelpContent({{ $content->id }})">Editar</button>
						<button type="button" class="boton-eliminar-ayuda" onclick="window.deleteHelpContent({{ $content->id }})">Eliminar</button>
					</div>
				</div>
				
				<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
					<!-- Sección de Edición -->
					<div class="help-edit-section">
						<h4 style="margin-bottom: 15px; color: #3E5C76; border-bottom: 2px solid #4285F4; padding-bottom: 5px;">Editar Contenido</h4>
						<div id="view-{{ $content->id }}" class="contenido-ayuda-view">
							@if($content->description)
							<p class="texto-ayuda-view"><strong>Descripción:</strong> {{ $content->description }}</p>
							@endif
							@if($content->email)
							<p class="texto-ayuda-view"><strong>Email:</strong> {{ $content->email }}</p>
							@endif
							@if($content->phone)
							<p class="texto-ayuda-view"><strong>Teléfono:</strong> {{ $content->phone }}</p>
							@endif
							<p class="texto-ayuda-view"><strong>Orden:</strong> {{ $content->content_order }}</p>
							<p class="texto-ayuda-view"><strong>Estado:</strong> {{ $content->is_active ? 'Activo' : 'Inactivo' }}</p>
						</div>
						
						<div id="edit-{{ $content->id }}" class="contenido-ayuda-edit" style="display: none;">
							<form id="form-edit-ayuda-{{ $content->id }}" action="{{ route('admin.ayuda.update', $content->id) }}" method="POST">
								@csrf
								@method('PUT')
								<div class="area-agregar-ayuda">
									<label class="texto-agregar-ayuda">Tipo de contenido:</label>
									<select name="content_type" class="input-agregar-ayuda" onchange="window.updateHelpPreview({{ $content->id }})">
										<option value="description" {{ $content->content_type === 'description' ? 'selected' : '' }}>Descripción</option>
										<option value="contact" {{ $content->content_type === 'contact' ? 'selected' : '' }}>Contacto</option>
									</select>
								</div>
								<div class="area-agregar-ayuda">
									<label class="texto-agregar-ayuda">Título:</label>
									<input type="text" name="title" id="title-help-{{ $content->id }}" value="{{ $content->title ?? '' }}" class="input-agregar-ayuda" oninput="window.updateHelpPreview({{ $content->id }})">
								</div>
								<div class="area-agregar-ayuda">
									<label class="texto-agregar-ayuda">Descripción:</label>
									<textarea name="description" id="description-help-{{ $content->id }}" class="input-agregar-ayuda" oninput="window.updateHelpPreview({{ $content->id }})">{{ $content->description ?? '' }}</textarea>
								</div>
								<div class="area-agregar-ayuda">
									<label class="texto-agregar-ayuda">Correo Electrónico:</label>
									<input type="email" name="email" id="email-help-{{ $content->id }}" value="{{ $content->email ?? '' }}" class="input-agregar-ayuda" oninput="window.updateHelpPreview({{ $content->id }})">
								</div>
								<div class="area-agregar-ayuda">
									<label class="texto-agregar-ayuda">Teléfono:</label>
									<input type="text" name="phone" id="phone-help-{{ $content->id }}" value="{{ $content->phone ?? '' }}" class="input-agregar-ayuda" oninput="window.updateHelpPreview({{ $content->id }})">
								</div>
								<div class="area-agregar-ayuda">
									<label class="texto-agregar-ayuda">Orden:</label>
									<input type="number" name="content_order" id="order-help-{{ $content->id }}" value="{{ $content->content_order }}" class="input-agregar-ayuda" min="0" onchange="window.updateHelpPreviewComplete()">
								</div>
								<div class="area-agregar-ayuda">
									<label class="texto-agregar-ayuda">
										<input type="checkbox" name="is_active" id="active-help-{{ $content->id }}" value="1" {{ $content->is_active ? 'checked' : '' }} onchange="window.updateHelpPreviewComplete()"> Activo
									</label>
								</div>
								<button type="submit" class="boton-guardar-ayuda">Guardar Cambios</button>
								<button type="button" class="boton-cancelar-ayuda" onclick="window.toggleEditHelpContent({{ $content->id }})">Cancelar</button>
							</form>
						</div>
					</div>
					
					<!-- Sección de Previsualización -->
					<div class="help-preview-section">
						<h4 style="margin-bottom: 15px; color: #3E5C76; border-bottom: 2px solid #4285F4; padding-bottom: 5px;">Previsualización (Cómo se verá en visitante)</h4>
						<div class="help-preview-card" id="preview-help-{{ $content->id }}">
							@if($content->content_type === 'description')
								<div class="help-preview-info">
									@if($content->title)
									<h3 class="help-preview-title" id="preview-title-help-{{ $content->id }}">{{ $content->title }}</h3>
									@endif
									@if($content->description)
									<p class="help-preview-description" id="preview-description-help-{{ $content->id }}">{{ $content->description }}</p>
									@endif
								</div>
							@elseif($content->content_type === 'contact')
								<div class="help-preview-contact-item">
									<button class="help-preview-contact-button">
										@if($content->email)
										<i class="fa-solid fa-envelope"></i>
										@elseif($content->phone)
										<i class="fa-solid fa-phone"></i>
										@else
										<i class="fa-solid fa-address-card"></i>
										@endif
										<span id="preview-title-help-{{ $content->id }}">{{ $content->title ?? 'Contacto' }}</span>
									</button>
									@if($content->email)
									<p class="help-preview-contact-info" id="preview-email-help-{{ $content->id }}">{{ $content->email }}</p>
									@endif
									@if($content->phone)
									<p class="help-preview-contact-info" id="preview-phone-help-{{ $content->id }}">{{ $content->phone }}</p>
									@endif
								</div>
							@endif
						</div>
					</div>
				</div>
			</div>
			@endforeach
		@else
			<p class="texto3" style="text-align: center; padding: 20px;">No hay contenido disponible. Agrega nuevo contenido usando los botones arriba.</p>
		@endif
	</div>
	
	<!-- Sección de Previsualización Completa -->
	<div id="preview-section-help" style="margin-top: 40px; padding-top: 40px; border-top: 2px solid #e0e0e0;">
		<h2 class="titulo2" style="margin-bottom: 20px;">Previsualización Completa (Cómo se verá en visitante)</h2>
		<div class="help-preview-container" id="help-preview-complete">
			@php
				$activeContents = $contents->where('is_active', true)->sortBy('content_order');
				$descriptionContent = $activeContents->where('content_type', 'description')->first();
				$contactContents = $activeContents->where('content_type', 'contact');
			@endphp
			
			<h2 class="help-preview-section-title" id="preview-section-title">Soporte y Ayuda</h2>
			
			@if($descriptionContent)
			<div class="help-preview-info" id="preview-description-complete">
				@if($descriptionContent->title)
				<h3 class="help-preview-title" id="preview-title-complete-{{ $descriptionContent->id }}">{{ $descriptionContent->title }}</h3>
				@endif
				@if($descriptionContent->description)
				<p class="help-preview-description" id="preview-description-complete-{{ $descriptionContent->id }}">{{ $descriptionContent->description }}</p>
				@endif
			</div>
			@endif
			
			@if($contactContents->count() > 0)
			<div class="help-preview-contactos" id="preview-contacts-complete">
				@foreach($contactContents as $contact)
				<div class="help-preview-contact-item" id="preview-contact-item-{{ $contact->id }}">
					<button class="help-preview-contact-button">
						@if($contact->email)
						<i class="fa-solid fa-envelope"></i>
						@elseif($contact->phone)
						<i class="fa-solid fa-phone"></i>
						@else
						<i class="fa-solid fa-address-card"></i>
						@endif
						<span id="preview-title-complete-{{ $contact->id }}">{{ $contact->title ?? 'Contacto' }}</span>
					</button>
					@if($contact->email)
					<p class="help-preview-contact-info" id="preview-email-complete-{{ $contact->id }}">{{ $contact->email }}</p>
					@endif
					@if($contact->phone)
					<p class="help-preview-contact-info" id="preview-phone-complete-{{ $contact->id }}">{{ $contact->phone }}</p>
					@endif
				</div>
				@endforeach
			</div>
			@else
			<div class="help-preview-contactos">
				<p style="text-align: center; color: #999; padding: 20px;">No hay contactos activos para mostrar.</p>
			</div>
			@endif
		</div>
	</div>
</div>

<style>
.contenedor-editar-ayuda {
	padding: 20px;
	max-width: 1200px;
	margin: 0 auto;
}

.titulo-editar-ayuda {
	margin-bottom: 10px;
}

.agregar-ayuda {
	display: flex;
	gap: 10px;
	margin-bottom: 20px;
	flex-wrap: wrap;
}

.boton-agregar {
	padding: 10px 20px;
	background: #4285F4;
	color: white;
	border: none;
	border-radius: 5px;
	cursor: pointer;
	font-size: 14px;
	transition: background 0.3s;
}

.boton-agregar:hover {
	background: #357ae8;
}

.form-editar-ayuda {
	background: #f5f5f5;
	padding: 20px;
	border-radius: 8px;
	margin-bottom: 20px;
}

.area-agregar-ayuda {
	margin-bottom: 15px;
}

.texto-agregar-ayuda {
	display: block;
	margin-bottom: 5px;
	font-weight: 500;
	color: #333;
}

.input-agregar-ayuda {
	width: 100%;
	padding: 8px;
	border: 1px solid #ddd;
	border-radius: 4px;
	font-size: 14px;
}

.input-agregar-ayuda:focus {
	outline: none;
	border-color: #4285F4;
	box-shadow: 0 0 0 2px rgba(66, 133, 244, 0.2);
}

.input-agregar-descripcion {
	min-height: 100px;
	resize: vertical;
}

.boton-guardar-ayuda {
	padding: 10px 20px;
	background: #34a853;
	color: white;
	border: none;
	border-radius: 5px;
	cursor: pointer;
	font-size: 14px;
	margin-right: 10px;
}

.boton-guardar-ayuda:hover {
	background: #2d8f47;
}

.boton-cancelar-ayuda {
	padding: 10px 20px;
	background: #ea4335;
	color: white;
	border: none;
	border-radius: 5px;
	cursor: pointer;
	font-size: 14px;
}

.boton-cancelar-ayuda:hover {
	background: #d33b2c;
}

.lista-contenido-ayuda {
	margin-top: 30px;
}

.contenido-ayuda-item {
	background: white;
	padding: 20px;
	border-radius: 8px;
	margin-bottom: 20px;
	box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.contenido-ayuda-header {
	display: flex;
	justify-content: space-between;
	align-items: center;
	margin-bottom: 15px;
	padding-bottom: 10px;
	border-bottom: 2px solid #e0e0e0;
}

.titulo-contenido-ayuda {
	margin: 0;
	font-size: 18px;
	color: #333;
}

.contenido-ayuda-actions {
	display: flex;
	gap: 10px;
}

.boton-editar-ayuda {
	padding: 8px 16px;
	background: #4285F4;
	color: white;
	border: none;
	border-radius: 5px;
	cursor: pointer;
	font-size: 14px;
}

.boton-editar-ayuda:hover {
	background: #357ae8;
}

.boton-eliminar-ayuda {
	padding: 8px 16px;
	background: #ea4335;
	color: white;
	border: none;
	border-radius: 5px;
	cursor: pointer;
	font-size: 14px;
}

.boton-eliminar-ayuda:hover {
	background: #d33b2c;
}

.texto-ayuda-view {
	margin: 8px 0;
	color: #666;
}

.contenido-ayuda-edit {
	margin-top: 15px;
	padding-top: 15px;
	border-top: 1px solid #e0e0e0;
}

.help-edit-section,
.help-preview-section {
	background: white;
	padding: 15px;
	border-radius: 8px;
	border: 1px solid #e0e0e0;
}

.help-preview-card {
	background: white;
	border-radius: 8px;
	box-shadow: 0 2px 4px rgba(0,0,0,0.1);
	overflow: hidden;
	padding: 20px;
}

.help-preview-container {
	background: white;
	padding: 40px;
	border-radius: 8px;
	box-shadow: 0 2px 4px rgba(0,0,0,0.1);
	max-width: 1000px;
	margin: 0 auto;
}

.help-preview-section-title {
	text-align: center;
	font-size: 32px;
	font-weight: bold;
	color: #192a38;
	margin-bottom: 40px;
}

.help-preview-info {
	text-align: center;
	margin-bottom: 50px;
}

.help-preview-icon {
	width: 60px;
	height: 60px;
	background: #4285F4;
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	margin: 0 auto 20px;
}

.help-preview-icon i {
	font-size: 30px;
	color: white;
	font-weight: normal;
}

.help-preview-title {
	font-size: 20px;
	font-weight: bold;
	color: #192a38;
	margin: 0 0 15px 0;
}

.help-preview-description {
	font-size: 18px;
	color: #666;
	line-height: 1.6;
	margin: 0;
}

.help-preview-contactos {
	display: flex;
	justify-content: center;
	gap: 40px;
	flex-wrap: wrap;
}

.help-preview-contact-item {
	text-align: center;
	flex: 1;
	min-width: 250px;
	max-width: 350px;
	background: #f5f5f5;
	padding: 20px;
	border-radius: 8px;
}

.help-preview-contact-button {
	width: 100%;
	padding: 16px 24px;
	background: #4285F4;
	color: white;
	border: none;
	border-radius: 8px;
	font-size: 16px;
	font-weight: 600;
	cursor: pointer;
	display: flex;
	align-items: center;
	justify-content: center;
	gap: 10px;
	margin-bottom: 15px;
	transition: all 0.3s ease;
}

.help-preview-contact-button:hover {
	background: #357ae8;
	transform: translateY(-2px);
	box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
}

.help-preview-contact-button i {
	font-size: 20px;
}

.help-preview-contact-info {
	font-size: 16px;
	color: #666;
	margin: 0;
	font-weight: 500;
}

@media (max-width: 1200px) {
	.help-edit-section,
	.help-preview-section {
		grid-column: 1 / -1;
	}
}
</style>

<script>
// Función para mostrar el formulario según el tipo de contenido
window.showFormHelpContent = function(type) {
	const form = document.getElementById('form-nuevo-ayuda');
	const select = document.getElementById('content-type-new');
	
	if (form && select) {
		select.value = type;
		form.style.display = 'block';
		
		// Mostrar/ocultar campos según el tipo
		const titleField = form.querySelector('.area-agregar-titulo');
		const descField = form.querySelector('.area-agregar-descripcion');
		const emailField = form.querySelector('.area-agregar-email');
		const phoneField = form.querySelector('.area-agregar-telefono');
		
		if (type === 'description') {
			if (titleField) titleField.style.display = 'block';
			if (descField) descField.style.display = 'block';
			if (emailField) emailField.style.display = 'none';
			if (phoneField) phoneField.style.display = 'none';
		} else if (type === 'contact') {
			if (titleField) titleField.style.display = 'block';
			if (descField) descField.style.display = 'none';
			if (emailField) emailField.style.display = 'block';
			if (phoneField) phoneField.style.display = 'block';
		}
		
		form.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
	}
};

window.hideFormHelpContent = function() {
	const form = document.getElementById('form-nuevo-ayuda');
	if (form) {
		form.style.display = 'none';
		form.reset();
	}
};

window.toggleEditHelpContent = function(id) {
	const view = document.getElementById('view-' + id);
	const edit = document.getElementById('edit-' + id);
	
	if (view && edit) {
		if (edit.style.display === 'none') {
			view.style.display = 'none';
			edit.style.display = 'block';
		} else {
			view.style.display = 'block';
			edit.style.display = 'none';
		}
	}
};

window.deleteHelpContent = function(id) {
	if (!confirm('¿Estás seguro de que deseas eliminar este contenido?')) {
		return;
	}
	
	fetch('/admin/ayuda/' + id, {
		method: 'DELETE',
		headers: {
			'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
			'X-Requested-With': 'XMLHttpRequest',
			'Accept': 'application/json',
		},
	})
	.then(response => response.json())
	.then(data => {
		if (data.success) {
			alert(data.message);
			// Recargar la vista usando AJAX
			if (window.loadContentFromServer) {
				window.loadContentFromServer('/admin/ayuda?ajax=1');
			} else {
				location.reload();
			}
		} else {
			alert('Error al eliminar el contenido');
		}
	})
	.catch(error => {
		console.error('Error:', error);
		alert('Error al eliminar el contenido');
	});
};

// Manejar envío de formularios
document.addEventListener('DOMContentLoaded', function() {
	// Formulario de creación
	const formCreate = document.getElementById('form-create-ayuda');
	if (formCreate) {
		formCreate.addEventListener('submit', function(e) {
			e.preventDefault();
			const formData = new FormData(this);
			const submitButton = this.querySelector('button[type="submit"]');
			const originalText = submitButton ? submitButton.textContent : '';
			
			if (submitButton) {
				submitButton.disabled = true;
				submitButton.textContent = 'Guardando...';
			}
			
			fetch(this.action, {
				method: 'POST',
				headers: {
					'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
					'X-Requested-With': 'XMLHttpRequest',
					'Accept': 'application/json',
				},
				body: formData
			})
			.then(response => response.json())
			.then(data => {
				if (data.success) {
					alert(data.message);
					// Recargar la vista usando AJAX
					if (window.loadContentFromServer) {
						window.loadContentFromServer('/admin/ayuda?ajax=1');
					} else {
						location.reload();
					}
				} else {
					alert('Error al guardar el contenido');
					if (submitButton) {
						submitButton.disabled = false;
						submitButton.textContent = originalText;
					}
				}
			})
			.catch(error => {
				console.error('Error:', error);
				alert('Error al guardar el contenido');
				if (submitButton) {
					submitButton.disabled = false;
					submitButton.textContent = originalText;
				}
			});
		});
	}
	
	// Formularios de edición
	document.querySelectorAll('[id^="form-edit-ayuda-"]').forEach(form => {
		form.addEventListener('submit', function(e) {
			e.preventDefault();
			const formData = new FormData(this);
			const submitButton = this.querySelector('button[type="submit"]');
			const originalText = submitButton ? submitButton.textContent : '';
			
			if (submitButton) {
				submitButton.disabled = true;
				submitButton.textContent = 'Guardando...';
			}
			
			// Agregar _method PUT
			formData.append('_method', 'PUT');
			
			fetch(this.action, {
				method: 'POST',
				headers: {
					'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
					'X-Requested-With': 'XMLHttpRequest',
					'Accept': 'application/json',
				},
				body: formData
			})
			.then(response => response.json())
			.then(data => {
				if (data.success) {
					alert(data.message);
					// Recargar la vista usando AJAX
					if (window.loadContentFromServer) {
						window.loadContentFromServer('/admin/ayuda?ajax=1');
					} else {
						location.reload();
					}
				} else {
					alert('Error al guardar los cambios');
					if (submitButton) {
						submitButton.disabled = false;
						submitButton.textContent = originalText;
					}
				}
			})
			.catch(error => {
				console.error('Error:', error);
				alert('Error al guardar los cambios');
				if (submitButton) {
					submitButton.disabled = false;
					submitButton.textContent = originalText;
				}
			});
		});
	});
});

// Función para actualizar la previsualización individual de un contenido
window.updateHelpPreview = function(contentId) {
	const contentType = document.querySelector(`#form-edit-ayuda-${contentId} select[name="content_type"]`).value;
	const titleInput = document.getElementById(`title-help-${contentId}`);
	const descriptionInput = document.getElementById(`description-help-${contentId}`);
	const emailInput = document.getElementById(`email-help-${contentId}`);
	const phoneInput = document.getElementById(`phone-help-${contentId}`);
	
	const previewTitle = document.getElementById(`preview-title-help-${contentId}`);
	const previewDescription = document.getElementById(`preview-description-help-${contentId}`);
	const previewEmail = document.getElementById(`preview-email-help-${contentId}`);
	const previewPhone = document.getElementById(`preview-phone-help-${contentId}`);
	
	if (previewTitle) {
		previewTitle.textContent = titleInput ? (titleInput.value || 'Contacto') : 'Contacto';
	}
	
	if (previewDescription) {
		previewDescription.textContent = descriptionInput ? (descriptionInput.value || '') : '';
	}
	
	if (previewEmail) {
		previewEmail.textContent = emailInput ? (emailInput.value || '') : '';
		if (emailInput && !emailInput.value) {
			previewEmail.style.display = 'none';
		} else {
			previewEmail.style.display = 'block';
		}
	}
	
	if (previewPhone) {
		previewPhone.textContent = phoneInput ? (phoneInput.value || '') : '';
		if (phoneInput && !phoneInput.value) {
			previewPhone.style.display = 'none';
		} else {
			previewPhone.style.display = 'block';
		}
	}
	
	// Actualizar también la previsualización completa
	window.updateHelpPreviewComplete();
};

// Función para actualizar la previsualización completa
window.updateHelpPreviewComplete = function() {
	// Esta función se llamará después de guardar cambios para recargar la vista completa
	// Por ahora, solo actualizamos los elementos individuales
	// La previsualización completa se actualizará al recargar la página
};

// Función para actualizar la previsualización de nuevo contenido
window.updateHelpPreviewNew = function() {
	const contentType = document.getElementById('content-type-new').value;
	const titleInput = document.getElementById('titulo-new');
	const descriptionInput = document.getElementById('descripcion-new');
	const emailInput = document.getElementById('email-new');
	const phoneInput = document.getElementById('telefono-new');
	
	const previewDescription = document.getElementById('preview-description-new');
	const previewContact = document.getElementById('preview-contact-new');
	const previewTitle = document.getElementById('preview-title-new');
	const previewTitleContact = document.getElementById('preview-title-contact-new');
	const previewDescriptionText = document.getElementById('preview-description-new-text');
	const previewEmail = document.getElementById('preview-email-new');
	const previewPhone = document.getElementById('preview-phone-new');
	
	if (contentType === 'description') {
		if (previewDescription) previewDescription.style.display = 'block';
		if (previewContact) previewContact.style.display = 'none';
		
		if (previewTitle && titleInput) {
			previewTitle.textContent = titleInput.value || 'Título de la descripción';
		}
		if (previewDescriptionText && descriptionInput) {
			previewDescriptionText.textContent = descriptionInput.value || 'Descripción del contenido...';
		}
	} else if (contentType === 'contact') {
		if (previewDescription) previewDescription.style.display = 'none';
		if (previewContact) previewContact.style.display = 'block';
		
		if (previewTitleContact && titleInput) {
			previewTitleContact.textContent = titleInput.value || 'Contacto';
		}
		
		// Actualizar icono según email o teléfono
		const button = previewContact ? previewContact.querySelector('.help-preview-contact-button') : null;
		if (button) {
			const icon = button.querySelector('i');
			if (icon) {
				if (emailInput && emailInput.value) {
					icon.className = 'fa-solid fa-envelope';
				} else if (phoneInput && phoneInput.value) {
					icon.className = 'fa-solid fa-phone';
				} else {
					icon.className = 'fa-solid fa-address-card';
				}
			}
		}
		
		if (previewEmail && emailInput) {
			previewEmail.textContent = emailInput.value || '';
			previewEmail.style.display = emailInput.value ? 'block' : 'none';
		}
		if (previewPhone && phoneInput) {
			previewPhone.textContent = phoneInput.value || '';
			previewPhone.style.display = phoneInput.value ? 'block' : 'none';
		}
	}
};
</script>

