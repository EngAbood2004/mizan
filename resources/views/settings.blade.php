@extends('layouts.app')
@section('title', __('Settings'))
@section('heading', __('Settings'))
@section('subheading', __('Your profile, monthly limit and categories'))

@section('content')
    <div class="grid gap-4 xl:grid-cols-2">
        <form method="POST" action="{{ route('settings.update') }}" class="card space-y-5 self-start">
            @csrf
            @method('PUT')
            <h2 class="font-bold">{{ __('Profile') }}</h2>

            <div>
                <label class="label" for="name">{{ __('Name') }}</label>
                <input class="input" id="name" name="name" maxlength="80" required value="{{ old('name', $user->name) }}">
            </div>
            <div>
                <label class="label" for="email">{{ __('Email') }}</label>
                <input class="input opacity-70" id="email" value="{{ $user->email }}" dir="ltr" disabled>
            </div>
            <div>
                <label class="label" for="monthly_limit">{{ __('Monthly limit') }} ({{ config('mizan.currency') }})</label>
                <input class="input money" id="monthly_limit" name="monthly_limit" type="number" step="0.01" min="0" required
                       value="{{ old('monthly_limit', $user->monthly_limit) }}">
                <p class="mt-1.5 text-xs text-stone-500 dark:text-stone-400">{{ __('The Overview page tracks spending this month against it.') }}</p>
            </div>

            <button class="btn-primary">{{ __('Save settings') }}</button>
        </form>

        <section class="card">
            <h2 class="font-bold">{{ __('Categories') }}</h2>

            <form method="POST" action="{{ route('categories.store') }}" class="mt-4 flex flex-wrap items-end gap-3">
                @csrf
                <div class="min-w-40 flex-1">
                    <label class="label" for="category_name">{{ __('New category') }}</label>
                    <input class="input" id="category_name" name="category_name" maxlength="40" required value="{{ old('category_name') }}">
                </div>
                <div>
                    <label class="label" for="kind">{{ __('Type') }}</label>
                    <select class="input" id="kind" name="kind">
                        <option value="expense" @selected(old('kind') === 'expense')>{{ __('Spending') }}</option>
                        <option value="income" @selected(old('kind') === 'income')>{{ __('Income') }}</option>
                    </select>
                </div>
                <div>
                    <label class="label" for="color">{{ __('Colour') }}</label>
                    <input class="h-[38px] w-14 cursor-pointer rounded-xl border border-stone-300 bg-white p-1 dark:border-ink-600 dark:bg-ink-900"
                           id="color" name="color" type="color" value="{{ old('color', '#0ea5e9') }}">
                </div>
                <button class="btn-primary">{{ __('Add') }}</button>
            </form>

            <ul class="mt-5 divide-y divide-stone-100 dark:divide-ink-600">
                @forelse ($categories as $c)
                    <li class="flex items-center gap-3 py-2.5 text-sm">
                        <span class="h-3 w-3 shrink-0 rounded-full" style="background: {{ $c->color }}"></span>
                        <span class="min-w-0 flex-1 truncate font-semibold">{{ $c->name }}</span>
                        <span class="pill bg-stone-100 text-stone-700 dark:bg-ink-700 dark:text-stone-200">{{ $c->kind === 'income' ? __('Income') : __('Spending') }}</span>
                        <span class="text-xs text-stone-500 dark:text-stone-400">{{ __('Entries: :count', ['count' => $c->used]) }}</span>
                        <form method="POST" action="{{ route('categories.destroy', $c) }}"
                              data-confirm="{{ __('Remove this category? Its transactions become uncategorised.') }}" onsubmit="return confirm(this.dataset.confirm)">
                            @csrf
                            @method('DELETE')
                            <button class="font-semibold text-rose-600 hover:underline">{{ __('Remove') }}</button>
                        </form>
                    </li>
                @empty
                    <li class="py-6 text-center text-sm text-stone-500 dark:text-stone-400">{{ __('No categories yet.') }}</li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
