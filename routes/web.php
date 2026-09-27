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
