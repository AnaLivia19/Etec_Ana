<?php

namespace App\Http\Controllers;

use App\Models\Curso;

class CursoController extends Controller
{
    public function index()
    {
        $cursos = Curso::all();

        return view('cursos', compact('cursos'));
    }

    public function show($slug)
    {
        $curso = Curso::where('slug', $slug)->firstOrFail();

        return view('curso-detalhes', compact('curso'));
    }
}