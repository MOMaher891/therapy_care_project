<x-filament-panels::page>
    <style>
        .my-profile-container {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .my-profile-card {
            background-color: #ffffff;
            border-radius: 20px;
            padding: 26px;
            border: 1px solid rgba(43, 90, 86, 0.08);
            box-shadow: 0 4px 20px -4px rgba(27, 46, 44, 0.04), 0 2px 6px -1px rgba(27, 46, 44, 0.02);
            transition: all 0.25s ease-in-out;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        html.dark .my-profile-card {
            background-color: #121F23 !important;
            border: 1px solid rgba(59, 122, 117, 0.22) !important;
            box-shadow: 0 8px 30px -4px rgba(0, 0, 0, 0.5), 0 2px 8px -1px rgba(0, 0, 0, 0.3) !important;
            color: #F1F5F9;
        }

        .my-profile-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
            border-bottom: 1px solid rgba(43, 90, 86, 0.08);
            padding-bottom: 16px;
        }

        html.dark .my-profile-header {
            border-bottom: 1px solid rgba(59, 122, 117, 0.2) !important;
        }

        .my-profile-icon-info {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: rgba(46, 107, 101, 0.1);
            color: #2E6B65;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        html.dark .my-profile-icon-info {
            background: rgba(94, 234, 212, 0.15);
            color: #5EEAD4;
        }

        .my-profile-icon-security {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: rgba(224, 122, 95, 0.12);
            color: #E07A5F;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        html.dark .my-profile-icon-security {
            background: rgba(224, 122, 95, 0.22);
            color: #FFAA91;
        }

        .my-profile-title {
            font-size: 17px;
            font-weight: 800;
            margin: 0;
            color: #111827;
        }

        html.dark .my-profile-title {
            color: #F8FAFC !important;
        }

        .my-profile-subtitle {
            font-size: 13px;
            color: #6B7280;
            margin: 2px 0 0 0;
        }

        html.dark .my-profile-subtitle {
            color: #94A3B8 !important;
        }

        .my-profile-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 6px;
            color: #374151;
        }

        html.dark .my-profile-label {
            color: #CBD5E1 !important;
        }

        .my-profile-input {
            width: 100%;
            padding: 10px 14px;
            border-radius: 10px;
            border: 1px solid #D1D5DB;
            background: #ffffff;
            font-size: 14px;
            color: #111827;
            box-sizing: border-box;
            transition: all 0.2s ease;
        }

        .my-profile-input:focus {
            outline: none;
            border-color: #2E6B65;
            box-shadow: 0 0 0 3px rgba(46, 107, 101, 0.15);
        }

        html.dark .my-profile-input {
            background-color: #15252A !important;
            border-color: rgba(59, 122, 117, 0.35) !important;
            color: #F8FAFC !important;
        }

        html.dark .my-profile-input:focus {
            border-color: #5EEAD4 !important;
            box-shadow: 0 0 0 3px rgba(94, 234, 212, 0.2) !important;
        }

        .my-profile-btn-personal {
            background: #2E6B65;
            color: #ffffff;
            padding: 11px 24px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 14px;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(46, 107, 101, 0.25);
            transition: all 0.2s ease;
        }

        .my-profile-btn-personal:hover {
            background: #235550;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(46, 107, 101, 0.35);
        }

        html.dark .my-profile-btn-personal:hover {
            box-shadow: 0 0 16px rgba(94, 234, 212, 0.35);
        }

        .my-profile-btn-password {
            background: #E07A5F;
            color: #ffffff;
            padding: 11px 24px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 14px;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(224, 122, 95, 0.25);
            transition: all 0.2s ease;
        }

        .my-profile-btn-password:hover {
            background: #cf674b;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(224, 122, 95, 0.35);
        }

        html.dark .my-profile-btn-password:hover {
            box-shadow: 0 0 16px rgba(224, 122, 95, 0.35);
        }
    </style>

    <div class="my-profile-container">
        
        <!-- Profile Header Card -->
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
                        {{ auth()->user()->isDoctor() ? '👨‍⚕️' : '👤' }}
                    </div>
                @endif

                <div>
                    <div style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; border-radius: 20px; background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(4px); font-size: 12px; font-weight: 600; color: #D1FAE5; border: 1px solid rgba(255, 255, 255, 0.2); margin-bottom: 6px;">
                        <span>{{ $this->getUserRoleLabel() }}</span>
                    </div>
                    <h2 style="font-size: 24px; font-weight: 900; margin: 0; color: #ffffff; letter-spacing: -0.02em;">
                        {{ auth()->user()->name }}
                    </h2>
                    <p style="font-size: 14px; color: #D1FAE5; margin: 4px 0 0 0; font-weight: 500;">
                        📧 {{ auth()->user()->email }} 
                        @if(auth()->user()->phone)
                            • 📱 {{ auth()->user()->phone }}
                        @endif
                    </p>
                </div>
            </div>

            <div style="z-index: 10; display: flex; align-items: center; gap: 10px;">
                <div style="background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(8px); padding: 10px 18px; border-radius: 14px; border: 1px solid rgba(255, 255, 255, 0.2); text-align: center;">
                    <span style="display: block; font-size: 11px; color: #D1FAE5;">حالة الحساب</span>
                    <span style="font-size: 14px; font-weight: 800; color: #34D399;">● مفعل ونشط</span>
                </div>
            </div>

            <!-- Ambient Background Glow -->
            <div style="position: absolute; left: -40px; bottom: -40px; width: 180px; height: 180px; background: rgba(52, 211, 153, 0.15); border-radius: 9999px; filter: blur(30px); pointer-events: none;"></div>
            <div style="position: absolute; right: -40px; top: -40px; width: 180px; height: 180px; background: rgba(224, 122, 95, 0.2); border-radius: 9999px; filter: blur(30px); pointer-events: none;"></div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(360px, 1fr)); gap: 24px;">
            
            <!-- Personal Information Form Card -->
            <div class="my-profile-card">
                <div>
                    <div class="my-profile-header">
                        <div class="my-profile-icon-info">
                            👤
                        </div>
                        <div>
                            <h3 class="my-profile-title">تعديل البيانات الشخصية</h3>
                            <p class="my-profile-subtitle">قم بتحديث اسمك، بريدك، ورقم هاتفك والصورة</p>
                        </div>
                    </div>

                    <form wire:submit="updatePersonalInfo" style="display: flex; flex-direction: column; gap: 20px;">
                        {{ $this->form }}

                        <div style="display: flex; justify-content: flex-end; margin-top: 14px;">
                            <button type="submit" 
                                    wire:loading.attr="disabled"
                                    class="my-profile-btn-personal">
                                <span wire:loading.remove wire:target="updatePersonalInfo">💾 حفظ التعديلات الشخصية</span>
                                <span wire:loading wire:target="updatePersonalInfo">⏳ جاري الحفظ...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Change Password Form Card -->
            <div class="my-profile-card">
                <div>
                    <div class="my-profile-header">
                        <div class="my-profile-icon-security">
                            🔒
                        </div>
                        <div>
                            <h3 class="my-profile-title">تغيير كلمة المرور والأمان</h3>
                            <p class="my-profile-subtitle">تحديث كلمة المرور الخاصة بحسابك لحماية إضافية</p>
                        </div>
                    </div>

                    <form wire:submit="updatePassword" style="display: flex; flex-direction: column; gap: 16px;">
                        <div>
                            <label class="my-profile-label">
                                كلمة المرور الحالية <span style="color: #EF4444;">*</span>
                            </label>
                            <input type="password" 
                                   wire:model="passwordData.current_password" 
                                   placeholder="أدخل كلمة المرور الحالية للتأكيد"
                                   class="my-profile-input">
                            @error('passwordData.current_password')
                                <span style="color: #EF4444; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="my-profile-label">
                                كلمة المرور الجديدة <span style="color: #EF4444;">*</span>
                            </label>
                            <input type="password" 
                                   wire:model="passwordData.password" 
                                   placeholder="أدخل كلمة المرور الجديدة (8 خانات على الأقل)"
                                   class="my-profile-input">
                            @error('passwordData.password')
                                <span style="color: #EF4444; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="my-profile-label">
                                تأكيد كلمة المرور الجديدة <span style="color: #EF4444;">*</span>
                            </label>
                            <input type="password" 
                                   wire:model="passwordData.password_confirmation" 
                                   placeholder="أعد إدخال كلمة المرور الجديدة"
                                   class="my-profile-input">
                        </div>

                        <div style="display: flex; justify-content: flex-end; margin-top: 14px;">
                            <button type="submit" 
                                    wire:loading.attr="disabled"
                                    class="my-profile-btn-password">
                                <span wire:loading.remove wire:target="updatePassword">🔐 تحديث كلمة المرور</span>
                                <span wire:loading wire:target="updatePassword">⏳ جاري التحديث...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-filament-panels::page>
