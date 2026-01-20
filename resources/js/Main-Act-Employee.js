// Configuración de submenús para cada menú principal
let currentMainMenu = 0;
let currentSubmenu = 0;

export const menuSubmenus = {
    0: ['Perfil', 'Profesional'],
    1: ['Activos', 'Agregar', 'Bajas'],
    2: ['Visitante', 'Terapeuta', 'Administradores'],
    3: ['Soporte']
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
        1: null, // Se cargará dinámicamente desde el servidor
    },
    1: {
        0: `
        <div class="contenedor-pacientes-activos">
                    <h1 class="titulo-pacientes titulo2">Lista de Pacientes Activos</h1>
                    <div class="acciones-tabla-pacientes">
                        <div class="contenedor-buscar-pacientes">
                            <div class="buscar-pacientes">
                                <button class="buscar-paciente-button">
                                    <i class="fa-solid fa-search buscar-paciente-icon"></i>
                                </button>
                                <input type="text" class="buscar-paciente-input" placeholder="Buscar">
                                <button class="buscar-paciente-cancel">
                                    <i class="fa-solid fa-times buscar-paciente-icon"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="descargar-lista-pacientes">
                            <button class="descargar-lista-pacientes-button">
                                <i class="fa-solid fa-download descargar-pacientes-icon"></i>
                                Descargar Lista actual
                            </button>
                        </div>
                    </div>
                    
                    <table class="tabla-pacientes">
                        <thead class="tabla-head-pacientes">
                            <tr class="fila-head-pacientes">
                                <th class="col-id">ID</th>
                                <th class="col-nombre">Nombre</th>
                                <th class="col-diagnostico">Diagnostico</th>
                                <th class="col-tratamiento">Tratamiento</th>
                                <th class="col-historial">Historial</th>
                                <th class="col-acciones">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="tabla-body-pacientes ultimo-td">
                            <tr class="fila-body-pacientes">
                                <td class="id-paciente">1</td>
                                <td class="nombre-paciente">Chidote Pa</td>
                                <td class="diagnostico-paciente">Ta jodido</td>
                                <td class="tratamiento-paciente">Tratamiento A </td>
                                <td class="historial-paciente">aqui ya que se ponga todo lo que se le ha hecho al paciente. Borras esto cuando termines de hacer esto.</td>
                                <td class="acciones-paciente">
                                    <button class="boton-ver-paciente">Ver</button>
                                    <button class="boton-descargar-paciente">Descargar</button>
                                    <button class="boton-baja-paciente">Baja</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
        `,
        1: `
        <div class="contenedor-registrar-paciente">
                    <h1 class="titulo-registrar-paciente titulo2">Registrar Paciente</h1>
                    <form action="" method="POST" class="formulario-registrar-paciente">
        
                        <fieldset>
                            <h2 class="titulo3">Datos Administrativos y de Identificación</h2>

                            <p class="container-formulario">
                                <label for="nombre_completo" class="texto-apoyo-formulario">Nombre Completo:</label>
                                <input type="text" id="nombre_completo" name="nombre_completo" class="entrada-formulario" required>
                            </p>

                            <p class="container-formulario">
                                <label for="edad" class="texto-apoyo-formulario">Edad:</label>
                                <input type="number" id="edad" name="edad" min="60" class="entrada-formulario" required>
                            </p>

                            <p class="container-formulario">
                                <label for="sexo" class="texto-apoyo-formulario">Sexo:</label>
                                <select id="sexo" name="sexo" class="entrada-formulario" required>
                                    <option value="">Seleccione...</option>
                                    <option value="femenino">Femenino</option>
                                    <option value="masculino">Masculino</option>
                                    <option value="otro">Otro</option>
                                </select>
                            </p>

                            <p class="container-formulario">
                                <label for="nacionalidad" class="texto-apoyo-formulario">Nacionalidad:</label>
                                <input type="text" id="nacionalidad" name="nacionalidad" class="entrada-formulario">
                            </p>

                            <p class="container-formulario">
                                <label for="estado_civil" class="texto-apoyo-formulario">Estado Civil:</label>
                                <input type="text" id="estado_civil" name="estado_civil" class="entrada-formulario">
                            </p>

                            <p class="container-formulario">
                                <label for="ocupacion" class="texto-apoyo-formulario">Ocupación (Previa o Actual):</label>
                                <input type="text" id="ocupacion" name="ocupacion" class="entrada-formulario">
                            </p>

                            <p class="container-formulario">
                                <label for="religión" class="texto-apoyo-formulario">Religión (Opcional):</label>
                                <input type="text" id="religión" name="religión" class="entrada-formulario">
                            </p>

                            <p class="container-formulario">
                                <label for="domicilio" class="texto-apoyo-formulario">Domicilio Actual:</label>
                                <textarea id="domicilio" name="domicilio" rows="3" class="entrada-formulario" required></textarea>
                            </p>

                            <p class="container-formulario">
                                <label for="telefono" class="texto-apoyo-formulario">Teléfono de Contacto:</label>
                                <input type="tel" id="telefono" name="telefono" class="entrada-formulario" required>
                            </p>
                        </fieldset>

                        <fieldset>
                            <h2 class="titulo3">Datos del Responsable o Tutor Legal</h2>

                            <p class="container-formulario">
                                <label for="nombre_responsable" class="texto-apoyo-formulario">Nombre del Responsable:</label>
                                <input type="text" id="nombre_responsable" name="nombre_responsable" class="entrada-formulario" required>
                            </p>

                            <p class="container-formulario">
                                <label for="parentesco" class="texto-apoyo-formulario">Parentesco con el Paciente:</label>
                                <input type="text" id="parentesco" name="parentesco" class="entrada-formulario" required>
                            </p>
                            <p class="container-formulario">
                                <label for="domicilio" class="texto-apoyo-formulario">Domicilio Actual:</label>
                                <textarea id="domicilio" name="domicilio-responsable" rows="3" class="entrada-formulario" required></textarea>
                            </p>
                            <p class="container-formulario">
                                <label for="contacto_responsable" class="texto-apoyo-formulario">Correo Electrónico:</label>
                                <input type="email" id="contacto_responsable" name="email_responsable" class="entrada-formulario" required>
                            </p>
                            <p class="container-formulario">
                                <label for="telefono_contacto_responsable" class="texto-apoyo-formulario">Teléfono:</label>
                                <input type="tel" id="telefono_contacto_responsable" name="telefono_contacto_responsable" class="entrada-formulario" required>
                            </p>
                            
                        </fieldset>

                        <fieldset>
                            <h2 class="titulo3">Datos Médicos y de Salud (Historia Clínica)</h2>

                            <h3 class="titulo4">Padecimiento Actual</h3>
                            <p class="container-formulario">
                                <label for="motivo_ingreso" class="texto-apoyo-formulario">Motivo Principal del Ingreso/Consulta:</label>
                                <textarea id="motivo_ingreso" name="motivo_ingreso" rows="4" class="entrada-formulario" required></textarea>
                            </p>

                            <h3 class="titulo4">Antecedentes Personales Patológicos</h3>
                            <p class="container-formulario">
                                <label for="enfermedades_cronicas" class="texto-apoyo-formulario">Enfermedades Crónicas (Diabetes, Hipertensión, etc.):</label>
                                <textarea id="enfermedades_cronicas" name="enfermedades_cronicas" rows="3" class="entrada-formulario"></textarea>
                            </p>
                            <p class="container-formulario">
                                <label for="cirugias_previas" class="texto-apoyo-formulario">Cirugías Previas:</label>
                                <input type="text" id="cirugias_previas" name="cirugias_previas" class="entrada-formulario">
                            </p>
                            <p class="container-formulario">
                                <label for="alergias" class="texto-apoyo-formulario">Alergias Conocidas:</label>
                                <input type="text" id="alergias" name="alergias" class="entrada-formulario">
                            </p>
                            <p class="container-formulario">
                                <label for="medicamentos_actuales" class="texto-apoyo-formulario">Medicamentos Actuales y Dosis:</label>
                                <textarea id="medicamentos_actuales" name="medicamentos_actuales" rows="3" class="entrada-formulario"></textarea>
                            </p>
                            <p class="container-formulario">
                                <label for="antecedentes_psiquiatricos" class="texto-apoyo-formulario">Antecedentes Psiquiátricos / Salud Mental:</label>
                                <textarea id="antecedentes_psiquiatricos" name="antecedentes_psiquiatricos" rows="3" class="entrada-formulario"></textarea>
                            </p>

                            <h3 class="titulo4">Antecedentes Heredofamiliares</h3>
                            <p class="container-formulario">
                                <label for="enfermedades_familiares" class="texto-apoyo-formulario">Enfermedades Relevantes en Familiares Directos:</label>
                                <textarea id="enfermedades_familiares" name="enfermedades_familiares" rows="3" class="entrada-formulario"></textarea>
                            </p>

                        </fieldset>
                        <fieldset>
                            <h2 class="titulo3">Tipo de Ingreso</h2>
                            <div class="contenedor-opciones-ingreso">
                                <div class="tipo-ingreso contenido-ingreso-voluntario">
                                    <label for="ingreso" class="ingreso-voluntario ingreso-text">Ingreso Voluntario:</label>
                                    <input type="checkbox" id="ingreso" name="tipo_ingreso" value="voluntario" class="ingreso-check">
                                    <h2 class="texto-aviso">Al seleccionar esta casilla se da por hecho que ya se tiene en el poder la solicitud firmada por los involucrados.</h2>
                                </div>

                                <div class="tipo-ingreso contenido-ingreso-involuntario">
                                    <label for="ingreso" class="ingreso-involuntario ingreso-text">Ingreso Involuntario:</label>
                                    <input type="checkbox" id="ingreso" name="tipo_ingreso" value="involuntario" class="ingreso-check">
                                    <h2 class="texto-aviso">Al seleccionar esta casilla se da por hecho que ya se tiene en el poder la orden judicial/médica correspondiente para el ingreso de la persona.</h2>
                                </div>
                            </div>
                            
                        </fieldset>
                    </form>
                    <div class="container-botones">
                        <button type="submit" class="boton-formulario boton-enviar">Enviar Registro</button>
                        <button type="reset" class="boton-formulario boton-limpiar">Limpiar Formulario</button>
                    </div>
                </div>
        `,
        2: `
        <div class="contenedor-pacientes-inactivos">
                    <h1 class="titulo-pacientes titulo2">Lista de Pacientes Dados de Baja</h1>
                    <div class="acciones-tabla-pacientes">
                        <div class="contenedor-buscar-pacientes">
                            <div class="buscar-pacientes">
                                <button class="buscar-paciente-button">
                                    <i class="fa-solid fa-search buscar-paciente-icon"></i>
                                </button>
                                <input type="text" class="buscar-paciente-input" placeholder="Buscar">
                                <button class="buscar-paciente-cancel">
                                    <i class="fa-solid fa-times buscar-paciente-icon"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="descargar-lista-pacientes">
                            <button class="descargar-lista-pacientes-button">
                                <i class="fa-solid fa-download descargar-pacientes-icon"></i>
                                Descargar Lista actual
                            </button>
                        </div>
                    </div>
                    
                    <table class="tabla-pacientes">
                        <thead class="tabla-head-pacientes">
                            <tr class="fila-head-pacientes">
                                <th class="col-id">ID</th>
                                <th class="col-nombre">Nombre</th>
                                <th class="col-diagnostico">Diagnostico</th>
                                <th class="col-tratamiento">Tratamiento</th>
                                <th class="col-historial">Historial</th>
                                <th class="col-acciones">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="tabla-body-pacientes ultimo-td">
                            <tr class="fila-body-pacientes">
                                <td class="id-paciente">1</td>
                                <td class="nombre-paciente">Chidote Pa</td>
                                <td class="diagnostico-paciente">Ta jodido</td>
                                <td class="tratamiento-paciente">Tratamiento A </td>
                                <td class="historial-paciente">aqui ya que se ponga todo lo que se le ha hecho al paciente. Borras esto cuando termines de hacer esto.</td>
                                <td class="acciones-paciente">
                                    <button class="boton-ver-paciente">Ver</button>
                                    <button class="boton-descargar-paciente">Descargar</button>
                                    <button class="boton-alta-paciente">Alta</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

        `
    },
    2: {
        0: null, // Se cargará dinámicamente desde el servidor (Mensajes)
        1: null, // Se cargará dinámicamente desde el servidor (Buscar Contactos)
    },
    3: {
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
            
            // Si es el perfil (submenu 0), asegurar que el contenido de Blade esté visible
            if (index === 0) {
                showPerfil();
                currentSubmenu = index;
                return; // No actualizar contenido, dejar el de Blade
            }
            
            // Si es Profesional (submenu 1), cargar desde el servidor
            if (index === 1) {
                currentSubmenu = index;
                updateContent(0, index);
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
    
    if (!submenuActions || !containsDiv) return;
    
    // Limpiar submenús actuales
    submenuActions.innerHTML = '';
    
    // Limpiar contenido si no se va a activar el primero
    if (!activateFirst) {
        containsDiv.innerHTML = '';
    }
    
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
            
            // Si es Profesional (menu 0, submenu 1), cargar desde el servidor
            if (menuIndex === 0 && index === 1) {
                currentSubmenu = index;
                updateContent(menuIndex, index);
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
            } else if (menuIndex === 2) {
                // Si es Mensajes (menu 2), cargar visitante por defecto
                const url = '/terapeuta/mensajes/contacto?ajax=1&tab=visitante';
                loadContentFromServer(url);
                currentSubmenu = 0;
            } else {
                updateContent(menuIndex, 0);
            }
        }
    }
}

