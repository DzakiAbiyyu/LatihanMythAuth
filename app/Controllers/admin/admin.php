<?php

namespace App\Controllers\admin;
use App\Controllers\BaseController;
use App\Models\homeModel;


class admin extends BaseController
{
    protected $homeModel;
    
    public function __construct()
    {
        $this->homeModel = new homeModel();
    }

    public function index()
    {
        $data = [
            'judul' => 'Admin Panel',
            'home' => $this->homeModel->findAll()
        ];

        // dd($data); 
        return view('admin/index', $data);
    }
    
    public function konten()
    {
        $data = [
            'judul' => 'Admin Panel',
            'home' => $this->homeModel->getHome()
        ];

        return view('admin/konten', $data);
    }
    
    // Tampilkan form update
    public function updateHome($id)
    {
        $home = $this->homeModel->find($id);
    
        if (!$home) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Data dengan ID $id tidak ditemukan");
        }
    
        return view('admin/updateHome', [
            'home' => $home
        ]);
    }

    public function prosesUpdate($id)
    {
        $validation = \Config\Services::validation();
        if (!$this->homeModel->find($id)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Data dengan ID $id tidak ditemukan");
        }
        if (!$this->validate([
            'headline' => [
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required'   => 'Judul wajib diisi.',
                    'min_length' => 'Judul minimal 3 karakter.'
                ]
            ],
            'deskripsi' => [
                'rules' => 'required|min_length[5]',
                'errors' => [
                    'required' => 'Deskripsi wajib diisi.',
                    'min_length' => 'Deskripsi minimal 5 karakter.'
                ]
            ],
            'Gambar' => [
                'rules' => 'is_image[Gambar]|mime_in[Gambar,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'is_image' => 'File harus berupa gambar.',
                    'mime_in'  => 'Gambar hanya boleh jpg/jpeg/png.'
                ]
            ]
            // 'headline' => 'required|min_length[3]',
            // 'deskripsi' => 'required',
            // 'Gambar' => 'is_image[Gambar]|mime_in[Gambar,image/jpg,image/jpeg,image/png]'
        ])) {
            // return redirect()->back()->withInput();
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }
    
        $fileGambar = $this->request->getFile('Gambar');
        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move(FCPATH . 'image/home/', $namaGambar);
            // hapus gambar lama jika ada
            $oldImage = FCPATH . 'image/home/' . $this->homeModel->find($id)['Gambar'];
            if (file_exists($oldImage)) {
                unlink($oldImage);
            }
            $this->homeModel->update($id, ['Gambar' => $namaGambar]);
        } else {
            $home = $this->homeModel->find($id);
            $namaGambar = $home['Gambar'];
        }
        
        // hapus foto
        // jika ada gambar yang diupload, hapus gambar lama
        // if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            // $oldImage = FCPATH . 'image/home/' . $this->homeModel->find($id)['Gambar'];
            // if (file_exists($oldImage)) {
                // unlink($oldImage);
            // }
        // }

        $data = [
            'headline' => $this->request->getPost('headline'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'Gambar' => $namaGambar
        ];
    
        if (!$this->homeModel->updateHome($id, $data)) {
            dd($this->homeModel->errors()); // tampilkan error jika update gagal
        }
    
        return redirect()->to('/konten')->with('success', 'Data berhasil diupdate!');
    }
}