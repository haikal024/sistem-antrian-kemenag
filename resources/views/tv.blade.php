<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Antrian - Kemenag Gowa</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        html,
        body {
            height: 100%;
        }

        body {
            background: linear-gradient(135deg, #0f3d2e, #166534, #0a2e22);
            display: flex;
            flex-direction: column;
            color: white;
        }

        /* HEADER */
        .topbar {
            height: 80px;
            background: #14532d;
            display: flex;
            align-items: center;
            padding: 0 5%;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .brand img {
            width: 50px;
        }

        .brand h1 {
            font-size: 20px;
        }

        .brand p {
            font-size: 14px;
            opacity: .9;
        }

        /* MAIN */
        .main-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 40px 8%;
            gap: 40px;
        }

        /* CALL BOX */
        .call-box {
            flex: 0 0 68%;
            max-width: 900px;
            padding: 45px;
            border-radius: 20px;
            background: rgba(255, 255, 255, .05);
            text-align: center;
        }

        .title {
            font-size: 22px;
            letter-spacing: 3px;
            margin-bottom: 25px;
            opacity: .9;
        }

        .number {
            font-size: clamp(60px, 9vw, 120px);
            font-weight: 800;
            margin-bottom: 20px;
            transition: .3s;
        }

        .highlight {
            transform: scale(1.05);
            color: #00ff9c;
        }

        .loket-info {
            margin-top: 10px;
            padding: 14px 25px;
            border-radius: 10px;
            border: 1px solid #00ff9c;
            font-size: 20px;
            font-weight: 600;
        }

        /* LANYARD */
        .lanyard-wrapper {
            flex: 0 0 28%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .lanyard-hook {
            width: 14px;
            height: 14px;
            background: #ccc;
            border-radius: 50%;
        }

        .lanyard-string {
            width: 3px;
            height: 90px;
            background: linear-gradient(to bottom, #eee, #777);
        }

        .video-card {
            width: 260px;
            padding: 15px;
            border-radius: 20px;
            background: #0b3d2e;
            text-align: center;
            animation: swing 6s ease-in-out infinite;
        }

        .video-card video {
            width: 100%;
            border-radius: 12px;
        }

        @keyframes swing {
            0% {
                transform: rotate(-1deg);
            }

            50% {
                transform: rotate(1deg);
            }

            100% {
                transform: rotate(-1deg);
            }
        }

        /* BOTTOM */
        .bottom-bar {
            height: 80px;
            background: #062c20;
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            align-items: center;
            text-align: center;
        }

        .bottom-bar span {
            display: block;
            font-size: 26px;
            color: #00ff9c;
        }

        /* RUNNING TEXT */
        .running {
            height: 45px;
            background: #041f17;
            display: flex;
            align-items: center;
            overflow: hidden;
        }

        .running span {
            white-space: nowrap;
            padding-left: 100%;
            animation: marquee 25s linear infinite;
        }

        @keyframes marquee {
            from {
                transform: translateX(0)
            }

            to {
                transform: translateX(-100%)
            }
        }

        @media(max-width:1024px) {
            .main-container {
                flex-direction: column;
            }

            .call-box {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="topbar">
        <div class="brand">
            <img src="{{ asset('images/logo kemenag.png') }}">
            <div>
                <h1>KEMENTERIAN AGAMA KABUPATEN GOWA</h1>
                <p id="jam"></p>
            </div>
        </div>
    </div>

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

        <div class="lanyard-wrapper">
            <div class="lanyard-hook"></div>
            <div class="lanyard-string"></div>
            <div class="video-card">
                <h3>PPL UINAM</h3>
                <video autoplay muted loop playsinline>
                    <source src="{{ asset('video/background.mp4') }}" type="video/mp4">
                </video>
            </div>
        </div>

    </div>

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


        /* ================= AUTO UPDATE ================= */

       let lastId = null;

async function loadData() {

    const res = await fetch("/tv-data?" + Date.now());
    const data = await res.json();

    if (!data || !data.id) return;

    if (data.id !== lastId) {

        document.getElementById("nomorDisplay").innerText = data.current;
        document.getElementById("loketDisplay").innerText =
            "SILAKAN MENUJU LOKET " + data.loket;

        document.getElementById("ding").play().catch(()=>{});

        speakAntrian(
            data.nama_layanan,
            data.nomor,
            data.loket
        );

        lastId = data.id;
    }

    ["l1","l2","l3","l4","l5"].forEach(id=>{
        document.getElementById(id).innerText=data[id]??"-";
    });
}

setInterval(loadData,2000);

    </script>
</body>

</html>
