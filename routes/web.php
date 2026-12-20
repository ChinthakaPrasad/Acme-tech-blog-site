<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.show');
Route::post('/blog/{post:slug}/comments', [BlogController::class, 'comment'])->middleware('throttle:5,1')->name('blog.comment');
Route::get('/category/{category:slug}', [BlogController::class, 'category'])->name('category.show');
Route::get('/tag/{tag:slug}', [BlogController::class, 'tag'])->name('tag.show');

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', fn () => redirect()->route('about', [], 301)->withFragment('contact'))->name('contact');
Route::post('/contact', [PageController::class, 'contact'])->middleware('throttle:5,1')->name('contact.send');

Route::view('/privacy-policy', 'pages.privacy')->name('privacy');
Route::view('/terms', 'pages.terms')->name('terms');

Route::post('/newsletter', [NewsletterController::class, 'subscribe'])->middleware('throttle:5,1')->name('newsletter.subscribe');
Route::get('/newsletter/confirm/{token}', [NewsletterController::class, 'confirm'])->name('newsletter.confirm');
Route::get('/newsletter/unsubscribe/{token}', [NewsletterController::class, 'unsubscribe'])->name('newsletter.unsubscribe');

Route::get('/sitemap.xml', [FeedController::class, 'sitemap'])->name('sitemap');
Route::get('/feed.xml', [FeedController::class, 'rss'])->name('feed');
Route::get('/robots.txt', [FeedController::class, 'robots'])->name('robots');
