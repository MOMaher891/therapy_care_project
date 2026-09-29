@php
    $patient = $record?->patient;
    $previousAppointments = $patient 
        ? \App\Models\Appointment::query()
            ->where('patient_id', $patient->id)
            ->where('id', '!=', $record->id)
            ->where(function($q) {
                $q->whereNotNull('notes')->where('notes', '!=', '')
                  ->orWhereNotNull('preparation_notes')->where('preparation_notes', '!=', '');
            })
            ->orderBy('date', 'desc')
            ->orderBy('start_time', 'desc')
            ->limit(5)
            ->get()
        : collect();
@endphp

<div style="display: flex; flex-direction: column; gap: 14px; margin-bottom: 8px;">

    <!-- Patient Medical Bio Card -->
    <div style="background: rgba(46, 107, 101, 0.07); border: 1px solid rgba(46, 107, 101, 0.2); border-radius: 12px; padding: 14px 16px;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
            <span style="font-weight: 800; font-size: 13px; color: #1F4E4A; display: flex; align-items: center; gap: 6px;">
                <span>👤</span> ملف المريض: {{ $patient?->name ?? 'غير محدد' }}
            </span>
            <span style="font-size: 12px; color: #2E6B65; font-weight: 600;">
                📞 {{ $patient?->phone ?? '—' }}
            </span>
        </div>
        <div style="font-size: 12px; color: #475569; line-height: 1.6;">
            <strong>التاريخ المرضي العام:</strong> 
            {{ $patient?->notes ?: 'لا توجد ملاحظات عامة مسجلة في ملف المريض' }}
        </div>
    </div>

    <!-- Previous Sessions Notes Accordion/Timeline -->
    <div>
        <div style="font-weight: 800; font-size: 13px; color: #1E293B; margin-bottom: 8px; display: flex; align-items: center; gap: 6px;">
            <span>📚</span> أرشيف ملاحظات الجلسات السابقة ({{ $previousAppointments->count() }} جلسات سابقة مسجلة):
        </div>

        @if($previousAppointments->isEmpty())
            <div style="background: #F8FAFC; border: 1px dashed #CBD5E1; border-radius: 10px; padding: 12px; text-align: center; font-size: 12px; color: #64748B;">
                ✨ هذه أول جلسة أو لا توجد ملاحظات مسجلة لجلسات سابقة لهذا المريض.
            </div>
        @else
            <div style="display: flex; flex-direction: column; gap: 10px; max-height: 220px; overflow-y: auto; padding-inline-end: 4px;">
                @foreach($previousAppointments as $prev)
                    <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-right: 4px solid #2E6B65; border-radius: 10px; padding: 10px 14px; box-shadow: 0 1px 4px rgba(0,0,0,0.03);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; font-size: 12px;">
                            <span style="font-weight: 700; color: #1E293B;">
                                🗓️ جلسة {{ \Carbon\Carbon::parse($prev->date)->format('Y-m-d') }}
                                <small style="color: #64748B;">({{ \Carbon\Carbon::parse($prev->start_time)->format('h:i A') }})</small>
                            </span>
                            <span style="background: rgba(46, 107, 101, 0.1); color: #2E6B65; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 6px;">
                                {{ $prev->status === 'completed' ? 'مكتملة' : 'جلسة سابقة' }}
                            </span>
                        </div>

                        @if($prev->preparation_notes)
                            <div style="font-size: 12px; color: #475569; margin-bottom: 4px; background: #F1F5F9; padding: 6px 10px; border-radius: 6px;">
                                <strong style="color: #0F766E;">📋 تحضير الجلسة:</strong> {{ $prev->preparation_notes }}
                            </div>
                        @endif

                        @if($prev->notes)
                            <div style="font-size: 12px; color: #334155; line-height: 1.5;">
                                <strong style="color: #1E293B;">🩺 ملاحظات الطبيب والتشخيص:</strong> {{ $prev->notes }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
