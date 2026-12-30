<?php

use App\Http\Controllers\MachoteController;
use Illuminate\Support\Facades\Route;

/* Se carga desde routes/web.php, dentro del grupo con middleware 'acceso'. */
Route::resource('machotes', MachoteController::class)
    ->only(['index', 'store', 'show', 'update', 'destroy'])
    ->whereNumber('machote');
