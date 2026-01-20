<div class="contenedor-pacientes-inactivos">
	<h1 class="titulo-pacientes titulo2">Lista de Pacientes Dados de Baja</h1>
	<div class="acciones-tabla-pacientes">
		<div class="contenedor-buscar-pacientes">
			<div class="buscar-pacientes">
				<button class="buscar-paciente-button">
					<i class="fa-solid fa-search buscar-paciente-icon"></i>
				</button>
				<input type="text" class="buscar-paciente-input" placeholder="Buscar">
				<button class="buscar-paciente-cancel">
					<i class="fa-solid fa-times buscar-paciente-icon"></i>
				</button>
			</div>
		</div>
		
		<div class="descargar-lista-pacientes">
			<button class="descargar-lista-pacientes-button">
				<i class="fa-solid fa-download descargar-pacientes-icon"></i>
				Descargar Lista actual
			</button>
		</div>
	</div>
	
	@if($patients->count() > 0)
		<table class="tabla-pacientes">
			<thead class="tabla-head-pacientes">
				<tr class="fila-head-pacientes">
					<th class="col-id">ID</th>
					<th class="col-nombre">Nombre</th>
					<th class="col-diagnostico">Diagnóstico</th>
					<th class="col-tratamiento">Tratamiento</th>
					<th class="col-acciones">Acciones</th>
				</tr>
			</thead>
			<tbody class="tabla-body-pacientes ultimo-td">
				@foreach($patients as $patient)
				<tr class="fila-body-pacientes">
					<td class="id-paciente">{{ $patient->patient_code ?? $patient->id }}</td>
					<td class="nombre-paciente">{{ $patient->full_name ?? $patient->name }}</td>
					<td class="diagnostico-paciente">
						@php
							try {
								$medicalRecord = $patient->medicalRecord;
								if ($medicalRecord && $medicalRecord->admission_reason) {
									$admissionReason = strlen($medicalRecord->admission_reason) > 50 
										? substr($medicalRecord->admission_reason, 0, 50) . '...' 
										: $medicalRecord->admission_reason;
								} else {
									$admissionReason = 'Sin diagnóstico';
								}
							} catch (\Exception $e) {
								$admissionReason = 'Sin diagnóstico';
							}
						@endphp
						{{ $admissionReason }}
					</td>
					<td class="tratamiento-paciente">
						@if($patient->treatment)
							{{ $patient->treatment->treatment_name ?? $patient->treatment->name ?? 'Sin tratamiento' }}
						@else
							Sin tratamiento
						@endif
					</td>
					<td class="acciones-paciente">
						<button class="boton-ver-paciente" data-patient-id="{{ $patient->id }}">Ver</button>
						<button class="boton-descargar-paciente" data-patient-id="{{ $patient->id }}">Descargar</button>
						<button class="boton-alta-paciente" data-patient-id="{{ $patient->id }}">Alta</button>
					</td>
				</tr>
				@endforeach
			</tbody>
		</table>
	@else
		<div class="empty-state">
			<p>No hay pacientes dados de baja.</p>
		</div>
	@endif
</div>

