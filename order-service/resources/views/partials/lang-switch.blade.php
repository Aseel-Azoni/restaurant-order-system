@php $other = app()->getLocale() === 'ar' ? 'en' : 'ar'; @endphp
<a class="{{ $class ?? 'nav-link' }}" href="{{ route('lang.switch', $other) }}">
    <i class="bi bi-translate"></i> {{ $other === 'ar' ? 'العربية' : 'English' }}
</a>
