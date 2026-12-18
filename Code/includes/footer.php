<?php
$flashAlert = getFlash();
?>
    </main>

    <footer class="bg-white border-top py-3 mt-auto">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center text-muted small gap-2">
            <span>&copy; <?= date('Y') ?> SIMASET &mdash; Sistem Manajemen Multi-Tabel Sederhana</span>
            <span>PHP Native &bull; MariaDB (Prepared Statements) &bull; Bootstrap 5 &bull; SweetAlert2</span>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="assets/vendor/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 JS (NFR-I.4, NFR-I.8) -->
    <script src="assets/vendor/sweetalert2.all.min.js"></script>
    <!-- Skrip Aplikasi SIMASET -->
    <script src="assets/js/app.js"></script>

    <?php if ($flashAlert !== null): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: <?= json_encode($flashAlert['icon'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
                title: <?= json_encode($flashAlert['title'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
                text: <?= json_encode($flashAlert['text'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
                confirmButtonText: 'OK',
                confirmButtonColor: '#0d6efd'
            });
        });
    </script>
    <?php endif; ?>

    <?php if (!empty($inlineSwalError ?? '')): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal',
                text: <?= json_encode($inlineSwalError, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
                confirmButtonText: 'OK',
                confirmButtonColor: '#dc3545'
            });
        });
    </script>
    <?php endif; ?>
</body>
</html>
