<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\DolarController;
use App\Http\Controllers\PresupuestoController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/', function(){
    return redirect('/presupuestos');
});

Route::resource('dolar', DolarController::class);
Route::resource('materiales', MaterialController::class);
Route::get('catalogo/{tipo}', [MaterialController::class, 'catalogo'])->name('catalogo');
Route::resource('presupuestos', PresupuestoController::class);
Route::get('presupuesto/actualizar/{id}', [PresupuestoController::class, 'actualizar'])->name('presupuesto.actualizar');

