<?php

use Illuminate\Support\Facades\Route;
 use App\Http\Controllers\TehsilsController;
 use App\Http\Controllers\Tehsils_2Controller;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/map', function () {
    return view('map');
});

Route::get('/map_2', function () {
    return view('map_2');
});
Route::get('/color', function () {
    return view('colored_map');
});


Route::get('/tehsils/{district}', [TehsilsController::class, 'show']);
Route::get('/tehsils_2/{district}', [Tehsils_2Controller::class, 'show2']);
