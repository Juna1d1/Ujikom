<?php

class Database
{
    private string $host;
    private string $dbName;
    private string $username;
    private string $password;
    private string $charset = 'utf8mb4';
    private ?PDO $conn = null;
    private float $lastQueryTimeMs = 0.0;

    public function __construct(
        string $host = 'localhost',
        string $dbName = 'simaset_db',
        string $username = 'root',
        string $password = ''
    ) {
        $this->host = $host;
        $this->dbName = $dbName;
        $this->username = $username;
        $this->password = $password;
    }

    public function getConnection(): PDO
    {
        // Kembalikan koneksi yang sudah ada jika sebelumnya sudah berhasil dibuat
        if ($this->conn instanceof PDO) {
            return $this->conn;
        }

        // Susun Data Source Name (DSN) untuk MariaDB/MySQL
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            $this->host,
            $this->dbName,
            $this->charset
        );

        // Konfigurasi atribut keamanan dan perilaku PDO
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Koneksi basis data gagal: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }

        return $this->conn;
    }

    public function measureQuery(callable $callback): mixed
    {
        // Catat waktu mulai dengan presisi mikrodetik
        $start = microtime(true);

        try {
            return $callback();
        } finally {
            // Hitung durasi dalam milidetik setelah query selesai/gagal
            $this->lastQueryTimeMs = round((microtime(true) - $start) * 1000, 3);
        }
    }

    public function getLastQueryTimeMs(): float
    {
        return $this->lastQueryTimeMs;
    }
}
