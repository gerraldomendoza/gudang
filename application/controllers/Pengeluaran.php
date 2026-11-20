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
        $count = $this->pengeluaran_model->getPermintaanUnitBelumCount();
        $this->cache->save('badge_count', $count, 300);
    }

    public function getBadgeCountPengeluaran()
    {
        $count = $this->pengeluaran_model->getPermintaanUnitBelumCount();
        echo json_encode(['count' => $count]);
    }


    public function getEditPengeluaran()
    {
        $id_pengeluaran = $this->input->post('id_pengeluaran');
        $detail_pengeluaran = $this->pengeluaran_model->getDetailPermintaanUnitPengeluaran($id_pengeluaran);
        $pengeluaran = $this->pengeluaran_model->get_pengeluaran_by_idPL($id_pengeluaran);
        echo json_encode([
            'detail_pengeluaran' => $detail_pengeluaran,
            'pengeluaran' => $pengeluaran
        ]);
    }

    public function load_data()
    {
        $tab_id = $this->input->post('tab_id');

        switch ($tab_id) {
            case 'belum':
            case '#navs-pills-top-home':
                $data = $this->pengeluaran_model->getPermintaanUnitBelum();
                break;

            case 'riwayat':
            case '#navs-pills-top-waiting':
                $data = $this->pengeluaran_model->getPermintaanUnitRiwayat();
                break;

            case 'sudah':
            case '#navs-pills-top-profile':
                $data = $this->pengeluaran_model->getPermintaanUnitSudah();
                break;

            case 'tolak':
            case '#navs-pills-top-tolak':
                $data = $this->pengeluaran_model->getPermintaanUnitTolak();
                break;

            default:
                $data = [];
                break;
        }

        // lebih rapi: set header JSON
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['data' => $data]));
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
        $data['permintaan'] = $this->pengeluaran_model->getPermintaanDetailById();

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
        $data['id_unit'] = $id_unit;
        $id_unitgudang = $this->session->userdata('id_unit');
        $opname_aktif = $this->opname_model->cekSesiAktifHariIniGudang($modeGudang);
        $opnameUnitGudangAktif = $this->opname_model->cekSesiAktifHariIni($id_unitgudang, $modeUnit);
        $opnameUnitAktif = $this->opname_model->cekSesiAktifHariIni($data['id_unit'], $modeUnit);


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
            $id_unit = $cd['id_unit'];
            $unit_asal = $cd['nama_unit'];
            $id_pengeluaran = $cd['id_pengeluaran'];

            $data_stok_unit = $this->pengeluaran_model->get_barang_unit($kode_barang, $id_unit);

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
                        'id_unit' => $id_unit,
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
                    'id_unit' => $id_unit,
                    'unit_asal' => $cd['nama_unit'],
                    'status' => NULL,
                    'id_pengeluaran' => NULL
                ];
            }
        }

        $data['grouped_tabel'] = $grouped_tabel;
        // var_dump($data);

        if ($opname_aktif) {
            $this->session->set_flashdata('error', 'Tidak dapat melakukan pengeluaran. Gudang RT sedang melakukan Stok Opname.');
            $this->load->view('admin/pengeluaran/proses_form', $data);
            return;
        }

        if ($opnameUnitGudangAktif) {
            $this->session->set_flashdata('error', 'Tidak dapat melakukan pengeluaran. Unit anda sedang melakukan Stok Opname.');
            $this->load->view('admin/pengeluaran/proses_form', $data);
            return;
        }

        if ($opnameUnitAktif) {
            $this->session->set_flashdata('error', 'Tidak dapat melakukan pengeluaran. Unit yang bersangkutan sedang melakukan Stok Opname.');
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


    public function updateCancelPermintaan()
    {
        $id_user = $this->session->userdata('id_user');
        $id_permintaan     = $this->input->post('id_permintaan');
        $jumlahPermintaan  = $this->input->post('jumlahPermintaan');
        $kode_barang       = $this->input->post('kode_barang');
        $id_detail         = $this->input->post('id');
        $hapus             = $this->input->post('hapus') ?? [];

        $tgl_verifikasi = date('Y-m-d H:i:s');

        $this->db->trans_start();
        $this->db->where('id_permintaan', $id_permintaan);
        $this->db->update('tbl_detail_permintaan', [
            'stat_permintaan' => '0'
        ]);

        $this->db->trans_complete();

        if ($this->db->trans_status()) {
            echo json_encode(['status' => true]);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal verifikasi']);
        }
    }

    // public function konfirmPermintaanUnit()
    // {
    //     $respond = function (array $payload, int $httpCode = 200) {
    //         $this->output->set_content_type('application/json')
    //             ->set_status_header($httpCode)
    //             ->set_output(json_encode($payload));
    //         return;
    //     };

    //     $id_permintaan  = $this->input->post('id_permintaan');
    //     $tgl_konfirmasi = $this->input->post('tgl_konfirmasi') ?: $this->input->post('tgl_verifikasi');
    //     $id_user        = $this->input->post('id_user') ?: $this->session->userdata('id_user');
    //     $id_unit        = $this->input->post('id_unit') ?: $this->session->userdata('id_unit');

    //     $keranjang_json = $this->input->post('keranjang_pengeluaran');
    //     $keranjang      = is_string($keranjang_json) ? json_decode($keranjang_json, true) : $keranjang_json;

    //     if (empty($id_permintaan) || empty($tgl_konfirmasi) || empty($keranjang) || !is_array($keranjang)) {
    //         return $respond(['status' => false, 'message' => 'Data kurang (id_permintaan, tgl_konfirmasi, item).'], 400);
    //     }

    //     $modeGudang = '1';
    //     $modeUnit = '2';
    //     $id_unit_gudang = $this->session->userdata('id_unit');
    //     if ($this->opname_model->cekSesiAktifHariIniGudang($modeGudang)) {
    //         return $respond(['status' => false, 'message' => 'Tidak dapat memproses. Gudang sedang Stok Opname.'], 409);
    //     }
    //     if ($this->opname_model->cekSesiAktifHariIni($id_unit_gudang, $modeUnit)) {
    //         return $respond(['status' => false, 'message' => 'Tidak dapat memproses. Unit sedang Stok Opname.'], 409);
    //     }

    //     $ts = substr(time(), 0, 5);
    //     $id_pengeluaran = 'IPL' . $ts . str_pad(((int)$this->pengeluaran_model->get_last_id()) + 1, 5, '0', STR_PAD_LEFT);
    //     $id_pn_unit     = 'IPM' . $ts . str_pad(((int)$this->pengeluaran_model->get_last_id_penerimaan_unit()) + 1, 5, '0', STR_PAD_LEFT);
    //     $id_trans_unit  = 'TRU' . $ts . str_pad(((int)$this->Pengeluaranunit_model->get_last_id_trans_unit()) + 1, 5, '0', STR_PAD_LEFT);

    //     // Header pengeluaran
    //     $data_pengeluaran = [
    //         'id_pengeluaran'  => $id_pengeluaran,
    //         'id_permintaan'   => $id_permintaan,
    //         'tgl_pengeluaran' => $tgl_konfirmasi,
    //         'id_user'         => $id_user,
    //         'id_unit'        => $id_unit
    //     ];

    //     // Transaksi DB
    //     $this->db->trans_begin();

    //     $ok = $this->pengeluaran_model->simpanDataPengeluaran($keranjang, $data_pengeluaran); //OKE

    //     // Header penerimaan unit
    //     $this->pengeluaran_model->insert_penerimaan_unit([ // BELUM
    //         'id_pn_unit' => $id_pn_unit,
    //         'tgl_masuk'  => $tgl_konfirmasi,
    //         'id_user'    => $id_user,
    //         'id_unit'    => $id_unit
    //     ]);

    //     $itemsKurang = $this->pengeluaran_model->cekKekuranganStokKeranjangSimple($keranjang);
    //     if (!empty($itemsKurang)) {
    //         return $respond([
    //             'status'  => false,
    //             'message' => 'Penerimaan gagal karena ada item tidak mencukupi:',
    //             'items'   => $itemsKurang
    //         ], 409);
    //     }

    //     if ($ok) {
    //         foreach ($keranjang as $it) {
    //             $kode = $it['kode_barang'] ?? null;
    //             $jml  = isset($it['jumlahDisetujui']) ? (int)$it['jumlahDisetujui'] : null;
    //             if (!$kode || !is_int($jml)) {
    //                 $ok = false;
    //                 break;
    //             }

    //             $stok_awal = (int)$this->Pengeluaranunit_model->viewStokUnit($kode, $id_unit);
    //             $sisa = $stok_awal + $jml;

    //             $this->Pengeluaranunit_model->insert_trans_unit([
    //                 'id_trans'        => $id_trans_unit,
    //                 'id_pn_unit'      => $id_pn_unit,
    //                 'tgl_trans'       => $tgl_konfirmasi,
    //                 'id_user'         => $id_user,
    //                 'id_unit'         => $id_unit,
    //                 'stok_awal'       => $stok_awal,
    //                 'kode_barang'     => $kode,
    //                 'jml_masuk'       => $jml,
    //                 'jml_pengeluaran' => 0,
    //                 'sisa'            => $sisa
    //             ]);

    //             // Mutasi gudang
    //             $this->pengeluaran_model->kurangiStokBatch($kode, $jml, $id_pengeluaran, $tgl_konfirmasi, $id_user, $id_unit);
    //             $this->pengeluaran_model->kurangiStokGlobal($kode, $jml);

    //             // Update status detail permintaan
    //             $this->pengeluaran_model->updateStatusPermintaan($id_permintaan, $kode, $jml);

    //             // Upsert stok unit
    //             // $this->pengeluaran_model->insert_or_update_barang_unit([
    //             //     'tgl_masuk_unit' => $tgl_konfirmasi,
    //             //     'kode_barang'    => $kode,
    //             //     'stok_unit'      => $jml,
    //             //     'id_user'        => $id_user,
    //             //     'id_unit'        => $id_unit
    //             // ]);

    //             // Detail penerimaan unit
    //             $this->pengeluaran_model->insert_detail_penerimaan_unit([
    //                 'id_pn_unit'  => $id_pn_unit,
    //                 'id_user'     => $id_user,
    //                 'kode_barang' => $kode,
    //                 'jml_masuk'   => $jml,
    //             ]);
    //         }
    //     }

    //     if (!$ok || !$this->db->trans_status()) {
    //         $this->db->trans_rollback();
    //         return $respond(['status' => false, 'message' => 'Gagal menyimpan pengeluaran. Periksa stok/validasi.'], 500);
    //     }

    //     $this->db->trans_commit();
    //     return $respond([
    //         'status' => true,
    //         'message' => 'Pengeluaran berhasil diproses.',
    //         'data' => [
    //             'id_pengeluaran' => $id_pengeluaran,
    //             'id_pn_unit' => $id_pn_unit,
    //             'tgl' => $tgl_konfirmasi
    //         ]
    //     ]);
    // }

    public function konfirmPermintaanUnit()
    {
        $respond = function (array $payload, int $httpCode = 200) {
            $this->output->set_content_type('application/json')
                ->set_status_header($httpCode)
                ->set_output(json_encode($payload));
            return;
        };

        $id_permintaan  = trim((string)$this->input->post('id_permintaan'));
        $tgl_konfirmasi = $this->input->post('tgl_konfirmasi') ?: $this->input->post('tgl_verifikasi');
        $id_user        = (string)$this->session->userdata('id_user');
        $id_unit        = (string)$this->session->userdata('id_unit');

        $keranjang_json = $this->input->post('keranjang_pengeluaran');
        $keranjang      = is_string($keranjang_json) ? json_decode($keranjang_json, true) : $keranjang_json;

        if (empty($id_permintaan) || empty($id_user) || empty($id_unit) || empty($tgl_konfirmasi) || empty($keranjang) || !is_array($keranjang)) {
            return $respond(['status' => false, 'message' => 'Data kurang (id_permintaan, tgl_konfirmasi, item).'], 400);
        }

        // Normalisasi dan validasi payload; jumlahDisetujui berasal dari konfirmasi unit.
        $seenKode = [];
        foreach ($keranjang as &$it) {
            if (!is_array($it)) {
                return $respond(['status' => false, 'message' => 'Format item tidak valid.'], 400);
            }
            $kode = trim((string)($it['kode_barang'] ?? ''));
            $qty = filter_var($it['jumlahDisetujui'] ?? null, FILTER_VALIDATE_INT);
            if ($kode === '' || $qty === false || $qty < 0 || isset($seenKode[$kode])) {
                unset($it);
                return $respond(['status' => false, 'message' => 'Kode barang atau jumlah konfirmasi tidak valid.'], 400);
            }
            $seenKode[$kode] = true;
            $it['kode_barang'] = $kode;
            $it['jumlahDisetujui'] = (int)$qty;
        }
        unset($it);
        $keranjangQtyPositif = array_values(array_filter($keranjang, function ($it) {
            return !empty($it['kode_barang']) && $it['jumlahDisetujui'] > 0;
        }));

        $modeGudang = '1';
        $modeUnit = '2';
        $id_unit_gudang = $this->session->userdata('id_unit');
        if ($this->opname_model->cekSesiAktifHariIniGudang($modeGudang)) {
            return $respond(['status' => false, 'message' => 'Tidak dapat memproses. Gudang sedang Stok Opname.'], 409);
        }
        if ($this->opname_model->cekSesiAktifHariIni($id_unit_gudang, $modeUnit)) {
            return $respond(['status' => false, 'message' => 'Tidak dapat memproses. Unit sedang Stok Opname.'], 409);
        }

        // Lock request rows so a repeated or concurrent confirmation cannot issue stock twice.
        $this->db->trans_begin();
        $detailPermintaan = $this->pengeluaran_model->getPermintaanDetailsForUpdate($id_permintaan);
        if (!$detailPermintaan) {
            $this->db->trans_rollback();
            return $respond(['status' => false, 'message' => 'Permintaan tidak ditemukan.'], 404);
        }
        $detailByKode = [];
        foreach ($detailPermintaan as $detail) {
            if ($detail['status'] !== 'belum' || (string)$detail['stat_permintaan'] !== '4' ||
                (string)$detail['id_user'] !== $id_user || (string)$detail['id_unit'] !== $id_unit) {
                $this->db->trans_rollback();
                return $respond(['status' => false, 'message' => 'Permintaan sudah diproses atau bukan milik unit Anda.'], 409);
            }
            $detailByKode[(string)$detail['kode_barang']] = $detail;
        }
        foreach ($keranjang as $it) {
            $kode = $it['kode_barang'];
            if (!isset($detailByKode[$kode]) ||
                $it['jumlahDisetujui'] > (int)($detailByKode[$kode]['jumlah_disetujui'] ?? 0) ||
                $it['jumlahDisetujui'] > (int)$detailByKode[$kode]['jumlah_permintaan']) {
                $this->db->trans_rollback();
                return $respond(['status' => false, 'message' => 'Jumlah konfirmasi melebihi jumlah yang disetujui atau item tidak sesuai.'], 409);
            }
        }
        if (count($seenKode) !== count($detailByKode)) {
            $this->db->trans_rollback();
            return $respond(['status' => false, 'message' => 'Daftar item permintaan tidak lengkap. Muat ulang halaman.'], 409);
        }

        $ts = substr(time(), 0, 5);
        $id_pengeluaran = 'IPL' . $ts . str_pad(((int)$this->pengeluaran_model->get_last_id()) + 1, 5, '0', STR_PAD_LEFT);
        $id_pn_unit     = 'IPM' . $ts . str_pad(((int)$this->pengeluaran_model->get_last_id_penerimaan_unit()) + 1, 5, '0', STR_PAD_LEFT);
        $id_trans_unit  = 'TRU' . $ts . str_pad(((int)$this->Pengeluaranunit_model->get_last_id_trans_unit()) + 1, 5, '0', STR_PAD_LEFT);
        $data_pengeluaran = [
            'id_pengeluaran' => $id_pengeluaran, 'id_permintaan' => $id_permintaan,
            'tgl_pengeluaran' => $tgl_konfirmasi, 'id_user' => $id_user, 'id_unit' => $id_unit
        ];

        // ✨ Cek stok hanya untuk item qty>0 (hindari false-positive karena qty=0)
        $itemsKurang = $this->pengeluaran_model->cekKekuranganStokKeranjangSimple($keranjangQtyPositif);
        if (!empty($itemsKurang)) {
            // ✨ WAJIB rollback sebelum return
            $this->db->trans_rollback();
            return $respond([
                'status'  => false,
                'message' => 'Penerimaan gagal karena ada item tidak mencukupi:',
                'items'   => $itemsKurang
            ], 409);
        }

        // Simpan header pengeluaran (model kamu OK selama cekStokBatch sudah handle qty=0)
        $ok = $this->pengeluaran_model->simpanDataPengeluaran($keranjang, $data_pengeluaran);

        // Header penerimaan unit
        $ok = $ok && $this->pengeluaran_model->insert_penerimaan_unit([
            'id_pn_unit' => $id_pn_unit,
            'tgl_masuk'  => $tgl_konfirmasi,
            'id_user'    => $id_user,
            'id_unit'    => $id_unit
        ]);

        if ($ok) {
            foreach ($keranjang as $it) {
                $kode = $it['kode_barang'] ?? null;
                $jml  = $it['jumlahDisetujui']; // sudah int di atas

                if (!$kode) {
                    $ok = false;
                    break;
                }

                // ✨ Update status permintaan SELALU (meski 0)
                if (!$this->pengeluaran_model->updateStatusPermintaan($id_permintaan, $kode, $jml)) {
                    $ok = false;
                    break;
                }

                // ✨ SKIP semua mutasi & trans_unit jika qty <= 0
                if ($jml <= 0) {
                    continue;
                }

                // HANYA untuk qty>0:
                $stok_awal = (int)$this->Pengeluaranunit_model->viewStokUnit($kode, $id_unit);
                $sisa = $stok_awal + $jml;

                $this->Pengeluaranunit_model->insert_trans_unit([
                    'id_trans'        => $id_trans_unit,
                    'id_pn_unit'      => $id_pn_unit,
                    'tgl_trans'       => $tgl_konfirmasi,
                    'id_user'         => $id_user,
                    'id_unit'         => $id_unit,
                    'stok_awal'       => $stok_awal,
                    'kode_barang'     => $kode,
                    'jml_masuk'       => $jml,
                    'jml_pengeluaran' => 0,
                    'sisa'            => $sisa
                ]);

                // Mutasi gudang (qty>0 saja)
                $stockResult = $this->pengeluaran_model->kurangiStokBatch($kode, $jml, $id_pengeluaran, $tgl_konfirmasi, $id_user, $id_unit);
                if (empty($stockResult['ok'])) {
                    $ok = false;
                    break;
                }
                $this->pengeluaran_model->kurangiStokGlobal($kode, $jml);

                // Detail penerimaan unit (qty>0 saja)
                if (!$this->pengeluaran_model->insert_detail_penerimaan_unit([
                    'id_pn_unit'  => $id_pn_unit,
                    'id_user'     => $id_user,
                    'kode_barang' => $kode,
                    'jml_masuk'   => $jml,
                ])) {
                    $ok = false;
                    break;
                }
            }
        }

        if (!$ok || !$this->db->trans_status()) {
            $this->db->trans_rollback();
            return $respond(['status' => false, 'message' => 'Gagal menyimpan pengeluaran. Periksa stok/validasi.'], 500);
        }

        $this->db->trans_commit();
        return $respond([
            'status' => true,
            'message' => 'Pengeluaran berhasil diproses.',
            'data' => [
                'id_pengeluaran' => $id_pengeluaran,
                'id_pn_unit' => $id_pn_unit,
                'tgl' => $tgl_konfirmasi
            ]
        ]);
    }



    public function proses_pengeluaran()
    {
        $role_spi = $this->session->userdata('id_akses');
        if ($role_spi == '9') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses untuk melakukan pengeluaran.');
            redirect('pengeluaran/index');
            return;
        }
        $id_permintaan = $this->input->post('id_permintaan');
        // $id_pn_unit = $this->input->post('id_pn_unit');
        // $id_pengeluaran = $this->input->post('id_pengeluaran');
        $id_trans = $this->input->post('id_trans');
        $tgl_pengeluaran = $this->input->post('tgl_pengeluaran');
        $id_user = $this->input->post('id_user');
        $tgl_trans = $this->input->post('tgl_pengeluaran');

        $id_unit = $this->input->post('id_unit');
        $keranjang_pengeluaran = json_decode($this->input->post('keranjang_pengeluaran'), true);
        $tgl_konfirmasi = $this->input->post('tgl_konfirmasi');
        $kode_barang = $this->input->post('kode_barang');
        $jumlah_permintaan = $this->input->post('jumlahPermintaan');
        $jumlah_disetujui = $this->input->post('jumlahDisetujui');

        $timestamp_part = substr(time(), 0, 5);
        $last_id = $this->pengeluaran_model->get_last_id();
        $last_id_penerimaan = $this->pengeluaran_model->get_last_id_penerimaan_unit();

        $next_id = $last_id + 1;
        $next_id_penerimaan = $last_id_penerimaan + 1;
        $id_pengeluaran = 'IPL' . $timestamp_part . str_pad($next_id, 5, '0', STR_PAD_LEFT);
        $id_pn_unit = 'IPM' . $timestamp_part . str_pad($next_id_penerimaan, 5, '0', STR_PAD_LEFT);

        $user_id = $this->session->userdata('id_user');
        $modeGudang = '1';
        $modeUnit = '2';
        $id_unit_gudang = $this->session->userdata('id_unit');
        $opname_aktif = $this->opname_model->cekSesiAktifHariIniGudang($modeGudang);
        $opnameUnitAktif = $this->opname_model->cekSesiAktifHariIni($id_unit_gudang, $modeUnit);
        $getStatPermintaanBef = $this->pengeluaran_model->getStatPermintaanBef($id_permintaan);
        $statPermintaan = $getStatPermintaanBef['stat_permintaan'];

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

        // if ($statPermintaan == '4') {
        //     $this->session->set_flashdata('error', 'Tidak dapat memproses pengeluaran. Permintaan sudah ditolak.');
        //     redirect('pengeluaran/proses/' . $id_permintaan . '/' . $user_id);
        //     return;
        // }

        if ($statPermintaan == '0') {
            foreach ($keranjang_pengeluaran as $itemBef) {
                $kirimKeUnit = $this->pengeluaran_model->updateStatusPermintaanBef($itemBef['id_permintaan'], $itemBef['kode_barang'], $itemBef['jumlah_pengeluaran']);
            }
            if ($kirimKeUnit) {
                $this->session->set_flashdata('success', 'Permintaan disetujui!, berhasil dikirim ke unit!');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengirim mengirim data ke unit');
            }
            redirect('pengeluaran/index');
        } else {


            if (empty($keranjang_pengeluaran)) {
                $this->session->set_flashdata('error', 'Harap lengkapi semua data pengeluaran.');
                redirect('pengeluaran/proses/' . $id_permintaan . '/' . $user_id);
            }

            $data_pengeluaran = array(
                'id_pengeluaran' => $id_pengeluaran,
                'id_permintaan' => $id_permintaan,
                'tgl_pengeluaran' => $tgl_konfirmasi,
                'id_user' => $id_user,
                'id_unit' => $id_unit
            );

            $result = $this->pengeluaran_model->simpanDataPengeluaran($keranjang_pengeluaran, $data_pengeluaran);

            $data_penerimaan_unit = array(
                'id_pn_unit' => $id_pn_unit,
                'tgl_masuk' => $tgl_konfirmasi,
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
                    $sisa_gabung = $stok_awal + $item['jumlahDisetujui'];

                    $data_trans_unit = array(
                        'id_trans' => $id_trans_unit,
                        'id_pn_unit' => $id_pn_unit,
                        'tgl_trans' => $tgl_konfirmasi,
                        'id_user' => $id_user,
                        'id_unit' => $id_unit,
                        'stok_awal' => $stok_awal,
                        'kode_barang' => $item['kode_barang'],
                        'jml_masuk' => $item['jumlahDisetujui'],
                        'jml_pengeluaran' => 0,
                        'sisa' => $sisa_gabung
                    );
                    $this->Pengeluaranunit_model->insert_trans_unit($data_trans_unit);

                    $this->pengeluaran_model->kurangiStokBatch($item['kode_barang'], $item['jumlahDisetujui'], $id_pengeluaran, $tgl_konfirmasi);
                    $this->pengeluaran_model->kurangiStokGlobal($item['kode_barang'], $item['jumlahDisetujui']);
                    $this->pengeluaran_model->updateStatusPermintaan($item['id_permintaan'], $item['kode_barang'], $item['jumlahDisetujui']);
                    $data_barang_unit = array(
                        'tgl_masuk_unit' => $tgl_konfirmasi,
                        'kode_barang'  => $item['kode_barang'],
                        'stok_unit' => $item['jumlahDisetujui'],
                        'id_user' => $item['id_user'],
                        'id_unit' => $id_unit,
                    );

                    $this->pengeluaran_model->insert_or_update_barang_unit($data_barang_unit);

                    $data_detail_penerimaan_unit = array(
                        'id_pn_unit' => $id_pn_unit,
                        'id_user' => $id_user,
                        'kode_barang' => $item['kode_barang'],
                        'jml_masuk' => $item['jumlahDisetujui'],
                    );

                    $this->pengeluaran_model->insert_detail_penerimaan_unit($data_detail_penerimaan_unit);
                }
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
