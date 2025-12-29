<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::view('/', 'tracking.index'); // Set Tracking as Home for now or keep welcome
Route::get('/track', [App\Http\Controllers\TrackingController::class, 'index'])->name('tracking.index');
Route::post('/track', [App\Http\Controllers\TrackingController::class, 'search'])->name('tracking.search');

Route::middleware(['auth', 'verified'])->group(function () {
    // Protected Admin Routes
    Route::middleware(['role:admin'])->group(function () {
        Route::delete('/carnets/{carnet}', [App\Http\Controllers\CarnetController::class, 'destroy'])->name('carnets.destroy');
        Route::put('/carnets/{carnet}/payment', [App\Http\Controllers\CarnetController::class, 'togglePayment'])->name('carnets.togglePayment');
        Route::post('/carnets/{carnet}/request-payment', [App\Http\Controllers\CarnetController::class, 'requestPayment'])->name('carnets.requestPayment');

        // Settlements & Payments Section
        Route::get('/settlements', [App\Http\Controllers\SettlementController::class, 'index'])->name('settlements.index');
        Route::get('/settlements/{messenger}', [App\Http\Controllers\SettlementController::class, 'show'])->name('settlements.show');
        Route::post('/settlements/{messenger}', [App\Http\Controllers\SettlementController::class, 'store'])->name('settlements.store');

        Route::get('/payments', [App\Http\Controllers\PaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/{messenger}', [App\Http\Controllers\PaymentController::class, 'show'])->name('payments.show');
        Route::post('/payments/{messenger}', [App\Http\Controllers\PaymentController::class, 'store'])->name('payments.store');
        Route::get('/payments/{payment}/receipt', [App\Http\Controllers\PaymentController::class, 'receipt'])->name('payments.receipt');
        Route::get('/payments/{payment}/export', [App\Http\Controllers\PaymentController::class, 'export'])->name('payments.export');

        // User Management
        Route::resource('users', App\Http\Controllers\UserController::class);

        // System Settings
        Route::get('/settings', [App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [App\Http\Controllers\SettingController::class, 'update'])->name('settings.update');
        Route::post('/settings/backup', [App\Http\Controllers\SettingController::class, 'runBackup'])->name('settings.backup');
        Route::get('/settings/backup/download', [App\Http\Controllers\SettingController::class, 'downloadBackup'])->name('settings.backup.download');
        Route::delete('/settings/backup', [App\Http\Controllers\SettingController::class, 'deleteBackup'])->name('settings.backup.delete');
        Route::post('/settings/backup/restore', [App\Http\Controllers\SettingController::class, 'restoreBackup'])->name('settings.backup.restore');

        // Activity Logs
        Route::get('/activity-log', [App\Http\Controllers\ActivityLogController::class, 'index'])->name('activity.index');

        // Advanced Reports
        Route::get('/reports', [App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export-general', [App\Http\Controllers\ReportController::class, 'exportGeneral'])->name('reports.exportGeneral');
    });

    // General Access (Admin + Operator)
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('carnets', App\Http\Controllers\CarnetController::class)->except(['destroy']);
    Route::get('/carnets/export', [App\Http\Controllers\CarnetController::class, 'export'])->name('carnets.export');
    Route::get('/carnets/import/template', [App\Http\Controllers\CarnetController::class, 'downloadTemplate'])->name('carnets.downloadTemplate');
    Route::get('/carnets/import', [App\Http\Controllers\CarnetController::class, 'import'])->name('carnets.import');
    Route::post('/carnets/import', [App\Http\Controllers\CarnetController::class, 'processImport'])->name('carnets.processImport');

    Route::put('/carnets/{carnet}/status', [App\Http\Controllers\CarnetController::class, 'updateStatus'])->name('carnets.updateStatus');
    Route::get('/carnets/{carnet}/print-envelope', [App\Http\Controllers\CarnetController::class, 'printEnvelope'])->name('carnets.printEnvelope');
    Route::post('/carnets/bulk-envelope-print', [App\Http\Controllers\CarnetController::class, 'bulkPrintEnvelope'])->name('carnets.bulkPrintEnvelope');

    Route::resource('messengers', App\Http\Controllers\MessengerController::class);

    // Routing Sheets
    Route::get('/routing-sheets', [App\Http\Controllers\RoutingSheetController::class, 'index'])->name('routing-sheets.index');
    Route::post('/routing-sheets', [App\Http\Controllers\RoutingSheetController::class, 'store'])->name('routing-sheets.store');
    Route::get('/routing-sheets/{routingSheet}', [App\Http\Controllers\RoutingSheetController::class, 'show'])->name('routing-sheets.show');
    Route::get('/routing-sheets/{routingSheet}/export', [App\Http\Controllers\RoutingSheetController::class, 'export'])->name('routing_sheets.export');
    Route::get('/routing-sheets/{routingSheet}/pdf', [App\Http\Controllers\RoutingSheetController::class, 'pdf'])->name('routing_sheets.pdf');

    // Kanban Board
    Route::get('/board', [App\Http\Controllers\BoardController::class, 'index'])->name('board.index');
    Route::post('/board/update-status', [App\Http\Controllers\BoardController::class, 'updateStatus'])->name('board.updateStatus');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
