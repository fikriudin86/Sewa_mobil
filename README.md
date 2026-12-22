<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

# Sewa Mobil — Tahap 18: Pengujian, Penyempurnaan dan Finalisasi

Dasar ZIP: sewa_mobil(20261221-201027).zip. Progres sebelum pengujian akhir: estimasi 94,1%. Target 100% lingkup demonstrasi akademik setelah tes dan UAT lulus, bukan jaminan siap production.

## 18.1 Audit source dan koreksi
ZIP diperiksa tanpa membaca isi .env, foto privat atau histori Git. Terlihat arsip memuat .env dan .git; jangan upload ZIP asli ke GitHub/publik. Ada empat path yang tidak cocok dengan class/view Laravel di ZIP:
- app/Http/Controllers/Admin/HandoveController.php -> HandoverController.php
- resources/views/admin/handover/index.blade.php -> admin/handovers/index.blade.php
- resources/views/admin/customer/index.blade.php -> admin/customers/index.blade.php
- resources/views/admin/report/index.blade.php -> admin/reports/index.blade.php
Perbaikan ada di paket. Jika di lokal nama salah masih ada, pindahkan ke backup DI LUAR proyek; jangan simpan class ganda. Jangan mengganti controller report atau customer lain yang sudah benar.
Tambahan koreksi: batas harga sesuai DECIMAL(12,2) sebelum perkalian, UserSeeder tidak membuat password bawaan atau mereset akun lama, CarSeeder tidak membuat mobil rented palsu pada instalasi baru, template .env.example untuk XAMPP, .gitignore data privat, .htaccess root untuk alur artisan serve, audit data read-only, pengujian terisolasi dan dokumentasi. Tidak ada migration baru.

## 18.2 Pemasangan
1. Backup source serta database db_sewa_mobil. Stop server/scheduler Ctrl+C, MySQL dapat berjalan. Jangan jalankan migration reset/fresh, jangan ganti .env lokal dengan template dan jangan generate key ulang.
2. Pilih HTML siap copas atau ZIP. Gabungkan folder app, database, resources, tests ke root proyek; salin phpunit.xml, .env.example, .gitignore, .htaccess, README.md dan dua panduan. Jika root .htaccess sudah ada, backup sebelum mengganti. Jangan ekstrak menimpa seluruh proyek atau file .env. File PHP dimulai tepat dengan <?php tanpa BOM.
3. Root .htaccess menolak akses Apache langsung ke proyek di htdocs jika Apache menghormati AllowOverride; ini sengaja untuk artisan serve. Jangan aktifkan Apache untuk web demo, cukup MySQL. Kalau perlu phpMyAdmin, pastikan localhost saja dan hentikan Apache setelahnya. Alternatif pindahkan proyek di luar htdocs (lebih baik). Jika menggunakan Apache virtual host, harus khusus document root public/ di luar akses root htdocs yang lebih luas; sesuaikan konfigurasi akses, jangan mengandalkan .htaccess saja.
4. Pastikan php artisan migrate:status menunjukkan skema tahap 16 sudah Ran. Jika benar-benar pending, backup lalu migrate biasa.
5. Jika admin lama pernah memakai password bawaan, ganti dengan perintah php artisan app:admin-account admin@sewamobil.test (ganti email metode lokal bila berbeda); konfirmasi lalu masukkan password baru pada prompt tersembunyi. Perintah tidak mereset akun pelanggan, tidak otomatis mengubah APP_KEY atau password DB. Pastikan terminal mendukung input password tersembunyi. Jangan gunakan password default atau berbagi password.
6. .env lokal saat demo: APP_ENV=local, APP_DEBUG=false, PAYMENT_BANK_ENABLED=false, PAYMENT_TEST_UPLOADS=true hanya saat demo. Jangan menyisipkan data rekening atau bukti pembayaran asli. Setelah selesai ubah PAYMENT_TEST_UPLOADS=false. Jalankan php artisan config:clear setiap mengubah konfigurasi.

