@if (session('success'))
    <div class="alert alert-success" role="alert">
        <div>
            <strong>Berhasil:</strong> {{ session('success') }}
        </div>
        <button type="button" class="alert-close" data-dismiss-alert aria-label="Tutup">&times;</button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-error" role="alert">
        <div>
            <strong>Perhatian:</strong> {{ session('error') }}
        </div>
        <button type="button" class="alert-close" data-dismiss-alert aria-label="Tutup">&times;</button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-error" role="alert">
        <div>
            <strong>Terjadi kesalahan input:</strong>
            <ul style="margin: 0.35rem 0 0 1.15rem; padding: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="alert-close" data-dismiss-alert aria-label="Tutup">&times;</button>
    </div>
@endif
