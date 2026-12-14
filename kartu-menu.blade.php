@props(['judul', 'harga', 'tersedia' => true, 'href' => '#'])

<div class="card h-100 shadow-sm">
    <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-start gap-2">
            <h5 class="card-title mb-1">{{ $judul }}</h5>
            <span class="badge text-bg-{{ $tersedia ? 'success' : 'secondary' }}">
                {{ $tersedia ? 'Tersedia' : 'Habis' }}
            </span>
        </div>
        <p class="fw-semibold text-danger">
            Rp {{ number_format($harga, 0, ',', '.') }}
        </p>
        <div class="card-text text-body-secondary mb-3">
            {{ $slot }}
        </div>
        <a href="{{ $href }}" class="btn btn-outline-danger mt-auto">
            Lihat Detail
        </a>
    </div>
</div>