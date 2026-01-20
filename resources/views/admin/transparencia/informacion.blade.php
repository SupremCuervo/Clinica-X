@php
	use Illuminate\Support\Facades\Storage;
@endphp

<div class="contenedor-editar-informacion">
	<h1 class="titulo2 titulo-editar-informacion">Editar Información al público</h1>
	<p class="texto3">Este apartado te permite editar lo que el usuario con rol visitante vea en la sección acerca del Hospital.</p>
	
	<div class="agregar-informacion">
		<button type="button" class="boton-agregar boton-agregar-titulo" onclick="window.showFormContent('title')">Agregar Titulo</button>
		<button type="button" class="boton-agregar boton-agregar-subtitulo1" onclick="window.showFormContent('subtitle1')">Agregar Subtitulo de tipo 1</button>
		<button type="button" class="boton-agregar boton-agregar-subtitulo2" onclick="window.showFormContent('subtitle2')">Agregar Subtitulo de tipo 2</button>
		<button type="button" class="boton-agregar boton-agregar-parrafo" onclick="window.showFormContent('paragraph')">Agregar Párrafo</button>
		<button type="button" class="boton-agregar boton-agregar-imagen" onclick="window.showFormContent('image')">Agregar Imagen</button>
	</div>

	<!-- Formulario para agregar nuevo contenido (inicialmente oculto) -->
	<div id="form-nuevo-contenido" style="display: none;" class="form-editar-informacion">
		<div class="area-agregar-informacion">
			<label for="content-type-new" class="texto-agregar-informacion">Tipo de contenido:</label>
			<select id="content-type-new" name="content_type" class="input-agregar-informacion">
				<option value="title">Título</option>
				<option value="subtitle1">Subtítulo tipo 1</option>
				<option value="subtitle2">Subtítulo tipo 2</option>
				<option value="paragraph">Párrafo</option>
				<option value="image">Imagen</option>
			</select>
		</div>
		<div class="area-agregar-informacion area-agregar-titulo">
			<label for="titulo-new" class="texto-agregar-informacion">Titulo:</label>
			<input type="text" name="title" id="titulo-new" class="input-agregar-informacion input-agregar-titulo">
		</div>
		<div class="area-agregar-informacion area-agregar-subtitulo1">
			<label for="subtitulo1-new" class="texto-agregar-informacion">Subtitulo tipo 1:</label>
			<input type="text" name="subtitle1" id="subtitulo1-new" class="input-agregar-informacion input-agregar-subtitulo1">
		</div>
		<div class="area-agregar-informacion area-agregar-subtitulo2">
			<label for="subtitulo2-new" class="texto-agregar-informacion">Subtitulo tipo 2:</label>
			<input type="text" name="subtitle2" id="subtitulo2-new" class="input-agregar-informacion input-agregar-subtitulo2">
		</div>
		<div class="area-agregar-informacion area-agregar-parrafo">
			<label for="parrafo-new" class="texto-agregar-informacion">Párrafo:</label>
			<textarea name="paragraph" id="parrafo-new" class="input-agregar-informacion input-agregar-parrafo"></textarea>
		</div>
		<div class="area-agregar-informacion area-agregar-imagen">
			<label for="imagen-path-new" class="texto-agregar-informacion">Imagen:</label>
			<input type="file" name="image" id="imagen-path-new" class="input-agregar-informacion input-agregar-imagen" accept="image/jpeg,image/jpg,image/png">
			<small style="display: block; margin-top: 5px; color: #666;">Formatos permitidos: JPG, JPEG, PNG. Tamaño máximo: 2MB</small>
		</div>
		<div class="area-agregar-informacion">
			<label for="content-order-new" class="texto-agregar-informacion">Orden:</label>
			<input type="number" name="content_order" id="content-order-new" class="input-agregar-informacion" min="1" value="{{ ($contents->max('content_order') ?? 0) + 1 }}">
		</div>
		<button type="button" class="boton-guardar-cambios" onclick="window.createTransparencyContent()">Guardar Nuevo Contenido</button>
		<button type="button" class="boton-agregar" style="background: #dc3545; margin-top: 10px;" onclick="document.getElementById('form-nuevo-contenido').style.display='none'">Cancelar</button>
	</div>

	<!-- Lista de contenidos existentes -->
	<div id="lista-contenidos" style="margin-top: 20px;">
		@if($contents->count() > 0)
			@foreach($contents as $content)
			<div class="espacio-agregar-terapia" data-content-id="{{ $content->id }}" style="margin-bottom: 20px; border: 1px solid #ddd; border-radius: 8px; padding: 20px; background: #f9f9f9;">
				<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
					<h3 class="titulo-agregar-terapia">{{ ucfirst($content->content_type) }} (Orden: {{ $content->content_order }})</h3>
					<div>
						<button type="button" class="boton-agregar" style="background: #28a745; margin-right: 5px;" onclick="window.toggleContentStatus({{ $content->id }}, {{ $content->is_active ? 'false' : 'true' }})">
							{{ $content->is_active ? 'Desactivar' : 'Activar' }}
						</button>
						<button type="button" class="boton-agregar" style="background: #dc3545;" onclick="window.deleteTransparencyContent({{ $content->id }})">Eliminar</button>
					</div>
				</div>
				
				<div class="area-agregar-informacion">
					<label class="texto-agregar-informacion">Tipo:</label>
					<input type="text" value="{{ $content->content_type }}" class="input-agregar-informacion" disabled>
				</div>
				
				@if($content->content_type === 'title' || $content->content_type === 'image')
				<div class="area-agregar-informacion">
					<label class="texto-agregar-informacion">Título:</label>
					<input type="text" id="title-{{ $content->id }}" value="{{ $content->title ?? '' }}" class="input-agregar-informacion" oninput="window.updateTransparencyPreview({{ $content->id }}, 'title', this.value)">
				</div>
				@endif
				
				@if($content->content_type === 'subtitle1')
				<div class="area-agregar-informacion">
					<label class="texto-agregar-informacion">Subtítulo tipo 1:</label>
					<input type="text" id="subtitle1-{{ $content->id }}" value="{{ $content->subtitle1 ?? '' }}" class="input-agregar-informacion" oninput="window.updateTransparencyPreview({{ $content->id }}, 'subtitle1', this.value)">
				</div>
				@endif
				
				@if($content->content_type === 'subtitle2')
				<div class="area-agregar-informacion">
					<label class="texto-agregar-informacion">Subtítulo tipo 2:</label>
					<input type="text" id="subtitle2-{{ $content->id }}" value="{{ $content->subtitle2 ?? '' }}" class="input-agregar-informacion" oninput="window.updateTransparencyPreview({{ $content->id }}, 'subtitle2', this.value)">
				</div>
				@endif
				
				@if($content->content_type === 'paragraph')
				<div class="area-agregar-informacion">
					<label class="texto-agregar-informacion">Párrafo:</label>
					<textarea id="paragraph-{{ $content->id }}" class="input-agregar-informacion input-agregar-parrafo" oninput="window.updateTransparencyPreview({{ $content->id }}, 'paragraph', this.value)">{{ $content->paragraph ?? '' }}</textarea>
				</div>
				@endif
				
				@if($content->content_type === 'image')
				<div class="area-agregar-informacion">
					<label class="texto-agregar-informacion">Imagen:</label>
					@if($content->image_path)
						<div style="margin-bottom: 10px;">
							<img src="{{ Storage::url($content->image_path) }}" alt="{{ $content->title ?? 'Imagen' }}" id="current-image-{{ $content->id }}" style="max-width: 200px; max-height: 150px; border-radius: 5px; border: 1px solid #ddd;">
						</div>
					@endif
					<input type="file" id="image_path-{{ $content->id }}" class="input-agregar-informacion" accept="image/jpeg,image/jpg,image/png" onchange="window.handleTransparencyImagePreview({{ $content->id }}, this)">
					<small style="display: block; margin-top: 5px; color: #666;">Formatos permitidos: JPG, JPEG, PNG. Tamaño máximo: 2MB</small>
				</div>
				@endif
				
				<div class="area-agregar-informacion">
					<label class="texto-agregar-informacion">Orden:</label>
					<input type="number" id="content_order-{{ $content->id }}" value="{{ $content->content_order }}" class="input-agregar-informacion" min="1">
				</div>
				
				<button type="button" class="boton-guardar-cambios" onclick="window.updateTransparencyContent({{ $content->id }})">Guardar Cambios</button>
			</div>
			@endforeach
		@else
			<p class="texto3" style="text-align: center; padding: 20px;">No hay contenido disponible. Agrega nuevo contenido usando los botones arriba.</p>
		@endif
	</div>
	
	<!-- Sección de Previsualización Completa -->
	<div id="preview-section" style="margin-top: 40px; padding-top: 40px; border-top: 2px solid #e0e0e0;">
		<h2 class="titulo2" style="margin-bottom: 20px;">Previsualización Completa (Cómo se verá en visitante)</h2>
		<div class="transparencia-preview-container" id="transparencia-preview">
			@php
				$activeContents = $contents->where('is_active', true)->sortBy('content_order');
			@endphp
			@if($activeContents->count() > 0)
				@foreach($activeContents as $content)
					@if($content->content_type === 'title')
						<h1 class="transparencia-titulo-principal" id="preview-title-{{ $content->id }}">{{ $content->title ?? 'Sobre Clinica X' }}</h1>
					@elseif($content->content_type === 'subtitle1')
						<h2 class="transparencia-subtitulo" id="preview-subtitle1-{{ $content->id }}">{{ $content->subtitle1 ?? '' }}</h2>
					@elseif($content->content_type === 'subtitle2')
						<h2 class="transparencia-subtitulo" id="preview-subtitle2-{{ $content->id }}">{{ $content->subtitle2 ?? '' }}</h2>
					@elseif($content->content_type === 'paragraph')
						<div class="transparencia-contenido">
							<p id="preview-paragraph-{{ $content->id }}">{{ $content->paragraph ?? '' }}</p>
						</div>
					@elseif($content->content_type === 'image' && $content->image_path)
						<div class="transparencia-imagen">
							<img src="{{ Storage::url($content->image_path) }}" alt="{{ $content->title ?? 'Imagen' }}" class="transparencia-img" id="preview-image-{{ $content->id }}">
						</div>
					@endif
				@endforeach
			@else
				<div class="empty-state">
					<p>No hay contenido activo disponible para previsualizar.</p>
				</div>
			@endif
		</div>
	</div>
