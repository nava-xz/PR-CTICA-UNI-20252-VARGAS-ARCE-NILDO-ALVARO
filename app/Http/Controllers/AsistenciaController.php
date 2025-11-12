<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AsistenciaController extends Controller
{
    public function index()
    {
        return view('asistencia');
    }

    public function getEventos()
    {
        $eventos = [
            [
                'title' => 'MB545-C (P) - CCLAB-1D',    
                'start' => '2025-06-24T09:00:00',
                'end'   => '2025-06-24T12:00:00',
                'color' => '#9ae6b4', // verde claro
                'extendedProps' => [
                    'docente' => 'Ramirez Tenorio, Julian',
                    'curso'   => 'Programación Orientada a Objetos'
                ]
            ],
            [
                'title' => 'San Pedro y San Pablo',
                'start' => '2025-06-29',
                'allDay' => true,
                'color' => '#f8d7da'
            ]
        ];

        return response()->json($eventos);
    }
}
