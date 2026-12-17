<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Middleware\AdminAuth;
use Illuminate\Support\Facades\Route;

// ── Site public ─────────────────────────────────────────────────────────
Route::get('/', HomeController::class)->name('home');
Route::get('/tour-2026', [PageController::class, 'tour']);
Route::get('/a-venir', [PageController::class, 'aVenir']);
Route::get('/galerie', [PageController::class, 'galerie']);
Route::get('/galerie/{id}', [PageController::class, 'galerieEdition']);
Route::get('/initiatives', [PageController::class, 'initiatives']);
Route::get('/contact', [PageController::class, 'contact']);
Route::get('/sitemap.xml', [PageController::class, 'sitemap']);
Route::get('/robots.txt', [PageController::class, 'robots']);

Route::middleware('throttle:10,1')->group(function () {
    Route::post('/contact', [FormController::class, 'contact'])->name('contact.send');
    Route::post('/newsletter', [FormController::class, 'newsletter'])->name('newsletter');
});

// ── Administration ──────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->controller(AdminController::class)->group(function () {
    Route::get('/login', 'loginForm')->name('login');
    Route::post('/login', 'login')->middleware('throttle:5,1');

    Route::middleware(AdminAuth::class)->group(function () {
        Route::post('/logout', 'logout')->name('logout');
        Route::get('/', 'dashboard')->name('dashboard');

        Route::get('/editions', 'editions')->name('editions');
        Route::post('/editions', 'createEdition');
        Route::put('/editions/{id}', 'updateEdition')->name('editions.update');
        Route::delete('/editions/{id}', 'deleteEdition')->name('editions.delete');

        Route::get('/galerie', 'galerie')->name('galerie');
        Route::post('/galerie/photos', 'addPhoto');
        Route::delete('/galerie/photos/{id}', 'deletePhoto')->name('galerie.delete');
        Route::post('/upload', 'upload');

        Route::get('/partenaires', 'partenaires')->name('partenaires');
        Route::post('/partenaires', 'createPartner');
        Route::delete('/partenaires/{id}', 'deletePartner')->name('partenaires.delete');

        Route::get('/chiffres', 'chiffres')->name('chiffres');
        Route::post('/chiffres', 'createStat');
        Route::delete('/chiffres/{id}', 'deleteStat')->name('chiffres.delete');

        Route::get('/messages', 'messages')->name('messages');
        Route::get('/newsletter', 'newsletter')->name('newsletter');
        Route::get('/newsletter.csv', 'newsletterCsv')->name('newsletter.csv');

        Route::get('/contenu', 'contenu')->name('contenu');
        Route::get('/contenu/{slug}', 'contenuPage')->name('contenu.page');
        Route::post('/contenu/{slug}/{key}', 'saveContent')->name('contenu.save');
        Route::post('/contenu/{slug}/{key}/items', 'addItem')->name('contenu.add');
        Route::delete('/contenu/{slug}/{key}/items/{index}', 'deleteItem')->whereNumber('index')->name('contenu.delete');

        Route::get('/mise-en-page', 'miseEnPage')->name('mise-en-page');
        Route::post('/mise-en-page/{key}/{direction}', 'moveChapter')->whereIn('direction', ['up', 'down'])->name('mise-en-page.move');
        Route::post('/mise-en-page/{key}/visibilite', 'toggleChapter')->name('mise-en-page.toggle');
    });
});
