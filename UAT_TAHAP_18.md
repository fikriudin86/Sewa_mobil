# UAT Tahap 18 — Sewa Mobil
Tanggal: __________  Penguji: __________  Versi commit: __________
Gunakan akun dan gambar fiktif di lingkungan demo lokal. Jangan memakai bukti transfer sungguhan. Siapkan database demo terpisah jika alur manual membutuhkan data baru. Jangan mengubah jam Windows atau status data lama untuk membuat hasil seolah lulus. Tandai hasil nyata LULUS/GAGAL/N/A dan simpan bukti tangkapan layar tanpa data sensitif.
 
| ID | Skenario / tindakan | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|
| U01 | Buka beranda, login, register | Tidak ada 500, navigasi berfungsi | | Belum diuji |
| U02 | Registrasi baru dan konfirmasi password salah | Akun customer; input salah ditolak | | Belum diuji |
| U03 | Login salah, logout, refresh halaman privat | Login salah ditolak; logout menghapus sesi; redirect login | | Belum diuji |
| U04 | Login admin dan customer | Dashboard admin; customer beranda | | Belum diuji |
| U05 | Customer buka /admin/dashboard, /admin/reports, export, preview proof | 403 / tidak ada data admin | | Belum diuji |
| U06 | Customer A mencoba detail/success/payment milik B | 403; tidak dapat upload | | Belum diuji |
| U07 | Tambah, edit, hapus kategori kosong | Daftar dan count mobil benar | | Belum diuji |
| U08 | Hapus kategori berisi mobil | Ditolak | | Belum diuji |
| U09 | Tambah mobil foto valid, edit, ganti foto | Data dan gambar tampil; foto lama tidak orphan pada alur normal | | Belum diuji |
| U10 | Plat duplikat, harga invalid, file invalid | Validasi gagal | | Belum diuji |
| U11 | Hapus mobil yang memiliki histori | Ditolak, histori tetap ada | | Belum diuji |
| U12 | Filter kategori, transmisi, kursi, pencarian tidak ditemukan | Hasil benar; empty state | | Belum diuji |
| U13 | Jadwal akhir sebelum awal / di masa lalu | Validasi gagal, tidak ada booking | | Belum diuji |
| U14 | Pesan mobil available | Status pending; kode unik; total server benar | | Belum diuji |
| U15 | Pelanggan kedua booking tanggal bertumpuk | Ditolak; booking pertama tidak berubah | | Belum diuji |
| U16 | Dua tab mengirim jadwal sama hampir bersamaan pada MariaDB | Maksimum satu booking diterima | | Belum diuji |
| U17 | Admin approve dan reject | approved + deadline sesuai / rejected + alasan | | Belum diuji |
| U18 | Upload valid PNG/JPG/WEBP <=2MB | waiting_payment; satu payment pending; file privat | | Belum diuji |
| U19 | Upload PDF, gambar rusak, >2 MB, tanpa file | Ditolak server; tidak membuat payment/file | | Belum diuji |
| U20 | Hapus/ganti preview sebelum kirim, lalu submit | Preview dan tombol bekerja pada browser | | Belum diuji |
| U21 | Upload kedua pada booking waiting_payment | Ditolak; payment tetap satu | | Belum diuji |
| U22 | Admin preview bukti; guest/customer akses URL preview | Admin bisa, lainnya ditolak; tidak dapat melalui public/storage | | Belum diuji |
| U23 | Admin reject bukti sebelum deadline | Payment rejected; booking kembali approved | | Belum diuji |
| U24 | Upload ulang valid dan verify | Payment verified simulasi; booking paid | | Belum diuji |
| U25 | Verify ulang / reject sesudah verified | Ditolak; status paid tidak berubah | | Belum diuji |
| U26 | Pesanan pending/approved kedaluwarsa; dry-run kemudian scheduler | Dry-run tidak mengubah; scheduler cancelled saat syarat sesuai | | Belum diuji |
| U27 | Pesanan dengan pembayaran aktif | Tidak dibatalkan otomatis | | Belum diuji |
| U28 | Handover sebelum mulai atau belum paid | Ditolak | | Belum diuji |
| U29 | Handover paid selama jadwal | ongoing; rented; petugas dan waktu tersimpan | | Belum diuji |
| U30 | Handover ulang; ubah mobil ongoing menjadi available lewat CRUD | Ditolak | | Belum diuji |
| U31 | Return sebelum/tepat deadline, kondisi baik | completed; available; denda Rp0 | | Belum diuji |
| U32 | Return >1 jam sampai 2 jam terlambat | Rp100.000 dengan tarif Rp50.000/jam; status pending | | Belum diuji |
| U33 | Return rusak tanpa catatan lalu dengan catatan | Tanpa catatan ditolak; dengan catatan maintenance | | Belum diuji |
| U34 | Return dan settlement kedua | Ditolak; hanya satu return per booking | | Belum diuji |
| U35 | Selesaikan denda simulasi | settled; waktu/petugas tercatat; tidak membuat transaksi uang nyata | | Belum diuji |
| U36 | Detail pelanggan setelah kembali | Status, kondisi, waktu, denda tampil | | Belum diuji |
| U37 | Dashboard, jumlah mobil/pelanggan/booking dan grafik | Cocok dengan DB; data nol tidak membagi nol | | Belum diuji |
| U38 | Pelanggan admin cari nama/email | Hasil dan jumlah pesanan benar | | Belum diuji |
| U39 | Empat laporan; rentang kosong dan rentang tanggal terbalik | Sesuai dasar tanggal; kosong jelas; invalid ditolak | | Belum diuji |
| U40 | Cetak PDF dan ekspor CSV sesuai filter | Header, data dan nominal sesuai; tidak ada password/path bukti | | Belum diuji |
| U41 | Lebar layar 360, 768, 1366 px | Navigasi, modal, form, tabel responsif dan dapat digunakan | | Belum diuji |
| U42 | Periksa DevTools Console dan Network | Tidak ada JS error atau asset 404 yang relevan | | Belum diuji |
| U43 | Akses root proyek melalui Apache langsung (jika Apache digunakan lokal untuk phpMyAdmin) | Akses root dan storage privat diblokir; tidak tampil file sensitif | | Belum diuji |
| U44 | Backup SQL dan restore ke database kosong terpisah | Jumlah dan relasi sama; source/asset dapat dibuka pada komputer tujuan | | Belum diuji |
| U45 | `php artisan rental:audit` | Semua count 0 atau tiap temuan lama ditindaklanjuti | | Belum diuji |

