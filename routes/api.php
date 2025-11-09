<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\PostController as postv1;
use App\Http\Controllers\Api\V2\PostController as postv2;
use App\Http\Controllers\Api\LoginController;

Route::apiResource('v1/posts', postv1::class)->only(['show', 'index', 'destroy'])->middleware('auth:sanctum');
Route::apiResource('v2/posts', postv2::class)->only(['show', 'index'])->middleware('auth:sanctum');
Route::post('login', [LoginController::class, 'login']);
