<?php

use App\Http\Controllers\BancoController;
use App\Http\Controllers\BancoDocumentoController;
use Illuminate\Support\Facades\Route;

/* Se carga desde routes/web.php, dentro del grupo con middleware 'acceso'. */
Route::resource('bancos', BancoController::class)
    ->only(['index', 'store', 'update', 'destroy'])
    ->whereNumber('banco');

// "destroy" desactiva; esta ruta borra de verdad, solo si el banco no está en uso.
Route::delete('bancos/{banco}/eliminar', [BancoController::class, 'eliminar'])
    ->whereNumber('banco')
    ->name('bancos.eliminar');

// scoped(): el documento de la URL tiene que ser de ese banco; si no, responde 404.
Route::resource('bancos.documentos', BancoDocumentoController::class)
    ->only(['store', 'show', 'destroy'])
    ->scoped()
    ->whereNumber(['banco', 'documento']);
