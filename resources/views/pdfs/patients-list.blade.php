<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Lista de Pacientes - {{ $status === 'active' ? 'Activos' : 'Inactivos' }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 20px;
        }
        .header h1 {
            font-size: 24px;
            color: #1e40af;
            margin-bottom: 10px;
        }
        .header .clinic-info {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }
        .meta-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
            padding: 15px;
            background-color: #f8fafc;
            border-left: 4px solid #2563eb;
        }
        .meta-info div {
            flex: 1;
        }
        .meta-info strong {
            color: #1e40af;
            display: block;
            margin-bottom: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            page-break-inside: auto;
        }
        thead {
            background-color: #1e40af;
            color: white;
        }
        th {
            padding: 12px 8px;
            text-align: left;
            font-weight: bold;
            font-size: 11px;
            border: 1px solid #1e3a8a;
        }
        tbody tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }
        tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }
        td {
            padding: 10px 8px;
            border: 1px solid #e5e7eb;
            font-size: 11px;
        }
        .status-active {
            color: #059669;
            font-weight: bold;
        }
        .status-inactive {
            color: #dc2626;
            font-weight: bold;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #e5e7eb;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        .summary {
            margin-top: 20px;
            padding: 15px;
            background-color: #eff6ff;
            border-radius: 5px;
        }
        .summary strong {
            color: #1e40af;
            font-size: 13px;
        }
        @media print {
            body {
                padding: 10px;
            }
            .no-print {
                display: none;
            }
            table {
                font-size: 10px;
            }
            th, td {
                padding: 8px 5px;
            }
        }
        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 12px 24px;
            background-color: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        .print-button:hover {
            background-color: #1e40af;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <button class="print-button no-print" onclick="window.print()">
        <i class="fa-solid fa-print"></i> Imprimir / Guardar como PDF
    </button>

    <div class="header">
        <h1>LISTA DE PACIENTES {{ $status === 'active' ? 'ACTIVOS' : 'INACTIVOS' }}</h1>
        <div class="clinic-info">
            <p><strong>{{ App\Models\ClinicSetting::get('clinic_name', 'Clínica de Salud Mental') }}</strong></p>
            <p>Sistema de Gestión de Pacientes</p>
        </div>
    </div>

    <div class="meta-info">
        <div>
            <strong>Generado por:</strong>
            {{ $user->name }}
        </div>
        <div>
            <strong>Fecha de generación:</strong>
            {{ $date }}
        </div>
        <div>
            <strong>Total de pacientes:</strong>
            {{ $patients->count() }}
        </div>
    </div>

    @if($patients->count() > 0)
        <table>
            <thead>
                <tr>
                    <th style="width: 60px;">ID</th>
                    <th style="width: 120px;">Código</th>
                    <th>Nombre Completo</th>
                    <th style="width: 60px;">Edad</th>
                    <th style="width: 80px;">Género</th>
                    <th>Tratamiento</th>
                    <th style="width: 100px;">Estado</th>
                    <th style="width: 100px;">Fecha Ingreso</th>
                </tr>
            </thead>
            <tbody>
                @foreach($patients as $patient)
                <tr>
                    <td class="text-center">#{{ $patient->id }}</td>
                    <td>{{ $patient->patient_code ?? 'N/A' }}</td>
                    <td><strong>{{ $patient->full_name ?? $patient->name ?? 'N/A' }}</strong></td>
                    <td class="text-center">{{ $patient->age ?? 'N/A' }}</td>
                    <td class="text-center">
                        @if($patient->gender)
                            {{ $patient->gender === 'male' ? 'M' : ($patient->gender === 'female' ? 'F' : 'O') }}
                        @else
                            N/A
                        @endif
                    </td>
                    <td>
                        @if($patient->treatment)
                            {{ $patient->treatment->treatment_name ?? $patient->treatment->name ?? 'Sin tratamiento' }}
                        @else
                            Sin tratamiento
                        @endif
                    </td>
                    <td class="text-center">
                        <span class="status-{{ $patient->status === 'active' ? 'active' : 'inactive' }}">
                            {{ ucfirst(str_replace('_', ' ', $patient->status ?? 'N/A')) }}
                        </span>
                    </td>
                    <td class="text-center">
                        {{ $patient->admission_date ? $patient->admission_date->format('d/m/Y') : 'N/A' }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary">
            <strong>Resumen:</strong> Se muestran {{ $patients->count() }} paciente(s) {{ $status === 'active' ? 'activo(s)' : 'inactivo(s)' }}.
        </div>
    @else
        <div style="text-align: center; padding: 40px; color: #666;">
            <p style="font-size: 16px;">No hay pacientes {{ $status === 'active' ? 'activos' : 'inactivos' }} registrados.</p>
        </div>
    @endif

    <div class="footer">
        <p><strong>{{ App\Models\ClinicSetting::get('clinic_name', 'Clínica de Salud Mental') }}</strong> - Sistema de Gestión de Pacientes</p>
        <p>Este documento fue generado el {{ $date }} por {{ $user->name }}</p>
        <p style="margin-top: 10px; font-size: 9px; color: #999;">
            Información confidencial - Uso exclusivo del personal autorizado
        </p>
    </div>

    <script>
        // Auto-imprimir al cargar (opcional, puedes comentar esto si no lo quieres)
        // window.onload = function() {
        //     window.print();
        // }
    </script>
</body>
</html>

