let currentMainMenu = 0;
let currentSubmenu = 0;

// Configuración de submenús para cada menú principal
export const menuSubmenus = {
    0: ['Perfil', 'Pacientes'],
    1: ['Pacientes', 'Terapeutas'],
    2: ['Información', 'Tratamientos'],
    3: ['Administrador', 'Terapeuta'],
    4: ['Soporte']
};

// Eliminado: Todo el contenido ahora se carga desde el servidor vía AJAX

// Variable global para almacenar los timeouts de búsqueda
window.searchTimeouts = window.searchTimeouts || {};

// Función para manejar la entrada de búsqueda (solo actualiza UI, no busca automáticamente)
function handleSearchInput(tab, value) {
    // Actualizar botón de limpiar
    toggleClearButton(tab);
    // NO ejecutar búsqueda automáticamente - solo se ejecuta con Enter o click en el ícono
}

// Función para mostrar/ocultar botón de limpiar
function toggleClearButton(tab) {
    const inputId = tab === 'pacientes' ? 'search-input-pacientes' : 'search-input-terapeutas';
    const clearBtnId = tab === 'pacientes' ? 'clear-btn-pacientes' : 'clear-btn-terapeutas';
    const input = document.getElementById(inputId);
    const clearBtn = document.getElementById(clearBtnId);
    if (input && clearBtn) {
        if (input.value.trim() !== '') {
            clearBtn.style.display = 'block';
        } else {
            clearBtn.style.display = 'none';
        }
    }
}

// Función para enviar búsqueda
function submitSearch(tab) {
    const inputId = tab === 'pacientes' ? 'search-input-pacientes' : 'search-input-terapeutas';
    const input = document.getElementById(inputId);
    if (input) {
        const query = input.value.trim();
        const url = '/visitante/pacientes/consultar?tab=' + tab + '&ajax=1';
        const searchUrl = query ? url + '&q=' + encodeURIComponent(query) : url;
        
        console.log('Buscando:', query, 'URL:', searchUrl);
        
        if (window.loadContentByUrl && typeof window.loadContentByUrl === 'function') {
            window.loadContentByUrl(searchUrl);
        } else {
            console.error('loadContentByUrl no está disponible');
        }
    } else {
        console.error('Input no encontrado:', inputId);
    }
}

// Función para limpiar búsqueda
function clearSearch(tab) {
    const inputId = tab === 'pacientes' ? 'search-input-pacientes' : 'search-input-terapeutas';
    const input = document.getElementById(inputId);
    if (input) {
        input.value = '';
        toggleClearButton(tab);
        const url = '/visitante/pacientes/consultar?tab=' + tab + '&ajax=1';
        if (window.loadContentByUrl && typeof window.loadContentByUrl === 'function') {
            window.loadContentByUrl(url);
        }
    }
}

