# Estructura de Base de Datos Recomendada - Sistema Clínica de Salud

## Resumen
Este documento describe la estructura de base de datos recomendada para el sistema de gestión de clínica de salud, considerando los tres roles principales: Administrador, Terapeuta (Empleado) y Visitante (Usuario).

---

## 1. Tabla: `users` (Usuarios del Sistema)

**Descripción**: Almacena información de todos los usuarios del sistema (Administradores, Terapeutas y Visitantes).

**Campos**:
- `id` (bigint, PK, auto_increment)
- `name` (string) - Nombre completo
- `email` (string, unique) - Correo electrónico
- `email_verified_at` (timestamp, nullable)
- `password` (string) - Contraseña hasheada
- `role` (enum: 'admin', 'employee', 'user') - Rol del usuario
- `phone` (string, nullable) - Número telefónico
- `profile_image` (string, nullable) - Ruta de la imagen de perfil
- `status` (enum: 'active', 'inactive', 'suspended') - Estado del usuario
- `remember_token` (string, nullable)
- `created_at` (timestamp)
- `updated_at` (timestamp)

**Índices**:
- `email` (unique)
- `role`
- `status`

---

## 2. Tabla: `employees` (Empleados/Terapeutas)

**Descripción**: Información profesional detallada de los terapeutas/empleados.

**Campos**:
- `id` (bigint, PK, auto_increment)
- `user_id` (bigint, FK -> users.id) - Relación con usuario
- `specialty` (string) - Especialidad
- `professional_license` (string, nullable) - Cédula profesional
- `rfc` (string, nullable) - RFC
- `curp` (string, nullable) - CURP
- `max_education_level` (string, nullable) - Grado máximo de estudios
- `graduation_year` (integer, nullable) - Año de titulación
- `postgraduate_certifications` (text, nullable) - Postgrados y certificaciones
- `years_of_experience` (integer, nullable) - Años de experiencia
- `specific_experience` (text, nullable) - Experiencia específica
- `therapeutic_approach` (text, nullable) - Enfoque terapéutico
- `publications_research` (text, nullable) - Publicaciones e investigaciones
- `consultation_schedule` (string, nullable) - Horario de consulta
- `office_location` (string, nullable) - Ubicación de consultorio/área
- `employee_number` (string, unique, nullable) - Número de empleado
- `created_at` (timestamp)
- `updated_at` (timestamp)

**Índices**:
- `user_id` (unique)
- `employee_number` (unique)
- `specialty`

---

## 3. Tabla: `patients` (Pacientes)

**Descripción**: Información completa de los pacientes del sistema.

**Campos**:
- `id` (bigint, PK, auto_increment)
- `patient_code` (string, unique) - Código único del paciente
- `full_name` (string) - Nombre completo
- `age` (integer) - Edad
- `gender` (enum: 'male', 'female', 'other') - Sexo
- `nationality` (string, nullable) - Nacionalidad
- `marital_status` (string, nullable) - Estado civil
- `occupation` (string, nullable) - Ocupación (previa o actual)
- `religion` (string, nullable) - Religión (opcional)
- `address` (text) - Domicilio actual
- `phone` (string) - Teléfono de contacto
- `status` (enum: 'active', 'inactive', 'discharged') - Estado del paciente
- `admission_type` (enum: 'voluntary', 'involuntary') - Tipo de ingreso
- `admission_date` (date, nullable) - Fecha de ingreso
- `discharge_date` (date, nullable) - Fecha de alta
- `responsible_employee_id` (bigint, FK -> employees.id, nullable) - Terapeuta responsable
- `created_at` (timestamp)
- `updated_at` (timestamp)

**Índices**:
- `patient_code` (unique)
- `status`
- `responsible_employee_id`
- `admission_date`

---

## 4. Tabla: `patient_responsibles` (Responsables/Tutores Legales)

**Descripción**: Información de los responsables o tutores legales de los pacientes.

**Campos**:
- `id` (bigint, PK, auto_increment)
- `patient_id` (bigint, FK -> patients.id) - Paciente relacionado
- `full_name` (string) - Nombre del responsable
- `relationship` (string) - Parentesco con el paciente
- `address` (text) - Domicilio actual
- `email` (string, nullable) - Correo electrónico
- `phone` (string) - Teléfono
- `created_at` (timestamp)
- `updated_at` (timestamp)