// Función para cargar solo el área de chat (sin afectar el sidebar)
window.loadChatConversation = function(url) {
    const contactoMainRight = document.querySelector('.contacto-main-right');
    if (!contactoMainRight) {
        console.error('No se encontró contacto-main-right');
        return;
    }
    
    // Asegurarse de que la URL tenga ajax=1
    const urlObj = new URL(url, window.location.origin);
    if (!urlObj.searchParams.has('ajax')) {
        urlObj.searchParams.set('ajax', '1');
    }
    
    fetch(urlObj.toString(), {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'text/html',
        }
    })
    .then(response => {
        if (!response.ok) {
            return response.text().then(text => {
                console.error('Error response:', response.status, response.statusText, text);
                throw new Error(`Error ${response.status}: ${response.statusText}`);
            });
        }
        return response.text();
    })
    .then(html => {
        // El servidor ahora retorna solo el área de chat (vista parcial)
        contactoMainRight.innerHTML = html;
        
        // Ejecutar scripts del área de chat
        const scripts = contactoMainRight.querySelectorAll('script');
        scripts.forEach((oldScript) => {
            const newScript = document.createElement('script');
            
            if (oldScript.src) {
                newScript.src = oldScript.src;
            } else {
                // Scripts inline se ejecutan directamente
                newScript.textContent = oldScript.textContent;
            }
            
            document.body.appendChild(newScript);
            oldScript.remove();
        });
        
        console.log('✅ Chat cargado correctamente en área derecha');
    })
    .catch(error => {
        console.error('Error al cargar chat:', error);
        contactoMainRight.innerHTML = '<div class="error-message">Error al cargar la conversación. Por favor, intenta de nuevo.</div>';
    });
};

