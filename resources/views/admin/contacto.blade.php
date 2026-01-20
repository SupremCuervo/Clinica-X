<meta name="user-id" content="{{ auth()->id() ?? 0 }}">

<div class="contenedor-contacto-unificado">
	<div class="contacto-layout">
		<!-- Sidebar izquierda: Lista de contactos -->
		<div class="contacto-sidebar-left">
			@if($activeTab === 'terapeutas')
				@if($terapeutas->count() > 0)
					@foreach($terapeutas as $terapeuta)
					<div class="contacto-item" data-user-id="{{ $terapeuta->id }}" data-user-name="{{ $terapeuta->name }}" data-user-photo="{{ $terapeuta->profile_photo_url ?? '' }}">
						<div class="contacto-avatar">
							@if($terapeuta->profile_image && $terapeuta->profile_photo_url)
								<img src="{{ $terapeuta->profile_photo_url }}" alt="{{ $terapeuta->name }}">
							@else
								<i class="fa-solid fa-user"></i>
							@endif
						</div>
						<div class="contacto-info">
							<div class="contacto-name">{{ $terapeuta->name }}</div>
						</div>
					</div>
					@endforeach
				@else
					<div class="empty-state">
						<p>No se encontraron terapeutas{{ isset($query) && $query !== '' ? ' con "' . $query . '"' : '' }}.</p>
					</div>
				@endif
			@elseif($activeTab === 'usuarios')
				@if($visitantes->count() > 0)
					@foreach($visitantes as $visitante)
					<div class="contacto-item" data-user-id="{{ $visitante->id }}" data-user-name="{{ $visitante->name }}" data-user-photo="{{ $visitante->profile_photo_url ?? '' }}">
						<div class="contacto-avatar">
							@if($visitante->profile_image && $visitante->profile_photo_url)
								<img src="{{ $visitante->profile_photo_url }}" alt="{{ $visitante->name }}">
							@else
								<i class="fa-solid fa-user"></i>
							@endif
						</div>
						<div class="contacto-info">
							<div class="contacto-name">{{ $visitante->name }}</div>
						</div>
					</div>
					@endforeach
				@else
					<div class="empty-state">
						<p>No se encontraron visitantes{{ isset($query) && $query !== '' ? ' con "' . $query . '"' : '' }}.</p>
					</div>
				@endif
			@elseif($activeTab === 'administradores')
				@if(isset($administradores) && $administradores->count() > 0)
					@foreach($administradores as $admin)
					<div class="contacto-item" data-user-id="{{ $admin->id }}" data-user-name="{{ $admin->name }}" data-user-photo="{{ $admin->profile_photo_url ?? '' }}">
						<div class="contacto-avatar">
							@if($admin->profile_image && $admin->profile_photo_url)
								<img src="{{ $admin->profile_photo_url }}" alt="{{ $admin->name }}">
							@else
								<i class="fa-solid fa-user"></i>
							@endif
						</div>
						<div class="contacto-info">
							<div class="contacto-name">{{ $admin->name }}</div>
						</div>
					</div>
					@endforeach
				@else
					<div class="empty-state">
						<p>No se encontraron administradores{{ isset($query) && $query !== '' ? ' con "' . $query . '"' : '' }}.</p>
					</div>
				@endif
			@endif
		</div>

		<!-- Área derecha: Chat principal -->
		<div class="contacto-main-right">
			<div class="contacto-chat-header" id="contacto-chat-header">
				<div class="contacto-chat-header-avatar" id="contacto-chat-header-avatar" style="display: none;">
					<i class="fa-solid fa-user"></i>
				</div>
				<div class="contacto-chat-header-info">
					<h3 class="chat-title" id="chat-title">
						@if($activeTab === 'terapeutas')
							Chat directo con los Terapeutas
						@elseif($activeTab === 'usuarios')
							Chat directo con los Visitantes
						@else
							Chat directo con los Administradores
						@endif
					</h3>
					<p class="chat-subtitle" id="chat-subtitle">
						@if($activeTab === 'terapeutas')
							Contacto directo con los terapeutas del sistema
						@elseif($activeTab === 'usuarios')
							Contacto directo con los visitantes del sistema
						@else
							Contacto directo con los administradores del sistema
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
	width: 300px;
	background: white;
	border-radius: 8px;
	box-shadow: 0 2px 4px rgba(0,0,0,0.1);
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
	user-select: none;
	-webkit-user-select: none;
	-moz-user-select: none;
	-ms-user-select: none;
}

