@if (session('success'))
    <div role="alert" class="kd-alert kd-alert--success" data-flash-alert>
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex: none;">
            <path d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0zM8 12.5l2.7 2.7L16 9.5"></path>
        </svg>
        <span>{{ session('success') }}</span>
        <button type="button" class="kd-alert-close" aria-label="Tutup pemberitahuan" onclick="this.closest('[data-flash-alert]').remove()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M18 6L6 18M6 6l12 12"></path>
            </svg>
        </button>
    </div>
@endif

@if (session('error'))
    <div role="alert" class="kd-alert kd-alert--error" data-flash-alert>
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex: none;">
            <path d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0zM9 9l6 6M15 9l-6 6"></path>
        </svg>
        <span>{{ session('error') }}</span>
        <button type="button" class="kd-alert-close" aria-label="Tutup pemberitahuan" onclick="this.closest('[data-flash-alert]').remove()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M18 6L6 18M6 6l12 12"></path>
            </svg>
        </button>
    </div>
@endif
