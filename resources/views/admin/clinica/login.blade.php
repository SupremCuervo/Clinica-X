<div class="contenedor-clinica-login">
	<h1 class="titulo-clinica-login">Configuración de Login y Registro</h1>
	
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
	
	<form action="{{ route('admin.clinica.login.update') }}" method="POST" enctype="multipart/form-data" id="form-clinica-login">
		@csrf
		
		<div class="clinica-login-section">
			<h2 class="clinica-login-section-title">Información del Login/Registro</h2>
			<p class="clinica-login-note">Nota: Los cambios aplicarán tanto al login como al registro.</p>
			
			<div class="clinica-login-field">
				<label for="login_name">Nombre:</label>
				<input type="text" id="login_name" name="login_name" value="{{ App\Models\ClinicSetting::get('login_name', 'Clinica') }}" class="clinica-input">
			</div>
			
			<div class="clinica-login-field">
				<label for="login_description">Descripción:</label>
				<textarea id="login_description" name="login_description" rows="4" class="clinica-textarea">{{ App\Models\ClinicSetting::get('login_description', '') }}</textarea>
			</div>
			
			<div class="clinica-login-field">
				<label>Logo Actual:</label>
				<div class="logo-preview-container">
					@php
						$loginLogoPath = App\Models\ClinicSetting::get('login_logo');
						$loginLogoUrl = $loginLogoPath ? asset('storage/' . $loginLogoPath) : null;
					@endphp
					@if($loginLogoUrl)
						<img src="{{ $loginLogoUrl }}" alt="Logo Login" class="logo-preview" id="login-logo-preview">
					@else
						<div class="logo-placeholder" id="login-logo-preview">
							<i class="fa-solid fa-house-medical-flag" style="font-size: 50px; color: #3E5C76;"></i>
						</div>
					@endif
				</div>
				<input type="file" id="login_logo" name="login_logo" accept="image/*" class="clinica-file-input" onchange="previewLogo(this, 'login-logo-preview')">
				<label for="login_logo" class="clinica-file-label">
					<i class="fa-solid fa-upload"></i> Subir Logo
				</label>
			</div>
		</div>
		
		<div class="clinica-login-actions">
			<button type="submit" class="boton-guardar-clinica">
				<i class="fa-solid fa-save"></i> Guardar Cambios
			</button>
		</div>
	</form>
</div>

<style>
.contenedor-clinica-login {
	padding: 30px;
	max-width: 900px;
	margin: 0 auto;
}

.titulo-clinica-login {
	font-size: 28px;
	font-weight: bold;
	color: #3E5C76;
	margin-bottom: 30px;
	text-align: center;
}

.clinica-login-section {
	background: white;
	padding: 25px;
	border-radius: 8px;
	box-shadow: 0 2px 4px rgba(0,0,0,0.1);
	margin-bottom: 25px;
}

.clinica-login-section-title {
	font-size: 20px;
	font-weight: bold;
	color: #3E5C76;
	margin-bottom: 20px;
	border-bottom: 2px solid #4285F4;
	padding-bottom: 10px;
}

.clinica-login-note {
	padding: 10px;
	background: #e3f2fd;
	color: #1976d2;
	border-radius: 5px;
	margin-bottom: 20px;
	font-size: 14px;
}

.clinica-login-field {
	margin-bottom: 20px;
}

.clinica-login-field label {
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

.clinica-login-actions {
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

// El formulario se envía normalmente, el logo se maneja en el servidor
</script>

