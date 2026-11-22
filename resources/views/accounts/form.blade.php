@extends('layouts.app')
@php $editing = $account->exists; @endphp
@section('title', $editing ? __('Edit account') : __('New account'))
@section('heading', $editing ? __('Edit account') : __('New account'))
@section('subheading', __('The balance is the opening balance plus everything recorded since'))

@section('content')
    <form method="POST" class="card max-w-xl space-y-5"
          action="{{ $editing ? route('accounts.update', $account) : route('accounts.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div>
            <label class="label" for="name">{{ __('Name') }}</label>
            <input class="input" id="name" name="name" maxlength="60" required value="{{ old('name', $account->name) }}">
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label" for="type">{{ __('Type') }}</label>
                <select class="input" id="type" name="type" required>
                    @foreach (\App\Models\Account::TYPES as $value => $label)
                        <option value="{{ $value }}" @selected(old('type', $account->type) === $value)>{{ __($label) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label" for="opening_balance">{{ __('Opening balance') }} ({{ config('mizan.currency') }})</label>
                <input class="input money" id="opening_balance" name="opening_balance" type="number" step="0.01" required
                       value="{{ old('opening_balance', $account->opening_balance) }}">
            </div>
        </div>

        <div class="flex gap-2">
            <button class="btn-primary">{{ $editing ? __('Save changes') : __('New account') }}</button>
            <a href="{{ route('accounts.index') }}" class="btn-ghost">{{ __('Cancel') }}</a>
        </div>
    </form>
@endsection
