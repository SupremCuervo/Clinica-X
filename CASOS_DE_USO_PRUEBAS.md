# Casos de Uso para Pruebas del Sistema

Este documento describe los casos de uso que deben probarse para validar el funcionamiento correcto del sistema de gestión de pacientes.

---

## 1. AUTENTICACIÓN Y REGISTRO

### 1.1. Registro de Usuario
**Objetivo**: Verificar que un nuevo usuario pueda registrarse en el sistema.

**Pasos**:
1. Acceder a la página de registro
2. Completar el formulario con:
   - Nombre completo
   - Email válido
   - Contraseña (mínimo 8 caracteres)
   - Confirmar contraseña
3. Enviar el formulario

**Resultado Esperado**:
- Usuario registrado exitosamente
- Redirección a la página de inicio de sesión
- Email de verificación enviado (si aplica)

**Casos Adicionales**:
- Intentar registrar con email duplicado → Debe mostrar error
- Intentar registrar con contraseñas que no coinciden → Debe mostrar error
- Intentar registrar con datos inválidos → Debe mostrar errores de validación

---

### 1.2. Inicio de Sesión
**Objetivo**: Verificar que los usuarios puedan iniciar sesión correctamente.

**Pasos**:
1. Acceder a la página de inicio de sesión
2. Ingresar email y contraseña válidos
3. Hacer clic en "Iniciar Sesión"

**Resultado Esperado**:
- Inicio de sesión exitoso
- Redirección a la página principal según el rol del usuario

**Casos Adicionales**:
- Credenciales incorrectas → Debe mostrar error
- Usuario inactivo → Debe mostrar mensaje apropiado
- Intentar acceder sin autenticación → Debe redirigir al login

---

### 1.3. Cerrar Sesión
**Objetivo**: Verificar que los usuarios puedan cerrar sesión correctamente.

**Pasos**:
1. Estar autenticado en el sistema
2. Hacer clic en el botón de cerrar sesión

**Resultado Esperado**:
- Sesión cerrada exitosamente
- Redirección a la página de inicio de sesión
- No se puede acceder a rutas protegidas sin volver a autenticarse

---

## 2. ROL: VISITANTE

### 2.1. Ver Perfil Personal
**Objetivo**: Verificar que el visitante pueda ver y editar su perfil.

**Pasos**:
1. Iniciar sesión como visitante
2. Acceder a "Personal" → "Perfil"
3. Verificar que se muestre la información del perfil

**Resultado Esperado**:
- Se muestra la información del usuario (nombre, email, teléfono, foto)
- Se pueden editar los datos del perfil
- Los cambios se guardan correctamente

---

### 2.2. Ver Pacientes Guardados
**Objetivo**: Verificar que el visitante pueda ver la lista de pacientes guardados.

**Pasos**:
1. Iniciar sesión como visitante
2. Acceder a "Personal" → "Pacientes"
3. Verificar que se muestre la tabla de pacientes guardados

**Resultado Esperado**:
- Se muestra la tabla con los pacientes guardados
- Se muestran columnas: ID, Nombre, Responsable, Tratamiento, Historial, Acciones
- Si no hay pacientes guardados, se muestra mensaje apropiado

---

### 2.3. Ver Información Completa de un Paciente
**Objetivo**: Verificar que el visitante pueda ver toda la información de un paciente guardado.

**Pasos**:
1. Iniciar sesión como visitante
2. Acceder a "Personal" → "Pacientes"
3. Hacer clic en el botón "Ver" de un paciente
4. Verificar que se abra un modal con toda la información

**Resultado Esperado**:
- Se abre un modal con la información completa del paciente
- Se muestran las siguientes secciones:
  - **Datos Personales**: Código, Nombre, Edad, Sexo, Estado, Nacionalidad, Estado Civil, Ocupación, Religión, Domicilio, Teléfono, Tipo de Ingreso, Fecha de Ingreso, Fecha de Alta
  - **Datos del Responsable o Tutor Legal**: Nombre, Parentesco, Correo, Teléfono, Domicilio
  - **Historia Clínica**: Motivo de Ingreso, Enfermedades Crónicas, Cirugías Previas, Alergias, Medicamentos Actuales, Antecedentes Psiquiátricos, Enfermedades Familiares
  - **Tratamiento**: Nombre, Diagnóstico, Descripción, Fechas, Estado
  - **Historial Médico**: Consultas realizadas con fecha, especialista y descripción
