<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilter implements FilterInterface
{
    /**
     * Pastikan pengguna yang login memiliki role admin.
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session()->get('user');

        if (! $user) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (($user['role'] ?? '') !== 'admin') {
            return redirect()->to('/')->with('error', 'Halaman tersebut hanya dapat diakses oleh administrator.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // tidak ada aksi setelah request
    }
}
