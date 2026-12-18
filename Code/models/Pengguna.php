<?php

class Pengguna
{
    private Database $db;
    private PDO $conn;
    private string $table = 'pengguna';

    public function __construct(Database $db)
    {
        $this->db = $db;
        $this->conn = $db->getConnection();
    }

    public function sanitize(string $value): string
    {
        // Hapus null byte yang berpotensi merusak string
        $cleaned = str_replace("\0", '', $value);

        // Pangkas spasi di awal dan akhir string
        return trim($cleaned);
    }

    public function validate(string $nama, string $email, ?int $excludeId = null): array
    {
        $errors = [];

        // Validasi nama wajib diisi dan tidak melebihi panjang kolom (100 karakter)
        if ($nama === '') {
            $errors['nama'] = 'Nama pengguna wajib diisi.';
        } elseif (mb_strlen($nama, 'UTF-8') > 100) {
            $errors['nama'] = 'Nama pengguna maksimal 100 karakter.';
        }

        // Validasi email wajib diisi, format valid (termasuk domain TLD), dan maks 100 karakter
        if ($email === '') {
            $errors['email'] = 'Email pengguna wajib diisi.';
        } elseif (mb_strlen($email, 'UTF-8') > 100) {
            $errors['email'] = 'Email maksimal 100 karakter.';
        } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'Format email tidak valid (contoh: nama@domain.ac.id).';
        } elseif ($this->emailExists($email, $excludeId)) {
            $errors['email'] = 'Email sudah terdaftar. Gunakan email lain.';
        }

        return $errors;
    }

    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        return $this->db->measureQuery(function () use ($email, $excludeId): bool {
            if ($excludeId !== null) {
                $sql = "SELECT COUNT(*) FROM {$this->table} WHERE email = :email AND id_pengguna != :id";
                $stmt = $this->conn->prepare($sql);
                $stmt->bindValue(':email', $email, PDO::PARAM_STR);
                $stmt->bindValue(':id', $excludeId, PDO::PARAM_INT);
            } else {
                $sql = "SELECT COUNT(*) FROM {$this->table} WHERE email = :email";
                $stmt = $this->conn->prepare($sql);
                $stmt->bindValue(':email', $email, PDO::PARAM_STR);
            }

            $stmt->execute();
            return (int) $stmt->fetchColumn() > 0;
        });
    }

    public function getAll(): array
    {
        return $this->db->measureQuery(function (): array {
            $sql = "SELECT id_pengguna, nama, email FROM {$this->table} ORDER BY id_pengguna ASC";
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
            $sql = "SELECT id_pengguna, nama, email FROM {$this->table} WHERE id_pengguna = :id LIMIT 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetch();
        });
    }

    public function create(string $nama, string $email): array
    {
        // Langkah 1: Sanitasi seluruh input
        $namaClean = $this->sanitize($nama);
        $emailClean = $this->sanitize($email);

        // Langkah 2: Validasi seluruh input
        $errors = $this->validate($namaClean, $emailClean);
        if (!empty($errors)) {
            return [
                'success'     => false,
                'message'     => implode(' ', array_values($errors)),
                'errors'      => $errors,
                'duration_ms' => $this->db->getLastQueryTimeMs(),
            ];
        }

        // Langkah 3: Eksekusi INSERT menggunakan Prepared Statement
        try {
            $newId = $this->db->measureQuery(function () use ($namaClean, $emailClean): int {
                $sql = "INSERT INTO {$this->table} (nama, email) VALUES (:nama, :email)";
                $stmt = $this->conn->prepare($sql);
                $stmt->bindValue(':nama', $namaClean, PDO::PARAM_STR);
                $stmt->bindValue(':email', $emailClean, PDO::PARAM_STR);
                $stmt->execute();

                return (int) $this->conn->lastInsertId();
            });

            return [
                'success'     => true,
                'message'     => 'Data pengguna berhasil ditambahkan.',
                'id'          => $newId,
                'errors'      => [],
                'duration_ms' => $this->db->getLastQueryTimeMs(),
            ];
        } catch (PDOException $e) {
            return [
                'success'     => false,
                'message'     => 'Gagal menyimpan data pengguna ke database.',
                'errors'      => ['database' => $e->getMessage()],
                'duration_ms' => $this->db->getLastQueryTimeMs(),
            ];
        }
    }

    public function update(int $id, string $nama, string $email): array
    {
        // Pastikan data dengan ID tersebut benar-benar ada
        if ($this->getById($id) === false) {
            return [
                'success'     => false,
                'message'     => 'Data pengguna tidak ditemukan.',
                'errors'      => ['id' => 'Data pengguna tidak ditemukan.'],
                'duration_ms' => $this->db->getLastQueryTimeMs(),
            ];
        }

        // Langkah 1: Sanitasi input
        $namaClean = $this->sanitize($nama);
        $emailClean = $this->sanitize($email);

        // Langkah 2: Validasi input dengan mengecualikan ID saat ini untuk cek email unik
        $errors = $this->validate($namaClean, $emailClean, $id);
        if (!empty($errors)) {
            return [
                'success'     => false,
                'message'     => implode(' ', array_values($errors)),
                'errors'      => $errors,
                'duration_ms' => $this->db->getLastQueryTimeMs(),
            ];
        }

        // Langkah 3: Eksekusi UPDATE menggunakan Prepared Statement
        try {
            $this->db->measureQuery(function () use ($id, $namaClean, $emailClean): void {
                $sql = "UPDATE {$this->table} SET nama = :nama, email = :email WHERE id_pengguna = :id";
                $stmt = $this->conn->prepare($sql);
                $stmt->bindValue(':nama', $namaClean, PDO::PARAM_STR);
                $stmt->bindValue(':email', $emailClean, PDO::PARAM_STR);
                $stmt->bindValue(':id', $id, PDO::PARAM_INT);
                $stmt->execute();
            });

            return [
                'success'     => true,
                'message'     => 'Data pengguna berhasil diperbarui.',
                'errors'      => [],
                'duration_ms' => $this->db->getLastQueryTimeMs(),
            ];
        } catch (PDOException $e) {
            return [
                'success'     => false,
                'message'     => 'Gagal memperbarui data pengguna.',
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
                'message'     => 'Data pengguna tidak ditemukan atau ID tidak valid.',
                'duration_ms' => $this->db->getLastQueryTimeMs(),
            ];
        }

        try {
            $deletedRows = $this->db->measureQuery(function () use ($id): int {
                $sql = "DELETE FROM {$this->table} WHERE id_pengguna = :id";
                $stmt = $this->conn->prepare($sql);
                $stmt->bindValue(':id', $id, PDO::PARAM_INT);
                $stmt->execute();

                return $stmt->rowCount();
            });

            if ($deletedRows === 0) {
                return [
                    'success'     => false,
                    'message'     => 'Data pengguna tidak ditemukan.',
                    'duration_ms' => $this->db->getLastQueryTimeMs(),
                ];
            }

            return [
                'success'     => true,
                'message'     => 'Data pengguna berhasil dihapus.',
                'duration_ms' => $this->db->getLastQueryTimeMs(),
            ];
        } catch (PDOException $e) {
            return [
                'success'     => false,
                'message'     => 'Gagal menghapus data pengguna.',
                'duration_ms' => $this->db->getLastQueryTimeMs(),
            ];
        }
    }
}
