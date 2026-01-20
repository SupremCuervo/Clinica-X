document.addEventListener('DOMContentLoaded', function() {
	const messageForm = document.getElementById('messageForm');
	const messageInput = document.getElementById('messageInput');
	const messagesContainer = document.getElementById('messagesContainer');
	const conversationId = messageForm ? messageForm.querySelector('input[name="conversation_id"]')?.value : null;
	
	if (!conversationId) {
		return;
	}
	
	// Auto-scroll al último mensaje
	function scrollToBottom() {
		if (messagesContainer) {
			messagesContainer.scrollTop = messagesContainer.scrollHeight;
		}
	}
	
	// Cargar mensajes desde JSON o BD
	function loadMessages() {
		if (!conversationId) {
			return;
		}
		
		fetch(`/visitante/chat/${conversationId}/messages`)
			.then(response => response.json())
			.then(data => {
				if (messagesContainer && data.messages) {
					messagesContainer.innerHTML = '';
					data.messages.forEach(message => {
						const messageDiv = createMessageElement(message);
						messagesContainer.appendChild(messageDiv);
					});
					scrollToBottom();
				}
			})
			.catch(error => {
				console.error('Error loading messages:', error);
			});
	}
	
	// Crear elemento de mensaje tipo WhatsApp
	function createMessageElement(message) {
		const div = document.createElement('div');
		const isSent = message.sender_type === 'visitante';
		div.className = `message-whatsapp ${isSent ? 'message-sent-whatsapp' : 'message-received-whatsapp'}`;
		
		const content = document.createElement('div');
		content.className = 'message-content-whatsapp';
		content.textContent = message.message;
		
		const time = document.createElement('div');
		time.className = 'message-time-whatsapp';
		const date = new Date(message.created_at);
		time.textContent = date.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' });
		
		// Agregar icono de lectura si es mensaje enviado
		if (isSent) {
			const icon = document.createElement('i');
			if (message.read_at) {
				icon.className = 'fa-solid fa-check-double message-read';
			} else {
				icon.className = 'fa-solid fa-check message-sent-icon';
			}
			time.appendChild(icon);
		}
		
		div.appendChild(content);
		div.appendChild(time);
		
		return div;
	}
	
	// Enviar mensaje
	if (messageForm) {
		messageForm.addEventListener('submit', function(e) {
			e.preventDefault();
			
			const message = messageInput.value.trim();
			if (!message) {
				return;
			}
			
			const formData = new FormData(messageForm);
			const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
			
			fetch(messageForm.action, {
				method: 'POST',
				headers: {
					'X-CSRF-TOKEN': csrfToken,
					'Accept': 'application/json',
				},
				body: formData
			})
			.then(response => response.json())
			.then(data => {
				if (data.success) {
					messageInput.value = '';
					loadMessages();
				}
			})
			.catch(error => {
				console.error('Error sending message:', error);
				alert('Error al enviar el mensaje. Intenta nuevamente.');
			});
		});
	}
	
	// Enviar con Enter
	if (messageInput) {
		messageInput.addEventListener('keypress', function(e) {
			if (e.key === 'Enter' && !e.shiftKey) {
				e.preventDefault();
				if (messageForm) {
					messageForm.dispatchEvent(new Event('submit'));
				}
			}
		});
	}
	
	// Polling para nuevos mensajes cada 3 segundos
	if (conversationId) {
		setInterval(loadMessages, 3000);
	}
	
	// Scroll inicial
	scrollToBottom();
});
