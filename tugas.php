<?php
echo "<h3>Program Perhitungan</h3>";

// =======================
// 1. Saldo Akhir Tabungan
// =======================
$saldoAwal = 2000000;
$bunga = 0.03;
$bulan = 11;

$saldoAkhir = $saldoAwal * pow((1 + $bunga), $bulan);

echo "<b>1. Perhitungan Saldo Tabungan</b><br>";
echo "Saldo awal : Rp. " . number_format($saldoAwal, 0, ',', '.') . "<br>";
echo "Bunga : 3% per bulan<br>";
echo "Lama menabung : $bulan bulan<br>";
echo "Saldo akhir : Rp. " . number_format($saldoAkhir, 0, ',', '.') . "<br><br>";


// =======================
// 2. Bangun Ruang Kerucut
// =======================
$r = 7;   // jari-jari
$s = 10;  // garis pelukis
$h = 9;   // tinggi
$phi = 3.14;

// luas alas
$luasAlas = $phi * $r * $r;

// luas permukaan
$luasPermukaan = ($phi * $r * $r) + ($phi * $r * $s);

echo "<b>2. Perhitungan Kerucut</b><br>";
echo "Jari-jari (r) : $r<br>";
echo "Garis pelukis (s) : $s<br>";
echo "Tinggi (h) : $h<br>";
echo "Luas alas : " . $luasAlas . "<br>";
echo "Luas permukaan : " . $luasPermukaan . "<br>";
?>