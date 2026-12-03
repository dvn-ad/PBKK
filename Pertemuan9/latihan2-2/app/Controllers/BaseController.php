<?php

namespace App\Controllers;

use App\Models\KeranjangModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController menyediakan helper, data bersama, dan utilitas
 * yang dipakai oleh seluruh controller aplikasi Toko Online.
 */
abstract class BaseController extends Controller
{
    /**
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    protected $helpers = ['url', 'form', 'security', 'toko'];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    /**
     * Render view dengan data bersama (jumlah keranjang, dsb).
     */
    protected function render(string $view, array $data = []): string
    {
        $data['cartCount'] = $this->jumlahKeranjang();
        $data['currentUser'] = session()->get('user');

        return view($view, $data);
    }

    protected function jumlahKeranjang(): int
    {
        $user = session()->get('user');

        if (! $user) {
            return 0;
        }

        return (new KeranjangModel())->totalQty((int) $user['id']);
    }

    /**
     * Ambil data user yang sedang login dari database.
     */
    protected function userLogin(): ?array
    {
        $user = session()->get('user');

        if (! $user) {
            return null;
        }

        return (new \App\Models\UserModel())->find((int) $user['id']);
    }

    /**
     * Redirect kembali dengan pesan error validasi.
     */
    protected function kembaliDenganError(string $pesan)
    {
        return redirect()->back()->withInput()->with('error', $pesan);
    }

    /**
     * Buat slug unik untuk tabel tertentu.
     */
    protected function slugUnik(string $tabel, string $teks, ?int $abaikanId = null): string
    {
        $db     = \Config\Database::connect();
        $dasar  = url_title($teks, '-', true);
        $dasar  = $dasar !== '' ? $dasar : 'item';
        $slug   = $dasar;
        $nomor  = 2;

        while (true) {
            $builder = $db->table($tabel)->where('slug', $slug);

            if ($abaikanId !== null) {
                $builder->where('id !=', $abaikanId);
            }

            if ($builder->countAllResults() === 0) {
                break;
            }

            $slug = $dasar . '-' . $nomor;
            $nomor++;
        }

        return $slug;
    }

    /**
     * Hapus file gambar produk lama dengan aman.
     */
    protected function hapusGambarProduk(?string $nama): void
    {
        if (empty($nama)) {
            return;
        }

        $path = FCPATH . 'uploads/produk/' . basename($nama);

        if (is_file($path)) {
            @unlink($path);
        }
    }
}