// Función global para contactar terapeuta
function contactarTerapeuta(event, terapeutaId) {
    event.preventDefault();
    
    // Limpiar hash y parámetros de búsqueda de la URL
    if (window.location.hash || window.location.search) {
        history.replaceState(null, null, window.location.pathname);
    }
    
    // Activar el menú principal de Contacto (índice 3)
    const principalOptions = document.querySelectorAll('.principal-option');
    if (principalOptions.length > 3) {
        // Desactivar todos los menús principales
        principalOptions.forEach((opt) => {
            const nav = opt.querySelector('.principal-navegation');
            const sel = opt.querySelector('.principal-menu-selection');
            if (nav) nav.classList.remove('principal-active');
            if (sel) sel.classList.remove('principal-active');
        });
        
        // Activar el menú de Contacto (índice 3)
        const contactoOption = principalOptions[3];
        if (contactoOption) {
            const contactoLink = contactoOption.querySelector('.principal-navegation');
            const contactoSelection = contactoOption.querySelector('.principal-menu-selection');
            if (contactoLink) contactoLink.classList.add('principal-active');
            if (contactoSelection) contactoSelection.classList.add('principal-active');
            
            // Actualizar el menú principal actual
            currentMainMenu = 3;
            
            // Actualizar los submenús y activar el submenú de Terapeuta (índice 1)
            updateSubmenus(3, false);
            
            // Activar el submenú de Terapeuta manualmente
            setTimeout(() => {
                const submenuActions = document.querySelector('.submen-actions');
                if (submenuActions) {
                    const submenuLinks = submenuActions.querySelectorAll('.submen-option');
                    if (submenuLinks.length > 1) {
                        // Remover negrita de todos los submenús
                        submenuLinks.forEach(link => {
                            link.style.fontWeight = 'normal';
                        });
                        
                        // Activar el submenú de Terapeuta (índice 1)
                        const terapeutaSubmenu = submenuLinks[1];
                        if (terapeutaSubmenu) {
                            terapeutaSubmenu.style.fontWeight = 'bold';
                            currentSubmenu = 1;
                        }
                    }
                }
            }, 100);
        }
    }
    
    // Cargar el contenido de contacto con el terapeuta
    const url = '/visitante/contacto?ajax=1&tab=terapeuta&terapeuta_id=' + terapeutaId;
    
    // Usar loadContentFromServer directamente
    if (typeof loadContentFromServer === 'function') {
        loadContentFromServer(url);
        
        // Después de cargar, seleccionar automáticamente el terapeuta
        // Intentar varias veces con diferentes delays para asegurar que el DOM esté listo
        const trySelectTerapeuta = (attempt = 0) => {
            setTimeout(() => {
                const contactoItem = document.querySelector(`.contacto-item[data-user-id="${terapeutaId}"]`);
                if (contactoItem) {
                    const userId = parseInt(contactoItem.getAttribute('data-user-id'));
                    const userName = contactoItem.getAttribute('data-user-name');
                    const userPhoto = contactoItem.getAttribute('data-user-photo') || '';
                    
                    if (typeof window.seleccionarContacto === 'function') {
                        window.seleccionarContacto(userId, userName, userPhoto, contactoItem);
                    } else if (attempt < 5) {
                        // Si la función no está disponible, reintentar
                        trySelectTerapeuta(attempt + 1);
                    }
                } else if (attempt < 5) {
                    // Si el elemento no existe, reintentar
                    trySelectTerapeuta(attempt + 1);
                }
            }, attempt === 0 ? 500 : attempt * 300);
        };
        
        trySelectTerapeuta();
    } else if (window.loadContentByUrl && typeof window.loadContentByUrl === 'function') {
        window.loadContentByUrl(url);
        
        // Después de cargar, seleccionar automáticamente el terapeuta
        setTimeout(() => {
            const contactoItem = document.querySelector(`.contacto-item[data-user-id="${terapeutaId}"]`);
            if (contactoItem && typeof window.seleccionarContacto === 'function') {
                const userId = parseInt(contactoItem.getAttribute('data-user-id'));
                const userName = contactoItem.getAttribute('data-user-name');
                const userPhoto = contactoItem.getAttribute('data-user-photo') || '';
                window.seleccionarContacto(userId, userName, userPhoto, contactoItem);
            }
        }, 1000);
    } else {
        // Fallback: recargar directamente
        window.location.href = '/visitante/contacto?tab=terapeuta&terapeuta_id=' + terapeutaId;
    }
}

// Exponer funciones globalmente
window.handleSearchInput = handleSearchInput;
window.submitSearch = submitSearch;
window.toggleClearButton = toggleClearButton;
window.clearSearch = clearSearch;
window.contactarTerapeuta = contactarTerapeuta;

// Funciones para pacientes guardados (disponibles globalmente)
function viewPatient(patientId) {
	// Mostrar modal con indicador de carga
	const modal = document.getElementById('patientModal');
	const modalBody = document.getElementById('patientModalBody');
	if (!modal || !modalBody) {
		console.error('Modal no encontrado');
		return;
	}
	
	modal.style.display = 'flex';
	modalBody.innerHTML = '<div style="text-align: center; padding: 40px;"><i class="fa-solid fa-spinner fa-spin" style="font-size: 48px; color: #4285F4;"></i><p style="margin-top: 20px; color: #3E5C76;">Cargando información del paciente...</p></div>';
	
	fetch(`/visitante/pacientes-guardados/${patientId}/ver?ajax=1`, {
		method: 'GET',
		headers: {
			'X-Requested-With': 'XMLHttpRequest',
			'Accept': 'text/html',
			'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
		}
	})
	.then(response => {
		if (!response.ok) {
			if (response.status === 403) {
				throw new Error('No tienes acceso a este paciente');
			} else if (response.status === 404) {
				throw new Error('Paciente no encontrado');
			} else {
				throw new Error('Error al cargar la información del paciente');
			}
		}
		return response.text();
	})
	.then(html => {
		modalBody.innerHTML = html;
	})
	.catch(error => {
		console.error('Error:', error);
		modalBody.innerHTML = `
			<div style="text-align: center; padding: 40px;">
				<i class="fa-solid fa-exclamation-triangle" style="font-size: 48px; color: #dc3545; margin-bottom: 20px;"></i>
				<p style="color: #dc3545; font-size: 18px; margin-bottom: 20px;">${error.message}</p>
				<button onclick="closePatientModal()" class="boton-regresar-paciente" style="margin-top: 20px;">
					<i class="fa-solid fa-times"></i> Cerrar
				</button>
			</div>
		`;
	});
}

function closePatientModal() {
	const modal = document.getElementById('patientModal');
	if (modal) {
		modal.style.display = 'none';
	}
}

// Función auxiliar para obtener el token CSRF
function getCsrfToken() {
	// Intentar obtener del meta tag
	let token = document.querySelector('meta[name="csrf-token"]')?.content;
	if (token) return token;
	
	// Intentar obtener del input hidden en formularios
	token = document.querySelector('input[name="_token"]')?.value;
	if (token) return token;
	
	// Intentar obtener del cookie
	const cookies = document.cookie.split(';');
	for (let cookie of cookies) {
		const [name, value] = cookie.trim().split('=');
		if (name === 'XSRF-TOKEN') {
			return decodeURIComponent(value);
		}
	}
	
	// Si no se encuentra, intentar obtenerlo del servidor
	console.warn('Token CSRF no encontrado, intentando obtener del servidor...');
	return null;
}

