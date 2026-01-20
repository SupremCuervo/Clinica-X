<div class="patient-detail">
	<div class="patient-detail-header">
		<h2 class="patient-detail-title">Información del Paciente</h2>
		<div class="patient-detail-actions">
			<a href="{{ route('terapeuta.pacientes.edit', $patient->id) }}?ajax=1" class="boton-editar-paciente">
				<i class="fa-solid fa-pencil"></i> Editar
			</a>
			@php
				$status = $patient->status;
				$route = $status === 'active' ? route('terapeuta.pacientes') : route('terapeuta.pacientes.inactive');
			@endphp
			<a href="{{ $route }}?ajax=1" class="boton-regresar-paciente">
				<i class="fa-solid fa-arrow-left"></i> Regresar
			</a>
		</div>
	</div>
	
	<div class="patient-detail-section">
		<h3 class="patient-detail-section-title">Datos Personales</h3>
		<div class="patient-detail-grid">
			<div class="patient-detail-item">
				<strong>Código:</strong> {{ $patient->patient_code ?? $patient->id ?? 'N/A' }}
			</div>
			<div class="patient-detail-item">
				<strong>Nombre:</strong> {{ $patient->full_name ?? $patient->name ?? 'N/A' }}
			</div>
			<div class="patient-detail-item">
				<strong>Edad:</strong> {{ $patient->age ? $patient->age.' años' : 'N/A' }}
			</div>
			<div class="patient-detail-item">
				<strong>Sexo:</strong> {{ $patient->gender === 'male' ? 'Masculino' : ($patient->gender === 'female' ? 'Femenino' : ($patient->gender ?? 'N/A')) }}
			</div>
			<div class="patient-detail-item">
				<strong>Estado:</strong> 
				<span class="badge badge-{{ $patient->status ?? 'active' }}">
					{{ ucfirst($patient->status ?? 'active') }}
				</span>
			</div>
			<div class="patient-detail-item">
				<strong>Nacionalidad:</strong> {{ $patient->nationality ?? 'N/A' }}
			</div>
			<div class="patient-detail-item">
				<strong>Estado Civil:</strong> {{ $patient->marital_status ?? 'N/A' }}
			</div>
			<div class="patient-detail-item">
				<strong>Ocupación:</strong> {{ $patient->occupation ?? 'N/A' }}
			</div>
			<div class="patient-detail-item">
				<strong>Religión:</strong> {{ $patient->religion ?? 'N/A' }}
			</div>
			<div class="patient-detail-item">
				<strong>Domicilio:</strong> {{ $patient->address ?? 'N/A' }}
			</div>
			<div class="patient-detail-item">
				<strong>Teléfono:</strong> {{ $patient->phone ?? 'N/A' }}
			</div>
			<div class="patient-detail-item">
				<strong>Tipo de Ingreso:</strong> {{ $patient->admission_type ?? 'N/A' }}
			</div>
			<div class="patient-detail-item">
				<strong>Fecha de Ingreso:</strong> {{ $patient->admission_date ? $patient->admission_date->format('d/m/Y') : 'N/A' }}
			</div>
			<div class="patient-detail-item">
				<strong>Fecha de Alta:</strong> {{ $patient->discharge_date ? $patient->discharge_date->format('d/m/Y') : 'N/A' }}
			</div>
		</div>
	</div>

	<div class="patient-detail-section">
		<h3 class="patient-detail-section-title">Datos del Responsable o Tutor Legal</h3>
		<div class="patient-detail-grid">
			@if($patient->responsibles && $patient->responsibles->count() > 0)
				@foreach($patient->responsibles as $responsable)
				<div class="patient-detail-item">
					<strong>Nombre:</strong> {{ $responsable->full_name ?? 'N/A' }}
				</div>
				<div class="patient-detail-item">
					<strong>Parentesco:</strong> {{ $responsable->relationship ?? 'N/A' }}
				</div>
				<div class="patient-detail-item">
					<strong>Correo Electrónico:</strong> {{ $responsable->email ?? 'N/A' }}
				</div>
				<div class="patient-detail-item">
					<strong>Teléfono:</strong> {{ $responsable->phone ?? 'N/A' }}
				</div>
				<div class="patient-detail-item">
					<strong>Domicilio:</strong> {{ $responsable->address ?? 'N/A' }}
				</div>
				@endforeach
			@else
				<div class="patient-detail-item">
					<strong>Nombre:</strong> N/A
				</div>
				<div class="patient-detail-item">
					<strong>Parentesco:</strong> N/A
				</div>
				<div class="patient-detail-item">
					<strong>Correo Electrónico:</strong> N/A
				</div>
				<div class="patient-detail-item">
					<strong>Teléfono:</strong> N/A
				</div>
				<div class="patient-detail-item">
					<strong>Domicilio:</strong> N/A
				</div>
			@endif
		</div>
	</div>

	@php
		$medicalRecord = null;
		try {
			$medicalRecord = $patient->medicalRecord;
		} catch (\Exception $e) {
			$medicalRecord = null;
		}
	@endphp
	<div class="patient-detail-section">
		<h3 class="patient-detail-section-title">Historia Clínica</h3>
		<div class="patient-detail-item">
			<strong>Motivo de Ingreso:</strong> {{ $medicalRecord?->admission_reason ?? 'N/A' }}
		</div>
		<div class="patient-detail-item">
			<strong>Enfermedades Crónicas:</strong> {{ $medicalRecord?->chronic_diseases ?? 'N/A' }}
		</div>
		<div class="patient-detail-item">
			<strong>Cirugías Previas:</strong> {{ $medicalRecord?->previous_surgeries ?? 'N/A' }}
		</div>
		<div class="patient-detail-item">
			<strong>Alergias:</strong> {{ $medicalRecord?->allergies ?? 'N/A' }}
		</div>
		<div class="patient-detail-item">
			<strong>Medicamentos Actuales:</strong> {{ $medicalRecord?->current_medications ?? 'N/A' }}
		</div>
		<div class="patient-detail-item">
			<strong>Antecedentes Psiquiátricos:</strong> {{ $medicalRecord?->psychiatric_history ?? 'N/A' }}
		</div>
		<div class="patient-detail-item">
			<strong>Enfermedades Familiares:</strong> {{ $medicalRecord?->family_diseases ?? 'N/A' }}
		</div>
	</div>

	@php
		$treatment = null;
		try {
			$treatment = $patient->treatment;
		} catch (\Exception $e) {
			$treatment = null;
		}
	@endphp
	@php
		// Obtener todos los tratamientos
		$allTreatments = collect();
		try {
			if ($patient->relationLoaded('treatments')) {
				$allTreatments = $patient->treatments ?? collect();
			} else {
				$allTreatments = $patient->treatments ?? collect();
			}
		} catch (\Exception $e) {
			$allTreatments = collect();
		}
		
		// Obtener todas las consultas (medical histories) - estas son consultas adicionales que no son tratamientos
		$medicalHistories = collect();
		try {
			if ($patient->relationLoaded('medicalHistories')) {
				$medicalHistories = $patient->medicalHistories ?? collect();
			} else {
				$medicalHistories = $patient->medicalHistories ?? collect();
			}
		} catch (\Exception $e) {
			$medicalHistories = collect();
		}
		
		$treatmentsCount = $allTreatments->count();
		// Las consultas son los tratamientos (cada tratamiento es una consulta)
		// También contar medical_histories si existen consultas adicionales
		$consultationsCount = $treatmentsCount + $medicalHistories->count();
	@endphp
	
	<div class="patient-detail-section">
		<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
			<h3 class="patient-detail-section-title" style="margin-bottom: 0;">Historial</h3>
			<button type="button" class="boton-nuevo-tratamiento" onclick="window.showNewTreatmentForm()">
				<i class="fa-solid fa-plus"></i> Nuevo Tratamiento
			</button>
		</div>
		
		<!-- Historial de Tratamientos -->
		<div class="historial-subsection">
			<h4 class="historial-subsection-title">
				Historial de Tratamientos 
				<span class="historial-count">({{ $treatmentsCount }} {{ $treatmentsCount === 1 ? 'tratamiento' : 'tratamientos' }} en total)</span>
			</h4>
			@if($treatmentsCount > 0)
				<div class="treatment-history-list">
					@foreach($allTreatments as $treatmentItem)
					<div class="treatment-history-item" data-treatment-id="{{ $treatmentItem->id }}">
						<div class="treatment-history-header">
							<div class="treatment-history-main-info">
								<strong class="treatment-name">{{ $treatmentItem->treatment_name ?? 'Sin nombre' }}</strong>
								<span class="treatment-dates">
									{{ $treatmentItem->start_date ? $treatmentItem->start_date->format('d/m/Y') : 'N/A' }}
									@if($treatmentItem->end_date)
										- {{ $treatmentItem->end_date->format('d/m/Y') }}
									@endif
								</span>
							</div>
							<div class="treatment-history-actions">
								@php
									$statusLabel = match($treatmentItem->status) {
										'active' => 'Activo',
										'completed' => 'Completado',
										'cancelled' => 'Cancelado',
										default => ucfirst($treatmentItem->status ?? 'N/A'),
									};
									$statusClass = $treatmentItem->status ?? 'active';
								@endphp
								<span class="badge badge-{{ $statusClass }}">{{ $statusLabel }}</span>
								<button type="button" class="boton-editar-tratamiento-item" onclick="window.editTreatment({{ $treatmentItem->id }})">
									<i class="fa-solid fa-pencil"></i> Editar
								</button>
							</div>
						</div>
						@if($treatmentItem->diagnosis)
						<div class="treatment-history-diagnosis">
							<strong>Diagnóstico:</strong> {{ $treatmentItem->diagnosis }}
						</div>
						@endif
						@if($treatmentItem->description)
						<div class="treatment-history-description">
							{{ $treatmentItem->description }}
						</div>
						@endif
					</div>
					@endforeach
				</div>
			@else
				<div class="empty-history-message">
					<p>No hay tratamientos registrados. Haz clic en "Nuevo Tratamiento" para crear uno.</p>
				</div>
			@endif
		</div>
		
		<!-- Historial Clínico (Consultas) -->
		<div class="historial-subsection">
			<h4 class="historial-subsection-title">
				Historial Clínico (Consultas)
				<span class="historial-count">({{ $consultationsCount }} {{ $consultationsCount === 1 ? 'consulta realizada' : 'consultas realizadas' }})</span>
			</h4>
			@php
				$admissionReason = 'N/A';
				try {
					$medicalRecord = $patient->medicalRecord;
					if ($medicalRecord && $medicalRecord->admission_reason) {
						$admissionReason = $medicalRecord->admission_reason;
					}
				} catch (\Exception $e) {
					$admissionReason = 'N/A';
				}
			@endphp
			@if($consultationsCount > 0)
				<div class="consultation-history-list">
					@foreach($allTreatments as $treatmentItem)
					<div class="consultation-history-item">
						<div class="consultation-history-header">
							<strong class="consultation-date">
								@if($treatmentItem->start_date)
									{{ $treatmentItem->start_date->format('d/m/Y') }}
								@else
									Fecha no disponible
								@endif
							</strong>
							@php
								$statusLabel = match($treatmentItem->status) {
									'active' => 'Activo',
									'completed' => 'Completado',
									'cancelled' => 'Cancelado',
									default => ucfirst($treatmentItem->status ?? 'N/A'),
								};
								$statusClass = $treatmentItem->status ?? 'active';
							@endphp
							<span class="consultation-type badge badge-{{ $statusClass }}">{{ $statusLabel }}</span>
						</div>
						<div class="consultation-doctor">
							<strong>Tratamiento:</strong> {{ $treatmentItem->treatment_name ?? 'Sin nombre' }}
						</div>
						@if($treatmentItem->diagnosis)
						<div class="consultation-description">
							<strong>Diagnóstico:</strong> {{ $treatmentItem->diagnosis }}
						</div>
						@endif
						@if($treatmentItem->description)
						<div class="consultation-description">
							<strong>Descripción:</strong> {{ $treatmentItem->description }}
						</div>
						@endif
						@if($treatmentItem->employee && $treatmentItem->employee->user)
						<div class="consultation-doctor">
							<strong>Atendido por:</strong> {{ $treatmentItem->employee->user->name ?? 'N/A' }}
						</div>
						@endif
					</div>
					@endforeach
					
					{{-- También mostrar medical_histories si existen (consultas adicionales que no son tratamientos) --}}
			@foreach($medicalHistories as $history)
					<div class="consultation-history-item">
						<div class="consultation-history-header">
							<strong class="consultation-date">
						@if(isset($history->date) && $history->date)
							{{ $history->date->format('d/m/Y') }}
						@else
							Fecha no disponible
						@endif
					</strong>
					@if(isset($history->consultation_type) && $history->consultation_type)
								<span class="consultation-type">{{ $history->consultation_type }}</span>
					@endif
				</div>
					@if(isset($history->especialista) && $history->especialista)
							<div class="consultation-doctor">
								<strong>Atendido por:</strong> {{ $history->especialista->name ?? 'N/A' }}
				</div>
					@endif
						@if($history->description)
						<div class="consultation-description">
							{{ $history->description }}
						</div>
					@endif
			</div>
			@endforeach
		</div>
			@else
				<div class="empty-history-message">
					<p>No hay consultas registradas.</p>
	</div>
	@endif
			@if($admissionReason !== 'N/A')
			<div class="admission-reason-info">
				<strong>Padecimiento/Problema inicial:</strong> {{ $admissionReason }}
			</div>
			@endif
		</div>
	</div>
	
