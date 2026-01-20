<div class="contenedor-chat-whatsapp">
	<div class="chat-layout-whatsapp">
		<!-- Sidebar izquierda: Lista de conversaciones con foto y nombre -->
		<div class="chat-sidebar-left">
			<div class="chat-sidebar-header">
				<h3 class="sidebar-title">Conversaciones</h3>
			</div>
			<div class="conversations-list-whatsapp">
				@foreach($conversations as $conversation)
				<a href="#" 
				   class="conversation-item-whatsapp {{ isset($activeConversation) && $activeConversation->id === $conversation->id ? 'active' : '' }}"
				   onclick="cargarConversacion(event, {{ $conversation->id }})">
					<div class="conversation-avatar-whatsapp">
						@php
							$especialistaUser = \App\Models\User::find($conversation->especialista_id);
						@endphp
						@if($especialistaUser && $especialistaUser->profile_image)
							<img src="{{ $especialistaUser->profile_photo_url }}" alt="{{ $especialistaUser->name }}">
						@else
							<i class="fa-solid fa-user"></i>
						@endif
					</div>
					<div class="conversation-info-whatsapp">
						<div class="conversation-name-whatsapp">{{ $especialistaUser->name ?? 'Terapeuta' }}</div>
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
			</div>
		</div>

		<!-- Área derecha: Chat principal -->
		<div class="chat-main-right">
			@if(isset($activeConversation))
				<!-- Header del chat con foto y nombre -->
				<div class="chat-header-whatsapp">
					<div class="chat-header-avatar-whatsapp">
						@php
							$activeEspecialistaUser = \App\Models\User::find($activeConversation->especialista_id);
						@endphp
						@if($activeEspecialistaUser && $activeEspecialistaUser->profile_image)
							<img src="{{ $activeEspecialistaUser->profile_photo_url }}" alt="{{ $activeEspecialistaUser->name }}">
						@else
							<i class="fa-solid fa-user"></i>
						@endif
					</div>
					<div class="chat-header-info-whatsapp">
						<h4 class="chat-header-name">{{ $activeEspecialistaUser->name ?? 'Terapeuta' }}</h4>
						<p class="chat-header-specialty">{{ $activeEspecialistaUser->employee->specialty ?? 'N/A' }}</p>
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
					<form id="messageForm" onsubmit="enviarMensaje(event, {{ $activeConversation->id }})">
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
						<button type="submit" class="btn-send-whatsapp">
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
// Función para cargar una conversación
function cargarConversacion(event, conversationId) {
	event.preventDefault();
	const url = '/visitante/chat/' + conversationId + '?ajax=1';
	if (window.loadContentByUrl && typeof window.loadContentByUrl === 'function') {
		window.loadContentByUrl(url);
	}
}

// Función para enviar mensaje con AJAX
function enviarMensaje(event, conversationId) {
	event.preventDefault();
	
	const form = event.target;
	const messageInput = form.querySelector('#messageInput');
	const message = messageInput.value.trim();
	
	if (!message) {
		return;
	}
	
	// Deshabilitar el formulario mientras se envía
	const submitButton = form.querySelector('button[type="submit"]');
	submitButton.disabled = true;
	
	// Enviar mensaje con AJAX
	fetch('{{ route("chat.store") }}', {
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
			// Limpiar el input
			messageInput.value = '';
			
			// Recargar la conversación para mostrar el nuevo mensaje
			const url = '/visitante/chat/' + conversationId + '?ajax=1';
			if (window.loadContentByUrl && typeof window.loadContentByUrl === 'function') {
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
		submitButton.disabled = false;
	});
}

// Variable global para el polling
let pollingInterval = null;
let lastMessageId = null;

// Función para iniciar polling
function startPolling(conversationId) {
	// Detener polling anterior si existe
	if (pollingInterval) {
		clearInterval(pollingInterval);
	}
	
	// Obtener el último ID de mensaje
	const messagesContainer = document.getElementById('messagesContainer');
	if (messagesContainer) {
		const lastMessage = messagesContainer.querySelector('.message-whatsapp:last-child');
		if (lastMessage && lastMessage.dataset.messageId) {
			lastMessageId = lastMessage.dataset.messageId;
		}
	}
	
	// Solo hacer polling si la pestaña está activa
	let isTabActive = true;
	document.addEventListener('visibilitychange', function() {
		isTabActive = !document.hidden;
	});
	
	// Polling cada 5 segundos
	pollingInterval = setInterval(function() {
		if (!isTabActive) {
			return; // No hacer polling si la pestaña no está activa
		}
		
		fetch(`{{ route('chat.new', ['id' => '']) }}${conversationId}/new?last_message_id=${lastMessageId || ''}`, {
			method: 'GET',
			headers: {
				'X-Requested-With': 'XMLHttpRequest',
				'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
			}
		})
		.then(response => response.json())
		.then(data => {
			if (data.messages && data.messages.length > 0) {
				// Agregar nuevos mensajes al contenedor
				const messagesContainer = document.getElementById('messagesContainer');
				if (messagesContainer) {
					const userId = {{ auth()->id() }};
					data.messages.forEach(msg => {
						const isSent = parseInt(msg.sender_id) === userId;
						
						const messageDiv = document.createElement('div');
						messageDiv.className = `message-whatsapp ${isSent ? 'message-sent-whatsapp' : 'message-received-whatsapp'}`;
						messageDiv.dataset.messageId = msg.id;
						
						const contentDiv = document.createElement('div');
						contentDiv.className = 'message-content-whatsapp';
						contentDiv.textContent = msg.message;
						
						const timeDiv = document.createElement('div');
						timeDiv.className = 'message-time-whatsapp';
						const date = new Date(msg.created_at);
						timeDiv.textContent = date.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' });
						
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
						
						lastMessageId = msg.id;
					});
					
					// Scroll al final
					messagesContainer.scrollTop = messagesContainer.scrollHeight;
				}
			}
			
			if (data.last_message_id) {
				lastMessageId = data.last_message_id;
			}
		})
		.catch(error => {
			console.error('Error en polling:', error);
		});
	}, 5000);
}

// Detener polling cuando se sale de la conversación
function stopPolling() {
	if (pollingInterval) {
		clearInterval(pollingInterval);
		pollingInterval = null;
	}
}

document.addEventListener('DOMContentLoaded', function() {
	const messagesContainer = document.getElementById('messagesContainer');
	if (messagesContainer) {
		messagesContainer.scrollTop = messagesContainer.scrollHeight;
		
		// Iniciar polling si hay una conversación activa
		@if(isset($activeConversation))
			// Guardar IDs de mensajes en los elementos
			const messages = messagesContainer.querySelectorAll('.message-whatsapp');
			const messageIds = {!! $activeConversation->messages->pluck('id')->toJson() !!};
			messages.forEach((msg, index) => {
				if (messageIds[index]) {
					msg.dataset.messageId = messageIds[index];
					lastMessageId = messageIds[index];
				}
			});
			
			startPolling({{ $activeConversation->id }});
		@endif
	}
	
	// Detener polling cuando se cambia de página
	window.addEventListener('beforeunload', stopPolling);
});
</script>
