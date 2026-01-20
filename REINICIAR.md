# Comandos para Reiniciar y Activar Todo

## ⚠️ IMPORTANTE: Tienes migraciones pendientes

Hay varias migraciones nuevas que deben ejecutarse antes de usar la aplicación.

## Opción 1: Script Automatizado (Recomendado)

### Windows PowerShell:
```powershell
.\comandos-reiniciar.ps1
```

### Windows CMD:
```cmd
comandos-reiniciar.bat
```

## Opción 2: Comandos Manuales

### 1. Ejecutar Migraciones (OBLIGATORIO)
```bash
php artisan migrate
```

### 2. Limpiar Cachés
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

### 3. Compilar Assets (CSS/JS)
```bash
npm run build
```

### 4. Iniciar Servidor
```bash
php artisan serve
```

## Para Desarrollo con Hot Reload

Si quieres que los cambios en CSS/JS se reflejen automáticamente:

**Terminal 1:**
```bash
npm run dev
```

**Terminal 2:**
```bash
php artisan serve
```

## Migraciones Pendientes a Ejecutar

- create_employees_table
- add_status_to_users_table
- migrate_especialistas_to_users_and_employees
- create_patient_responsibles_table
- create_treatment_history_table
- create_saved_patients_table
- create_transparency_content_table
- create_therapies_table
- create_activity_logs_table
- update_patients_table_to_match_structure
- update_treatments_table_to_match_structure
- update_medical_histories_to_medical_records

## Notas

- ⚠️ Las migraciones que actualizan tablas existentes (`update_patients_table_to_match_structure`, `update_treatments_table_to_match_structure`) pueden tardar si hay muchos datos
- ⚠️ La migración `migrate_especialistas_to_users_and_employees` migra datos existentes, asegúrate de tener un backup si hay datos importantes
- ✅ Después de ejecutar las migraciones, los perfiles funcionarán con datos reales de la base de datos
