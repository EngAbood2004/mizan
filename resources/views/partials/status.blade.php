{{-- Expects $t (Transaction). --}}
@php
    $tone = [
        'completed' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300',
        'pending' => 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300',
        'failed' => 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300',
    ][$t->status] ?? 'bg-stone-100 text-stone-700';
@endphp
<span class="pill {{ $tone }}">{{ $t->status_label }}</span>
