# Isiin

Isiin adalah marketplace home staging yang mempertemukan pemilik properti dengan vendor penyewaan furniture dan dekorasi. Pengguna dapat mencari paket staging berdasarkan ruangan dan gaya, melihat detail paket serta profil vendor, melakukan pemesanan, membayar melalui payment gateway, memantau status pesanan, dan memberikan ulasan setelah pesanan selesai.

Model layanan Isiin bersifat asset-light: furniture, pengiriman, pemasangan, dan pengambilan ditangani oleh vendor. Isiin memperoleh komisi dari transaksi yang berhasil melalui platform.

## Demo dan tautan

- Landing page: <https://isiin.vercel.app/>
- Aplikasi: <https://isiin.vercel.app/paket>
- Prototype interaktif: <https://isiin.vercel.app/prototype/aplikasi>
- Katalog vendor: <https://isiin.vercel.app/cari-vendor>
- Repository: <https://github.com/wilwillie/isiin-app>

## Fitur utama

- Katalog paket furniture berdasarkan tipe ruangan, gaya, harga, dan durasi sewa.
- Profil vendor, portofolio, rating, dan ulasan.
- Rekomendasi paket berdasarkan kebutuhan ruangan, gaya, budget, dan ukuran.
- Pemesanan dengan jadwal sewa, alamat properti, detail ruangan, dan foto ruangan.
- Verifikasi vendor dan pengelolaan paket furniture.
- Pembayaran melalui Midtrans Snap.
- Pemantauan status pesanan dari konfirmasi hingga pengambilan furniture.
- Permintaan pengambilan lebih awal.
- Ulasan setelah pesanan selesai.
- Sengketa dengan bukti foto, pesan, dan penyelesaian oleh admin.
- Pengelolaan profil, password, dan penghapusan akun.

## Role dan hak akses

### Customer

Customer adalah pemilik properti atau pengguna yang membutuhkan layanan home staging. Customer dapat:

1. Membuat akun dan mengelola profil.
2. Menjelajahi katalog serta mencari paket furniture.
3. Melihat detail paket, vendor, portofolio, rating, dan ulasan.
4. Mengisi detail pemesanan, termasuk tanggal sewa, alamat, ukuran ruangan, dan foto ruangan.
5. Membayar pesanan yang sudah dikonfirmasi vendor.
6. Memantau status pesanan.
7. Membatalkan pesanan sesuai status dan aturan yang berlaku.
8. Meminta pengambilan furniture lebih awal.
9. Mengajukan sengketa dan mengirim bukti.
10. Memberikan rating dan ulasan setelah pesanan selesai.

### Vendor

Vendor adalah penyedia furniture dan layanan pemasangan. Vendor dapat:

1. Membuat akun dan mengajukan profil bisnis.
2. Mengelola paket furniture, harga, durasi, biaya pengiriman, dan pemasangan.
3. Mengelola portofolio proyek.
4. Melihat pesanan yang masuk.
5. Menerima, menolak, atau meminta informasi tambahan dari customer.
6. Menandai furniture sudah dipasang.
7. Menandai pesanan selesai setelah furniture diambil.
8. Mengajukan sengketa jika diperlukan.

Perubahan profil, password, atau penghapusan akun vendor diajukan melalui sistem dan perlu ditinjau admin.

### Admin

Admin mengelola operasional dan moderasi platform. Admin dapat:

1. Melihat dashboard statistik pengguna, pesanan, dan komisi.
2. Memverifikasi atau menonaktifkan status vendor.
3. Meninjau permintaan perubahan profil vendor.
4. Memantau aktivitas paket dan transaksi.
5. Meninjau sengketa, bukti, dan percakapan.
6. Menyelesaikan sengketa antara customer dan vendor.

## Alur penggunaan aplikasi

### Alur Customer

