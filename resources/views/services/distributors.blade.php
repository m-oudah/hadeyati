@extends('layouts.app')

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp
<div>
    <!-- Full-Width Gradient Header Banner (Matching Gifts & Organizations Pages) -->
    <section class="relative overflow-hidden bg-gradient-to-br from-[#083D37] via-[#0F6A5F] to-[#19534B] text-white py-12">
        <div aria-hidden="true" class="pointer-events-none absolute -top-20 -start-16 w-72 h-72 rounded-full bg-sanad-gold/20 blur-3xl animate-blob"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-24 end-10 w-80 h-80 rounded-full bg-sanad-emerald/30 blur-3xl animate-blob-delayed"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-6">
            <div class="max-w-2xl space-y-2.5 reveal-up">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/15 border border-sanad-gold/50 text-xs font-extrabold">
                    🏪 {{ $isAr ? 'بوابة المتاجر والموزعين المعتمدين' : 'For Partner Stores & Distribution Points' }}
                </span>
                <h1 class="text-2xl sm:text-4xl font-black leading-tight">
                    {{ $isAr ? 'شركاء التوزيع: متاجر معتمدة لتجهيز وتسليم الهدايا والسلال' : 'Partner Stores Preparing & Handing Over Gifts in Dignity' }}
                </h1>
                <p class="text-sm text-white/85 font-medium leading-relaxed">
                    {{ $isAr
                        ? 'انضم كمتجر أو نقطة توزيع معتمدة في محافظات قطاع غزة الخمس لتجهيز السلال الغذائية والأصناف الأساسية وتسليمها للأسر بكرامة، مع متابعة فورية وتسوية مالية منتظمة بالشيكل.'
                        : 'Join Hadeyati as a certified local store across Gaza’s 5 governorates to prepare food baskets and essential items, hand them over with complete dignity, and receive transparent settlements in NIS.' }}
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 reveal-up reveal-delay-2">
                <a href="{{ route('distributor.portal') }}"
                   class="btn-shimmer px-6 py-3 rounded-2xl bg-sanad-gold text-white text-xs sm:text-sm font-extrabold hover:bg-sanad-goldDark transition shadow-lg">
                    {{ $isAr ? 'الدخول إلى لوحة المتجر الموزع' : 'Open Store Portal' }}
                </a>
                <a href="{{ route('contact') }}"
                   class="px-5 py-3 rounded-2xl bg-white/15 border border-white/30 text-white text-xs sm:text-sm font-extrabold hover:bg-white/25 transition">
                    {{ $isAr ? 'سجّل متجرك كموزع معتمد' : 'Register Your Store' }}
                </a>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-16">
        <!-- Editorial Showcase 1: Dignified In-Store Handover -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 relative reveal-scale">
                <div class="rounded-3xl overflow-hidden border border-sanad-border shadow-xl shadow-sanad-primary/10 bg-sanad-primaryDark aspect-[4/3] relative group">
                    <img src="{{ asset('images/store-distributor-handover.jpg') }}?v=4"
                         alt="{{ $isAr ? 'شاب فلسطيني صاحب متجر في غزة يسلّم كيساً بلاستيكياً أزرق يحتوي على مواد غذائية لزبونة بخصوصية وكرامة' : 'Young Palestinian store owner in Gaza handing a blue plastic grocery bag of food supplies to a customer with dignity' }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 via-black/25 to-transparent p-5">
                        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-sanad-gold text-white text-xs font-extrabold shadow-sm">
                            {{ $isAr ? 'استلام كريم داخل المتجر كأي متسوق بلا إحراج أو تصوير' : 'Dignified in-store pickup with zero exposure or photos' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6 space-y-5 reveal-up reveal-delay-1">
                <div class="inline-flex items-center gap-2 text-xs font-extrabold text-sanad-gold">
                    <span class="w-1 h-4 bg-sanad-gold rounded-full"></span>
                    <span>{{ $isAr ? 'دور المتاجر المعتمدة في هديتي' : 'How Partner Stores Power Hadeyati' }}</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black text-sanad-primary leading-snug">
                    {{ $isAr ? 'متجرك هو جسر العطاء القريب من أهل منطقتك' : 'Your Local Store Is the Trusted Bridge for Your Neighborhood' }}
                </h2>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed font-medium">
                    {{ $isAr
                        ? 'بدلاً من التعقيد اللوجستي، تعتمد منصة هديتي على شبكة من المتاجر والمحال التموينية الموثوقة في كل محافظة؛ تتلقى الطلبات مباشرة على لوحة المتجر، وتُجهّز السلال والأصناف الطازجة، ليحضر المستفيد ويستلم هديته بهدوء وكرامة أو عبر التوصيل المحلي.'
                        : 'Hadeyati partners directly with trusted local grocery and gift stores in every governorate. Your store receives verified orders on a simple dashboard, prepares fresh baskets and items, and hands them over discreetly.' }}
                </p>

                <div class="grid grid-cols-3 gap-3 pt-2">
                    <div class="p-4 rounded-2xl bg-sanad-surface border border-sanad-border text-center hover:-translate-y-1 hover:border-sanad-primary/40 hover:shadow-md transition duration-300">
                        <div class="text-xl sm:text-2xl font-black text-sanad-primary ltr-num">5</div>
                        <div class="text-[11px] font-bold text-slate-600 mt-1">{{ $isAr ? 'محافظات مغطاة' : 'Governorates' }}</div>
                    </div>
                    <div class="p-4 rounded-2xl bg-sanad-surface border border-sanad-border text-center hover:-translate-y-1 hover:border-sanad-gold/50 hover:shadow-md transition duration-300">
                        <div class="text-xl sm:text-2xl font-black text-sanad-gold ltr-num">✓</div>
                        <div class="text-[11px] font-bold text-slate-600 mt-1">{{ $isAr ? 'تسليم منظم وآمن' : 'Verified Handover' }}</div>
                    </div>
                    <div class="p-4 rounded-2xl bg-sanad-surface border border-sanad-border text-center hover:-translate-y-1 hover:border-sanad-emerald/50 hover:shadow-md transition duration-300">
                        <div class="text-xl sm:text-2xl font-black text-sanad-emerald ltr-num">₪</div>
                        <div class="text-[11px] font-bold text-slate-600 mt-1">{{ $isAr ? 'تسوية مالية بالشيكل' : 'NIS Settlements' }}</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Editorial Showcase 2: In-Store Order Preparation & Simple POS/PWA -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center bg-white rounded-3xl border border-sanad-border p-6 sm:p-10 shadow-sm reveal-up">
            <div class="lg:col-span-6 space-y-5 order-2 lg:order-1 reveal-up reveal-delay-1">
                <div class="inline-flex items-center gap-2 text-xs font-extrabold text-sanad-emerald">
                    <span class="w-1 h-4 bg-sanad-emerald rounded-full"></span>
                    <span>{{ $isAr ? 'إدارة سلسة للطلبات داخل المتجر' : 'Effortless In-Store Order Management' }}</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black text-sanad-primary leading-snug">
                    {{ $isAr ? 'جهّز السلال والطلبات من شاشة خفيفة تعمل على الجوال أو التابلت' : 'Prepare Baskets & Verify Pickups from Any Phone or Tablet' }}
                </h2>
                <ul class="space-y-3.5 text-sm text-slate-700 font-medium">
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-lg bg-sanad-primaryLight text-sanad-primary flex items-center justify-center font-black text-xs shrink-0 mt-0.5">✓</span>
                        <span>{{ $isAr ? 'استقبال فوري لطلبات السلال والأصناف الفردية وحملات المؤسسات المخصصة لمنطقتك.' : 'Instant order notifications for individual gifts, baskets, and institutional campaigns in your area.' }}</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-lg bg-sanad-goldLight text-sanad-goldDark flex items-center justify-center font-black text-xs shrink-0 mt-0.5">✓</span>
                        <span>{{ $isAr ? 'تأكيد الاستلام بضغطة زر داخل لوحة المتجر لإغلاق الطلب وتثبيت مستحقات المتجر فوراً.' : 'One-click handover confirmation inside the store portal to close the order and lock store credit immediately.' }}</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-lg bg-sanad-emeraldLight text-sanad-emerald flex items-center justify-center font-black text-xs shrink-0 mt-0.5">✓</span>
                        <span>{{ $isAr ? 'تنشيط الحركة التجارية المحلية بدعم المتاجر داخل قطاع غزة بدلاً من التوريد الخارجي المعقد.' : 'Strengthening the local economy by sourcing directly from trusted partner stores inside Gaza.' }}</span>
                    </li>
                </ul>
                <div class="pt-2">
                    <a href="{{ route('distributor.portal') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                        <span>{{ $isAr ? 'افتح لوحة المتجر الموزع' : 'Open Store Dashboard' }}</span>
                        <span>{{ $isAr ? '←' : '→' }}</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6 order-1 lg:order-2 reveal-scale reveal-delay-2">
                <div class="rounded-3xl overflow-hidden border border-sanad-border shadow-lg aspect-[4/3] relative group">
                    <img src="{{ asset('images/store-distributor-prep.jpg') }}?v=5"
                         alt="{{ $isAr ? 'صاحب سوبرماركت في غزة يجلس أمام جهاز POS وتظهر أمامه لوحة تحكم منصة هديتي' : 'Supermarket owner in Gaza seated at a POS terminal displaying the Hadeyati store dashboard' }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/65 via-black/20 to-transparent p-4">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sanad-primary/90 text-white text-[11px] font-extrabold">
                            🏪 {{ $isAr ? 'تجهيز السلال والهدايا الطازجة داخل المتجر' : 'Fresh in-store basket & gift preparation' }}
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Key Partner Store Capabilities (4 Cards) -->
        <section class="space-y-6">
            <div class="text-center max-w-2xl mx-auto reveal-up">
                <span class="text-xs font-extrabold text-sanad-gold">{{ $isAr ? 'مزايا الانضمام كمتجر موزع' : 'Partner Store Benefits' }}</span>
                <h2 class="text-2xl sm:text-3xl font-black text-sanad-primary mt-1">
                    {{ $isAr ? 'شراكة تجارية موثوقة وأثر إنساني مستدام' : 'Reliable Store Partnership & Lasting Community Impact' }}
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $cards = [
                        [
                            'num' => '01',
                            'title' => $isAr ? 'تطبيق متجر ' : 'Lightweight Store',
                            'desc' => $isAr ? 'لوحة متجر سريعة تعمل على أي جوال أو تابلت داخل المحل حتى مع ضعف الإنترنت.' : 'Fast web app running smoothly on any phone or tablet inside your shop even on weak connections.',
                        ],
                        [
                            'num' => '02',
                            'title' => $isAr ? 'تأكيد تسليم سريع ومنظم' : 'Fast & Organized Handover',
                            'desc' => $isAr ? 'يؤكد المتجر إتمام التسليم مباشرة من لوحة التحكم مع حفظ تاريخ ووقت التسليم بدقة.' : 'Confirm every handover directly from the dashboard with accurate delivery timestamps.',
                        ],
                        [
                            'num' => '03',
                            'title' => $isAr ? 'طلبات أفراد وحملات مؤسسات' : 'Individual & Bulk Orders',
                            'desc' => $isAr ? 'استقبال طلبات السلال الفردية ودفعات المؤسسات الموجهة لمنطقتك لزيادة مبيعات المتجر.' : 'Receive both individual gift orders and institutional batches assigned to your area.',
                        ],
                        [
                            'num' => '04',
                            'title' => $isAr ? 'كشف حساب وتسوية بالشيكل' : 'Clear NIS Settlements',
                            'desc' => $isAr ? 'توثيق تلقائي لكل طلب مُسلّم مع كشف حساب شفاف ومستحقات مثبتة بعملة الشيكل (₪).' : 'Every verified handover is automatically logged with transparent settlement statements in NIS (₪).',
                        ],
                    ];
                @endphp
                @foreach($cards as $idx => $c)
                    <div class="sanad-card reveal-up reveal-delay-{{ ($idx % 4) + 1 }} bg-white rounded-3xl border border-sanad-border p-6 space-y-3">
                        <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-sanad-emerald to-sanad-primary text-white font-black text-sm flex items-center justify-center ltr-num">{{ $c['num'] }}</div>
                        <h3 class="text-base font-extrabold text-sanad-primary">{{ $c['title'] }}</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-medium">{{ $c['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Partner Store Dignity & Quality Charter -->
        <section class="reveal-up bg-gradient-to-r from-sanad-primaryLight/60 via-white to-sanad-goldLight/60 rounded-3xl border border-sanad-gold/50 p-7 sm:p-8 flex flex-col md:flex-row items-center justify-between gap-6 shadow-sm">
            <div class="space-y-1.5">
                <h3 class="text-lg font-black text-sanad-primary">
                    {{ $isAr ? 'ميثاق الجودة والكرامة للمتاجر المعتمدة' : 'Partner Store Quality & Dignity Charter' }}
                </h3>
                <p class="text-sm text-slate-600 leading-relaxed max-w-2xl">
                    {{ $isAr
                        ? 'تلتزم جميع المتاجر الشريكة بجودة وتاريخ صلاحية الأصناف، والتغليف اللائق لكل سلة أو هدية، وحسن استقبال الأسر المستفيدة دون أي تصوير أو إحراج، مع تسوية مالية شفافة بالشيكل (₪).'
                        : 'All partner stores commit to fresh product quality, dignified gift wrapping, warm respectful service with zero photography, and transparent financial settlements in NIS (₪).' }}
                </p>
            </div>
            <a href="{{ route('contact') }}" class="shrink-0 btn-shimmer px-6 py-3 rounded-2xl bg-gradient-to-r from-sanad-primary to-sanad-emerald text-white font-extrabold text-sm shadow-md">
                {{ $isAr ? 'سجّل متجرك معنا الآن' : 'Register Your Store Now' }}
            </a>
        </section>
    </div>
</div>
@endsection
