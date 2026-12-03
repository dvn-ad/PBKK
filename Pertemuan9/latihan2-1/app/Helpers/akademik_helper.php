<?php

/**
 * Helper akademik: konversi nilai angka menjadi huruf/bobot
 * serta perhitungan IPS dan IPK.
 */

if (! function_exists('nilai_huruf')) {
    /**
     * Konversi nilai angka (0-100) menjadi nilai huruf.
     */
    function nilai_huruf($angka): string
    {
        $angka = (float) $angka;

        if ($angka >= 85) {
            return 'A';
        }
        if ($angka >= 80) {
            return 'AB';
        }
        if ($angka >= 75) {
            return 'B';
        }
        if ($angka >= 70) {
            return 'BC';
        }
        if ($angka >= 65) {
            return 'C';
        }
        if ($angka >= 55) {
            return 'D';
        }

        return 'E';
    }
}

if (! function_exists('nilai_bobot')) {
    /**
     * Bobot nilai huruf sesuai pedoman akademik.
     */
    function nilai_bobot(string $huruf): float
    {
        return match (strtoupper($huruf)) {
            'A'  => 4.0,
            'AB' => 3.5,
            'B'  => 3.0,
            'BC' => 2.5,
            'C'  => 2.0,
            'D'  => 1.0,
            default => 0.0,
        };
    }
}

if (! function_exists('hitung_ips')) {
    /**
     * Hitung total SKS, mutu, dan IPS dari sekumpulan baris.
     * Hanya baris yang sudah memiliki bobot nilai yang dihitung.
     *
     * @param array<int, array<string, mixed>> $rows
     * @return array{sks:int, sks_bernilai:int, mutu:float, ips:float}
     */
    function hitung_ips(array $rows): array
    {
        $sks        = 0;
        $sksNilai   = 0;
        $mutu       = 0.0;

        foreach ($rows as $row) {
            $sksBaris = (int) ($row['sks'] ?? 0);
            $sks += $sksBaris;

            if (isset($row['bobot']) && $row['bobot'] !== null && $row['bobot'] !== '') {
                $sksNilai += $sksBaris;
                $mutu += $sksBaris * (float) $row['bobot'];
            }
        }

        return [
            'sks'          => $sks,
            'sks_bernilai' => $sksNilai,
            'mutu'         => $mutu,
            'ips'          => $sksNilai > 0 ? round($mutu / $sksNilai, 2) : 0.0,
        ];
    }
}

if (! function_exists('label_role')) {
    function label_role(string $role): string
    {
        return match ($role) {
            'admin'     => 'Administrator',
            'dosen'     => 'Dosen',
            'mahasiswa' => 'Mahasiswa',
            default     => ucfirst($role),
        };
    }
}
