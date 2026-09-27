<x-filament-panels::page>
    @php
        $status = $this->status;
        $isOptimized = $status['is_config_cached'] && $status['is_routes_cached'];
    @endphp

    <div style="display: flex; flex-direction: column; gap: 24px;">

        <!-- Master Hero Header -->
        <div style="background: linear-gradient(135deg, #1F4E4A 0%, #2A6560 50%, #3B7A75 100%); color: #ffffff; padding: 26px 30px; border-radius: 22px; box-shadow: 0 12px 28px -5px rgba(31, 78, 74, 0.3); position: relative; overflow: hidden; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px; border: 1px solid rgba(255, 255, 255, 0.15);">
            
            <div style="display: flex; align-items: center; gap: 20px; z-index: 10;">
                <div style="width: 68px; height: 68px; min-width: 68px; min-height: 68px; border-radius: 18px; background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(8px); display: flex; align-items: center; justify-content: center; border: 2px solid rgba(255, 255, 255, 0.3); box-shadow: 0 6px 18px rgba(0,0,0,0.18); font-size: 32px;">
                    ⚡
                </div>
                <div>
                    <div style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 14px; border-radius: 20px; background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(4px); font-size: 13px; font-weight: 700; color: #D1FAE5; border: 1px solid rgba(255, 255, 255, 0.2); margin-bottom: 6px;">
                        <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: {{ $isOptimized ? '#34D399' : '#FBBF24' }};"></span>
                        <span>{{ $isOptimized ? 'النظام في أقصى كفاءة وتسريع' : 'الكاش بحاجة إلى تحسين وتسريع' }}</span>
                    </div>
                    <h2 style="font-size: 26px; font-weight: 900; margin: 0; color: #ffffff; letter-spacing: -0.02em;">
                        لوحة التحكم في الذاكرة المؤقتة والتسريع (Cache Manager)
                    </h2>
                    <p style="font-size: 14px; color: #E6FFFA; margin: 6px 0 0 0; font-weight: 500; opacity: 0.95;">
                        تحكم في تفعيل وإيقاف وتفريغ كافة طبقات التخزين المؤقت لعيادة ثيرابي كير بضغطة زر واحدة.
                    </p>
                </div>
            </div>

            <!-- Quick Master Actions in Hero -->
            <div style="display: flex; flex-wrap: wrap; gap: 12px; z-index: 10;">
                <button type="button" 
                        wire:click="optimizeAll" 
                        wire:loading.attr="disabled"
                        style="background: #ffffff; color: #1F4E4A; font-weight: 800; font-size: 14px; padding: 12px 22px; border-radius: 14px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(0,0,0,0.15); transition: all 0.2s ease;">
                    <span wire:loading.remove wire:target="optimizeAll">🚀 تفعيل وتسريع الكل</span>
                    <span wire:loading wire:target="optimizeAll">⏳ جاري التحسين...</span>
                </button>

                <button type="button" 
                        wire:click="clearAll" 
                        wire:loading.attr="disabled"
                        style="background: rgba(239, 68, 68, 0.2); color: #FFF1F2; font-weight: 800; font-size: 14px; padding: 12px 20px; border-radius: 14px; border: 1px solid rgba(254, 202, 202, 0.4); cursor: pointer; display: inline-flex; align-items: center; gap: 8px; backdrop-filter: blur(6px); transition: all 0.2s ease;">
                    <span wire:loading.remove wire:target="clearAll">🧹 مسح وتفريغ الكل</span>
                    <span wire:loading wire:target="clearAll">⏳ جاري المسح...</span>
                </button>
            </div>

            <!-- Ambient background glows -->
            <div style="position: absolute; left: -30px; bottom: -30px; width: 160px; height: 160px; background: rgba(52, 211, 153, 0.2); border-radius: 9999px; filter: blur(35px); pointer-events: none;"></div>
            <div style="position: absolute; right: 20%; top: -40px; width: 160px; height: 160px; background: rgba(224, 122, 95, 0.25); border-radius: 9999px; filter: blur(35px); pointer-events: none;"></div>
        </div>

        <!-- Master Switch & Quick Stats Row -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px;">
            
            <!-- Dynamic Query Cache Toggle Card -->
            <div style="background: #ffffff; border-radius: 18px; padding: 22px 24px; border: 1px solid #E2E8F0; box-shadow: 0 4px 16px rgba(0,0,0,0.04); display: flex; flex-direction: column; justify-content: space-between;">
                <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 14px;">
                    <div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 20px;">📦</span>
                            <h3 style="font-size: 16px; font-weight: 800; color: #1E293B; margin: 0;">كاش الاستعلامات والبيانات</h3>
                        </div>
                        <p style="font-size: 13px; color: #64748B; margin: 6px 0 0 0;">
                            حفظ إحصائيات المواعيد وبيانات لوحة التحكم في الذاكرة لتسريع التصفح.
                        </p>
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; padding-top: 14px; border-top: 1px solid #F1F5F9;">
                    <span style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 700; color: {{ $dataCacheEnabled ? '#059669' : '#DC2626' }};">
                        <span style="width: 8px; height: 8px; border-radius: 50%; background: {{ $dataCacheEnabled ? '#10B981' : '#EF4444' }};"></span>
                        {{ $dataCacheEnabled ? 'مفعل (يعمل بالخلفية)' : 'معطل (استعلام مباشر من DB)' }}
                    </span>

                    <button type="button" 
                            wire:click="toggleDataCache"
                            style="padding: 7px 16px; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; border: 1px solid {{ $dataCacheEnabled ? '#FCA5A5' : '#86EFAC' }}; background: {{ $dataCacheEnabled ? '#FEF2F2' : '#F0FDF4' }}; color: {{ $dataCacheEnabled ? '#DC2626' : '#15803D' }};">
                        {{ $dataCacheEnabled ? 'إيقاف وتعطيل 🛑' : 'تفعيل الكاش ⚡' }}
                    </button>
                </div>
            </div>

            <!-- Driver & Storage Size Card -->
            <div style="background: #ffffff; border-radius: 18px; padding: 22px 24px; border: 1px solid #E2E8F0; box-shadow: 0 4px 16px rgba(0,0,0,0.04);">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
                    <span style="font-size: 20px;">💾</span>
                    <h3 style="font-size: 16px; font-weight: 800; color: #1E293B; margin: 0;">محرك وحجم التخزين المؤقت</h3>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 14px;">
                    <div style="background: #F8FAFC; padding: 10px 14px; border-radius: 12px; border: 1px solid #E2E8F0;">
                        <span style="font-size: 11px; color: #64748B; display: block; font-weight: 600;">محرك الكاش الحالي</span>
                        <span style="font-size: 15px; font-weight: 800; color: #0F766E; text-transform: uppercase;">{{ $status['cache_driver'] }}</span>
                    </div>
                    <div style="background: #F8FAFC; padding: 10px 14px; border-radius: 12px; border: 1px solid #E2E8F0;">
                        <span style="font-size: 11px; color: #64748B; display: block; font-weight: 600;">حجم مجلد الكاش</span>
                        <span style="font-size: 15px; font-weight: 800; color: #0F766E;">{{ $status['cache_size'] }}</span>
                    </div>
                </div>
            </div>

            <!-- Views & Framework Stats Card -->
            <div style="background: #ffffff; border-radius: 18px; padding: 22px 24px; border: 1px solid #E2E8F0; box-shadow: 0 4px 16px rgba(0,0,0,0.04);">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
                    <span style="font-size: 20px;">🖥️</span>
                    <h3 style="font-size: 16px; font-weight: 800; color: #1E293B; margin: 0;">قوالب الواجهات وإصدار النظام</h3>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 14px;">
                    <div style="background: #F8FAFC; padding: 10px 14px; border-radius: 12px; border: 1px solid #E2E8F0;">
                        <span style="font-size: 11px; color: #64748B; display: block; font-weight: 600;">القوالب المجمعة (Blade)</span>
                        <span style="font-size: 15px; font-weight: 800; color: #2E6B65;">{{ $status['views_count'] }} ملف ({{ $status['views_size'] }})</span>
                    </div>
                    <div style="background: #F8FAFC; padding: 10px 14px; border-radius: 12px; border: 1px solid #E2E8F0;">
                        <span style="font-size: 11px; color: #64748B; display: block; font-weight: 600;">Laravel / PHP</span>
                        <span style="font-size: 14px; font-weight: 800; color: #334155;">v{{ $status['laravel_version'] }} / PHP {{ explode('.', $status['php_version'])[0] . '.' . explode('.', $status['php_version'])[1] }}</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Detailed Individual Cache Managers -->
        <h3 style="font-size: 18px; font-weight: 800; color: #1F2937; margin: 8px 0 -8px 0; display: flex; align-items: center; gap: 8px;">
            <span>🛠️</span> تفاصيل وتحكم كل نوع كاش على حدة
        </h3>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 16px;">
            
            <!-- 1. Configuration Cache -->
            <div style="background: #ffffff; border-radius: 16px; padding: 20px; border: 1px solid #E2E8F0; box-shadow: 0 3px 12px rgba(0,0,0,0.03); display: flex; flex-direction: column; justify-content: space-between; gap: 16px;">
                <div>
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 22px;">⚙️</span>
                            <span style="font-size: 16px; font-weight: 800; color: #1E293B;">كاش الإعدادات (Config Cache)</span>
                        </div>
                        @if($status['is_config_cached'])
                            <span style="background: #DCFCE7; color: #166534; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 12px; border: 1px solid #BBF7D0;">مفعل ومدمج 🟢</span>
                        @else
                            <span style="background: #F1F5F9; color: #64748B; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 12px;">غير مفعل ⚪</span>
                        @endif
                    </div>
                    <p style="font-size: 13px; color: #64748B; line-height: 1.5; margin: 0;">
                        دمج كافة ملفات الإعدادات في ملف واحد سريع القراءة لتسريع استجابة جميع طلبات الموقع.
                    </p>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="button" 
                            wire:click="cacheConfig" 
                            wire:loading.attr="disabled"
                            style="flex: 1; padding: 8px 14px; background: #2E6B65; color: #ffffff; border-radius: 10px; font-size: 13px; font-weight: 700; border: none; cursor: pointer;">
                        <span wire:loading.remove wire:target="cacheConfig">⚡ تفعيل الكاش</span>
                        <span wire:loading wire:target="cacheConfig">⏳ جاري...</span>
                    </button>
                    <button type="button" 
                            wire:click="clearConfig" 
                            wire:loading.attr="disabled"
                            style="padding: 8px 14px; background: #F8FAFC; color: #475569; border: 1px solid #CBD5E1; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer;">
                        مسح 🗑️
                    </button>
                </div>
            </div>

            <!-- 2. Routes Cache -->
            <div style="background: #ffffff; border-radius: 16px; padding: 20px; border: 1px solid #E2E8F0; box-shadow: 0 3px 12px rgba(0,0,0,0.03); display: flex; flex-direction: column; justify-content: space-between; gap: 16px;">
                <div>
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 22px;">🗺️</span>
                            <span style="font-size: 16px; font-weight: 800; color: #1E293B;">كاش المسارات والروابط (Routes)</span>
                        </div>
                        @if($status['is_routes_cached'])
                            <span style="background: #DCFCE7; color: #166534; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 12px; border: 1px solid #BBF7D0;">مفعل ومسجل 🟢</span>
                        @else
                            <span style="background: #F1F5F9; color: #64748B; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 12px;">غير مفعل ⚪</span>
                        @endif
                    </div>
                    <p style="font-size: 13px; color: #64748B; line-height: 1.5; margin: 0;">
                        تسجيل شجرة الروابط والتوجيه مسبقاً لتخفيض وقت معالجة التنقل بين صفحات العيادة.
                    </p>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="button" 
                            wire:click="cacheRoutes" 
                            wire:loading.attr="disabled"
                            style="flex: 1; padding: 8px 14px; background: #2E6B65; color: #ffffff; border-radius: 10px; font-size: 13px; font-weight: 700; border: none; cursor: pointer;">
                        <span wire:loading.remove wire:target="cacheRoutes">⚡ تفعيل الكاش</span>
                        <span wire:loading wire:target="cacheRoutes">⏳ جاري...</span>
                    </button>
                    <button type="button" 
                            wire:click="clearRoutes" 
                            wire:loading.attr="disabled"
                            style="padding: 8px 14px; background: #F8FAFC; color: #475569; border: 1px solid #CBD5E1; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer;">
                        مسح 🗑️
                    </button>
                </div>
            </div>

            <!-- 3. Views Cache -->
            <div style="background: #ffffff; border-radius: 16px; padding: 20px; border: 1px solid #E2E8F0; box-shadow: 0 3px 12px rgba(0,0,0,0.03); display: flex; flex-direction: column; justify-content: space-between; gap: 16px;">
                <div>
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 22px;">📄</span>
                            <span style="font-size: 16px; font-weight: 800; color: #1E293B;">كاش القوالب (Views / Blade)</span>
                        </div>
                        <span style="background: #E0E7FF; color: #3730A3; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 12px; border: 1px solid #C7D2FE;">{{ $status['views_count'] }} قالب مجمع</span>
                    </div>
                    <p style="font-size: 13px; color: #64748B; line-height: 1.5; margin: 0;">
                        ترجمة وتجميع ملفات Blade إلى لغة PHP خالصة لتوليد صفحات العيادة بأعلى سرعة ممكنة.
                    </p>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="button" 
                            wire:click="cacheViews" 
                            wire:loading.attr="disabled"
                            style="flex: 1; padding: 8px 14px; background: #2E6B65; color: #ffffff; border-radius: 10px; font-size: 13px; font-weight: 700; border: none; cursor: pointer;">
                        <span wire:loading.remove wire:target="cacheViews">⚡ تجميع القوالب</span>
                        <span wire:loading wire:target="cacheViews">⏳ جاري...</span>
                    </button>
                    <button type="button" 
                            wire:click="clearViews" 
                            wire:loading.attr="disabled"
                            style="padding: 8px 14px; background: #F8FAFC; color: #475569; border: 1px solid #CBD5E1; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer;">
                        مسح 🗑️
                    </button>
                </div>
            </div>

            <!-- 4. Icons Cache -->
            <div style="background: #ffffff; border-radius: 16px; padding: 20px; border: 1px solid #E2E8F0; box-shadow: 0 3px 12px rgba(0,0,0,0.03); display: flex; flex-direction: column; justify-content: space-between; gap: 16px;">
                <div>
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 22px;">🎨</span>
                            <span style="font-size: 16px; font-weight: 800; color: #1E293B;">كاش الأيقونات (Blade Icons)</span>
                        </div>
                        @if($status['is_icons_cached'])
                            <span style="background: #DCFCE7; color: #166534; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 12px; border: 1px solid #BBF7D0;">مفعل ومخزن 🟢</span>
                        @else
                            <span style="background: #F1F5F9; color: #64748B; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 12px;">غير مفعل ⚪</span>
                        @endif
                    </div>
                    <p style="font-size: 13px; color: #64748B; line-height: 1.5; margin: 0;">
                        تسريع تحميل حزم الأيقونات (Heroicons & Filament) داخل لوحة الإدارة ونماذج المرضى.
                    </p>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="button" 
                            wire:click="cacheIcons" 
                            wire:loading.attr="disabled"
                            style="flex: 1; padding: 8px 14px; background: #2E6B65; color: #ffffff; border-radius: 10px; font-size: 13px; font-weight: 700; border: none; cursor: pointer;">
                        <span wire:loading.remove wire:target="cacheIcons">⚡ كاش الأيقونات</span>
                        <span wire:loading wire:target="cacheIcons">⏳ جاري...</span>
                    </button>
                    <button type="button" 
                            wire:click="clearIcons" 
                            wire:loading.attr="disabled"
                            style="padding: 8px 14px; background: #F8FAFC; color: #475569; border: 1px solid #CBD5E1; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer;">
                        مسح 🗑️
                    </button>
                </div>
            </div>

            <!-- 5. App Data Flush -->
            <div style="background: #ffffff; border-radius: 16px; padding: 20px; border: 1px solid #E2E8F0; box-shadow: 0 3px 12px rgba(0,0,0,0.03); display: flex; flex-direction: column; justify-content: space-between; gap: 16px;">
                <div>
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 22px;">📦</span>
                            <span style="font-size: 16px; font-weight: 800; color: #1E293B;">تفريغ بيانات التطبيق (Cache Flush)</span>
                        </div>
                        <span style="background: #FEF3C7; color: #92400E; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 12px; border: 1px solid #FDE68A;">بيانات مؤقتة</span>
                    </div>
                    <p style="font-size: 13px; color: #64748B; line-height: 1.5; margin: 0;">
                        مسح كافة نتائج الاستعلامات المخزنة مؤقتاً في الذاكرة دون المساس بملفات الإعدادات أو الروابط.
                    </p>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="button" 
                            wire:click="flushAppData" 
                            wire:loading.attr="disabled"
                            style="flex: 1; padding: 8px 14px; background: #E07A5F; color: #ffffff; border-radius: 10px; font-size: 13px; font-weight: 700; border: none; cursor: pointer;">
                        <span wire:loading.remove wire:target="flushAppData">تفريغ كاش البيانات 📦</span>
                        <span wire:loading wire:target="flushAppData">⏳ جاري التفريغ...</span>
                    </button>
                </div>
            </div>

        </div>

        <!-- Helpful Guide & Notice Card -->
        <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 16px; padding: 20px 24px; display: flex; align-items: flex-start; gap: 16px;">
            <span style="font-size: 28px; line-height: 1;">💡</span>
            <div>
                <h4 style="font-size: 15px; font-weight: 800; color: #1E293B; margin: 0 0 6px 0;">متى تستخدم الكاش ومتى تقوم بتفريغه؟</h4>
                <ul style="font-size: 13px; color: #475569; margin: 0; padding-right: 18px; line-height: 1.7;">
                    <li><strong>تفعيل الكاش الكامل (Optimize):</strong> ينصح به دائماً على بيئة الإنتاج أو الاستخدام الفعلي لتسريع فتح وتصفح الموقع بنسبة تصل إلى <strong>400%</strong>.</li>
                    <li><strong>تفريغ الكاش (Clear Cache):</strong> يلزم استخدامه عند تعديل ملفات البيئة <code style="background: #E2E8F0; padding: 2px 6px; border-radius: 4px; font-size: 12px;">.env</code>، أو بعد تحديث كود التطبيق، أو عند إضافة حقول جديدة في قاعدة البيانات.</li>
                </ul>
            </div>
        </div>

    </div>
</x-filament-panels::page>
