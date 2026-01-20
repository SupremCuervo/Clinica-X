<meta name="user-id" content="{{ auth()->id() ?? 0 }}">

<div class="contenedor-contacto-unificado">
	<div class="contacto-layout">
		<!-- Sidebar izquierda: Lista de contactos -->
		<div class="contacto-sidebar-left">
			<div class="contacto-search-header">
				<h3 class="sidebar-title">
					@if($activeTab === 'visitante')
						Visitantes
					@elseif($activeTab === 'terapeuta')
						Terapeutas
					@else
						Administradores
					@endif
				</h3>
			</div>
			
			<div class="contacto-list-container">
				@if($activeTab === 'visitante')
					@if($visitantes->count() > 0)
						@foreach($visitantes as $visitante)
						@php
							// Verificar si el visitante es paciente ligado al terapeuta
							$esPacienteLigado = false;
							if (isset($pacientesLigadosNombres) && $pacientesLigadosNombres->isNotEmpty()) {
								$visitanteNameLower = strtolower(trim($visitante->name));
								$esPacienteLigado = $pacientesLigadosNombres->contains(function ($paciente) use ($visitanteNameLower) {
									return $paciente['name'] === $visitanteNameLower || 
										   $paciente['full_name'] === $visitanteNameLower ||
										   str_contains($paciente['name'], $visitanteNameLower) ||
										   str_contains($paciente['full_name'], $visitanteNameLower);
								});
							}
						@endphp
						<div class="contacto-item" 
							 data-user-id="{{ $visitante->id }}" 
							 data-user-name="{{ $visitante->name }}" 
							 data-user-photo="{{ $visitante->profile_photo_url ?? '' }}">
							<div class="contacto-avatar">
								@if($visitante->profile_image)
									<img src="{{ $visitante->profile_photo_url }}" alt="{{ $visitante->name }}">
								@else
									<i class="fa-solid fa-user"></i>
								@endif
							</div>
							<div class="contacto-info">
								<div class="contacto-name">{{ $visitante->name }}</div>
								<div class="contacto-role">
									@if($esPacienteLigado)
										<span style="color: #22c55e; font-weight: 600;">Paciente</span>
									@else
										Visitante
									@endif
								</div>
							</div>
						</div>
						@endforeach
					@else
						<div class="empty-state">
							@if(empty($query))
								<i class="fa-solid fa-comments"></i>
								<p>No hay visitantes con mensajes previos</p>
							@else
								<p>No se encontraron visitantes con "{{ $query }}"</p>
							@endif
						</div>
					@endif
				@elseif($activeTab === 'terapeuta')
					@if(isset($terapeutas) && $terapeutas->count() > 0)
						@foreach($terapeutas as $terapeuta)
						<div class="contacto-item" 
							 data-user-id="{{ $terapeuta->id }}" 
							 data-user-name="{{ $terapeuta->name }}" 
							 data-user-photo="{{ $terapeuta->profile_photo_url ?? '' }}">
							<div class="contacto-avatar">
								@if($terapeuta->profile_image)
									<img src="{{ $terapeuta->profile_photo_url }}" alt="{{ $terapeuta->name }}">
								@else
									<i class="fa-solid fa-user"></i>
								@endif
							</div>
							<div class="contacto-info">
								<div class="contacto-name">{{ $terapeuta->name }}</div>
								<div class="contacto-role">Terapeuta</div>
							</div>
						</div>
						@endforeach
					@else
						<div class="empty-state">
							@if(empty($query))
								<i class="fa-solid fa-user-doctor"></i>
								<p>No hay terapeutas disponibles</p>
							@else
								<p>No se encontraron terapeutas con "{{ $query }}"</p>
							@endif
						</div>
					@endif
				@else
					@if($administradores->count() > 0)
						@foreach($administradores as $admin)
						<div class="contacto-item" 
							 data-user-id="{{ $admin->id }}" 
							 data-user-name="{{ $admin->name }}" 
							 data-user-photo="{{ $admin->profile_photo_url ?? '' }}">
							<div class="contacto-avatar">
								@if($admin->profile_image)
									<img src="{{ $admin->profile_photo_url }}" alt="{{ $admin->name }}">
								@else
									<i class="fa-solid fa-user"></i>
								@endif
							</div>
							<div class="contacto-info">
								<div class="contacto-name">{{ $admin->name }}</div>
								<div class="contacto-role">Administrador</div>
							</div>
						</div>
						@endforeach
					@else
						<div class="empty-state">
							@if(empty($query))
								<i class="fa-solid fa-user-shield"></i>
								<p>No hay administradores disponibles</p>
							@else
								<p>No se encontraron administradores con "{{ $query }}"</p>
							@endif
						</div>
					@endif
				@endif
			</div>
		</div>

		<!-- Área derecha: Chat principal -->
		<div class="contacto-main-right">
			<div class="contacto-chat-header" id="contacto-chat-header">
				<div class="contacto-chat-header-avatar" id="contacto-chat-header-avatar" style="display: none;">
					<i class="fa-solid fa-user"></i>
				</div>
				<div class="contacto-chat-header-info">
					<h3 class="chat-title" id="chat-title">
						@if($activeTab === 'visitante')
							Chat con Visitantes
						@elseif($activeTab === 'terapeuta')
							Chat con Terapeutas
						@else
							Chat con Administradores
						@endif
					</h3>
					<p class="chat-subtitle" id="chat-subtitle">
						@if($activeTab === 'visitante')
							Visitantes con los que has conversado anteriormente
						@elseif($activeTab === 'terapeuta')
							Lista de todos los terapeutas
						@else
							Lista de todos los administradores
						@endif
					</p>
				</div>
			</div>
			<div class="contacto-chat-messages" id="contacto-chat-messages">
				<div class="contacto-chat-empty" id="contacto-chat-empty">
					<p>Selecciona un contacto para comenzar a chatear</p>
				</div>
			</div>
			<div class="contacto-chat-input-container" id="contacto-chat-input-container" style="display: none;">
				<input 
					type="text" 
					placeholder="Escribe un mensaje..." 
					class="contacto-chat-input"
					id="contacto-message-input"
				>
				<button type="button" class="btn-send-contacto" id="btn-send-contacto">
					<i class="fa-solid fa-paper-plane"></i>
				</button>
			</div>
		</div>
	</div>