// Función para cargar contenido desde el servidor (disponible globalmente)
window.loadContentFromServer = function(url) {
    const containsDiv = document.querySelector('.contains');
    if (!containsDiv) return;
    
    // Ocultar bienvenida cuando se muestra contenido dinámico
    const bienvenida = containsDiv.querySelector('.contenedor-bienvenida');
    if (bienvenida) {
        bienvenida.style.display = 'none';
    }
    
    // Ocultar el perfil si está visible
    const perfilDiv = containsDiv.querySelector('.contenedor-perfil');
    if (perfilDiv && perfilDiv.parentElement) {
        perfilDiv.parentElement.style.display = 'none';
    }
    
    // Mostrar el div contains
    containsDiv.style.display = 'block';
    
    // Detectar si es una URL de mensajes para decidir cómo cargar
    const isMensajesContacto = url.includes('/mensajes/contacto');
    const isMensajesShow = url.match(/\/mensajes\/\d+/);
    
    // Si es una URL de conversación específica y existe el sidebar, usar loadChatConversation
    if (isMensajesShow) {
        const existingContactoMainRight = document.querySelector('.contacto-main-right');
        if (existingContactoMainRight) {
            // Cargar solo el chat en el área derecha
            window.loadChatConversation(url);
            return;
        }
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
    
    const dynamicDiv = document.createElement('div');
    dynamicDiv.className = 'dynamic-content';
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
                console.error('Error response:', response.status, response.statusText, text);
                throw new Error(`Error ${response.status}: ${response.statusText}`);
            });
        }
        return response.text();
    })
    .then(html => {
        dynamicDiv.innerHTML = html;
        console.log('Contenido cargado desde:', url);
        
        // Marcar estilos dinámicos para poder eliminarlos después
        const dynamicStyles = dynamicDiv.querySelectorAll('style');
        dynamicStyles.forEach(style => {
            style.setAttribute('data-dynamic-style', 'true');
        });
        
        // Ejecutar scripts inline
        const scripts = dynamicDiv.querySelectorAll('script');
        scripts.forEach((oldScript, index) => {
            const scriptId = oldScript.getAttribute('data-script-id');
            if (scriptId && document.querySelector(`script[data-script-id="${scriptId}"]`)) {
                oldScript.remove();
                return;
            }
            
            const newScript = document.createElement('script');
            const uniqueId = `script-${Date.now()}-${index}`;
            newScript.setAttribute('data-script-id', uniqueId);
            
            if (oldScript.src) {
                newScript.src = oldScript.src;
            } else {
                const scriptContent = oldScript.textContent;
                // Solo envolver scripts que no tienen código Blade
                const hasBladePatterns = scriptContent.includes('{{') || 
                                         scriptContent.includes('@if') || 
                                         scriptContent.includes('auth()->id()') ||
                                         scriptContent.match(/\{\{.*\}\}/);
                const hasRenderedBlade = scriptContent.match(/const\s+\w+\s*=\s*\d+\s*;/) && 
                                         (scriptContent.includes('userId') || scriptContent.includes('conversationId'));
                const hasMultipleThen = (scriptContent.match(/\.then\(/g) || []).length > 2;
                
                if (hasBladePatterns || hasRenderedBlade || hasMultipleThen) {
                    newScript.textContent = scriptContent;
                } else if (scriptContent.includes('let ') || scriptContent.includes('const ')) {
                    if (!scriptContent.trim().startsWith('(function') && !scriptContent.trim().startsWith('(function(')) {
                        try {
                            newScript.textContent = `(function() { ${scriptContent} })();`;
                        } catch (e) {
                            console.warn('Error al envolver script, usando sin envolver:', e);
                            newScript.textContent = scriptContent;
                        }
                    } else {
                        newScript.textContent = scriptContent;
                    }
                } else {
                    newScript.textContent = scriptContent;
                }
            }
            document.body.appendChild(newScript);
            oldScript.remove();
        });
        
        // Configurar handlers si existen
        if (window.setupMensajesHandlers && typeof window.setupMensajesHandlers === 'function') {
            window.setupMensajesHandlers();
        }
        
        // Configurar botones de acciones de pacientes
        if (typeof setupPatientActionButtons === 'function') {
            setupPatientActionButtons();
        }
        
        // Configurar enlaces de ver pacientes
        if (typeof setupPatientViewLinks === 'function') {
            setupPatientViewLinks();
        }
        
        // Configurar enlaces de detalles de pacientes
        if (typeof setupPatientDetailLinks === 'function') {
            setupPatientDetailLinks();
        }
        
        // Configurar búsqueda de pacientes
        if (typeof setupPatientSearch === 'function') {
            setupPatientSearch();
        }
    })
    .catch(error => {
        console.error('Error al cargar contenido:', error);
        dynamicDiv.innerHTML = '<p class="error-message">Error al cargar el contenido. Por favor, intenta de nuevo. ' + error.message + '</p>';
    });
};


