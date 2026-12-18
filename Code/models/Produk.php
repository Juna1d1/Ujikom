<?php

class Produk
{
    private Database $db;
    private PDO $conn;
    private string $table = 'produk';

    public function __construct(Database $db)
    {
        $this->db = $db;
        $this->conn = $db->getConnection();
    }

    public function sanitize(string $value): string
    {
        $cleaned = str_replace("\0", '', $value);
        return trim($cleaned);
    }

    public function validate(string $namaProduk, mixed $harga, mixed $stok): array
    {
        $errors = [];

        // Validasi nama produk wajib diisi dan maks 100 karakter
        if ($namaProduk === '') {
            $errors['nama_produk'] = 'Nama produk wajib diisi.';
        } elseif (mb_strlen($namaProduk, 'UTF-8') > 100) {
            $errors['nama_produk'] = 'Nama produk maksimal 100 karakter.';
        }

        // Validasi harga: wajib diisi, harus bilangan bulat, tidak boleh negatif, dan dalam batas INT
        $hargaStr = is_string($harga) ? trim($harga) : (string) $harga;
        if ($hargaStr === '') {
            $errors['harga'] = 'Harga produk wajib diisi.';
        } elseif (filter_var($hargaStr, FILTER_VALIDATE_INT) === false) {
            $errors['harga'] = 'Harga harus berupa angka bulat yang valid.';
        } elseif ((int) $hargaStr < 0) {
            $errors['harga'] = 'Harga tidak boleh bernilai negatif (harus >= 0).';
        } elseif ((int) $hargaStr > 2147483647) {
            $errors['harga'] = 'Harga melebihi batas maksimal yang diizinkan.';
        }

        // Validasi stok: wajib diisi, harus bilangan bulat, tidak boleh negatif, dan dalam batas INT
        $stokStr = is_string($stok) ? trim($stok) : (string) $stok;
        if ($stokStr === '') {
            $errors['stok'] = 'Stok produk wajib diisi.';
        } elseif (filter_var($stokStr, FILTER_VALIDATE_INT) === false) {
            $errors['stok'] = 'Stok harus berupa angka bulat yang valid.';
        } elseif ((int) $stokStr < 0) {
            $errors['stok'] = 'Stok tidak boleh bernilai negatif (stok harus >= 0).';
        } elseif ((int) $stokStr > 2147483647) {
            $errors['stok'] = 'Stok melebihi batas maksimal yang diizinkan.';
        }

        return $errors;
    }

    public function getAll(): array
    {
        return $this->db->measureQuery(function (): array {
            $sql = "SELECT id_produk, nama_produk, harga, stok FROM {$this->table} ORDER BY id_produk ASC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll();
        });
    }

    public function getById(int $id): array|false
    {
        if ($id <= 0) {
            return false;
        }

        return $this->db->measureQuery(function () use ($id): array|false {
            $sql = "SELECT id_produk, nama_produk, harga, stok FROM {$this->table} WHERE id_produk = :id LIMIT 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetch();
        });
    }

    public function create(string $namaProduk, mixed $harga, mixed $stok): array
    {
        // Langkah 1: Sanitasi input teks
        $namaClean = $this->sanitize($namaProduk);

        // Langkah 2: Validasi seluruh input
        $errors = $this->validate($namaClean, $harga, $stok);
        if (!empty($errors)) {
            return [
                'success'     => false,
                'message'     => implode(' ', array_values($errors)),
                'errors'      => $errors,
                'duration_ms' => $this->db->getLastQueryTimeMs(),
            ];
        }

        $hargaInt = (int) trim((string) $harga);
        $stokInt = (int) trim((string) $stok);

        // Langkah 3: Eksekusi INSERT menggunakan Prepared Statement
        try {
            $newId = $this->db->measureQuery(function () use ($namaClean, $hargaInt, $stokInt): int {
                $sql = "INSERT INTO {$this->table} (nama_produk, harga, stok) VALUES (:nama_produk, :harga, :stok)";
                $stmt = $this->conn->prepare($sql);
                $stmt->bindValue(':nama_produk', $namaClean, PDO::PARAM_STR);
                $stmt->bindValue(':harga', $hargaInt, PDO::PARAM_INT);
                $stmt->bindValue(':stok', $stokInt, PDO::PARAM_INT);
                $stmt->execute();

                return (int) $this->conn->lastInsertId();
            });

            return [
                'success'     => true,
                'message'     => 'Data produk berhasil ditambahkan.',
                'id'          => $newId,
                'errors'      => [],
                'duration_ms' => $this->db->getLastQueryTimeMs(),
            ];
        } catch (PDOException $e) {
            return [
                'success'     => false,
                'message'     => 'Gagal menyimpan data produk ke database.',
                'errors'      => ['database' => $e->getMessage()],
                'duration_ms' => $this->db->getLastQueryTimeMs(),
            ];
        }
    }

