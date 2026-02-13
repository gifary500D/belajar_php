<?php
$hari = 3;  // 1=Senin, 2=Selasa, dst

echo "<h3>📅 JADWAL PELAJARAN</h3>";
echo "<hr>";
echo "Hari ke-" . $hari . ": ";

switch($hari) {
    case 1:
        echo "<b>SENIN</b><br>";
        echo "Mata Pelajaran: Matematika, Bahasa Indonesia, IPA";
        break;
    
    case 2:
        echo "<b>SELASA</b><br>";
        echo "Mata Pelajaran: IPS, Bahasa Inggris, Olahraga";
        break;
    
    case 3:
        echo "<b>RABU</b><br>";
        echo "Mata Pelajaran: Pemrograman Web, Database, PKN";
        break;
    
    case 4:
        echo "<b>KAMIS</b><br>";
        echo "Mata Pelajaran: Matematika, Bahasa Jawa, Seni";
        break;
    
    case 5:
        echo "<b>JUMAT</b><br>";
        echo "Mata Pelajaran: Agama, Bahasa Indonesia";
        break;
    
    case 6:
        echo "<b>SABTU</b><br>";
        echo "Mata Pelajaran: Ekstrakurikuler";
        break;
    
    case 7:
        echo "<b>MINGGU</b><br>";
        echo "Libur! Istirahat yang cukup ya! 😊";
        break;
    
    default:
        echo "Hari tidak valid!";
}
?>