- Se puede cerrar el modal correctamente

**Casos Adicionales**:
- Paciente sin tratamiento → Debe mostrar "No hay tratamiento asignado"
- Paciente sin historial médico → Debe mostrar "No hay historial médico registrado"
- Paciente sin responsable → Debe mostrar "N/A" en los campos correspondientes

---

### 2.4. Eliminar Paciente de la Lista Guardada
**Objetivo**: Verificar que el visitante pueda eliminar un paciente de su lista guardada.

**Pasos**:
1. Iniciar sesión como visitante
2. Acceder a "Personal" → "Pacientes"
3. Hacer clic en el botón "Eliminar" de un paciente
4. Confirmar la eliminación

**Resultado Esperado**:
- Se muestra un diálogo de confirmación
- Al confirmar, el paciente se elimina de la lista guardada
- El paciente ya no aparece en la tabla
- El paciente NO se elimina del sistema, solo de la lista del visitante

---

### 2.5. Descargar Información de un Paciente
**Objetivo**: Verificar que el visitante pueda descargar la información de un paciente en PDF.

**Pasos**:
1. Iniciar sesión como visitante
2. Acceder a "Personal" → "Pacientes"
3. Hacer clic en el botón "Descargar" de un paciente

**Resultado Esperado**:
- Se genera y descarga un archivo PDF con la información del paciente
- El PDF contiene toda la información relevante del paciente

---

### 2.6. Consultar Pacientes
**Objetivo**: Verificar que el visitante pueda buscar y consultar pacientes disponibles.

**Pasos**:
1. Iniciar sesión como visitante
2. Acceder a "Consultar" → "Pacientes"
3. Usar el buscador para encontrar pacientes por nombre o ID
4. Verificar los resultados de búsqueda

**Resultado Esperado**:
- Se muestra un campo de búsqueda
- Los resultados se filtran según la búsqueda
- Se muestra información básica de cada paciente encontrado
- Se puede guardar un paciente desde los resultados

**Casos Adicionales**:
- Búsqueda sin resultados → Debe mostrar mensaje apropiado
- Búsqueda con caracteres especiales → Debe manejar correctamente
- Búsqueda vacía → Debe mostrar todos los pacientes o mensaje apropiado

---

### 2.7. Guardar Paciente desde Consulta
**Objetivo**: Verificar que el visitante pueda guardar un paciente desde la consulta.

**Pasos**:
1. Iniciar sesión como visitante
2. Acceder a "Consultar" → "Pacientes"
3. Buscar un paciente
4. Hacer clic en el botón para guardar el paciente

**Resultado Esperado**:
- El paciente se guarda en la lista del visitante
- Se muestra mensaje de confirmación
- El paciente aparece en "Personal" → "Pacientes"

**Casos Adicionales**:
- Intentar guardar un paciente ya guardado → Debe mostrar mensaje apropiado o no permitir duplicados

---

### 2.8. Consultar Terapeutas
**Objetivo**: Verificar que el visitante pueda buscar y consultar terapeutas disponibles.

**Pasos**:
1. Iniciar sesión como visitante
2. Acceder a "Consultar" → "Terapeutas"
3. Usar el buscador para encontrar terapeutas por nombre
4. Verificar los resultados de búsqueda

**Resultado Esperado**:
- Se muestra un campo de búsqueda
- Los resultados se filtran según la búsqueda
- Se muestra información de cada terapeuta encontrado

---

### 2.9. Ver Transparencia
**Objetivo**: Verificar que el visitante pueda ver la información de transparencia.

**Pasos**:
1. Iniciar sesión como visitante
2. Acceder a "Transparencia"
3. Navegar entre las pestañas disponibles (Información, Tratamientos)

**Resultado Esperado**:
- Se muestra la información de transparencia
- Se pueden ver diferentes secciones según las pestañas
- La información se muestra correctamente formateada

---

### 2.10. Ver Terapias Disponibles
**Objetivo**: Verificar que el visitante pueda ver las terapias disponibles.

**Pasos**:
1. Iniciar sesión como visitante
2. Acceder a "Terapias"