// Función para configurar handlers de mensajes (disponible globalmente)
window.setupMensajesHandlers = function() {
	// Handler para cargar conversación desde la lista de conversaciones
	document.querySelectorAll('.conversation-item-whatsapp').forEach(item => {
		const onclickAttr = item.getAttribute('onclick');
		if (onclickAttr) {
			// Remover el handler anterior si existe
			if (item._cargarConversacionHandler) {
				item.removeEventListener('click', item._cargarConversacionHandler);
			}
			
			// Crear nuevo handler
			item._cargarConversacionHandler = function(e) {
				e.preventDefault();
				const match = onclickAttr.match(/cargarConversacion\(event,\s*(\d+)\)/);
				if (match && match[1]) {
					const conversationId = match[1];
					const url = `/terapeuta/mensajes/${conversationId}?ajax=1`;
					// Usar loadChatConversation si existe el sidebar, sino loadContentFromServer
					if (document.querySelector('.contacto-main-right') && window.loadChatConversation) {
						window.loadChatConversation(url);
					} else {
						window.loadContentFromServer(url);
					}
				}
			};
			
			item.addEventListener('click', item._cargarConversacionHandler);
		}
	});
	
	// Handler para crear conversación desde contacto - usar POST
	document.querySelectorAll('.contacto-item').forEach(item => {
		const onclickAttr = item.getAttribute('onclick');
		if (onclickAttr) {
			// Remover el handler anterior si existe
			if (item._crearConversacionHandler) {
				item.removeEventListener('click', item._crearConversacionHandler);
			}
			
			// Crear nuevo handler
			item._crearConversacionHandler = function(e) {
				e.preventDefault();
				const match = onclickAttr.match(/crearConversacion\(event,\s*(\d+)\)/);
				if (match && match[1]) {
					const userId = match[1];
					const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
					
					fetch(`/terapeuta/mensajes/${userId}/create`, {
						method: 'POST',
						headers: {
							'X-Requested-With': 'XMLHttpRequest',
							'X-CSRF-TOKEN': token,
							'Accept': 'text/html'
						},
						credentials: 'same-origin'
					})
					.then(response => {
						if (response.redirected) {
							// Si hay redirect, seguir la URL de redirect pero con ajax=1
							const redirectUrl = response.url + (response.url.includes('?') ? '&' : '?') + 'ajax=1';
							// Usar loadChatConversation si existe el sidebar, sino loadContentFromServer
							if (document.querySelector('.contacto-main-right') && window.loadChatConversation) {
								window.loadChatConversation(redirectUrl);
							} else if (window.loadContentFromServer && typeof window.loadContentFromServer === 'function') {
								window.loadContentFromServer(redirectUrl);
							}
						} else {
							return response.text().then(text => {
								throw new Error('Respuesta inesperada del servidor');
							});
						}
					})
					.catch(error => {
						console.error('Error:', error);
						alert('Error al crear la conversación');
					});
				}
			};
			
			item.addEventListener('click', item._crearConversacionHandler);
		}
	});
};

