<?php
// Kelas Buah
class Buah {
    public $nama;
    public $warna;
    public $harga;
    // Constructor
    public function __construct($nama, $warna, $harga) {
        $this->nama  = $nama;
        $this->warna = $warna;
        $this->harga = $harga;
    }
    // Method tampilkanInfo
    public function tampilkanInfo() {
        echo "| Nama  : " . $this->nama  . "\n| ";
        echo "Warna : " . $this->warna . "\n| ";
        echo "Harga : Rp" . number_format($this->harga, 0, ',', '.') . "\n|<br> ";
        echo "---------------------------------------------------------------\n <br>";
    }
}
// Membuat objek apel, pisang, dan mangga
$apel   = new Buah("Apel",   "Merah",  15000);
$pisang = new Buah("Pisang", "Kuning",  8000);
$mangga  = new Buah("Mangga",  "Hijau",  12000);
// Menampilkan info masing-masing objek
$apel->tampilkanInfo();
$pisang->tampilkanInfo();
$mangga->tampilkanInfo();
?>