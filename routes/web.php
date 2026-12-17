<?php

use App\Http\Controllers\CargoController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\NivelController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('empleados.index');
});

Route::patch('empleados/{idempleado}/restore', [EmpleadoController::class, 'restore'])
    ->name('empleados.restore');
Route::delete('empleados/{idempleado}/force-delete', [EmpleadoController::class, 'forceDelete'])
    ->name('empleados.force-delete');

Route::resource('empleados', EmpleadoController::class);
Route::resource('cargos', CargoController::class);
Route::resource('niveles', NivelController::class)->parameters(['niveles' => 'nivel']);
