<?php
require_once __DIR__ . '/class/Form.php';

$submittedData = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $submittedData = [
        "nama" => $_POST["nama"] ?? "",
        "email" => $_POST["email"] ?? "",
        "pass" => $_POST["pass"] ?? "",
        "tanggal_lahir" => $_POST["tanggal_lahir"] ?? "",
        "jenis_kelamin" => $_POST["jenis_kelamin"] ?? "",
        "agama" => $_POST["agama"] ?? "",
        "hobi" => isset($_POST["hobi"]) && is_array($_POST["hobi"]) ? $_POST["hobi"] : [],
        "alamat" => $_POST["alamat"] ?? ""
    ];
}

$form = new Form("", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], true, $submittedData["nama"] ?? "");
$form->addField("email", "Email", "text", [], true, $submittedData["email"] ?? "");
$form->addField("pass", "Password", "password", [], true);
$form->addField("tanggal_lahir", "Tanggal Lahir", "date", [], true, $submittedData["tanggal_lahir"] ?? "");
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki", "P" => "Perempuan"
], true, $submittedData["jenis_kelamin"] ?? "");
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam", "Kristen" => "Kristen",
    "Katolik" => "Katolik", "Hindu" => "Hindu", "Budha" => "Budha"
], true, $submittedData["agama"] ?? "Kristen");
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"
], false, $submittedData["hobi"] ?? []);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], true, $submittedData["alamat"] ?? "Jl. Pendidikan No. 1");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 2 - Pengembangan Form</title></head>
<body>
<h2>Form Input Mahasiswa (Latihan 2)</h2>
<?php $form->displayForm(); ?>

<?php if ($submittedData !== null): ?>
    <h3>Hasil Data POST (Escaped HTML)</h3>
    <ul>
        <li>Nama: <?= htmlspecialchars($submittedData["nama"], ENT_QUOTES, "UTF-8") ?></li>
        <li>Email: <?= htmlspecialchars($submittedData["email"], ENT_QUOTES, "UTF-8") ?></li>
        <li>Password: <?= str_repeat("*", strlen($submittedData["pass"])) ?> (panjang <?= strlen($submittedData["pass"]) ?>)</li>
        <li>Tanggal Lahir: <?= htmlspecialchars($submittedData["tanggal_lahir"], ENT_QUOTES, "UTF-8") ?></li>
        <li>Jenis Kelamin: <?= htmlspecialchars($submittedData["jenis_kelamin"], ENT_QUOTES, "UTF-8") ?></li>
        <li>Agama: <?= htmlspecialchars($submittedData["agama"], ENT_QUOTES, "UTF-8") ?></li>
        <li>Hobi: <?= htmlspecialchars(implode(", ", $submittedData["hobi"]), ENT_QUOTES, "UTF-8") ?></li>
        <li>Alamat: <?= nl2br(htmlspecialchars($submittedData["alamat"], ENT_QUOTES, "UTF-8")) ?></li>
    </ul>
<?php endif; ?>
</body>
</html>
