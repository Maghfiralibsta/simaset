<?php
declare(strict_types=1);

/** Pewarisan dan polimorfisme: implementasi CRUD khusus tabel pengguna. */
final class Pengguna extends Model
{
    public function ambilSemua(): array
    {
        return $this->semua($this->jalankan('SELECT u.id_pengguna, u.nama, u.email, COUNT(p.id_produk) AS jumlah_produk FROM pengguna u LEFT JOIN produk p ON p.id_pengguna = u.id_pengguna GROUP BY u.id_pengguna, u.nama, u.email ORDER BY u.id_pengguna DESC'));
    }

    public function ambilSatu(int $id): ?array
    {
        return $this->satu($this->jalankan('SELECT id_pengguna, nama, email FROM pengguna WHERE id_pengguna = ?', 'i', [$id]));
    }

    /** Memeriksa email unik; saat edit, ID pengguna sendiri dikecualikan. */
    public function emailTerpakai(string $email, int $kecualiId = 0): bool
    {
        return $this->satu($this->jalankan('SELECT id_pengguna FROM pengguna WHERE email = ? AND id_pengguna <> ? LIMIT 1', 'si', [$email, $kecualiId])) !== null;
    }

    public function tambah(array $data): void
    {
        if ($pesan = $this->validasi($data)) throw new InvalidArgumentException($pesan);
        $stmt = $this->jalankan('INSERT INTO pengguna (nama, email) VALUES (?, ?)', 'ss',
            [Validasi::teks($data['nama']), Validasi::teks($data['email'])]);
        $stmt->close();
    }

    public function ubah(int $id, array $data): void
    {
        if ($pesan = $this->validasi($data)) throw new InvalidArgumentException($pesan);
        $stmt = $this->jalankan('UPDATE pengguna SET nama = ?, email = ? WHERE id_pengguna = ?', 'ssi',
            [Validasi::teks($data['nama']), Validasi::teks($data['email']), $id]);
        $stmt->close();
    }

    public function hapus(int $id): bool
    {
        $stmt = $this->jalankan('DELETE FROM pengguna WHERE id_pengguna = ?', 'i', [$id]);
        $berhasil = $stmt->affected_rows > 0;
        $stmt->close();
        return $berhasil;
    }

    public function validasi(array $data): ?string
    {
        return Validasi::nama($data['nama'] ?? '', 'Nama')
            ?? Validasi::email($data['email'] ?? '');
    }
}
