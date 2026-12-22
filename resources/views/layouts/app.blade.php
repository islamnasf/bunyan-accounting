@php
    $locale = app()->getLocale();
    $dir = $locale === 'ar' ? 'rtl' : 'ltr';
    $user = auth()->user();
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $dir }}" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? (app()->getLocale() === 'ar' ? 'بنيان للحسابات' : 'Bunyan Accounting') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/app.css?v=9">
    <script>(function(){try{var t=localStorage.getItem('bunyan-theme')||'dark';document.documentElement.setAttribute('data-theme',t);}catch(e){}})();</script>
    @livewireStyles
</head>
<body>
<div class="shell">
    <div class="nav-overlay" id="navOverlay" onclick="toggleNav(false)"></div>
    <aside class="sidebar" id="appSidebar">
        <a href="{{ route('dashboard') }}" class="brand">
            <span class="brand-mark">
                <svg viewBox="0 0 24 24" fill="none" stroke="#2a1c05" stroke-width="1.8"><path d="M4 20V10a8 8 0 0 1 16 0v10"/><path d="M9 20v-9a3 3 0 0 1 6 0v9"/></svg>
            </span>
            <span>
                <span class="brand-name">{{ __('ui.brand') }}</span>
                <span class="brand-sub">{{ __('ui.product') }}</span>
            </span>
        </a>

        <div class="nav-group">
            <div class="nav-label">{{ __('ui.main') }}</div>
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <x-icon name="dashboard" /> {{ __('ui.dashboard') }}
            </a>
            <a href="{{ route('invoices.index') }}" class="nav-item {{ request()->routeIs('invoices.*') ? 'active' : '' }}">
                <x-icon name="invoice" /> {{ __('ui.sales_invoices') }}
            </a>
            <a href="{{ route('purchases.index') }}" class="nav-item {{ request()->routeIs('purchases.*') ? 'active' : '' }}">
                <x-icon name="cart" /> {{ __('ui.purchase_invoices') }}
            </a>
        </div>

        <div class="nav-group">
            <div class="nav-label">{{ __('ui.operations') }}</div>
            <a href="{{ route('partners.index') }}" class="nav-item {{ request()->routeIs('partners.*') ? 'active' : '' }}">
                <x-icon name="users" /> {{ __('ui.partners') }}
            </a>
            <a href="{{ route('items.index') }}" class="nav-item {{ request()->routeIs('items.*') ? 'active' : '' }}">
                <x-icon name="box" /> {{ __('ui.items') }}
            </a>
            <a href="{{ route('cash.index') }}" class="nav-item {{ request()->routeIs('cash.*') ? 'active' : '' }}">
                <x-icon name="wallet" /> {{ __('ui.cash') }}
            </a>
            <a href="{{ route('journal.index') }}" class="nav-item {{ request()->routeIs('journal.*') ? 'active' : '' }}">
                <x-icon name="book" /> {{ __('ui.journal') }}
            </a>
        </div>

        <div class="nav-group">
            <div class="nav-label">{{ __('ui.accounting') }}</div>
            <a href="{{ route('accounts.index') }}" class="nav-item {{ request()->routeIs('accounts.*') ? 'active' : '' }}">
                <x-icon name="tree" /> {{ __('ui.chart_of_accounts') }}
            </a>
            <a href="{{ route('reports.show', 'trial-balance') }}" class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <x-icon name="chart" /> {{ __('ui.reports') }}
            </a>
        </div>

        @if($user?->isAdmin())
        <div class="nav-group">
            <div class="nav-label">{{ __('ui.settings') }}</div>
            <a href="{{ route('admin.users') }}" class="nav-item {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                <x-icon name="shield" /> {{ __('ui.users_roles') }}
            </a>
            <a href="{{ route('admin.branches') }}" class="nav-item {{ request()->routeIs('admin.branches') ? 'active' : '' }}">
                <x-icon name="building" /> {{ __('ui.branches') }}
            </a>
        </div>
        @endif

        <div style="margin-top:auto;padding:14px 10px 0;border-top:1px solid var(--border)">
            <div class="row" style="gap:10px">
                <span class="avatar">{{ mb_substr($user?->name ?? 'B', 0, 1) }}</span>
                <span style="min-width:0">
                    <span style="display:block;font-size:12.8px;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $user?->name }}</span>
                    <span style="display:block;font-size:11px;color:var(--muted)">{{ $user?->roleLabel() }}</span>
                </span>
            </div>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <button class="nav-toggle" type="button" aria-label="menu" onclick="toggleNav()">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M3 6h18v2H3V6Zm0 5h18v2H3v-2Zm0 5h18v2H3v-2Z"/></svg>
            </button>
            <div class="pill">
                <x-icon name="building" :size="15" />
                {{ \App\Models\Branch::where('is_active', true)->orderBy('id')->value(app()->getLocale() === 'ar' ? 'name_ar' : 'name_en') }}
            </div>
            <span class="spacer"></span>
            <a href="{{ route('lang', app()->getLocale() === 'ar' ? 'en' : 'ar') }}" class="pill">
                {{ app()->getLocale() === 'ar' ? 'English' : 'عربي' }}
            </a>
            <button class="icon-btn" type="button" onclick="(function(){var h=document.documentElement;var t=h.getAttribute('data-theme')==='dark'?'light':'dark';h.setAttribute('data-theme',t);localStorage.setItem('bunyan-theme',t);})()" title="{{ __('ui.theme') }}">
                <x-icon name="moon" :size="16" />
            </button>
            <form method="POST" action="{{ route('logout') }}" class="inline-form">
                @csrf
                <button class="icon-btn" type="submit" title="{{ __('ui.logout') }}"><x-icon name="logout" :size="16" /></button>
            </form>
        </header>

        <div class="content">
            {{ $slot }}
        </div>
    </main>
</div>
@livewireScripts
<script>
    function toggleNav(force) {
        var sb = document.getElementById('appSidebar');
        var ov = document.getElementById('navOverlay');
        var open = typeof force === 'boolean' ? force : !sb.classList.contains('open');
        sb.classList.toggle('open', open);
        ov.classList.toggle('show', open);
        document.body.style.overflow = open ? 'hidden' : '';
    }
    document.addEventListener('click', function (e) {
        var sb = document.getElementById('appSidebar');
        if (!sb || !sb.classList.contains('open')) return;
        if (e.target.closest('#appSidebar') || e.target.closest('.nav-toggle')) return;
        toggleNav(false);
    });
</script>
</body>
</html>
