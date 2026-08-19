<?php

use App\Http\Controllers\WeddingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/arif-munah');
});

Route::get('/admin', function () {
    return redirect('/admin/login');
})->name('admin.redirect');

Route::get('/{slug}', [WeddingController::class, 'show'])->name('wedding.show')->where('slug', '^(?!admin$|admin\/).+');