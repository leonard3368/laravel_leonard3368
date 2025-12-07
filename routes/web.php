<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RumahSakitController;

Route::get('/', function () {
    return view('login');
});

Route::post('/login', [Controller::class, 'userLogin']);

Route::get('/home', function () {
    //TODO: move function to controller
    $resp = RumahSakitController::getAll();
    $data = json_decode($resp->getContent());

    return view('home', ['data' => $data]);
});

Route::delete('/rumahsakit/{id}', [RumahSakitController::class, 'destroy']);

