{{-- Expects $t (Transaction). Colour is backed by the +/− sign, never colour alone. --}}
@php
    [$sign, $tone] = match ($t->type) {
        'income' => ['+', 'text-emerald-600 dark:text-emerald-400'],
        'expense' => ['−', 'text-stone-900 dark:text-stone-100'],
        default => ['', 'text-stone-500 dark:text-stone-400'],
    };
@endphp
<span class="money font-semibold {{ $tone }} {{ $t->status === 'failed' ? 'line-through opacity-60' : '' }}">{{ $sign }}{{ config('mizan.currency') }}{{ number_format((float) $t->amount, 2) }}</span>
