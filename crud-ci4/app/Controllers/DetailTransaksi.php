<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\TransaksiModel;
use App\Models\DetailTransaksiModel;
use App\Models\BarangModel;

class DetailTransaksi extends BaseController
{
    
    protected $detailModel;
    protected $barangModel;
    protected $transaksiModel;

    public function __construct()
    {
        $this->detailModel = new DetailTransaksiModel();
        $this->transaksiModel = new TransaksiModel();   
        $this->barangModel = new BarangModel();
    }

    /**
     * Menampilkan detail berdasarkan transaksi
     */
    public function index($transaksi_id)
    {
        // ambil header transaksi + nama pelanggan
        $transaksi = $this->transaksiModel
            ->select('transaksi.*, pelanggan.nama')
            ->join('pelanggan', 'pelanggan.id = transaksi.pelanggan_id')
            ->find($transaksi_id);

        // ambil detail transaksi + barang
        $detail = $this->detailModel
            ->select('detail_transaksi.*, barang.nama_barang, barang.harga')
            ->join('barang', 'barang.id = detail_transaksi.barang_id')
            ->where('transaksi_id', $transaksi_id)
            ->findAll();

        // ambil semua barang (dropdown)
        $barang = $this->barangModel->findAll();

        
        $data = [
            'transaksi' => $transaksi,  // header transaksi
            'detail'    => $detail,     // detail_transaksi join barang
            'barang'    => $barang      // semua data barang untuk dropdown
        ];

        return view('detail_transaksi/index', $data);
    }

    /**
     * Menyimpan detail transaksi
     */
    public function store()
    {
        $barang_id    = $this->request->getPost('barang_id');
        $jumlah       = $this->request->getPost('jumlah');
        $transaksi_id = $this->request->getPost('transaksi_id');

        // Ambil harga barang
        $barang = $this->barangModel->find($barang_id);

        $subtotal = $barang['harga'] * $jumlah;

        $this->detailModel->insert([
            'transaksi_id' => $transaksi_id,
            'barang_id'    => $barang_id,
            'jumlah'       => $jumlah,
            'subtotal'     => $subtotal
        ]);

        $this->updateTotal($transaksi_id);


        return redirect()->back()->with('success', 'Detail transaksi berhasil ditambahkan');
    }

    /**
     * Hapus detail transaksi
     */
    public function delete($id)
    {
        // ambil detail dulu
        $detail = $this->detailModel->find($id);

        $transaksi_id = $detail['transaksi_id'];

        // hapus detail
        $this->detailModel->delete($id);

        // update total transaksi
        $this->updateTotal($transaksi_id);

        return redirect()->back()->with('success', 'Detail transaksi dihapus');
    }

    private function updateTotal($transaksi_id)
    {
        $total = (int) ($this->detailModel
                    ->where('transaksi_id', $transaksi_id)
                    ->selectSum('subtotal')
                    ->first()['subtotal'] ?? 0);

        $this->transaksiModel->update($transaksi_id, [
            'total' => $total ?? 0
        ]);
    }
    
}
