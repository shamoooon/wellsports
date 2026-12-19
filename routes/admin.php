<?php

use App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Route;

/*
| Admin panel routes. Loaded with the "web" middleware, the "/admin" URL
| prefix and the "admin." route-name prefix (see bootstrap/app.php).
*/

Route::middleware('guest')->group(function () {
    Route::get('login', [Admin\AuthController::class, 'create'])->name('login');
    Route::post('login', [Admin\AuthController::class, 'store'])->middleware('throttle:admin-login')->name('login.store');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::post('logout', [Admin\AuthController::class, 'destroy'])->name('logout');

    Route::get('/', Admin\DashboardController::class)->name('dashboard');
    Route::get('search', Admin\SearchController::class)->name('search');

    Route::get('profile', [Admin\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [Admin\ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [Admin\ProfileController::class, 'password'])->name('profile.password');

    // Catalogue
    Route::middleware('can:products.manage')->group(function () {
        Route::post('products/bulk', [Admin\ProductController::class, 'bulk'])->name('products.bulk');
        Route::post('products/{product}/duplicate', [Admin\ProductController::class, 'duplicate'])->name('products.duplicate');
        Route::resource('products', Admin\ProductController::class)->except('show');
        Route::post('products/{product}/images', [Admin\ProductImageController::class, 'store'])->name('products.images.store');
        Route::post('products/{product}/images/reorder', [Admin\ProductImageController::class, 'reorder'])->name('products.images.reorder');
    });

    Route::middleware('can:media.manage')->group(function () {
        Route::get('media', [Admin\ProductImageController::class, 'index'])->name('media.index');
    });
    Route::middleware('can:images.edit')->group(function () {
        Route::put('images/{image}', [Admin\ProductImageController::class, 'update'])->name('images.update');
        Route::post('images/{image}/primary', [Admin\ProductImageController::class, 'primary'])->name('images.primary');
        Route::delete('images/{image}', [Admin\ProductImageController::class, 'destroy'])->name('images.destroy');
    });

    Route::middleware('can:categories.manage')->group(function () {
        Route::post('categories/reorder', [Admin\CategoryController::class, 'reorder'])->name('categories.reorder');
        Route::resource('categories', Admin\CategoryController::class)->except('show');
        Route::post('sports/reorder', [Admin\SportController::class, 'reorder'])->name('sports.reorder');
        Route::resource('sports', Admin\SportController::class)->except('show')->parameters(['sports' => 'sport']);
    });

    // Kit builder
    Route::middleware('can:kit_builder.manage')->prefix('kit-builder')->name('kit-builder.')->group(function () {
        Route::post('groups/reorder', [Admin\KitGroupController::class, 'reorder'])->name('groups.reorder');
        Route::resource('groups', Admin\KitGroupController::class)->except('show')->parameters(['groups' => 'group']);
        Route::post('options/reorder', [Admin\KitOptionController::class, 'reorder'])->name('options.reorder');
        Route::post('options/{option}/duplicate', [Admin\KitOptionController::class, 'duplicate'])->name('options.duplicate');
        Route::resource('options', Admin\KitOptionController::class)->except('show')->parameters(['options' => 'option']);
        Route::get('settings', [Admin\KitBuilderSettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [Admin\KitBuilderSettingController::class, 'update'])->name('settings.update');
    });

    // Sales
    Route::middleware('can:inquiries.manage')->group(function () {
        Route::get('inquiries/export', [Admin\InquiryController::class, 'export'])->name('inquiries.export');
        Route::post('inquiries/bulk', [Admin\InquiryController::class, 'bulk'])->name('inquiries.bulk');
        Route::get('inquiries', [Admin\InquiryController::class, 'index'])->name('inquiries.index');
        Route::get('inquiries/{inquiry}', [Admin\InquiryController::class, 'show'])->name('inquiries.show');
        Route::put('inquiries/{inquiry}', [Admin\InquiryController::class, 'update'])->name('inquiries.update');
        Route::post('inquiries/{inquiry}/notes', [Admin\InquiryController::class, 'note'])->name('inquiries.note');
        Route::post('inquiries/{inquiry}/reply', [Admin\InquiryController::class, 'reply'])->name('inquiries.reply');
        Route::get('kit-requests', [Admin\KitRequestController::class, 'index'])->name('kit-requests.index');
        Route::get('inquiries/{inquiry}/files/{index}', [Admin\InquiryController::class, 'file'])->whereNumber('index')->name('inquiries.file');
        Route::get('inquiries/{inquiry}/attachment', [Admin\InquiryController::class, 'attachment'])->name('inquiries.attachment');
        Route::delete('inquiries/{inquiry}', [Admin\InquiryController::class, 'destroy'])->name('inquiries.destroy');
    });

    Route::middleware('can:customers.manage')->group(function () {
        Route::get('customers/export', [Admin\CustomerController::class, 'export'])->name('customers.export');
        Route::resource('customers', Admin\CustomerController::class)->except(['create', 'store']);
    });

    // Website content
    Route::middleware('can:content.manage')->group(function () {
        Route::post('banners/reorder', [Admin\BannerController::class, 'reorder'])->name('banners.reorder');
        Route::resource('banners', Admin\BannerController::class)->except('show');
        Route::get('sections', [Admin\SectionController::class, 'index'])->name('sections.index');
        Route::get('sections/{section}', [Admin\SectionController::class, 'edit'])->name('sections.edit');
        Route::put('sections/{section}', [Admin\SectionController::class, 'update'])->name('sections.update');
        Route::resource('pages', Admin\PageController::class)->except('show');
        Route::resource('posts', Admin\PostController::class)->except('show');
        Route::post('faqs/reorder', [Admin\FaqController::class, 'reorder'])->name('faqs.reorder');
        Route::resource('faqs', Admin\FaqController::class)->except('show');
    });

    Route::middleware('can:seo.manage')->group(function () {
        Route::get('seo', [Admin\SeoController::class, 'index'])->name('seo.index');
        Route::put('seo', [Admin\SeoController::class, 'update'])->name('seo.update');
        Route::put('seo/meta/{type}/{id}', [Admin\SeoController::class, 'updateMeta'])->name('seo.meta');
        Route::get('seo/redirects', [Admin\RedirectController::class, 'index'])->name('redirects.index');
        Route::post('seo/redirects', [Admin\RedirectController::class, 'store'])->name('redirects.store');
        Route::put('seo/redirects/{redirect}', [Admin\RedirectController::class, 'update'])->name('redirects.update');
        Route::delete('seo/redirects/{redirect}', [Admin\RedirectController::class, 'destroy'])->name('redirects.destroy');
    });

    // Administration
    Route::resource('users', Admin\UserController::class)->except('show')->middleware('can:users.manage');
    Route::resource('roles', Admin\RoleController::class)->except('show')->middleware('can:roles.manage');
    Route::get('activity', [Admin\ActivityLogController::class, 'index'])->middleware('can:activity.view')->name('activity.index');

    Route::middleware('can:settings.manage')->group(function () {
        Route::get('settings/{group?}', [Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings/{group}', [Admin\SettingController::class, 'update'])->name('settings.update');
        Route::post('settings/email/test', [Admin\SettingController::class, 'testEmail'])->name('settings.test-email');
    });
});
