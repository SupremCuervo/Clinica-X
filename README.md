# 🏥 Sistema de Gestión - Clínica Salud

Sistema web desarrollado con Laravel 12 para la gestión de usuarios de una clínica. Incluye autenticación, registro de usuarios y panel principal.

![Laravel](https://img.shields.io/badge/Laravel-12.38.1-red.svg)
![PHP](https://img.shields.io/badge/PHP-8.2.12-blue.svg)
![MySQL](https://img.shields.io/badge/MySQL-8.0-orange.svg)

---

## 📋 Tabla de Contenidos

- [Características](#-características)
- [Requisitos del Sistema](#-requisitos-del-sistema)
- [Instalación](#-instalación)
- [Configuración](#-configuración)
- [Estructura del Proyecto](#-estructura-del-proyecto)
- [Uso](#-uso)
- [Troubleshooting](#-troubleshooting)
- [Contribuir](#-contribuir)
- [Licencia](#-licencia)

---

## ✨ Características

- 🔐 **Sistema de Autenticación**: Registro e inicio de sesión de usuarios
- 👤 **Gestión de Usuarios**: Almacenamiento seguro en base de datos MySQL
- 🎨 **Interfaz Moderna**: Diseño responsive con CSS personalizado
- 🔒 **Seguridad**: Protección CSRF, encriptación de contraseñas, sesiones seguras
- 📱 **Responsive**: Compatible con dispositivos móviles y tablets

---

## 🖥️ Requisitos del Sistema

Antes de instalar, asegúrate de tener instalado:

- **PHP** >= 8.2.12
- **Composer** >= 2.0
- **Node.js** >= 18.x y **npm** >= 9.x
- **MySQL** >= 8.0 (o XAMPP con MySQL)
- **Servidor Web** (Apache/Nginx) o usar `php artisan serve`
- **Git** (opcional, para clonar el repositorio)

### Software Recomendado

- **XAMPP** (para Windows) - Incluye Apache, MySQL y PHP
- **Laragon** (para Windows) - Alternativa a XAMPP
- **MAMP** (para macOS)
- **LAMP** (para Linux)

---

## 🚀 Instalación

### Paso 1: Clonar el Repositorio

```bash
git clone https://github.com/tu-usuario/clinica-salud.git
cd clinica-salud
```

O descarga el proyecto como ZIP y extrae los archivos.

### Paso 2: Instalar Dependencias de PHP

```bash
composer install
```

### Paso 3: Instalar Dependencias de Node.js

```bash
npm install
```

### Paso 4: Configurar el Archivo de Entorno

Copia el archivo `.env.example` a `.env` (si existe) o crea un nuevo archivo `.env`:

```bash
# En Windows (PowerShell)
Copy-Item .env.example .env

# En Linux/Mac
cp .env.example .env
```

### Paso 5: Generar la Clave de Aplicación

```bash
php artisan key:generate
```

### Paso 6: Compilar Assets Frontend

```bash
npm run build
```

Para desarrollo con recarga automática:

```bash
npm run dev
```

---

## ⚙️ Configuración

### 1. Configurar Base de Datos

#### Crear la Base de Datos en MySQL

1. Abre **phpMyAdmin** (http://localhost/phpmyadmin)
2. Crea una nueva base de datos llamada: `clinica_salud`
3. Selecciona la intercalación: `utf8mb4_unicode_ci`
4. Haz clic en "Crear"

#### Configurar el Archivo `.env`

Abre el archivo `.env` y configura la conexión a la base de datos:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clinica_salud
DB_USERNAME=root
DB_PASSWORD=
```

**Nota:** Si tu MySQL tiene contraseña, actualiza `DB_PASSWORD` con tu contraseña.

### 2. Ejecutar Migraciones

Ejecuta las migraciones para crear las tablas en la base de datos:

```bash
php artisan migrate
```

Esto creará las siguientes tablas:
- `users` - Usuarios del sistema
- `password_reset_tokens` - Tokens para recuperación de contraseñas
- `sessions` - Sesiones activas
- `cache` - Sistema de caché
- `jobs` - Sistema de colas

### 3. Configurar el Servidor

#### Opción A: Usar el Servidor de Desarrollo de Laravel

```bash
php artisan serve
```

El sitio estará disponible en: `http://localhost:8000`

#### Opción B: Configurar Virtual Host (Producción)

1. Configura un virtual host en Apache/Nginx
2. Apunta el DocumentRoot a la carpeta `public` del proyecto
3. Asegúrate de que el servidor tenga permisos de escritura en `storage/` y `bootstrap/cache/`

### 4. Verificar Permisos (Linux/Mac)

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

## 📁 Estructura del Proyecto

```
clinica-salud/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── LoginController.php      # Controlador de login
│   │   │   ├── RegisterController.php   # Controlador de registro
│   │   │   └── MainUserController.php    # Controlador principal
│   │   └── Requests/
│   │       ├── LoginRequest.php         # Validación de login
│   │       └── RegisterRequest.php      # Validación de registro
│   └── Models/
│       └── User.php                     # Modelo de usuario
├── bootstrap/
│   └── app.php                          # Configuración de la aplicación
├── config/
│   ├── database.php                      # Configuración de BD
│   └── session.php                      # Configuración de sesiones
├── database/
│   └── migrations/                      # Migraciones de BD
├── public/
│   └── index.php                        # Punto de entrada
├── resources/
│   ├── css/
│   │   ├── Access.css                   # Estilos de login/register
│   │   └── Main.css                    # Estilos de página principal
│   ├── js/
│   │   ├── app.js                       # JavaScript principal
│   │   └── Main-User.js                # JavaScript de página principal
│   └── views/
│       ├── Login.blade.php              # Vista de login
│       ├── Register.blade.php           # Vista de registro
│       └── Main-User.blade.php          # Vista principal
├── routes/
│   └── web.php                          # Rutas de la aplicación
├── .env                                 # Variables de entorno (NO subir a Git)
├── .env.example                         # Ejemplo de variables de entorno
├── composer.json                        # Dependencias PHP
├── package.json                         # Dependencias Node.js
└── vite.config.js                       # Configuración de Vite
```

---

## 🎯 Uso

### Acceder al Sistema

1. Abre tu navegador y ve a: `http://localhost:8000` (o tu URL configurada)
2. Verás la página de **Login**

### Registrar un Nuevo Usuario

1. Haz clic en "Registrarse" en la página de login
2. Completa el formulario:
   - **Nombre de Usuario**
   - **Correo Electrónico**
   - **Contraseña**
   - **Confirmar Contraseña**
3. Haz clic en "Registrarse"
4. Serás redirigido automáticamente a la página principal

### Iniciar Sesión

1. En la página de login, ingresa:
   - **Correo Electrónico**
   - **Contraseña**
2. Haz clic en "Iniciar Sesión"
3. Serás redirigido a la página principal donde verás tu nombre de usuario

### Cerrar Sesión

1. En la página principal, haz clic en el botón "Salir"
2. Serás redirigido a la página de login

---

## 🔧 Archivos Importantes a Modificar

### Para Configuración Básica

1. **`.env`** - Variables de entorno
   - Configuración de base de datos
   - Configuración de aplicación
   - Configuración de sesiones

2. **`config/database.php`** - Configuración avanzada de base de datos

3. **`config/session.php`** - Configuración de sesiones

### Para Personalización

1. **`resources/views/`** - Vistas Blade
   - `Login.blade.php` - Personalizar página de login
   - `Register.blade.php` - Personalizar página de registro
   - `Main-User.blade.php` - Personalizar página principal

2. **`resources/css/`** - Estilos CSS
   - `Access.css` - Estilos de login/register
   - `Main.css` - Estilos de página principal

3. **`resources/js/`** - JavaScript
   - `app.js` - JavaScript principal
   - `Main-User.js` - JavaScript de página principal

### Para Lógica de Negocio

1. **`app/Http/Controllers/`** - Controladores
2. **`app/Http/Requests/`** - Validaciones
3. **`routes/web.php`** - Rutas de la aplicación

---

## 🐛 Troubleshooting

### Error: "Vite manifest not found"

**Solución:**
```bash
npm run build
```

### Error: "419 PAGE EXPIRED"

**Soluciones:**
1. Limpia la caché del navegador (Ctrl + Shift + Delete)
2. Limpia la caché de Laravel:
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

### Error: "SQLSTATE[HY000] [2002] No connection could be made"

**Solución:**
- Verifica que MySQL esté corriendo en XAMPP
- Verifica la configuración en `.env`
- Verifica que la base de datos `clinica_salud` exista

### Error: "Call to undefined method"

**Solución:**
```bash
composer install
php artisan config:clear
```

### Error: "Class 'Vite' not found"

**Solución:**
```bash
composer install
npm install
npm run build
```

### La página se ve sin estilos

**Solución:**
```bash
npm run build
# O para desarrollo:
npm run dev
```

---

## 📝 Comandos Útiles

### Desarrollo

```bash
# Iniciar servidor de desarrollo
php artisan serve

# Compilar assets para desarrollo (con recarga automática)
npm run dev

# Compilar assets para producción
npm run build
```

### Base de Datos

```bash
# Ejecutar migraciones
php artisan migrate

# Ver estado de migraciones
php artisan migrate:status

# Reiniciar migraciones (⚠️ Elimina todas las tablas)
php artisan migrate:fresh
```

### Limpiar Caché

```bash
# Limpiar caché de configuración
php artisan config:clear

# Limpiar caché de aplicación
php artisan cache:clear

# Limpiar caché de rutas
php artisan route:clear

# Limpiar caché de vistas
php artisan view:clear

# Limpiar todo
php artisan optimize:clear
```

### Formatear Código

```bash
# Formatear código PHP con Laravel Pint
vendor/bin/pint
```

---

## 🧪 Testing

```bash
# Ejecutar todos los tests
php artisan test

# Ejecutar tests específicos
php artisan test --filter=LoginTest
```

---

## 📚 Documentación Adicional

Para más información sobre la configuración de MySQL, consulta:
- [CONFIGURACION_MYSQL.md](CONFIGURACION_MYSQL.md)

---

## 🤝 Contribuir

Las contribuciones son bienvenidas. Por favor:

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

---

## 📄 Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo `LICENSE` para más detalles.

---

## 👨‍💻 Autor

Desarrollado para Clínica Salud

---

## 🙏 Agradecimientos

- [Laravel](https://laravel.com) - Framework PHP
- [Vite](https://vitejs.dev) - Build tool
- [Font Awesome](https://fontawesome.com) - Iconos

---

## 📞 Soporte

Si tienes problemas o preguntas:

1. Revisa la sección [Troubleshooting](#-troubleshooting)
2. Consulta la [Documentación de Laravel](https://laravel.com/docs)
3. Abre un [Issue](https://github.com/tu-usuario/clinica-salud/issues) en GitHub

---

**⭐ Si este proyecto te fue útil, considera darle una estrella en GitHub!**