## 18.3 Pemeriksaan dasar
PowerShell di root C:\xampp\htdocs\sewa_mobil:
    php -v
    php --ini
    php -m
    composer check-platform-reqs
    php artisan config:clear
    php artisan migrate:status
    php -l app/Http/Controllers/Admin/HandoverController.php
    php -l app/Services/CarAvailabilityService.php
    php -l app/Console/Commands/AdminAccount.php
    php -l app/Console/Commands/AuditRental.php
    php -l tests/Feature/RentalFlowTest.php
    php artisan optimize:clear
    php artisan view:cache
    php artisan route:list
    php artisan schedule:list
    php artisan bookings:expire --dry-run
    php artisan rental:audit
    node --check public/assets/js/booking.js
    node --check public/assets/js/payment.js
Jika rental:audit bukan exit 0, lihat tabel temuan. Data seeded lama mungkin rented tanpa ongoing; periksa kondisi fisik dan histori secara manual. Jangan sekadar ubah status di Tinker. Audit tidak memperbaiki database.

# Koreksi tahap 18.4 — RentalFlowTest

Dasar: log Pasted text(8).txt (4 failed, 4 passed, 76 assertions) dan source ZIP sebelumnya. Tidak ada perubahan skema database.

## Temuan
1. Dashboard 500 ParseError unexpected end of file. Bentuk @php(...) sebelum blok @php ... @endphp pada source dashboard menyebabkan compiler Blade menangkap potongan HTML sebagai raw PHP. Ubah ke blok lengkap. Koreksi bentuk satu baris juga pada detail pengembalian dan partial pelanggan sebagai pencegahan.
2. Laporan 500 View [admin.reports.index] not found. Nama folder aktual harus plural sesuai view() controller. Pastikan juga customers dan handovers plural, serta HandoverController.php sesuai nama class.
3. Dua tes pembayaran menerima 419 karena helper test mengubah environment aplikasi menjadi local. Laravel secara default melewati validasi CSRF saat unit test, tetapi tidak ketika environment menjadi local. Paket memakai withoutMiddleware(ValidateCsrfToken::class) hanya pada instance test helper, setelah guard database SQLite memory dan Storage::fake. Tidak mengubah route, middleware aplikasi, .env, atau bootstrap/app.php. Tambahan satu tes terpisah memastikan POST local tanpa CSRF tetap menghasilkan 419 dan tidak menyimpan data.
4. Empat test lulus: registrasi dan role, booking dan ownership, expiration, CRUD. Tidak perlu mengubah fitur tersebut.

## Pemasangan
Backup file yang akan diganti. Pilih HTML dan salin kode penuh sesuai path, atau ekstrak paket ZIP dan gabungkan folder app, resources, tests pada C:\xampp\htdocs\sewa_mobil. Jangan mengganti seluruh proyek. Jika file HandoveController.php lama masih hadir, pindahkan ke backup di luar proyek. Folder view admin/report, admin/customer, admin/handover lama boleh dipindah ke backup di luar proyek setelah folder plural tersedia. Pastikan tidak ada nama duplikat atau ekstensi .txt tambahan.

## Urutan perintah PowerShell
    cd C:\xampp\htdocs\sewa_mobil
    php artisan config:clear
    php artisan view:clear
    php artisan route:clear
    php -l tests/Feature/RentalFlowTest.php
    php -l app/Http/Controllers/Admin/HandoverController.php
    php artisan view:cache
    Get-ChildItem storage/framework/views -Filter *.php | ForEach-Object { php -l $_.FullName }
    php artisan test --filter=RentalFlowTest

Target 9 test lulus, termasuk tambahan uji CSRF. Jika masih error, kirim output ringkas dari baris FAILED hingga lokasi assertion; jangan ubah target status code atau matikan CSRF pada aplikasi untuk memaksa PASS. phpunit.xml dan DatabaseTestCase dari tahap 18 tetap digunakan. Jangan menjalankan migrate:fresh. Tidak perlu migration tambahan untuk koreksi ini.

Setelah itu:
    php artisan test
    php artisan migrate:status
    php artisan rental:audit

Pastikan app .env tetap local untuk demo dan PHPUnit menggunakan testing + SQLite :memory:. Pengujian browser nyata tetap membutuhkan @csrf atau header token valid. Hasil perbaikan belum dikonfirmasi runtime PHP di sini; pemeriksaan source dan kemasan saja.

