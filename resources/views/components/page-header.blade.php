<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">@yield('page-title', 'Halaman')</h4>
        <div class="text-muted">
            @yield('page-description', 'Kelola data pada halaman ini.')
        </div>
    </div>

    <div>
        @yield('page-action')
    </div>
</div>