function deletePatient(patientId, buttonElement) {
	if (confirm('¿Estás seguro de que deseas eliminar este paciente de tu lista?')) {
		// Deshabilitar el botón mientras se procesa
		const deleteButton = buttonElement || document.querySelector(`button[onclick*="${patientId}"]`);
		if (!deleteButton) {
			console.error('Botón de eliminar no encontrado');
			return;
		}
		
		const originalText = deleteButton.innerHTML;
		deleteButton.disabled = true;
		deleteButton.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Eliminando...';
		
		// Obtener token CSRF
		const csrfToken = getCsrfToken();
		if (!csrfToken) {
			// Si no hay token, intentar obtenerlo primero
			fetch('/visitante/pacientes?ajax=1', {
				method: 'GET',
				headers: {
					'X-Requested-With': 'XMLHttpRequest',
					'Accept': 'text/html'
				}
			})
			.then(() => {
				// Después de cargar, intentar eliminar de nuevo
				const newToken = getCsrfToken();
				if (!newToken) {
					deleteButton.disabled = false;
					deleteButton.innerHTML = originalText;
					alert('Error: No se pudo obtener el token de seguridad. Por favor, recarga la página.');
					return;
				}
				performDelete(patientId, deleteButton, originalText, newToken);
			})
			.catch(() => {
				deleteButton.disabled = false;
				deleteButton.innerHTML = originalText;
				alert('Error: No se pudo obtener el token de seguridad. Por favor, recarga la página.');
			});
			return;
		}
		
		performDelete(patientId, deleteButton, originalText, csrfToken);
	}
}

function performDelete(patientId, deleteButton, originalText, csrfToken) {
	fetch(`/visitante/pacientes-guardados/${patientId}/eliminar`, {
		method: 'POST',
		headers: {
			'X-Requested-With': 'XMLHttpRequest',
			'Content-Type': 'application/json',
			'Accept': 'application/json',
			'X-CSRF-TOKEN': csrfToken
		},
		credentials: 'same-origin',
		body: JSON.stringify({})
	})
	.then(response => {
		// Si es un error 419, el token CSRF expiró
		if (response.status === 419) {
			throw new Error('Tu sesión ha expirado. Por favor, recarga la página e intenta nuevamente.');
		}
		
		if (!response.ok) {
			return response.json().then(data => {
				throw new Error(data.message || 'Error al eliminar el paciente');
			}).catch(() => {
				throw new Error(`Error al eliminar el paciente (${response.status})`);
			});
		}
		return response.json();
	})
	.then(data => {
		if (data.success) {
			// Mostrar mensaje de éxito
			const successMessage = document.createElement('div');
			successMessage.className = 'alert alert-success';
			successMessage.textContent = data.message || 'Paciente eliminado correctamente';
			successMessage.style.position = 'fixed';
			successMessage.style.top = '20px';
			successMessage.style.right = '20px';
			successMessage.style.zIndex = '9999';
			successMessage.style.padding = '15px 20px';
			successMessage.style.borderRadius = '5px';
			successMessage.style.backgroundColor = '#28a745';
			successMessage.style.color = 'white';
			successMessage.style.boxShadow = '0 4px 12px rgba(0,0,0,0.2)';
			document.body.appendChild(successMessage);
			
			// Recargar después de un breve delay
			setTimeout(() => {
				location.reload();
			}, 1000);
		} else {
			deleteButton.disabled = false;
			deleteButton.innerHTML = originalText;
			alert(data.message || 'Error al eliminar el paciente');
		}
	})
	.catch(error => {
		console.error('Error:', error);
		deleteButton.disabled = false;
		deleteButton.innerHTML = originalText;
		alert('Error al eliminar el paciente: ' + error.message);
	});
}

// Hacer las funciones disponibles globalmente
window.viewPatient = viewPatient;
window.closePatientModal = closePatientModal;
window.deletePatient = deletePatient;

// Función para configurar los botones de pacientes guardados después de cargar contenido dinámico
function setupSavedPatientsButtons() {
	// Configurar event listeners para botones "Ver"
	document.querySelectorAll('.btn-view[onclick*="viewPatient"]').forEach(button => {
		const onclickAttr = button.getAttribute('onclick');
		if (onclickAttr) {
			const match = onclickAttr.match(/viewPatient\((\d+)\)/);
			if (match) {
				const patientId = match[1];
				button.removeAttribute('onclick');
				button.addEventListener('click', function(e) {
					e.preventDefault();
					viewPatient(patientId);
				});
			}
		}
	});
	
	// Configurar event listeners para botones "Eliminar"
	document.querySelectorAll('.btn-delete[onclick*="deletePatient"]').forEach(button => {
		const onclickAttr = button.getAttribute('onclick');
		if (onclickAttr) {
			const match = onclickAttr.match(/deletePatient\((\d+),\s*this\)/);
			if (match) {
				const patientId = match[1];
				button.removeAttribute('onclick');
				button.addEventListener('click', function(e) {
					e.preventDefault();
					deletePatient(patientId, button);
				});
			}
		}
	});
	
	// Asegurar que el modal esté en el DOM
	ensurePatientModalExists();
	
	// Configurar cierre del modal al hacer clic fuera
	setupModalCloseOnClickOutside();
}