    public function update(int $id, string $namaProduk, mixed $harga, mixed $stok): array
    {
        // Pastikan data dengan ID tersebut tersedia
        if ($this->getById($id) === false) {
            return [
                'success'     => false,
                'message'     => 'Data produk tidak ditemukan.',
                'errors'      => ['id' => 'Data produk tidak ditemukan.'],
                'duration_ms' => $this->db->getLastQueryTimeMs(),
            ];
        }

        // Langkah 1: Sanitasi input
        $namaClean = $this->sanitize($namaProduk);

        // Langkah 2: Validasi input
        $errors = $this->validate($namaClean, $harga, $stok);
        if (!empty($errors)) {
            return [
                'success'     => false,
                'message'     => implode(' ', array_values($errors)),
                'errors'      => $errors,
                'duration_ms' => $this->db->getLastQueryTimeMs(),
            ];
        }

        $hargaInt = (int) trim((string) $harga);
        $stokInt = (int) trim((string) $stok);

        // Langkah 3: Eksekusi UPDATE menggunakan Prepared Statement
        try {
            $this->db->measureQuery(function () use ($id, $namaClean, $hargaInt, $stokInt): void {
                $sql = "UPDATE {$this->table} SET nama_produk = :nama_produk, harga = :harga, stok = :stok WHERE id_produk = :id";
                $stmt = $this->conn->prepare($sql);
                $stmt->bindValue(':nama_produk', $namaClean, PDO::PARAM_STR);
                $stmt->bindValue(':harga', $hargaInt, PDO::PARAM_INT);
                $stmt->bindValue(':stok', $stokInt, PDO::PARAM_INT);
                $stmt->bindValue(':id', $id, PDO::PARAM_INT);
                $stmt->execute();
            });

            return [
                'success'     => true,
                'message'     => 'Data produk berhasil diperbarui.',
                'errors'      => [],
                'duration_ms' => $this->db->getLastQueryTimeMs(),
            ];
        } catch (PDOException $e) {
            return [
                'success'     => false,
                'message'     => 'Gagal memperbarui data produk.',
                'errors'      => ['database' => $e->getMessage()],
                'duration_ms' => $this->db->getLastQueryTimeMs(),
            ];
        }
    }

    public function delete(int $id): array
    {
        if ($id <= 0 || $this->getById($id) === false) {
            return [
                'success'     => false,
                'message'     => 'Data produk tidak ditemukan atau ID tidak valid.',
                'duration_ms' => $this->db->getLastQueryTimeMs(),
            ];
        }

        try {
            $deletedRows = $this->db->measureQuery(function () use ($id): int {
                $sql = "DELETE FROM {$this->table} WHERE id_produk = :id";
                $stmt = $this->conn->prepare($sql);
                $stmt->bindValue(':id', $id, PDO::PARAM_INT);
                $stmt->execute();

                return $stmt->rowCount();
            });

            if ($deletedRows === 0) {
                return [
                    'success'     => false,
                    'message'     => 'Data produk tidak ditemukan.',
                    'duration_ms' => $this->db->getLastQueryTimeMs(),
                ];
            }

            return [
                'success'     => true,
                'message'     => 'Data produk berhasil dihapus.',
                'duration_ms' => $this->db->getLastQueryTimeMs(),
            ];
        } catch (PDOException $e) {
            return [
                'success'     => false,
                'message'     => 'Gagal menghapus data produk.',
                'duration_ms' => $this->db->getLastQueryTimeMs(),
            ];
        }
    }
}
