<?php
class Pembeli {
    var $nama;
    var $member; 
    var $totalBelanja;
    var $diskon = 0;
    var $biaya;

    public function setData($nama, $member, $totalBelanja) {
        $this->nama = $nama;
        $this->member = $member;
        $this->totalBelanja = $totalBelanja;
    }

    public function getNama() { 
        return $this->nama; }
    public function getMember() { 
        return $this->member ? "Memiliki" : "Tidak Memiliki"; }
    public function getTotalBelanja() { 
        return $this->totalBelanja; }
    public function getDiskon() { 
        return $this->diskon; }
    public function getBiaya() { 
        return $this->biaya; }

    public function hitungDiskon() {
        if ($this->member) {  
            // kalau punya member
            if ($this->totalBelanja > 500000) {
                $this->diskon = 50000;
            } elseif ($this->totalBelanja > 100000) {
                $this->diskon = 15000;
            } else {
                $this->diskon = 0;
            }
        } else {  
            // kalau tidak punya member
            if ($this->totalBelanja > 100000) {
                $this->diskon = 5000;
            } else {
                $this->diskon = 0;
            }
        }
        $this->biaya = $this->totalBelanja - $this->diskon;
    }

    public function cetakHasil() {
        echo "Nama Pembeli     : " . $this->getNama() . "<br>";
        echo "Kartu Member     : " . $this->getMember() . "<br>";
        echo "Total Belanja    : Rp " . $this->getTotalBelanja() . "<br>";
        echo "Diskon           : Rp " . $this->getDiskon() . "<br>";
        echo "Biaya Dikeluarkan: Rp " . $this->getBiaya() . "<br><br>";
    }
}

// Contoh penggunaan
$p1 = new Pembeli();
$p1->setData("Pembeli 1", true, 200000);
$p1->hitungDiskon();

$p2 = new Pembeli();
$p2->setData("Pembeli 2", true, 570000);
$p2->hitungDiskon();

$p3 = new Pembeli();
$p3->setData("Pembeli 3", false, 120000);
$p3->hitungDiskon();

$p4 = new Pembeli();
$p4->setData("Pembeli 4", false, 90000);
$p4->hitungDiskon();

$p1->cetakHasil();
$p2->cetakHasil();
$p3->cetakHasil();
$p4->cetakHasil();
?>
