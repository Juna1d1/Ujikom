<?php

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Pengguna.php';

ensureSessionStarted();

$pageTitle = 'Ubah Pengguna - SIMASET';
$errors = [];
$inlineSwalError = '';

// Validasi parameter ID pada URL
$rawId = $_GET['id'] ?? '';
$id = filter_var($rawId, FILTER_VALIDATE_INT);

if ($id === false || $id <= 0) {
    setFlash('error', 'ID Tidak Valid', 'Parameter ID pengguna tidak valid atau tidak disertakan.');
    redirect('index.php');
}

try {
    $db = new Database();
    $penggunaModel = new Pengguna($db);

    // Ambil data pengguna saat ini
    $pengguna = $penggunaModel->getById($id);
    if ($pengguna === false) {
        setFlash('error', 'Data Tidak Ditemukan', "Data pengguna dengan ID {$id} tidak ditemukan.");
        redirect('index.php');
    }

    $nama = $pengguna['nama'];
    $email = $pengguna['email'];

    // Proses pembaruan saat form dikirimkan
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $namaInput = (string) ($_POST['nama'] ?? '');
        $emailInput = (string) ($_POST['email'] ?? '');

        $result = $penggunaModel->update($id, $namaInput, $emailInput);

        if ($result['success']) {
            setFlash('success', 'Berhasil!', $result['message']);
            redirect('index.php');
        }

        $nama = $penggunaModel->sanitize($namaInput);
        $email = $penggunaModel->sanitize($emailInput);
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
                <h1 class="h5 fw-bold mb-0">Ubah Data Pengguna</h1>
                <span class="badge bg-light text-dark border">ID #<?= e($id) ?></span>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="update_pengguna.php?id=<?= e($id) ?>">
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
                               required>
                        <?php if (isset($errors['email'])): ?>
                            <div class="invalid-feedback"><?= e($errors['email']) ?></div>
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
