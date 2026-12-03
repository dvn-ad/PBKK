<?php

if (! function_exists('rupiah')) {
    /**
     * Format angka menjadi mata uang Rupiah.
     */
    function rupiah($angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('status_label')) {
    /**
     * Label status pesanan dalam Bahasa Indonesia.
     */
    function status_label(string $status): string
    {
        return [
            'pending' => 'Menunggu Pembayaran',
            'dibayar' => 'Sudah Dibayar',
            'dikirim' => 'Dikirim',
            'selesai' => 'Selesai',
        ][$status] ?? ucfirst($status);
    }
}

if (! function_exists('status_class')) {
    /**
     * Kelas badge Bootstrap untuk status pesanan.
     */
    function status_class(string $status): string
    {
        return [
            'pending' => 'text-bg-warning',
            'dibayar' => 'text-bg-info',
            'dikirim' => 'text-bg-primary',
            'selesai' => 'text-bg-success',
        ][$status] ?? 'text-bg-secondary';
    }
}

if (! function_exists('status_badge')) {
    /**
     * Render badge status pesanan.
     */
    function status_badge(string $status): string
    {
        return '<span class="badge ' . status_class($status) . '">' . esc(status_label($status)) . '</span>';
    }
}

if (! function_exists('tanggal_indo')) {
    /**
     * Format tanggal menjadi "03 Des 2026 14:05".
     */
    function tanggal_indo(?string $datetime, bool $withTime = true): string
    {
        if (empty($datetime)) {
            return '-';
        }

        $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $ts    = strtotime($datetime);

        $hasil = date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);

        return $withTime ? $hasil . ' ' . date('H:i', $ts) : $hasil;
    }
}

if (! function_exists('potong_teks')) {
    /**
     * Potong teks panjang agar rapi di kartu produk.
     */
    function potong_teks(?string $teks, int $panjang = 96): string
    {
        $teks = trim((string) $teks);

        if (mb_strlen($teks) <= $panjang) {
            return $teks;
        }

        return rtrim(mb_substr($teks, 0, $panjang)) . '…';
    }
}

if (! function_exists('gambar_produk')) {
    /**
     * URL gambar produk dengan fallback placeholder.
     */
    function gambar_produk(?string $gambar): string
    {
        if (! empty($gambar) && is_file(FCPATH . 'uploads/produk/' . basename($gambar))) {
            return base_url('uploads/produk/' . rawurlencode(basename($gambar)));
        }

        return base_url('assets/placeholder.svg');
    }
}
