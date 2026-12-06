<?php

use Illuminate\Support\Facades\Route;

// SPA Vue: semua halaman web disajikan dari satu blade view.
// API tetap di routes/api.php (prefix /api).
Route::view('/', 'app');
Route::get('/{any}', fn () => view('app'))->where('any', '^(?!api).*$');
