<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'homepage')->name('homepage');
Route::view('/pagina-1', 'pagina1')->name('pagina1');
Route::view('/pagina-2', 'pagina2')->name('pagina2');