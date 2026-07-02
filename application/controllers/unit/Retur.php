<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Retur extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('pagination');
        $this->load->library('AuthMiddleware');
        $this->load->model('kontrak_model');
        $this->load->model('barang_model');
        $this->load->model('retur_model');
        $this->load->library('form_validation');
        $this->authmiddleware->check_login();
    }

    public function index()
    {
        $this->load->view('unit/retur/list');
    }

    public function verifikasi()
    {
        $this->load->view('unit/retur/list_verif');
    }


    public function getDataPengeluaran()
    {
        $list = $this->retur_model->getPengeluaranDatatable();
        $data = [];
        $no = $_POST['start'];
        foreach ($list as $pengeluaran) {
            $no++;
            $row = [];
            $row['no'] = $no;
            $row['id_pengeluaran'] = $pengeluaran->id_pengeluaran;
            $row['tgl_pengeluaran'] = date('d-m-Y', strtotime($pengeluaran->tgl_pengeluaran));
            $row['nama_unit'] = $pengeluaran->nama_unit;
            $row['aksi'] = '<button class="btn btn-sm btn-primary" onclick="prosesReturBarang(\'' . $pengeluaran->id_pengeluaran . '\')">Proses</button>';
            $data[] = $row;
        }

        $output = [
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->retur_model->countAllPengeluaran(),
            "recordsFiltered" => $this->retur_model->countFilteredPengeluaran(),
            "data" => $data,
        ];
        echo json_encode($output);
    }


    public function viewReturBarang()
    {
        $retur_id = $this->input->post('retur_id');

        $detailBarangRetur = $this->retur_model->getDetailReturyId($retur_id);
        $retur = $this->retur_model->getReturById($retur_id);

        echo json_encode([
            'detailBarangRetur' => $detailBarangRetur,
            'retur' => $retur
        ]);
    }

    public function cekReturUnit()
    {
        $id_unit = $this->session->userdata('id_unit');
        if (empty($id_unit)) {
            $this->output->set_content_type('application/json')->set_status_header(401);
            echo json_encode(['status' => false, 'message' => 'Session unit tidak ditemukan']);
            return;
        }

        $count  = $this->retur_model->countOpenReturByUnit($id_unit);
        $latest = $count > 0 ? $this->retur_model->getLatestOpenReturByUnit($id_unit) : null;

        $this->output->set_content_type('application/json');
        echo json_encode([
            'status'  => $count > 0,
            'count'   => $count,
            'latest'  => $latest,
            'message' => $count > 0
                ? 'Ada permohonan retur yang belum selesai. Mohon tunggu prosesnya dahulu.'
                : 'Tidak ada retur terbuka.'
        ]);
    }

    public function updateReturBarang()
    {
        if ($this->input->method() !== 'post') {
            $this->output->set_content_type('application/json')->set_status_header(405);
            echo json_encode(['status' => false, 'message' => 'Method tidak diizinkan']);
            return;
        }

        $retur_id  = $this->input->post('id_returEdit', true);
        $tgl_retur = $this->input->post('tgl_returEdit', true);

        $detail_ids   = $this->input->post('id_detail');        // []
        $kode_old     = $this->input->post('kode_barang_old');  // []
        $qty_old      = $this->input->post('qty_old');          // [] (hidden, untuk deteksi perubahan)
        $qty_new      = $this->input->post('qty_new');          // []
        $old_no_batch = $this->input->post('old_no_batch');     // []

        $new_kode     = $this->input->post('new_kode_barang');  // []
        $new_qty      = $this->input->post('new_jumlah_retur'); // []
        $new_no_batch = $this->input->post('new_no_batch');     // []

        $deleted_ids  = $this->input->post('deleted_ids');      // []

        if (empty($retur_id)) {
            $this->output->set_content_type('application/json')->set_status_header(400);
            echo json_encode(['status' => false, 'message' => 'ID retur kosong']);
            return;
        }

        // Normalisasi tanggal (opsional)
        if (!empty($tgl_retur)) {
            $d = date_create($tgl_retur);
            if ($d) $tgl_retur = date_format($d, 'Y-m-d H:i:s');
        }

        // Bangun updates (hanya yang berubah atau diset nol untuk delete)
        $updates = [];
        if (is_array($detail_ids)) {
            foreach ($detail_ids as $i => $id) {
                $id   = (int)($id ?? 0);
                $qNew = (int)($qty_new[$i] ?? 0);
                $qOld = (int)($qty_old[$i] ?? -1);  // -1 agar kalau tidak terkirim tetap dianggap perubahan
                $kod  = $kode_old[$i] ?? null;
                if ($id > 0) {
                    // Kirim kalau berubah atau nol (hapus)
                    if ($qNew !== $qOld || $qNew === 0) {
                        $updates[] = ['id' => $id, 'kode_barang' => $kod, 'qty_new' => $qNew];
                    }
                }
            }
        }

        // Bangun inserts
        $inserts = [];
        if (is_array($new_kode)) {
            foreach ($new_kode as $i => $k) {
                $kode = trim($k ?? '');
                $q    = (int)($new_qty[$i] ?? 0);
                $nb   = $new_no_batch[$i] ?? null;
                if (!$kode || $q <= 0) continue;
                // jangan terima insert tanpa batch
                if ($nb === null || $nb === '') continue;
                $inserts[] = ['kode_barang' => $kode, 'qty' => $q, 'no_batch' => $nb];
            }
        }

        $deletes = [];
        if (is_array($deleted_ids)) {
            foreach ($deleted_ids as $di) {
                $di = (int)$di;
                if ($di > 0) $deletes[] = $di;
            }
        }

        // ===== DEDUP (kode||batch) =====
        $existingIdxByKey = [];
        if (is_array($detail_ids)) {
            foreach ($detail_ids as $i => $id) {
                $k = trim($kode_old[$i] ?? '');
                $b = trim($old_no_batch[$i] ?? '');
                if ($k !== '') $existingIdxByKey[$k . '||' . $b] = $i;
            }
        }

        $sumNewByKey = [];
        foreach ($inserts as $ins) {
            $k = trim($ins['kode_barang'] ?? '');
            $b = trim($ins['no_batch'] ?? '');
            $q = (int)($ins['qty'] ?? 0);
            if (!$k || !$b || $q <= 0) continue;
            $key = $k . '||' . $b;
            $sumNewByKey[$key] = ($sumNewByKey[$key] ?? 0) + $q;
        }

        $finalInserts = [];
        foreach ($sumNewByKey as $key => $totalQ) {
            if (isset($existingIdxByKey[$key])) {
                $idx = $existingIdxByKey[$key];
                // Tambah ke qty_new existing (walau tidak berubah sebelumnya)
                $updates[$idx]['id']          = (int)$detail_ids[$idx];
                $updates[$idx]['kode_barang'] = $kode_old[$idx] ?? null;
                $updates[$idx]['qty_new']     = (int)($qty_new[$idx] ?? $qty_old[$idx] ?? 0) + (int)$totalQ;
            } else {
                list($k, $b) = explode('||', $key, 2);
                $finalInserts[] = ['kode_barang' => $k, 'qty' => (int)$totalQ, 'no_batch' => $b];
            }
        }
        // Rapikan updates agar tidak ada hole index
        $updates = array_values($updates);
        $inserts = $finalInserts;

        // Jika benar-benar tidak ada perubahan apa pun, jangan bilang sukses
        $nothingToDo = (empty($updates) && empty($inserts) && empty($deletes));
        if ($nothingToDo) {
            $this->output->set_content_type('application/json');
            echo json_encode(['status' => false, 'message' => 'Tidak ada perubahan yang dikirim']);
            return;
        }

        $res = $this->retur_model->update_retur($retur_id, $tgl_retur, $updates, $inserts, $deletes);

        $this->output->set_content_type('application/json');
        echo json_encode(['status' => $res['ok'], 'message' => $res['message']]);
    }

    public function sync()
    {
        // Terima JSON atau form
        $raw = $this->input->raw_input_stream;
        $p = json_decode($raw, true);
        if (!is_array($p)) $p = $this->input->post() ?: [];

        $id_pengeluaran = trim($p['id_pengeluaran'] ?? '');
        $id_permintaan = trim($p['id_permintaan'] ?? '');
        $tgl_in         = trim($p['tgl_retur'] ?? date('Y-m-d'));
        $dry_run        = !empty($p['dry_run']);

        // if ($id_pengeluaran === '') {
        //     $this->output->set_status_header(400);
        //     echo json_encode(['status' => false, 'message' => 'id_pengeluaran wajib diisi']);
        //     return;
        // }

        if ($id_pengeluaran === '' || $id_permintaan === '') {
            $id_pengeluaran = trim($this->input->get('id_pengeluaran', TRUE) ?? '');
            $id_permintaan = trim($this->input->get('id_permintaan', TRUE) ?? '');
        }

        // Normalisasi tanggal ke Y-m-d
        $tgl_retur = date('Y-m-d', strtotime(str_replace('/', '-', $tgl_in)));

        try {
            if ($dry_run) {
                $items = $this->retur_model->buildRemainingItems($id_pengeluaran); // hanya yang > 0
                echo json_encode([
                    'status' => true,
                    'message' => 'DRY RUN: tidak ada perubahan dilakukan',
                    'id_pengeluaran' => $id_pengeluaran,
                    'akan_diproses'  => $items
                ]);
                return;
            }

            $res = $this->retur_model->syncReturToPengeluaran($id_pengeluaran, $tgl_retur, $id_permintaan);
            $this->output->set_status_header($res['status'] ? 200 : 400);
            echo json_encode($res);
        } catch (Throwable $e) {
            log_message('error', 'API Retur sync error: ' . $e->getMessage());
            $this->output->set_status_header(500);
            echo json_encode(['status' => false, 'message' => 'Server error: ' . $e->getMessage()]);
        }
    }

    public function viewReturVerifikasi()
    {
        $retur_id = $this->input->post('retur_id', true);
        if (empty($retur_id)) {
            $this->output->set_content_type('application/json')->set_status_header(400);
            echo json_encode(['status' => false, 'message' => 'retur_id kosong']);
            return;
        }

        $retur  = $this->retur_model->getReturById($retur_id);
        if (!$retur) {
            $this->output->set_content_type('application/json')->set_status_header(404);
            echo json_encode(['status' => false, 'message' => 'Retur tidak ditemukan']);
            return;
        }

        $detail = $this->retur_model->getDetailReturForVerif($retur_id);

        $this->output->set_content_type('application/json');
        echo json_encode([
            'status'       => true,
            'retur'        => $retur,
            'detail_retur' => $detail
        ]);
    }

    public function verifikasiRetur()
    {
        if ($this->input->method() !== 'post') {
            $this->output->set_content_type('application/json')->set_status_header(405);
            echo json_encode(['status' => false, 'message' => 'Method tidak diizinkan']);
            return;
        }

        $retur_id  = $this->input->post('id_returV', true);
        $tgl_retur = $this->input->post('tgl_returV', true); // tidak dipakai, hanya display

        // EXISTING rows (yang boleh diubah)
        $detail_ids   = $this->input->post('id_detail');       // []
        $kode_old     = $this->input->post('kode_barang_old'); // []
        $qty_old      = $this->input->post('qty_old');         // []
        $qty_new      = $this->input->post('qty_new');         // []
        $old_no_batch = $this->input->post('old_no_batch');    // []

        // DELETED ids (opsional)
        $deleted_ids  = $this->input->post('deleted_ids');     // []

        if (empty($retur_id)) {
            $this->output->set_content_type('application/json')->set_status_header(400);
            echo json_encode(['status' => false, 'message' => 'ID retur kosong']);
            return;
        }

        // Susun UPDATES
        $updates = [];
        if (is_array($detail_ids)) {
            foreach ($detail_ids as $i => $id) {
                $id   = (int)($id ?? 0);
                $qOld = isset($qty_old[$i]) ? (int)$qty_old[$i] : -1;
                $qNew = isset($qty_new[$i]) ? (int)$qty_new[$i] : 0;
                $kod  = $kode_old[$i] ?? null;
                if ($id <= 0) continue;

                // kirim semua, atau kalau mau hemat: hanya yang berubah / nol
                $updates[] = ['id' => $id, 'kode_barang' => $kod, 'qty_new' => $qNew];
            }
        }

        // SUSUN DELETES
        $deletes = [];
        if (is_array($deleted_ids)) {
            foreach ($deleted_ids as $di) {
                $di = (int)$di;
                if ($di > 0) $deletes[] = $di;
            }
        }

        // Tidak boleh ada item baru di verifikasi — abaikan input dengan prefix new_ jika ada
        $verifier_id = $this->session->userdata('id_user') ?? $this->session->userdata('user_id') ?? 'verifier';

        // Jika benar-benar tidak ada baris existing di-request dan tidak ada delete
        if (empty($updates) && empty($deletes)) {
            $this->output->set_content_type('application/json');
            echo json_encode(['status' => false, 'message' => 'Tidak ada perubahan untuk diverifikasi']);
            return;
        }

        $res = $this->retur_model->verify_retur($retur_id, $updates, $deletes, $verifier_id);

        $this->output->set_content_type('application/json');
        echo json_encode(['status' => $res['ok'], 'message' => $res['message'], 'over' => $res['over'] ?? null]);
    }

    public function getDatatableReturUnit()
    {
        $id_akses = $this->session->userdata('id_akses');
        $id_unit = $this->session->userdata('id_unit');
        $getId_instalasi = $this->retur_model->getIdInstalasi($id_unit);
        $id_instalasi = $getId_instalasi['instalasi'];
        if ($id_instalasi == 1) {
            $list = $this->retur_model->getReturDatatableINAP($id_instalasi);
            $data = [];
            $no = $_POST['start'];
            foreach ($list as $retur) {
                $no++;
                $row = [];
                $row['no'] = $no;
                if ($id_akses == 6 && $retur->status_retur == '0') {
                    $row['id_retur'] = '
                                <a href="javascript:void(0)"  onclick="openVerifikasiRetur(\'' . $retur->retur_id . '\')">
                                    <strong>' . $retur->retur_id . '</strong>
                                </a>
                            ';
                } else if ($id_akses == 3  && $retur->status_retur == '0') {
                    $row['id_retur'] = '
                                <a href="javascript:void(0)"  onclick="editRetur(\'' . $retur->retur_id . '\')">
                                    <strong>' . $retur->retur_id . '</strong>
                                </a>
                            ';
                } else {
                    $row['id_retur'] = '
                                <a href="javascript:void(0)"  onclick="viewRetur(\'' . $retur->retur_id . '\')">
                                    <strong>' . $retur->retur_id . '</strong>
                                </a>
                            ';
                }
                $row['tgl_retur'] = date('d-m-Y H:i:s', strtotime($retur->tgl_retur));
                $row['nama_pegawai'] = $retur->nama_pegawai;
                if ($retur->status_retur == '0') { // MENUNGGU VERIF KA INSTALASI
                    $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('unit/cetak/cetak_permohonan_retur/' . $retur->retur_id . '/' . $retur->id_unit) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';
                    $row['status_retur'] = '
                                    <span class="btn rounded-pill btn-icon btn-warning bx-flashing-hover" onclick="showWarningToast(\'Menunggu Verifikasi Pimpinan Unit!\');"><i class="fa-solid fa-hourglass-start"></i></span> ||

                                    <a class="btn rounded-pill btn-icon btn-danger bx-flashing-hover"  onclick="openConfirmCancel(\'' . $retur->retur_id . '\')" href="javascript:void(0)">
                                        <i class="bx bxs-trash"></i>
                                    </a>
                                ';
                } elseif ($retur->status_retur == '1') { // SAMPAI GUDANG DAN MENUNGGU
                    $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('unit/cetak/cetak_permohonan_retur/' . $retur->retur_id . '/' . $retur->id_unit) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';
                    $row['status_retur'] = '
                                    <span class="btn rounded-pill btn-icon btn-primary bx-flashing-hover" onclick="showWarningToast(\'Menunggu Verifikasi Gudang Rumah Tangga!\');"><i class="fa-solid fa-hourglass-half"></i></span>
                                ';
                } elseif ($retur->status_retur == '2') { // RETUR ACC
                    $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('cetak_admin/cetak_acc_retur/' . $retur->retur_id . '/' . $retur->id_unit) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';
                    $row['status_retur'] = '
                                    <span class="btn rounded-pill btn-icon btn-success bx-flashing-hover" onclick="showWarningToast(\'Retur Barang Disetujui!\');"><i class="fa-regular fa-circle-check"></i></span>
                                ';
                } elseif ($retur->status_retur == '3') { // RETUR SELESAI
                    $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('cetak_admin/cetak_acc_retur/' . $retur->retur_id . '/' . $retur->id_unit) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';
                    $row['status_retur'] = '
                                    <span class="btn rounded-pill btn-icon btn-primary bx-flashing-hover" onclick="showWarningToast(\'Retur Barang Selesai!\');"><i class="fa-solid fa-hourglass-start"></i></span>
                                ';
                } elseif ($retur->status_retur == '4') { // RETUR DITOLAK
                    $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('cetak_admin/cetak_acc_retur/' . $retur->retur_id . '/' . $retur->id_unit) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';
                    $row['status_retur'] = '
                                    <span class="btn rounded-pill btn-icon btn-primary bx-flashing-hover" onclick="showWarningToast(\'Retur Barang Ditolak!\');"><i class="fa-solid fa-hourglass-start"></i></span>
                                ';
                }
                $data[] = $row;
            }

            $output = [
                "draw" => $_POST['draw'],
                "recordsTotal" => $this->retur_model->countAllReturINAP($id_instalasi),
                "recordsFiltered" => $this->retur_model->countFilteredReturINAP($id_instalasi),
                "data" => $data,
            ];
            echo json_encode($output);
        } else {
            $list = $this->retur_model->getReturDatatable();
            $data = [];
            $no = $_POST['start'];
            foreach ($list as $retur) {
                $no++;
                $row = [];
                $row['no'] = $no;
                if ($id_akses == 6 && $retur->status_retur == '0') {
                    $row['id_retur'] = '
                                <a href="javascript:void(0)"  onclick="openVerifikasiRetur(\'' . $retur->retur_id . '\')">
                                    <strong>' . $retur->retur_id . '</strong>
                                </a>
                            ';
                } else if ($id_akses == 3  && $retur->status_retur == '0') {
                    $row['id_retur'] = '
                                <a href="javascript:void(0)"  onclick="editRetur(\'' . $retur->retur_id . '\')">
                                    <strong>' . $retur->retur_id . '</strong>
                                </a>
                            ';
                } else {
                    $row['id_retur'] = '
                                <a href="javascript:void(0)"  onclick="viewRetur(\'' . $retur->retur_id . '\')">
                                    <strong>' . $retur->retur_id . '</strong>
                                </a>
                            ';
                }
                $row['tgl_retur'] = date('d-m-Y H:i:s', strtotime($retur->tgl_retur));
                $row['nama_pegawai'] = $retur->nama_pegawai;
                if ($retur->status_retur == '0') { // MENUNGGU VERIF KA INSTALASI
                    $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('unit/cetak/cetak_permohonan_retur/' . $retur->retur_id . '/' . $retur->id_unit) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';
                    $row['status_retur'] = '
                                    <span class="btn rounded-pill btn-icon btn-warning bx-flashing-hover" onclick="showWarningToast(\'Menunggu Verifikasi Pimpinan Unit!\');"><i class="fa-solid fa-hourglass-start"></i></span> ||

                                    <a class="btn rounded-pill btn-icon btn-danger bx-flashing-hover"  onclick="openConfirmCancel(\'' . $retur->retur_id . '\')" href="javascript:void(0)">
                                        <i class="bx bxs-trash"></i>
                                    </a>
                                ';
                } elseif ($retur->status_retur == '1') { // SAMPAI GUDANG DAN MENUNGGU
                    $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('unit/cetak/cetak_permohonan_retur/' . $retur->retur_id . '/' . $retur->id_unit) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';
                    $row['status_retur'] = '
                                    <span class="btn rounded-pill btn-icon btn-primary bx-flashing-hover" onclick="showWarningToast(\'Menunggu Verifikasi Gudang Rumah Tangga!\');"><i class="fa-solid fa-hourglass-half"></i></span>
                                ';
                } elseif ($retur->status_retur == '2') { // RETUR ACC
                    $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('cetak_admin/cetak_acc_retur/' . $retur->retur_id . '/' . $retur->id_unit) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';
                    $row['status_retur'] = '
                                    <span class="btn rounded-pill btn-icon btn-success bx-flashing-hover" onclick="showWarningToast(\'Retur Barang Disetujui!\');"><i class="fa-regular fa-circle-check"></i></span>
                                ';
                } elseif ($retur->status_retur == '3') { // RETUR SELESAI
                    $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('cetak_admin/cetak_acc_retur/' . $retur->retur_id . '/' . $retur->id_unit) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';
                    $row['status_retur'] = '
                                    <span class="btn rounded-pill btn-icon btn-primary bx-flashing-hover" onclick="showWarningToast(\'Retur Barang Selesai!\');"><i class="fa-solid fa-hourglass-start"></i></span>
                                ';
                } elseif ($retur->status_retur == '4') { // RETUR DITOLAK
                    $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('cetak_admin/cetak_acc_retur/' . $retur->retur_id . '/' . $retur->id_unit) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';
                    $row['status_retur'] = '
                                    <span class="btn rounded-pill btn-icon btn-primary bx-flashing-hover" onclick="showWarningToast(\'Retur Barang Ditolak!\');"><i class="fa-solid fa-hourglass-start"></i></span>
                                ';
                }
                $data[] = $row;
            }

            $output = [
                "draw" => $_POST['draw'],
                "recordsTotal" => $this->retur_model->countAllRetur(),
                "recordsFiltered" => $this->retur_model->countFilteredRetur(),
                "data" => $data,
            ];
            echo json_encode($output);
        }
    }

    public function cancelRetur()
    {
        if ($this->input->method() !== 'post') {
            echo json_encode(['status' => false, 'message' => 'Method tidak diizinkan'], 405);
        }

        $retur_id = trim($this->input->post('retur_id'));
        if (empty($retur_id)) {
            echo json_encode(['status' => false, 'message' => 'retur_id kosong'], 400);
        }


        $this->db->trans_begin();

        $row = $this->retur_model->get_by_retur_id($retur_id);
        if (!$row) {
            $this->db->trans_rollback();
            echo json_encode(['status' => false, 'message' => 'Retur tidak ditemukan'], 404);
        }

        if ($row['is_active'] === 'no') {
            $this->db->trans_rollback();
            echo json_encode(['status' => false, 'message' => 'Retur ini sudah dibatalkan sebelumnya'], 409);
        }

        $ok = $this->retur_model->cancel_by_retur_id($retur_id);
        if (!$ok) {
            $this->db->trans_rollback();
            echo json_encode(['status' => false, 'message' => 'Gagal membatalkan retur'], 500);
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode(['status' => false, 'message' => 'Transaksi gagal'], 500);
        }

        $this->db->trans_commit();
        echo json_encode(['status' => true, 'message' => 'Retur berhasil dibatalkan']);
    }


    public function retur_item()
    {
        $raw = $this->input->raw_input_stream;
        $p = json_decode($raw, true);
        if (!is_array($p)) $p = $this->input->post() ?: [];

        $id_pengeluaran = trim($p['id_pengeluaran'] ?? $this->input->get('id_pengeluaran', TRUE) ?? '');
        $id_permintaan  = trim($p['id_permintaan']  ?? $this->input->get('id_permintaan',  TRUE) ?? '');
        $kode_barang    = trim($p['kode_barang']    ?? $this->input->get('kode_barang',    TRUE) ?? '');
        $no_batch       = trim($p['no_batch']       ?? $this->input->get('no_batch',       TRUE) ?? '');
        $qtyParam       = $p['qty'] ?? $this->input->get('qty', TRUE);
        $qty            = is_null($qtyParam) || $qtyParam === '' ? null : (int)$qtyParam;

        $tgl_in    = trim($p['tgl_retur'] ?? $this->input->get('tgl_retur', TRUE) ?? date('Y-m-d'));
        $tgl_retur = date('Y-m-d', strtotime(str_replace('/', '-', $tgl_in)));

        if ($id_pengeluaran === '' || $id_permintaan === '' || $kode_barang === '' || $no_batch === '' || is_null($qty)) {
            $this->output->set_status_header(400);
            echo json_encode(['status' => false, 'message' => 'id_pengeluaran, id_permintaan, kode_barang, no_batch, qty wajib diisi']);
            return;
        }
        if ($qty <= 0) {
            $this->output->set_status_header(400);
            echo json_encode(['status' => false, 'message' => 'qty harus > 0']);
            return;
        }

        try {
            $res = $this->retur_model->returSingleItemAtomic(
                $id_pengeluaran,
                $id_permintaan,
                $kode_barang,
                $no_batch,
                $qty,
                $tgl_retur
            );
            $this->output->set_status_header($res['status'] ? 200 : 400);
            echo json_encode($res);
        } catch (Throwable $e) {
            log_message('error', 'retur_item error: ' . $e->getMessage());
            $this->output->set_status_header(500);
            echo json_encode(['status' => false, 'message' => 'Server error: ' . $e->getMessage()]);
        }
    }

    public function search_barangReturByUnit()
    {
        $id_pengeluaran = $this->input->post('id_pengeluaran');
        $barang = $this->retur_model->getDetailPengeluaranById($id_pengeluaran);

        $results = [];
        foreach ($barang as $b) {
            $results[] = [
                'id' => $b['kode_barang'],
                'text' => $b['nama_barang'],
                'no_batch' => $b['no_batch'],
                'jumlah_pengeluaran' => $b['jumlah_pengeluaran']
            ];
        }

        echo json_encode(['results' => $results]);
    }

    public function searchBarangUnitbyIdUnit()
    {
        $id_unit = $this->session->userdata('id_unit');
        $term = $this->input->get('q');
        $barang = $this->retur_model->getBarangUnitbyIdUnit($term, $id_unit);

        $results = [];
        foreach ($barang as $b) {
            $results[] = [
                'id' => $b->kode_barang,
                'text' => $b->nama_barang,
                'stok_unit' => $b->stok_unit
            ];
        }

        echo json_encode(['results' => $results]);
    }

    public function cariStokBarangUnit()
    {
        $id_unit = $this->session->userdata('id_unit');
        $kode_barang = $this->input->post('kode_barang');
        $data = $this->retur_model->cariStokBarangUnit($id_unit, $kode_barang);
        echo json_encode($data);
    }

    public function addRetur()
    {
        if ($this->input->method() !== 'post') {
            echo json_encode(['status' => 'fail', 'message' => 'Metode tidak diizinkan']);
        }

        $id_unit = $this->session->userdata('id_unit');
        if (empty($id_unit)) {
            $this->output->set_content_type('application/json')->set_status_header(401);
            echo json_encode(['status' => false, 'message' => 'Session unit tidak ditemukan']);
            return;
        }

        $open = $this->retur_model->countOpenReturByUnit($id_unit);
        if ($open > 0) {
            $latest = $this->retur_model->getLatestOpenReturByUnit($id_unit);
            $msg = 'Masih ada retur yang belum selesai (status 0/1). ';
            if ($latest) {
                $msg .= 'Terakhir: ' . $latest['retur_id'] . ' (' . $latest['tgl_retur'] . ').';
            }
            $this->output->set_content_type('application/json');
            echo json_encode(['status' => false, 'message' => $msg]);
            return;
        }

        $tgl_retur_raw = trim($this->input->post('tgl_retur', true));
        $items_json    = $this->input->post('items');
        $items         = json_decode($items_json, true);
        // var_dump($items_json, $items); // debug
        // die;
        if (!$items || !is_array($items) || count($items) === 0) {
            echo json_encode(['status' => 'fail', 'message' => 'Daftar retur kosong']);
        }

        $tgl_retur = $this->_parse_datetime($tgl_retur_raw);

        $created_by = $this->session->userdata('id_user') ?: null;
        $id_unit    = $this->session->userdata('id_unit') ?: null;

        $detail_map = [];
        foreach ($items as $row) {
            $kode    = isset($row['kode_barang']) ? trim($row['kode_barang']) : null;
            $noBatch = isset($row['no_batch']) ? trim($row['no_batch']) : null;
            $qty     = isset($row['jumlah_retur']) ? (float)$row['jumlah_retur'] : 0;

            if (!$kode || !$noBatch || $qty <= 0) continue;

            $key = $kode . '|' . $noBatch;
            if (!isset($detail_map[$key])) {
                $detail_map[$key] = ['kode_barang' => $kode, 'no_batch' => $noBatch, 'qty' => 0.0];
            }
            $detail_map[$key]['qty'] += $qty;
        }
        if (empty($detail_map)) {
            echo json_encode(['status' => 'fail', 'message' => 'Tidak ada item retur yang valid']);
        }

        $this->db->trans_begin();

        $retur_id = null;
        $max_tries = 3;
        for ($i = 0; $i < $max_tries; $i++) {
            $retur_id_try = $this->_generate_retur_id();
            $header = [
                'retur_id'     => $retur_id_try,
                'tgl_retur'    => $tgl_retur,
                'created_by'   => $created_by,
                'id_unit'      => $id_unit,
                'id_user_verif' => null,
                'verif_at'     => null,
                'is_active'    => 'yes',
                'status_retur' => 0,
            ];
            $this->db->insert('tbl_retur', $header);

            if ($this->db->affected_rows() === 1) {
                $retur_id = $retur_id_try;
                break;
            } else {
                $err_no = $this->db->_error_number();
                if ((int)$err_no !== 1062) {
                    $this->db->trans_rollback();
                    echo json_encode([
                        'status'  => 'fail',
                        'message' => 'Gagal menyimpan retur (header): ' . $this->db->_error_message()
                    ]);
                }
            }
        }

        if (!$retur_id) {
            $this->db->trans_rollback();
            echo json_encode([
                'status'  => 'fail',
                'message' => 'Tidak dapat menghasilkan retur_id yang unik. Coba lagi.'
            ]);
        }

        $detail_rows = [];
        foreach ($detail_map as $key => $data) {
            $detail_rows[] = [
                'retur_id'    => $retur_id,
                'kode_barang' => $data['kode_barang'],
                'no_batch'    => $data['no_batch'], // ← tidak lagi pakai $noBatch "terakhir"
                'jml_retur'   => (string)round((float)$data['qty'], 2) // hindari number_format untuk simpan
            ];
        }

        if (!empty($detail_rows)) {
            $this->db->insert_batch('tbl_detail_retur', $detail_rows);
            if ($this->db->affected_rows() <= 0) {
                $this->db->trans_rollback();
                echo json_encode([
                    'status'  => 'fail',
                    'message' => 'Gagal menyimpan retur (detail): ' . $this->db->_error_message()
                ]);
                return;
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode(['status' => 'fail', 'message' => 'Transaksi gagal dibatalkan']);
            return;
        }

        $this->db->trans_commit();
        echo json_encode([
            'status'    => 'ok',
            'message'   => 'Retur berhasil diajukan',
            'retur_id'  => $retur_id,
            'retur_at'  => $tgl_retur
        ]);
    }


    private function _generate_retur_id()
    {
        $prefix = 'RT' . date('Y'); // misal: RTR250826
        $like   = $prefix . '%';

        $row = $this->db->select('MAX(retur_id) AS max_id')
            ->like('retur_id', $prefix, 'after')
            ->get('tbl_retur')
            ->row();

        $last_seq = 0;
        if ($row && !empty($row->max_id)) {
            // Ambil 8 digit terakhir
            $last_seq = (int) substr($row->max_id, -8, 8);
        }
        $next_seq = $last_seq + 1;

        return $prefix . str_pad((string)$next_seq, 8, '0', STR_PAD_LEFT); // RTR2508260001
    }

    private function _parse_datetime($input)
    {
        if (!$input) return date('Y-m-d H:i:s');
        $formats = [
            'Y-m-d H:i:s',
            'Y-m-d H:i',
            'Y-m-d',
            'd-m-Y H:i:s',
            'd-m-Y H:i',
            'd-m-Y'
        ];
        foreach ($formats as $f) {
            $dt = DateTime::createFromFormat($f, $input);
            if ($dt) return $dt->format('Y-m-d H:i:s');
        }
        return date('Y-m-d H:i:s');
    }

    private function _json($data, $status_code = 200)
    {
        return $this->output
            ->set_status_header($status_code)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES))
            ->_display();
    }
}
