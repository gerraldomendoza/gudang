<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Pengadaan extends CI_Controller {
    
    public function __construct() {
        parent::__construct();	        
        $this->load->library('session');
        $this->load->library('pagination');
        $this->load->library('AuthMiddleware');
        $this->load->model('pengadaan_model');
        $this->load->model('barang_model');
        $this->load->model('kontrak_model');
        $this->load->library('form_validation'); 
        $this->authmiddleware->check_login(); 
    }

    public function index() {
        $search = $this->input->get('search');
    
        $config = array();
        $config['base_url'] = base_url('pengadaan/index');
        $config['total_rows'] = $this->pengadaan_model->countDetailPengadaan($search);
        $config['per_page'] = 10;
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
        $data['pengadaan'] = $this->pengadaan_model->getDetailPengadaan($config['per_page'], $page, $search);
        $data['search'] = $search;
        $data['page'] = $page;
    
        if ($this->input->is_ajax_request()) {
            $this->load->view('admin/pengadaan/list_ajax', $data);
        } else {
            $this->load->view('admin/pengadaan/list', $data);
        }
    }

    public function index2() {
        $data['pengadaan'] = $this->pengadaan_model->getDetailPengadaan();
        $data['detail_pengadaan'] = $this->pengadaan_model->getDetailPengadaan();
        $this->load->view('admin/pengadaan/list', $data);
    }
    
    public function create() {
        $data['barang'] = $this->barang_model->get_barang_pengadaan();
        $data['barang_saja'] = $this->barang_model->get_all_barang();
        $data['suppliers'] = $this->pengadaan_model->get_all_suppliers();
        $data['user'] = $this->session->userdata('user_id');

        $timestamp_part = substr(time(), 0, 5);
        $last_id = $this->pengadaan_model->get_last_id();
        
        $next_id = $last_id + 1;
        $data['id_pengadaan'] = 'IPD'. $timestamp_part . str_pad($next_id, 5, '0', STR_PAD_LEFT);
        $this->load->view('admin/pengadaan/input_form', $data);
    }


    public function store() {

        if (empty($this->input->post('detail_pengadaan'))) {
            $this->session->set_flashdata('error', 'Belum ada barang yang ditambahkan!!.');
            redirect('pengadaan/create');
            return;
        }

        $this->form_validation->set_rules('tgl_pengadaan', 'Tanggal Pengadaan', 'required');
        $this->form_validation->set_rules('id_supplier', 'ID Supplier', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors()); 
            $this->create();
        } else {
            $user_id = $this->session->userdata('id_user'); 
            $id_pengadaan = $this->input->post('id_pengadaan');
            $no_batch = $this->input->post('no_batch');
            $no_kontrak = $this->input->post('no_kontrak');
            $data_pengadaan = array(
                'id_pengadaan' => $this->input->post('id_pengadaan'),
                'tgl_pengadaan' => $this->input->post('tgl_pengadaan'),
                'id_supplier' => $this->input->post('id_supplier'),
                'id_user' => $user_id, 
            );
    
            $id_pengadaan1 = $this->pengadaan_model->insert_pengadaan($data_pengadaan);
            
            $detail_pengadaan = $this->input->post('detail_pengadaan');
    
            foreach ($detail_pengadaan as $detail) {
                $data_detail_pengadaan = array(
                    'id_pengadaan' => $id_pengadaan, 
                    'kode_barang' => $detail['kode_barang'],
                    'jml_pengadaan' => $detail['jml_pengadaan'],
                    'harga' => $detail['harga'],
                    'no_batch' => $no_batch,
                    'no_kontrak' => $no_kontrak,
                    'no_faktur' => $no_faktur
                );
    
                $this->pengadaan_model->insert_detail_pengadaan($id_pengadaan, $data_detail_pengadaan);
                $data_batch = array(
                    'id_pengadaan' => $id_pengadaan, 
                    'no_batch' => $no_batch,
                    'tgl_pengadaan' => $data_pengadaan['tgl_pengadaan'],
                    'kode_barang' => $detail['kode_barang'],
                    'stok_batch' => $detail['jml_pengadaan'],
                    'harga' => $detail['harga']
                );

                
    
                $this->pengadaan_model->insert_batch($id_pengadaan, $data_batch);

                $this->barang_model->update_stok_global($detail['kode_barang'], $detail['jml_pengadaan']);
            }
            
            $this->session->set_flashdata('success', 'Data Pengadaan Berhasil Tersimpan.'); 
            redirect('pengadaan/index');
        }
    }
    
    
    
    public function simpan_ke_keranjang() {
        $kode_barang = $this->input->post('kode_barang');
        $nama_barang = $this->input->post('nama_barang');
        $no_batch = $this->input->post('no_batch');
        $no_kontrak = $this->input->post('no_kontrak');
        $jml_pengadaan = $this->input->post('jml_pengadaan');
        $harga = $this->input->post('harga');
        $subtotal = $this->input->post('subtotal');
    
        $data_detail_pengadaan = array(
            'kode_barang' => $kode_barang,
            'jml_pengadaan' => $jml_pengadaan,
            'harga' => $harga
        );
        $this->pengadaan_model->insert_detail_pengadaan($data_detail_pengadaan);
    
        $data_batch = array(
            'no_batch' => $no_batch,
            'no_kontrak' => $no_kontrak,
            'kode_barang' => $kode_barang,
            'jml_pengadaan' => $stok_batch,
            'harga' => $harga
        );
        $this->pengadaan_model->insert_batch($data_batch);
    
        echo "Data berhasil disimpan ke keranjang dan batch.";
    }
    

    public function delete($id_pengadaan)
    {
        if (!empty($id_pengadaan)) {
            $deleted = $this->pengadaan_model->delete_pengadaan($id_pengadaan);

            if ($deleted) {
                $this->session->set_flashdata('success', 'Data Pengadaan berhasil dihapus.');
            } else {
                $this->session->set_flashdata('error', 'Gagal menghapus data Pengadaan.');
            }
        } else {
            $this->session->set_flashdata('error', 'ID Pengadaan tidak valid.');
        }

        redirect('pengadaan/index');
    }

    public function edit($id_pengadaan = null, $no_faktur = null) {
        $data['pengadaan'] = $this->pengadaan_model->get_pengadaan_by_id($id_pengadaan);
        $data['detail_kontrak'] = $this->pengadaan_model->get_pengadaan_by_no_faktur($no_faktur);
        $data['detail_pengadaan'] = $this->pengadaan_model->get_detail_pengadaan($no_faktur);
        $this->load->view('admin/pengadaan/edit_form', $data);
    }

    public function update($id_pengadaan) {
        $this->form_validation->set_rules('tgl_pengadaan', 'Tanggal Pengadaan', 'required');
        $this->form_validation->set_rules('id_supplier', 'ID Supplier', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->edit($id_pengadaan);
        } else {
            $tgl_pengadaan = $this->input->post('tgl_pengadaan');
            $id_supplier = $this->input->post('id_supplier');
            
            $data = array(
                'tgl_pengadaan' => $tgl_pengadaan,
                'id_supplier' => $id_supplier
            );
            
            $this->pengadaan_model->update_pengadaan($id_pengadaan, $data);
            
            $this->session->set_flashdata('success', 'Data Pengadaan berhasil diperbarui.');
            
            redirect('pengadaan/index');
        }
    }


}
