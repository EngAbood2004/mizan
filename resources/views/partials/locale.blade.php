{{-- Language switcher. Each option links to /locale/<code>, which saves the choice. --}}
<label class="sr-only" for="locale-switch">{{ __('Language') }}</label>
<select id="locale-switch" class="input w-auto py-1.5 font-semibold" onchange="window.location.href = this.value">
    @foreach ($locales as $code => $meta)
        <option value="{{ route('locale', $code) }}" @selected(app()->getLocale() === $code)>{{ $meta['name'] }}</option>
    @endforeach
</select>
