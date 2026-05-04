<?php
$a="5" ;
$b=10 ;
$komentar="Selamat Datang" ;
echo ("Nilai variabel a adalah = $a <br>") ;
//variabel bertipe integer
echo ("Nilai variabel b adalah = $b <br>") ;
//variabel bertipe real
echo ("Isi variabel komentar adalah = $komentar <br>") ;
//variabel bertipe string
$tambah = $a + $b ;
//rumus pengurangan
$kurang = $a - $b ;
//rumus perkalian
$kali = $a * $b ;
//rumus pembagian
$bagi = $a / $b ;

echo ("Hasil penjumlahan a + b adalah = $tambah <br>") ;
echo ("Hasil pengurangan a - b adalah = $kurang <br>") ;
echo ("Hasil perkalian a dan b adalah = $kali <br>") ;
echo ("Hasil pembagian a dan b adalah = $bagi <br>") ;
$nama = "ITM" ;
$garis = "======================" ;
echo "<p>" ;
echo $garis."<br>" ;
echo $komentar."Di lab". $nama."<br>Selamat belajar Pemograman web <br>" ;
echo $garis."<br>" ;
?>