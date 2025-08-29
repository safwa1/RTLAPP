<!-- Footer -->
<footer class="bg-gradient-to-r from-gray-900 to-gray-800 text-white py-16">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Company Info -->
            <div class="md:col-span-2">
                <div class="flex items-center gap-3 mb-6">
                    <img src="<?php echo asset('assets/sahm-logo.svg'); ?>" alt="سهم القابضة" class="h-10 w-auto">
                    <h3 class="text-xl font-bold">شركة سهم القابضة التجارية</h3>
                </div>
                <p class="text-gray-300 mb-6 leading-relaxed">
                    شركة استثمارية سعودية رائدة برأس مال قدره 200 مليون ريال سعودي، وتقدر قيمتها السوقية بـ 2 مليار ريال، 
                    متخصصة في إدارة وتنمية قطاعات متعددة تشمل المقاولات والتوريد والتجارة والعقار والخدمات التقنية.
                </p>
                <div class="flex gap-4">
                    <a href="https://wa.me/966558555229" target="_blank" class="text-brand-gold hover:text-brand-gold-light transition">
                        <i class="fab fa-whatsapp text-2xl"></i>
                    </a>
                    <a href="#" class="text-brand-gold hover:text-brand-gold-light transition">
                        <i class="fab fa-twitter text-2xl"></i>
                    </a>
                    <a href="#" class="text-brand-gold hover:text-brand-gold-light transition">
                        <i class="fab fa-linkedin text-2xl"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-lg font-semibold mb-6">روابط سريعة</h4>
                <ul class="space-y-3">
                    <li><a href="<?php echo route('sahm.index'); ?>#about" class="text-gray-300 hover:text-brand-gold transition">عن الشركة</a></li>
                    <li><a href="<?php echo route('sahm.index'); ?>#services" class="text-gray-300 hover:text-brand-gold transition">خدماتنا</a></li>
                    <li><a href="<?php echo route('sahm.index'); ?>#vision" class="text-gray-300 hover:text-brand-gold transition">رؤيتنا</a></li>
                    <li><a href="<?php echo route('shahm.index'); ?>" class="text-gray-300 hover:text-brand-gold transition">شهم المالية</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h4 class="text-lg font-semibold mb-6">معلومات التواصل</h4>
                <div class="space-y-3 text-gray-300">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-map-marker-alt text-brand-gold"></i>
                        <span>جدة - شارع خالد بن الوليد - مركز الأعمال المتطورة</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fas fa-phone text-brand-gold"></i>
                        <span>٠٥٦٣٩٢٩٦٥٩</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fas fa-phone text-brand-gold"></i>
                        <span>٠٥٥٦٩٤٣٦٩٥</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="border-t border-gray-700 mt-12 pt-8 text-center text-gray-300">
            <p>&copy; <?php echo date('Y'); ?> شركة سهم القابضة التجارية. جميع الحقوق محفوظة.</p>
        </div>
    </div>
</footer>
