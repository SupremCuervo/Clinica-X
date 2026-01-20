<meta name="user-id" content="{{ auth()->id() ?? 0 }}">

<div class="contenedor-contacto-unificado">
	<div class="contacto-layout">
		<!-- Sidebar izquierda: Lista de usuarios y conversaciones -->
		<div class="contacto-sidebar-left">
			@php
				// Crear un mapa de conversaciones por usuario ID para acceso rápido
				$conversationsByUserId = [];
				foreach ($conversations as $conversation) {
					$otherUser = null;
					if ($conversation->especialista_id === auth()->id()) {
						$otherUser = $conversation->visitante;
					} else {
						$otherUser = $conversation->especialista;
					}
					if ($otherUser) {
						$conversationsByUserId[$otherUser->id] = $conversation;
					}
				}
			@endphp
			
			@if(isset($allUsers) && is_countable($allUsers) && $allUsers->count() > 0)
				@foreach($allUsers as $otherUser)
					@php
						$hasConversation = isset($conversationsByUserId[$otherUser->id]);
						$conversation = $hasConversation ? $conversationsByUserId[$otherUser->id] : null;
						$isActive = isset($activeConversation) && $conversation && $activeConversation->id === $conversation->id;
					@endphp
					<div class="contacto-item {{ $isActive ? 'active' : '' }}" 
						 onclick="{{ $hasConversation ? 'cargarConversacion(event, ' . $conversation->id . ')' : 'seleccionarContactoAdmin(' . $otherUser->id . ', \'' . addslashes($otherUser->name) . '\', \'' . ($otherUser->profile_photo_url ?? '') . '\', this)' }}">
						<div class="contacto-avatar">
							@if($otherUser->profile_image && $otherUser->profile_photo_url)
								<img src="{{ $otherUser->profile_photo_url }}" alt="{{ $otherUser->name }}">
							@else
								<i class="fa-solid fa-user"></i>
							@endif
						</div>
						<div class="contacto-info">
							<div class="contacto-name">{{ $otherUser->name }}</div>
						</div>
						@if($hasConversation)
							@php
								$user = auth()->user();
								$unreadCount = $conversation->messages()
									->where('receiver_id', $user->id)
									->whereNull('read_at')
									->count();
							@endphp
							@if($unreadCount > 0)
								<span class="unread-badge">{{ $unreadCount }}</span>
							@endif
						@endif
					</div>
				@endforeach
			@else
				<div class="empty-state">
					<p>No hay usuarios disponibles{{ isset($activeTab) && $activeTab === 'terapeutas' ? ' (terapeutas)' : ($activeTab === 'usuarios' ? ' (usuarios)' : ' (administradores)') }}.</p>
				</div>
			@endif
		</div>

		<!-- Área derecha: Chat principal -->
		<div class="contacto-main-right">
			@if(isset($activeConversation))
				@php
					$otherUser = null;
					if ($activeConversation->especialista_id === auth()->id()) {
						$otherUser = $activeConversation->visitante;
					} else {
						$otherUser = $activeConversation->especialista;
					}
				@endphp
				<div class="contacto-chat-header" id="contacto-chat-header">
					<div class="contacto-chat-header-avatar" id="contacto-chat-header-avatar">
						@if($otherUser && $otherUser->profile_image && $otherUser->profile_photo_url)
							<img src="{{ $otherUser->profile_photo_url }}" alt="{{ $otherUser->name }}">
						@else
							<i class="fa-solid fa-user"></i>
						@endif
					</div>
					<div class="contacto-chat-header-info">
						<h3 class="chat-title" id="chat-title">{{ $otherUser->name ?? 'Usuario' }}</h3>
						<p class="chat-subtitle" id="chat-subtitle">
							@if($otherUser && $otherUser->isUser())
								Visitante
							@elseif($otherUser && $otherUser->isEmployee())
								{{ $otherUser->employee->specialty ?? 'Terapeuta' }}
							@else
								Administrador
							@endif
						</p>
					</div>
				</div>

				<div class="contacto-chat-messages" id="contacto-chat-messages">
					@foreach($activeConversation->messages as $message)
					@php
						$user = auth()->user();
						$isSent = $message->sender_id === $user->id;
					@endphp
					<div class="contacto-message {{ $isSent ? 'contacto-message-sent' : 'contacto-message-received' }}" data-message-id="{{ $message->id }}">
						<div>{{ $message->message }}</div>
						<div class="contacto-message-time">
							{{ $message->created_at->setTimezone(config('app.timezone'))->format('H:i') }}
							@if($isSent && $message->read_at)
								<i class="fa-solid fa-check-double" style="margin-left: 5px;"></i>
							@elseif($isSent)
								<i class="fa-solid fa-check" style="margin-left: 5px;"></i>
							@endif
						</div>
					</div>
					@endforeach
				</div>

				<div class="contacto-chat-input-container" id="contacto-chat-input-container">
					<input 
						type="text" 
						placeholder="Escribe un mensaje..." 
						class="contacto-chat-input"
						id="contacto-message-input"
						autocomplete="off"
					>
					<button type="button" class="btn-send-contacto" id="btn-send-contacto" onclick="enviarMensajeAdmin(event, {{ $activeConversation->id }})">
						<i class="fa-solid fa-paper-plane"></i>
					</button>
				</div>
			@else
				<div class="contacto-chat-header" id="contacto-chat-header">
					<div class="contacto-chat-header-info">
						<h3 class="chat-title" id="chat-title">Mensajes</h3>
						<p class="chat-subtitle" id="chat-subtitle">Selecciona una conversación para comenzar</p>
					</div>
				</div>
				<div class="contacto-chat-messages" id="contacto-chat-messages">
					<div class="contacto-chat-empty" id="contacto-chat-empty">
						<p>Selecciona una conversación para comenzar a chatear</p>
					</div>
				</div>
			@endif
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
	position: relative;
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
	margin-bottom: 3px;
}


