<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Antrian</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #eaf7ef, #d7f5e3);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .card {
            background: white;
            width: 100%;
            max-width: 480px;
            padding: 35px 30px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            text-align: center;
            animation: fadeIn .4s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h2 {
            color: #14532d;
            margin-bottom: 25px;
            font-size: clamp(20px, 4vw, 26px);
        }

        .label {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }

        .nomor {
            font-size: clamp(40px, 8vw, 60px);
            font-weight: bold;
            color: #15803d;
            margin-bottom: 15px;
        }

        .status-box {
            margin-top: 10px;
            padding: 12px;
            border-radius: 12px;
            font-weight: bold;
            font-size: 14px;
        }

        .menunggu {
            background: #fff8e1;
            color: #92400e;
        }

        .dipanggil {
            background: #dcfce7;
            color: #065f46;
        }

        .loket {
            margin-top: 15px;
            font-size: 18px;
            font-weight: 600;
            color: #14532d;
        }

        .btn {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 20px;
            background: #dc2626;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            transition: .3s;
        }

        .btn:hover {
            background: #b91c1c;
        }

        .back {
            display: block;
            margin-top: 20px;
            font-size: 14px;
            color: #15803d;
            text-decoration: none;
        }

        .back:hover {
            text-decoration: underline;
        }

        .notif {
            background: #dcfce7;
            color: #065f46;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .empty {
            font-size: 14px;
            color: #888;
        }

        /* Responsive kecil */
        @media(max-width:480px) {
            .card {
                padding: 25px 20px;
            }
        }
    </style>
</head>

<body>

    <div class="card">

        <h2>Detail Antrian Anda</h2>

        @if (session('success'))
            <div class="notif">
                {{ session('success') }}
            </div>
        @endif

        @if (isset($data) && $data)

            <div class="label">Nomor Antrian</div>

            <div class="nomor">
                {{ $data->layanan_kode }}-{{ $data->nomor }}
            </div>

            <div class="status-box 
                {{ $data->status == 'menunggu' ? 'menunggu' : 'dipanggil' }}">
                Status: {{ strtoupper($data->status) }}
            </div>

            <div class="loket">
                Loket: {{ $data->loket }}
            </div>

            @if ($data->status == 'menunggu')
                <a href="/batal-antrian/{{ $data->id }}"
                    onclick="return confirm('Yakin ingin membatalkan antrian?')" class="btn">
                    Batalkan Antrian
                </a>
            @endif
        @else
            <div class="empty">
                Data antrian tidak ditemukan.
            </div>
        @endif

        <a href="/" class="back">← Kembali ke Beranda</a>

    </div>

    @if (isset($data) && $data)
        <script>
            let lastStatus = "{{ $data->status }}";

            setInterval(() => {

                fetch("/cek-status/{{ $data->id }}")
                    .then(res => res.json())
                    .then(data => {

                        if (!data) return;

                        if (data.status !== lastStatus) {

                            // Update status
                            const statusBox = document.querySelector('.status-box');
                            statusBox.innerText = "Status: " + data.status.toUpperCase();

                            statusBox.classList.remove('menunggu', 'dipanggil');
                            statusBox.classList.add(data.status);

                            // Update loket
                            document.querySelector('.loket').innerText =
                                "Loket: " + data.loket;

                            lastStatus = data.status;
                        }

                    });

            }, 3000);
        </script>
    @endif


</body>

</html>
