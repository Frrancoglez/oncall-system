<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EngineerController;
use App\Http\Controllers\OncallController;
use App\Http\Controllers\OncallTypeController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function(){
    Route::get('/me', [AuthController::class, 'me']);
    Route::delete('/logout', [AuthController::class, 'logout']);

    Route::get('/users', [UserController::class, 'index'])->middleware('permission:user-index');
    Route::get('/users/{id}', [UserController::class, 'show'])->middleware('permission:user-show');
    Route::put('/users/{id}', [UserController::class, 'update'])->middleware('permission:user-update');
    Route::delete('/users/{id}', [UserController::class, 'delete'])->middleware('permission:user-delete');

    Route::get('/teams', [TeamController::class, 'index'])->middleware('permission:team-index');
    Route::get('/teams/{id}', [TeamController::class, 'show'])->middleware('permission:team-show');
    Route::post('/teams', [TeamController::class, 'create'])->middleware('permission:team-create');
    Route::put('/teams/{id}', [TeamController::class, 'update'])->middleware('permission:team-update');
    Route::delete('/teams/{id}', [TeamController::class, 'delete'])->middleware('permission:team-delete');

    Route::get('/oncallTypes', [OncallTypeController::class, 'index'])->middleware('permission:oncallType-index');
    Route::get('/oncallTypes/{id}', [OncallTypeController::class, 'show'])->middleware('permission:oncallType-show');
    Route::post('/oncallTypes', [OncallTypeController::class, 'create'])->middleware('permission:oncallType-create');
    Route::put('/oncallTypes/{id}', [OncallTypeController::class, 'update'])->middleware('permission:oncallType-update');
    Route::delete('/oncallTypes/{id}', [OncallTypeController::class, 'delete'])->middleware('permission:oncallType-delete');

    Route::get('/engineers', [EngineerController::class, 'index'])->middleware('permission:engineer-index');
    Route::get('/engineers/{id}', [EngineerController::class, 'show'])->middleware('permission:engineer-show');
    Route::post('/engineers', [EngineerController::class, 'create'])->middleware('permission:engineer-create');
    Route::put('/engineers/{id}', [EngineerController::class, 'update'])->middleware('permission:engineer-update');
    Route::delete('/engineers/{id}', [EngineerController::class, 'delete'])->middleware('permission:engineer-delete');

    Route::get('/oncalls', [OncallController::class, 'index'])->middleware('permission:oncall-index');
    Route::get('/oncalls/{id}', [OncallController::class, 'show'])->middleware('permission:oncall-show');
    Route::post('/oncalls', [OncallController::class, 'create'])->middleware('permission:oncall-create');
    Route::put('/oncalls/{id}', [OncallController::class, 'update'])->middleware('permission:oncall-update');
    Route::delete('/oncalls/{id}', [OncallController::class, 'delete'])->middleware('permission:oncall-delete');
});