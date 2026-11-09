@if (session('success'))
    <div class="flash success" role="status">
        {{ session('success') }}
        @if (session('local_link'))
            <span class="dev">Mode lokal: email hanya ditulis ke <code>storage/logs/laravel.log</code>. Buka tautan ini: <a href="{{ session('local_link') }}">{{ session('local_link') }}</a></span>
        @endif
    </div>
@endif
@if (session('error'))
    <div class="flash error" role="alert">{{ session('error') }}</div>
@endif
