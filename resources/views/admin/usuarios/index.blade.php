<div class="contenedor-usuarios">
	<h1 class="titulo-usuarios titulo2">Lista de Usuarios</h1>
	
	<!-- Tabs para roles -->
	<div class="usuarios-tabs">
		<button class="usuarios-tab {{ $activeRole === 'all' ? 'active' : '' }}" data-role="all">
			Todos
		</button>
		<button class="usuarios-tab {{ $activeRole === 'admin' ? 'active' : '' }}" data-role="admin">
			Administradores
		</button>
		<button class="usuarios-tab {{ $activeRole === 'employee' ? 'active' : '' }}" data-role="employee">
			Terapeutas
		</button>
		<button class="usuarios-tab {{ $activeRole === 'user' ? 'active' : '' }}" data-role="user">
			Visitantes
		</button>
	</div>
	
	<div class="acciones-tabla-usuarios">
		<div class="contenedor-buscar-usuarios">
			<div class="buscar-usuarios">
				<button class="buscar-usuario-button">
					<i class="fa-solid fa-search buscar-usuario-icon"></i>
				</button>
				<input type="text" class="buscar-usuario-input" placeholder="Buscar" value="{{ $search ?? '' }}">
				<button class="buscar-usuario-cancel">
					<i class="fa-solid fa-times buscar-usuario-icon"></i>
				</button>
			</div>
		</div>
		
		<div class="descargar-lista-usuarios">
			<button class="descargar-lista-usuarios-button" data-role="{{ $activeRole ?? 'all' }}">
				<i class="fa-solid fa-download descargar-usuarios-icon"></i>
				Descargar Lista actual
			</button>
		</div>
	</div>
	
	<div class="tabla-usuarios-container" data-active-role="{{ $activeRole ?? 'all' }}">
		@include('admin.usuarios.tabla', ['users' => $users, 'role' => $activeRole ?? 'all'])
	</div>
</div>

<style>
.usuarios-tabs {
	display: flex;
	gap: 10px;
	margin-bottom: 20px;
	border-bottom: 2px solid #e0e0e0;
	padding-bottom: 10px;
}

.usuarios-tab {
	padding: 10px 20px;
	font-size: 16px;
	font-weight: 500;
	background: transparent;
	border: none;
	border-bottom: 3px solid transparent;
	cursor: pointer;
	color: #666;
	transition: all 0.3s;
}

.usuarios-tab:hover {
	color: #2563eb;
	background: #f0f4ff;
	border-radius: 5px 5px 0 0;
}

.usuarios-tab.active {
	color: #2563eb;
	border-bottom-color: #2563eb;
	font-weight: bold;
}

.tabla-usuarios-container {
	margin-top: 20px;
}
</style>

