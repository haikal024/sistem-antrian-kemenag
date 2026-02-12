<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Antrian - Kemenag Gowa</title>
    <link rel="stylesheet" href="/css/style.css">
    <style>
        /* ================= RESET ================= */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
            -webkit-user-select: none;
            user-select: none;
        }

        html,
        body {
            height: 100%;
            overflow: hidden;
        }

        body {
            background: linear-gradient(135deg, #0f3d2e, #166534, #0a2e22);
            display: flex;
            flex-direction: column;
            color: white;
        }


        /* ================= HEADER ================= */
        .topbar {
            height: 90px;
            background: #14532d;
            display: flex;
            align-items: center;
            padding: 0 50px;
            height: 350px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .brand img {
            width: 60px;
        }

        .brand h1 {
            font-size: 22px;
        }

        .brand p {
            font-size: 14px;
            opacity: .9;
        }


        /* ================= MAIN ================= */
        .main-container {
            flex: 1;
            display: flex;
            align-items: center;
            padding: 0 180px 0 140px;
        }

        .call-box {
            width: 780px;
            padding: 50px 60px;
            border-radius: 32px;
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(20px);
            box-shadow: 0 25px 60px rgba(0, 0, 0, .45);
            margin: 20px;
        }

        .title {
            font-size: 30px;
            letter-spacing: 4px;
            margin-bottom: 25px;
            opacity: .85;
            text-align: center;
        }

        .number {
            font-size: 150px;
            font-weight: 800;
            line-height: 1;
            margin: 20px 0;
            text-align: center;
        }

        .highlight {
            transform: scale(1.1);
            color: #00ff9c;
            text-shadow: 0 0 25px rgba(0, 255, 156, .6);
        }

        .loket-info {
            margin-top: 30px;
            background: rgba(0, 255, 156, 0.15);
            border: 1px solid rgba(0, 255, 156, 0.4);
            padding: 16px 45px;
            border-radius: 14px;
            font-size: 26px;
            font-weight: 600;
            text-align: center;
        }


        /* ================= LANYARD ================= */
        .lanyard-wrapper {
            position: fixed;
            top: 100px;
            right: 120px;
            display: flex;
            flex-direction: column;
            align-items: center;
            z-index: 100;
        }

        .lanyard-hook {
            width: 18px;
            height: 18px;
            background: #bbb;
            border-radius: 50%;
            box-shadow: 0 0 10px rgba(0, 0, 0, .5);
        }

        .lanyard-string {
            width: 4px;
            height: 110px;
            background: linear-gradient(to bottom, #eee, #777);
        }

        /* 🔥 VIDEO CARD + ANIMASI */
        .video-card {
            width: 260px;
            padding: 20px;
            border-radius: 25px;
            background: #0b3d2e;
            box-shadow: 0 30px 60px rgba(0, 0, 0, .6);
            text-align: center;
            transform-origin: top center;
            cursor: grab;

            /* Tambahan animasi */
            animation: swing 5s ease-in-out infinite;
        }

        .video-card h3 {
            margin-bottom: 15px;
            font-size: 18px;
            letter-spacing: 1px;
        }

        .video-card video {
            width: 100%;
            border-radius: 18px;
        }

        /* 🔥 KEYFRAMES AYUNAN */
        @keyframes swing {
            0% {
                transform: rotate(-2deg);
            }

            50% {
                transform: rotate(2deg);
            }

            100% {
                transform: rotate(-2deg);
            }
        }


        /* ================= BOTTOM BAR ================= */
        .bottom-bar {
            height: 120px;
            background: linear-gradient(90deg, #062c20, #093c2c, #062c20);
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            align-items: center;
            text-align: center;
            font-weight: bold;
        }

        .bottom-bar div {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .bottom-bar span {
            font-size: 44px;
            color: #00ff9c;
        }


        /* ================= RUNNING TEXT ================= */
        .running {
            height: 65px;
            background: #041f17;
            display: flex;
            align-items: center;
            overflow: hidden;
            position: relative;
            border-top: 1px solid rgba(0, 255, 156, .2);
        }

        .running::before {
            content: "INFORMASI";
            position: absolute;
            left: 0;
            height: 100%;
            padding: 0 30px;
            display: flex;
            align-items: center;
            background: #00ff9c;
            color: #002b1f;
            font-weight: bold;
            letter-spacing: 1px;
            z-index: 2;
        }

        .running span {
            white-space: nowrap;
            padding-left: 200px;
            font-size: 20px;
            animation: marquee 25s linear infinite;
            letter-spacing: 1px;
        }

        @keyframes marquee {
            from {
                transform: translateX(0);
            }

            to {
                transform: translateX(-100%);
            }
        }
    </style>


</head>

<body>

    <!-- HEADER -->
    <div class="topbar">
        <div class="brand">
            <img src="{{ asset('images/logo kemenag.png') }}">
            <div>
                <h1>KEMENTERIAN AGAMA KABUPATEN GOWA</h1>
                <p id="jam"></p>
            </div>
        </div>
    </div>

    <!-- LANYARD -->
    <div class="lanyard-wrapper">
        <div class="lanyard-hook"></div>
        <div class="lanyard-string"></div>

        <div class="video-card" id="videoCard">
            <h3>PPL UINAM</h3>
            <video autoplay muted loop>
                <source src="{{ asset('video/background.mp4') }}" type="video/mp4">
            </video>
        </div>
    </div>

    <!-- MAIN -->
    <div class="main-container">
        <div class="call-box">
            <div class="title">PANGGILAN SEKARANG</div>

            <div class="number" id="nomorDisplay">
                {{ $antrian ? $antrian->layanan_kode . '-' . $antrian->nomor : '---' }}
            </div>

            <div class="loket-info" id="loketDisplay">
                SILAKAN MENUJU LOKET {{ $antrian->loket ?? '-' }}
            </div>
        </div>
    </div>

    <!-- BOTTOM -->
    <div class="bottom-bar">
        <div>LOKET 1 <span id="l1">{{ $loket1 ?? '-' }}</span></div>
        <div>LOKET 2 <span id="l2">{{ $loket2 ?? '-' }}</span></div>
        <div>LOKET 3 <span id="l3">{{ $loket3 ?? '-' }}</span></div>
        <div>LOKET 4 <span id="l4">{{ $loket4 ?? '-' }}</span></div>
        <div>LOKET 5 <span id="l5">{{ $loket5 ?? '-' }}</span></div>
    </div>

    <div class="running">
        <span>Selamat datang di Kantor Kementerian Agama Kabupaten Gowa — Harap segera menuju loket saat nomor Anda
            dipanggil.</span>
    </div>

    <audio id="ding" src="{{ asset('sound/ding.mp3') }}"></audio>

    <script>
        /* ================= JAM ================= */
        function updateJam() {
            const now = new Date();
            document.getElementById("jam").innerHTML =
                now.toLocaleDateString("id-ID", {
                    weekday: 'long',
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                }) +
                " | " + now.toLocaleTimeString();
        }
        setInterval(updateJam, 1000);
        updateJam();


        /* ================= TEXT TO SPEECH ================= */
        function speakAntrian(namaLayanan, nomor, loket) {

            if (!namaLayanan || !nomor || !loket) return;

            const text =
                "Antrian " + namaLayanan +
                ", nomor " + nomor +
                ", silakan menuju loket " + loket;

            const speech = new SpeechSynthesisUtterance(text);

            speech.lang = "id-ID";
            speech.rate = 0.9;
            speech.pitch = 1;
            speech.volume = 1;

            window.speechSynthesis.cancel();
            window.speechSynthesis.speak(speech);
        }


        /* ================= AUTO REFRESH ================= */

        let lastNumber = document.getElementById("nomorDisplay").innerText;

        setInterval(() => {

            fetch("/tv-data")
                .then(res => res.json())
                .then(data => {

                    if (!data) return;

                    if (data.current !== lastNumber) {

                        // Update nomor
                        document.getElementById("nomorDisplay").innerText = data.current;

                        // Update loket
                        document.getElementById("loketDisplay").innerText =
                            "SILAKAN MENUJU LOKET " + data.loket;

                        // Ding
                        const ding = document.getElementById("ding");
                        ding.currentTime = 0;
                        ding.play().catch(() => {});

                        // Highlight
                        const numberEl = document.getElementById("nomorDisplay");
                        numberEl.classList.add("highlight");
                        setTimeout(() => {
                            numberEl.classList.remove("highlight");
                        }, 600);

                        // 🔊 PANGGIL SUARA (nama lengkap)
                        speakAntrian(
                            data.nama_layanan,
                            data.nomor,
                            data.loket
                        );

                        lastNumber = data.current;
                    }

                    // Update loket bawah
                    ["l1", "l2", "l3", "l4", "l5"].forEach(id => {
                        document.getElementById(id).innerText = data[id] ?? "-";
                    });

                });

        }, 3000);
    </script>
</body>

</html>
