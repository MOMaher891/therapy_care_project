<!DOCTYPE html>
<html lang="ar" dir="rtl" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'حجز موعد استشارة نفسية - عيادة ثيرابي كير' }}</title>
    
    <!-- Meta Tags for SEO -->
    <meta name="description" content="احجز موعد استشارتك النفسية والزوجية في بيئة آمنة وهادئة مستوحاة من سكينة البحر والرمال مع نخبة من الأطباء والمتخصصين النفسيين.">
    <meta name="theme-color" content="#3B7A75">

    <!-- Favicon Starfish Icon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23E07A5F'><path d='M12 2l2.6 6.3 6.8.5-5.2 4.4 1.6 6.7-5.8-3.6-5.8 3.6 1.6-6.7-5.2-4.4 6.8-.5L12 2z'/></svg>">

    <!-- Google Fonts: Tajawal & Alexandria -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@400;600;700;800&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    
    @livewireStyles
</head>
<body class="bg-sand text-slate-deep antialiased min-h-screen font-sans">

    {{ $slot ?? '' }}
    @yield('content')

    @livewireScripts

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (document.querySelector('.services-swiper')) {
                new Swiper('.services-swiper', {
                    slidesPerView: 1,
                    spaceBetween: 24,
                    grabCursor: true,
                    navigation: {
                        nextEl: '.services-next',
                        prevEl: '.services-prev',
                    },
                    breakpoints: {
                        640: {
                            slidesPerView: 2,
                            spaceBetween: 24,
                        },
                        1024: {
                            slidesPerView: 3,
                            spaceBetween: 24,
                        },
                    },
                });
            }

            if (document.querySelector('.books-swiper')) {
                new Swiper('.books-swiper', {
                    slidesPerView: 1,
                    spaceBetween: 24,
                    grabCursor: true,
                    navigation: {
                        nextEl: '.books-next',
                        prevEl: '.books-prev',
                    },
                    pagination: {
                        el: '.books-pagination',
                        clickable: true,
                    },
                    breakpoints: {
                        640: {
                            slidesPerView: 2,
                            spaceBetween: 24,
                        },
                        1024: {
                            slidesPerView: 3,
                            spaceBetween: 28,
                        },
                    },
                });
            }
        });
    </script>
</body>
</html>
