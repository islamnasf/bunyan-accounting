@php $ar = app()->getLocale() === 'ar'; $dir = $ar ? 'rtl' : 'ltr'; @endphp
<!DOCTYPE html>
<html lang="{{ $ar ? 'ar' : 'en' }}" dir="{{ $dir }}" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $ar ? 'بنيان للحسابات — نظام محاسبة وإدارة مالية للشركات' : 'Bunyan Accounting — Financial management for companies' }}</title>
    <meta name="description" content="{{ $ar ? 'نظام محاسبة متكامل: فواتير، مشتريات، خزائن وبنوك، قيود، تقارير مالية، صلاحيات وفروع. عربي وإنجليزي.' : 'Full accounting system: invoices, purchases, cash, journals, financial reports, roles and branches.' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/app.css?v=6">
    <script>(function(){try{var t=localStorage.getItem('bunyan-theme')||'dark';document.documentElement.setAttribute('data-theme',t);}catch(e){}})();</script>
</head>
<body>
<div class="landing">
    <nav class="landing-nav">
        <span class="brand-mark">
            <svg viewBox="0 0 24 24" fill="none" stroke="#2a1c05" stroke-width="1.8"><path d="M4 20V10a8 8 0 0 1 16 0v10"/><path d="M9 20v-9a3 3 0 0 1 6 0v9"/></svg>
        </span>
        <span>
            <span class="brand-name">{{ __('ui.brand') }}</span>
            <span class="brand-sub">{{ $ar ? 'بنيان سوفتوير' : 'Bunyan Software' }}</span>
        </span>
        <span style="flex:1"></span>
        <a href="{{ route('lang', $ar ? 'en' : 'ar') }}" class="pill">{{ $ar ? 'English' : 'عربي' }}</a>
        <a href="{{ route('demo.login', 'admin') }}" class="btn btn-primary">{{ $ar ? 'جرّب النظام' : 'Try the demo' }}</a>
    </nav>

    <section class="landing-hero">
        <div>
            <span class="hero-badge"><x-icon name="shield" :size="14" /> {{ $ar ? 'نظام محاسبة مصري — جاهز للشركات' : 'Built for Egyptian companies' }}</span>
            <h1 class="hero-title">{{ $ar ? 'حسابات شركتك كلها في مكان واحد — من الفاتورة للميزانية' : 'Your whole finance function in one place' }}</h1>
            <p class="hero-sub">{{ $ar ? 'فواتير بيع وشراء، مخزون، خزائن وبنوك، سندات، قيود يومية بترحيل تلقائي، وتقارير مالية معتمدة — بصلاحيات لكل موظف وفروع متعددة، عربي وإنجليزي.' : 'Sales and purchase invoices, inventory, cash and banks, vouchers, auto-posted journals and standard financial reports, with roles and multi-branch support.' }}</p>
            <div class="hero-actions">
                <a href="{{ route('demo.login', 'admin') }}" class="btn btn-primary" style="padding:13px 22px;font-size:14px">{{ $ar ? 'افتح الديمو على طول' : 'Open the live demo' }}</a>
                <a href="https://wa.me/201225933893?text={{ urlencode($ar ? 'مهتم بنظام بنيان للحسابات وعايز عرض سعر' : 'I am interested in Bunyan Accounting') }}" target="_blank" rel="noopener" class="btn" style="padding:13px 22px;font-size:14px">
                    {{ $ar ? 'اطلب عرض سعر' : 'Request a quote' }}
                </a>
            </div>
            <p class="hero-note">{{ $ar ? 'الديمو ببيانات شركة مقاولات كاملة — مفيش تسجيل ومفيش بيانات حقيقية.' : 'The demo carries a full contracting company dataset — no signup needed.' }}</p>
        </div>
        <div class="hero-art">
            <div class="mock">
                <div class="mock-bar"><i></i><i></i><i></i></div>
                <div class="mock-body">
                    <div class="mock-kpis">
                        <div class="mock-kpi"><span>{{ $ar ? 'إيراد الشهر' : 'Revenue' }}</span><strong>1.69M</strong></div>
                        <div class="mock-kpi"><span>{{ $ar ? 'مستحقات' : 'Receivables' }}</span><strong>4.48M</strong></div>
                        <div class="mock-kpi"><span>{{ $ar ? 'ض.ق.م' : 'VAT' }}</span><strong>208K</strong></div>
                    </div>
                    <div style="display:flex;gap:6px;align-items:flex-end;height:90px;margin-top:6px">
                        @foreach([42,58,49,72,66,88,95] as $h)
                            <div style="flex:1;height:{{ $h }}%;border-radius:5px 5px 2px 2px;background:linear-gradient(180deg,var(--gold-2),rgba(217,164,65,.25))"></div>
                        @endforeach
                    </div>
                    <div class="mock-line" style="width:80%"></div>
                    <div class="mock-line" style="width:60%"></div>
                    <div class="mock-line" style="width:70%"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="features">
        <div class="feature-grid">
            @php
                $features = [
                    ['invoice', $ar ? 'فواتير وضريبة القيمة المضافة' : 'Invoices & VAT', $ar ? 'بيع وشراء ببنود وخصومات وضريبة ١٤٪، وحالات: مسودة، مرسلة، مدفوعة، متأخرة.' : 'Sales and purchases with lines, discounts, 14% VAT and full status tracking.'],
                    ['book', $ar ? 'قيود وترحيل تلقائي' : 'Journals & auto-posting', $ar ? 'كل فاتورة أو سند بيتحوّل لقيد يومية متوازن على دليل حسابات جاهز.' : 'Every invoice or voucher becomes a balanced journal entry on a ready chart of accounts.'],
                    ['wallet', $ar ? 'خزائن وبنوك' : 'Cash & banks', $ar ? 'أرصدة الخزائن والبنوك لحظيًا مع سندات قبض وصرف مربوطة بالقيود.' : 'Live cash and bank balances with receipts and payments linked to the ledger.'],
                    ['chart', $ar ? 'تقارير مالية' : 'Financial reports', $ar ? 'ميزان مراجعة، أرباح وخسائر، ميزانية عمومية، كشف حساب عميل، وتقرير ضريبة.' : 'Trial balance, P&L, balance sheet, customer statements and VAT report.'],
                    ['users', $ar ? 'صلاحيات وفروع' : 'Roles & branches', $ar ? 'مدير، محاسب، مشاهد — وكل مستند مربوط بفرعه.' : 'Admin, accountant and viewer roles, with every document tied to a branch.'],
                    ['box', $ar ? 'مخزون بسيط' : 'Simple inventory', $ar ? 'أصناف وأرصدة وتنبيه لحد الطلب وقيمة مخزون محسوبة.' : 'Items, stock levels, reorder alerts and stock valuation.'],
                ];
            @endphp
            @foreach($features as [$icon, $title, $body])
                <div class="card feature">
                    <div class="fi"><x-icon :name="$icon" :size="19" /></div>
                    <h3>{{ $title }}</h3>
                    <p>{{ $body }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="card cta-band">
        <div>
            <div class="section-title" style="margin-bottom:4px">{{ $ar ? 'عايز تشوف النظام شغال على بيانات شركة حقيقية؟' : 'Want to see it running on real company data?' }}</div>
            <p class="muted small">{{ $ar ? 'الديمو مفتوح على طول، وكلمة المرور Demo@2026. للعرض السعري كلّمنا على واتساب.' : 'The demo is open, password Demo@2026. For pricing, message us on WhatsApp.' }}</p>
        </div>
        <div class="row">
            <a href="{{ route('demo.login', 'admin') }}" class="btn btn-primary">{{ $ar ? 'جرّب دلوقتي' : 'Try it now' }}</a>
            <a href="https://wa.me/201225933893?text={{ urlencode($ar ? 'مهتم بنظام بنيان للحسابات' : 'I am interested in Bunyan Accounting') }}" target="_blank" rel="noopener" class="btn">WhatsApp</a>
        </div>
    </section>

    <footer class="landing-footer">
        {{ $ar ? 'بنيان سوفتوير — أنظمة ويب ومحاسبة للشركات.' : 'Bunyan Software — web and accounting systems.' }} · 201225933893
    </footer>
</div>
</body>
</html>
