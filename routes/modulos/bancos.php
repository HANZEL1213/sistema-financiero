<?php

use App\Http\Controllers\BancoController;
use Illuminate\Support\Facades\Route;

/* Se carga desde routes/web.php, dentro del grupo con middleware 'acceso'. */
Route::resource('bancos', BancoController::class)
    ->only(['index', 'store', 'update', 'destroy'])
    ->whereNumber('banco');