## 18.5 UAT dan MariaDB
Buat salinan database demo terpisah jika ingin menguji data baru. Rujuk UAT_TAHAP_18.md (45 skenario), centang status sebenarnya dan simpan evidence. PHPUnit SQLite memeriksa logika, namun tidak membuktikan lockForUpdate MariaDB, kondisi race, storage symlink Windows, JS/browser atau layout cetak. Uji dua tab/hampir bersamaan pada MySQL demo dan pastikan tidak ada double booking/payment/return. Uji dengan waktu berjalan normal; jangan memanipulasi tanggal atau status data lama demi lulus.

## 18.6 Penyempurnaan UI
Jalankan php artisan serve --host=127.0.0.1 --port=8000 dan php artisan schedule:work di terminal berbeda. Buka beranda, katalog, detail, pesanan/pembayaran, admin dashboard, CRUD, pembayaran, pengembalian, pelanggan dan laporan. DevTools F12 Console + Network, responsive 360/768/1366px. Periksa overflow, modal, navigasi, empty state, upload preview, cetak / PDF, file CSV. Source tahap ini mempertahankan UI sebelumnya, bukan redesign tanpa permintaan. Jika ada masalah visual, kirim tangkapan layar dan detail URL (sembunyikan bukti/identitas pribadi).

## 18.7 Dokumentasi, backup, dan GitHub
README.md menjelaskan fitur, stack, status, instalasi baru, migrasi laptop/PC, scheduler, keamanan, pengujian dan batasan.
Untuk GitHub hanya source, cek git status dan git ls-files terlebih dahulu. .gitignore tidak menghapus file yang pernah tracked; keluarkan index dengan git rm --cached pada path terverifikasi tanpa menghapus lokal; jangan push .env, SQL, ZIP, gambar runtime, bukti, log, vendor/node_modules. Jika pernah dipush, isi histori bisa masih ada; rotasi kredensial bocor sebelum berbagi. Tidak ada operasi Git jarak jauh dilakukan dari paket.
Backup privat dan coba restore di DB baru; source, .env/APP_KEY, SQL dan storage runtime dibawa lewat jalur privat, bukan repo publik.

## 18.8 Kriteria selesai
Semua tes PASS + UAT kritis lulus + backup teruji + review Git + tidak ada temuan audit yang belum ditangani. Proyek bisa dinyatakan 100% untuk scope demo akademik, bukan produksi. Integrasi pembayaran nyata, refund, penanganan booking paid/waiting_payment yang telah lewat jadwal, penilaian kerusakan, kepatuhan/keamanan deployment publik dan beban belum lengkap. Jangan menyerahkan kendaraan sungguhan atas dasar transaksi simulasi.

# Sewa Mobil — Laravel 12

Aplikasi web penyewaan mobil lepas kunci (Bandung) untuk demonstrasi lokal dengan dua peran: pelanggan dan administrator. Pembayaran, serah terima, pengembalian, serta penyelesaian denda merupakan **simulasi lokal**, bukan layanan pembayaran atau penerimaan uang sungguhan.

## Fitur
| Pelanggan | Administrator |
|---|---|
| Registrasi, login, logout | Login dan dashboard statistik |
| Beranda, katalog, filter kendaraan dan jadwal | CRUD kategori dan kendaraan, unggah foto |
| Detail dan pemeriksaan ketersediaan | Persetujuan/penolakan booking |
| Konfirmasi booking dan histori pesanan | Preview bukti privat, verifikasi/penolakan simulasi |
| Instruksi, unggah dan preview bukti simulasi | Serah terima kendaraan dan pengembalian |
| Detail status, jadwal, pengembalian dan denda | Denda otomatis, penyelesaian simulasi |
| Perlindungan akses berdasarkan kepemilikan | Data pelanggan, laporan periode, cetak PDF/CSV |

## Teknologi
- Laravel 12, PHP minimal 8.2, Composer 2, Blade, CSS, JavaScript.
- MariaDB/MySQL dari XAMPP, database db_sewa_mobil.
- Bootstrap dan Bootstrap Icons dari CDN pada layout. Font eksternal juga dapat membutuhkan internet.
- PHPUnit 11, SQLite :memory: untuk pengujian otomatis.
- VS Code dan PowerShell pada Windows.
- UI utama menggunakan asset di public/assets. Node/npm hanya diperlukan bila ingin mengembangkan/membangun asset Vite bawaan; bukan syarat untuk halaman utama Blade yang tersedia.

