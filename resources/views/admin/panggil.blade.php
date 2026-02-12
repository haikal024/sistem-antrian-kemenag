<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel Pemanggilan Antrian</title>

<style>

/* ================= RESET ================= */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:"Segoe UI", Arial, sans-serif;
}

/* ================= BODY ================= */
body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:flex-start;
    padding:60px 20px;
    background:linear-gradient(135deg,#e6f4ea,#dbeafe,#f0fdf4);
    overflow-x:hidden;
}

/* Decorative Glow */
body::before{
    content:"";
    position:fixed;
    top:-200px;
    left:-200px;
    width:500px;
    height:500px;
    background:radial-gradient(circle, rgba(34,197,94,.3), transparent 70%);
    z-index:-1;
}

body::after{
    content:"";
    position:fixed;
    bottom:-200px;
    right:-200px;
    width:500px;
    height:500px;
    background:radial-gradient(circle, rgba(59,130,246,.25), transparent 70%);
    z-index:-1;
}

/* ================= MAIN CONTAINER ================= */
.admin-container{
    width:100%;
    max-width:1100px;
    padding:50px;
    border-radius:28px;
    background:rgba(255,255,255,0.75);
    backdrop-filter:blur(18px);
    box-shadow:
        0 25px 60px rgba(0,0,0,.12),
        inset 0 0 40px rgba(255,255,255,.4);
}

/* ================= HEADER ================= */
.admin-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:40px;
    flex-wrap:wrap;
    gap:20px;
}

.admin-title{
    font-size:32px;
    font-weight:800;
    color:#0f5132;
    letter-spacing:1px;
}

/* ================= MENU BUTTON ================= */
.admin-menu{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
}

.admin-menu a{
    padding:12px 22px;
    border-radius:14px;
    background:linear-gradient(135deg,#15803d,#166534);
    color:white;
    font-weight:600;
    text-decoration:none;
    box-shadow:0 8px 20px rgba(21,128,61,.3);
    transition:.3s;
}

.admin-menu a:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 30px rgba(21,128,61,.5);
}

/* ================= LOKET BUTTON ================= */
.loket-buttons{
    display:flex;
    gap:20px;
    flex-wrap:wrap;
    justify-content:center;
}

.loket-btn{
    padding:20px 35px;
    border-radius:18px;
    font-size:18px;
    font-weight:700;
    text-decoration:none;
    color:white;
    background:linear-gradient(135deg,#16a34a,#22c55e);
    box-shadow:
        0 10px 25px rgba(34,197,94,.35),
        inset 0 -3px 6px rgba(0,0,0,.2);
    transition:all .3s ease;
}

.loket-btn:hover{
    transform:translateY(-5px);
    box-shadow:
        0 15px 35px rgba(34,197,94,.5),
        inset 0 -3px 6px rgba(0,0,0,.2);
}

/* ================= RESPONSIVE ================= */
@media(max-width:768px){

    body{
        padding:40px 15px;
    }

    .admin-container{
        padding:30px 20px;
    }

    .admin-title{
        font-size:24px;
        text-align:center;
        width:100%;
    }

    .admin-header{
        flex-direction:column;
        align-items:center;
    }

    .loket-btn{
        width:100%;
        text-align:center;
    }

}

</style>
</head>

<body>

<div class="admin-container">

    <div class="admin-header">
        <div class="admin-title">
            Panel Pemanggilan Antrian
        </div>

        <div class="admin-menu">
            <a href="/admin/rekap">Rekap Bulanan</a>
            <a href="/admin/reset">Reset</a>
        </div>
    </div>

    <div class="loket-buttons">
        <a href="/admin/loket/1" class="loket-btn">Loket 1</a>
        <a href="/admin/loket/2" class="loket-btn">Loket 2</a>
        <a href="/admin/loket/3" class="loket-btn">Loket 3</a>
        <a href="/admin/loket/4" class="loket-btn">Loket 4</a>
        <a href="/admin/loket/5" class="loket-btn">Loket 5</a>
    </div>

</div>

</body>
</html>