**Índices**:
- `patient_id`

---

## 5. Tabla: `medical_records` (Historiales Médicos)

**Descripción**: Historial médico completo de cada paciente.

**Campos**:
- `id` (bigint, PK, auto_increment)
- `patient_id` (bigint, FK -> patients.id) - Paciente relacionado
- `admission_reason` (text) - Motivo principal del ingreso/consulta
- `chronic_diseases` (text, nullable) - Enfermedades crónicas
- `previous_surgeries` (text, nullable) - Cirugías previas
- `allergies` (text, nullable) - Alergias conocidas
- `current_medications` (text, nullable) - Medicamentos actuales y dosis
- `psychiatric_history` (text, nullable) - Antecedentes psiquiátricos/salud mental
- `family_diseases` (text, nullable) - Enfermedades relevantes en familiares directos
- `created_at` (timestamp)
- `updated_at` (timestamp)

**Índices**:
- `patient_id`

---

## 6. Tabla: `treatments` (Tratamientos)

**Descripción**: Tratamientos aplicados a los pacientes.

**Campos**:
- `id` (bigint, PK, auto_increment)
- `patient_id` (bigint, FK -> patients.id) - Paciente relacionado
- `employee_id` (bigint, FK -> employees.id) - Terapeuta que aplica el tratamiento
- `treatment_name` (string) - Nombre del tratamiento
- `diagnosis` (text, nullable) - Diagnóstico
- `description` (text, nullable) - Descripción del tratamiento
- `start_date` (date) - Fecha de inicio
- `end_date` (date, nullable) - Fecha de finalización
- `status` (enum: 'active', 'completed', 'cancelled') - Estado del tratamiento
- `notes` (text, nullable) - Notas adicionales
- `created_at` (timestamp)
- `updated_at` (timestamp)

**Índices**:
- `patient_id`
- `employee_id`
- `status`
- `start_date`

---

## 7. Tabla: `treatment_history` (Historial de Tratamientos)

**Descripción**: Registro detallado de cada sesión o evento relacionado con un tratamiento.

**Campos**:
- `id` (bigint, PK, auto_increment)
- `treatment_id` (bigint, FK -> treatments.id) - Tratamiento relacionado
- `employee_id` (bigint, FK -> employees.id) - Terapeuta que realizó la sesión
- `session_date` (datetime) - Fecha y hora de la sesión
- `session_notes` (text, nullable) - Notas de la sesión
- `observations` (text, nullable) - Observaciones
- `created_at` (timestamp)
- `updated_at` (timestamp)

**Índices**:
- `treatment_id`
- `employee_id`
- `session_date`

---

## 8. Tabla: `messages` (Mensajes/Chats)

**Descripción**: Sistema de mensajería entre usuarios del sistema.

**Campos**:
- `id` (bigint, PK, auto_increment)
- `sender_id` (bigint, FK -> users.id) - Usuario que envía
- `receiver_id` (bigint, FK -> users.id) - Usuario que recibe
- `message` (text) - Contenido del mensaje
- `read_at` (timestamp, nullable) - Fecha de lectura
- `created_at` (timestamp)
- `updated_at` (timestamp)

**Índices**:
- `sender_id`
- `receiver_id`
- `read_at`
- `created_at`

---

## 9. Tabla: `saved_patients` (Pacientes Guardados por Usuarios)

**Descripción**: Relación entre usuarios visitantes y pacientes que han guardado para consulta rápida.

**Campos**:
- `id` (bigint, PK, auto_increment)
- `user_id` (bigint, FK -> users.id) - Usuario que guardó
- `patient_id` (bigint, FK -> patients.id) - Paciente guardado
- `created_at` (timestamp)
- `updated_at` (timestamp)

**Índices**:
- `user_id`
- `patient_id`
- Unique: (`user_id`, `patient_id`)

---

## 10. Tabla: `transparency_content` (Contenido de Transparencia)

**Descripción**: Contenido editable por administradores que se muestra en la sección de transparencia.

