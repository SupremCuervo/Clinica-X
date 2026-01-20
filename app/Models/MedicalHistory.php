<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'date',
        'description',
        'employee_id',
        'consultation_type',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function patient(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function employee(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        // La tabla medical_histories usa especialista_id que apunta a especialistas
        return $this->belongsTo(Especialista::class, 'especialista_id');
    }

    /**
     * Alias para compatibilidad hacia atrás
     *
     * @deprecated Use employee() instead
     */
    public function especialista(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->employee();
    }
}
