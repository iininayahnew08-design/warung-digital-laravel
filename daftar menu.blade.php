<!DOCTYPE html>
<html>
<head>
    <title>Daftar Menu</title>
</head>
<body>

    <h1>Menu Hari Ini</h1>

    <ul>
        @forelse ($menu as $m)
            <li class="{{ $loop->even ? 'genap' : 'ganjil' }}">

                @if ($loop->first)
                    <strong>TERLARIS</strong>
                @endif

                @if ($m['stok'] == 0)
                    <s>{{ $m['nama'] }}</s>
                @else
                    {{ $m['nama'] }}
                @endif

                - Rp {{ number_format($m['harga'], 0, ',', '.') }}

                @if ($m['stok'] == 0)
                    <strong>HABIS</strong>
                @elseif ($m['stok'] < 10)
                    <em>(tinggal {{ $m['stok'] }})</em>
                @endif

            </li>
        @empty
            <li>Belum ada menu hari ini.</li>
        @endforelse
    </ul>

    <p>Total menu: {{ count($menu) }}</p>

</body>
</html>