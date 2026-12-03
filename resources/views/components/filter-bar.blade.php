@props([
    'action',
    'name' => 'q',
    'placeholder' => 'Pencarian',
    'reset' => null,
])

{{-- Kotak pencarian + ikon filter (panel filter dibuka dengan ikon corong). Isi panel diisi lewat $slot. --}}
<form action="{{ $action }}" method="GET" id="filterForm" class="filter-bar">
    <div class="search-box">
        <svg class="search-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/>
            <path d="M20 20L16.65 16.65" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>

        <input type="text" name="{{ $name }}" value="{{ request($name) }}"
               placeholder="{{ $placeholder }}" autocomplete="off">

        @if (trim((string) $slot) !== '')
            <button type="button" class="filter-toggle-btn" id="filterToggleBtn" aria-label="Buka filter">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4 5H20L14 12.5V19L10 21V12.5L4 5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                </svg>
            </button>
        @endif
    </div>

    @if (trim((string) $slot) !== '')
        <div class="filter-panel" id="filterPanel">
            {{ $slot }}

            <div class="filter-panel-footer">
                <a href="{{ $reset ?? $action }}" class="filter-reset-link">Reset semua filter</a>
                <button type="submit" class="btn-primary">Terapkan Filter</button>
            </div>
        </div>
    @endif
</form>