## Struktur
- app/Models: User, Category, Car, Booking, Payment, CarReturn.
- app/Http/Controllers: Auth, Customer, Admin; middleware membatasi role.
- app/Services: CarAvailabilityService, LateFeeService, ReportService.
- app/Console/Commands: bookings:expire, rental:audit, app:admin-account.
- database/migrations: skema database dan perubahan tahap 14–16.
- resources/views: tampilan Blade (auth, customer, admin, layouts).
- public/assets: CSS, JS dan gambar statis.
- tests: unit dan feature tests; pengujian terisolasi.

## Instalasi baru / pindah komputer (tanpa data lama)
1. Instal XAMPP PHP 8.2+, Composer dan VS Code. Jalankan MySQL di XAMPP. Untuk metode artisan serve, Apache tidak perlu berjalan. Jangan mengekspos root proyek ke web.
2. Pastikan PHP CLI mengarah ke PHP XAMPP: `where.exe php`, `php -v`, `php --ini`; cek `composer --version`. Aktifkan pdo_mysql, pdo_sqlite (untuk test), sqlite3, fileinfo, mbstring, openssl, intl, zip dan ekstensi yang dibutuhkan Composer di php.ini CLI. Aktifkan GD bila diperlukan untuk pengolahan gambar; restart terminal/server setelah perubahan.
3. Salin atau clone source ke C:\xampp\htdocs\sewa_mobil. Alternatif lebih aman: direktori di luar htdocs. File .htaccess root pada paket final membatasi akses Apache langsung; untuk demonstrasi, pakai artisan serve.
4. Buat database kosong bernama db_sewa_mobil via phpMyAdmin (bila Apache perlu untuk phpMyAdmin, gunakan hanya lokal dan nonaktifkan lagi), atau melalui MariaDB CLI:
   ```sql
   CREATE DATABASE db_sewa_mobil CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
5. Buka terminal:
   ```powershell
   cd C:\xampp\htdocs\sewa_mobil
   composer install
   Copy-Item .env.example .env
   php artisan key:generate
   ```
   Hanya buat .env dan generate APP_KEY untuk instalasi **baru tanpa data lama**. Jangan mengganti APP_KEY proyek yang dipindahkan dengan data lama.
6. Sesuaikan .env (password MySQL sesuai setelan lokal):
   ```dotenv
   APP_ENV=local
   APP_DEBUG=false
   APP_URL=http://127.0.0.1:8000
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_sewa_mobil
   DB_USERNAME=root
   DB_PASSWORD=
   PAYMENT_BANK_ENABLED=false
   PAYMENT_TEST_UPLOADS=true
   ```
   Jangan memasukkan data rekening asli atau bukti transfer nyata. PAYMENT_TEST_UPLOADS=true hanya untuk demonstrasi lokal, false setelah selesai.
7. Setup DB:
   ```powershell
   php artisan config:clear
   php artisan migrate
   php artisan db:seed
   php artisan app:admin-account admin@sewamobil.test
   php artisan storage:link
   ```
   Masukkan password baru melalui prompt tersembunyi. Tidak ada password bawaan sejak tahap 18. UserSeeder tidak lagi membuat akun otomatis atau mengganti password. Pelanggan registrasi lewat UI. db:seed untuk instalasi baru menyediakan kategori dan contoh mobil tanpa membuat mobil rented palsu. Jangan menjalankan seed pada database nyata jika tidak menginginkan data demo.
8. Jalankan server pada loopback:
   ```powershell
   php artisan serve --host=127.0.0.1 --port=8000
   ```
   Terminal lain: `php artisan schedule:work`. Buka http://127.0.0.1:8000. Admin login ke dashboard, pelanggan menggunakan beranda.

## Memindahkan data proyek antara laptop dan komputer
1. Backup source dan ekspor db_sewa_mobil dari phpMyAdmin (SQL lengkap schema + data, termasuk tabel migrations). Hentikan server/scheduler lama sementara untuk snapshot konsisten. Simpan backup privat di luar repository/htdocs.
2. Salin source, file SQL, .env secara aman (pertahankan APP_KEY), storage/app/public/cars (foto) dan storage/app/private/payment-proofs (bukti privat). Jangan kirim .env/SQL/bukti lewat GitHub atau publik.
3. Di komputer tujuan instal dependencies dengan composer install. Buat database kosong tujuan, import SQL ke database tersebut. Perbarui pengaturan host/password/APP_URL di .env tanpa mengganti APP_KEY.
4. Jalankan php artisan config:clear, php artisan migrate:status, lalu php artisan migrate hanya jika ada migration pending; php artisan storage:link bila belum ada. Jangan migrate:fresh, db:wipe, atau seed akun ulang.
5. Jalankan php artisan optimize:clear, rental:audit, dan server/scheduler seperti di atas. Jika menggunakan terminal Windows dan storage:link gagal, aktifkan Developer Mode atau jalankan terminal dengan hak yang diperlukan; jangan buat symlink ke storage privat.

## Alur status dan aturan
- pending -> approved -> waiting_payment -> paid -> ongoing -> completed.
- pending -> rejected jika ditolak admin; pending/approved yang kedaluwarsa tanpa pembayaran aktif -> cancelled.
- Penolakan bukti dapat kembali approved bila masih tersedia waktu, atau cancelled jika tidak.
- Periksa ketersediaan menggunakan status mobil dan interval overlap [mulai, selesai); mobil rented/maintenance tidak ditawarkan.
- Durasi dibulatkan ke atas per 24 jam, minimal 1 hari; harga dihitung di server.
- Batas pembayaran minimum dari 24 jam setelah persetujuan dan jadwal mulai sewa.
- Bukti pembayaran JPG/JPEG/PNG/WEBP, maksimal 2 MB; storage privat dan akses preview oleh admin.
- Serah terima hanya selama jadwal aktif setelah pembayaran simulasi terverifikasi.
- Denda konfigurasi config/rental.php, Rp50.000 per jam terlambat yang dimulai. Pengembalian sebelum/tepat waktu Rp0. Mobil baik kembali available; rusak maintenance.
- Pengembalian selesai tidak berarti denda dibayar. Denda settled hanya simulasi. Laporan memisahkan verifikasi simulasi/non-simulasi dan tidak menyatakan kas nyata.
- Booking berstatus paid/waiting_payment yang melewati jadwal memerlukan penanganan admin; tidak otomatis dibatalkan karena melindungi transaksi. Fitur operasional penyelesaian kasus tersebut belum lengkap.

## Pengujian dan pemeriksaan
Rujuk PANDUAN.md dan UAT_TAHAP_18.md. Jalankan setelah backup dan config:clear:
```powershell
php artisan test
php artisan bookings:expire --dry-run
php artisan rental:audit
php artisan schedule:list
```
Tes otomatis memakai SQLite memory dengan guard, Storage::fake dan gambar sintetis. Jangan arahkan test ke database MySQL proyek. Pengujian manual tetap dibutuhkan pada MariaDB/Windows (lock, concurrency, browser, responsive, export, scheduler).

## GitHub
Repository untuk source saja. Gunakan .gitignore yang disertakan. Cek `git status`, `git ls-files`, dan `git diff --cached --stat` sebelum commit. Jangan unggah .env, .env.testing, auth.json, vendor, node_modules, SQL, ZIP backup, file bukti, foto runtime, log, atau data pribadi. Jika sudah ter-track, .gitignore tidak menghapusnya dari index; gunakan `git rm --cached --ignore-unmatch <path>` hanya pada file sensitif yang diketahui, atau `git rm -r --cached --ignore-unmatch storage/app/private storage/app/public` lalu `git add .`. File lokal tidak dihapus. Jika pernah dipush, riwayat masih dapat memuat rahasia: rotasi kredensial yang bocor, tangani histori dengan hati-hati, dan jangan sekadar mengandalkan .gitignore.

## Batasan
Target proyek akademik/demo lokal, bukan production-ready. Belum ada payment gateway nyata, refund, e-invoice, asuransi, pemrosesan kerusakan, audit akuntansi lengkap, administrasi kasus transaksi lewat jadwal, maupun pengujian beban. Sebelum deployment publik, selesaikan kebijakan bisnis, review keamanan dan perlindungan data, HTTPS, user DB dengan hak minimal, monitoring, backup teruji, verifikasi pembayaran nyata, dan UAT. Jangan membuka APP_DEBUG atau artisan serve ke jaringan publik.


---

# Final Release v1.0.0

## Identitas Projek

| Informasi | Keterangan |
|---|---|
| Nama Projek | Sistem Informasi Penyewaan Mobil Berbasis Web |
| Pengembang | Fikri |
| Versi | 1.0.0 |
| Framework | Laravel 12 |
| Bahasa Pemrograman | PHP 8.2 |
| Database | MariaDB / MySQL |
| Local Server | XAMPP |
| Frontend | Blade, Bootstrap, CSS, JavaScript |
| Arsitektur | Model View Controller (MVC) |
| Code Editor | Visual Studio Code |
| Version Control | Git dan GitHub |

## Fitur Pelanggan

- Registrasi, login dan logout.
- Halaman beranda pelanggan.
- Katalog dan pencarian kendaraan.
- Filter kategori kendaraan.
- Pemeriksaan ketersediaan kendaraan.
- Perhitungan biaya penyewaan otomatis.
- Konfirmasi pemesanan kendaraan.
- Riwayat dan detail pemesanan.
- Timeline status pemesanan.
- Instruksi pembayaran.
- Upload dan preview bukti pembayaran.
- Informasi pengembalian kendaraan.
- Informasi denda keterlambatan.
- Pembatalan pesanan sesuai ketentuan.

## Fitur Administrator

- Dashboard statistik.
- CRUD kendaraan.
- CRUD kategori kendaraan.
- Upload foto kendaraan.
- Pengelolaan data pelanggan.
- Pengelolaan pemesanan.
- Persetujuan dan penolakan pemesanan.
- Verifikasi dan penolakan pembayaran simulasi.
- Serah terima kendaraan.
- Pengembalian kendaraan.
- Perhitungan denda keterlambatan.
- Pengelolaan status denda.
- Laporan transaksi penyewaan.
- Filter, cetak dan export laporan CSV.

## Keamanan Sistem

- Authentication dan role-based authorization.
- Middleware administrator dan pelanggan.
- CSRF protection.
- Validasi data pada sisi server.
- Validasi kepemilikan pesanan.
- Penyimpanan bukti pembayaran privat.
- Pencegahan pembayaran ganda.
- Pencegahan jadwal penyewaan bertabrakan.
- Pembatalan pesanan kedaluwarsa otomatis.
- Pemeriksaan keamanan dependensi Composer.

## Hasil Pengujian

| Pengujian | Hasil |
|---|---|
| Automated Tests | 19 Passed |
| Failed Tests | 0 |
| Assertions | 199 |
| Database Audit | 12 OK |
| Database Findings | 0 |
| Composer Security Advisories | 0 |
| User Acceptance Testing | Passed |
| Database Backup | Berhasil |
| Database Restore | Berhasil |
| Data Restore Verification | Sesuai |

## Menjalankan Aplikasi

Aktifkan MySQL melalui XAMPP Control Panel.

Buka terminal pertama:

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

Buka terminal kedua:

```powershell
php artisan schedule:work
```

Akses aplikasi melalui browser:

http://127.0.0.1:8000

## Status Projek

Seluruh fitur utama dalam lingkup projek akademik
telah selesai diimplementasikan dan diuji.

## Batasan Sistem

Aplikasi dikembangkan untuk kebutuhan akademik,
pembelajaran dan demonstrasi lokal.

Pembayaran dan penyelesaian denda menggunakan
mekanisme simulasi.

Penggunaan dalam lingkungan produksi membutuhkan
integrasi pembayaran nyata, pengujian keamanan
tambahan, konfigurasi deployment yang sesuai,
dan penyempurnaan proses operasional.

---

Developed by Fikri.

Sewa Mobil - Laravel Web Application.

Final Release v1.0.0.
