<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التقرير المالي - عيادة ثيرابي كير</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Tajawal', sans-serif;
            margin: 0;
            padding: 24px;
            color: #1e293b;
            background: #ffffff;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid #2E6B65;
            padding-bottom: 16px;
            margin-bottom: 24px;
        }
        .header h1 {
            margin: 0;
            color: #2E6B65;
            font-size: 24px;
            font-weight: 900;
        }
        .header p {
            margin: 4px 0 0 0;
            color: #64748b;
            font-size: 14px;
            font-weight: 600;
        }
        .meta-info {
            text-align: left;
            font-size: 12px;
            color: #475569;
            line-height: 1.7;
        }
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 28px;
        }
        .kpi-card {
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            padding: 14px 16px;
            background: #f8fafc;
        }
        .kpi-card span {
            font-size: 12px;
            color: #64748b;
            display: block;
            font-weight: 700;
            margin-bottom: 4px;
        }
        .kpi-card h3 {
            margin: 0;
            font-size: 20px;
            font-weight: 900;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            margin-top: 10px;
        }
        th {
            background: #f1f5f9;
            color: #334155;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            text-align: right;
            font-weight: 800;
        }
        td {
            padding: 10px 14px;
            border: 1px solid #e2e8f0;
            text-align: right;
        }
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
        }
        .badge-paid {
            background: #dcfce7;
            color: #166534;
        }
        .badge-unpaid {
            background: #fee2e2;
            color: #991b1b;
        }
        .badge-plan {
            background: #e0f2fe;
            color: #0369a1;
        }
        .footer {
            margin-top: 40px;
            border-top: 1px solid #cbd5e1;
            padding-top: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            color: #64748b;
        }
        .no-print-bar {
            background: #f1f5f9;
            padding: 12px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .print-btn {
            background: #2E6B65;
            color: #ffffff;
            border: none;
            padding: 8px 18px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
        }
        @media print {
            .no-print-bar {
                display: none !important;
            }
            body {
                padding: 0;
            }
            @page {
                margin: 15mm;
            }
        }
    </style>
</head>
<body>

    <div class="no-print-bar">
        <span>جاهز للطباعة أو الحفظ كملف PDF</span>
        <button class="print-btn" onclick="window.print()">🖨️ طباعة الآن (Print)</button>
    </div>

    <div class="header">
        <div>
            <h1>عيادة ثيرابي كير للصحة النفسية</h1>
            <p>كشف الحساب والتقرير المالي الرسمي</p>
        </div>
        <div class="meta-info">
            <div><strong>نطاق الفترة:</strong> من {{ $startDate }} إلى {{ $endDate }}</div>
            <div><strong>تاريخ الاستخراج:</strong> {{ now()->format('Y-m-d h:i A') }}</div>
            <div><strong>الطبيب المسؤول:</strong> {{ $doctor?->name ?? 'د. الطبيب المعالج' }}</div>
        </div>
    </div>

    <div class="kpi-grid">
        <div class="kpi-card">
            <span>إجمالي المحصل الفعلي</span>
            <h3 style="color: #047857;">{{ number_format($totalRevenue, 2) }} ج.م</h3>
            <small style="color: #64748b; font-size: 11px;">عدد {{ $paidCount }} جلسة</small>
        </div>
        <div class="kpi-card">
            <span>مبالغ غير محصلة (معلقة)</span>
            <h3 style="color: #c2410c;">{{ number_format($unpaidRevenue, 2) }} ج.م</h3>
            <small style="color: #64748b; font-size: 11px;">عدد {{ $unpaidCount }} جلسة</small>
        </div>
        <div class="kpi-card">
            <span>إجمالي القيمة الكلية</span>
            <h3 style="color: #1e293b;">{{ number_format($totalExpectedRevenue, 2) }} ج.م</h3>
            <small style="color: #64748b; font-size: 11px;">إجمالي {{ $totalAppointments }} موعد</small>
        </div>
        <div class="kpi-card">
            <span>نسبة التحصيل</span>
            <h3 style="color: #2563eb;">{{ $collectionRate }}%</h3>
            <small style="color: #64748b; font-size: 11px;">معدل السداد الفعلي</small>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 25%;">المريض</th>
                <th style="width: 20%;">نوع الجلسة / الخطة</th>
                <th style="width: 20%;">التاريخ والموعد</th>
                <th style="width: 12%;">المبلغ</th>
                <th style="width: 11%;">حالة الدفع</th>
                <th style="width: 12%;">طريقة التحصيل</th>
            </tr>
        </thead>
        <tbody>
            @forelse($appointments as $appt)
                <tr>
                    <td>
                        <strong>{{ $appt->patient?->name ?? 'مريض غير مسجل' }}</strong>
                        @if($appt->patient?->phone)
                            <div style="font-size: 11px; color: #64748b;">{{ $appt->patient->phone }}</div>
                        @endif
                    </td>
                    <td>
                        @if($appt->sessionPlan)
                            <span class="badge badge-plan">{{ $appt->sessionPlan->name }}</span>
                        @else
                            <span style="color: #64748b;">جلسة عامة</span>
                        @endif
                    </td>
                    <td>
                        <div>{{ \Carbon\Carbon::parse($appt->date)->locale('ar')->translatedFormat('l، d/m/Y') }}</div>
                        <div style="font-size: 11px; color: #64748b;">{{ \Carbon\Carbon::parse($appt->start_time)->format('h:i A') }}</div>
                    </td>
                    <td>
                        <strong style="color: {{ $appt->payment_status === 'paid' ? '#047857' : '#c2410c' }};">
                            {{ number_format($appt->amount ?? 0, 2) }} ج.م
                        </strong>
                    </td>
                    <td>
                        @if($appt->payment_status === 'paid')
                            <span class="badge badge-paid">✓ مدفوع</span>
                        @else
                            <span class="badge badge-unpaid">⏳ معلق</span>
                        @endif
                    </td>
                    <td>
                        @if($appt->payment_method === 'cash')
                            <span>💵 نقداً</span>
                        @elseif($appt->payment_method === 'vodafone_cash')
                            <span>📱 فودافون كاش</span>
                        @elseif($appt->payment_method === 'card')
                            <span>💳 بطاقة</span>
                        @else
                            <span style="color: #94a3b8;">—</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 30px; color: #64748b;">
                        لا توجد حجوزات مسجلة في هذا النطاق الزمني
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <div>عيادة ثيرابي كير للصحة النفسية - نظام الإدارة الطبية</div>
        <div>توقيع واعتماد الطبيب المسئول: ..............................</div>
    </div>

    <script>
        window.addEventListener('load', function() {
            setTimeout(function() {
                window.print();
            }, 400);
        });
    </script>
</body>
</html>
