<x-filament-panels::page>
    <div style="display: flex; flex-direction: column; gap: 24px;">
        
        <!-- Doctor Quick Card Header -->
        <div style="background: linear-gradient(135deg, #1F4E4A 0%, #2A6560 50%, #3B7A75 100%); color: #ffffff; padding: 24px 28px; border-radius: 20px; box-shadow: 0 10px 25px -5px rgba(31, 78, 74, 0.25); position: relative; overflow: hidden; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px; border: 1px solid rgba(255, 255, 255, 0.15);">
            
            <div style="display: flex; align-items: center; gap: 18px; z-index: 10;">
                @php
                    $avatar = auth()->user()->avatar_url;
                    if ($avatar) {
                        if (str_starts_with($avatar, 'http://') || str_starts_with($avatar, 'https://')) {
                            $avatarUrl = $avatar;
                        } elseif (str_starts_with($avatar, '/') || str_starts_with($avatar, 'images/')) {
                            $avatarUrl = '/' . ltrim($avatar, '/');
                        } else {
                            $avatarUrl = '/storage/' . ltrim($avatar, '/');
                        }
                    } else {
                        $avatarUrl = null;
                    }
                @endphp

                @if($avatarUrl)
                    <img src="{{ $avatarUrl }}" 
                         alt="{{ auth()->user()->name }}" 
                         style="width: 72px; height: 72px; min-width: 72px; min-height: 72px; border-radius: 9999px; object-fit: cover; border: 3px solid rgba(255, 255, 255, 0.8); box-shadow: 0 4px 14px rgba(0,0,0,0.2); flex-shrink: 0;">
                @else
                    <div style="width: 72px; height: 72px; min-width: 72px; min-height: 72px; border-radius: 9999px; background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(8px); display: flex; align-items: center; justify-content: center; border: 2px solid rgba(255, 255, 255, 0.4); box-shadow: 0 4px 14px rgba(0,0,0,0.15); font-size: 26px; font-weight: 800; flex-shrink: 0;">
                        👩‍⚕️
                    </div>
                @endif

                <div>
                    <div style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; border-radius: 20px; background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(4px); font-size: 12px; font-weight: 600; color: #D1FAE5; border: 1px solid rgba(255, 255, 255, 0.2); margin-bottom: 6px;">
                        <span>✨ ملف الطبيب وإعدادات العيادة</span>
                    </div>
                    <h2 style="font-size: 24px; font-weight: 900; margin: 0; color: #ffffff; letter-spacing: -0.02em;">
                        {{ auth()->user()->name }}
                    </h2>
                    <p style="font-size: 14px; color: #D1FAE5; margin: 4px 0 0 0; font-weight: 500;">
                        {{ auth()->user()->title ?: 'استشاري الطب النفسي وعلاج الإدمان' }}
                        @if(auth()->user()->specialty)
                            • <span style="opacity: 0.9;">{{ auth()->user()->specialty }}</span>
                        @endif
                    </p>
                </div>
            </div>

            <div style="z-index: 10;">
                <div style="background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(8px); padding: 10px 18px; border-radius: 14px; border: 1px solid rgba(255, 255, 255, 0.2); text-align: center;">
                    <span style="display: block; font-size: 11px; color: #D1FAE5;">سعر الجلسة الافتراضي</span>
                    <span style="font-size: 18px; font-weight: 800; color: #ffffff;">{{ number_format(auth()->user()->session_price ?? 500, 2) }} ج.م</span>
                </div>
            </div>

            <!-- Ambient Background Glow -->
            <div style="position: absolute; left: -40px; bottom: -40px; width: 180px; height: 180px; background: rgba(52, 211, 153, 0.15); border-radius: 9999px; filter: blur(30px); pointer-events: none;"></div>
            <div style="position: absolute; right: -40px; top: -40px; width: 180px; height: 180px; background: rgba(224, 122, 95, 0.2); border-radius: 9999px; filter: blur(30px); pointer-events: none;"></div>
        </div>

        <!-- Doctor Profile Form -->
        <form wire:submit="save">
            {{ $this->form }}

            <div style="margin-top: 24px; display: flex; align-items: center; gap: 12px;">
                <x-filament::button type="submit" size="lg" color="primary">
                    <x-filament::icon icon="heroicon-m-check-badge" style="width: 20px; height: 20px; min-width: 20px; min-height: 20px; display: inline-block; margin-inline-end: 6px;" />
                    <span style="font-weight: 700; font-size: 15px;">حفظ وتحديث البيانات</span>
                </x-filament::button>
            </div>
        </form>

    </div>
</x-filament-panels::page>
