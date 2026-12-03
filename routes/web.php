<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\VehicleCatalogController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;

// Home routes
Route::get('/', [HomeController::class, 'index'])->name('index');
Route::get('/index-{variation}', [HomeController::class, 'indexVariation'])->name('index.variation');
Route::get('/demo-landing', [HomeController::class, 'demoLanding'])->name('demo-landing');

// Tracking routes
Route::get('/track-shipment', [App\Http\Controllers\TrackingController::class, 'showTrackingPage'])->name('tracking.page');
Route::post('/track', [App\Http\Controllers\TrackingController::class, 'track'])->name('track');
Route::post('/track/rate', [App\Http\Controllers\TrackingController::class, 'saveRating'])->name('track.rate');

Route::get('/chat/quote-options', [App\Http\Controllers\ChatController::class, 'quoteOptions'])->name('chat.quote-options');
Route::get('/chat/customer', [App\Http\Controllers\ChatController::class, 'customerLookup'])->name('chat.customer');
Route::post('/chat/quote', [App\Http\Controllers\ChatController::class, 'quote'])->name('chat.quote');
Route::post('/chat/enquiry', [App\Http\Controllers\ChatController::class, 'enquiry'])->name('chat.enquiry');
Route::post('/chat/log', [App\Http\Controllers\ChatController::class, 'logQa'])->name('chat.log');
Route::post('/chat/track-verify', [App\Http\Controllers\ChatController::class, 'trackVerify'])->name('chat.track.verify');
Route::post('/chat/quote-request', [App\Http\Controllers\ChatController::class, 'quoteRequest'])->name('chat.quote-request');

Route::get('/road-transport', [VehicleCatalogController::class, 'roadPage'])->name('transport.road');
Route::get('/rail-transport', [VehicleCatalogController::class, 'railPage'])->name('transport.rail');
Route::get('/air-transport', [VehicleCatalogController::class, 'airPage'])->name('transport.air');
Route::get('/vehicles/catalog', [VehicleCatalogController::class, 'catalog'])->name('vehicles.catalog');
Route::post('/vehicles/suggest', [VehicleCatalogController::class, 'suggest'])->name('vehicles.suggest');

// Pages routes
Route::get('/{page}', [PagesController::class, 'show'])->name('page.show');
Route::get('/{page}/{variation}', [PagesController::class, 'showVariation'])->name('page.variation');

// Contact form route (handles both GET and POST)
Route::match(['get', 'post'], '/contact', [PagesController::class, 'contact'])->name('contact');

// Newsletter form route (handles POST)
Route::post('/newsletter', [PagesController::class, 'newsletter'])->name('newsletter');
Route::post('/quote-request', [PagesController::class, 'quoteSubmit'])->name('quote.submit');

// 404 route
Route::get('/404', [PagesController::class, 'notFound'])->name('404');

// Fallback route for invalid URLs
Route::fallback([PagesController::class, 'notFound']);


Route::get('/test-mail', function () {

    Mail::raw('SMTP is working!', function ($message) {

        $message->to('info@elitewave360.in')
                ->subject('Laravel SMTP Test');

    });

    return 'Mail Sent';

});