1. Customer membuka katalog dan memilih paket berdasarkan ruangan, gaya, harga, atau durasi.
2. Customer melihat detail paket, isi furniture, profil vendor, portofolio, dan ulasan.
3. Customer mengisi formulir pemesanan, yaitu tanggal sewa, alamat properti, ukuran ruangan, tinggi plafon, dan foto ruangan.
4. Sistem membuat pesanan dengan status `pending`.
5. Vendor memeriksa detail pesanan, lalu menerima, menolak, atau meminta informasi tambahan.
6. Jika diterima, status pesanan berubah menjadi `confirmed` dan customer dapat melakukan pembayaran.
7. Setelah pembayaran terverifikasi, status berubah menjadi `paid`.
8. Vendor mengantarkan dan memasang furniture. Status berubah menjadi `installed`.
9. Setelah masa sewa berakhir atau customer meminta pengambilan lebih awal, status berubah menjadi `pickup_pending`.
10. Vendor mengambil furniture dan menandai pesanan selesai dengan status `completed`.
11. Customer dapat memberikan rating dan ulasan.

### Alur Vendor

1. Vendor mendaftar dan melengkapi informasi bisnis.
2. Admin memeriksa dan memverifikasi vendor.
3. Vendor menambahkan paket furniture beserta foto, harga, durasi, dan biaya layanan.
4. Customer membuat pesanan melalui paket tersebut.
5. Vendor memeriksa detail properti dan menentukan apakah pesanan dapat dipenuhi.
6. Vendor memproses pemasangan, pengambilan, dan penyelesaian pesanan.

### Alur Admin

1. Admin masuk ke dashboard.
2. Admin memverifikasi vendor dan memantau paket yang tersedia.
3. Admin meninjau permintaan perubahan data vendor.
4. Admin menangani sengketa dengan memeriksa deskripsi, foto bukti, dan pesan dari pihak terkait.
5. Admin menetapkan penyelesaian dan mengubah status sengketa menjadi `resolved`.

## Pembayaran melalui Midtrans

Isiin menggunakan Midtrans Snap sebagai payment gateway. Pembayaran hanya tersedia untuk pesanan yang sudah dikonfirmasi vendor.

### Cara melakukan pembayaran

1. Login sebagai customer.
2. Buka menu pesanan.
3. Pilih pesanan dengan status `confirmed`.
4. Tekan **Bayar via Midtrans**.
5. Sistem membuat transaksi Snap dan mengarahkan customer ke halaman checkout Midtrans.
6. Customer memilih metode pembayaran yang tersedia dan menyelesaikan pembayaran.
7. Midtrans mengirim notifikasi ke endpoint `/midtrans/notifications`.
8. Server memverifikasi signature, status transaksi, mata uang, dan nominal pembayaran.
9. Pesanan hanya berubah menjadi `paid` jika notifikasi valid dan pembayaran berstatus berhasil, seperti `settlement` atau `capture` dengan fraud status yang diterima.

Redirect browser saja tidak dianggap sebagai bukti pembayaran. Status pembayaran ditentukan oleh webhook Midtrans yang telah diverifikasi server.

### Mode Sandbox

Untuk pengujian lokal, gunakan kredensial Midtrans Sandbox. Contoh kartu uji:

- Nomor kartu: `4811 1111 1111 1114`
- CVV: `123`
- Kedaluwarsa: tanggal di masa depan
- OTP: `112233`

Gunakan data Sandbox hanya untuk pengujian. Jangan memasukkan server key atau signature key ke repository.

## Prototype interaktif

Prototype pada `/prototype/aplikasi` digunakan untuk mencoba alur antarmuka tanpa transaksi nyata. Prototype mencakup:

- Onboarding.
- Sign in dan register.
- Main screen dan katalog.
- Pencarian dan detail paket.
- Booking demo.
- Simulasi pembayaran.
- Konfirmasi pesanan.
- Pemantauan status pesanan.
- Profile dan delete account.
- Simulasi feedback.

