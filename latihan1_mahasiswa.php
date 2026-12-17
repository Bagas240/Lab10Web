<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi, ENT_QUOTES, "UTF-8") . "<br>";
    }
}

$mhs1 = new Mahasiswa("312210001", "Andi Pratama", "Teknik Informatika");
$mhs2 = new Mahasiswa("312210002", "Budi Santoso", "Sistem Informasi");
$mhs3 = new Mahasiswa("312210003", "Citra Lestari", "Teknik Komputer");

echo "<h3>Data Awal</h3>";
$mhs1->tampilkanData();
echo "<br>";
$mhs2->tampilkanData();
echo "<br>";
$mhs3->tampilkanData();

$mhs2->ubahProgramStudi("Teknik Informatika");

echo "<h3>Setelah Mahasiswa 2 Mengubah Program Studi (Bukti Object Independen)</h3>";
echo "<strong>Mahasiswa 1:</strong><br>";
$mhs1->tampilkanData();
echo "<br><strong>Mahasiswa 2:</strong><br>";
$mhs2->tampilkanData();
echo "<br><strong>Mahasiswa 3:</strong><br>";
$mhs3->tampilkanData();
?>
