<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Bulanan</title>
    <link rel="stylesheet" href="/css/style.css">

    <style>
        body{
            background:#f4f7fb;
        }

        .rekap-container{
            max-width:900px;
            margin:120px auto 40px auto;
            background:white;
            padding:40px;
            border-radius:20px;
            box-shadow:0 15px 40px rgba(0,0,0,.1);
        }

        .rekap-title{
            font-size:28px;
            font-weight:700;
            color:#14532d;
            margin-bottom:30px;
            text-align:center;
        }

        .rekap-table{
            width:100%;
            border-collapse:collapse;
            overflow:hidden;
            border-radius:12px;
        }

        .rekap-table th{
            background:#15803d;
            color:white;
            padding:14px;
            text-align:left;
        }

        .rekap-table td{
            padding:14px;
            border-bottom:1px solid #eee;
        }

        .rekap-table tr:nth-child(even){
            background:#f7fdf9;
        }

        .rekap-table tr:hover{
            background:#ecfdf5;
        }

        .total-row{
            font-weight:bold;
            background:#dcfce7 !important;
        }

        .btn-kembali{
            display:inline-block;
            margin-top:30px;
            background:#15803d;
            color:white;
            padding:12px 25px;
            border-radius:10px;
            text-decoration:none;
            font-weight:600;
            transition:.3s;
        }

        .btn-kembali:hover{
            background:#166534;
            transform:translateY(-2px);
        }

        @media(max-width:600px){
            .rekap-container{
                margin-top:90px;
                padding:25px;
            }

            .rekap-title{
                font-size:22px;
            }

            .rekap-table th,
            .rekap-table td{
                padding:10px;
                font-size:14px;
            }
        }
    </style>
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
