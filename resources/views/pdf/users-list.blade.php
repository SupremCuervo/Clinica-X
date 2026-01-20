<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Lista de Usuarios - {{ $roleLabel }}</title>
	<style>
		* {
			margin: 0;
			padding: 0;
			box-sizing: border-box;
		}
		body {
			font-family: 'Arial', 'Helvetica', sans-serif;
			font-size: 12px;
			line-height: 1.6;
			color: #333;
			padding: 20px;
		}
		.header {
			text-align: center;
			margin-bottom: 30px;
			border-bottom: 3px solid #2563eb;
			padding-bottom: 20px;
		}
		.header h1 {
			font-size: 24px;
			color: #1e40af;
			margin-bottom: 10px;
		}
		.header .clinic-info {
			font-size: 14px;
			color: #666;
			margin-top: 5px;
		}
		.meta-info {
			display: flex;
			justify-content: space-between;
			margin-bottom: 25px;
			padding: 15px;
			background-color: #f8fafc;
			border-left: 4px solid #2563eb;
		}
		.meta-info div {
			flex: 1;
		}
		.meta-info strong {
			color: #1e40af;
			display: block;
			margin-bottom: 5px;
		}
		table {
			width: 100%;
			border-collapse: collapse;
			margin-top: 20px;
			page-break-inside: auto;
		}
		thead {
			background-color: #1e40af;
			color: white;
		}
		th {
			padding: 12px 8px;
			text-align: left;
			font-weight: bold;
			font-size: 11px;
			border: 1px solid #1e3a8a;
		}
		tbody tr {
			page-break-inside: avoid;
			page-break-after: auto;
		}
		tbody tr:nth-child(even) {
			background-color: #f8fafc;
		}
		td {
			padding: 10px 8px;
			border: 1px solid #e5e7eb;
			font-size: 11px;
		}
		.badge {
			display: inline-block;
			padding: 4px 8px;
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
		Imprimir / Guardar como PDF
	</button>

	<div class="header">
		<h1>LISTA DE USUARIOS</h1>
		<div class="clinic-info">
			<p><strong>{{ App\Models\ClinicSetting::get('clinic_name', 'Clínica de Salud Mental') }}</strong></p>
			<p>{{ $roleLabel }}</p>
		</div>
	</div>

	<div class="meta-info">
		<div>
			<strong>Total de Usuarios:</strong> {{ $users->count() }}
		</div>
		<div>
			<strong>Fecha de Generación:</strong> {{ $date }}
		</div>
		<div>
			<strong>Ubicación:</strong> {{ $location }}
		</div>
	</div>

	@if($users->count() > 0)
	<table>
		<thead>
			<tr>
				<th>ID</th>
				<th>Nombre</th>
				<th>Email</th>
				<th>Teléfono</th>
				<th>Rol</th>
				<th>Estado</th>
				<th>Fecha de Registro</th>
			</tr>
		</thead>
		<tbody>
			@foreach($users as $user)
			<tr>
				<td>#{{ $user->id }}</td>
				<td>{{ $user->name }}</td>
				<td>{{ $user->email }}</td>
				<td>{{ $user->phone ?? 'N/A' }}</td>
				<td>{{ $user->role->label() }}</td>
				<td>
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
				</td>
				<td>{{ $user->created_at ? $user->created_at->format('d/m/Y') : 'N/A' }}</td>
			</tr>
			@endforeach
		</tbody>
	</table>
	@else
	<p>No hay usuarios registrados.</p>
	@endif

	<div class="footer">
		<p>Generado el {{ $date }}</p>
		<p>{{ $location }}</p>
	</div>
</body>
</html>

