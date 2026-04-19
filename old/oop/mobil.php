<?php
//Definisikan class Mobil
class Mobil {
    //Atribut / Properti(data)
    public $merk;
    public $warna;
    public $tahun;
    //Konstruktor untuk inisialisasi atribut
    public function __construct($merk, $warna, $tahun) {
        $this->merk = $merk;
        $this->warna = $warna;
        $this->tahun = $tahun;
    }
    //Metode untuk menampilkan informasi mobil
    public function tampilkanInfo() {
        echo "Mobil $this->merk, Tahun $this->tahun, Warna $this->warna.";
    }
}

//Membuat objek dari class Mobil
$mobil1 = new Mobil("Toyota", "Merah", 2020);
$mobil2 = new Mobil("Honda", "Biru", 2021);
$mobil3 = new Mobil("Suzuki", "Hitam", 2019);
//Mengakses metode dari objek mobel1
$mobil1->tampilkanInfo();//Output: Mobil Toyota, Tahun 2020, Warna Merah.
echo "<br>";
//Mengakses metode dari objek mobel2
$mobil2->tampilkanInfo();//Output: Mobil Honda, Tahun 2021, Warna Biru.
echo "<br>";
//Mengakses metode dari objek mobel3
$mobil3->tampilkanInfo();//Output: Mobil Suzuki, Tahun 2019, Warna Hitam.
?>