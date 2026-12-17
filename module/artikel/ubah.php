<?php
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$pesan = "";

if ($id <= 0) {
    echo "<h2>Ubah Artikel</h2><p>ID artikel tidak valid.</p>";
    return;
}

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
    $artikel = $db->getArtikelById($id);
} catch (Throwable $e) {
    error_log($e->getMessage());
    echo "<h2>Ubah Artikel</h2><p>Gagal mengambil data artikel.</p>";
    return;
}

if (!$artikel) {
    echo "<h2>Ubah Artikel</h2><p>Artikel tidak ditemukan.</p>";
    return;
}

$judul = $artikel["judul"];
$kategori = $artikel["kategori"];
$status = $artikel["status"];
$tag = $artikel["tag"];
$isi = $artikel["isi"];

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
            if ($db->updateArtikel($id, $judul, $kategori, $status, $tag, $isi)) {
                header("Location: /lab10_php_oop/artikel/index");
                exit;
            }
            $pesan = "Artikel gagal diperbarui.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat memperbarui artikel.";
        }
    }
}

$form = new Form("/lab10_php_oop/artikel/ubah?id=" . $id, "Update");
$form->addField("judul", "Judul", "text", [], true, $judul);
$form->addField("kategori", "Kategori", "select", $kategoriOptions, true, $kategori);
$form->addField("status", "Status", "select", [
    "Draft" => "Draft",
    "Publish" => "Publish"
], true, $status);
$form->addField("tag", "Tag", "text", [], false, $tag);
$form->addField("isi", "Isi", "textarea", [], true, $isi);
?>
<h2>Ubah Artikel</h2>
<?php if ($pesan !== ""): ?>
    <p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<?php $form->displayForm(); ?>
