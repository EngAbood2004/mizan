@extends('layouts.app')
@php $editing = $transaction->exists; @endphp
@section('title', $editing ? __('Edit transaction') : __('New transaction'))
@section('heading', $editing ? __('Edit transaction') : __('New transaction'))
@section('subheading', $editing ? $transaction->reference : __('Record income, spending or a transfer between accounts'))

@section('content')
    <form method="POST" class="card max-w-2xl space-y-5"
          action="{{ $editing ? route('transactions.update', $transaction) : route('transactions.store') }}"
          x-data="{ type: @js(old('type', $transaction->type)) }">
        @csrf
        @if ($editing) @method('PUT') @endif

        <fieldset>
            <legend class="label">{{ __('Type') }}</legend>
            <div class="grid grid-cols-3 gap-2">
                @foreach (['expense', 'income', 'transfer'] as $value)
                    <label class="cursor-pointer rounded-xl border px-3 py-2 text-center text-sm font-semibold transition"
                           x-bind:class="type === '{{ $value }}' ? 'border-emerald-500 bg-emerald-50 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-200' : 'border-stone-300 text-stone-600 dark:border-ink-600 dark:text-stone-300'">
                        <input type="radio" name="type" value="{{ $value }}" class="sr-only" x-model="type">
                        {{ __(\App\Models\Transaction::TYPE_LABELS[$value]) }}
                    </label>
                @endforeach
            </div>
        </fieldset>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label" for="amount">{{ __('Amount') }} ({{ config('mizan.currency') }})</label>
                <input class="input money" id="amount" name="amount" type="number" step="0.01" min="0.01" required
                       value="{{ old('amount', $transaction->amount) }}">
            </div>
            <div>
                <label class="label" for="occurred_on">{{ __('Date') }}</label>
                <input class="input" id="occurred_on" name="occurred_on" type="date" required
                       value="{{ old('occurred_on', $transaction->occurred_on?->format('Y-m-d')) }}">
            </div>
        </div>

        <div>
            <label class="label" for="merchant">
                <span x-show="type === 'expense'">{{ __('Merchant') }}</span>
                <span x-show="type === 'income'" x-cloak>{{ __('Received from') }}</span>
                <span x-show="type === 'transfer'" x-cloak>{{ __('Description') }}</span>
            </label>
            <input class="input" id="merchant" name="merchant" maxlength="120" required value="{{ old('merchant', $transaction->merchant) }}">
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label" for="account_id">
                    <span x-show="type !== 'transfer'">{{ __('Account') }}</span>
                    <span x-show="type === 'transfer'" x-cloak>{{ __('From account') }}</span>
                </label>
                <select class="input" id="account_id" name="account_id" required>
                    @foreach ($accounts as $a)
                        <option value="{{ $a->id }}" @selected(old('account_id', $transaction->account_id) === $a->id)>{{ $a->name }}</option>
                    @endforeach
                </select>
            </div>

            <div x-show="type === 'transfer'" x-cloak>
                <label class="label" for="to_account_id">{{ __('To account') }}</label>
                <select class="input" id="to_account_id" name="to_account_id">
                    <option value="">{{ __('Choose…') }}</option>
                    @foreach ($accounts as $a)
                        <option value="{{ $a->id }}" @selected(old('to_account_id', $transaction->to_account_id) === $a->id)>{{ $a->name }}</option>
                    @endforeach
                </select>
            </div>

            <div x-show="type !== 'transfer'">
                <label class="label" for="category_id">{{ __('Category') }}</label>
                <select class="input" id="category_id" name="category_id">
                    <option value="">{{ __('Uncategorised') }}</option>
                    @foreach ($categories as $kind => $group)
                        <optgroup label="{{ $kind === 'income' ? __('Income') : __('Spending') }}">
                            @foreach ($group as $c)
                                <option value="{{ $c->id }}" @selected(old('category_id', $transaction->category_id) === $c->id)>{{ $c->name }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label" for="channel">{{ __('Channel') }}</label>
                <select class="input" id="channel" name="channel" required>
                    @foreach (\App\Models\Transaction::CHANNELS as $value => $label)
                        <option value="{{ $value }}" @selected(old('channel', $transaction->channel) === $value)>{{ __($label) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label" for="status">{{ __('Status') }}</label>
                <select class="input" id="status" name="status" required>
                    @foreach (\App\Models\Transaction::STATUS_LABELS as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $transaction->status) === $value)>{{ __($label) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="label" for="note">{{ __('Note (optional)') }}</label>
            <textarea class="input" id="note" name="note" rows="2" maxlength="500">{{ old('note', $transaction->note) }}</textarea>
        </div>

        <div class="flex gap-2">
            <button class="btn-primary">{{ $editing ? __('Save changes') : __('Add transaction') }}</button>
            <a href="{{ route('transactions.index') }}" class="btn-ghost">{{ __('Cancel') }}</a>
        </div>
    </form>
@endsection