**Resultado Esperado**:
- Se muestra la lista de terapias disponibles
- Se muestra información de cada terapia (nombre, descripción, etc.)

---

### 2.11. Contacto
**Objetivo**: Verificar que el visitante pueda acceder a la información de contacto.

**Pasos**:
1. Iniciar sesión como visitante
2. Acceder a "Contacto"
3. Verificar las opciones de contacto disponibles

**Resultado Esperado**:
- Se muestra información de contacto (administrador, terapeuta)
- Se pueden ver diferentes opciones según las pestañas

---

### 2.12. Ayuda
**Objetivo**: Verificar que el visitante pueda acceder a la sección de ayuda.

**Pasos**:
1. Iniciar sesión como visitante
2. Acceder a "Ayuda"

**Resultado Esperado**:
- Se muestra información de ayuda y guías de uso
- La información es clara y útil

---

## 3. ROL: TERAPEUTA

### 3.1. Ver Perfil Personal
**Objetivo**: Verificar que el terapeuta pueda ver y editar su perfil.

**Pasos**:
1. Iniciar sesión como terapeuta
2. Acceder a "Personal" → "Perfil"
3. Verificar que se muestre la información del perfil profesional

**Resultado Esperado**:
- Se muestra la información del terapeuta (datos personales y profesionales)
- Se pueden editar los datos del perfil
- Los cambios se guardan correctamente

---

### 3.2. Ver Lista de Pacientes Activos
**Objetivo**: Verificar que el terapeuta pueda ver sus pacientes activos.

**Pasos**:
1. Iniciar sesión como terapeuta
2. Acceder a "Pacientes"
3. Verificar que se muestre la tabla de pacientes activos

**Resultado Esperado**:
- Se muestra la tabla con los pacientes activos asignados al terapeuta
- Se muestran columnas: ID, Nombre, Diagnóstico, Tratamiento, Historial, Acciones
- Si no hay pacientes, se muestra mensaje apropiado

---

### 3.3. Ver Información Completa de un Paciente (Terapeuta)
**Objetivo**: Verificar que el terapeuta pueda ver toda la información de un paciente.

**Pasos**:
1. Iniciar sesión como terapeuta
2. Acceder a "Pacientes"
3. Hacer clic en el botón "Ver" de un paciente

**Resultado Esperado**:
- Se muestra la información completa del paciente (similar al visitante)
- Se muestra botón para editar el paciente
- Se muestra botón para regresar a la lista

---

### 3.4. Crear Nuevo Paciente
**Objetivo**: Verificar que el terapeuta pueda crear un nuevo paciente.

**Pasos**:
1. Iniciar sesión como terapeuta
2. Acceder a "Pacientes"
3. Hacer clic en "Crear Nuevo Paciente" o botón similar
4. Completar el formulario con:
   - Datos personales (nombre, edad, sexo, etc.)
   - Datos de contacto (dirección, teléfono)
   - Información médica relevante
5. Guardar el paciente

**Resultado Esperado**:
- Se muestra el formulario de creación
- Se validan los campos requeridos
- El paciente se crea exitosamente
- Se redirige a la lista de pacientes o a la vista del paciente creado

**Casos Adicionales**:
- Formulario incompleto → Debe mostrar errores de validación
- Datos inválidos → Debe mostrar mensajes de error apropiados

---

### 3.5. Editar Paciente
**Objetivo**: Verificar que el terapeuta pueda editar la información de un paciente.

**Pasos**:
1. Iniciar sesión como terapeuta
2. Acceder a "Pacientes"
3. Hacer clic en "Ver" de un paciente
4. Hacer clic en "Editar"
5. Modificar los datos necesarios
6. Guardar los cambios

**Resultado Esperado**:
- Se muestra el formulario de edición con los datos actuales
- Los cambios se guardan correctamente
- Se muestra mensaje de confirmación
- Los cambios se reflejan en la vista del paciente

---

### 3.6. Dar de Baja a un Paciente
**Objetivo**: Verificar que el terapeuta pueda dar de baja a un paciente.

**Pasos**:
1. Iniciar sesión como terapeuta
2. Acceder a "Pacientes"
3. Hacer clic en el botón "Baja" de un paciente
4. Confirmar la acción

