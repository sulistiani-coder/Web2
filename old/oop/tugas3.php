<?php

// =============================================
// 1. ABSTRAKSI - Kelas Abstrak Pegawai
// =============================================
abstract class Pegawai {

    // 2. ENKAPSULASI - properti private
    private $nama;
    private $gajiDasar;

    public function __construct($nama, $gajiDasar) {
        $this->nama      = $nama;
        $this->gajiDasar = $gajiDasar;
    }

    // Getter untuk nama
    public function getNama() {
        return $this->nama;
    }

    // Getter untuk gajiDasar
    public function getGajiDasar() {
        return $this->gajiDasar;
    }

    // Method abstrak wajib diimplementasikan oleh subclass
    abstract public function hitungGaji();

    // Method untuk menampilkan info pegawai
    public function tampilInfo() {
        echo "Nama: " . $this->getNama() . " | Gaji: Rp" . number_format($this->hitungGaji(), 0, ',', '.') . "<br>";
    }
}

// =============================================
// 3. PEWARISAN & 4. POLIMORFISME
// Subclass: PegawaiTetap
// =============================================
class PegawaiTetap extends Pegawai {

    private $tunjangan;

    public function __construct($nama, $gajiDasar, $tunjangan) {
        parent::__construct($nama, $gajiDasar);
        $this->tunjangan = $tunjangan;
    }

    // Override hitungGaji: gaji dasar + tunjangan
    public function hitungGaji() {
        return $this->getGajiDasar() + $this->tunjangan;
    }
}

// =============================================
// Subclass: PegawaiKontrak
// =============================================
class PegawaiKontrak extends Pegawai {

    private $jamKerja;
    private $tarifPerJam;

    public function __construct($nama, $jamKerja, $tarifPerJam) {
        parent::__construct($nama, 0); // gaji dasar tidak dipakai
        $this->jamKerja    = $jamKerja;
        $this->tarifPerJam = $tarifPerJam;
    }

    // Override hitungGaji: jam kerja x tarif per jam
    public function hitungGaji() {
        return $this->jamKerja * $this->tarifPerJam;
    }
}

// =============================================
// MAIN - Instansiasi dan Tampilkan Output
// =============================================

// Joko: Pegawai Tetap, gaji dasar Rp5.000.000, tunjangan Rp1.000.000
$pegawai1 = new PegawaiTetap("Joko", 5000000, 1000000);

// Budi: Pegawai Kontrak, 100 jam kerja, tarif Rp50.000/jam
$pegawai2 = new PegawaiKontrak("Budi", 100, 50000);

// Tampilkan informasi
$pegawai1->tampilInfo();
$pegawai2->tampilInfo();

?>