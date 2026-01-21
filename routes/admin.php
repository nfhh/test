<?php

use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::livewire('/login', 'admin::login')->name('login');
});
