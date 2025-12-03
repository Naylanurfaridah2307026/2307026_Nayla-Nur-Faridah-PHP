<?php

// VARIABEL
echo "<b>Variabel</b><br><br>";

$nama = "Nayla Nur Faridah";
$umur = 19;
$tinggi = 167.5;
$mahasiswa = true;
$hobi = ["Membaca", "Badminton", "Bersepeda"];

echo "Nama: $nama<br>";
echo "Umur: $umur<br>";
echo "Tinggi: $tinggi<br>";
echo "Mahasiswa: " . ($mahasiswa ? "Ya" : "Tidak") . "<br>";
echo "Hobi: " . implode(", ", $hobi) . "<br>";

echo "<hr>";

// OPERATOR
echo "<b>Operator</b><br><br>";

echo "<b>Hitung Luas Persegi Panjang</b><br>";
$p = 20;
$l = 10;
$luas = $p * $l;
echo "Luas persegi panjang ($p x $l) = $luas<br><br>";

echo "<b>Perbandingan</b><br>";
echo "Apakah 25 lebih besar dari 20? " . (25 > 20 ? "Ya" : "Tidak") . "<br>";
echo "Apakah 25 sama dengan 20? " . (25 == 20 ? "Ya" : "Tidak") . "<br><br>";

echo "<b>Logika (AND, OR, NOT)</b><br>";
$usia = 19;
$isMahasiswa = true;

echo "Boleh voting? " . ($usia >= 17 ? "Ya" : "Tidak") . "<br>";
echo "Bukan mahasiswa? " . (!$isMahasiswa ? "Ya" : "Tidak") . "<br>";

echo "<hr>";

// STRUKTUR KONTROL
echo "<b>Struktur Kontrol</b><br><br>";

$nilai = 80;

echo "Nilai Anda: $nilai<br><br>";

// IF–ELSE
echo "<b>(IF-ELSE):</b> ";
if ($nilai >= 85) echo "A<br><br>";
elseif ($nilai >= 75) echo "B<br><br>";
elseif ($nilai >= 65) echo "C<br><br>";
elseif ($nilai >= 55) echo "D<br><br>";
else echo "E<br><br>";

// SWITCH
echo "<b>(SWITCH-CASE):</b> ";
switch (true) {
    case ($nilai >= 85): echo "A<br><br>"; break;
    case ($nilai >= 75): echo "B<br><br>"; break;
    case ($nilai >= 65): echo "C<br><br>"; break;
    case ($nilai >= 55): echo "D<br><br>"; break;
    default: echo "E<br><br>";
}

echo "<hr>";

// LOOP
echo "<b>Loop</b><br><br>";

echo "<b>Loop FOR (1 sampai 10)</b><br>";
for ($i = 1; $i <= 10; $i++) {
    echo $i . " ";
}
echo "<br><br>";

echo "<b>Loop WHILE (1 sampai 10)</b><br>";
$j = 1;
while ($j <= 10) {
    echo $j . " ";
    $j++;
}
echo "<br><br>";

echo "<hr>";

?>