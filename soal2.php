<?php
$jumlahUang = 1575250;
$sisa = $jumlahUang; // Variabel untuk menyimpan sisa uang yang belum terbagi

// Pecahan Rp. 100.000
$a = floor($sisa / 100000); // Jumlah lembar
$sisa %= 100000;          // Sisa uang setelah diambil pecahan 100.000

// Pecahan Rp. 50.000
$b = floor($sisa / 50000);
$sisa %= 50000;

// Pecahan Rp. 20.000
$c = floor($sisa / 20000);
$sisa %= 20000;

// Pecahan Rp. 5.000
$d = floor($sisa / 5000);
$sisa %= 5000;

// Pecahan Rp. 100
$e = floor($sisa / 100);
$sisa %= 100;

// Pecahan Rp. 50
$f = floor($sisa / 50);
$sisa %= 50;
// $sisa harusnya 0, karena 1575250 bisa dibagi habis oleh pecahan yang tersedia.

echo "Jumlah Rp. 100.000 : ".$a. "<br />";
echo "Jumlah Rp. 50.000 : ".$b. "<br />";
echo "Jumlah Rp. 20.000 : ".$c. "<br />";
echo "Jumlah Rp. 5.000 : ".$d. "<br />";
echo "Jumlah Rp. 100 : ".$e. "<br />";
echo "Jumlah Rp. 50 : ".$f. "<br />";
?>