<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PelangganModel;
use CodeIgniter\HTTP\ResponseInterface;

class Pelanggan extends BaseController
{
    protected $pelanggan;
    public function __construct()
    {
        $this->pelanggan = new PelangganModel();
    }

    public function index()
    {
        $data['pelanggan'] = $this->pelanggan->findAll(); //findAll untuk mengambil semua data
        return view('pelanggan/index', $data);
    }

    public function new()
    {
        return view('pelanggan/create');
    }

     public function create()
    {
       $this->pelanggan->insert([
           'nama' => $this->request->getPost('nama'),
           'alamat' => $this->request->getPost('alamat'),
           'telepon' => $this->request->getPost('telepon'),
       ]);
       return redirect()->to('/pelanggan'); //setelah data disimpan, diarahkan ke halaman pelanggan
    }

    public function edit($id = null)
    {
        $data['pelanggan'] = $this->pelanggan->find($id);
       if (! $pelanggan = $this->pelanggan->find($id)) 
        {
            return redirect()->to('/pelanggan')->with('error', 'Pelanggan tidak ditemukan');
        }
        return view('pelanggan/edit', $data);
    }

    public function update($id = null)
    {
        $this->pelanggan->update($id, [
            'nama' => $this->request->getPost('nama'),
            'alamat' => $this->request->getPost('alamat'),
            'telepon' => $this->request->getPost('telepon'),
        ]);
        return redirect()->to('/pelanggan');
    }

    public function hapus($id = null)
    {
        $pelanggan = $this->pelanggan->find($id);
        if (empty($pelanggan)) {
            return redirect()->to('/pelanggan')->with('error', 'Pelanggan tidak ditemukan');
        }

        $this->pelanggan->delete($id);
        return redirect()->to('/pelanggan')->with('success', 'Pelanggan berhasil dihapus');
    }
}
