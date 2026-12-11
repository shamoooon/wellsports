<?php

use App\Http\Controllers\CollectionController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/collection', CollectionController::class)->name('collection');
Route::get('/how-we-work', fn () => view('pages.how-we-work'))->name('how-we-work');
Route::view('/inside-well-sports', 'pages.inside-well-sports')->name('inside-well-sports');
Route::view('/request-a-sample', 'pages.request-a-sample')->name('request-a-sample');
Route::view('/size-guide', 'pages.size-guide')->name('size-guide');
Route::post('/enquiry', [EnquiryController::class, 'store'])->name('enquiry.store');
