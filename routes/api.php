<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use app\Http\Controllers\API\LController;

Route::post('User', [LController::class, 'User']);