.unread-badge {
	position: absolute;
	top: 10px;
	right: 10px;
	background: #4285F4;
	color: white;
	border-radius: 50%;
	width: 20px;
	height: 20px;
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 11px;
	font-weight: bold;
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
	padding: 20px 30px;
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
	flex-direction: column;
	align-items: center;
	justify-content: center;
	color: #999;
	font-size: 16px;
	gap: 20px;
}

.contacto-chat-empty i {
	font-size: 64px;
	color: #ccc;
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
function cambiarTabChat(event, tab) {
	event.preventDefault();
	const url = `/admin/mensajes?tab=${tab}&ajax=1`;
	if (window.loadContentFromServer && typeof window.loadContentFromServer === 'function') {
		window.loadContentFromServer(url);
	} else if (window.loadContentByUrl && typeof window.loadContentByUrl === 'function') {
		window.loadContentByUrl(url);
	}
}

function cargarConversacion(event, conversationId) {
	event.preventDefault();
	const url = '/admin/mensajes/' + conversationId + '?ajax=1';
	if (window.loadContentFromServer && typeof window.loadContentFromServer === 'function') {
		window.loadContentFromServer(url);
	} else if (window.loadContentByUrl && typeof window.loadContentByUrl === 'function') {
		window.loadContentByUrl(url);
	}
}

function seleccionarContactoAdmin(userId, userName, userPhoto, clickedElement) {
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
	
	// Limpiar mensajes
	const messagesContainer = document.getElementById('contacto-chat-messages');
	const emptyState = document.getElementById('contacto-chat-empty');
	if (messagesContainer) {
		messagesContainer.innerHTML = '';
	}
	if (emptyState) {
		emptyState.style.display = 'flex';
		emptyState.textContent = 'No hay mensajes aún. ¡Comienza la conversación!';
	}
	
	// Cargar o crear conversación usando la ruta de contacto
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
				throw new Error(`HTTP error! status: ${response.status}`);
			});
		}
		return response.json();
	})
	.then(data => {
		if (data.success) {
			// Recargar la página de chat con la conversación activa
			const chatUrl = `/admin/mensajes/${data.conversation.id}?ajax=1`;
			if (window.loadContentFromServer && typeof window.loadContentFromServer === 'function') {
				window.loadContentFromServer(chatUrl);
			} else if (window.loadContentByUrl && typeof window.loadContentByUrl === 'function') {
				window.loadContentByUrl(chatUrl);
			}
		} else {
			console.error('Error al crear/cargar conversación:', data);
			alert('Error al cargar la conversación. Por favor, intenta de nuevo.');
		}
	})
	.catch(error => {
		console.error('Error al cargar conversación:', error);
		alert('Error al cargar la conversación. Por favor, verifica tu conexión e intenta de nuevo.');
	});
}

function enviarMensajeAdmin(event, conversationId) {
	event.preventDefault();
	
	const messageInput = document.getElementById('contacto-message-input');
	if (!messageInput) return;
	
	const message = messageInput.value.trim();
	if (!message) {
		return;
	}
	
	const sendButton = document.getElementById('btn-send-contacto');
	
	messageInput.disabled = true;
	if (sendButton) sendButton.disabled = true;
	
	fetch('/admin/mensajes', {
		method: 'POST',
		headers: {
			'Content-Type': 'application/json',
			'X-Requested-With': 'XMLHttpRequest',
			'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
		},
		body: JSON.stringify({
			conversation_id: conversationId,
			message: message
		}),
		credentials: 'same-origin'
	})
	.then(response => response.json())
	.then(data => {
		if (data.success) {
			messageInput.value = '';
			
			// Recargar la conversación para mostrar el nuevo mensaje
			const url = '/admin/mensajes/' + conversationId + '?ajax=1';
			if (window.loadContentFromServer && typeof window.loadContentFromServer === 'function') {
				window.loadContentFromServer(url);
			} else if (window.loadContentByUrl && typeof window.loadContentByUrl === 'function') {
				window.loadContentByUrl(url);
			}
		} else {
			alert('Error al enviar el mensaje');
		}
	})
	.catch(error => {
		console.error('Error:', error);
		alert('Error al enviar el mensaje');
	})
	.finally(() => {
		messageInput.disabled = false;
		if (sendButton) sendButton.disabled = false;
		messageInput.focus();
	});
}

// Manejar Enter en el input
document.addEventListener('DOMContentLoaded', function() {
	const messageInput = document.getElementById('contacto-message-input');
	if (messageInput) {
		messageInput.addEventListener('keypress', function(e) {
			if (e.key === 'Enter') {
				e.preventDefault();
				const activeConversationId = {{ isset($activeConversation) ? $activeConversation->id : 'null' }};
				if (activeConversationId) {
					enviarMensajeAdmin(e, activeConversationId);
				}
			}
		});
		
		// Scroll al final de los mensajes
		const messagesContainer = document.getElementById('contacto-chat-messages');
		if (messagesContainer) {
			messagesContainer.scrollTop = messagesContainer.scrollHeight;
		}
	}
});
</script>
