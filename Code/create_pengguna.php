<?php

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Pengguna.php';

ensureSessionStarted();

$pageTitle = 'Tambah Pengguna - SIMASET';
$nama = '';
$email = '';
$errors = [];
$inlineSwalError = '';

// Proses form saat metode HTTP POST dikirimkan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = (string) ($_POST['nama'] ?? '');
    $email = (string) ($_POST['email'] ?? '');

    try {
        $db = new Database();
        $penggunaModel = new Pengguna($db);

        // Jalankan sanitasi, validasi, dan INSERT menggunakan Prepared Statement
        $result = $penggunaModel->create($nama, $email);

        if ($result['success']) {
            setFlash('success', 'Berhasil!', $result['message']);
            redirect('index.php');
        }

        // Pertahankan nilai yang sudah disanitasi dan tampilkan pesan error
        $nama = $penggunaModel->sanitize($nama);
        $email = $penggunaModel->sanitize($email);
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
                <h1 class="h5 fw-bold mb-0">Tambah Pengguna Baru</h1>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="create_pengguna.php">
                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold">
                            Nama Lengkap <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                               id="nama"
                               name="nama"
                               maxlength="100"
                               value="<?= e($nama) ?>"
                               placeholder="Contoh: Wawan"
                               required>
                        <?php if (isset($errors['nama'])): ?>
                            <div class="invalid-feedback"><?= e($errors['nama']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label fw-semibold">
                            Alamat Email <span class="text-danger">*</span>
                        </label>
                        <input type="email"
                               class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                               id="email"
                               name="email"
                               maxlength="100"
                               value="<?= e($email) ?>"
                               placeholder="Contoh: Wawan@Ipwija.ac.id"
                               required>
                        <?php if (isset($errors['email'])): ?>
                            <div class="invalid-feedback"><?= e($errors['email']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="index.php" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
