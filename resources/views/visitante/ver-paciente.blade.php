<div class="patient-detail">
	<div class="patient-detail-header">
		<h2 class="patient-detail-title">Información del Paciente</h2>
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
				<strong>Sexo:</strong> 
				@if($patient->gender === 'male')
					Masculino
				@elseif($patient->gender === 'female')
					Femenino
				@elseif($patient->gender === 'other')
					Otro
				@else
					{{ $patient->gender ?? 'N/A' }}
				@endif
			</div>
			<div class="patient-detail-item">
				<strong>Estado:</strong> 
				<span class="badge badge-{{ $patient->status ?? 'active' }}">
					@if($patient->status === 'active')
						Activo
					@elseif($patient->status === 'inactive')
						Inactivo
					@elseif($patient->status === 'discharged')
						Alta
					@else
						{{ ucfirst($patient->status ?? 'Activo') }}
					@endif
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
				<strong>Tipo de Ingreso:</strong> 
				@if($patient->admission_type === 'voluntary')
					Voluntario
				@elseif($patient->admission_type === 'involuntary')
					Involuntario
				@else
					{{ $patient->admission_type ?? 'N/A' }}
				@endif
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
			@php
				$responsibles = null;
				try {
					$responsibles = $patient->responsibles;
				} catch (\Exception $e) {
					$responsibles = collect();
				}
			@endphp
			@if($responsibles && $responsibles->count() > 0)
				@foreach($responsibles as $responsable)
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
				@php
					$responsable = null;
					try {
						$responsable = $patient->responsable;
					} catch (\Exception $e) {
						$responsable = null;
					}
				@endphp
				@if($responsable && $responsable->user)
					<div class="patient-detail-item">
						<strong>Responsable:</strong> {{ $responsable->user->name ?? 'N/A' }}
					</div>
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
	@if($medicalRecord)
	<div class="patient-detail-section">
		<h3 class="patient-detail-section-title">Historia Clínica</h3>
		<div class="patient-detail-grid">
			<div class="patient-detail-item">
				<strong>Motivo de Ingreso:</strong> {{ $medicalRecord->admission_reason ?? 'N/A' }}
			</div>
			<div class="patient-detail-item">
				<strong>Enfermedades Crónicas:</strong> {{ $medicalRecord->chronic_diseases ?? 'N/A' }}
			</div>
			<div class="patient-detail-item">
				<strong>Cirugías Previas:</strong> {{ $medicalRecord->previous_surgeries ?? 'N/A' }}
			</div>
			<div class="patient-detail-item">
				<strong>Alergias:</strong> {{ $medicalRecord->allergies ?? 'N/A' }}
			</div>
			<div class="patient-detail-item">
				<strong>Medicamentos Actuales:</strong> {{ $medicalRecord->current_medications ?? 'N/A' }}
			</div>
			<div class="patient-detail-item">
				<strong>Antecedentes Psiquiátricos:</strong> {{ $medicalRecord->psychiatric_history ?? 'N/A' }}
			</div>
			<div class="patient-detail-item">
				<strong>Enfermedades Familiares:</strong> {{ $medicalRecord->family_diseases ?? 'N/A' }}
			</div>
		</div>
	</div>
	@endif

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
		
		$treatmentsCount = $allTreatments->count();
	@endphp
	
	@if($treatmentsCount > 0)
	<div class="patient-detail-section">
		<h3 class="patient-detail-section-title">
			Tratamiento{{ $treatmentsCount > 1 ? 's' : '' }}
			@if($treatmentsCount > 1)
				<span style="font-size: 14px; font-weight: normal; color: #666;">({{ $treatmentsCount }} tratamientos)</span>
			@endif
		</h3>
		@foreach($allTreatments as $treatment)
		<div class="treatment-item-visitante" style="margin-bottom: {{ !$loop->last ? '30px' : '0' }}; padding-bottom: {{ !$loop->last ? '20px' : '0' }}; border-bottom: {{ !$loop->last ? '2px solid #e0e0e0' : 'none' }};">
			@if($treatmentsCount > 1)
			<h4 style="font-size: 16px; color: #3E5C76; margin-bottom: 15px;">
				Tratamiento {{ $loop->iteration }}
				@php
					$statusLabel = match($treatment->status) {
						'active' => 'Activo',
						'completed' => 'Completado',
						'cancelled' => 'Cancelado',
						default => ucfirst($treatment->status ?? 'N/A'),
					};
					$statusClass = $treatment->status ?? 'active';
				@endphp
				<span class="badge badge-{{ $statusClass }}" style="margin-left: 10px;">{{ $statusLabel }}</span>
			</h4>
			@endif
			<div class="patient-detail-grid">
				<div class="patient-detail-item">
					<strong>Nombre del Tratamiento:</strong> {{ $treatment->treatment_name ?? $treatment->name ?? 'N/A' }}
				</div>
				@if($treatment->diagnosis)
				<div class="patient-detail-item">
					<strong>Diagnóstico:</strong> {{ $treatment->diagnosis }}
				</div>
				@endif
				@if($treatment->description)
				<div class="patient-detail-item full-width">
					<strong>Descripción:</strong> {{ $treatment->description }}
				</div>
				@endif
				@if($treatment->start_date)
				<div class="patient-detail-item">
					<strong>Fecha de Inicio:</strong> {{ $treatment->start_date->format('d/m/Y') }}
				</div>
				@endif
				@if($treatment->end_date)
				<div class="patient-detail-item">
					<strong>Fecha de Fin:</strong> {{ $treatment->end_date->format('d/m/Y') }}
				</div>
				@endif
				@if($treatmentsCount === 1 && $treatment->status)
				<div class="patient-detail-item">
					<strong>Estado del Tratamiento:</strong> 
					@php
						$statusLabel = match($treatment->status) {
							'active' => 'Activo',
							'completed' => 'Completado',
							'cancelled' => 'Cancelado',
							default => ucfirst($treatment->status ?? 'N/A'),
						};
						$statusClass = $treatment->status ?? 'active';
					@endphp
					<span class="badge badge-{{ $statusClass }}">{{ $statusLabel }}</span>
				</div>
				@endif
			</div>
		</div>
		@endforeach
	</div>
	@else
	<div class="patient-detail-section">
		<h3 class="patient-detail-section-title">Tratamiento</h3>
		<div class="patient-detail-item">
			<strong>No hay tratamiento asignado</strong>
		</div>
	</div>
	@endif

	@php
		$hasMedicalHistories = false;
		$medicalHistories = collect();
		try {
			// Forzar la carga de medicalHistories si no está cargado
			if (! $patient->relationLoaded('medicalHistories')) {
				if (\Illuminate\Support\Facades\Schema::hasTable('medical_histories')) {
					// Cargar la relación con eager loading incluyendo especialista
					$patient->load(['medicalHistories' => function ($query) {
						$query->orderBy('date', 'desc')->orderBy('created_at', 'desc');
					}, 'medicalHistories.especialista']);
				}
			}
			
			// Obtener medicalHistories
			$medicalHistories = $patient->medicalHistories ?? collect();
			
			// Si es una relación de Eloquent, convertir a colección
			if ($medicalHistories instanceof \Illuminate\Database\Eloquent\Collection) {
				$medicalHistories = $medicalHistories;
			} elseif (! ($medicalHistories instanceof \Illuminate\Support\Collection)) {
				$medicalHistories = collect($medicalHistories);
			}
			
			// Verificar que tenga elementos
			$hasMedicalHistories = $medicalHistories->count() > 0;
		} catch (\Exception $e) {
			\Log::error('Error al cargar medicalHistories en vista visitante: '.$e->getMessage());
			$hasMedicalHistories = false;
			$medicalHistories = collect();
		}
		
		// Si no hay medicalHistories pero sí hay treatments, usar treatments como historial
		if (!$hasMedicalHistories && $treatmentsCount > 0) {
			$hasMedicalHistories = true;
			// Convertir treatments a formato similar a medicalHistories para mostrar
			$medicalHistories = $allTreatments->map(function($treatment) {
				return (object)[
					'date' => $treatment->start_date,
					'description' => ($treatment->diagnosis ? 'Diagnóstico: ' . $treatment->diagnosis . '. ' : '') . ($treatment->description ?? 'Sin descripción'),
					'consultation_type' => 'Tratamiento',
					'especialista' => $treatment->employee->user ?? null,
				];
			});
		}
	@endphp
	@if($hasMedicalHistories)
	<div class="patient-detail-section">
		<h3 class="patient-detail-section-title">Historial Médico</h3>
		<div class="patient-history-list">
			@foreach($medicalHistories as $history)
			<div class="patient-history-item">
				<div class="patient-history-header">
					<strong>
						@if(isset($history->date) && $history->date)
							{{ $history->date->format('d/m/Y') }}
						@else
							Fecha no disponible
						@endif
					</strong>
					@if(isset($history->especialista) && $history->especialista)
						<span class="patient-history-doctor">Por: {{ $history->especialista->name ?? 'N/A' }}</span>
					@endif
					@if(isset($history->consultation_type) && $history->consultation_type)
						<span class="patient-history-type">{{ $history->consultation_type }}</span>
					@endif
				</div>
				<div class="patient-history-description">
					{{ $history->description ?? 'Sin descripción' }}
				</div>
			</div>
			@endforeach
		</div>
	</div>
	@else
	<div class="patient-detail-section">
		<h3 class="patient-detail-section-title">Historial Médico</h3>
		<div class="patient-detail-item">
			<strong>No hay historial médico registrado</strong>
			@if(config('app.debug'))
				<br><small style="color: #999;">
					Debug: Patient ID: {{ $patient->id }}, 
					Loaded: {{ $patient->relationLoaded('medicalHistories') ? 'Yes' : 'No' }}, 
					Count: {{ $patient->medicalHistories->count() ?? 0 }}
				</small>
			@endif
		</div>
	</div>
	@endif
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
	background: #4285F4;
	color: white;
}

.boton-regresar-paciente:hover {
	background: #357ae8;
	transform: scale(1.05);
	box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.boton-regresar-paciente i {
	font-size: 14px;
}
</style>
