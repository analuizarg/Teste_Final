<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\PublicacaoController;
use App\Http\Controllers\AvaliacaoController;
use App\Http\Controllers\HomeController;


Route::get('/', function () {
    return view('home');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('usuario', UsuarioController::class);
    Route::resource('empresa', EmpresaController::class);
    Route::resource('publicacao', PublicacaoController::class);
    Route::resource('avaliacao', AvaliacaoController::class);
    Route::resource('home', HomeController::class);
});


require __DIR__.'/auth.php';
