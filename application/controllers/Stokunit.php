<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stokunit extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('AuthMiddleware');
        $this->load->model('pengeluaran_model');
        $this->load->model('barang_model');
        $this->load->model('stokunit_model');
        $this->authmiddleware->check_login(); 
    }

    public function list_stok_unit(){                     
        $data['pengadaan_report'] = $this->report_model->pengadaan_report();
        $this->load->view('admin/laporan/pengadaan_form', $data);
    }
    
     
}
