@php
    $employee = $employee ?? $user->employee ?? null;
    $hasData = false;
    
    if ($employee) {
        // Verificar si hay algún dato profesional
        $hasData = !empty($employee->specialty) ||
                   !empty($employee->professional_license) ||
                   !empty($employee->rfc) ||
                   !empty($employee->curp) ||
                   !empty($employee->max_education_level) ||
                   !empty($employee->graduation_year) ||
                   !empty($employee->postgraduate_certifications) ||
                   !empty($employee->years_of_experience) ||
                   !empty($employee->specific_experience) ||
                   !empty($employee->therapeutic_approach) ||
                   !empty($employee->publications_research) ||
                   !empty($employee->consultation_schedule) ||
                   !empty($employee->office_location) ||
                   !empty($employee->employee_number);
    }
@endphp

@if(!$hasData)
    <div class="contenedor-perfil-profesional-vacio">
        <div class="mensaje-sin-informacion">
            <i class="fa-solid fa-circle-exclamation icono-sin-informacion"></i>
            <p class="texto-sin-informacion">No hay información profesional disponible.</p>
        </div>
    </div>
@else
    <div class="contenedor-perfil-profesional">
        <h1 class="titulo-perfil-profesional titulo2">Perfil Profesional</h1>
        
        @if($employee->specialty || $employee->professional_license || $employee->rfc || $employee->curp || $user->name)
        <div class="contenedor-informacion">
            <h1 class="titulo1 titulo-info-perfil">Identificación Personal</h1>
            @if($user->name)
            <div class="contenedor-texto cont-nombre-profesional">
                <p class="texto1 texto3 text-nombre-profesional">Nombre Completo</p>
                <p class="texto2 texto3 input-nombre-profesional">{{ $user->name }}</p>
            </div>
            @endif
            @if($employee->specialty)
            <div class="contenedor-texto cont-especialidad-profesional">
                <p class="texto1 texto3 text-especialidad-profesional">Especialidad</p>
                <p class="texto2 texto3 input-especialidad-profesional">{{ $employee->specialty }}</p>
            </div>
            @endif
            @if($employee->professional_license)
            <div class="contenedor-texto cont-cedula-profesional">
                <p class="texto1 texto3 text-cedula-profesional">Cédula Profesional</p>
                <p class="texto2 texto3 input-cedula-profesional">{{ $employee->professional_license }}</p>
            </div>
            @endif
            @if($employee->rfc)
            <div class="contenedor-texto cont-rfc-profesional">
                <p class="texto1 texto3 text-rfc-profesional">RFC</p>
                <p class="texto2 texto3 input-rfc-profesional">{{ $employee->rfc }}</p>
            </div>
            @endif
            @if($employee->curp)
            <div class="contenedor-texto cont-curp-profesional">
                <p class="texto1 texto3 text-curp-profesional">CURP</p>
                <p class="texto2 texto3 input-curp-profesional">{{ $employee->curp }}</p>
            </div>
            @endif
        </div>
        @endif
        
        @if($employee->max_education_level || $employee->graduation_year || $employee->postgraduate_certifications)
        <div class="contenedor-informacion">
            <h1 class="titulo1 titulo-formacion-academica">Formación Académica</h1>
            @if($employee->max_education_level)
            <div class="contenedor-texto">
                <p class="texto1 texto3 text-grado-academico">Grado Máximo de Estudios</p>
                <p class="texto2 texto3 input-grado_academico">{{ $employee->max_education_level }}</p>
            </div>
            @endif
            @if($employee->graduation_year)
            <div class="contenedor-texto">
                <p class="texto1 texto3 text-anio-titulacion">Año de Titulación</p>
                <p class="texto2 texto3 input-anio_titulacion">{{ $employee->graduation_year }}</p>
            </div>
            @endif
            @if($employee->postgraduate_certifications)
            <div class="contenedor-texto">
                <p class="texto1 texto3 text-postgrados-certificaciones">Postgrados y Certificaciones</p>
                <p class="texto2 texto3 input-postgrados_certificaciones">{{ $employee->postgraduate_certifications }}</p>
            </div>
            @endif
        </div>
        @endif
        
        @if($employee->years_of_experience || $employee->specific_experience || $employee->therapeutic_approach || $employee->publications_research)
        <div class="contenedor-informacion">
            <h1 class="titulo1 titulo-informacion-contacto">Experiencia y trayectoria</h1>
            @if($employee->years_of_experience)
            <div class="contenedor-texto cont-anios-experiencia">
                <p class="texto1 texto3 text-anios-experiencia">Años de Experiencia</p>
                <p class="texto2 texto3 input-anios_experiencia">{{ $employee->years_of_experience }} años</p>
            </div>
            @endif
            @if($employee->specific_experience)
            <div class="contenedor-texto cont-experiencia-especifica">
                <p class="texto1 texto3 text-experiencia-especifica">Experiencia Específica</p>
                <p class="texto2 texto3 input-experiencia-especifica">{{ $employee->specific_experience }}</p>
            </div>
            @endif
            @if($employee->therapeutic_approach)
            <div class="contenedor-texto cont-enfoque-terapeutico">
                <p class="texto1 texto3 text-enfoque-terapeutico">Enfoque Terapéutico</p>
                <p class="texto2 texto3 input-enfoque_terapeutico">{{ $employee->therapeutic_approach }}</p>
            </div>
            @endif
            @if($employee->publications_research)
            <div class="contenedor-texto cont-publicaciones-investigaciones">
                <p class="texto1 texto3 text-publicaciones-investigaciones">Publicaciones e Investigaciones</p>
                <p class="texto2 texto3 input-publicaciones_investigaciones">{{ $employee->publications_research }}</p>
            </div>
            @endif
        </div>
        @endif
        
        @if($employee->consultation_schedule || $employee->office_location || $employee->employee_number)
        <div class="contenedor-informacion">
            <h1 class="titulo1 titulo-informacion-contacto">Disponibilidad y Contacto Hospitalario</h1>
            @if($employee->consultation_schedule)
            <div class="contenedor-texto cont-horario-atencion">
                <p class="texto1 texto3 text-horario-atencion">Horario de Consulta</p>
                <p class="texto2 texto3 input-horario-atencion">{{ $employee->consultation_schedule }}</p>
            </div>
            @endif
            @if($employee->office_location)
            <div class="contenedor-texto cont-ubicacion-hospitalaria">
                <p class="texto1 texto3 text-ubicacion-hospitalaria">Ubicación de Consultorio/Área</p>
                <p class="texto2 texto3 input-ubicacion-hospitalaria">{{ $employee->office_location }}</p>
            </div>
            @endif
            @if($employee->employee_number)
            <div class="contenedor-texto cont-numero-empleado">
                <p class="texto1 texto3 text-numero-empleado">Número de Empleado</p>
                <p class="texto2 texto3 input-numero-empleado">{{ $employee->employee_number }}</p>
            </div>
            @endif
        </div>
        @endif
    </div>
