<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Saling Membantu - Kelompok 1</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --bg-main: #f5f9ff;
            --bg-alt: #ebf3ff;
            --surface: #ffffff;
            --primary: #216ec0;
            --primary-dark: #134882;
            --primary-light: #e3f0ff;
            --text-dark: #18293d;
            --text-muted: #5b6f87;
            --border-soft: rgba(33, 110, 192, 0.12);
            --shadow-card: 0 12px 32px rgba(19, 72, 130, 0.07);
            --shadow-hover: 0 20px 42px rgba(19, 72, 130, 0.14);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', Arial, sans-serif;
            background: var(--bg-main);
            color: var(--text-dark);
            margin: 0;
            overflow-x: hidden;
        }

        /* NAVBAR */
        .navbar {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            padding: 14px 0;
            border-bottom: 1px solid var(--border-soft);
            box-shadow: 0 4px 20px rgba(19, 72, 130, 0.05);
        }

        .navbar-brand {
            color: var(--primary-dark);
            font-weight: 800;
            font-size: 20px;
            letter-spacing: -0.4px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .brand-dot {
            width: 11px;
            height: 11px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2b7ed1, #67b2ff);
            box-shadow: 0 0 0 4px rgba(43, 126, 209, 0.16);
        }

        .nav-link {
            color: #364c63;
            font-weight: 600;
            font-size: 14.5px;
            margin-left: 18px;
            padding: 6px 2px;
            position: relative;
            transition: color 0.2s ease;
        }

        .nav-link:hover,
        .nav-link:focus,
        .nav-link.active {
            color: var(--primary);
        }

        .nav-link::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0;
            height: 2.5px;
            background: linear-gradient(90deg, var(--primary), #67b2ff);
            border-radius: 999px;
            transition: width 0.25s ease;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }

        /* HERO */
        .hero {
            position: relative;
            background:
                radial-gradient(circle at 85% 15%, rgba(62, 149, 236, 0.2), transparent 42%),
                radial-gradient(circle at 10% 85%, rgba(130, 193, 255, 0.22), transparent 45%),
                linear-gradient(160deg, #dceeff 0%, #eff6ff 55%, #f8fbff 100%);
            padding: 96px 0 88px;
            border-bottom: 1px solid var(--border-soft);
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.92);
            color: var(--primary-dark);
            border: 1px solid rgba(33, 110, 192, 0.18);
            padding: 7px 16px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 700;
            margin-bottom: 20px;
            box-shadow: 0 6px 16px rgba(19, 72, 130, 0.06);
        }

        .hero h1 {
            color: var(--primary-dark);
            font-size: clamp(34px, 4.6vw, 50px);
            font-weight: 800;
            letter-spacing: -0.9px;
            line-height: 1.15;
            margin-bottom: 20px;
        }

        .hero h1 span {
            color: var(--primary);
        }

        .hero p {
            color: var(--text-muted);
            font-size: 17px;
            line-height: 1.8;
            margin-bottom: 30px;
            max-width: 580px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            align-items: center;
        }

        .btn-utama {
            background: linear-gradient(135deg, #2677cc, #155294);
            color: #ffffff;
            padding: 13px 28px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 700;
            font-size: 15px;
            box-shadow: 0 12px 24px rgba(21, 82, 148, 0.24);
            transition: transform 0.22s ease, box-shadow 0.22s ease;
        }

        .btn-utama:hover {
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 16px 28px rgba(21, 82, 148, 0.32);
        }

        .btn-sekunder {
            background: rgba(255, 255, 255, 0.85);
            color: var(--primary-dark);
            border: 1px solid rgba(33, 110, 192, 0.22);
            padding: 12px 24px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 700;
            font-size: 15px;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .btn-sekunder:hover {
            background: #ffffff;
            color: var(--primary);
            transform: translateY(-2px);
        }

        .hero-panel {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.95);
            border-radius: 24px;
            padding: 28px;
            box-shadow: var(--shadow-hover);
        }

        .hero-panel-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 18px;
            margin-bottom: 20px;
            border-bottom: 1px solid var(--border-soft);
        }

        .hero-panel-title {
            font-weight: 800;
            color: var(--primary-dark);
            font-size: 16px;
            margin: 0;
        }

        .hero-panel-tag {
            background: var(--primary-light);
            color: var(--primary-dark);
            font-size: 12px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 999px;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
            margin-bottom: 20px;
        }

        .stat-box {
            background: var(--bg-main);
            border: 1px solid var(--border-soft);
            border-radius: 16px;
            padding: 16px;
        }

        .stat-number {
            font-size: 24px;
            font-weight: 800;
            color: var(--primary-dark);
            line-height: 1.1;
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 13px;
            color: var(--text-muted);
            font-weight: 600;
        }

        .hero-note {
            background: #eef6ff;
            border-left: 4px solid var(--primary);
            border-radius: 0 12px 12px 0;
            padding: 14px 16px;
            font-size: 14px;
            color: #2c435c;
            line-height: 1.6;
        }

        /* SECTIONS */
        section {
            padding: 84px 0;
            scroll-margin-top: 76px;
        }

        .section-alt {
            background: var(--bg-alt);
            border-top: 1px solid var(--border-soft);
            border-bottom: 1px solid var(--border-soft);
        }

        .section-eyebrow {
            display: block;
            text-align: center;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: var(--primary);
            margin-bottom: 8px;
        }

        .judul {
            text-align: center;
            color: var(--primary-dark);
            font-weight: 800;
            font-size: clamp(26px, 3.4vw, 35px);
            letter-spacing: -0.5px;
            margin-bottom: 10px;
        }

        .judul::after {
            content: "";
            display: block;
            width: 52px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), #72b8ff);
            border-radius: 999px;
            margin: 12px auto 0;
        }

        .deskripsi {
            text-align: center;
            color: var(--text-muted);
            max-width: 650px;
            margin: 16px auto 46px;
            line-height: 1.75;
            font-size: 16px;
        }

        /* TENTANG & NILAI */
        .about-card {
            background: var(--surface);
            padding: 38px 42px;
            border-radius: 22px;
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            line-height: 1.9;
        }

        .about-card h4 {
            color: var(--primary-dark);
            font-weight: 800;
            letter-spacing: -0.3px;
        }

        .about-card p {
            color: #364b61;
        }

        .nilai-card {
            background: var(--surface);
            padding: 26px;
            border-radius: 20px;
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            height: 100%;
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .nilai-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
            border-color: rgba(33, 110, 192, 0.28);
        }

        .nilai-nomor {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: var(--primary-light);
            color: var(--primary-dark);
            font-weight: 800;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
        }

        .nilai-card h6 {
            color: var(--primary-dark);
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 8px;
        }

        .nilai-card p {
            color: var(--text-muted);
            font-size: 14.5px;
            line-height: 1.65;
            margin-bottom: 0;
        }

        /* DOKUMENTASI */
        .foto-card {
            background: var(--surface);
            border-radius: 22px;
            overflow: hidden;
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            height: 100%;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .foto-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-hover);
        }

        .foto-media {
            position: relative;
            overflow: hidden;
        }

        .foto-card img {
            width: 100%;
            height: 255px;
            object-fit: cover;
            display: block;
            transition: transform 0.35s ease;
        }

        .foto-card:hover img {
            transform: scale(1.03);
        }

        .foto-card .isi {
            padding: 22px 26px 24px;
        }

        .foto-card h5 {
            color: var(--primary-dark);
            font-weight: 700;
            margin-bottom: 8px;
        }

        .foto-card p {
            color: var(--text-muted);
            margin-bottom: 0;
            line-height: 1.65;
            font-size: 15px;
        }

        .foto-hint {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-top: 14px;
            font-size: 13px;
            font-weight: 700;
            color: var(--primary);
        }

        /* VIDEO */
        .video-section {
            background: var(--bg-main);
        }

        .video-card {
            background: var(--surface);
            padding: 22px;
            border-radius: 26px;
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-hover);
            max-width: 1160px;
            width: 100%;
            margin: 0 auto;
        }

        .video-card video {
            width: 100%;
            height: clamp(320px, 65vh, 720px);
            object-fit: contain;
            border-radius: 16px;
            display: block;
            background: #09111e;
        }

        /* ANGGOTA */
        .anggota-card {
            background: var(--surface);
            text-align: center;
            padding: 28px 20px;
            border-radius: 22px;
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            color: var(--primary-dark);
            height: 100%;
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }

        .anggota-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-hover);
            border-color: rgba(33, 110, 192, 0.32);
        }

        .foto-anggota {
            width: 124px;
            height: 124px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid var(--primary-light);
            box-shadow: 0 8px 18px rgba(19, 72, 130, 0.12);
            margin-bottom: 16px;
        }

        .anggota-card h5 {
            font-weight: 700;
            margin-bottom: 6px;
            color: var(--primary-dark);
        }

        .anggota-card small {
            display: inline-block;
            background: #eef6ff;
            color: var(--primary);
            font-weight: 600;
            font-size: 12px;
            padding: 4px 12px;
            border-radius: 999px;
        }

        /* PESAN */
        .pesan {
            background:
                radial-gradient(circle at top left, rgba(126, 192, 255, 0.24), transparent 45%),
                linear-gradient(135deg, #226ec0 0%, #134882 100%);
            color: #ffffff;
            text-align: center;
            padding: 78px 20px;
        }

        .pesan h2 {
            font-weight: 800;
            letter-spacing: -0.4px;
        }

        .pesan p {
            max-width: 660px;
            margin: 0 auto;
            line-height: 1.85;
            color: rgba(255, 255, 255, 0.92);
            font-size: 16.5px;
        }

        .quote-box {
            margin-top: 28px;
            padding: 18px 24px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            max-width: 620px;
            margin-left: auto;
            margin-right: auto;
            font-weight: 600;
            font-style: italic;
        }

        /* FOOTER */
        footer {
            background: #0f2c4c;
            color: rgba(255, 255, 255, 0.88);
            text-align: center;
            padding: 26px 16px;
        }

        /* TOMBOL KEMBALI KE ATAS */
        .btn-top {
            position: fixed;
            right: 22px;
            bottom: 22px;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: none;
            background: var(--primary-dark);
            color: #ffffff;
            font-weight: 800;
            box-shadow: 0 10px 22px rgba(15, 44, 76, 0.3);
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: opacity 0.25s ease, transform 0.25s ease, visibility 0.25s ease, background 0.25s ease;
            z-index: 1030;
        }

        .btn-top.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .btn-top:hover {
            background: var(--primary);
        }

        @media (max-width: 991px) {
            .hero {
                padding: 76px 0 72px;
            }

            .hero-panel {
                margin-top: 32px;
            }
        }

        @media (max-width: 768px) {
            section {
                padding: 60px 0;
            }

            .about-card {
                padding: 24px 20px;
            }

            .nav-link {
                margin-left: 0;
                padding: 8px 0;
            }

            .nav-link::after {
                display: none;
            }

            .video-card {
                padding: 12px;
                border-radius: 18px;
            }

            .video-card video {
                height: clamp(230px, 42vh, 380px);
                border-radius: 12px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">

        <a class="navbar-brand" href="#beranda">
            <span class="brand-dot" aria-hidden="true"></span>
            Kelompok 1
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#menu"
            aria-controls="menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="#beranda">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#tentang">Tentang Kegiatan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#dokumentasi">Dokumentasi</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#video">Video</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#anggota">Anggota</a>
                </li>
            </ul>
        </div>

    </div>
</nav>

<!-- BERANDA -->
<section class="hero" id="beranda">
    <div class="container">
        <div class="row align-items-center g-4">

            <div class="col-lg-7 text-center text-lg-start">
                <span class="hero-badge">Dokumentasi &amp; Refleksi Kelompok 1</span>

                <h1>Saling Membantu Saat <span>Error Codingan</span></h1>

                <p class="mx-auto mx-lg-0">
                    Bersama kita belajar tentang arti kepedulian,
                    kebersamaan, dan saling membantu teman.
                    Karena setiap kesulitan akan terasa lebih ringan
                    ketika kita menghadapinya bersama.
                </p>

                <div class="hero-actions justify-content-center justify-content-lg-start">
                    <a href="#tentang" class="btn-utama">
                        Lihat Kegiatan Kami
                    </a>
                    <a href="#video" class="btn-sekunder">
                        Tonton Video
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="hero-panel">
                    <div class="hero-panel-top">
                        <h5 class="hero-panel-title">Ringkasan Kelompok 1</h5>
                        <span class="hero-panel-tag">Solid &amp; Peduli</span>
                    </div>

                    <div class="stat-grid">
                        <div class="stat-box">
                            <div class="stat-number">7</div>
                            <div class="stat-label">Anggota Aktif</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-number">100%</div>
                            <div class="stat-label">Semangat Kolaborasi</div>
                        </div>
                    </div>

                    <div class="hero-note">
                        Satu bug atau error bukan alasan untuk menyerah sendirian—selalu ada teman yang siap diskusi dan membantu.
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- TENTANG KEGIATAN -->
<section id="tentang">
    <div class="container">

        <span class="section-eyebrow">Makna &amp; Tujuan</span>
        <h2 class="judul">Tentang Kegiatan</h2>

        <p class="deskripsi">
            Kebersamaan dimulai dari hal sederhana.
        </p>

        <div class="about-card mb-4">

            <h4 class="mb-3">
                Pentingnya Saling Membantu
            </h4>

            <p>
                Kegiatan ini merupakan bentuk kepedulian
                antarteman dalam menghadapi kesulitan.
                Ketika salah satu teman mengalami masalah,
                teman lainnya hadir untuk memberikan bantuan
                dan dukungan.
            </p>

            <p>
                Melalui kegiatan ini, kami belajar untuk
                saling menghargai, bekerja sama, bersabar,
                dan tidak membiarkan teman menghadapi
                kesulitannya sendirian.
            </p>

            <p class="mb-0">
                Kami percaya bahwa kebersamaan bukan hanya
                tentang bekerja bersama, tetapi juga tentang
                saling peduli dan menguatkan.
            </p>

        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="nilai-card">
                    <div class="nilai-nomor">01</div>
                    <h6>Cepat Tanggap</h6>
                    <p>
                        Mau meluangkan waktu saat ada teman yang
                        terhambat bug atau error pada kode.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="nilai-card">
                    <div class="nilai-nomor">02</div>
                    <h6>Berbagi Pengetahuan</h6>
                    <p>
                        Menjelaskan alur masalah dengan sabar agar
                        teman ikut memahami cara penyelesaiannya.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="nilai-card">
                    <div class="nilai-nomor">03</div>
                    <h6>Tumbuh Bersama</h6>
                    <p>
                        Menjadikan setiap kendala teknis sebagai
                        pelajaran bersama demi hasil terbaik.
                    </p>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- DOKUMENTASI -->
<section id="dokumentasi" class="section-alt">
    <div class="container">

        <span class="section-eyebrow">Galeri Momen</span>
        <h2 class="judul">Dokumentasi Kegiatan</h2>

        <p class="deskripsi">
            Momen kebersamaan saat membantu teman. Klik kartu untuk memperbesar foto.
        </p>

        <div class="row g-4 justify-content-center">

            <div class="col-md-5">
                <div class="foto-card"
                     role="button"
                     tabindex="0"
                     data-bs-toggle="modal"
                     data-bs-target="#modalFoto"
                     data-foto="<?php echo e(asset('assets/dokumentasi/bantuan1.jpg')); ?>"
                     data-judul="Saling Membantu"
                     data-ket="Memberikan bantuan kepada teman yang sedang mengalami kesulitan.">

                    <div class="foto-media">
                        <img src="<?php echo e(asset('assets/dokumentasi/bantuan1.jpg')); ?>"
                             alt="Membantu teman">
                    </div>

                    <div class="isi">
                        <h5>Saling Membantu</h5>

                        <p>
                            Memberikan bantuan kepada teman
                            yang sedang mengalami kesulitan.
                        </p>

                        <span class="foto-hint">Lihat ukuran penuh →</span>
                    </div>

                </div>
            </div>

            <div class="col-md-5">
                <div class="foto-card"
                     role="button"
                     tabindex="0"
                     data-bs-toggle="modal"
                     data-bs-target="#modalFoto"
                     data-foto="<?php echo e(asset('assets/dokumentasi/bantuan2.jpg')); ?>"
                     data-judul="Belajar Bersama"
                     data-ket="Menghadapi kesulitan dengan saling berbagi dan bekerja sama.">

                    <div class="foto-media">
                        <img src="<?php echo e(asset('assets/dokumentasi/bantuan2.jpg')); ?>"
                             alt="Belajar bersama">
                    </div>

                    <div class="isi">
                        <h5>Belajar Bersama</h5>

                        <p>
                            Menghadapi kesulitan dengan
                            saling berbagi dan bekerja sama.
                        </p>

                        <span class="foto-hint">Lihat ukuran penuh →</span>
                    </div>

                </div>
            </div>

        </div>

    </div>
</section>

<!-- VIDEO KEGIATAN -->
<section id="video" class="video-section">
    <div class="container">

        <span class="section-eyebrow">Cuplikan Kegiatan</span>
        <h2 class="judul">Video Kegiatan</h2>

        <p class="deskripsi">
            Dokumentasi kebersamaan Kelompok 1 saat saling membantu
            teman yang mengalami error codingan.
        </p>

        <div class="video-card">

            <video controls preload="metadata">
                <source
                    src="<?php echo e(asset('assets/video/kegiatan.mp4')); ?>"
                    type="video/mp4"
                >

                Browser kamu tidak mendukung pemutaran video.
            </video>

        </div>

        <p class="text-center text-secondary mt-3 mb-0">
            Bersama-sama membantu, belajar, dan menyelesaikan kesulitan.
        </p>

    </div>
</section>

<!-- ANGGOTA -->
<section id="anggota" class="section-alt">
    <div class="container">

        <span class="section-eyebrow">Tim Kami</span>
        <h2 class="judul">Anggota Kelompok 1</h2>

        <p class="deskripsi">
            Tujuh anggota yang saling bekerja sama dan membantu.
        </p>

        <?php
            $anggota = [
                [
                    'nama' => 'Dewi',
                    'foto' => 'dewi.jpg'
                ],
                [
                    'nama' => 'Friska',
                    'foto' => 'friska.jpg'
                ],
                [
                    'nama' => 'Lexsa',
                    'foto' => 'lexsa.jpg'
                ],
                [
                    'nama' => 'Nisa',
                    'foto' => 'nisa.jpg'
                ],
                [
                    'nama' => 'Wafa',
                    'foto' => 'wafa.jpg'
                ],
                [
                    'nama' => 'Dzulfikar',
                    'foto' => 'dzulfikar.jpg'
                ],
                [
                    'nama' => 'Sansan',
                    'foto' => 'sansan.jpg'
                ]
            ];
        ?>

        <div class="row g-4 justify-content-center">

            <?php $__currentLoopData = $anggota; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                <div class="col-6 col-md-4 col-lg-3">

                    <div class="anggota-card">

                        <img
                            src="<?php echo e(asset('assets/anggota/' . $item['foto'])); ?>"
                            alt="<?php echo e($item['nama']); ?>"
                            class="foto-anggota"
                        >

                        <h5><?php echo e($item['nama']); ?></h5>

                        <small>Anggota Kelompok 1</small>

                    </div>

                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>

    </div>
</section>

<!-- PESAN -->
<section class="pesan">
    <div class="container">

        <h2 class="mb-3">
            Bersama Kita Lebih Kuat
        </h2>

        <p>
            Jangan ragu untuk membantu teman,
            karena kebaikan kecil dapat memberikan
            arti yang besar bagi orang lain.
        </p>

        <div class="quote-box">
            "Satu teman membantu, banyak kesulitan menjadi ringan."
        </div>

    </div>
</section>

<!-- FOOTER -->
<footer>

    <p class="mb-1 fw-semibold">
        © 2026 Kelompok 1
    </p>

    <small>
        Saling Membantu Saat Error Codingan
    </small>

</footer>

<!-- MODAL FOTO DOKUMENTASI -->
<div class="modal fade" id="modalFoto" tabindex="-1" aria-labelledby="modalFotoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 overflow-hidden">
            <div class="modal-header border-0 pb-2">
                <h5 class="modal-title fw-bold" id="modalFotoLabel" style="color:#134882;">Dokumentasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body pt-2">
                <img id="modalFotoImg" src="" alt="" class="w-100 rounded-3 mb-3" style="max-height: 70vh; object-fit: contain; background: #f5f9ff;">
                <p id="modalFotoKet" class="text-secondary mb-0"></p>
            </div>
        </div>
    </div>
</div>

<!-- TOMBOL KEMBALI KE ATAS -->
<button type="button" class="btn-top" id="btnTop" aria-label="Kembali ke atas" title="Kembali ke atas">
    ↑
</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const modalFoto = document.getElementById('modalFoto');
    if (modalFoto) {
        modalFoto.addEventListener('show.bs.modal', function (event) {
            const card = event.relatedTarget;
            if (!card) return;
            document.getElementById('modalFotoLabel').textContent = card.getAttribute('data-judul') || 'Dokumentasi';
            const img = document.getElementById('modalFotoImg');
            img.src = card.getAttribute('data-foto') || '';
            img.alt = card.getAttribute('data-judul') || 'Dokumentasi';
            document.getElementById('modalFotoKet').textContent = card.getAttribute('data-ket') || '';
        });
    }

    const btnTop = document.getElementById('btnTop');
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.navbar .nav-link');

    window.addEventListener('scroll', function () {
        if (window.scrollY > 360) {
            btnTop.classList.add('show');
        } else {
            btnTop.classList.remove('show');
        }

        let currentId = '';
        sections.forEach(function (sec) {
            const top = sec.offsetTop - 130;
            if (window.scrollY >= top) {
                currentId = sec.getAttribute('id');
            }
        });

        if (currentId) {
            navLinks.forEach(function (link) {
                link.classList.toggle('active', link.getAttribute('href') === '#' + currentId);
            });
        }
    });

    btnTop.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
</script>

</body>
</html><?php /**PATH C:\Users\ASUS\kelompok1\resources\views/beranda.blade.php ENDPATH**/ ?>