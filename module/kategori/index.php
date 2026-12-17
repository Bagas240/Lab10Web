<?php
$kategoriList = [];
$error = "";

try {
    $db = new Database();
    $kategoriList = $db->getAllKategori();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $error = "Gagal memuat data kategori dari database.";
}
?>
<h2>Daftar Kategori</h2>
<p><a href="/lab10_php_oop/kategori/tambah">Tambah Kategori</a></p>
<?php if ($error !== ""): ?>
    <p><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
<?php elseif (empty($kategoriList)): ?>
    <p>Belum ada data kategori.</p>
<?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($kategoriList as $row): ?>
                <tr>
                    <td><?= (int)$row["id"] ?></td>
                    <td><?= htmlspecialchars($row["nama_kategori"], ENT_QUOTES, "UTF-8") ?></td>
                    <td>
                        <a href="/lab10_php_oop/kategori/ubah?id=<?= (int)$row["id"] ?>">Ubah</a> |
                        <a href="/lab10_php_oop/kategori/hapus?id=<?= (int)$row["id"] ?>" onclick="return confirm('Yakin ingin menghapus kategori ini?');">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
