<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nombre',
        'grado',
        'codigo',
        'observaciones',
    ];

    // Relación: Un estudiante tiene muchas llegadas tarde
    public function lateArrivals(): HasMany
    {
        return $this->hasMany(LateArrival::class);
    }

    // Accessor: Cuántas veces llegó tarde este mes
    public function getLateThisMonthAttribute(): int
    {
        return $this->lateArrivals()
            ->whereMonth('fecha', now()->month)
            ->whereYear('fecha', now()->year)
            ->count();
    }

    // Accessor: Cuántas veces llegó tarde este año
    public function getLateThisYearAttribute(): int
    {
        return $this->lateArrivals()
            ->whereYear('fecha', now()->year)
            ->count();
    }
}