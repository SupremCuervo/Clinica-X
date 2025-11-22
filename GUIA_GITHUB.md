# 🚀 Guía para Subir Proyecto a GitHub

Esta guía te ayudará a subir tu proyecto Laravel a GitHub paso a paso.

---

## 📋 Prerrequisitos

1. Tener una cuenta en [GitHub](https://github.com)
2. Tener Git instalado en tu computadora
3. Tener acceso a tu proyecto

---

## 🔧 Paso 1: Verificar Instalación de Git

Abre PowerShell o Terminal y verifica que Git esté instalado:

```bash
git --version
```

Si no está instalado, descárgalo de: https://git-scm.com/downloads

---

## 📦 Paso 2: Inicializar Git en tu Proyecto

Navega a la carpeta de tu proyecto y ejecuta:

```bash
cd C:\XAMPP\htdocs\laravel\blog
git init
```

---

## 🌿 Paso 3: Crear una Rama

Crea una rama para tu proyecto (por ejemplo, `main` o `develop`):

```bash
git checkout -b main
```

O si prefieres usar `master`:

```bash
git checkout -b master
```

---

## ➕ Paso 4: Agregar Archivos al Staging

Agrega todos los archivos al área de staging:

```bash
git add .
```

**Nota:** El archivo `.gitignore` ya está configurado para excluir:
- `.env` (variables de entorno)
- `vendor/` (dependencias de Composer)
- `node_modules/` (dependencias de npm)
- `storage/` (archivos temporales)
- `public/build/` (assets compilados)

---

## 💾 Paso 5: Hacer el Primer Commit

Crea tu primer commit:

```bash
git commit -m "Initial commit: Sistema de gestión Clínica Salud"
```

O un mensaje más descriptivo:

```bash
git commit -m "Initial commit: Sistema Laravel 12 con autenticación de usuarios para Clínica Salud"
```

---

## 🔗 Paso 6: Crear Repositorio en GitHub

1. Ve a [GitHub](https://github.com) e inicia sesión
2. Haz clic en el botón **"+"** en la esquina superior derecha
3. Selecciona **"New repository"**
4. Completa el formulario:
   - **Repository name:** `clinica-salud` (o el nombre que prefieras)
   - **Description:** "Sistema de gestión para Clínica Salud desarrollado con Laravel 12"
   - **Visibility:** Elige **Public** o **Private**
   - **NO marques** "Initialize this repository with a README" (ya tienes uno)
   - **NO marques** "Add .gitignore" (ya tienes uno)
   - **NO marques** "Choose a license" (puedes agregarlo después)
5. Haz clic en **"Create repository"**

---

## 🔐 Paso 7: Conectar tu Repositorio Local con GitHub

GitHub te mostrará comandos. Usa estos (reemplaza `tu-usuario` con tu usuario de GitHub):

```bash
git remote add origin https://github.com/tu-usuario/clinica-salud.git
```

O si prefieres usar SSH:

```bash
git remote add origin git@github.com:tu-usuario/clinica-salud.git
```

**Verificar que se agregó correctamente:**

```bash
git remote -v
```

Deberías ver algo como:
```
origin  https://github.com/tu-usuario/clinica-salud.git (fetch)
origin  https://github.com/tu-usuario/clinica-salud.git (push)
```

---

## 📤 Paso 8: Subir tu Código a GitHub

Sube tu código a la rama `main`:

```bash
git push -u origin main
```

Si usaste `master` en lugar de `main`:

```bash
git push -u origin master
```

**Nota:** Si es la primera vez que usas GitHub, te pedirá autenticarte:
- Usuario: Tu usuario de GitHub
- Contraseña: Usa un **Personal Access Token** (no tu contraseña normal)

### Crear Personal Access Token (si es necesario):

1. Ve a GitHub → Settings → Developer settings → Personal access tokens → Tokens (classic)
2. Haz clic en "Generate new token"
3. Dale un nombre (ej: "Laravel Blog")
4. Selecciona los permisos: `repo` (todos los permisos de repositorio)
5. Haz clic en "Generate token"
6. **Copia el token** (solo se muestra una vez)
7. Úsalo como contraseña cuando Git te lo pida

---

## ✅ Paso 9: Verificar en GitHub

1. Ve a tu repositorio en GitHub
2. Deberías ver todos tus archivos
3. El README.md debería mostrarse automáticamente en la página principal

---

## 🔄 Comandos para Futuras Actualizaciones

Cada vez que hagas cambios y quieras subirlos:

```bash
# Ver qué archivos cambiaron
git status

# Agregar archivos modificados
git add .

# O agregar archivos específicos
git add nombre-archivo.php

# Hacer commit
git commit -m "Descripción de los cambios"

# Subir cambios
git push
```

---

## 🌳 Trabajar con Ramas

### Crear una nueva rama:

```bash
git checkout -b nombre-rama
```

### Cambiar de rama:

```bash
git checkout nombre-rama
```

### Ver todas las ramas:

```bash
git branch
```

### Subir una rama nueva a GitHub:

```bash
git push -u origin nombre-rama
```

---

## 🛠️ Solución de Problemas

### Error: "remote origin already exists"

Si ya tienes un remote configurado:

```bash
# Ver remotes actuales
git remote -v

# Eliminar el remote existente
git remote remove origin

# Agregar el nuevo remote
git remote add origin https://github.com/tu-usuario/clinica-salud.git
```

### Error: "failed to push some refs"

Si hay cambios en GitHub que no tienes localmente:

```bash
# Traer cambios de GitHub
git pull origin main --allow-unrelated-histories

# Resolver conflictos si los hay, luego:
git add .
git commit -m "Merge con GitHub"
git push
```

### Error: "authentication failed"

1. Verifica tu usuario y token
2. O configura SSH keys en GitHub
3. O usa GitHub Desktop (interfaz gráfica)

### Olvidaste agregar el .env.example

Si quieres subir un ejemplo de .env:

```bash
# Crear .env.example si no existe
cp .env .env.example

# Editar .env.example y quitar datos sensibles
# Luego agregarlo
git add .env.example
git commit -m "Add .env.example"
git push
```

---

## 📝 Buenas Prácticas

1. **Nunca subas el archivo `.env`** - Contiene información sensible
2. **Haz commits frecuentes** - Con mensajes descriptivos
3. **Usa ramas para features** - No trabajes directamente en `main`
4. **Actualiza el README** - Cuando agregues nuevas funcionalidades
5. **Revisa antes de hacer push** - Usa `git status` y `git diff`

---

## 🎯 Comandos Rápidos de Referencia

```bash
# Estado del repositorio
git status

# Ver cambios en archivos
git diff

# Ver historial de commits
git log

# Deshacer cambios en un archivo
git checkout -- nombre-archivo.php

# Ver ramas remotas
git branch -r

# Actualizar desde GitHub
git pull origin main
```

---

## 🎉 ¡Listo!

Tu proyecto ahora está en GitHub y puedes compartirlo con otros desarrolladores o usarlo como respaldo.

**Recuerda:** Mantén tu `.env` local y nunca lo subas a GitHub. El archivo `.gitignore` ya está configurado para esto.

