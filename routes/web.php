<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/pt');

Route::prefix('{locale}')
    ->where(['locale' => 'pt|fr|en'])
    ->middleware('locale')
    ->group(function () {
Route::get('/', \App\Http\Controllers\HomeController::class)->name('home');

        // Páginas ainda em construção (vamos substituí-las passo a passo)
        Route::get('/sobre', \App\Http\Controllers\AboutController::class)->name('about');
        Route::get('/projetos', [\App\Http\Controllers\ProjectController::class, 'index'])->name('projects.index');
        Route::get('/projetos/{project:slug}', [\App\Http\Controllers\ProjectController::class, 'show'])->name('projects.show');
        Route::get('/noticias', [\App\Http\Controllers\PostController::class, 'index'])->name('news.index');
        Route::get('/noticias/{post:slug}', [\App\Http\Controllers\PostController::class, 'show'])->name('news.show');
        Route::get('/galeria', [\App\Http\Controllers\AlbumController::class, 'index'])->name('gallery.index');
        Route::get('/galeria/{album:slug}', [\App\Http\Controllers\AlbumController::class, 'show'])->name('gallery.show');
        Route::get('/documentos', [\App\Http\Controllers\DocumentController::class, 'index'])->name('documents.index');
        Route::get('/contacto', [\App\Http\Controllers\ContactController::class, 'show'])->name('contact');
        Route::post('/contacto', [\App\Http\Controllers\ContactController::class,   'store'])
        ->middleware('throttle:5,1')
        ->name('contact.store');
    }); 