// Función para asegurar que el modal exista en el DOM
function ensurePatientModalExists() {
	let modal = document.getElementById('patientModal');
	if (!modal) {
		modal = document.createElement('div');
		modal.id = 'patientModal';
		modal.className = 'patient-modal';
		modal.style.display = 'none';
		modal.innerHTML = `
			<div class="patient-modal-content">
				<span class="patient-modal-close" onclick="closePatientModal()">&times;</span>
				<div id="patientModalBody"></div>
			</div>
		`;
		document.body.appendChild(modal);
	}
}

// Función para configurar el cierre del modal al hacer clic fuera
function setupModalCloseOnClickOutside() {
	const modal = document.getElementById('patientModal');
	if (modal) {
		// Remover listeners anteriores si existen
		modal.removeEventListener('click', handleModalClick);
		modal.addEventListener('click', handleModalClick);
	}
}

function handleModalClick(event) {
	const modal = document.getElementById('patientModal');
	if (event.target === modal) {
		closePatientModal();
	}
}

document.addEventListener('DOMContentLoaded', function() {
    // Botón de salir - redirigir al login
    const exitButton = document.querySelector('.button-exit');
    if (exitButton) {
        exitButton.addEventListener('click', function(e) {
            e.preventDefault();
            window.location.href = '/login';
        });
    }

    // Obtener todos los menús principales
    const principalOptions = document.querySelectorAll('.principal-option');
    
    principalOptions.forEach((option, index) => {
        const link = option.querySelector('.principal-navegation');
        const selection = option.querySelector('.principal-menu-selection');
        
        if (link) {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Desactivar todos los menús principales
                principalOptions.forEach((opt) => {
                    const nav = opt.querySelector('.principal-navegation');
                    const sel = opt.querySelector('.principal-menu-selection');
                    if (nav) nav.classList.remove('principal-active');
                    if (sel) sel.classList.remove('principal-active');
                });
                
                // Activar el menú seleccionado
                link.classList.add('principal-active');
                if (selection) selection.classList.add('principal-active');
                
                // Actualizar el menú principal actual
                currentMainMenu = index;
                
                // Actualizar los submenús y activar el primero automáticamente
                updateSubmenus(index, true);
            });
        }
    });

    // Inicializar submenús sin activar ninguno
    initializeSubmenus();

    // Funcionalidad de búsqueda
    initSearch();
});

// Función para extraer texto de HTML
function extractTextFromHTML(html) {
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = html;
    return tempDiv.textContent || tempDiv.innerText || '';
}

// Función para generar la base de datos de búsqueda dinámicamente
function generateSearchDatabase() {
    const database = [];
    
    // Iterar sobre todos los menús y submenús
    Object.keys(menuSubmenus).forEach(menuIndex => {
        const submenus = menuSubmenus[menuIndex];
        const menuNumber = parseInt(menuIndex) + 1;
        
        submenus.forEach((submenuName, submenuIndex) => {
            // El contenido ahora se carga desde el servidor, solo guardamos el título
            database.push({
                title: submenuName,
                path: `Menu ${menuNumber} > ${submenuName}`,
                menuIndex: parseInt(menuIndex),
                submenuIndex: submenuIndex,
                content: '', // Contenido se carga dinámicamente
                fullContent: ''
            });
        });
    });
    
    return database;
}

// Base de datos de búsqueda - generada dinámicamente
const searchDatabase = generateSearchDatabase();

// Función para inicializar la búsqueda
function initSearch() {
    const searchButton = document.querySelector('.search-button');
    const searchCancel = document.querySelector('.search-cancel');
    const searchInput = document.querySelector('.search-input');
    const searchContainer = document.querySelector('.search');
    
    if (!searchButton || !searchCancel || !searchInput || !searchContainer) return;
    
    // Crear contenedor de resultados
    const resultsContainer = document.createElement('div');
    resultsContainer.className = 'search-results';
    searchContainer.appendChild(resultsContainer);
    
    // Event listener para el botón de búsqueda
    searchButton.addEventListener('click', function(e) {
        e.preventDefault();
        performSearch(searchInput.value.trim(), resultsContainer);
    });
    
    // Event listener para buscar al presionar Enter
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            performSearch(searchInput.value.trim(), resultsContainer);
        }
    });
    
    // Event listener para el botón cancelar
    searchCancel.addEventListener('click', function(e) {
        e.preventDefault();
        searchInput.value = '';
        resultsContainer.classList.remove('active');
        resultsContainer.innerHTML = '';
    });
    
    // Cerrar resultados al hacer clic fuera
    document.addEventListener('click', function(e) {
        if (!searchContainer.contains(e.target)) {
            resultsContainer.classList.remove('active');
        }
    });
}

