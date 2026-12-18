<?php
use App\Http\Controllers\StudentsController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


//ดึงนักเรียนทั้งหมด
Route::get('/students', [StudentsController::class, 'index']);

//ดึงนักเรียนคนเดียว
Route::get('/students/{id}' , [StudentsController::class, 'show']);

//add student
Route::post('/students', [StudentsController::class,'store']);

//edit st
Route::put('/students/{student}', [StudentsController::class,'update']);

//del st
Route::delete('/students/{student}', [StudentsController::class,'delete']);


