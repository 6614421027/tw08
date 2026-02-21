<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\TagController;
use App\Http\Controllers\GalleryImageController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\CommunitiesController;
use App\Http\Controllers\ActivitiesController;
use App\Http\Controllers\ExpertPersonController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\SpotifyController;

Route::get('/gallery_image', [GalleryImageController::class,'index']);
Route::get('/activities', [ActivitiesController::class, 'index']);
Route::get('/spotify_chart',[SpotifyController::class,'index']);

Route::resource('/tag',    TagController::class);
Route::resource('/gallery',    GalleryController::class);
Route::resource('/Communities',    CommunitiesController::class);
Route::resource('/staff',    StaffController::class);
Route::resource('/expert_person',    ExpertPersonController::class);