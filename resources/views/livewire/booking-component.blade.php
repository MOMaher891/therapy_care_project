<div class="relative min-h-screen font-sans bg-sand text-slate-deep selection:bg-coral-light selection:text-coral-primary" dir="rtl">

    <!-- Subtle Coastal Starfish Watermark in Background -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden opacity-25 z-0">
        <svg class="absolute -top-12 -right-12 w-96 h-96 text-teal-soft" viewBox="0 0 100 100" fill="currentColor">
            <path d="M50 0 C53 30 70 47 100 50 C70 53 53 70 50 100 C47 70 30 53 0 50 C30 47 47 30 50 0 Z" />
        </svg>
        <svg class="absolute bottom-10 -left-16 w-80 h-80 text-coral-light" viewBox="0 0 100 100" fill="currentColor">
            <path d="M50 5 L58 35 L88 38 L65 57 L72 88 L48 70 L25 88 L32 57 L10 38 L39 35 Z" />
        </svg>
    </div>

    <!-- Header / Navbar -->
    <header class="relative z-10 border-b border-sand-200 bg-sand/90 backdrop-blur-md sticky top-0">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between">
            
            <!-- Brand & Starfish Logo -->
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-coral-light text-coral-primary flex items-center justify-center shadow-sm border border-coral-soft">
                    <!-- Elegant Starfish SVG -->
                    <svg class="w-6 h-6 animate-pulse" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2l2.6 6.3 6.8.5-5.2 4.4 1.6 6.7-5.8-3.6-5.8 3.6 1.6-6.7-5.2-4.4 6.8-.5L12 2z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-teal-primary tracking-tight flex items-center gap-1.5">
                        عيادة ثيرابي كير
                        <span class="text-xs px-2 py-0.5 rounded-full bg-teal-soft text-teal-dark font-medium">للصحة النفسية</span>
                    </h1>
                    <p class="text-xs text-slate-muted">واحتك الهادئة للسكينة والتعافي النفسي</p>
                </div>
            </div>

            <!-- Header Actions -->
            <div class="flex items-center gap-3">
                <button 
                    wire:click="openMyAppointments"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs sm:text-sm font-medium rounded-xl text-teal-dark bg-teal-soft hover:bg-teal-primary hover:text-white transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm0 5.25h.007v.008H3.75V12zm0 5.25h.007v.008H3.75v-.008z" />
                    </svg>
                    <span>مواعيدي السابقة</span>
                </button>

                <a 
                    href="{{ url('/admin') }}" 
                    class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium text-slate-muted hover:text-teal-primary transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                    <span>دخول الطبيب</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <main class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

        @if(!$isSuccess)
            <!-- Wizard Step Indicator -->
            <div class="mb-8">
                <div class="flex items-center justify-center max-w-md mx-auto">
                    
                    <!-- Step 1 Indicator -->
                    <div class="flex items-center gap-2">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-300 {{ $step >= 1 ? 'bg-teal-primary text-white shadow-sm ring-4 ring-teal-soft' : 'bg-sand-200 text-slate-muted' }}">
                            @if($step > 1)
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            @else
                                1
                            @endif
                        </div>
                        <span class="text-xs sm:text-sm font-semibold {{ $step >= 1 ? 'text-teal-primary' : 'text-slate-muted' }}">اليوم والموعد</span>
                    </div>

                    <!-- Divider -->
                    <div class="flex-1 h-0.5 mx-3 {{ $step >= 2 ? 'bg-teal-primary' : 'bg-sand-300' }} transition-colors"></div>

                    <!-- Step 2 Indicator -->
                    <div class="flex items-center gap-2">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-300 {{ $step >= 2 ? 'bg-coral-primary text-white shadow-sm ring-4 ring-coral-light' : 'bg-sand-200 text-slate-muted' }}">
                            2
                        </div>
                        <span class="text-xs sm:text-sm font-semibold {{ $step >= 2 ? 'text-coral-primary' : 'text-slate-muted' }}">بيانات الجلسة</span>
                    </div>
                </div>
            </div>
        @endif

        <!-- Global Error Notice for Slot Selection -->
        @error('slot_selection')
            <div class="mb-6 p-4 rounded-2xl bg-coral-light border border-coral-soft text-coral-dark text-sm flex items-center gap-3">
                <svg class="w-5 h-5 flex-shrink-0 text-coral-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>{{ $message }}</span>
            </div>
        @enderror

        <!-- ================================================================= -->
        <!-- STEP 1: Interactive Date Picker & Time Slots Selection -->
        <!-- ================================================================= -->
        @if($step === 1)
            <div class="bg-white/90 backdrop-blur-md rounded-3xl border border-sand-200 shadow-soft p-6 sm:p-8">
                
                <div class="mb-6 text-center sm:text-right">
                    <h2 class="text-2xl font-bold text-teal-dark">اختر اليوم والموعد المناسب لجلستك</h2>
                    <p class="text-sm text-slate-muted mt-1">المواعيد المعروضة محدثة فورياً وفق جدول العيادة واستراحات التعقيم</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                    
                    <!-- Left / Main Column: Calendar (7 cols) -->
                    <div class="lg:col-span-7 bg-sand-50 rounded-2xl p-5 border border-sand-200">
                        
                        <!-- Month Header & Controls -->
                        <div class="flex items-center justify-between mb-5">
                            <h3 class="text-base font-bold text-teal-dark flex items-center gap-2">
                                <svg class="w-5 h-5 text-teal-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.253M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                </svg>
                                <span>{{ $currentMonthLabel }}</span>
                            </h3>

                            <div class="flex items-center gap-1.5">
                                <button 
                                    wire:click="previousMonth" 
                                    type="button" 
                                    class="p-2 rounded-xl text-slate-deep hover:bg-sand-200 transition"
                                    title="الشهر السابق">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </button>
                                <button 
                                    wire:click="nextMonth" 
                                    type="button" 
                                    class="p-2 rounded-xl text-slate-deep hover:bg-sand-200 transition"
                                    title="الشهر التالي">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                </button>
                            </div>
                        </div>

                        <!-- Days of Week Header -->
                        <div class="grid grid-cols-7 gap-1.5 text-center text-xs font-semibold text-slate-muted mb-2">
                            <div>أحد</div>
                            <div>إثنين</div>
                            <div>ثلاثاء</div>
                            <div>أربعاء</div>
                            <div>خميس</div>
                            <div>جمعة</div>
                            <div>سبت</div>
                        </div>

                        <!-- Calendar Days Grid -->
                        <div class="grid grid-cols-7 gap-1.5">
                            @foreach($calendarDays as $day)
                                @if(is_null($day))
                                    <div class="h-11 sm:h-12"></div>
                                @else
                                    <button
                                        type="button"
                                        @if($day['is_available'])
                                            wire:click="selectDate('{{ $day['date'] }}')"
                                        @endif
                                        @disabled(!$day['is_available'])
                                        class="h-11 sm:h-12 rounded-xl flex flex-col items-center justify-center relative transition-all duration-200
                                            @if($day['is_selected'])
                                                bg-teal-primary text-white font-bold shadow-md ring-2 ring-teal-primary ring-offset-2
                                            @elseif($day['is_available'])
                                                bg-white hover:bg-teal-soft text-slate-deep font-medium border border-sand-200 hover:border-teal-primary
                                            @else
                                                bg-sand-100/50 text-slate-muted/30 cursor-not-allowed
                                            @endif
                                        ">
                                        <span class="text-sm leading-none">{{ $day['day'] }}</span>
                                        @if($day['is_today'] && !$day['is_selected'])
                                            <span class="w-1.5 h-1.5 bg-coral-primary rounded-full mt-1"></span>
                                        @endif
                                    </button>
                                @endif
                            @endforeach
                        </div>

                        <!-- Calendar Legend -->
                        <div class="mt-4 pt-3 border-t border-sand-200 flex items-center justify-between text-xs text-slate-muted">
                            <div class="flex items-center gap-1.5">
                                <span class="w-3 h-3 rounded-md bg-teal-primary inline-block"></span>
                                <span>اليوم المختار</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="w-3 h-3 rounded-md bg-white border border-sand-300 inline-block"></span>
                                <span>متاح للحجز</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="w-3 h-3 rounded-md bg-sand-200 inline-block opacity-40"></span>
                                <span>غير متاح / إجازة</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Slots & Summary (5 cols) -->
                    <div class="lg:col-span-5 flex flex-col justify-between">
                        
                        <div>
                            <!-- Selected Date Header -->
                            <div class="flex items-center justify-between mb-4 pb-2 border-b border-sand-200">
                                <div>
                                    <span class="text-xs text-slate-muted block">التاريخ المختار</span>
                                    <span class="text-base font-bold text-teal-dark">
                                        {{ \Carbon\Carbon::parse($selectedDate)->locale('ar')->translatedFormat('l، d F Y') }}
                                    </span>
                                </div>
                                <span class="px-2.5 py-1 rounded-full bg-sand-200 text-xs text-slate-deep font-semibold">
                                    {{ count($availableSlots) }} مواعيد متوفرة
                                </span>
                            </div>

                            <!-- Slots Container with Loading Overlay -->
                            <div class="relative min-h-[220px]">
                                <!-- Wire Loading Indicator -->
                                <div wire:loading.delay.flex wire:target="selectDate, previousMonth, nextMonth" 
                                    class="absolute inset-0 bg-white/80 backdrop-blur-xs rounded-2xl flex flex-col items-center justify-center z-20">
                                    <svg class="animate-spin h-7 w-7 text-teal-primary" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span class="text-xs text-slate-muted mt-2 font-medium">جاري فحص المواعيد المتاحة...</span>
                                </div>

                                @if(empty($availableSlots))
                                    <div class="p-8 text-center bg-sand-50 rounded-2xl border border-dashed border-sand-300">
                                        <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-coral-light text-coral-primary flex items-center justify-center">
                                            <!-- Starfish Icon -->
                                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M12 2l2.6 6.3 6.8.5-5.2 4.4 1.6 6.7-5.8-3.6-5.8 3.6 1.6-6.7-5.2-4.4 6.8-.5L12 2z"/>
                                            </svg>
                                        </div>
                                        <h4 class="text-sm font-bold text-slate-deep">لا توجد مواعيد متاحة في هذا اليوم</h4>
                                        <p class="text-xs text-slate-muted mt-1">يرجى اختيار يوم آخر من التقويم لتصفح المواعيد الشاغرة.</p>
                                    </div>
                                @else
                                    <div class="grid grid-cols-2 gap-2.5 max-h-72 overflow-y-auto pr-1">
                                        @foreach($availableSlots as $slot)
                                            @php
                                                $isSelected = $selectedSlot && $selectedSlot['start_time'] === $slot['start_time'];
                                            @endphp
                                            <button
                                                type="button"
                                                wire:click="selectSlot('{{ $slot['start_time'] }}', '{{ $slot['end_time'] }}')"
                                                class="py-3 px-3 rounded-2xl text-center transition-all duration-200 flex flex-col items-center justify-center
                                                    @if($isSelected)
                                                        bg-coral-primary text-white font-bold shadow-sm ring-2 ring-coral-primary ring-offset-2 scale-[1.02]
                                                    @else
                                                        bg-sand-50 hover:bg-coral-light hover:text-coral-dark text-slate-deep border border-sand-200
                                                    @endif
                                                ">
                                                <span class="text-sm font-semibold tracking-wide">
                                                    {{ \Carbon\Carbon::parse($slot['start_time'])->format('h:i A') }}
                                                </span>
                                                <span class="text-[11px] opacity-75 mt-0.5">
                                                    إلى {{ \Carbon\Carbon::parse($slot['end_time'])->format('h:i A') }}
                                                </span>
                                            </button>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Action Next Button -->
                        <div class="mt-6 pt-4 border-t border-sand-200">
                            <button
                                type="button"
                                wire:click="proceedToDetails"
                                @disabled(!$selectedSlot)
                                class="w-full py-3.5 px-6 rounded-2xl font-bold text-white transition-all duration-200 flex items-center justify-center gap-2
                                    @if($selectedSlot)
                                        bg-teal-primary hover:bg-teal-dark shadow-soft hover:shadow-hover cursor-pointer
                                    @else
                                        bg-sand-300 text-slate-muted cursor-not-allowed opacity-60
                                    @endif
                                ">
                                <span>المتابعة لتسجيل البيانات</span>
                                <svg class="w-4 h-4 rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                        </div>

                    </div>
                </div>

            </div>
        @endif

        <!-- ================================================================= -->
        <!-- STEP 2: Session Type & Patient Information Form -->
        <!-- ================================================================= -->
        @if($step === 2)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                <!-- Main Form (8 cols) -->
                <div class="lg:col-span-8 bg-white/90 backdrop-blur-md rounded-3xl border border-sand-200 shadow-soft p-6 sm:p-8">
                    
                    <div class="mb-6">
                        <button 
                            type="button" 
                            wire:click="backToDateTime" 
                            class="inline-flex items-center gap-1 text-xs font-semibold text-teal-primary hover:text-teal-dark mb-2 transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            <span>تغيير الموعد أو اليوم</span>
                        </button>
                        <h2 class="text-2xl font-bold text-teal-dark">بيانات المريض ونوع الاستشارة</h2>
                        <p class="text-sm text-slate-muted mt-1">يرجى ملء البيانات التالية بدقة لتجهيز ملف الجلسة</p>
                    </div>

                    <form wire:submit="submitBooking" class="space-y-6">
                        
                        <!-- 1. Session Type Selection Cards -->
                        <div>
                            <label class="block text-sm font-bold text-slate-deep mb-2.5">اختر نوع الجلسة المطلوبة:</label>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                @foreach($sessionTypes as $key => $type)
                                    <div 
                                        wire:click="selectSessionType('{{ $key }}')"
                                        class="cursor-pointer rounded-2xl p-4 border transition-all duration-200 relative flex flex-col justify-between
                                            @if($sessionType === $key)
                                                border-coral-primary bg-coral-light/50 ring-2 ring-coral-primary shadow-sm
                                            @else
                                                border-sand-200 bg-sand-50 hover:bg-sand-100 hover:border-sand-300
                                            @endif
                                        ">
                                        @if(isset($type['badge']))
                                            <span class="absolute top-3 left-3 text-[10px] font-bold px-2 py-0.5 rounded-full {{ $sessionType === $key ? 'bg-coral-primary text-white' : 'bg-sand-200 text-slate-muted' }}">
                                                {{ $type['badge'] }}
                                            </span>
                                        @endif
                                        
                                        <div>
                                            <h4 class="font-bold text-sm text-slate-deep pr-1">{{ $type['title'] }}</h4>
                                            <p class="text-xs text-slate-muted mt-1 leading-relaxed">{{ $type['description'] }}</p>
                                        </div>

                                        <div class="mt-4 pt-3 border-t border-sand-200 flex items-center justify-between text-xs">
                                            <span class="text-slate-muted">{{ $type['duration'] }}</span>
                                            <span class="font-bold text-teal-primary text-sm">{{ $type['price'] }} {{ $type['currency'] }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- 2. Patient Personal Info Inputs -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            
                            <!-- Full Name -->
                            <div>
                                <label for="name" class="block text-xs font-bold text-slate-deep mb-1.5">الاسم ثلاثي <span class="text-coral-primary">*</span></label>
                                <input 
                                    wire:model="name" 
                                    type="text" 
                                    id="name" 
                                    placeholder="مثال: أحمد محمد علي" 
                                    class="w-full px-4 py-3 rounded-xl border border-sand-300 bg-white text-slate-deep text-sm focus:outline-none focus:ring-2 focus:ring-teal-primary focus:border-transparent transition">
                                @error('name') <span class="text-xs text-coral-primary mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Phone Number -->
                            <div>
                                <label for="phone" class="block text-xs font-bold text-slate-deep mb-1.5">رقم الهاتف (للتواصل وتأكيد الحجز) <span class="text-coral-primary">*</span></label>
                                <input 
                                    wire:model="phone" 
                                    type="tel" 
                                    id="phone" 
                                    placeholder="010XXXXXXXX" 
                                    dir="ltr"
                                    class="w-full px-4 py-3 rounded-xl border border-sand-300 bg-white text-slate-deep text-sm focus:outline-none focus:ring-2 focus:ring-teal-primary focus:border-transparent transition text-right">
                                @error('phone') <span class="text-xs text-coral-primary mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Email (Optional) -->
                            <div class="sm:col-span-2">
                                <label for="email" class="block text-xs font-bold text-slate-deep mb-1.5">البريد الإلكتروني <span class="text-slate-muted font-normal">(اختياري لتلقي تذكير الموعد)</span></label>
                                <input 
                                    wire:model="email" 
                                    type="email" 
                                    id="email" 
                                    placeholder="name@example.com" 
                                    dir="ltr"
                                    class="w-full px-4 py-3 rounded-xl border border-sand-300 bg-white text-slate-deep text-sm focus:outline-none focus:ring-2 focus:ring-teal-primary focus:border-transparent transition text-right">
                                @error('email') <span class="text-xs text-coral-primary mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Notes / Concerns -->
                            <div class="sm:col-span-2">
                                <label for="notes" class="block text-xs font-bold text-slate-deep mb-1.5">ملاحظات أو سبب الاستشارة <span class="text-slate-muted font-normal">(اختياري)</span></label>
                                <textarea 
                                    wire:model="notes" 
                                    id="notes" 
                                    rows="3" 
                                    placeholder="اكتب بإيجاز ما تود مشاركته مع الطبيبة قبل الجلسة..." 
                                    class="w-full px-4 py-3 rounded-xl border border-sand-300 bg-white text-slate-deep text-sm focus:outline-none focus:ring-2 focus:ring-teal-primary focus:border-transparent transition"></textarea>
                                @error('notes') <span class="text-xs text-coral-primary mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Confidentiality & Privacy Badge -->
                        <div class="p-3.5 rounded-2xl bg-teal-soft/60 border border-teal-soft flex items-start gap-3">
                            <div class="p-1 rounded-lg bg-teal-primary text-white mt-0.5">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </div>
                            <div class="text-xs text-teal-dark leading-relaxed">
                                <span class="font-bold">خصوصية تامة وسرية طبية مطلقة:</span>
                                جميع بياناتك وملاحظاتك تخضع لأعلى معايير التشفير والسرية المهنية المنصوص عليها في ميثاق الطب النفسي.
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="pt-2 flex items-center justify-between gap-4">
                            <button 
                                type="button" 
                                wire:click="backToDateTime"
                                class="px-5 py-3 rounded-xl border border-sand-300 text-slate-deep hover:bg-sand-100 text-sm font-semibold transition">
                                رجوع
                            </button>

                            <button 
                                type="submit" 
                                wire:loading.attr="disabled"
                                class="flex-1 py-3.5 px-6 rounded-xl bg-coral-primary hover:bg-coral-dark text-white font-bold text-sm shadow-soft hover:shadow-hover transition flex items-center justify-center gap-2 cursor-pointer">
                                
                                <span wire:loading.remove wire:target="submitBooking">تأكيد طلب الحجز</span>
                                <span wire:loading wire:target="submitBooking" class="flex items-center gap-2">
                                    <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                    جاري تسجيل الحجز...
                                </span>
                            </button>
                        </div>

                    </form>

                </div>

                <!-- Sidebar Summary (4 cols) -->
                <div class="lg:col-span-4">
                    <div class="bg-sand-50 rounded-3xl border border-sand-200 p-6 sticky top-24">
                        <div class="flex items-center gap-2 mb-4 pb-3 border-b border-sand-200">
                            <!-- Starfish Mini Badge -->
                            <div class="w-7 h-7 rounded-lg bg-coral-light text-coral-primary flex items-center justify-center">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.6 6.3 6.8.5-5.2 4.4 1.6 6.7-5.8-3.6-5.8 3.6 1.6-6.7-5.2-4.4 6.8-.5L12 2z"/></svg>
                            </div>
                            <h3 class="font-bold text-teal-dark text-base">ملخص الحجز</h3>
                        </div>

                        <div class="space-y-3.5 text-xs text-slate-deep">
                            <div>
                                <span class="text-slate-muted block">تاريخ الموعد</span>
                                <span class="font-bold text-sm text-teal-primary">{{ \Carbon\Carbon::parse($selectedDate)->locale('ar')->translatedFormat('l، d F Y') }}</span>
                            </div>

                            <div>
                                <span class="text-slate-muted block">وقت الجلسة</span>
                                <span class="font-bold text-sm text-coral-primary">
                                    {{ \Carbon\Carbon::parse($selectedSlot['start_time'])->format('h:i A') }} - {{ \Carbon\Carbon::parse($selectedSlot['end_time'])->format('h:i A') }}
                                </span>
                            </div>

                            <div>
                                <span class="text-slate-muted block">نوع الجلسة</span>
                                <span class="font-bold text-slate-deep">{{ $selectedSession['title'] }}</span>
                            </div>

                            <div>
                                <span class="text-slate-muted block">المدة المقدرة</span>
                                <span class="font-medium text-slate-deep">{{ $selectedSession['duration'] }}</span>
                            </div>

                            <div class="pt-3 border-t border-sand-200 flex items-center justify-between">
                                <span class="text-slate-muted text-sm font-bold">قيمة الجلسة التقديرية</span>
                                <span class="text-lg font-bold text-teal-primary">{{ $selectedSession['price'] }} {{ $selectedSession['currency'] }}</span>
                            </div>

                            <div class="mt-4 p-3 rounded-xl bg-white border border-sand-200 text-[11px] text-slate-muted leading-relaxed">
                                💡 الدفع يتم في العيادة نقداً أو عبر فودافون كاش / إنستاباي بعد إتمام الجلسة.
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        @endif

        <!-- ================================================================= -->
        <!-- STEP 3: Success Screen with Peaceful Starfish Theme -->
        <!-- ================================================================= -->
        @if($step === 3 && $isSuccess)
            <div class="max-w-2xl mx-auto bg-white/95 backdrop-blur-md rounded-3xl border border-sand-200 shadow-soft p-8 text-center relative overflow-hidden">
                
                <!-- Watermark Starfish in card -->
                <svg class="absolute -bottom-10 -right-10 w-48 h-48 text-coral-light/60 pointer-events-none" viewBox="0 0 100 100" fill="currentColor">
                    <path d="M50 5 L58 35 L88 38 L65 57 L72 88 L48 70 L25 88 L32 57 L10 38 L39 35 Z" />
                </svg>

                <!-- Top Animated Starfish Graphic -->
                <div class="relative w-20 h-20 mx-auto mb-4 rounded-3xl bg-coral-light text-coral-primary flex items-center justify-center shadow-inner border border-coral-soft">
                    <svg class="w-12 h-12 animate-bounce" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2l2.6 6.3 6.8.5-5.2 4.4 1.6 6.7-5.8-3.6-5.8 3.6 1.6-6.7-5.2-4.4 6.8-.5L12 2z"/>
                    </svg>
                </div>

                <span class="inline-block px-3 py-1 rounded-full bg-teal-soft text-teal-dark font-semibold text-xs mb-2">
                    طلب الحجز قيد المراجعة والتأكيد
                </span>

                <h2 class="text-2xl sm:text-3xl font-bold text-teal-dark mb-2">تم استلام طلبك بنجاح.. أهلاً بك في مساحتك الآمنة 🌊</h2>
                <p class="text-sm text-slate-muted max-w-md mx-auto leading-relaxed">
                    شكراً لثقتك بنا. سيقوم فريق الاستقبال بالتواصل معك هاتفياً أو عبر واتساب على الرقم (<span dir="ltr" class="font-bold text-slate-deep">{{ $phone }}</span>) لتأكيد الموعد النهائي وتزويدك بموقع العيادة.
                </p>

                <!-- Booking Confirmation Card -->
                <div class="my-6 p-5 rounded-2xl bg-sand-50 border border-sand-200 text-right max-w-md mx-auto text-xs space-y-2.5">
                    <div class="flex items-center justify-between pb-2 border-b border-sand-200">
                        <span class="text-slate-muted">رقم الحجز:</span>
                        <span class="font-bold text-teal-primary text-sm">#{{ $createdAppointment?->id ?? 'TC-' . rand(100, 999) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-muted">اسم المريض:</span>
                        <span class="font-bold text-slate-deep">{{ $name }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-muted">تاريخ الموعد:</span>
                        <span class="font-bold text-slate-deep">{{ \Carbon\Carbon::parse($selectedDate)->locale('ar')->translatedFormat('l، d F Y') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-muted">وقت الجلسة:</span>
                        <span class="font-bold text-coral-primary">{{ \Carbon\Carbon::parse($selectedSlot['start_time'])->format('h:i A') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-muted">نوع الجلسة:</span>
                        <span class="font-bold text-slate-deep">{{ $selectedSession['title'] }}</span>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                    <button 
                        wire:click="resetBooking" 
                        class="w-full sm:w-auto px-6 py-3 rounded-xl bg-teal-primary hover:bg-teal-dark text-white font-bold text-sm shadow-soft transition">
                        حجز موعد جديد
                    </button>

                    <button 
                        wire:click="openMyAppointments" 
                        class="w-full sm:w-auto px-6 py-3 rounded-xl bg-sand-200 hover:bg-sand-300 text-slate-deep font-semibold text-sm transition">
                        استعراض مواعيدي
                    </button>
                </div>

            </div>
        @endif

    </main>

    <!-- ================================================================= -->
    <!-- "My Appointments" Modal Drawer (مواعيدي) -->
    <!-- ================================================================= -->
    @if($showMyAppointments)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-slate-deep/50 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-sand-200 relative animate-in fade-in zoom-in-95 duration-200">
                
                <!-- Modal Header -->
                <div class="flex items-center justify-between mb-5 pb-3 border-b border-sand-200">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-xl bg-teal-soft text-teal-dark flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-teal-dark">استعراض مواعيدي في العيادة</h3>
                    </div>
                    
                    <button 
                        wire:click="closeMyAppointments" 
                        class="p-2 rounded-xl text-slate-muted hover:bg-sand-200 transition">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Phone Search Form -->
                <form wire:submit="searchAppointments" class="mb-5">
                    <label for="lookupPhone" class="block text-xs font-bold text-slate-deep mb-1.5">أدخل رقم هاتفك المسجل به الحجز:</label>
                    <div class="flex gap-2">
                        <input 
                            wire:model="lookupPhone" 
                            type="tel" 
                            id="lookupPhone" 
                            placeholder="010XXXXXXXX" 
                            dir="ltr"
                            class="flex-1 px-4 py-2.5 rounded-xl border border-sand-300 bg-sand-50 text-slate-deep text-sm focus:outline-none focus:ring-2 focus:ring-teal-primary text-right">
                        <button 
                            type="submit" 
                            class="px-5 py-2.5 rounded-xl bg-teal-primary hover:bg-teal-dark text-white font-bold text-sm transition">
                            بحث
                        </button>
                    </div>
                    @error('lookupPhone') <span class="text-xs text-coral-primary mt-1 block">{{ $message }}</span> @enderror
                </form>

                <!-- Search Results -->
                <div class="max-h-72 overflow-y-auto space-y-3">
                    @if($searchedAppointments)
                        @if(empty($patientAppointments))
                            <div class="p-6 text-center bg-sand-50 rounded-2xl border border-dashed border-sand-300">
                                <p class="text-xs text-slate-muted">لم يتم العثور على أي حجوزات مسجلة بهذا الرقم.</p>
                            </div>
                        @else
                            @foreach($patientAppointments as $app)
                                <div class="p-4 rounded-2xl bg-sand-50 border border-sand-200 text-xs space-y-1.5">
                                    <div class="flex items-center justify-between">
                                        <span class="font-bold text-teal-dark text-sm">
                                            {{ \Carbon\Carbon::parse($app['date'])->locale('ar')->translatedFormat('l، d/m/Y') }}
                                        </span>
                                        
                                        <!-- Status Badge -->
                                        @php
                                            $status = $app['status'];
                                        @endphp
                                        <span class="px-2.5 py-0.5 rounded-full font-bold text-[11px]
                                            @if($status === 'confirmed') bg-teal-soft text-teal-dark
                                            @elseif($status === 'completed') bg-emerald-100 text-emerald-800
                                            @elseif($status === 'rejected') bg-red-100 text-red-800
                                            @else bg-amber-100 text-amber-800 @endif
                                        ">
                                            @if($status === 'confirmed') مؤكد
                                            @elseif($status === 'completed') مكتمل
                                            @elseif($status === 'rejected') مرفوض
                                            @else قيد الانتظار @endif
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between text-slate-muted">
                                        <span>الوقت: {{ \Carbon\Carbon::parse($app['start_time'])->format('h:i A') }} - {{ \Carbon\Carbon::parse($app['end_time'])->format('h:i A') }}</span>
                                        <span>حالة الدفع: {{ $app['payment_status'] === 'paid' ? 'مدفوع' : 'غير مدفوع' }}</span>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    @endif
                </div>

                <!-- Modal Footer -->
                <div class="mt-5 pt-3 border-t border-sand-200 text-center">
                    <button 
                        wire:click="closeMyAppointments" 
                        class="px-5 py-2 rounded-xl bg-sand-200 hover:bg-sand-300 text-slate-deep text-xs font-semibold transition">
                        إغلاق
                    </button>
                </div>

            </div>
        </div>
    @endif

    <!-- Footer -->
    <footer class="relative z-10 border-t border-sand-200 bg-sand/80 py-6 mt-12 text-center text-xs text-slate-muted">
        <div class="max-w-6xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <!-- Starfish footer icon -->
                <svg class="w-4 h-4 text-coral-primary" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.6 6.3 6.8.5-5.2 4.4 1.6 6.7-5.8-3.6-5.8 3.6 1.6-6.7-5.2-4.4 6.8-.5L12 2z"/></svg>
                <span>جميع الحقوق محفوظة &copy; {{ date('Y') }} عيادة ثيرابي كير للصحة النفسية</span>
            </div>
            <span>تصميم مستوحى من هدوء الشاطئ والسكينة النفسية 🌊⭐</span>
        </div>
    </footer>

</div>
