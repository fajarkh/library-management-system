<form action="{{ route('locale.update') }}" method="POST" class="language-switcher {{ $class ?? '' }}">
    @csrf
    <input type="hidden" name="locale" value="{{ app()->isLocale('id') ? 'en' : 'id' }}">
    <button type="submit" class="btn btn-sm btn-outline-primary" style="border: 1px solid #8bb9d5; border-radius: 999px; background: #fff; color: #34566f; padding: 6px; cursor: pointer;" aria-label="{{ app()->isLocale('id') ? __('general.switch_to_english') : __('general.switch_to_indonesian') }}" title="{{ app()->isLocale('id') ? __('general.switch_to_english') : __('general.switch_to_indonesian') }}">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10"></circle>
            <path d="M2 12h20"></path>
            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
        </svg>
    </button>
</form>