</div>

<script>
// Función para mostrar el formulario según el tipo de contenido
window.showFormContent = function(contentType) {
	const form = document.getElementById('form-nuevo-contenido');
	const select = document.getElementById('content-type-new');
	
	// Establecer el tipo de contenido seleccionado
	select.value = contentType;
	
	// Mostrar campos según el tipo
	document.querySelectorAll('#form-nuevo-contenido .area-agregar-informacion').forEach(div => {
		div.style.display = 'none';
	});
	
	// Mostrar campos comunes
	document.querySelector('#form-nuevo-contenido .area-agregar-informacion:first-child').style.display = 'flex';
	document.querySelectorAll('#form-nuevo-contenido .area-agregar-informacion')[document.querySelectorAll('#form-nuevo-contenido .area-agregar-informacion').length - 1].style.display = 'flex';
	
	// Mostrar campos específicos según el tipo
	switch(contentType) {
		case 'title':
			document.getElementById('titulo-new').parentElement.style.display = 'flex';
			break;
		case 'subtitle1':
			document.getElementById('subtitulo1-new').parentElement.style.display = 'flex';
			break;
		case 'subtitle2':
			document.getElementById('subtitulo2-new').parentElement.style.display = 'flex';
			break;
		case 'paragraph':
			document.getElementById('parrafo-new').parentElement.style.display = 'flex';
			break;
		case 'image':
			document.getElementById('titulo-new').parentElement.style.display = 'flex';
			document.getElementById('imagen-path-new').parentElement.style.display = 'flex';
			break;
	}
	
	// Limpiar valores
	document.getElementById('titulo-new').value = '';
	document.getElementById('subtitulo1-new').value = '';
	document.getElementById('subtitulo2-new').value = '';
	document.getElementById('parrafo-new').value = '';
	document.getElementById('imagen-path-new').value = '';
	
	form.style.display = 'block';
	form.scrollIntoView({ behavior: 'smooth' });
};

