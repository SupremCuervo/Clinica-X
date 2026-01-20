// Configuración de submenús para cada menú principal
let currentMainMenu = 0;
let currentSubmenu = 0;

export const menuSubmenus = {
    0: ['Perfil', 'Profesional'],
    1: ['Consultar'],
    2: ['Terapeutas', 'Visitante', 'Administradores', 'Administrar'],
    3: ['Información', 'Tratamientos'],
    4: ['Soporte'],
    5: ['Inicio', 'Login']
};

// Contenido para cada submenú (puedes personalizar esto)
export const submenuContent = {
    0: {
        0: `
            <div class="contenedor-perfil">
                    <h2 class="titulo-perfil">Perfil de Usuario</h2>
                    <div class="contenedor-foto-perfil">
                        <h1 class="titulo1 titulo-foto-perfil">Foto de Perfil</h1>
                        <div class="foto-perfil">
                            <img src="" alt="" class="foto-perfil1">
                            <i class="fa-solid fa-user icono-perfil"></i>
                        </div>
                        <div class="botones-perfil">
                            <button class="boton-eliminar-fperfil">Eliminar foto</button>
                            <button class="boton-agregar-fperfil">Agregar foto</button>
                        </div>
                    </div>
                    <div class="contenedor-info-perfil">
                        <h1 class="titulo1 titulo-info-perfil">Información del Perfil</h1>
                        <div class="contenedor-texto cont-nombre-usuario">
                            <p class="texto1 texto3 text-nombre-usuario">Usuario</p>
                            <p class="texto2 texto3 input-nombre-usuario">User</p>
                        </div>
                        <div class="contenedor-texto cont-id-usuario">
                            <p class="texto1 texto3 text-id-usuario">ID</p>
                            <p class="texto2 texto3 input-id-usuario">#</p>
                        </div>
                        <div class="contenedor-texto cont-estado-usuario">
                            <p class="texto1 texto3 text-estado-usuario">Estado</p>
                            <p class="texto2 texto3 input-estado-usuario">Activo</p>
                        </div>
                    </div>
                    <div class="contenedor-info-personal">
                        <h1 class="titulo1 titulo-info-personal">Información Personal</h1>
                        <div class="contenedor-texto cont-nombre-completo">
                            <p class="texto1 texto3 text-nombre-completo">Nombre Completo</p>
                            <input type="text" placeholder="" class="texto2 texto3 input-nombre-completo">
                        </div>
                        <div class="contenedor-texto cont-numero-telefonico">
                            <p class="texto1 texto3 text-numero-telefono">Número telefónico</p>
                            <input type="text" placeholder="" class="texto2 texto3 input-numero-telefonico">
                        </div>
                        <div class="contenedor-texto cont-email-usuario">
                            <p class="texto1 texto3 text-email-usuario">Correo Eléctronico</p>
                            <input type="email" placeholder="" class="texto2 texto3 input-email-usuario">
                        </div>
                        
                    </div>
                    <button class="cambiar-datos-personales">Hacer cambios</button>
                </div>
        `,
        1: `
        <div class="contenedor-perfil-profesional">
                    <h1 class="titulo-perfil-profesional titulo2">Perfil Profesional</h1>
                    <div class="contenedor-informacion">
                        <h1 class="titulo1 titulo-info-perfil">Indentificación Personal</h1>
                        <div class="contenedor-texto cont-nombre-profesional">
                            <p class="texto1 texto3 text-nombre-profesional">Nombre Completo</p>
                            <p class="texto2 texto3 input-nombre-profesional">Agripino Mamas</p>
                        </div>
                        <div class="contenedor-texto cont-especialidad-profesional">
                            <p class="texto1 texto3 text-especialidad-profesional">Especialidad</p>
                            <p class="texto2 texto3 input-especialidad-profesional">Ser simp</p>
                        </div>
                        <div class="contenedor-texto cont-cedula-profesional">
                            <p class="texto1 texto3 text-cedula-profesional">Cédula Profesional</p>
                            <p class="texto2 texto3 input-cedula-profesional">#</p>
                        </div>
                        <div class="contenedor-texto cont-rfc-profesional">
                            <p class="texto1 texto3 text-rfc-profesional">RFC</p>
                            <p class="texto2 texto3 input-rfc-profesional">#</p>
                        </div>
                        <div class="contenedor-texto cont-curp-profesional">
                            <p class="texto1 texto3 text-curp-profesional">CURP</p>
                            <p class="texto2 texto3 input-curp-profesional">#</p>
                        </div>
                    </div>
                    <div class="contenedor-informacion">
                        <h1 class="titulo1 titulo-formacion-academica">Formación Académica</h1>
                        <div class="contenedor-texto">
                            <p class="texto1 texto3 text-grado-academico">Grado Máximo de Estudios</p>
                            <p class="texto2 texto3 input-grado_academico">kinder</p>
                        </div>
                        <div class="contenedor-texto">
                            <p class="texto1 texto3 text-anio-titulacion">Año de Titulación</p>
                            <p class="texto2 texto3 input-anio_titulacion">2000</p>
                        </div>
                        <div class="contenedor-texto">
                            <p class="texto1 texto3 text-postgrados-certificaciones">Postgrados y Certificaciones</p>
                            <p class="texto2 texto3 input-postgrados_certificaciones">Certificación en hacer mezcla chingona</p>
                        </div>
                    </div>
                    <div class="contenedor-informacion">
                        <h1 class="titulo1 titulo-informacion-contacto">Experiencia y trayectoria</h1>
                        <div class="contenedor-texto cont-anios-experiencia">
                            <p class="texto1 texto3 text-anios-experiencia">Años de Experiencia</p>
                            <p class="texto2 texto3 input-anios_experiencia">13 años</p>
                        </div>
                        <div class="contenedor-texto cont-experiencia-especifica">
                            <p class="texto1 texto3 text-experiencia-especifica">Experiencia Específica</p>
                            <p class="texto2 texto3 input-experiencia-especifica">valer verga sin esfuerzo</p>
                        </div>
                        <div class="contenedor-texto cont-enfoque-terapeutico">
                            <p class="texto1 texto3 text-enfoque-terapeutico">Enfoque Terapéutico</p>
                            <p class="texto2 texto3 input-enfoque_terapeutico">Terapia de hombres sexualmente frustados</p>
                        </div>
                        <div class="contenedor-texto cont-publicaciones-investigaciones">
                            <p class="texto1 texto3 text-publicaciones-investigaciones">Publicaciones e Investigaciones</p>
                            <p class="texto2 texto3 input-publicaciones_investigaciones">Investigación de el cerebro del hombre virgen</p>
                        </div>
                    </div>
                    <div class="contenedor-informacion">
                        <h1 class="titulo1 titulo-informacion-contacto">Disponibilidad y Contacto Hospitalario</h1>
                        <div class="contenedor-texto cont-horario-atencion">
                            <p class="texto1 texto3 text-horario-atencion">Horario de Consulta</p>
                            <p class="texto2 texto3 input-horario-atencion">Lunes a Viernes, 9:00 AM - 5:00 PM</p>
                        </div>
                        <div class="contenedor-texto cont-ubicacion-hospitalaria">
                            <p class="texto1 texto3 text-ubicacion-hospitalaria">Ubicación de Consultorio/Área</p>
                            <p class="texto2 texto3 input-ubicacion-hospitalaria">Av. Siempre Viva 742, Springfield</p>
                        </div>
                        <div class="contenedor-texto cont-numero-empleado">
                            <p class="texto1 texto3 text-numero-empleado">Número de Empleado</p>
                            <p class="texto2 texto3 input-numero-empleado">12345</p>
                        </div>
                    </div>
                </div>
        `,
    },
    1: {
        0: null, // Se cargará dinámicamente desde el servidor
        1: null, // Ya no se usa, se eliminó el submenu "Actividad"
    },
    2: {
        0: `
        <div class="contenedor-contacto">
                    <h1 class="titulo-contacto titulo2">Chat directo con los Terapeutas</h1>
                    <div class="contenedor-chats">
                        <div class="chats-disponibles">
                            <button class="contacto-chat">
                                <img src="https://ih1.redbubble.net/image.2382029195.6138/raf,360x360,075,t,fafafa:ca443f4786.jpg" alt="" class="imagen-contacto">
                                <p class="nombre-contacto">Terapeuta Hermela Mamas</p>
                            </button>
                        </div>
                        <div class="chat">
                            <div class="contenedor-mensajes">
                                <div class="mensaje-recibido">
                                    <p class="texto3">Contacto directo con los Terapeutas del sistema</p>
                                </div>
                            </div>
                            <div class="contenedor-mandar-mensaje">
                                <input type="text" class="input-mensaje" placeholder="Escribe tu mensaje...">
                                <button class="boton-enviar-mensaje"><i class="fa-solid fa-paper-plane enviar-icono"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
        `,
        1: `
        <div class="contenedor-contacto">
                    <h1 class="titulo-contacto titulo2">Chat directo con los Usuarios</h1>
                    <div class="contenedor-chats">
                        <div class="chats-disponibles">
                            <button class="contacto-chat">
                                <img src="https://external-preview.redd.it/m9WSrgMnoHH6wE-t4f0lGjzc4krruMVqJxueMwQeZIc.jpg?auto=webp&s=bded03f404ba445a0b312cdbd750d328dc4b4b46" alt="" class="imagen-contacto">
                                <p class="nombre-contacto">User Pendejo</p>
                            </button>
                        </div>
                        <div class="chat">
                            <div class="contenedor-mensajes">
                                <div class="mensaje-recibido">
                                    <p class="texto3">Contacto directo con los usuarios del sistema</p>
                                </div>
                            </div>
                            <div class="contenedor-mandar-mensaje">
                                <input type="text" class="input-mensaje" placeholder="Escribe tu mensaje...">
                                <button class="boton-enviar-mensaje"><i class="fa-solid fa-paper-plane enviar-icono"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
        `,
    },
    3: {
        0: '', // Cargado dinámicamente desde el servidor
        1: '', // Cargado dinámicamente desde el servidor
    },
    4: {
        0: null, // Se cargará dinámicamente desde el servidor
    }
};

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
            const content = submenuContent[menuIndex] && submenuContent[menuIndex][submenuIndex];
            let contentText = '';
            
            if (content) {
                // Extraer texto del HTML
                contentText = extractTextFromHTML(content);
                // Limpiar espacios múltiples y saltos de línea
                contentText = contentText.replace(/\s+/g, ' ').trim();
            }
            
            database.push({
                title: submenuName,
                path: `Menu ${menuNumber} > ${submenuName}`,
                menuIndex: parseInt(menuIndex),
                submenuIndex: submenuIndex,
                content: contentText,
                fullContent: content || '' // Guardar también el HTML completo por si acaso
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
    
    if (!submenuActions || !containsDiv) return;
    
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
            
            // Remover negrita de todos los submenús
            submenuActions.querySelectorAll('.submen-option').forEach(link => {
                link.style.fontWeight = 'normal';
            });
            
            // Agregar negrita al submenú seleccionado
            submenuLink.style.fontWeight = 'bold';
            
            // Si es Personal > Perfil (index 0), mostrar el contenido de Blade
            if (index === 0) {
                showPerfil();
                currentSubmenu = index;
                return; // No actualizar contenido, dejar el de Blade
            }
            
            // Si es Personal > Profesional (index 1), cargar desde el servidor
            if (index === 1) {
                const url = '/admin/profesional?ajax=1';
                window.loadContentFromServer(url);
                currentSubmenu = index;
                return;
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
    // Esto preserva el perfil que está incluido en el HTML inicial
    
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
            
            // Si es Personal > Perfil (index 0), mostrar el contenido de Blade
            if (menuIndex === 0 && index === 0) {
                showPerfil();
                currentSubmenu = index;
                return; // No actualizar contenido, dejar el de Blade
            }
            
            // Si es Personal > Profesional (index 1), cargar desde el servidor
            if (menuIndex === 0 && index === 1) {
                const url = '/admin/profesional?ajax=1';
                window.loadContentFromServer(url);
                currentSubmenu = index;
                return;
            }
            
            // Si es Mensajes > Terapeutas (menu 2, index 0), cargar desde el servidor
            if (menuIndex === 2 && index === 0) {
                const url = '/admin/mensajes?ajax=1&tab=terapeutas';
                window.loadContentFromServer(url);
                currentSubmenu = index;
                return;
            }
            
            // Si es Mensajes > Usuarios (menu 2, index 1), cargar desde el servidor
            if (menuIndex === 2 && index === 1) {
                const url = '/admin/mensajes?ajax=1&tab=usuarios';
                window.loadContentFromServer(url);
                currentSubmenu = index;
                return;
            }
            
            // Si es Clínica > Inicio (menu 5, index 0), cargar desde el servidor
            if (menuIndex === 5 && index === 0) {
                const url = '/admin/clinica?ajax=1';
                window.loadContentFromServer(url);
                currentSubmenu = index;
                return;
            }
            
            // Si es Clínica > Login (menu 5, index 1), cargar desde el servidor
            if (menuIndex === 5 && index === 1) {
                const url = '/admin/clinica/login?ajax=1';
                window.loadContentFromServer(url);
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
            // Si es Personal (menu 0), mostrar el perfil directamente
            if (menuIndex === 0) {
                showPerfil();
                currentSubmenu = 0;
            } else if (menuIndex === 2) {
                // Si es Mensajes (menu 2), cargar terapeutas por defecto
                const url = '/admin/mensajes?ajax=1&tab=terapeutas';
                window.loadContentFromServer(url);
                currentSubmenu = 0;
            } else if (menuIndex === 5) {
                // Si es Clínica (menu 5), cargar Inicio
                const url = '/admin/clinica?ajax=1';
                window.loadContentFromServer(url);
                currentSubmenu = 0;
            } else {
                updateContent(menuIndex, 0);
            }
        }
    }
}

// Función para cargar contenido desde el servidor (disponible globalmente)
window.loadContentFromServer = function(url) {
	const containsDiv = document.querySelector('.contains');
	if (!containsDiv) return;
	
	// Ocultar bienvenida y perfil
	const bienvenida = containsDiv.querySelector('.contenedor-bienvenida');
	if (bienvenida) {
		bienvenida.style.display = 'none';
	}
	const perfilWrapper = containsDiv.querySelector('.contenedor-perfil')?.parentElement;
	if (perfilWrapper) {
		perfilWrapper.style.display = 'none';
	}
	
	// Eliminar contenido dinámico anterior y sus estilos asociados
	const dynamicContent = containsDiv.querySelector('.dynamic-content');
	if (dynamicContent) {
		// Limpiar estilos dinámicos que puedan estar dentro del contenido dinámico
		const dynamicStyles = dynamicContent.querySelectorAll('style[data-dynamic-style="true"]');
		dynamicStyles.forEach(style => style.remove());
		dynamicContent.remove();
	}
	
	// Eliminar estilos dinámicos del documento que puedan estar afectando otras vistas
	const profesionalStyles = document.getElementById('profesional-styles');
	if (profesionalStyles && profesionalStyles.parentElement) {
		profesionalStyles.remove();
	}
	
	// Eliminar cualquier estilo dinámico que quede en el documento
	const allDynamicStyles = document.querySelectorAll('style[data-dynamic-style="true"]');
	allDynamicStyles.forEach(style => style.remove());
	
	// Crear contenedor para contenido dinámico
	const dynamicDiv = document.createElement('div');
	dynamicDiv.className = 'dynamic-content';
	dynamicDiv.innerHTML = '<p>Cargando...</p>';
	containsDiv.appendChild(dynamicDiv);
	
	// Cargar contenido desde el servidor
	fetch(url, {
		method: 'GET',
		headers: {
			'X-Requested-With': 'XMLHttpRequest',
			'Accept': 'text/html',
		}
	})
	.then(response => {
		if (!response.ok) {
			return response.text().then(text => {
				throw new Error(`Error ${response.status}: ${response.statusText}`);
			});
		}
		return response.text();
	})
	.then(html => {
		dynamicDiv.innerHTML = html;
		
		// Marcar estilos dinámicos para poder eliminarlos después
		const dynamicStyles = dynamicDiv.querySelectorAll('style');
		dynamicStyles.forEach(style => {
			style.setAttribute('data-dynamic-style', 'true');
		});
		
		// Ejecutar scripts inline que puedan estar en el HTML cargado
		const scripts = dynamicDiv.querySelectorAll('script');
		scripts.forEach(oldScript => {
			const newScript = document.createElement('script');
			if (oldScript.src) {
				newScript.src = oldScript.src;
			} else {
				newScript.textContent = oldScript.textContent;
			}
			document.body.appendChild(newScript);
			oldScript.remove();
		});
		
		// Configurar handlers para usuarios
		if (url.includes('/admin/usuarios')) {
			setupUsuarioHandlers();
			setupUsuarioDetailLinks();
		}
		
		// Configurar handlers para mensajes
		if (url.includes('/admin/mensajes')) {
			setupMensajesHandlers();
		}
	})
	.catch(error => {
		console.error('Error al cargar contenido:', error);
		dynamicDiv.innerHTML = '<p class="error-message">Error al cargar el contenido. Por favor, intenta de nuevo.</p>';
	});
}

// Función auxiliar para mostrar el perfil correctamente
function showPerfil() {
    const containsDiv = document.querySelector('.contains');
    if (!containsDiv) return;
    
    // Ocultar mensaje de bienvenida si existe
    const bienvenida = containsDiv.querySelector('.contenedor-bienvenida');
    if (bienvenida) {
        bienvenida.style.display = 'none';
    }
    
    // Ocultar contenido dinámico si existe
    const dynamicContent = containsDiv.querySelector('.dynamic-content');
    if (dynamicContent) {
        dynamicContent.style.display = 'none';
    }
    
    // Limpiar estilos dinámicos del documento que puedan estar afectando el perfil
    const profesionalStyles = document.getElementById('profesional-styles');
    if (profesionalStyles && profesionalStyles.parentElement) {
        profesionalStyles.remove();
    }
    
    // Eliminar cualquier estilo dinámico que quede en el documento
    const allDynamicStyles = document.querySelectorAll('style[data-dynamic-style="true"]');
    allDynamicStyles.forEach(style => style.remove());
    
    // Buscar el div del perfil - buscar el que contiene .contenedor-perfil
    const perfilContent = containsDiv.querySelector('.contenedor-perfil');
    if (perfilContent) {
        // Encontrar el div padre que es hijo directo de .contains
        let perfilWrapper = perfilContent.parentElement;
        while (perfilWrapper && perfilWrapper !== containsDiv) {
            if (perfilWrapper.parentElement === containsDiv) {
                // Este es el div wrapper que necesitamos mostrar
                perfilWrapper.style.display = 'block';
                break;
            }
            perfilWrapper = perfilWrapper.parentElement;
        }
    } else {
        // Si no se encuentra .contenedor-perfil, buscar el primer div hijo que no sea bienvenida ni dynamic-content
        const children = Array.from(containsDiv.children);
        const perfilWrapper = children.find(child => {
            return child.tagName === 'DIV' && 
                   !child.classList.contains('contenedor-bienvenida') && 
                   !child.classList.contains('dynamic-content');
        });
        if (perfilWrapper) {
            perfilWrapper.style.display = 'block';
        }
    }
    
    // Asegurarse de que .contains esté visible
    containsDiv.style.display = 'block';
}

// Función para actualizar el contenido en el div contains
function updateContent(menuIndex, submenuIndex) {
    const containsDiv = document.querySelector('.contains');
    if (!containsDiv) return;
    
    // Si es Personal (menu 0)
    if (menuIndex === 0) {
        // Si es Perfil (submenu 0), mostrar el contenido de Blade del perfil
        if (submenuIndex === 0) {
            // Ocultar contenido dinámico si existe antes de mostrar el perfil
            const dynamicContent = containsDiv.querySelector('.dynamic-content');
            if (dynamicContent) {
                dynamicContent.style.display = 'none';
            }
            showPerfil();
            return;
        }
        // Si es Profesional (submenu 1), cargar desde el servidor
        if (submenuIndex === 1) {
            const url = '/admin/profesional?ajax=1';
            window.loadContentFromServer(url);
            return;
        }
    }
    
    // Si es Ayuda (menu 4), cargar desde el servidor
    if (menuIndex === 4) {
        const url = '/admin/ayuda?ajax=1';
        window.loadContentFromServer(url);
        return;
    }
    
    // Ocultar bienvenida y perfil cuando se muestra contenido dinámico
    const bienvenida = containsDiv.querySelector('.contenedor-bienvenida');
    if (bienvenida) {
        bienvenida.style.display = 'none';
    }
    const perfilWrapper = containsDiv.querySelector('.contenedor-perfil')?.parentElement;
    if (perfilWrapper) {
        perfilWrapper.style.display = 'none';
    }
    
    // Si es Usuarios > Consultar (menu 1, submenu 0), cargar desde el servidor
    if (menuIndex === 1 && submenuIndex === 0) {
        const url = '/admin/usuarios?ajax=1&role=all';
		window.loadContentFromServer(url);
		return;
	}
	
	// Si es Mensajes > Terapeutas (menu 2, submenu 0), cargar desde el servidor
	if (menuIndex === 2 && submenuIndex === 0) {
		const url = '/admin/mensajes?ajax=1&tab=terapeutas';
		window.loadContentFromServer(url);
		return;
	}
	
	// Si es Mensajes > Usuarios (menu 2, submenu 1), cargar desde el servidor
	if (menuIndex === 2 && submenuIndex === 1) {
		const url = '/admin/mensajes?ajax=1&tab=usuarios';
		window.loadContentFromServer(url);
		return;
	}
	
	// Si es Mensajes > Administradores (menu 2, submenu 2), cargar desde el servidor
	if (menuIndex === 2 && submenuIndex === 2) {
		const url = '/admin/mensajes?ajax=1&tab=administradores';
		window.loadContentFromServer(url);
		return;
	}
	
	// Si es Mensajes > Administrar (menu 2, submenu 3), cargar desde el servidor
	if (menuIndex === 2 && submenuIndex === 3) {
		const url = '/admin/mensajes/administrar?ajax=1';
		window.loadContentFromServer(url);
		return;
	}
	
	// Si es Transparencia > Información (menu 3, submenu 0), cargar desde el servidor
	if (menuIndex === 3 && submenuIndex === 0) {
		const url = '/admin/transparencia?ajax=1&tab=informacion';
		window.loadContentFromServer(url);
		return;
	}
	
	// Si es Transparencia > Tratamientos (menu 3, submenu 1), cargar desde el servidor
	if (menuIndex === 3 && submenuIndex === 1) {
		const url = '/admin/terapias?ajax=1';
		window.loadContentFromServer(url);
		return;
    }
    
    // Eliminar contenido dinámico anterior si existe
    const dynamicContent = containsDiv.querySelector('.dynamic-content');
    if (dynamicContent) {
        dynamicContent.remove();
    }
    
    // Crear contenedor para contenido dinámico
    const dynamicDiv = document.createElement('div');
    dynamicDiv.className = 'dynamic-content';
    
    const content = submenuContent[menuIndex] && submenuContent[menuIndex][submenuIndex];
    if (content) {
        dynamicDiv.innerHTML = content;
    } else {
        dynamicDiv.innerHTML = '<p>Contenido no disponible</p>';
    }
    
    containsDiv.appendChild(dynamicDiv);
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

    // Botón "ver" (Ver Usuarios) -> Usuarios menu, submenu Consultar
    const verButton = document.querySelector('.Boton1.ver');
    if (verButton) {
        verButton.addEventListener('click', function(e) {
            e.preventDefault();
            navigateToResult(1, 0); // Menu 1 (Usuarios), Submenu 0 (Consultar)
        });
    }

    // Botón "contactar" (Contactar Terapeutas) -> Mensajes menu, submenu Terapeutas
    const contactarButton = document.querySelector('.Boton1.contactar');
    if (contactarButton) {
        contactarButton.addEventListener('click', function(e) {
            e.preventDefault();
            navigateToResult(2, 0); // Menu 2 (Mensajes), Submenu 0 (Terapeutas)
        });
    }

    // Botón "actividad" (Actividad Actual) -> Cargar actividad desde el servidor
    const actividadButton = document.querySelector('.Boton1.actividad');
    if (actividadButton) {
        actividadButton.addEventListener('click', function(e) {
            e.preventDefault();
            const url = '/admin/actividad?ajax=1';
            if (window.loadContentFromServer && typeof window.loadContentFromServer === 'function') {
                window.loadContentFromServer(url);
            }
        });
    }
});

