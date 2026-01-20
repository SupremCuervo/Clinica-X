<div class="contenedor-actividad">
	<h1 class="titulo-actividad titulo2">Actividad Actual del Sistema</h1>
	<p class="texto3 descripcion-actividad">Registro de actividades recientes realizadas en el sistema. Puedes filtrar por usuario, acción o fecha.</p>
	
	<!-- Filtros -->
	<div class="filtros-actividad">
		<div class="filtro-item">
			<label for="filtro-usuario" class="texto-agregar-informacion">Usuario:</label>
			<select id="filtro-usuario" class="input-agregar-informacion">
				<option value="">Todos los usuarios</option>
				@foreach($users as $user)
					<option value="{{ $user->id }}" {{ $filters['user_id'] == $user->id ? 'selected' : '' }}>
						{{ $user->name }} ({{ $user->email }})
					</option>
				@endforeach
			</select>
		</div>
		
		<div class="filtro-item">
			<label for="filtro-accion" class="texto-agregar-informacion">Acción:</label>
			<select id="filtro-accion" class="input-agregar-informacion">
				<option value="">Todas las acciones</option>
				@foreach($actions as $action)
					<option value="{{ $action }}" {{ $filters['action'] == $action ? 'selected' : '' }}>
						{{ $action }}
					</option>
				@endforeach
			</select>
		</div>
		
		<div class="filtro-item">
			<label for="filtro-fecha-desde" class="texto-agregar-informacion">Desde:</label>
			<input type="date" id="filtro-fecha-desde" class="input-agregar-informacion" value="{{ $filters['date_from'] ?? '' }}">
		</div>
		
		<div class="filtro-item">
			<label for="filtro-fecha-hasta" class="texto-agregar-informacion">Hasta:</label>
			<input type="date" id="filtro-fecha-hasta" class="input-agregar-informacion" value="{{ $filters['date_to'] ?? '' }}">
		</div>
		
		<div class="filtro-item">
			<label for="filtro-limit" class="texto-agregar-informacion">Mostrar:</label>
			<select id="filtro-limit" class="input-agregar-informacion">
				<option value="25" {{ $filters['limit'] == 25 ? 'selected' : '' }}>25 registros</option>
				<option value="50" {{ $filters['limit'] == 50 ? 'selected' : '' }}>50 registros</option>
				<option value="100" {{ $filters['limit'] == 100 ? 'selected' : '' }}>100 registros</option>
				<option value="200" {{ $filters['limit'] == 200 ? 'selected' : '' }}>200 registros</option>
			</select>
		</div>
		
		<div class="filtro-item filtro-botones">
			<button type="button" class="boton-filtrar" onclick="aplicarFiltros()">
				<i class="fa-solid fa-filter"></i> Filtrar
			</button>
			<button type="button" class="boton-limpiar" onclick="limpiarFiltros()">
				<i class="fa-solid fa-times"></i> Limpiar
			</button>
		</div>
	</div>
	
	<!-- Tabla de actividades -->
	<div class="tabla-actividad-container">
		@if($activities->count() > 0)
			<table class="tabla-actividad">
				<thead>
					<tr>
						<th>Fecha y Hora</th>
						<th>Usuario</th>
						<th>Acción</th>
						<th>Descripción</th>
						<th>Modelo</th>
						<th>IP</th>
					</tr>
				</thead>
				<tbody>
					@foreach($activities as $activity)
						<tr>
							<td class="fecha-actividad">
								{{ $activity->created_at->format('d/m/Y H:i:s') }}
							</td>
							<td class="usuario-actividad">
								@if($activity->user)
									<strong>{{ $activity->user->name }}</strong>
									<br>
									<small class="email-usuario">{{ $activity->user->email }}</small>
								@else
									<span class="sin-usuario">Sistema</span>
								@endif
							</td>
							<td class="accion-actividad">
								<span class="badge-accion badge-{{ strtolower(str_replace(' ', '-', $activity->action)) }}">
									{{ $activity->action }}
								</span>
							</td>
							<td class="descripcion-actividad">
								{{ $activity->description ?? 'Sin descripción' }}
							</td>
							<td class="modelo-actividad">
								@if($activity->model_type)
									<small>{{ class_basename($activity->model_type) }}</small>
									@if($activity->model_id)
										<br>
										<small class="id-modelo">ID: {{ $activity->model_id }}</small>
									@endif
								@else
									<span class="sin-modelo">-</span>
								@endif
							</td>
							<td class="ip-actividad">
								<small>{{ $activity->ip_address ?? '-' }}</small>
							</td>
						</tr>
					@endforeach
				</tbody>
			</table>
		@else
			<div class="sin-actividades">
				<p class="texto3">No se encontraron actividades con los filtros seleccionados.</p>
			</div>
		@endif
	</div>
