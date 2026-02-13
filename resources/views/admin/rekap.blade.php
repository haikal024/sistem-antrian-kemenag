<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Bulanan</title>
    <link rel="stylesheet" href="/css/style.css">


</head>

<body>

<div class="rekap-container">

    <div class="rekap-title">
        Rekap Pengunjung Bulan Ini
    </div>

    <table class="rekap-table">
        <thead>
            <tr>
                <th>Nama Layanan</th>
                <th>Total Pengunjung</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp

            @forelse ($rekap as $r)
                @php $grandTotal += $r->total; @endphp
                <tr>
                    <td>{{ $r->nama_layanan }}</td>
                    <td>{{ $r->total }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" style="text-align:center;">
                        Belum ada data bulan ini
                    </td>
                </tr>
            @endforelse

            @if($rekap->count())
                <tr class="total-row">
                    <td>Total Keseluruhan</td>
                    <td>{{ $grandTotal }}</td>
                </tr>
            @endif
        </tbody>
    </table>

    <a href="/admin/panggil" class="btn-kembali">Kembali ke Panel</a>

</div>

</body>
</html>
