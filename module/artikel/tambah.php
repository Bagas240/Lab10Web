<?php
$pesan = "";
$judul = "";
$kategori = "Umum";
$status = "Draft";
$tag = "";
$isi = "";

$kategoriOptions = [
    "Teknologi" => "Teknologi",
    "Pemrograman" => "Pemrograman",
    "Umum" => "Umum"
];

try {
    $db = new Database();
    $rowsKategori = $db->getAllKategori();
    if (!empty($rowsKategori)) {
        $kategoriOptions = [];
        foreach ($rowsKategori as $k) {
            $kategoriOptions[$k["nama_kategori"]] = $k["nama_kategori"];
        }
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "Umum");
    $status = trim($_POST["status"] ?? "Draft");
    $tag = trim($_POST["tag"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul === "" || $kategori === "" || $status === "" || $isi === "") {
        $pesan = "Judul, kategori, status, dan isi wajib diisi.";
    } else {
        try {
            $db = new Database();
            if ($db->insertArtikel($judul, $kategori, $status, $tag, $isi)) {
                header("Location: /lab10_php_oop/artikel/index");
                exit;
            }
            $pesan = "Artikel gagal disimpan.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan artikel.";
        }
    }
}

$form = new Form("/lab10_php_oop/artikel/tambah", "Simpan");
$form->addField("judul", "Judul", "text", [], true, $judul);
$form->addField("kategori", "Kategori", "select", $kategoriOptions, true, $kategori);
$form->addField("status", "Status", "select", [
    "Draft" => "Draft",
    "Publish" => "Publish"
], true, $status);
$form->addField("tag", "Tag", "text", [], false, $tag);
$form->addField("isi", "Isi", "textarea", [], true, $isi);
?>
<h2>Tambah Artikel</h2>
<?php if ($pesan !== ""): ?>
    <p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<?php $form->displayForm(); ?>
