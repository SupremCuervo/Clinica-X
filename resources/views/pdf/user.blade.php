<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Información del Usuario - {{ $user->name }}</title>
	<link rel="stylesheet" href="{{ asset('css/font-awesome/css/all.min.css') }}">
	<style>
		* {
			margin: 0;
			padding: 0;
			box-sizing: border-box;
		}
		body {
			font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
			margin: 15px;
			font-size: 11px;
			line-height: 1.5;
			color: #2c3e50;
			background: #fff;
		}
		.header {
			text-align: center;
			margin-bottom: 25px;
			border-bottom: 3px solid #2563eb;
			padding-bottom: 18px;
		}
		.header h1 {
			font-size: 22px;
			color: #1e40af;
			margin-bottom: 8px;
			font-weight: 600;
			letter-spacing: 0.5px;
		}
		.header .clinic-info {
			font-size: 13px;
			color: #64748b;
			font-weight: 500;
		}
		.info-section {
			margin-bottom: 20px;
			page-break-inside: avoid;
		}
		.info-section h2 {
			font-size: 15px;
			color: #1e40af;
			margin-bottom: 12px;
			padding-bottom: 8px;
			border-bottom: 2px solid #2563eb;
			font-weight: 600;
			text-transform: uppercase;
			letter-spacing: 0.5px;
		}
		.info-grid {
			display: grid;
			grid-template-columns: repeat(3, 1fr);
			gap: 10px;
			margin-top: 12px;
		}
		.info-row {
			padding: 8px 10px;
			background: linear-gradient(to right, #f8fafc 0%, #ffffff 100%);
			border-left: 3px solid #2563eb;
			border-radius: 4px;
			font-size: 10px;
			box-shadow: 0 1px 3px rgba(0,0,0,0.05);
		}
		.label {
			font-weight: 600;
			color: #1e40af;
			display: block;
			margin-bottom: 4px;
			font-size: 9px;
			text-transform: uppercase;
			letter-spacing: 0.3px;
		}
		.value {
			font-size: 11px;
			color: #1f2937;
			display: inline-block;
			word-wrap: break-word;
		}
		.value strong {
			display: inline;
			font-weight: 600;
			color: #111827;
		}
		.badge {
			display: inline-block;
			padding: 4px 10px;
			border-radius: 12px;
			font-size: 10px;
			font-weight: 600;
			color: white;
		}
		.badge-active {
			background: #28a745;
		}
		.badge-inactive {
			background: #dc3545;
		}
		.badge-suspended {
			background: #ffc107;
			color: #333;
		}
		.full-width {
			grid-column: 1 / -1;
		}
		.print-button {
			position: fixed;
			top: 20px;
			right: 20px;
			background: #2563eb;
			color: white;
			border: none;
			padding: 12px 24px;
			border-radius: 6px;
			cursor: pointer;
			font-size: 14px;
			font-weight: 600;
			box-shadow: 0 4px 6px rgba(0,0,0,0.1);
			z-index: 1000;
		}
		.print-button:hover {
			background: #1e40af;
		}
		@media print {
			.print-button {
				display: none;
			}
		}
		.footer {
			margin-top: 30px;
			padding-top: 15px;
			border-top: 2px solid #e5e7eb;
			text-align: center;
			font-size: 10px;
			color: #6b7280;
		}
	</style>
</head>
<body>
	<button class="print-button no-print" onclick="window.print()">
		<i class="fa-solid fa-print"></i> Imprimir / Guardar como PDF
	</button>

	<div class="header">
		<h1>INFORMACIÓN DEL USUARIO</h1>
		<div class="clinic-info">
			<p><strong>{{ $location }}</strong></p>
			<p>Sistema de Gestión de Usuarios</p>
		</div>
	</div>

	<div class="info-section">
		<h2>Datos Personales</h2>
		<div class="info-grid">
			<div class="info-row">
				<span class="label">ID</span>
				<span class="value"><strong>#{{ $user->id }}</strong></span>
			</div>
			<div class="info-row">
				<span class="label">Nombre Completo</span>
				<span class="value"><strong>{{ $user->name ?? 'N/A' }}</strong></span>
			</div>
			<div class="info-row">
				<span class="label">Email</span>
				<span class="value">{{ $user->email ?? 'N/A' }}</span>
			</div>
			<div class="info-row">
				<span class="label">Teléfono</span>
				<span class="value">{{ $user->phone ?? 'N/A' }}</span>
			</div>
			<div class="info-row">
				<span class="label">Rol</span>
				<span class="value"><strong>{{ $user->role->label() }}</strong></span>
			</div>
			<div class="info-row">
				<span class="label">Estado</span>
				<span class="value">
					@php
						$statusLabel = match($user->status) {
							'active' => 'Activo',
							'inactive' => 'Inactivo',
							'suspended' => 'Suspendido',
							default => 'Activo',
						};
						$statusClass = $user->status ?? 'active';
					@endphp
					<span class="badge badge-{{ $statusClass }}">{{ $statusLabel }}</span>
				</span>
			</div>
			<div class="info-row">
				<span class="label">Fecha de Registro</span>
				<span class="value">{{ $user->created_at ? $user->created_at->format('d/m/Y H:i:s') : 'N/A' }}</span>
			</div>
		</div>
	</div>

	@if($user->employee)
	<div class="info-section">
		<h2>Información Profesional</h2>
		<div class="info-grid">
			<div class="info-row">
				<span class="label">Especialidad</span>
				<span class="value">{{ $user->employee->specialty ?? 'N/A' }}</span>
			</div>
			<div class="info-row">
				<span class="label">Cédula Profesional</span>
				<span class="value">{{ $user->employee->professional_license ?? 'N/A' }}</span>
			</div>
			<div class="info-row">
				<span class="label">RFC</span>
				<span class="value">{{ $user->employee->rfc ?? 'N/A' }}</span>
			</div>
			<div class="info-row">
				<span class="label">CURP</span>
				<span class="value">{{ $user->employee->curp ?? 'N/A' }}</span>
			</div>
			<div class="info-row">
				<span class="label">Grado Máximo de Estudios</span>
				<span class="value">{{ $user->employee->max_education_level ?? 'N/A' }}</span>
			</div>
			<div class="info-row">
				<span class="label">Año de Titulación</span>
				<span class="value">{{ $user->employee->graduation_year ?? 'N/A' }}</span>
			</div>
			<div class="info-row">
				<span class="label">Años de Experiencia</span>
				<span class="value">{{ $user->employee->years_of_experience ?? 'N/A' }}</span>
			</div>
			<div class="info-row">
				<span class="label">Número de Empleado</span>
				<span class="value">{{ $user->employee->employee_number ?? 'N/A' }}</span>
			</div>
			@if($user->employee->postgraduate_certifications)
			<div class="info-row full-width">
				<span class="label">Postgrados y Certificaciones</span>
				<span class="value">{{ $user->employee->postgraduate_certifications }}</span>
			</div>
			@endif
			@if($user->employee->specific_experience)
			<div class="info-row full-width">
				<span class="label">Experiencia Específica</span>
				<span class="value">{{ $user->employee->specific_experience }}</span>
			</div>
			@endif
			@if($user->employee->therapeutic_approach)
			<div class="info-row full-width">
				<span class="label">Enfoque Terapéutico</span>
				<span class="value">{{ $user->employee->therapeutic_approach }}</span>
			</div>
			@endif
			@if($user->employee->consultation_schedule)
			<div class="info-row">
				<span class="label">Horario de Consulta</span>
				<span class="value">{{ $user->employee->consultation_schedule }}</span>
			</div>
			@endif
			@if($user->employee->office_location)
			<div class="info-row">
				<span class="label">Ubicación de Consultorio</span>
				<span class="value">{{ $user->employee->office_location }}</span>
			</div>
			@endif
		</div>
	</div>
	@endif

	<div class="footer">
		<p>Generado el {{ $date }}</p>
		<p>{{ $location }}</p>
	</div>
</body>
</html>

