<meta name="user-id" content="{{ auth()->id() ?? 0 }}">

<div class="contenedor-administrar-mensajes">
	<h2 class="titulo-administrar">Administrar Mensajes</h2>
	
	@if($conversationsData->count() > 0)
		<div class="lista-conversaciones-admin">
			@foreach($conversationsData as $item)
				<div class="item-conversacion-admin">
					<div class="info-usuario-conversacion">
						<div class="avatar-usuario-conversacion">
							@if($item['user']->profile_image && $item['user']->profile_photo_url)
								<img src="{{ $item['user']->profile_photo_url }}" alt="{{ $item['user']->name }}">
							@else
								<i class="fa-solid fa-user"></i>
							@endif
						</div>
						<div class="datos-usuario-conversacion">
							<div class="nombre-usuario-conversacion">{{ $item['user']->name }}</div>
							<div class="rol-usuario-conversacion">{{ $item['user_role'] }}</div>
						</div>
					</div>
					
					<div class="info-conversacion">
						<div class="flecha-conversacion">
							<i class="fa-solid fa-arrow-right"></i>
						</div>
						<div class="usuario-destino">
							@if($item['other_user'])
								<span class="nombre-destino">{{ $item['other_user']->name }}</span>
								<span class="rol-destino">({{ $item['other_user_role'] }})</span>
							@else
								<span class="nombre-destino">Usuario no disponible</span>
							@endif
						</div>
					</div>
					
					<div class="contador-mensajes">
						<div class="caja-mensajes">
							<span class="texto-mensajes">Mensajes</span>
							<span class="numero-mensajes">{{ $item['message_count'] }}</span>
						</div>
					</div>
					
					<div class="acciones-conversacion">
						<button 
							type="button" 
							class="btn-eliminar-conversacion" 
							onclick="eliminarConversacion({{ $item['conversation_id'] }}, this)"
							title="Eliminar conversación">
							<i class="fa-solid fa-trash"></i>
							<span>Eliminar</span>
						</button>
					</div>
				</div>
			@endforeach
		</div>
	@else
		<div class="empty-state-admin">
			<p>No hay conversaciones disponibles.</p>
		</div>
	@endif
</div>

<style>
.contenedor-administrar-mensajes {
	padding: 20px;
	height: 100%;
}

.titulo-administrar {
	font-size: 28px;
	font-weight: bold;
	color: #333;
	margin-bottom: 30px;
}

.lista-conversaciones-admin {
	display: flex;
	flex-direction: column;
	gap: 15px;
}

.item-conversacion-admin {
	background: white;
	border-radius: 12px;
	padding: 20px;
	box-shadow: 0 2px 8px rgba(0,0,0,0.1);
	display: flex;
	align-items: center;
	gap: 20px;
	transition: box-shadow 0.2s;
}

.item-conversacion-admin:hover {
	box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.info-usuario-conversacion {
	display: flex;
	align-items: center;
	gap: 15px;
	min-width: 200px;
}

.avatar-usuario-conversacion {
	width: 60px;
	height: 60px;
	border-radius: 50%;
	background: #e0e0e0;
	display: flex;
	align-items: center;
	justify-content: center;
	overflow: hidden;
	flex-shrink: 0;
}

.avatar-usuario-conversacion img {
	width: 100%;
	height: 100%;
	object-fit: cover;
}

.avatar-usuario-conversacion i {
	font-size: 28px;
	color: #666;
}

.datos-usuario-conversacion {
	flex: 1;
	min-width: 0;
}

.nombre-usuario-conversacion {
	font-size: 18px;
	font-weight: 600;
	color: #333;
	margin-bottom: 5px;
}

.rol-usuario-conversacion {
	font-size: 14px;
	color: #666;
}

.info-conversacion {
	display: flex;
	align-items: center;
	gap: 15px;
	flex: 1;
	min-width: 200px;
}

.flecha-conversacion {
	color: #4285F4;
	font-size: 20px;
	display: flex;
	align-items: center;
}

.usuario-destino {
	display: flex;
	flex-direction: column;
	gap: 3px;
}

.nombre-destino {
	font-size: 16px;
	font-weight: 500;
	color: #333;
}

.rol-destino {
	font-size: 13px;
	color: #666;
}

.contador-mensajes {
	display: flex;
	align-items: center;
	min-width: 120px;
}

.caja-mensajes {
	background: #f5f5f5;
	border: 2px solid #4285F4;
	border-radius: 8px;
	padding: 10px 15px;
	display: flex;
	flex-direction: column;
	align-items: center;
	gap: 5px;
	min-width: 100px;
}

.texto-mensajes {
	font-size: 12px;
	color: #666;
	font-weight: 500;
}

.numero-mensajes {
	font-size: 20px;
	font-weight: bold;
	color: #4285F4;
}

.acciones-conversacion {
	display: flex;
	align-items: center;
}

.btn-eliminar-conversacion {
	background: #dc3545;
	color: white;
	border: none;
	border-radius: 8px;
	padding: 10px 20px;
	cursor: pointer;
	display: flex;
	align-items: center;
	gap: 8px;
	font-size: 14px;
	font-weight: 500;
	transition: background 0.2s;
}

.btn-eliminar-conversacion:hover {
	background: #c82333;
}

.btn-eliminar-conversacion:disabled {
	background: #ccc;
	cursor: not-allowed;
}

.btn-eliminar-conversacion i {
	font-size: 16px;
}

.empty-state-admin {
	padding: 60px 20px;
	text-align: center;
	color: #666;
	font-size: 18px;
	background: white;
	border-radius: 12px;
	box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

@media (max-width: 768px) {
	.item-conversacion-admin {
		flex-direction: column;
		align-items: flex-start;
	}
	
	.info-usuario-conversacion,
	.info-conversacion,
	.contador-mensajes {
		width: 100%;
	}
}
</style>

<script>
function eliminarConversacion(conversationId, buttonElement) {
	if (!confirm('¿Estás seguro de que deseas eliminar esta conversación? Esta acción no se puede deshacer.')) {
		return;
	}
	
	// Deshabilitar el botón
	if (buttonElement) {
		buttonElement.disabled = true;
		buttonElement.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Eliminando...</span>';
	}
	
	fetch(`/admin/mensajes/${conversationId}/eliminar`, {
		method: 'DELETE',
		headers: {
			'Content-Type': 'application/json',
			'X-Requested-With': 'XMLHttpRequest',
			'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
		},
		credentials: 'same-origin'
	})
	.then(response => response.json())
	.then(data => {
		if (data.success) {
			// Recargar la página de administrar mensajes
			const url = '/admin/mensajes/administrar?ajax=1';
			if (window.loadContentFromServer && typeof window.loadContentFromServer === 'function') {
				window.loadContentFromServer(url);
			} else if (window.loadContentByUrl && typeof window.loadContentByUrl === 'function') {
				window.loadContentByUrl(url);
			}
		} else {
			alert('Error al eliminar la conversación: ' + (data.message || 'Error desconocido'));
			if (buttonElement) {
				buttonElement.disabled = false;
				buttonElement.innerHTML = '<i class="fa-solid fa-trash"></i> <span>Eliminar</span>';
			}
		}
	})
	.catch(error => {
		console.error('Error:', error);
		alert('Error al eliminar la conversación. Por favor, intenta de nuevo.');
		if (buttonElement) {
			buttonElement.disabled = false;
			buttonElement.innerHTML = '<i class="fa-solid fa-trash"></i> <span>Eliminar</span>';
		}
	});
}
</script>

