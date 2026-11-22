@extends('layouts.guest')
@section('title', __('Create an account'))

@section('content')
    <h2 class="text-2xl font-extrabold tracking-tight">{{ __('Create an account') }}</h2>
    <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">{{ __('It takes less than a minute.') }}</p>

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label class="label" for="name">{{ __('Name') }}</label>
            <input class="input" id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
            @error('name') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label" for="email">{{ __('Email') }}</label>
            <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" dir="ltr" required autocomplete="email">
            @error('email') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label" for="password">{{ __('Password') }}</label>
            <input class="input" id="password" type="password" name="password" dir="ltr" required minlength="8" autocomplete="new-password">
            @error('password') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label" for="password_confirmation">{{ __('Confirm password') }}</label>
            <input class="input" id="password_confirmation" type="password" name="password_confirmation" dir="ltr" required autocomplete="new-password">
        </div>
        <button class="btn-primary w-full">{{ __('Create an account') }}</button>
    </form>

    <p class="mt-6 text-center text-sm text-stone-500 dark:text-stone-400">
        {{ __('Already have an account?') }}
        <a class="font-semibold text-emerald-700 hover:underline dark:text-emerald-400" href="{{ route('login') }}">{{ __('Sign in') }}</a>
    </p>
@endsection
