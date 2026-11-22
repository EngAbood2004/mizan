<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $dir }}" class="h-full">
<head>
    @include('partials.head')
</head>
@php
    $nav = [
        ['dashboard', 'dashboard', __('Overview'), 'M4 13h6V4H4v9Zm0 7h6v-4H4v4Zm10 0h6v-9h-6v9Zm0-16v4h6V4h-6Z'],
        ['transactions.index', 'transactions.*', __('Transactions'), 'M7 7h13M7 7l3-3M7 7l3 3M17 17H4m13 0-3-3m3 3-3 3'],
        ['accounts.index', 'accounts.*', __('Accounts'), 'M3 7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Zm0 3h18M7 15h4'],
        ['settings', 'settings', __('Settings'), 'M4 6h10m4 0h2M4 12h4m4 0h8M4 18h12m4 0h0M16 4v4M10 10v4M18 16v4'],
    ];
@endphp
<body class="min-h-full bg-stone-100 font-sans text-stone-900 antialiased dark:bg-ink-900 dark:text-stone-100">
<div class="lg:flex">
    {{-- Sidebar (sits on the right automatically in right-to-left languages) --}}
    <aside class="bg-ink-900 text-stone-200 lg:sticky lg:top-0 lg:flex lg:h-screen lg:w-60 lg:shrink-0 lg:flex-col dark:border-e dark:border-ink-600">
        <div class="flex items-center justify-between px-5 py-5 text-white">
            <a href="{{ route('dashboard') }}">@include('partials.brand')</a>
        </div>

        <nav class="flex gap-1 overflow-x-auto px-3 pb-3 lg:flex-1 lg:flex-col lg:pb-0" aria-label="{{ __('Overview') }}">
            @foreach ($nav as [$route, $pattern, $label, $icon])
                @php $active = request()->routeIs($pattern); @endphp
                <a href="{{ route($route) }}" @if ($active) aria-current="page" @endif
                   class="flex shrink-0 items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition
                          {{ $active ? 'bg-emerald-500 text-ink-900' : 'text-stone-300 hover:bg-ink-700 hover:text-white' }}">
                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon }}"/></svg>
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="hidden border-t border-ink-600 p-4 lg:block">
            <p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
            <p class="truncate text-xs text-stone-400">{{ auth()->user()->email }}</p>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button class="text-xs font-semibold text-stone-300 underline-offset-4 hover:text-white hover:underline">{{ __('Sign out') }}</button>
            </form>
        </div>
    </aside>

    {{-- Page --}}
    <div class="min-w-0 flex-1">
        <header class="flex flex-wrap items-center justify-between gap-3 px-5 pt-6 lg:px-8">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight">@yield('heading')</h1>
                <p class="text-sm text-stone-500 dark:text-stone-400">@yield('subheading')</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @yield('actions')
                @include('partials.locale')
                <button type="button" class="btn-ghost px-2.5" aria-label="{{ __('Dark mode') }}" title="{{ __('Dark mode') }}"
                        onclick="var d=document.documentElement.classList.toggle('dark');try{localStorage.setItem('mizan-theme',d?'dark':'light')}catch(e){};window.dispatchEvent(new Event('themechange'))">
                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5Z"/></svg>
                </button>
                <form method="POST" action="{{ route('logout') }}" class="lg:hidden">
                    @csrf
                    <button class="btn-ghost">{{ __('Sign out') }}</button>
                </form>
            </div>
        </header>

        <main class="space-y-5 px-5 py-6 lg:px-8">
            @if (session('status'))
                <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-200">
                    {{ session('status') }}
                </div>
            @endif
            @if ($errors->any())
                <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 dark:border-rose-900 dark:bg-rose-950 dark:text-rose-200">
                    <ul class="list-inside list-disc space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
