<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\DonationController;

Route::get('/', [CampaignController::class, 'index'])->name('home');

Route::resource('campaign', CampaignController::class);
Route::resource('donation', DonationController::class);
