<?php

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Produk.php';

ensureSessionStarted();

$pageTitle = 'Ubah Produk - SIMASET';
$errors = [];
$inlineSwalError = '';

// Validasi parameter ID pada URL
$rawId = $_GET['id'] ?? '';
$id = filter_var($rawId, FILTER_VALIDATE_INT);

if ($id === false || $id <= 0) {
    setFlash('error', 'ID Tidak Valid', 'Parameter ID produk tidak valid atau tidak disertakan.');
    redirect('index.php');
}

try {
    $db = new Database();
    $produkModel = new Produk($db);

    // Ambil data produk saat ini
    $produk = $produkModel->getById($id);
    if ($produk === false) {
        setFlash('error', 'Data Tidak Ditemukan', "Data produk dengan ID {$id} tidak ditemukan.");
        redirect('index.php');
    }

    $namaProduk = $produk['nama_produk'];
    $harga = (string) $produk['harga'];
    $stok = (string) $produk['stok'];

    // Proses pembaruan saat form dikirimkan
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $namaInput = (string) ($_POST['nama_produk'] ?? '');
        $hargaInput = (string) ($_POST['harga'] ?? '');
        $stokInput = (string) ($_POST['stok'] ?? '');

        $result = $produkModel->update($id, $namaInput, $hargaInput, $stokInput);

        if ($result['success']) {
            setFlash('success', 'Berhasil!', $result['message']);
            redirect('index.php');
        }

        $namaProduk = $produkModel->sanitize($namaInput);
        $harga = trim($hargaInput);
        $stok = trim($stokInput);
        $errors = $result['errors'];
        $inlineSwalError = $result['message'];
    }
} catch (Throwable $e) {
    setFlash('error', 'Kesalahan Sistem', 'Terjadi kesalahan saat mengakses basis data.');
    redirect('index.php');
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h1 class="h5 fw-bold mb-0">Ubah Data Produk</h1>
                <span class="badge bg-light text-dark border">ID #<?= e($id) ?></span>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="update_produk.php?id=<?= e($id) ?>">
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
                               required>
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
                               required>
                        <?php if (isset($errors['stok'])): ?>
                            <div class="invalid-feedback"><?= e($errors['stok']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="index.php" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-warning fw-semibold px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
