@extends('layouts.app')
@section('title', __('Overview'))
@section('heading', __('Overview'))
@section('subheading', now()->translatedFormat('F Y'))

@section('actions')
    <a href="{{ route('transactions.create') }}" class="btn-primary">+ {{ __('New transaction') }}</a>
@endsection

@php
    $cur = config('mizan.currency');
    $money = fn ($v, $d = 2) => ($v < 0 ? '−' : '').$cur.number_format(abs($v), $d);
    $ring = 2 * M_PI * 52;
    $arrow = $rtl ? '←' : '→';
    $seriesNames = [__('Income'), __('Spending')];
@endphp

@section('content')
    {{-- Headline numbers --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card bg-ink-900 text-white dark:border-emerald-600 dark:bg-emerald-600">
            <p class="text-xs font-semibold uppercase tracking-wide text-stone-300 dark:text-emerald-50">{{ __('Net balance') }}</p>
            <p class="money mt-2 text-3xl font-semibold">{{ $money($netWorth) }}</p>
            <p class="mt-2 text-xs text-stone-300 dark:text-emerald-50">{{ __('Accounts: :count', ['count' => $accounts->count()]) }}</p>
        </div>

        <div class="card">
            <p class="text-xs font-semibold uppercase tracking-wide text-stone-500 dark:text-stone-400">{{ __('Income this month') }}</p>
            <p class="money mt-2 text-3xl font-semibold">{{ $money($thisIncome) }}</p>
            @include('partials.change', ['change' => $incomeChange, 'goodWhenUp' => true])
        </div>

        <div class="card">
            <p class="text-xs font-semibold uppercase tracking-wide text-stone-500 dark:text-stone-400">{{ __('Spending this month') }}</p>
            <p class="money mt-2 text-3xl font-semibold">{{ $money($thisExpense) }}</p>
            @include('partials.change', ['change' => $expenseChange, 'goodWhenUp' => false])
        </div>

        <div class="card">
            <p class="text-xs font-semibold uppercase tracking-wide text-stone-500 dark:text-stone-400">{{ __('Savings rate') }}</p>
            <p class="money mt-2 text-3xl font-semibold">{{ $savingsRate === null ? '—' : $savingsRate.'%' }}</p>
            <p class="mt-2 text-xs text-stone-500 dark:text-stone-400">{{ __('Share of income kept this month') }}</p>
        </div>
    </section>

    <section class="grid gap-4 xl:grid-cols-3">
        {{-- Cash flow --}}
        <div class="card xl:col-span-2">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-bold">{{ __('Cash flow') }}</h2>
                    <p class="text-xs text-stone-500 dark:text-stone-400">{{ __('Income against spending, last 12 months') }}</p>
                </div>
                <ul class="flex gap-4 text-xs font-semibold text-stone-600 dark:text-stone-300">
                    <li class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-emerald-500"></span>{{ __('Income') }}</li>
                    <li class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-stone-800 dark:bg-stone-400"></span>{{ __('Spending') }}</li>
                </ul>
            </div>
            <div class="mt-4 h-64"><canvas id="flow" role="img" aria-label="{{ __('Income against spending, last 12 months') }}"></canvas></div>
        </div>

        {{-- Monthly limit --}}
        <div class="card flex flex-col">
            <div class="flex items-center justify-between">
                <h2 class="font-bold">{{ __('Monthly limit') }}</h2>
                <a href="{{ route('settings') }}" class="text-xs font-semibold text-emerald-700 hover:underline dark:text-emerald-400">{{ __('Change') }}</a>
            </div>
            <div class="mt-4 flex flex-1 items-center gap-5">
                <svg viewBox="0 0 120 120" class="h-32 w-32 shrink-0 -rotate-90" role="img" aria-label="{{ $limitUsed }}%">
                    <circle cx="60" cy="60" r="52" fill="none" stroke-width="12" class="stroke-stone-200 dark:stroke-ink-600"/>
                    <circle cx="60" cy="60" r="52" fill="none" stroke-width="12" stroke-linecap="round"
                            class="{{ $limitUsed >= 100 ? 'stroke-rose-500' : ($limitUsed >= 80 ? 'stroke-amber-500' : 'stroke-emerald-500') }}"
                            stroke-dasharray="{{ $ring }}" stroke-dashoffset="{{ $ring * (1 - $limitUsed / 100) }}"/>
                </svg>
                <div>
                    <p class="money text-3xl font-semibold">{{ $limitUsed }}%</p>
                    <p class="mt-1 text-sm text-stone-600 dark:text-stone-300">
                        {!! __(':spent of :limit', [
                            'spent' => '<span class="money font-semibold">'.e($money($thisExpense, 0)).'</span>',
                            'limit' => '<span class="money">'.e($money($limit, 0)).'</span>',
                        ]) !!}
                    </p>
                    <p class="mt-2 text-xs font-semibold {{ $thisExpense > $limit ? 'text-rose-600' : 'text-stone-500 dark:text-stone-400' }}">
                        @if ($limit <= 0)
                            {{ __('No limit set') }}
                        @elseif ($thisExpense > $limit)
                            {{ __(':amount over the limit', ['amount' => $money($thisExpense - $limit, 0)]) }}
                        @else
                            {{ __(':amount left to spend', ['amount' => $money($limit - $thisExpense, 0)]) }}
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="grid gap-4 xl:grid-cols-3">
        {{-- Recent activity --}}
        <div class="card xl:col-span-2">
            <div class="flex items-center justify-between">
                <h2 class="font-bold">{{ __('Recent activity') }}</h2>
                <a href="{{ route('transactions.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline dark:text-emerald-400">{{ __('View all') }}</a>
            </div>
            <ul class="mt-3 divide-y divide-stone-100 dark:divide-ink-600">
                @forelse ($recent as $t)
                    <li class="flex items-center gap-3 py-3">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl text-xs font-bold text-white" style="background: {{ $t->category?->color ?? '#94a3b8' }}">
                            {{ Str::upper(Str::substr($t->merchant, 0, 2)) }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">{{ $t->merchant }}</p>
                            <p class="truncate text-xs text-stone-500 dark:text-stone-400">
                                {{ $t->occurred_on->translatedFormat('j M') }} ·
                                {{ $t->type === 'transfer' ? $t->account?->name.' '.$arrow.' '.$t->toAccount?->name : ($t->category?->name ?? __('Uncategorised')) }}
                            </p>
                        </div>
                        @if ($t->status !== 'completed')
                            @include('partials.status', ['t' => $t])
                        @endif
                        @include('partials.amount', ['t' => $t])
                    </li>
                @empty
                    <li class="py-8 text-center text-sm text-stone-500 dark:text-stone-400">
                        {{ __('Nothing yet.') }}
                        <a class="font-semibold text-emerald-700 hover:underline dark:text-emerald-400" href="{{ route('transactions.create') }}">{{ __('Add your first transaction') }}</a>
                    </li>
                @endforelse
            </ul>
        </div>

        <div class="space-y-4">
            {{-- Where the money went --}}
            <div class="card">
                <h2 class="font-bold">{{ __('Where it went') }}</h2>
                <p class="text-xs text-stone-500 dark:text-stone-400">{{ __('Spending by category this month') }}</p>
                <ul class="mt-4 space-y-3">
                    @forelse ($categories as $c)
                        <li>
                            <div class="flex items-baseline justify-between gap-3 text-sm">
                                <span class="truncate font-semibold">{{ $c['name'] }}</span>
                                <span class="money text-stone-600 dark:text-stone-300">{{ $money($c['total'], 0) }}</span>
                            </div>
                            <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-stone-100 dark:bg-ink-600">
                                <div class="h-full rounded-full" style="width: {{ $thisExpense > 0 ? round($c['total'] / $thisExpense * 100) : 0 }}%; background: {{ $c['color'] }}"></div>
                            </div>
                        </li>
                    @empty
                        <li class="text-sm text-stone-500 dark:text-stone-400">{{ __('No spending recorded this month.') }}</li>
                    @endforelse
                </ul>
            </div>

            {{-- Accounts --}}
            <div class="card">
                <div class="flex items-center justify-between">
                    <h2 class="font-bold">{{ __('Accounts') }}</h2>
                    <a href="{{ route('accounts.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline dark:text-emerald-400">{{ __('Manage') }}</a>
                </div>
                <ul class="mt-3 divide-y divide-stone-100 dark:divide-ink-600">
                    @foreach ($accounts as $a)
                        <li class="flex items-center justify-between gap-3 py-2.5 text-sm">
                            <span class="min-w-0">
                                <span class="block truncate font-semibold">{{ $a->name }}</span>
                                <span class="text-xs text-stone-500 dark:text-stone-400">{{ $a->type_label }}</span>
                            </span>
                            <span class="money font-semibold {{ $a->balance < 0 ? 'text-rose-600' : '' }}">{{ $money($a->balance) }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            const cur = @json($cur);
            const rtl = @json($rtl);
            const labels = @json($labels);
            const income = @json($incomeSeries);
            const spending = @json($expenseSeries);
            const names = @json($seriesNames);
            let chart;

            function draw() {
                const dark = document.documentElement.classList.contains('dark');
                const tick = dark ? '#a8a29e' : '#78716c';
                if (chart) chart.destroy();
                chart = new Chart(document.getElementById('flow'), {
                    type: 'bar',
                    data: {
                        labels,
                        datasets: [
                            { label: names[0], data: income, backgroundColor: '#10b981', borderRadius: 5, maxBarThickness: 16 },
                            { label: names[1], data: spending, backgroundColor: dark ? '#a8a29e' : '#292524', borderRadius: 5, maxBarThickness: 16 },
                        ],
                    },
                    options: {
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                rtl: rtl,
                                callbacks: { label: (c) => c.dataset.label + ': ' + cur + c.parsed.y.toLocaleString('en', { maximumFractionDigits: 0 }) },
                            },
                        },
                        scales: {
                            x: { reverse: rtl, grid: { display: false }, border: { display: false }, ticks: { color: tick } },
                            y: {
                                position: rtl ? 'right' : 'left',
                                beginAtZero: true,
                                border: { display: false },
                                grid: { color: dark ? 'rgba(255,255,255,.08)' : 'rgba(0,0,0,.06)' },
                                ticks: { color: tick, maxTicksLimit: 5, callback: (v) => cur + (v >= 1000 ? (v / 1000) + 'k' : v) },
                            },
                        },
                    },
                });
            }

            draw();
            window.addEventListener('themechange', draw);
        })();
    </script>
@endpush
