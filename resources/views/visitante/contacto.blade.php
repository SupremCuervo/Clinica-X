<meta name="user-id" content="{{ auth()->id() ?? 0 }}">

<div class="contenedor-contacto-unificado">
	<div class="contacto-layout">
		<!-- Sidebar izquierda: Lista de contactos -->
		<div class="contacto-sidebar-left">
			@if($activeTab === 'administrador')
				@if($administradores->count() > 0)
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
			@else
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
						@if($activeTab === 'administrador')
							Chat directo con los Administradores
						@else
							Chat directo con los Terapeutas
						@endif
					</h3>
					<p class="chat-subtitle" id="chat-subtitle">
						@if($activeTab === 'administrador')
							Contacto directo con los admins del sistema
						@else
							Contacto directo con los terapeutas del sistema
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
(function() {
	'use strict';
	
	const currentUserId = {{ auth()->id() ?? 0 }};
	let currentConversationId = null;
	let currentContactUserId = null;
	let pollingInterval = null;
	let lastMessageId = null;

	// Event delegation para manejar clics en contactos (funciona con contenido cargado dinámicamente)
	// Usar capture phase para asegurar que se capture antes que otros handlers
	document.addEventListener('click', function(e) {
		// Buscar el elemento .contacto-item más cercano
		let elemento = e.target;
		let contactoItem = null;
		
		// Subir por el árbol DOM hasta encontrar .contacto-item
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
			
			console.log('Contacto clickeado:', { userId, userName, userPhoto, elemento: contactoItem });
			
			if (userId && userName) {
				seleccionarContacto(userId, userName, userPhoto, contactoItem);
			} else {
				console.error('Datos del contacto incompletos:', { userId, userName, contactoItem });
			}
		}
	}, true); // true = usar capture phase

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

	fetch(`{{ route('contacto.conversacion', ['userId' => ':userId']) }}`.replace(':userId', userId), {
		method: 'GET',
		headers: {
			'X-Requested-With': 'XMLHttpRequest',
			'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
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
			console.log('Conversación cargada:', { conversationId: currentConversationId, messagesCount: data.messages?.length || 0 });

			// Mostrar mensajes (puede estar vacío si no hay mensajes aún)
			mostrarMensajes(data.messages || []);

			// Iniciar polling para nuevos mensajes
			iniciarPolling();
		} else {
			// Si no hay success pero tampoco hay error, mostrar estado vacío
			mostrarMensajes([]);
		}
	})
	.catch(error => {
		console.error('Error:', error);
		// En caso de error, mostrar estado vacío en lugar de mensaje de error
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

	fetch(`{{ route('chat.new', ['id' => ':id']) }}`.replace(':id', currentConversationId) + `?last_message_id=${lastMessageId}`, {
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

// Manejar envío de mensajes
document.addEventListener('DOMContentLoaded', function() {
	const messageInput = document.getElementById('contacto-message-input');
	const sendButton = document.getElementById('btn-send-contacto');

	if (!messageInput || !sendButton) {
		console.error('No se encontraron los elementos del chat');
		return;
	}

	function enviarMensaje() {
		if (!currentConversationId) {
			alert('Por favor, selecciona un contacto primero');
			console.error('currentConversationId no está definido:', currentConversationId);
			return;
		}

		const message = messageInput.value.trim();
		if (!message) {
			return;
		}

		console.log('Enviando mensaje:', { conversationId: currentConversationId, message: message });

		// Deshabilitar input y botón
		messageInput.disabled = true;
		sendButton.disabled = true;

		fetch('{{ route("visitante.mensajes.store") }}', {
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
				// Limpiar input
				messageInput.value = '';

				// Agregar mensaje a la vista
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
			sendButton.disabled = false;
			messageInput.focus();
		});
	}

	sendButton.addEventListener('click', function(e) {
		e.preventDefault();
		enviarMensaje();
	});
	
	messageInput.addEventListener('keypress', function(e) {
		if (e.key === 'Enter') {
			e.preventDefault();
			enviarMensaje();
		}
	});

	// Exponer funciones al scope global
	window.seleccionarContacto = seleccionarContacto;
	window.cargarConversacion = cargarConversacion;
	
	console.log('Script de contacto inicializado');
})();
</script>

<!-- Event listener global que funciona incluso cuando el contenido se carga dinámicamente -->
<script>
// Este script se ejecuta siempre, incluso cuando el contenido se carga dinámicamente
(function() {
	'use strict';
	
	// Función para manejar clics en contactos
	function handleContactoClick(e) {
		let elemento = e.target;
		let contactoItem = null;
		
		// Buscar .contacto-item en el árbol DOM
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
			
			console.log('Contacto clickeado:', { userId, userName, userPhoto });
			
			if (userId && userName) {
				// Intentar usar la función global si está disponible
				if (window.seleccionarContacto && typeof window.seleccionarContacto === 'function') {
					window.seleccionarContacto(userId, userName, userPhoto, contactoItem);
				} else {
					// Si la función no está disponible, esperar un momento y reintentar
					console.warn('Función seleccionarContacto no disponible aún, reintentando...');
					setTimeout(() => {
						if (window.seleccionarContacto && typeof window.seleccionarContacto === 'function') {
							window.seleccionarContacto(userId, userName, userPhoto, contactoItem);
						} else {
							console.error('Función seleccionarContacto no disponible después de esperar');
							alert('Error: El chat no está completamente cargado. Por favor, recarga la página.');
						}
					}, 500);
				}
			} else {
				console.error('Datos del contacto incompletos:', { userId, userName });
			}
		}
	}
	
	// Registrar el listener con capture phase para que capture antes que otros handlers
	document.addEventListener('click', handleContactoClick, true);
	console.log('Event listener global de contacto registrado');
})();
</script>

@if(isset($selectedTerapeutaId) && $selectedTerapeutaId)
<script>
// Seleccionar automáticamente el terapeuta cuando se carga la página con terapeuta_id
document.addEventListener('DOMContentLoaded', function() {
	setTimeout(function() {
		const terapeutaId = {{ $selectedTerapeutaId }};
		const contactoItem = document.querySelector(`.contacto-item[data-user-id="${terapeutaId}"]`);
		if (contactoItem) {
			const userId = parseInt(contactoItem.getAttribute('data-user-id'));
			const userName = contactoItem.getAttribute('data-user-name');
			const userPhoto = contactoItem.getAttribute('data-user-photo') || '';
			
			// Usar la función global si está disponible
			if (window.seleccionarContacto && typeof window.seleccionarContacto === 'function') {
				window.seleccionarContacto(userId, userName, userPhoto, contactoItem);
			} else {
				// Si no está disponible, esperar un momento y reintentar
				setTimeout(function() {
					if (window.seleccionarContacto && typeof window.seleccionarContacto === 'function') {
						window.seleccionarContacto(userId, userName, userPhoto, contactoItem);
					}
				}, 500);
			}
		}
	}, 300);
});
</script>
@endif