</div>

<style>
.contenedor-contacto-unificado {
	padding: 20px;
	height: 100%;
	display: flex;
	flex-direction: column;
}

.contacto-layout {
	display: flex;
	gap: 20px;
	height: calc(100vh - 250px);
	min-height: 500px;
}

.contacto-sidebar-left {
	width: 350px;
	background: white;
	border-radius: 8px;
	box-shadow: 0 2px 4px rgba(0,0,0,0.1);
	display: flex;
	flex-direction: column;
	overflow: hidden;
}

.contacto-search-header {
	padding: 20px;
	border-bottom: 1px solid #e0e0e0;
	background: white;
}

.sidebar-title {
	font-size: 18px;
	font-weight: bold;
	color: #333;
	margin-bottom: 15px;
	margin-top: 0;
}


.contacto-list-container {
	flex: 1;
	overflow-y: auto;
	padding: 10px;
}

.contacto-item {
	display: flex;
	align-items: center;
	gap: 15px;
	padding: 15px;
	border-radius: 8px;
	cursor: pointer;
	transition: background 0.2s;
	margin-bottom: 5px;
	text-decoration: none;
	color: inherit;
	user-select: none;
}

.contacto-item:hover {
	background: #f5f5f5;
}

.contacto-item.active {
	background: #e3f2fd;
	border-left: 3px solid #4285F4;
}

.contacto-item-paciente {
	background: #dcfce7 !important;
	border-left: 3px solid #22c55e;
}

.contacto-item-paciente:hover {
	background: #bbf7d0 !important;
}

.contacto-avatar {
	width: 50px;
	height: 50px;
	border-radius: 50%;
	background: #ddd;
	display: flex;
	align-items: center;
	justify-content: center;
	overflow: hidden;
	flex-shrink: 0;
}

.contacto-avatar img {
	width: 100%;
	height: 100%;
	object-fit: cover;
}

.contacto-avatar i {
	font-size: 24px;
	color: #666;
}

.contacto-info {
	flex: 1;
	min-width: 0;
}

.contacto-name {
	font-weight: 600;
	color: #333;
	font-size: 16px;
	margin-bottom: 3px;
}

.contacto-role {
	font-size: 12px;
	color: #666;
}

