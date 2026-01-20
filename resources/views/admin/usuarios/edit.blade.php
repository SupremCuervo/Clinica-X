<div class="contenedor-editar-usuario">
	<h1 class="titulo-editar-usuario titulo2">Editar Usuario</h1>
	
	@if($errors->any())
		<div class="error-messages">
			@foreach($errors->all() as $error)
				<p>{{ $error }}</p>
			@endforeach
		</div>
	@endif
	
	<form action="{{ route('admin.usuarios.update', $user->id) }}" method="POST" class="formulario-editar-usuario" id="form-edit-user">
		@csrf
		@method('PUT')
		
		<fieldset>
			<h2 class="titulo3">Información Personal</h2>
			
			<p class="container-formulario">
				<label for="name" class="texto-apoyo-formulario required">Nombre Completo:</label>
				<input type="text" id="name" name="name" class="entrada-formulario" value="{{ old('name', $user->name ?? '') }}" required>
				@error('name')
					<span class="error-message">{{ $message }}</span>
				@enderror
			</p>
			
			<p class="container-formulario">
				<label for="email" class="texto-apoyo-formulario required">Correo Electrónico:</label>
				<input type="email" id="email" name="email" class="entrada-formulario" value="{{ old('email', $user->email ?? '') }}" required>
				@error('email')
					<span class="error-message">{{ $message }}</span>
				@enderror
			</p>
			
			<p class="container-formulario">
				<label for="phone" class="texto-apoyo-formulario">Teléfono:</label>
				<input type="text" id="phone" name="phone" class="entrada-formulario" value="{{ old('phone', $user->phone ?? '') }}">
				@error('phone')
					<span class="error-message">{{ $message }}</span>
				@enderror
			</p>
		</fieldset>
		
		<div class="form-actions">
			<button type="submit" class="boton-guardar-usuario">Guardar Cambios</button>
			<button type="button" class="boton-cancelar-usuario" onclick="loadUsuariosTabla()">Cancelar</button>
		</div>
	</form>
</div>

<style>
.contenedor-editar-usuario {
	padding: 20px;
}

.titulo-editar-usuario {
	font-size: 28px;
	font-weight: bold;
	margin-bottom: 30px;
	color: #192a38;
	text-align: center;
}

.error-messages {
	background: #ffe6e6;
	border: 1px solid #dc3545;
	border-radius: 5px;
	padding: 15px;
	margin-bottom: 20px;
}

.error-messages p {
	color: #dc3545;
	margin: 5px 0;
}

.formulario-editar-usuario {
	background: white;
	padding: 30px;
	border-radius: 8px;
	box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

fieldset {
	border: none;
	margin-bottom: 30px;
}

.titulo3 {
	font-size: 20px;
	font-weight: bold;
	margin-bottom: 20px;
	color: #3E5C76;
	border-bottom: 2px solid #4285F4;
	padding-bottom: 10px;
}

.container-formulario {
	margin-bottom: 20px;
}

.texto-apoyo-formulario {
	display: block;
	margin-bottom: 8px;
	font-weight: 500;
	color: #3E5C76;
}

.texto-apoyo-formulario.required::after {
	content: ' *';
	color: #dc3545;
}

.entrada-formulario {
	width: 100%;
	padding: 10px;
	border: 1px solid #ddd;
	border-radius: 5px;
	font-size: 16px;
}

.entrada-formulario:focus {
	outline: none;
	border-color: #4285F4;
	box-shadow: 0 0 0 3px rgba(66, 133, 244, 0.1);
}

.error-message {
	color: #dc3545;
	font-size: 14px;
	margin-top: 5px;
	display: block;
}

.form-actions {
	display: flex;
	gap: 15px;
	justify-content: flex-end;
	margin-top: 30px;
}

.boton-guardar-usuario,
.boton-cancelar-usuario {
	padding: 12px 30px;
	font-size: 16px;
	font-weight: bold;
	border-radius: 5px;
	border: none;
	cursor: pointer;
	transition: transform 0.2s, box-shadow 0.2s;
}

.boton-guardar-usuario {
	background: #28a745;
	color: white;
}

.boton-guardar-usuario:hover {
	background: #218838;
	transform: scale(1.05);
	box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.boton-cancelar-usuario {
	background: #6c757d;
	color: white;
}

.boton-cancelar-usuario:hover {
	background: #5a6268;
	transform: scale(1.05);
	box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}
</style>