**Resultado Esperado**:
- Se muestra diálogo de confirmación
- El paciente cambia su estado a "inactivo" o "discharged"
- El paciente ya no aparece en la lista de activos
- El paciente aparece en la lista de inactivos

---

### 3.7. Ver Pacientes Inactivos
**Objetivo**: Verificar que el terapeuta pueda ver la lista de pacientes inactivos.

**Pasos**:
1. Iniciar sesión como terapeuta
2. Acceder a "Pacientes Inactivos" o sección similar
3. Verificar que se muestre la lista

**Resultado Esperado**:
- Se muestra la tabla con los pacientes inactivos
- Se puede activar un paciente nuevamente si es necesario

---

### 3.8. Activar Paciente
**Objetivo**: Verificar que el terapeuta pueda reactivar un paciente inactivo.

**Pasos**:
1. Iniciar sesión como terapeuta
2. Acceder a "Pacientes Inactivos"
3. Hacer clic en el botón para activar un paciente

**Resultado Esperado**:
- El paciente cambia su estado a "activo"
- El paciente aparece en la lista de activos

---

### 3.9. Descargar Información de un Paciente (Terapeuta)
**Objetivo**: Verificar que el terapeuta pueda descargar la información de un paciente.

**Pasos**:
1. Iniciar sesión como terapeuta
2. Acceder a "Pacientes"
3. Hacer clic en el botón "Descargar" de un paciente

**Resultado Esperado**:
- Se genera y descarga un archivo PDF con la información del paciente

---

### 3.10. Descargar Lista de Pacientes
**Objetivo**: Verificar que el terapeuta pueda descargar la lista completa de pacientes.

**Pasos**:
1. Iniciar sesión como terapeuta
2. Acceder a "Pacientes"
3. Hacer clic en "Descargar Lista actual" o botón similar

**Resultado Esperado**:
- Se genera y descarga un archivo PDF con la lista de pacientes

---

### 3.11. Buscar Pacientes
**Objetivo**: Verificar que el terapeuta pueda buscar pacientes en la lista.

**Pasos**:
1. Iniciar sesión como terapeuta
2. Acceder a "Pacientes"
3. Usar el campo de búsqueda para filtrar pacientes

**Resultado Esperado**:
- Los resultados se filtran según la búsqueda
- La búsqueda funciona en tiempo real o al presionar Enter

---

## 4. ROL: ADMINISTRADOR

### 4.1. Ver Perfil Personal
**Objetivo**: Verificar que el administrador pueda ver y editar su perfil.

**Pasos**:
1. Iniciar sesión como administrador
2. Acceder a "Personal" → "Perfil"
3. Verificar que se muestre la información del perfil

**Resultado Esperado**:
- Se muestra la información del administrador
- Se pueden editar los datos del perfil

---

### 4.2. Ver Lista de Usuarios
**Objetivo**: Verificar que el administrador pueda ver la lista de usuarios del sistema.

**Pasos**:
1. Iniciar sesión como administrador
2. Acceder a "Usuarios"
3. Verificar que se muestre la tabla de usuarios

**Resultado Esperado**:
- Se muestra la tabla con todos los usuarios
- Se muestran columnas: ID, Usuario, Rol, Estado, Acciones
- Se pueden filtrar usuarios por rol o estado

---

### 4.3. Ver Información de un Usuario
**Objetivo**: Verificar que el administrador pueda ver la información completa de un usuario.

**Pasos**:
1. Iniciar sesión como administrador
2. Acceder a "Usuarios"
3. Hacer clic en el botón "Ver" de un usuario

**Resultado Esperado**:
- Se muestra la información completa del usuario
- Se muestran los datos personales y del rol correspondiente

---

### 4.4. Editar Usuario
**Objetivo**: Verificar que el administrador pueda editar la información de un usuario.

**Pasos**:
1. Iniciar sesión como administrador
2. Acceder a "Usuarios"
3. Hacer clic en "Ver" de un usuario
4. Hacer clic en "Editar"
5. Modificar los datos necesarios
6. Guardar los cambios

**Resultado Esperado**:
- Se muestra el formulario de edición
- Los cambios se guardan correctamente
- Los cambios se reflejan en la vista del usuario

---

### 4.5. Cambiar Rol de un Usuario
**Objetivo**: Verificar que el administrador pueda cambiar el rol de un usuario.

