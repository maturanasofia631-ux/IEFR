<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\LateArrival;
use Illuminate\Support\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $month = Carbon::now()->month;
        $year  = Carbon::now()->year;

        $stats = [
            'total_estudiantes' => Student::count(),
            'tardanzas_hoy'     => LateArrival::whereDate('fecha', $today)->count(),
            'tardanzas_mes'     => LateArrival::whereMonth('fecha', $month)
                                              ->whereYear('fecha', $year)
                                              ->count(),
            'tardanzas_anio'    => LateArrival::whereYear('fecha', $year)->count(),
            'con_excusa'        => LateArrival::whereYear('fecha', $year)
                                              ->where('tiene_excusa', true)
                                              ->count(),
            'sin_excusa'        => LateArrival::whereYear('fecha', $year)
                                              ->where('tiene_excusa', false)
                                              ->count(),
        ];

        return view('welcome', compact('stats'));
    }
}