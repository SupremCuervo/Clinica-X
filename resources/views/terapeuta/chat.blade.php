<div class="contenedor-chat-whatsapp">
	<div class="chat-layout-whatsapp">
		<!-- Sidebar izquierda: Lista de conversaciones con foto y nombre -->
		<div class="chat-sidebar-left">
			<div class="chat-sidebar-header">
				<h3 class="sidebar-title">Conversaciones</h3>
			</div>
			<div class="conversations-list-whatsapp">
				@if(isset($conversations) && $conversations->count() > 0)
				@foreach($conversations as $conversation)
				<a href="#" 
				   class="conversation-item-whatsapp {{ isset($activeConversation) && $activeConversation->id === $conversation->id ? 'active' : '' }}"
				   onclick="cargarConversacion(event, {{ $conversation->id }})">
					<div class="conversation-avatar-whatsapp">
						@php
							// Determinar el otro usuario en la conversación
							$otherUser = null;
							if ($conversation->especialista_id === auth()->id()) {
								// El terapeuta es el especialista, el otro es el visitante
								$otherUser = $conversation->visitante;
							} else {
								// El terapeuta es el "visitante", el otro es el admin o terapeuta (especialista)
								$otherUser = $conversation->especialista;
							}
							// Si no se encontró con la relación, buscar manualmente
							if (!$otherUser) {
								if ($conversation->especialista_id === auth()->id()) {
									$otherUser = \App\Models\User::find($conversation->visitante_id);
								} else {
									$otherUser = \App\Models\User::find($conversation->especialista_id);
								}
							}
						@endphp
						@if($otherUser && $otherUser->profile_image)
							<img src="{{ $otherUser->profile_photo_url }}" alt="{{ $otherUser->name }}">
						@else
							<i class="fa-solid fa-user"></i>
						@endif
					</div>
					<div class="conversation-info-whatsapp">
						<div class="conversation-name-whatsapp">{{ $otherUser->name ?? 'Usuario' }}</div>
					</div>
					@php
						$user = auth()->user();
						$unreadCount = $conversation->messages()
							->where('receiver_id', $user->id)
							->whereNull('read_at')
							->count();
					@endphp
					@if($unreadCount > 0)
						<span class="unread-badge-whatsapp">{{ $unreadCount }}</span>
					@endif
				</a>
				@endforeach
				@else
				<div class="empty-state" style="padding: 40px; text-align: center; color: #666;">
					<i class="fa-solid fa-comments" style="font-size: 48px; color: #ccc; margin-bottom: 15px; display: block;"></i>
					<p>No hay conversaciones disponibles</p>
				</div>
				@endif
			</div>
		</div>

		<!-- Área derecha: Chat principal -->
		<div class="chat-main-right">
			@if(isset($activeConversation))
				<!-- Header del chat con foto y nombre -->
				<div class="chat-header-whatsapp">
					<div class="chat-header-avatar-whatsapp">
						@php
							$otherUser = null;
							if ($activeConversation->especialista_id === auth()->id()) {
								$otherUser = $activeConversation->visitante;
							} else {
								$otherUser = $activeConversation->especialista;
							}
							// Si no se encontró con la relación, buscar manualmente
							if (!$otherUser) {
								if ($activeConversation->especialista_id === auth()->id()) {
									$otherUser = \App\Models\User::find($activeConversation->visitante_id);
								} else {
									$otherUser = \App\Models\User::find($activeConversation->especialista_id);
								}
							}
						@endphp
						@if($otherUser && $otherUser->profile_image)
							<img src="{{ $otherUser->profile_photo_url }}" alt="{{ $otherUser->name }}">
						@else
							<i class="fa-solid fa-user"></i>
						@endif
					</div>
					<div class="chat-header-info-whatsapp">
						<h4 class="chat-header-name">{{ $otherUser->name ?? 'Usuario' }}</h4>
						@if($otherUser && $otherUser->isUser())
							<p class="chat-header-specialty">Visitante</p>
						@elseif($otherUser && $otherUser->isAdministrator())
							<p class="chat-header-specialty">Administrador</p>
						@else
							<p class="chat-header-specialty">{{ $otherUser->employee->specialty ?? 'N/A' }}</p>
						@endif
					</div>
				</div>

				<!-- Contenedor de mensajes -->
				<div class="messages-container-whatsapp" id="messagesContainer">
					@foreach($activeConversation->messages as $message)
					@php
						$user = auth()->user();
						$isSent = $message->sender_id === $user->id;
					@endphp
					<div class="message-whatsapp {{ $isSent ? 'message-sent-whatsapp' : 'message-received-whatsapp' }}" data-message-id="{{ $message->id }}">
						<div class="message-content-whatsapp">
							{{ $message->message }}
						</div>
						<div class="message-time-whatsapp">
							{{ $message->created_at->setTimezone(config('app.timezone'))->format('H:i') }}
							@if($isSent && $message->read_at)
								<i class="fa-solid fa-check-double message-read"></i>
							@elseif($isSent)
								<i class="fa-solid fa-check message-sent-icon"></i>
							@endif
						</div>
					</div>
					@endforeach
				</div>

				<!-- Input para enviar mensajes -->
				<div class="chat-input-container-whatsapp">
					<form id="messageForm" onsubmit="return enviarMensaje(event, {{ $activeConversation->id }})">
						@csrf
						<input type="hidden" name="conversation_id" value="{{ $activeConversation->id }}">
						<input 
							type="text" 
							name="message" 
							id="messageInput" 
							placeholder="Escribe un mensaje..." 
							class="chat-input-whatsapp"
							required
							autocomplete="off"
						>
						<button type="submit" class="btn-send-whatsapp" id="btnSendMessage">
							<i class="fa-solid fa-paper-plane"></i>
						</button>
					</form>
				</div>
			@else
				<div class="chat-empty-whatsapp">
					<i class="fa-solid fa-comments"></i>
					<p>Selecciona una conversación para comenzar a chatear</p>
				</div>
			@endif
		</div>
	</div>
