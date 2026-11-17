<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1b7f4b">
    <title>@yield('title', 'WarungKu') · WarungKu</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
    (() => {
        try {
            const saved = localStorage.getItem('warungku_theme');
            const theme = saved === 'dark' ? 'dark' : 'light';
            document.documentElement.setAttribute('data-theme', theme);
        } catch (_) {}
    })();
    </script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    @stack('head')
</head>
<body>
    @yield('body')
    <script>
    (() => {
        function syncThemeButtons(theme) {
            const isDark = theme === 'dark';
            document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
                btn.setAttribute('aria-pressed', String(isDark));
                btn.setAttribute('title', isDark ? 'Ubah ke Mode Light' : 'Ubah ke Mode Dark');
                btn.setAttribute('aria-label', isDark ? 'Ubah ke Mode Light' : 'Ubah ke Mode Dark');
                const label = btn.querySelector('[data-theme-label]');
                if (label) {
                    label.textContent = isDark ? 'Light' : 'Dark';
                }
            });
        }

        const current = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
        syncThemeButtons(current);

        document.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-theme-toggle]');
            if (!btn) return;
            const active = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
            const next = active === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', next);
            try {
                localStorage.setItem('warungku_theme', next);
            } catch (_) {}
            syncThemeButtons(next);
        });
    })();
    </script>
    @stack('scripts')
</body>
</html>
