<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');

Route::resources([
    'books' => BookController::class,
    'authors' => AuthorController::class,
    'members' => MemberController::class,
]);

Route::resource('loans', LoanController::class)->only(['index', 'create', 'store']);
Route::patch('loans/{loan}/return', [LoanController::class, 'returnBook'])->name('loans.return');
