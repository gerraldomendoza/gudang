<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengeluaran extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('AuthMiddleware');
        $this->load->model('pengeluaran_model');
        $this->load->model('Pengeluaranunit_model');
        $this->load->model('barang_model');
        $this->load->model('opname_model');
        $this->authmiddleware->check_login();
    }

    public function index()
    {
        $data['permintaan_unit_belum'] = $this->pengeluaran_model->getPermintaanUnitBelum();
        $data['permintaan_unit_sudah'] = $this->pengeluaran_model->getPermintaanUnitSudah();
        $data['permintaan_unit_tolak'] = $this->pengeluaran_model->getPermintaanUnitTolak();
        $this->load->view('admin/pengeluaran/list', $data);
    }

    private function updateBadgeCount()
    {
        $this->cache->save('badge_count', $badgeCount, 300);
    }

    public function getBadgeCountPengeluaran()
    {
        $count = $this->pengeluaran_model->getPermintaanUnitBelumCount();
        echo json_encode(['count' => $count]);
    }

    public function load_data()
    {
        $tab_id = $this->input->post('tab_id');

        switch ($tab_id) {
            case '#navs-pills-top-home':
                $data = $this->pengeluaran_model->getPermintaanUnitBelum();
                break;
            case '#navs-pills-top-profile':
                $data = $this->pengeluaran_model->getPermintaanUnitSudah();
                break;
            case '#navs-pills-top-tolak':
                $data = $this->pengeluaran_model->getPermintaanUnitTolak();
                break;
            default:
                $data = [];
                break;
        }

        echo json_encode(['data' => $data]);
    }


    public function get_permintaan_unit_belum()
    {
        $data['permintaan_unit_belum'] = $this->pengeluaran_model->getPermintaanUnitBelum();
        $this->load->view('admin/pengeluaran/permintaan_unit_belum', $data);
    }

    public function get_permintaan_unit_sudah()
    {
        $data['permintaan_unit_sudah'] = $this->pengeluaran_model->getPermintaanUnitSudah();
        $this->load->view('admin/pengeluaran/permintaan_unit_sudah', $data);
    }

    public function get_permintaan_unit_tolak()
    {
        $data['permintaan_unit_tolak'] = $this->pengeluaran_model->getPermintaanUnitTolak();
        $this->load->view('admin/pengeluaran/permintaan_unit_sudah', $data);
    }

    public function create()
    {
        $data['permintaan'] = $this->pengeluaran_model->getPermintaanDetailById($id_permintaan);

        $this->load->view('admin/pengeluaran/proses_form', $data);
    }

    public function get_batch_barang($kode_barang)
    {
        $query = $this->db->select('*')
            ->from('tbl_batch')
            ->join('tbl_pengadaan', 'tbl_batch.id_pengadaan = tbl_pengadaan.id_pengadaan')
            ->where('tbl_batch.kode_barang', $kode_barang)
            ->get();

        return $query->result_array();
    }

    public function proses($id_permintaan, $id_unit)
    {
        $data['permintaan'] = $this->pengeluaran_model->getPermintaanDetailById($id_permintaan);
        $data['barang_permintaan'] = $this->barang_model->get_all_barang();
        $data_permintaan = $this->pengeluaran_model->getPermintaanDetailById($id_permintaan);
        $data['id_permintaan'] = $id_permintaan;
        $id_user = $data_permintaan[0]['id_user'];

        $timestamp_part = substr(time(), 0, 5);
        $last_id = $this->pengeluaran_model->get_last_id();
        $last_id_penerimaan = $this->pengeluaran_model->get_last_id_penerimaan_unit();

        $next_id = $last_id + 1;
        $next_id_penerimaan = $last_id_penerimaan + 1;
        $data['id_pengeluaran'] = 'IPL' . $timestamp_part . str_pad($next_id, 5, '0', STR_PAD_LEFT);
        $data['id_pn_unit'] = 'IPM' . $timestamp_part . str_pad($next_id_penerimaan, 5, '0', STR_PAD_LEFT);

        $modeGudang = '1';
        $modeUnit = '2';
        $id_unit = $this->session->userdata('id_unit');
        $opname_aktif = $this->opname_model->cekSesiAktifHariIniGudang($modeGudang);
        $opnameUnitAktif = $this->opname_model->cekSesiAktifHariIni($id_unit, $modeUnit);


        $grouped_tabel = [];
        foreach ($data_permintaan as $cd) {
            $kode_barang = $cd['kode_barang'];
            $nama_barang = $cd['nama_barang'];
            $status = $cd['status'];
            $jumlah_permintaan = $cd['jumlah_permintaan'];
            $stok_global = $cd['stok_global'];
            $no_batch = $cd['no_batch'];
            $harga = $cd['harga'];
            $tgl_pengadaan = $cd['tgl_pengadaan'];
            $id_user = $cd['id_user'];
            $unit_asal = $cd['unit_asal'];
            $id_pengeluaran = $cd['id_pengeluaran'];

            $data_stok_unit = $this->pengeluaran_model->get_barang_unit($kode_barang, $id_user);

            // $query_str = $this->db->last_query();
            // echo '<pre>' . htmlspecialchars($query_str) . '</pre>';
            // exit();                             
            if (!empty($data_stok_unit)) {
                foreach ($data_stok_unit as $ds) {
                    $stok_unit = $ds['stok_unit'];

                    $grouped_tabel[] = [
                        'kode_barang' => $kode_barang,
                        'nama_barang' => $nama_barang,
                        'jumlah_permintaan' => $jumlah_permintaan,
                        'stok_gudang' => $stok_global,
                        'no_batch' => $no_batch,
                        'stok_unit' => $stok_unit,
                        'harga' => $harga,
                        'tgl_pengadaan' => $tgl_pengadaan,
                        'id_user' => $id_user,
                        'unit_asal' => $unit_asal,
                        'status' => $status,
                        'id_pengeluaran' => $id_pengeluaran
                    ];
                }
            } else {
                $grouped_tabel[] = [
                    'kode_barang' => $kode_barang,
                    'nama_barang' => $nama_barang,
                    'jumlah_permintaan' => $jumlah_permintaan,
                    'stok_gudang' => $stok_global,
                    'no_batch' => $no_batch,
                    'stok_unit' => NULL,
                    'harga' => $harga,
                    'tgl_pengadaan' => $tgl_pengadaan,
                    'id_user' => $id_user,
                    'unit_asal' => $cd['unit_asal'],
                    'status' => NULL,
                    'id_pengeluaran' => NULL
                ];
            }
        }

        $data['grouped_tabel'] = $grouped_tabel;
        // var_dump($data);

        if ($opname_aktif) {
            $this->session->set_flashdata('error', 'Tidak dapat melakukan permintaan. Gudang RT sedang melakukan Stok Opname.');
            $this->load->view('admin/pengeluaran/proses_form', $data);
            return;
        }

        if ($opnameUnitAktif) {
            $this->session->set_flashdata('error', 'Tidak dapat melakukan permintaan. Unit anda sedang melakukan Stok Opname.');
            $this->load->view('admin/pengeluaran/proses_form', $data);
            return;
        }
        $this->load->view('admin/pengeluaran/proses_form', $data);
    }

    public function detail($id_pengeluaran)
    {
        $data['detail_pengeluaran'] = $this->pengeluaran_model->get_detail_pengeluaran($id_pengeluaran);
        $data['pengeluaran'] = $this->pengeluaran_model->get_pengeluaran_by_id($id_pengeluaran);

        $this->load->view('admin/pengeluaran/detail_form', $data);
    }

    public function detail_tolak($id_permintaan)
    {
        $data['detail_permintaan'] = $this->pengeluaran_model->detailPenolakan($id_permintaan);
        $data['permintaan'] = $this->pengeluaran_model->detailPenolakanID($id_permintaan);

        $this->load->view('admin/pengeluaran/detail_tolak', $data);
    }

    public function detailTolak($id_permintaan)
    {
        $data['detail_permintaan'] = $this->pengeluaran_model->detailPenolakan($id_permintaan);
        $this->load->view('admin/pengeluaran/detail_form', $data);
    }

    public function tolakPermintaan()
    {
        $id_permintaan = $this->input->post('id_permintaan');
        $id_unit = $this->input->post('id_unit');
        $alsn_tolak = $this->input->post('alsn_tolak');

        if ($id_permintaan && $id_unit && $alsn_tolak) {
            $tolak_permintaan = $this->pengeluaran_model->tolakPermintaanUnit($id_permintaan, $alsn_tolak);
            $cek_unit = $this->pengeluaran_model->cekUnitAsal($id_unit);

            $unit_asal = $cek_unit[0]['unit_asal'];

            if ($tolak_permintaan) {
                $this->session->set_flashdata('success', 'Permintaan unit ' . $unit_asal . ' sudah ditolak!');
            } else {
                $this->session->set_flashdata('error', 'Permintaan unit ' . $unit_asal . ' gagal ditolak!');
            }
        } else {
            $this->session->set_flashdata('error', 'Data tidak lengkap, permintaan tidak dapat diproses!');
        }
        redirect('pengeluaran/index');
    }

    public function proses_pengeluaran()
    {
        $id_permintaan = $this->input->post('id_permintaan');
        $id_pn_unit = $this->input->post('id_pn_unit');
        $id_pengeluaran = $this->input->post('id_pengeluaran');
        $id_trans = $this->input->post('id_trans');
        $tgl_pengeluaran = $this->input->post('tgl_pengeluaran');
        $id_user = $this->input->post('id_user');
        $tgl_trans = $this->input->post('tgl_pengeluaran');
        $id_unit = $this->input->post('id_unit');
        $keranjang_pengeluaran = json_decode($this->input->post('keranjang_pengeluaran'), true);
        $user_id = $this->session->userdata('id_user');
        $modeGudang = '1';
        $modeUnit = '2';
        $id_unit_gudang = $this->session->userdata('id_unit');
        $opname_aktif = $this->opname_model->cekSesiAktifHariIniGudang($modeGudang);
        $opnameUnitAktif = $this->opname_model->cekSesiAktifHariIni($id_unit_gudang, $modeUnit);

        if ($opname_aktif) {
            $this->session->set_flashdata('error', 'Tidak dapat memproses pengeluaran. Sedang melakukan Stok Opname.');
            redirect('pengeluaran/proses/' . $id_permintaan . '/' . $user_id);
            return;
        }

        if ($opnameUnitAktif) {
            $this->session->set_flashdata('error', 'Tidak dapat melakukan permintaan. Unit anda sedang melakukan Stok Opname.');
            redirect('pengeluaran/proses/' . $id_permintaan . '/' . $user_id);
            return;
        }

        if (empty($keranjang_pengeluaran)) {
            $this->session->set_flashdata('error', 'Harap lengkapi semua data pengeluaran.');
            redirect('pengeluaran/proses/' . $id_permintaan . '/' . $user_id);
        }

        $data_pengeluaran = array(
            'id_pengeluaran' => $id_pengeluaran,
            'id_permintaan' => $id_permintaan,
            'tgl_pengeluaran' => $tgl_pengeluaran,
            'id_user' => $id_user,
        );

        $result = $this->pengeluaran_model->simpanDataPengeluaran($keranjang_pengeluaran, $data_pengeluaran);

        $data_penerimaan_unit = array(
            'id_pn_unit' => $id_pn_unit,
            'tgl_masuk' => $tgl_pengeluaran,
            'id_user' => $id_user
        );

        $this->pengeluaran_model->insert_penerimaan_unit($data_penerimaan_unit);

        $timestamp_part = substr(time(), 0, 5);
        $last_id = $this->Pengeluaranunit_model->get_last_id_trans_unit();
        $next_id = $last_id + 1;
        $id_trans_unit = 'TRU' . $timestamp_part . str_pad($next_id, 5, '0', STR_PAD_LEFT);

        if ($result) {
            foreach ($keranjang_pengeluaran as $item) {
                $stok_awal = $this->Pengeluaranunit_model->viewStokUnit($item['kode_barang'], $id_user);
                $sisa_gabung = $stok_awal + $item['jumlah_pengeluaran'];

                $data_trans_unit = array(
                    'id_trans' => $id_trans_unit,
                    'id_pn_unit' => $id_pn_unit,
                    'tgl_trans' => $tgl_pengeluaran,
                    'id_user' => $id_user,
                    'id_unit' => $id_unit,
                    'stok_awal' => $stok_awal,
                    'kode_barang' => $item['kode_barang'],
                    'jml_masuk' => $item['jumlah_pengeluaran'],
                    'jml_pengeluaran' => 0,
                    'sisa' => $sisa_gabung
                );
                $this->Pengeluaranunit_model->insert_trans_unit($data_trans_unit);

                $this->pengeluaran_model->kurangiStokBatch($item['kode_barang'], $item['jumlah_pengeluaran'], $id_pengeluaran, $tgl_pengeluaran);
                $this->pengeluaran_model->kurangiStokGlobal($item['kode_barang'], $item['jumlah_pengeluaran']);
                $this->pengeluaran_model->updateStatusPermintaan($item['id_permintaan'], $item['kode_barang'], $item['jumlah_pengeluaran']);
                $data_barang_unit = array(
                    'tgl_masuk_unit' => $tgl_pengeluaran,
                    'kode_barang'  => $item['kode_barang'],
                    'stok_unit' => $item['jumlah_pengeluaran'],
                    'id_user' => $item['id_user'],
                    'id_unit' => $id_unit,
                );

                $this->pengeluaran_model->insert_or_update_barang_unit($data_barang_unit);

                $data_detail_penerimaan_unit = array(
                    'id_pn_unit' => $id_pn_unit,
                    'id_user' => $id_user,
                    'kode_barang' => $item['kode_barang'],
                    'jml_masuk' => $item['jumlah_pengeluaran'],
                );

                $this->pengeluaran_model->insert_detail_penerimaan_unit($data_detail_penerimaan_unit);
            }
        }

        if ($result) {
            $this->session->set_flashdata('success', 'Data pengeluaran berhasil disimpan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan data pengeluaran. Stok barang tidak mencukupi.');
        }

        redirect('pengeluaran/index');
    }
}