// Función para realizar la búsqueda
function performSearch(query, resultsContainer) {
    if (!query) {
        resultsContainer.classList.remove('active');
        resultsContainer.innerHTML = '';
        return;
    }
    
    // Buscar en la base de datos (títulos, rutas y contenido)
    const results = searchDatabase.filter(item => {
        const searchText = query.toLowerCase();
        const titleMatch = item.title.toLowerCase().includes(searchText);
        const pathMatch = item.path.toLowerCase().includes(searchText);
        const contentMatch = item.content && item.content.toLowerCase().includes(searchText);
        
        return titleMatch || pathMatch || contentMatch;
    });
    
    // Limpiar resultados anteriores
    resultsContainer.innerHTML = '';
    
    if (results.length === 0) {
        resultsContainer.innerHTML = '<div class="search-result-item"><p>No se encontraron resultados</p></div>';
        resultsContainer.classList.add('active');
        return;
    }
    
    // Mostrar resultados
    results.forEach(result => {
        const resultItem = document.createElement('div');
        resultItem.className = 'search-result-item';
        
        // Resaltar el texto encontrado en el contenido si aplica
        let contentPreview = '';
        if (result.content) {
            const searchText = query.toLowerCase();
            const contentLower = result.content.toLowerCase();
            const index = contentLower.indexOf(searchText);
            
            if (index !== -1) {
                // Encontrar el texto, mostrar contexto alrededor
                const start = Math.max(0, index - 40);
                const end = Math.min(result.content.length, index + searchText.length + 40);
                let preview = result.content.substring(start, end);
                
                // Resaltar el texto encontrado (si es posible)
                const searchRegex = new RegExp(`(${query})`, 'gi');
                preview = preview.replace(searchRegex, '<strong>$1</strong>');
                
                contentPreview = (start > 0 ? '...' : '') + preview + (end < result.content.length ? '...' : '');
            } else if (result.content.length > 0) {
                // Si no se encontró pero hay contenido, mostrar un preview
                contentPreview = result.content.substring(0, 80) + (result.content.length > 80 ? '...' : '');
            }
        }
        
        resultItem.innerHTML = `
            <div class="search-result-title">${result.title}</div>
            <div class="search-result-path">${result.path}</div>
            ${contentPreview ? `<div class="search-result-content">${contentPreview}</div>` : ''}
        `;
        
        resultItem.addEventListener('click', function() {
            // Navegar al lugar seleccionado
            navigateToResult(result.menuIndex, result.submenuIndex);
            resultsContainer.classList.remove('active');
        });
        
        resultsContainer.appendChild(resultItem);
    });
    
    resultsContainer.classList.add('active');
}

// Función para navegar al resultado seleccionado
function navigateToResult(menuIndex, submenuIndex) {
    // Mostrar el submenú cuando se navega desde cualquier botón
    const subMenu = document.querySelector('.sub-menu');
    if (subMenu) {
        subMenu.style.display = 'flex';
    }
    
    // Activar el menú principal correspondiente
    const principalOptions = document.querySelectorAll('.principal-option');
    if (principalOptions[menuIndex]) {
        const link = principalOptions[menuIndex].querySelector('.principal-navegation');
        const selection = principalOptions[menuIndex].querySelector('.principal-menu-selection');
        
        if (link) {
            // Desactivar todos los menús
            principalOptions.forEach((opt) => {
                const nav = opt.querySelector('.principal-navegation');
                const sel = opt.querySelector('.principal-menu-selection');
                if (nav) nav.classList.remove('principal-active');
                if (sel) sel.classList.remove('principal-active');
            });
            
            // Activar el menú seleccionado
            link.classList.add('principal-active');
            if (selection) selection.classList.add('principal-active');
            
            currentMainMenu = menuIndex;
            
            // Actualizar submenús sin activar ninguno automáticamente
            updateSubmenus(menuIndex, false);
            
            // Activar el submenú específico después de un pequeño delay
            setTimeout(() => {
                const submenuActions = document.querySelector('.submen-actions');
                if (submenuActions) {
                    const submenuLinks = submenuActions.querySelectorAll('.submen-option');
                    if (submenuLinks[submenuIndex]) {
                        // Remover negrita de todos
                        submenuLinks.forEach(link => {
                            link.style.fontWeight = 'normal';
                        });
                        // Activar el submenú seleccionado
                        submenuLinks[submenuIndex].style.fontWeight = 'bold';
                        updateContent(menuIndex, submenuIndex);
                    }
                }
            }, 100);
        }
    }
}

