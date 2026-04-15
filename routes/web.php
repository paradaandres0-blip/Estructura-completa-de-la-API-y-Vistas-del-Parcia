<?php
use Illuminate\Support\Facades\Route;

// La ruta raíz debe cargar el login
Route::get('/', function () {
    return view('login');
});

Route::get('/productos', function () {
    return view('productos');
});