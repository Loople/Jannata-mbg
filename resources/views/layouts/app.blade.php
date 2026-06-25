<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MBG - Makan Bergizi Gratis</title>

    <meta name="description" content="Program Nasional Makan Bergizi Gratis Indonesia">

    <!-- FONT BARU -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ICON -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root{
            --primary:#4F46E5;
            --secondary:#0EA5E9;
            --accent:#22C55E;
            --dark:#0F172A;
            --soft:#F1F5F9;
            --text:#334155;
        }

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Poppins',sans-serif;
            background:#ffffff;
            color:var(--text);
        }

        a{text-decoration:none}

        /* TOPBAR ACCOUNT */
        .topbar{
            background:var(--dark);
            color:white;
            font-size:13px;
            padding:8px 0;
        }

        /* NAVBAR */
        .navbar-custom{
            background:rgba(255,255,255,.85);
            backdrop-filter: blur(10px);
            border-bottom:1px solid #e2e8f0;
        }

        .brand{
            font-weight:800;
            color:var(--primary);
            font-size:20px;
        }

        .nav-link{
            font-weight:500;
            color:var(--dark);
            margin-left:18px;
        }

        .nav-link:hover{
            color:var(--primary);
        }

        /* HERO */
        .hero{
            padding:90px 0;
            background:linear-gradient(135deg,#EEF2FF,#F0FDFA);
        }

        .badge-soft{
            background:#e0e7ff;
            color:var(--primary);
            padding:8px 14px;
            border-radius:999px;
            font-size:12px;
            font-weight:600;
        }

        h1{
            font-weight:800;
            color:var(--dark);
        }

        /* CARD */
        .cardx{
            background:white;
            border:1px solid #e2e8f0;
            border-radius:18px;
            padding:25px;
            transition:.3s;
        }

        .cardx:hover{
            transform:translateY(-5px);
            border-color:var(--primary);
        }

        /* BUTTON */
        .btn-main{
            background:var(--primary);
            color:white;
            padding:10px 22px;
            border-radius:10px;
            font-weight:600;
        }

        .btn-main:hover{
            background:#3730a3;
            color:white;
        }

        /* FOOTER */
        footer{
            background:var(--dark);
            color:white;
            margin-top:80px;
            padding:60px 0 20px;
        }

        .footer-link{
            display:block;
            color:#94a3b8;
            margin-bottom:8px;
        }

        .footer-link:hover{
            color:white;
        }

        .small-text{
            font-size:13px;
            color:#94a3b8;
        }
        .img-box{
            width:100%;
            aspect-ratio: 1/1;
            overflow:hidden;
            border-radius:18px;
            position:relative;
            background:#f1f5f9;
        }

        .img-box img{
            width:100%;
            height:100%;
            object-fit:cover;
            object-position:center;
        }
    </style>

    @stack('styles')
</head>

<body>

<!-- TOPBAR AKUN -->
<div class="topbar">
    <div class="container d-flex justify-content-between">
        <div>
            <i class="bi bi-envelope"></i> jannatambg@mbg.com
        </div>
        <div>
            <i class="bi bi-telephone"></i> +62 XXX-XXXXX-XXXX
        </div>
    </div>
</div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container">

        <a class="brand" href="/">
            MBG SYSTEM
        </a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="/tentang">Tentang</a></li>
                <li class="nav-item"><a class="nav-link" href="/informasi">Data</a></li>
            </ul>
        </div>

    </div>
</nav>

@yield('content')

<!-- FOOTER -->
<footer>
    <div class="container">
        <div class="row g-4">

            <div class="col-lg-4">
                <h4 class="fw-bold">MBG SYSTEM</h4>
                <p class="small-text mt-2">
                    Sistem Makan Bergizi Gratis untuk mendukung kesehatan dan pendidikan Indonesia.
                </p>
            </div>

            <div class="col-lg-4">
                <h5>Navigasi</h5>
                <a class="footer-link" href="/">Beranda</a>
                <a class="footer-link" href="/about">Tentang</a>
                <a class="footer-link" href="/informasi">Data</a>
            </div>

            <div class="col-lg-4">
                <h5>Kontak</h5>
                <p class="small-text">Baturaja, Indonesia</p>
                <p class="small-text">jannatambg@mbg.com</p>
                <p class="small-text">62 XXX-XXXXX-XXXX</p>
            </div>

        </div>

        <hr class="mt-4">

        <div class="text-center small-text">
            © 2026 MBG System - All Rights Reserved
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>