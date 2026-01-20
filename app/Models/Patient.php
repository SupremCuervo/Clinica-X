<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Patient extends Model
{
    use HasFactory;

    protected $table = 'patients';

    protected $fillable = [
        'patient_code',
        'name',
        'full_name',
        'age',
        'gender',
        'nationality',
        'marital_status',
        'occupation',
        'religion',
        'address',
        'phone',
        'photo_path',
        'state',
        'status',
        'admission_type',
        'admission_date',
        'discharge_date',
        'responsible_employee_id',
        'treatment_id',
    ];

    protected function casts(): array
    {
        return [
            'admission_date' => 'date',
            'discharge_date' => 'date',
        ];
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if ($this->photo_path) {
            return asset('storage/'.$this->photo_path);
        }

        return null;
    }

    // Accessor para name (devuelve full_name si existe, sino name)
    public function getNameAttribute(): ?string
    {
        return $this->attributes['full_name'] ?? $this->attributes['name'] ?? null;
    }

    // Accessor para state (devuelve status si existe, sino state)
    public function getStateAttribute(): ?string
    {
        return $this->attributes['status'] ?? $this->attributes['state'] ?? null;
    }

    public function treatments(): HasMany
    {
        return $this->hasMany(Treatment::class);
    }

    // Relación singular para obtener el tratamiento
    // Si existe treatment_id, usar belongsTo, sino usar hasOne
    public function treatment()
    {
        // Verificar si el modelo tiene el atributo treatment_id
        // Si existe, usar belongsTo, sino usar hasOne
        if (isset($this->attributes['treatment_id']) || $this->treatment_id !== null) {
            return $this->belongsTo(Treatment::class, 'treatment_id');
        }

        // Si no existe treatment_id, usar hasOne para obtener el más reciente
        return $this->hasOne(Treatment::class)->latestOfMany('start_date');
    }

    public function medicalHistories(): HasMany
    {
        return $this->hasMany(MedicalHistory::class)->orderBy('date', 'desc');
    }

    public function medicalRecord(): HasOne
    {
        return $this->hasOne(MedicalRecord::class);
    }

    public function responsibles(): HasMany
    {
        return $this->hasMany(PatientResponsible::class);
    }

    public function savedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'saved_patients', 'patient_id', 'user_id')
            ->withTimestamps();
    }

    public function responsibleEmployee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'responsible_employee_id');
    }

    /**
     * Alias para compatibilidad hacia atrás
     *
     * @deprecated Use responsibleEmployee() instead
     */
    public function responsable(): BelongsTo
    {
        return $this->responsibleEmployee();
    }
}
