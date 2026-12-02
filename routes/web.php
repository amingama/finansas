<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CommitmentController;
use App\Http\Controllers\ObligationController;
use App\Http\Controllers\ExpenditureController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AuditTrailController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FiscalYearController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\ConfigurationController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NoticeController;

// Root redirect
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Public Dashboard (No authentication required, accessible by anyone / public)
Route::get('/public-dashboard', [DashboardController::class, 'publicDashboard'])->name('dashboard.public');
Route::get('/public-dashboard.php', function () {
    return redirect()->route('dashboard.public');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Cascading AJAX API Endpoints (accessible for dynamic forms & cascading dropdowns)
Route::prefix('api/cascading')->group(function () {
    Route::get('/divisions/{directionId}', [BudgetController::class, 'getDivisions'])->name('api.divisions');
    Route::get('/programs/{divisionId?}', [BudgetController::class, 'getPrograms'])->name('api.programs');
    Route::get('/sub-programs/{programId}', [BudgetController::class, 'getSubPrograms'])->name('api.sub-programs');
    Route::get('/activities/{subProgramId}', [BudgetController::class, 'getActivities'])->name('api.activities');
    Route::get('/rubrics/{categoryId}', [BudgetController::class, 'getRubrics'])->name('api.rubrics');
    Route::get('/sub-rubrics/{rubricId}', [BudgetController::class, 'getSubRubrics'])->name('api.sub-rubrics');
});

// Authenticated Application Routes
Route::middleware('auth')->group(function () {
    // User Profile & Password Change
    Route::post('/profile/update', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/change-password', [AuthController::class, 'changePassword'])->name('profile.password.update');

    // 1. Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 1.1 Internal Messaging System (MENSÁJEN INTERNU / WhatsApp Style)
    Route::prefix('messages')->name('messages.')->group(function () {
        Route::get('/', [MessageController::class, 'index'])->name('index');
        Route::get('/conversations', [MessageController::class, 'getConversations'])->name('conversations');
        Route::get('/contacts', [MessageController::class, 'getContacts'])->name('contacts');
        Route::post('/direct', [MessageController::class, 'startDirectChat'])->name('direct');
        Route::post('/groups', [MessageController::class, 'createGroup'])->name('groups.store');
        Route::get('/conversations/{id}', [MessageController::class, 'getMessages'])->name('show');
        Route::post('/conversations/{id}/send', [MessageController::class, 'sendMessage'])->name('send');
        Route::get('/attachments/{id}/download', [MessageController::class, 'downloadAttachment'])->name('attachments.download');
        Route::get('/attachments/{id}/preview', [MessageController::class, 'previewAttachment'])->name('attachments.preview');
        Route::post('/messages/{id}/star', [MessageController::class, 'toggleStarMessage'])->name('star');
        Route::put('/messages/{id}', [MessageController::class, 'editMessage'])->name('update');
        Route::delete('/messages/{id}', [MessageController::class, 'deleteMessage'])->name('destroy');
        Route::post('/heartbeat', [MessageController::class, 'heartbeat'])->name('heartbeat');
        Route::get('/sync', [MessageController::class, 'syncUpdates'])->name('sync');
    });

    // 1.2 Quadro Informasaun Digital (Digital Notice Board)
    Route::prefix('notices')->name('notices.')->group(function () {
        Route::get('/', [NoticeController::class, 'index'])->name('index');
        Route::get('/create', [NoticeController::class, 'create'])->name('create');
        Route::post('/', [NoticeController::class, 'store'])->name('store');
        Route::get('/{id}', [NoticeController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [NoticeController::class, 'edit'])->name('edit');
        Route::put('/{id}', [NoticeController::class, 'update'])->name('update');
        Route::delete('/{id}', [NoticeController::class, 'destroy'])->name('destroy');
        Route::get('/attachments/{id}/download', [NoticeController::class, 'downloadAttachment'])->name('attachments.download');
        Route::get('/attachments/{id}/preview', [NoticeController::class, 'previewAttachment'])->name('attachments.preview');
    });

    // 2. Budget Management (INPUT_DATA)
    Route::get('/budgets', [BudgetController::class, 'index'])->name('budgets.index');
    Route::get('/budgets/show/{id}', [BudgetController::class, 'show'])->name('budgets.show');
    Route::get('/budgets/export/excel', [BudgetController::class, 'exportExcel'])->name('budgets.export.excel');
    Route::get('/budgets/export/pdf', [BudgetController::class, 'exportPdf'])->name('budgets.export.pdf');

    // Budget Create & Edit (Admin & Superadmin)
    Route::middleware('role:superadmin,admin,user')->group(function () {
        Route::post('/budgets', [BudgetController::class, 'store'])->name('budgets.store');
        Route::put('/budgets/{id}', [BudgetController::class, 'update'])->name('budgets.update');
        Route::delete('/budgets/{id}', [BudgetController::class, 'destroy'])->name('budgets.destroy');
        Route::get('/budgets/{id}/json', [BudgetController::class, 'getBudgetJson'])->name('budgets.json');
    });

    // Budget Reversal (Admin & Superadmin only)
    Route::middleware('role:superadmin,admin')->group(function () {
        Route::post('/budgets/{id}/reversal', [BudgetController::class, 'reversal'])->name('budgets.reversal');
        Route::get('/budgets/import', [ImportController::class, 'show'])->name('budgets.import');
        Route::post('/budgets/import', [ImportController::class, 'process'])->name('budgets.import.process');
    });

    // 3. Financial Lifecycle
    // Commitments (CPV)
    Route::get('/commitments', [CommitmentController::class, 'index'])->name('commitments.index');
    Route::post('/commitments', [CommitmentController::class, 'store'])->name('commitments.store');

    // Obligations
    Route::get('/obligations', [ObligationController::class, 'index'])->name('obligations.index');
    Route::post('/obligations', [ObligationController::class, 'store'])->name('obligations.store');

    // Expenditures (Gasta / Pagamentu)
    Route::get('/expenditures', [ExpenditureController::class, 'index'])->name('expenditures.index');
    Route::post('/expenditures', [ExpenditureController::class, 'store'])->name('expenditures.store');
    Route::post('/expenditures/{id}/reversal', [ExpenditureController::class, 'reversal'])->name('expenditures.reversal');

    // 4. Reports (18+ Reports)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    // 5. Audit Trail & Transaction Logs
    Route::get('/audit', [AuditTrailController::class, 'index'])->name('audit.index');

    // 6. Konfigurasaun Item (Master Data Management CRUD - Admin & Superadmin only)
    Route::middleware('role:superadmin,admin')->prefix('configurations')->name('configurations.')->group(function () {
        // 1. DIRESAUN
        Route::get('/directions', [ConfigurationController::class, 'directions'])->name('directions.index');
        Route::post('/directions', [ConfigurationController::class, 'storeDirection'])->name('directions.store');
        Route::put('/directions/{id}', [ConfigurationController::class, 'updateDirection'])->name('directions.update');
        Route::delete('/directions/{id}', [ConfigurationController::class, 'destroyDirection'])->name('directions.destroy');

        // 2. DIVIZAUN
        Route::get('/divisions', [ConfigurationController::class, 'divisions'])->name('divisions.index');
        Route::post('/divisions', [ConfigurationController::class, 'storeDivision'])->name('divisions.store');
        Route::put('/divisions/{id}', [ConfigurationController::class, 'updateDivision'])->name('divisions.update');
        Route::delete('/divisions/{id}', [ConfigurationController::class, 'destroyDivision'])->name('divisions.destroy');

        // 3. PROGRAMA
        Route::get('/programs', [ConfigurationController::class, 'programs'])->name('programs.index');
        Route::post('/programs', [ConfigurationController::class, 'storeProgram'])->name('programs.store');
        Route::put('/programs/{id}', [ConfigurationController::class, 'updateProgram'])->name('programs.update');
        Route::delete('/programs/{id}', [ConfigurationController::class, 'destroyProgram'])->name('programs.destroy');

        // 4. SUB PROGRAMA
        Route::get('/sub-programs', [ConfigurationController::class, 'subPrograms'])->name('sub-programs.index');
        Route::post('/sub-programs', [ConfigurationController::class, 'storeSubProgram'])->name('sub-programs.store');
        Route::put('/sub-programs/{id}', [ConfigurationController::class, 'updateSubProgram'])->name('sub-programs.update');
        Route::delete('/sub-programs/{id}', [ConfigurationController::class, 'destroySubProgram'])->name('sub-programs.destroy');

        // 5. ATIVIDADE
        Route::get('/activities', [ConfigurationController::class, 'activities'])->name('activities.index');
        Route::post('/activities', [ConfigurationController::class, 'storeActivity'])->name('activities.store');
        Route::put('/activities/{id}', [ConfigurationController::class, 'updateActivity'])->name('activities.update');
        Route::delete('/activities/{id}', [ConfigurationController::class, 'destroyActivity'])->name('activities.destroy');

        // 6. KATEGORIA ORSAMENTU
        Route::get('/categories', [ConfigurationController::class, 'categories'])->name('categories.index');
        Route::post('/categories', [ConfigurationController::class, 'storeCategory'])->name('categories.store');
        Route::put('/categories/{id}', [ConfigurationController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/categories/{id}', [ConfigurationController::class, 'destroyCategory'])->name('categories.destroy');

        // 7. RUBRIKA
        Route::get('/rubrics', [ConfigurationController::class, 'rubrics'])->name('rubrics.index');
        Route::post('/rubrics', [ConfigurationController::class, 'storeRubric'])->name('rubrics.store');
        Route::put('/rubrics/{id}', [ConfigurationController::class, 'updateRubric'])->name('rubrics.update');
        Route::delete('/rubrics/{id}', [ConfigurationController::class, 'destroyRubric'])->name('rubrics.destroy');

        // 8. SUB RUBRIKA
        Route::get('/sub-rubrics', [ConfigurationController::class, 'subRubrics'])->name('sub-rubrics.index');
        Route::post('/sub-rubrics', [ConfigurationController::class, 'storeSubRubric'])->name('sub-rubrics.store');
        Route::put('/sub-rubrics/{id}', [ConfigurationController::class, 'updateSubRubric'])->name('sub-rubrics.update');
        Route::delete('/sub-rubrics/{id}', [ConfigurationController::class, 'destroySubRubric'])->name('sub-rubrics.destroy');

        // 9. TINAN FISKÁL
        Route::get('/fiscal-years', [ConfigurationController::class, 'fiscalYears'])->name('fiscal-years.index');
        Route::post('/fiscal-years', [ConfigurationController::class, 'storeFiscalYear'])->name('fiscal-years.store');
        Route::put('/fiscal-years/{id}', [ConfigurationController::class, 'updateFiscalYear'])->name('fiscal-years.update');
        Route::delete('/fiscal-years/{id}', [ConfigurationController::class, 'destroyFiscalYear'])->name('fiscal-years.destroy');

        // 10. STATUS
        Route::get('/statuses', [ConfigurationController::class, 'statuses'])->name('statuses.index');
        Route::post('/statuses', [ConfigurationController::class, 'storeStatus'])->name('statuses.store');
        Route::put('/statuses/{id}', [ConfigurationController::class, 'updateStatus'])->name('statuses.update');
        Route::delete('/statuses/{id}', [ConfigurationController::class, 'destroyStatus'])->name('statuses.destroy');

        // 11. FONTES FINANSAMENTO
        Route::get('/funding-sources', [ConfigurationController::class, 'fundingSources'])->name('funding-sources.index');
        Route::post('/funding-sources', [ConfigurationController::class, 'storeFundingSource'])->name('funding-sources.store');
        Route::put('/funding-sources/{id}', [ConfigurationController::class, 'updateFundingSource'])->name('funding-sources.update');
        Route::delete('/funding-sources/{id}', [ConfigurationController::class, 'destroyFundingSource'])->name('funding-sources.destroy');

        // 12. LOKAL IMPLEMENTASAUN
        Route::get('/locations', [ConfigurationController::class, 'locations'])->name('locations.index');
        Route::post('/locations', [ConfigurationController::class, 'storeLocation'])->name('locations.store');
        Route::put('/locations/{id}', [ConfigurationController::class, 'updateLocation'])->name('locations.update');
        Route::delete('/locations/{id}', [ConfigurationController::class, 'destroyLocation'])->name('locations.destroy');
    });

    // Legacy Master Data Route (redirects to directions)
    Route::get('/masters', function() {
        return redirect()->route('configurations.directions.index');
    })->name('masters.index');

    // 7. Fiscal Year Management
    Route::get('/fiscal-years', [FiscalYearController::class, 'index'])->name('fiscal-years.index');
    Route::middleware('role:superadmin')->group(function () {
        Route::post('/fiscal-years', [FiscalYearController::class, 'store'])->name('fiscal-years.store');
        Route::post('/fiscal-years/{id}/current', [FiscalYearController::class, 'setCurrent'])->name('fiscal-years.set-current');
        Route::post('/fiscal-years/{id}/close', [FiscalYearController::class, 'close'])->name('fiscal-years.close');
    });

    // 8. User Management (Superadmin only)
    Route::middleware('role:superadmin')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::post('/users/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    });
});
