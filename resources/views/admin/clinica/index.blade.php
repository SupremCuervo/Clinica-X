<div class="contenedor-clinica-config">
	<h1 class="titulo-clinica-config">Configuración de la Clínica</h1>
	
	@if(session('success'))
		<div class="alert alert-success" style="padding: 15px; margin-bottom: 20px; background: #d4edda; color: #155724; border-radius: 5px;">
			{{ session('success') }}
		</div>
	@endif
	
	@if(session('error'))
		<div class="alert alert-danger" style="padding: 15px; margin-bottom: 20px; background: #f8d7da; color: #721c24; border-radius: 5px;">
			{{ session('error') }}
		</div>
	@endif
	
	<form action="{{ route('admin.clinica.update') }}" method="POST" enctype="multipart/form-data" id="form-clinica-config">
		@csrf
		
		<div class="clinica-config-section">
			<h2 class="clinica-config-section-title">Información General</h2>
			
			<div class="clinica-config-field">
				<label for="clinic_name">Nombre de la Clínica:</label>
				<input type="text" id="clinic_name" name="clinic_name" value="{{ App\Models\ClinicSetting::get('clinic_name', 'Clinica X') }}" class="clinica-input">
			</div>
			
			<div class="clinica-config-field">
				<label for="clinic_description">Descripción:</label>
				<textarea id="clinic_description" name="clinic_description" rows="4" class="clinica-textarea">{{ App\Models\ClinicSetting::get('clinic_description', '') }}</textarea>
			</div>
			
			<div class="clinica-config-field">
				<label>Logo Actual:</label>
				<div class="logo-preview-container">
					@php
						$logoPath = App\Models\ClinicSetting::get('clinic_logo');
						$logoUrl = $logoPath ? asset('storage/' . $logoPath) : null;
					@endphp
					@if($logoUrl)
						<img src="{{ $logoUrl }}" alt="Logo Clínica" class="logo-preview" id="clinic-logo-preview">
					@else
						<div class="logo-placeholder" id="clinic-logo-preview">
							<i class="fa-solid fa-house-medical-flag" style="font-size: 50px; color: #3E5C76;"></i>
						</div>
					@endif
				</div>
				<input type="file" id="clinic_logo" name="clinic_logo" accept="image/*" class="clinica-file-input" onchange="previewLogo(this, 'clinic-logo-preview')">
				<label for="clinic_logo" class="clinica-file-label">
					<i class="fa-solid fa-upload"></i> Subir Logo
				</label>
			</div>
		</div>
		
		<div class="clinica-config-section">
			<h2 class="clinica-config-section-title">Colores de la Interfaz</h2>
			
			<div class="clinica-config-field">
				<label for="color_status_bar">Color del Status Bar:</label>
				<div class="color-input-container">
					<input type="color" id="color_status_bar" name="color_status_bar" value="{{ App\Models\ClinicSetting::getColor('color_status_bar', '#3E5C76') }}" class="clinica-color-input" onchange="updateColorPreview(this, 'status-bar-preview')">
					<input type="text" value="{{ App\Models\ClinicSetting::getColor('color_status_bar', '#3E5C76') }}" class="clinica-color-text" id="color_status_bar_text" onchange="updateColorFromText(this, 'color_status_bar')">
					<div class="color-preview" id="status-bar-preview" style="background: {{ App\Models\ClinicSetting::getColor('color_status_bar', '#3E5C76') }};"></div>
				</div>
			</div>
			
			<div class="clinica-config-field">
				<label for="color_principal_actions">Color del Menú Principal:</label>
				<div class="color-input-container">
					<input type="color" id="color_principal_actions" name="color_principal_actions" value="{{ App\Models\ClinicSetting::getColor('color_principal_actions', '#89b4f8') }}" class="clinica-color-input" onchange="updateColorPreview(this, 'principal-actions-preview')">
					<input type="text" value="{{ App\Models\ClinicSetting::getColor('color_principal_actions', '#89b4f8') }}" class="clinica-color-text" id="color_principal_actions_text" onchange="updateColorFromText(this, 'color_principal_actions')">
					<div class="color-preview" id="principal-actions-preview" style="background: {{ App\Models\ClinicSetting::getColor('color_principal_actions', '#89b4f8') }};"></div>
				</div>
			</div>
			
			<div class="clinica-config-field">
				<label for="color_sub_menu">Color del Sub-Menú:</label>
				<div class="color-input-container">
					<input type="color" id="color_sub_menu" name="color_sub_menu" value="{{ App\Models\ClinicSetting::getColor('color_sub_menu', '#A8C5D4') }}" class="clinica-color-input" onchange="updateColorPreview(this, 'sub-menu-preview')">
					<input type="text" value="{{ App\Models\ClinicSetting::getColor('color_sub_menu', '#A8C5D4') }}" class="clinica-color-text" id="color_sub_menu_text" onchange="updateColorFromText(this, 'color_sub_menu')">
					<div class="color-preview" id="sub-menu-preview" style="background: {{ App\Models\ClinicSetting::getColor('color_sub_menu', '#A8C5D4') }};"></div>
				</div>
			</div>
		</div>
		
		<div class="clinica-config-actions">
			<button type="submit" class="boton-guardar-clinica">
				<i class="fa-solid fa-save"></i> Guardar Cambios
			</button>
		</div>
	</form>
