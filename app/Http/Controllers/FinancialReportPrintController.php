<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\SessionPlan;
use Illuminate\Http\Request;

class FinancialReportPrintController extends Controller
{
    public function print(Request $request)
    {
        $startDate = $request->query('startDate', today()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->query('endDate', today()->format('Y-m-d'));
        $paymentStatus = $request->query('paymentStatus', 'all');
        $paymentMethod = $request->query('paymentMethod', 'all');
        $planFilter = $request->query('planFilter', 'all');

        $query = Appointment::query()
            ->with(['patient', 'sessionPlan'])
            ->when($startDate, fn ($q) => $q->whereDate('date', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->whereDate('date', '<=', $endDate))
            ->when($paymentStatus !== 'all', fn ($q) => $q->where('payment_status', $paymentStatus))
            ->when($paymentMethod !== 'all', fn ($q) => $q->where('payment_method', $paymentMethod))
            ->when($planFilter !== 'all', fn ($q) => $q->where('session_plan_id', $planFilter))
            ->orderBy('date', 'desc')
            ->orderBy('start_time', 'desc');

        $appointments = $query->get();

        $paidAppointments = $appointments->where('payment_status', Appointment::PAYMENT_STATUS_PAID);
        $unpaidAppointments = $appointments->where('payment_status', Appointment::PAYMENT_STATUS_UNPAID);

        $totalRevenue = (float) $paidAppointments->sum('amount');
        $unpaidRevenue = (float) $unpaidAppointments->sum('amount');
        $totalExpectedRevenue = $totalRevenue + $unpaidRevenue;

        $collectionRate = $totalExpectedRevenue > 0 
            ? round(($totalRevenue / $totalExpectedRevenue) * 100, 1) 
            : 0;

        return view('print.financial-report', [
            'appointments' => $appointments,
            'totalAppointments' => $appointments->count(),
            'paidCount' => $paidAppointments->count(),
            'unpaidCount' => $unpaidAppointments->count(),
            'totalRevenue' => $totalRevenue,
            'unpaidRevenue' => $unpaidRevenue,
            'totalExpectedRevenue' => $totalExpectedRevenue,
            'collectionRate' => $collectionRate,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'doctor' => auth()->user(),
        ]);
    }
}
