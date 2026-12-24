<?php
// =============================================
// routes/web.php  — VERSION FINALE COMPLÈTE
// =============================================
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\BuildingController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\FloorController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\PlanEditorController;
use App\Http\Controllers\NavigationPathController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\ActivationController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DemoController;
use App\Http\Middleware\SiteLocale;
use App\Http\Controllers\PlanVisionController;
 

// ── PUBLIC ───────────────────────────────
// ── SITE VITRINE (français à la racine, anglais sous /en) ─────────

Route::middleware(SiteLocale::class . ':fr')->group(function () {
    // Page d'accueil = vitrine (accessible à tous)
    Route::view('/', 'vitrine')->name('home');
    // Démo publique : la vraie page de scan avec un plan de démonstration (sans base de données)
    Route::get('/demo', [DemoController::class, 'index'])->name('demo');
    Route::view('/signaletique', 'signaletique')->name('signaletique');
    Route::view('/mentions-legales', 'mentions-legales')->name('legal');
    Route::view('/confidentialite', 'confidentialite')->name('privacy');
    Route::get('/blog', [BlogController::class, 'index'])->name('blog');
    Route::get('/blog/rss.xml', [BlogController::class, 'rss'])->name('blog.rss');
    Route::get('/blog/{slug}', [BlogController::class, 'show'])->where('slug', '[a-z0-9-]+')->name('blog.show');
    Route::get('/contact', [ContactController::class, 'show'])->name('contact');
    Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
});

Route::prefix('en')->name('en.')->middleware(SiteLocale::class . ':en')->group(function () {
    Route::view('/', 'en.vitrine')->name('home');
    Route::get('/demo', [DemoController::class, 'index'])->name('demo');
    Route::view('/signage', 'en.signaletique')->name('signaletique');
    Route::view('/legal-notice', 'en.mentions-legales')->name('legal');
    Route::view('/privacy', 'en.confidentialite')->name('privacy');
    Route::get('/blog', [BlogController::class, 'index'])->name('blog');
    Route::get('/blog/rss.xml', [BlogController::class, 'rss'])->name('blog.rss');
    Route::get('/blog/{slug}', [BlogController::class, 'show'])->where('slug', '[a-z0-9-]+')->name('blog.show');
    Route::get('/contact', [ContactController::class, 'show'])->name('contact');
    Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
});

Route::get('/pitch', function () {
    return response()->file(public_path('pitch.html'), ['X-Robots-Tag' => 'noindex']);
})->name('pitch');
Route::get('/demo/{scenario}', [DemoController::class, 'scan'])
    ->where('scenario', '[a-z0-9-]+')->name('demo.scan');
Route::get('/sitemap.xml', [BlogController::class, 'sitemap'])->name('sitemap');

