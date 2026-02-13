<?php
// Program Kalkulator Sederhana
// Kita akan menghitung dua angka

$angka1 = 15;  // Variabel untuk menyimpan angka pertama
$angka2 = 10;   // Variabel untuk menyimpan angka kedua

echo "<h2>🧮 KALKULATOR SEDERHANA</h2>";
echo "<hr>";  // Garis horizontal

echo "Angka 1 = " . $angka1;
echo "<br>";
echo "Angka 2 = " . $angka2;
echo "<br><br>";

echo "<b>Hasil Perhitungan:</b><br>";
echo "Penjumlahan = " . ($angka1 + $angka2);
echo "<br>";
echo "Pengurangan = " . ($angka1 - $angka2);
echo "<br>";
echo "Perkalian = " . ($angka1 * $angka2);
echo "<br>";
echo "Pembagian = " . ($angka1 / $angka2);

?>
