<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Supplier extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('pagination');
        $this->load->library('AuthMiddleware');
        $this->load->model('supplier_model');
        $this->load->library('form_validation');
        $this->authmiddleware->check_login();
    }

    public function index()
    {
        $search = $this->input->get('search');

        $config = array();
        $config['base_url'] = base_url('supplier/index');
        $config['total_rows'] = $this->supplier_model->get_countSupplier($search);
        $config['per_page'] = 5;
        $config['uri_segment'] = 3;
        $config['reuse_query_string'] = TRUE;

        $config['full_tag_open'] = '<nav aria-label="Page navigation"><ul class="pagination justify-content-center">';
        $config['full_tag_close'] = '</ul></nav>';
        $config['first_link'] = '<i class="tf-icon bx bx-chevrons-left"></i>';
        $config['first_tag_open'] = '<li class="page-item prev">';
        $config['first_tag_close'] = '</li>';
        $config['last_link'] = '<i class="tf-icon bx bx-chevrons-right"></i>';
        $config['last_tag_open'] = '<li class="page-item next">';
        $config['last_tag_close'] = '</li>';
        $config['next_link'] = '&raquo';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['prev_link'] = '&laquo';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="javascript:void(0);">';
        $config['cur_tag_close'] = '</a></li>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['attributes'] = array('class' => 'page-link');

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

        $data['links'] = $this->pagination->create_links();
        $data['supplier'] = $this->supplier_model->get_supplierTable($config['per_page'], $page, $search);
        $data['search'] = $search;
        $data['page'] = $page;

        if ($this->input->is_ajax_request()) {
            $this->load->view('admin/supplier/list_ajax', $data);
        } else {
            $this->load->view('admin/supplier/list', $data);
        }
    }

    public function index1()
    {
        $data['supplier'] = $this->supplier_model->get_all_suppliers();
        $this->load->view('admin/supplier/list', $data);
    }

    public function create()
    {
        $this->load->view('admin/supplier/input_form');
    }

    public function store()
    {
        $this->form_validation->set_rules('nama_supplier', 'Nama Supplier', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required');
        $this->form_validation->set_rules('telp', 'Telepon', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            $this->load->view('admin/supplier/input_form');
        } else {
            $data = array(
                'nama_supplier' => $this->input->post('nama_supplier'),
                'nama_penanggungjawab' => $this->input->post('nama_penanggungjawab'),
                'alamat' => $this->input->post('alamat'),
                'telp' => $this->input->post('telp')
            );

            $this->supplier_model->insert_supplier($data);
            $this->session->set_flashdata('success', 'Data Berhasil Tersimpan.');
            redirect('supplier/index');
        }
    }


    public function edit($id_supplier)
    {
        $data['supplier'] = $this->supplier_model->get_supplier($id_supplier);
        $this->load->view('admin/supplier/edit_form', $data);
    }

    public function update($id_supplier)
    {
        $this->form_validation->set_rules('id_supplier', 'ID Supplier', 'required');
        $this->form_validation->set_rules('nama_supplier', 'Nama Supplier', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required');
        $this->form_validation->set_rules('telp', 'Telepon', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            $data['supplier'] = $this->supplier_model->get_supplier($id_supplier);
            $this->load->view('admin/supplier/edit_form', $data);
        } else {
            $data = array(
                'id_supplier' => $this->input->post('id_supplier'),
                'nama_supplier' => $this->input->post('nama_supplier'),
                'alamat' => $this->input->post('alamat'),
                'telp' => $this->input->post('telp')
            );

            $this->supplier_model->update_supplier($id_supplier, $data);
            $this->session->set_flashdata('success', 'Data Berhasil diupdate.');
            redirect('supplier/index');
        }
    }

    public function delete($id_supplier)
    {
        $this->supplier_model->delete_supplier($id_supplier);
        $this->session->set_flashdata('success', 'Data Supplier berhasil dihapus.');
        redirect('supplier/index');
    }
}
