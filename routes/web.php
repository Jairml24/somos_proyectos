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
use App\Http\Controllers\TipoProyectoController;
use App\Http\Controllers\TipoTerrenoController;
use App\Http\Controllers\FormaPagoController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\ReniecController;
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

    
    // Tipos de proyecto
    Route::get('/tipos-proyecto', [TipoProyectoController::class, 'index'])
        ->name('tipos_proyecto.index')->middleware('can:tipos_proyecto.ver');
    Route::post('/tipos-proyecto', [TipoProyectoController::class, 'store'])
        ->name('tipos_proyecto.store')->middleware('can:tipos_proyecto.crear');
    Route::put('/tipos-proyecto/{tipo}', [TipoProyectoController::class, 'update'])
        ->name('tipos_proyecto.update')->middleware('can:tipos_proyecto.editar');
    Route::patch('/tipos-proyecto/{tipo}/estado', [TipoProyectoController::class, 'toggleEstado'])
        ->name('tipos_proyecto.estado')->middleware('can:tipos_proyecto.estado');
    Route::delete('/tipos-proyecto/{tipo}', [TipoProyectoController::class, 'destroy'])
        ->name('tipos_proyecto.destroy')->middleware('can:tipos_proyecto.eliminar');

    // Tipos de terreno
    Route::get('/tipos-terreno', [TipoTerrenoController::class, 'index'])
        ->name('tipos_terreno.index')->middleware('can:tipos_terreno.ver');
    Route::post('/tipos-terreno', [TipoTerrenoController::class, 'store'])
        ->name('tipos_terreno.store')->middleware('can:tipos_terreno.crear');
    Route::put('/tipos-terreno/{terreno}', [TipoTerrenoController::class, 'update'])
        ->name('tipos_terreno.update')->middleware('can:tipos_terreno.editar');
    Route::patch('/tipos-terreno/{terreno}/estado', [TipoTerrenoController::class, 'toggleEstado'])
        ->name('tipos_terreno.estado')->middleware('can:tipos_terreno.estado');
    Route::delete('/tipos-terreno/{terreno}', [TipoTerrenoController::class, 'destroy'])
        ->name('tipos_terreno.destroy')->middleware('can:tipos_terreno.eliminar');

    // Formas de pago
    Route::get('/formas-pago', [FormaPagoController::class, 'index'])
        ->name('formas_pago.index')->middleware('can:formas_pago.ver');
    Route::post('/formas-pago', [FormaPagoController::class, 'store'])
        ->name('formas_pago.store')->middleware('can:formas_pago.crear');
    Route::put('/formas-pago/{forma}', [FormaPagoController::class, 'update'])
        ->name('formas_pago.update')->middleware('can:formas_pago.editar');
    Route::patch('/formas-pago/{forma}/estado', [FormaPagoController::class, 'toggleEstado'])
        ->name('formas_pago.estado')->middleware('can:formas_pago.estado');
    Route::delete('/formas-pago/{forma}', [FormaPagoController::class, 'destroy'])
        ->name('formas_pago.destroy')->middleware('can:formas_pago.eliminar');
    
    // Ubicaciones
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
        Route::patch('/agenda/{reunion}/estado', [ReunionController::class, 'cambiarEstado'])
        ->name('agenda.estado')->middleware('can:agenda.editar');

      // Empresa
    Route::get('/empresa', [EmpresaController::class, 'index'])
        ->name('empresa.index')->middleware('can:empresa.ver');
    Route::put('/empresa', [EmpresaController::class, 'update'])
        ->name('empresa.update')->middleware('can:empresa.editar');



            // Backups
    Route::get('/backups', [BackupController::class, 'index'])
        ->name('backups.index')->middleware('can:backups.ver');

    Route::post('/backups', [BackupController::class, 'store'])
        ->name('backups.store')->middleware('can:backups.crear');

    Route::get('/backups/{filename}/download', [BackupController::class, 'download'])
        ->where('filename', '[A-Za-z0-9._-]+')
        ->name('backups.download')->middleware('can:backups.descargar');

    Route::delete('/backups/{filename}', [BackupController::class, 'destroy'])
        ->where('filename', '[A-Za-z0-9._-]+')
        ->name('backups.destroy')->middleware('can:backups.eliminar');


   //busqueda RENIEC
   Route::get('/reniec/{dni}', [ReniecController::class, 'buscar'])
        ->where('dni', '[0-9]{8}')->middleware('throttle:30,1')->name('reniec.buscar');
});

require __DIR__ . '/auth.php';