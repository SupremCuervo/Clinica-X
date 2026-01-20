@php
    $user = $user ?? auth()->user();
    $isAdmin = auth()->check() && auth()->user()->isAdministrator();
    $canEdit = $isAdmin;
    
    // Obtener employee del usuario
    $employee = $user->employee ?? null;
    $isUserModel = $user instanceof \App\Models\User;
@endphp

<div class="contenedor-perfil-profesional">
    <h2 class="titulo-perfil-profesional">Perfil Profesional</h2>

    @if (session('status'))
        <div id="statusMessage" style="color: green; margin-bottom: 1rem; padding: 10px; background: #e6ffe6; border-radius: 5px;">
            <p>{{ session('status') }}</p>
        </div>
    @endif

    @if ($errors->any())
        <div style="color: red; margin-bottom: 1rem; padding: 10px; background: #ffe6e6; border-radius: 5px;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.usuarios.show', $user->id) }}?ajax=1" class="boton-regresar-profesional">
            <i class="fa-solid fa-arrow-left"></i> Regresar
        </a>
    </div>
    <form action="{{ $canEdit ? route('admin.especialistas.profesional.update', $user->id) : '#' }}" method="POST" id="profesionalForm">
        @csrf
        @if($canEdit)
            @method('PUT')
        @endif

        <!-- Identificación Personal -->
        <div class="seccion-identificacion">
            <h3 class="titulo-seccion">Identificación Personal</h3>
            
            <div class="campos-identificacion">
                <div class="campo-formulario-horizontal">
                    <label class="label-campo-horizontal">Nombre Completo</label>
                    @if($canEdit)
                        <input type="text" name="name" value="{{ old('name', $isUserModel ? $user->name : ($user->nombre_completo ?? '')) }}" class="input-campo-horizontal" placeholder="Ingrese nombre completo">
                    @else
                        <div class="valor-campo-horizontal">{{ $isUserModel ? $user->name : ($user->nombre_completo ?? 'No especificado') }}</div>
                    @endif
                </div>

                <div class="campo-formulario-horizontal">
                    <label class="label-campo-horizontal">Especialidad</label>
                    @if($canEdit)
                        <input type="text" name="specialty" value="{{ old('specialty', $isUserModel ? ($employee->specialty ?? '') : ($user->specialty ?? '')) }}" class="input-campo-horizontal" placeholder="Ingrese especialidad">
                    @else
                        <div class="valor-campo-horizontal">{{ $isUserModel ? ($employee->specialty ?? 'No especificado') : ($user->specialty ?? 'No especificado') }}</div>
                    @endif
                </div>

                <div class="campo-formulario-horizontal">
                    <label class="label-campo-horizontal">Cédula Profesional =</label>
                    @if($canEdit)
                        <input type="text" name="cedula_profesional" value="{{ old('cedula_profesional', $isUserModel ? ($employee->professional_license ?? '') : ($user->cedula_profesional ?? '')) }}" class="input-campo-horizontal" placeholder="Ingrese cédula profesional">
                    @else
                        <div class="valor-campo-horizontal">{{ $isUserModel ? ($employee->professional_license ?? 'No especificado') : ($user->cedula_profesional ?? 'No especificado') }}</div>
                    @endif
                </div>

                <div class="campo-formulario-horizontal">
                    <label class="label-campo-horizontal">RFC =</label>
                    @if($canEdit)
                        <input type="text" name="rfc" value="{{ old('rfc', $isUserModel ? ($employee->rfc ?? '') : ($user->rfc ?? '')) }}" class="input-campo-horizontal" placeholder="Ingrese RFC">
                    @else
                        <div class="valor-campo-horizontal">{{ $isUserModel ? ($employee->rfc ?? 'No especificado') : ($user->rfc ?? 'No especificado') }}</div>
                    @endif
                </div>

                <div class="campo-formulario-horizontal">
                    <label class="label-campo-horizontal">CURP =</label>
                    @if($canEdit)
                        <input type="text" name="curp" value="{{ old('curp', $isUserModel ? ($employee->curp ?? '') : ($user->curp ?? '')) }}" class="input-campo-horizontal" placeholder="Ingrese CURP">
                    @else
                        <div class="valor-campo-horizontal">{{ $isUserModel ? ($employee->curp ?? 'No especificado') : ($user->curp ?? 'No especificado') }}</div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Formación Académica -->
        <div class="seccion-formacion">
            <h3 class="titulo-seccion">Formación Académica</h3>
            
            <div class="campos-identificacion">
                <div class="campo-formulario-horizontal">
                    <label class="label-campo-horizontal">Grado Máximo de Estudio</label>
                    @if($canEdit)
                        <input type="text" name="grado_maximo_estudio" value="{{ old('grado_maximo_estudio', $isUserModel ? ($employee->max_education_level ?? '') : ($user->grado_maximo_estudio ?? '')) }}" class="input-campo-horizontal" placeholder="Ingrese grado máximo de estudio">
                    @else
                        <div class="valor-campo-horizontal">{{ $isUserModel ? ($employee->max_education_level ?? 'No especificado') : ($user->grado_maximo_estudio ?? 'No especificado') }}</div>
                    @endif
                </div>

                <div class="campo-formulario-horizontal">
                    <label class="label-campo-horizontal">Año de Titulación</label>
                    @if($canEdit)
                        <input type="text" name="ano_titulacion" value="{{ old('ano_titulacion', $isUserModel ? ($employee->graduation_year ?? '') : ($user->ano_titulacion ?? '')) }}" class="input-campo-horizontal" placeholder="Ingrese año de titulación">
                    @else
                        <div class="valor-campo-horizontal">{{ $isUserModel ? ($employee->graduation_year ?? 'No especificado') : ($user->ano_titulacion ?? 'No especificado') }}</div>
                    @endif
                </div>

                <div class="campo-formulario-horizontal campo-textarea-horizontal">
                    <label class="label-campo-horizontal">Posgrados y Certificaciones</label>
                    @if($canEdit)
                        <textarea name="posgrados_certificaciones" class="input-campo-horizontal textarea-campo-horizontal" rows="4" placeholder="Ingrese posgrados y certificaciones">{{ old('posgrados_certificaciones', $isUserModel ? ($employee->postgraduate_certifications ?? '') : ($user->posgrados_certificaciones ?? '')) }}</textarea>
                    @else
                        <div class="valor-campo-horizontal">{{ $isUserModel ? ($employee->postgraduate_certifications ?? 'No especificado') : ($user->posgrados_certificaciones ?? 'No especificado') }}</div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Experiencia y Trayectoria -->
        <div class="seccion-experiencia">
            <h3 class="titulo-seccion">Experiencia y Trayectoria</h3>
            
            <div class="campos-identificacion">
                <div class="campo-formulario-horizontal">
                    <label class="label-campo-horizontal">Años de Experiencia</label>
                    @if($canEdit)
                        <input type="text" name="anos_experiencia" value="{{ old('anos_experiencia', $isUserModel ? ($employee->years_of_experience ?? '') : ($user->anos_experiencia ?? '')) }}" class="input-campo-horizontal" placeholder="Ingrese años de experiencia">
                    @else
                        <div class="valor-campo-horizontal">{{ $isUserModel ? ($employee->years_of_experience ?? 'No especificado') : ($user->anos_experiencia ?? 'No especificado') }}</div>
                    @endif
                </div>

                <div class="campo-formulario-horizontal campo-textarea-horizontal">
                    <label class="label-campo-horizontal">Experiencia Específica</label>
                    @if($canEdit)
                        <textarea name="experiencia_especifica" class="input-campo-horizontal textarea-campo-horizontal" rows="4" placeholder="Ingrese experiencia específica">{{ old('experiencia_especifica', $isUserModel ? ($employee->specific_experience ?? '') : ($user->experiencia_especifica ?? '')) }}</textarea>
                    @else
                        <div class="valor-campo-horizontal">{{ $isUserModel ? ($employee->specific_experience ?? 'No especificado') : ($user->experiencia_especifica ?? 'No especificado') }}</div>
                    @endif
                </div>

                <div class="campo-formulario-horizontal campo-textarea-horizontal">
                    <label class="label-campo-horizontal">Enfoque Terapéutico</label>
                    @if($canEdit)
                        <textarea name="enfoque_terapeutico" class="input-campo-horizontal textarea-campo-horizontal" rows="4" placeholder="Ingrese enfoque terapéutico">{{ old('enfoque_terapeutico', $isUserModel ? ($employee->therapeutic_approach ?? '') : ($user->enfoque_terapeutico ?? '')) }}</textarea>
                    @else
                        <div class="valor-campo-horizontal">{{ $isUserModel ? ($employee->therapeutic_approach ?? 'No especificado') : ($user->enfoque_terapeutico ?? 'No especificado') }}</div>
                    @endif
                </div>

                <div class="campo-formulario-horizontal campo-textarea-horizontal">
                    <label class="label-campo-horizontal">Publicaciones e Investigaciones</label>
                    @if($canEdit)
                        <textarea name="publicaciones_investigaciones" class="input-campo-horizontal textarea-campo-horizontal" rows="4" placeholder="Ingrese publicaciones e investigaciones">{{ old('publicaciones_investigaciones', $isUserModel ? ($employee->publications_research ?? '') : ($user->publicaciones_investigaciones ?? '')) }}</textarea>
                    @else
                        <div class="valor-campo-horizontal">{{ $isUserModel ? ($employee->publications_research ?? 'No especificado') : ($user->publicaciones_investigaciones ?? 'No especificado') }}</div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Disponibilidad y Contacto Hospitalario -->
        <div class="seccion-disponibilidad">
            <h3 class="titulo-seccion">Disponibilidad y Contacto Hospitalario</h3>
            
            <div class="campos-identificacion">
                <div class="campo-formulario-horizontal campo-textarea-horizontal">
                    <label class="label-campo-horizontal">Horario de Consulta</label>
                    @if($canEdit)
                        <textarea name="horario_consulta" class="input-campo-horizontal textarea-campo-horizontal" rows="3" placeholder="Ingrese horario de consulta">{{ old('horario_consulta', $isUserModel ? ($employee->consultation_schedule ?? '') : ($user->horario_consulta ?? '')) }}</textarea>
                    @else
                        <div class="valor-campo-horizontal">{{ $isUserModel ? ($employee->consultation_schedule ?? 'No especificado') : ($user->horario_consulta ?? 'No especificado') }}</div>
                    @endif
                </div>

                <div class="campo-formulario-horizontal">
                    <label class="label-campo-horizontal">Ubicación de Consultorio/Área</label>
                    @if($canEdit)
                        <input type="text" name="ubicacion_consultorio" value="{{ old('ubicacion_consultorio', $isUserModel ? ($employee->office_location ?? '') : ($user->ubicacion_consultorio ?? '')) }}" class="input-campo-horizontal" placeholder="Ingrese ubicación de consultorio">
                    @else
                        <div class="valor-campo-horizontal">{{ $isUserModel ? ($employee->office_location ?? 'No especificado') : ($user->ubicacion_consultorio ?? 'No especificado') }}</div>
                    @endif
                </div>

                <div class="campo-formulario-horizontal">
                    <label class="label-campo-horizontal">Número de Empleado</label>
                    @if($canEdit)
                        <input type="text" name="numero_empleado" value="{{ old('numero_empleado', $isUserModel ? ($employee->employee_number ?? '') : ($user->numero_empleado ?? '')) }}" class="input-campo-horizontal" placeholder="Ingrese número de empleado">
                    @else
                        <div class="valor-campo-horizontal">{{ $isUserModel ? ($employee->employee_number ?? 'No especificado') : ($user->numero_empleado ?? 'No especificado') }}</div>
                    @endif
                </div>
            </div>
        </div>

        @if($canEdit)
            <div class="botones-accion">
                <button type="submit" class="boton-guardar">Guardar Cambios</button>
            </div>
        @endif
    </form>
