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
        $data['barang'] = $this->barang_model->get_all_barang();
        $this->load->view('unit/barang/input', $data);
    }

    public function stok_unit()
    {
        $this->load->view('unit/pengeluaran/stok_unit');
    }

    public function getStokUnit()
    {
        $list = $this->barang_model->getStokUnitDatatable();
        $data = [];
        $no = $_POST['start'];

        foreach ($list as $brg) {
            $no++;
            $row = [];
            $row['no'] = $no;
            $row['kode_barang'] = $brg->kode_barang;
            $row['nama_barang'] = $brg->nama_barang;
            $row['stok_unit'] = $brg->stok_unit;
            if ($brg->can_delete) {
                $row['del'] =
                    '<a href="javascript:void(0)" class="btn rounded-pill btn-icon btn-danger bx-flashing-hover" ' .
                    'onclick="delBarangUnit(\'' . addslashes((string)$brg->id) . '\')">' .
                    '<i class="fa fa-trash"></i>' .
                    '</a>';
            } else {
                $row['del'] = '';
            }
            $data[] = $row;
        }

        $output = [
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->barang_model->countAllStokUnit(),
            "recordsFiltered" => $this->barang_model->countFilteredStokUnit(),
            "data" => $data,
        ];
        echo json_encode($output);
    }

    public function delBarangUnit()
    {
        $id_barang = $this->input->post('id_barang');

        if (!$id_barang) {
            echo json_encode(['status' => false, 'message' => 'Tidak ada data yang terpilih']);
            return;
        }

        $this->db->where('id', $id_barang);
        $delete = $this->db->delete('tbl_barang_unit');

        if ($delete) {
            echo json_encode(['status' => true, 'message' => 'Barang berhasil dihapus']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal menghapus barang']);
        }
    }

    public function viewBarangUnit()
    {
        $id = $this->input->post('id');
        $dataBarangUnit = $this->barang_model->get_BarangUnit_by_id($id);
        echo json_encode([
            'dataBarangUnit' => $dataBarangUnit
        ]);
    }

    public function search_barang()
    {
        $term = $this->input->get('q');

        $this->db->like('nama_barang', $term);
        $this->db->or_like('kode_barang', $term);
        $this->db->limit(20);

        $barang = $this->db->get('tbl_barang')->result();

        $results = [];
        foreach ($barang as $b) {
            $results[] = [
                'id' => $b->kode_barang,
                'text' => $b->nama_barang . ' (' . $b->satuan . ')'
            ];
        }

        echo json_encode(['results' => $results]);
    }

    public function simpanBarangUnit()
    {
        $id_unit   = $this->session->userdata('id_unit');
        $id_user   = $this->session->userdata('id_user');
        $kode_barang = $this->input->post('kode_barang_sel');
        $stok_unit = $this->input->post('stok_fisikAdd');
        $tgl_masuk_unit = $this->input->post('tgl_pengadaanAdd');
        // $data_barang_json = $this->input->post('data_barang');
        // $data_barang = json_decode($data_barang_json, true);

        if (empty($kode_barang) || empty($stok_unit) || empty($tgl_masuk_unit)) {
            echo json_encode(['status' => false, 'message' => 'Data tidak lengkap. Pastikan semua field terisi.']);
            return;
        }

        $simpan = $this->barang_model->simpanBarangMasukUnit($id_unit, $id_user, $tgl_masuk_unit, $kode_barang, $stok_unit);
        // $simpanTransBarangUnit = $this->barang_model->simpanTransBarangUnit($id_unit, $id_user, $tgl_masuk_unit, $kode_barang, $stok_unit);

        if ($simpan['status']) {
            echo json_encode(['status' => true, 'message' => 'Data Barang Unit berhasil disimpan']);
        } else {
            echo json_encode(['status' => false, 'message' => $simpan['message'] ?? 'Gagal menyimpan Data Barang Unit']);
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
            $data = array(
                'kode_barang' => $this->input->post('kode_barang'),
                'nama_barang' => $this->input->post('nama_barang'),
                'satuan' => $this->input->post('satuan'),
                'jenis_barang' => $this->input->post('jenis_barang'),
                'kategori_barang' => $this->input->post('kategori_barang'),
                'active' => $this->input->post('active')
            );

            $this->barang_model->update_barang($id_barang, $data);
            $this->session->set_flashdata('success', 'Data Berhasil diupdate.');
            redirect('barang/index');
        }
    }

    public function delete($kode_barang)
    {
        $this->barang_model->delete_barang($kode_barang);
        $this->session->set_flashdata('success', 'Data Barang berhasil dihapus.');
        redirect('barang/index');
    }
}