</div>

<style>
.contenedor-actividad {
	padding: 20px;
	max-width: 1400px;
	margin: 0 auto;
}

.titulo-actividad {
	font-size: 32px;
	font-weight: bold;
	color: #192a38;
	margin-bottom: 10px;
}

.descripcion-actividad {
	color: #666;
	margin-bottom: 30px;
}

.filtros-actividad {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
	gap: 15px;
	margin-bottom: 30px;
	padding: 20px;
	background: #f8f9fa;
	border-radius: 8px;
}

.filtro-item {
	display: flex;
	flex-direction: column;
	gap: 5px;
}

.filtro-botones {
	flex-direction: row;
	gap: 10px;
	justify-content: flex-end;
	align-items: flex-end;
}

.boton-filtrar,
.boton-limpiar {
	padding: 10px 20px;
	border: none;
	border-radius: 5px;
	cursor: pointer;
	font-size: 14px;
	transition: all 0.3s;
}

.boton-filtrar {
	background: #4285F4;
	color: white;
}

.boton-filtrar:hover {
	background: #357ae8;
}

.boton-limpiar {
	background: #dc3545;
	color: white;
}

.boton-limpiar:hover {
	background: #c82333;
}

.tabla-actividad-container {
	background: white;
	border-radius: 8px;
	overflow: hidden;
	box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.tabla-actividad {
	width: 100%;
	border-collapse: collapse;
}

.tabla-actividad thead {
	background: #192a38;
	color: white;
}

.tabla-actividad th {
	padding: 15px;
	text-align: left;
	font-weight: 600;
	font-size: 14px;
}

.tabla-actividad td {
	padding: 12px 15px;
	border-bottom: 1px solid #e0e0e0;
	font-size: 14px;
}

.tabla-actividad tbody tr:hover {
	background: #f8f9fa;
}

.fecha-actividad {
	color: #666;
	white-space: nowrap;
}

.usuario-actividad {
	min-width: 150px;
}

.email-usuario {
	color: #999;
	font-size: 12px;
}

.sin-usuario {
	color: #999;
	font-style: italic;
}

.accion-actividad {
	min-width: 120px;
}

.badge-accion {
	display: inline-block;
	padding: 4px 10px;
	border-radius: 12px;
	font-size: 12px;
	font-weight: 600;
	background: #e3f2fd;
	color: #1976d2;
}

.descripcion-actividad {
	max-width: 300px;
	word-wrap: break-word;
}

.modelo-actividad {
	min-width: 100px;
}

.id-modelo {
	color: #999;
}

.sin-modelo {
	color: #999;
	font-style: italic;
}

.ip-actividad {
	color: #999;
	font-size: 12px;
}

.sin-actividades {
	padding: 40px;
	text-align: center;
	color: #999;
}

@media (max-width: 768px) {
	.filtros-actividad {
		grid-template-columns: 1fr;
	}
	
	.tabla-actividad {
		font-size: 12px;
	}
	
	.tabla-actividad th,
	.tabla-actividad td {
		padding: 8px;
	}
}
</style>

<script>
function aplicarFiltros() {
	const userId = document.getElementById('filtro-usuario').value;
	const action = document.getElementById('filtro-accion').value;
	const dateFrom = document.getElementById('filtro-fecha-desde').value;
	const dateTo = document.getElementById('filtro-fecha-hasta').value;
	const limit = document.getElementById('filtro-limit').value;
	
	const params = new URLSearchParams();
	if (userId) params.append('user_id', userId);
	if (action) params.append('action', action);
	if (dateFrom) params.append('date_from', dateFrom);
	if (dateTo) params.append('date_to', dateTo);
	if (limit) params.append('limit', limit);
	params.append('ajax', '1');
	
	const url = '/admin/actividad?' + params.toString();
	
	if (window.loadContentFromServer && typeof window.loadContentFromServer === 'function') {
		window.loadContentFromServer(url);
	} else {
		window.location.href = url;
	}
}

function limpiarFiltros() {
	document.getElementById('filtro-usuario').value = '';
	document.getElementById('filtro-accion').value = '';
	document.getElementById('filtro-fecha-desde').value = '';
	document.getElementById('filtro-fecha-hasta').value = '';
	document.getElementById('filtro-limit').value = '50';
	
	// Aplicar filtros vacíos para recargar
	aplicarFiltros();
}

// Permitir filtrar con Enter en los inputs
document.addEventListener('DOMContentLoaded', function() {
	const inputs = document.querySelectorAll('#filtro-usuario, #filtro-accion, #filtro-fecha-desde, #filtro-fecha-hasta, #filtro-limit');
	inputs.forEach(input => {
		input.addEventListener('change', aplicarFiltros);
	});
});
</script>