// Función para configurar handlers de usuarios
function setupUsuarioHandlers() {
    // Handler para tabs de roles
    document.querySelectorAll('.usuarios-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            // Remover active de todos los tabs
            document.querySelectorAll('.usuarios-tab').forEach(t => t.classList.remove('active'));
            // Agregar active al tab clickeado
            this.classList.add('active');
            
            const role = this.getAttribute('data-role');
            // Actualizar data-role del botón de descargar
            const downloadButton = document.querySelector('.descargar-lista-usuarios-button');
            if (downloadButton) {
                downloadButton.setAttribute('data-role', role);
            }
            
            loadUsuariosTabla(role);
        });
    });
    
    // Handler para búsqueda
    const searchButton = document.querySelector('.buscar-usuario-button');
    const searchInput = document.querySelector('.buscar-usuario-input');
    const searchCancel = document.querySelector('.buscar-usuario-cancel');
    
    if (searchButton && searchInput) {
        searchButton.addEventListener('click', function() {
            const search = searchInput.value.trim();
            const activeRole = document.querySelector('.usuarios-tab.active')?.getAttribute('data-role') || 'all';
            loadUsuariosTabla(activeRole, search);
        });
    }
    
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const search = this.value.trim();
                const activeRole = document.querySelector('.usuarios-tab.active')?.getAttribute('data-role') || 'all';
                loadUsuariosTabla(activeRole, search);
            }
        });
    }
    
    if (searchCancel) {
        searchCancel.addEventListener('click', function() {
            if (searchInput) searchInput.value = '';
            const activeRole = document.querySelector('.usuarios-tab.active')?.getAttribute('data-role') || 'all';
            loadUsuariosTabla(activeRole, '');
        });
    }
    
    // Handler para descargar lista
    document.querySelectorAll('.descargar-lista-usuarios-button').forEach(button => {
        button.addEventListener('click', function() {
            // Obtener el rol activo del tab actual, no del atributo estático
            const activeTab = document.querySelector('.usuarios-tab.active');
            const role = activeTab ? activeTab.getAttribute('data-role') : (this.getAttribute('data-role') || 'all');
            const url = `/admin/usuarios/descargar-lista?role=${role}`;
            window.open(url, '_blank');
        });
    });
    
    // Handler para botón Ver
    document.querySelectorAll('.boton-ver-usuario').forEach(button => {
        button.addEventListener('click', function() {
            const userId = this.getAttribute('data-user-id');
            if (userId) {
				const url = `/admin/usuarios/${userId}?ajax=1`;
				window.loadContentFromServer(url);
            }
        });
    });
    
    // Handler para botón Descargar
    document.querySelectorAll('.boton-descargar-usuario').forEach(button => {
        button.addEventListener('click', function() {
            const userId = this.getAttribute('data-user-id');
            if (userId) {
                const url = `/admin/usuarios/${userId}/download`;
                window.open(url, '_blank');
            }
        });
    });
    
    // Handler para botón Desactivar/Activar
    document.querySelectorAll('.boton-desactivar-usuario').forEach(button => {
        button.addEventListener('click', function() {
            const userId = this.getAttribute('data-user-id');
            const currentStatus = this.getAttribute('data-user-status') || 'active';
            if (userId) {
                toggleUsuarioStatus(userId, currentStatus);
            }
        });
    });
    
    // Handler para botón Cambiar Rol
    document.querySelectorAll('.boton-rol-usuario').forEach(button => {
        button.addEventListener('click', function() {
            const userId = this.getAttribute('data-user-id');
            const currentRole = this.getAttribute('data-user-role');
            if (userId) {
                changeUsuarioRole(userId, currentRole);
            }
        });
    });
}