**Pasos**:
1. Iniciar sesión como administrador
2. Acceder a "Usuarios"
3. Hacer clic en "Cambiar Rol" de un usuario
4. Seleccionar el nuevo rol
5. Confirmar el cambio

**Resultado Esperado**:
- Se muestra un diálogo o formulario para cambiar el rol
- El rol se cambia exitosamente
- El usuario tiene acceso a las funcionalidades del nuevo rol

**Casos Adicionales**:
- Cambiar rol de administrador → Debe tener validaciones de seguridad
- Cambiar rol requiere confirmación adicional

---

### 4.6. Activar/Desactivar Usuario
**Objetivo**: Verificar que el administrador pueda activar o desactivar usuarios.

**Pasos**:
1. Iniciar sesión como administrador
2. Acceder a "Usuarios"
3. Hacer clic en "Activar" o "Desactivar" de un usuario
4. Confirmar la acción

**Resultado Esperado**:
- El estado del usuario cambia correctamente
- Los usuarios inactivos no pueden iniciar sesión
- El estado se refleja en la tabla de usuarios

---

### 4.7. Descargar Información de un Usuario
**Objetivo**: Verificar que el administrador pueda descargar la información de un usuario.

**Pasos**:
1. Iniciar sesión como administrador
2. Acceder a "Usuarios"
3. Hacer clic en "Descargar" de un usuario

**Resultado Esperado**:
- Se genera y descarga un archivo PDF con la información del usuario

---

### 4.8. Descargar Lista de Usuarios
**Objetivo**: Verificar que el administrador pueda descargar la lista completa de usuarios.

**Pasos**:
1. Iniciar sesión como administrador
2. Acceder a "Usuarios"
3. Hacer clic en "Descargar Lista" o botón similar

**Resultado Esperado**:
- Se genera y descarga un archivo PDF con la lista de usuarios

---

### 4.9. Gestionar Transparencia
**Objetivo**: Verificar que el administrador pueda gestionar la información de transparencia.

**Pasos**:
1. Iniciar sesión como administrador
2. Acceder a "Transparencia"
3. Crear, editar o eliminar contenido de transparencia

**Resultado Esperado**:
- Se pueden crear nuevos contenidos
- Se pueden editar contenidos existentes
- Se pueden eliminar contenidos
- Los cambios se reflejan en la vista pública

---

### 4.10. Gestionar Terapias
**Objetivo**: Verificar que el administrador pueda gestionar las terapias disponibles.

**Pasos**:
1. Iniciar sesión como administrador
2. Acceder a "Terapias"
3. Crear, editar o eliminar terapias

**Resultado Esperado**:
- Se pueden crear nuevas terapias
- Se pueden editar terapias existentes
- Se pueden eliminar terapias
- Los cambios se reflejan en la vista pública

---

### 4.11. Ver Registro de Actividad
**Objetivo**: Verificar que el administrador pueda ver el registro de actividad del sistema.

**Pasos**:
1. Iniciar sesión como administrador
2. Acceder a "Actividad" o "Log de Actividad"
3. Verificar que se muestre el registro

**Resultado Esperado**:
- Se muestra el registro de actividades del sistema
- Se pueden filtrar actividades por usuario, fecha, tipo de acción
- El registro muestra información relevante de cada acción

---

## 5. CASOS DE USO TRANSVERSALES

### 5.1. Navegación entre Secciones
**Objetivo**: Verificar que la navegación entre secciones funcione correctamente.

**Pasos**:
1. Iniciar sesión con cualquier rol
2. Navegar entre las diferentes secciones del menú
3. Verificar que cada sección carga correctamente

**Resultado Esperado**:
- La navegación es fluida y rápida
- No se pierde la sesión al navegar
- Las secciones cargan correctamente según el rol del usuario

---

### 5.2. Responsive Design
**Objetivo**: Verificar que el sistema sea responsive en diferentes dispositivos.

**Pasos**:
1. Acceder al sistema desde diferentes dispositivos (desktop, tablet, móvil)
2. Verificar que la interfaz se adapte correctamente

**Resultado Esperado**:
- La interfaz se adapta correctamente a diferentes tamaños de pantalla
- Los elementos son accesibles y usables en todos los dispositivos
- Las tablas y formularios se muestran correctamente

