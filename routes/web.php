<?php

use App\Http\Controllers\Admin\CategoriaController as AdminCategoriaController;
use App\Http\Controllers\Admin\InstrumentoController as AdminInstrumentoController;
use App\Http\Controllers\Admin\VendaController as AdminVendaController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\FavoritoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InstrumentoController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\ApenasAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/instrumentos', [InstrumentoController::class, 'index'])->name('instrumentos.index');
Route::get('/instrumentos/{instrumento}', [InstrumentoController::class, 'show'])->name('instrumentos.show');
Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');
Route::get('/categorias/{categoria}', [CategoriaController::class, 'show'])->name('categorias.show');
Route::get('/contactos', [ContactoController::class, 'mostrar'])->name('contactos');
Route::post('/contactos', [ContactoController::class, 'enviar'])->name('contactos.enviar');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return auth()->user()->is_admin
            ? redirect()->route('admin.instrumentos.index')
            : redirect()->route('favoritos.index');
    })->name('dashboard');

    Route::get('/favoritos', [FavoritoController::class, 'index'])->name('favoritos.index');
    Route::post('/favoritos/{instrumento}', [FavoritoController::class, 'alternar'])->name('favoritos.alternar');

    Route::get('/compras', [CompraController::class, 'index'])->name('compras.index');
    Route::post('/instrumentos/{instrumento}/comprar', [CompraController::class, 'store'])->name('compras.store');

    Route::get('/perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/perfil', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/perfil', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', ApenasAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/instrumentos');
    Route::resource('instrumentos', AdminInstrumentoController::class)
        ->except('show')->parameters(['instrumentos' => 'instrumento']);
    Route::resource('categorias', AdminCategoriaController::class)
        ->except('show')->parameters(['categorias' => 'categoria']);
    Route::get('vendas', [AdminVendaController::class, 'index'])->name('vendas.index');
});

require __DIR__ . '/auth.php';
