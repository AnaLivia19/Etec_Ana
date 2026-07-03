<?php

namespace App\Http\Controllers;

use App\Models\Evento;

class EventoController extends Controller
{
    public function index()
    {
        $eventos = Evento::orderBy('data')->get();

        return view('eventos', compact('eventos'));
    }
}