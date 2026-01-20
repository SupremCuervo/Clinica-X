// Chat de contacto para visitantes
(function() {
	'use strict';
	
	// Variables globales del chat
	let currentUserId = null;
	let currentConversationId = null;
	let currentContactUserId = null;
	let pollingInterval = null;
	let lastMessageId = null;

	// Inicializar cuando el DOM esté listo
	function initContactoChat() {
		// Obtener el ID del usuario desde un atributo data o meta tag
		const userIdMeta = document.querySelector('meta[name="user-id"]');
		if (userIdMeta) {
			currentUserId = parseInt(userIdMeta.getAttribute('content')) || 0;
		}

		// Event delegation para manejar clics en contactos
		document.addEventListener('click', function(e) {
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
					seleccionarContacto(userId, userName, userPhoto, contactoItem);
				} else {
					console.error('Datos del contacto incompletos:', { userId, userName });
				}
			}
		}, true);

		// Configurar envío de mensajes
		setupMessageSending();
	}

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
		cargarConversacion(userId);
	}

	function cargarConversacion(userId) {
		currentContactUserId = userId;
		const messagesContainer = document.getElementById('contacto-chat-messages');
		const emptyState = document.getElementById('contacto-chat-empty');

		if (!messagesContainer) {
			console.error('No se encontró el contenedor de mensajes');
			return;
		}

		// Mostrar loading
		messagesContainer.innerHTML = '<div style="text-align: center; padding: 20px; color: #999;">Cargando conversación...</div>';

		// Obtener la ruta base
		const baseUrl = window.location.origin;
		const url = `${baseUrl}/contacto/conversacion/${userId}`;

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
				// Intentar obtener más información del error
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

				mostrarMensajes(data.messages || []);
				iniciarPolling();
			} else {
				console.error('Respuesta sin success:', data);
				mostrarMensajes([]);
			}
		})
		.catch(error => {
			console.error('Error al cargar conversación:', error);
			// Mostrar mensaje de error al usuario
			if (messagesContainer) {
				messagesContainer.innerHTML = '<div style="text-align: center; padding: 20px; color: #dc3545;">Error al cargar la conversación. Por favor, intenta de nuevo.</div>';
			}
			// No establecer currentConversationId si hay error
		});
	}

	function mostrarMensajes(messages) {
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

	function iniciarPolling() {
		if (pollingInterval) {
			clearInterval(pollingInterval);
		}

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

		const baseUrl = window.location.origin;
		const url = `${baseUrl}/chat/${currentConversationId}/new?last_message_id=${lastMessageId}`;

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

	function setupMessageSending() {
		// Usar event delegation para el botón de enviar
		document.addEventListener('click', function(e) {
			if (e.target.closest('#btn-send-contacto')) {
				e.preventDefault();
				enviarMensaje();
			}
		});

		// Usar event delegation para Enter en el input
		document.addEventListener('keypress', function(e) {
			if (e.target.id === 'contacto-message-input' && e.key === 'Enter') {
				e.preventDefault();
				enviarMensaje();
			}
		});
	}

	function enviarMensaje() {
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
		const url = `${baseUrl}/visitante/mensajes`;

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

	// Exponer funciones globalmente
	window.seleccionarContacto = seleccionarContacto;
	window.cargarConversacion = cargarConversacion;
	window.initContactoChat = initContactoChat;

	// Inicializar cuando el DOM esté listo
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initContactoChat);
	} else {
		initContactoChat();
	}

	// También inicializar cuando se carga contenido dinámicamente
	const observer = new MutationObserver(function(mutations) {
		mutations.forEach(function(mutation) {
			if (mutation.addedNodes.length > 0) {
				mutation.addedNodes.forEach(function(node) {
					if (node.nodeType === 1 && node.querySelector && node.querySelector('.contacto-item')) {
						console.log('Nuevo contenido de contacto detectado');
						// Asegurar que el currentUserId esté configurado
						if (!currentUserId) {
							const userIdMeta = document.querySelector('meta[name="user-id"]');
							if (userIdMeta) {
								currentUserId = parseInt(userIdMeta.getAttribute('content')) || 0;
							}
						}
					}
				});
			}
		});
	});

	if (document.body) {
		observer.observe(document.body, { childList: true, subtree: true });
	}
})();

