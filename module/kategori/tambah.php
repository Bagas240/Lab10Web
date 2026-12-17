<?php
$pesan = "";
$namaKategori = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $namaKategori = trim($_POST["nama_kategori"] ?? "");

    if ($namaKategori === "") {
        $pesan = "Nama kategori wajib diisi.";
    } else {
        try {
            $db = new Database();
            if ($db->insertKategori($namaKategori)) {
                header("Location: /lab10_php_oop/kategori/index");
                exit;
            }
            $pesan = "Kategori gagal disimpan.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan kategori.";
        }
    }
}

$form = new Form("/lab10_php_oop/kategori/tambah", "Simpan");
$form->addField("nama_kategori", "Nama Kategori", "text", [], true, $namaKategori);
?>
<h2>Tambah Kategori</h2>
<?php if ($pesan !== ""): ?>
    <p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<?php $form->displayForm(); ?>
