<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'specialty',
        'professional_license',
        'rfc',
        'curp',
        'max_education_level',
        'graduation_year',
        'postgraduate_certifications',
        'years_of_experience',
        'specific_experience',
        'therapeutic_approach',
        'publications_research',
        'consultation_schedule',
        'office_location',
        'employee_number',
    ];

    protected function casts(): array
    {
        return [
            'graduation_year' => 'integer',
            'years_of_experience' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
