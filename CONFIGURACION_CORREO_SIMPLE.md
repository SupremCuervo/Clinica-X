# Configuración Simple de Correo

Guía simple para recibir códigos de recuperación de contraseña en tu Gmail.

## 🎯 Opción Más Simple: Mailtrap (Para Pruebas)

**Esta es la opción más fácil y no requiere configurar Gmail.**

### Paso 1: Crear cuenta en Mailtrap (2 minutos)

1. Ve a: https://mailtrap.io/signup
2. Regístrate con tu correo (es gratis)
3. Una vez dentro, ve a **Email Testing** > **Inboxes**
4. Selecciona el inbox por defecto
5. Haz clic en **SMTP Settings**
6. Selecciona **Laravel** en el dropdown
7. **Copia el Username y Password** que aparecen

### Paso 2: Configurar .env

Abre tu archivo `.env` y agrega estas líneas (reemplaza con tus credenciales de Mailtrap):

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=tu-username-de-mailtrap
MAIL_PASSWORD=tu-password-de-mailtrap
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@clinicasalud.com
MAIL_FROM_NAME="Clínica Salud"
```

### Paso 3: Limpiar caché

```bash
php artisan config:clear
```

### Paso 4: Probar

1. Ve a tu aplicación y solicita un código de recuperación
2. Ve a Mailtrap > Inboxes
3. Verás el correo con el código allí

**✅ Ventaja:** No necesitas configurar nada de Gmail, solo copiar y pegar.

---

## 🎯 Opción 2: Gmail Directo (Si quieres recibir en tu Gmail real)

### Configuración Simple en .env

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=tu-email@gmail.com
MAIL_PASSWORD=tu-contraseña-de-gmail
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=tu-email@gmail.com
MAIL_FROM_NAME="Clínica Salud"
```

**⚠️ Nota:** Gmail puede bloquear esto si tienes verificación en 2 pasos. Si no funciona, usa Mailtrap (Opción 1).

### Limpiar caché

```bash
php artisan config:clear
```

---

## 🧪 Cómo Probar que Funciona

### Método 1: Desde la aplicación

1. Ve a: `/password/reset`
2. Ingresa tu correo
3. Revisa tu correo (o Mailtrap si usas esa opción)

### Método 2: Comando rápido

```bash
php artisan tinker
```

Luego ejecuta:

```php
use Illuminate\Support\Facades\Mail;
use App\Mail\PasswordResetCodeMail;

Mail::to('tu-email@gmail.com')->send(new PasswordResetCodeMail('123456'));
```

---

## ❓ ¿Cuál Opción Elegir?

- **Para probar rápido:** Usa **Mailtrap** (Opción 1) - Es lo más simple
- **Para recibir en Gmail real:** Usa **Opción 2** (puede requerir configuración adicional)

---

## 🔍 Verificar que está Configurado

Ejecuta:

```bash
php artisan tinker
```

Y luego:

```php
config('mail.mailers.smtp')
```

Esto te mostrará tu configuración actual.
