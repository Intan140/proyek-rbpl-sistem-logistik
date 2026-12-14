<?php
include "koneksi.php";

/** @var mysqli $koneksi */
if (!$koneksi) {
    die('Koneksi database tidak tersedia.');
}
include "onboarding.php";
?>