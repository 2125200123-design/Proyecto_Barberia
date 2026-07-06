<?php

use Illuminate\Support\Facades\Route;

Route::get('/inicio', function () {return view('Inicio.inicio');});
Route::get('/estadisticas', function () {return view('Estadisticas.estadisticas');});
Route::get('/citas', function () {return view('Citas.citas');});
Route::get('/gestionar-citas', function () {return view('GestionarCitas.gestionar_citas');});
Route::get('/pagos', function () {return view('Pagos.pagos');});
    