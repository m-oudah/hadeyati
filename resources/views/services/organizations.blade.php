@extends('layouts.app')

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp
<div>
    <!-- Full-Width Gradient Header Banner -->
    <section class="relative overflow-hidden bg-gradient-to-br from-[#083D37] via-[#0F6A5F] to-[#19534B] text-white py-12">
        <div aria-hidden="true" class="pointer-events-none absolute -top-20 -start-16 w-72 h-72 rounded-full bg-sanad-gold/20 blur-3xl animate-blob"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-24 end-10 w-80 h-80 rounded-full bg-sanad-emerald/30 blur-3xl animate-blob-delayed"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-6">
            <div class="max-w-2xl space-y-2.5 reveal-up">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/15 border border-sanad-gold/50 text-xs font-extrabold">
                    🏢 {{ $isAr ? 'بوابة المؤسسات والجمعيات والمبادرات الخيرية' : 'For Organizations, Charities & Initiatives' }}
                </span>
                <h1 class="text-2xl sm:text-4xl font-black leading-tight">
                    {{ $isAr ? 'منظومة متكاملة لإدارة حملات المؤسسات والمستفيدين في غزة' : 'Complete Institutional Campaign & Beneficiary Management Across Gaza' }}
                </h1>
                <p class="text-sm text-white/85 font-medium leading-relaxed">
                    {{ $isAr
                        ? 'لوحة تحكم مؤسسية مستقلة لإدارة سجل المستفيدين والمرشحين الخاص بمؤسستك، إنشاء الحملات عبر معالج ذكي من 5 خطوات، استيراد وتصدير Excel وPDF، والتوزيع عبر متاجرنا المعتمدة في محافظات غزة الخمس.'
                        : 'An isolated institutional portal to manage your private beneficiary registry, launch 5-step campaigns, import/export Excel & PDF reports, and distribute across all 5 Gaza governorates.' }}
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 reveal-up reveal-delay-2">
                <a href="{{ route('organization.dashboard') }}"
                   class="btn-shimmer px-6 py-3 rounded-2xl bg-sanad-gold text-white text-xs sm:text-sm font-extrabold hover:bg-sanad-goldDark transition shadow-lg">
                    {{ $isAr ? 'الدخول إلى لوحة المؤسسة' : 'Open Organization Portal' }}
                </a>
                <a href="{{ route('contact') }}"
                   class="px-5 py-3 rounded-2xl bg-white/15 border border-white/30 text-white text-xs sm:text-sm font-extrabold hover:bg-white/25 transition">
                    {{ $isAr ? 'طلب حساب مؤسسة' : 'Request Account' }}
                </a>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-14">
        <!-- Showcase 1 (Top): Unified Beneficiary & Candidates Registry Overview (No Bullet List Inside) -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center bg-white rounded-3xl border border-sanad-border p-6 sm:p-10 shadow-sm reveal-up">
            <div class="lg:col-span-6 space-y-5 order-2 lg:order-1 reveal-up reveal-delay-1">
                <div class="inline-flex items-center gap-2 text-xs font-extrabold text-sanad-emerald">
                    <span class="w-1 h-4 bg-sanad-emerald rounded-full"></span>
                    <span>{{ $isAr ? 'إدارة ذكية ومعزولة لسجل الأسر' : 'Isolated & Smart Beneficiary Registry' }}</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black text-sanad-primary leading-snug">
                    {{ $isAr ? 'إدارة كشوف المستفيدين والمرشحين في لوحة واحدة' : 'Manage Beneficiaries, Candidates & Excel Lists in One Unified Portal' }}
                </h2>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed font-medium">
                    {{ $isAr
                        ? 'تمتلك كل مؤسسة قاعدة بيانات مستفيدين ومرشحين مستقلة تماماً عن سجل المنصة العام، مع تشفير كامل للبيانات الشخصية (الاسم، رقم الهوية، رقم الجوال، والعنوان التفصيلي المقسّم) وربط تلقائي بتاريخ وعدد مرات الاستفادة لكل أسرة.'
                        : 'Each organization maintains a completely isolated, encrypted beneficiary database tracking family head National ID, mobile number, structured address, priority level, and historical benefit count.' }}
                </p>
                <div class="pt-2 flex flex-wrap items-center gap-3">
                    <a href="{{ route('organization.dashboard') }}"
                       class="btn-shimmer inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-sanad-primary text-white text-xs sm:text-sm font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                        <span>{{ $isAr ? 'ابدأ إنشاء حملة جديدة' : 'Launch a Campaign' }}</span>
                        <span>{{ $isAr ? '←' : '→' }}</span>
                    </a>
                    <a href="{{ route('contact') }}"
                       class="inline-flex items-center gap-2 px-5 py-3 rounded-xl border border-sanad-border bg-sanad-surface text-sanad-primary text-xs sm:text-sm font-extrabold hover:border-sanad-primary transition">
                        <span>{{ $isAr ? 'تفعيل حساب مؤسستك' : 'Activate Your Organization Account' }}</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6 order-1 lg:order-2 reveal-scale reveal-delay-2">
                <div class="rounded-3xl overflow-hidden border border-sanad-border shadow-lg aspect-[4/3] relative group">
                    <img src="{{ asset('images/org-packing-parcels.jpg') }}?v=5"
                         alt="{{ $isAr ? 'منسقة مؤسسة في غزة تتحقق من بيانات مستفيد على اللابتوب وسط أكياس السلال الغذائية' : 'Organization coordinator in Gaza verifying beneficiary details on a laptop surrounded by food basket bags' }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/65 via-black/20 to-transparent p-4">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sanad-primary/90 text-white text-[11px] font-extrabold">
                            📦 {{ $isAr ? 'مطابقة رقمية لكشوف المستفيدين وتجهيز منظم لكل حملة' : 'Digital beneficiary matching & organized packing for every campaign' }}
                        </span>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Separated Institutional Platform Advantages (Light Gray Background, Clean Detailed Cards) -->
    <section class="bg-slate-100/80 border-y border-sanad-border py-16 sm:py-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12 reveal-up">
                <div class="inline-flex items-center gap-2 text-xs font-extrabold text-[#EA7226] tracking-wide">
                    <span class="w-0.5 h-4 bg-[#EA7226] rounded-full"></span>
                    <span>{{ $isAr ? 'مزايا المنصة للمؤسسات' : 'Institutional Platform Advantages' }}</span>
                </div>
                <h2 class="text-2xl sm:text-4xl font-black text-sanad-primary mt-3">
                    {{ $isAr ? 'لماذا تدير مؤسستك كشوفها وحملاتها عبر هديتي؟' : 'Why Run Your Organization Registry & Campaigns on Hadeyati?' }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-2.5 font-medium">
                    {{ $isAr ? 'منظومة متكاملة تجمع عدالة التوزيع، أتمتة ملفات Excel وPDF، ومرونة الصلاحيات في مكان واحد' : 'Fair distribution, automated Excel & PDF workflows, and flexible permissions in one unified portal' }}
                </p>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                {{-- Card 01: Unified Isolated Registry & Deduplication --}}
                <div class="group reveal-up relative rounded-2xl border border-sanad-border bg-white p-7 shadow-sm transition duration-300 hover:border-[#EA7226]/70 hover:shadow-md hover:-translate-y-1">
                    <span class="absolute top-5 end-5 font-mono text-xs font-bold text-[#EA7226]" dir="ltr">01</span>
                    <div class="mb-5 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-sanad-primaryLight text-sanad-primary shadow-sm">
                        <svg class="h-8 w-8" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="11" r="4"/>
                            <path d="M5 25c0-3.8 3.1-6.5 7-6.5s7 2.7 7 6.5"/>
                            <circle cx="22.5" cy="13" r="3" stroke="#EA7226"/>
                            <path d="M21 25h6.5c0-3-2-5.2-5-5.5" stroke="#EA7226"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-extrabold text-sanad-primary">
                        {{ $isAr ? 'سجل موحّد ومنع تلقائي للتكرار' : 'Unified Registry & Auto-Deduplication' }}
                    </h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-slate-600 font-medium">
                        {{ $isAr
                            ? 'سجل موحّد يدمج المرشحين والمستفيدين سابقاً مع إظهار عداد «مرات الاستفادة» الفعلي ومنع التكرار تلقائياً عبر رقم الهوية ورقم الجوال.'
                            : 'Unified table merging nominated candidates and previously served families with live benefit counters and automatic National ID & phone deduplication.' }}
                    </p>
                </div>

                {{-- Card 02: Real-Time Campaign & Order Tracking Reports --}}
                <div class="group reveal-up relative rounded-2xl border border-sanad-border bg-white p-7 shadow-sm transition duration-300 hover:border-[#EA7226]/70 hover:shadow-md hover:-translate-y-1" style="transition-delay: 90ms;">
                    <span class="absolute top-5 end-5 font-mono text-xs font-bold text-[#EA7226]" dir="ltr">02</span>
                    <div class="mb-5 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-sanad-primaryLight text-sanad-primary shadow-sm">
                        <svg class="h-8 w-8" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M7 25h18"/>
                            <path d="M10 25v-7"/>
                            <path d="M16 25V12" stroke="#EA7226" stroke-width="2.2"/>
                            <path d="M22 25v-9"/>
                            <path d="M9 13l5-4 4 2.5 5-5.5" stroke="#EA7226"/>
                            <circle cx="23" cy="6" r="1.8" fill="#EA7226" stroke="none"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-extrabold text-sanad-primary">
                        {{ $isAr ? 'تقارير متابعة الحملات والطلبات لحظياً' : 'Real-Time Campaign & Order Reports' }}
                    </h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-slate-600 font-medium">
                        {{ $isAr
                            ? 'متابعة فورية لحالة كل حملة وطلب منذ لحظة الاعتماد وحتى تسليم الطرد للمستفيد، مع نسب إنجاز دقيقة وتقارير إغلاق تفصيلية جاهزة للتدقيق والمشاركة.'
                            : 'Track every campaign and order live from approval to verified handover, complete with accurate completion rates and audit-ready closure reports.' }}
                    </p>
                </div>

                {{-- Card 03: Granular Institutional Permissions & SMS --}}
                <div class="group reveal-up relative rounded-2xl border border-sanad-border bg-white p-7 shadow-sm transition duration-300 hover:border-[#EA7226]/70 hover:shadow-md hover:-translate-y-1" style="transition-delay: 180ms;">
                    <span class="absolute top-5 end-5 font-mono text-xs font-bold text-[#EA7226]" dir="ltr">03</span>
                    <div class="mb-5 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-sanad-primaryLight text-sanad-primary shadow-sm">
                        <svg class="h-8 w-8" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 4l10 4v7c0 6.5-4.3 10.7-10 13-5.7-2.3-10-6.5-10-13V8l10-4z"/>
                            <path d="M11.5 16.5l3 3 6-6.5" stroke="#EA7226" stroke-width="2.2"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-extrabold text-sanad-primary">
                        {{ $isAr ? 'صلاحيات مخصّصة ومرنة لكل مؤسسة' : 'Granular Permissions & SMS Access' }}
                    </h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-slate-600 font-medium">
                        {{ $isAr
                            ? 'صلاحيات دقيقة ومرنة لكل حساب مؤسسة تشمل إدارة الحملات، إدارة سجل الأسر الخاص، خدمة رسائل SMS، استيراد Excel، وتقارير الإغلاق.'
                            : 'Granular per-organization permissions covering campaign management, private family registry, SMS notifications, Excel tools, and closure reports.' }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-16">

        <!-- Showcase 2 (Moved Below): 5-Step Campaign Execution & Dignified Field Distribution -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 relative reveal-scale">
                <div class="rounded-3xl overflow-hidden border border-sanad-border shadow-xl shadow-sanad-primary/10 bg-sanad-primaryDark aspect-[4/3] relative group">
                    <img src="{{ asset('images/org-distributing-parcels.jpg') }}?v=4"
                         alt="{{ $isAr ? 'منسق مؤسسة في غزة يسلم كرتونة تموينية كبيرة لمستلم من غزة بكرامة' : 'Organization coordinator in Gaza handing a large food carton to a recipient in dignity' }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 via-black/25 to-transparent p-5">
                        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-sanad-gold text-white text-xs font-extrabold shadow-sm">
                            {{ $isAr ? 'توزيع ميداني منظم يحفظ خصوصية وكرامة الأسر' : 'Organized field distribution preserving family dignity' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6 space-y-5 reveal-up reveal-delay-1">
                <div class="inline-flex items-center gap-2 text-xs font-extrabold text-sanad-gold">
                    <span class="w-1 h-4 bg-sanad-gold rounded-full"></span>
                    <span>{{ $isAr ? 'من معالج إنشاء الحملة حتى الاستلام الفعلي' : 'From 5-Step Campaign Wizard to Verified Handover' }}</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black text-sanad-primary leading-snug">
                    {{ $isAr ? 'تجهيز الطرود الإغاثية ومتابعة تسليمها بخيارات مرنة تتلاءم مع سياسة مؤسستك' : 'Flexible Relief Parcel Preparation & Delivery Tracking Tailored to Your Policy' }}
                </h2>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed font-medium">
                    {{ $isAr
                        ? 'تبني مؤسستك الحملة في 5 خطوات واضحة: تحديد العنوان والأصناف (سلال جاهزة أو أصناف فردية متعددة)، اختيار المحافظات المستهدفة، ربط المستفيدين من السجل أو Excel، تحديد آلية التسليم عبر الموزعين الميدانيين (السوبرماركت المعتمدة) مع خيار إرسال رسائل SMS، ثم الاعتماد النهائي ومتابعة نسب الإنجاز لحظياً.'
                        : 'Build campaigns in 5 guided steps: title & multi-select items/baskets, target governorates, beneficiary matching from your registry or Excel, field distributor & SMS configuration, and final review with real-time delivery tracking.' }}
                </p>
            </div>
        </section>

        <!-- Technical Capabilities (4 Cards) -->
        <section class="space-y-6">
            <div class="text-center max-w-2xl mx-auto reveal-up">
                <span class="text-xs font-extrabold text-sanad-gold">{{ $isAr ? 'البنية الفنية لبوابة المؤسسات' : 'Technical Capabilities' }}</span>
                <h2 class="text-2xl sm:text-3xl font-black text-sanad-primary mt-1">
                    {{ $isAr ? 'أدوات فنية دقيقة لإدارة حملاتك بشفافية كاملة' : 'Precision Tools for Transparent Institutional Campaigns' }}
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $features = [
                        [
                            'icon' => 'workflow',
                            'title' => $isAr ? 'معالج حملات من 5 خطوات' : '5-Step Campaign Wizard',
                            'desc' => $isAr ? 'اختيار متعدد للسلال الجاهزة والأصناف الفردية مع بحث وفلترة، تحديد المحافظات، ربط المستفيدين، آلية التسليم، ثم شاشة الاعتماد النهائي.' : 'Multi-select baskets & single items with instant filtering, governorate targeting, beneficiary matching, delivery setup, and final review.',
                        ],
                        [
                            'icon' => 'database',
                            'title' => $isAr ? 'سجل مستفيدين معزول ومشفّر' : 'Isolated Encrypted Registry',
                            'desc' => $isAr ? 'تشفير كامل لبيانات الأسر (رقم الهوية، الجوال، العنوان) مع منع التكرار آلياً واحتساب عدد مرات الاستفادة السابقة لكل أسرة.' : 'Full encryption for family PII with automated National ID & phone deduplication plus historical benefit counters.',
                        ],
                        [
                            'icon' => 'excel',
                            'title' => $isAr ? 'استيراد وتصدير Excel وPDF' : 'Excel & PDF Reporting',
                            'desc' => $isAr ? 'رفع كشوف Excel (.xlsx/.csv) ومطابقتها تلقائياً مع السجل، وتصدير كشوف المستفيدين وتقارير إغلاق الحملات بصيغ Excel وCSV وPDF.' : 'Upload & auto-match Excel sheets and export clean beneficiary directories and campaign closure reports in Excel, CSV, and PDF.',
                        ],
                        [
                            'icon' => 'roles_sms',
                            'title' => $isAr ? 'صلاحيات مخصّصة وتكامل SMS' : 'Granular Roles & SMS',
                            'desc' => $isAr ? 'تحكم دقيق بصلاحيات كل حساب مؤسسة مع إمكانية تفعيل إشعارات SMS للمستفيدين والتنسيق المباشر مع نقاط التوزيع المعتمدة.' : 'Role-based permissions per organization with optional SMS notifications and direct coordination with accredited distribution points.',
                        ],
                    ];
                @endphp
                @foreach($features as $idx => $f)
                    <div class="sanad-card reveal-up reveal-delay-{{ ($idx % 4) + 1 }} bg-white rounded-3xl border border-sanad-border p-6 space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-sanad-primary to-sanad-emerald text-white flex items-center justify-center shadow-sm">
                            @if($f['icon'] === 'workflow')
                                <!-- 5-Step Workflow / Processing Icon -->
                                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="6" height="5" rx="1.2"/>
                                    <rect x="15" y="4" width="6" height="5" rx="1.2"/>
                                    <rect x="9" y="15" width="6" height="5" rx="1.2"/>
                                    <path d="M9 6.5h6M12 9v6"/>
                                </svg>
                            @elseif($f['icon'] === 'database')
                                <!-- Encrypted Database Icon -->
                                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <ellipse cx="12" cy="5.5" rx="7.5" ry="3"/>
                                    <path d="M4.5 5.5v6.5c0 1.66 3.36 3 7.5 3s7.5-1.34 7.5-3V5.5"/>
                                    <path d="M4.5 12v6.5c0 1.66 3.36 3 7.5 3s7.5-1.34 7.5-3V12"/>
                                </svg>
                            @elseif($f['icon'] === 'excel')
                                <!-- Excel Spreadsheet Document Icon -->
                                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/>
                                    <path d="M14 3v6h6"/>
                                    <path d="M8.5 13l3 4m0-4l-3 4"/>
                                    <path d="M14 13h2.5M14 17h2.5"/>
                                </svg>
                            @else
                                <!-- Granular Permissions & SMS Icon -->
                                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 3l7 3v5c0 4.5-3 7.8-7 9.5-4-1.7-7-5-7-9.5V6l7-3z"/>
                                    <path d="M9 12l2 2 4-4"/>
                                </svg>
                            @endif
                        </div>
                        <h3 class="text-base font-extrabold text-sanad-primary">{{ $f['title'] }}</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-medium">{{ $f['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Governance & Contact CTA -->
        <section class="reveal-up bg-gradient-to-r from-sanad-primaryLight/60 via-white to-sanad-goldLight/60 rounded-3xl border border-sanad-gold/50 p-7 sm:p-8 flex flex-col md:flex-row items-center justify-between gap-6 shadow-sm">
            <div class="space-y-1.5">
                <h3 class="text-lg font-black text-sanad-primary">
                    {{ $isAr ? 'حوكمة مالية وشفافية كاملة لحملات المؤسسات' : 'Financial Governance & Full Campaign Transparency' }}
                </h3>
                <p class="text-sm text-slate-600 leading-relaxed max-w-2xl">
                    {{ $isAr
                        ? 'تُثبّت أسعار السلال والأصناف بالشيكل (₪) لحظة اعتماد الحملة دون أي تغييرات لاحقة، مع متابعة فورية لتفاصيل كل حملة، وتقارير إغلاق قابلة للتدقيق، وعزل تام لبيانات مستفيدي كل مؤسسة.'
                        : 'Basket and item prices are locked in NIS (₪) upon campaign confirmation, backed by live campaign detail tracking, auditable closure reports, and strict tenant isolation.' }}
                </p>
            </div>
            <a href="{{ route('contact') }}" class="shrink-0 btn-shimmer px-6 py-3 rounded-2xl bg-gradient-to-r from-sanad-primary to-sanad-emerald text-white font-extrabold text-sm shadow-md">
                {{ $isAr ? 'تواصل مع فريق المؤسسات' : 'Contact Institutional Team' }}
            </a>
        </section>
    </div>
</div>
@endsection
