<?php
class Barangharian {
    var $namaBarang = "Mie Instan";
    var $harga;
    var $jumlah;

    function hitungTotalPembayaran() {
        $total = $this->harga * $this->jumlah;
        return $total;
    }
    
    function statusPembayaran($total) {
        if ($total > 50000) {
            return $status = "Mahal";
        } else {
            return $status = "Murah";
        }
    }
}

$barang1 = new Barangharian();
$barang1 -> harga = 15000;
$barang1 -> jumlah = 3;

$barang2 = new Barangharian();
$barang2 -> namaBarang = "Kopi";
$barang2 -> harga = 3000;
$barang2 -> jumlah = 5;

$barang3 = new Barangharian();
$barang3 -> namaBarang = "Air Mineral"; 
$barang3 -> harga = 5000;  
$barang3 -> jumlah = 5;

echo $barang1 -> namaBarang;  echo "<br>";
echo $barang1 -> harga;  echo "<br>";
echo $barang1 -> jumlah;  echo "<br>";
echo $barang1 -> hitungTotalPembayaran();  echo "<br>"; 

echo $barang2 -> namaBarang;  echo "<br>";
echo $barang2 -> harga;  echo "<br>";
echo $barang2 -> jumlah;  echo "<br>";
echo $barang2 -> hitungTotalPembayaran();  echo "<br>"; 

echo $barang3 -> namaBarang;  echo "<br>";
echo $barang3 -> harga;  echo "<br>";
echo $barang3 -> jumlah;  echo "<br>";
echo $barang3 -> hitungTotalPembayaran();  echo "<br>"; 

$totalBelanja = $barang1 -> hitungTotalPembayaran() + $barang2 -> hitungTotalPembayaran() + $barang3 -> hitungTotalPembayaran();

echo "<br> Total Belanja = Rp " . $totalBelanja;
echo "<br> status Pembayaran: " . $barang1 -> statusPembayaran($totalBelanja);

?>