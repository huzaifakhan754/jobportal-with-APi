<?php

use App\Http\Controllers\jobController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
//     Job innsert Routes
Route::get('/jobs', [jobController::class, 'jobtype'])->name('jobs');
Route::post('/jobsCreate', [jobController::class, 'create'])->name('create');
Route::delete('/jobsdel/{id}', [jobController::class, 'delete']);
Route::put('/jobsupdate/{id}', [jobController::class, 'update']);
Route::get('/update/form/{id}', [jobController::class, 'updateForm'])->name('updateForm');