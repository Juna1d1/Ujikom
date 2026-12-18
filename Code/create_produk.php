<?php

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Produk.php';

ensureSessionStarted();

$pageTitle = 'Tambah Produk - SIMASET';
$namaProduk = '';
$harga = '';
$stok = '';
$errors = [];
$inlineSwalError = '';

// Proses form saat metode HTTP POST dikirimkan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaProduk = (string) ($_POST['nama_produk'] ?? '');
    $harga = (string) ($_POST['harga'] ?? '');
    $stok = (string) ($_POST['stok'] ?? '');

    try {
        $db = new Database();
        $produkModel = new Produk($db);

        // Jalankan sanitasi, validasi angka, dan INSERT menggunakan Prepared Statement
        $result = $produkModel->create($namaProduk, $harga, $stok);

        if ($result['success']) {
            setFlash('success', 'Berhasil!', $result['message']);
            redirect('index.php');
        }

        $namaProduk = $produkModel->sanitize($namaProduk);
        $harga = trim($harga);
        $stok = trim($stok);
        $errors = $result['errors'];
        $inlineSwalError = $result['message'];
    } catch (Throwable $e) {
        $inlineSwalError = 'Terjadi kesalahan pada server basis data.';
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h1 class="h5 fw-bold mb-0">Tambah Produk Baru</h1>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="create_produk.php">
                    <div class="mb-3">
                        <label for="nama_produk" class="form-label fw-semibold">
                            Nama Produk <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               class="form-control <?= isset($errors['nama_produk']) ? 'is-invalid' : '' ?>"
                               id="nama_produk"
                               name="nama_produk"
                               maxlength="100"
                               value="<?= e($namaProduk) ?>"
                               placeholder="Contoh: Macbook Pro 1 Tb"
                               required>
                        <?php if (isset($errors['nama_produk'])): ?>
                            <div class="invalid-feedback"><?= e($errors['nama_produk']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="harga" class="form-label fw-semibold">
                            Harga (Rp) <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               inputmode="numeric"
                               class="form-control <?= isset($errors['harga']) ? 'is-invalid' : '' ?>"
                               id="harga"
                               name="harga"
                               value="<?= e($harga) ?>"
                               placeholder="Contoh: 10000000"
                               required>
                        <div class="form-text">Masukkan angka bulat tanpa titik/koma (minimal 0).</div>
                        <?php if (isset($errors['harga'])): ?>
                            <div class="invalid-feedback"><?= e($errors['harga']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <label for="stok" class="form-label fw-semibold">
                            Stok <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               inputmode="numeric"
                               class="form-control <?= isset($errors['stok']) ? 'is-invalid' : '' ?>"
                               id="stok"
                               name="stok"
                               value="<?= e($stok) ?>"
                               placeholder="Contoh: 5"
                               required>
                        <div class="form-text">Masukkan jumlah stok dalam angka bulat (minimal 0).</div>
                        <?php if (isset($errors['stok'])): ?>
                            <div class="invalid-feedback"><?= e($errors['stok']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="index.php" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-success px-4">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
