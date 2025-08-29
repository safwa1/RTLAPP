<!-- Navbar -->
<header class="sticky top-0 z-50 bg-transparent" id="navbar">
    <nav class="mx-auto container px-4 sm:px-6 lg:px-8" aria-label="القائمة الرئيسية">
        <div class="flex h-16 items-center justify-between">
            <!-- Brand -->
            <div class="flex items-center">
                <a href="<?php echo route('sahm.index'); ?>" class="flex items-center gap-3 text-gray-800 hover:text-brand-gold">
                    <img src="<?php echo asset('assets/sahm-logo.svg'); ?>" alt="سهم القابضة" class="h-8 w-auto">
                    <span class="text-base sm:text-lg font-semibold">سهم القابضة</span>
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center gap-6 text-sm">
                <a href="<?php echo route('sahm.index'); ?>#home" class="text-gray-700 hover:text-brand-gold-light font-semibold transition">الرئيسية</a>
                <a href="<?php echo route('sahm.index'); ?>#about" class="text-gray-700 hover:text-brand-gold-light font-semibold transition">عن الشركة</a>
                <a href="<?php echo route('sahm.index'); ?>#services" class="text-gray-700 hover:text-brand-gold-light font-semibold transition">خدماتنا</a>
                <a href="<?php echo route('sahm.index'); ?>#vision" class="text-gray-700 hover:text-brand-gold-light font-semibold transition">رؤيتنا</a>
                <a href="<?php echo route('sahm.index'); ?>#companies" class="text-gray-700 hover:text-brand-gold-light font-semibold transition">شركاتنا</a>
                <a href="<?php echo route('sahm.index'); ?>#contact" class="text-gray-700 hover:text-brand-gold-light font-semibold transition">اتصل بنا</a>
            </div>

            <button onclick="window.open('https://wa.me/966558555229', '_blank');"
                    class="hidden md:inline-flex items-center justify-center rounded-full gap-2 whitespace-nowrap text-sm transition-all bg-brand-gold hover:bg-brand-amber text-white px-6 py-3 font-semibold button-l">
                <i class="fab fa-whatsapp text-lg"></i>
                ابدأ رحلتك الاستثمارية
            </button>

            <!-- Mobile Toggle -->
            <div class="md:hidden">
                <button id="mobile-menu-button" type="button" aria-controls="mobile-menu" aria-expanded="false"
                        class="p-2 rounded-md text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-transparent transition-transform duration-300">
                    <span class="sr-only">فتح القائمة</span>
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
            </div>
        </div>
    </nav>
    
    <!-- Mobile Menu -->
    <div id="mobile-menu"
         class="md:hidden overflow-hidden border-t border-gray-200 transform origin-top transition-all duration-300 ease-out max-h-0 opacity-0 scale-y-95 invisible pointer-events-none"
         role="region" aria-label="قائمة الجوال">
        <div class="px-4 py-3 space-y-2 bg-white/30 backdrop-blur">
            <a href="<?php echo route('sahm.index'); ?>#home" class="block font-semibold px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">الرئيسية</a>
            <a href="<?php echo route('sahm.index'); ?>#about" class="block font-semibold px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">عن الشركة</a>
            <a href="<?php echo route('sahm.index'); ?>#services" class="block font-semibold px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">خدماتنا</a>
            <a href="<?php echo route('sahm.index'); ?>#vision" class="block font-semibold px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">رؤيتنا</a>
            <a href="<?php echo route('sahm.index'); ?>#companies" class="block font-semibold px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">شركاتنا</a>
            <a href="<?php echo route('sahm.index'); ?>#contact" class="block font-semibold px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100">اتصل بنا</a>
            <button onclick="window.open('https://wa.me/966558555229', '_blank');"
                    class="flex w-full items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm transition-all bg-brand-gold hover:bg-brand-amber text-white px-4 py-3 font-semibold">
                <i class="fab fa-whatsapp text-lg"></i>
                ابدأ رحلتك الاستثمارية
            </button>
        </div>
    </div>
</header>
