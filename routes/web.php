<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrisonerController;
use App\Http\Controllers\PrisonController;
Route::get('/', function () {
    return view('welcome');
});
 

Route::get('/prisoners', [PrisonerController::class, 'index']);
Route::get('/prisoners/create', [PrisonerController::class, 'create']);
Route::post('/prisoners', [PrisonerController::class, 'store']);
Route::put('/prisoners/{id}',[PrisonerController::class,'update']);
Route::delete('/prisoners/{id}',[PrisonerController::class,'destroy']);
Route::get('/prisoners/{id}/edit',[PrisonerController::class,'edit']);


Route::get('/prisons', [PrisonController::class, 'index']);
Route::get('/prisons/create', [PrisonController::class, 'create']);
Route::post('/prisons', [PrisonController::class, 'store']);
Route::put('/prisons/{id}',[PrisonController::class,'update']);
Route::delete('/prisons/{id}',[PrisonController::class,'destroy']);
Route::get('/prisons/{id}/edit',[PrisonController::class,'edit']);
