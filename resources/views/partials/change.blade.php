{{-- Expects $change (percent or null) and $goodWhenUp (bool). --}}
@if ($change === null)
    <p class="mt-2 text-xs text-stone-500 dark:text-stone-400">{{ __('No data for last month') }}</p>
@else
    @php $good = $change == 0 || ($change > 0) === $goodWhenUp; @endphp
    <p class="mt-2 text-xs text-stone-500 dark:text-stone-400">
        <span class="pill money {{ $good ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300' }}">
            {{ $change > 0 ? '↑' : ($change < 0 ? '↓' : '') }} {{ abs($change) }}%
        </span>
        {{ __('vs last month') }}
    </p>
@endif