@endif

<style>
.contenedor-perfil-profesional {
    padding: 40px 20px;
    max-width: 1000px;
    margin: 0 auto;
}

.contenedor-perfil-profesional-vacio {
    padding: 40px 20px;
    max-width: 1000px;
    margin: 0 auto;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 400px;
}

.mensaje-sin-informacion {
    text-align: center;
    padding: 40px;
    background: #f5f5f5;
    border-radius: 8px;
    max-width: 500px;
}

.icono-sin-informacion {
    font-size: 48px;
    color: #999;
    margin-bottom: 20px;
}

.texto-sin-informacion {
    font-size: 18px;
    color: #666;
    margin: 0;
}

.titulo-perfil-profesional {
    text-align: center;
    font-size: 32px;
    font-weight: bold;
    color: #192a38;
    margin-bottom: 40px;
}

.contenedor-informacion {
    margin-bottom: 30px;
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.titulo-info-perfil,
.titulo-formacion-academica,
.titulo-informacion-contacto {
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 15px;
    color: #3E5C76;
    border-bottom: 2px solid #4285F4;
    padding-bottom: 10px;
}

.contenedor-texto {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid #e0e0e0;
}

.contenedor-texto:last-child {
    border-bottom: none;
}

.texto1 {
    font-weight: 600;
    color: #3E5C76;
    min-width: 200px;
}

.texto2 {
    color: #666;
    text-align: right;
    flex: 1;
}
</style>

