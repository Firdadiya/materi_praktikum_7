<?php
$saldoAwal = 1000000;
$bunga = 0.0025;
$bulan = 11;

// Perhitungan: 1000000 + (1000000 * 0.0025 * 11)
$saldoAkhir = $saldoAwal + ($saldoAwal * $bunga * $bulan);
echo "Saldo akhir setelah ".$bulan." bulan adalah : Rp. ".$saldoAkhir. ",-";
?>