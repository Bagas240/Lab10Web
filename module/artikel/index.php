<?php
$artikelList = [];
$error = "";

try {
    $db = new Database();
    $artikelList = $db->getAllArtikel();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $error = "Gagal memuat data artikel dari database.";
}
?>
<h2>Daftar Artikel</h2>
<p><a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a></p>
<?php if ($error !== ""): ?>
    <p><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
<?php elseif (empty($artikelList)): ?>
    <p>Belum ada data artikel.</p>
<?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Status</th>
                <th>Tag</th>
                <th>Isi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($artikelList as $row): ?>
                <tr>
                    <td><?= (int)$row["id"] ?></td>
                    <td><?= htmlspecialchars($row["judul"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($row["kategori"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($row["status"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($row["tag"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($row["isi"], ENT_QUOTES, "UTF-8") ?></td>
                    <td>
                        <a href="/lab10_php_oop/artikel/ubah?id=<?= (int)$row["id"] ?>">Ubah</a> |
                        <a href="/lab10_php_oop/artikel/hapus?id=<?= (int)$row["id"] ?>" onclick="return confirm('Yakin ingin menghapus artikel ini?');">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
