# Sistem Multimedia - Pertemuan 1

Proyek ini adalah aplikasi web sederhana berbasis CodeIgniter 4. Halaman utamanya menampilkan profil Dev Studio, informasi layanan, galeri gambar, dan jam operasional.

## Struktur Proyek

```text
app/
├── Config/          # Konfigurasi aplikasi, termasuk Routes.php
├── Controllers/     # BaseController, Home, dan Multimedia
├── Database/
│   ├── Migrations/  # Lokasi migration database
│   └── Seeds/       # Lokasi seeder database
└── Views/
    ├── v_multimedia.php    # Tampilan halaman utama
    └── welcome_message.php # Tampilan bawaan CodeIgniter

public/
├── assets/img/      # logo.png, banner.png, animasi.gif
└── index.php        # Front controller aplikasi

system/              # Framework CodeIgniter 4
tests/               # Pengujian PHPUnit
writable/            # File runtime seperti cache, log, dan session

composer.json        # Dependensi PHP dan script Composer
phpunit.dist.xml     # Konfigurasi PHPUnit
spark                # CLI CodeIgniter
```

## Rute

Rute aplikasi didefinisikan di `app/Config/Routes.php`.

| Metode | URI | Controller | Hasil |
| --- | --- | --- | --- |
| `GET` | `/` | `Multimedia::index` | Menampilkan halaman dari view `v_multimedia` |

Auto-routing dinonaktifkan, sehingga hanya rute yang didefinisikan secara eksplisit yang dapat diakses.
