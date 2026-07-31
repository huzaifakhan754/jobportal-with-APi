<?php

use App\Http\Controllers\jobController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
//     Job innsert Routes
Route::get('/jobs', [jobController::class, 'jobtype'])->name('jobs');
Route::post('/jobsCreate', [jobController::class, 'create'])->name('create');
Route::get('/update/form/{id}', [jobController::class, 'updateForm'])->name('updateForm');
Route::post('/jobsupdate/{id}', [jobController::class, 'update'])->name('update');
Route::get('/jobsdel/{id}', [jobController::class, 'delete'])->name('delete');