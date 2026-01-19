<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Frontend\ContactUsController;


    Route::get('/'                       ,[FrontendController::class ,'index'])->name('home');
    Route::get('packages'                ,[FrontendController::class ,'packages'])->name('packages');
    Route::get('blogs'                   ,[FrontendController::class ,'blogs'])->name('blogs');
    Route::get('blogs-details/{slug}'    ,[FrontendController::class ,'blogsDetails'])->name('blogs-details');
    Route::get('about-us'                ,[FrontendController::class ,'aboutUs'])->name('about-us');
    Route::get('contact-us'              ,[FrontendController::class ,'contactUs'])->name('contact-us');
    Route::post('contact-us'             ,[ContactUsController::class,'store'])->name('contact-us.store');

