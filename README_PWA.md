# Laju — Sewa Mobil PWA

Tampilan pelanggan dan admin menggunakan warna, tipografi, serta navigasi yang diadaptasi dari SewaKendaraan.fig. Aplikasi tetap menggunakan Laravel dan alur penyewaan yang ada.

## Menjalankan di Windows

1. Gunakan PHP 8.2 atau lebih baru dengan ekstensi SQLite dan mbstring aktif.
2. Buka PowerShell di folder proyek, lalu jalankan `./setup.ps1`.
3. Jalankan `php artisan serve` dan buka alamat yang ditampilkan.
4. Daftar melalui halaman pelanggan. Untuk membuat admin lokal, jalankan `php artisan app:admin-account email-anda` dan ikuti petunjuk.

Folder yang disertakan sudah memiliki dependensi PHP dan database SQLite contoh. Jika dependensi belum tersedia, jalankan `composer install` terlebih dahulu. Skrip tidak mengubah konfigurasi atau database yang sudah ada.

## MySQL / XAMPP

Untuk menggunakan MySQL, sesuaikan pengaturan DB di `.env`, buat database sesuai nama yang dipilih, lalu jalankan `php artisan migrate --seed`. Gunakan folder `public` sebagai document root dan sesuaikan APP_URL dengan alamat aplikasi. Simpan cadangan database yang sudah berisi data sebelum menjalankan migrasi.

## PWA

Buka aplikasi melalui localhost atau HTTPS. Di browser yang mendukung instalasi, buka Profil lalu pilih Instal aplikasi Laju, atau gunakan menu instalasi browser. Di Safari, gunakan Bagikan lalu Tambahkan ke Layar Utama.

Aset antarmuka disimpan secara lokal. Saat koneksi terputus, navigasi menampilkan halaman offline. Katalog terkini, pemesanan, dan pembayaran tetap memerlukan server. PWA tidak mengirim atau menyimpan transaksi untuk diproses nanti.

Jika mengubah aset PWA, naikkan versi cache di `public/sw.js` agar browser mengambil versi baru.

## Pemeriksaan

Jalankan `php artisan test` untuk pengujian aplikasi. Pengujian bawaan menggunakan SQLite dalam memori.

