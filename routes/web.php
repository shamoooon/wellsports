<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KitBuilderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/collection', CollectionController::class)->name('collection');
Route::view('/our-story', 'pages.our-story')->name('our-story');
Route::get('/how-we-work', fn () => view('pages.how-we-work'))->name('how-we-work');
Route::view('/inside-well-sports', 'pages.inside-well-sports')->name('inside-well-sports');
Route::view('/request-a-sample', 'pages.request-a-sample')->name('request-a-sample');
Route::view('/size-guide', 'pages.size-guide')->name('size-guide');
Route::post('/enquiry', [EnquiryController::class, 'store'])->middleware('throttle:enquiries')->name('enquiry.store');

Route::get('/design-your-kit', [KitBuilderController::class, 'show'])->name('kit-builder');
Route::post('/design-your-kit', [KitBuilderController::class, 'store'])->middleware('throttle:enquiries')->name('kit-builder.store');

Route::get('/products', [CatalogController::class, 'index'])->name('products.index');
Route::get('/products/{product:slug}', [CatalogController::class, 'show'])->name('products.show');
Route::post('/products/{product:slug}/quote', [EnquiryController::class, 'quote'])->middleware('throttle:enquiries')->name('products.quote');
Route::get('/categories/{category:slug}', [CatalogController::class, 'category'])->name('categories.show');
Route::get('/sports/{sport:slug}', [CatalogController::class, 'sport'])->name('sports.show');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/pages/{page:slug}', [PageController::class, 'show'])->name('pages.show');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
