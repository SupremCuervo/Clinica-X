<div class="contenedor-registrar-paciente">
	<h1 class="titulo-registrar-paciente titulo2">Editar Paciente</h1>
	<form action="{{ route('terapeuta.pacientes.update', $patient->id) }}" method="POST" class="formulario-registrar-paciente" id="form-edit-patient">
		@csrf
		@method('PUT')

		<fieldset>
			<h2 class="titulo3">Datos Administrativos y de Identificación</h2>

			<p class="container-formulario">
				<label for="nombre_completo" class="texto-apoyo-formulario required">Nombre Completo:</label>
				<input type="text" id="nombre_completo" name="nombre_completo" class="entrada-formulario" value="{{ old('nombre_completo', $patientData['nombre_completo'] ?? '') }}" required>
				@error('nombre_completo')
					<span class="error-message">{{ $message }}</span>
				@enderror
			</p>

			<p class="container-formulario">
				<label for="edad" class="texto-apoyo-formulario required">Edad:</label>
				<input type="number" id="edad" name="edad" min="1" max="150" class="entrada-formulario" value="{{ old('edad', $patientData['edad'] ?? '') }}" required>
				@error('edad')
					<span class="error-message">{{ $message }}</span>
				@enderror
			</p>

			<p class="container-formulario">
				<label for="sexo" class="texto-apoyo-formulario required">Sexo:</label>
				<select id="sexo" name="sexo" class="entrada-formulario" required>
					<option value="">Seleccione...</option>
					<option value="femenino" {{ old('sexo', $patientData['sexo'] ?? '') === 'femenino' ? 'selected' : '' }}>Femenino</option>
					<option value="masculino" {{ old('sexo', $patientData['sexo'] ?? '') === 'masculino' ? 'selected' : '' }}>Masculino</option>
					<option value="otro" {{ old('sexo', $patientData['sexo'] ?? '') === 'otro' ? 'selected' : '' }}>Otro</option>
				</select>
				@error('sexo')
					<span class="error-message">{{ $message }}</span>
				@enderror
			</p>

			<p class="container-formulario">
				<label for="nacionalidad" class="texto-apoyo-formulario">Nacionalidad:</label>
				<input type="text" id="nacionalidad" name="nacionalidad" class="entrada-formulario" value="{{ old('nacionalidad', $patientData['nacionalidad'] ?? '') }}">
				@error('nacionalidad')
					<span class="error-message">{{ $message }}</span>
				@enderror
			</p>

			<p class="container-formulario">
				<label for="estado_civil" class="texto-apoyo-formulario">Estado Civil:</label>
				<input type="text" id="estado_civil" name="estado_civil" class="entrada-formulario" value="{{ old('estado_civil', $patientData['estado_civil'] ?? '') }}">
				@error('estado_civil')
					<span class="error-message">{{ $message }}</span>
				@enderror
			</p>

			<p class="container-formulario">
				<label for="ocupacion" class="texto-apoyo-formulario">Ocupación (Previa o Actual):</label>
				<input type="text" id="ocupacion" name="ocupacion" class="entrada-formulario" value="{{ old('ocupacion', $patientData['ocupacion'] ?? '') }}">
				@error('ocupacion')
					<span class="error-message">{{ $message }}</span>
				@enderror
			</p>

			<p class="container-formulario">
				<label for="religión" class="texto-apoyo-formulario">Religión (Opcional):</label>
				<input type="text" id="religión" name="religión" class="entrada-formulario" value="{{ old('religión', $patientData['religión'] ?? '') }}">
				@error('religión')
					<span class="error-message">{{ $message }}</span>
				@enderror
			</p>

			<p class="container-formulario">
				<label for="domicilio" class="texto-apoyo-formulario required">Domicilio Actual:</label>
				<textarea id="domicilio" name="domicilio" rows="3" class="entrada-formulario" required>{{ old('domicilio', $patientData['domicilio'] ?? '') }}</textarea>
				@error('domicilio')
					<span class="error-message">{{ $message }}</span>
				@enderror
			</p>

			<p class="container-formulario">
				<label for="telefono" class="texto-apoyo-formulario required">Teléfono de Contacto:</label>
				<input type="tel" id="telefono" name="telefono" class="entrada-formulario" value="{{ old('telefono', $patientData['telefono'] ?? '') }}" required>
				@error('telefono')
					<span class="error-message">{{ $message }}</span>
				@enderror
			</p>
		</fieldset>

		<fieldset>
			<h2 class="titulo3">Datos del Responsable o Tutor Legal</h2>

			<p class="container-formulario">
				<label for="nombre_responsable" class="texto-apoyo-formulario required">Nombre del Responsable:</label>
				<input type="text" id="nombre_responsable" name="nombre_responsable" class="entrada-formulario" value="{{ old('nombre_responsable', $patientData['nombre_responsable'] ?? '') }}" required>
				@error('nombre_responsable')
					<span class="error-message">{{ $message }}</span>
				@enderror
			</p>

			<p class="container-formulario">
				<label for="parentesco" class="texto-apoyo-formulario required">Parentesco con el Paciente:</label>
				<input type="text" id="parentesco" name="parentesco" class="entrada-formulario" value="{{ old('parentesco', $patientData['parentesco'] ?? '') }}" required>
				@error('parentesco')
					<span class="error-message">{{ $message }}</span>
				@enderror
			</p>
			<p class="container-formulario">
				<label for="domicilio-responsable" class="texto-apoyo-formulario required">Domicilio Actual:</label>
				<textarea id="domicilio-responsable" name="domicilio-responsable" rows="3" class="entrada-formulario" required>{{ old('domicilio-responsable', $patientData['domicilio-responsable'] ?? '') }}</textarea>
				@error('domicilio-responsable')
					<span class="error-message">{{ $message }}</span>
				@enderror
			</p>
			<p class="container-formulario">
				<label for="email_responsable" class="texto-apoyo-formulario required">Correo Electrónico:</label>
				<input type="email" id="email_responsable" name="email_responsable" class="entrada-formulario" value="{{ old('email_responsable', $patientData['email_responsable'] ?? '') }}" required>
				@error('email_responsable')
					<span class="error-message">{{ $message }}</span>
				@enderror
			</p>
			<p class="container-formulario">
				<label for="telefono_contacto_responsable" class="texto-apoyo-formulario required">Teléfono:</label>
				<input type="tel" id="telefono_contacto_responsable" name="telefono_contacto_responsable" class="entrada-formulario" value="{{ old('telefono_contacto_responsable', $patientData['telefono_contacto_responsable'] ?? '') }}" required>
				@error('telefono_contacto_responsable')
					<span class="error-message">{{ $message }}</span>
				@enderror
			</p>

		</fieldset>

		<fieldset>
			<h2 class="titulo3">Datos Médicos y de Salud (Historia Clínica)</h2>

			<h3 class="titulo4">Padecimiento Actual</h3>
			<p class="container-formulario">
				<label for="motivo_ingreso" class="texto-apoyo-formulario required">Motivo Principal del Ingreso/Consulta:</label>
				<textarea id="motivo_ingreso" name="motivo_ingreso" rows="4" class="entrada-formulario" required>{{ old('motivo_ingreso', $patientData['motivo_ingreso'] ?? '') }}</textarea>
				@error('motivo_ingreso')
					<span class="error-message">{{ $message }}</span>
				@enderror
			</p>

			<h3 class="titulo4">Antecedentes Personales Patológicos</h3>
			<p class="container-formulario">
				<label for="enfermedades_cronicas" class="texto-apoyo-formulario">Enfermedades Crónicas (Diabetes, Hipertensión, etc.):</label>
				<textarea id="enfermedades_cronicas" name="enfermedades_cronicas" rows="3" class="entrada-formulario">{{ old('enfermedades_cronicas', $patientData['enfermedades_cronicas'] ?? '') }}</textarea>
				@error('enfermedades_cronicas')
					<span class="error-message">{{ $message }}</span>
				@enderror
			</p>
			<p class="container-formulario">
				<label for="cirugias_previas" class="texto-apoyo-formulario">Cirugías Previas:</label>
				<input type="text" id="cirugias_previas" name="cirugias_previas" class="entrada-formulario" value="{{ old('cirugias_previas', $patientData['cirugias_previas'] ?? '') }}">
				@error('cirugias_previas')
					<span class="error-message">{{ $message }}</span>
				@enderror
			</p>
			<p class="container-formulario">
				<label for="alergias" class="texto-apoyo-formulario">Alergias Conocidas:</label>
				<input type="text" id="alergias" name="alergias" class="entrada-formulario" value="{{ old('alergias', $patientData['alergias'] ?? '') }}">
				@error('alergias')
					<span class="error-message">{{ $message }}</span>
				@enderror
			</p>
			<p class="container-formulario">
				<label for="medicamentos_actuales" class="texto-apoyo-formulario">Medicamentos Actuales y Dosis:</label>
				<textarea id="medicamentos_actuales" name="medicamentos_actuales" rows="3" class="entrada-formulario">{{ old('medicamentos_actuales', $patientData['medicamentos_actuales'] ?? '') }}</textarea>
				@error('medicamentos_actuales')
					<span class="error-message">{{ $message }}</span>
				@enderror
			</p>
			<p class="container-formulario">
				<label for="antecedentes_psiquiatricos" class="texto-apoyo-formulario">Antecedentes Psiquiátricos / Salud Mental:</label>
				<textarea id="antecedentes_psiquiatricos" name="antecedentes_psiquiatricos" rows="3" class="entrada-formulario">{{ old('antecedentes_psiquiatricos', $patientData['antecedentes_psiquiatricos'] ?? '') }}</textarea>
				@error('antecedentes_psiquiatricos')
					<span class="error-message">{{ $message }}</span>
				@enderror
			</p>

			<h3 class="titulo4">Antecedentes Heredofamiliares</h3>
			<p class="container-formulario">
				<label for="enfermedades_familiares" class="texto-apoyo-formulario">Enfermedades Relevantes en Familiares Directos:</label>
				<textarea id="enfermedades_familiares" name="enfermedades_familiares" rows="3" class="entrada-formulario">{{ old('enfermedades_familiares', $patientData['enfermedades_familiares'] ?? '') }}</textarea>
				@error('enfermedades_familiares')
					<span class="error-message">{{ $message }}</span>
				@enderror
			</p>

		</fieldset>
		<fieldset>
			<h2 class="titulo3">Tipo de Ingreso</h2>
			<div class="contenedor-opciones-ingreso">
				<div class="tipo-ingreso contenido-ingreso-voluntario">
					<label for="ingreso_voluntario" class="ingreso-voluntario ingreso-text required">Ingreso Voluntario:</label>
					<input type="radio" id="ingreso_voluntario" name="tipo_ingreso" value="Voluntario" class="ingreso-check" {{ old('tipo_ingreso', $patientData['tipo_ingreso'] ?? '') === 'Voluntario' ? 'checked' : '' }}>
					<h2 class="texto-aviso">Al seleccionar esta opción se da por hecho que ya se tiene en el poder la solicitud firmada por los involucrados.</h2>
				</div>

				<div class="tipo-ingreso contenido-ingreso-involuntario">
					<label for="ingreso_involuntario" class="ingreso-involuntario ingreso-text required">Ingreso Involuntario:</label>
					<input type="radio" id="ingreso_involuntario" name="tipo_ingreso" value="Involuntario" class="ingreso-check" {{ old('tipo_ingreso', $patientData['tipo_ingreso'] ?? '') === 'Involuntario' ? 'checked' : '' }}>
					<h2 class="texto-aviso">Al seleccionar esta opción se da por hecho que ya se tiene en el poder la orden judicial/médica correspondiente para el ingreso de la persona.</h2>
				</div>
			</div>
			@error('tipo_ingreso')
				<span class="error-message">{{ $message }}</span>
			@enderror

		</fieldset>

		@if(session('success'))
			<div class="alert alert-success">
				{{ session('success') }}
			</div>
		@endif

		@if(session('error'))
			<div class="alert alert-error">
				{{ session('error') }}
			</div>
		@endif

		<div class="container-botones">
			<button type="submit" class="boton-formulario boton-enviar">Guardar Cambios</button>
			@php
				$status = $patient->status;
				$route = $status === 'active' ? route('terapeuta.pacientes') : route('terapeuta.pacientes.inactive');
			@endphp
			<a href="{{ $route }}?ajax=1" class="boton-formulario boton-regresar">Cancelar</a>
		</div>
	</form>
</div>

