<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title); ?></title>

    <!-- Google Fonts: Poppins, Raleway, dan Open Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,400;0,600;1,400&family=Poppins:wght@600;700&family=Raleway:wght@500;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            max-width: 850px;
            margin: 40px auto;
            padding: 0 20px;
            line-height: 1.7;
        }

        /* Header dengan Logo */
        .header-brand {
            display: flex;
            align-items: center;
            gap: 15px;
            animation: munculHalus 1s ease-out;
        }

        .header-brand img {
            width: 55px;
            height: 55px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #cbd5e1;
        }

        h1 {
            font-family: 'Poppins', sans-serif;
            color: #0f172a;
            margin: 0;
        }

        h2 {
            font-family: 'Poppins', sans-serif;
            color: #0369a1;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 5px;
            margin-top: 30px;
        }

        h3 {
            font-family: 'Raleway', sans-serif;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }

        /* Teks Berjalan */
        .promo-banner {
            background-color: #fef3c7;
            color: #92400e;
            padding: 8px 12px;
            border-radius: 6px;
            overflow: hidden;
            white-space: nowrap;
            margin: 15px 0 25px;
            font-weight: 600;
            border: 1px solid #fde68a;
        }

        .promo-banner span {
            display: inline-block;
            animation: geserKiri 15s linear infinite;
        }

        /* Galeri Gambar */
        .galeri-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 16px;
            margin-top: 15px;
        }

        .kartu-gambar {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 10px;
            text-align: center;
        }

        .kartu-gambar img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 6px;
        }

        .kartu-gambar p {
            margin: 8px 0 0;
            font-size: 0.9rem;
            font-weight: 600;
            color: #475569;
        }

        .catatan-polos {
            font-family: monospace;
            background-color: #e2e8f0;
            padding: 10px 14px;
            border-radius: 5px;
            font-size: 0.92rem;
        }

        @keyframes munculHalus {
            from { opacity: 0; transform: translateY(-12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes geserKiri {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }

        footer {
            margin-top: 50px;
            padding-top: 15px;
            border-top: 1px solid #cbd5e1;
            font-size: 0.85rem;
            color: #64748b;
        }
    </style>
</head>
<body>

    <!-- Header dengan Komponen Gambar -->
    <div class="header-brand">
        <img src="<?= base_url('assets/img/logo.png'); ?>" alt="Logo Dev Studio">
        <div>
            <h1>Dev Studio</h1>
            <small>Dikelola oleh: <?= esc($nama); ?> (<?= esc($npm); ?> - <?= esc($kelas); ?>)</small>
        </div>
    </div>

    <div class="promo-banner">
        <span>PROMO : Diskon 20% pembuatan website &amp; sistem inventaris berbasis PHP dan React!</span>
    </div>

    <h2 id="tentang">Tentang Layanan Kami</h2>

    <h3>Solusi Pembuatan Aplikasi Web Modern</h3>
    <p>
        <strong>Dev Studio</strong> menyediakan jasa pembuatan <i>landing page</i>, sistem informasi akademik, hingga aplikasi kasir berbasis web. Setiap proyek dikerjakan dengan struktur kode yang rapi, <span style="color: #0284c7; font-weight: bold;">tampilan responsif</span>, serta keamanan data yang terjamin.
    </p>

    <!-- Bagian Galeri Komponen Gambar -->
    <h2>Portofolio &amp; Aktivitas Studio</h2>
    <div class="galeri-grid">
        <div class="kartu-gambar">
            <img src="<?= base_url('assets/img/banner.png'); ?>" alt="Workspace Pengembangan Web">
            <p>Pengembangan Sistem Web</p>
        </div>
        <div class="kartu-gambar">
            <img src="<?= base_url('assets/img/animasi.gif'); ?>" alt="Suasana Coding">
            <p>Proses Debugging &amp; Testing</p>
        </div>
    </div>

    <h3>Informasi Kontak &amp; Jam Operasional</h3>
    <p class="catatan-polos">
        Jam Operasional: Senin - Jumat (09.00 - 17.00 WIB) | Lokasi: Cikarang Barat, Bekasi | Status Antrean: OPEN
    </p>

    <p>
        Tertarik berkonsultasi mengenai kebutuhan sistem Anda? Kunjungi kembali bagian <a href="#tentang">Tentang Layanan Kami</a> atau hubungi tim kami melalui halaman kontak resmi.
    </p>

    <footer>
        &copy; 2026 Joshua Natanael Imanuel — Cikarang Barat, Bekasi.
    </footer>

</body>
</html>