.contacto-main-right {
	flex: 1;
	background: white;
	border-radius: 8px;
	box-shadow: 0 2px 4px rgba(0,0,0,0.1);
	display: flex;
	flex-direction: column;
}

.contacto-chat-header {
	padding: 20px;
	border-bottom: 1px solid #e0e0e0;
	display: flex;
	align-items: center;
	gap: 15px;
}

.contacto-chat-header-avatar {
	width: 50px;
	height: 50px;
	border-radius: 50%;
	background: #ddd;
	display: flex;
	align-items: center;
	justify-content: center;
	overflow: hidden;
	flex-shrink: 0;
}

.contacto-chat-header-avatar img {
	width: 100%;
	height: 100%;
	object-fit: cover;
}

.contacto-chat-header-avatar i {
	font-size: 24px;
	color: #666;
}

.contacto-chat-header-info {
	flex: 1;
}

.chat-title {
	font-size: 18px;
	font-weight: bold;
	color: #333;
	margin: 0 0 5px 0;
}

.chat-subtitle {
	color: #666;
	font-size: 14px;
	margin: 0;
}

.contacto-chat-messages {
	flex: 1;
	overflow-y: auto;
	padding: 20px;
	display: flex;
	flex-direction: column;
	gap: 10px;
}

.contacto-chat-empty {
	flex: 1;
	display: flex;
	align-items: center;
	justify-content: center;
	text-align: center;
	color: #999;
	padding: 40px;
}

.contacto-message {
	max-width: 70%;
	padding: 10px 15px;
	border-radius: 18px;
	margin-bottom: 5px;
	word-wrap: break-word;
}

.contacto-message-sent {
	background: #dcf8c6;
	align-self: flex-end;
	margin-left: auto;
}

.contacto-message-received {
	background: #ffffff;
	border: 1px solid #e0e0e0;
	align-self: flex-start;
}

.contacto-message-time {
	font-size: 11px;
	color: #999;
	margin-top: 5px;
	text-align: right;
}

.contacto-chat-input-container {
	display: flex;
	gap: 10px;
	padding: 15px 20px;
	border-top: 1px solid #e0e0e0;
	align-items: center;
}

.contacto-chat-input {
	flex: 1;
	padding: 12px 15px;
	border: 1px solid #ddd;
	border-radius: 25px;
	font-size: 14px;
	outline: none;
}

.contacto-chat-input:focus {
	border-color: #4285F4;
}

.btn-send-contacto {
	width: 48px;
	height: 48px;
	border-radius: 50%;
	background: #4285F4;
	color: white;
	border: none;
	display: flex;
	align-items: center;
	justify-content: center;
	cursor: pointer;
	transition: background 0.2s;
}

.btn-send-contacto:not(:disabled):hover {
	background: #357ae8;
}

.btn-send-contacto:disabled {
	opacity: 0.5;
	cursor: not-allowed;
}

.empty-state {
	padding: 40px 20px;
	text-align: center;
	color: #666;
}

.empty-state i {
	font-size: 48px;
	color: #ccc;
	margin-bottom: 15px;
	display: block;
}

.empty-state p {
	margin: 0;
}
</style>

