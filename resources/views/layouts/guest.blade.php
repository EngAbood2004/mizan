<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $dir }}" class="h-full">
<head>
    @include('partials.head')
</head>
<body class="min-h-full bg-stone-100 font-sans text-stone-900 antialiased dark:bg-ink-900 dark:text-stone-100">
    <div class="mx-auto flex max-w-5xl justify-end px-6 pt-6">@include('partials.locale')</div>

    <main class="mx-auto grid max-w-5xl items-center gap-10 px-6 py-10 lg:min-h-[80vh] lg:grid-cols-2">
        <section class="hidden lg:block">
            @include('partials.brand')
            <h1 class="mt-10 text-4xl font-extrabold leading-tight tracking-tight">
                {{ __('Know where your money went this month.') }}
            </h1>
            <p class="mt-4 max-w-sm text-stone-600 dark:text-stone-400">
                {{ __('Track income, spending and transfers across all your accounts, and keep an eye on your monthly limit.') }}
            </p>
        </section>

        <section class="card mx-auto w-full max-w-md p-8">
            <div class="mb-6 lg:hidden">@include('partials.brand')</div>
            @yield('content')
        </section>
    </main>
</body>
</html>
