<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider or the bootstrap/app.php
| configuration within a group which is assigned the "api" middleware group.
|
*/

Route::get('/profile', [PortfolioController::class, 'getProfile']);
Route::get('/experiences', [PortfolioController::class, 'getExperiences']);
Route::get('/projects', [PortfolioController::class, 'getProjects']);
Route::get('/skills', [PortfolioController::class, 'getSkills']);
Route::post('/contact', [PortfolioController::class, 'postContact']);
