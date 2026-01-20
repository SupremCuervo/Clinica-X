<div class="contenedor-consultar">
    <h2 class="titulo-seccion">Consultar Pacientes</h2>

    <div class="search-box-container">
        <div class="search-box">
            <i class="fa-solid fa-search search-box-icon" onclick="submitSearchAlt()"></i>
            <form method="GET" action="{{ route('patients.search') }}" style="flex: 1; display: flex;">
                <input 
                    type="text" 
                    name="q" 
                    value="{{ $query ?? '' }}" 
                    placeholder="Buscar" 
                    class="search-box-input"
                    id="search-input-pacientes-alt"
                    oninput="toggleClearButtonAlt()"
                    onkeypress="if(event.key === 'Enter') { event.preventDefault(); submitSearchAlt(); }"
                    autofocus
                >
            </form>
            <button type="button" class="search-box-clear" id="clear-btn-pacientes-alt" onclick="clearSearchAlt()" style="display: {{ (isset($query) && $query !== '') ? 'block' : 'none' }};">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>
    </div>
    
    <script>
    function toggleClearButtonAlt() {
        const input = document.getElementById('search-input-pacientes-alt');
        const clearBtn = document.getElementById('clear-btn-pacientes-alt');
        if (input && clearBtn) {
            if (input.value.trim() !== '') {
                clearBtn.style.display = 'block';
            } else {
                clearBtn.style.display = 'none';
            }
        }
    }
    
    function submitSearchAlt() {
        const input = document.getElementById('search-input-pacientes-alt');
        const form = input.closest('form');
        if (form) {
            form.submit();
        }
    }
    
    function clearSearchAlt() {
        const input = document.getElementById('search-input-pacientes-alt');
        const form = input.closest('form');
        if (input) {
            input.value = '';
            toggleClearButtonAlt();
            if (form) {
                form.submit();
            }
        }
    }
    </script>

    @if(isset($patients) && $patients->count() > 0)
        <div class="table-container">
            <table class="patients-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Estado</th>
                        <th>Responsable</th>
                        <th>Tratamiento</th>
                        <th>Historial</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($patients as $patient)
                    <tr>
                        <td>#{{ $patient->id }}</td>
                        <td>{{ $patient->name }}</td>
                        <td>
                            <span class="badge badge-{{ str_replace('_', '-', $patient->state) }}">
                                {{ ucfirst(str_replace('_', ' ', $patient->state)) }}
                            </span>
                        </td>
                        <td>{{ $patient->responsable ? $patient->responsable->name : 'Sin responsable' }}</td>
                        <td>{{ $patient->treatment->name }}</td>
                        <td>
                            @if($patient->medicalHistories->count() > 0)
                                <details>
                                    <summary>{{ $patient->medicalHistories->count() }} registro(s)</summary>
                                    <div class="historial-list">
                                        @foreach($patient->medicalHistories as $history)
                                            <div class="historial-item">
                                                <strong>{{ $history->date->format('d/m/Y') }}</strong> - 
                                                {{ $history->description }}
                                                @if($history->especialista)
                                                    <br><small>Por: {{ $history->especialista->name }}</small>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </details>
                            @else
                                Sin historial
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('patients.store') }}" method="POST" style="display: inline;">
                                @csrf
                                <input type="hidden" name="patient_id" value="{{ $patient->id }}">
                                <button type="submit" class="btn-save">
                                    Guardar
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @elseif(isset($query) && $query !== '')
        <div class="empty-state">
            <p>No se encontraron pacientes con "{{ $query }}".</p>
        </div>
    @else
        <div class="empty-state">
            <p>Ingresa un ID o nombre para buscar pacientes.</p>
        </div>
    @endif
</div>

