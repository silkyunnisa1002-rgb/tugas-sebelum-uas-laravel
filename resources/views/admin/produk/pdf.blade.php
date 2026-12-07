<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Produk</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #333; }
        .kop { text-align: center; border-bottom: 3px solid #a61e4d; padding-bottom: 8px; margin-bottom: 14px; }
        .kop h2 { margin: 0; color: #a61e4d; font-size: 20px; }
        .kop p { margin: 2px 0; font-size: 10px; color: #666; }
        h3 { text-align: center; margin: 8px 0 2px; }
        .sub { text-align: center; margin-bottom: 12px; color: #666; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 6px 7px; text-align: left; vertical-align: top; }
        th { background: #fbd5e0; }
        .r { text-align: right; }
        .c { text-align: center; }
        tfoot td { font-weight: bold; background: #f7f7f7; }
    </style>
</head>
<body>
    <div class="kop">
        <h2>{{ $profil->nama_usaha }}</h2>
        <p>{{ $profil->alamat }} | Telp: {{ $profil->telepon }} | {{ $profil->email }}</p>
    </div>

    <h3>LAPORAN DATA PRODUK</h3>
    <div class="sub">
        @if ($kategori) Kategori: {{ $kategori }} &bull; @endif
        Tanggal cetak: {{ now()->translatedFormat('d F Y, H:i') }} WIB
    </div>

    <table>
        <thead>
            <tr>
                <th class="c" width="4%">No</th>
                <th>Nama Produk</th>
                <th width="14%">Kategori</th>
                <th width="13%" class="r">Harga</th>
                <th width="7%" class="c">Stok</th>
                <th width="9%" class="c">Status</th>
                <th width="15%" class="r">Nilai Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produks as $i => $p)
                <tr>
                    <td class="c">{{ $i + 1 }}</td>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->kategori }}</td>
                    <td class="r">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                    <td class="c">{{ $p->stok }}</td>
                    <td class="c">{{ ucfirst($p->status) }}</td>
                    <td class="r">Rp {{ number_format($p->harga * $p->stok, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="c">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="r">Total</td>
                <td class="c">{{ $produks->sum('stok') }}</td>
                <td></td>
                <td class="r">Rp {{ number_format($produks->sum(fn ($p) => $p->harga * $p->stok), 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
