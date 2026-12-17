<?php
class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok = 0)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = (int)$harga;
        $this->stok = (int)$stok;
    }

    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru >= 0) {
            $this->harga = (int)$hargaBaru;
        }
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah > 0) {
            $this->stok += (int)$jumlah;
        }
    }

    public function tampilkanInfo()
    {
        echo "Kode: " . htmlspecialchars($this->kode, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . (int)$this->stok . "<br>";
    }
}

$produk1 = new Produk("PRD001", "Keyboard Mekanikal", 450000, 10);
echo "<h3>Data Produk Awal</h3>";
$produk1->tampilkanInfo();

$produk1->ubahHarga(425000);
$produk1->tambahStok(5);

echo "<h3>Data Produk Setelah Perubahan</h3>";
$produk1->tampilkanInfo();
?>
