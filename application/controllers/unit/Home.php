<?php

class Home extends CI_Controller
{
        public function __construct()
        {
                parent::__construct();
                $this->load->library('session');
                $this->load->model('DashboardUnit_model');
                $this->load->library('AuthMiddleware');
                $this->authmiddleware->check_login();
        }

        public function index()
        {
                $id_unit = $this->session->userdata('id_unit');
                $data['dashboard_unit'] = $this->DashboardUnit_model->data_barang_unit($id_unit);
                $this->load->view('unit/home', $data);
        }
}
