<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', __('Overview')) · Mizan</title>

{{-- Apply the saved theme before first paint so the page never flashes. --}}
<script>
    try {
        var saved = localStorage.getItem('mizan-theme');
        if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    } catch (e) {}
</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        darkMode: 'class',
        theme: {
            extend: {
                fontFamily: {
                    // Manrope for Latin and Cyrillic, Plex Arabic for Arabic and Urdu,
                    // the system font for Chinese and Japanese.
                    sans: ['Manrope', '"IBM Plex Sans Arabic"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    mono: ['"IBM Plex Mono"', 'ui-monospace', 'monospace'],
                },
                colors: { ink: { 900: '#0b1210', 800: '#111a17', 700: '#1a2622', 600: '#263631' } },
            },
        },
    };
</script>
@verbatim
<style type="text/tailwindcss">
    [x-cloak] { display: none !important; }

    /* Letter-spacing breaks joined scripts such as Arabic and Urdu. */
    [dir="rtl"] * { letter-spacing: 0 !important; }

    /* Amounts always read left to right, even inside right-to-left text. */
    .money { direction: ltr; unicode-bidi: isolate; }
    [dir="rtl"] p.money { text-align: right; }

    @layer components {
        .card { @apply rounded-2xl border border-stone-200 bg-white p-5 dark:border-ink-600 dark:bg-ink-800; }
        .label { @apply mb-1.5 block text-xs font-semibold uppercase tracking-wide text-stone-500 dark:text-stone-400; }
        .input { @apply w-full rounded-xl border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 dark:border-ink-600 dark:bg-ink-900 dark:text-stone-100; }
        .btn { @apply inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500/40; }
        .btn-primary { @apply btn bg-emerald-600 text-white hover:bg-emerald-700; }
        .btn-ghost { @apply btn border border-stone-300 text-stone-700 hover:bg-stone-100 dark:border-ink-600 dark:text-stone-200 dark:hover:bg-ink-700; }
        .money { @apply font-mono tabular-nums; }
        .pill { @apply inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-semibold; }
    }
</style>
@endverbatim
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
