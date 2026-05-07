<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Public\DocumentDownloadController;
use App\Http\Controllers\Api\V1\Public\SitemapController;

Route::redirect('/satu-data', 'https://data.kemendikdasmen.go.id/')
    ->name('satu-data.redirect');

Route::get('/robots.txt', [SitemapController::class, 'robots'])
    ->name('robots.txt');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])
    ->name('sitemap.xml');
Route::get('/download/documents/{document:slug}', [DocumentDownloadController::class, 'show'])
    ->name('documents.download');

Route::view('/{any?}', 'app')
    ->where('any', '^(?!api|sanctum|storage|up).*$')
    ->name('spa');
