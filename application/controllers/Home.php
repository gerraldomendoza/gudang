<?php

class Home extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('AuthMiddleware');
        $this->load->model('DashboardAdmin_model');
        $this->authmiddleware->check_login();
    }

    public function index()
    {

        $data['pengadaan_barang'] = $this->DashboardAdmin_model->jumlah_pengadaan_barang();
        $data['pengeluaran_barang'] = $this->DashboardAdmin_model->jumlah_pengeluaran_barang();
        $data['total_aset'] = $this->DashboardAdmin_model->total_aset();
        $data['stok_barang'] = $this->DashboardAdmin_model->cek_stok_barang_sedikit();
        $this->load->view('admin/home', $data);
    }
}
