<div class="contenedor-consultar-unificado">
	@if(session('success'))
		<div id="statusMessage" class="alert alert-success">{{ session('success') }}</div>
	@endif

	@if(session('error'))
		<div class="alert alert-error">{{ session('error') }}</div>
	@endif

	<!-- Contenido de Pacientes -->
	@if($activeTab === 'pacientes')
	<div id="tab-pacientes" class="tab-pane active">
			<h2 class="titulo-seccion">Consultar Pacientes</h2>

			<div class="search-box-container">
				<div class="search-box">
					<i class="fa-solid fa-search search-box-icon" onclick="submitSearch('pacientes')"></i>
					<input 
						type="text" 
						name="q" 
						value="{{ $query ?? '' }}" 
						placeholder="Buscar por nombre o ID" 
						class="search-box-input"
						id="search-input-pacientes"
						oninput="handleSearchInput('pacientes', this.value)"
						onkeypress="if(event.key === 'Enter') { event.preventDefault(); submitSearch('pacientes'); }"
					>
					<button type="button" class="search-box-clear" id="clear-btn-pacientes" onclick="clearSearch('pacientes')" style="display: {{ (isset($query) && $query !== '') ? 'block' : 'none' }};">
						<i class="fa-solid fa-times"></i>
					</button>
				</div>
			</div>

			@if(isset($patients) && $patients->count() > 0)
				<div class="table-container">
					<table class="patients-table">
						<thead>
							<tr>
								<th>ID</th>
								<th>Nombre</th>
								<th>Estado</th>
								<th>Responsable</th>
								<th>Tratamiento</th>
								<th>Acciones</th>
							</tr>
						</thead>
						<tbody>
							@foreach($patients as $patient)
							<tr>
								<td>#{{ $patient->id }}</td>
								<td>{{ $patient->full_name ?? $patient->name ?? 'N/A' }}</td>
								<td>
									<span class="badge badge-{{ str_replace('_', '-', $patient->status ?? $patient->state ?? 'active') }}">
										{{ ucfirst(str_replace('_', ' ', $patient->status ?? $patient->state ?? 'active')) }}
									</span>
								</td>
								<td>
									@php
										try {
											$responsableName = ($patient->responsable && $patient->responsable->user) 
												? $patient->responsable->user->name 
												: 'Sin responsable';
										} catch (\Exception $e) {
											$responsableName = 'Sin responsable';
										}
									@endphp
									{{ $responsableName }}
								</td>
								<td>{{ $patient->treatment ? $patient->treatment->name : 'Sin tratamiento' }}</td>
								<td>
									<form action="{{ route('visitante.pacientes.guardar', $patient->id) }}" method="POST" style="display: inline;">
										@csrf
										<input type="hidden" name="patient_id" value="{{ $patient->id }}">
										<button type="submit" class="btn-save">
											Guardar
										</button>
									</form>
								</td>
							</tr>
							@endforeach
						</tbody>
					</table>
				</div>
			@elseif(isset($query) && $query !== '')
				<div class="table-container">
					<table class="patients-table">
						<thead>
							<tr>
								<th>ID</th>
								<th>Nombre</th>
								<th>Estado</th>
								<th>Responsable</th>
								<th>Tratamiento</th>
								<th>Acciones</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td colspan="6" style="text-align: center; padding: 20px;">
									<p>No se encontraron pacientes con "{{ $query }}".</p>
								</td>
							</tr>
						</tbody>
					</table>
				</div>
			@else
				<div class="table-container">
					<table class="patients-table">
						<thead>
							<tr>
								<th>ID</th>
								<th>Nombre</th>
								<th>Estado</th>
								<th>Responsable</th>
								<th>Tratamiento</th>
								<th>Acciones</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td colspan="6" style="text-align: center; padding: 20px;">
									<p>Ingresa un ID o nombre para buscar pacientes.</p>
								</td>
							</tr>
						</tbody>
					</table>
				</div>
			@endif
	</div>
	@endif

	<!-- Contenido de Terapeutas -->
	@if($activeTab === 'terapeutas')
	<div id="tab-terapeutas" class="tab-pane active">
			<h2 class="titulo-seccion">Consultar Terapeutas</h2>

			<div class="search-box-container">
				<div class="search-box">
					<i class="fa-solid fa-search search-box-icon" onclick="submitSearch('terapeutas')"></i>
					<input 
						type="text" 
						name="q" 
						value="{{ $terapeutaQuery ?? '' }}" 
						placeholder="Buscar por nombre" 
						class="search-box-input"
						id="search-input-terapeutas"
						oninput="handleSearchInput('terapeutas', this.value)"
						onkeypress="if(event.key === 'Enter') { event.preventDefault(); submitSearch('terapeutas'); }"
					>
					<button type="button" class="search-box-clear" id="clear-btn-terapeutas" onclick="clearSearch('terapeutas')" style="display: {{ (isset($terapeutaQuery) && $terapeutaQuery !== '') ? 'block' : 'none' }};">
						<i class="fa-solid fa-times"></i>
					</button>
				</div>
			</div>

			@if(isset($especialistas) && $especialistas->count() > 0)
				<div class="table-container">
					<table class="therapists-table">
						<thead>
							<tr>
								<th>Foto</th>
								<th>Nombre</th>
								<th>Especialidad</th>
								<th>Acciones</th>
							</tr>
						</thead>
						<tbody>
							@foreach($especialistas as $especialista)
							<tr>
								<td>
									<div class="therapist-photo-table">
									@if($especialista->profile_image)
										<img src="{{ $especialista->profile_photo_url ?? asset('storage/'.$especialista->profile_image) }}" alt="{{ $especialista->name }}">
									@else
											<i class="fa-solid fa-user"></i>
										@endif
									</div>
								</td>
								<td>{{ $especialista->name }}</td>
								<td>{{ $especialista->employee->specialty ?? 'N/A' }}</td>
								<td>
									<a href="#" class="btn-contact-purple" data-terapeuta-id="{{ $especialista->id }}" onclick="contactarTerapeuta(event, {{ $especialista->id }})">
										<i class="fa-solid fa-comments"></i> Contactar
									</a>
								</td>
							</tr>
							@endforeach
						</tbody>
					</table>
				</div>
			@elseif(isset($terapeutaQuery) && $terapeutaQuery !== '')
				<div class="empty-state">
					<p>No se encontraron terapeutas con "{{ $terapeutaQuery }}".</p>
				</div>
			@else
				<div class="empty-state">
					<p>Ingresa un nombre para buscar terapeutas.</p>
				</div>
			@endif
	</div>
	@endif
</div>

<script>
// Ocultar mensaje de éxito después de 3 segundos
document.addEventListener('DOMContentLoaded', function() {
	const statusMessage = document.getElementById('statusMessage');
	if (statusMessage) {
		setTimeout(function() {
			statusMessage.style.transition = 'opacity 0.5s';
			statusMessage.style.opacity = '0';
			setTimeout(function() {
				statusMessage.remove();
			}, 500);
		}, 3000);
	}
	
	// Suprimir errores de play()/pause() que pueden venir de extensiones del navegador
	window.addEventListener('error', function(e) {
		if (e.message && e.message.includes('play') && e.message.includes('pause')) {
			e.preventDefault();
			return false;
		}
	}, true);
	
	// También manejar promesas rechazadas
	window.addEventListener('unhandledrejection', function(e) {
		if (e.reason && e.reason.name === 'AbortError' && e.reason.message && e.reason.message.includes('play')) {
			e.preventDefault();
		}
	});
});
</script>