---

### 5.3. Validación de Permisos
**Objetivo**: Verificar que los usuarios solo puedan acceder a las funcionalidades de su rol.

**Pasos**:
1. Intentar acceder a rutas de otros roles directamente (escribiendo la URL)
2. Verificar que se muestre error 403 o redirección apropiada

**Resultado Esperado**:
- Los visitantes no pueden acceder a rutas de terapeuta o administrador
- Los terapeutas no pueden acceder a rutas de administrador
- Se muestran mensajes de error apropiados

---

### 5.4. Manejo de Errores
**Objetivo**: Verificar que el sistema maneje errores correctamente.

**Pasos**:
1. Intentar realizar acciones que generen errores (datos inválidos, recursos no encontrados, etc.)
2. Verificar que se muestren mensajes de error apropiados

**Resultado Esperado**:
- Se muestran mensajes de error claros y útiles
- Los errores no rompen la interfaz
- Se pueden recuperar de los errores fácilmente

---

### 5.5. Búsqueda y Filtrado
**Objetivo**: Verificar que las funcionalidades de búsqueda y filtrado funcionen correctamente.

**Pasos**:
1. Usar los campos de búsqueda en diferentes secciones
2. Verificar que los resultados se filtren correctamente

**Resultado Esperado**:
- La búsqueda funciona correctamente
- Los resultados son relevantes
- Se manejan correctamente búsquedas sin resultados

---

## 6. CASOS DE USO ESPECÍFICOS DE LA FUNCIONALIDAD RECIÉN IMPLEMENTADA

### 6.1. Ver Información Completa del Paciente (Visitante)
**Objetivo**: Verificar que el visitante pueda ver TODA la información de un paciente guardado.

**Pasos**:
1. Iniciar sesión como visitante
2. Acceder a "Personal" → "Pacientes"
3. Verificar que haya al menos un paciente guardado
4. Hacer clic en el botón "Ver" de un paciente
5. Verificar que se abra un modal con toda la información

**Información que DEBE mostrarse**:

**Datos Personales**:
- ✓ Código del paciente
- ✓ Nombre completo
- ✓ Edad
- ✓ Sexo (Masculino/Femenino/Otro)
- ✓ Estado (Activo/Inactivo/Alta)
- ✓ Nacionalidad
- ✓ Estado Civil
- ✓ Ocupación
- ✓ Religión
- ✓ Domicilio
- ✓ Teléfono
- ✓ Tipo de Ingreso (Voluntario/Involuntario)
- ✓ Fecha de Ingreso
- ✓ Fecha de Alta

**Datos del Responsable o Tutor Legal**:
- ✓ Nombre del responsable
- ✓ Parentesco
- ✓ Correo electrónico
- ✓ Teléfono
- ✓ Domicilio

**Historia Clínica** (si existe):
- ✓ Motivo de Ingreso
- ✓ Enfermedades Crónicas
- ✓ Cirugías Previas
- ✓ Alergias
- ✓ Medicamentos Actuales
- ✓ Antecedentes Psiquiátricos
- ✓ Enfermedades Familiares

**Tratamiento** (si existe):
- ✓ Nombre del Tratamiento
- ✓ Diagnóstico
- ✓ Descripción
- ✓ Fecha de Inicio
- ✓ Fecha de Fin
- ✓ Estado del Tratamiento

**Historial Médico** (si existe):
- ✓ Fecha de cada consulta
- ✓ Especialista que realizó la consulta
- ✓ Tipo de consulta
- ✓ Descripción de la consulta

**Resultado Esperado**:
- El modal se abre correctamente
- TODA la información se muestra organizada en secciones
- Si algún dato no existe, se muestra "N/A" o mensaje apropiado
- El modal se puede cerrar correctamente
- El diseño es claro y legible

**Casos Adicionales**:
- Paciente sin tratamiento → Debe mostrar "No hay tratamiento asignado"
- Paciente sin historial médico → Debe mostrar "No hay historial médico registrado"
- Paciente sin responsable → Debe mostrar "N/A" en los campos correspondientes
- Paciente sin historia clínica → Debe mostrar "N/A" en los campos correspondientes

---

## 7. CHECKLIST DE PRUEBAS

