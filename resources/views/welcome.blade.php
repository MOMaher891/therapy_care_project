@extends('layouts.app')

@section('content')
<div class="relative overflow-hidden bg-sand text-slate-deep">

    <!-- Top Announcement Bar -->
    <div class="bg-gradient-to-r from-teal-dark via-teal-primary to-teal-dark text-white text-xs py-2 px-4 text-center font-medium shadow-inner flex items-center justify-center gap-2">
        <span class="inline-block w-2 h-2 rounded-full bg-coral-primary animate-ping"></span>
        <span>🌿 مساحتك الآمنة للاستماع والتعافي النفسي — احجز جلستك الآن بسرية تامة ومواعيد مرنة</span>
    </div>

    <!-- Navigation Bar -->
    <header class="sticky top-0 z-40 bg-sand/90 backdrop-blur-md border-b border-sand-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">

            <!-- Brand Logo -->
            <a href="#" class="flex items-center gap-3.5 group">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-coral-light to-coral-soft text-coral-primary flex items-center justify-center shadow-soft border border-coral-soft group-hover:scale-105 transition-transform duration-300">
                    <svg class="w-7 h-7" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2l2.6 6.3 6.8.5-5.2 4.4 1.6 6.7-5.8-3.6-5.8 3.6 1.6-6.7-5.2-4.4 6.8-.5L12 2z" />
                    </svg>
                </div>
                <div>
                    <span class="text-xl sm:text-2xl font-black text-teal-dark tracking-tight block">
                        ثيرابي كير <span class="text-coral-primary text-sm font-semibold">Therapy Care</span>
                    </span>
                    <span class="text-xs text-slate-muted font-medium block -mt-1">عيادة الاستشارات والدعم النفسي التخصصية</span>
                </div>
            </a>

            <!-- Navigation Links (Desktop) -->
            <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-slate-deep">
                <a href="#doctor" class="hover:text-teal-primary transition-colors">عن المعالجة</a>
                <a href="#books" class="hover:text-teal-primary transition-colors flex items-center gap-1.5">
                    <span>مؤلفات وكتب</span>
                    <span class="px-1.5 py-0.5 rounded-full bg-coral-light text-coral-primary text-[10px] font-bold">3 كتب</span>
                </a>
                <a href="#services" class="hover:text-teal-primary transition-colors">خدماتنا</a>
                <a href="#about" class="hover:text-teal-primary transition-colors">عن العيادة</a>
                <a href="#booking" class="text-teal-primary font-bold hover:text-teal-dark transition-colors flex items-center gap-1">
                    <span>حجز موعد</span>
                    <span class="w-1.5 h-1.5 rounded-full bg-coral-primary"></span>
                </a>
                <a href="#testimonials" class="hover:text-teal-primary transition-colors">تجارب المراجعين</a>
                <a href="#faq" class="hover:text-teal-primary transition-colors">الأسئلة الشائعة</a>
            </nav>

            <!-- CTA Actions -->
            <div class="flex items-center gap-3">
                <a href="#booking"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-coral-primary hover:bg-coral-dark text-white font-bold text-xs sm:text-sm shadow-soft hover:shadow-hover hover:-translate-y-0.5 transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span>احجز الآن</span>
                </a>

                <a href="{{ url('/admin') }}"
                    class="hidden lg:inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-slate-muted hover:text-teal-primary rounded-xl hover:bg-sand-200 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span>دخول الطبيب</span>
                </a>
            </div>

        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative pt-12 pb-20 lg:pt-20 lg:pb-28 overflow-hidden">

        <!-- Ambient Coastal Gradients -->
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-teal-soft/60 rounded-full blur-3xl pointer-events-none -z-10"></div>
        <div class="absolute bottom-10 left-10 w-96 h-96 bg-coral-light/50 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto">

                <!-- Pill Badge -->
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/80 border border-sand-300 shadow-sm text-xs font-bold text-teal-dark mb-6 backdrop-blur-sm animate-fade-in">
                    <span class="w-2 h-2 rounded-full bg-teal-primary"></span>
                    <span>المساحة الساحلية الأولى للصحة والسكينة النفسية 🌊</span>
                </div>

                <!-- Main Title -->
                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-slate-deep tracking-tight leading-[1.2] mb-6">
                    استعد توازنك وسكينتك في <br>
                    <span class="bg-gradient-to-l from-teal-primary via-teal-dark to-teal-primary bg-clip-text text-transparent">
                        مساحة آمنة تحتضن مشاعرك
                    </span>
                </h1>

                <!-- Subtitle -->
                <p class="text-base sm:text-lg text-slate-muted leading-relaxed mb-8 max-w-2xl mx-auto font-medium">
                    نقدم لك جلسات علاجية واستشارية متخصصة قائمة على أحدث بروتوكولات العلاج المعرفي السلوكي (CBT)، لمساعدتك على تجاوز القلق والضغوط واستعادة راحة البال بسرية مطلقة 100%.
                </p>

                <!-- Hero CTA Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-14">
                    <a href="#booking"
                        class="w-full sm:w-auto px-8 py-4 rounded-2xl bg-teal-primary hover:bg-teal-dark text-white font-extrabold text-base shadow-soft hover:shadow-hover hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-3">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>حجز موعد فوري (مواعيد الأسبوع متاحة)</span>
                    </a>

                    <a href="#services"
                        class="w-full sm:w-auto px-7 py-4 rounded-2xl bg-white border border-sand-300 hover:bg-sand-100 text-slate-deep font-bold text-sm transition-all duration-200 flex items-center justify-center gap-2">
                        <span>استكشف برامج الدعم</span>
                        <svg class="w-4 h-4 rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>

                <!-- Trust Stats Grid -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 pt-8 border-t border-sand-200">
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-4 border border-sand-200 shadow-sm text-center">
                        <span class="block text-2xl sm:text-3xl font-black text-teal-primary mb-0.5">+1,500</span>
                        <span class="text-xs text-slate-muted font-medium">جلسة استشارية ناجحة</span>
                    </div>

                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-4 border border-sand-200 shadow-sm text-center">
                        <span class="block text-2xl sm:text-3xl font-black text-coral-primary mb-0.5">100%</span>
                        <span class="text-xs text-slate-muted font-medium">سرية وتشفير للبيانات</span>
                    </div>

                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-4 border border-sand-200 shadow-sm text-center">
                        <span class="block text-2xl sm:text-3xl font-black text-teal-dark mb-0.5">+5 سنوات</span>
                        <span class="text-xs text-slate-muted font-medium">خبرة في العلاج النفسي</span>
                    </div>

                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-4 border border-sand-200 shadow-sm text-center">
                        <span class="block text-2xl sm:text-3xl font-black text-amber-500 mb-0.5">4.9 / 5</span>
                        <span class="text-xs text-slate-muted font-medium">تقييم رضا المراجعين ⭐</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Doctor Profile & Clinical Approach Section -->
    <section id="doctor" class="py-20 bg-white border-y border-sand-200 relative overflow-hidden">
        <!-- Ambient Decorative Blurs -->
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-teal-soft/40 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-coral-light/40 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

            @php
            $doctor = \App\Models\User::first();
            $doctorName = $doctor?->name ?? 'أ/ شيماء سليم';
            $doctorTitle = $doctor?->title ?? 'كاتبة ومعالجة نفسية';
            $doctorSpecialty = $doctor?->specialty ?? 'متخصصة في الصحة النفسية وتعديل السلوك';
            $doctorDegree = $doctor?->academic_degree ?? 'خريجة كلية الآداب - قسم علم النفس';
            $doctorExp = $doctor?->experience_years ?? 5;
            $doctorQuote = $doctor?->doctor_quote ?? '«نؤمن بأن كل إنسان يمتلك القدرة على التعافي والتجاوز عندما تتوافر له البيئة الآمنة، والأدوات العلمية الدقيقة لفهم أفكاره ومشاعره دون خوف أو خجل.»';
            $doctorBio = $doctor?->bio ?? 'خريجة كلية الآداب قسم علم النفس، بخبرة تمتد لأكثر من خمس سنوات في مجال العلاج النفسي، والدعم الإكلينيكي والاستشارات الفردية والأسرية.';

            if ($doctor?->avatar_url) {
            if (str_starts_with($doctor->avatar_url, 'http://') || str_starts_with($doctor->avatar_url, 'https://')) {
            $doctorImgSrc = $doctor->avatar_url;
            } elseif (str_starts_with($doctor->avatar_url, '/') || str_starts_with($doctor->avatar_url, 'images/')) {
            $doctorImgSrc = '/' . ltrim($doctor->avatar_url, '/');
            } else {
            $doctorImgSrc = '/storage/' . ltrim($doctor->avatar_url, '/');
            }
            } else {
            $doctorImgSrc = '/images/doctor-shaimaa.jpg';
            }

            $modalities = (is_array($doctor?->modalities) && count($doctor->modalities) > 0) ? $doctor->modalities : [
            [
            'title' => 'CBT العلاج المعرفي السلوكي',
            'category' => 'علاج وتعديل الأفكار',
            'icon' => '🧠',
            'description' => 'تعديل الأفكار التلقائية غير المتزنة وعلاج القلق والمخاوف والوساوس.'
            ],
            [
            'title' => 'EFT العلاج المتمركز حول المشاعر',
            'category' => 'فردي • زواجي • أسري',
            'icon' => '🤍',
            'description' => 'دعم فردي، زواجي وأسري لتعزيز الروابط العاطفية والتواصل الصحي.'
            ],
            [
            'title' => 'EMDR إزالة التحسس بحركات العين',
            'category' => 'علاج الصدمات والذكريات المؤلمة',
            'icon' => '👁️',
            'description' => 'علاج الصدمات النفسية والذكريات المؤلمة واضطراب ما بعد الصدمة.'
            ],
            ];

            $books = (is_array($doctor?->books) && count($doctor->books) > 0) ? $doctor->books : [
            [
            'title' => 'كتاب «هِيَ مِن هُو»',
            'subtitle' => 'توازن الأدوار • سر العلاقة الناجحة',
            'description' => 'دليل نفسي متخصص لفهم التكامل الطبيعي بين الرجل والمرأة، وإعادة ترتيب الأدوار والمسؤوليات داخل العلاقة للوصول إلى شراكة حياة قائمة على المودة والاتزان.',
            'cover_image' => 'images/books/heya-men-howa.jpg',
            'publisher' => 'دار ليان للنشر والتوزيع',
            'availability' => 'متاح ورقي ورقمي',
            ],
            [
            'title' => 'كتاب «فوبيا العلاقات»',
            'subtitle' => 'التعافي من مخاوف الارتباط',
            'description' => '«الخوف شبح ميصرفوش غير قلوب مُحبة، بتعرف تحب وتطمن» — رحلة علاجية لتفكيك عقدة الخوف من القرب، التعلق المرضي، واستعادة الثقة بالنفس والآخرين بعد الخذلان.',
            'cover_image' => 'images/books/phobia-alalaqat.jpg',
            'publisher' => 'دار ليان للنشر والتوزيع',
            'availability' => 'متاح ورقي ورقمي',
            ],
            [
            'title' => 'رواية «امرأة أفسدها الحب»',
            'subtitle' => 'رواية نفسية واجتماعية',
            'description' => 'غوص أدبي ونفسي في كواليس المشاعر المعقدة، والتحولات التي تطرأ على النفس حينما تعيش تجارب حب غير متوازنة، وكيف يمكن للروح أن تنهض وتتعافى من جديد.',
            'cover_image' => 'images/books/imraah-afsadaha-alhub.jpg',
            'publisher' => 'دار ليان للنشر والتوزيع',
            'availability' => 'متاح ورقي ورقمي',
            ],
            ];
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">

                <!-- Doctor Image & Badges (5 cols) -->
                <div class="lg:col-span-5 order-2 lg:order-1">
                    <div class="relative mx-auto max-w-md lg:max-w-none">

                        <!-- Main Card Container with Image -->
                        <div class="relative rounded-3xl overflow-hidden bg-gradient-to-b from-teal-soft/80 to-sand-100 p-2 sm:p-3 border-2 border-teal-primary/20 shadow-hover group">

                            <div class="aspect-[4/4.5] sm:aspect-square rounded-2xl overflow-hidden relative shadow-inner bg-sand-200">
                                <img src="{{ $doctorImgSrc }}"
                                    alt="{{ $doctorName }} - {{ $doctorTitle }}"
                                    class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">

                                <div class="absolute inset-0 bg-gradient-to-t from-slate-deep/75 via-slate-deep/10 to-transparent"></div>

                                <!-- In-Image Text Overlay -->
                                <div class="absolute bottom-4 right-4 left-4 text-white">
                                    <span class="inline-block px-3 py-1 rounded-full bg-coral-primary/90 text-white text-xs font-bold mb-1 backdrop-blur-sm">
                                        {{ $doctorTitle }}
                                    </span>
                                    <h3 class="text-xl sm:text-2xl font-black">{{ $doctorName }}</h3>
                                    <p class="text-xs text-white/90">{{ $doctorDegree }}</p>
                                </div>
                            </div>

                        </div>

                        <!-- Doctor Highlights Grid (Clean, Responsive & No Overlap) -->
                        <div class="grid grid-cols-2 gap-3 mt-4">
                            <div class="bg-white/95 backdrop-blur-sm p-3.5 rounded-2xl border border-sand-300 shadow-soft flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-teal-soft text-teal-primary flex items-center justify-center text-lg font-bold flex-shrink-0">
                                    ⏳
                                </div>
                                <div>
                                    <span class="block text-sm sm:text-base font-black text-slate-deep">+{{ $doctorExp }} سنوات</span>
                                    <span class="text-[11px] text-slate-muted font-medium block">خبرة علاج نفسي</span>
                                </div>
                            </div>

                            <div class="bg-white/95 backdrop-blur-sm p-3.5 rounded-2xl border border-sand-300 shadow-soft flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-coral-light text-coral-primary flex items-center justify-center text-lg font-bold flex-shrink-0">
                                    📖
                                </div>
                                <div>
                                    <span class="block text-sm sm:text-base font-black text-slate-deep">{{ count($books) }} مؤلفات</span>
                                    <span class="text-[11px] text-slate-muted font-medium block">إصدارات ورقية</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Doctor Bio & Therapy Modalities (7 cols) -->
                <div class="lg:col-span-7 order-1 lg:order-2 text-right">

                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-teal-soft text-teal-primary font-bold text-xs mb-4 border border-teal-primary/20">
                        <span>👩‍⚕️ نبذة عن المعالجة النفسية</span>
                    </div>

                    <h2 class="text-3xl sm:text-4xl font-black text-teal-dark tracking-tight leading-snug mb-4">
                        {{ $doctorName }}
                        <span class="block text-lg sm:text-xl font-bold text-coral-primary mt-1">
                            {{ $doctorTitle }} - {{ $doctorSpecialty }}
                        </span>
                    </h2>

                    <!-- Bio Paragraphs -->
                    <div class="space-y-3 text-slate-muted text-sm sm:text-base leading-relaxed mb-6 font-medium">
                        <p>
                            🎓 <strong>المؤهل الأكاديمي:</strong> {{ $doctorDegree }}، بخبرة تمتد لأكثر من <strong>{{ $doctorExp }} سنوات</strong> في مجال العلاج النفسي، والدعم الإكلينيكي والاستشارات الفردية والأسرية.
                        </p>
                        @if($doctorBio && $doctorBio !== $doctorDegree)
                        <p class="text-slate-muted text-sm leading-relaxed">
                            {{ $doctorBio }}
                        </p>
                        @endif
                        @if($doctorQuote)
                        <p class="bg-sand-50 p-4 rounded-2xl border border-sand-200 text-slate-deep text-sm italic">
                            {{ $doctorQuote }}
                        </p>
                        @endif
                    </div>

                    <!-- Studied Courses & Modalities (المدارس العلاجية) -->
                    @if(count($modalities) > 0)
                    <div class="mt-8">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-base sm:text-lg font-extrabold text-slate-deep flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-coral-primary"></span>
                                <span>المدارس العلاجية والكورسات المعتمدة:</span>
                            </h4>
                            <span class="text-xs text-teal-primary font-bold">مناهج مبنية على الدليل العلمي</span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
                            @foreach($modalities as $modality)
                            <div class="bg-sand-50 hover:bg-white p-4 rounded-2xl border border-sand-200 hover:border-teal-primary/40 hover:shadow-soft transition-all duration-200 group flex flex-col justify-between">
                                <div>
                                    <div class="w-10 h-10 rounded-xl bg-teal-soft text-teal-primary flex items-center justify-center text-lg font-bold mb-3 group-hover:scale-110 transition-transform">
                                        {{ $modality['icon'] ?? '🧠' }}
                                    </div>
                                    <h5 class="text-sm font-bold text-slate-deep mb-1">{{ $modality['title'] ?? '' }}</h5>
                                    @if(!empty($modality['category']))
                                    <span class="inline-block px-2 py-0.5 rounded-md bg-coral-light text-coral-dark text-[10px] font-semibold mb-2">{{ $modality['category'] }}</span>
                                    @endif
                                    <p class="text-xs text-slate-muted leading-relaxed">
                                        {{ $modality['description'] ?? '' }}
                                    </p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Action Button -->
                    <div class="mt-8 flex flex-wrap items-center gap-4">
                        <a href="#booking"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-teal-primary hover:bg-teal-dark text-white font-bold text-sm shadow-soft hover:shadow-hover hover:-translate-y-0.5 transition-all">
                            <span>احجز استشارتك مع {{ $doctorName }}</span>
                            <svg class="w-4 h-4 rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                        <a href="#books"
                            class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-sand-100 hover:bg-sand-200 border border-sand-300 text-slate-deep font-bold text-sm transition-all">
                            <span>استعرض المؤلفات والكتب 📚</span>
                        </a>
                    </div>

                </div>

            </div>

        </div>
    </section>

    <!-- Published Books Section -->
    <section id="books" class="py-20 bg-sand-50 border-b border-sand-200 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-14">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-coral-light text-coral-primary font-bold text-xs mb-3 border border-coral-soft">
                    <span>📚 إصدارات ومؤلفات ورقية</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-black text-teal-dark tracking-tight">
                    كتب وروايات المعالجة {{ $doctorName }}
                </h2>
                <p class="text-sm sm:text-base text-slate-muted mt-3 leading-relaxed">
                    نشرت الكاتبة والمعالجة النفسية {{ $doctorName }} <strong>{{ count($books) }} مؤلفات</strong> تتناول أعماق النفس البشرية، إدارة العلاقات، والتعافي من المخاوف والخذلان العاطفي.
                </p>
            </div>

            <!-- Books Grid -->
            @if(count($books) > 0)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 sm:gap-10 mb-12">
                @foreach($books as $book)
                @php
                $cover = $book['cover_image'] ?? '';
                if ($cover) {
                if (str_starts_with($cover, 'http://') || str_starts_with($cover, 'https://')) {
                $coverUrl = $cover;
                } elseif (str_starts_with($cover, '/') || str_starts_with($cover, 'images/')) {
                $coverUrl = '/' . ltrim($cover, '/');
                } else {
                $coverUrl = '/storage/' . ltrim($cover, '/');
                }
                } else {
                $defaultCovers = [
                '/images/books/heya-men-howa.jpg',
                '/images/books/phobia-alalaqat.jpg',
                '/images/books/imraah-afsadaha-alhub.jpg',
                ];
                $coverUrl = $defaultCovers[$loop->index % count($defaultCovers)] ?? '/images/books/heya-men-howa.jpg';
                }
                @endphp
                <div class="bg-white rounded-3xl p-6 border border-sand-200 shadow-soft hover:shadow-hover hover:-translate-y-2 transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <!-- Cover Image with 3D aesthetic frame -->
                        <div class="relative mb-6 rounded-2xl overflow-hidden bg-sand-100 p-3 flex items-center justify-center border border-sand-200 shadow-inner">
                            <img src="{{ $coverUrl }}"
                                alt="{{ $book['title'] ?? 'كتاب' }} - {{ $doctorName }}"
                                class="w-full max-h-80 sm:max-h-96 object-contain rounded-xl shadow-md group-hover:scale-105 transition-transform duration-300">
                        </div>

                        <div class="text-right">
                            @if(!empty($book['subtitle']))
                            <span class="text-xs font-bold text-coral-primary block mb-1">{{ $book['subtitle'] }}</span>
                            @endif
                            <h3 class="text-2xl font-black text-slate-deep mb-2">{{ $book['title'] ?? '' }}</h3>
                            <p class="text-xs sm:text-sm text-slate-muted leading-relaxed mb-4">
                                {{ $book['description'] ?? '' }}
                            </p>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-sand-200 flex items-center justify-between text-xs">
                        <span class="font-bold text-teal-dark">{{ $book['publisher'] ?? 'دار ليان للنشر والتوزيع' }}</span>
                        <span class="px-2.5 py-1 rounded-lg bg-sand-100 text-slate-deep font-semibold">{{ $book['availability'] ?? 'متاح ورقي ورقمي' }}</span>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            <!-- Publishing & Availability Info Banner -->
            <div class="bg-gradient-to-r from-teal-dark via-teal-primary to-teal-dark text-white rounded-3xl p-6 sm:p-8 shadow-soft border border-white/10">
                <div class="flex flex-col md:flex-row items-center justify-between gap-6">

                    <div class="flex items-center gap-4 text-right">
                        <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-md flex items-center justify-center text-3xl flex-shrink-0 border border-white/20">
                            📦
                        </div>
                        <div>
                            <h4 class="text-lg sm:text-xl font-bold">أين تجد هذه المؤلفات وكيف يمكنك الحصول عليها؟</h4>
                            <p class="text-xs sm:text-sm text-white/80 mt-1">
                                جميع الإصدارات صادرة عن <strong>دار ليان للنشر والتوزيع</strong>، ومتاحة عبر قنوات التوزيع التالية:
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-center gap-3 text-xs font-bold">
                        <div class="px-4 py-2 rounded-xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center gap-2">
                            <span>🏛️ متوفرة بجميع المكتبات الكبرى</span>
                        </div>
                        <div class="px-4 py-2 rounded-xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center gap-2">
                            <span>📱 متوفرة على تطبيق أبجد (Abjjad)</span>
                        </div>
                        <div class="px-4 py-2 rounded-xl bg-coral-primary text-white shadow flex items-center gap-2">
                            <span>🚚 طلب وتوصيل من صفحة دار ليان</span>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <!-- Services Section with 3-Card Carousel Swap -->
    <section id="services" class="py-20 bg-sand-100 border-b border-sand-200 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12 gap-4">
                <div class="text-right max-w-2xl">
                    <span class="text-xs font-bold text-coral-primary uppercase tracking-wider block mb-2">خدمات العيادة المتخصصة</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-teal-dark">برامج دعم نفسي مصممة خصيصاً لاحتياجاتك</h2>
                    <p class="text-sm text-slate-muted mt-2">نقدم مجموعة متكاملة من الاستشارات الفردية والأسرية وفق أعلى المعايير الطبية المعتمدة.</p>
                </div>

                <!-- Swiper Navigation Arrows -->
                <div class="flex items-center gap-2 self-end sm:self-auto flex-shrink-0">
                    <button type="button"
                        class="services-prev w-10 h-10 rounded-xl bg-white border border-sand-300 text-teal-dark hover:bg-teal-primary hover:text-white shadow-soft flex items-center justify-center transition-all active:scale-95 cursor-pointer disabled:opacity-40"
                        title="السابق">
                        <svg class="w-5 h-5 rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                    <button type="button"
                        class="services-next w-10 h-10 rounded-xl bg-white border border-sand-300 text-teal-dark hover:bg-teal-primary hover:text-white shadow-soft flex items-center justify-center transition-all active:scale-95 cursor-pointer disabled:opacity-40"
                        title="التالي">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Swiper Carousel -->
            <div class="swiper services-swiper !overflow-visible">
                <div class="swiper-wrapper">
                    @php
                    $emojis = ['🧠', '🤝', '🌱', '🌟', '💎', '🕊️', '🌿', '🩺'];
                    $displayPlans = (isset($plans) && $plans->count() > 0) ? $plans : \App\Models\SessionPlan::where('is_active', true)->orderBy('sort_order')->get();
                    @endphp

                    @forelse($displayPlans as $index => $plan)
                    @php
                    $emoji = $emojis[$index % count($emojis)];
                    $isPopular = $plan->is_featured;
                    @endphp
                    <div class="swiper-slide !h-auto">
                        <div class="bg-white rounded-3xl p-7 {{ $isPopular ? 'border-2 border-coral-primary/40' : 'border border-sand-200' }} shadow-soft hover:shadow-hover hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between h-full relative overflow-hidden">

                            @if($isPopular)
                            <span class="absolute top-4 left-4 px-2.5 py-0.5 rounded-full bg-coral-primary text-white text-[10px] font-extrabold">الأكثر طلباً</span>
                            @endif

                            <div>
                                <div class="w-14 h-14 rounded-2xl {{ $isPopular ? 'bg-coral-light text-coral-primary' : 'bg-teal-soft text-teal-primary' }} flex items-center justify-center mb-5 text-2xl shadow-inner">
                                    {{ $emoji }}
                                </div>
                                <div class="flex items-center justify-between mb-2">
                                    <h3 class="text-xl font-bold text-slate-deep">{{ $plan->name }}</h3>
                                    <span class="px-2.5 py-0.5 rounded-full {{ $isPopular ? 'bg-coral-light text-coral-dark' : 'bg-teal-soft text-teal-dark' }} text-[11px] font-bold">{{ $plan->duration_minutes }} دقيقة</span>
                                </div>
                                <p class="text-xs sm:text-sm text-slate-muted leading-relaxed mt-2">
                                    {{ $plan->description ?? 'جلسات متخصصة للتعامل مع التحديات والضغوط النفسية وتطوير مهارات إدارة الحياة واستعادة التوازن.' }}
                                </p>
                            </div>

                            <div class="mt-6 pt-4 border-t border-sand-200 flex items-center justify-between">
                                <span class="text-sm font-extrabold text-teal-primary">{{ number_format($plan->price) }} ج.م</span>
                                <a href="#booking" class="text-xs font-bold text-coral-primary hover:text-coral-dark flex items-center gap-1">
                                    <span>احجز هذه الجلسة</span>
                                    <svg class="w-3.5 h-3.5 rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="swiper-slide">
                        <div class="text-center py-8 text-slate-muted">لا توجد خطط</div>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Hint for swipe on mobile -->
            <div class="flex items-center justify-center gap-1.5 text-xs text-slate-muted mt-6 md:hidden">
                <span>👈</span>
                <span>اسحب للتنقل بين الجلسات</span>
                <span>👉</span>
            </div>

        </div>
    </section>

    <!-- Interactive Livewire Booking Component Section -->
    <section id="booking" class="py-16 sm:py-24 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center max-w-2xl mx-auto mb-10">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-coral-light text-coral-primary font-bold text-xs mb-3 border border-coral-soft">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2l2.6 6.3 6.8.5-5.2 4.4 1.6 6.7-5.8-3.6-5.8 3.6 1.6-6.7-5.2-4.4 6.8-.5L12 2z" />
                    </svg>
                    <span>الحجز الإلكتروني الفوري</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-teal-dark">احجز موعد جلستك بخطوات بسيطة</h2>
                <p class="text-sm text-slate-muted mt-2">اختر اليوم والموعد المناسب لجدولك، وسنقوم بالتواصل معك لتأكيد الحجز فوراً.</p>
            </div>

            <!-- Embedded Livewire Booking Component -->
            <livewire:booking-component />

        </div>
    </section>

    <!-- Doctor Profile & Values Section -->
    <section id="about" class="py-20 bg-white border-y border-sand-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

                <!-- Left Details (7 cols) -->
                <div class="lg:col-span-7">
                    <span class="text-xs font-bold text-coral-primary uppercase tracking-wider block mb-2">عن العيادة والرؤية العلاجية</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-teal-dark mb-4">
                        بيئة دافئة تحتضنك.. بعيداً عن صخب الحياة وأجواء المستشفيات
                    </h2>
                    <p class="text-sm sm:text-base text-slate-muted leading-relaxed mb-6 font-medium">
                        تأسست عيادة ثيرابي كير لتكون ملاذاً هادئاً لكل من يبحث عن التوازن والراحة النفسية. نؤمن بأن كل إنسان يستحق مساحة آمنة يستمع فيها إليه دون أحكام مسبقة، وبمنهجية علاجية قائمة على أحدث الدراسات الطبية في العلاج السلوكي المعرفي والدعم النفسي الشامل.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm text-slate-deep">
                        <div class="flex items-center gap-3 p-3.5 rounded-2xl bg-sand-50 border border-sand-200">
                            <span class="w-8 h-8 rounded-xl bg-teal-soft text-teal-primary flex items-center justify-center font-bold flex-shrink-0">🔒</span>
                            <div>
                                <span class="font-bold block">سرية طبية مطلقة</span>
                                <span class="text-slate-muted text-[11px]">ميثاق مهني صارم لحماية خصوصيتك</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-3.5 rounded-2xl bg-sand-50 border border-sand-200">
                            <span class="w-8 h-8 rounded-xl bg-coral-light text-coral-primary flex items-center justify-center font-bold flex-shrink-0">🌊</span>
                            <div>
                                <span class="font-bold block">أجواء باعثة على الهدوء</span>
                                <span class="text-slate-muted text-[11px]">تصميم مريح يقلل من حدة التوتر</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-3.5 rounded-2xl bg-sand-50 border border-sand-200">
                            <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold flex-shrink-0">📋</span>
                            <div>
                                <span class="font-bold block">خطة علاجية مخصصة</span>
                                <span class="text-slate-muted text-[11px]">برنامج فردي يناسب ظروفك واحتياجاتك</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-3.5 rounded-2xl bg-sand-50 border border-sand-200">
                            <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold flex-shrink-0">💬</span>
                            <div>
                                <span class="font-bold block">متابعة مستمرة</span>
                                <span class="text-slate-muted text-[11px]">تواصل ودعم بين الجلسات العلاجية</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Card / Clinic Atmosphere & Safety (5 cols) -->
                <div class="lg:col-span-5">
                    <div class="bg-gradient-to-br from-sand-100 to-sand-200 rounded-3xl p-8 border border-sand-300 shadow-soft text-center relative overflow-hidden">

                        <div class="w-20 h-20 mx-auto mb-4 rounded-3xl bg-teal-primary text-white flex items-center justify-center text-3xl shadow-md border-4 border-white">
                            🌿
                        </div>

                        <h3 class="text-xl font-bold text-slate-deep">رعايتك النفسية في أيدٍ أمينة</h3>
                        <p class="text-xs text-teal-dark font-bold mt-1">خصوصية تامة واحترافية وفق الميثاق الطبي</p>

                        <p class="text-xs text-slate-muted leading-relaxed mt-4 bg-white/70 p-4 rounded-2xl border border-sand-300">
                            "هدفنا الأول ليس فقط الاستماع، بل تزويدك بأدوات وتكنيكات عملية وتدريبات نفسية تعينك على مواجهة تحديات الحياة بثقة وطمأنينة."
                        </p>

                        <div class="mt-6 pt-4 border-t border-sand-300 grid grid-cols-3 gap-2 text-center text-xs text-slate-muted">
                            <div class="bg-white/60 p-2 rounded-xl">
                                <span class="font-extrabold text-sm text-teal-primary block">100%</span>
                                <span class="text-[11px]">سرية بياناتك</span>
                            </div>
                            <div class="bg-white/60 p-2 rounded-xl">
                                <span class="font-extrabold text-sm text-coral-primary block">مرونة</span>
                                <span class="text-[11px]">في المواعيد</span>
                            </div>
                            <div class="bg-white/60 p-2 rounded-xl">
                                <span class="font-extrabold text-sm text-teal-dark block">متابعة</span>
                                <span class="text-[11px]">بين الجلسات</span>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="py-20 bg-sand-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs font-bold text-coral-primary uppercase tracking-wider block mb-2">تجارب حقيقية</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-teal-dark">كلمات من قلوب استعادت طمأنينتها</h2>
                <p class="text-sm text-slate-muted mt-2">نعتز بثقة مراجعينا ونسعد دائماً بكوننا جزءاً من رحلة تعافيهم.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-white rounded-3xl p-6 border border-sand-200 shadow-soft">
                    <div class="flex items-center text-amber-400 text-sm mb-3">★★★★★</div>
                    <p class="text-xs sm:text-sm text-slate-deep leading-relaxed mb-4">
                        "كنت أعاني من نوبات هلع مستمرة أثرت على عملي وحياتي، بفضل الجلسات والمتابعة الدقيقة تعلمت كيف أتعامل مع القلق وأستعيد التحكم في حياتي. ممتنة جداً."
                    </p>
                    <div class="pt-3 border-t border-sand-200 flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-teal-soft text-teal-dark font-bold text-xs flex items-center justify-center">م.ع</div>
                        <span class="text-xs font-bold text-slate-deep">مراجعة - جلسات فردية</span>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-6 border border-sand-200 shadow-soft">
                    <div class="flex items-center text-amber-400 text-sm mb-3">★★★★★</div>
                    <p class="text-xs sm:text-sm text-slate-deep leading-relaxed mb-4">
                        "استشارات العلاقات غيرت طريقة تواصلنا تماماً. المكان مريح جداً ويعطي إحساساً بالأمان والسرية من أول دقيقة تدخل فيها العيادة."
                    </p>
                    <div class="pt-3 border-t border-sand-200 flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-coral-light text-coral-primary font-bold text-xs flex items-center justify-center">ك.س</div>
                        <span class="text-xs font-bold text-slate-deep">مراجع - استشارة زوجية</span>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-6 border border-sand-200 shadow-soft">
                    <div class="flex items-center text-amber-400 text-sm mb-3">★★★★★</div>
                    <p class="text-xs sm:text-sm text-slate-deep leading-relaxed mb-4">
                        "التعامل قمة في الاحترافية والإنسانية، وميزة حجز المواعيد واختيار الوقت المناسب أونلاين سهلت عليّ الالتزام بالمواعيد بدون أي تعقيد."
                    </p>
                    <div class="pt-3 border-t border-sand-200 flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-amber-100 text-amber-800 font-bold text-xs flex items-center justify-center">ن.أ</div>
                        <span class="text-xs font-bold text-slate-deep">مراجع - دعم نفسي وتطوير ذات</span>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="py-20 bg-white border-t border-sand-200">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center mb-12">
                <span class="text-xs font-bold text-coral-primary uppercase tracking-wider block mb-2">إجابات واضحة</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-teal-dark">الأسئلة الأكثر شيوعاً</h2>
            </div>

            <div class="space-y-4">

                <details class="group bg-sand-50 rounded-2xl p-5 border border-sand-200 transition-all [&_summary::-webkit-details-marker]:hidden">
                    <summary class="flex items-center justify-between font-bold text-sm sm:text-base text-slate-deep cursor-pointer">
                        <span>ماذا يحدث في الجلسة الأولى (الاستشارة الأولية)؟</span>
                        <span class="text-teal-primary transition group-open:rotate-180">▼</span>
                    </summary>
                    <p class="text-xs sm:text-sm text-slate-muted mt-3 leading-relaxed border-t border-sand-200 pt-3">
                        الجلسة الأولى مخصصة للتعارف والاستماع لشكواك وأهدافك العلاجية في بيئة آمنة تماماً. نقوم بتقييم الحالة ووضع خطة مبدئية مشتركة لعدد الجلسات والأسلوب العلاجي الأنسب لك.
                    </p>
                </details>

                <details class="group bg-sand-50 rounded-2xl p-5 border border-sand-200 transition-all [&_summary::-webkit-details-marker]:hidden">
                    <summary class="flex items-center justify-between font-bold text-sm sm:text-base text-slate-deep cursor-pointer">
                        <span>كيف تضمنون سرية بياناتي والمحادثات؟</span>
                        <span class="text-teal-primary transition group-open:rotate-180">▼</span>
                    </summary>
                    <p class="text-xs sm:text-sm text-slate-muted mt-3 leading-relaxed border-t border-sand-200 pt-3">
                        نلتزم بأعلى معايير السرية الطبية وقسم المهنة. لا يتم تداول أي بيانات أو تفاصيل خاصة بجلستك مع أي طرف ثالث على الإطلاق، وتظل كافة السجلات مشفرة ومحمية بالكامل.
                    </p>
                </details>

                <details class="group bg-sand-50 rounded-2xl p-5 border border-sand-200 transition-all [&_summary::-webkit-details-marker]:hidden">
                    <summary class="flex items-center justify-between font-bold text-sm sm:text-base text-slate-deep cursor-pointer">
                        <span>ما هي طرق الدفع المتاحة بعد الجلسة؟</span>
                        <span class="text-teal-primary transition group-open:rotate-180">▼</span>
                    </summary>
                    <p class="text-xs sm:text-sm text-slate-muted mt-3 leading-relaxed border-t border-sand-200 pt-3">
                        يتم الدفع في العيادة بعد انتهاء الجلسة، ونوفر خيارات دفع متعددة تشمل: الدفع النقدي (Cash)، محافظ الهاتف (فودافون كاش)، إنستاباي (InstaPay)، والبطاقات البنكية.
                    </p>
                </details>

                <details class="group bg-sand-50 rounded-2xl p-5 border border-sand-200 transition-all [&_summary::-webkit-details-marker]:hidden">
                    <summary class="flex items-center justify-between font-bold text-sm sm:text-base text-slate-deep cursor-pointer">
                        <span>هل يمكنني تعديل أو إلغاء موعدي؟</span>
                        <span class="text-teal-primary transition group-open:rotate-180">▼</span>
                    </summary>
                    <p class="text-xs sm:text-sm text-slate-muted mt-3 leading-relaxed border-t border-sand-200 pt-3">
                        نعم بكل سهولة، يمكنك التواصل معنا هاتفياً أو عبر واتساب قبل موعد الجلسة بـ 24 ساعة على الأقل لإعادة جدولة الموعد في أي وقت آخر يناسبك.
                    </p>
                </details>

            </div>

        </div>
    </section>

    <!-- Bottom Call-To-Action Banner -->
    <section class="py-16 bg-gradient-to-l from-teal-dark via-teal-primary to-teal-dark text-white text-center relative overflow-hidden">
        <div class="max-w-4xl mx-auto px-4 relative z-10">
            <h2 class="text-2xl sm:text-4xl font-extrabold mb-4 leading-tight">
                ابدأ أولى خطواتك نحو السكينة وراحة البال اليوم 🌊
            </h2>
            <p class="text-white/80 text-sm max-w-xl mx-auto mb-8">
                فريقنا المتخصص في انتظارك لتقديم أفضل درجات الرعاية والدعم في مساحتك الآمنة.
            </p>
            <a href="#booking"
                class="inline-flex items-center gap-2 px-8 py-4 rounded-2xl bg-coral-primary hover:bg-coral-dark text-white font-extrabold text-sm sm:text-base shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-200">
                <span>احجز جلستك الآن</span>
                <svg class="w-4 h-4 rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </a>
        </div>
    </section>

</div>
@endsection