<?php
// 1. Data produk (variabel)

// Deklarasi variabel

$namaProduk = "Kopi Susu";
$hargaProduk = 18000;
$jumlahBeli = 3;

//$namaProduk bertipe string (teks), makanya diapit tanda kutip "...".
//$hargaProduk dan $jumlahBeli bertipe integer (angka bulat), tidak pakai kutip.
//Tanda $ di depan itu wajib di PHP untuk menandai sesuatu sebagai variabel.

// 2. Perhitungan total harga (operasi perkalian)
$totalHarga = $hargaProduk * $jumlahBeli;

//Operator * adalah operator perkalian di PHP. Hasil perkaliannya disimpan ke variabel baru bernama $totalHarga.
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Belanja</title>
</head>
<body>

    <h2>Detail Belanja</h2>

    <p>Nama Produk: <?php echo $namaProduk; ?></p>
    <p>Harga Produk: Rp <?php echo number_format($hargaProduk, 0, ',', '.'); ?></p>
    <p>Jumlah Beli: <?php echo $jumlahBeli; ?></p>
    <p>Total Harga: Rp <?php echo number_format($totalHarga, 0, ',', '.'); ?></p>

    <!-- echo adalah perintah PHP untuk mencetak/menampilkan sesuatu ke halaman.
Tanda titik . disebut operator konkatenasi, dipakai untuk menggabungkan string dengan variabel. -->

</body>
</html>
