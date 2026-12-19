<?php
declare(strict_types=1);

/** Abstraksi: kontrak CRUD bersama untuk semua model. */
abstract class Model
{
    protected mysqli $koneksi;
    private float $durasiTerakhir = 0.0;

    public function __construct(Database $database)
    {
        $this->koneksi = $database->getKoneksi();
    }

    abstract public function ambilSemua(): array;
    abstract public function ambilSatu(int $id): ?array;
    abstract public function tambah(array $data): void;
    abstract public function ubah(int $id, array $data): void;
    abstract public function hapus(int $id): bool;
    abstract public function validasi(array $data): ?string;

    /** Seluruh SELECT/INSERT/UPDATE/DELETE wajib lewat prepared statement ini. */
    protected function jalankan(string $sql, string $tipe = '', array $nilai = []): mysqli_stmt
    {
        $awal = microtime(true);
        $stmt = $this->koneksi->prepare($sql);
        try {
            if ($tipe !== '') $stmt->bind_param($tipe, ...$nilai);
            $stmt->execute();
            $this->durasiTerakhir = (microtime(true) - $awal) * 1000;
            if (getenv('SIMASET_PROFILE') === '1') {
                error_log(sprintf('SIMASET query: %.3f ms', $this->durasiTerakhir));
            }
            return $stmt;
        } catch (Throwable $e) {
            $stmt->close();
            throw $e;
        }
    }

    /** Waktu prepare dan execute query terakhir, dalam milidetik. */
    public function durasiTerakhirMs(): float
    {
        return $this->durasiTerakhir;
    }

    /** Membaca seluruh hasil prepared SELECT, lalu melepas statement. */
    protected function semua(mysqli_stmt $stmt): array
    {
        try {
            $hasil = $stmt->get_result();
            return $hasil->fetch_all(MYSQLI_ASSOC);
        } finally {
            $stmt->close();
        }
    }

    /** Membaca satu baris; null berarti data tidak ditemukan. */
    protected function satu(mysqli_stmt $stmt): ?array
    {
        try {
            $hasil = $stmt->get_result();
            return $hasil->fetch_assoc() ?: null;
        } finally {
            $stmt->close();
        }
    }
}