</div>

<!-- Modal para Editar Tratamiento -->
<div id="edit-treatment-modal" class="treatment-modal-overlay" style="display: none;">
	<div class="treatment-modal-container">
		<div class="treatment-modal-header">
			<h2 class="treatment-modal-title">Editar Tratamiento</h2>
			<button type="button" class="treatment-modal-close" onclick="window.closeEditTreatmentModal()">
				<i class="fa-solid fa-times"></i>
			</button>
		</div>
		<div class="treatment-modal-content">
			<form id="form-edit-tratamiento-modal" method="POST">
				@csrf
				@method('PUT')
				<div class="edit-form-grid">
					<div class="edit-form-field">
						<label for="edit_treatment_name">Nombre del Tratamiento:</label>
						<input type="text" id="edit_treatment_name" name="treatment_name" required>
					</div>
					<div class="edit-form-field">
						<label for="edit_diagnosis">Diagnóstico:</label>
						<textarea id="edit_diagnosis" name="diagnosis" rows="3"></textarea>
					</div>
					<div class="edit-form-field full-width">
						<label for="edit_description">Descripción:</label>
						<textarea id="edit_description" name="description" rows="4"></textarea>
					</div>
					<div class="edit-form-field">
						<label for="edit_start_date">Fecha de Inicio:</label>
						<input type="date" id="edit_start_date" name="start_date" required>
					</div>
					<div class="edit-form-field">
						<label for="edit_end_date">Fecha de Fin (Opcional):</label>
						<input type="date" id="edit_end_date" name="end_date">
					</div>
					<div class="edit-form-field">
						<label for="edit_status">Estado:</label>
						<select id="edit_status" name="status" required>
							<option value="active">Activo</option>
							<option value="completed">Completado</option>
							<option value="cancelled">Cancelado</option>
						</select>
					</div>
					<div class="edit-form-field full-width">
						<label for="edit_notes">Notas (Opcional):</label>
						<textarea id="edit_notes" name="notes" rows="3"></textarea>
					</div>
				</div>
				<div class="edit-form-actions">
					<button type="submit" class="boton-guardar-tratamiento">Guardar</button>
					<button type="button" class="boton-cancelar-tratamiento" onclick="window.closeEditTreatmentModal()">Cancelar</button>
				</div>
			</form>
		</div>
	</div>
