<?php

use App\Http\Controllers\CategoriaController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use Symfony\Component\Routing\Router;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');

})->middleware(['auth', 'verified'])->name('dashboard');
Route::get('contador', function () {
    return Inertia::render('contador');
})->middleware(['auth', 'verified'])->name('contador');

Route::get('categoria', function () {
    return Inertia::render('categoria');
})->middleware(['auth', 'verified'])->name('categoria');

route::get('categoria-data',[CategoriaController::class, 'listarCategorias']);
route::post('categoria-data',[CategoriaController::class, 'guardarCategoria']);

route::put('categoria-data/{id_categoria}',[CategoriaController::class, 'actualizarCategoria']);

route::delete('categoria-data/{id_categoria}',[CategoriaController::class, 'eliminarCategoria']);



 



 










require __DIR__.'/settings.php';