// Función para crear nuevo contenido
window.createTransparencyContent = function() {
	const contentType = document.getElementById('content-type-new').value;
	const contentOrder = parseInt(document.getElementById('content-order-new').value);
	
	const formData = new FormData();
	formData.append('content_type', contentType);
	formData.append('content_order', contentOrder);
	
	// Agregar campos según el tipo
	if (contentType === 'title' || contentType === 'image') {
		formData.append('title', document.getElementById('titulo-new').value.trim());
	}
	if (contentType === 'subtitle1') {
		formData.append('subtitle1', document.getElementById('subtitulo1-new').value.trim());
	}
	if (contentType === 'subtitle2') {
		formData.append('subtitle2', document.getElementById('subtitulo2-new').value.trim());
	}
	if (contentType === 'paragraph') {
		formData.append('paragraph', document.getElementById('parrafo-new').value.trim());
	}
	if (contentType === 'image') {
		const imageFile = document.getElementById('imagen-path-new').files[0];
		if (imageFile) {
			formData.append('image', imageFile);
		}
	}
	
	const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
	
	fetch('/admin/transparencia', {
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
			window.loadContentFromServer('/admin/transparencia?ajax=1&tab=informacion');
		} else {
			alert('Error: ' + (data.message || data.error || 'Error desconocido'));
		}
	})
	.catch(error => {
		console.error('Error:', error);
		alert('Error al crear el contenido');
	});
};

