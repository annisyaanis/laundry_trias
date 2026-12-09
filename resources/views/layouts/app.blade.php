<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Trias Laundry')</title>

    @php
        $serverTheme = auth()->check() && \Illuminate\Support\Facades\Schema::hasColumn('users', 'theme') && auth()->user()->theme
            ? auth()->user()->theme
            : session('theme', 'light');
    @endphp

    <script>
        (function () {
            const serverTheme = "{{ $serverTheme }}";
            const savedTheme = localStorage.getItem('trias_theme') || serverTheme || 'light';
            if (savedTheme === 'dark') {
                document.documentElement.classList.add('dark');
                document.documentElement.setAttribute('data-theme', 'dark');
            } else {
                document.documentElement.classList.remove('dark');
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class'
        };
    </script>

    <style>
        /* Mode Gelap: latar, teks, border, input, dan tombol tetap kontras */
        html.dark body {
            background-color: #0a0a0a;
            color: #f5f5f5;
        }
        html.dark .bg-white {
            background-color: #171717 !important;
            color: #f5f5f5 !important;
        }
        html.dark .bg-neutral-50 {
            background-color: #121212 !important;
            color: #f5f5f5 !important;
        }
        html.dark .bg-neutral-100 {
            background-color: #1c1c1c !important;
            color: #f5f5f5 !important;
        }
        html.dark .bg-neutral-200 {
            background-color: #262626 !important;
            color: #f5f5f5 !important;
        }
        html.dark .bg-neutral-300 {
            background-color: #3a3a3a !important;
            color: #f5f5f5 !important;
        }
        html.dark .bg-neutral-800 {
            background-color: #262626 !important;
            color: #ffffff !important;
        }
        html.dark .text-neutral-900,
        html.dark .text-neutral-800 {
            color: #f5f5f5 !important;
        }
        html.dark .text-neutral-700,
        html.dark .text-neutral-600 {
            color: #d4d4d4 !important;
        }
        html.dark .text-neutral-500,
        html.dark .text-neutral-400 {
            color: #a3a3a3 !important;
        }
        html.dark .border-neutral-300,
        html.dark .border-neutral-200,
        html.dark .border-neutral-400 {
            border-color: #3f3f46 !important;
        }
        html.dark input,
        html.dark select,
        html.dark textarea {
            background-color: #1f1f1f !important;
            color: #f5f5f5 !important;
            border-color: #525252 !important;
        }
        html.dark table thead {
            background-color: #262626 !important;
            color: #f5f5f5 !important;
        }
        html.dark table tbody tr {
            border-color: #2e2e2e !important;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            html.dark body,
            html.dark .bg-white {
                background-color: #ffffff !important;
                color: #000000 !important;
            }
        }
    </style>
</head>
<body class="bg-neutral-100 text-neutral-800 min-h-screen antialiased transition-colors duration-150">
    @yield('content')

    <script>
        function getCurrentTheme() {
            return document.documentElement.classList.contains('dark') ? 'dark' : 'light';
        }

        function syncThemeButtons() {
            const isDark = getCurrentTheme() === 'dark';
            document.querySelectorAll('[data-theme-toggle]').forEach(btn => {
                btn.textContent = isDark ? '☀ Mode Terang' : '🌙 Mode Gelap';
            });
        }

        function toggleTheme() {
            const nextTheme = getCurrentTheme() === 'dark' ? 'light' : 'dark';
            if (nextTheme === 'dark') {
                document.documentElement.classList.add('dark');
                document.documentElement.setAttribute('data-theme', 'dark');
            } else {
                document.documentElement.classList.remove('dark');
                document.documentElement.setAttribute('data-theme', 'light');
            }
            localStorage.setItem('trias_theme', nextTheme);
            syncThemeButtons();
            window.dispatchEvent(new CustomEvent('trias:theme-changed', { detail: { theme: nextTheme } }));

            const tokenMeta = document.querySelector('meta[name="csrf-token"]');
            if (tokenMeta) {
                fetch("{{ route('theme.toggle') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': tokenMeta.getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ theme: nextTheme })
                }).catch(() => {});
            }
        }

        document.addEventListener('DOMContentLoaded', syncThemeButtons);
    </script>
</body>
</html>