### Pruebas de Funcionalidad
- [ ] Registro de usuarios
- [ ] Inicio y cierre de sesión
- [ ] Navegación entre secciones
- [ ] Ver perfil personal (todos los roles)
- [ ] Ver pacientes guardados (visitante)
- [ ] Ver información completa del paciente (visitante) ⭐ **NUEVO**
- [ ] Eliminar paciente de lista guardada (visitante)
- [ ] Descargar información de paciente (visitante)
- [ ] Consultar pacientes (visitante)
- [ ] Guardar paciente desde consulta (visitante)
- [ ] Consultar terapeutas (visitante)
- [ ] Ver transparencia (visitante)
- [ ] Ver terapias (visitante)
- [ ] Contacto (visitante)
- [ ] Ayuda (visitante)
- [ ] Ver pacientes activos (terapeuta)
- [ ] Ver información completa del paciente (terapeuta)
- [ ] Crear paciente (terapeuta)
- [ ] Editar paciente (terapeuta)
- [ ] Dar de baja paciente (terapeuta)
- [ ] Ver pacientes inactivos (terapeuta)
- [ ] Activar paciente (terapeuta)
- [ ] Descargar información de paciente (terapeuta)
- [ ] Descargar lista de pacientes (terapeuta)
- [ ] Buscar pacientes (terapeuta)
- [ ] Ver lista de usuarios (administrador)
- [ ] Ver información de usuario (administrador)
- [ ] Editar usuario (administrador)
- [ ] Cambiar rol de usuario (administrador)
- [ ] Activar/Desactivar usuario (administrador)
- [ ] Descargar información de usuario (administrador)
- [ ] Descargar lista de usuarios (administrador)
- [ ] Gestionar transparencia (administrador)
- [ ] Gestionar terapias (administrador)
- [ ] Ver registro de actividad (administrador)

### Pruebas de Seguridad
- [ ] Validación de permisos por rol
- [ ] Protección contra acceso no autorizado
- [ ] Validación de datos en formularios
- [ ] Protección CSRF
- [ ] Manejo seguro de sesiones

### Pruebas de Usabilidad
- [ ] Interfaz intuitiva y fácil de usar
- [ ] Mensajes de error claros
- [ ] Confirmaciones para acciones destructivas
- [ ] Feedback visual para acciones del usuario
- [ ] Diseño responsive

### Pruebas de Rendimiento
- [ ] Carga rápida de páginas
- [ ] Búsquedas eficientes
- [ ] Generación de PDFs en tiempo razonable
- [ ] Manejo de grandes volúmenes de datos

---

## 8. NOTAS IMPORTANTES

1. **Chat**: El sistema de chat está pendiente de implementación y NO debe probarse en este momento.

2. **Datos de Prueba**: Asegúrate de tener datos de prueba suficientes para cubrir todos los casos:
   - Usuarios de cada rol
   - Pacientes con diferentes estados
   - Pacientes con y sin tratamiento
   - Pacientes con y sin historial médico
   - Pacientes con y sin responsable

3. **Navegadores**: Prueba en diferentes navegadores (Chrome, Firefox, Edge, Safari).

4. **Documentación**: Documenta cualquier bug o comportamiento inesperado encontrado durante las pruebas.

5. **Prioridad**: Prioriza las pruebas de la funcionalidad recién implementada (ver información completa del paciente para visitantes).

---

## 9. CASOS DE PRUEBA ADICIONALES SUGERIDOS

### 9.1. Pruebas de Integración
- Verificar que los datos se guarden correctamente en la base de datos
- Verificar que las relaciones entre modelos funcionen correctamente
- Verificar que los PDFs se generen con la información correcta

### 9.2. Pruebas de Regresión
- Verificar que las nuevas funcionalidades no rompan las existentes
- Verificar que los cambios en un rol no afecten a otros roles

### 9.3. Pruebas de Accesibilidad
- Verificar que el sistema sea accesible para usuarios con discapacidades
- Verificar que los elementos sean navegables con teclado
- Verificar que los colores tengan suficiente contraste

---

**Fecha de Creación**: {{ date('Y-m-d') }}
**Versión del Sistema**: Laravel 12
**Última Actualización**: Funcionalidad de ver información completa del paciente para visitantes

