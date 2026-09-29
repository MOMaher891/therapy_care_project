<div 
    x-data="{
        theme: 'light',
        isHovered: false,
        init() {
            // Read initial theme from localStorage or document
            this.theme = localStorage.getItem('theme') || (document.documentElement.classList.contains('dark') ? 'dark' : 'light');
            this.syncTheme(this.theme, false);

            // Listen for any theme changes dispatched in window
            window.addEventListener('theme-changed', (e) => {
                this.theme = e.detail;
            });
        },
        toggleTheme() {
            const nextTheme = this.theme === 'dark' ? 'light' : 'dark';
            this.theme = nextTheme;
            this.syncTheme(nextTheme, true);
        },
        syncTheme(t, dispatch) {
            localStorage.setItem('theme', t);
            if (t === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }

            if (window.Alpine && window.Alpine.store && window.Alpine.store('theme')) {
                window.Alpine.store('theme', t);
            }

            if (dispatch) {
                window.dispatchEvent(new CustomEvent('theme-changed', { detail: t }));
            }
        }
    }"
    class="therapy-theme-toggle-container"
>
    <!-- Modern Luxury Dark/Light Mode Pill Button -->
    <button
        type="button"
        @click="toggleTheme()"
        @mouseenter="isHovered = true"
        @mouseleave="isHovered = false"
        :title="theme === 'dark' ? 'تفعيل الوضع الفاتح (Light Mode)' : 'تفعيل الوضع الليلي الحديث (Dark Mode)'"
        aria-label="تبديل المظهر الليلي والفاتح"
        class="therapy-nav-theme-btn"
    >
        <!-- Icon Container with 3D Rotation Animation -->
        <span class="therapy-theme-icon-box">
            <!-- Moon SVG (for Dark Mode active) -->
            <svg x-show="theme === 'dark'" 
                 class="theme-svg moon-svg" 
                 xmlns="http://www.w3.org/2000/svg" 
                 viewBox="0 0 24 24" 
                 fill="currentColor"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="opacity-0 rotate-90 scale-50"
                 x-transition:enter-end="opacity-100 rotate-0 scale-100"
            >
                <path fill-rule="evenodd" d="M9.528 1.718a.75.75 0 01.162.819A8.97 8.97 0 009 6a9 9 0 009 9 8.97 8.97 0 003.463-.69.75.75 0 01.981.98 10.503 10.503 0 01-9.694 6.46c-5.799 0-10.5-4.701-10.5-10.5 0-4.368 2.667-8.112 6.46-9.694a.75.75 0 01.818.162z" clip-rule="evenodd" />
            </svg>

            <!-- Sun SVG (for Light Mode active) -->
            <svg x-show="theme !== 'dark'" 
                 class="theme-svg sun-svg" 
                 xmlns="http://www.w3.org/2000/svg" 
                 viewBox="0 0 24 24" 
                 fill="currentColor"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="opacity-0 -rotate-90 scale-50"
                 x-transition:enter-end="opacity-100 rotate-0 scale-100"
            >
                <path d="M12 2.25a.75.75 0 01.75.75v2.25a.75.75 0 01-1.5 0V3a.75.75 0 01.75-.75zM7.5 12a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM18.894 6.166a.75.75 0 00-1.06-1.06l-1.591 1.59a.75.75 0 101.06 1.061l1.591-1.59zM21.75 12a.75.75 0 01-.75.75h-2.25a.75.75 0 010-1.5H21a.75.75 0 01.75.75zM17.834 18.894a.75.75 0 001.06-1.06l-1.59-1.591a.75.75 0 10-1.061 1.06l1.59 1.591zM12 18a.75.75 0 01.75.75V21a.75.75 0 01-1.5 0v-2.25A.75.75 0 0112 18zM7.758 17.303a.75.75 0 00-1.061-1.06l-1.591 1.59a.75.75 0 001.06 1.061l1.591-1.59zM6 12a.75.75 0 01-.75.75H3a.75.75 0 010-1.5h2.25A.75.75 0 016 12zM6.697 7.757a.75.75 0 001.06-1.06l-1.59-1.591a.75.75 0 00-1.061 1.06l1.59 1.591z" />
            </svg>
        </span>

        <!-- Theme Status Text Indicator -->
        <span class="therapy-theme-text" x-text="theme === 'dark' ? 'الوضع الليلي' : 'الوضع النهاري'"></span>

        <!-- Ambient Indicator Dot -->
        <span class="therapy-theme-indicator-dot" :class="theme === 'dark' ? 'is-dark' : 'is-light'"></span>
    </button>
</div>
