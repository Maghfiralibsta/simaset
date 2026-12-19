<?php
declare(strict_types=1);

/** Pewarisan dan polimorfisme: implementasi CRUD khusus tabel produk. */
final class Produk extends Model
{
    public function ambilSemua(): array
    {
        return $this->semua($this->jalankan('SELECT p.id_produk, p.nama_produk, p.harga, p.stok, p.id_pengguna, u.nama AS nama_pengguna FROM produk p INNER JOIN pengguna u ON u.id_pengguna = p.id_pengguna ORDER BY p.id_produk DESC'));
    }

    public function ambilSatu(int $id): ?array
    {
        return $this->satu($this->jalankan('SELECT id_produk, nama_produk, harga, stok, id_pengguna FROM produk WHERE id_produk = ?', 'i', [$id]));
    }

    public function tambah(array $data): void
    {
        if ($pesan = $this->validasi($data)) throw new InvalidArgumentException($pesan);
        $this->pastikanPenggunaAda((int) Validasi::teks($data['id_pengguna']));
        $stmt = $this->jalankan('INSERT INTO produk (nama_produk, harga, stok, id_pengguna) VALUES (?, ?, ?, ?)', 'siii',
            [Validasi::teks($data['nama_produk']), (int) Validasi::teks($data['harga']), (int) Validasi::teks($data['stok']), (int) Validasi::teks($data['id_pengguna'])]);
        $stmt->close();
    }

    public function ubah(int $id, array $data): void
    {
        if ($pesan = $this->validasi($data)) throw new InvalidArgumentException($pesan);
        $this->pastikanPenggunaAda((int) Validasi::teks($data['id_pengguna']));
        $stmt = $this->jalankan('UPDATE produk SET nama_produk = ?, harga = ?, stok = ?, id_pengguna = ? WHERE id_produk = ?', 'siiii',
            [Validasi::teks($data['nama_produk']), (int) Validasi::teks($data['harga']), (int) Validasi::teks($data['stok']), (int) Validasi::teks($data['id_pengguna']), $id]);
        $stmt->close();
    }

    public function hapus(int $id): bool
    {
        $stmt = $this->jalankan('DELETE FROM produk WHERE id_produk = ?', 'i', [$id]);
        $berhasil = $stmt->affected_rows > 0;
        $stmt->close();
        return $berhasil;
    }

    public function validasi(array $data): ?string
    {
        return Validasi::nama($data['nama_produk'] ?? '', 'Nama produk')
            ?? $this->validasiAngka('Harga', $data['harga'] ?? '')
            ?? $this->validasiAngka('Stok', $data['stok'] ?? '')
            ?? (Validasi::id($data['id_pengguna'] ?? null) === null ? 'Pilih pengguna yang mendaftarkan produk.' : null);
    }

    /** Validasi relasi; FK tetap menjamin integritas jika pengguna dihapus secara bersamaan. */
    private function pastikanPenggunaAda(int $id): void
    {
        $pengguna = $this->satu($this->jalankan('SELECT id_pengguna FROM pengguna WHERE id_pengguna = ?', 'i', [$id]));
        if ($pengguna === null) throw new InvalidArgumentException('Pengguna tidak ditemukan. Pilih pengguna yang masih terdaftar.');
    }

    /** Harga dan stok menggunakan batas integer nonnegatif yang sama. */
    private function validasiAngka(string $label, mixed $nilai): ?string
    {
        return Validasi::angka($nilai, $label);
    }
}
