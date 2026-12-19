<?php
declare(strict_types=1);

/** Validasi mandiri agar aturan input dapat diuji tanpa koneksi database. */
final class Validasi
{
    public const PANJANG_MAKSIMAL = 100;
    public const ANGKA_MAKSIMAL = 2147483647;

    /** Mengambil input string/angka skalar dan membuang spasi luar. */
    public static function teks(mixed $nilai): string
    {
        return is_string($nilai) || is_int($nilai) ? trim((string) $nilai) : '';
    }

    /** Menolak nama kosong, terlalu panjang, tag HTML, UTF-8 rusak, dan karakter kontrol. */
    public static function nama(mixed $nilai, string $label): ?string
    {
        $nilai = self::teks($nilai);
        if ($nilai === '') return "$label wajib diisi.";
        if (preg_match('//u', $nilai) !== 1) return "$label berisi karakter yang tidak valid.";
        $panjang = preg_match_all('/./us', $nilai);
        if ($panjang === false || $panjang > self::PANJANG_MAKSIMAL) return "$label maksimal 100 karakter.";
        if (preg_match('/[<>\x00-\x1F\x7F]/u', $nilai)) return "$label berisi karakter yang tidak diperbolehkan.";
        return null;
    }

    /** Memastikan email memiliki format yang sah dan maksimal 100 karakter. */
    public static function email(mixed $nilai): ?string
    {
        $nilai = self::teks($nilai);
        if ($nilai === '') return 'Email wajib diisi.';
        if (strlen($nilai) > self::PANJANG_MAKSIMAL || !filter_var($nilai, FILTER_VALIDATE_EMAIL)) {
            return 'Format email tidak valid atau melebihi 100 karakter.';
        }
        return null;
    }

    /** Memastikan angka bulat nonnegatif tidak melampaui INT bertanda. */
    public static function angka(mixed $nilai, string $label): ?string
    {
        $nilai = self::teks($nilai);
        if ($nilai === '' || preg_match('/^[0-9]+$/D', $nilai) !== 1) {
            return "$label harus berupa bilangan bulat minimal 0.";
        }
        $normal = ltrim($nilai, '0');
        if ($normal === '') $normal = '0';
        $batas = (string) self::ANGKA_MAKSIMAL;
        if (strlen($normal) > strlen($batas) || (strlen($normal) === strlen($batas) && strcmp($normal, $batas) > 0)) {
            return "$label maksimal 2.147.483.647.";
        }
        return null;
    }

    /** ID harus berupa integer positif yang berada pada rentang tipe INT database. */
    public static function id(mixed $nilai): ?int
    {
        if (self::angka($nilai, 'ID') !== null) return null;
        $id = (int) self::teks($nilai);
        return $id > 0 ? $id : null;
    }
}
