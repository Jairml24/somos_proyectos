<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProfesionalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CanalCaptacionController;
use App\Http\Controllers\ReunionController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\UbicacionController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware('auth')->group(function () {
    Route::get('/inicio', fn() => Inertia::render('Inicio'))
        ->name('inicio');

    Route::get('/perfil', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/perfil', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Clientes
    Route::get('/clientes', [ClienteController::class, 'index'])
        ->name('clientes.index')->middleware('can:clientes.ver');
    Route::post('/clientes', [ClienteController::class, 'store'])
        ->name('clientes.store')->middleware('can:clientes.crear');
    Route::put('/clientes/{cliente}', [ClienteController::class, 'update'])
        ->name('clientes.update')->middleware('can:clientes.editar');
    Route::patch('/clientes/{cliente}/estado', [ClienteController::class, 'toggleEstado'])
        ->name('clientes.estado')->middleware('can:clientes.estado');
    Route::delete('/clientes/{cliente}', [ClienteController::class, 'destroy'])
        ->name('clientes.destroy')->middleware('can:clientes.eliminar');

        // Canales de captaci贸n
    Route::get('/canales-captacion', [CanalCaptacionController::class, 'index'])
        ->name('canales.index')->middleware('can:canales.ver');
    Route::post('/canales-captacion', [CanalCaptacionController::class, 'store'])
        ->name('canales.store')->middleware('can:canales.crear');
    Route::put('/canales-captacion/{canal}', [CanalCaptacionController::class, 'update'])
        ->name('canales.update')->middleware('can:canales.editar');
    Route::patch('/canales-captacion/{canal}/estado', [CanalCaptacionController::class, 'toggleEstado'])
        ->name('canales.estado')->middleware('can:canales.estado');
    Route::delete('/canales-captacion/{canal}', [CanalCaptacionController::class, 'destroy'])
        ->name('canales.destroy')->middleware('can:canales.eliminar');

    // Proveedores
    Route::get('/proveedores', [ProveedorController::class, 'index'])
        ->name('proveedores.index')->middleware('can:proveedores.ver');
    Route::post('/proveedores', [ProveedorController::class, 'store'])
        ->name('proveedores.store')->middleware('can:proveedores.crear');
    Route::put('/proveedores/{proveedor}', [ProveedorController::class, 'update'])
        ->name('proveedores.update')->middleware('can:proveedores.editar');
    Route::patch('/proveedores/{proveedor}/estado', [ProveedorController::class, 'toggleEstado'])
        ->name('proveedores.estado')->middleware('can:proveedores.estado');
    Route::delete('/proveedores/{proveedor}', [ProveedorController::class, 'destroy'])
        ->name('proveedores.destroy')->middleware('can:proveedores.eliminar');

    // Profesionales
    Route::get('/profesionales', [ProfesionalController::class, 'index'])
        ->name('profesionales.index')->middleware('can:profesionales.ver');
    Route::post('/profesionales', [ProfesionalController::class, 'store'])
        ->name('profesionales.store')->middleware('can:profesionales.crear');
    Route::put('/profesionales/{profesional}', [ProfesionalController::class, 'update'])
        ->name('profesionales.update')->middleware('can:profesionales.editar');
    Route::patch('/profesionales/{profesional}/estado', [ProfesionalController::class, 'toggleEstado'])
        ->name('profesionales.estado')->middleware('can:profesionales.estado');
    Route::delete('/profesionales/{profesional}', [ProfesionalController::class, 'destroy'])
        ->name('profesionales.destroy')->middleware('can:profesionales.eliminar');

    Route::get('/ubicaciones', [UbicacionController::class, 'index'])->name('ubicaciones.index')->middleware('can:ubicaciones.ver');
    Route::post('/ubicaciones', [UbicacionController::class, 'store'])->name('ubicaciones.store')->middleware('can:ubicaciones.crear');
    Route::put('/ubicaciones/{ubicacion}', [UbicacionController::class, 'update'])->name('ubicaciones.update')->middleware('can:ubicaciones.editar');
    Route::patch('/ubicaciones/{ubicacion}/estado', [UbicacionController::class, 'toggleEstado'])->name('ubicaciones.estado')->middleware('can:ubicaciones.estado');
    Route::delete('/ubicaciones/{ubicacion}', [UbicacionController::class, 'destroy'])->name('ubicaciones.destroy')->middleware('can:ubicaciones.eliminar');
    
        // Usuarios
    Route::get('/usuarios', [UserController::class, 'index'])
        ->name('usuarios.index')->middleware('can:usuarios.ver');
    Route::post('/usuarios', [UserController::class, 'store'])
        ->name('usuarios.store')->middleware('can:usuarios.crear');
    Route::put('/usuarios/{user}', [UserController::class, 'update'])
        ->name('usuarios.update')->middleware('can:usuarios.editar');
    Route::patch('/usuarios/{user}/estado', [UserController::class, 'toggleEstado'])
        ->name('usuarios.estado')->middleware('can:usuarios.estado');
    Route::delete('/usuarios/{user}', [UserController::class, 'destroy'])
        ->name('usuarios.destroy')->middleware('can:usuarios.eliminar');

    // Roles
    Route::get('/roles', [RoleController::class, 'index'])
        ->name('roles.index')->middleware('can:roles.ver');
    Route::post('/roles', [RoleController::class, 'store'])
        ->name('roles.store')->middleware('can:roles.crear');
    Route::put('/roles/{role}', [RoleController::class, 'update'])
        ->name('roles.update')->middleware('can:roles.editar');
    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])
        ->name('roles.destroy')->middleware('can:roles.eliminar');

    // Agenda
    Route::get('/agenda', [ReunionController::class, 'index'])
        ->name('agenda.index')->middleware('can:agenda.ver');
    Route::post('/agenda', [ReunionController::class, 'store'])
        ->name('agenda.store')->middleware('can:agenda.crear');
    Route::put('/agenda/{reunion}', [ReunionController::class, 'update'])
        ->name('agenda.update')->middleware('can:agenda.editar');
    Route::delete('/agenda/{reunion}', [ReunionController::class, 'destroy'])
        ->name('agenda.destroy')->middleware('can:agenda.eliminar');

      // Empresa
    Route::get('/empresa', [EmpresaController::class, 'index'])
        ->name('empresa.index')->middleware('can:empresa.ver');
    Route::put('/empresa', [EmpresaController::class, 'update'])
        ->name('empresa.update')->middleware('can:empresa.editar');
});

require __DIR__ . '/auth.php';