<!DOCTYPE html>
<html lang="{{ session('lang', 'ar') }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'BloomEvents | بلوم إيفنتس')</title>
    <meta name="description" content="@yield('description', 'منظم حفلات و فعاليات في الجزائر')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&family=Great+Vibes&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans" style="background-color: var(--bg-cream);">
    @include('partials.header')
    <main>
        @yield('content')
    </main>
    @include('partials.footer')
    @include('partials.whatsapp-float')

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('app', () => ({
                lang: '{{ session('lang', 'ar') }}',
                setLang(l) { this.lang = l; document.documentElement.lang = l; document.documentElement.dir = l === 'ar' ? 'rtl' : 'ltr'; fetch('/lang/' + l); },
            }));
        });
    </script>
</body>
</html>
