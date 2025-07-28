<?php

class Home extends CI_Controller {
    public function __construct()
    {
	parent::__construct();
        $this->load->library('session');
        $this->load->model('DashboardUnit_model');
        $this->load->library('AuthMiddleware');
}

        public function index()
        {        
                $id_user = $this->session->userdata('id_user');
                $data['dashboard_unit'] = $this->DashboardUnit_model->data_barang_unit($id_user);
                $this->load->view("unit/home", $data);
        }


}