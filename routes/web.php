<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/ticket/buy', [TicketController::class, 'store'])->name('ticket.buy');
Route::post('/booking/create', [BookingController::class, 'store'])->name('booking.create');