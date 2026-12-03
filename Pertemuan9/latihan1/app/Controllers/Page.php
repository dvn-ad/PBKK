<?php

namespace App\Controllers;

use App\Models\PesanModel;

class Page extends BaseController
{
    public function about(): string
    {
        return view('about', ['title' => 'Tentang Aplikasi']);
    }

    public function contact(): string
    {
        return view('contact', ['title' => 'Hubungi Kami']);
    }

    public function contactSend()
    {
        $rules = [
            'nama'   => 'required|min_length[3]',
            'email'  => 'required|valid_email',
            'subjek' => 'required|min_length[3]',
            'pesan'  => 'required|min_length[5]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new PesanModel())->save([
            'nama'   => $this->request->getPost('nama'),
            'email'  => $this->request->getPost('email'),
            'subjek' => $this->request->getPost('subjek'),
            'pesan'  => $this->request->getPost('pesan'),
        ]);

        return redirect()->to('/contact')->with('success', 'Pesan berhasil dikirim. Terima kasih!');
    }
}
