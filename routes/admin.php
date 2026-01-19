<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CMSController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CommentsController;
use App\Http\Controllers\Admin\CategoriesController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Authentication\Admin\AuthController;

    Route::prefix('admin')->name('admin.')->group(function (){

        Route::get('login'                   ,[AuthController::class ,'loginForm'])->name('login');
        Route::post('login'                  ,[AuthController::class ,'login'])->name('post.login');
        Route::get('forgot-password'         ,[AuthController::class ,'forgotPassword'])->name('forgot-password');
        Route::post('forgot-password'        ,[AuthController::class ,'sendResetLink'])->name('reset-link');
        Route::post('resend-reset-link'      ,[AuthController::class ,'resendResetLink'])->name('resend-link');
        Route::get('reset-password/{token}'  ,[AuthController::class ,'resetPasswordForm'])->name('reset-password');
        Route::post('reset-password'         ,[AuthController::class ,'resetPassword'])->name('post.reset-password');

        Route::middleware('auth-check:admin')->group(function () {

            Route::get('/'                           ,[HomeController::class         , 'index'])->name('index');

            Route::get('/cms'                        ,[CMSController::class          , 'index'])->name('cms.index');
            Route::get('/create-cms'                 ,[CMSController::class          , 'create'])->name('cms.create');
            Route::post('/create-cms'                ,[CMSController::class          , 'store'])->name('cms.store');
            Route::get('/edit-cms/{id}'              ,[CMSController::class          , 'edit'])->name('cms.edit');
            Route::post('/update-cms/{id}'           ,[CMSController::class          , 'update'])->name('cms.update');
            Route::post('/delete-cms/{id}'           ,[CMSController::class          , 'delete'])->name('cms.delete');

            Route::get('/categories'                 ,[CategoriesController::class   , 'index'])->name('categories.index');
            Route::get('/create-category'            ,[CategoriesController::class   , 'create'])->name('category.create');
            Route::post('/create-category'           ,[CategoriesController::class   , 'store'])->name('category.store');
            Route::get('/edit-category/{id}'         ,[CategoriesController::class   , 'edit'])->name('category.edit');
            Route::post('/update-category/{id}'      ,[CategoriesController::class   , 'update'])->name('category.update');
            Route::post('/delete-category/{id}'      ,[CategoriesController::class   , 'delete'])->name('category.delete');

            Route::get('/posts'                      ,[PostController::class         , 'index'])->name('posts.index');
            Route::get('/create-post'                ,[PostController::class         , 'create'])->name('post.create');
            Route::post('/create-post'               ,[PostController::class         , 'store'])->name('post.store');
            Route::get('/edit-post/{id}'             ,[PostController::class         , 'edit'])->name('post.edit');
            Route::post('/update-post/{id}'          ,[PostController::class         , 'update'])->name('post.update');
            Route::post('/delete-post/{id}'          ,[PostController::class         , 'delete'])->name('post.delete');
            Route::post('/change-status/{id}'        ,[PostController::class         , 'changeStatus'])->name('post.status');

            Route::get('/users'                      ,[UserController::class         , 'users'])->name('users.index');
            Route::get('/authors'                    ,[UserController::class         , 'authors'])->name('authors.index');

            Route::get('/comments'                   ,[CommentsController::class     , 'index'])->name('comments.index');
            Route::post('/approve-comment/{id}'      ,[CommentsController::class     , 'approve'])->name('comments.approve');
            Route::post('/logout'                    ,[AuthController::class         , 'logout'])->name('logout');
        });
    });




