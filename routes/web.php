<?php

use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.home');
Route::get('/api/projects/{project:slug}', [PortfolioController::class, 'show'])->name('portfolio.project.show');
Route::post('/inquiries', [InquiryController::class, 'store'])->name('inquiries.store');
