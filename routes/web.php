<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MascotaController;

Route::redirect('/', '/mascotas');
Route::resource('mascotas', MascotaController::class);