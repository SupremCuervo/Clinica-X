<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'profile_image',
        'status',
        'password_reset_code',
        'password_reset_code_expires_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'password_reset_code_expires_at' => 'datetime',
        ];
    }

    /**
     * Check if user is administrator
     */
    public function isAdministrator(): bool
    {
        return $this->role === UserRole::ADMIN;
    }

    /**
     * Check if user is employee (terapeuta)
     */
    public function isEmployee(): bool
    {
        return $this->role === UserRole::EMPLOYEE;
    }

    /**
     * Check if user is regular user (visitante)
     */
    public function isUser(): bool
    {
        return $this->role === UserRole::USER;
    }

    /**
     * Alias methods for backwards compatibility
     */
    public function isTerapeuta(): bool
    {
        return $this->isEmployee();
    }

    public function isVisitante(): bool
    {
        return $this->isUser();
    }

    /**
     * Get the URL to the profile photo
     */
    public function getProfilePhotoUrlAttribute(): ?string
    {
        if ($this->profile_image) {
            // Si es una URL completa (de Google), retornarla directamente
            if (filter_var($this->profile_image, FILTER_VALIDATE_URL)) {
                return $this->profile_image;
            }

            return asset('storage/'.$this->profile_image);
        }

        return null;
    }

    /**
     * Alias for profile_image for backwards compatibility
     */
    public function getProfilePhotoPathAttribute(): ?string
    {
        return $this->profile_image;
    }

    /**
     * Relationship with Employee (for users with role 'employee')
     */
    public function employee(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Employee::class);
    }

    /**
     * Relationship with saved patients (for users with role 'user')
     */
    public function savedPatients(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Patient::class, 'saved_patients', 'user_id', 'patient_id')
            ->withTimestamps();
    }

    /**
     * Relationship with sent messages
     */
    public function sentMessages(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    /**
     * Relationship with received messages
     */
    public function receivedMessages(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }
}