Data pada prototype bersifat contoh dan tidak membuat pesanan atau pembayaran sungguhan.

## Tech stack

- **Back-end:** PHP 8.2+, Laravel 12, MVC, Eloquent ORM, middleware, validation, session, queue, scheduler.
- **Front-end:** Laravel Blade, Tailwind CSS 4, Vite 7, JavaScript, Axios.
- **Database:** PostgreSQL melalui Supabase untuk production; SQLite untuk local development atau testing.
- **Payment:** Midtrans Snap.
- **File storage:** Supabase Storage melalui S3-compatible filesystem, dengan bucket publik dan privat.
- **AI recommendation:** Ollama sebagai opsi AI lokal dengan fallback local ranking.
- **Web server dan deployment:** Apache, Docker, dan Vercel Container Runtime.
- **Quality tools:** PHPUnit, Laravel Pint, Composer, npm, Git, dan GitHub.

## Instalasi lokal

### Prasyarat

- PHP 8.2 atau lebih baru.
- Composer.
- Node.js dan npm.
- SQLite atau PostgreSQL.
- Git.

### Setup

```sh
git clone https://github.com/wilwillie/isiin-app.git
cd isiin
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Pada macOS/Linux, gunakan `cp .env.example .env` sebagai pengganti `copy .env.example .env`.

Untuk pengembangan dengan hot reload, jalankan:

```sh
npm run dev
```

Atur `APP_URL`, konfigurasi database, dan kredensial layanan eksternal di `.env`. Jangan commit file `.env`.

## Konfigurasi Midtrans lokal

Tambahkan kredensial Sandbox ke `.env`:

```dotenv
MIDTRANS_SERVER_KEY=SB-Mid-server-...
MIDTRANS_SIGNATURE_KEY=...
MIDTRANS_IS_PRODUCTION=false
APP_URL=http://127.0.0.1:8000
```

Untuk menerima webhook di komputer lokal, gunakan URL publik dari tunnel seperti ngrok, lalu atur Payment Notification URL Midtrans ke:

```text
https://<domain-publik>/midtrans/notifications
```

Setelah mengubah environment variable, bersihkan cache konfigurasi:

```sh
php artisan config:clear
```

## Pengambilan furniture otomatis

Jika masa sewa berakhir dan customer tidak meminta pengambilan lebih awal, pesanan dapat masuk ke status `pickup_pending` secara otomatis. Jalankan scheduler Laravel saat development:

```sh
php artisan schedule:work
```

Scheduler memeriksa pesanan setiap hari sesuai zona waktu `APP_DISPLAY_TIMEZONE`, yang secara default menggunakan `Asia/Jakarta`.

## Testing

Jalankan seluruh test dengan:

```sh
php artisan test
```

atau:

```sh
composer test
```

Test mencakup autentikasi, role access, katalog vendor, pricing paket, alur pesanan, pembayaran Midtrans, review, dispute, file privat, dan dashboard admin.

## Deployment

Aplikasi dapat dijalankan sebagai container menggunakan Docker dan Vercel Container Runtime. Untuk production, gunakan PostgreSQL dan object storage seperti Supabase, atur `APP_URL` ke domain HTTPS, dan konfigurasi webhook Midtrans ke domain production.

Environment variable penting:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:<application-key>
APP_URL=https://<production-domain>
APP_DISPLAY_TIMEZONE=Asia/Jakarta
DB_CONNECTION=pgsql
DB_URL=<postgresql-connection-url>
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=sync

MIDTRANS_SERVER_KEY=<sandbox-or-production-server-key>
MIDTRANS_SIGNATURE_KEY=<signature-key>
MIDTRANS_IS_PRODUCTION=false
```

Simpan semua credentials sebagai environment variables pada platform deployment. Jangan menaruh key, password, atau file `.env` di repository publik.

## License

Project ini menggunakan [MIT License](https://opensource.org/licenses/MIT).
