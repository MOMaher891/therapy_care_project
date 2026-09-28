<?php

use App\Http\Controllers\FinancialReportPrintController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $plans = \App\Models\SessionPlan::where('is_active', true)->orderBy('sort_order', 'asc')->get();
    return view('welcome', compact('plans'));
});

Route::get('/admin/financial-report/print', [FinancialReportPrintController::class, 'print'])
    ->name('financial-report.print')
    ->middleware(['web', 'auth']);

// Fallback route for storage files (ensures images always load even on servers where symlink is broken/missing)
Route::get('/storage/{path}', function (string $path) {
    if (!\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
        abort(404);
    }
    return \Illuminate\Support\Facades\Storage::disk('public')->response($path);
})->where('path', '.*');

