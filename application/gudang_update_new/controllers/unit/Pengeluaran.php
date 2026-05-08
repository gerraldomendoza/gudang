<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengeluaran extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('AuthMiddleware');
        $this->load->model('Pengeluaranunit_model');
        $this->load->model('pengeluaran_model');
        $this->load->model('barang_model');
        $this->load->model('opname_model');
        $this->load->library('form_validation');
        $this->authmiddleware->check_login();
    }

    public function index()
    {
        $user_id = $this->session->userdata('id_user');
        $status = '1';
        $data['stok_unit'] = $this->Pengeluaranunit_model->get_stok_unit($user_id, $status);
        $this->load->view('unit/pengeluaran/list', $data);
    }

    public function ajax_get_stok()
    {
        $kode_barang = $this->input->post('kode_barang');
        $id_unit = $this->session->userdata('id_unit');
        $status = '1';
        $data['stok_unit'] = $this->Pengeluaranunit_model->ajax_get_stok_unit($id_unit, $kode_barang);
        $data_ajax_stok = $this->Pengeluaranunit_model->ajax_get_stok_unit($id_unit, $kode_barang);
        echo json_encode($data_ajax_stok);
    }

    public function kartu_stok()
    {
        $this->load->view('unit/pengeluaran/kartu_stok');
    }

    public function get_permintaan_unit_sudah()
    {
        $data['permintaan_unit_sudah'] = $this->pengeluaran_model->getPermintaanUnitSudah();
        $this->load->view('admin/pengeluaran/permintaan_unit_sudah', $data);
    }


    public function create()
    {
        $user_id = $this->session->userdata('id_user');
        $data['id_unit'] = $this->session->userdata('id_unit');
        $id_unit = $this->session->userdata('id_unit');
        $status = '1';
        $data['stok_unit'] = $this->Pengeluaranunit_model->get_stok_unit_perBarang($id_unit, $status);
        $modeUnit = '2';
        $opnameUnitAktif = $this->opname_model->cekSesiAktifHariIni($id_unit, $modeUnit);

        if ($opnameUnitAktif) {
            $this->session->set_flashdata('error', 'Tidak dapat melakukan pengeluaran. Unit anda sedang melakukan Stok Opname.');
            $this->load->view('unit/pengeluaran/proses_form', $data);
            return;
        }

        $this->load->view('unit/pengeluaran/proses_form', $data);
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

    public function getDatatablePengeluaranUnit()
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

        if (empty($postData['startDate']) || empty($postData['endDate'])) {
            echo json_encode([
                "draw" => intval($postData['draw']),
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => []
            ]);
            return;
        }

        try {
            $dataRecords = $this->Pengeluaranunit_model->getDatatablePengeluaranUnit($postData);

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

    public function proses($id_permintaan, $id_user)
    {
        $data['permintaan'] = $this->pengeluaran_model->getPermintaanDetailById($id_permintaan);
        $data['barang_permintaan'] = $this->barang_model->get_all_barang();
        $data_permintaan = $this->pengeluaran_model->getPermintaanDetailById($id_permintaan);

        $grouped_tabel = [];

        foreach ($data_permintaan as $cd) {
            $kode_barang = $cd['kode_barang'];
            $nama_barang = $cd['nama_barang'];
            $jumlah_permintaan = $cd['jumlah_permintaan'];
            $no_batch = $cd['no_batch'];
            $harga = $cd['harga'];
            $tgl_pengadaan = $cd['tgl_pengadaan'];
            $id_user = $cd['id_user'];

            $data_stok_unit = $this->pengeluaran_model->getPermintaanDetailByKodeBarangAndUser($kode_barang, $id_user);

            if (!empty($data_stok_unit)) {
                foreach ($data_stok_unit as $ds) {
                    $status = $ds['status'];
                    $stok_unit = $ds['stok_unit'];
                    $unit_asal = $ds['unit_asal'];
                    $id_pengeluaran = $ds['id_pengeluaran'];

                    $grouped_tabel[] = [
                        'kode_barang' => $kode_barang,
                        'nama_barang' => $nama_barang,
                        'jumlah_permintaan' => $jumlah_permintaan,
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
        // var_dump($grouped_tabel);
        $this->load->view('admin/pengeluaran/proses_form', $data);
    }

    public function detail($id_pengeluaran)
    {
        $data['detail_pengeluaran'] = $this->pengeluaran_model->get_detail_pengeluaran($id_pengeluaran);
        $data['pengeluaran'] = $this->pengeluaran_model->get_pengeluaran_by_id($id_pengeluaran);

        $this->load->view('admin/pengeluaran/detail_form', $data);
    }

    public function proses_pengeluaran()
    {
        $tgl_pengeluaran = $this->input->post('tgl_pengeluaran');
        $kode_barang = $this->input->post('kode_barang');
        $jml_pengeluaran = $this->input->post('jml_pengeluaran');
        $user_id = $this->session->userdata('id_user');
        $detail_pengeluaran_unit = $this->input->post('detail_pengeluaran_unit_');
        $id_unit = $this->session->userdata('id_unit');

        $timestamp_part = substr(time(), 0, 5);
        $last_id = $this->Pengeluaranunit_model->get_last_id_trans_unit();
        $next_id = $last_id + 1;
        $id_trans_unit = 'TRU' . $timestamp_part . str_pad($next_id, 5, '0', STR_PAD_LEFT);

        $year = date('Y');
        $last_id = $this->Pengeluaranunit_model->get_last_id();
        $next_id = $last_id + 1;
        $id_pl_unit = $year . str_pad($next_id, 7, '0', STR_PAD_LEFT);

        $modeUnit = '2';
        $id_unit = $this->session->userdata('id_unit');
        $opnameUnitAktif = $this->opname_model->cekSesiAktifHariIni($id_unit, $modeUnit);

        if ($opnameUnitAktif) {
            $this->session->set_flashdata('error', 'Tidak dapat melakukan pengeluaran. Unit anda sedang melakukan Stok Opname.');
            redirect('unit/pengeluaran/create');
            return;
        }

        if (empty($this->input->post('detail_pengeluaran_unit_'))) {
            $this->session->set_flashdata('error', 'Belum ada barang yang ditambahkan!!.');
            redirect('unit/pengeluaran/create');
            return;
        }

        $this->form_validation->set_rules('tgl_pengeluaran', 'Tanggal Pengeluaran', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            $this->create();
        } else {
            foreach ($detail_pengeluaran_unit as $item) {
                $kode_barang = $item['kode_barang'];
                $jml_pengeluaran = $item['jml_pengeluaran'];
                $stok_sufficient = $this->Pengeluaranunit_model->cekStokBatch($kode_barang, $id_unit, $jml_pengeluaran);
                if (!$stok_sufficient) {
                    $this->session->set_flashdata('error', 'Stok barang tidak mencukupi!!.');
                    redirect('unit/pengeluaran/create');
                    return;
                }
            }

            $data_pengeluaran = array(
                'id_pl_unit' => $id_pl_unit,
                'tgl_pengeluaran' => $tgl_pengeluaran,
                'id_user' => $user_id,
                'id_unit' => $id_unit
            );

            $insert_pengeluaran = $this->Pengeluaranunit_model->simpanDataPengeluaran($data_pengeluaran);

            if ($insert_pengeluaran) {
                // stok berjalan per kode_barang
                $runningStok = [];

                // siapkan dasar pembuatan id_trans unik per baris
                $timestamp_part = substr(time(), 0, 5);
                $base_last_id = (int) $this->Pengeluaranunit_model->get_last_id_trans_unit();
                $seq = 0;

                foreach ($detail_pengeluaran_unit as $detail) {
                    $kode = $detail['kode_barang'];
                    $keluar = (int) $detail['jml_pengeluaran'];
                    $ket = $detail['ket'];
                    $tgl_row = $detail['tgl_pengeluaran'];

                    // stok_awal untuk baris ini:
                    // - kalau sudah ada runningStok utk kode tsb, pakai itu
                    // - kalau belum, fallback ke stok_unit dari detail (atau bisa ambil dari DB sesuai kebutuhanmu)
                    $stok_awal = array_key_exists($kode, $runningStok)
                        ? (int)$runningStok[$kode]
                        : (int)$detail['stok_unit'];

                    // guard sederhana (opsional)
                    if ($stok_awal < $keluar) {
                        $this->session->set_flashdata('error', 'Stok tidak mencukupi untuk ' . $kode);
                        redirect('unit/pengeluaran/create');
                        return;
                    }

                    // hitung sisa & update runningStok
                    $sisa = $stok_awal - $keluar;
                    $runningStok[$kode] = $sisa;

                    // id_trans unik per baris
                    $seq++;
                    $id_trans_unit_row = 'TRU' . $timestamp_part . str_pad($base_last_id + $seq, 5, '0', STR_PAD_LEFT);

                    // insert ke tbl_trans_unit (pakai stok_awal berjalan & sisa yg baru)
                    $data_trans_unit = [
                        'id_trans'        => $id_trans_unit_row,
                        'id_pl_unit'      => $id_pl_unit,
                        'tgl_trans'       => $tgl_row,
                        'id_user'         => $user_id,
                        'id_unit'         => $id_unit,
                        'stok_awal'       => $stok_awal,
                        'kode_barang'     => $kode,
                        'jml_masuk'       => 0,
                        'jml_pengeluaran' => $keluar,
                        'ket'             => $ket,
                        'sisa'            => $sisa,
                        'jenis_trans'     => '2' // kalau kolom ini memang ada di tabelmu
                    ];
                    $this->Pengeluaranunit_model->insert_trans_unit($data_trans_unit);

                    // detail pengeluaran (tetap)
                    $data_detail_pengeluaran = [
                        'id_pl_unit'      => $id_pl_unit,
                        'kode_barang'     => $kode,
                        'jml_pengeluaran' => $keluar,
                        'id_user'         => $user_id,
                        'id_unit'         => $id_unit,
                        'ket'             => $ket
                    ];
                    $this->Pengeluaranunit_model->insert_batch($id_pl_unit, $data_detail_pengeluaran);

                    // kurangi stok unit/batch (fungsi milikmu)
                    $this->Pengeluaranunit_model->kurangiStokBatch($kode, $id_unit, $keluar);
                }
            } else {
                $this->session->set_flashdata('error', 'Gagal melakukan proses pengeluaran barang!!.');
                redirect('unit/pengeluaran/create');
                return;
            }


            $this->session->set_flashdata('success', 'Data Pengadaan Berhasil Tersimpan.');
            redirect('unit/pengeluaran/index');
        }
    }
}
