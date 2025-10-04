<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Http\Controllers\UserApiController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// Route::get('/user',function(){
//     return "this is user";
// });
// Route::post('/user',function(){
//     return response()->json('post api hit successfully');
// });

Route::post('/create',[UserApiController::class, 'create']);
Route::get('/users',[UserApiController::class, 'index']);
Route::get('/user/{id}',[UserApiController::class, 'show']);
Route::delete('/user/delete/{id}',[UserApiController::class, 'delete']);