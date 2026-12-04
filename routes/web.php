<?php

declare(strict_types=1);

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\OgImageController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\SponsorController;
use App\Http\Controllers\SubmissionController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

// ─── Legacy v1 301 Redirects ─────────────────────────────────────────────────

Route::permanentRedirect('/news', '/ai-news')->name('news.index');
Route::permanentRedirect('/workflows', '/automation')->name('market.workflows');
Route::permanentRedirect('/mcp-directory', '/developer-tools')->name('market.mcp');
Route::permanentRedirect('/subscribe', '/newsletter')->name('pages.subscribe');
Route::get('/news/{post:slug}', [PostController::class, 'legacyRedirect'])->name('news.show');

// ─── Catalogue & Marketplace ─────────────────────────────────────────────────

Route::get('/market', [ListingController::class, 'index'])->name('market.index');

Route::get('/skills-rules', [ListingController::class, 'index'])
    ->defaults('surface', 'skills')
    ->name('market.skills');

Route::get('/free-directory', [ListingController::class, 'index'])
    ->defaults('surface', 'directory')
    ->name('market.directory');

Route::get('/p/{listing:slug}', [ListingController::class, 'show'])->name('listings.show');

// ─── Search ──────────────────────────────────────────────────────────────────

Route::get('/search', [SearchController::class, 'index'])->name('search.index');
Route::get('/api/palette', [SearchController::class, 'json'])->name('search.palette');

// ─── Authors (E-E-A-T) ───────────────────────────────────────────────────────

Route::get('/authors', [AuthorController::class, 'index'])->name('authors.index');
Route::get('/authors/{author:slug}', [AuthorController::class, 'show'])->name('authors.show');

// ─── Static & Utility Pages ──────────────────────────────────────────────────

Route::get('/about', [PageController::class, 'about'])->name('pages.about');
Route::get('/contact', [PageController::class, 'contact'])->name('pages.contact');
Route::get('/newsletter', [PageController::class, 'newsletter'])->name('pages.newsletter');
Route::get('/resources', [PageController::class, 'resources'])->name('pages.resources');

Route::get('/saved', fn () => view('pages.saved'))->name('pages.saved');
Route::get('/standards', [PageController::class, 'standards'])->name('pages.standards');
Route::get('/sponsor', [PageController::class, 'sponsor'])->name('pages.sponsor');
Route::post('/sponsor', [SponsorController::class, 'store'])->name('sponsor.store');
Route::get('/sell', [PageController::class, 'sell'])->name('pages.sell');
Route::get('/submit', [SubmissionController::class, 'create'])->name('submissions.create');
Route::post('/submit', [SubmissionController::class, 'store'])->name('submissions.store');

Route::get('/llms.txt', [PageController::class, 'llms'])->name('llms');
Route::get('/feed.xml', [PageController::class, 'feed'])->name('feed');
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');

// ─── Open Graph PNG Cards ────────────────────────────────────────────────────

Route::get('/og/listing/{listing:slug}.png', [OgImageController::class, 'listing'])->name('og.listing');
Route::get('/og/post/{post:slug}.png', [OgImageController::class, 'post'])->name('og.post');

// ─── Newsletter ──────────────────────────────────────────────────────────────

Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter.store');
Route::get('/newsletter/confirm/{token}', [NewsletterController::class, 'confirm'])->name('newsletter.confirm');
Route::get('/newsletter/unsubscribe/{token}', [NewsletterController::class, 'unsubscribe'])->name('newsletter.unsubscribe');

// ─── Secure Download Route ────────────────────────────────────────────────────

Route::get('/download/free/{orderItem}', [DownloadController::class, 'downloadFree'])
    ->name('download.free')
    ->middleware(['signed']);

Route::get('/download/{orderItem}', [DownloadController::class, 'download'])
    ->name('download.file')
    ->middleware(['auth', 'signed']);

// ─── Buyer Auth & Form-Filled Checkout ───────────────────────────────────────

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::post('/checkout/{listing:slug}', [OrderController::class, 'store'])
    ->name('checkout.store');

Route::get('/orders/{order:order_number}/confirmation', [OrderController::class, 'confirmation'])
    ->name('orders.confirmation');

Route::middleware('auth')->group(function (): void {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/items/{orderItem}/download', [OrderController::class, 'downloadLink'])
        ->name('orders.download');
});

// ─── Editorial Section Hubs & Permanent Article URLs ─────────────────────────

Route::get('/{section}', [SectionController::class, 'show'])
    ->whereIn('section', array_keys(Post::SECTIONS))
    ->name('sections.show');

Route::get('/{section}/{post:slug}', [PostController::class, 'show'])
    ->whereIn('section', array_keys(Post::SECTIONS))
    ->name('articles.show');
