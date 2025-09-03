<?php
class Barangharian {
    var $namaBarang = "Mie Instan";
    var $harga;
    var $jumlah;

    // Setter
    function setNamaBarang($nama) {
        $this->namaBarang = $nama;
    }
    function setHarga($harga) {
        $this->harga = $harga;
    }
    function setJumlah($jumlah) {
        $this->jumlah = $jumlah;
    }

    // Getter
    function getNamaBarang() {
        return $this->namaBarang;
    }
    function getHarga() {
        return $this->harga;
    }
    function getJumlah() {
        return $this->jumlah;
    }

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
$barang1 -> setHarga(15000);
$barang1 -> setJumlah(3);

$barang2 = new Barangharian();
$barang2 -> setNamaBarang("Kopi");
$barang2 -> setHarga(3000);
$barang2 -> setJumlah(5);

$barang3 = new Barangharian();
$barang3 -> setNamaBarang("Air Mineral"); 
$barang3 -> setHarga(5000);  
$barang3 -> setJumlah(5);

// Cara lama (langsung akses variabel)
echo $barang1 -> namaBarang;  echo "<br>";
echo $barang1 -> harga;  echo "<br>";
echo $barang1 -> jumlah;  echo "<br>";
echo $barang1 -> hitungTotalPembayaran();  echo "<br><br>"; 

// Cara baru (pakai getter)
echo $barang2 -> getNamaBarang() . "<br>";
echo $barang2 -> getHarga() . "<br>";
echo $barang2 -> getJumlah() . "<br>";
echo $barang2 -> hitungTotalPembayaran() . "<br><br>";

echo $barang3 -> getNamaBarang() . "<br>";
echo $barang3 -> getHarga() . "<br>";
echo $barang3 -> getJumlah() . "<br>";
echo $barang3 -> hitungTotalPembayaran() . "<br><br>";

$totalBelanja = $barang1 -> hitungTotalPembayaran() + $barang2 -> hitungTotalPembayaran() + $barang3 -> hitungTotalPembayaran();

echo "Total Belanja = Rp " . $totalBelanja . "<br>";
echo "Status Pembayaran: " . $barang1 -> statusPembayaran($totalBelanja);
?>