// También disponible sin window para compatibilidad
function setupMensajesHandlers() {
	return window.setupMensajesHandlers();
}

// Función para configurar los botones de acciones de pacientes
function setupPatientActionButtons() {
    // Botón de ver paciente
    document.querySelectorAll('.boton-ver-paciente[data-patient-id]').forEach(button => {
        // Remover listeners anteriores si existen
        if (button._listenerAttached) return;
        button._listenerAttached = true;
        
        button.addEventListener('click', function() {
            const patientId = this.getAttribute('data-patient-id');
            if (patientId) {
                const url = `/terapeuta/pacientes/${patientId}?ajax=1`;
                if (window.loadContentFromServer) {
                    window.loadContentFromServer(url);
                } else {
                    console.error('loadContentFromServer no está disponible');
                }
            }
        });
    });
    
    // Botón de descargar lista de pacientes
    document.querySelectorAll('.descargar-lista-pacientes-button').forEach(button => {
        // Remover listeners anteriores si existen
        if (button._listenerAttached) return;
        button._listenerAttached = true;
        
        button.addEventListener('click', function() {
            // Detectar si estamos en la lista de inactivos
            // Buscar el contenedor padre para verificar si es la lista de inactivos
            const container = this.closest('.contenedor-pacientes-inactivos, .contenedor-pacientes-activos');
            const isInactive = container && container.classList.contains('contenedor-pacientes-inactivos');
            const status = isInactive ? 'inactive' : 'active';
            const url = `/terapeuta/pacientes/lista/descargar?status=${status}`;
            window.open(url, '_blank');
        });
    });
    
    // Botón de descargar paciente
    document.querySelectorAll('.boton-descargar-paciente').forEach(button => {
        // Remover listeners anteriores si existen
        if (button._listenerAttached) return;
        button._listenerAttached = true;
        
        button.addEventListener('click', function() {
            const patientId = this.getAttribute('data-patient-id');
            if (patientId) {
                const url = `/terapeuta/pacientes/${patientId}/download`;
                window.open(url, '_blank');
            }
        });
    });
    
    // Botón de baja paciente
    document.querySelectorAll('.boton-baja-paciente').forEach(button => {
        // Remover listeners anteriores si existen
        if (button._listenerAttached) return;
        button._listenerAttached = true;
        
        button.addEventListener('click', function() {
            const patientId = this.getAttribute('data-patient-id');
            if (patientId && confirm('¿Está seguro de dar de baja a este paciente?')) {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || document.querySelector('input[name="_token"]')?.value;
                fetch(`/terapeuta/pacientes/${patientId}/deactivate`, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token || ''
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message || 'Paciente dado de baja correctamente.');
                        // Recargar la lista de pacientes
                        const url = '/terapeuta/pacientes?ajax=1';
                        if (window.loadContentFromServer) {
                            window.loadContentFromServer(url);
                        } else {
                            location.reload();
                        }
                    } else {
                        alert(data.message || 'Error al dar de baja al paciente.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al dar de baja al paciente.');
                });
            }
        });
    });
    
    // Botón de alta paciente
    document.querySelectorAll('.boton-alta-paciente').forEach(button => {
        // Remover listeners anteriores si existen
        if (button._listenerAttached) return;
        button._listenerAttached = true;
        
        button.addEventListener('click', function() {
            const patientId = this.getAttribute('data-patient-id');
            if (patientId && confirm('¿Está seguro de dar de alta a este paciente?')) {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || document.querySelector('input[name="_token"]')?.value;
                fetch(`/terapeuta/pacientes/${patientId}/activate`, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token || ''
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message || 'Paciente dado de alta correctamente.');
                        // Recargar la lista de pacientes inactivos
                        const url = '/terapeuta/pacientes/inactive?ajax=1';
                        if (window.loadContentFromServer) {
                            window.loadContentFromServer(url);
                        } else {
                            location.reload();
                        }
                    } else {
                        alert(data.message || 'Error al dar de alta al paciente.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al dar de alta al paciente.');
                });
            }
        });
    });
}

