<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Información del Paciente - {{ $patient->full_name ?? $patient->name }}</title>
    <link rel="stylesheet" href="{{ asset('css/font-awesome/css/all.min.css') }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 15px;
            font-size: 11px;
            line-height: 1.5;
            color: #2c3e50;
            background: #fff;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 18px;
        }
        .header h1 {
            font-size: 22px;
            color: #1e40af;
            margin-bottom: 8px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .header .clinic-info {
            font-size: 13px;
            color: #64748b;
            font-weight: 500;
        }
        .info-section {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        .info-section h2 {
            font-size: 15px;
            color: #1e40af;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 2px solid #2563eb;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-top: 12px;
        }
        .info-row {
            padding: 8px 10px;
            background: linear-gradient(to right, #f8fafc 0%, #ffffff 100%);
            border-left: 3px solid #2563eb;
            border-radius: 4px;
            font-size: 10px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .label {
            font-weight: 600;
            color: #1e40af;
            display: block;
            margin-bottom: 4px;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .value {
            font-size: 11px;
            color: #1f2937;
            display: inline-block;
            word-wrap: break-word;
        }
        .value strong {
            display: inline;
            font-weight: 600;
            color: #111827;
        }
        .photo {
            max-width: 120px;
            max-height: 120px;
            margin: 10px auto;
            border: 2px solid #e5e7eb;
            border-radius: 6px;
            display: block;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 2px solid #e5e7eb;
            text-align: center;
            font-size: 9px;
            color: #64748b;
            page-break-inside: avoid;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
            font-size: 10px;
            page-break-inside: auto;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border-radius: 6px;
            overflow: hidden;
        }
        thead {
            background: linear-gradient(135deg, #1e40af 0%, #2563eb 100%);
            color: white;
        }
        th, td {
            border: 1px solid #e5e7eb;
            padding: 8px 6px;
            text-align: left;
            font-size: 10px;
        }
        th {
            font-weight: 600;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        tbody tr {
            transition: background-color 0.2s;
        }
        tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }
        tbody tr:hover {
            background-color: #eff6ff;
        }
        @media print {
            body {
                margin: 8px;
            }
            .no-print {
                display: none;
            }
            .info-section {
                page-break-inside: avoid;
            }
            .info-row {
                page-break-inside: avoid;
            }
        }
        .print-button {
            position: fixed;
            top: 15px;
            right: 15px;
            padding: 12px 24px;
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
            transition: all 0.3s;
        }
        .print-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(0,0,0,0.3);
        }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: 600;
            text-transform: capitalize;
            letter-spacing: 0.3px;
        }
        .badge-active {
            background-color: #059669;
            color: white;
        }
        .badge-inactive {
            background-color: #dc2626;
            color: white;
        }
        .badge-discharged {
            background-color: #6c757d;
            color: white;
        }
        .full-width {
            grid-column: 1 / -1;
        }
        .two-columns {
            grid-column: span 2;
        }
        .highlight-box {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border-left: 4px solid #2563eb;
            padding: 12px;
            border-radius: 6px;
            margin: 8px 0;
        }
    </style>
</head>
<body>
    <button class="print-button no-print" onclick="window.print()">
        <i class="fa-solid fa-print"></i> Imprimir / Guardar como PDF
    </button>

    <div class="header">
        <h1>INFORMACIÓN DEL PACIENTE</h1>
        <div class="clinic-info">
            <p><strong>{{ App\Models\ClinicSetting::get('clinic_name', 'Clínica de Salud Mental') }}</strong></p>
            <p>Sistema de Gestión de Pacientes</p>
        </div>
    </div>

    <div class="info-section">
        <h2>Datos Personales</h2>
        <div class="info-grid">
            <div class="info-row">
                <span class="label">Código</span>
                <span class="value"><strong>{{ trim($patient->patient_code ?? $patient->id) }}</strong></span>
            </div>
            <div class="info-row two-columns">
                <span class="label">Nombre Completo</span>
                <span class="value"><strong>{{ trim($patient->full_name ?? $patient->name ?? 'N/A') }}</strong></span>
            </div>
            <div class="info-row">
                <span class="label">Edad</span>
                <span class="value">{{ $patient->age ?? 'N/A' }} años</span>
            </div>
            <div class="info-row">
                <span class="label">Sexo</span>
                <span class="value">
                    @if($patient->gender)
                        {{ $patient->gender === 'male' ? 'Masculino' : ($patient->gender === 'female' ? 'Femenino' : 'Otro') }}
                    @else
                        N/A
                    @endif
                </span>
            </div>
            <div class="info-row">
                <span class="label">Estado</span>
                <span class="value">
                    @php
                        $status = $patient->status ?? $patient->state ?? 'active';
                        $statusTranslated = match (strtolower($status)) {
                            'active' => 'Activo',
                            'inactive' => 'Inactivo',
                            'discharged' => 'Alta',
                            default => ucfirst(str_replace('_', ' ', $status)),
                        };
                    @endphp
                    <span class="badge badge-{{ $status }}">
                        {{ $statusTranslated }}
                    </span>
                </span>
            </div>
            @if($patient->nationality)
            <div class="info-row">
                <span class="label">Nacionalidad</span>
                <span class="value">{{ $patient->nationality }}</span>
            </div>
            @endif
            @if($patient->marital_status)
            <div class="info-row">
                <span class="label">Estado Civil</span>
                <span class="value">{{ $patient->marital_status }}</span>
            </div>
            @endif
            @if($patient->occupation)
            <div class="info-row">
                <span class="label">Ocupación</span>
                <span class="value">{{ $patient->occupation }}</span>
            </div>
            @endif
            @if($patient->religion)
            <div class="info-row">
                <span class="label">Religión</span>
                <span class="value">{{ $patient->religion }}</span>
            </div>
            @endif
            @if($patient->phone)
            <div class="info-row">
                <span class="label">Teléfono</span>
                <span class="value">{{ $patient->phone }}</span>
            </div>
            @endif
            @if($patient->admission_date)
            <div class="info-row">
                <span class="label">Fecha de Ingreso</span>
                <span class="value">{{ $patient->admission_date->format('d/m/Y') }}</span>
            </div>
            @endif
            @if($patient->discharge_date)
            <div class="info-row">
                <span class="label">Fecha de Alta</span>
                <span class="value">{{ $patient->discharge_date->format('d/m/Y') }}</span>
            </div>
            @endif
            @if($patient->admission_type)
            <div class="info-row">
                <span class="label">Tipo de Ingreso</span>
                <span class="value">
                    @php
                        $admissionType = $patient->admission_type;
                        // Si está en inglés, traducirlo; si ya está en español, usarlo directamente
                        $admissionTypeTranslated = match (strtolower($admissionType)) {
                            'voluntary', 'voluntario' => 'Voluntario',
                            'involuntary', 'involuntario' => 'Involuntario',
                            default => ucfirst($admissionType),
                        };
                    @endphp
                    {{ $admissionTypeTranslated }}
                </span>
            </div>
            @endif
            @if($patient->address)
            <div class="info-row full-width">
                <span class="label">Domicilio</span>
                <span class="value">{{ $patient->address }}</span>
            </div>
            @endif
            @if($patient->photo_path)
            <div class="info-row">
                <span class="label">Foto</span>
                <img src="{{ asset('storage/' . $patient->photo_path) }}" alt="Foto del paciente" class="photo">
            </div>
            @endif
        </div>
    </div>

    @php
        try {
            $responsables = $patient->responsibles ?? collect();
        } catch (\Exception $e) {
            $responsables = collect();
        }
    @endphp
    @if($responsables->count() > 0)
    <div class="info-section">
        <h2>Responsables o Tutores Legales</h2>
        <div class="info-grid">
            @foreach($responsables as $responsable)
            <div class="info-row two-columns">
                <span class="label">Responsable</span>
                <span class="value"><strong>{{ trim($responsable->full_name ?? 'N/A') }}</strong></span>
            </div>
            @if($responsable->relationship)
            <div class="info-row">
                <span class="label">Parentesco</span>
                <span class="value">{{ $responsable->relationship }}</span>
            </div>
            @endif
            @if($responsable->email)
            <div class="info-row">
                <span class="label">Email</span>
                <span class="value">{{ $responsable->email }}</span>
            </div>
            @endif
            @if($responsable->phone)
            <div class="info-row">
                <span class="label">Teléfono</span>
                <span class="value">{{ $responsable->phone }}</span>
            </div>
            @endif
            @if($responsable->address)
            <div class="info-row full-width">
                <span class="label">Domicilio</span>
                <span class="value">{{ $responsable->address }}</span>
            </div>
            @endif
            @endforeach
        </div>
    </div>
    @endif

    @php
        try {
            $medicalRecord = $patient->medicalRecord;
        } catch (\Exception $e) {
            $medicalRecord = null;
        }
    @endphp
    @if($medicalRecord)
    <div class="info-section">
        <h2>Historia Clínica</h2>
        <div class="info-grid">
            @if($medicalRecord->admission_reason)
            <div class="info-row full-width highlight-box">
                <span class="label">Motivo de Ingreso</span>
                <span class="value">{{ $medicalRecord->admission_reason }}</span>
            </div>
            @endif
            @if($medicalRecord->chronic_diseases)
            <div class="info-row full-width">
                <span class="label">Enfermedades Crónicas</span>
                <span class="value">{{ $medicalRecord->chronic_diseases }}</span>
            </div>
            @endif
            @if($medicalRecord->previous_surgeries)
            <div class="info-row full-width">
                <span class="label">Cirugías Previas</span>
                <span class="value">{{ $medicalRecord->previous_surgeries }}</span>
            </div>
            @endif
            @if($medicalRecord->allergies)
            <div class="info-row full-width">
                <span class="label">Alergias Conocidas</span>
                <span class="value">{{ $medicalRecord->allergies }}</span>
            </div>
            @endif
            @if($medicalRecord->current_medications)
            <div class="info-row full-width">
                <span class="label">Medicamentos Actuales</span>
                <span class="value">{{ $medicalRecord->current_medications }}</span>
            </div>
            @endif
            @if($medicalRecord->psychiatric_history)
            <div class="info-row full-width">
                <span class="label">Antecedentes Psiquiátricos</span>
                <span class="value">{{ $medicalRecord->psychiatric_history }}</span>
            </div>
            @endif
            @if($medicalRecord->family_diseases)
            <div class="info-row full-width">
                <span class="label">Enfermedades Familiares</span>
                <span class="value">{{ $medicalRecord->family_diseases }}</span>
            </div>
            @endif
        </div>
    </div>
    @endif

    @php
        try {
            $treatment = $patient->treatment;
        } catch (\Exception $e) {
            $treatment = null;
        }
    @endphp
    @if($treatment)
    <div class="info-section">
        <h2>Tratamiento</h2>
        <div class="info-grid">
            <div class="info-row two-columns">
                <span class="label">Nombre del Tratamiento</span>
                <span class="value"><strong>{{ $treatment->treatment_name ?? $treatment->name ?? 'Sin tratamiento' }}</strong></span>
            </div>
            @if($treatment->start_date)
            <div class="info-row">
                <span class="label">Fecha de Inicio</span>
                <span class="value">{{ $treatment->start_date->format('d/m/Y') }}</span>
            </div>
            @endif
            @if($treatment->diagnosis)
            <div class="info-row full-width highlight-box">
                <span class="label">Diagnóstico</span>
                <span class="value">{{ $treatment->diagnosis }}</span>
            </div>
            @endif
            @if($treatment->description)
            <div class="info-row full-width">
                <span class="label">Descripción</span>
                <span class="value">{{ $treatment->description }}</span>
            </div>
            @endif
            @if($treatment->end_date)
            <div class="info-row">
                <span class="label">Fecha de Fin</span>
                <span class="value">{{ $treatment->end_date->format('d/m/Y') }}</span>
            </div>
            @endif
            @if($treatment->status)
            <div class="info-row">
                <span class="label">Estado del Tratamiento</span>
                <span class="value">{{ ucfirst($treatment->status) }}</span>
            </div>
            @endif
        </div>
    </div>
    @endif

    @php
        try {
            $histories = $patient->medicalHistories ?? collect();
        } catch (\Exception $e) {
            $histories = collect();
        }
    @endphp
    @if($histories->count() > 0)
    <div class="info-section">
        <h2>Historial Médico</h2>
        <table>
            <thead>
                <tr>
                    <th style="width: 90px;">Fecha</th>
                    <th>Descripción</th>
                    <th style="width: 130px;">Especialista</th>
                    <th style="width: 110px;">Tipo de Consulta</th>
                </tr>
            </thead>
            <tbody>
                @foreach($histories as $history)
                <tr>
                    <td><strong>{{ $history->date->format('d/m/Y') }}</strong></td>
                    <td>{{ $history->description }}</td>
                    <td>
                        @php
                            try {
                                $especialistaName = $history->employee && $history->employee->user 
                                    ? $history->employee->user->name 
                                    : ($history->especialista ? $history->especialista->name : 'N/A');
                            } catch (\Exception $e) {
                                $especialistaName = 'N/A';
                            }
                        @endphp
                        {{ $especialistaName }}
                    </td>
                    <td>{{ $history->consultation_type ?? 'N/A' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <div class="footer">
        <p><strong>{{ App\Models\ClinicSetting::get('clinic_name', 'Clínica de Salud Mental') }}</strong> - Sistema de Gestión de Pacientes</p>
        <p><strong>Generado por:</strong> {{ $user->name ?? 'Usuario' }} | <strong>Fecha:</strong> {{ $date }}</p>
        <p style="margin-top: 10px; font-size: 8px; color: #94a3b8;">
            @if($user && $user->isUser())
                Información del paciente
            @else
                Información confidencial - Uso exclusivo del personal autorizado
            @endif
        </p>
    </div>
</body>
</html>
