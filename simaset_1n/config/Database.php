<?php
declare(strict_types=1);

/** Enkapsulasi konfigurasi sekaligus pembukaan koneksi MySQL/MariaDB. */
final class Database
{
    private string $host;
    private string $user;
    private string $pass;
    private string $namaDb;
    private mysqli $koneksi;

    public function __construct()
    {
        $this->host = getenv('DB_HOST') ?: '127.0.0.1';
        $this->user = getenv('DB_USER') ?: 'root';
        $password = getenv('DB_PASS');
        $this->pass = $password !== false ? $password : '';
        $this->namaDb = getenv('DB_NAME') ?: 'db_simaset_1n';
        $port = (int) (getenv('DB_PORT') ?: 3306);

        // Mode exception memudahkan penanganan kesalahan tanpa menampilkan detail SQL ke pengguna.
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->koneksi = new mysqli($this->host, $this->user, $this->pass, $this->namaDb, $port);
        $this->koneksi->set_charset('utf8mb4');
    }

    /** Memberikan akses ke koneksi yang telah dibuka. */
    public function getKoneksi(): mysqli
    {
        return $this->koneksi;
    }
}
