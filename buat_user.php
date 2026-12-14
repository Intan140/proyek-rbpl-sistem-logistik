<?php
// Jalankan SEKALI lewat browser, lalu HAPUS file ini.
require_once __DIR__ . '/koneksi.php';
$db = $koneksi;

$akun = [
    ['admin1',       'Admin#12345',       'admin_hubreg'],
    ['koordinator1', 'Koordinator#12345', 'koordinator_hubreg'],
    ['kurirlokal1',  'KurirLokal#12345',  'kurir_lokal'],
    ['kurirpickup1', 'KurirPickup#12345', 'kurir_pickup'],
    ['lastmile1',    'Lastmile#12345',    'operator_lastmile'],
    ['sortation1',   'Sortation#12345',   'operator_sortation_center'],
    ['pelanggan1',   'Pelanggan#12345',   'pelanggan'],
    ['penjual1',     'Penjual#12345',     'penjual'],
    ['planner1',     'Planner#12345',     'planner'],
];

foreach ($akun as [$u, $p, $r]) {
    $hash = password_hash($p, PASSWORD_DEFAULT);
    // id_ref: untuk penjual1 = id_pelanggan penjual (sebelumnya hardcode 1); role lain 0
    $ref = ($r === 'penjual') ? 1 : 0;
    $stmt = mysqli_prepare($db, 'INSERT INTO users (username, password_hash, role, id_ref) VALUES (?, ?, ?, ?)');
    mysqli_stmt_bind_param($stmt, 'sssi', $u, $hash, $r, $ref);
    mysqli_stmt_execute($stmt);
}
echo 'Selesai. Hapus file buat_user.php sekarang.';
