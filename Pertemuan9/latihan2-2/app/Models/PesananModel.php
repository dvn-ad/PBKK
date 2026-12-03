<?php

namespace App\Models;

use CodeIgniter\Model;

class PesananModel extends Model
{
    protected $table            = 'pesanan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['user_id', 'kode_invoice', 'nama_penerima', 'alamat', 'telepon', 'total', 'status'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = '';

    /**
     * Pesanan milik satu user.
     */
    public function milikUser(int $userId): array
    {
        return $this->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }

    /**
     * Detail pesanan berdasarkan kode invoice dan (opsional) user.
     */
    public function cariInvoice(string $kode, ?int $userId = null): ?array
    {
        $builder = $this->where('kode_invoice', $kode);

        if ($userId !== null) {
            $builder->where('user_id', $userId);
        }

        return $builder->first();
    }

    /**
     * Pesanan lengkap dengan nama pemesan (untuk admin).
     */
    public function semuaDenganUser(?string $status = null): array
    {
        $builder = $this->select('pesanan.*, users.name AS nama_user, users.email AS email_user')
            ->join('users', 'users.id = pesanan.user_id', 'left');

        if ($status !== null && $status !== '') {
            $builder->where('pesanan.status', $status);
        }

        return $builder->orderBy('pesanan.created_at', 'DESC')
            ->orderBy('pesanan.id', 'DESC')
            ->findAll();
    }

    public function denganUser(int $id): ?array
    {
        return $this->select('pesanan.*, users.name AS nama_user, users.email AS email_user')
            ->join('users', 'users.id = pesanan.user_id', 'left')
            ->where('pesanan.id', $id)
            ->first();
    }

    /**
     * Total pendapatan dari pesanan yang sudah dibayar/dikirim/selesai.
     */
    public function totalPendapatan(): float
    {
        $row = $this->selectSum('total', 'total')
            ->whereIn('status', ['dibayar', 'dikirim', 'selesai'])
            ->first();

        return (float) ($row['total'] ?? 0);
    }

    /**
     * Buat kode invoice unik: INV-YYYYMMDD-0001.
     */
    public function buatKodeInvoice(): string
    {
        $prefix = 'INV-' . date('Ymd') . '-';
        $row    = $this->select('kode_invoice')
            ->like('kode_invoice', $prefix, 'after')
            ->orderBy('kode_invoice', 'DESC')
            ->first();

        $nomor = 1;

        if ($row !== null) {
            $nomor = (int) substr($row['kode_invoice'], strlen($prefix)) + 1;
        }

        return $prefix . str_pad((string) $nomor, 4, '0', STR_PAD_LEFT);
    }
}
