# Configuración de Gmail para Envío de Correos

Esta guía te ayudará a configurar Gmail SMTP para que tu aplicación Laravel pueda enviar correos electrónicos.

## 📋 Requisitos Previos

- Una cuenta de Gmail
- Acceso a la configuración de tu cuenta de Google
- Acceso al archivo `.env` de tu proyecto Laravel

## 🔐 Paso 1: Obtener Contraseña de Aplicación de Gmail

Para que Laravel pueda enviar correos a través de Gmail, necesitas crear una **Contraseña de Aplicación** (App Password) en lugar de usar tu contraseña normal.

### Opción A: Si tienes Verificación en 2 Pasos activada

1. Ve a tu cuenta de Google: https://myaccount.google.com/
2. En el menú lateral, haz clic en **Seguridad**
3. En "Acceso a Google", busca **Verificación en 2 pasos** y asegúrate de que esté activada
4. Desplázate hacia abajo y busca **Contraseñas de aplicaciones**
5. Si no ves esta opción, primero debes activar la Verificación en 2 pasos
6. Selecciona **Aplicación**: "Correo"
7. Selecciona **Dispositivo**: "Otro (nombre personalizado)"
8. Escribe: "Laravel Clínica Salud"
9. Haz clic en **Generar**
10. **Copia la contraseña de 16 caracteres** que aparece (la necesitarás en el siguiente paso)

### Opción B: Si NO tienes Verificación en 2 Pasos

1. Ve a tu cuenta de Google: https://myaccount.google.com/
2. En el menú lateral, haz clic en **Seguridad**
3. Activa la **Verificación en 2 pasos** (es obligatorio para generar contraseñas de aplicación)
4. Sigue los pasos de la Opción A

## ⚙️ Paso 2: Configurar el Archivo .env

Abre el archivo `.env` en la raíz de tu proyecto y agrega o modifica las siguientes líneas:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=tu-email@gmail.com
MAIL_PASSWORD=tu-contraseña-de-aplicacion-16-caracteres
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=tu-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

### Ejemplo de configuración:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=clinica.salud@gmail.com
MAIL_PASSWORD=abcd efgh ijkl mnop
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=clinica.salud@gmail.com
MAIL_FROM_NAME="Clínica Salud"
```

**⚠️ IMPORTANTE:**
- Reemplaza `tu-email@gmail.com` con tu dirección de Gmail real
- Reemplaza `tu-contraseña-de-aplicacion-16-caracteres` con la contraseña de aplicación que generaste (sin espacios)
- Si la contraseña tiene espacios, quítalos o escríbela sin espacios

## 🧪 Paso 3: Probar la Configuración

### Opción 1: Probar desde la aplicación

1. Intenta solicitar un código de recuperación de contraseña
2. Revisa tu bandeja de entrada (y spam) del correo configurado

### Opción 2: Probar con Tinker

Ejecuta en la terminal:

```bash
php artisan tinker
```

Luego ejecuta:

```php
use Illuminate\Support\Facades\Mail;
use App\Mail\PasswordResetCodeMail;

Mail::to('tu-email-de-prueba@gmail.com')->send(new PasswordResetCodeMail('123456'));
```

### Opción 3: Verificar logs

Si hay errores, revisa el archivo de logs:

```bash
tail -f storage/logs/laravel.log
```

## 🔍 Solución de Problemas

### Error: "Authentication failed"

- Verifica que la contraseña de aplicación sea correcta (sin espacios)
- Asegúrate de que la Verificación en 2 pasos esté activada
- Verifica que `MAIL_USERNAME` sea tu correo completo de Gmail

### Error: "Connection timeout"

- Verifica que el puerto sea `587` (TLS) o `465` (SSL)
- Si usas `465`, cambia `MAIL_ENCRYPTION` a `ssl`
- Verifica tu conexión a internet

### Los correos no llegan

- Revisa la carpeta de **Spam/Correo no deseado**
- Verifica que `MAIL_FROM_ADDRESS` sea el mismo que `MAIL_USERNAME`
- Revisa los logs en `storage/logs/laravel.log`

### Error: "Less secure app access"

Si ves este error, significa que necesitas usar una Contraseña de Aplicación (App Password) en lugar de tu contraseña normal. Sigue el Paso 1.

## 📝 Configuración Alternativa: Gmail con SSL

Si el puerto 587 no funciona, puedes usar SSL en el puerto 465:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=465
MAIL_USERNAME=tu-email@gmail.com
MAIL_PASSWORD=tu-contraseña-de-aplicacion
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS=tu-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

## 🔒 Seguridad

- **NUNCA** subas el archivo `.env` a Git
- La contraseña de aplicación es específica para esta aplicación
- Si sospechas que está comprometida, revócala y genera una nueva
- Para revocar: Ve a tu cuenta de Google > Seguridad > Contraseñas de aplicaciones

## 📚 Recursos Adicionales

- [Documentación de Laravel Mail](https://laravel.com/docs/mail)
- [Ayuda de Google sobre Contraseñas de Aplicación](https://support.google.com/accounts/answer/185833)

