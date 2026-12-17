<?php
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

if ($id > 0) {
    try {
        $db = new Database();
        $db->deleteKategori($id);
    } catch (Throwable $e) {
        error_log($e->getMessage());
    }
}

header("Location: /lab10_php_oop/kategori/index");
exit;
?>
