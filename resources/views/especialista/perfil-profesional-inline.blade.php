@php
    $user = $user ?? auth()->user();
    $isAdmin = auth()->check() && auth()->user()->isAdministrator();
    $canEdit = $isAdmin;
    
    // Obtener employee del usuario
    $employee = $user->employee ?? null;
    $isUserModel = $user instanceof \App\Models\User;
@endphp

<form action="{{ route('admin.especialistas.profesional.update', $user->id) }}" method="POST" id="profesionalFormInline">
    @csrf
    @if($canEdit)
        @method('PUT')
    @endif

    <!-- Identificación Personal -->
    <div class="seccion-identificacion-inline">
        <h4 class="titulo-seccion-inline">Identificación Personal</h4>
        
        <div class="campos-profesional-inline">
            <div class="campo-profesional-inline">
                <label>Nombre Completo</label>
                <input type="text" name="name" value="{{ old('name', $isUserModel ? $user->name : ($user->nombre_completo ?? '')) }}" placeholder="Ingrese nombre completo">
            </div>

            <div class="campo-profesional-inline">
                <label>Especialidad</label>
                <input type="text" name="specialty" value="{{ old('specialty', $isUserModel ? ($employee->specialty ?? '') : ($user->specialty ?? '')) }}" placeholder="Ingrese especialidad">
            </div>

            <div class="campo-profesional-inline">
                <label>Cédula Profesional</label>
                <input type="text" name="cedula_profesional" value="{{ old('cedula_profesional', $isUserModel ? ($employee->professional_license ?? '') : ($user->cedula_profesional ?? '')) }}" placeholder="Ingrese cédula profesional">
            </div>

            <div class="campo-profesional-inline">
                <label>RFC</label>
                <input type="text" name="rfc" value="{{ old('rfc', $isUserModel ? ($employee->rfc ?? '') : ($user->rfc ?? '')) }}" placeholder="Ingrese RFC">
            </div>

            <div class="campo-profesional-inline">
                <label>CURP</label>
                <input type="text" name="curp" value="{{ old('curp', $isUserModel ? ($employee->curp ?? '') : ($user->curp ?? '')) }}" placeholder="Ingrese CURP">
            </div>
        </div>
    </div>

    <!-- Formación Académica -->
    <div class="seccion-profesional-inline">
        <h4 class="titulo-seccion-inline">Formación Académica</h4>
        
        <div class="campos-profesional-inline">
            <div class="campo-profesional-inline">
                <label>Grado Máximo de Estudio</label>
                <input type="text" name="grado_maximo_estudio" value="{{ old('grado_maximo_estudio', $isUserModel ? ($employee->max_education_level ?? '') : ($user->grado_maximo_estudio ?? '')) }}" placeholder="Ingrese grado máximo de estudio">
            </div>

            <div class="campo-profesional-inline">
                <label>Año de Titulación</label>
                <input type="number" name="ano_titulacion" value="{{ old('ano_titulacion', $isUserModel ? ($employee->graduation_year ?? '') : ($user->ano_titulacion ?? '')) }}" placeholder="Año">
            </div>

            <div class="campo-profesional-inline campo-full">
                <label>Postgrados y Certificaciones</label>
                <textarea name="posgrados_certificaciones" rows="3" placeholder="Ingrese postgrados y certificaciones">{{ old('posgrados_certificaciones', $isUserModel ? ($employee->postgraduate_certifications ?? '') : ($user->posgrados_certificaciones ?? '')) }}</textarea>
            </div>
        </div>
    </div>

    <!-- Experiencia -->
    <div class="seccion-profesional-inline">
        <h4 class="titulo-seccion-inline">Experiencia y Trayectoria</h4>
        
        <div class="campos-profesional-inline">
            <div class="campo-profesional-inline">
                <label>Años de Experiencia</label>
                <input type="number" name="anos_experiencia" value="{{ old('anos_experiencia', $isUserModel ? ($employee->years_of_experience ?? '') : ($user->anos_experiencia ?? '')) }}" placeholder="Años">
            </div>

            <div class="campo-profesional-inline campo-full">
                <label>Experiencia Específica</label>
                <textarea name="experiencia_especifica" rows="3" placeholder="Ingrese experiencia específica">{{ old('experiencia_especifica', $isUserModel ? ($employee->specific_experience ?? '') : ($user->experiencia_especifica ?? '')) }}</textarea>
            </div>

            <div class="campo-profesional-inline campo-full">
                <label>Enfoque Terapéutico</label>
                <textarea name="enfoque_terapeutico" rows="3" placeholder="Ingrese enfoque terapéutico">{{ old('enfoque_terapeutico', $isUserModel ? ($employee->therapeutic_approach ?? '') : ($user->enfoque_terapeutico ?? '')) }}</textarea>
            </div>

            <div class="campo-profesional-inline campo-full">
                <label>Publicaciones e Investigaciones</label>
                <textarea name="publicaciones_investigaciones" rows="3" placeholder="Ingrese publicaciones e investigaciones">{{ old('publicaciones_investigaciones', $isUserModel ? ($employee->publications_research ?? '') : ($user->publicaciones_investigaciones ?? '')) }}</textarea>
            </div>
        </div>
    </div>

    <!-- Disponibilidad -->
    <div class="seccion-profesional-inline">
        <h4 class="titulo-seccion-inline">Disponibilidad y Contacto Hospitalario</h4>
        
        <div class="campos-profesional-inline">
            <div class="campo-profesional-inline campo-full">
                <label>Horario de Consulta</label>
                <textarea name="horario_consulta" rows="2" placeholder="Ingrese horario de consulta">{{ old('horario_consulta', $isUserModel ? ($employee->consultation_schedule ?? '') : ($user->horario_consulta ?? '')) }}</textarea>
            </div>

            <div class="campo-profesional-inline">
                <label>Ubicación de Consultorio/Área</label>
                <input type="text" name="ubicacion_consultorio" value="{{ old('ubicacion_consultorio', $isUserModel ? ($employee->office_location ?? '') : ($user->ubicacion_consultorio ?? '')) }}" placeholder="Ingrese ubicación">
            </div>

            <div class="campo-profesional-inline">
                <label>Número de Empleado</label>
                <input type="text" name="numero_empleado" value="{{ old('numero_empleado', $isUserModel ? ($employee->employee_number ?? '') : ($user->numero_empleado ?? '')) }}" placeholder="Ingrese número de empleado">
            </div>
        </div>
    </div>

    <div class="edit-form-actions">
        <button type="submit" class="boton-guardar-profesional">Guardar Cambios</button>
        <button type="button" class="boton-cancelar-profesional" onclick="if(typeof window.toggleEditProfesional === 'function') { window.toggleEditProfesional(); } else if(typeof window.toggleEditProfesionalAdmin === 'function') { window.toggleEditProfesionalAdmin(); }">Cancelar</button>
    </div>
