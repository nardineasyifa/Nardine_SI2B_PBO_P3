<?php
$umur = 7;
$berhitung = true;

// Informasi awal
echo "Umur anda: $umur tahun<br>";
echo "Kemampuan berhitung: " . ($berhitung ? "Lancar" : "Belum lancar") . "<br><br>";

// Logika pengecekan
if ($umur > 6) {
    if ($berhitung) {
        echo "Selamat anda diperbolehkan masuk kelas 1 SD!";
    } else {
        echo "Anda diperbolehkan masuk ke kelas 1 SD dengan catatan harus lancar berhitung!";
    }
} else {
    echo "Maaf belum cukup umur untuk masuk kelas 1 SD";
}
?>