</div>

<style>
.contenedor-clinica-config {
	padding: 30px;
	max-width: 900px;
	margin: 0 auto;
}

.titulo-clinica-config {
	font-size: 28px;
	font-weight: bold;
	color: #3E5C76;
	margin-bottom: 30px;
	text-align: center;
}

.clinica-config-section {
	background: white;
	padding: 25px;
	border-radius: 8px;
	box-shadow: 0 2px 4px rgba(0,0,0,0.1);
	margin-bottom: 25px;
}

.clinica-config-section-title {
	font-size: 20px;
	font-weight: bold;
	color: #3E5C76;
	margin-bottom: 20px;
	border-bottom: 2px solid #4285F4;
	padding-bottom: 10px;
}

.clinica-config-field {
	margin-bottom: 20px;
}

.clinica-config-field label {
	display: block;
	font-weight: bold;
	color: #3E5C76;
	margin-bottom: 8px;
	font-size: 14px;
}

.clinica-input,
.clinica-textarea {
	width: 100%;
	padding: 10px;
	border: 1px solid #ddd;
	border-radius: 5px;
	font-size: 14px;
	font-family: inherit;
}

.clinica-textarea {
	resize: vertical;
	min-height: 100px;
}

.logo-preview-container {
	margin: 15px 0;
	display: flex;
	justify-content: center;
}

.logo-preview {
	max-width: 150px;
	max-height: 150px;
	border: 2px solid #4285F4;
	border-radius: 8px;
	padding: 10px;
	background: white;
}

.logo-placeholder {
	width: 150px;
	height: 150px;
	border: 2px dashed #4285F4;
	border-radius: 8px;
	display: flex;
	align-items: center;
	justify-content: center;
	background: #f8f9fa;
}

.clinica-file-input {
	display: none;
}

.clinica-file-label {
	display: inline-block;
	padding: 10px 20px;
	background: #4285F4;
	color: white;
	border-radius: 5px;
	cursor: pointer;
	transition: background 0.2s;
}

.clinica-file-label:hover {
	background: #357ae8;
}

.color-input-container {
	display: flex;
	align-items: center;
	gap: 15px;
}

.clinica-color-input {
	width: 60px;
	height: 40px;
	border: 1px solid #ddd;
	border-radius: 5px;
	cursor: pointer;
}

.clinica-color-text {
	width: 100px;
	padding: 8px;
	border: 1px solid #ddd;
	border-radius: 5px;
	font-size: 14px;
	font-family: monospace;
}

.color-preview {
	width: 40px;
	height: 40px;
	border: 1px solid #ddd;
	border-radius: 5px;
}

.clinica-config-actions {
	display: flex;
	justify-content: center;
	margin-top: 30px;
}

.boton-guardar-clinica {
	padding: 12px 30px;
	font-size: 16px;
	font-weight: bold;
	background: #4285F4;
	color: white;
	border: none;
	border-radius: 5px;
	cursor: pointer;
	display: inline-flex;
	align-items: center;
	gap: 8px;
	transition: background 0.2s, transform 0.2s;
}

.boton-guardar-clinica:hover {
	background: #357ae8;
	transform: scale(1.05);
}
</style>

<script>
function previewLogo(input, previewId) {
	const file = input.files[0];
	if (file) {
		const reader = new FileReader();
		reader.onload = function(e) {
			const preview = document.getElementById(previewId);
			if (preview.tagName === 'IMG') {
				preview.src = e.target.result;
			} else {
				preview.innerHTML = `<img src="${e.target.result}" alt="Logo Preview" class="logo-preview">`;
			}
		};
		reader.readAsDataURL(file);
	}
}

function updateColorPreview(colorInput, previewId) {
	const color = colorInput.value;
	document.getElementById(previewId).style.background = color;
	const textInput = document.getElementById(colorInput.id + '_text');
	if (textInput) {
		textInput.value = color;
	}
}

function updateColorFromText(textInput, colorInputId) {
	const color = textInput.value;
	if (/^#?[A-Fa-f0-9]{6}$/.test(color.replace('#', ''))) {
		const finalColor = color.startsWith('#') ? color : '#' + color;
		document.getElementById(colorInputId).value = finalColor;
		document.getElementById(colorInputId.replace('_text', '')).value = finalColor;
		const previewId = colorInputId.replace('color_', '').replace('_text', '') + '-preview';
		document.getElementById(previewId).style.background = finalColor;
	}
}

// El formulario se envía normalmente, el logo se maneja en el servidor
</script>

