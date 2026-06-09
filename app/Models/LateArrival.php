<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LateArrival extends Model
{
    protected $fillable = [
        'student_id',
        'fecha',
        'hora',
        'motivo',
        'tiene_excusa',
        'observacion',
    ];

    protected $casts = [
        'fecha'        => 'date',
        'tiene_excusa' => 'boolean',
    ];

    // Relación: Pertenece a un estudiante
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}