<?php

use App\Http\Controllers\DomainController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/domains', [DomainController::class, 'index']);

Route::post('/domains/{id}/content', [DomainController::class, 'storeContent']);
