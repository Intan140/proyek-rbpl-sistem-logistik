<?php
require_once __DIR__ . '/../auth.php';
wajib_login();
include '../koneksi.php';

/** @var mysqli $koneksi */
if (!$koneksi) {
    die('Koneksi database tidak tersedia.');
}

$id_resi = isset($_POST['id_resi']) ? mysqli_real_escape_string($koneksi, $_POST['id_resi']) : '';

if ($id_resi === '') {
    echo "gagal / resi kosong";
    exit;
}

// UPDATE status menjadi 'Picked Up' HANYA jika status sebelumnya 'Menunggu Pickup'
$update = mysqli_query($koneksi, "
    UPDATE pesanan 
    SET status = 'Picked Up'
    WHERE resi = '$id_resi'
    AND status = 'Menunggu Pickup'
");

if ($update && mysqli_affected_rows($koneksi) > 0) {
    echo "berhasil";
} else {
    echo "gagal / resi tidak ditemukan atau status sudah Picked Up sebelumnya";
}
?>