// Función para manejar el submit del formulario de crear paciente
function handlePatientFormSubmit(e) {
    e.preventDefault();
    
    const form = e.target;
    const formData = new FormData(form);
    const submitButton = form.querySelector('button[type="submit"]');
    const originalText = submitButton ? submitButton.textContent : '';
    
    // Limpiar mensajes anteriores
    const existingAlerts = form.querySelectorAll('.alert');
    existingAlerts.forEach(alert => alert.remove());
    
    // Deshabilitar botón y mostrar loading
    if (submitButton) {
        submitButton.disabled = true;
        submitButton.textContent = 'Enviando...';
    }
    
    // Detectar si es un formulario de edición (tiene method PUT)
    const method = form.querySelector('input[name="_method"]')?.value || 'POST';
    const isEditForm = method === 'PUT' || form.id === 'form-edit-patient';
    
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        }
    })
    .then(async response => {
        const contentType = response.headers.get('content-type');
        
        // Si la respuesta es JSON
        if (contentType && contentType.includes('application/json')) {
            if (response.ok) {
                return response.json();
            }
            const data = await response.json();
            throw new Error(data.message || 'Error al procesar la solicitud');
        }
        
        // Si la respuesta es HTML (errores de validación de Laravel)
        if (response.status === 422 || response.status >= 400) {
            const html = await response.text();
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            
            // Buscar mensajes de error en el HTML
            const errorMessages = [];
            const errorElements = doc.querySelectorAll('.error-message, .invalid-feedback, ul li');
            errorElements.forEach(el => {
                if (el.textContent.trim()) {
                    errorMessages.push(el.textContent.trim());
                }
            });
            
            // Si no hay mensajes de error específicos, usar un mensaje genérico
            if (errorMessages.length === 0) {
                errorMessages.push('Error al validar el formulario. Por favor, revisa los campos.');
            }
            
            throw new Error(errorMessages.join('\n'));
        }
        
        // Si la respuesta es exitosa pero no es JSON, intentar parsear como HTML
        const html = await response.text();
        throw new Error('Respuesta inesperada del servidor');
    })
    .then(data => {
        if (data && data.success) {
            // Si es formulario de edición, redirigir a la vista de detalles
            if (isEditForm && data.patient) {
                // Cargar la vista de detalles del paciente
                const patientId = data.patient.id || form.action.match(/\/(\d+)/)?.[1];
                if (patientId) {
                    const showUrl = `/terapeuta/pacientes/${patientId}?ajax=1`;
                    loadContentFromServer(showUrl);
                    return;
                }
            }
            
            // Mostrar mensaje de éxito
            const successDiv = document.createElement('div');
            successDiv.className = 'alert alert-success';
            successDiv.textContent = data.message || (isEditForm ? 'Paciente actualizado correctamente.' : 'Paciente registrado correctamente.');
            form.insertBefore(successDiv, form.firstChild);
            
            // Si no es formulario de edición, limpiar formulario
            if (!isEditForm) {
                form.reset();
            }
            
            // Scroll al inicio del formulario
            successDiv.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        const errorDiv = document.createElement('div');
        errorDiv.className = 'alert alert-error';
        errorDiv.style.whiteSpace = 'pre-line';
        errorDiv.textContent = error.message || 'Error al registrar el paciente. Por favor, intenta de nuevo.';
        form.insertBefore(errorDiv, form.firstChild);
        
        // Scroll al inicio del formulario
        errorDiv.scrollIntoView({ behavior: 'smooth', block: 'start' });
    })
    .finally(() => {
        // Rehabilitar botón
        if (submitButton) {
            submitButton.disabled = false;
            submitButton.textContent = originalText;
        }
    });
}

