<x-filament-widgets::widget>
    <div style="background: linear-gradient(135deg, #1F4E4A 0%, #2A6560 50%, #3B7A75 100%); color: #ffffff; padding: 24px 28px; border-radius: 20px; box-shadow: 0 10px 25px -5px rgba(31, 78, 74, 0.25); position: relative; overflow: hidden; border: 1px solid rgba(255, 255, 255, 0.12);">
        
        <!-- Ambient Background Highlights -->
        <div style="position: absolute; left: -40px; bottom: -40px; width: 180px; height: 180px; background: rgba(52, 211, 153, 0.15); border-radius: 9999px; filter: blur(30px); pointer-events: none;"></div>
        <div style="position: absolute; right: -40px; top: -40px; width: 180px; height: 180px; background: rgba(224, 122, 95, 0.2); border-radius: 9999px; filter: blur(30px); pointer-events: none;"></div>

        <div style="position: relative; z-index: 10; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 20px;">
            
            <!-- Doctor Details & Welcome Message -->
            <div style="display: flex; align-items: center; gap: 16px; min-width: 280px; flex: 1;">
                @if(auth()->user()?->avatar_url)
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url(auth()->user()->avatar_url) }}" 
                         alt="{{ auth()->user()->name }}" 
                         style="width: 64px; height: 64px; min-width: 64px; min-height: 64px; border-radius: 16px; object-fit: cover; border: 2px solid rgba(255, 255, 255, 0.6); box-shadow: 0 4px 12px rgba(0,0,0,0.15); flex-shrink: 0;">
                @else
                    <div style="width: 64px; height: 64px; min-width: 64px; min-height: 64px; border-radius: 16px; background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(8px); display: flex; align-items: center; justify-content: center; font-size: 26px; border: 1px solid rgba(255, 255, 255, 0.25); box-shadow: 0 4px 12px rgba(0,0,0,0.1); flex-shrink: 0;">
                        👨‍⚕️
                    </div>
                @endif

                <div>
                    <div style="display: inline-flex; align-items: center; gap: 6px; background: rgba(255, 255, 255, 0.15); padding: 3px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; margin-bottom: 6px; border: 1px solid rgba(255, 255, 255, 0.2); color: #D1FAE5;">
                        <span style="width: 6px; height: 6px; border-radius: 9999px; background: #34D399; display: inline-block;"></span>
                        <span>عيادة ثيرابي كير للصحة النفسية والاستشارات</span>
                    </div>
                    
                    <h2 style="font-size: 22px; font-weight: 800; margin: 0 0 6px 0; color: #ffffff; letter-spacing: -0.02em;">
                        {{ $this->getGreeting() }}، {{ $this->getDoctorName() }}
                    </h2>

                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px; font-size: 13px; color: rgba(255, 255, 255, 0.9);">
                        <span style="background: rgba(6, 78, 59, 0.5); padding: 3px 10px; border-radius: 8px; border: 1px solid rgba(52, 211, 153, 0.25);">
                            لديك اليوم <strong style="color: #6EE7B7;">{{ $this->getTodayAppointmentsCount() }}</strong> مواعيد
                        </span>
                        
                        @if($this->getPendingCount() > 0)
                            <span style="background: rgba(120, 53, 15, 0.5); padding: 3px 10px; border-radius: 8px; border: 1px solid rgba(251, 191, 36, 0.35); color: #FEF08A;">
                                <strong style="color: #FDE047;">{{ $this->getPendingCount() }}</strong> طلبات حجز معلقة
                            </span>
                        @else
                            <span style="background: rgba(6, 78, 59, 0.3); padding: 3px 10px; border-radius: 8px; color: #A7F3D0;">
                                ✨ جميع مواعيد اليوم مؤكدة
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Quick Action Buttons -->
            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 10px;">
                @if(auth()->user()?->hasPermission(\App\Models\User::PERM_APPOINTMENTS_CREATE))
                    <a href="{{ route('filament.admin.resources.appointments.create') }}" 
                       style="background: #E07A5F; color: #ffffff; font-weight: 700; font-size: 13px; padding: 10px 18px; border-radius: 12px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 14px rgba(224, 122, 95, 0.4); transition: transform 0.2s ease;">
                        <x-filament::icon icon="heroicon-m-plus" style="width: 16px; height: 16px; min-width: 16px; min-height: 16px;" />
                        <span>حجز يدوي جديد</span>
                    </a>
                @endif

                @if(auth()->user()?->hasPermission(\App\Models\User::PERM_DOCTOR_PROFILE_MANAGE))
                    <a href="{{ route('filament.admin.pages.doctor-profile') }}" 
                       style="background: rgba(255, 255, 255, 0.18); color: #ffffff; font-weight: 600; font-size: 13px; padding: 10px 16px; border-radius: 12px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; border: 1px solid rgba(255, 255, 255, 0.25); backdrop-filter: blur(6px);">
                        <x-filament::icon icon="heroicon-m-user-circle" style="width: 16px; height: 16px; min-width: 16px; min-height: 16px; color: #A7F3D0;" />
                        <span>ملف الطبيب</span>
                    </a>
                @endif

                @if(auth()->user()?->hasPermission(\App\Models\User::PERM_DOCTOR_SCHEDULE_MANAGE))
                    <a href="{{ route('filament.admin.resources.doctor-time-offs.create') }}" 
                       style="background: rgba(255, 255, 255, 0.12); color: #ffffff; font-weight: 500; font-size: 13px; padding: 10px 14px; border-radius: 12px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; border: 1px solid rgba(255, 255, 255, 0.18); backdrop-filter: blur(6px);">
                        <x-filament::icon icon="heroicon-m-calendar" style="width: 16px; height: 16px; min-width: 16px; min-height: 16px; color: #FDE68A;" />
                        <span>تسجيل إجازة</span>
                    </a>
                @endif

                @if(auth()->user()?->isAssistant())
                    <a href="{{ route('filament.admin.pages.my-profile') }}" 
                       style="background: rgba(255, 255, 255, 0.18); color: #ffffff; font-weight: 600; font-size: 13px; padding: 10px 16px; border-radius: 12px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; border: 1px solid rgba(255, 255, 255, 0.25); backdrop-filter: blur(6px);">
                        <x-filament::icon icon="heroicon-m-user" style="width: 16px; height: 16px; min-width: 16px; min-height: 16px; color: #A7F3D0;" />
                        <span>حسابي الشخصي</span>
                    </a>
                @endif

                <a href="{{ url('/') }}" target="_blank"
                   style="background: rgba(255, 255, 255, 0.08); color: rgba(255, 255, 255, 0.9); font-size: 13px; padding: 10px 14px; border-radius: 12px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; border: 1px solid rgba(255, 255, 255, 0.12);">
                    <x-filament::icon icon="heroicon-m-arrow-top-right-on-square" style="width: 16px; height: 16px; min-width: 16px; min-height: 16px;" />
                    <span>بوابة الحجز</span>
                </a>
            </div>

        </div>
    </div>
</x-filament-widgets::widget>