// Función para inicializar los submenús sin activar ninguno
function initializeSubmenus() {
    const submenuActions = document.querySelector('.submen-actions');
    const containsDiv = document.querySelector('.contains');
    const subMenu = document.querySelector('.sub-menu');
    
    if (!submenuActions || !containsDiv) return;
    
    // Verificar si el mensaje de bienvenida está visible (ahora está fuera de contains)
    const bienvenida = document.querySelector('.contenedor-bienvenida');
    // El mensaje de bienvenida está visible si existe y no tiene display:none
    const isWelcomeVisible = bienvenida && 
        (bienvenida.style.display === '' || bienvenida.style.display !== 'none') &&
        window.getComputedStyle(bienvenida).display !== 'none';
    
    // Ocultar el submenú si el mensaje de bienvenida está visible
    if (isWelcomeVisible && subMenu) {
        subMenu.style.display = 'none';
    } else if (subMenu) {
        subMenu.style.display = 'flex';
    }
    
    // Limpiar submenús actuales
    submenuActions.innerHTML = '';
    
    // NO limpiar el contenido del div contains - dejar el HTML inicial (mensaje de bienvenida)
    // El contenido solo se limpiará cuando el usuario seleccione un submenú
    
    // Obtener submenús del primer menú principal (Menu 1)
    const submenus = menuSubmenus[0] || [];
    
    // Crear nuevos submenús sin activar ninguno
    submenus.forEach((submenuName, index) => {
        const submenuLink = document.createElement('a');
        submenuLink.href = '#';
        submenuLink.className = 'submen-option';
        
        // Si solo hay un submenú, agregar clase 'unico' para bordes redondeados en las 4 esquinas
        if (submenus.length === 1) {
            submenuLink.classList.add('unico');
        } else {
            // Agregar clase 'primero' al primer elemento
            if (index === 0) {
                submenuLink.classList.add('primero');
            }
            
            // Agregar clase 'ultimo' al último elemento
            if (index === submenus.length - 1) {
                submenuLink.classList.add('ultimo');
            }
        }
        
        submenuLink.textContent = submenuName;
        
        // Event listener para cada submenú
        submenuLink.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Mostrar el submenú cuando se hace clic en cualquier opción
            if (subMenu) {
                subMenu.style.display = 'flex';
            }
            
            // Remover negrita de todos los submenús
            submenuActions.querySelectorAll('.submen-option').forEach(link => {
                link.style.fontWeight = 'normal';
            });
            
            // Agregar negrita al submenú seleccionado
            submenuLink.style.fontWeight = 'bold';
            
            // Si es el perfil (submenu 0), asegurar que el contenido de Blade esté visible
            if (index === 0) {
                showPerfil();
                currentSubmenu = index;
                return; // No actualizar contenido, dejar el de Blade
            }
            
            // Actualizar contenido para otros submenús
            currentSubmenu = index;
            updateContent(0, index);
        });
        
        submenuActions.appendChild(submenuLink);
    });
}

// Función para actualizar los submenús según el menú principal seleccionado
function updateSubmenus(menuIndex, activateFirst = true) {
    const submenuActions = document.querySelector('.submen-actions');
    const containsDiv = document.querySelector('.contains');
    const subMenu = document.querySelector('.sub-menu');
    
    if (!submenuActions || !containsDiv) return;
    
    // Mostrar el submenú cuando se cambia de menú principal
    if (subMenu) {
        subMenu.style.display = 'flex';
    }
    
    // Limpiar submenús actuales
    submenuActions.innerHTML = '';
    
    // No limpiar el contenido del contains aquí - se manejará en updateContent
    
    // Obtener submenús para este menú principal
    const submenus = menuSubmenus[menuIndex] || [];
    
    // Crear nuevos submenús
    submenus.forEach((submenuName, index) => {
        const submenuLink = document.createElement('a');
        submenuLink.href = '#';
        submenuLink.className = 'submen-option';
        
        // Si solo hay un submenú, agregar clase 'unico' para bordes redondeados en las 4 esquinas
        if (submenus.length === 1) {
            submenuLink.classList.add('unico');
        } else {
            // Agregar clase 'primero' al primer elemento
            if (index === 0) {
                submenuLink.classList.add('primero');
            }
            
            // Agregar clase 'ultimo' al último elemento
            if (index === submenus.length - 1) {
                submenuLink.classList.add('ultimo');
            }
        }
        
        submenuLink.textContent = submenuName;
        
        // Event listener para cada submenú
        submenuLink.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remover negrita de todos los submenús
            submenuActions.querySelectorAll('.submen-option').forEach(link => {
                link.style.fontWeight = 'normal';
            });
            
            // Agregar negrita al submenú seleccionado
            submenuLink.style.fontWeight = 'bold';
            
            // Si es el perfil (menu 0, submenu 0), asegurar que el contenido de Blade esté visible
            if (menuIndex === 0 && index === 0) {
                showPerfil();
                currentSubmenu = index;
                return; // No actualizar contenido, dejar el de Blade
            }
            
            // Si es Consultar (menu 1), cargar contenido desde el servidor
            if (menuIndex === 1) {
                const tab = index === 0 ? 'pacientes' : 'terapeutas';
                const url = '/visitante/pacientes/consultar?tab=' + tab + '&ajax=1';
                loadContentFromServer(url);
                currentSubmenu = index;
                return;
            }
            
            // Actualizar contenido para otros submenús
            currentSubmenu = index;
            updateContent(menuIndex, index);
        });
        
        submenuActions.appendChild(submenuLink);
    });
    
    // Activar el primer submenú solo si se solicita
    if (activateFirst && submenus.length > 0) {
        const firstSubmenu = submenuActions.querySelector('.submen-option');
        if (firstSubmenu) {
            firstSubmenu.style.fontWeight = 'bold';
            // Si es el perfil (menu 0, submenu 0), mostrar el perfil directamente
            if (menuIndex === 0) {
                showPerfil();
                currentSubmenu = 0;
            } else {
                updateContent(menuIndex, 0);
            }
        }
    }
}