// Función para configurar los enlaces "Ver" de pacientes (mantener compatibilidad con enlaces)
function setupPatientViewLinks() {
    // Manejar botones con data-patient-id
    document.querySelectorAll('.boton-ver-paciente[data-patient-id]').forEach(button => {
        if (button._listenerAttached) return;
        button._listenerAttached = true;
        
        button.addEventListener('click', function() {
            const patientId = this.getAttribute('data-patient-id');
            if (patientId) {
                const url = `/terapeuta/pacientes/${patientId}?ajax=1`;
                if (window.loadContentFromServer) {
                    window.loadContentFromServer(url);
                }
            }
        });
    });
    
    // Manejar enlaces (para compatibilidad)
    document.querySelectorAll('.boton-ver-paciente[href*="/terapeuta/pacientes/"]').forEach(link => {
        if (link._listenerAttached) return;
        link._listenerAttached = true;
        
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.getAttribute('href');
            if (url && window.loadContentFromServer) {
                window.loadContentFromServer(url);
            }
        });
    });
}

// Función para configurar los enlaces de editar y regresar en la vista de detalles
function setupPatientDetailLinks() {
    // Enlaces de editar paciente
    document.querySelectorAll('.boton-editar-paciente[href*="/terapeuta/pacientes/"]').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.getAttribute('href');
            if (url) {
                loadContentFromServer(url);
            }
        });
    });
    
    // Enlaces de regresar (a la lista de pacientes)
    document.querySelectorAll('.boton-regresar-paciente[href*="/terapeuta/pacientes"]').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.getAttribute('href');
            if (url) {
                loadContentFromServer(url);
            }
        });
    });
    
    // Botones de cancelar en formularios (que redirigen a lista de pacientes)
    document.querySelectorAll('.boton-formulario.boton-regresar[href*="/terapeuta/pacientes"]').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.getAttribute('href');
            if (url && url.includes('ajax=1')) {
                loadContentFromServer(url);
            }
        });
    });
}