</div>

<style>
.contenedor-perfil-profesional {
    padding: 2rem;
    max-width: 1200px;
    margin: 0 auto;
}

.titulo-perfil-profesional {
    font-size: 2rem;
    font-weight: 600;
    margin-bottom: 2rem;
    color: #1f2937;
    text-align: center;
}

.titulo-seccion {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 1.5rem;
    margin-top: 2rem;
    color: #374151;
}


.seccion-identificacion,
.seccion-formacion,
.seccion-experiencia,
.seccion-disponibilidad {
    margin-bottom: 3rem;
}

.grid-campos {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
}

.campo-formulario {
    display: flex;
    flex-direction: column;
}

.campo-formulario.campo-completo {
    grid-column: 1 / -1;
}

.label-campo {
    font-size: 0.875rem;
    font-weight: 500;
    color: #4b5563;
    margin-bottom: 0.5rem;
}

.input-campo {
    padding: 0.75rem;
    border: 1px solid #d1d5db;
    border-radius: 0.375rem;
    font-size: 1rem;
    transition: border-color 0.2s;
}

.input-campo:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.textarea-campo {
    resize: vertical;
    min-height: 100px;
}

.valor-campo {
    padding: 0.75rem;
    background-color: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 0.375rem;
    font-size: 1rem;
    color: #1f2937;
    min-height: 2.75rem;
}

