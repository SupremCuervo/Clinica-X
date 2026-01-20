# Cómo Obtener Credenciales de Mailtrap - Paso a Paso

## 📋 Paso 1: Crear Cuenta (Si aún no la tienes)

1. Ve a: **https://mailtrap.io/signup**
2. Completa el formulario de registro:
   - Ingresa tu nombre
   - Ingresa tu correo electrónico
   - Crea una contraseña
   - Haz clic en **"Sign Up"** (Registrarse)
3. Revisa tu correo y confirma tu cuenta si te lo piden

---

## 🔑 Paso 2: Obtener las Credenciales SMTP

Una vez que estés dentro de tu cuenta de Mailtrap, sigue estos pasos:

### Opción A: Desde el Dashboard Principal

1. **Inicia sesión** en Mailtrap: https://mailtrap.io/login

2. En la pantalla principal (Dashboard), busca la sección **"Email Testing"** o **"Inboxes"**
   - Puede estar en el menú lateral izquierdo
   - O puede estar en el centro de la pantalla

3. Haz clic en **"Inboxes"** o **"Email Testing" > "Inboxes"**

4. Verás una lista de "Inboxes". Si es tu primera vez, verás uno llamado:
   - **"My Inbox"** o
   - **"Demo Inbox"** o
   - Un inbox con tu nombre

5. **Haz clic** en ese inbox (el que aparece por defecto)

6. Dentro del inbox, busca una pestaña o sección que diga:
   - **"SMTP Settings"** o
   - **"Integrations"** o
   - **"Setup Instructions"**

7. Haz clic en **"SMTP Settings"**

8. Verás un dropdown o selector que dice algo como:
   - **"Select Integration"** o
   - **"Choose your email framework"**

9. **Selecciona "Laravel"** del dropdown

10. Aparecerán las credenciales. Verás algo como:

    ```
    Host: smtp.mailtrap.io
    Port: 2525
    Username: a1b2c3d4e5f6g7
    Password: h8i9j0k1l2m3n4
    ```

11. **Copia** el **Username** y el **Password**
    - El Username es una cadena larga de letras y números
    - El Password es otra cadena larga de letras y números
    - NO tienen espacios entre ellos

### Opción B: Desde el Menú Lateral

1. En el menú lateral izquierdo de Mailtrap, busca:
   - **"Email Testing"** → **"Inboxes"**

2. Haz clic en **"Inboxes"**

3. Selecciona el inbox que quieras usar (generalmente el primero)

4. En la parte superior o lateral del inbox, verás varias pestañas:
   - **"Messages"** (donde aparecen los correos)
   - **"SMTP Settings"** ← Haz clic aquí
   - **"Settings"**
   - **"Team"**

5. Haz clic en **"SMTP Settings"**

6. Selecciona **"Laravel"** en el dropdown

7. Copia el **Username** y **Password** que aparecen

---

## 📝 Paso 3: Anotar las Credenciales

Las credenciales que necesitas son:

```
MAIL_USERNAME=a1b2c3d4e5f6g7    ← Esto es el Username
MAIL_PASSWORD=h8i9j0k1l2m3n4    ← Esto es el Password
```

**⚠️ IMPORTANTE:**
- El Username es una sola cadena sin espacios
- El Password es una sola cadena sin espacios
- Son diferentes entre sí
- Cada usuario de Mailtrap tiene credenciales únicas

---

## 🖼️ Referencia Visual

En Mailtrap, la pantalla de SMTP Settings se ve así:

```
┌─────────────────────────────────────────┐
│  SMTP Settings                          │
├─────────────────────────────────────────┤
│  Select Integration: [Laravel ▼]        │
│                                         │
│  Host:     smtp.mailtrap.io            │
│  Port:     2525                         │
│  Username: a1b2c3d4e5f6g7              │
│  Password: h8i9j0k1l2m3n4              │
│                                         │
│  [Copy] [Show Password]                 │
└─────────────────────────────────────────┘
```

---

## ✅ Verificar que tienes las Credenciales Correctas

Las credenciales deben verse así:

- ✅ **Username:** Una cadena de aproximadamente 16-20 caracteres (letras y números)
- ✅ **Password:** Una cadena de aproximadamente 16-20 caracteres (letras y números)
- ❌ **NO debe tener espacios**
- ❌ **NO debe tener guiones o símbolos especiales**

Ejemplos CORRECTOS:
```
Username: a1b2c3d4e5f6g7h8
Password: i9j0k1l2m3n4o5p6
```

Ejemplos INCORRECTOS:
```
Username: a1b2 c3d4 e5f6    ← Tiene espacios
Password: a1b2-c3d4-e5f6    ← Tiene guiones
```

---

## 🆘 Si no encuentras las Credenciales

1. **Verifica que estés en "Email Testing"** y no en "Email API" o "Email Sending"
2. **Asegúrate de tener un Inbox creado** - Si no tienes uno, crea uno nuevo
3. **Busca en "Settings"** o "Configuration" del inbox
4. **Intenta crear un nuevo inbox** si el actual no muestra las credenciales

---

## 📚 Recursos Adicionales

- Documentación oficial de Mailtrap: https://mailtrap.io/docs/
- Guía de integración Laravel: https://mailtrap.io/blog/laravel-send-email/

