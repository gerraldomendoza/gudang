<?php

defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('pagination');
        $this->load->library('AuthMiddleware');
        $this->load->model('User_model');
        $this->load->library('form_validation');
        $this->authmiddleware->check_login();
    }

    public function index()
    {
        $search = $this->input->get('search');

        $config = array();
        $config['base_url'] = base_url('user/index');
        $config['total_rows'] = $this->User_model->get_count($search);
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
        $data['users'] = $this->User_model->get_users($config['per_page'], $page, $search);
        $data['search'] = $search;
        $data['page'] = $page;

        if ($this->input->is_ajax_request()) {
            $this->load->view('admin/user/list_ajax', $data);
        } else {
            $this->load->view('admin/user/list', $data);
        }
    }

    public function create()
    {
        $data['units'] = $this->User_model->get_allUnit();
        $this->load->view('admin/user/input_form', $data);
    }

    public function search_unit()
    {
        $term = $this->input->get('q');

        $this->db->like('nama_unit', $term);
        $this->db->or_like('id', $term);
        $this->db->limit(20);

        $barang = $this->db->get('tbl_unit_name')->result();

        $results = [];
        foreach ($barang as $b) {
            $results[] = [
                'id' => $b->id,
                'text' => $b->nama_unit
            ];
        }

        echo json_encode(['results' => $results]);
    }

    public function search_jabatan()
    {
        $term = $this->input->get('q');

        $this->db->where('is_active', 'yes');
        $this->db->like('nama_jabatan', $term);
        $this->db->or_like('id', $term);
        $this->db->limit(20);

        $barang = $this->db->get('tbl_jabatan')->result();

        $results = [];
        foreach ($barang as $b) {
            $results[] = [
                'id' => $b->id,
                'text' => $b->nama_jabatan
            ];
        }

        echo json_encode(['results' => $results]);
    }

    public function search_akses()
    {
        $term = $this->input->get('q');

        $this->db->where('is_active', 'yes');
        $this->db->like('nama_akses', $term);
        $this->db->or_like('id', $term);
        $this->db->limit(20);

        $barang = $this->db->get('tbl_akses')->result();

        $results = [];
        foreach ($barang as $b) {
            $results[] = [
                'id' => $b->id,
                'text' => $b->nama_akses
            ];
        }

        echo json_encode(['results' => $results]);
    }

    public function store()
    {
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');
        $this->form_validation->set_rules('level', 'Role', 'required');
        $this->form_validation->set_rules('nama_pegawai', 'Nama Pegawai', 'required');
        $this->form_validation->set_rules('unit_asal', 'Unit Asal', 'required');
        $this->form_validation->set_rules('jabatan', 'Jabatan', 'required');

        $date = date('Y');
        $last_id = $this->User_model->get_last_id();

        $next_id = $last_id + 1;
        $id_userGet = $date . str_pad($next_id, 8, '0', STR_PAD_LEFT);

        $id_user = $id_userGet;

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            $this->load->view('admin/user/input_form');
        } else {
            $data = array(
                'id_user' => $id_user,
                'username' => $this->input->post('username'),
                'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
                'level' => $this->input->post('level'),
                'nama_pegawai' => $this->input->post('nama_pegawai'),
                'id_unit' => $this->input->post('unit_asal'),
                'unit_asal' => $this->input->post('unit_asal_text'),
                'id_jabatan' => $this->input->post('jabatan'),
                'jabatan' => $this->input->post('jabatan_text'),
                'nip' => $this->input->post('nip')
            );

            $this->User_model->insert_user($data);
            $this->session->set_flashdata('success', 'Data Berhasil Tersimpan.');
            redirect('user/index');
        }
    }

    public function viewUser()
    {
        $id_user = $this->input->post('id_user');
        $dataUser = $this->User_model->get_user($id_user);
        if ($dataUser) {
            echo json_encode([
                'status' => true,
                'data' => $dataUser
            ]);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'User tidak ditemukan'
            ]);
        }
    }

    public function updateUser()
    {
        $post = $this->input->post();
        $data = [
            'nip'          => $post['nip'],
            'nama_pegawai' => $post['nama_pegawai'],
            'jabatan'      => $post['jabatan'],
            'id_unit'      => $post['id_unit'],
            'unit_asal'    => $post['unit_asal'],
            'username'     => $post['username'],
            'id_jabatan'   => $post['jabatan'],
            'id_akses'   => $post['id_akses'],
            'id_instalasi'   => $post['instalasiView'],
            'jabatan'      => $post['jabatan_text'],
            'level'        => $post['level']
        ];

        if (!empty($post['password'])) {
            $data['password'] = password_hash($post['password'], PASSWORD_DEFAULT);
        }

        $this->db->where('id_user', $post['id_user']);
        $update = $this->db->update('tbl_user', $data);

        if ($update) {
            echo json_encode(['status' => true]);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal update user']);
        }
    }

    public function simpanUser()
    {
        $this->form_validation->set_rules(
            'usernameAdd',
            'Username',
            'required|is_unique[tbl_user.username]',
            [
                'required'   => '%s tidak boleh kosong!',
                'is_unique'  => '%s sudah digunakan, silakan pilih yang lain.'
            ]
        );
        $this->form_validation->set_rules('passwordAdd', 'Password', 'required');
        $this->form_validation->set_rules('id_aksesAdd', 'Role', 'required');
        $this->form_validation->set_rules('nama_pegawaiAdd', 'Nama Pegawai', 'required');
        $this->form_validation->set_rules('unit_asalAdd', 'Unit Asal', 'required');
        $this->form_validation->set_rules('jabatanAdd', 'Jabatan', 'required');
        $this->form_validation->set_error_delimiters('', '');

        $date = date('Y');
        $last_id = $this->User_model->get_last_id();

        $next_id = $last_id + 1;
        $id_userGet = $date . str_pad($next_id, 8, '0', STR_PAD_LEFT);

        $id_user = $id_userGet;

        if ($this->form_validation->run() == FALSE) {
            echo json_encode(['status' => false, 'message' => validation_errors()]);
            return;
        } else {
            $post = $this->input->post();
            $data = [
                'id_user'      => $id_user,
                'nip'          => $post['nipAdd'],
                'nama_pegawai' => $post['nama_pegawaiAdd'],
                'jabatan'      => $post['jabatanAdd'],
                'id_unit'      => $post['id_unitAdd'],
                'unit_asal'    => $post['unit_asalAdd'],
                'username'     => $post['usernameAdd'],
                'password'     => password_hash($post['passwordAdd'], PASSWORD_DEFAULT),
                'id_jabatan'   => $post['jabatanAdd'],
                'jabatan'      => $post['jabatan_textAdd'],
                'level'        => $post['levelAdd'],
                'id_akses'     => $post['id_aksesAdd']
            ];

            $simpan = $this->User_model->insert_user($data);
            if ($simpan) {
                echo json_encode(['status' => true]);
            } else {
                echo json_encode(['status' => false, 'message' => 'Gagal membuat akun!']);
            }
        }
    }


    public function update($id_user)
    {
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('nama_pegawai', 'Nama Pegawai', 'required');
        $this->form_validation->set_rules('unit_asal', 'Unit Asal', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            $data['user'] = $this->User_model->get_user($id_user);
            $this->load->view('user/edit', $data);
        } else {
            $password = password_hash($this->input->post('password'), PASSWORD_DEFAULT);

            $data = array(
                'username' => $this->input->post('username'),
                'password' => $password,
                'nama_pegawai' => $this->input->post('nama_pegawai'),
                'unit_asal' => $this->input->post('unit_asal')
            );

            $this->User_model->update_user($id_user, $data);
            $this->session->set_flashdata('success', 'Data Berhasil diupdate.');
            redirect('user/index');
        }
    }

    public function delete($id_user)
    {
        $this->User_model->delete_user($id_user);
        $this->session->set_flashdata('success', 'Data Berhasil dihapus.');
        redirect('user/index');
    }
}