</div>

<script>
// Función global para cargar una conversación
window.cargarConversacion = function(event, conversationId) {
	event.preventDefault();
	const url = '/terapeuta/mensajes/' + conversationId + '?ajax=1';
	if (window.loadContentFromServer && typeof window.loadContentFromServer === 'function') {
		window.loadContentFromServer(url);
	} else if (window.loadContentByUrl && typeof window.loadContentByUrl === 'function') {
		window.loadContentByUrl(url);
	}
};

// También disponible sin window para compatibilidad
function cargarConversacion(event, conversationId) {
	return window.cargarConversacion(event, conversationId);
}

// Variable global para prevenir envíos múltiples
if (typeof window.isSendingMessage === 'undefined') {
	window.isSendingMessage = false;
}

// Función para enviar mensaje con AJAX
function enviarMensaje(event, conversationId) {
	event.preventDefault();
	
	// Prevenir envíos múltiples
	if (window.isSendingMessage) {
		return false;
	}
	
	const form = event.target;
	const messageInput = form.querySelector('#messageInput');
	const message = messageInput.value.trim();
	
	if (!message) {
		return false;
	}
	
	// Marcar como enviando
	window.isSendingMessage = true;
	
	// Deshabilitar el formulario mientras se envía
	const submitButton = form.querySelector('button[type="submit"]');
	submitButton.disabled = true;
	
	// Enviar mensaje con AJAX
	fetch('{{ route("terapeuta.mensajes.store") }}', {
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
		if (data.success && data.message) {
			// Limpiar el input
			messageInput.value = '';
			
			// Agregar el mensaje directamente al DOM sin recargar
			const messagesContainer = document.getElementById('messagesContainer');
			if (messagesContainer) {
				const userId = {{ auth()->id() }};
				const isSent = parseInt(data.message.sender_id) === userId;
				
				const messageDiv = document.createElement('div');
				messageDiv.className = `message-whatsapp ${isSent ? 'message-sent-whatsapp' : 'message-received-whatsapp'}`;
				messageDiv.setAttribute('data-message-id', data.message.id);
				
				const contentDiv = document.createElement('div');
				contentDiv.className = 'message-content-whatsapp';
				contentDiv.textContent = data.message.message;
				
				const timeDiv = document.createElement('div');
				timeDiv.className = 'message-time-whatsapp';
				// Usar la fecha formateada del servidor si está disponible
				if (data.message.created_at_formatted) {
					timeDiv.textContent = data.message.created_at_formatted;
				} else {
					const date = new Date(data.message.created_at);
					timeDiv.textContent = date.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit', hour12: false });
				}
				
				if (isSent) {
					const checkIcon = document.createElement('i');
					checkIcon.className = 'fa-solid fa-check message-sent-icon';
					timeDiv.appendChild(checkIcon);
				}
				
				messageDiv.appendChild(contentDiv);
				messageDiv.appendChild(timeDiv);
				messagesContainer.appendChild(messageDiv);
				
				// Actualizar lastMessageId
				window.lastMessageId = data.message.id;
				
				// Scroll al final
				messagesContainer.scrollTop = messagesContainer.scrollHeight;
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
		submitButton.disabled = false;
		window.isSendingMessage = false;
	});
	
	return false;
}

// Polling para actualizar mensajes - usar window para evitar conflictos
if (typeof window.pollingInterval === 'undefined') {
	window.pollingInterval = null;
}
if (typeof window.lastMessageId === 'undefined') {
	window.lastMessageId = null;
}

function startPolling(conversationId) {
	// Obtener el último ID de mensaje
	const messagesContainer = document.getElementById('messagesContainer');
	if (messagesContainer) {
		const lastMessage = messagesContainer.querySelector('.message-whatsapp:last-child');
		if (lastMessage) {
			window.lastMessageId = lastMessage.getAttribute('data-message-id');
		}
	}

	// Detener polling anterior si existe
	if (window.pollingInterval) {
		clearInterval(window.pollingInterval);
	}

	// Solo hacer polling si la pestaña está activa
	let isTabActive = true;
	document.addEventListener('visibilitychange', function() {
		isTabActive = !document.hidden;
	});

	window.pollingInterval = setInterval(function() {
		if (!isTabActive || !conversationId) return;

		fetch(`/terapeuta/mensajes/${conversationId}/new?last_message_id=${window.lastMessageId || ''}`, {
			method: 'GET',
			headers: {
				'X-Requested-With': 'XMLHttpRequest',
				'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
				'Accept': 'application/json'
			}
		})
		.then(response => {
			if (!response.ok) {
				// Si hay un error, no hacer nada (evitar spam de errores)
				if (response.status === 500 || response.status === 404) {
					console.warn('Error al obtener nuevos mensajes:', response.status);
					return null;
				}
				throw new Error(`HTTP error! status: ${response.status}`);
			}
			return response.json();
		})
		.then(data => {
			if (!data) return; // Si hubo error, salir
			if (data.messages && data.messages.length > 0) {
				const messagesContainer = document.getElementById('messagesContainer');
				if (messagesContainer) {
					const userId = {{ auth()->id() }};
					data.messages.forEach(msg => {
						// Verificar si el mensaje ya existe en el DOM para evitar duplicados
						const existingMessage = messagesContainer.querySelector(`[data-message-id="${msg.id}"]`);
						if (existingMessage) {
							// Si ya existe, solo actualizar lastMessageId y continuar
							window.lastMessageId = msg.id;
							return;
						}
						
						const isSent = parseInt(msg.sender_id) === userId;
						
						const messageDiv = document.createElement('div');
						messageDiv.className = `message-whatsapp ${isSent ? 'message-sent-whatsapp' : 'message-received-whatsapp'}`;
						messageDiv.setAttribute('data-message-id', msg.id);
						
						const contentDiv = document.createElement('div');
						contentDiv.className = 'message-content-whatsapp';
						contentDiv.textContent = msg.message;
						
						const timeDiv = document.createElement('div');
						timeDiv.className = 'message-time-whatsapp';
						// Usar la fecha formateada del servidor si está disponible, sino convertir
						if (msg.created_at_formatted) {
							timeDiv.textContent = msg.created_at_formatted;
						} else {
							const date = new Date(msg.created_at);
							timeDiv.textContent = date.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit', hour12: false });
						}
						
						if (isSent) {
							const icon = document.createElement('i');
							if (msg.read_at) {
								icon.className = 'fa-solid fa-check-double message-read';
							} else {
								icon.className = 'fa-solid fa-check message-sent-icon';
							}
							timeDiv.appendChild(icon);
						}
						
						messageDiv.appendChild(contentDiv);
						messageDiv.appendChild(timeDiv);
						messagesContainer.appendChild(messageDiv);
						
						window.lastMessageId = msg.id;
					});
					
					// Scroll al final
					messagesContainer.scrollTop = messagesContainer.scrollHeight;
				}
			}
			if (data.last_message_id) {
				window.lastMessageId = data.last_message_id;
			}
		})
		.catch(error => {
			// Solo mostrar error si no es un error de red o parsing esperado
			if (error.name !== 'SyntaxError' && error.message !== 'Failed to fetch') {
				console.error('Error en polling:', error);
			}
		});
	}, 5000); // Polling cada 5 segundos
}

function stopPolling() {
	if (window.pollingInterval) {
		clearInterval(window.pollingInterval);
		window.pollingInterval = null;
	}
}

// Usar una función que se ejecute inmediatamente después de cargar el contenido
(function() {
	const messagesContainer = document.getElementById('messagesContainer');
	if (messagesContainer) {
		messagesContainer.scrollTop = messagesContainer.scrollHeight;
		
		// Iniciar polling si hay una conversación activa
		@if(isset($activeConversation))
			if (typeof startPolling === 'function') {
				startPolling({{ $activeConversation->id }});
			}
		@endif
	}
	
	// Prevenir envíos múltiples del formulario
	const messageForm = document.getElementById('messageForm');
	if (messageForm && !window.messageFormProtected) {
		messageForm.addEventListener('submit', function(e) {
			if (window.isSendingMessage) {
				e.preventDefault();
				e.stopPropagation();
				return false;
			}
		});
		window.messageFormProtected = true;
	}
	
	// Detener polling al salir de la página (solo agregar una vez)
	if (!window.chatPollingCleanupAdded) {
		window.addEventListener('beforeunload', function() {
			if (typeof stopPolling === 'function') {
				stopPolling();
			}
		});
		window.chatPollingCleanupAdded = true;
	}
})();
</script>


