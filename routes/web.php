<?php

use App\Http\Controllers\Admin\DataTableController;
use App\Http\Controllers\Api\CalculatorController as ApiCalculatorController;
use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\ValueController;
use App\Livewire\CastingDetail;
use App\Livewire\ClubDetail;
use App\Livewire\ClubFeed;
use App\Livewire\ClubList;
use App\Livewire\ClubManage;
use App\Livewire\JournalDetail;
use App\Livewire\JournalForm;
use App\Livewire\ListingBrowser;
use App\Livewire\MyJournals;
use App\Livewire\MyListings;
use App\Livewire\MyTrades;
use App\Livewire\NotificationsList;
use App\Livewire\PublicProfile;
use App\Livewire\TradeRoom;
use App\Livewire\ValuesList;
use App\Models\Casting;
use App\Models\Club;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::view('/', 'home');
Route::view('aturan', 'pages.aturan')->name('aturan');
Route::view('privasi', 'pages.privasi')->name('privasi');
Route::view('tentang', 'pages.tentang')->name('tentang');

// Halaman Values — publik, SEO-friendly
Route::get('values', ValuesList::class)->name('values');
Route::get('casting/{id}', function ($id) {
    $casting = Casting::findOrFail($id);

    return redirect()->route('casting.detail', $casting->slug, 301);
})->where('id', '[0-9]+');

Route::get('casting/{casting:slug}', CastingDetail::class)->name('casting.detail');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('listings', ListingBrowser::class)
    ->middleware(['auth', 'verified'])
    ->name('listings');

Route::get('club', ClubFeed::class)
    ->middleware(['auth', 'verified'])
    ->name('club.feed');

Route::get('clubs', ClubList::class)
    ->name('clubs.index');

Route::get('clubs/{id}', function ($id) {
    $club = Club::findOrFail($id);

    return redirect()->route('clubs.show', $club->slug, 301);
})->where('id', '[0-9]+');

Route::get('clubs/{club:slug}', ClubDetail::class)
    ->name('clubs.show');

Route::get('clubs/{club:slug}/manage', ClubManage::class)
    ->middleware(['auth', 'verified'])
    ->name('clubs.manage');

Route::get('trades/{trade}', TradeRoom::class)
    ->middleware(['auth', 'verified'])
    ->name('trade.room');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::get('my-trades', MyTrades::class)
    ->middleware(['auth', 'verified'])
    ->name('my.trades');

Route::get('my-listings', MyListings::class)
    ->middleware(['auth', 'verified'])
    ->name('my.listings');

Route::get('notifications', NotificationsList::class)
    ->middleware(['auth', 'verified'])
    ->name('notifications');

Route::get('users/{user}', PublicProfile::class)
    ->middleware(['auth'])
    ->name('user.profile');

// ── Jurnal Hot Wheels ────────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('journals', MyJournals::class)->name('my.journals');
    Route::get('journals/create', JournalForm::class)->name('journals.create');
    Route::get('journals/{journal}', JournalDetail::class)->name('journals.show');
    Route::get('journals/{journal}/edit', JournalForm::class)->name('journals.edit');
});

Route::get('/value', [ValueController::class, 'index'])->name('value.index');
Route::get('/value/{slug}', [ValueController::class, 'show'])->name('value.show');

require __DIR__.'/auth.php';
Route::get('sitemap.xml', [SitemapController::class, 'index']);

Route::get('photos/{path}', function ($path) {
    if (str_contains($path, '..') || str_contains($path, '/')) {
        abort(403);
    }

    if (! Storage::exists('journal-photos/'.$path)) {
        abort(404);
    }

    return Storage::response('journal-photos/'.$path);
})->name('photos.show')->middleware('auth')->where('path', '[^/]+');

if (class_exists(CalculatorController::class)) {
    Route::get('/calculator', [CalculatorController::class, 'index'])->name('calculator.index');
    Route::get('/calculator/{uuid}', [CalculatorController::class, 'show'])->name('calculator.show');
}

if (class_exists(ApiCalculatorController::class)) {
    Route::middleware('throttle:60,1')->prefix('api')->group(function () {
        Route::post('/calculator/calculate', [ApiCalculatorController::class, 'calculate']);
        Route::post('/calculator/save', [ApiCalculatorController::class, 'save']);
        Route::get('/castings/search', [ApiCalculatorController::class, 'searchCastings']);
    });
}

Route::middleware(['auth'])->prefix('admin/datatables')->name('admin.datatables.')->group(function () {
    Route::get('/{resource}', [DataTableController::class, 'data'])->name('data');
    Route::post('/{resource}/bulk-delete', [DataTableController::class, 'bulkDelete'])->name('bulk-delete');
    Route::post('/{resource}/{id}/action/{action}', [DataTableController::class, 'action'])->name('action');
});
