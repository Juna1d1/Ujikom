<?php

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Pengguna.php';
require_once __DIR__ . '/models/Produk.php';

ensureSessionStarted();

$pageTitle = 'Dashboard - SIMASET';

try {
    // Inisialisasi koneksi database dan model OOP
    $db = new Database();
    $penggunaModel = new Pengguna($db);
    $produkModel = new Produk($db);

    // Ambil seluruh data pengguna dan catat waktu eksekusi query
    $daftarPengguna = $penggunaModel->getAll();
    $waktuQueryPengguna = $db->getLastQueryTimeMs();

    // Ambil seluruh data produk dan catat waktu eksekusi query
    $daftarProduk = $produkModel->getAll();
    $waktuQueryProduk = $db->getLastQueryTimeMs();

    $totalWaktuQueryMs = round($waktuQueryPengguna + $waktuQueryProduk, 3);
    $totalStokProduk = array_sum(array_column($daftarProduk, 'stok'));
    $dbError = null;
} catch (Throwable $e) {
    $daftarPengguna = [];
    $daftarProduk = [];
    $totalWaktuQueryMs = 0.0;
    $totalStokProduk = 0;
    $dbError = 'Terjadi kesalahan koneksi basis data. Pastikan layanan MySQL/MariaDB aktif dan database simaset_db telah dibuat.';
}

require_once __DIR__ . '/includes/header.php';
?>

<?php if ($dbError !== null): ?>
    <div class="alert alert-danger shadow-sm mb-4" role="alert">
        <strong>Koneksi Database Gagal:</strong> <?= e($dbError) ?>
    </div>
<?php endif; ?>

<!-- Header Halaman & Ringkasan Statistik -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
    <div>
        <h1 class="h3 fw-bold mb-1">Dashboard Manajemen Data</h1>
        <p class="text-muted mb-0">Kelola data Pengguna dan Produk secara aman dan interaktif.</p>
    </div>
    <div>
        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
            Waktu Eksekusi Query: <?= e($totalWaktuQueryMs) ?> ms (&lt; 1 detik)
        </span>
    </div>
</div>

<!-- Kartu Ringkasan -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="card stat-card h-100 border-start border-primary border-4">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Total Pengguna</div>
                <div class="fs-2 fw-bold text-primary mt-1"><?= count($daftarPengguna) ?></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="card stat-card h-100 border-start border-success border-4">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Total Produk</div>
                <div class="fs-2 fw-bold text-success mt-1"><?= count($daftarProduk) ?></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card stat-card h-100 border-start border-info border-4">
            <div class="card-body">
                <div class="text-muted small text-uppercase fw-semibold">Total Stok Keseluruhan</div>
                <div class="fs-2 fw-bold text-info mt-1"><?= number_format($totalStokProduk, 0, ',', '.') ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Bagian 1: Tabel Manajemen Pengguna -->
<section class="card mb-4" aria-labelledby="heading-pengguna">
    <div class="card-header bg-white py-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
        <div>
            <h2 id="heading-pengguna" class="h5 fw-bold mb-0">Daftar Pengguna</h2>
            <small class="text-muted">Entitas tabel <code>pengguna</code></small>
        </div>
        <a href="create_pengguna.php" class="btn btn-primary btn-sm px-3">
            + Tambah Pengguna
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="ps-3" style="width: 80px;">ID</th>
                        <th scope="col">Nama</th>
                        <th scope="col">Email</th>
                        <th scope="col" class="text-end pe-3" style="width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($daftarPengguna)): ?>
                        <tr>
                            <td colspan="4" class="text-center empty-state">
                                Tidak ada data...
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($daftarPengguna as $pengguna): ?>
                            <tr>
                                <td class="ps-3 fw-semibold text-muted"><?= e($pengguna['id_pengguna']) ?></td>
                                <td><?= e($pengguna['nama']) ?></td>
                                <td><?= e($pengguna['email']) ?></td>
                                <td class="text-end pe-3">
                                    <div class="action-buttons d-inline-flex gap-1">
                                        <a href="update_pengguna.php?id=<?= e($pengguna['id_pengguna']) ?>"
                                           class="btn btn-warning btn-sm text-dark fw-medium">
                                            Edit
                                        </a>
                                        <button type="button"
                                                class="btn btn-danger btn-sm fw-medium btn-delete"
                                                data-table="pengguna"
                                                data-id="<?= e($pengguna['id_pengguna']) ?>"
                                                data-label="<?= e($pengguna['nama']) ?>">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Bagian 2: Tabel Manajemen Produk -->
<section class="card" aria-labelledby="heading-produk">
    <div class="card-header bg-white py-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
        <div>
            <h2 id="heading-produk" class="h5 fw-bold mb-0">Daftar Produk</h2>
            <small class="text-muted">Entitas tabel <code>produk</code></small>
        </div>
        <a href="create_produk.php" class="btn btn-success btn-sm px-3">
            + Tambah Produk
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="ps-3" style="width: 80px;">ID</th>
                        <th scope="col">Nama Produk</th>
                        <th scope="col">Harga</th>
                        <th scope="col" style="width: 110px;">Stok</th>
                        <th scope="col" class="text-end pe-3" style="width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($daftarProduk)): ?>
                        <tr>
                            <td colspan="5" class="text-center empty-state">
                                Tidak ada data...
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($daftarProduk as $produk): ?>
                            <tr>
                                <td class="ps-3 fw-semibold text-muted"><?= e($produk['id_produk']) ?></td>
                                <td><?= e($produk['nama_produk']) ?></td>
                                <td><?= e(formatRupiah((int) $produk['harga'])) ?></td>
                                <td>
                                    <span class="badge <?= (int) $produk['stok'] > 0 ? 'bg-info-subtle text-info-emphasis' : 'bg-secondary-subtle text-secondary' ?>">
                                        <?= e($produk['stok']) ?>
                                    </span>
                                </td>
                                <td class="text-end pe-3">
                                    <div class="action-buttons d-inline-flex gap-1">
                                        <a href="update_produk.php?id=<?= e($produk['id_produk']) ?>"
                                           class="btn btn-warning btn-sm text-dark fw-medium">
                                            Edit
                                        </a>
                                        <button type="button"
                                                class="btn btn-danger btn-sm fw-medium btn-delete"
                                                data-table="produk"
                                                data-id="<?= e($produk['id_produk']) ?>"
                                                data-label="<?= e($produk['nama_produk']) ?>">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
