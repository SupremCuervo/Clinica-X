@if($users->count() > 0)
	<table class="tabla-usuarios">
		<thead class="tabla-head-usuarios">
			<tr class="fila-head-usuarios">
				<th class="col-id">ID</th>
				<th class="col-nombre">Usuario</th>
				<th class="col-diagnostico">Rol</th>
				<th class="col-tratamiento">Estado</th>
				<th class="col-acciones">Acciones</th>
			</tr>
		</thead>
		<tbody class="tabla-body-usuarios ultimo-td">
			@foreach($users as $user)
			<tr class="fila-body-usuarios">
				<td class="id-usuario">{{ $user->id }}</td>
				<td class="nombre-usuario">{{ $user->name }}</td>
				<td class="rol-usuario">{{ $user->role->label() }}</td>
				<td class="estado-usuario">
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
				<td class="acciones-usuario">
					<button class="boton-ver-usuario" data-user-id="{{ $user->id }}" title="Ver">
						<i class="fa-solid fa-eye"></i>
					</button>
					<button class="boton-descargar-usuario" data-user-id="{{ $user->id }}" title="Descargar">
						<i class="fa-solid fa-download"></i>
					</button>
					<button class="boton-desactivar-usuario {{ ($user->status ?? 'active') !== 'active' ? 'boton-activar-usuario' : '' }}" data-user-id="{{ $user->id }}" data-user-status="{{ $user->status }}" title="{{ ($user->status ?? 'active') === 'active' ? 'Desactivar' : 'Activar' }}">
						<i class="fa-solid {{ ($user->status ?? 'active') === 'active' ? 'fa-power-off' : 'fa-toggle-on' }}"></i>
					</button>
					<button class="boton-rol-usuario" data-user-id="{{ $user->id }}" data-user-role="{{ $user->role->value }}" title="Cambiar Rol">
						<i class="fa-solid fa-user-gear"></i>
					</button>
				</td>
			</tr>
			@endforeach
		</tbody>
	</table>
@else
	<div class="empty-state">
		<p>No hay usuarios registrados.</p>
	</div>
@endif

