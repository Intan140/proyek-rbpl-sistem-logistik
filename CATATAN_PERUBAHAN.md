# Catatan Perubahan (Pengujian Keamanan & Kinerja)

## File baru (root)
- login.php (tampilan sama dgn onboarding), logout.php, auth.php : autentikasi per role
- users.sql, buat_user.php        : tabel users + pembuat 9 akun contoh (HAPUS buat_user.php setelah dijalankan)
- .htaccess                       : Options -Indexes, blokir .git, header keamanan
- add_index.sql                   : index kolom pesanan (id_pengirim, id_penerima, resi, status)

## Diubah
- 40 file di folder role: ditambah `require_once '../auth.php'; wajib_login();` di baris paling atas
- penjual/daftarpesanan.php : id_pengirim dari session (bukan hardcode 1), prepared statement, pagination 15/halaman
- penjual/proses_tambah.php : id_pengirim dari session
- penjual/edit_pesanan.php  : SELECT & UPDATE difilter id_pengirim (tutup IDOR)
- operator_sortation_center/detailstatus.php : $conn -> $koneksi (variabel tidak terdefinisi)
- XSS: htmlspecialchars/(int)/urlencode pada scan_paket.php, sortir.php (2 folder), listpengantaran.php, statussortir.php, kurir_lokal/dashboard.php
