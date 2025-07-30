<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Barang extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('pagination');
        $this->load->library('AuthMiddleware');
        $this->load->model('barang_model');
        $this->load->library('form_validation');
        $this->authmiddleware->check_login();
    }

    public function index()
    {
        $search = $this->input->get('search');

        $config = array();
        $config['base_url'] = base_url('barang/index');
        $config['total_rows'] = $this->barang_model->get_countBarang($search);
        $config['per_page'] = 50;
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
        $data['barang'] = $this->barang_model->get_barangTable($config['per_page'], $page, $search);
        $data['search'] = $search;
        $data['page'] = $page;


        if ($this->input->is_ajax_request()) {
            $this->load->view('admin/barang/list_ajax', $data);
        } else {
            $this->load->view('admin/barang/list', $data);
        }
    }


    public function index1()
    {
        $data['barang'] = $this->barang_model->get_all_barang();
        $this->load->view('admin/barang/list', $data);
    }

    public function search_jenis()
    {
        $term = $this->input->get('q');

        $this->db->like('nama_jenis', $term);
        $this->db->or_like('id', $term);
        $this->db->limit(20);

        $barang = $this->db->get('tbl_jenis_barang')->result();

        $results = [];
        foreach ($barang as $b) {
            $results[] = [
                'id' => $b->id,
                'text' => $b->nama_jenis
            ];
        }

        echo json_encode(['results' => $results]);
    }

    public function create()
    {
        $data['jenis_barang'] = $this->db->get('tbl_jenis_barang')->result();
        $this->load->view('admin/barang/input_form', $data);
    }

    public function store()
    {
        $this->form_validation->set_rules('kode_barang', 'Kode Barang', 'required|callback_check_kode_barang');
        $this->form_validation->set_rules('nama_barang', 'Nama Barang', 'required');
        $this->form_validation->set_rules('satuan', 'Satuan', 'required');
        $this->form_validation->set_rules('jenis_barang', 'Jenis Barang', 'required');
        $this->form_validation->set_rules('kategori_barang', 'Kategori Barang', 'required');
        $this->form_validation->set_rules('active', 'Active', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            $this->load->view('admin/barang/input_form');
        } else {
            $data = array(
                'kode_barang' => $this->input->post('kode_barang'),
                'nama_barang' => $this->input->post('nama_barang'),
                'satuan' => $this->input->post('satuan'),
                'jenis_barang' => $this->input->post('jenis_barang'),
                'kategori_barang' => $this->input->post('kategori_barang'),
                'active' => $this->input->post('active')
            );

            $this->barang_model->insert_barang($data);
            $this->session->set_flashdata('success', 'Data Berhasil Tersimpan.');
            redirect('barang/index');
        }
    }

    public function check_kode_barang($kode_barang)
    {
        $is_unique = $this->barang_model->is_kode_barang_unique($kode_barang);
        if (!$is_unique) {
            $this->form_validation->set_message('check_kode_barang', 'Kode Barang sudah ada!!');
            return FALSE;
        }
        return TRUE;
    }

    public function edit($kode_barang)
    {
        $data['barang'] = $this->barang_model->get_barang_by_kode($kode_barang);
        $this->load->view('admin/barang/edit_form', $data);
    }

    public function viewTraceBarang($kode_barang)
    {
        $data = $this->barang_model->getBatchByKodeBarang($kode_barang);
        echo json_encode($data);
    }

    public function tambah()
    {
        $nama_jenis = trim($this->input->post('nama_jenis'));
        $created_at = date('Y-m-d H:i:s');
        $created_by = $this->session->userdata('nama_pegawai');

        if ($nama_jenis == '') {
            echo json_encode(['status' => 'error', 'msg' => 'Nama kosong']);
            return;
        }

        $cek = $this->db->get_where('tbl_jenis_barang', ['LOWER(nama_jenis)' => strtolower($nama_jenis)])->row();
        if ($cek) {
            echo json_encode(['status' => 'exists', 'msg' => 'Jenis sudah ada']);
            return;
        }

        $this->db->insert('tbl_jenis_barang', [
            'nama_jenis' => $nama_jenis,
            'created_at' => $created_at,
            'created_by' => $created_by,
            'status' => 'yes'
        ]);
        echo json_encode(['status' => 'success', 'msg' => 'Berhasil ditambahkan']);
    }

    public function getDatatableTraceBarang($kode_barang)
    {
        $postData = $this->input->post();

        if (!$postData || !isset($postData['draw'])) {
            echo json_encode([
                "draw" => 0,
                "iTotalRecords" => 0,
                "iTotalDisplayRecords" => 0,
                "aaData" => []
            ]);
            return;
        }

        try {
            $dataRecords = $this->barang_model->getDatatableTraceBarang($postData, $kode_barang);
            echo json_encode($dataRecords);
        } catch (Exception $e) {
            log_message('error', 'Error fetching data: ' . $e->getMessage());
            echo json_encode([
                "draw" => intval($postData['draw']),
                "iTotalRecords" => 0,
                "iTotalDisplayRecords" => 0,
                "aaData" => [],
                "error" => "Terjadi kesalahan saat memuat data."
            ]);
        }
    }


    public function update($id_barang)
    {
        $this->form_validation->set_rules('kode_barang', 'Kode Barang', 'required');
        $this->form_validation->set_rules('nama_barang', 'Nama Barang', 'required');
        $this->form_validation->set_rules('satuan', 'Satuan', 'required');
        $this->form_validation->set_rules('jenis_barang', 'Jenis Barang', 'required');
        $this->form_validation->set_rules('kategori_barang', 'Kategori Barang', 'required');
        $this->form_validation->set_rules('active', 'Active', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            $data['barang'] = $this->barang_model->get_barang($id_barang);
            $this->load->view('admin/barang/edit_form', $data);
        } else {
            $kode_barang = $this->input->post('kode_barang');
            $kode_barang_baru = $this->input->post('kode_barang_baru');
            $data = array(
                'kode_barang' => $kode_barang_baru,
                'nama_barang' => $this->input->post('nama_barang'),
                'satuan' => $this->input->post('satuan'),
                'jenis_barang' => $this->input->post('jenis_barang'),
                'kategori_barang' => $this->input->post('kategori_barang'),
                'active' => $this->input->post('active')
            );

            $this->barang_model->update_barang($id_barang, $data);
            $this->barang_model->updateKodeBarangBaru($kode_barang, $kode_barang_baru);
            $this->session->set_flashdata('success', 'Data Berhasil diupdate.');
            redirect('barang/index');
        }
    }

    public function viewBarang()
    {
        $id_barang = $this->input->post('id');
        $dataBarang = $this->barang_model->get_barang_by_kode($id_barang);
        echo json_encode([
            'dataBarang' => $dataBarang
        ]);
    }

    public function updateBarangBaru()
    {
        $kode_barang      = $this->input->post('kode_barang');
        $kode_barang_baru = $this->input->post('kode_barang_baru');
        $nama_barang      = $this->input->post('nama_barang');
        $satuan           = $this->input->post('satuan');
        $active           = $this->input->post('active');
        $kategori_barang  = $this->input->post('kategori_barang');
        $jenis_barang     = $this->input->post('jenis_barang');

        if (!$kode_barang || !$nama_barang) {
            echo json_encode([
                'status' => false,
                'message' => 'Kode barang dan nama barang wajib diisi.'
            ]);
            return;
        }

        $updateKode = $this->barang_model->updateKodeBarangBaru($kode_barang, $kode_barang_baru);

        if (!$updateKode['status']) {
            echo json_encode([
                'status' => false,
                'message' => 'Gagal update kode barang: ' . $updateKode['message']
            ]);
            return;
        }

        $this->db->where('kode_barang', $kode_barang);
        $updateData = $this->db->update('tbl_barang', [
            'kode_barang'     => $kode_barang_baru,
            'nama_barang'     => $nama_barang,
            'satuan'          => $satuan,
            'active'          => $active,
            'kategori_barang' => $kategori_barang,
            'jenis_barang'    => $jenis_barang
        ]);

        if ($updateData) {
            echo json_encode([
                'status' => true,
                'message' => 'Data barang berhasil diperbarui.'
            ]);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'Update data barang gagal.'
            ]);
        }
    }


    public function delete($kode_barang)
    {
        $this->barang_model->delete_barang($kode_barang);
        $this->session->set_flashdata('success', 'Data Barang berhasil dihapus.');
        redirect('barang/index');
    }
}
