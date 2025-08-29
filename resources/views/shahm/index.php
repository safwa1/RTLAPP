<?php
$title = 'شهم الوطنية للحلول المالية - قوتك المالية في جيبك';
$description = 'شركة شهم الوطنية للحلول المالية - محفظة رقمية سعودية ذكية وآمنة، نقدم حلول مالية مبتكرة تدعم الخصوصية والشمول المالي';

ob_start();
?>
<!-- Shahm Navbar Override -->
<style>
.shahm-navbar {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
</style>

<!-- Hero Section -->
<section id="home" class="py-24 md:py-0 shahm-navbar">
    <div class="container md:min-h-screen mx-auto px-6 flex flex-col items-center justify-center gap-12 text-white">
        <div class="text-center flex flex-col items-center justify-center">
            <img src="<?php echo asset('assets/shahm-logo.svg'); ?>" alt="شهم المالية" class="h-20 w-auto mb-6">
            <h1 class="font-heading text-4xl md:text-6xl mb-4 leading-tight">
                شهم الوطنية للحلول المالية
            </h1>
            <h3 class="font-sans text-xl md:text-3xl mb-6 text-yellow-300">
                "قوتك المالية في جيبك"
            </h3>
            <p class="text-lg md:text-xl max-w-2xl text-center mb-8 text-blue-100">
                شركة سعودية متخصصة في تقديم حلول مالية رقمية ذكية، آمنة، ومريحة. نسعى لإنشاء نظام مالي سعودي متكامل 
                يحترم خصوصية المستخدم ويمنحه حرية مالية حقيقية.
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
                <button onclick="window.open('https://wa.me/966563929659', '_blank');" 
                        class="bg-yellow-500 hover:bg-yellow-400 text-purple-900 px-8 py-4 rounded-full font-semibold button-l">
                    <i class="fab fa-whatsapp ml-2"></i>
                    ابدأ مع شهم الآن
                </button>
                <a href="#about" class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-purple-700 px-8 py-4 rounded-full font-semibold transition">
                    اكتشف المزيد
                </a>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-20">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-brand-brown mb-6">من نحن</h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="card1 p-8">
                <h3 class="text-2xl font-bold text-brand-brown mb-6">شركة شهم الوطنية للحلول المالية</h3>
                <p class="text-gray-700 leading-relaxed mb-6">
                    شركة سعودية متخصصة في تقديم حلول مالية رقمية ذكية، آمنة، ومريحة. نسعى لإنشاء نظام مالي سعودي متكامل 
                    يحترم خصوصية المستخدم ويمنحه حرية مالية حقيقية.
                </p>
                <p class="text-gray-700 leading-relaxed mb-6">
                    "شهم الوطنية" ليست مجرد وسيلة دفع، بل هي تجربة موثوقة تدمج بين الأمان والسهولة، 
                    وتعمل وفق تعاليم الشريعة الإسلامية.
                </p>
                
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-check-circle text-brand-gold"></i>
                        <span class="text-gray-700">فتح حساب رقمي في دقائق باستخدام النفاذ الوطني</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fas fa-check-circle text-brand-gold"></i>
                        <span class="text-gray-700">إصدار بطاقات مدى وفيزا وماستركارد الرقمية فورياً</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fas fa-check-circle text-brand-gold"></i>
                        <span class="text-gray-700">دعم Apple Pay و QR Code للمدفوعات السريعة</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fas fa-check-circle text-brand-gold"></i>
                        <span class="text-gray-700">تحويلات محلية ودولية آمنة وسريعة</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6">
                <div class="text-center p-6 bg-gradient-to-br from-purple-600 to-blue-600 text-white rounded-2xl">
                    <i class="fas fa-eye text-4xl mb-4"></i>
                    <h4 class="text-xl font-bold mb-3">رؤيتنا</h4>
                    <p class="text-sm">
                        أن نكون الخيار الأول للدفع الرقمي في المملكة والعالم العربي، من خلال حلول مبتكرة وخصوصية مالية لا تضاهى
                    </p>
                </div>
                <div class="text-center p-6 bg-gradient-to-br from-green-500 to-teal-600 text-white rounded-2xl">
                    <i class="fas fa-bullseye text-4xl mb-4"></i>
                    <h4 class="text-xl font-bold mb-3">رسالتنا</h4>
                    <p class="text-sm">
                        تمكين الأفراد والأعمال من إدارة أموالهم بذكاء وسرعة وأمان عبر منصة سعودية مرنة ومتكاملة تراعي الخصوصية وتدعم جميع أنماط الاستخدام
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section id="services" class="py-20 bgm">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-brand-brown mb-6">خدماتنا الأساسية</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                نقدم مجموعة شاملة من الخدمات المالية الرقمية المبتكرة
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="qiamna-card p-8 hover:scale-105 transition-transform duration-300">
                <i class="fas fa-user-plus text-purple-600 text-4xl mb-6"></i>
                <h3 class="text-xl font-bold text-brand-brown mb-4">حسابات رقمية فورية</h3>
                <p class="text-gray-700 mb-4">
                    فتح حساب رقمي في دقائق باستخدام النفاذ الوطني مع إجراءات مبسطة وآمنة.
                </p>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li>• تسجيل سريع ومباشر</li>
                    <li>• تحقق من الهوية فوري</li>
                    <li>• واجهة سهلة الاستخدام</li>
                </ul>
            </div>

            <div class="qiamna-card p-8 hover:scale-105 transition-transform duration-300">
                <i class="fas fa-credit-card text-purple-600 text-4xl mb-6"></i>
                <h3 class="text-xl font-bold text-brand-brown mb-4">بطاقات متنوعة</h3>
                <p class="text-gray-700 mb-4">
                    إصدار بطاقات مدى وفيزا وماستركارد الرقمية بشكل فوري للاستخدام عبر الإنترنت.
                </p>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li>• بطاقات مدى محلية</li>
                    <li>• فيزا وماستركارد دولية</li>
                    <li>• إصدار فوري ورقمي</li>
                </ul>
            </div>

            <div class="qiamna-card p-8 hover:scale-105 transition-transform duration-300">
                <i class="fas fa-qrcode text-purple-600 text-4xl mb-6"></i>
                <h3 class="text-xl font-bold text-brand-brown mb-4">مدفوعات سريعة</h3>
                <p class="text-gray-700 mb-4">
                    ادفع مشترياتك بسهولة باستخدام رمز الاستجابة السريعة (QR) أو عبر خدمة Apple Pay.
                </p>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li>• دفع بـ QR Code</li>
                    <li>• دعم Apple Pay</li>
                    <li>• مدفوعات لاتلامسية</li>
                </ul>
            </div>

            <div class="qiamna-card p-8 hover:scale-105 transition-transform duration-300">
                <i class="fas fa-exchange-alt text-purple-600 text-4xl mb-6"></i>
                <h3 class="text-xl font-bold text-brand-brown mb-4">تحويلات آمنة</h3>
                <p class="text-gray-700 mb-4">
                    تنفيذ التحويلات المالية المحلية والدولية بسرعة وأمان عالي.
                </p>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li>• تحويلات محلية فورية</li>
                    <li>• تحويلات دولية سريعة</li>
                    <li>• رسوم تنافسية</li>
                </ul>
            </div>

            <div class="qiamna-card p-8 hover:scale-105 transition-transform duration-300">
                <i class="fas fa-piggy-bank text-purple-600 text-4xl mb-6"></i>
                <h3 class="text-xl font-bold text-brand-brown mb-4">حسابات ادخارية</h3>
                <p class="text-gray-700 mb-4">
                    توفير حساب توفير ذكي مع عوائد رمزية للمستخدمين.
                </p>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li>• عوائد تنافسية</li>
                    <li>• سحب مرن</li>
                    <li>• تتبع الأهداف المالية</li>
                </ul>
            </div>

            <div class="qiamna-card p-8 hover:scale-105 transition-transform duration-300">
                <i class="fas fa-hand-holding-heart text-purple-600 text-4xl mb-6"></i>
                <h3 class="text-xl font-bold text-brand-brown mb-4">تبرعات موثوقة</h3>
                <p class="text-gray-700 mb-4">
                    إمكانية التبرع بسهولة عبر منصات خيرية موثوقة.
                </p>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li>• منصات خيرية معتمدة</li>
                    <li>• تبرعات شفافة</li>
                    <li>• تقارير دورية</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-20">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-brand-brown mb-6">ما يميز محفظة "شهم الوطنية"؟</h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <div class="space-y-8">
                <div class="shahm-card p-6 flex items-start gap-4">
                    <div class="bg-purple-600 p-3 rounded-full flex-shrink-0">
                        <i class="fas fa-user-graduate text-white"></i>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold text-brand-brown mb-2">بطاقات مخصصة</h4>
                        <p class="text-gray-700">
                            نقدم بطاقات مصممة خصيصًا لتلبية احتياجات فئات متنوعة مثل الطلاب، المسافرين، والمستقلين (الفريلانسرز).
                        </p>
                    </div>
                </div>

                <div class="shahm-card p-6 flex items-start gap-4">
                    <div class="bg-purple-600 p-3 rounded-full flex-shrink-0">
                        <i class="fas fa-brain text-white"></i>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold text-brand-brown mb-2">تحليل مالي بالذكاء الاصطناعي</h4>
                        <p class="text-gray-700">
                            احصل على اقتراحات ذكية لإدارة أموالك بناءً على سلوكك المالي، لمساعدتك على التوفير.
                        </p>
                    </div>
                </div>

                <div class="shahm-card p-6 flex items-start gap-4">
                    <div class="bg-purple-600 p-3 rounded-full flex-shrink-0">
                        <i class="fas fa-gift text-white"></i>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold text-brand-brown mb-2">برنامج مكافآت محلي</h4>
                        <p class="text-gray-700">
                            برنامج مكافآت مرن مرتبط بالعديد من المطاعم والمقاهي والمنصات الترفيهية المحلية.
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-8">
                <div class="shahm-card p-6 flex items-start gap-4">
                    <div class="bg-purple-600 p-3 rounded-full flex-shrink-0">
                        <i class="fas fa-crown text-white"></i>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold text-brand-brown mb-2">اشتراكات متميزة</h4>
                        <p class="text-gray-700">
                            باقات اشتراك شهرية تمنحك مزايا استثنائية مثل الاسترداد النقدي، والتحويل الدولي برسوم مخفضة، وتقارير مالية متقدمة.
                        </p>
                    </div>
                </div>

                <div class="shahm-card p-6 flex items-start gap-4">
                    <div class="bg-purple-600 p-3 rounded-full flex-shrink-0">
                        <i class="fas fa-headset text-white"></i>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold text-brand-brown mb-2">دعم فني متكامل</h4>
                        <p class="text-gray-700">
                            خدمة عملاء متاحة على مدار الساعة طوال أيام الأسبوع (24/7) عبر الدردشة لكسب ثقة المستخدمين وتقديم الدعم اللازم.
                        </p>
                    </div>
                </div>

                <div class="shahm-card p-6 flex items-start gap-4">
                    <div class="bg-purple-600 p-3 rounded-full flex-shrink-0">
                        <i class="fas fa-shield-alt text-white"></i>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold text-brand-brown mb-2">أقصى درجات الحماية والخصوصية</h4>
                        <p class="text-gray-700">
                            نحافظ على خصوصيتك المالية مع أعلى معايير الأمان والحماية في جميع المعاملات. كل من يبحث عن أقصى درجات الحماية والخصوصية.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Target Audience Section -->
<section id="audience" class="py-20 bgm">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-brand-brown mb-6">الفئة المستهدفة</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                نحن نخدم شريحة واسعة من المجتمع تشمل:
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="qiamna-card p-8 text-center hover:scale-105 transition-transform duration-300">
                <i class="fas fa-users text-purple-600 text-4xl mb-6"></i>
                <h3 class="text-lg font-bold text-brand-brown mb-4">الأفراد</h3>
                <p class="text-gray-700 text-sm">
                    من الطلاب والموظفين وكبار السن - جميع فئات المجتمع
                </p>
            </div>

            <div class="qiamna-card p-8 text-center hover:scale-105 transition-transform duration-300">
                <i class="fas fa-briefcase text-purple-600 text-4xl mb-6"></i>
                <h3 class="text-lg font-bold text-brand-brown mb-4">أصحاب الأعمال</h3>
                <p class="text-gray-700 text-sm">
                    الأعمال الصغيرة والمتوسطة التي تحتاج حلول مالية مرنة ومبتكرة
                </p>
            </div>

            <div class="qiamna-card p-8 text-center hover:scale-105 transition-transform duration-300">
                <i class="fas fa-shopping-cart text-purple-600 text-4xl mb-6"></i>
                <h3 class="text-lg font-bold text-brand-brown mb-4">المتسوقون الرقميون</h3>
                <p class="text-gray-700 text-sm">
                    المتسوقون عبر الإنترنت محليًا ودوليًا الذين يبحثون عن حلول دفع آمنة
                </p>
            </div>

            <div class="qiamna-card p-8 text-center hover:scale-105 transition-transform duration-300">
                <i class="fas fa-lock text-purple-600 text-4xl mb-6"></i>
                <h3 class="text-lg font-bold text-brand-brown mb-4">محبي الخصوصية</h3>
                <p class="text-gray-700 text-sm">
                    كل من يبحث عن أقصى درجات الحماية والخصوصية في معاملاته المالية
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section id="values" class="py-20">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-brand-brown mb-6">قيمنا الأساسية</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="text-center p-6 bg-gradient-to-br from-blue-500 to-purple-600 text-white rounded-2xl">
                <i class="fas fa-lightbulb text-3xl mb-4"></i>
                <h4 class="font-bold mb-2">الابتكار</h4>
                <p class="text-sm">حلول مالية مبتكرة ومتطورة تشمل الرقمية والمالية</p>
            </div>
            <div class="text-center p-6 bg-gradient-to-br from-green-500 to-teal-600 text-white rounded-2xl">
                <i class="fas fa-shield-alt text-3xl mb-4"></i>
                <h4 class="font-bold mb-2">الأمان</h4>
                <p class="text-sm">حماية عالية لجميع المعاملات مع أعلى معايير الأمان</p>
            </div>
            <div class="text-center p-6 bg-gradient-to-br from-yellow-500 to-orange-600 text-white rounded-2xl">
                <i class="fas fa-eye text-3xl mb-4"></i>
                <h4 class="font-bold mb-2">الشفافية</h4>
                <p class="text-sm">وضوح في جميع العمليات والالتزام بالشفافية الكاملة</p>
            </div>
            <div class="text-center p-6 bg-gradient-to-br from-purple-500 to-pink-600 text-white rounded-2xl">
                <i class="fas fa-rocket text-3xl mb-4"></i>
                <h4 class="font-bold mb-2">التمكين</h4>
                <p class="text-sm">تمكين الأفراد والأعمال من إدارة أموالهم بذكاء</p>
            </div>
            <div class="text-center p-6 bg-gradient-to-br from-indigo-500 to-blue-600 text-white rounded-2xl">
                <i class="fas fa-users text-3xl mb-4"></i>
                <h4 class="font-bold mb-2">الشمول المالي</h4>
                <p class="text-sm">خدمات مالية للجميع دون استثناء</p>
            </div>
            <div class="text-center p-6 bg-gradient-to-br from-red-500 to-pink-600 text-white rounded-2xl">
                <i class="fas fa-user-secret text-3xl mb-4"></i>
                <h4 class="font-bold mb-2">الخصوصية</h4>
                <p class="text-sm">احترام خصوصية المستخدمين وحماية بياناتهم</p>
            </div>
            <div class="text-center p-6 bg-gradient-to-br from-gray-600 to-gray-800 text-white rounded-2xl">
                <i class="fas fa-hand-point-up text-3xl mb-4"></i>
                <h4 class="font-bold mb-2">السهولة</h4>
                <p class="text-sm">واجهات بسيطة وسهلة الاستخدام للجميع</p>
            </div>
            <div class="text-center p-6 bg-gradient-to-br from-teal-500 to-green-600 text-white rounded-2xl">
                <i class="fas fa-check-circle text-3xl mb-4"></i>
                <h4 class="font-bold mb-2">الاعتمادية</h4>
                <p class="text-sm">خدمة موثوقة ومستقرة على مدار الساعة</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-20 bgm">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-brand-brown mb-6">تواصل معنا</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                ابدأ رحلتك المالية الرقمية معنا اليوم
            </p>
        </div>

        <div class="max-w-4xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Contact Info -->
            <div class="space-y-6">
                <div class="qiamna-card p-8">
                    <h3 class="text-2xl font-bold text-brand-brown mb-6">معلومات التواصل</h3>
                    
                    <div class="space-y-6">
                        <div class="flex items-center gap-4">
                            <div class="bg-purple-600 p-3 rounded-full">
                                <i class="fas fa-map-marker-alt text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-brand-brown">العنوان</h4>
                                <p class="text-gray-600">جدة - شارع خالد بن الوليد - مركز الأعمال المتطورة</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-4">
                            <div class="bg-purple-600 p-3 rounded-full">
                                <i class="fas fa-phone text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-brand-brown">الهاتف</h4>
                                <p class="text-gray-600">٠٥٦٣٩٢٩٦٥٩ / ٠٥٥٦٩٤٣٦٩٥</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <button onclick="window.open('https://wa.me/966563929659', '_blank');" 
                            class="w-full bg-green-500 hover:bg-green-600 text-white px-8 py-4 rounded-lg font-semibold button-l">
                        <i class="fab fa-whatsapp ml-2 text-xl"></i>
                        تواصل معنا عبر الواتساب
                    </button>
                    
                    <a href="<?php echo route('sahm.index'); ?>" 
                       class="w-full block text-center bg-brand-gold hover:bg-brand-amber text-white px-8 py-4 rounded-lg font-semibold button-l">
                        <i class="fas fa-arrow-left ml-2"></i>
                        العودة لسهم القابضة
                    </a>
                </div>
            </div>

            <!-- Features Summary -->
            <div class="qiamna-card p-8">
                <h3 class="text-2xl font-bold text-brand-brown mb-6">لماذا تختار شهم؟</h3>
                
                <div class="space-y-4">
                    <div class="flex items-center gap-3 p-3 bg-purple-50 rounded-lg">
                        <i class="fas fa-mobile-alt text-purple-600"></i>
                        <span class="text-gray-700 font-medium">محفظة رقمية ذكية وآمنة</span>
                    </div>
                    <div class="flex items-center gap-3 p-3 bg-purple-50 rounded-lg">
                        <i class="fas fa-credit-card text-purple-600"></i>
                        <span class="text-gray-700 font-medium">بطاقات متنوعة للاستخدام المحلي والدولي</span>
                    </div>
                    <div class="flex items-center gap-3 p-3 bg-purple-50 rounded-lg">
                        <i class="fas fa-brain text-purple-600"></i>
                        <span class="text-gray-700 font-medium">تحليل مالي بالذكاء الاصطناعي</span>
                    </div>
                    <div class="flex items-center gap-3 p-3 bg-purple-50 rounded-lg">
                        <i class="fas fa-gift text-purple-600"></i>
                        <span class="text-gray-700 font-medium">برنامج مكافآت محلي متميز</span>
                    </div>
                    <div class="flex items-center gap-3 p-3 bg-purple-50 rounded-lg">
                        <i class="fas fa-headset text-purple-600"></i>
                        <span class="text-gray-700 font-medium">دعم فني متاح 24/7</span>
                    </div>
                    <div class="flex items-center gap-3 p-3 bg-purple-50 rounded-lg">
                        <i class="fas fa-shield-alt text-purple-600"></i>
                        <span class="text-gray-700 font-medium">أقصى درجات الحماية والخصوصية</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/app.php';
?>