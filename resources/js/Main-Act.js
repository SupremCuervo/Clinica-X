import { menuSubmenus, submenuContent } from './Main-Act-User';

let currentMainMenu = 0;
let currentSubmenu = 0;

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
        
        // Agregar clase 'primero' al primer elemento
        if (index === 0) {
            submenuLink.classList.add('primero');
        }
        
        // Agregar clase 'ultimo' al último elemento
        if (index === submenus.length - 1) {
            submenuLink.classList.add('ultimo');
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
            
            // Actualizar contenido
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
        
        // Agregar clase 'primero' al primer elemento
        if (index === 0) {
            submenuLink.classList.add('primero');
        }
        
        // Agregar clase 'ultimo' al último elemento
        if (index === submenus.length - 1) {
            submenuLink.classList.add('ultimo');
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
            
            // Actualizar contenido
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
            updateContent(menuIndex, 0);
        }
    }
}

// Función para actualizar el contenido en el div contains
function updateContent(menuIndex, submenuIndex) {
    const containsDiv = document.querySelector('.contains');
    if (!containsDiv) return;
    
    const content = submenuContent[menuIndex] && submenuContent[menuIndex][submenuIndex];
    if (content) {
        containsDiv.innerHTML = content;
    } else {
        containsDiv.innerHTML = '<p>Contenido no disponible</p>';
    }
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
});