<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;


class Barang extends BaseController
{
    protected $barang;
    public function __construct()
    {
        $this->barang = new BarangModel();
    }

    public function index()
    {
        $data['barang'] = $this->barang->findAll(); //findAll untuk mengambil semua data
        return view('barang/index', $data);
    }

    public function new()
    {
        return view('barang/create');
    }

     public function create()
    {
       $this->barang->insert([
           'nama_barang' => $this->request->getPost('nama_barang'),
           'harga' => $this->request->getPost('harga'),
           'stok' => $this->request->getPost('stok'),
       ]);
       return redirect()->to('/barang'); //setelah data disimpan, diarahkan ke halaman barang
    }

    public function edit($id = null)
    {
        $data['barang'] = $this->barang->find($id);
       if (! $barang = $this->barang->find($id)) 
        {
            return redirect()->to('/barang')->with('error', 'Barang tidak ditemukan');
        }
        return view('barang/edit', $data);
    }

    public function update($id = null)
    {
        $this->barang->update($id, [
            'nama_barang' => $this->request->getPost('nama_barang'),
            'harga' => $this->request->getPost('harga'),
            'stok' => $this->request->getPost('stok'),
        ]);
        return redirect()->to('/barang');
    }

    public function hapus($id = null)
    {
        $barang = $this->barang->find($id);
        if (empty($barang)) {
            return redirect()->to('/barang')->with('error', 'Barang tidak ditemukan');
        }

        $this->barang->delete($id);
        return redirect()->to('/barang')->with('success', 'Barang berhasil dihapus');
    }
}
