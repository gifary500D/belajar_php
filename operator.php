<?php
// Menyimpan data siswa dalam variabel
$nama_depan = "Ahmad";
$nama_belakang = "Pratama";
$kelas = "2 RPL A";
$nilai_mtk = 85;
$nilai_ipa = 90;

// Menggabungkan variabel
$nama_lengkap = $nama_depan . " " . $nama_belakang;
$rata_rata = ($nilai_mtk + $nilai_ipa) / 2;

// Menampilkan
echo "<h2>📋 DATA SISWA</h2>";
echo "<hr>";
echo "Nama Depan: " . $nama_depan . "<br>";
echo "Nama Belakang: " . $nama_belakang . "<br>";
echo "Nama Lengkap: " . $nama_lengkap . "<br>";
echo "Kelas: " . $kelas . "<br>";
echo "<br>";
echo "<b>Nilai:</b><br>";
echo "Matematika: " . $nilai_mtk . "<br>";
echo "IPA: " . $nilai_ipa . "<br>";
echo "Rata-rata: " . $rata_rata;

?>