</div>

<!-- Modal para Nuevo Tratamiento -->
<div id="new-treatment-modal" class="treatment-modal-overlay" style="display: none;">
	<div class="treatment-modal-container">
		<div class="treatment-modal-header">
			<h2 class="treatment-modal-title">Nuevo Tratamiento</h2>
			<button type="button" class="treatment-modal-close" onclick="window.closeNewTreatmentModal()">
				<i class="fa-solid fa-times"></i>
			</button>
		</div>
		<div class="treatment-modal-content">
			<form action="{{ route('terapeuta.pacientes.treatment.store', $patient->id) }}" method="POST" id="form-nuevo-tratamiento-modal">
				@csrf
				<div class="edit-form-grid">
					<div class="edit-form-field">
						<label for="new_treatment_name">Nombre del Tratamiento:</label>
						<input type="text" id="new_treatment_name" name="treatment_name" value="{{ old('treatment_name', '') }}" required>
					</div>
					<div class="edit-form-field">
						<label for="new_diagnosis">Diagnóstico:</label>
						<textarea id="new_diagnosis" name="diagnosis" rows="3">{{ old('diagnosis', '') }}</textarea>
					</div>
					<div class="edit-form-field full-width">
						<label for="new_description">Descripción:</label>
						<textarea id="new_description" name="description" rows="4">{{ old('description', '') }}</textarea>
					</div>
					<div class="edit-form-field">
						<label for="new_start_date">Fecha de Inicio:</label>
						<input type="date" id="new_start_date" name="start_date" value="{{ old('start_date', date('Y-m-d')) }}" required>
					</div>
					<div class="edit-form-field">
						<label for="new_end_date">Fecha de Fin (Opcional):</label>
						<input type="date" id="new_end_date" name="end_date" value="{{ old('end_date', '') }}">
					</div>
					<div class="edit-form-field">
						<label for="new_status">Estado:</label>
						<select id="new_status" name="status" required>
							<option value="active" selected>Activo</option>
							<option value="completed">Completado</option>
							<option value="cancelled">Cancelado</option>
						</select>
					</div>
					<div class="edit-form-field full-width">
						<label for="new_notes">Notas (Opcional):</label>
						<textarea id="new_notes" name="notes" rows="3">{{ old('notes', '') }}</textarea>
					</div>
				</div>
				<div class="edit-form-actions">
					<button type="submit" class="boton-guardar-tratamiento">Guardar Tratamiento</button>
					<button type="button" class="boton-cancelar-tratamiento" onclick="window.closeNewTreatmentModal()">Cancelar</button>
				</div>
			</form>
		</div>
	</div>
