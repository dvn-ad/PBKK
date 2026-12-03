<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController
 *
 * Menyediakan helper umum untuk seluruh controller aplikasi SIAKAD.
 */
abstract class BaseController extends Controller
{
    protected $request;
    protected $helpers = ['url', 'form', 'security', 'akademik'];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    /**
     * Data user yang sedang login (dari session).
     */
    protected function user(): ?array
    {
        return session()->get('user');
    }

    protected function role(): string
    {
        return $this->user()['role'] ?? '';
    }

    protected function isAdmin(): bool
    {
        return $this->role() === 'admin';
    }

    protected function isDosen(): bool
    {
        return $this->role() === 'dosen';
    }

    protected function isMahasiswa(): bool
    {
        return $this->role() === 'mahasiswa';
    }

    /**
     * Redirect kembali dengan daftar error validasi.
     */
    protected function backWithErrors(array $errors)
    {
        return redirect()->back()->withInput()->with('errors', $errors);
    }

    /**
     * Ambil satu record atau tampilkan 404.
     */
    protected function findOrFail($model, $id): array
    {
        $row = $model->find($id);

        if ($row === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data tidak ditemukan.');
        }

        return $row;
    }

    /**
     * Response 403 untuk akses yang tidak diizinkan.
     */
    protected function forbidden(): \CodeIgniter\HTTP\ResponseInterface
    {
        return service('response')
            ->setStatusCode(403)
            ->setBody(view('errors/403', ['title' => 'Akses Ditolak']));
    }
}
