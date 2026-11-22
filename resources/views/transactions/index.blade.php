@extends('layouts.app')
@section('title', __('Transactions'))
@section('heading', __('Transactions'))
@section('subheading', __('Results: :count', ['count' => $transactions->total()]))

@section('actions')
    <a href="{{ route('transactions.export', $filters) }}" class="btn-ghost">{{ __('Export CSV') }}</a>
    <a href="{{ route('transactions.create') }}" class="btn-primary">+ {{ __('New transaction') }}</a>
@endsection

@php
    $cur = config('mizan.currency');
    $tabs = ['' => __('All'), 'income' => __('Income'), 'expense' => __('Spending'), 'transfer' => __('Transfers')];
    $activeType = $filters['type'] ?? '';
    $hasFilters = collect($filters)->except('type')->filter()->isNotEmpty();
    $arrow = $rtl ? '←' : '→';
@endphp

@section('content')
    <section class="card">
        {{-- Type tabs keep the other filters --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <nav class="flex gap-1 rounded-xl bg-stone-100 p-1 dark:bg-ink-900" aria-label="{{ __('Type') }}">
                @foreach ($tabs as $value => $label)
                    <a href="{{ route('transactions.index', array_filter(array_merge($filters, ['type' => $value]))) }}"
                       @if ($activeType === $value) aria-current="page" @endif
                       class="rounded-lg px-3 py-1.5 text-sm font-semibold transition
                              {{ $activeType === $value ? 'bg-white text-stone-900 shadow-sm dark:bg-ink-700 dark:text-white' : 'text-stone-500 hover:text-stone-900 dark:text-stone-400 dark:hover:text-white' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
            <p class="text-sm text-stone-500 dark:text-stone-400">
                {{ __('In') }} <span class="money font-semibold text-emerald-600 dark:text-emerald-400">+{{ $cur }}{{ number_format($totals['income'], 2) }}</span>
                · {{ __('Out') }} <span class="money font-semibold text-stone-900 dark:text-stone-100">−{{ $cur }}{{ number_format($totals['expense'], 2) }}</span>
            </p>
        </div>

        <form method="GET" action="{{ route('transactions.index') }}" class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-6">
            <input type="hidden" name="type" value="{{ $activeType }}">
            <div class="lg:col-span-2">
                <label class="label" for="q">{{ __('Search') }}</label>
                <input class="input" id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('Merchant or reference') }}">
            </div>
            <div>
                <label class="label" for="account">{{ __('Account') }}</label>
                <select class="input" id="account" name="account">
                    <option value="">{{ __('All') }}</option>
                    @foreach ($accounts as $a)
                        <option value="{{ $a->id }}" @selected(($filters['account'] ?? '') === $a->id)>{{ $a->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label" for="category">{{ __('Category') }}</label>
                <select class="input" id="category" name="category">
                    <option value="">{{ __('All') }}</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" @selected(($filters['category'] ?? '') === $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label" for="from">{{ __('From') }}</label>
                <input class="input" id="from" type="date" name="from" value="{{ $filters['from'] ?? '' }}">
            </div>
            <div>
                <label class="label" for="to">{{ __('To') }}</label>
                <input class="input" id="to" type="date" name="to" value="{{ $filters['to'] ?? '' }}">
            </div>
            <div>
                <label class="label" for="status">{{ __('Status') }}</label>
                <select class="input" id="status" name="status">
                    <option value="">{{ __('All') }}</option>
                    @foreach (\App\Models\Transaction::STATUS_LABELS as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ __($label) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2 lg:col-span-5">
                <button class="btn-primary">{{ __('Apply filters') }}</button>
                @if ($hasFilters)
                    <a href="{{ route('transactions.index', array_filter(['type' => $activeType])) }}" class="btn-ghost">{{ __('Clear') }}</a>
                @endif
            </div>
        </form>
    </section>

    <section class="card overflow-hidden p-0">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px] text-start text-sm">
                <thead class="border-b border-stone-200 text-xs uppercase tracking-wide text-stone-500 dark:border-ink-600 dark:text-stone-400">
                    <tr>
                        <th class="px-5 py-3 text-start font-semibold">{{ __('Date') }}</th>
                        <th class="px-5 py-3 text-start font-semibold">{{ __('Merchant') }}</th>
                        <th class="px-5 py-3 text-start font-semibold">{{ __('Category') }}</th>
                        <th class="px-5 py-3 text-start font-semibold">{{ __('Account') }}</th>
                        <th class="px-5 py-3 text-start font-semibold">{{ __('Channel') }}</th>
                        <th class="px-5 py-3 text-start font-semibold">{{ __('Status') }}</th>
                        <th class="px-5 py-3 text-end font-semibold">{{ __('Amount') }}</th>
                        <th class="px-5 py-3"><span class="sr-only">{{ __('Actions') }}</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 dark:divide-ink-600">
                    @forelse ($transactions as $t)
                        <tr class="hover:bg-stone-50 dark:hover:bg-ink-700">
                            <td class="whitespace-nowrap px-5 py-3 text-stone-600 dark:text-stone-300">{{ $t->occurred_on->translatedFormat('j M Y') }}</td>
                            <td class="px-5 py-3">
                                <p class="font-semibold">{{ $t->merchant }}</p>
                                <p class="font-mono text-xs text-stone-500 dark:text-stone-400" dir="ltr">{{ $t->reference }}</p>
                            </td>
                            <td class="px-5 py-3">
                                @if ($t->type === 'transfer')
                                    <span class="text-stone-500 dark:text-stone-400">{{ __('Transfer') }}</span>
                                @elseif ($t->category)
                                    <span class="inline-flex items-center gap-2">
                                        <span class="h-2 w-2 rounded-full" style="background: {{ $t->category->color }}"></span>{{ $t->category->name }}
                                    </span>
                                @else
                                    <span class="text-stone-400">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-stone-600 dark:text-stone-300">
                                {{ $t->account?->name }}@if ($t->type === 'transfer') {{ $arrow }} {{ $t->toAccount?->name }}@endif
                            </td>
                            <td class="px-5 py-3 text-stone-600 dark:text-stone-300">{{ $t->channel_label }}</td>
                            <td class="px-5 py-3">@include('partials.status', ['t' => $t])</td>
                            <td class="whitespace-nowrap px-5 py-3 text-end">@include('partials.amount', ['t' => $t])</td>
                            <td class="whitespace-nowrap px-5 py-3 text-end">
                                <a href="{{ route('transactions.edit', $t) }}" class="font-semibold text-emerald-700 hover:underline dark:text-emerald-400">{{ __('Edit') }}</a>
                                <form method="POST" action="{{ route('transactions.destroy', $t) }}" class="ms-3 inline"
                                      data-confirm="{{ __('Delete this transaction?') }}" onsubmit="return confirm(this.dataset.confirm)">
                                    @csrf
                                    @method('DELETE')
                                    <button class="font-semibold text-rose-600 hover:underline">{{ __('Delete') }}</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center text-stone-500 dark:text-stone-400">
                                {{ __('No transactions match these filters.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($transactions->hasPages())
            <div class="border-t border-stone-200 px-5 py-3 dark:border-ink-600">{{ $transactions->links() }}</div>
        @endif
    </section>
@endsection
