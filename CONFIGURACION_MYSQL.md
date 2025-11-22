# Configuración de MySQL en XAMPP para Laravel

## 📋 Índice
1. [Configuración del archivo .env](#configuración-del-archivo-env)
2. [Crear la base de datos en phpMyAdmin](#crear-la-base-de-datos-en-phpmyadmin)
3. [Verificar la conexión](#verificar-la-conexión)
4. [Ejecutar migraciones](#ejecutar-migraciones)
5. [Estructura de la base de datos](#estructura-de-la-base-de-datos)
6. [Solución de problemas](#solución-de-problemas)

---

## 🔧 Configuración del archivo .env

### Ubicación
El archivo `.env` se encuentra en la raíz del proyecto Laravel.

### Configuración necesaria

Abre el archivo `.env` y asegúrate de que tenga la siguiente configuración para MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clinica_salud
DB_USERNAME=root
DB_PASSWORD=
```

### Explicación de cada parámetro:

- **DB_CONNECTION**: Tipo de base de datos (`mysql` para MySQL)
- **DB_HOST**: Dirección del servidor (127.0.0.1 para localhost)
- **DB_PORT**: Puerto de MySQL (3306 es el puerto por defecto)
- **DB_DATABASE**: Nombre de la base de datos (`clinica_salud`)
- **DB_USERNAME**: Usuario de MySQL (por defecto `root` en XAMPP)
- **DB_PASSWORD**: Contraseña de MySQL (generalmente vacía en XAMPP)

### Comandos para verificar/actualizar el .env

**Ver la configuración actual de base de datos:**
```bash
Get-Content .env | Select-String -Pattern "DB_"
```

**O en Linux/Mac:**
```bash
grep "DB_" .env
```

---

## 🗄️ Crear la base de datos en phpMyAdmin

### Pasos manuales:

1. **Iniciar MySQL en XAMPP**
   - Abre el Panel de Control de XAMPP
   - Haz clic en "Start" junto a MySQL
   - Verifica que el estado cambie a "Running"

2. **Abrir phpMyAdmin**
   - Navega a: `http://localhost/phpmyadmin`
   - O desde el Panel de XAMPP, haz clic en "Admin" junto a MySQL

3. **Crear la base de datos**
   - En la barra lateral izquierda, haz clic en "Nuevo" o "New"
   - En "Nombre de la base de datos", escribe: `clinica_salud`
   - En "Intercalación", selecciona: `utf8mb4_unicode_ci`
   - Haz clic en "Crear" o "Create"

### Verificar que la base de datos existe

En phpMyAdmin, deberías ver `clinica_salud` en la lista de bases de datos del lado izquierdo.

---

## ✅ Verificar la conexión

### Método 1: Usando Artisan Tinker

```bash
php artisan tinker --execute="DB::connection()->getPdo(); echo 'Conexión exitosa';"
```

**Resultado esperado:** `Conexión exitosa`

### Método 2: Verificar estado de migraciones

```bash
php artisan migrate:status
```

**Nota:** Si es la primera vez, verás el error "Migration table not found", lo cual es normal. Esto significa que la conexión funciona pero aún no hay tablas.

### Método 3: Probar conexión directa

```bash
php artisan db:show
```

**Nota:** Puede mostrar un error relacionado con `performance_schema`, pero esto no es crítico si la conexión básica funciona.

---

## 🚀 Ejecutar migraciones

Las migraciones crean las tablas necesarias en la base de datos.

### Comando principal:

```bash
php artisan migrate
```

### Resultado esperado:

```
INFO  Preparing database.
Creating migration table ........................................................ DONE
INFO  Running migrations.
0001_01_01_000000_create_users_table ........................................... DONE
0001_01_01_000001_create_cache_table ............................................ DONE
0001_01_01_000002_create_jobs_table ............................................ DONE
```

### Verificar que las tablas se crearon:

1. Abre phpMyAdmin: `http://localhost/phpmyadmin`
2. Selecciona la base de datos `clinica_salud`
3. Deberías ver las siguientes tablas:
   - `users`
   - `password_reset_tokens`
   - `sessions`
   - `cache`
   - `cache_locks`
   - `jobs`
   - `job_batches`
   - `migrations`

### Comandos adicionales útiles:

**Ver el estado de las migraciones:**
```bash
php artisan migrate:status
```

**Reiniciar las migraciones (⚠️ CUIDADO: Elimina todas las tablas):**
```bash
php artisan migrate:fresh
```

**Reiniciar y ejecutar seeders:**
```bash
php artisan migrate:fresh --seed
```

---

## 📊 Estructura de la base de datos

### Tabla: `users`

Esta es la tabla principal donde se almacenan los usuarios registrados.

**Campos:**
- `id` - Identificador único (Primary Key, Auto Increment)
- `name` - Nombre del usuario (VARCHAR 255)
- `email` - Correo electrónico (VARCHAR 255, Único)
- `email_verified_at` - Fecha de verificación de email (TIMESTAMP, Nullable)
- `password` - Contraseña encriptada (VARCHAR 255)
- `remember_token` - Token para "Recordarme" (VARCHAR 100, Nullable)
- `created_at` - Fecha de creación (TIMESTAMP)
- `updated_at` - Fecha de actualización (TIMESTAMP)

**Ejemplo de registro:**
```sql
INSERT INTO users (name, email, password, created_at, updated_at) 
VALUES ('Juan Pérez', 'juan@example.com', '$2y$12$...', NOW(), NOW());
```

### Tabla: `password_reset_tokens`

Almacena los tokens para recuperación de contraseñas.

**Campos:**
- `email` - Correo electrónico (Primary Key)
- `token` - Token de recuperación (VARCHAR 255)
- `created_at` - Fecha de creación (TIMESTAMP, Nullable)

### Tabla: `sessions`

Almacena las sesiones activas de los usuarios.

**Campos:**
- `id` - ID de sesión (Primary Key)
- `user_id` - ID del usuario (Foreign Key a users.id, Nullable)
- `ip_address` - Dirección IP (VARCHAR 45, Nullable)
- `user_agent` - Navegador del usuario (TEXT, Nullable)
- `payload` - Datos de la sesión (LONGTEXT)
- `last_activity` - Última actividad (INTEGER, Indexed)

---

## 🔍 Solución de problemas

### Error: "SQLSTATE[HY000] [2002] No connection could be made"

**Causa:** MySQL no está corriendo en XAMPP.

**Solución:**
1. Abre el Panel de Control de XAMPP
2. Verifica que MySQL esté en estado "Running"
3. Si no está corriendo, haz clic en "Start"

### Error: "SQLSTATE[42S02]: Base table or view not found: 1146"

**Causa:** La base de datos no existe o tiene un problema con performance_schema.

**Solución:**
1. Verifica que la base de datos `clinica_salud` exista en phpMyAdmin
2. Si no existe, créala siguiendo los pasos en [Crear la base de datos](#crear-la-base-de-datos-en-phpmyadmin)
3. Si el error es sobre `performance_schema`, puedes ignorarlo si la conexión básica funciona

### Error: "Access denied for user 'root'@'localhost'"

**Causa:** La contraseña de MySQL está configurada incorrectamente.

**Solución:**
1. Verifica en el archivo `.env` que `DB_PASSWORD` esté vacío (si no configuraste contraseña)
2. Si configuraste una contraseña en MySQL, actualiza `DB_PASSWORD` en el `.env`

### Error: "Unknown database 'clinica_salud'"

**Causa:** La base de datos no existe.

**Solución:**
1. Crea la base de datos en phpMyAdmin siguiendo los pasos en [Crear la base de datos](#crear-la-base-de-datos-en-phpmyadmin)
2. Verifica que el nombre sea exactamente `clinica_salud` (sin espacios, mayúsculas/minúsculas)

### Las migraciones no se ejecutan

**Causa:** Puede haber un problema con la conexión o permisos.

**Solución:**
1. Verifica la conexión: `php artisan tinker --execute="DB::connection()->getPdo();"`
2. Verifica que el usuario `root` tenga permisos para crear tablas
3. Intenta ejecutar: `php artisan migrate:fresh` (⚠️ Esto eliminará todas las tablas existentes)

---

## 📝 Comandos de referencia rápida

```bash
# Ver configuración de BD en .env
Get-Content .env | Select-String -Pattern "DB_"

# Probar conexión
php artisan tinker --execute="DB::connection()->getPdo(); echo 'OK';"

# Ver estado de migraciones
php artisan migrate:status

# Ejecutar migraciones
php artisan migrate

# Reiniciar migraciones (elimina todo)
php artisan migrate:fresh

# Limpiar caché de configuración
php artisan config:clear

# Limpiar caché de aplicación
php artisan cache:clear
```

---

## ✅ Checklist de configuración

- [ ] MySQL está corriendo en XAMPP
- [ ] Base de datos `clinica_salud` creada en phpMyAdmin
- [ ] Archivo `.env` configurado correctamente
- [ ] Conexión verificada con `php artisan tinker`
- [ ] Migraciones ejecutadas con `php artisan migrate`
- [ ] Tablas visibles en phpMyAdmin

---

## 🎯 Funcionalidades implementadas

Una vez completada la configuración, el sistema permite:

1. **Registro de usuarios**: Los datos se guardan en la tabla `users` de MySQL
2. **Inicio de sesión**: Valida credenciales contra la base de datos
3. **Sesiones**: Las sesiones se almacenan en la tabla `sessions`
4. **Mostrar usuario**: El nombre del usuario autenticado se muestra en Main-User
5. **Cerrar sesión**: El botón "Salir" cierra la sesión correctamente

---

## 📚 Recursos adicionales

- [Documentación oficial de Laravel - Base de datos](https://laravel.com/docs/database)
- [Documentación de XAMPP](https://www.apachefriends.org/docs.html)
- [Documentación de phpMyAdmin](https://www.phpmyadmin.net/docs/)

---

**Última actualización:** Noviembre 2024
**Versión de Laravel:** 12
**Base de datos:** MySQL (XAMPP)

