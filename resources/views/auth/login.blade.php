@extends('layouts.guest')
@section('title', __('Sign in'))

@section('content')
    <h2 class="text-2xl font-extrabold tracking-tight">{{ __('Sign in') }}</h2>
    <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">{{ __('Welcome back. Enter your details to continue.') }}</p>

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label class="label" for="email">{{ __('Email') }}</label>
            <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" dir="ltr" required autofocus autocomplete="email">
            @error('email') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label" for="password">{{ __('Password') }}</label>
            <input class="input" id="password" type="password" name="password" dir="ltr" required autocomplete="current-password">
            @error('password') <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
        </div>
        <label class="flex items-center gap-2 text-sm text-stone-600 dark:text-stone-300">
            <input type="checkbox" name="remember" value="1" class="rounded border-stone-300 text-emerald-600 focus:ring-emerald-500">
            {{ __('Keep me signed in') }}
        </label>
        <button class="btn-primary w-full">{{ __('Sign in') }}</button>
    </form>

    <p class="mt-6 text-center text-sm text-stone-500 dark:text-stone-400">
        {{ __('New here?') }}
        <a class="font-semibold text-emerald-700 hover:underline dark:text-emerald-400" href="{{ route('register') }}">{{ __('Create an account') }}</a>
    </p>
@endsection