// Función auxiliar para mostrar el perfil correctamente
function showPerfil() {
    const containsDiv = document.querySelector('.contains');
    if (!containsDiv) return;
    
    // Ocultar mensaje de bienvenida si existe (ahora está fuera de contains)
    const bienvenida = document.querySelector('.contenedor-bienvenida');
    if (bienvenida) {
        bienvenida.style.display = 'none';
    }
    
    // Ocultar contenido dinámico si existe
    const dynamicContent = containsDiv.querySelector('.dynamic-content');
    if (dynamicContent) {
        dynamicContent.style.display = 'none';
    }
    
    // Mostrar el div contains (que contiene el perfil)
    containsDiv.style.display = 'block';
    
    // Asegurarse de que el div interno del perfil esté visible
    const perfilDiv = containsDiv.querySelector('div');
    if (perfilDiv) {
        perfilDiv.style.display = 'block';
    }
}

// Función para cargar contenido desde el servidor
function loadContentFromServer(url) {
    const containsDiv = document.querySelector('.contains');
    if (!containsDiv) return;
    
    // Ocultar bienvenida cuando se muestra contenido dinámico
    const bienvenida = document.querySelector('.contenedor-bienvenida');
    if (bienvenida) {
        bienvenida.style.display = 'none';
    }
    
    // Ocultar el perfil si está visible
    const perfilDiv = containsDiv.querySelector('div');
    if (perfilDiv) {
        perfilDiv.style.display = 'none';
    }
    
    // Mostrar el div contains
    containsDiv.style.display = 'block';
    
    // Eliminar contenido dinámico anterior si existe
    const dynamicContent = containsDiv.querySelector('.dynamic-content');
    if (dynamicContent) {
        dynamicContent.remove();
    }
    
    // Crear contenedor para contenido dinámico
    const dynamicDiv = document.createElement('div');
    dynamicDiv.className = 'dynamic-content';
    dynamicDiv.innerHTML = '<p>Cargando...</p>';
    containsDiv.appendChild(dynamicDiv);
    
    // Cargar contenido desde el servidor
    fetch(url, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'text/html',
        }
    })
    .then(response => {
        if (!response.ok) {
            // Obtener más información del error
            return response.text().then(text => {
                console.error('Error response:', response.status, response.statusText, text);
                throw new Error(`Error ${response.status}: ${response.statusText}`);
            });
        }
        return response.text();
    })
    .then(html => {
        dynamicDiv.innerHTML = html;
        // Asegurar que las funciones estén disponibles después de cargar contenido dinámico
        console.log('Contenido cargado desde:', url);
        
        // Ejecutar scripts dentro del contenido cargado
        // Usar un enfoque más simple: ejecutar directamente, pero ignorar errores de scripts incompletos
        const scripts = dynamicDiv.querySelectorAll('script');
        scripts.forEach(oldScript => {
            try {
                const scriptContent = oldScript.innerHTML || oldScript.textContent || '';
                const trimmedContent = scriptContent.trim();
                
                if (!trimmedContent) {
                    if (oldScript.parentNode) {
                        oldScript.parentNode.removeChild(oldScript);
                    }
                    return;
                }
                
                // Intentar ejecutar el script
                try {
                    // Usar setTimeout para ejecutar de forma asíncrona y evitar bloquear
                    setTimeout(() => {
                        try {
                            const scriptFunction = new Function(trimmedContent);
                            scriptFunction();
                        } catch (functionError) {
                            // Si es error de "end of input", el script está incompleto - ignorarlo silenciosamente
                            if (!functionError.message || !functionError.message.includes('Unexpected end of input')) {
                                // Solo registrar errores que no sean "end of input"
                                console.warn('Error ejecutando script:', functionError.message);
                            }
                        }
                    }, 0);
                } catch (error) {
                    // Ignorar errores al crear el Function
                    if (!error.message || !error.message.includes('Unexpected end of input')) {
                        console.warn('Error procesando script:', error.message);
                    }
                }
                
                // Remover el script después de intentar ejecutarlo
                if (oldScript.parentNode) {
                    oldScript.parentNode.removeChild(oldScript);
                }
            } catch (error) {
                // Ignorar todos los errores y simplemente remover el script
                try {
                    if (oldScript.parentNode) {
                        oldScript.parentNode.removeChild(oldScript);
                    }
                } catch (removeError) {
                    // Ignorar
                }
            }
        });
        
        // Re-asignar event listeners a los inputs de búsqueda si existen
        const pacientesInput = document.getElementById('search-input-pacientes');
        const terapeutasInput = document.getElementById('search-input-terapeutas');
        
        if (pacientesInput) {
            pacientesInput.oninput = function() {
                handleSearchInput('pacientes', this.value);
            };
            pacientesInput.onkeypress = function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    submitSearch('pacientes');
                }
            };
        }
        
        if (terapeutasInput) {
            terapeutasInput.oninput = function() {
                handleSearchInput('terapeutas', this.value);
            };
            terapeutasInput.onkeypress = function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    submitSearch('terapeutas');
                }
            };
        }
        
        // Configurar event listeners para botones de pacientes guardados
        setupSavedPatientsButtons();
    })
    .catch(error => {
        console.error('Error al cargar contenido:', error);
        console.error('URL:', url);
        dynamicDiv.innerHTML = '<p>Error al cargar el contenido. Por favor, intenta de nuevo.</p><p style="font-size: 12px; color: #666;">' + error.message + '</p>';
    });
}

