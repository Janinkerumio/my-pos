<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome', ['message' => 'Hello'])->name('home');

require __DIR__.'/auth.php';
require __DIR__.'/inertia-pages.php';
require __DIR__.'/client-api.php';

require __DIR__.'/settings.php';
