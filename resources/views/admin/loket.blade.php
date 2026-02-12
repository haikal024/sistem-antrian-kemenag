<!DOCTYPE html>
<html>
<head>
    <title>Loket {{ $loket }}</title>
    {{-- <link rel="stylesheet" href="/css/style.css"> --}}
</head>
<style>
    /* RESET */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

/* BACKGROUND */
body {
    background: linear-gradient(135deg, #f4f7f6 70%, #e8f5e9 30%);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* WRAPPER */
.dashboard {
    width: 100%;
    max-width: 1100px;
    padding: 40px;
}

/* CARD */
.loket-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 35px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
    border-left: 8px solid #2e7d32;
    transition: 0.3s;
}

.loket-card:hover {
    transform: translateY(-5px);
}

/* HEADER */
.header-area {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.header-area h2 {
    color: #2e7d32;
    font-size: 24px;
}

.subtitle {
    font-size: 13px;
    color: #777;
}

/* COUNTER */
.antrian-count {
    background: #e8f5e9;
    color: #1b5e20;
    padding: 10px 18px;
    border-radius: 25px;
    font-weight: 600;
    font-size: 14px;
}

/* TABLE */
.admin-table {
    width: 100%;
    border-collapse: collapse;
}

.admin-table thead {
    background: #f1f8f4;
}

.admin-table th {
    padding: 16px;
    text-align: left;
    font-size: 14px;
    color: #2e7d32;
}

.admin-table td {
    padding: 16px;
    border-top: 1px solid #f0f0f0;
}

.admin-table tbody tr {
    transition: 0.3s;
}

.admin-table tbody tr:hover {
    background: #f9fdfb;
}

/* BADGE NOMOR */
.badge-nomor {
    background: #e8f5e9;
    color: #1b5e20;
    padding: 8px 14px;
    border-radius: 8px;
    font-weight: bold;
    letter-spacing: 1px;
}

/* BUTTON */
.btn-panggil {
    background: #2e7d32;
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: 0.3s;
}

.btn-panggil:hover {
    background: #1b5e20;
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(46, 125, 50, 0.3);
}

/* KOSONG */
.kosong {
    background: #f1f8f4;
    padding: 30px;
    text-align: center;
    border-radius: 12px;
    color: #2e7d32;
    font-weight: 500;
}

/* FOOTER */
.footer-area {
    margin-top: 30px;
}

.btn-kembali {
    text-decoration: none;
    color: #2e7d32;
    font-weight: 500;
}

.btn-kembali:hover {
    text-decoration: underline;
}

</style>
<body>

<div class="dashboard">

    <div class="loket-card">

        <!-- HEADER -->
        <div class="header-area">
            <div>
                <h2>Loket {{ $loket }}</h2>
                <p class="subtitle">Panel Pemanggilan Antrian</p>
            </div>

            <div class="antrian-count">
                {{ count($data) }} Antrian
            </div>
        </div>

        @if(count($data) > 0)
        <table class="admin-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Antrian</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($data as $d)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <span class="badge-nomor">
                            {{ $d->layanan_kode }} - {{ $d->nomor }}
                        </span>
                    </td>
                    <td>
                        <a href="/admin/panggil/{{ $d->id }}" class="btn-panggil">
                            🔔 Panggil
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
            <div class="kosong">
                ✅ Tidak ada antrian saat ini
            </div>
        @endif

        <div class="footer-area">
            <a href="/admin/panggil" class="btn-kembali">← Kembali</a>
        </div>

    </div>

</div>

<script>

let jumlahSebelumnya = {{ count($data) }};

function loadData() {
    fetch("/admin/loket-data/{{ $loket }}")
        .then(response => response.json())
        .then(data => {

            let tbody = document.querySelector("tbody");
            tbody.innerHTML = "";

            data.forEach((item, index) => {
                tbody.innerHTML += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>
                            <span class="badge-nomor">
                                ${item.layanan_kode} - ${item.nomor}
                            </span>
                        </td>
                        <td>
                            <a href="/admin/panggil/${item.id}" class="btn-panggil">
                                🔔 Panggil
                            </a>
                        </td>
                    </tr>
                `;
            });

            // Jika ada antrian baru → bunyi notifikasi
            if (data.length > jumlahSebelumnya) {
                let audio = new Audio('/notif.mp3');
                audio.play();
            }

            jumlahSebelumnya = data.length;

        });
}

// Refresh setiap 5 detik
setInterval(loadData, 5000);
// sound notification on new queue item

@if(session('panggil'))
    let audio = new Audio("https://actions.google.com/sounds/v1/alarms/beep_short.ogg");
    audio.play();

    setTimeout(function() {
        let text = "Nomor antrian dipanggil, silakan menuju loket {{ $loket }}";
        let speech = new SpeechSynthesisUtterance(text);
        speech.lang = "id-ID";
        speech.rate = 0.9;
        window.speechSynthesis.speak(speech);
    }, 800);

</script>
@endif
</body>
</html>
