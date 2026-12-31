<?php

use Illuminate\Support\Facades\Route;

Route::get('/backup', function () {
    return view('backup-ui::backup');
})->name('backup-ui.backup');
