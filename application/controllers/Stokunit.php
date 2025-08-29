<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Stokunit extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('AuthMiddleware');
        $this->load->model('pengeluaran_model');
        $this->load->model('barang_model');
        $this->load->model('stokunit_model');
        $this->authmiddleware->check_login();
    }

    public function list_stok_unit()
    {
        $data['pengadaan_report'] = $this->report_model->pengadaan_report();
        $this->load->view('admin/laporan/pengadaan_form', $data);
    }

    public function getDataPermintaanStokUnit()
    {
        $list = $this->stokunit_model->getStokUnitDatatable();
        $data = [];
        $no = $_POST['start'];
        foreach ($list as $stok_unit) {
            $no++;
            $row = [];
            $row['no'] = $no;
            $row['kode_barang'] = $stok_unit->kode_barang;
            $row['nama_barang'] = $stok_unit->nama_barang;
            $row['stok_unit'] = $stok_unit->stok_unit;
            $data[] = $row;
        }

        $output = [
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->stokunit_model->countAllStokUnit(),
            "recordsFiltered" => $this->stokunit_model->countFilteredStokUnit(),
            "data" => $data,
        ];
        echo json_encode($output);
    }
}
