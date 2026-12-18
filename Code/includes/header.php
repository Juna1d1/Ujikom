<?php
$pageTitle = $pageTitle ?? 'SIMASET - Sistem Manajemen Multi-Tabel Sederhana';
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <!-- Bootstrap 5 CSS (NFR-I.4, NFR-I.7) -->
    <link rel="stylesheet" href="assets/vendor/bootstrap.min.css">
    <!-- Custom CSS3 (NFR-I.3) -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigasi Utama Responsif -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                SIMASET
                <span class="badge bg-light text-primary ms-1 fs-6 align-middle">CRUD</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
                    aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'index.php' ? 'active fw-semibold' : '' ?>" href="index.php">
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'create_pengguna.php' ? 'active fw-semibold' : '' ?>" href="create_pengguna.php">
                            + Tambah Pengguna
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'create_produk.php' ? 'active fw-semibold' : '' ?>" href="create_produk.php">
                            + Tambah Produk
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container pb-5">
