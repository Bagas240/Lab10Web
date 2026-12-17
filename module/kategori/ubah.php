<?php
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$pesan = "";

if ($id <= 0) {
    echo "<h2>Ubah Kategori</h2><p>ID kategori tidak valid.</p>";
    return;
}

try {
    $db = new Database();
    $kategori = $db->getKategoriById($id);
} catch (Throwable $e) {
    error_log($e->getMessage());
    echo "<h2>Ubah Kategori</h2><p>Gagal mengambil data kategori.</p>";
    return;
}

if (!$kategori) {
    echo "<h2>Ubah Kategori</h2><p>Kategori tidak ditemukan.</p>";
    return;
}

$namaKategori = $kategori["nama_kategori"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $namaKategori = trim($_POST["nama_kategori"] ?? "");

    if ($namaKategori === "") {
        $pesan = "Nama kategori wajib diisi.";
    } else {
        try {
            if ($db->updateKategori($id, $namaKategori)) {
                header("Location: /lab10_php_oop/kategori/index");
                exit;
            }
            $pesan = "Kategori gagal diperbarui.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat memperbarui kategori.";
        }
    }
}

$form = new Form("/lab10_php_oop/kategori/ubah?id=" . $id, "Update");
$form->addField("nama_kategori", "Nama Kategori", "text", [], true, $namaKategori);
?>
<h2>Ubah Kategori</h2>
<?php if ($pesan !== ""): ?>
    <p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<?php $form->displayForm(); ?>