**Campos**:
- `id` (bigint, PK, auto_increment)
- `content_type` (enum: 'title', 'subtitle1', 'subtitle2', 'paragraph', 'image') - Tipo de contenido
- `content_order` (integer) - Orden de visualización
- `title` (string, nullable) - Título (si aplica)
- `subtitle1` (string, nullable) - Subtítulo tipo 1 (si aplica)
- `subtitle2` (string, nullable) - Subtítulo tipo 2 (si aplica)
- `paragraph` (text, nullable) - Párrafo (si aplica)
- `image_path` (string, nullable) - Ruta de imagen (si aplica)
- `is_active` (boolean, default: true) - Si está activo
- `created_by` (bigint, FK -> users.id) - Usuario que creó
- `updated_by` (bigint, FK -> users.id, nullable) - Usuario que actualizó
- `created_at` (timestamp)
- `updated_at` (timestamp)

**Índices**:
- `content_type`
- `content_order`
- `is_active`

---

## 11. Tabla: `therapies` (Terapias Disponibles)

**Descripción**: Terapias disponibles que se muestran a los usuarios visitantes.

**Campos**:
- `id` (bigint, PK, auto_increment)
- `name` (string) - Nombre de la terapia
- `description` (text, nullable) - Descripción
- `image_path` (string, nullable) - Ruta de imagen
- `is_active` (boolean, default: true) - Si está activa
- `created_by` (bigint, FK -> users.id) - Usuario que creó
- `updated_by` (bigint, FK -> users.id, nullable) - Usuario que actualizó
- `created_at` (timestamp)
- `updated_at` (timestamp)

**Índices**:
- `is_active`
- `name`

---

## 12. Tabla: `activity_logs` (Registro de Actividad)

**Descripción**: Registro de actividades importantes en el sistema para auditoría.

**Campos**:
- `id` (bigint, PK, auto_increment)
- `user_id` (bigint, FK -> users.id, nullable) - Usuario que realizó la acción
- `action` (string) - Acción realizada
- `model_type` (string, nullable) - Tipo de modelo afectado
- `model_id` (bigint, nullable) - ID del modelo afectado
- `description` (text, nullable) - Descripción de la acción
- `ip_address` (string, nullable) - Dirección IP
- `user_agent` (text, nullable) - User agent del navegador
- `created_at` (timestamp)

**Índices**:
- `user_id`
- `action`
- `model_type`
- `model_id`
- `created_at`

---

## Relaciones Principales

1. **users** → **employees** (1:1) - Un usuario puede ser un empleado
2. **users** → **messages** (1:N) - Un usuario puede enviar/recibir múltiples mensajes
3. **employees** → **patients** (1:N) - Un terapeuta puede tener múltiples pacientes
4. **patients** → **patient_responsibles** (1:N) - Un paciente puede tener múltiples responsables
5. **patients** → **medical_records** (1:1) - Un paciente tiene un historial médico
6. **patients** → **treatments** (1:N) - Un paciente puede tener múltiples tratamientos
7. **treatments** → **treatment_history** (1:N) - Un tratamiento tiene múltiples sesiones
8. **users** → **saved_patients** (1:N) - Un usuario puede guardar múltiples pacientes
9. **patients** → **saved_patients** (1:N) - Un paciente puede ser guardado por múltiples usuarios

---

## Consideraciones Adicionales

### Seguridad y Privacidad
- Todos los campos médicos deben estar encriptados en reposo
- Implementar logs de auditoría para accesos a información sensible
- Restringir acceso según roles (usuarios visitantes solo pueden ver información pública)

### Rendimiento
- Índices en campos de búsqueda frecuente
- Considerar particionamiento de tablas grandes (messages, activity_logs)
- Cache para contenido de transparencia y terapias

### Escalabilidad
- Considerar soft deletes para registros importantes
- Implementar versionado para contenido editable (transparency_content, therapies)
- Backup automático de información médica crítica

---

## Migraciones Recomendadas

1. Modificar tabla `users` existente para agregar campos de rol y estado
2. Crear todas las tablas nuevas en orden de dependencias
3. Crear seeders para datos iniciales (roles, configuraciones básicas)
4. Implementar políticas de acceso (Laravel Policies) para cada modelo

---

## Notas Finales

Esta estructura está diseñada para:
- ✅ Soportar los tres roles del sistema
- ✅ Manejar información médica completa de pacientes
- ✅ Permitir comunicación entre usuarios
- ✅ Gestionar contenido público editable
- ✅ Mantener historial y auditoría
- ✅ Escalar según necesidades futuras