// Función para configurar la búsqueda de pacientes
function setupPatientSearch() {
    // Buscar todos los inputs de búsqueda de pacientes
    document.querySelectorAll('.buscar-paciente-input').forEach(searchInput => {
        // Obtener el contenedor padre para encontrar la tabla correspondiente
        const container = searchInput.closest('.contenedor-pacientes-activos, .contenedor-pacientes-inactivos');
        if (!container) return;
        
        const table = container.querySelector('.tabla-pacientes');
        if (!table) return;
        
        const tbody = table.querySelector('.tabla-body-pacientes');
        if (!tbody) return;
        
        // Botón de cancelar búsqueda
        const cancelButton = searchInput.parentElement.querySelector('.buscar-paciente-cancel');
        
        // Función para filtrar las filas
        const filterRows = (searchTerm) => {
            const rows = tbody.querySelectorAll('.fila-body-pacientes');
            const searchLower = searchTerm.toLowerCase().trim();
            
            rows.forEach(row => {
                // Obtener el texto de todas las celdas de la fila
                const cells = row.querySelectorAll('td');
                let rowText = '';
                
                cells.forEach(cell => {
                    rowText += cell.textContent.toLowerCase() + ' ';
                });
                
                // Mostrar u ocultar la fila según si coincide con la búsqueda
                if (rowText.includes(searchLower)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
            
            // Mostrar mensaje si no hay resultados
            let visibleRows = Array.from(rows).filter(row => row.style.display !== 'none');
            let noResultsMessage = tbody.querySelector('.no-results-message');
            
            if (visibleRows.length === 0 && searchTerm.trim() !== '') {
                if (!noResultsMessage) {
                    noResultsMessage = document.createElement('tr');
                    noResultsMessage.className = 'no-results-message';
                    noResultsMessage.innerHTML = '<td colspan="5" style="text-align: center; padding: 20px; color: #666;">No se encontraron pacientes que coincidan con la búsqueda.</td>';
                    tbody.appendChild(noResultsMessage);
                }
            } else if (noResultsMessage) {
                noResultsMessage.remove();
            }
        };
        
        // Event listener para el input (búsqueda en tiempo real)
        searchInput.addEventListener('input', function() {
            filterRows(this.value);
            
            // Mostrar/ocultar botón de cancelar
            if (this.value.trim() !== '') {
                if (cancelButton) {
                    cancelButton.style.display = 'block';
                }
            } else {
                if (cancelButton) {
                    cancelButton.style.display = 'none';
                }
            }
        });
        
        // Event listener para el botón de cancelar
        if (cancelButton) {
            cancelButton.addEventListener('click', function(e) {
                e.preventDefault();
                searchInput.value = '';
                filterRows('');
                this.style.display = 'none';
            });
        }
        
        // Event listener para el botón de búsqueda (opcional, para búsqueda al hacer clic)
        const searchButton = searchInput.parentElement.querySelector('.buscar-paciente-button');
        if (searchButton) {
            searchButton.addEventListener('click', function(e) {
                e.preventDefault();
                searchInput.focus();
            });
        }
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
    
    // Si es el perfil (menu 0, submenu 0), mostrar el contenido de Blade del perfil
    if (menuIndex === 0 && submenuIndex === 0) {
        // Ocultar contenido dinámico si existe antes de mostrar el perfil
        const dynamicContent = containsDiv.querySelector('.dynamic-content');
        if (dynamicContent) {
            dynamicContent.style.display = 'none';
        }
        showPerfil();
        return;
    }
    
    // Si es Personal > Profesional (menu 0, submenu 1), cargar desde el servidor
    if (menuIndex === 0 && submenuIndex === 1) {
        const url = '/terapeuta/profesional?ajax=1';
        loadContentFromServer(url);
        return;
    }
    
    // Si es Pacientes > Activos (menu 1, submenu 0), cargar desde el servidor
    if (menuIndex === 1 && submenuIndex === 0) {
        const url = '/terapeuta/pacientes?ajax=1';
        loadContentFromServer(url);
        return;
    }
    
    // Si es Pacientes > Agregar (menu 1, submenu 1), cargar desde el servidor
    if (menuIndex === 1 && submenuIndex === 1) {
        const url = '/terapeuta/pacientes/create?ajax=1';
        loadContentFromServer(url);
        return;
    }
    
    // Si es Pacientes > Bajas (menu 1, submenu 2), cargar desde el servidor
    if (menuIndex === 1 && submenuIndex === 2) {
        const url = '/terapeuta/pacientes/inactive?ajax=1';
        loadContentFromServer(url);
        return;
    }
    
    // Si es Mensajes > Visitante (menu 2, submenu 0), cargar desde el servidor
    if (menuIndex === 2 && submenuIndex === 0) {
        const url = '/terapeuta/mensajes/contacto?ajax=1&tab=visitante';
        loadContentFromServer(url);
        return;
    }
    
    // Si es Mensajes > Terapeuta (menu 2, submenu 1), cargar desde el servidor
    if (menuIndex === 2 && submenuIndex === 1) {
        const url = '/terapeuta/mensajes/contacto?ajax=1&tab=terapeuta';
        loadContentFromServer(url);
        return;
    }
    
    // Si es Mensajes > Administradores (menu 2, submenu 2), cargar desde el servidor
    if (menuIndex === 2 && submenuIndex === 2) {
        const url = '/terapeuta/mensajes/contacto?ajax=1&tab=administrador';
        loadContentFromServer(url);
        return;
    }
    
    // Si es Ayuda (menu 3), cargar desde el servidor
    if (menuIndex === 3) {
        const url = '/terapeuta/ayuda?ajax=1';
        loadContentFromServer(url);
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
    
    // Eliminar contenido dinámico anterior si existe
    // PERO NO eliminar si contiene el layout de contacto (contacto-sidebar-left)
    const dynamicContent = containsDiv.querySelector('.dynamic-content');
    if (dynamicContent) {
        // Verificar que NO contiene el layout de contacto antes de eliminar
        const contactoLayout = dynamicContent.querySelector('.contacto-layout, .contacto-sidebar-left');
        if (!contactoLayout) {
            // Solo eliminar si NO contiene el layout de contacto
            dynamicContent.remove();
        } else {
            console.log('⚠️ No se eliminará contenido dinámico porque contiene layout de contacto');
        }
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

    // Botón "subir" (Dar de alta a un paciente) -> Pacientes menu, submenu Agregar
    const subirButton = document.querySelector('.Boton1.subir');
    if (subirButton) {
        subirButton.addEventListener('click', function(e) {
            e.preventDefault();
            navigateToResult(1, 1); // Menu 1 (Pacientes), Submenu 1 (Agregar)
        });
    }

    // Botón "revisar" (Consultar mis pacientes) -> Pacientes menu, submenu Activos
    const revisarButton = document.querySelector('.Boton1.revisar');
    if (revisarButton) {
        revisarButton.addEventListener('click', function(e) {
            e.preventDefault();
            navigateToResult(1, 0); // Menu 1 (Pacientes), Submenu 0 (Activos)
        });
    }

    // Botón "consultar" (Contactar Usuarios) -> Mensajes menu, submenu Visitante
    const consultarButton = document.querySelector('.Boton1.consultar');
    if (consultarButton) {
        consultarButton.addEventListener('click', function(e) {
            e.preventDefault();
            navigateToResult(2, 0); // Menu 2 (Mensajes), Submenu 0 (Visitante)
        });
    }
    
    // Configurar botones de acciones de pacientes al cargar la página
    if (typeof setupPatientActionButtons === 'function') {
        setupPatientActionButtons();
    }
    
    // Configurar enlaces de ver pacientes al cargar la página
    if (typeof setupPatientViewLinks === 'function') {
        setupPatientViewLinks();
    }
    
    // Configurar enlaces de detalles de pacientes al cargar la página
    if (typeof setupPatientDetailLinks === 'function') {
        setupPatientDetailLinks();
    }
    
    // Configurar búsqueda de pacientes al cargar la página
    if (typeof setupPatientSearch === 'function') {
        setupPatientSearch();
    }
});
