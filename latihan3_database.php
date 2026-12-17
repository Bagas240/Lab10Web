<?php
require_once __DIR__ . '/class/Database.php';

$pesan = "";
$users = [];

try {
    $db = new Database();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (isset($_POST["aksi"]) && $_POST["aksi"] === "tambah") {
            $nama = trim($_POST["nama"] ?? "");
            $email = trim($_POST["email"] ?? "");
            if ($nama !== "" && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $pesan = $db->insertUser($nama, $email)
                    ? "User berhasil ditambahkan." : "User gagal ditambahkan.";
            } else {
                $pesan = "Nama dan email valid wajib diisi.";
            }
        } elseif (isset($_POST["aksi"]) && $_POST["aksi"] === "hapus") {
            $id = (int)($_POST["id"] ?? 0);
            if ($id > 0) {
                $pesan = $db->deleteUser($id)
                    ? "User berhasil dihapus." : "User gagal dihapus.";
            }
        }
    }

    $users = $db->getAllUsers();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $pesan = "Terjadi kesalahan: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 3 - Class Database</title></head>
<body>
<h2>Latihan 3 — Pengujian Class Database</h2>
<?php if ($pesan !== ""): ?>
    <p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>

<h3>Tambah User</h3>
<form method="POST">
    <input type="hidden" name="aksi" value="tambah">
    <label>Nama:</label>
    <input type="text" name="nama" required>
    <label>Email:</label>
    <input type="email" name="email" required>
    <button type="submit">Simpan</button>
</form>

<h3>Daftar Users</h3>
<table border="1" cellpadding="6" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Aksi</th>
    </tr>
    <?php foreach ($users as $u): ?>
        <tr>
            <td><?= (int)$u["id"] ?></td>
            <td><?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars($u["email"], ENT_QUOTES, "UTF-8") ?></td>
            <td>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="aksi" value="hapus">
                    <input type="hidden" name="id" value="<?= (int)$u["id"] ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
