<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\StorePatientRequest;
use App\Models\Employee;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\PatientResponsible;
use App\Models\Treatment;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PatientController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user) {
            abort(403, 'No autorizado');
        }

        // Si no es una petición AJAX, redirigir a la página principal
        $xRequestedWith = $request->header('X-Requested-With');
        $isAjax = $request->ajax() ||
                  $request->wantsJson() ||
                  $xRequestedWith === 'XMLHttpRequest' ||
                  strtolower($xRequestedWith ?? '') === 'xmlhttprequest' ||
                  $request->get('ajax') === '1';

        if ($user->isUser()) {
            if (! $isAjax) {
                return redirect()->route('visitante');
            }

            try {
                // Cargar pacientes guardados con relaciones básicas
                $patients = $user->savedPatients()
                    ->with(['treatment', 'responsable'])
                    ->get();

                // Ordenar por fecha de creación del pivot (más recientes primero)
                $patients = $patients->sortByDesc(function ($patient) {
                    try {
                        // Intentar obtener la fecha del pivot
                        if (isset($patient->pivot) && $patient->pivot && isset($patient->pivot->created_at)) {
                            return $patient->pivot->created_at;
                        }

                        // Si no hay pivot, usar la fecha de creación del paciente
                        return $patient->created_at ?? now();
                    } catch (\Exception $e) {
                        // Si hay cualquier error, usar la fecha del paciente o ahora
                        return $patient->created_at ?? now();
                    }
                })->values();

                // Cargar user de responsable de forma segura para cada paciente
                foreach ($patients as $patient) {
                    try {
                        if ($patient->responsable && ! $patient->responsable->relationLoaded('user')) {
                            $patient->responsable->load('user');
                        }
                    } catch (\Exception $e) {
                        // Si falla, continuar sin user en responsable
                        \Log::debug('No se pudo cargar user del responsable: '.$e->getMessage());
                    }

                    // Cargar medicalHistories de forma segura
                    if (! $patient->relationLoaded('medicalHistories')) {
                        try {
                            if (Schema::hasTable('medical_histories')) {
                                $patient->load(['medicalHistories.especialista']);
                            } else {
                                $patient->setRelation('medicalHistories', collect());
                            }
                        } catch (\Exception $e) {
                            $patient->setRelation('medicalHistories', collect());
                        }
                    } else {
                        // Si ya está cargado, asegurarse de que especialista también esté cargado
                        foreach ($patient->medicalHistories as $history) {
                            if ($history && ! $history->relationLoaded('especialista')) {
                                try {
                                    $history->load('especialista');
                                } catch (\Exception $e) {
                                    // Continuar si hay error
                                }
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                \Log::error('Error al cargar pacientes guardados: '.$e->getMessage());
                \Log::error('Stack trace: '.$e->getTraceAsString());
                $patients = collect();
            }

            return view('visitante.pacientes-guardados', [
                'patients' => $patients,
            ]);
        }

        if ($user->isEmployee()) {
            if (! $isAjax) {
                return redirect()->route('terapeuta');
            }

            // Para terapeutas, mostrar solo pacientes activos asignados a ellos
            $employee = $user->employee;
            if (! $employee) {
                $employee = $user->employee()->create(['specialty' => '']);
            }

            $patients = Patient::where('responsible_employee_id', $employee->id)
                ->where('status', 'active')
                ->with(['treatment', 'responsable', 'medicalRecord'])
                ->orderBy('created_at', 'desc')
                ->get();

            return view('terapeuta.pacientes.index', [
                'patients' => $patients,
            ]);
        }

        abort(403, 'No autorizado');
    }

    public function consultar(Request $request): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isUser()) {
            abort(403, 'No autorizado');
        }

        // Si no es una petición AJAX, redirigir a la página principal
        // Verificar tanto ajax() como el header X-Requested-With de múltiples formas
        // También verificar el parámetro ajax=1 en la URL
        $xRequestedWith = $request->header('X-Requested-With');
        $isAjax = $request->ajax() ||
                  $request->wantsJson() ||
                  $xRequestedWith === 'XMLHttpRequest' ||
                  strtolower($xRequestedWith ?? '') === 'xmlhttprequest' ||
                  $request->get('ajax') === '1';

        if (! $isAjax) {
            $params = $request->only(['tab', 'q']);

            return redirect()->route('visitante')->with('loadConsultar', $params);
        }

        $activeTab = $request->get('tab', 'pacientes');
        $query = trim($request->get('q', ''));
        $patients = collect();
        $especialistas = collect();
        $terapeutaQuery = '';

        if ($activeTab === 'pacientes') {
            try {
                // Solo buscar pacientes si hay una query de búsqueda
                if (! empty($query)) {
                    $patientsQuery = Patient::query();

                    // Cargar relaciones de forma segura (incluyendo user del responsable)
                    $patientsQuery->with(['treatment', 'responsable']);

                    // Construir la búsqueda
                    $patientsQuery->where(function ($q) use ($query) {
                        // Si la búsqueda es numérica pura (solo dígitos), buscar por ID exacto
                        if (is_numeric($query) && ctype_digit($query)) {
                            $q->where('id', (int) $query);
                        } else {
                            // Buscar en nombre completo
                            $q->where('full_name', 'like', "%{$query}%");
                            // O buscar en código de paciente
                            $q->orWhere('patient_code', 'like', "%{$query}%");
                            // Si el query es numérico (pero no solo dígitos, ej: "1a"), también buscar por ID
                            if (is_numeric($query)) {
                                $q->orWhere('id', (int) $query);
                            }
                        }
                    });

                    $patients = $patientsQuery->orderBy('created_at', 'desc')->get();

                    // Cargar medicalHistories de forma segura para cada paciente
                    foreach ($patients as $patient) {
                        if (! $patient->relationLoaded('medicalHistories')) {
                            try {
                                if (Schema::hasTable('medical_histories')) {
                                    $patient->load(['medicalHistories.especialista']);
                                } else {
                                    $patient->setRelation('medicalHistories', collect());
                                }
                            } catch (\Exception $e) {
                                $patient->setRelation('medicalHistories', collect());
                            }
                        } else {
                            // Si ya está cargado, asegurarse de que especialista también esté cargado
                            foreach ($patient->medicalHistories as $history) {
                                if ($history && ! $history->relationLoaded('especialista')) {
                                    try {
                                        $history->load('especialista');
                                    } catch (\Exception $e) {
                                        // Continuar si hay error
                                    }
                                }
                            }
                        }
                    }

                    // Log para debugging (solo en desarrollo)
                    if (config('app.debug')) {
                        \Log::info('Búsqueda de pacientes', [
                            'query' => $query,
                            'count' => $patients->count(),
                            'sql' => $patientsQuery->toSql(),
                            'bindings' => $patientsQuery->getBindings(),
                        ]);
                    }
                } else {
                    // Si no hay query, devolver colección vacía
                    $patients = collect();
                }
            } catch (\Exception $e) {
                \Log::error('Error al buscar en tabla patients: '.$e->getMessage());
                \Log::error('Stack trace: '.$e->getTraceAsString());
                $patients = collect();
            }
        } else {
            $terapeutaQuery = $query;
            try {
                // Obtener todos los usuarios con role employee (terapeutas)
                $especialistasQuery = User::where('role', UserRole::EMPLOYEE)
                    ->with('employee')
                    ->orderBy('name');

                // Si hay query, filtrar por nombre
                if (! empty($query)) {
                    $especialistasQuery->where('name', 'like', "%{$query}%");
                }

                $especialistas = $especialistasQuery->get();
            } catch (\Exception $e) {
                \Log::error('Error al cargar especialistas: '.$e->getMessage());
                $especialistas = collect();
            }
        }

        return view('visitante.consultar', [
            'activeTab' => $activeTab,
            'patients' => $patients,
            'query' => $query,
            'especialistas' => $especialistas ?? collect(),
            'terapeutaQuery' => $terapeutaQuery ?? '',
        ]);
    }

    public function guardar(Patient $patient, Request $request): RedirectResponse|JsonResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isUser()) {
            abort(403, 'No autorizado');
        }

        // Verificar si ya está guardado
        if ($user->savedPatients()->where('patient_id', $patient->id)->exists()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Este paciente ya está guardado.',
                ], 400);
            }

            return back()->with('error', 'Este paciente ya está guardado.');
        }

        // Guardar el paciente
        $user->savedPatients()->attach($patient->id);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Paciente guardado correctamente.',
            ]);
        }

        return back()->with('success', 'Paciente guardado correctamente.');
    }

    public function eliminar(Patient $patient, Request $request): RedirectResponse|JsonResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isUser()) {
            abort(403, 'No autorizado');
        }

        // Verificar que el usuario tenga acceso a este paciente
        if (! $user->savedPatients()->where('patient_id', $patient->id)->exists()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes acceso a este paciente.',
                ], 403);
            }

            abort(403, 'No tienes acceso a este paciente.');
        }

        // Eliminar el paciente guardado
        $user->savedPatients()->detach($patient->id);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Paciente eliminado correctamente.',
            ]);
        }

        return back()->with('success', 'Paciente eliminado correctamente.');
    }

    public function search(Request $request): JsonResponse|View
    {
        $query = $request->get('q', '');

        if (empty($query)) {
            return view('visitante.consultar-pacientes', [
                'patients' => collect(),
                'query' => '',
            ]);
        }

        $patients = Patient::with(['treatment', 'medicalHistories', 'responsable'])
            ->where(function ($q) use ($query) {
                $q->where('full_name', 'like', "%{$query}%")
                    ->orWhere('patient_code', 'like', "%{$query}%");
                // Si la búsqueda es numérica, también buscar por ID
                if (is_numeric($query)) {
                    $q->orWhere('id', (int) $query);
                }
            })
            ->get();

        if ($request->expectsJson()) {
            return response()->json(['patients' => $patients]);
        }

        return view('visitante.consultar-pacientes', [
            'patients' => $patients,
            'query' => $query,
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isEmployee()) {
            abort(403, 'No autorizado');
        }

        // Si no es una petición AJAX, redirigir a la página principal
        $xRequestedWith = $request->header('X-Requested-With');
        $isAjax = $request->ajax() ||
                  $request->wantsJson() ||
                  $xRequestedWith === 'XMLHttpRequest' ||
                  strtolower($xRequestedWith ?? '') === 'xmlhttprequest' ||
                  $request->get('ajax') === '1';

        if (! $isAjax) {
            return redirect()->route('terapeuta');
        }

        return view('terapeuta.pacientes.create');
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $user = Auth::user();

        if (! $user) {
            abort(403, 'No autorizado');
        }

        // Determinar si es un visitante guardando un paciente existente o un terapeuta creando uno nuevo
        if ($user->isUser() && $request->has('patient_id')) {
            // Lógica para visitante guardando paciente existente
            $storeRequest = new StorePatientRequest;
            $storeRequest->merge($request->all());

            if (! $storeRequest->authorize()) {
                abort(403, 'No autorizado');
            }

            $patient = Patient::findOrFail($request->patient_id);

            // Verificar si ya está guardado
            if ($user->savedPatients()->where('patient_id', $patient->id)->exists()) {
                return back()->with('error', 'Este paciente ya está guardado.');
            }

            $user->savedPatients()->attach($patient->id);

            return back()->with('success', 'Paciente guardado correctamente.');
        }

        if ($user->isEmployee()) {
            // Lógica para terapeuta creando nuevo paciente
            // Validar usando las reglas y mensajes del FormRequest
            $createRequest = new \App\Http\Requests\CreatePatientRequest;
            $validated = $request->validate($createRequest->rules(), $createRequest->messages());

            $employee = $user->employee;
            if (! $employee) {
                $employee = $user->employee()->create(['specialty' => '']);
            }

            try {
                DB::beginTransaction();

                // Generar código de paciente
                $lastPatient = Patient::orderBy('id', 'desc')->first();
                $patientNumber = $lastPatient ? ((int) str_replace('PAT-', '', $lastPatient->patient_code ?? '0')) + 1 : 1;
                $patientCode = 'PAT-'.str_pad($patientNumber, 6, '0', STR_PAD_LEFT);

                // Mapear sexo del formulario al formato de la BD
                $gender = match ($validated['sexo']) {
                    'femenino' => 'female',
                    'masculino' => 'male',
                    'otro' => 'other',
                    default => 'other',
                };

                // Mapear tipo de ingreso del formulario al formato de la BD
                $admissionType = match (strtolower($validated['tipo_ingreso'] ?? 'Voluntario')) {
                    'voluntario' => 'voluntary',
                    'involuntario' => 'involuntary',
                    default => 'voluntary',
                };

                // Sanitizar y limpiar datos antes de guardar
                $patientData = [
                    'patient_code' => $patientCode,
                    'full_name' => trim($validated['nombre_completo']),
                    'age' => (int) $validated['edad'],
                    'gender' => $gender,
                    'nationality' => ! empty($validated['nacionalidad']) ? trim($validated['nacionalidad']) : null,
                    'marital_status' => ! empty($validated['estado_civil']) ? trim($validated['estado_civil']) : null,
                    'occupation' => ! empty($validated['ocupacion']) ? trim($validated['ocupacion']) : null,
                    'religion' => ! empty($validated['religión']) ? trim($validated['religión']) : null,
                    'address' => trim($validated['domicilio']),
                    'phone' => trim($validated['telefono']),
                    'admission_type' => $admissionType,
                    'admission_date' => now(),
                    'responsible_employee_id' => $employee->id,
                    'status' => 'active',
                ];

                // Crear paciente
                $patient = Patient::create($patientData);

                // Crear responsable con datos sanitizados
                PatientResponsible::create([
                    'patient_id' => $patient->id,
                    'full_name' => trim($validated['nombre_responsable']),
                    'relationship' => trim($validated['parentesco']),
                    'address' => trim($validated['domicilio-responsable']),
                    'email' => trim(strtolower($validated['email_responsable'])),
                    'phone' => trim($validated['telefono_contacto_responsable']),
                ]);

                // Crear registro médico con datos sanitizados
                MedicalRecord::create([
                    'patient_id' => $patient->id,
                    'admission_reason' => trim($validated['motivo_ingreso']),
                    'chronic_diseases' => ! empty($validated['enfermedades_cronicas']) ? trim($validated['enfermedades_cronicas']) : null,
                    'previous_surgeries' => ! empty($validated['cirugias_previas']) ? trim($validated['cirugias_previas']) : null,
                    'allergies' => ! empty($validated['alergias']) ? trim($validated['alergias']) : null,
                    'current_medications' => ! empty($validated['medicamentos_actuales']) ? trim($validated['medicamentos_actuales']) : null,
                    'psychiatric_history' => ! empty($validated['antecedentes_psiquiatricos']) ? trim($validated['antecedentes_psiquiatricos']) : null,
                    'family_diseases' => ! empty($validated['enfermedades_familiares']) ? trim($validated['enfermedades_familiares']) : null,
                ]);

                DB::commit();

                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Paciente registrado correctamente.',
                        'patient' => $patient,
                    ]);
                }

                return redirect()->route('terapeuta.pacientes')
                    ->with('success', 'Paciente registrado correctamente.');
            } catch (\Exception $e) {
                DB::rollBack();
                \Log::error('Error al crear paciente: '.$e->getMessage());
                \Log::error('Stack trace: '.$e->getTraceAsString());
                \Log::error('File: '.$e->getFile().' Line: '.$e->getLine());

                $errorMessage = 'Error al registrar el paciente. Por favor, intenta de nuevo.';
                // Siempre incluir el error en desarrollo
                $debugError = $e->getMessage().' en '.$e->getFile().':'.$e->getLine();
                if (config('app.debug')) {
                    $errorMessage .= ' Error: '.$debugError;
                }

                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => $errorMessage,
                        'error' => config('app.debug') ? $debugError : null,
                        'trace' => config('app.debug') ? $e->getTraceAsString() : null,
                    ], 500);
                }

                return back()->withInput()
                    ->with('error', $errorMessage);
            }
        }

        abort(403, 'No autorizado');
    }

    public function downloadList(Request $request): View
    {
        $user = Auth::user();

        if (! $user || ! $user->isEmployee()) {
            abort(403, 'No autorizado');
        }

        $employee = $user->employee;
        if (! $employee) {
            $employee = $user->employee()->create(['specialty' => '']);
        }

        $status = $request->get('status', 'active');

        // Obtener pacientes según el estado
        $patientsQuery = Patient::where('responsible_employee_id', $employee->id);

        if ($status === 'active') {
            $patientsQuery->where('status', 'active');
        } else {
            $patientsQuery->whereIn('status', ['inactive', 'discharged']);
        }

        $patients = $patientsQuery->with(['treatment', 'responsable'])
            ->orderBy('full_name')
            ->get();

        return view('pdfs.patients-list', [
            'patients' => $patients,
            'user' => $user,
            'employee' => $employee,
            'date' => now()->format('d/m/Y H:i:s'),
            'status' => $status,
        ]);
    }

    public function inactive(Request $request): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isEmployee()) {
            abort(403, 'No autorizado');
        }

        $employee = $user->employee;
        if (! $employee) {
            $employee = $user->employee()->create(['specialty' => '']);
        }

        // Si no es una petición AJAX, redirigir a la página principal
        $xRequestedWith = $request->header('X-Requested-With');
        $isAjax = $request->ajax() ||
                  $request->wantsJson() ||
                  $xRequestedWith === 'XMLHttpRequest' ||
                  strtolower($xRequestedWith ?? '') === 'xmlhttprequest' ||
                  $request->get('ajax') === '1';

        if (! $isAjax) {
            return redirect()->route('terapeuta');
        }

        // Para terapeutas, mostrar pacientes inactivos o dados de baja
        $patients = Patient::where('responsible_employee_id', $employee->id)
            ->whereIn('status', ['inactive', 'discharged'])
            ->with(['treatment', 'responsable', 'medicalRecord'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('terapeuta.pacientes.inactive', [
            'patients' => $patients,
        ]);
    }

    public function download(int $id): View
    {
        $user = Auth::user();

        if (! $user) {
            abort(403, 'No autorizado');
        }

        try {
            $patient = Patient::with(['treatment', 'responsable', 'responsibles'])
                ->findOrFail($id);
        } catch (\Exception $e) {
            \Log::error('Error al cargar paciente para descarga: '.$e->getMessage());
            abort(500, 'Error al cargar la información del paciente.');
        }

        if ($user->isUser()) {
            // Verificar que el usuario tenga acceso a este paciente
            if (! $user->savedPatients()->where('patient_id', $patient->id)->exists()) {
                abort(403, 'No tienes acceso a este paciente.');
            }

            // Mostrar la vista en una nueva ventana para imprimir/guardar como PDF
            return view('pdfs.patient', [
                'patient' => $patient,
                'user' => $user,
                'date' => now()->format('d/m/Y H:i:s'),
                'location' => \App\Models\ClinicSetting::get('clinic_name', 'Clínica de Salud Mental'),
            ]);
        }

        if ($user->isEmployee()) {
            $employee = $user->employee;
            if (! $employee) {
                $employee = $user->employee()->create(['specialty' => '']);
            }

            // Verificar que el terapeuta tenga acceso a este paciente
            if ($patient->responsible_employee_id !== $employee->id) {
                abort(403, 'No tienes acceso a este paciente.');
            }

            // Mostrar la vista en una nueva ventana para imprimir/guardar como PDF
            return view('pdfs.patient', [
                'patient' => $patient,
                'user' => $user,
                'date' => now()->format('d/m/Y H:i:s'),
                'location' => \App\Models\ClinicSetting::get('clinic_name', 'Clínica de Salud Mental'),
            ]);
        }

        abort(403, 'No autorizado');
    }

    public function show(int|Patient $id, Request $request): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user) {
            abort(403, 'No autorizado');
        }

        // Cargar relaciones básicas (incluyendo treatments para todos los usuarios)
        // No cargar medicalHistories aquí para evitar errores, se cargará después de forma segura
        $withRelations = ['treatment', 'treatments', 'responsable', 'responsibles', 'medicalRecord'];

        // Si $id es un modelo Patient, usarlo directamente; si no, buscarlo
        try {
            if ($id instanceof Patient) {
                $patient = $id;
                $patient->loadMissing($withRelations);
            } else {
                $patient = Patient::with($withRelations)->findOrFail($id);
            }

            // Cargar responsable.user de forma segura si responsable existe
            if ($patient->responsable) {
                try {
                    $patient->responsable->loadMissing('user');
                } catch (\Exception $e) {
                    \Log::debug('Error cargando responsable.user: '.$e->getMessage());
                }
            }
        } catch (\Exception $e) {
            \Log::error('Error al cargar paciente en show: '.$e->getMessage());
            \Log::error('Stack trace: '.$e->getTraceAsString());

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al cargar la información del paciente.',
                ], 500);
            }

            abort(500, 'Error al cargar la información del paciente.');
        }

        // Cargar todos los tratamientos ordenados por fecha (más reciente primero)
        // También cargar la relación employee.user para mostrar el nombre del terapeuta
        try {
            if (! $patient->relationLoaded('treatments')) {
                $patient->load(['treatments' => function ($query) {
                    $query->orderBy('start_date', 'desc')->orderBy('created_at', 'desc')
                        ->with(['employee.user']);
                }]);
            } else {
                // Si ya están cargados, cargar la relación employee.user
                foreach ($patient->treatments as $treatment) {
                    if (! $treatment->relationLoaded('employee')) {
                        $treatment->load('employee.user');
                    }
                }
            }
        } catch (\Exception $e) {
            $patient->setRelation('treatments', collect());
        }

        // Intentar cargar medicalHistories de forma segura
        try {
            if (! $patient->relationLoaded('medicalHistories')) {
                // Intentar cargar la relación solo si la tabla existe
                if (Schema::hasTable('medical_histories')) {
                    try {
                        // Primero cargar medicalHistories sin especialista
                        $patient->load(['medicalHistories' => function ($query) {
                            $query->orderBy('date', 'desc')->orderBy('created_at', 'desc');
                        }]);

                        // Luego intentar cargar especialista para cada history si la tabla especialistas existe
                        if (Schema::hasTable('especialistas')) {
                            foreach ($patient->medicalHistories as $history) {
                                if ($history && $history->especialista_id) {
                                    try {
                                        $history->load('especialista');
                                    } catch (\Exception $e) {
                                        // Continuar si hay error cargando especialista
                                        \Log::debug('Error cargando especialista para medical history: '.$e->getMessage());
                                    }
                                }
                            }
                        }
                    } catch (\Exception $e) {
                        \Log::error('Error al cargar medicalHistories: '.$e->getMessage());
                        $patient->setRelation('medicalHistories', collect());
                    }
                } else {
                    $patient->setRelation('medicalHistories', collect());
                }
            } else {
                // Si ya está cargado, asegurarse de que especialista también esté cargado
                if (Schema::hasTable('especialistas')) {
                    foreach ($patient->medicalHistories as $history) {
                        if ($history && $history->especialista_id && ! $history->relationLoaded('especialista')) {
                            try {
                                $history->load('especialista');
                            } catch (\Exception $e) {
                                // Continuar si hay error
                                \Log::debug('Error cargando especialista: '.$e->getMessage());
                            }
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            // Si hay cualquier error, establecer como colección vacía
            \Log::error('Error general al cargar medicalHistories: '.$e->getMessage());
            $patient->setRelation('medicalHistories', collect());
        }

        $isAjax = $request->ajax() ||
                  $request->wantsJson() ||
                  $request->header('X-Requested-With') === 'XMLHttpRequest' ||
                  strtolower($request->header('X-Requested-With') ?? '') === 'xmlhttprequest' ||
                  $request->get('ajax') === '1';

        if ($user->isUser()) {
            // Verificar que el usuario tenga acceso a este paciente
            if (! $user->savedPatients()->where('patient_id', $patient->id)->exists()) {
                abort(403, 'No tienes acceso a este paciente.');
            }

            if (! $isAjax) {
                return redirect()->route('visitante.pacientes-guardados');
            }

            return view('visitante.ver-paciente', [
                'patient' => $patient,
            ]);
        }

        if ($user->isEmployee()) {
            try {
                $employee = $user->employee;
                if (! $employee) {
                    $employee = $user->employee()->create(['specialty' => '']);
                }

                // Verificar que el terapeuta tenga acceso a este paciente
                // Solo verificar si el paciente tiene un responsable asignado
                if ($patient->responsible_employee_id && $patient->responsible_employee_id !== $employee->id) {
                    abort(403, 'No tienes acceso a este paciente.');
                }

                if (! $isAjax) {
                    return redirect()->route('terapeuta.pacientes');
                }

                return view('terapeuta.pacientes.show', [
                    'patient' => $patient,
                    'user' => $user,
                ]);
            } catch (\Exception $e) {
                \Log::error('Error en show paciente: '.$e->getMessage());
                \Log::error('Stack trace: '.$e->getTraceAsString());

                if ($isAjax) {
                    abort(500, 'Error al cargar la información del paciente: '.$e->getMessage());
                }

                return redirect()->route('terapeuta.pacientes.index')
                    ->with('error', 'Error al cargar la información del paciente.');
            }
        }

        abort(403, 'No autorizado');
    }

    public function edit(int $id, Request $request): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isEmployee()) {
            abort(403, 'No autorizado');
        }

        $employee = $user->employee;
        if (! $employee) {
            $employee = $user->employee()->create(['specialty' => '']);
        }

        $patient = Patient::with(['responsibles', 'medicalRecord'])->findOrFail($id);

        // Verificar que el terapeuta tenga acceso a este paciente
        if ($patient->responsible_employee_id !== $employee->id) {
            abort(403, 'No tienes acceso a este paciente.');
        }

        // Si no es una petición AJAX, redirigir a la página principal
        $xRequestedWith = $request->header('X-Requested-With');
        $isAjax = $request->ajax() ||
                  $request->wantsJson() ||
                  $xRequestedWith === 'XMLHttpRequest' ||
                  strtolower($xRequestedWith ?? '') === 'xmlhttprequest' ||
                  $request->get('ajax') === '1';

        if (! $isAjax) {
            return redirect()->route('terapeuta.pacientes.index');
        }

        // Mapear datos del paciente al formato del formulario
        $patientData = [
            'nombre_completo' => $patient->full_name,
            'edad' => $patient->age,
            'sexo' => match ($patient->gender) {
                'female' => 'femenino',
                'male' => 'masculino',
                'other' => 'otro',
                default => 'otro',
            },
            'nacionalidad' => $patient->nationality,
            'estado_civil' => $patient->marital_status,
            'ocupacion' => $patient->occupation,
            'religión' => $patient->religion,
            'domicilio' => $patient->address,
            'telefono' => $patient->phone,
            'tipo_ingreso' => match ($patient->admission_type) {
                'voluntary' => 'Voluntario',
                'involuntary' => 'Involuntario',
                default => 'Voluntario',
            },
        ];

        // Datos del responsable
        $responsable = $patient->responsibles->first();
        if ($responsable) {
            $patientData['nombre_responsable'] = $responsable->full_name;
            $patientData['parentesco'] = $responsable->relationship;
            $patientData['domicilio-responsable'] = $responsable->address;
            $patientData['email_responsable'] = $responsable->email;
            $patientData['telefono_contacto_responsable'] = $responsable->phone;
        } else {
            $patientData['nombre_responsable'] = '';
            $patientData['parentesco'] = '';
            $patientData['domicilio-responsable'] = '';
            $patientData['email_responsable'] = '';
            $patientData['telefono_contacto_responsable'] = '';
        }

        // Datos médicos
        if ($patient->medicalRecord) {
            $patientData['motivo_ingreso'] = $patient->medicalRecord->admission_reason;
            $patientData['enfermedades_cronicas'] = $patient->medicalRecord->chronic_diseases;
            $patientData['cirugias_previas'] = $patient->medicalRecord->previous_surgeries;
            $patientData['alergias'] = $patient->medicalRecord->allergies;
            $patientData['medicamentos_actuales'] = $patient->medicalRecord->current_medications;
            $patientData['antecedentes_psiquiatricos'] = $patient->medicalRecord->psychiatric_history;
            $patientData['enfermedades_familiares'] = $patient->medicalRecord->family_diseases;
        } else {
            $patientData['motivo_ingreso'] = '';
            $patientData['enfermedades_cronicas'] = '';
            $patientData['cirugias_previas'] = '';
            $patientData['alergias'] = '';
            $patientData['medicamentos_actuales'] = '';
            $patientData['antecedentes_psiquiatricos'] = '';
            $patientData['enfermedades_familiares'] = '';
        }

        return view('terapeuta.pacientes.edit', [
            'patient' => $patient,
            'patientData' => $patientData,
        ]);
    }

    public function update(int $id, Request $request): RedirectResponse|JsonResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isEmployee()) {
            abort(403, 'No autorizado');
        }

        $employee = $user->employee;
        if (! $employee) {
            $employee = $user->employee()->create(['specialty' => '']);
        }

        $patient = Patient::with(['responsibles', 'medicalRecord'])->findOrFail($id);

        // Verificar que el terapeuta tenga acceso a este paciente
        if ($patient->responsible_employee_id !== $employee->id) {
            abort(403, 'No tienes acceso a este paciente.');
        }

        // Validar usando las reglas y mensajes del FormRequest
        $updateRequest = new \App\Http\Requests\UpdatePatientRequest;
        $validated = $request->validate($updateRequest->rules(), $updateRequest->messages());

        try {
            DB::beginTransaction();

            // Mapear sexo del formulario al formato de la BD
            $gender = match ($validated['sexo']) {
                'femenino' => 'female',
                'masculino' => 'male',
                'otro' => 'other',
                default => 'other',
            };

            // Mapear tipo de ingreso del formulario al formato de la BD
            $admissionType = match (strtolower($validated['tipo_ingreso'] ?? 'Voluntario')) {
                'voluntario' => 'voluntary',
                'involuntario' => 'involuntary',
                default => 'voluntary',
            };

            // Actualizar datos del paciente
            $patient->update([
                'full_name' => trim($validated['nombre_completo']),
                'age' => (int) $validated['edad'],
                'gender' => $gender,
                'nationality' => ! empty($validated['nacionalidad']) ? trim($validated['nacionalidad']) : null,
                'marital_status' => ! empty($validated['estado_civil']) ? trim($validated['estado_civil']) : null,
                'occupation' => ! empty($validated['ocupacion']) ? trim($validated['ocupacion']) : null,
                'religion' => ! empty($validated['religión']) ? trim($validated['religión']) : null,
                'address' => trim($validated['domicilio']),
                'phone' => trim($validated['telefono']),
                'admission_type' => $admissionType,
            ]);

            // Actualizar o crear responsable
            $responsable = $patient->responsibles->first();
            if ($responsable) {
                $responsable->update([
                    'full_name' => trim($validated['nombre_responsable']),
                    'relationship' => trim($validated['parentesco']),
                    'address' => trim($validated['domicilio-responsable']),
                    'email' => trim(strtolower($validated['email_responsable'])),
                    'phone' => trim($validated['telefono_contacto_responsable']),
                ]);
            } else {
                PatientResponsible::create([
                    'patient_id' => $patient->id,
                    'full_name' => trim($validated['nombre_responsable']),
                    'relationship' => trim($validated['parentesco']),
                    'address' => trim($validated['domicilio-responsable']),
                    'email' => trim(strtolower($validated['email_responsable'])),
                    'phone' => trim($validated['telefono_contacto_responsable']),
                ]);
            }

            // Actualizar o crear registro médico
            if ($patient->medicalRecord) {
                $patient->medicalRecord->update([
                    'admission_reason' => trim($validated['motivo_ingreso']),
                    'chronic_diseases' => ! empty($validated['enfermedades_cronicas']) ? trim($validated['enfermedades_cronicas']) : null,
                    'previous_surgeries' => ! empty($validated['cirugias_previas']) ? trim($validated['cirugias_previas']) : null,
                    'allergies' => ! empty($validated['alergias']) ? trim($validated['alergias']) : null,
                    'current_medications' => ! empty($validated['medicamentos_actuales']) ? trim($validated['medicamentos_actuales']) : null,
                    'psychiatric_history' => ! empty($validated['antecedentes_psiquiatricos']) ? trim($validated['antecedentes_psiquiatricos']) : null,
                    'family_diseases' => ! empty($validated['enfermedades_familiares']) ? trim($validated['enfermedades_familiares']) : null,
                ]);
            } else {
                MedicalRecord::create([
                    'patient_id' => $patient->id,
                    'admission_reason' => trim($validated['motivo_ingreso']),
                    'chronic_diseases' => ! empty($validated['enfermedades_cronicas']) ? trim($validated['enfermedades_cronicas']) : null,
                    'previous_surgeries' => ! empty($validated['cirugias_previas']) ? trim($validated['cirugias_previas']) : null,
                    'allergies' => ! empty($validated['alergias']) ? trim($validated['alergias']) : null,
                    'current_medications' => ! empty($validated['medicamentos_actuales']) ? trim($validated['medicamentos_actuales']) : null,
                    'psychiatric_history' => ! empty($validated['antecedentes_psiquiatricos']) ? trim($validated['antecedentes_psiquiatricos']) : null,
                    'family_diseases' => ! empty($validated['enfermedades_familiares']) ? trim($validated['enfermedades_familiares']) : null,
                ]);
            }

            DB::commit();

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Paciente actualizado correctamente.',
                    'patient' => $patient->fresh(),
                ]);
            }

            return redirect()->route('terapeuta.pacientes.show', $patient->id)
                ->with('success', 'Paciente actualizado correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error al actualizar paciente: '.$e->getMessage());
            \Log::error('Stack trace: '.$e->getTraceAsString());

            $errorMessage = 'Error al actualizar el paciente. Por favor, intenta de nuevo.';
            if (config('app.debug')) {
                $errorMessage .= ' Error: '.$e->getMessage();
            }

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage,
                ], 500);
            }

            return back()->withInput()
                ->with('error', $errorMessage);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        $user = Auth::user();

        if (! $user) {
            return response()->json(['success' => false, 'message' => 'No autorizado'], 403);
        }

        $patient = Patient::findOrFail($id);

        if ($user->isUser()) {
            // Verificar que el usuario tenga acceso a este paciente
            if (! $user->savedPatients()->where('patient_id', $patient->id)->exists()) {
                return response()->json(['success' => false, 'message' => 'No tienes acceso a este paciente.'], 403);
            }

            $user->savedPatients()->detach($patient->id);

            return response()->json(['success' => true, 'message' => 'Paciente eliminado correctamente.']);
        }

        if ($user->isEmployee()) {
            $employee = $user->employee;
            if (! $employee) {
                $employee = $user->employee()->create(['specialty' => '']);
            }

            // Verificar que el terapeuta tenga acceso a este paciente
            if ($patient->responsible_employee_id !== $employee->id) {
                return response()->json(['success' => false, 'message' => 'No tienes acceso a este paciente.'], 403);
            }

            // No permitir eliminar, solo dar de baja
            return response()->json(['success' => false, 'message' => 'No se puede eliminar. Use la opción de baja.'], 400);
        }

        return response()->json(['success' => false, 'message' => 'No autorizado'], 403);
    }

    public function deactivate(int $id): JsonResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isEmployee()) {
            return response()->json(['success' => false, 'message' => 'No autorizado'], 403);
        }

        $employee = $user->employee;
        if (! $employee) {
            $employee = $user->employee()->create(['specialty' => '']);
        }

        $patient = Patient::findOrFail($id);

        // Verificar que el terapeuta tenga acceso a este paciente
        if ($patient->responsible_employee_id !== $employee->id) {
            return response()->json(['success' => false, 'message' => 'No tienes acceso a este paciente.'], 403);
        }

        $patient->update(['status' => 'inactive', 'discharge_date' => now()]);

        return response()->json(['success' => true, 'message' => 'Paciente dado de baja correctamente.']);
    }

    public function activate(int $id): JsonResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isEmployee()) {
            return response()->json(['success' => false, 'message' => 'No autorizado'], 403);
        }

        $employee = $user->employee;
        if (! $employee) {
            $employee = $user->employee()->create(['specialty' => '']);
        }

        $patient = Patient::findOrFail($id);

        // Verificar que el terapeuta tenga acceso a este paciente
        if ($patient->responsible_employee_id !== $employee->id) {
            return response()->json(['success' => false, 'message' => 'No tienes acceso a este paciente.'], 403);
        }

        $patient->update(['status' => 'active', 'discharge_date' => null]);

        return response()->json(['success' => true, 'message' => 'Paciente dado de alta correctamente.']);
    }

    public function storeTreatment(int $patient, Request $request): JsonResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isEmployee()) {
            return response()->json(['success' => false, 'message' => 'No autorizado'], 403);
        }

        $employee = $user->employee;
        if (! $employee) {
            $employee = $user->employee()->create(['specialty' => '']);
        }

        $patientModel = Patient::findOrFail($patient);

        // Verificar que el terapeuta tenga acceso a este paciente
        if ($patientModel->responsible_employee_id !== $employee->id) {
            return response()->json(['success' => false, 'message' => 'No tienes acceso a este paciente.'], 403);
        }

        $validated = $request->validate([
            'treatment_name' => 'required|string|max:255',
            'diagnosis' => 'nullable|string',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:active,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        try {
            $treatment = Treatment::create([
                'patient_id' => $patientModel->id,
                'employee_id' => $employee->id,
                'treatment_name' => $validated['treatment_name'],
                'diagnosis' => $validated['diagnosis'] ?? null,
                'description' => $validated['description'] ?? null,
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'] ?? null,
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Tratamiento asignado correctamente.',
                'treatment' => $treatment,
            ]);
        } catch (\Exception $e) {
            \Log::error('Error al crear tratamiento: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error al asignar el tratamiento. Por favor, intenta de nuevo.',
            ], 500);
        }
    }

    public function updateTreatment(int $patient, int $treatment, Request $request): JsonResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isEmployee()) {
            return response()->json(['success' => false, 'message' => 'No autorizado'], 403);
        }

        $employee = $user->employee;
        if (! $employee) {
            $employee = $user->employee()->create(['specialty' => '']);
        }

        $patientModel = Patient::findOrFail($patient);

        // Verificar que el terapeuta tenga acceso a este paciente
        if ($patientModel->responsible_employee_id !== $employee->id) {
            return response()->json(['success' => false, 'message' => 'No tienes acceso a este paciente.'], 403);
        }

        $treatmentModel = Treatment::findOrFail($treatment);

        // Verificar que el tratamiento pertenezca al paciente
        if ($treatmentModel->patient_id !== $patientModel->id) {
            return response()->json(['success' => false, 'message' => 'El tratamiento no pertenece a este paciente.'], 403);
        }

        $validated = $request->validate([
            'treatment_name' => 'required|string|max:255',
            'diagnosis' => 'nullable|string',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:active,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        try {
            $treatmentModel->update([
                'treatment_name' => $validated['treatment_name'],
                'diagnosis' => $validated['diagnosis'] ?? null,
                'description' => $validated['description'] ?? null,
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'] ?? null,
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Tratamiento actualizado correctamente.',
                'treatment' => $treatmentModel->fresh(),
            ]);
        } catch (\Exception $e) {
            \Log::error('Error al actualizar tratamiento: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el tratamiento. Por favor, intenta de nuevo.',
            ], 500);
        }
    }

    public function showReseta(int $patient, int $treatment, Request $request): View
    {
        $user = Auth::user();

        if (! $user || ! $user->isEmployee()) {
            abort(403, 'No autorizado');
        }

        $employee = $user->employee;
        if (! $employee) {
            $employee = $user->employee()->create(['specialty' => '']);
        }

        $patientModel = Patient::with(['responsibles', 'medicalRecord'])->findOrFail($patient);

        // Verificar que el terapeuta tenga acceso a este paciente
        if ($patientModel->responsible_employee_id !== $employee->id) {
            abort(403, 'No tienes acceso a este paciente.');
        }

        $treatmentModel = Treatment::with(['employee.user'])->findOrFail($treatment);

        // Verificar que el tratamiento pertenezca al paciente
        if ($treatmentModel->patient_id !== $patientModel->id) {
            abort(403, 'El tratamiento no pertenece a este paciente.');
        }

        $clinicaNombre = \App\Models\ClinicSetting::get('clinic_name', 'Clínica de Salud Mental');

        return view('terapeuta.pacientes.reseta', [
            'patient' => $patientModel,
            'treatment' => $treatmentModel,
            'clinicaNombre' => $clinicaNombre,
        ]);
    }

    public function getTreatmentData(int $patient, int $treatment, Request $request): JsonResponse
    {
        $user = Auth::user();

        if (! $user || ! $user->isEmployee()) {
            return response()->json(['success' => false, 'message' => 'No autorizado'], 403);
        }

        $employee = $user->employee;
        if (! $employee) {
            return response()->json(['success' => false, 'message' => 'No autorizado'], 403);
        }

        $patientModel = Patient::findOrFail($patient);
        if ($patientModel->responsible_employee_id !== $employee->id) {
            return response()->json(['success' => false, 'message' => 'No tienes acceso a este paciente.'], 403);
        }

        $treatmentModel = Treatment::findOrFail($treatment);
        if ($treatmentModel->patient_id !== $patientModel->id) {
            return response()->json(['success' => false, 'message' => 'El tratamiento no pertenece a este paciente.'], 403);
        }

        return response()->json([
            'success' => true,
            'treatment' => [
                'id' => $treatmentModel->id,
                'treatment_name' => $treatmentModel->treatment_name,
                'diagnosis' => $treatmentModel->diagnosis,
                'description' => $treatmentModel->description,
                'start_date' => $treatmentModel->start_date ? $treatmentModel->start_date->format('Y-m-d') : null,
                'end_date' => $treatmentModel->end_date ? $treatmentModel->end_date->format('Y-m-d') : null,
                'status' => $treatmentModel->status,
                'notes' => $treatmentModel->notes,
            ],
        ]);
    }
}
