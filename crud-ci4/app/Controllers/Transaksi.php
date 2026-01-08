<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;
use CodeIgniter\HTTP\ResponseInterface;

class Transaksi extends BaseController
{
    protected $transaksi;
    
    public function __construct()
    {
        $this->transaksi = new TransaksiModel();
    }

    public function index()
    {
        $data['transaksi'] = $this->transaksi->findAll(); //findAll untuk mengambil semua data
        return view('transaksi/index', $data);
    }

    public function new()
    {
        return view('transaksi/create');
    }

     public function create()
    {
       $this->transaksi->insert([
           'pelanggan_id' => $this->request->getPost('pelanggan_id'),
           'tanggal' => $this->request->getPost('tanggal'),
           'total' => $this->request->getPost('total'),
       ]);
       return redirect()->to('/transaksi'); //setelah data disimpan, diarahkan ke halaman transaksi
    }

    public function edit($id = null)
    {
        $data['transaksi'] = $this->transaksi->find($id);
       if (! $transaksi = $this->transaksi->find($id)) 
        {
            return redirect()->to('/transaksi')->with('error', 'Transaksi tidak ditemukan');
        }
        return view('transaksi/edit', $data);
    }

    public function update($id = null)
    {
        $this->transaksi->update($id, [
            'pelanggan_id' => $this->request->getPost('pelanggan_id'),
            'tanggal' => $this->request->getPost('tanggal'),
            'total' => $this->request->getPost('total'),
        ]);
        return redirect()->to('/transaksi');
    }

    public function hapus($id = null)
    {
        $transaksi = $this->transaksi->find($id);
        if (empty($transaksi)) {
            return redirect()->to('/transaksi')->with('error', 'Transaksi tidak ditemukan');
        }

        $this->transaksi->delete($id);
        return redirect()->to('/transaksi')->with('success', 'Transaksi berhasil dihapus');
    }
    
}