</div>

<!-- Modal para mostrar la Reseta del Tratamiento -->
<div id="reseta-modal" class="reseta-modal-overlay" style="display: none;">
	<div class="reseta-modal-container">
		<div class="reseta-modal-header">
			<h2 class="reseta-modal-title">Información del Tratamiento</h2>
			<button type="button" class="reseta-modal-close" onclick="window.closeResetaModal()">
				<i class="fa-solid fa-times"></i>
			</button>
		</div>
		<div class="reseta-modal-content" id="reseta-modal-content">
			<!-- El contenido se cargará dinámicamente -->
		</div>
		<div class="reseta-modal-footer">
			<button type="button" class="boton-imprimir-reseta" onclick="window.printReseta()">
				<i class="fa-solid fa-print"></i> Imprimir
			</button>
			<button type="button" class="boton-cerrar-reseta" onclick="window.closeResetaModal()">
				Cerrar
			</button>
		</div>
	</div>
</div>

<style>
.patient-detail {
	padding: 20px;
}

.patient-detail-title {
	font-size: 28px;
	font-weight: bold;
	margin-bottom: 30px;
	color: #192a38;
	text-align: center;
}

.patient-detail-section {
	margin-bottom: 30px;
	background: white;
	padding: 20px;
	border-radius: 8px;
	box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.patient-detail-section-title {
	font-size: 20px;
	font-weight: bold;
	margin-bottom: 15px;
	color: #3E5C76;
	border-bottom: 2px solid #4285F4;
	padding-bottom: 10px;
}

.patient-detail-grid {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
	gap: 15px;
}

.patient-detail-item {
	padding: 10px;
	background: #f8f9fa;
	border-radius: 5px;
	font-size: 16px;
}

.patient-detail-item strong {
	color: #3E5C76;
	margin-right: 10px;
}

.patient-detail-item.full-width {
	grid-column: 1 / -1;
}

.patient-history-list {
	display: flex;
	flex-direction: column;
	gap: 15px;
}

.patient-history-item {
	background: #f8f9fa;
	padding: 15px;
	border-radius: 5px;
	border-left: 4px solid #4285F4;
}

.patient-history-header {
	display: flex;
	justify-content: space-between;
	align-items: center;
	margin-bottom: 10px;
	flex-wrap: wrap;
	gap: 10px;
}

.patient-history-doctor {
	color: #3E5C76;
	font-style: italic;
}

.patient-history-type {
	background: #4285F4;
	color: white;
	padding: 4px 8px;
	border-radius: 4px;
	font-size: 12px;
}

.patient-history-description {
	color: #555;
	line-height: 1.6;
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

.badge-discharged {
	background: #6c757d;
	color: white;
}

.patient-detail-header {
	display: flex;
	justify-content: space-between;
	align-items: center;
	margin-bottom: 30px;
	flex-wrap: wrap;
	gap: 15px;
}

.patient-detail-actions {
	display: flex;
	gap: 15px;
	flex-wrap: wrap;
}

.boton-editar-paciente,
.boton-regresar-paciente {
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

.boton-editar-paciente {
	background: #3E5C76;
	color: white;
}

.boton-editar-paciente:hover {
	background: #2c3e50;
	transform: scale(1.05);
	box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.boton-regresar-paciente {
	background: #4285F4;
	color: white;
}

.boton-regresar-paciente:hover {
	background: #357ae8;
	transform: scale(1.05);
	box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.boton-editar-paciente i,
.boton-regresar-paciente i {
	font-size: 14px;
}

.boton-editar-tratamiento {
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

.boton-editar-tratamiento:hover {
	background: #2c3e50;
	transform: scale(1.05);
	box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.boton-editar-tratamiento i {
	font-size: 12px;
}

.tratamiento-edit-form {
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

.edit-form-field.full-width {
	grid-column: 1 / -1;
}

.edit-form-field label {
	font-size: 14px;
	font-weight: 500;
	color: #3E5C76;
	margin-bottom: 6px;
}

.edit-form-field input,
.edit-form-field textarea,
.edit-form-field select {
	padding: 10px;
	border: 1px solid #ddd;
	border-radius: 5px;
	font-size: 15px;
	font-family: inherit;
}

.edit-form-field input:focus,
.edit-form-field textarea:focus,
.edit-form-field select:focus {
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

.boton-guardar-tratamiento,
.boton-cancelar-tratamiento {
	padding: 10px 25px;
	font-size: 15px;
	font-weight: bold;
	border-radius: 5px;
	border: none;
	cursor: pointer;
	transition: transform 0.2s, box-shadow 0.2s;
}

.boton-guardar-tratamiento {
	background: #28a745;
	color: white;
}

.boton-guardar-tratamiento:hover {
	background: #218838;
	transform: scale(1.05);
	box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.boton-cancelar-tratamiento {
	background: #6c757d;
	color: white;
}

.boton-cancelar-tratamiento:hover {
	background: #5a6268;
	transform: scale(1.05);
	box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.boton-nuevo-tratamiento {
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
	background: #28a745;
	color: white;
}

.boton-nuevo-tratamiento:hover {
	background: #218838;
	transform: scale(1.05);
	box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.boton-cerrar-nuevo-tratamiento {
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
	background: #6c757d;
	color: white;
}

.boton-cerrar-nuevo-tratamiento:hover {
	background: #5a6268;
	transform: scale(1.05);
	box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.historial-subsection {
	margin-bottom: 30px;
	padding: 20px;
	background: #f8f9fa;
	border-radius: 8px;
	border-left: 4px solid #4285F4;
}

.historial-subsection-title {
	font-size: 18px;
	font-weight: bold;
	margin-bottom: 15px;
	color: #3E5C76;
	display: flex;
	align-items: center;
	gap: 10px;
	flex-wrap: wrap;
}

.historial-count {
	font-size: 14px;
	font-weight: normal;
	color: #666;
}

.treatment-history-list,
.consultation-history-list {
	display: flex;
	flex-direction: column;
	gap: 15px;
}

.treatment-history-item,
.consultation-history-item {
	background: white;
	padding: 15px;
	border-radius: 5px;
	border: 1px solid #ddd;
}

.treatment-history-header {
	display: flex;
	justify-content: space-between;
	align-items: flex-start;
	margin-bottom: 10px;
	flex-wrap: wrap;
	gap: 10px;
}

.treatment-history-main-info {
	display: flex;
	flex-direction: column;
	gap: 5px;
	flex: 1;
}

.treatment-name {
	font-size: 16px;
	color: #3E5C76;
}

.treatment-dates {
	font-size: 14px;
	color: #666;
}

.treatment-history-actions {
	display: flex;
	align-items: center;
	gap: 10px;
	flex-wrap: wrap;
}

.boton-editar-tratamiento-item {
	padding: 6px 12px;
	font-size: 12px;
	font-weight: 500;
	border-radius: 4px;
	border: none;
	background: #3E5C76;
	color: white;
	cursor: pointer;
	display: inline-flex;
	align-items: center;
	gap: 4px;
	transition: background 0.2s;
}

.boton-editar-tratamiento-item:hover {
	background: #2c3e50;
}

.boton-descargar-cita {
	padding: 6px 12px;
	font-size: 12px;
	font-weight: 500;
	border-radius: 4px;
	border: none;
	background: #dc3545;
	color: white;
	cursor: pointer;
	display: inline-flex;
	align-items: center;
	gap: 4px;
	transition: background 0.2s;
}

.boton-descargar-cita:hover {
	background: #c82333;
}

.treatment-history-diagnosis {
	margin-top: 10px;
	padding: 8px;
	background: #e3f2fd;
	border-radius: 4px;
	font-size: 14px;
}

.treatment-history-description {
	margin-top: 10px;
	color: #555;
	line-height: 1.6;
	font-size: 14px;
}

.consultation-history-header {
	display: flex;
	justify-content: space-between;
	align-items: center;
	margin-bottom: 10px;
	flex-wrap: wrap;
	gap: 10px;
}

.consultation-date {
	font-size: 16px;
	color: #3E5C76;
}

.consultation-type {
	background: #4285F4;
	color: white;
	padding: 4px 8px;
	border-radius: 4px;
	font-size: 12px;
}

.consultation-doctor {
	margin-top: 8px;
	font-size: 14px;
	color: #666;
}

.consultation-description {
	margin-top: 10px;
	color: #555;
	line-height: 1.6;
	font-size: 14px;
}

.admission-reason-info {
	margin-top: 15px;
	padding: 12px;
	background: #fff3cd;
	border-left: 4px solid #ffc107;
	border-radius: 4px;
	font-size: 14px;
}

.empty-history-message {
	padding: 20px;
	text-align: center;
	color: #666;
	font-style: italic;
}

/* Estilos para el Modal de Reseta */
.reseta-modal-overlay {
	position: fixed;
	top: 0;
	left: 0;
	width: 100%;
	height: 100%;
	background: rgba(0, 0, 0, 0.5);
	display: flex;
	justify-content: center;
	align-items: center;
	z-index: 10000;
	overflow-y: auto;
	padding: 20px;
}

.reseta-modal-container {
	background: white;
	border: 3px solid #4285F4;
	border-radius: 8px;
	max-width: 800px;
	width: 100%;
	max-height: 90vh;
	display: flex;
	flex-direction: column;
	box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
}

.reseta-modal-header {
	display: flex;
	justify-content: space-between;
	align-items: center;
	padding: 20px;
	border-bottom: 2px solid #4285F4;
	background: #f8f9fa;
}

.reseta-modal-title {
	font-size: 24px;
	font-weight: bold;
	color: #3E5C76;
	margin: 0;
}

.reseta-modal-close {
	background: #dc3545;
	color: white;
	border: none;
	border-radius: 50%;
	width: 35px;
	height: 35px;
	cursor: pointer;
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 18px;
	transition: background 0.2s;
}

.reseta-modal-close:hover {
	background: #c82333;
}

.reseta-modal-content {
	padding: 30px;
	overflow-y: auto;
	flex: 1;
}

.reseta-clinica-title {
	font-size: 28px;
	font-weight: bold;
	color: #3E5C76;
	text-align: center;
	margin-bottom: 30px;
	border-bottom: 2px solid #4285F4;
	padding-bottom: 15px;
}

.reseta-info-section {
	margin-bottom: 25px;
	padding: 15px;
	border: 1px solid #4285F4;
	border-radius: 5px;
	background: #f8f9fa;
}

.reseta-info-section-title {
	font-size: 18px;
	font-weight: bold;
	color: #3E5C76;
	margin-bottom: 15px;
	border-bottom: 1px solid #4285F4;
	padding-bottom: 8px;
}

.reseta-info-item {
	display: flex;
	flex-direction: column;
	margin-bottom: 12px;
}

.reseta-info-label {
	font-weight: bold;
	color: #3E5C76;
	margin-bottom: 5px;
	font-size: 14px;
}

.reseta-info-value {
	color: #333;
	font-size: 15px;
	line-height: 1.6;
}

.reseta-info-value-vertical {
	display: flex;
	flex-direction: column;
	gap: 8px;
}

.reseta-footer {
	margin-top: 30px;
	padding-top: 20px;
	border-top: 2px solid #4285F4;
	text-align: center;
	color: #666;
	font-size: 14px;
}

.reseta-modal-footer {
	display: flex;
	justify-content: flex-end;
	gap: 15px;
	padding: 20px;
	border-top: 2px solid #4285F4;
	background: #f8f9fa;
}

.boton-imprimir-reseta,
.boton-cerrar-reseta {
	padding: 10px 20px;
	font-size: 15px;
	font-weight: bold;
	border-radius: 5px;
	border: none;
	cursor: pointer;
	transition: transform 0.2s, box-shadow 0.2s;
	display: inline-flex;
	align-items: center;
	gap: 8px;
}

.boton-imprimir-reseta {
	background: #4285F4;
	color: white;
}

.boton-imprimir-reseta:hover {
	background: #357ae8;
	transform: scale(1.05);
	box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.boton-cerrar-reseta {
	background: #6c757d;
	color: white;
}

.boton-cerrar-reseta:hover {
	background: #5a6268;
	transform: scale(1.05);
	box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

/* Estilos para modales de tratamiento */
.treatment-modal-overlay {
	position: fixed;
	top: 0;
	left: 0;
	width: 100%;
	height: 100%;
	background: rgba(0, 0, 0, 0.5);
	display: flex;
	justify-content: center;
	align-items: center;
	z-index: 10000;
}

.treatment-modal-container {
	background: white;
	border-radius: 8px;
	width: 90%;
	max-width: 800px;
	max-height: 90vh;
	overflow-y: auto;
	box-shadow: 0 4px 20px rgba(0,0,0,0.3);
}

.treatment-modal-header {
	display: flex;
	justify-content: space-between;
	align-items: center;
	padding: 20px;
	border-bottom: 2px solid #4285F4;
	background: #f8f9fa;
}

.treatment-modal-title {
	font-size: 24px;
	font-weight: bold;
	color: #3E5C76;
	margin: 0;
}

.treatment-modal-close {
	background: none;
	border: none;
	font-size: 24px;
	color: #666;
	cursor: pointer;
	padding: 5px 10px;
	transition: color 0.2s;
}

.treatment-modal-close:hover {
	color: #333;
}

.treatment-modal-content {
	padding: 20px;
}

@media print {
	/* Ocultar todo excepto el modal de reseta */
	body > *:not(#reseta-modal) {
		display: none !important;
	}
	
	body {
		margin: 0 !important;
		padding: 0 !important;
		background: white !important;
	}
	
	#reseta-modal {
		position: fixed !important;
		left: 0 !important;
		top: 0 !important;
		width: 100% !important;
		height: 100% !important;
		background: white !important;
		padding: 0 !important;
		margin: 0 !important;
		z-index: 9999 !important;
		display: block !important;
		overflow: visible !important;
		visibility: visible !important;
	}
	
	#reseta-modal * {
		visibility: visible !important;
	}
	
	.reseta-modal-overlay {
		position: static !important;
		background: white !important;
		padding: 0 !important;
		margin: 0 !important;
		display: block !important;
	}
	
	.reseta-modal-header,
	.reseta-modal-footer {
		display: none !important;
	}
	
	.reseta-modal-container {
		border: none !important;
		box-shadow: none !important;
		max-width: 100% !important;
		width: 100% !important;
		height: auto !important;
		position: relative !important;
		margin: 0 !important;
		padding: 20px !important;
		background: white !important;
		display: block !important;
	}
	
	.reseta-modal-content {
		overflow: visible !important;
		padding: 0 !important;
		height: auto !important;
		display: block !important;
	}
	
	/* Estilos para el contenido de la reseta */
	.reseta-clinica-title,
	.reseta-info-section,
	.reseta-info-item,
	.reseta-info-label,
	.reseta-info-value,
	.reseta-footer {
		display: block !important;
		visibility: visible !important;
	}
	
	@page {
		margin: 1cm;
	}
}
</style>

<script>
// Función para mostrar el modal de nuevo tratamiento
window.showNewTreatmentForm = function() {
	const modal = document.getElementById('new-treatment-modal');
	if (modal) {
		modal.style.display = 'flex';
		document.body.style.overflow = 'hidden';
	}
};

// Función para cerrar el modal de nuevo tratamiento
window.closeNewTreatmentModal = function() {
	const modal = document.getElementById('new-treatment-modal');
	if (modal) {
		modal.style.display = 'none';
		document.body.style.overflow = '';
	}
};

// Función para editar un tratamiento específico del historial
window.editTreatment = function(treatmentId) {
	const patientId = '{{ $patient->id }}';
	
	// Obtener los datos del tratamiento desde el servidor
	fetch(`/terapeuta/pacientes/${patientId}/treatment/${treatmentId}/data?ajax=1`, {
		method: 'GET',
		headers: {
			'X-Requested-With': 'XMLHttpRequest',
			'Accept': 'application/json',
		}
	})
	.then(response => response.json())
	.then(data => {
		if (data.success && data.treatment) {
			const treatment = data.treatment;
			
			// Llenar el formulario del modal con los datos del tratamiento
			document.getElementById('edit_treatment_name').value = treatment.treatment_name || '';
			document.getElementById('edit_diagnosis').value = treatment.diagnosis || '';
			document.getElementById('edit_description').value = treatment.description || '';
			document.getElementById('edit_start_date').value = treatment.start_date || '';
			document.getElementById('edit_end_date').value = treatment.end_date || '';
			document.getElementById('edit_status').value = treatment.status || 'active';
			document.getElementById('edit_notes').value = treatment.notes || '';
			
			// Actualizar la acción del formulario
			const form = document.getElementById('form-edit-tratamiento-modal');
			form.action = `/terapeuta/pacientes/${patientId}/treatment/${treatmentId}`;
			
			// Mostrar el modal
			const modal = document.getElementById('edit-treatment-modal');
			if (modal) {
				modal.style.display = 'flex';
				document.body.style.overflow = 'hidden';
			}
		} else {
			alert(data.message || 'Error al cargar los datos del tratamiento');
		}
	})
	.catch(error => {
		console.error('Error al cargar datos del tratamiento:', error);
		alert('Error al cargar los datos del tratamiento');
	});
};

// Función para cerrar el modal de editar tratamiento
window.closeEditTreatmentModal = function() {
	const modal = document.getElementById('edit-treatment-modal');
	if (modal) {
		modal.style.display = 'none';
		document.body.style.overflow = '';
	}
};

// Función para mostrar el modal de reseta
window.showResetaModal = function(treatmentId) {
	const modal = document.getElementById('reseta-modal');
	const content = document.getElementById('reseta-modal-content');
	
	if (!modal || !content) {
		console.error('No se encontró el modal de reseta');
		return;
	}
	
	// Mostrar el modal primero
	modal.style.display = 'flex';
	document.body.style.overflow = 'hidden';
	
	// Cargar el contenido de la reseta
	loadResetaContent(treatmentId);
};

// Función para cargar el contenido de la reseta
function loadResetaContent(treatmentId) {
	const content = document.getElementById('reseta-modal-content');
	const patientId = '{{ $patient->id }}';
	
	// Mostrar loading
	content.innerHTML = '<div style="text-align: center; padding: 40px;"><p>Cargando reseta...</p></div>';
	
	// Hacer petición para obtener los datos del tratamiento
	fetch(`/terapeuta/pacientes/${patientId}/treatment/${treatmentId}/reseta?ajax=1`, {
		method: 'GET',
		headers: {
			'X-Requested-With': 'XMLHttpRequest',
			'Accept': 'text/html',
		}
	})
	.then(response => {
		if (!response.ok) {
			throw new Error('Error al cargar la reseta');
		}
		return response.text();
	})
	.then(html => {
		content.innerHTML = html;
	})
	.catch(error => {
		console.error('Error:', error);
		content.innerHTML = '<div style="text-align: center; padding: 40px; color: #dc3545;"><p>Error al cargar la reseta. Por favor, intenta nuevamente.</p></div>';
	});
}

// Función para cerrar el modal
window.closeResetaModal = function() {
	const modal = document.getElementById('reseta-modal');
	if (modal) {
		modal.style.display = 'none';
		document.body.style.overflow = '';
	}
};

// Función para imprimir la reseta
window.printReseta = function() {
	const modal = document.getElementById('reseta-modal');
	const content = document.getElementById('reseta-modal-content');
	
	if (!modal || !content) {
		console.error('Modal de reseta o contenido no encontrado');
		alert('Error: No se puede imprimir. El contenido no está disponible.');
		return;
	}
	
	// Verificar que el contenido tenga algo que imprimir
	if (!content.innerHTML || content.innerHTML.trim() === '' || content.innerHTML.includes('Cargando')) {
		alert('Error: El contenido de la reseta no está cargado. Por favor, espera un momento e intenta nuevamente.');
		return;
	}
	
	// Asegurar que el modal sea visible
	modal.style.display = 'flex';
	
	// Esperar un momento para que el navegador renderice
	setTimeout(() => {
		// Imprimir
		window.print();
	}, 100);
};

// Cerrar modal al hacer clic fuera de él
document.addEventListener('click', function(e) {
	const modal = document.getElementById('reseta-modal');
	if (modal && e.target === modal) {
		window.closeResetaModal();
	}
});

// Inicializar el formulario de tratamiento cuando el DOM esté listo
function initializeTreatmentForm() {
	// Formulario de edición de tratamiento en el modal
	const formEditModal = document.getElementById('form-edit-tratamiento-modal');
	if (formEditModal) {
		formEditModal.addEventListener('submit', function(e) {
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
					window.closeEditTreatmentModal();
					// Recargar la vista del paciente
					if (typeof window.loadContentFromServer === 'function') {
						const patientId = this.action.match(/\/pacientes\/(\d+)/)?.[1];
						if (patientId) {
							window.loadContentFromServer(`/terapeuta/pacientes/${patientId}?ajax=1`);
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
				alert('Error al guardar el tratamiento. Intenta nuevamente.');
				if (submitButton) {
					submitButton.disabled = false;
					submitButton.textContent = originalText;
				}
			});
		});
	}
	
	// Formulario de nuevo tratamiento en el modal
	const formNuevoModal = document.getElementById('form-nuevo-tratamiento-modal');
	if (formNuevoModal) {
		formNuevoModal.addEventListener('submit', function(e) {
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
					window.closeNewTreatmentModal();
					// Recargar la vista del paciente
					if (typeof window.loadContentFromServer === 'function') {
						const patientId = this.action.match(/\/pacientes\/(\d+)/)?.[1];
						if (patientId) {
							window.loadContentFromServer(`/terapeuta/pacientes/${patientId}?ajax=1`);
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
				alert('Error al crear el tratamiento. Intenta nuevamente.');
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
	document.addEventListener('DOMContentLoaded', initializeTreatmentForm);
} else {
	initializeTreatmentForm();
}
</script>

