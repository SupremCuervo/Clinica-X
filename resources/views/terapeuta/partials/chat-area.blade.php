@php
    // Obtener el otro usuario en la conversación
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

<!-- Área derecha: Chat principal -->
<div class="chat-main-right">
    <!-- Header del chat con foto y nombre -->
    <div class="chat-header-whatsapp">
        <div class="chat-header-avatar-whatsapp">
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
        <form id="messageForm" onsubmit="return window.enviarMensaje(event, {{ $activeConversation->id }})">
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
</div>

<script>
(function() {
    // Variable global para prevenir envíos múltiples
    if (typeof window.isSendingMessage === 'undefined') {
        window.isSendingMessage = false;
    }
    
    // Función global para enviar mensaje
    window.enviarMensaje = function(event, conversationId) {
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
        fetch('/terapeuta/mensajes', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                conversation_id: conversationId,
                message: message
            }),
            credentials: 'same-origin'
        })
        .then(response => {
            // Verificar si la respuesta es exitosa
            if (!response.ok) {
                return response.text().then(text => {
                    let errorMessage = 'Error al enviar el mensaje';
                    try {
                        const errorData = JSON.parse(text);
                        errorMessage = errorData.message || errorMessage;
                    } catch (e) {
                        // Si no es JSON, usar el texto tal cual
                        if (text) {
                            errorMessage = text;
                        }
                    }
                    throw new Error(errorMessage);
                });
            }
            return response.json();
        })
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
                    // Usar la fecha formateada del servidor si está disponible, sino convertir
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
                console.error('Respuesta del servidor:', data);
                alert('Error al enviar el mensaje: ' + (data.message || 'Respuesta inesperada del servidor'));
            }
        })
        .catch(error => {
            console.error('Error al enviar mensaje:', error);
            alert('Error al enviar el mensaje: ' + (error.message || 'Error desconocido'));
        })
        .finally(() => {
            submitButton.disabled = false;
            messageInput.focus();
            window.isSendingMessage = false;
        });
    };
    
    // Evitar redeclaraciones
    if (window.pollingInterval !== undefined && window.pollingInterval !== null) {
        clearInterval(window.pollingInterval);
        window.pollingInterval = null;
    }
    
    const conversationId = {{ $activeConversation->id }};
    if (typeof window.lastMessageId === 'undefined') {
        window.lastMessageId = null;
    }
    
    // Obtener el último ID de mensaje
    const messagesContainer = document.getElementById('messagesContainer');
    if (messagesContainer) {
        const lastMessage = messagesContainer.querySelector('.message-whatsapp:last-child');
        if (lastMessage) {
            window.lastMessageId = lastMessage.getAttribute('data-message-id');
        }
    }
    
    // Función para iniciar polling
    function startPolling() {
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
                                if (msg.read_at) {
                                    const checkIcon = document.createElement('i');
                                    checkIcon.className = 'fa-solid fa-check-double message-read';
                                    timeDiv.appendChild(checkIcon);
                                } else {
                                    const checkIcon = document.createElement('i');
                                    checkIcon.className = 'fa-solid fa-check message-sent-icon';
                                    timeDiv.appendChild(checkIcon);
                                }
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
            })
            .catch(error => {
                // Silenciar errores para evitar spam en consola
                console.warn('Error al obtener nuevos mensajes:', error);
            });
        }, 3000); // Polling cada 3 segundos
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
    
    // Iniciar polling cuando se carga la página
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', startPolling);
    } else {
        startPolling();
    }
})();
</script>

