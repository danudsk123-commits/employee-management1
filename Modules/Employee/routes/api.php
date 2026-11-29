<?php
use Illuminate\Support\Facades\Route;
use Modules\Employee\Http\Controllers\EmployeeController;
Route::middleware('api')->prefix('api/employees')->group(function(){
 Route::get('/',[EmployeeController::class,'index']);
 Route::post('/',[EmployeeController::class,'store']);
 Route::get('/search',[EmployeeController::class,'search']);
 Route::put('/{id}',[EmployeeController::class,'update']);
 Route::delete('/{id}',[EmployeeController::class,'destroy']);
});
