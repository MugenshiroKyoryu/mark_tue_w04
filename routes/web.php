<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TagController;
use App\Http\Controllers\GalleryImageController;
use App\Http\Controllers\activitiesController;
use App\Http\Controllers\CommunitiesController;
use App\Http\Controllers\GalleryController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/bio', function () {
    return view('bio');
});

Route::get('/ebd', function () {
    return view('ebd');
});

Route::get('/tag', [TagController::class,'index']);

Route::get('/gallery_image', [GalleryImageController::class,'index']);

Route::get('/activities', [activitiesController::class,'index']);

Route::get('/Communities', [CommunitiesController::class,'index']);

Route::get('/Gallery', [GalleryController::class,'index']);