// Función para actualizar contenido existente
window.updateTransparencyContent = function(contentId) {
	const contentType = document.querySelector(`[data-content-id="${contentId}"] input[disabled]`).value;
	
	const formData = new FormData();
	formData.append('_method', 'PUT');
	
	// Agregar campos según el tipo
	if (contentType === 'title' || contentType === 'image') {
		const titleInput = document.getElementById(`title-${contentId}`);
		if (titleInput) formData.append('title', titleInput.value.trim());
	}
	if (contentType === 'subtitle1') {
		const subtitle1Input = document.getElementById(`subtitle1-${contentId}`);
		if (subtitle1Input) formData.append('subtitle1', subtitle1Input.value.trim());
	}
	if (contentType === 'subtitle2') {
		const subtitle2Input = document.getElementById(`subtitle2-${contentId}`);
		if (subtitle2Input) formData.append('subtitle2', subtitle2Input.value.trim());
	}
	if (contentType === 'paragraph') {
		const paragraphInput = document.getElementById(`paragraph-${contentId}`);
		if (paragraphInput) formData.append('paragraph', paragraphInput.value.trim());
	}
	if (contentType === 'image') {
		const imageFileInput = document.getElementById(`image_path-${contentId}`);
		if (imageFileInput && imageFileInput.files[0]) {
			formData.append('image', imageFileInput.files[0]);
		}
	}
	
	const orderInput = document.getElementById(`content_order-${contentId}`);
	if (orderInput) formData.append('content_order', parseInt(orderInput.value));
	
	const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
	
	fetch(`/admin/transparencia/${contentId}`, {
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
			window.loadContentFromServer('/admin/transparencia?ajax=1&tab=informacion');
		} else {
			alert('Error: ' + (data.message || data.error || 'Error desconocido'));
		}
	})
	.catch(error => {
		console.error('Error:', error);
		alert('Error al actualizar el contenido');
	});
};

// Función para eliminar contenido
window.deleteTransparencyContent = function(contentId) {
	if (!confirm('¿Estás seguro de que deseas eliminar este contenido?')) {
		return;
	}
	
	const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
	
	fetch(`/admin/transparencia/${contentId}`, {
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
			window.loadContentFromServer('/admin/transparencia?ajax=1&tab=informacion');
		} else {
			alert('Error: ' + (data.message || data.error || 'Error desconocido'));
		}
	})
	.catch(error => {
		console.error('Error:', error);
		alert('Error al eliminar el contenido');
	});
};

// Función para activar/desactivar contenido
window.toggleContentStatus = function(contentId, isActive) {
	const action = isActive ? 'activar' : 'desactivar';
	if (!confirm(`¿Estás seguro de que deseas ${action} este contenido?`)) {
		return;
	}
	
	const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
	
	fetch(`/admin/transparencia/${contentId}`, {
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
			window.loadContentFromServer('/admin/transparencia?ajax=1&tab=informacion');
		} else {
			alert('Error: ' + (data.message || data.error || 'Error desconocido'));
		}
	})
	.catch(error => {
		console.error('Error:', error);
		alert('Error al cambiar el estado del contenido');
	});
};

// Función para actualizar la previsualización en tiempo real
window.updateTransparencyPreview = function(contentId, contentType, value) {
	const previewElement = document.getElementById(`preview-${contentType}-${contentId}`);
	if (previewElement) {
		if (contentType === 'title' || contentType === 'subtitle1' || contentType === 'subtitle2') {
			previewElement.textContent = value || '';
		} else if (contentType === 'paragraph') {
			previewElement.textContent = value || '';
		}
	}
};

// Función para manejar la previsualización de imagen
window.handleTransparencyImagePreview = function(contentId, input) {
	if (input.files && input.files[0]) {
		const reader = new FileReader();
		reader.onload = function(e) {
			const previewImage = document.getElementById(`preview-image-${contentId}`);
			if (previewImage) {
				previewImage.src = e.target.result;
			}
		};
		reader.readAsDataURL(input.files[0]);
	}
};
</script>

<style>
.transparencia-preview-container {
	background: white;
	padding: 40px;
	border-radius: 8px;
	box-shadow: 0 2px 4px rgba(0,0,0,0.1);
	max-width: 900px;
	margin: 0 auto;
}

.transparencia-preview-container {
	text-align: center;
}

.transparencia-preview-container .transparencia-titulo-principal {
	font-size: 36px;
	font-weight: bold;
	color: #192a38;
	text-align: center;
	margin-bottom: 30px;
}

.transparencia-preview-container .transparencia-subtitulo {
	font-size: 24px;
	font-weight: 600;
	color: #3E5C76;
	margin-bottom: 15px;
	margin-top: 25px;
	text-align: center;
}

.transparencia-preview-container .transparencia-contenido {
	margin-top: 30px;
}

.transparencia-preview-container .transparencia-contenido p {
	font-size: 16px;
	line-height: 1.8;
	color: #333;
	text-align: center;
	margin: 0;
}

.transparencia-preview-container .transparencia-imagen {
	margin-top: 30px;
	margin-bottom: 30px;
	text-align: center;
}

.transparencia-preview-container .transparencia-img {
	max-width: 100%;
	height: auto;
	border-radius: 8px;
	box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
</style>