// ── AUTHENTIFICATION ──────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register'])->middleware('throttle:10,1');
});
// Mot de passe oublié
Route::get('/mot-de-passe-oublie',   [PasswordResetController::class, 'request'])->name('password.request');
Route::post('/mot-de-passe-oublie',  [PasswordResetController::class, 'email'])->middleware('throttle:5,1')->name('password.email');
Route::get('/nouveau-mot-de-passe/{token}', [PasswordResetController::class, 'show'])->name('password.reset');
Route::post('/nouveau-mot-de-passe', [PasswordResetController::class, 'store'])->middleware('throttle:10,1')->name('password.store');
// Activation d'un nouveau compte par code reçu par e-mail
Route::middleware('auth')->group(function () {
    Route::get('/activation',          [ActivationController::class, 'show'])->name('activation.show');
    Route::post('/activation',         [ActivationController::class, 'confirm'])->middleware('throttle:10,1')->name('activation.confirm');
    Route::post('/activation/renvoyer', [ActivationController::class, 'resend'])->middleware('throttle:10,60')->name('activation.resend');
    Route::post('/activation/adresse', [ActivationController::class, 'changeEmail'])->middleware('throttle:10,60')->name('activation.email');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
// Sélecteur FR/EN de l'espace gestionnaire (aussi sur les pages de connexion)
Route::get('/langue/{locale}', [\App\Http\Controllers\LocaleController::class, 'switch'])
    ->where('locale', 'fr|en')->name('app.locale');

// ── PUBLIC (sans auth) ───────────────────────────
Route::get('/scan/{uuid}', [ScanController::class, 'show'])
    ->middleware(\App\Http\Middleware\PublicVisitor::class)->name('scan.show');
Route::get('/offline',     fn() => view('offline'))->name('offline');
 
// ── ADMINISTRATION (auth requise, adresse e-mail confirmée pour les nouveaux comptes) ──
// scopeBindings : l'étage doit être celui du bâtiment de l'adresse, la destination celle de l'étage…
// auth.session : changer de mot de passe déconnecte les autres appareils
Route::middleware(['auth', 'auth.session', \App\Http\Middleware\EnsureAccountActivated::class])->scopeBindings()->group(function () {
 
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Blog (super administrateurs uniquement)
    Route::middleware('can:super-admin')->prefix('admin/blog')->name('admin.blog.')->group(function () {
        Route::post('preview', [\App\Http\Controllers\Admin\PostController::class, 'preview'])->name('preview');
        Route::post('upload',  [\App\Http\Controllers\Admin\PostController::class, 'upload'])->middleware('throttle:30,1')->name('upload');
    });
    Route::middleware('can:super-admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('blog', \App\Http\Controllers\Admin\PostController::class)
            ->parameters(['blog' => 'post'])->except(['show']);
    });

    // Demandes reçues (super administrateurs et commerciaux)
    Route::middleware('can:leads')->prefix('admin/demandes')->name('admin.leads.')->controller(\App\Http\Controllers\Admin\LeadController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/export', 'export')->name('export');
        Route::get('/{lead}', 'show')->name('show');
        Route::put('/{lead}', 'update')->name('update');
        Route::delete('/{lead}', 'destroy')->name('destroy');
    });

    // Recherche globale
    Route::get('/search', [SearchController::class, 'index'])->name('search');
 
    // Sites
    // Route::resource('sites', SiteController::class);

    Route::resource('buildings/{building}/floors/{floor}/destinations',
    DestinationController::class)->names('buildings.floors.destinations');
 
    // Bâtiments
    Route::get('sites/{site}/buildings/create',
        [BuildingController::class, 'create'])->name('sites.buildings.create');
    Route::post('sites/{site}/buildings',
        [BuildingController::class, 'store'])->name('sites.buildings.store');
    Route::get('sites/{site}/buildings/{building}/edit',
        [BuildingController::class, 'edit'])->name('sites.buildings.edit');
    Route::put('sites/{site}/buildings/{building}',
        [BuildingController::class, 'update'])->name('sites.buildings.update');
    Route::delete('sites/{site}/buildings/{building}',
        [BuildingController::class, 'destroy'])->name('sites.buildings.destroy');
    Route::get('buildings/{building}',
        [BuildingController::class, 'show'])->name('buildings.show');
 
    // Étages
    Route::get('buildings/{building}/floors/import',
        [FloorController::class, 'import'])->name('buildings.floors.import');
    Route::get('buildings/{building}/floors/create',
        [FloorController::class, 'create'])->name('buildings.floors.create');
    Route::post('buildings/{building}/floors',
        [FloorController::class, 'store'])->name('buildings.floors.store');
    Route::get('buildings/{building}/floors/{floor}/edit',
        [FloorController::class, 'edit'])->name('buildings.floors.edit');
    Route::put('buildings/{building}/floors/{floor}',
        [FloorController::class, 'update'])->name('buildings.floors.update');
    Route::delete('buildings/{building}/floors/{floor}',
        [FloorController::class, 'destroy'])->name('buildings.floors.destroy');
 
    // QR Codes
    Route::get('qrcodes/print',
        [QrCodeController::class, 'print'])->name('qrcodes.print');
    Route::resource('qrcodes', QrCodeController::class)->except(['edit', 'update']);
 
    // Statistiques
    Route::get('stats',             [StatsController::class, 'index'])->name('stats.index');
    Route::get('stats/qr/{qrcode}', [StatsController::class, 'qrcode'])->name('stats.qrcode');
 
    // Exports CSV
    Route::prefix('export')->name('export.')->group(function () {
        Route::get('qrcodes',        [ExportController::class, 'qrCodesCsv'])->name('qrcodes');
        Route::get('scanlogs',       [ExportController::class, 'scanLogsCsv'])->name('scanlogs');
        Route::get('sites/{site}',   [ExportController::class, 'siteCsv'])->name('site');
    });

        // Affichage de l'éditeur
        Route::get('/plan-editor',              [PlanEditorController::class, 'index'])->name('plan-editor.index');
        Route::get('/plan-editor/create',       [PlanEditorController::class, 'create'])->name('plan-editor.create');
        Route::get('/plan-editor/{site}/edit',  [PlanEditorController::class, 'edit'])->name('plan-editor.edit');

        Route::post('/plan-editor',             [PlanEditorController::class, 'store'])->name('plan-editor.store');
        Route::put('/plan-editor/{site}',       [PlanEditorController::class, 'update'])->name('plan-editor.update');

        Route::post('/plan-editor/import',      [PlanEditorController::class, 'import'])->name('plan-editor.import');
        // Lecture d'un plan par l'IA : réservée aux comptes connectés
        Route::post('/plan-editor/vision',      [PlanVisionController::class, 'extract'])
            ->middleware('throttle:10,1')->name('plan-editor.vision');
        // Bouton « Traduire en anglais (IA) » : propose les noms anglais, sans rien enregistrer
        Route::post('/plan-editor/translate',   [PlanEditorController::class, 'translate'])
            ->middleware('throttle:10,1')->name('plan-editor.translate');

        Route::delete('/plan-editor/{site}',            [PlanEditorController::class, 'destroy'])->name('plan-editor.destroy');
        Route::post('/plan-editor/{site}/duplicate',    [PlanEditorController::class, 'duplicate'])->name('plan-editor.duplicate');
  
        Route::get('/paths/{site}/editor', [NavigationPathController::class, 'editor'])->name('paths.editor');
        Route::get('/paths/{site}/ensemble', [NavigationPathController::class, 'overview'])->name('paths.overview');
        Route::get('/paths/all',           [NavigationPathController::class, 'all'])->name('paths.all');
        Route::post('/paths/batch',        [NavigationPathController::class, 'batch'])->name('paths.batch');
        Route::get('/paths/compute',       [NavigationPathController::class, 'compute'])->name('paths.compute');
        Route::post('/paths',              [NavigationPathController::class, 'store'])->name('paths.store');
        Route::delete('/paths',            [NavigationPathController::class, 'destroy'])->name('paths.destroy');
 
 
});