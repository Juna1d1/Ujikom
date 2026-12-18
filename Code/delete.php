<?php

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Pengguna.php';
require_once __DIR__ . '/models/Produk.php';

ensureSessionStarted();

// Ambil parameter dari query string (GET) atau body (POST)
$table = trim((string) ($_REQUEST['table'] ?? ''));
$rawId = $_REQUEST['id'] ?? '';
$id = filter_var($rawId, FILTER_VALIDATE_INT);

// Whitelist tabel yang diizinkan untuk mencegah manipulasi nama tabel
$allowedTables = ['pengguna', 'produk'];

if ($table === '' || $id === false || $id <= 0 || !in_array($table, $allowedTables, true)) {
    setFlash(
        'error',
        'Permintaan Tidak Valid',
        'Parameter tabel atau ID tidak valid atau tidak disertakan. Pilih data yang akan dihapus melalui halaman utama.'
    );
    redirect('index.php');
}

try {
    $db = new Database();

    // Pilih model sesuai tabel tujuan
    if ($table === 'pengguna') {
        $model = new Pengguna($db);
    } else {
        $model = new Produk($db);
    }

    // Eksekusi penghapusan menggunakan Prepared Statement
    $result = $model->delete($id);

    if ($result['success']) {
        setFlash('success', 'Berhasil Dihapus!', $result['message']);
    } else {
        setFlash('error', 'Gagal Menghapus', $result['message']);
    }
} catch (Throwable $e) {
    setFlash('error', 'Kesalahan Sistem', 'Terjadi kesalahan saat menghapus data dari basis data.');
}

redirect('index.php');
