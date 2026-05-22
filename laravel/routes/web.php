<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;

Route::get('/',[CarController::class, "getAllCar"])->name("pages.accueil");
Route::get('/catalogue', [CarController::class, "catalogueAllCars"])->name("pages.vehicules");
Route::get('/car/{carId}', [CarController::class, 'getById'])
    ->where('carId', '[0-9]+')
    ->name('pages.detail');

Route::get("/v1/catalogue",[CarController::class,"getCarsByFilters"])->name("pages.accueil");

Route::post("/v1/reservation",[CarController::class,"MakeAReservation"]);

Route::get('/reservation/{carId}', [CarController::class, 'ReservationByID'])->name("pages.reservation");
