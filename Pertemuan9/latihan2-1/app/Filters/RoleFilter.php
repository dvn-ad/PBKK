<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Membatasi akses route berdasarkan role user.
 * Contoh pemakaian pada route: ['filter' => 'role:admin'].
 */
class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session()->get('user');

        if (! $user) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $roles = is_array($arguments) ? $arguments : explode(',', (string) $arguments);

        if (! in_array($user['role'], $roles, true)) {
            helper('akademik');

            return service('response')
                ->setStatusCode(403)
                ->setBody(view('errors/403', ['title' => 'Akses Ditolak']));
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // tidak ada aksi setelah request
    }
}