<script>
(function() {
	'use strict';
	
	const currentUserId = {{ auth()->id() ?? 0 }};
	let currentConversationId = null;
	let currentContactUserId = null;
	let pollingInterval = null;
	let lastMessageId = null;

	// Event delegation para manejar clics en contactos
	document.addEventListener('click', function(e) {
		let elemento = e.target;
		let contactoItem = null;
		
		while (elemento && elemento !== document) {
			if (elemento.classList && elemento.classList.contains('contacto-item')) {
				contactoItem = elemento;
				break;
			}
			elemento = elemento.parentElement;
		}
		
		if (contactoItem) {
			e.preventDefault();
			e.stopPropagation();
			const userId = parseInt(contactoItem.getAttribute('data-user-id'));
			const userName = contactoItem.getAttribute('data-user-name');
			const userPhoto = contactoItem.getAttribute('data-user-photo') || '';
			
			if (userId && userName) {
				seleccionarContacto(userId, userName, userPhoto, contactoItem);
			}
		}
	}, true);

	function seleccionarContacto(userId, userName, userPhoto, clickedElement) {
		// Remover clase active de todos los contactos
		document.querySelectorAll('.contacto-item').forEach(item => {
			item.classList.remove('active');
		});

		// Agregar clase active al contacto seleccionado
		if (clickedElement) {
			clickedElement.classList.add('active');
		}

		// Actualizar header del chat
		const headerAvatar = document.getElementById('contacto-chat-header-avatar');
		const headerTitle = document.getElementById('chat-title');
		const headerSubtitle = document.getElementById('chat-subtitle');
		const inputContainer = document.getElementById('contacto-chat-input-container');

		headerTitle.textContent = userName;
		headerSubtitle.textContent = '';

		// Actualizar avatar
		if (userPhoto) {
			headerAvatar.innerHTML = `<img src="${userPhoto}" alt="${userName}">`;
		} else {
			headerAvatar.innerHTML = '<i class="fa-solid fa-user"></i>';
		}
		headerAvatar.style.display = 'flex';

		// Mostrar input
		inputContainer.style.display = 'flex';

		// Cargar conversación
		cargarConversacion(userId);
	}

	function cargarConversacion(userId) {
		currentContactUserId = userId;
		const messagesContainer = document.getElementById('contacto-chat-messages');
		const emptyState = document.getElementById('contacto-chat-empty');

		// Mostrar loading
		messagesContainer.innerHTML = '<div style="text-align: center; padding: 20px; color: #999;">Cargando conversación...</div>';

		fetch(`/terapeuta/mensajes/contacto/conversacion/${userId}`, {
			method: 'GET',
			headers: {
				'X-Requested-With': 'XMLHttpRequest',
				'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
				'Accept': 'application/json'
			},
			credentials: 'same-origin'
		})
		.then(response => {
			if (!response.ok) {
				throw new Error(`HTTP error! status: ${response.status}`);
			}
			return response.json();
		})
		.then(data => {
			if (data.success) {
				currentConversationId = data.conversation.id;
				lastMessageId = data.messages && data.messages.length > 0 ? data.messages[data.messages.length - 1].id : null;

				// Mostrar mensajes
				mostrarMensajes(data.messages || []);

				// Iniciar polling para nuevos mensajes
				iniciarPolling();
			} else {
				mostrarMensajes([]);
			}
		})
		.catch(error => {
			console.error('Error:', error);
			mostrarMensajes([]);
		});
	}

	function mostrarMensajes(messages) {
		const messagesContainer = document.getElementById('contacto-chat-messages');
		const emptyState = document.getElementById('contacto-chat-empty');

		if (messages.length === 0) {
			if (emptyState) {
				emptyState.style.display = 'flex';
				emptyState.textContent = 'No hay mensajes aún. ¡Comienza la conversación!';
			}
			messagesContainer.innerHTML = '';
			return;
		}

		if (emptyState) {
			emptyState.style.display = 'none';
		}

		messagesContainer.innerHTML = messages.map(message => {
			const isSent = message.is_sent;
			return `
				<div class="contacto-message ${isSent ? 'contacto-message-sent' : 'contacto-message-received'}" data-message-id="${message.id}">
					<div>${escapeHtml(message.message)}</div>
					<div class="contacto-message-time">${message.created_at_formatted}</div>
				</div>
			`;
		}).join('');

		// Scroll al final
		messagesContainer.scrollTop = messagesContainer.scrollHeight;
	}

	function escapeHtml(text) {
		const div = document.createElement('div');
		div.textContent = text;
		return div.innerHTML;
	}

	function iniciarPolling() {
		// Detener polling anterior si existe
		if (pollingInterval) {
			clearInterval(pollingInterval);
		}

		// Iniciar nuevo polling cada 3 segundos
		pollingInterval = setInterval(() => {
			if (currentConversationId) {
				obtenerNuevosMensajes();
			}
		}, 3000);
	}

	function obtenerNuevosMensajes() {
		if (!currentConversationId || !lastMessageId) {
			return;
		}

		fetch(`/terapeuta/mensajes/${currentConversationId}/new?last_message_id=${lastMessageId}`, {
			method: 'GET',
			headers: {
				'X-Requested-With': 'XMLHttpRequest',
				'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
				'Accept': 'application/json'
			},
			credentials: 'same-origin'
		})
		.then(response => {
			if (!response.ok) {
				return null;
			}
			return response.json();
		})
		.then(data => {
			if (data && data.messages && data.messages.length > 0) {
				const messagesContainer = document.getElementById('contacto-chat-messages');
				const emptyState = document.getElementById('contacto-chat-empty');

				if (emptyState) {
					emptyState.style.display = 'none';
				}

				data.messages.forEach(message => {
					const isSent = parseInt(message.sender_id) === currentUserId;
					const messageHtml = `
						<div class="contacto-message ${isSent ? 'contacto-message-sent' : 'contacto-message-received'}" data-message-id="${message.id}">
							<div>${escapeHtml(message.message)}</div>
							<div class="contacto-message-time">${new Date(message.created_at).toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })}</div>
						</div>
					`;
					messagesContainer.insertAdjacentHTML('beforeend', messageHtml);
					lastMessageId = message.id;
				});

				messagesContainer.scrollTop = messagesContainer.scrollHeight;
			}
		})
		.catch(error => {
			// Silenciar errores para evitar spam
			console.warn('Error al obtener nuevos mensajes:', error);
		});
	}

	// Variable global para prevenir envíos múltiples
	if (typeof window.isSendingMessage === 'undefined') {
		window.isSendingMessage = false;
	}

	function enviarMensaje() {
		// Prevenir envíos múltiples
		if (window.isSendingMessage) {
			return;
		}

		if (!currentConversationId) {
			alert('Por favor, selecciona un contacto primero');
			return;
		}

		const messageInput = document.getElementById('contacto-message-input');
		if (!messageInput) return;

		const message = messageInput.value.trim();
		if (!message) {
			return;
		}

		// Marcar como enviando
		window.isSendingMessage = true;

		const sendButton = document.getElementById('btn-send-contacto');
		
		messageInput.disabled = true;
		if (sendButton) sendButton.disabled = true;

		fetch('/terapeuta/mensajes', {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'X-Requested-With': 'XMLHttpRequest',
				'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
				'Accept': 'application/json'
			},
			body: JSON.stringify({
				conversation_id: currentConversationId,
				message: message
			}),
			credentials: 'same-origin'
		})
		.then(response => {
			if (!response.ok) {
				return response.text().then(text => {
					throw new Error(`HTTP error! status: ${response.status}, body: ${text}`);
				});
			}
			return response.json();
		})
		.then(data => {
			if (data.success && data.message) {
				messageInput.value = '';

				const messagesContainer = document.getElementById('contacto-chat-messages');
				const emptyState = document.getElementById('contacto-chat-empty');

				if (emptyState) {
					emptyState.style.display = 'none';
				}

				// Usar la fecha formateada del servidor si está disponible
				const messageTime = data.message.created_at_formatted || new Date(data.message.created_at).toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit', hour12: false });
				const messageHtml = `
					<div class="contacto-message contacto-message-sent" data-message-id="${data.message.id}">
						<div>${escapeHtml(data.message.message)}</div>
						<div class="contacto-message-time">${messageTime}</div>
					</div>
				`;
				messagesContainer.insertAdjacentHTML('beforeend', messageHtml);
				messagesContainer.scrollTop = messagesContainer.scrollHeight;

				lastMessageId = data.message.id;
			} else {
				console.error('Error en respuesta:', data);
				alert('Error al enviar el mensaje. Por favor, intenta de nuevo.');
			}
		})
		.catch(error => {
			console.error('Error al enviar mensaje:', error);
			alert('Error al enviar el mensaje. Por favor, verifica tu conexión e intenta de nuevo.');
		})
		.finally(() => {
			messageInput.disabled = false;
			if (sendButton) sendButton.disabled = false;
			messageInput.focus();
			window.isSendingMessage = false;
		});
	}

	// Event delegation para el botón de enviar (solo registrar una vez)
	if (!window.contactoEventListenersAdded) {
		document.addEventListener('click', function(e) {
			if (e.target.closest('#btn-send-contacto')) {
				e.preventDefault();
				enviarMensaje();
			}
		});

		// Event delegation para Enter en el input
		document.addEventListener('keypress', function(e) {
			if (e.target.id === 'contacto-message-input' && e.key === 'Enter') {
				e.preventDefault();
				enviarMensaje();
			}
		});

		window.contactoEventListenersAdded = true;
	}

})();
</script>
