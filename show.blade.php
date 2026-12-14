@extends('layouts.app')

@section('title', $menu['nama'])

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('menu.index') }}">Menu</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $menu['nama'] }}</li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-md-5">
       @if (!empty($menu['gambar']))
                <img src="{{ asset($menu['gambar']) }}"
                     alt="{{ $menu['nama'] }}"
                     class="img-fluid rounded w-100"
                     style="height: 240px; object-fit: cover;">
            @else
                <div class="bg-secondary-subtle rounded-3 p-5 text-center">
                    [ foto {{ $menu['nama'] }} ]
                </div>
            @endif
    </div>
    <div class="col-md-7">
        <span class="badge text-bg-dark mb-2">{{ $menu['kategori'] }}</span>
        <h1 class="h2">{{ $menu['nama'] }}</h1>
        <p class="fs-4 fw-semibold text-danger">
            Rp {{ number_format($menu['harga'], 0, ',', '.') }}
        </p>
        <p>{{ $menu['deskripsi'] }}</p>

        @if ($menu['tersedia'])
            <a href="{{ route('pesan.create', ['menu' => $menu['nama']]) }}" class="btn btn-danger">
                Pesan Sekarang
            </a>
        @else
            <button type="button" class="btn btn-secondary" disabled>
                Sedang Habis
            </button>
        @endif
    </div>
</div>
@endsection