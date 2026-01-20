<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Especialista extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'especialistas';

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'profile_photo_path',
        'specialty',
        'nombre_completo',
        'cedula_profesional',
        'rfc',
        'curp',
        'grado_maximo_estudio',
        'ano_titulacion',
        'posgrados_certificaciones',
        'anos_experiencia',
        'experiencia_especifica',
        'enfoque_terapeutico',
        'publicaciones_investigaciones',
        'horario_consulta',
        'ubicacion_consultorio',
        'numero_empleado',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getProfilePhotoUrlAttribute(): ?string
    {
        if ($this->profile_photo_path) {
            return asset('storage/'.$this->profile_photo_path);
        }

        return null;
    }

    public function medicalHistories(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(MedicalHistory::class, 'especialista_id');
    }

    public function conversations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Conversation::class, 'especialista_id');
    }
}