## Cara demonstrasi cepat
Siapkan akun admin dan pelanggan baru, mobil available, jadwal mulai beberapa menit ke depan dan akhir sesudahnya. Booking, approve, upload gambar simulasi, verify sebelum mulai, lalu tunggu waktu mulai untuk handover. Return saat masih dalam jadwal untuk demo denda nol. Untuk denda nyata dalam demo, jadwalkan skenario uji sehingga benar-benar melewati akhir; jangan memanipulasi jam atau tanggal data proyek. Tes otomatis menggunakan travelTo dalam proses test untuk mempercepat simulasi keterlambatan tanpa memengaruhi jam perangkat.

## Gerbang final
- [ ] Source koreksi, PHPUnit, README, dan backup siap.
- [ ] Unit + feature tests lulus di perangkat Windows.
- [ ] UAT kritis booking, akses, pembayaran, pengembalian dan laporan lulus.
- [ ] MariaDB concurrency, test scheduler, responsif, cetak/export dan restore lulus.
- [ ] Tidak ada data sensitif dalam repo GitHub; review file sebelum commit.
- [ ] Temuan audit data lama ditinjau dan dicatat.
- [ ] Tidak mengklaim transaksi nyata; batasan demo lokal dijelaskan.
- [ ] Catatan perbaikan dan screenshot final tersedia.
