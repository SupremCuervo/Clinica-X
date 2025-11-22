#!/bin/bash

# Script para subir proyecto a GitHub
# Repositorio: https://github.com/JaredDiaz-art/Hospital_Terapia

echo "========================================"
echo "  Subir Proyecto a GitHub"
echo "  Hospital Terapia"
echo "========================================"
echo ""

# Verificar si Git está instalado
if ! command -v git &> /dev/null; then
    echo "✗ Error: Git no está instalado"
    echo "  Instala Git desde: https://git-scm.com/downloads"
    exit 1
fi

echo "✓ Git encontrado: $(git --version)"
echo ""

# Solicitar nombre de la rama
read -p "Ingresa el nombre de la rama (ej: desarrollo, feature-login, mi-rama): " nombre_rama

if [ -z "$nombre_rama" ]; then
    echo "✗ Error: El nombre de la rama no puede estar vacío"
    exit 1
fi

echo ""
echo "Rama seleccionada: $nombre_rama"
echo ""

# Verificar si ya existe un repositorio Git
if [ ! -d .git ]; then
    echo "Inicializando repositorio Git..."
    git init
    if [ $? -ne 0 ]; then
        echo "✗ Error al inicializar Git"
        exit 1
    fi
    echo "✓ Repositorio Git inicializado"
else
    echo "✓ Repositorio Git ya existe"
fi

echo ""

# Configurar remote
remote_url="https://github.com/JaredDiaz-art/Hospital_Terapia.git"
remote_exists=$(git remote get-url origin 2>/dev/null)

if [ -n "$remote_exists" ]; then
    echo "Remote 'origin' ya existe: $remote_exists"
    read -p "¿Deseas cambiarlo al repositorio Hospital_Terapia? (s/n): " cambiar_remote
    if [ "$cambiar_remote" = "s" ] || [ "$cambiar_remote" = "S" ]; then
        git remote set-url origin "$remote_url"
        echo "✓ Remote actualizado"
    fi
else
    echo "Agregando remote 'origin'..."
    git remote add origin "$remote_url"
    if [ $? -ne 0 ]; then
        echo "✗ Error al agregar remote"
        exit 1
    fi
    echo "✓ Remote agregado correctamente"
fi

echo ""

# Verificar estado actual
echo "Verificando estado del repositorio..."
git status --short

echo ""
read -p "¿Deseas continuar y subir los cambios? (s/n): " continuar

if [ "$continuar" != "s" ] && [ "$continuar" != "S" ]; then
    echo "Operación cancelada por el usuario"
    exit 0
fi

echo ""

# Agregar todos los archivos
echo "Agregando archivos al staging..."
git add .
if [ $? -ne 0 ]; then
    echo "✗ Error al agregar archivos"
    exit 1
fi
echo "✓ Archivos agregados"

echo ""

# Solicitar mensaje de commit
read -p "Ingresa el mensaje del commit (o presiona Enter para usar mensaje por defecto): " mensaje_commit

if [ -z "$mensaje_commit" ]; then
    mensaje_commit="Update: Cambios en rama $nombre_rama"
fi

echo ""

# Hacer commit
echo "Creando commit..."
git commit -m "$mensaje_commit"
if [ $? -ne 0 ]; then
    echo "⚠ Advertencia: No se pudo crear el commit (puede que no haya cambios)"
    echo "  Continuando con la creación de la rama..."
fi

echo ""

# Crear y cambiar a la nueva rama
echo "Creando rama '$nombre_rama'..."
git checkout -b "$nombre_rama" 2>/dev/null
if [ $? -ne 0 ]; then
    # La rama puede que ya exista, intentar cambiar a ella
    echo "La rama ya existe, cambiando a ella..."
    git checkout "$nombre_rama"
    if [ $? -ne 0 ]; then
        echo "✗ Error al crear/cambiar de rama"
        exit 1
    fi
fi
echo "✓ Cambiado a rama '$nombre_rama'"

echo ""

# Subir a GitHub
echo "Subiendo cambios a GitHub..."
echo "Repositorio: https://github.com/JaredDiaz-art/Hospital_Terapia"
echo "Rama: $nombre_rama"
echo ""

git push -u origin "$nombre_rama"

if [ $? -eq 0 ]; then
    echo ""
    echo "========================================"
    echo "  ✓ ¡Proyecto subido exitosamente!"
    echo "========================================"
    echo ""
    echo "URL del repositorio:"
    echo "https://github.com/JaredDiaz-art/Hospital_Terapia"
    echo ""
    echo "URL de la rama:"
    echo "https://github.com/JaredDiaz-art/Hospital_Terapia/tree/$nombre_rama"
    echo ""
else
    echo ""
    echo "✗ Error al subir los cambios"
    echo ""
    echo "Posibles causas:"
    echo "1. No estás autenticado en GitHub"
    echo "2. No tienes permisos para escribir en el repositorio"
    echo "3. Problemas de conexión"
    echo ""
    echo "Solución:"
    echo "1. Verifica tu autenticación en GitHub"
    echo "2. Usa un Personal Access Token como contraseña"
    echo "3. Verifica que tengas permisos de escritura en el repositorio"
    echo ""
    exit 1
fi

