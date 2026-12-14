<?php
// Taruh di ROOT (sejajar index.php & koneksi.php).
// Pemakaian: di paling atas SETIAP file di dalam folder role, tulis 2 baris:
//   require_once __DIR__ . '/../auth.php';
//   wajib_login();
// Role yang boleh masuk otomatis = nama folder file itu (mis. folder "penjual" -> role "penjual").
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function wajib_login($role_diizinkan = null) {
    if (empty($_SESSION['id_user'])) {
        header('Location: /PROYEK_RBPL/login.php');
        exit;
    }
    if ($role_diizinkan === null) {
        $role_diizinkan = basename(dirname($_SERVER['SCRIPT_FILENAME']));
    }
    if ($_SESSION['role'] !== $role_diizinkan) {
        http_response_code(403);
        $sekarang = htmlspecialchars(str_replace('_', ' ', $_SESSION['role']), ENT_QUOTES, 'UTF-8');
        $dituju   = htmlspecialchars(str_replace('_', ' ', $role_diizinkan), ENT_QUOTES, 'UTF-8');
        echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">'
           . '<meta name="viewport" content="width=device-width, initial-scale=1.0">'
           . '<title>Akses ditolak</title>'
           . '<script src="https://cdn.tailwindcss.com"></script></head>'
           . '<body class="bg-[#f5f5f5] flex justify-center"><div class="w-full max-w-[400px] min-h-screen bg-[#f5f5f5] p-6 flex flex-col justify-center">'
           . '<div class="bg-white rounded-xl p-6 shadow text-center">'
           . '<h1 class="text-[18px] font-bold text-gray-800 mb-2">Akses ditolak</h1>'
           . '<p class="text-[13px] text-gray-600 mb-5">Kamu sedang login sebagai <b>' . $sekarang . '</b>, '
           . 'sedangkan halaman ini khusus <b>' . $dituju . '</b>.</p>'
           . '<a href="/PROYEK_RBPL/logout.php" class="block w-full text-white font-bold text-[14px] py-3 rounded-lg mb-3" style="background:#ee4d2d">Keluar &amp; login sebagai akun lain</a>'
           . '<a href="javascript:history.back()" class="text-[13px] font-medium" style="color:#ee4d2d">&laquo; Kembali</a>'
           . '</div></div></body></html>';
        exit;
    }
}