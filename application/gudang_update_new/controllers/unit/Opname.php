<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Opname extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('AuthMiddleware');
        $this->load->model('Opname_model');
        $this->load->model('Barang_model');
        $this->load->model('pengeluaran_model');
        $this->load->library('form_validation');
        $this->authmiddleware->check_login();
    }

    public function index()
    {
        $data['id_user'] = $this->session->userdata('id_user');
        $data['unit_asal'] = $this->session->userdata('unit_asal');
        $data['id_unit'] = $this->session->userdata('id_unit');
        $this->load->view('unit/opname/opname_form', $data);
    }

    public function index_cetakOpname()
    {
        $id_user = $this->session->userdata('id_user');
        $data['data_opname'] = $this->Opname_model->data_opname_unit($id_user);
        $data['currentYear'] = date("Y");
        $this->load->view('unit/opname/opname_cetak', $data);
    }

    public function get_barang_by_jenis()
    {
        $jenis_barang = $this->input->post('jenis_barang');
        $id_user = $this->session->userdata('id_user');

        $data_barang = $this->Opname_model->get_data_permintaan_unit($jenis_barang, $id_user);
        // var_dump($data_barang); die();
        echo json_encode($data_barang);
    }

    public function proses()
    {
        $prosesOpname = json_decode($this->input->post('prosesOpname'), true);
        if (empty($prosesOpname)) {
            $this->session->set_flashdata('error', 'Tidak ada barang yang diopname!');
        } else {
            $allUpdatesSuccessful = $this->Opname_model->updateStokOpnameUnit($prosesOpname);
            if ($allUpdatesSuccessful) {
                $this->session->set_flashdata('success', 'Data Opname berhasil disimpan.');
            } else {
                $this->session->set_flashdata('error', 'Gagal menyimpan data Opname.');
            }
        }
        // echo '<pre>';
        // var_dump($allUpdatesSuccessful);
        // echo '</pre>'; 
        redirect('unit/opname/index');
    }


    public function viewStokOpname()
    {
        $id_unit = $this->session->userdata('id_unit');
        $mode = '2';
        $data_opname = $this->Opname_model->cekSesiAktifHariIniDetailUnit($id_unit, $mode);
        $data = $this->Opname_model->get_opname_unit($id_unit);

        $datafull = [
            'data_opname' => $data_opname,
            'data_barang' => $data
        ];

        echo json_encode($datafull);
    }



    public function getSesiOpnameAjax()
    {
        $id_unit = $this->session->userdata('id_unit');
        $modeUnit = '2';
        $data = $this->Opname_model->getSesiOpnameUnit($id_unit, $modeUnit);
        echo json_encode(['status' => true, 'data' => $data]);
    }

    public function insertSesiOpname()
    {
        $id_unit = $this->session->userdata('id_unit');
        $id_user = $this->session->userdata('id_user');
        $mode = '2';

        $sesi_aktif = $this->Opname_model->cekSesiAktifHariIni($id_unit, $mode);

        if ($sesi_aktif) {
            echo json_encode(['status' => 'exists']);
        } else {
            $data = [
                'id_user' => $id_user,
                'id_unit' => $id_unit,
                'tgl_aktif' => date('Y-m-d H:i:s'),
                'mode' => $mode,
                'status' => 'yes'
            ];

            $inserted = $this->Opname_model->insertSesiOpname($data);
            echo json_encode(['status' => $inserted ? 'success' : 'error']);
        }
    }

    public function selesaiOpname()
    {
        $id_unit = $this->session->userdata('id_unit');

        $data = [
            'id_unit' => $id_unit,
            'status' => 'no'
        ];

        $updated = $this->Opname_model->updateSelesaiOpname($data);

        echo json_encode(['status' => $updated ? 'success' : 'error']);
    }

    public function viewBarangOpname($kode_barang, $id_unit)
    {
        $mode = '2';

        $data_opname = $this->Opname_model->cekSesiAktifHariIniDetailUnit($id_unit, $mode);
        $data = $this->Opname_model->getDetailOpnameUnit($kode_barang, $id_unit);
        $datafull = [
            'data_opname' => $data_opname,
            'data_barang' => $data
        ];
        echo json_encode($datafull);
    }

    public function deleteBarangOpnameUnit($kode_barang, $id_unit)
    {
        $result = $this->Opname_model->deleteBarangUnit($kode_barang, $id_unit);
        if ($result) {
            echo json_encode(['status' => true, 'message' => 'Barang berhasil dihapus']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal menghapus barang']);
        }
    }

    public function simpanStokOpname()
    {
        $id_unit     = $this->session->userdata('id_unit');
        $kode_barang   = $this->input->post('kode_barang');
        $stok_unit    = $this->input->post('stok_awal');
        $stok_fisik    = $this->input->post('stok_fisik');
        $id_sesi       = $this->input->post('id_ses_opname');
        $id_user       = $this->session->userdata('id_user');

        if (empty($kode_barang) || empty($id_unit)) {
            echo json_encode(['status' => false, 'message' => 'Data barang tidak lengkap.']);
            return;
        }
        if (empty($id_sesi)) {
            echo json_encode(['status' => false, 'message' => 'ID Sesi Opname tidak ditemukan.']);
            return;
        }
        if (empty($id_user)) {
            echo json_encode(['status' => false, 'message' => 'ID User tidak ditemukan.']);
            return;
        }

        $selisih       = (int)$stok_fisik - (int)$stok_unit;

        $data = [
            'id_unit'      => $id_unit,
            'kode_barang'  => $kode_barang,
            'stok_sistem'   => $stok_unit,
            'stok_fisik'   => $stok_fisik,
            'selisih'      => $selisih,
            'tgl_opname'   => date('Y-m-d H:i:s'),
            'id_ses_opname' => $id_sesi,
            'id_user'       => $id_user
        ];

        $simpan = $this->Opname_model->addPendingStokUnitUpdate($data, $id_sesi, $id_user);

        echo json_encode([
            'status'  => $simpan,
            'message' => $simpan ? 'Data opname disimpan sementara.' : 'Gagal menyimpan data opname sementara.'
        ]);
    }

    public function updateStokOpname()
    {
        if ($this->input->method() !== 'post') {
            return $this->output->set_content_type('application/json')->set_output(json_encode([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: Server gagal memproses permintaan!'
            ]));
        }

        $modeUnit = '2';
        $id_unit    = $this->session->userdata('id_unit');
        $id_user    = $this->session->userdata('id_user');
        $opname     = $this->Opname_model->cekSesiAktifHariIniDetails($id_unit, $modeUnit);
        $id_session = $opname['id'] ?? null;

        if (!$id_session || !$id_user) {
            return $this->output->set_content_type('application/json')->set_output(json_encode([
                'status' => 'error',
                'message' => 'ID sesi opname atau user tidak ditemukan.'
            ]));
        }

        $pendingData = $this->Opname_model->getPendingStokUnitUpdates($id_session, $id_unit);
        $dataBarang  = $this->Opname_model->get_opname_unit($id_unit);

        $totalItems = count($dataBarang);
        // $processed = 0;
        // $progressFile = APPPATH . "progress/progress_opname_{$id_user}.json";

        // if (!is_dir(APPPATH . 'progress')) {
        //     mkdir(APPPATH . 'progress', 0777, true);
        // }

        $pendingMap = [];
        foreach ($pendingData as $item) {
            $key = $item['kode_barang'] . '_' . $item['id_unit'];
            $pendingMap[$key] = $item;
        }

        $itemsUpdated = 0;
        $errors = [];

        foreach ($dataBarang as $item) {
            $kode_barang = $item->kode_barang;
            $stok_unit   = $item->stok_unit;
            $tgl_opname  = date('Y-m-d H:i:s');

            $key = $kode_barang . '_' . $id_unit;

            if (isset($pendingMap[$key])) {
                $stok_fisik  = $pendingMap[$key]['stok_fisik'];
                $stok_sistem = $pendingMap[$key]['stok_sistem'];
                $selisih     = $pendingMap[$key]['selisih'];
                $tgl_opname  = $pendingMap[$key]['tgl_opname'];
            } else {
                $stok_fisik  = $stok_unit;
                $stok_sistem = $stok_unit;
                $selisih     = 0;
            }

            if (!is_null($stok_fisik)) {
                $this->Barang_model->updateStokOpnameUnit(
                    $kode_barang,
                    $id_unit,
                    $stok_fisik,
                    $tgl_opname
                );
            }
            $id_opname = $this->Opname_model->generateNewIdUnit();
            $this->Opname_model->simpanSatuRecordOpnameUnit([
                'id_opname'     => $id_opname,
                'id_unit'       => $id_unit,
                'id_ses_opname' => $id_session,
                'kode_barang'   => $kode_barang,
                'stok_sistem'    => $stok_sistem,
                'stok_fisik'    => $stok_fisik,
                'selisih'       => $selisih,
                'tgl_opname'    => $tgl_opname,
                'id_user'       => $id_user
            ]);

            $selisih_masuk = 0;
            $selisih_keluar = 0;
            if ($stok_fisik > $stok_sistem) {
                $selisih_masuk = $stok_fisik - $stok_sistem;
            } elseif ($stok_fisik < $stok_sistem) {
                $selisih_keluar = $stok_sistem - $stok_fisik;
            }

            $last_id = $this->Opname_model->get_idTransUnit();
            if ($last_id) {
                $tahun = date('Y');
                $tahun_db = substr($last_id->id, 0, 4);
                $urutan = substr($last_id->id, 4);
                $new_id = ($tahun == $tahun_db) ? ($last_id->id + 1) : $tahun . '00000001';
            } else {
                $new_id = date('Y') . '00000001';
            }

            $this->Opname_model->simpanTransBarangOpnameUnit([
                'id_trans' => $new_id,
                'jenis_trans' => '3',
                'tgl_trans' => date('Y-m-d'),
                'id_opname' => $id_opname,
                'id_unit' => $id_unit,
                'id_user' => $id_user,
                'kode_barang' => $kode_barang,
                'stok_awal' => $stok_unit,
                'jml_masuk' => $selisih_masuk,
                'jml_pengeluaran' => $selisih_keluar,
                'sisa' => $stok_unit - $selisih_keluar + $selisih_masuk,
            ]);


            $itemsUpdated++;
            // $processed++;

            // file_put_contents($progressFile, json_encode([
            //     'total' => $totalItems,
            //     'processed' => $processed
            // ]));
        }

        // if (file_exists($progressFile)) {
        //     unlink($progressFile);
        // }

        $this->Opname_model->clearPendingStokUnitUpdates($id_session, $id_unit);
        $this->Opname_model->updateSelesaiOpnames($id_session, 'no');

        return $this->output->set_content_type('application/json')->set_output(json_encode([
            'status'  => 'success',
            'message' => "Opname selesai. Barang diproses: $itemsUpdated",
            'errors'  => $errors
        ]));
    }

    public function getDetailSesiOpname($id)
    {
        $data = $this->Opname_model->getDetailSesiOpnameUnit($id);
        echo json_encode(['status' => true, 'data' => $data]);
    }

    public function printLapOpnameUnitBySesi($id_ses_opname)
    {
        $data['laporan'] = $this->Opname_model->getLapOpnameUnitBySesi($id_ses_opname);

        header("Content-type: application/vnd-ms-excel");
        header("Content-Disposition: attachment; filename=Laporan_Opname_" . $id_ses_opname . ".xls");

        $this->load->view('reports/laporan_opname_unit', $data);
    }

    public function cetak_opname()
    {

        $bulan = $this->input->post('bulan_opname');
        $tahun = $this->input->post('tahun_opname');
        $id_user = $this->session->userdata('id_user');

        if (empty($bulan) || empty($tahun)) {
            $this->session->set_flashdata('error', 'Silahkan pilih bulan dan tahun terlebih dahulu.');
            redirect('unit/opname/index_cetakOpname');
        } else {
            $tgl_awal = $tahun . '-' . $bulan . '-01';
            $tgl_akhir = date("Y-m-t", strtotime($tgl_awal));

            $dataOpnameUnit = $this->Opname_model->cetakOpnameBarangUnit($id_user, $tgl_awal, $tgl_akhir);

            if (!empty($dataOpnameUnit)) {
                $unit_asal = $dataOpnameUnit[0]['unit_asal'];
            } else {
                $unit_asal = '';
            }

            $nama_bulan = array(
                '01' => "JANUARI",
                '02' => "FEBRUARI",
                '03' => "MARET",
                '04' => "APRIL",
                '05' => "MEI",
                '06' => "JUNI",
                '07' => "JULI",
                '08' => "AGUSTUS",
                '09' => "SEPTEMBER",
                '10' => "OKTOBER",
                '11' => "NOVEMBER",
                '12' => "DESEMBER"
            );

            $data['nama_bulan_opname'] = $nama_bulan[$bulan];
            $data['tahun_opname'] = $tahun;
            $data['unit_asal'] = $unit_asal;
            $data['data_opname'] = $dataOpnameUnit;

            $this->load->view('unit/reports/laporan_opname', $data);
        }
    }
}
