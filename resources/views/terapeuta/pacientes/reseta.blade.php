<div class="reseta-clinica-title">{{ $clinicaNombre }}</div>

<div class="reseta-info-section">
	<div class="reseta-info-section-title">Información del Tratamiento</div>
	<div class="reseta-info-item">
		<span class="reseta-info-label">Nombre del Tratamiento:</span>
		<span class="reseta-info-value">{{ $treatment->treatment_name ?? 'N/A' }}</span>
	</div>
	@if($treatment->diagnosis)
	<div class="reseta-info-item">
		<span class="reseta-info-label">Diagnóstico:</span>
		<span class="reseta-info-value">{{ $treatment->diagnosis }}</span>
	</div>
	@endif
	@if($treatment->description)
	<div class="reseta-info-item">
		<span class="reseta-info-label">Descripción:</span>
		<span class="reseta-info-value">{{ $treatment->description }}</span>
	</div>
	@endif
	<div class="reseta-info-item">
		<span class="reseta-info-label">Fecha de Inicio:</span>
		<span class="reseta-info-value">{{ $treatment->start_date ? $treatment->start_date->format('d/m/Y') : 'N/A' }}</span>
	</div>
	@if($treatment->end_date)
	<div class="reseta-info-item">
		<span class="reseta-info-label">Fecha de Fin:</span>
		<span class="reseta-info-value">{{ $treatment->end_date->format('d/m/Y') }}</span>
	</div>
	@endif
	<div class="reseta-info-item">
		<span class="reseta-info-label">Estado:</span>
		<span class="reseta-info-value">
			@php
				$statusLabel = match($treatment->status) {
					'active' => 'Activo',
					'completed' => 'Completado',
					'cancelled' => 'Cancelado',
					default => ucfirst($treatment->status ?? 'N/A'),
				};
			@endphp
			{{ $statusLabel }}
		</span>
	</div>
	@if($treatment->notes)
	<div class="reseta-info-item">
		<span class="reseta-info-label">Notas:</span>
		<span class="reseta-info-value">{{ $treatment->notes }}</span>
	</div>
	@endif
	@if($treatment->employee && $treatment->employee->user)
	<div class="reseta-info-item">
		<span class="reseta-info-label">Atendido por:</span>
		<span class="reseta-info-value">{{ $treatment->employee->user->name ?? 'N/A' }}</span>
	</div>
	@endif
</div>

<div class="reseta-footer">
	<p>Fecha de emisión: {{ now()->format('d/m/Y') }}</p>
</div>

<style>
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

.reseta-footer {
	margin-top: 30px;
	padding-top: 20px;
	border-top: 2px solid #4285F4;
	text-align: center;
	color: #666;
	font-size: 14px;
}
</style>

