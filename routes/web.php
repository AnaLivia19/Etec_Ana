<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\SobreController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\ContatoController;
use App\Http\Controllers\AlunoController;
use App\Http\Controllers\AvisoController;

/*
Rotas Públicas
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/sobre', [SobreController::class, 'index'])->name('sobre');

Route::get('/cursos', [CursoController::class, 'index'])->name('cursos');

Route::get('/cursos/{slug}', [CursoController::class, 'show'])->name('curso.show');

Route::get('/eventos', [EventoController::class, 'index'])->name('eventos');

Route::get('/contato', [ContatoController::class, 'index'])->name('contato');

Route::get('/avisos', [AvisoController::class, 'index'])->name('avisos');


/*
Área do Aluno
*/

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [AlunoController::class, 'index'])
        ->name('dashboard');

    Route::get('/dashboard/avisos', [AvisoController::class, 'index'])
        ->name('avisos');
});


/*
Perfil
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


/*
Rota FallBack 404
*/

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});

require __DIR__.'/auth.php';