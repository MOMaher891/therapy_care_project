<x-filament-panels::page>
    @php
        $report = $this->reportData;
    @endphp

    <div style="display: flex; flex-direction: column; gap: 24px;">

        <!-- Filter & Control Panel -->
        <div style="background: #ffffff; border-radius: 20px; padding: 22px 26px; border: 1px solid #E2E8F0; box-shadow: 0 4px 20px rgba(0,0,0,0.04);">
            
            <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 18px;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 46px; height: 46px; border-radius: 14px; background: rgba(46, 107, 101, 0.1); display: flex; align-items: center; justify-content: center; font-size: 24px;">
                        📊
                    </div>
                    <div>
                        <h3 style="font-size: 18px; font-weight: 800; color: #1E293B; margin: 0;">خيارات وفلاتر التقرير المالي</h3>
                        <p style="font-size: 13px; color: #64748B; margin: 2px 0 0 0;">بيانات حقيقية مستخرجة مباشرة من قاعدة البيانات</p>
                    </div>
                </div>

                <div style="display: flex; gap: 10px;">
                    <a href="{{ route('financial-report.print', ['startDate' => $startDate, 'endDate' => $endDate, 'paymentStatus' => $paymentStatus, 'paymentMethod' => $paymentMethod, 'planFilter' => $planFilter]) }}" 
                       target="_blank" 
                       style="background: #2E6B65; color: #ffffff; font-weight: 700; font-size: 13px; padding: 10px 20px; border-radius: 12px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(46, 107, 101, 0.25); transition: all 0.2s;">
                        <x-filament::icon icon="heroicon-m-printer" style="width: 18px; height: 18px;" />
                        <span>طباعة التقرير الرسمي (Print)</span>
                    </a>
                </div>
            </div>

            <!-- Presets Row -->
            <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; padding-bottom: 16px; border-bottom: 1px solid #F1F5F9;">
                @php
                    $presets = [
                        'today' => 'اليوم',
                        'yesterday' => 'أمس',
                        'this_week' => 'هذا الأسبوع',
                        'this_month' => 'هذا الشهر',
                        'last_month' => 'الشهر الماضي',
                        'this_year' => 'هذا العام',
                        'all_time' => 'كل الفترات',
                        'custom' => 'مخصص 📅',
                    ];
                @endphp

                @foreach($presets as $key => $label)
                    <button type="button" 
                            wire:click="$set('periodPreset', '{{ $key }}')"
                            style="padding: 6px 14px; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; transition: all 0.2s;
                            {{ $periodPreset === $key 
                                ? 'background: #2E6B65; color: #ffffff; border: 1px solid #2E6B65;' 
                                : 'background: #F8FAFC; color: #475569; border: 1px solid #E2E8F0;' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            <!-- Detailed Filters Grid -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px;">
                
                <div>
                    <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">من تاريخ</label>
                    <input type="date" 
                           wire:model.live="startDate" 
                           style="width: 100%; padding: 8px 12px; border-radius: 10px; border: 1px solid #CBD5E1; font-size: 13px; font-weight: 600; color: #1E293B; background: #ffffff;">
                </div>

                <div>
                    <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">إلى تاريخ</label>
                    <input type="date" 
                           wire:model.live="endDate" 
                           style="width: 100%; padding: 8px 12px; border-radius: 10px; border: 1px solid #CBD5E1; font-size: 13px; font-weight: 600; color: #1E293B; background: #ffffff;">
                </div>

                <div>
                    <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">حالة الدفع</label>
                    <select wire:model.live="paymentStatus" 
                            style="width: 100%; padding: 8px 12px; border-radius: 10px; border: 1px solid #CBD5E1; font-size: 13px; font-weight: 600; color: #1E293B; background: #ffffff;">
                        <option value="all">جميع الحالات (الكل)</option>
                        <option value="paid">مدفوع فقط (Paid) ✅</option>
                        <option value="unpaid">غير مدفوع / معلق (Unpaid) ⏳</option>
                    </select>
                </div>

                <div>
                    <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">طريقة الدفع</label>
                    <select wire:model.live="paymentMethod" 
                            style="width: 100%; padding: 8px 12px; border-radius: 10px; border: 1px solid #CBD5E1; font-size: 13px; font-weight: 600; color: #1E293B; background: #ffffff;">
                        <option value="all">جميع طرق الدفع</option>
                        <option value="cash">نقداً (Cash) 💵</option>
                        <option value="vodafone_cash">فودافون كاش 📱</option>
                        <option value="card">بطاقة بنكية / فيزا 💳</option>
                    </select>
                </div>

                <div>
                    <label style="display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">نوع الخطة / الجلسة</label>
                    <select wire:model.live="planFilter" 
                            style="width: 100%; padding: 8px 12px; border-radius: 10px; border: 1px solid #CBD5E1; font-size: 13px; font-weight: 600; color: #1E293B; background: #ffffff;">
                        <option value="all">جميع الخطط والجلسات</option>
                        @foreach($report['availablePlans'] as $plan)
                            <option value="{{ $plan->id }}">{{ $plan->name }} ({{ number_format($plan->price) }} ج.م)</option>
                        @endforeach
                    </select>
                </div>

            </div>
        </div>

        <!-- Master KPI Summary Cards -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px;">
            
            <!-- 1. Total Collected Revenue -->
            <div style="background: linear-gradient(135deg, #064E3B 0%, #047857 100%); color: #ffffff; border-radius: 18px; padding: 22px 24px; box-shadow: 0 8px 20px rgba(4, 120, 87, 0.2); position: relative; overflow: hidden;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <span style="font-size: 13px; font-weight: 700; color: #A7F3D0; display: block; margin-bottom: 4px;">إجمالي الإيرادات المحصلة</span>
                        <h2 style="font-size: 28px; font-weight: 900; margin: 0; color: #ffffff;">
                            {{ number_format($report['totalRevenue'], 2) }} <span style="font-size: 16px; font-weight: 700;">ج.م</span>
                        </h2>
                    </div>
                    <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 22px;">
                        💰
                    </div>
                </div>
                <div style="margin-top: 14px; font-size: 12px; color: #D1FAE5; display: flex; align-items: center; gap: 6px;">
                    <span>✅ عدد {{ $report['paidCount'] }} جلسة محصلة</span>
                </div>
            </div>

            <!-- 2. Pending / Unpaid Revenue -->
            <div style="background: linear-gradient(135deg, #7C2D12 0%, #C2410C 100%); color: #ffffff; border-radius: 18px; padding: 22px 24px; box-shadow: 0 8px 20px rgba(194, 65, 12, 0.2); position: relative; overflow: hidden;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <span style="font-size: 13px; font-weight: 700; color: #FED7AA; display: block; margin-bottom: 4px;">مبالغ غير محصلة (معلقة)</span>
                        <h2 style="font-size: 28px; font-weight: 900; margin: 0; color: #ffffff;">
                            {{ number_format($report['unpaidRevenue'], 2) }} <span style="font-size: 16px; font-weight: 700;">ج.م</span>
                        </h2>
                    </div>
                    <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 22px;">
                        ⏳
                    </div>
                </div>
                <div style="margin-top: 14px; font-size: 12px; color: #FFEDD5; display: flex; align-items: center; gap: 6px;">
                    <span>⚠️ عدد {{ $report['unpaidCount'] }} جلسة غير محصلة</span>
                </div>
            </div>

            <!-- 3. Collection Rate & Total Volume -->
            <div style="background: #ffffff; border-radius: 18px; padding: 22px 24px; border: 1px solid #E2E8F0; box-shadow: 0 4px 16px rgba(0,0,0,0.04); display: flex; flex-direction: column; justify-content: space-between;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <span style="font-size: 13px; font-weight: 700; color: #64748B; display: block; margin-bottom: 4px;">نسبة التحصيل (Collection Rate)</span>
                        <h2 style="font-size: 28px; font-weight: 900; margin: 0; color: #1E293B;">
                            {{ $report['collectionRate'] }}%
                        </h2>
                    </div>
                    <div style="width: 44px; height: 44px; border-radius: 12px; background: #F1F5F9; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                        🎯
                    </div>
                </div>
                
                <!-- Progress Bar -->
                <div style="margin-top: 12px;">
                    <div style="width: 100%; height: 8px; background: #E2E8F0; border-radius: 9999px; overflow: hidden;">
                        <div style="width: {{ min(100, $report['collectionRate']) }}%; height: 100%; background: #10B981; border-radius: 9999px;"></div>
                    </div>
                    <span style="font-size: 11px; color: #64748B; margin-top: 4px; display: block;">
                        إجمالي القيمة الكلية: {{ number_format($report['totalExpectedRevenue'], 2) }} ج.م
                    </span>
                </div>
            </div>

            <!-- 4. Average Ticket & Sessions Count -->
            <div style="background: #ffffff; border-radius: 18px; padding: 22px 24px; border: 1px solid #E2E8F0; box-shadow: 0 4px 16px rgba(0,0,0,0.04); display: flex; flex-direction: column; justify-content: space-between;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <span style="font-size: 13px; font-weight: 700; color: #64748B; display: block; margin-bottom: 4px;">متوسط قيمة الجلسة</span>
                        <h2 style="font-size: 28px; font-weight: 900; margin: 0; color: #1E293B;">
                            {{ number_format($report['averageSessionPrice'], 2) }} <span style="font-size: 15px; font-weight: 700; color: #64748B;">ج.م</span>
                        </h2>
                    </div>
                    <div style="width: 44px; height: 44px; border-radius: 12px; background: #F1F5F9; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                        📈
                    </div>
                </div>
                <div style="margin-top: 14px; font-size: 12px; color: #475569;">
                    <span>إجمالي المواعيد المسجلة: <strong>{{ $report['totalAppointments'] }}</strong> حجز</span>
                </div>
            </div>

        </div>

        @if($report['totalAppointments'] > 0)
            <!-- Visual Analytics Row (Payment Methods & Plans Distribution) -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 16px;">
                
                <!-- Payment Methods Breakdown Card -->
                <div style="background: #ffffff; border-radius: 18px; padding: 22px 24px; border: 1px solid #E2E8F0; box-shadow: 0 4px 16px rgba(0,0,0,0.04);">
                    <h3 style="font-size: 16px; font-weight: 800; color: #1E293B; margin: 0 0 16px 0; display: flex; align-items: center; gap: 8px;">
                        <span>💳</span> توزيع الإيرادات حسب طريقة الدفع
                    </h3>

                    <div style="display: flex; flex-direction: column; gap: 14px;">
                        <!-- Cash -->
                        <div>
                            <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 700; margin-bottom: 4px;">
                                <span style="color: #1E293B;">💵 نقداً (Cash) <small style="color: #64748B;">({{ $report['paymentMethods']['cash']['count'] }} عملية)</small></span>
                                <span style="color: #0F766E;">{{ number_format($report['paymentMethods']['cash']['amount'], 2) }} ج.م ({{ $report['paymentMethods']['cash']['percentage'] }}%)</span>
                            </div>
                            <div style="width: 100%; height: 8px; background: #F1F5F9; border-radius: 9999px; overflow: hidden;">
                                <div style="width: {{ $report['paymentMethods']['cash']['percentage'] }}%; height: 100%; background: #0D9488; border-radius: 9999px;"></div>
                            </div>
                        </div>

                        <!-- Vodafone Cash -->
                        <div>
                            <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 700; margin-bottom: 4px;">
                                <span style="color: #1E293B;">📱 فودافون كاش <small style="color: #64748B;">({{ $report['paymentMethods']['vodafone']['count'] }} عملية)</small></span>
                                <span style="color: #E07A5F;">{{ number_format($report['paymentMethods']['vodafone']['amount'], 2) }} ج.م ({{ $report['paymentMethods']['vodafone']['percentage'] }}%)</span>
                            </div>
                            <div style="width: 100%; height: 8px; background: #F1F5F9; border-radius: 9999px; overflow: hidden;">
                                <div style="width: {{ $report['paymentMethods']['vodafone']['percentage'] }}%; height: 100%; background: #E07A5F; border-radius: 9999px;"></div>
                            </div>
                        </div>

                        <!-- Card -->
                        <div>
                            <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 700; margin-bottom: 4px;">
                                <span style="color: #1E293B;">💳 بطاقة بنكية / فيزا <small style="color: #64748B;">({{ $report['paymentMethods']['card']['count'] }} عملية)</small></span>
                                <span style="color: #2563EB;">{{ number_format($report['paymentMethods']['card']['amount'], 2) }} ج.م ({{ $report['paymentMethods']['card']['percentage'] }}%)</span>
                            </div>
                            <div style="width: 100%; height: 8px; background: #F1F5F9; border-radius: 9999px; overflow: hidden;">
                                <div style="width: {{ $report['paymentMethods']['card']['percentage'] }}%; height: 100%; background: #3B82F6; border-radius: 9999px;"></div>
                            </div>
                        </div>

                        @if($report['paymentMethods']['other']['amount'] > 0)
                            <!-- Other -->
                            <div>
                                <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 700; margin-bottom: 4px;">
                                    <span style="color: #1E293B;">🔘 غير محدد / أخرى <small style="color: #64748B;">({{ $report['paymentMethods']['other']['count'] }} عملية)</small></span>
                                    <span style="color: #64748B;">{{ number_format($report['paymentMethods']['other']['amount'], 2) }} ج.م ({{ $report['paymentMethods']['other']['percentage'] }}%)</span>
                                </div>
                                <div style="width: 100%; height: 8px; background: #F1F5F9; border-radius: 9999px; overflow: hidden;">
                                    <div style="width: {{ $report['paymentMethods']['other']['percentage'] }}%; height: 100%; background: #94A3B8; border-radius: 9999px;"></div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Revenue by Plans Breakdown Card -->
                <div style="background: #ffffff; border-radius: 18px; padding: 22px 24px; border: 1px solid #E2E8F0; box-shadow: 0 4px 16px rgba(0,0,0,0.04);">
                    <h3 style="font-size: 16px; font-weight: 800; color: #1E293B; margin: 0 0 16px 0; display: flex; align-items: center; gap: 8px;">
                        <span>🏷️</span> الإيرادات حسب خطة / نوع الجلسة
                    </h3>

                    @if(count($report['plansBreakdown']) > 0)
                        <div style="display: flex; flex-direction: column; gap: 14px;">
                            @foreach($report['plansBreakdown'] as $planItem)
                                <div>
                                    <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 700; margin-bottom: 4px;">
                                        <span style="color: #1E293B;">{{ $planItem['name'] }} <small style="color: #64748B;">({{ $planItem['count'] }} جلسة)</small></span>
                                        <span style="color: #2E6B65;">{{ number_format($planItem['amount'], 2) }} ج.م ({{ $planItem['percentage'] }}%)</span>
                                    </div>
                                    <div style="width: 100%; height: 8px; background: #F1F5F9; border-radius: 9999px; overflow: hidden;">
                                        <div style="width: {{ $planItem['percentage'] }}%; height: 100%; background: #2E6B65; border-radius: 9999px;"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div style="text-align: center; padding: 30px 20px; color: #94A3B8; font-size: 13px;">
                            لا توجد إيرادات مسجلة للخطط في الفترة المحددة
                        </div>
                    @endif
                </div>

            </div>

            <!-- Daily Revenue Trend Visual Chart -->
            @if(count($report['dailyTrend']) > 0)
                <div style="background: #ffffff; border-radius: 18px; padding: 22px 24px; border: 1px solid #E2E8F0; box-shadow: 0 4px 16px rgba(0,0,0,0.04);">
                    <h3 style="font-size: 16px; font-weight: 800; color: #1E293B; margin: 0 0 18px 0; display: flex; align-items: center; gap: 8px;">
                        <span>📈</span> توزيع الإيرادات اليومية في النطاق الزمني
                    </h3>

                    <div style="display: flex; align-items: flex-end; gap: 16px; height: 160px; padding-top: 20px; overflow-x: auto;">
                        @foreach($report['dailyTrend'] as $trendItem)
                            @php
                                $heightPercent = $report['maxDailyAmount'] > 0 ? max(12, ($trendItem['amount'] / $report['maxDailyAmount']) * 100) : 12;
                            @endphp
                            <div style="flex: 1; min-width: 60px; max-width: 90px; display: flex; flex-direction: column; align-items: center; gap: 6px; height: 100%; justify-content: flex-end;">
                                <span style="font-size: 11px; font-weight: 800; color: #0F766E;">
                                    {{ $trendItem['amount'] > 0 ? number_format($trendItem['amount']) . ' ج.م' : '—' }}
                                </span>
                                <div style="width: 100%; height: {{ $heightPercent }}%; background: {{ $trendItem['amount'] > 0 ? 'linear-gradient(180deg, #2E6B65 0%, #3B7A75 100%)' : '#E2E8F0' }}; border-radius: 8px 8px 0 0; transition: height 0.3s ease;" title="{{ $trendItem['label'] }}: {{ number_format($trendItem['amount'], 2) }} ج.م"></div>
                                <span style="font-size: 11px; color: #475569; white-space: nowrap; font-weight: 700;">{{ $trendItem['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endif

        <!-- Detailed Financial Transactions Table -->
        <div style="background: #ffffff; border-radius: 18px; border: 1px solid #E2E8F0; box-shadow: 0 4px 16px rgba(0,0,0,0.04); overflow: hidden;">
            
            <div style="padding: 20px 24px; border-bottom: 1px solid #F1F5F9; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 style="font-size: 16px; font-weight: 800; color: #1E293B; margin: 0;">كشف تفاصيل الجلسات والتحصيلات</h3>
                    <p style="font-size: 13px; color: #64748B; margin: 2px 0 0 0;">إجمالي <strong>{{ $report['totalAppointments'] }}</strong> موعد مسجل في هذا النطاق</p>
                </div>
            </div>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: right; font-size: 13px;">
                    <thead>
                        <tr style="background: #F8FAFC; color: #475569; font-weight: 800; border-bottom: 1px solid #E2E8F0;">
                            <th style="padding: 12px 18px;">المريض</th>
                            <th style="padding: 12px 18px;">نوع الجلسة / الخطة</th>
                            <th style="padding: 12px 18px;">التاريخ والموعد</th>
                            <th style="padding: 12px 18px;">المبلغ</th>
                            <th style="padding: 12px 18px;">حالة الدفع</th>
                            <th style="padding: 12px 18px;">طريقة التحصيل</th>
                            <th style="padding: 12px 18px; text-align: center;">الإجراء السريع</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($report['appointments'] as $appt)
                            <tr style="border-bottom: 1px solid #F1F5F9; transition: background 0.15s ease;">
                                <td style="padding: 14px 18px;">
                                    <strong style="color: #1E293B; display: block;">{{ $appt->patient?->name ?? 'مريض غير مسجل' }}</strong>
                                    <span style="font-size: 11px; color: #64748B;">{{ $appt->patient?->phone }}</span>
                                </td>
                                <td style="padding: 14px 18px;">
                                    @if($appt->sessionPlan)
                                        <span style="display: inline-block; padding: 3px 10px; border-radius: 8px; background: #E0F2FE; color: #0369A1; font-size: 11px; font-weight: 700;">
                                            {{ $appt->sessionPlan->name }}
                                        </span>
                                    @else
                                        <span style="color: #64748B;">جلسة عامة</span>
                                    @endif
                                </td>
                                <td style="padding: 14px 18px;">
                                    <div style="font-weight: 600; color: #334155;">{{ \Carbon\Carbon::parse($appt->date)->locale('ar')->translatedFormat('l، d/m/Y') }}</div>
                                    <div style="font-size: 11px; color: #64748B;">{{ \Carbon\Carbon::parse($appt->start_time)->format('h:i A') }}</div>
                                </td>
                                <td style="padding: 14px 18px;">
                                    <span style="font-size: 14px; font-weight: 900; color: {{ $appt->payment_status === 'paid' ? '#0F766E' : '#DC2626' }};">
                                        {{ number_format($appt->amount ?? 0, 2) }} ج.م
                                    </span>
                                </td>
                                <td style="padding: 14px 18px;">
                                    @if($appt->payment_status === 'paid')
                                        <span style="background: #DCFCE7; color: #15803D; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 800; display: inline-flex; align-items: center; gap: 4px;">
                                            <span>✓</span> مدفوع
                                        </span>
                                    @else
                                        <span style="background: #FEE2E2; color: #B91C1C; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 800; display: inline-flex; align-items: center; gap: 4px;">
                                            <span>⏳</span> غير مدفوع
                                        </span>
                                    @endif
                                </td>
                                <td style="padding: 14px 18px;">
                                    @if($appt->payment_method === 'cash')
                                        <span style="color: #0F766E; font-weight: 700;">💵 نقداً</span>
                                    @elseif($appt->payment_method === 'vodafone_cash')
                                        <span style="color: #E07A5F; font-weight: 700;">📱 فودافون كاش</span>
                                    @elseif($appt->payment_method === 'card')
                                        <span style="color: #2563EB; font-weight: 700;">💳 بطاقة بنكية</span>
                                    @else
                                        <span style="color: #94A3B8;">—</span>
                                    @endif
                                </td>
                                <td style="padding: 14px 18px; text-align: center;">
                                    @if($appt->payment_status !== 'paid')
                                        <div style="display: inline-flex; gap: 4px;">
                                            <button type="button" 
                                                    wire:click="markAsPaid({{ $appt->id }}, 'cash')"
                                                    title="تسجيل سداد كاش"
                                                    style="padding: 5px 10px; border-radius: 8px; background: #F0FDF4; border: 1px solid #86EFAC; color: #166534; font-size: 11px; font-weight: 700; cursor: pointer;">
                                                كاش 💵
                                            </button>
                                            <button type="button" 
                                                    wire:click="markAsPaid({{ $appt->id }}, 'vodafone_cash')"
                                                    title="تسجيل سداد فودافون كاش"
                                                    style="padding: 5px 10px; border-radius: 8px; background: #FFF7ED; border: 1px solid #FDBA74; color: #9A3412; font-size: 11px; font-weight: 700; cursor: pointer;">
                                                فودافون 📱
                                            </button>
                                        </div>
                                    @else
                                        <span style="color: #10B981; font-weight: 700; font-size: 12px;">مكتمل ✓</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 48px 20px; color: #64748B; font-size: 14px;">
                                    <div style="font-size: 32px; margin-bottom: 8px;">📋</div>
                                    <strong>لا توجد أي حجوزات أو تحصيلات مسجلة بعد في قاعدة البيانات</strong>
                                    <p style="font-size: 12px; color: #94A3B8; margin: 6px 0 0 0;">يمكنك البدء بإضافة مواعيد وحجوزات جديدة من قسم "جدول الحجوزات" وستظهر جميع العمليات والإحصائيات الحقيقية هنا فورياً.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Table Footer Totals -->
            <div style="background: #F8FAFC; padding: 16px 24px; border-top: 1px solid #E2E8F0; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px; font-size: 13px;">
                <div>
                    <span>إجمالي المبالغ المسجلة:</span>
                </div>
                <div style="display: flex; gap: 20px; font-weight: 800;">
                    <span style="color: #0F766E;">المحصل: {{ number_format($report['totalRevenue'], 2) }} ج.م</span>
                    <span style="color: #DC2626;">المعلق: {{ number_format($report['unpaidRevenue'], 2) }} ج.م</span>
                    <span style="color: #1E293B;">الإجمالي الكلي: {{ number_format($report['totalExpectedRevenue'], 2) }} ج.م</span>
                </div>
            </div>

        </div>

    </div>
</x-filament-panels::page>
