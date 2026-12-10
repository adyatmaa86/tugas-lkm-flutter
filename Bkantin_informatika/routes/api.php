<?php

use App\Http\Controllers\MenuController;
use App\Http\Controllers\PesananController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Kantin Informatika
|--------------------------------------------------------------------------
|
| Prefix: /api
| GET    /api/menus           -> index   (semua menu)
| POST   /api/menus           -> store   (tambah menu)
| GET    /api/menus/{id}      -> show    (detail menu)
| PUT    /api/menus/{id}      -> update  (edit menu)
| DELETE /api/menus/{id}      -> destroy (hapus menu)
|
*/

Route::apiResource('menus', MenuController::class);
Route::get('pesanan', [PesananController::class, 'index']);
Route::post('pesanan', [PesananController::class, 'store']);

