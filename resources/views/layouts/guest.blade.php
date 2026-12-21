@php $locale = app()->getLocale(); $dir = $locale === 'ar' ? 'rtl' : 'ltr'; @endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $dir }}" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('ui.login') }} · {{ __('ui.product') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/app.css?v=7">
    <script>(function(){try{var t=localStorage.getItem('bunyan-theme')||'dark';document.documentElement.setAttribute('data-theme',t);}catch(e){}})();</script>
    @livewireStyles
</head>
<body>
<div class="auth-wrap">
    {{ $slot }}
</div>
@livewireScripts
</body>
</html>
