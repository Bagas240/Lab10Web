<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Pastikan session aktif dan user sudah login.
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        if (!isset($_SESSION['user'])) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu'
            ]);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $judul = trim($input['judul'] ?? '');
        $isi = trim($input['isi'] ?? '');

        if ($judul === '' || $isi === '') {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Judul dan isi wajib diisi'
            ]);
            exit;
        }

        $db = new Database();
        $id = $db->insertArticle($judul, $isi);

        if ($id) {
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan',
                'id' => $id
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan artikel'
            ]);
        }
        exit;
    }

    if (in_array($_SERVER['REQUEST_METHOD'], ['PUT', 'PATCH', 'DELETE'], true)) {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        if (!isset($_SESSION['user'])) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu']);
            exit;
        }

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
            exit;
        }

        $db = new Database();
        $artikel = $db->getArtikelById($id);
        if (!$artikel) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Artikel tidak ditemukan']);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
            if ($db->deleteArticle($id) < 1) {
                throw new RuntimeException('Gagal menghapus artikel');
            }
            echo json_encode(['success' => true, 'message' => 'Artikel berhasil dihapus']);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        // PATCH: field yang tidak dikirim memakai nilai lama. PUT: semua field wajib.
        if ($_SERVER['REQUEST_METHOD'] === 'PATCH') {
            $input = array_merge($artikel, $input ?? []);
        }
        $judul = trim($input['judul'] ?? '');
        $isi = trim($input['isi'] ?? '');
        if ($judul === '' || $isi === '') {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Judul dan isi wajib diisi']);
            exit;
        }

        if (!$db->updateArticle($id, $judul, $isi)) {
            throw new RuntimeException('Gagal memperbarui artikel');
        }
        echo json_encode(['success' => true, 'message' => 'Artikel berhasil diperbarui']);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'Method tidak diizinkan'
        ]);
        exit;
    }

    $db = new Database();
    echo json_encode([
        'success' => true,
        'data' => $db->getAllArticles()
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
}
