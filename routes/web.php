<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SaleController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Employee\DashboardController as EmployeeDashboardController;
use App\Http\Controllers\Employee\ClientController as EmployeeClientController;
use App\Http\Controllers\Employee\ProductController as EmployeeProductController;
use App\Http\Controllers\Employee\SaleController as EmployeeSaleController;

// ─── Public Routes ─────────────────────────────────────────
Route::get('/', fn() => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── Admin Routes ───────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware('role.admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/users',             [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create',      [UserController::class, 'create'])->name('users.create');
    Route::post('/users',            [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}',      [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}',   [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/clients/export', [ClientController::class, 'export'])->name('clients.export');

    Route::get('/clients',               [ClientController::class, 'index'])->name('clients.index');
    Route::get('/clients/create',        [ClientController::class, 'create'])->name('clients.create');
    Route::post('/clients',              [ClientController::class, 'store'])->name('clients.store');
    Route::get('/clients/{client}/edit', [ClientController::class, 'edit'])->name('clients.edit');
    Route::put('/clients/{client}',      [ClientController::class, 'update'])->name('clients.update');
    Route::delete('/clients/{client}',   [ClientController::class, 'destroy'])->name('clients.destroy');

    Route::get('/categories',                 [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create',          [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories',                [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}',      [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}',   [CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/products',                [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create',         [ProductController::class, 'create'])->name('products.create');
    Route::post('/products',               [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}',      [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}',   [ProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/sales/export',    [SaleController::class, 'export'])->name('sales.export');

    Route::get('/sales',           [SaleController::class, 'index'])->name('sales.index');
    Route::get('/sales/create',    [SaleController::class, 'create'])->name('sales.create');
    Route::post('/sales',          [SaleController::class, 'store'])->name('sales.store');
    Route::get('/sales/{sale}',    [SaleController::class, 'show'])->name('sales.show');
    Route::delete('/sales/{sale}', [SaleController::class, 'destroy'])->name('sales.destroy');

    Route::get('/invoices/export', [InvoiceController::class, 'export'])->name('invoices.export');

    Route::get('/invoices',                    [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/{invoice}',          [InvoiceController::class, 'show'])->name('invoices.show');
    Route::patch('/invoices/{invoice}/status', [InvoiceController::class, 'updateStatus'])->name('invoices.status');

    // Parametres
    Route::get('/parametres',         [App\Http\Controllers\Admin\ParametreController::class, 'index'])->name('parametres.index');
    Route::get('/parametres/create',  [App\Http\Controllers\Admin\ParametreController::class, 'create'])->name('parametres.create');
    Route::post('/parametres',        [App\Http\Controllers\Admin\ParametreController::class, 'store'])->name('parametres.store');
    Route::put('/parametres',         [App\Http\Controllers\Admin\ParametreController::class, 'update'])->name('parametres.update');
    Route::delete('/parametres/{parametre}', [App\Http\Controllers\Admin\ParametreController::class, 'destroy'])->name('parametres.destroy');

    // Pipelines
    Route::get('/pipelines',                  [App\Http\Controllers\Admin\PipelineVenteController::class, 'index'])->name('pipelines.index');
    Route::get('/pipelines/create',           [App\Http\Controllers\Admin\PipelineVenteController::class, 'create'])->name('pipelines.create');
    Route::post('/pipelines',                 [App\Http\Controllers\Admin\PipelineVenteController::class, 'store'])->name('pipelines.store');
    Route::get('/pipelines/{pipeline}/edit',  [App\Http\Controllers\Admin\PipelineVenteController::class, 'edit'])->name('pipelines.edit');
    Route::put('/pipelines/{pipeline}',       [App\Http\Controllers\Admin\PipelineVenteController::class, 'update'])->name('pipelines.update');
    Route::delete('/pipelines/{pipeline}',    [App\Http\Controllers\Admin\PipelineVenteController::class, 'destroy'])->name('pipelines.destroy');

    // Prospects
    Route::get('/prospects',                 [App\Http\Controllers\Admin\ProspectController::class, 'index'])->name('prospects.index');
    Route::get('/prospects/create',          [App\Http\Controllers\Admin\ProspectController::class, 'create'])->name('prospects.create');
    Route::post('/prospects',                [App\Http\Controllers\Admin\ProspectController::class, 'store'])->name('prospects.store');
    Route::get('/prospects/{prospect}',      [App\Http\Controllers\Admin\ProspectController::class, 'show'])->name('prospects.show');
    Route::get('/prospects/{prospect}/edit', [App\Http\Controllers\Admin\ProspectController::class, 'edit'])->name('prospects.edit');
    Route::put('/prospects/{prospect}',      [App\Http\Controllers\Admin\ProspectController::class, 'update'])->name('prospects.update');
    Route::delete('/prospects/{prospect}',   [App\Http\Controllers\Admin\ProspectController::class, 'destroy'])->name('prospects.destroy');

    // Equipes
    Route::get('/equipes',                [App\Http\Controllers\Admin\EquipeVenteController::class, 'index'])->name('equipes.index');
    Route::get('/equipes/create',         [App\Http\Controllers\Admin\EquipeVenteController::class, 'create'])->name('equipes.create');
    Route::post('/equipes',               [App\Http\Controllers\Admin\EquipeVenteController::class, 'store'])->name('equipes.store');
    Route::get('/equipes/{equipe}/edit',  [App\Http\Controllers\Admin\EquipeVenteController::class, 'edit'])->name('equipes.edit');
    Route::put('/equipes/{equipe}',       [App\Http\Controllers\Admin\EquipeVenteController::class, 'update'])->name('equipes.update');
    Route::delete('/equipes/{equipe}',    [App\Http\Controllers\Admin\EquipeVenteController::class, 'destroy'])->name('equipes.destroy');

    // Devis
    Route::get('/devis',               [App\Http\Controllers\Admin\DevisController::class, 'index'])->name('devis.index');
    Route::get('/devis/create',        [App\Http\Controllers\Admin\DevisController::class, 'create'])->name('devis.create');
    Route::post('/devis',              [App\Http\Controllers\Admin\DevisController::class, 'store'])->name('devis.store');
    Route::get('/devis/{devis}',        [App\Http\Controllers\Admin\DevisController::class, 'show'])->name('devis.show');
    Route::get('/devis/{devis}/edit',   [App\Http\Controllers\Admin\DevisController::class, 'edit'])->name('devis.edit');
    Route::put('/devis/{devis}',        [App\Http\Controllers\Admin\DevisController::class, 'update'])->name('devis.update');
    Route::delete('/devis/{devis}',     [App\Http\Controllers\Admin\DevisController::class, 'destroy'])->name('devis.destroy');

    // Opportunites
    Route::get('/opportunites',                    [App\Http\Controllers\Admin\OpportuniteController::class, 'index'])->name('opportunites.index');
    Route::get('/opportunites/create',             [App\Http\Controllers\Admin\OpportuniteController::class, 'create'])->name('opportunites.create');
    Route::post('/opportunites',                   [App\Http\Controllers\Admin\OpportuniteController::class, 'store'])->name('opportunites.store');
    Route::get('/opportunites/{opportunite}',      [App\Http\Controllers\Admin\OpportuniteController::class, 'show'])->name('opportunites.show');
    Route::get('/opportunites/{opportunite}/edit', [App\Http\Controllers\Admin\OpportuniteController::class, 'edit'])->name('opportunites.edit');
    Route::put('/opportunites/{opportunite}',      [App\Http\Controllers\Admin\OpportuniteController::class, 'update'])->name('opportunites.update');
    Route::post('/opportunites/{opportunite}/stage', [App\Http\Controllers\Admin\OpportuniteController::class, 'updateStage'])->name('opportunites.stage');
    Route::delete('/opportunites/{opportunite}',   [App\Http\Controllers\Admin\OpportuniteController::class, 'destroy'])->name('opportunites.destroy');

    // Membres Equipe (nested under equipes)
    Route::get('/equipes/{equipe}/membres',                    [App\Http\Controllers\Admin\MembreEquipeVenteController::class, 'index'])->name('equipes.membres.index');
    Route::post('/equipes/{equipe}/membres',                   [App\Http\Controllers\Admin\MembreEquipeVenteController::class, 'store'])->name('equipes.membres.store');
    Route::delete('/equipes/{equipe}/membres/{membre}',        [App\Http\Controllers\Admin\MembreEquipeVenteController::class, 'destroy'])->name('equipes.membres.destroy');

    // Taches CRM
    Route::get('/taches',               [App\Http\Controllers\Admin\TacheCRMController::class, 'index'])->name('taches.index');
    Route::get('/taches/create',        [App\Http\Controllers\Admin\TacheCRMController::class, 'create'])->name('taches.create');
    Route::post('/taches',              [App\Http\Controllers\Admin\TacheCRMController::class, 'store'])->name('taches.store');
    Route::get('/taches/{tache}/edit',  [App\Http\Controllers\Admin\TacheCRMController::class, 'edit'])->name('taches.edit');
    Route::put('/taches/{tache}',       [App\Http\Controllers\Admin\TacheCRMController::class, 'update'])->name('taches.update');
    Route::delete('/taches/{tache}',    [App\Http\Controllers\Admin\TacheCRMController::class, 'destroy'])->name('taches.destroy');

    // Interactions
    Route::get('/interactions',          [App\Http\Controllers\Admin\InteractionController::class, 'index'])->name('interactions.index');
    Route::get('/interactions/create',   [App\Http\Controllers\Admin\InteractionController::class, 'create'])->name('interactions.create');
    Route::post('/interactions',         [App\Http\Controllers\Admin\InteractionController::class, 'store'])->name('interactions.store');
    Route::delete('/interactions/{interaction}', [App\Http\Controllers\Admin\InteractionController::class, 'destroy'])->name('interactions.destroy');

    // Commentaires
    Route::get('/commentaires',          [App\Http\Controllers\Admin\CommentaireController::class, 'index'])->name('commentaires.index');
    Route::get('/commentaires/create',   [App\Http\Controllers\Admin\CommentaireController::class, 'create'])->name('commentaires.create');
    Route::post('/commentaires',         [App\Http\Controllers\Admin\CommentaireController::class, 'store'])->name('commentaires.store');
    Route::delete('/commentaires/{commentaire}', [App\Http\Controllers\Admin\CommentaireController::class, 'destroy'])->name('commentaires.destroy');

    // Notifications
    Route::get('/notifications',                          [App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/create',                   [App\Http\Controllers\Admin\NotificationController::class, 'create'])->name('notifications.create');
    Route::post('/notifications',                         [App\Http\Controllers\Admin\NotificationController::class, 'store'])->name('notifications.store');
    Route::patch('/notifications/{notification}/read',    [App\Http\Controllers\Admin\NotificationController::class, 'markRead'])->name('notifications.markRead');
    Route::patch('/notifications/read-all',               [App\Http\Controllers\Admin\NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
    Route::delete('/notifications/{notification}',        [App\Http\Controllers\Admin\NotificationController::class, 'destroy'])->name('notifications.destroy');

    // Pieces Jointes
    Route::get('/pieces',                  [App\Http\Controllers\Admin\PieceJointeController::class, 'index'])->name('pieces.index');
    Route::get('/pieces/create',           [App\Http\Controllers\Admin\PieceJointeController::class, 'create'])->name('pieces.create');
    Route::post('/pieces',                 [App\Http\Controllers\Admin\PieceJointeController::class, 'store'])->name('pieces.store');
    Route::get('/pieces/{piece}/download', [App\Http\Controllers\Admin\PieceJointeController::class, 'download'])->name('pieces.download');
    Route::delete('/pieces/{piece}',       [App\Http\Controllers\Admin\PieceJointeController::class, 'destroy'])->name('pieces.destroy');

    // Journal Activite
    Route::get('/journal',              [App\Http\Controllers\Admin\JournalActiviteController::class, 'index'])->name('journal.index');
    Route::delete('/journal/clear',     [App\Http\Controllers\Admin\JournalActiviteController::class, 'clear'])->name('journal.clear');
    Route::delete('/journal/{journal}', [App\Http\Controllers\Admin\JournalActiviteController::class, 'destroy'])->name('journal.destroy');

    // Ticket Support Lies
    Route::get('/tickets',               [App\Http\Controllers\Admin\TicketSupportLieController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/create',        [App\Http\Controllers\Admin\TicketSupportLieController::class, 'create'])->name('tickets.create');
    Route::post('/tickets',              [App\Http\Controllers\Admin\TicketSupportLieController::class, 'store'])->name('tickets.store');
    Route::delete('/tickets/{ticket}',   [App\Http\Controllers\Admin\TicketSupportLieController::class, 'destroy'])->name('tickets.destroy');

    // Profile Admin
    Route::get('/profile',  [App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile',  [App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
});

// ─── Employee Routes ────────────────────────────────────────
Route::prefix('employee')->name('employee.')->middleware('role.employee')->group(function () {
    Route::get('/dashboard', [EmployeeDashboardController::class, 'index'])->name('dashboard');

    Route::get('/clients',               [EmployeeClientController::class, 'index'])->name('clients.index');
    Route::get('/clients/create',        [EmployeeClientController::class, 'create'])->name('clients.create');
    Route::post('/clients',              [EmployeeClientController::class, 'store'])->name('clients.store');
    Route::get('/clients/{client}/edit', [EmployeeClientController::class, 'edit'])->name('clients.edit');
    Route::put('/clients/{client}',      [EmployeeClientController::class, 'update'])->name('clients.update');

    Route::get('/products', [EmployeeProductController::class, 'index'])->name('products.index');

    Route::get('/sales',        [EmployeeSaleController::class, 'index'])->name('sales.index');
    Route::get('/sales/create', [EmployeeSaleController::class, 'create'])->name('sales.create');
    Route::post('/sales',       [EmployeeSaleController::class, 'store'])->name('sales.store');
    Route::get('/sales/{sale}', [EmployeeSaleController::class, 'show'])->name('sales.show');

    // Notifications employee
    Route::get('notifications', [App\Http\Controllers\Employee\NotificationController::class, 'index'])
        ->name('notifications.index');
    Route::patch('notifications/read-all', [App\Http\Controllers\Employee\NotificationController::class, 'markAllRead'])
        ->name('notifications.markAllRead');
    Route::patch('notifications/{notification}/read', [App\Http\Controllers\Employee\NotificationController::class, 'markRead'])
        ->name('notifications.markRead');

    // Prospects employee
    Route::get('/prospects', [App\Http\Controllers\Employee\ProspectController::class, 'index'])->name('prospects.index');
    Route::get('/prospects/create', [App\Http\Controllers\Employee\ProspectController::class, 'create'])->name('prospects.create');
    Route::post('/prospects', [App\Http\Controllers\Employee\ProspectController::class, 'store'])->name('prospects.store');
    Route::get('/prospects/{prospect}/edit', [App\Http\Controllers\Employee\ProspectController::class, 'edit'])->name('prospects.edit');
    Route::put('/prospects/{prospect}', [App\Http\Controllers\Employee\ProspectController::class, 'update'])->name('prospects.update');

    // Opportunites employee (create, edit, stage updates)
    Route::get('/opportunites', [App\Http\Controllers\Employee\OpportuniteController::class, 'index'])->name('opportunites.index');
    Route::get('/opportunites/create', [App\Http\Controllers\Employee\OpportuniteController::class, 'create'])->name('opportunites.create');
    Route::post('/opportunites', [App\Http\Controllers\Employee\OpportuniteController::class, 'store'])->name('opportunites.store');
    Route::get('/opportunites/{opportunite}/edit', [App\Http\Controllers\Employee\OpportuniteController::class, 'edit'])->name('opportunites.edit');
    Route::put('/opportunites/{opportunite}', [App\Http\Controllers\Employee\OpportuniteController::class, 'update'])->name('opportunites.update');
    Route::delete('/opportunites/{opportunite}', [App\Http\Controllers\Employee\OpportuniteController::class, 'destroy'])->name('opportunites.destroy');
    Route::post('/opportunites/{opportunite}/stage', [App\Http\Controllers\Employee\OpportuniteController::class, 'updateStage'])->name('opportunites.stage');

    // Taches employee
    Route::get('/taches', [App\Http\Controllers\Employee\TacheController::class, 'index'])->name('taches.index');
});

// ─── Client Routes ──────────────────────────────────────────
Route::prefix('client')->name('client.')->middleware('auth.custom')->group(function () {
    Route::get('/dashboard',        [App\Http\Controllers\Client\DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/purchases',        [App\Http\Controllers\Client\DashboardController::class, 'purchases'])->name('purchases');
    Route::get('/invoices',         [App\Http\Controllers\Client\DashboardController::class, 'invoices'])->name('invoices');
    Route::get('/invoices/{invoice}/print', [App\Http\Controllers\Client\DashboardController::class, 'printInvoice'])->name('invoices.print');
    Route::get('/profile',          [App\Http\Controllers\Client\DashboardController::class, 'profile'])->name('profile');
    Route::get('/profile/edit',     [App\Http\Controllers\Client\DashboardController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile',          [App\Http\Controllers\Client\DashboardController::class, 'updateProfile'])->name('profile.update');
});
