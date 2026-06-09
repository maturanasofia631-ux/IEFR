<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\LateArrival;

class LandingController extends Controller
{
    public function index()
    {
        $stats = [
            'total_estudiantes'   => Student::count(),
            'tardanzas_hoy'       => LateArrival::whereDate('fecha', today())->count(),
            'tardanzas_mes'       => LateArrival::whereMonth('fecha', now()->month)->count(),
            'tardanzas_año'       => LateArrival::whereYear('fecha', now()->year)->count(),
            'con_excusa'          => LateArrival::where('tiene_excusa', true)->count(),
            'sin_excusa'          => LateArrival::where('tiene_excusa', false)->count(),
        ];

        return view('landing', compact('stats'));
    }
}