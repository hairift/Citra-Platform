{{-- Session flash messages and validation errors. --}}

@if (session('success'))
    <div class="alert alert-success" role="status">
        <span style="display:inline-flex;flex-shrink:0;"><x-citra-icon name="check" :size="18" /></span>
        <div>{{ session('success') }}</div>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-error" role="alert">
        <span style="display:inline-flex;flex-shrink:0;"><x-citra-icon name="error" :size="18" /></span>
        <div>{{ session('error') }}</div>
    </div>
@endif

@if (session('warning'))
    <div class="alert alert-warning" role="alert">
        <span style="display:inline-flex;flex-shrink:0;"><x-citra-icon name="warning" :size="18" /></span>
        <div>{{ session('warning') }}</div>
    </div>
@endif

@if (session('info'))
    <div class="alert alert-info" role="status">
        <span style="display:inline-flex;flex-shrink:0;"><x-citra-icon name="info" :size="18" /></span>
        <div>{{ session('info') }}</div>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-error" role="alert">
        <span style="display:inline-flex;flex-shrink:0;"><x-citra-icon name="warning" :size="18" /></span>
        <div>
            <strong>Periksa kembali isian berikut:</strong>
            <ul style="margin: 0.4rem 0 0 1.1rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