</form>

<style>
.seccion-identificacion-inline,
.seccion-profesional-inline {
    margin-bottom: 25px;
}

.titulo-seccion-inline {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 15px;
    color: #3E5C76;
    border-bottom: 2px solid #4285F4;
    padding-bottom: 8px;
}

.campos-profesional-inline {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 15px;
}

.campo-profesional-inline {
    display: flex;
    flex-direction: column;
}

.campo-profesional-inline.campo-full {
    grid-column: 1 / -1;
}

.campo-profesional-inline label {
    font-size: 14px;
    font-weight: 500;
    color: #3E5C76;
    margin-bottom: 6px;
}

.campo-profesional-inline input,
.campo-profesional-inline textarea {
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 15px;
    font-family: inherit;
}

.campo-profesional-inline input:focus,
.campo-profesional-inline textarea:focus {
    outline: none;
    border-color: #4285F4;
    box-shadow: 0 0 0 3px rgba(66, 133, 244, 0.1);
}

.edit-form-actions {
    display: flex;
    gap: 15px;
    justify-content: flex-end;
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid #ddd;
}

.boton-guardar-profesional,
.boton-cancelar-profesional {
    padding: 12px 30px;
    font-size: 16px;
    font-weight: bold;
    border-radius: 5px;
    border: none;
    cursor: pointer;
    transition: transform 0.2s, box-shadow 0.2s;
}

.boton-guardar-profesional {
    background: #28a745;
    color: white;
}

.boton-guardar-profesional:hover {
    background: #218838;
    transform: scale(1.05);
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.boton-cancelar-profesional {
    background: #6c757d;
    color: white;
}

.boton-cancelar-profesional:hover {
    background: #5a6268;
    transform: scale(1.05);
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}
</style>

