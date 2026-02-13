<!DOCTYPE html>
<html lang="id">

<head>
    <title>Sistem Antrian Kemenag</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Segoe UI, Arial, sans-serif;
        }

        body {
            overflow-x: hidden;
        }

        /* VIDEO BACKGROUND */
        .video-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -2;
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, .55);
            z-index: -1;
        }

        /* HEADER */
        .header {
            text-align: center;
            color: white;
            padding: 70px 20px 40px 20px;
        }

        .header h1 {
            font-size: clamp(24px, 4vw, 40px);
            margin-bottom: 10px;
        }

        /* CONTAINER GLASS */
        .container {
            width: 95%;
            max-width: 1100px;
            margin: 20px auto 40px auto;
            padding: 40px 30px;
            border-radius: 22px;

            background: linear-gradient(135deg,
                    rgba(255, 255, 255, .25),
                    rgba(255, 255, 255, .08));

            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);

            border: 1px solid rgba(255, 255, 255, .3);

            box-shadow:
                0 10px 35px rgba(0, 0, 0, .4),
                inset 0 0 30px rgba(255, 255, 255, .1);

            text-align: center;
            color: white;
        }

        .container h2 {
            margin-bottom: 25px;
        }

        /* GRID */
        .grid {
            display: grid;
            gap: 20px;
            margin-top: 25px;
        }

        @media(min-width:992px) {
            .grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media(max-width:991px) {
            .grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width:600px) {
            .grid {
                grid-template-columns: 1fr;
            }
        }

        /* CARD */
        .card {
            background: linear-gradient(135deg, #2e7d32, #43a047);
            padding: 25px;
            border-radius: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: .3s;
        }

        .card:hover {
            transform: translateY(-5px);
            background: linear-gradient(135deg, #1b5e20, #2e7d32);
        }

        /* HASIL */
        .hasil {
            margin-top: 25px;
            padding: 20px;
            border-radius: 12px;
            background: rgba(255, 255, 255, .9);
            color: #1e5631;
            font-size: 22px;
            font-weight: bold;
        }

        .btn {
            margin-top: 20px;
            display: inline-block;
            background: #2e7d32;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #1b5e20;
        }

        .footer {
            margin-top: 30px;
            font-size: 14px;
            opacity: .8;
        }

        .hapus {
            margin-top: 15px;
            background: #dc2626;
        }

        .hapus:hover {
            background: #b91c1c;
        }
    </style>
</head>

<body>

    <!-- VIDEO -->
    <video class="video-bg" autoplay muted loop playsinline>
        <source src="{{ asset('video/animasivideo.mp4') }}" type="video/mp4">
    </video>
    <div class="overlay"></div>

    <div class="header">
        <h1>SISTEM ANTRIAN ONLINE</h1>
        <p>Kantor Kementerian Agama</p>
    </div>

    <div class="container">

        <h2>Silakan Pilih Layanan</h2>

        <div class="grid">
            @foreach ($layanan as $l)
                <div class="card" onclick="ambil('{{ $l->kode }}')">
                    {{ $l->singkat }}
                </div>
            @endforeach
        </div>

        <div id="loading" style="display:none;margin-top:15px;">
            Memproses...
        </div>

        <div id="hasil" class="hasil" style="display:none;"></div>

        <div id="cekBtn" style="display:none;">
            <a href="/cek-antrian" class="btn">Cek Antrian Saya</a>
            <div class="btn hapus" onclick="hapusAntrian()">Hapus Antrian dari Perangkat</div>
        </div>

        <div class="footer">
            © 2026 Sistem Antrian Kemenag
        </div>

    </div>

    <audio id="dingSound" src="/sound/ding.mp3"></audio>

    <script>
        const audio = document.getElementById("dingSound");
        let sedangProses = false;

        /* ================= CEK RESET HARIAN ================= */
        function cekResetHarian() {

            const today = new Date().toDateString();
            const savedDate = localStorage.getItem("antrian_tanggal");

            if (savedDate && savedDate !== today) {
                localStorage.removeItem("antrian_list");
                localStorage.removeItem("antrian_tanggal");
            }

            if (!savedDate) {
                localStorage.setItem("antrian_tanggal", today);
            }
        }

        /* ================= AMBIL ANTRIAN ================= */
        function ambil(kode) {

            if (sedangProses) return;
            sedangProses = true;

            document.getElementById("loading").style.display = "block";

            fetch('/ambil-ajax', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        layanan_kode: kode
                    })
                })
                .then(res => res.json())
                .then(data => {

                    document.getElementById("loading").style.display = "none";

                    audio.currentTime = 0;
                    audio.play().catch(() => {});

                    simpanAntrian(data.layanan, data.nomor);
                    tampilkanSemuaAntrian();

                    sedangProses = false;
                })
                .catch(() => {
                    document.getElementById("loading").style.display = "none";
                    alert("Terjadi kesalahan.");
                    sedangProses = false;
                });
        }

        /* ================= SIMPAN ================= */
        function simpanAntrian(layanan, nomor) {

            let list = JSON.parse(localStorage.getItem("antrian_list")) || [];

            list.push({
                layanan: layanan,
                nomor: nomor,
                status: "menunggu"
            });

            localStorage.setItem("antrian_list", JSON.stringify(list));
        }

        /* ================= TAMPILKAN ================= */
        function tampilkanSemuaAntrian() {

            let list = JSON.parse(localStorage.getItem("antrian_list")) || [];

            if (list.length === 0) {
                document.getElementById("hasil").style.display = "none";
                document.getElementById("cekBtn").style.display = "none";
                return;
            }

            document.getElementById("hasil").style.display = "block";

            let html = "Daftar Antrian Anda:<br><br>";

            list.forEach((item, index) => {
                html += `
            <div style="margin-bottom:10px">
                <b>${item.layanan} - ${item.nomor}</b><br>
                Status: <span id="status-${index}">${item.status}</span>
            </div>
        `;
            });

            document.getElementById("hasil").innerHTML = html;
            document.getElementById("cekBtn").style.display = "block";
        }

        /* ================= CEK STATUS OTOMATIS ================= */
        function cekStatusOtomatis() {

            let list = JSON.parse(localStorage.getItem("antrian_list")) || [];

            list.forEach((item, index) => {

                fetch(`/cek-status/${item.id}`)
                    .then(res => res.json())
                    .then(data => {

                        if (data) {

                            if (data.status !== item.status) {

                                item.status = data.status;

                                if (data.status === "dipanggil") {
                                    alert("Antrian Anda sedang dipanggil!");
                                }

                                if (data.status === "selesai") {
                                    alert("Antrian Anda sudah selesai.");
                                }

                                localStorage.setItem("antrian_list", JSON.stringify(list));
                                tampilkanSemuaAntrian();
                            }
                        }

                    });

            });
        }

        /* ================= LOAD ================= */
        window.addEventListener("load", function() {

            cekResetHarian();
            tampilkanSemuaAntrian();

            setInterval(cekStatusOtomatis, 5000);
        });

        function hapusAntrian() {
            localStorage.removeItem("antrian_list");
            tampilkanSemuaAntrian();
        }
    </script>

</body>

</html>
