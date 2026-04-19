<?php

class Buku {
    public $Judul;
    public $Penulis;
    public $TahunTerbit;

    public function __construct($Judul, $Penulis, $TahunTerbit) {
        $this->Judul       = $Judul;
        $this->Penulis     = $Penulis;
        $this->TahunTerbit = $TahunTerbit;
    }

    public function InfoBuku() {
        echo "------------------------------------<br>";
        echo "Judul       : " . $this->Judul . "<br>";
        echo "Penulis     : " . $this->Penulis . "<br>";
        echo "Tahun Terbit: " . $this->TahunTerbit . "<br>";
        echo "------------------------------------<br>";
    }
}

// Objek pertama
$buku1 = new Buku("Belajar PHP", "Andi", 2021);

// Objek kedua
$buku2 = new Buku("Pemrograman Web", "Budi", 2022);

// Tampilkan informasi
$buku1->InfoBuku();
$buku2->InfoBuku();

?>