.campos-identificacion {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    max-width: 800px;
    margin: 0 auto;
}

.campo-formulario-horizontal {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.label-campo-horizontal {
    font-size: 1rem;
    font-weight: 400;
    color: #1f2937;
    min-width: 200px;
    flex-shrink: 0;
}

.input-campo-horizontal {
    flex: 1;
    padding: 0.5rem;
    border: none;
    border-bottom: 1px solid #d1d5db;
    font-size: 1rem;
    background: transparent;
    transition: border-color 0.2s;
}

.input-campo-horizontal:focus {
    outline: none;
    border-bottom-color: #3b82f6;
}

.valor-campo-horizontal {
    flex: 1;
    padding: 0.5rem;
    font-size: 1rem;
    color: #1f2937;
    min-height: 1.5rem;
}

.campo-textarea-horizontal {
    align-items: flex-start;
}

.campo-textarea-horizontal .label-campo-horizontal {
    padding-top: 0.5rem;
}

.textarea-campo-horizontal {
    resize: vertical;
    min-height: 100px;
    border: none;
    border-bottom: 1px solid #d1d5db;
    padding: 0.5rem;
    font-size: 1rem;
    background: transparent;
    transition: border-color 0.2s;
    font-family: inherit;
}

.textarea-campo-horizontal:focus {
    outline: none;
    border-bottom-color: #3b82f6;
}

.botones-accion {
    margin-top: 2rem;
    display: flex;
    justify-content: flex-end;
    gap: 1rem;
}

.boton-guardar {
    padding: 0.75rem 2rem;
    background-color: #3b82f6;
    color: white;
    border: none;
    border-radius: 0.375rem;
    font-size: 1rem;
    font-weight: 500;
    cursor: pointer;
    transition: background-color 0.2s;
}

.boton-guardar:hover {
    background-color: #2563eb;
}

.boton-guardar:active {
    background-color: #1d4ed8;
}

@media (max-width: 768px) {
    .grid-campos {
        grid-template-columns: 1fr;
    }
    
    .contenedor-perfil-profesional {
        padding: 1rem;
    }
}

.boton-regresar-profesional {
    padding: 10px 20px;
    font-size: 16px;
    font-weight: bold;
    border-radius: 5px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: transform 0.2s, box-shadow 0.2s;
    cursor: pointer;
    border: none;
    background: #4285F4;
    color: white;
}

.boton-regresar-profesional:hover {
    background: #357ae8;
    transform: scale(1.05);
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.boton-regresar-profesional i {
    font-size: 14px;
}
</style>

@if($canEdit)
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('profesionalForm');
    const statusMessage = document.getElementById('statusMessage');
    
    if (statusMessage) {
        setTimeout(function() {
            statusMessage.style.transition = 'opacity 0.5s';
            statusMessage.style.opacity = '0';
            setTimeout(function() {
                statusMessage.remove();
            }, 500);
        }, 3000);
    }
    
    if (form) {
        // Verificar si estamos en contexto AJAX (si hay una función loadContentFromServer disponible)
        const isAjaxContext = typeof window.loadContentFromServer === 'function' || 
                              document.querySelector('.dynamic-content') !== null;
        
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(form);
            const submitButton = form.querySelector('button[type="submit"]');
            const originalText = submitButton ? submitButton.textContent : '';
            
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.textContent = 'Guardando...';
            }
            
            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'X-HTTP-Method-Override': 'PUT',
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.message) {
                    alert(data.message);
                    if (isAjaxContext && typeof window.loadContentFromServer === 'function') {
                        // Si estamos en contexto AJAX, recargar la vista de show
                        const userId = form.action.match(/\/(\d+)\/profesional/)?.[1];
                        if (userId) {
                            window.loadContentFromServer(`/admin/usuarios/${userId}?ajax=1`);
                        }
                    } else {
                        location.reload();
                    }
                } else if (data.errors) {
                    alert(Object.values(data.errors).flat().join(', '));
                    if (submitButton) {
                        submitButton.disabled = false;
                        submitButton.textContent = originalText;
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al guardar los cambios. Intenta nuevamente.');
                if (submitButton) {
                    submitButton.disabled = false;
                    submitButton.textContent = originalText;
                }
            });
        });
    }
});
</script>
@endif


