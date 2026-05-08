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
        // date_default_timezone_set('Asia/Jakarta');
        $this->authmiddleware->check_login();
    }

    public function index()
    {
        $data['data_opname'] = $this->Opname_model->data_opname();
        $this->load->view('admin/opname/opname_form', $data);
    }

    public function index_cetakOpname()
    {
        $id_unit = $this->session->userdata('id_unit');
        $modeGudang = '1';
        $data['data_opname'] = $this->Opname_model->data_opname();
        $getIdSesiOpname = $this->Opname_model->getSesiOpnameCetak($id_unit, $modeGudang);
        $data['id_ses_opname'] = $getIdSesiOpname['id'];
        $data['currentYear'] = date("Y");
        $this->load->view('admin/opname/opname_cetak', $data);
    }

    public function opname_turt()
    {
        $data['data_opname'] = $this->Opname_model->data_opname();
        $data['unit_asal'] = $this->session->userdata('unit_asal');
        $data['id_unit'] = $this->session->userdata('id_unit');
        $data['id_user'] = $this->session->userdata('id_user');
        $this->load->view('admin/opname/opname_form_gudang', $data);
    }

    public function get_barang_by_jenis()
    {
        $jenis_barang = $this->input->post('jenis_barang');

        $data_barang = $this->Opname_model->getBarangByJenisAndMonth($jenis_barang);

        if (empty($data_barang)) {
            $data_barang_belum_opaname = $this->Opname_model->getBarangWithNullOpname($jenis_barang);
            // echo '<pre>';
            // var_dump($data_barang_belum_opaname);
            // echo '</pre>';  
            // var_dump($data_barang_belum_opaname); die();
            echo json_encode($data_barang_belum_opaname);
        } else {
            echo json_encode($data_barang);
        }
    }

    public function printLapOpnameBySesi($id_ses_opname)
    {
        $data['laporan'] = $this->Opname_model->getLapOpnameBySesi($id_ses_opname);

        header("Content-type: application/vnd-ms-excel");
        header("Content-Disposition: attachment; filename=Laporan_Opname_" . $id_ses_opname . ".xls");

        $this->load->view('reports/laporan_opname', $data);
    }

    public function getSesiOpnameAjax()
    {
        $id_unit = $this->session->userdata('id_unit');
        $modeGudang = '1';
        $data = $this->Opname_model->getSesiOpname($id_unit, $modeGudang);
        echo json_encode(['status' => true, 'data' => $data]);
    }

    public function getDetailSesiOpname($id)
    {
        $data = $this->Opname_model->getDetailSesiOpname($id);
        echo json_encode(['status' => true, 'data' => $data]);
    }

    public function simpanStokOpname()
    {
        $kode_barang   = $this->input->post('kode_barang');
        $id_batch      = $this->input->post('id_batch');
        $stok_batch    = $this->input->post('stok_batch');
        $stok_fisik    = $this->input->post('stok_fisik');
        $no_batch      = $this->input->post('no_batch');
        $id_sesi       = $this->input->post('id_ses_opname');

        $date = date('Y');
        $last_id = $this->Opname_model->get_last_id();

        $next_id = $last_id + 1;
        $data['id_opname'] = $date . str_pad($next_id, 8, '0', STR_PAD_LEFT);

        $selisih       = (int)$stok_fisik - (int)$stok_batch;

        $data = [
            'id_opname'    => $data['id_opname'],
            'kode_barang'  => $kode_barang,
            'id_batch'     => $id_batch,
            'stok_batch'   => $stok_batch,
            'stok_fisik'   => $stok_fisik,
            'selisih'      => $selisih,
            'no_batch'     => $no_batch,
            'id_ses_opname' => $id_sesi,
            'tgl_opname'   => date('Y-m-d')
        ];

        $simpan = $this->Opname_model->simpanDataOpname($data);

        if ($simpan) {
            echo json_encode(['status' => true]);
        } else {
            echo json_encode(['status' => false, 'message' => 'Database error']);
        }
    }

    public function proses()
    {
        $prosesOpname = json_decode($this->input->post('prosesOpname'), true);
        if (empty($prosesOpname)) {
            $this->session->set_flashdata('error', 'Tidak ada data yang diopname!.');
            redirect('opname/index');
        }

        $result = $this->Opname_model->simpanDataOpname($prosesOpname);

        if ($result) {
            $allUpdatesSuccessful = true;
            foreach ($prosesOpname as $item) {
                $updateResult = $this->Barang_model->updateStokOpname($item['kode_barang'], $item['id_batch'], $item['stok_real'], $item['tgl_opname']);
                if (!$updateResult) {
                    $allUpdatesSuccessful = false;
                    break;
                }
            }

            if ($allUpdatesSuccessful) {
                $this->session->set_flashdata('success', 'Data Opname berhasil disimpan.');
            } else {
                $this->session->set_flashdata('error', 'Gagal menyimpan data Opname.');
            }
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan data Opname.');
        }

        redirect('opname/index');
    }

    public function proses_opname()
    {
        $kode_barang   = $this->input->post('kode_barang');
        $id_batch      = $this->input->post('id_batch');
        $stok_fisik    = $this->input->post('stok_fisik');
        $stok_sistem   = $this->input->post('stok_batch');
        $no_batch      = $this->input->post('no_batch');
        $selisih       = $this->input->post('selisih');
        $id_ses_opname = $this->input->post('id_ses_opname');
        $tgl_opname    = date('Y-m-d H:i:s');
        $id_user       = $this->session->userdata('id_user');

        if (empty($kode_barang) || empty($id_batch) || !isset($stok_fisik)) {
            echo json_encode(['status' => false, 'message' => 'Data barang tidak lengkap.']);
            return;
        }
        if (empty($id_ses_opname)) {
            echo json_encode(['status' => false, 'message' => 'ID Sesi Opname tidak ditemukan.']);
            return;
        }
        if (empty($id_user)) {
            echo json_encode(['status' => false, 'message' => 'ID User tidak ditemukan.']);
            return;
        }

        $data_pending = [
            'id_ses_opname' => $id_ses_opname,
            'id_user'       => $id_user,
            'kode_barang'   => $kode_barang,
            'id_batch'      => $id_batch,
            'no_batch'      => $no_batch,
            'stok_sistem'   => $stok_sistem,
            'stok_fisik'    => $stok_fisik,
            'selisih'       => $selisih,
            'tgl_opname'    => $tgl_opname,
            'jenis_so'      => '1', //1 opname gudang besar
        ];

        $saved = $this->Opname_model->addPendingStokUpdate($data_pending, $id_ses_opname, $id_user);

        echo json_encode([
            'status'  => $saved,
            'message' => $saved ? 'Data opname disimpan sementara.' : 'Gagal menyimpan data opname sementara.'
        ]);
    }

    public function getSesiOpname()
    {
        $id_unit = $this->session->userdata('id_unit');
        $modeGudang = '1';
        $data = $this->Opname_model->cekSesiAktifHariIniDetail($id_unit, $modeGudang);
        echo json_encode(['status' => true, 'data' => $data]);
    }

    public function getSesiOpnameUnit()
    {
        $id_unit = $this->session->userdata('id_unit');
        $modeUnit = '2';
        $data = $this->Opname_model->cekSesiAktifHariIniDetail($id_unit, $modeUnit);
        echo json_encode(['status' => true, 'data' => $data]);
    }

    public function prosesBarangMasuk()
    {
        $kode_barang   = $this->input->post('kode_barang_sel');
        $no_kontrak    = $this->input->post('no_kontrak_sel');
        $no_faktur     = $this->input->post('no_fakturAdd');
        $id_supplier   = $this->input->post('id_supplierAdd');
        $stok_fisik    = str_replace(',', '.', $this->input->post('stok_fisikAdd'));
        $stok_sistem   = $this->input->post('stok_batchAdd');
        $no_batch      = $this->input->post('no_batchAdd');
        $selisih       = $this->input->post('selisihAdd');
        $harga         = str_replace(',', '.', $this->input->post('hargaAdd'));
        $id_ses_opname = $this->input->post('id_ses_opnameAdd');
        $tgl_opname    = date('Y-m-d H:i:s');
        $tglMasukBarang = $this->input->post('tgl_pengadaanAdd');
        $id_user       = $this->session->userdata('id_user');

        if (empty($kode_barang) || $stok_fisik === '') {
            echo json_encode(['status' => false, 'message' => 'Data barang tidak lengkap.']);
            return;
        }
        if ($harga === '') {
            echo json_encode(['status' => false, 'message' => 'Harga tidak boleh kosong.']);
            return;
        }
        if (empty($id_ses_opname)) {
            echo json_encode(['status' => false, 'message' => 'ID Sesi Opname tidak ditemukan.']);
            return;
        }
        if (empty($id_user)) {
            echo json_encode(['status' => false, 'message' => 'ID User tidak ditemukan.']);
            return;
        }
        if (empty($no_kontrak)) {
            echo json_encode(['status' => false, 'message' => 'No Kontrak harus di pilih.']);
            return;
        }
        if (empty($tglMasukBarang)) {
            echo json_encode(['status' => false, 'message' => 'Tanggal masuk barang tidak boleh kosong.']);
            return;
        }


        $id_pengadaan = $this->Opname_model->generate_id_pengadaan();

        $dataInputBatch = [
            'id_pengadaan'  => $id_pengadaan,
            'tgl_pengadaan' => $tglMasukBarang,
            'no_batch'      => $no_batch,
            'kode_barang'   => $kode_barang,
            'stok_batch'   => $stok_fisik,
            'harga'         => $harga,
        ];

        $this->db->insert('tbl_batch', $dataInputBatch);
        $id_batch =  $this->db->insert_id();
        $query = $this->db->get('tbl_batch');
        $total_stok = $query->row()->stok_batch;

        $this->db->set('stok_global', $total_stok);
        $this->db->where('kode_barang', $kode_barang);
        $this->db->update('tbl_barang');

        $this->db->trans_begin();
        $dataInputKontrakDetail = [
            'no_kontrak' => $no_kontrak,
            'no_faktur' => $no_faktur,
            'kode_barang' => $kode_barang,
            'jml_brg_kontrak' => $stok_fisik,
            'jml_brg_terima' => $stok_fisik,
            'harga' => $harga
        ];

        $this->Opname_model->insertDetailKontrakOpname($dataInputKontrakDetail);

        $dataInputPengadaan = [
            'id_pengadaan' => $id_pengadaan,
            'tgl_pengadaan' => $tglMasukBarang,
            'id_supplier' => $id_supplier,
            'id_user' => $id_user,
            'no_batch' => $no_batch
        ];

        $this->Opname_model->insertPengadaanOpname($dataInputPengadaan);

        $dataInputPengadaanDetail = [
            'id_pengadaan' => $id_pengadaan,
            'no_kontrak' => $no_kontrak,
            'no_faktur' => $no_faktur,
            'no_batch' => $no_batch,
            'kode_barang' => $kode_barang,
            'jml_pengadaan' => $stok_fisik,
            'harga' => $harga
        ];

        $this->Opname_model->insertDetailPengadaanOpname($dataInputPengadaanDetail);

        $id_transaksi = $this->Opname_model->get_idTrans();
        if ($id_transaksi) {
            $tahun = date('Y');
            $tahundb = substr($id_transaksi->id, 0, 4);
            $id = substr($id_transaksi->id, 4);
            if ($tahun == $tahundb) {
                $id_transaksi = (int)$id_transaksi->id + 1;
            } else {
                $id_transaksi = date('Y') . '00000001';
                //$code = date('Y') . sprintf("%08s", (int)$id + 1);
            }
        } else {
            $id_transaksi = date('Y') . '00000001';
        }

        $data_pending = [
            'id_ses_opname' => $id_ses_opname,
            'id_batch'      => $id_batch,
            'id_user'       => $id_user,
            'kode_barang'   => $kode_barang,
            'no_batch'      => $no_batch,
            'stok_sistem'   => $stok_sistem,
            'stok_fisik'    => $stok_fisik,
            'selisih'       => $selisih,
            'tgl_opname'    => $tgl_opname,
            'jenis_so'      => '1',
        ];

        $saved = $this->Opname_model->addPendingStokUpdate($data_pending, $id_ses_opname, $id_user);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            echo json_encode(['status' => false, 'message' => 'Gagal menyimpan data.']);
            return;
        } else {
            $this->db->trans_commit();
        }

        echo json_encode([
            'status'  => $saved,
            'message' => $saved ? 'Data opname disimpan sementara.' : 'Gagal menyimpan data opname sementara.'
        ]);
    }

    // public function updateStokOpname()
    // {
    //     if ($this->input->method() !== 'post') {
    //         return $this->output->set_content_type('application/json')->set_output(json_encode([
    //             'status' => 'error',
    //             'message' => 'Terjadi kesalahan: Server gagal memproses permintaan!'
    //         ]));
    //     }

    //     $modeGudang = '1';
    //     $id_unit    = $this->session->userdata('id_unit');
    //     $id_user    = $this->session->userdata('id_user');
    //     $opname     = $this->Opname_model->cekSesiAktifHariIniDetails($id_unit, $modeGudang);
    //     $id_session = $opname['id'] ?? null;

    //     if (!$id_session || !$id_user) {
    //         return $this->output->set_content_type('application/json')->set_output(json_encode([
    //             'status' => 'error',
    //             'message' => 'ID sesi opname atau user tidak ditemukan.'
    //         ]));
    //     }

    //     $pendingData = $this->Opname_model->getPendingStokUpdates($id_session, $id_user);
    //     $dataBarang  = $this->Opname_model->getDataOpnameBarang();

    //     // Map pending berdasarkan id_batch untuk lookup cepat
    //     $pendingMap = [];
    //     foreach ($pendingData as $item) {
    //         $pendingMap[$item['id_batch']] = $item;
    //     }

    //     $itemsUpdated = 0;
    //     $itemsFailed  = 0;
    //     $errors       = [];

    //     foreach ($dataBarang as $item) {
    //         $kode_barang = $item['kode_barang'];
    //         $id_batch    = $item['id_batch'];
    //         $stok_batch  = $item['stok_batch']; // stok sistem
    //         $tgl_opname  = date('Y-m-d H:i:s');

    //         // Jika ada data pending, gunakan stok_fisik dari pending
    //         if (isset($pendingMap[$id_batch])) {
    //             $stok_fisik = $pendingMap[$id_batch]['stok_fisik'];
    //             $stok_sistem = $pendingMap[$id_batch]['stok_sistem'];
    //             $selisih = $pendingMap[$id_batch]['selisih'];
    //             $tgl_opname = $pendingMap[$id_batch]['tgl_opname'];
    //         } else {
    //             // Tidak ada input fisik → anggap belum diperiksa → catat sesuai sistem
    //             $stok_fisik = $stok_batch;
    //             $stok_sistem = $stok_batch;
    //             $selisih = $stok_sistem - $stok_fisik;
    //         }

    //         // Update stok hanya jika ada data fisik (hasil input)
    //         if (!is_null($stok_fisik)) {
    //             $this->Barang_model->updateStokOpname(
    //                 $kode_barang,
    //                 $id_batch,
    //                 $stok_fisik,
    //                 $tgl_opname
    //             );
    //         }

    //         // Tetap rekam ke tbl_opname meskipun stok_fisik null
    //         $this->Opname_model->simpanSatuRecordOpname([
    //             'id_opname'     => $this->Opname_model->generateNewId(),
    //             'id_ses_opname' => $id_session,
    //             'kode_barang'   => $kode_barang,
    //             'id_batch'      => $id_batch,
    //             'stok_fisik'    => $stok_fisik,
    //             'stok_batch'    => $stok_sistem,
    //             'selisih'       => $selisih,
    //             'tgl_opname'    => $tgl_opname,
    //             'id_user'       => $id_user
    //         ]);

    //         $itemsUpdated++;
    //     }

    //     // Bersihkan data pending dan tandai selesai
    //     $this->Opname_model->clearPendingStokUpdates($id_session, $id_user);
    //     $this->Opname_model->updateSelesaiOpnames($id_session, 'no');

    //     return $this->output->set_content_type('application/json')->set_output(json_encode([
    //         'status'  => 'success',
    //         'message' => "Opname selesai. Barang diproses: $itemsUpdated",
    //         'errors'  => $errors
    //     ]));
    // }

    public function updateStokOpname()
    {
        if ($this->input->method() !== 'post') {
            return $this->output->set_content_type('application/json')->set_output(json_encode([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: Server gagal memproses permintaan!'
            ]));
        }

        $modeGudang = '1';
        $id_unit    = $this->session->userdata('id_unit');
        $id_user    = $this->session->userdata('id_user');
        $opname     = $this->Opname_model->cekSesiAktifHariIniDetails($id_unit, $modeGudang);
        $id_session = $opname['id'] ?? null;

        if (!$id_session || !$id_user) {
            return $this->output->set_content_type('application/json')->set_output(json_encode([
                'status' => 'error',
                'message' => 'ID sesi opname atau user tidak ditemukan.'
            ]));
        }

        $pendingData = $this->Opname_model->getPendingStokUpdates($id_session, $id_user);
        $dataBarang  = $this->Opname_model->getDataOpnameBarang();

        $pendingMap = [];
        foreach ($pendingData as $item) {
            $pendingMap[$item['id_batch']] = $item;
        }

        $itemsUpdated = 0;
        $errors = [];

        foreach ($dataBarang as $item) {
            $kode_barang = $item['kode_barang'];
            $id_batch    = $item['id_batch'];
            $no_batch    = $item['no_batch'];
            $stok_batch  = $item['stok_batch']; // stok sistem
            $tgl_opname  = date('Y-m-d H:i:s');

            if (isset($pendingMap[$id_batch])) {
                $stok_fisik  = $pendingMap[$id_batch]['stok_fisik'];
                $stok_sistem = $pendingMap[$id_batch]['stok_sistem'];
                $selisih     = $pendingMap[$id_batch]['selisih'];
                $tgl_opname  = $pendingMap[$id_batch]['tgl_opname'];
            } else {
                $stok_fisik  = $stok_batch;
                $stok_sistem = $stok_batch;
                $selisih     = 0;
            }

            if (!is_null($stok_fisik)) {
                $this->Barang_model->updateStokOpname($kode_barang, $id_batch, $stok_fisik, $tgl_opname);
            }

            $this->Opname_model->simpanSatuRecordOpname([
                'id_opname'     => $this->Opname_model->generateNewId(),
                'id_ses_opname' => $id_session,
                'kode_barang'   => $kode_barang,
                'id_batch'      => $id_batch,
                'no_batch'      => $no_batch,
                'stok_fisik'    => $stok_fisik,
                'stok_batch'    => $stok_sistem,
                'selisih'       => $selisih,
                'tgl_opname'    => $tgl_opname,
                'id_user'       => $id_user
            ]);

            $selisih_masuk = ($stok_fisik > $stok_sistem) ? $stok_fisik - $stok_sistem : 0;
            $selisih_keluar = ($stok_fisik < $stok_sistem) ? $stok_sistem - $stok_fisik : 0;

            $last_id = $this->Opname_model->get_idTrans();
            $new_id = $last_id
                ? ((substr($last_id->id, 0, 4) == date('Y')) ? $last_id->id + 1 : date('Y') . '00000001')
                : date('Y') . '00000001';

            $this->Opname_model->simpanTransBarangOpname([
                'id_trans' => $new_id,
                'jenis_trans' => '3',
                'tgl_trans' => date('Y-m-d'),
                'no_batch' => $no_batch,
                'kode_barang' => $kode_barang,
                'stok_batch' => $stok_batch,
                'jml_masuk' => $selisih_masuk,
                'jml_pengeluaran' => $selisih_keluar,
                'sisa' => $stok_fisik,
            ]);

            $itemsUpdated++;
        }

        $this->Opname_model->clearPendingStokUpdates($id_session, $id_user);
        $this->Opname_model->updateSelesaiOpnames($id_session, 'no');

        return $this->output->set_content_type('application/json')->set_output(json_encode([
            'status'  => 'success',
            'message' => "Opname selesai. Barang diproses: $itemsUpdated",
            'errors'  => $errors
        ]));
    }

    public function search_barang()
    {
        $term = $this->input->get('q');

        $this->db->where('active', 'Y');
        $this->db->like('nama_barang', $term);
        $this->db->or_like('kode_barang', $term);
        $this->db->limit(20);

        $barang = $this->db->get('tbl_barang')->result();

        $results = [];
        foreach ($barang as $b) {
            $results[] = [
                'id' => $b->kode_barang,
                'text' => $b->nama_barang
            ];
        }

        echo json_encode(['results' => $results]);
    }

    public function cari_barangDetail()
    {
        $kode_barang = $this->input->post('kode_barang');
        $barang = $this->Opname_model->cari_barangDetail($kode_barang);
        $year = date('Y');
        $last_batch = $this->Opname_model->get_last_batch();
        $next_batch = $last_batch + 1;
        $no_batch = $year . str_pad($next_batch, 8, '0', STR_PAD_LEFT);
        echo json_encode([
            'satuan' => $barang->satuan ?? '',
            'no_batch' => $no_batch,
        ]);
    }

    public function search_kontrak()
    {
        $term = $this->input->get('q');

        $this->db->select('tbl_kontrak.no_kontrak, tbl_kontrak.no_faktur, tbl_kontrak.kode_anggaran, tbl_kontrak.tgl_kontrak_awal, tbl_kontrak.tgl_kontrak_akhir, tbl_kontrak.id_supplier, tbl_supplier.nama_supplier, tbl_kontrak.st_kontrak');
        $this->db->from('tbl_kontrak');
        $this->db->join('tbl_supplier', 'tbl_supplier.id_supplier = tbl_kontrak.id_supplier', 'left');
        $this->db->where('tbl_kontrak.st_kontrak', '10');

        if (!empty($term)) {
            $this->db->group_start();
            $this->db->like('tbl_kontrak.no_kontrak', $term);
            $this->db->or_like('tbl_kontrak.no_faktur', $term);
            $this->db->group_end();
        }

        $this->db->limit(20);
        $kontrak = $this->db->get()->result();

        $results = [];
        foreach ($kontrak as $k) {
            $results[] = [
                'id' => $k->no_kontrak,
                'text' => $k->no_kontrak,
                'no_faktur' => $k->no_faktur,
                'id_supplier' => $k->id_supplier,
            ];
        }

        echo json_encode(['results' => $results]);
    }

    public function cari_kontrakDetail()
    {
        $kode_barang = $this->input->post('kode_barang');
        $data = $this->Opname_model->cari_barangDetail($kode_barang);
        echo json_encode($data);
    }


    public function getProgressOpname()
    {
        $id_user = $this->session->userdata('id_user');
        $progressFile = FCPATH . 'assets/progress/progress_opname_' . $id_user . '.json';

        if (file_exists($progressFile)) {
            $data = json_decode(file_get_contents($progressFile), true);
            $percent = ($data['processed'] / $data['total']) * 100;

            return $this->output->set_content_type('application/json')->set_output(json_encode([
                'status' => 'processing',
                'progress' => round($percent)
            ]));
        } else {
            return $this->output->set_content_type('application/json')->set_output(json_encode([
                'status' => 'done',
                'progress' => 100
            ]));
        }
    }

    public function viewStokOpname()
    {
        $id_unit = $this->session->userdata('id_unit');
        $mode = '1';

        $data_opname = $this->Opname_model->cekSesiAktifHariIniDetail($id_unit, $mode);
        $data = $this->Opname_model->getDataOpnameBarang();

        $datafull = [
            'data_opname' => $data_opname,
            'data_barang' => $data,
        ];

        echo json_encode($datafull);
    }

    public function deleteBarangOpnamePending($kode_barang, $id_batch)
    {
        $result = $this->Opname_model->deleteBarangOpnamePending($kode_barang, $id_batch);

        if ($result) {
            echo json_encode(['status' => true, 'message' => 'Barang berhasil dihapus']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Barang tidak bisa dihapus karena bukan barang baru']);
        }
    }

    public function insertSesiOpname()
    {
        $id_user = $this->session->userdata('id_user');
        $id_unit = $this->session->userdata('id_unit');
        $mode = '1';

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
        $id_user = $this->session->userdata('id_user');
        $id_unit = $this->session->userdata('id_unit');
        $data = [
            'id_user' => $id_user,
            'status' => 'no',
            'id_unit' =>  $id_unit
        ];

        $updated = $this->Opname_model->updateSelesaiOpname($data);

        echo json_encode(['status' => $updated ? 'success' : 'error']);
    }

    public function viewBarangOpname($kode_barang, $id_batch)
    {
        $mode = '1';
        $id_unit = $this->session->userdata('id_unit');
        $data_opname = $this->Opname_model->cekSesiAktifHariIniDetail($id_unit, $mode);
        $data = $this->Opname_model->getDetailOpname($kode_barang, $id_batch);
        $datafull = [
            'data_opname' => $data_opname,
            'data_barang' => $data
        ];
        echo json_encode($datafull);
    }

    public function cetak_opname()
    {

        $bulan = $this->input->post('bulan_opname');
        $tahun = $this->input->post('tahun_opname');
        $id_unit = $this->session->userdata('id_unit');
        $modeGudang = '1';


        if (empty($bulan) || empty($tahun)) {
            $this->session->set_flashdata('error', 'Silahkan pilih bulan dan tahun terlebih dahulu.');
            redirect('opname/index_cetakOpname');
        } else {
            $tgl_awal = $tahun . '-' . $bulan . '-01';
            $tgl_akhir = date("Y-m-t", strtotime($tgl_awal));

            $nama_bulan_indonesia = array(
                '01' => "Januari",
                '02' => "Februari",
                '03' => "Maret",
                '04' => "April",
                '05' => "Mei",
                '06' => "Juni",
                '07' => "Juli",
                '08' => "Agustus",
                '09' => "September",
                '10' => "Oktober",
                '11' => "November",
                '12' => "Desember"
            );

            $sesi = $this->Opname_model->cekSesiDalamRentang($id_unit, $modeGudang, $tgl_awal, $tgl_akhir);

            if (!$sesi) {
                $this->session->set_flashdata('error', 'Belum ada proses opname pada bulan ' . $nama_bulan_indonesia[$bulan] . ' ' . $tahun . '.');
                redirect('opname/index_cetakOpname');
            }

            $id_ses_opname = $sesi['id'];

            $data['data_opname'] = $this->Opname_model->cetakOpnameBarang($tgl_awal, $tgl_akhir, $id_ses_opname);
            $opname = $this->Opname_model->cetakOpnameBarang($tgl_awal, $tgl_akhir, $id_ses_opname);

            if (empty($opname)) {
                $this->session->set_flashdata('error', 'Silahkan lakukan opname barang pada bulan ' . $nama_bulan_indonesia[$bulan] . ' terlebih dahulu!.');
                redirect('opname/index_cetakOpname');
            }

            $data['nama_bulan_opname'] = $nama_bulan_indonesia[$bulan];
            $data['tahun_opname'] = $tahun;

            $this->load->view('reports/laporan_opname_lama', $data);
        }
    }
}
