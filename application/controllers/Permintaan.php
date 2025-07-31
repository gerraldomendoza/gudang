<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Permintaan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('pagination');
        $this->load->library('AuthMiddleware');
        $this->load->model('permintaan_model');
        $this->load->model('barang_model');
        $this->load->model('opname_model');
        $this->load->library('form_validation');
        $this->authmiddleware->check_login();
    }

    // PERMINTAAN UNIT
    public function index_unit()
    {
        $user_id = $this->session->userdata('id_user');
        $id_unit = $this->session->userdata('id_unit');
        $search = $this->input->get('search');

        $config = array();
        $config['base_url'] = base_url('permintaan/index_unit');
        $config['total_rows'] = $this->permintaan_model->countDetailPermintaan($id_unit, $search);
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
        $data['detail_permintaan'] = $this->permintaan_model->getDetailPermintaan($id_unit, $config['per_page'], $page, $search);
        $data['permintaan_belum_diproses'] = $this->permintaan_model->getBelumDiprosesByUser($id_unit);
        $data['search'] = $search;
        $data['page'] = $page;

        if ($this->input->is_ajax_request()) {
            $this->load->view('unit/permintaan/list_ajax', $data);
        } else {
            $this->load->view('unit/permintaan/list', $data);
        }
    }


    public function create()
    {
        $data['barang_permintaan'] = $this->barang_model->get_all_barang_unit();
        $data['user'] = $this->session->userdata('id_user');

        $timestamp_part = substr(time(), 0, 5);
        $last_id = $this->permintaan_model->get_last_id();

        $next_id = $last_id + 1;
        $data['id_permintaan'] = 'IPR' . $timestamp_part . str_pad($next_id, 5, '0', STR_PAD_LEFT);

        $modeGudang = '1';
        $modeUnit = '2';
        $id_unit = $this->session->userdata('id_unit');
        $opname_aktif = $this->opname_model->cekSesiAktifHariIniGudang($modeGudang);
        $opnameUnitAktif = $this->opname_model->cekSesiAktifHariIni($id_unit, $modeUnit);

        if ($opname_aktif) {
            $this->session->set_flashdata('error', 'Tidak dapat melakukan permintaan. Gudang RT sedang melakukan Stok Opname.');
            $this->load->view('unit/permintaan/input_form', $data);
            return;
        }

        if ($opnameUnitAktif) {
            $this->session->set_flashdata('error', 'Tidak dapat melakukan permintaan. Unit anda sedang melakukan Stok Opname.');
            $this->load->view('unit/permintaan/input_form', $data);
            return;
        }

        $this->load->view('unit/permintaan/input_form', $data);
    }

    public function search_barang_permintaan()
    {
        $term = $this->input->get('q');

        $this->db->where('stok_global >', 0);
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

    public function cari_barang_permintaan()
    {
        $kode_barang = $this->input->post('kode_barang');
        $data = $this->permintaan_model->cari_barang_permintaan($kode_barang);
        echo json_encode($data);
    }

    public function store()
    {
        $data['barang_permintaan'] = $this->barang_model->get_all_barang();
        $data['user'] = $this->session->userdata('id_user');
        $user_id = $this->session->userdata('id_user');
        $timestamp_part = substr(time(), 0, 5);
        $last_id = $this->permintaan_model->get_last_id();

        $next_id = $last_id + 1;
        $data['id_permintaan'] = 'IPR' . $timestamp_part . str_pad($next_id, 5, '0', STR_PAD_LEFT);

        $tanggal_permintaan = $this->input->post('tgl_permintaan');
        $today = date('Y-m-d');
        $max_date = date('Y-m-20', strtotime($today));
        $modeGudang = '1';
        $modeUnit = '2';
        $id_unit = $this->session->userdata('id_unit');
        $opname_aktif = $this->opname_model->cekSesiAktifHariIniGudang($modeGudang);
        $opnameUnitAktif = $this->opname_model->cekSesiAktifHariIni($id_unit, $modeUnit);

        if ($opname_aktif) {
            $this->session->set_flashdata('error', 'Tidak dapat melakukan permintaan. Gudang RT sedang melakukan Stok Opname.');
            $this->load->view('unit/permintaan/input_form', $data);
            return;
        }

        if ($opnameUnitAktif) {
            $this->session->set_flashdata('error', 'Tidak dapat melakukan permintaan. Unit anda sedang melakukan Stok Opname.');
            $this->load->view('unit/permintaan/input_form', $data);
            return;
        }

        if ($tanggal_permintaan > $max_date) {
            $this->session->set_flashdata('error', 'Anda hanya bisa melakukan permintaan barang sebelum tanggal 20 setiap bulannya!.');
            $this->load->view('unit/permintaan/input_form', $data);
            return;
        } else {
            $detail_permintaan = $this->input->post('detail_permintaan');
            $id_permintaan = $this->input->post('id_permintaan');
            $id_unit = $this->input->post('id_unit');
            $status = 'belum';
            $stat_opname = '0';
            $stat_permintaan = '0';

            if (empty($detail_permintaan)) {
                $this->session->set_flashdata('error', 'Tambah barang terlebih dahulu!.');
                $this->load->view('unit/permintaan/input_form', $data);
                return;
            } else {
                foreach ($detail_permintaan as $barang) {
                    $data_permintaan = array(
                        'id_permintaan' => $id_permintaan,
                        'tgl_permintaan' => $barang['tgl_permintaan'],
                        'kode_barang' => $barang['kode_barang'],
                        'jumlah_permintaan' => $barang['jumlah_permintaan'],
                        'id_user' => $user_id,
                        'id_unit' => $id_unit,
                        'status' => $status,
                        'stat_opname' => $stat_opname,
                        'stat_permintaan' => $stat_permintaan
                    );
                    $this->permintaan_model->insert_detail_permintaan($data_permintaan);
                }
            }
            $this->session->set_flashdata('success', 'Data permintaan berhasil disimpan!.');
            redirect('permintaan/index_unit');
        }
    }

    public function edit($id_permintaan)
    {
        $data['detail_permintaan'] = $this->permintaan_model->get_detail_permintaan($id_permintaan);
        $data['permintaan'] = $this->permintaan_model->get_permintaan_by_id($id_permintaan);
        $this->load->view('unit/permintaan/edit_form', $data);
    }

    public function detail($id_permintaan)
    {
        $data['detail_permintaan'] = $this->permintaan_model->get_detail_permintaan($id_permintaan);
        $data['permintaan'] = $this->permintaan_model->get_permintaan_by_id($id_permintaan);
        $this->load->view('unit/permintaan/detail_form', $data);
    }

    public function update()
    {
        $id_permintaan = $this->input->post('id_permintaan');
        $data = $this->input->post('detail_permintaan');
        $barang_dihapus = $this->input->post('barang_dihapus');

        $this->db->trans_start();

        $current_details = $this->permintaan_model->get_all_detail_by_id_permintaan($id_permintaan);

        foreach ($current_details as $current_detail) {
            $kode_barang = $current_detail['kode_barang'];

            if (isset($barang_dihapus[$kode_barang]) && $barang_dihapus[$kode_barang] == "1") {
                $this->permintaan_model->delete_detail_permintaan($id_permintaan, $kode_barang);
            } elseif (isset($data[$kode_barang])) {
                $jumlah_permintaan = $data[$kode_barang]['jumlah_permintaan'];
                $stok_global = $data[$kode_barang]['stok_global'];

                if ($jumlah_permintaan > $stok_global) {
                    $this->session->set_flashdata('error', 'Jumlah permintaan untuk barang dengan kode ' . $kode_barang . ' melebihi stok.');
                    $error = true;
                    break;
                }
                if ($jumlah_permintaan != $current_detail['jumlah_permintaan']) {
                    $this->permintaan_model->update_detail_permintaan($id_permintaan, $kode_barang, $jumlah_permintaan);
                }
            }
        }

        if ($error) {
            $this->db->trans_rollback();
            redirect('permintaan/edit/' . $id_permintaan);
            return;
        }
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Terjadi kesalahan saat mengupdate permintaan');
        } else {
            $this->session->set_flashdata('success', 'Permintaan berhasil diupdate');
        }

        redirect('permintaan/index_unit');
    }

    public function delete($id_permintaan)
    {
        if (!empty($id_permintaan)) {
            $deleted = $this->permintaan_model->delete_permintaan($id_permintaan);

            if ($deleted) {
                $this->session->set_flashdata('success', 'Data Permintaan berhasil dihapus.');
            } else {
                $this->session->set_flashdata('error', 'Gagal menghapus data Permintaan.');
            }
        } else {
            $this->session->set_flashdata('error', 'ID Permintaan tidak valid.');
        }

        redirect('permintaan/index_unit');
    }
}
