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

    public function export_excel()
    {
        $tanggal_export = time();
        $data['barang'] = $this->barang_model->get_barang_export();
        $data['tanggal_export'] = date('d-m-Y', $tanggal_export);

        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename="Master_Barang_' . date('Ymd', $tanggal_export) . '.xls"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $this->load->view('reports/export_master_barang', $data);
    }


    public function index1()
    {
        $data['barang'] = $this->barang_model->get_all_barang();
        $this->load->view('admin/barang/list', $data);
    }


    public function index_jenis_barang()
    {
        $data['barang'] = $this->barang_model->get_all_barang();
        $this->load->view('admin/barang/list_jenis', $data);
    }


    public function getDatatableJenisBarang()
    {
        $role_spi = $this->session->userdata('id_akses');
        $btn_hapus_on = '';
        $btn_hapus_off = '';
        $list = $this->barang_model->getJenisDatatable();
        $data = [];
        $no = $_POST['start'];
        foreach ($list as $jenis) {
            if ($role_spi != 9) {
                $btn_hapus_off = '
                <a href="javascript:void(0)" class="btn rounded-pill btn-icon btn-danger bx-flashing-hover" ' .
                    'onclick="delJenisBarang(\'' . addslashes((string)$jenis->id) . '\', 2)">' .
                    '<i class="fa-solid fa-toggle-off"></i>' .
                    '</a>';
                $btn_hapus_on = '
                <a href="javascript:void(0)" class="btn rounded-pill btn-icon btn-warning bx-flashing-hover" ' .
                    'onclick="delJenisBarang(\'' . addslashes((string)$jenis->id) . '\', 1)">' .
                    '<i class="fa-solid fa-toggle-on"></i>' .
                    '</a>';
            } else {
                $btn_hapus_off = '';
                $btn_hapus_on = '';
            }


            $no++;
            $row = [];
            $row['no'] = $no;
            $row['view'] = '
                                <a href="javascript:void(0)"  onclick="viewJenisBarang(\'' . $jenis->id . '\')">
                                    <strong>' . $jenis->nama_jenis . '</strong>
                                </a>';
            $row['nama_jenis'] = $jenis->nama_jenis;
            $row['created_at'] = $jenis->created_at;
            $row['created_by'] = $jenis->created_by;
            if ($jenis->status == 'yes') {
                $row['status'] = $btn_hapus_off;
            } else {
                $row['status'] = $btn_hapus_on;
            }
            $data[] = $row;
        }

        $output = [
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->barang_model->countAllJenis(),
            "recordsFiltered" => $this->barang_model->countFilteredJenis(),
            "data" => $data,
        ];
        echo json_encode($output);
    }

    public function getDatatableMasterBarang()
    {
        $list = $this->barang_model->getBarangDatatable();

        $data = [];
        $no   = (int)($_POST['start'] ?? 0);

        foreach ($list as $barang) {
            $no++;

            $id           = $barang->id;
            $kode_barang  = $barang->kode_barang;
            $nama_barang  = $barang->nama_barang;
            $stok_global  = (float)$barang->stok_global;
            $buffer_stok  = (float)$barang->buffer_stok;

            if ($stok_global <= 0) {
                $badgeClass = 'bg-danger';
            } elseif ($stok_global >= $buffer_stok) {
                $badgeClass = 'bg-success';
            } elseif ($stok_global <= (0.3 * $buffer_stok)) {
                $badgeClass = 'bg-danger';
            } else {
                $badgeClass = 'bg-warning';
            }

            $row = [];
            $row['no'] = $no;

            $row['view'] = '
            <a class="bx-flashing-hover" href="javascript:void(0)" onclick="viewBarang(\'' . $id . '\')">
                <strong>' . htmlspecialchars($kode_barang, ENT_QUOTES, 'UTF-8') . '</strong>
            </a>
        ';

            $row['nama_barang'] = htmlspecialchars($nama_barang, ENT_QUOTES, 'UTF-8');

            $row['stok_badge'] = '
            <a href="javascript:void(0)" onclick="viewTraceBarang(\'' . $kode_barang . '\')">
                <span class="badge ' . $badgeClass . '">' . rtrim(rtrim(number_format($stok_global, 2, '.', ''), '0'), '.') . '</span>
            </a>
        ';

            $row['aksi'] = '
            <a class="btn rounded-pill btn-icon btn-danger bx-flashing-hover"
               href="' . base_url('barang/delete/' . $kode_barang) . '"
               onclick="return confirm(\'Are you sure you want to delete this item?\');">
                <i class="bx bx-trash"></i>
            </a>
        ';

            $data[] = $row;
        }

        $output = [
            "draw"            => (int)($_POST['draw'] ?? 1),
            "recordsTotal"    => $this->barang_model->countAllJenis(),
            "recordsFiltered" => $this->barang_model->countFilteredJenis(),
            "data"            => $data,
        ];

        // Pastikan JSON
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($output));
    }


    public function addJenisBarang()
    {
        $nama_jenis = $this->input->post('nama_jenis');
        $is_active = $this->input->post('is_active');
        $created_at = date('Y-m-d H:i:s');
        $created_by = $this->session->userdata('nama_pegawai');

        if (!$nama_jenis || !$is_active) {
            echo json_encode(['status' => false, 'message' => 'Data tidak lengkap']);
            return;
        }

        $data = [
            'nama_jenis' => $nama_jenis,
            'status' => $is_active,
            'created_at' => $created_at,
            'created_by' => $created_by
        ];

        $insert = $this->db->insert('tbl_jenis_barang', $data);

        if ($insert) {
            echo json_encode(['status' => true, 'message' => 'Data berhasil disimpan']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal menyimpan data']);
        }
    }

    public function viewJenisBarang()
    {
        $id = $this->input->post('id');
        $data_jenis = $this->barang_model->get_JenisBarang_by_id($id);
        echo json_encode([
            'data_jenis' => $data_jenis
        ]);
    }


    public function updateJenis()
    {
        $role_spi = $this->session->userdata('id_akses');
        if ($role_spi == 9) {
            echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki akses untuk mengedit data jenis barang.']);
            return;
        }
        $id = $this->input->post('idEdit');
        $nama_jenis = $this->input->post('nama_jenisEdit');
        $status = $this->input->post('is_activeEdit');

        if (!$id || !$nama_jenis || !$status) {
            echo json_encode(['status' => false, 'message' => 'Data tidak lengkap']);
            return;
        }

        $data = [
            'nama_jenis' => $nama_jenis,
            'status'     => $status,
        ];

        $this->db->where('id', $id);
        $updated = $this->db->update('tbl_jenis_barang', $data);

        if ($updated) {
            echo json_encode(['status' => true, 'message' => 'Data berhasil diperbaharui']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal memperbaharui data']);
        }
    }


    public function nonAktifJenis()
    {
        $id = $this->input->post('idNon');
        $num = $this->input->post('num');

        if (!$id) {
            echo json_encode(['status' => false, 'message' => 'Tidak ada data yang terpilih']);
            return;
        }
        $status = 'no';

        if ($num == 1) {
            $status = 'yes';
        }

        $data = [
            'status'     => $status,
        ];

        $this->db->where('id', $id);
        $updated = $this->db->update('tbl_jenis_barang', $data);

        if ($updated) {
            echo json_encode(['status' => true, 'message' => 'Jenis barang di non aktifkan']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal menonaktifkan jenis barang']);
        }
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
                'id_jenis' => $this->input->post('jenis_barang'),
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
        $dataBarang = $this->barang_model->get_barangDanJenisByKode($id_barang);
        echo json_encode([
            'dataBarang' => $dataBarang
        ]);
    }

    public function updateBarangBaru()
    {
        $role_spi = $this->session->userdata('id_akses');
        if ($role_spi == 9) {
            echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki akses untuk mengedit data barang.']);
            return;
        }
        $kode_barang      = $this->input->post('kode_barang');
        $kode_barang_baru = $this->input->post('kode_barang_baru');
        $nama_barang      = $this->input->post('nama_barang');
        $satuan           = $this->input->post('satuan');
        $active           = $this->input->post('active');
        $kategori_barang  = $this->input->post('kategori_barang');
        $jenis_barang     = $this->input->post('jenis_barang');

        if (!$kode_barang || !$nama_barang || !$jenis_barang) {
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
        $role_spi = $this->session->userdata('id_akses');
        if ($role_spi == 9) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses untuk menghapus data barang.');
            redirect('barang/index');
            return;
        }
        $this->barang_model->delete_barang($kode_barang);
        $this->session->set_flashdata('success', 'Data Barang berhasil dihapus.');
        redirect('barang/index');
    }
}
