<?php

namespace App\Controllers;

use App\Models\homeModel;

class pages extends BaseController
{
    protected $homeModel;
    
    public function __construct()
    {
        $this->homeModel = new homeModel();
    }
    public function index()
    {
        $home = $this->homeModel->findAll();
        $data = [
            'judul' => 'Home',
            'home' => $home
        ];
        // dd($data);
        return view('pages/rumah', $data); 
    }
        public function shoping()
    {
        $data = [
            'judul' => 'Belanja'
        ];
        return view('pages/belanja' , $data);
    }
        public function contact()
    {
        $data = [
            'judul' => 'Kontak'
        ];
        return view('pages/kontak' , $data);
    }
    public function address()
    {
        $data = [
            'judul' => 'Alamat'
        ];
        return view('pages/alamat' , $data);
    }
    public function about()
    {
        $data = [
            'judul' => 'Tentang Kami'
        ];
        return view('pages/tentangKami' , $data);
    }

}