// Función para cargar tabla de usuarios
function loadUsuariosTabla(role = 'all', search = '') {
    const url = `/admin/usuarios?ajax=1&partial=tabla&role=${role}${search ? '&search=' + encodeURIComponent(search) : ''}`;
    
    fetch(url, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        const container = document.querySelector('.tabla-usuarios-container');
        if (container) {
            container.innerHTML = data.html;
            setupUsuarioHandlers();
        }
    })
    .catch(error => {
        console.error('Error al cargar tabla:', error);
    });
}

// Función para toggle status de usuario
function toggleUsuarioStatus(userId, currentStatus) {
    if (!confirm('¿Estás seguro de que deseas cambiar el estado de este usuario?')) {
        return;
    }
    
    fetch(`/admin/usuarios/${userId}/toggle-status`, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            alert(data.error);
        } else {
            // Recargar la tabla
            const activeRole = document.querySelector('.usuarios-tab.active')?.getAttribute('data-role') || 'all';
            const searchInput = document.querySelector('.buscar-usuario-input');
            const search = searchInput ? searchInput.value.trim() : '';
            loadUsuariosTabla(activeRole, search);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al cambiar el estado del usuario');
    });
}

// Función para cambiar rol de usuario
function changeUsuarioRole(userId, currentRole) {
    const roles = [
        { value: 'admin', label: 'Administrador' },
        { value: 'employee', label: 'Terapeuta' },
        { value: 'user', label: 'Visitante' }
    ];
    
    const currentRoleLabel = roles.find(r => r.value === currentRole)?.label || currentRole;
    const otherRoles = roles.filter(r => r.value !== currentRole);
    
    let options = `Rol actual: ${currentRoleLabel}\n\nSelecciona el nuevo rol:\n`;
    otherRoles.forEach((role, index) => {
        options += `${index + 1}. ${role.label}\n`;
    });
    
    const choice = prompt(options + '\nIngresa el número del nuevo rol:');
    if (!choice) return;
    
    const selectedIndex = parseInt(choice) - 1;
    if (selectedIndex < 0 || selectedIndex >= otherRoles.length) {
        alert('Opción inválida');
        return;
    }
    
    const newRole = otherRoles[selectedIndex].value;
    
    if (!confirm(`¿Cambiar el rol de este usuario a "${otherRoles[selectedIndex].label}"?`)) {
        return;
    }
    
    fetch(`/admin/usuarios/${userId}/role`, {
        method: 'PUT',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        },
        body: JSON.stringify({ role: newRole })
    })
    .then(response => response.json())
    .then(data => {
        if (data.error) {
            alert(data.error);
        } else {
            // Recargar la tabla
            const activeRole = document.querySelector('.usuarios-tab.active')?.getAttribute('data-role') || 'all';
            const searchInput = document.querySelector('.buscar-usuario-input');
            const search = searchInput ? searchInput.value.trim() : '';
            loadUsuariosTabla(activeRole, search);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al cambiar el rol del usuario');
    });
}

