@extends('layouts.app')
@section('title', __('Accounts'))
@section('heading', __('Accounts'))
@section('subheading', __('Accounts: :count', ['count' => $accounts->count()]))

@section('actions')
    <a href="{{ route('accounts.create') }}" class="btn-primary">+ {{ __('New account') }}</a>
@endsection

@php
    $cur = config('mizan.currency');
    $money = fn ($v) => ($v < 0 ? '−' : '').$cur.number_format(abs($v), 2);
@endphp

@section('content')
    <section class="card flex flex-wrap items-baseline justify-between gap-3">
        <h2 class="font-bold">{{ __('Total balance') }}</h2>
        <p class="money text-2xl font-semibold {{ $total < 0 ? 'text-rose-600' : '' }}">{{ $money($total) }}</p>
    </section>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($accounts as $a)
            <article class="card flex flex-col">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h2 class="truncate font-bold">{{ $a->name }}</h2>
                        <p class="text-xs text-stone-500 dark:text-stone-400">{{ $a->type_label }}</p>
                    </div>
                    <span class="pill bg-stone-100 text-stone-700 dark:bg-ink-700 dark:text-stone-200">
                        {{ __('Entries: :count', ['count' => $a->entries]) }}
                    </span>
                </div>

                <p class="money mt-5 text-3xl font-semibold {{ $a->balance < 0 ? 'text-rose-600' : '' }}">{{ $money($a->balance) }}</p>
                <p class="mt-1 text-xs text-stone-500 dark:text-stone-400">
                    {!! __('Opened with :amount', ['amount' => '<span class="money">'.e($money((float) $a->opening_balance)).'</span>']) !!}
                </p>

                <div class="mt-5 flex items-center gap-4 border-t border-stone-100 pt-4 text-sm font-semibold dark:border-ink-600">
                    <a href="{{ route('transactions.index', ['account' => $a->id]) }}" class="text-emerald-700 hover:underline dark:text-emerald-400">{{ __('Transactions') }}</a>
                    <a href="{{ route('accounts.edit', $a) }}" class="text-stone-700 hover:underline dark:text-stone-200">{{ __('Edit') }}</a>
                    <form method="POST" action="{{ route('accounts.destroy', $a) }}" class="ms-auto"
                          data-confirm="{{ __('Delete this account and all of its transactions?') }}" onsubmit="return confirm(this.dataset.confirm)">
                        @csrf
                        @method('DELETE')
                        <button class="text-rose-600 hover:underline">{{ __('Delete') }}</button>
                    </form>
                </div>
            </article>
        @endforeach
    </section>
@endsection