.contacto-item:hover {
	background: #f5f5f5;
}

.contacto-item.active {
	background: #e3f2fd;
	border-left: 3px solid #4285F4;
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
	padding: 30px;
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
	font-size: 24px;
	font-weight: bold;
	color: #333;
	margin-bottom: 10px;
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
	color: #999;
	font-size: 16px;
}

.contacto-message {
	padding: 10px 15px;
	border-radius: 18px;
	max-width: 70%;
	word-wrap: break-word;
	margin-bottom: 5px;
}

.contacto-message-sent {
	background: #4285F4;
	color: white;
	align-self: flex-end;
	margin-left: auto;
}

.contacto-message-received {
	background: #f1f1f1;
	color: #333;
	align-self: flex-start;
}

.contacto-message-time {
	font-size: 11px;
	margin-top: 5px;
	opacity: 0.7;
	text-align: right;
}

.contacto-message-received .contacto-message-time {
	text-align: left;
}

.contacto-chat-input-container {
	display: flex;
	padding: 20px;
	border-top: 1px solid #e0e0e0;
	gap: 10px;
}

.contacto-chat-input {
	flex: 1;
	padding: 12px 16px;
	border: 1px solid #ddd;
	border-radius: 24px;
	font-size: 16px;
	outline: none;
	background: white;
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

.empty-state {
	padding: 40px 20px;
	text-align: center;
	color: #666;
}
</style>

<script>
// Script específico para administrador - usar rutas de admin
(function() {
	'use strict';
	
	// Variables globales del chat para admin
	let currentConversationId = null;
	let lastMessageId = null;
	
	// Sobrescribir funciones globales si existen
	if (typeof window.initContactoChat === 'function') {
		const originalInit = window.initContactoChat;
		window.initContactoChat = function() {
			originalInit();
			// Configurar rutas específicas de admin
			console.log('Chat de administrador inicializado');
		};
	}
	
	// Función para cargar conversación usando ruta de admin
	function cargarConversacionAdmin(userId) {
		const messagesContainer = document.getElementById('contacto-chat-messages');
		const emptyState = document.getElementById('contacto-chat-empty');
		
		if (!messagesContainer) {
			console.error('No se encontró el contenedor de mensajes');
			return;
		}
		
		messagesContainer.innerHTML = '<div style="text-align: center; padding: 20px; color: #999;">Cargando conversación...</div>';
		
		const baseUrl = window.location.origin;
		const url = `${baseUrl}/admin/mensajes/contacto/conversacion/${userId}`;
		
		fetch(url, {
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
				return response.text().then(text => {
					console.error('Error response:', response.status, text);
					throw new Error(`HTTP error! status: ${response.status}, body: ${text.substring(0, 200)}`);
				});
			}
			return response.json();
		})
		.then(data => {
			if (data.success) {
				currentConversationId = data.conversation.id;
				lastMessageId = data.messages && data.messages.length > 0 ? data.messages[data.messages.length - 1].id : null;
				console.log('Conversación cargada:', { conversationId: currentConversationId, messagesCount: data.messages?.length || 0 });
				
				mostrarMensajesAdmin(data.messages || []);
				iniciarPollingAdmin();
			} else {
				console.error('Respuesta sin success:', data);
				mostrarMensajesAdmin([]);
			}
		})
		.catch(error => {
			console.error('Error al cargar conversación:', error);
			if (messagesContainer) {
				messagesContainer.innerHTML = '<div style="text-align: center; padding: 20px; color: #dc3545;">Error al cargar la conversación. Por favor, intenta de nuevo.</div>';
			}
		});
	}
	
	function mostrarMensajesAdmin(messages) {
		const messagesContainer = document.getElementById('contacto-chat-messages');
		const emptyState = document.getElementById('contacto-chat-empty');
		
		if (!messagesContainer) return;
		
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
		
		const currentUserId = parseInt(document.querySelector('meta[name="user-id"]')?.getAttribute('content') || '0');
		
		messagesContainer.innerHTML = messages.map(message => {
			const isSent = message.is_sent;
			return `
				<div class="contacto-message ${isSent ? 'contacto-message-sent' : 'contacto-message-received'}" data-message-id="${message.id}">
					<div>${escapeHtml(message.message)}</div>
					<div class="contacto-message-time">${message.created_at_formatted}</div>
				</div>
			`;
		}).join('');
		
		messagesContainer.scrollTop = messagesContainer.scrollHeight;
	}
	
	function escapeHtml(text) {
		const div = document.createElement('div');
		div.textContent = text;
		return div.innerHTML;
	}
	
	let pollingInterval = null;
	
	function iniciarPollingAdmin() {
		if (pollingInterval) {
			clearInterval(pollingInterval);
		}
		
		pollingInterval = setInterval(() => {
			if (currentConversationId) {
				obtenerNuevosMensajesAdmin();
			}
		}, 3000);
	}
	
	function obtenerNuevosMensajesAdmin() {
		if (!currentConversationId || !lastMessageId) {
			return;
		}
		
		const baseUrl = window.location.origin;
		const url = `${baseUrl}/admin/mensajes/${currentConversationId}/new?last_message_id=${lastMessageId}`;
		
		fetch(url, {
			method: 'GET',
			headers: {
				'X-Requested-With': 'XMLHttpRequest',
				'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
			},
			credentials: 'same-origin'
		})
		.then(response => response.json())
		.then(data => {
			if (data.messages && data.messages.length > 0) {
				const messagesContainer = document.getElementById('contacto-chat-messages');
				const emptyState = document.getElementById('contacto-chat-empty');
				const currentUserId = parseInt(document.querySelector('meta[name="user-id"]')?.getAttribute('content') || '0');
				
				if (emptyState) {
					emptyState.style.display = 'none';
				}
				
				data.messages.forEach(message => {
					const isSent = message.sender_id === currentUserId;
					const messageHtml = `
						<div class="contacto-message ${isSent ? 'contacto-message-sent' : 'contacto-message-received'}" data-message-id="${message.id}">
							<div>${escapeHtml(message.message)}</div>
							<div class="contacto-message-time">${new Date(message.created_at).toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })}</div>
						</div>
					`;
					messagesContainer.insertAdjacentHTML('beforeend', messageHtml);
				});
				
				lastMessageId = data.last_message_id;
				messagesContainer.scrollTop = messagesContainer.scrollHeight;
			}
		})
		.catch(error => {
			console.error('Error al obtener nuevos mensajes:', error);
		});
	}
	
	function enviarMensajeAdmin() {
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
		
		const sendButton = document.getElementById('btn-send-contacto');
		
		messageInput.disabled = true;
		if (sendButton) sendButton.disabled = true;
		
		const baseUrl = window.location.origin;
		const url = `${baseUrl}/admin/mensajes`;
		
		fetch(url, {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'X-Requested-With': 'XMLHttpRequest',
				'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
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
				
				const messageHtml = `
					<div class="contacto-message contacto-message-sent" data-message-id="${data.message.id}">
						<div>${escapeHtml(data.message.message)}</div>
						<div class="contacto-message-time">${new Date(data.message.created_at).toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' })}</div>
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
		});
	}
	
	// Sobrescribir seleccionarContacto para usar cargarConversacionAdmin
	if (window.seleccionarContacto) {
		const originalSeleccionar = window.seleccionarContacto;
		window.seleccionarContacto = function(userId, userName, userPhoto, clickedElement) {
			// Llamar a la función original para actualizar UI
			originalSeleccionar(userId, userName, userPhoto, clickedElement);
			// Usar nuestra función de carga
			cargarConversacionAdmin(userId);
		};
	} else {
		window.seleccionarContacto = function(userId, userName, userPhoto, clickedElement) {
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
			
			if (headerTitle) headerTitle.textContent = userName;
			if (headerSubtitle) headerSubtitle.textContent = '';
			
			// Actualizar avatar
			if (headerAvatar) {
				if (userPhoto) {
					headerAvatar.innerHTML = `<img src="${userPhoto}" alt="${userName}">`;
				} else {
					headerAvatar.innerHTML = '<i class="fa-solid fa-user"></i>';
				}
				headerAvatar.style.display = 'flex';
			}
			
			// Mostrar input
			if (inputContainer) {
				inputContainer.style.display = 'flex';
			}
			
			// Cargar conversación
			cargarConversacionAdmin(userId);
		};
	}
	
	// Configurar envío de mensajes
	document.addEventListener('click', function(e) {
		if (e.target.closest('#btn-send-contacto')) {
			e.preventDefault();
			enviarMensajeAdmin();
		}
	});
	
	document.addEventListener('keypress', function(e) {
		if (e.target.id === 'contacto-message-input' && e.key === 'Enter') {
			e.preventDefault();
			enviarMensajeAdmin();
		}
	});
	
	console.log('Script de contacto de administrador inicializado');
})();
</script>
