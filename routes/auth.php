<?php

use Illuminate\Support\Facades\Route;

Route::getRequest('/pin-login', 'PinLogin', 'create')->middleware('guest')->name('pin.login');
