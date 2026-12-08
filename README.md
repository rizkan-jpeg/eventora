# Eventora

**Tiket acara & check-in** — pengunjung memilih konser, konferensi, atau workshop, memesan tiket, membayar (simulasi), lalu menunjukkan kode tiket di gerbang. Penyelenggara mengelola acara, kelas tiket, pesanan, dan check-in.

![Laravel](https://img.shields.io/badge/Laravel_12-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8.2-777BB4?style=flat-square&logo=php&logoColor=white)
![Blade](https://img.shields.io/badge/Blade-F05340?style=flat-square&logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS_4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-003B57?style=flat-square&logo=sqlite&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=flat-square&logo=vite&logoColor=white)
![Tests](https://img.shields.io/badge/tests-14_passing-2ea44f?style=flat-square)

> Proyek portofolio. Acara dan pembeli adalah **data contoh fiktif**; pembayaran hanya **simulasi** (tidak ada payment gateway).

![Landing page](docs/desktop-01-landing.png)
![Dashboard admin](docs/desktop-02-admin-dashboard.png)

## Fitur

| Peran | Fitur |
|---|---|
| **Publik** | Daftar acara mendatang dengan filter kategori, kota, dan pencarian; halaman acara dengan kelas tiket dan sisa kuota |
| **User** (pembeli) | Pesan sampai 5 tiket per pesanan; kuota dikunci saat memesan (transaksi DB + `lockForUpdate`) |
| | Pembayaran simulasi (VA / QRIS / e-wallet) dengan batas 2 jam; lewat batas atau dibatalkan → kuota dikembalikan |
| | E-tiket dengan kode unik per tiket, dashboard tiket mendatang |
| **Admin** (penyelenggara) | CRUD acara + hingga 4 kelas tiket; kuota tidak bisa diturunkan di bawah yang terjual; acara dengan penjualan lunas tidak bisa dihapus |
| | Daftar pesanan dengan filter status dan acara |
| | Check-in: validasi kode tiket (harus lunas, hanya sekali pakai) |
| | Dashboard: pendapatan lunas, grafik 14 hari, tiket terjual, keterisian per acara |

Keamanan dasar: password di-hash, CSRF di semua form, rate limit login, role dicek di server, pembeli hanya bisa membuka pesanannya sendiri, validasi semua input.

## Instalasi

```bash
git clone https://github.com/rizkan-jpeg/eventora.git && cd eventora
composer install && npm install && npm run build
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate --seed
php artisan serve
```

## Akun demo

| Peran | Email | Password |
|---|---|---|
| Admin (penyelenggara) | `admin@demo.test` | `password` |
| User (pembeli) | `user@demo.test` | `password` |

## Tes

```bash
php artisan test   # 14 tes: login, role, kuota & pembayaran, batas pesanan, pembatalan & kedaluwarsa, privasi pesanan, check-in, CRUD acara
```

## Struktur

Dibangun di atas starter kit Laravel milik saya sendiri (auth admin/user, middleware role, layout, komponen Blade). File khusus Eventora: `app/Models/{Event,TicketType,Order,Ticket}.php`, `app/Http/Controllers/{EventBrowseController,OrderController,Admin/*}.php`, `routes/project.php`, `resources/views/{events,orders,admin,dashboard}`, `resources/css/theme.css`.

## Kredit

Foto dari [Unsplash](https://unsplash.com) (lisensi Unsplash): ActionVance, Danny Howe, Nainoa Shizuru, Aditya Chinchure, Yvette de Wit, Headway, Stem List, Timur Shakerzianov, Vishnu R Nair, Nicholas Green. Font: Bricolage Grotesque & Instrument Sans (Bunny Fonts).

Dikembangkan dengan bantuan AI (Claude): saya menentukan scope, arah desain, dan meninjau serta menguji hasilnya.