// Función para actualizar el contenido en el div contains
function updateContent(menuIndex, submenuIndex) {
    const containsDiv = document.querySelector('.contains');
    if (!containsDiv) return;
    
    // Si es el perfil (menu 0, submenu 0), mostrar el contenido de Blade
    if (menuIndex === 0 && submenuIndex === 0) {
        showPerfil();
        return; // No actualizar contenido, dejar el de Blade
    }
    
    // Si es Personal > Pacientes (menu 0, submenu 1), cargar desde el servidor
    if (menuIndex === 0 && submenuIndex === 1) {
        const url = '/visitante/pacientes?ajax=1';
        loadContentFromServer(url);
        return;
    }
    
    // Si es Consultar (menu 1), cargar desde el servidor
    if (menuIndex === 1) {
        const tab = submenuIndex === 0 ? 'pacientes' : 'terapeutas';
        const url = '/visitante/pacientes/consultar?tab=' + tab + '&ajax=1';
        loadContentFromServer(url);
        return;
    }
    
    // Si es Transparencia (menu 2), cargar desde el servidor
    if (menuIndex === 2) {
        const tab = submenuIndex === 0 ? 'informacion' : 'tratamientos';
        const url = '/visitante/transparencia?tab=' + tab + '&ajax=1';
        loadContentFromServer(url);
        return;
    }
    
    // Si es Contacto (menu 3), cargar desde el servidor
    if (menuIndex === 3) {
        const tab = submenuIndex === 0 ? 'administrador' : 'terapeuta';
        const url = '/visitante/contacto?tab=' + tab + '&ajax=1';
        loadContentFromServer(url);
        return;
    }
    
    // Si es Ayuda (menu 4), cargar desde el servidor
    if (menuIndex === 4) {
        const url = '/visitante/ayuda?ajax=1';
        loadContentFromServer(url);
        return;
    }
    
    // Si no hay ruta definida, mostrar mensaje
    loadContentFromServer('/visitante/ayuda?ajax=1'); // Fallback a ayuda
}
document.addEventListener('DOMContentLoaded', function () {
    // cuando se haga click en la imagen del usuario -> activar Menu 1, Submenu 1
    document.querySelectorAll('.bar-link-image').forEach(function(a){
        a.addEventListener('click', function(e){
            e.preventDefault();
            navigateToResult(0, 0);
        });
    });

    // cuando se haga click en el texto del usuario -> activar Menu 1, Submenu 1
    document.querySelectorAll('.bar-link-text').forEach(function(a){
        a.addEventListener('click', function(e){
            e.preventDefault();
            navigateToResult(0, 0);
        });
    });

    // Botón "revisar" (Conocer el Hospital) -> Transparencia menu, submenu Información
    const revisarButton = document.querySelector('.Boton1.revisar');
    if (revisarButton) {
        revisarButton.addEventListener('click', function(e) {
            e.preventDefault();
            // Mostrar el submenú cuando se navega desde el botón
            const subMenu = document.querySelector('.sub-menu');
            if (subMenu) {
                subMenu.style.display = 'flex';
            }
            navigateToResult(2, 0); // Menu 2 (Transparencia), Submenu 0 (Información)
        });
    }

    // Botón "consultar" (Consultar algún paciente) -> Consultar menu, submenu Pacientes
    const consultarButton = document.querySelector('.Boton1.consultar');
    if (consultarButton) {
        consultarButton.addEventListener('click', function(e) {
            e.preventDefault();
            // Mostrar el submenú cuando se navega desde el botón
            const subMenu = document.querySelector('.sub-menu');
            if (subMenu) {
                subMenu.style.display = 'flex';
            }
            navigateToResult(1, 0); // Menu 1 (Consultar), Submenu 0 (Pacientes)
        });
    }
    
    // Exponer función globalmente para uso en vistas Blade
    window.loadContentByUrl = loadContentFromServer;
});