// Función para configurar enlaces de detalles de usuarios
function setupUsuarioDetailLinks() {
	// Los formularios de edición ahora son inline, no necesitan handlers especiales
	
	
	// Formulario de editar
    const editForm = document.getElementById('form-edit-user');
    if (editForm) {
        editForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const userId = this.action.match(/\/usuarios\/(\d+)/)?.[1];
            
            fetch(this.action, {
                method: 'PUT',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.message) {
                    alert(data.message);
                    // Recargar la vista de show
                    if (userId) {
                        window.loadContentFromServer(`/admin/usuarios/${userId}?ajax=1`);
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al actualizar el usuario');
            });
        });
    }
}


// Función global para cargar tabla (usada desde show.blade.php y edit.blade.php)
window.loadUsuariosTabla = function(role = 'all', search = '') {
	const url = `/admin/usuarios?ajax=1&role=${role}${search ? '&search=' + encodeURIComponent(search) : ''}`;
	window.loadContentFromServer(url);
};

// Función para configurar handlers de mensajes
function setupMensajesHandlers() {
	// Handler para cargar conversación
	document.querySelectorAll('.conversation-item-whatsapp').forEach(item => {
		const onclickAttr = item.getAttribute('onclick');
		if (onclickAttr) {
			item.addEventListener('click', function(e) {
				e.preventDefault();
				const match = onclickAttr.match(/cargarConversacion\(event,\s*(\d+)\)/);
				if (match && match[1]) {
					const conversationId = match[1];
					const url = `/admin/mensajes/${conversationId}?ajax=1`;
					window.loadContentFromServer(url);
				}
			});
		}
	});
}
