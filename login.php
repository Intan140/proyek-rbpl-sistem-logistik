<?php
session_start();

require_once __DIR__ . '/koneksi.php';
$db = $koneksi; // variabel dari koneksi.php

// Halaman awal = file onboarding (ob*.php) di folder role, dicari otomatis.
function halaman_awal($role) {
    $ob = glob(__DIR__ . '/' . $role . '/ob*.php');
    return $ob ? '/PROYEK_RBPL/' . $role . '/' . basename($ob[0]) : '/PROYEK_RBPL/index.php';
}

$error = '';
$MAX_GAGAL = 5;
$DURASI_KUNCI = 300; // detik (5 menit)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_SESSION['kunci_sampai']) && time() < $_SESSION['kunci_sampai']) {
        $sisa = $_SESSION['kunci_sampai'] - time();
        $error = "Terlalu banyak percobaan gagal. Coba lagi dalam $sisa detik.";
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        try {
            $stmt = mysqli_prepare($db, 'SELECT id_user, id_ref, password_hash, role FROM users WHERE username = ?');
            mysqli_stmt_bind_param($stmt, 's', $username);
            mysqli_stmt_execute($stmt);
            $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        } catch (mysqli_sql_exception $e) {
            $user = null;
            $error = 'Tabel users belum dibuat. Jalankan users.sql di phpMyAdmin, lalu buka buat_user.php.';
        }

        if (!$error) {
            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['id_user'] = $user['id_user'];
                $_SESSION['role']    = $user['role'];
                $_SESSION['id_ref']  = (int)$user['id_ref']; // id_pelanggan untuk role penjual
                unset($_SESSION['gagal'], $_SESSION['kunci_sampai']);
                header('Location: ' . halaman_awal($user['role']));
                exit;
            }

            $_SESSION['gagal'] = ($_SESSION['gagal'] ?? 0) + 1;
            if ($_SESSION['gagal'] >= $MAX_GAGAL) {
                $_SESSION['kunci_sampai'] = time() + $DURASI_KUNCI;
                $_SESSION['gagal'] = 0;
                $error = 'Terlalu banyak percobaan gagal. Akun dikunci 5 menit.';
            } else {
                $error = 'Username atau password salah.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SILOG - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: #f5f5f5;
            -webkit-tap-highlight-color: transparent;
        }

        .main-color {
            background: linear-gradient(135deg, #ee4d2d 0%, #ff6347 100%);
        }

        .main-text {
            color: #ee4d2d;
        }

        .poppins {
            font-family: 'Poppins', sans-serif;
        }

        .field:focus {
            border-color: #ee4d2d;
            box-shadow: 0 0 0 3px rgba(238, 77, 45, 0.15);
        }
    </style>
</head>

<body class="flex justify-center items-start min-h-screen">

    <div class="w-full max-w-[400px] min-h-screen bg-[#f5f5f5] shadow-2xl overflow-hidden">

        <div class="main-color text-white px-6 pt-10 pb-8 shadow-lg relative">
            <div class="absolute top-0 right-0 w-24 h-24 bg-white/5 rounded-full -mr-10 -mt-10 blur-2xl"></div>
            <h1 class="text-[17px] font-bold poppins text-center tracking-tight leading-tight">
                Sistem Informasi Manajemen Logistik
            </h1>
            <p class="text-[12px] text-center opacity-90 mt-2 font-medium">
                Masuk untuk melanjutkan
            </p>
        </div>

        <div class="p-4 mt-3">
            <form method="post" class="bg-white rounded-xl p-5 shadow-[0_4px_15px_rgba(0,0,0,0.08)]">
                <h2 class="text-[18px] font-bold poppins text-gray-800 mb-4">Login</h2>

                <?php if ($error): ?>
                    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-600 text-[13px] font-medium px-3 py-2">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <label class="block text-[13px] font-medium text-gray-600 mb-1">Username</label>
                <input type="text" name="username" required autocomplete="username"
                    class="field w-full border border-gray-300 rounded-lg px-3 py-3 text-[14px] outline-none mb-4">

                <label class="block text-[13px] font-medium text-gray-600 mb-1">Password</label>
                <input type="password" name="password" required autocomplete="current-password"
                    class="field w-full border border-gray-300 rounded-lg px-3 py-3 text-[14px] outline-none mb-5">

                <button type="submit"
                    class="main-color w-full text-white font-bold text-[14px] py-3 rounded-lg active:scale-95 transition-transform">
                    Masuk
                </button>

                <a href="index.php" class="block text-center main-text text-[13px] font-medium mt-4">&laquo; Kembali ke pilih peran</a>
            </form>
        </div>

    </div>

</body>

</html>