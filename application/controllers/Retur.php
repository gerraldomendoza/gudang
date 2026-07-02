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
        $this->load->view('admin/retur/list');
    }

    public function getBadgeCountRetur()
    {
        $count = $this->retur_model->getBadgeCountRetur();
        echo json_encode(['retur_count' => $count]);
    }

    private function updateBadgeCountRetur()
    {
        $count = $this->retur_model->getBadgeCountRetur();
        $this->cache->save('retur_count', $count, 300);
    }


    public function getDatatableReturGudang()
    {
        $list = $this->retur_model->getReturDatatableGudang();
        $data = [];
        $no = $_POST['start'];
        foreach ($list as $retur) {
            $no++;
            $row = [];
            $row['no'] = $no;
            $row['id_retur'] = '
                                <a href="javascript:void(0)"  onclick="openProsesRetur(\'' . $retur->retur_id . '\')">
                                    <strong>' . $retur->retur_id . '</strong>
                                </a>
                            ';
            $row['tgl_retur'] = date('d-m-Y H:i:s', strtotime($retur->tgl_retur));
            $row['nama_unit'] = $retur->nama_unit;
            if ($retur->status_retur == '0') { // MENUNGGU VERIF KA INSTALASI

                $row['status_retur'] = '
                                    <span class="btn rounded-pill btn-icon btn-primary bx-flashing-hover" onclick="showWarningToast(\'Menunggu Verifikasi Pimpinan Unit!\');"><i class="fa-solid fa-hourglass-start"></i></span> ||

                                    <a class="btn rounded-pill btn-icon btn-danger bx-flashing-hover" onclick="return confirm(\'Are you sure you want to delete this item?\');" href="' . base_url('permintaan/delete/' . $retur->retur_id) . '">
                                        <i class="bx bxs-trash"></i>
                                    </a>
                                ';
            } elseif ($retur->status_retur == '1') { // SAMPAI GUDANG DAN MENUNGGU
                $row['status_retur'] = '
                                    <span class="btn rounded-pill btn-icon btn-primary bx-flashing-hover" onclick="showWarningToast(\'Menunggu Verifikasi Gudang Rumah Tangga!\');"><i class="fa-solid fa-hourglass-start"></i></span>
                                ';
            } elseif ($retur->status_retur == '2') { // RETUR ACC

                $row['status_retur'] = '
                                    <span class="btn rounded-pill btn-icon btn-primary bx-flashing-hover" onclick="showWarningToast(\'Retur Barang Disetujui!\');"><i class="fa-solid fa-hourglass-start"></i></span>
                                ';
            } elseif ($retur->status_retur == '3') { // RETUR SELESAI

                $row['status_retur'] = '
                                    <span class="btn rounded-pill btn-icon btn-primary bx-flashing-hover" onclick="showWarningToast(\'Retur Barang Selesai!\');"><i class="fa-solid fa-hourglass-start"></i></span>
                                ';
            } elseif ($retur->status_retur == '4') { // RETUR DITOLAK
                $row['status_retur'] = '
                                    <span class="btn rounded-pill btn-icon btn-primary bx-flashing-hover" onclick="showWarningToast(\'Retur Barang Ditolak!\');"><i class="fa-solid fa-hourglass-start"></i></span>
                                ';
            }

            if ($retur->status_retur == '1') {
            }
            $data[] = $row;
        }

        $output = [
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->retur_model->countAllReturGudang(),
            "recordsFiltered" => $this->retur_model->countFilteredReturGudang(),
            "data" => $data,
        ];
        echo json_encode($output);
    }


    public function getDatatableReturGudangRiwayat()
    {
        $list = $this->retur_model->getReturDatatableGudangRiwayat();
        $data = [];
        $no = $_POST['start'];
        foreach ($list as $retur) {
            $no++;
            $row = [];
            $row['no'] = $no;
            $row['id_retur'] = '
                                <a href="javascript:void(0)"  onclick="viewRetur(\'' . $retur->retur_id . '\')">
                                    <strong>' . $retur->retur_id . '</strong>
                                </a>
                            ';
            $row['tgl_retur'] = date('d-m-Y H:i:s', strtotime($retur->tgl_retur));
            $row['nama_unit'] = $retur->nama_unit;
            $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('cetak_admin/cetak_acc_retur/' . $retur->retur_id . '/' . $retur->id_unit) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';
            $data[] = $row;
        }

        $output = [
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->retur_model->countAllReturGudangRiwayat(),
            "recordsFiltered" => $this->retur_model->countFilteredReturGudangRiwayat(),
            "data" => $data,
        ];
        echo json_encode($output);
    }

    public function viewReturProses()
    {
        $retur_id = $this->input->post('retur_id', true);
        if (empty($retur_id)) {
            $this->output->set_content_type('application/json')->set_status_header(400);
            echo json_encode(['status' => false, 'message' => 'retur_id kosong']);
            return;
        }

        $retur = $this->retur_model->getReturById($retur_id);
        if (!$retur) {
            $this->output->set_content_type('application/json')->set_status_header(404);
            echo json_encode(['status' => false, 'message' => 'Retur tidak ditemukan']);
            return;
        }

        // pastikan sudah diverifikasi (status 1)
        if ((int)($retur['status_retur'] ?? 0) !== 1) {
            $this->output->set_content_type('application/json');
            echo json_encode(['status' => false, 'message' => 'Retur belum diverifikasi / sudah diproses']);
            return;
        }

        $detail = $this->retur_model->getDetailReturForProcess($retur_id);

        $this->output->set_content_type('application/json');
        echo json_encode([
            'status'        => true,
            'retur'         => $retur,
            'detail_retur'  => $detail
        ]);
    }

    public function prosesReturGudang()
    {
        $role_spi = $this->session->userdata('id_akses');
        if ($role_spi == '9') {
            echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki akses untuk memproses retur.']);
            return;
        }
        if ($this->input->method() !== 'post') {
            echo json_encode(['status' => false, 'message' => 'Method tidak diizinkan']);
            return;
        }

        $retur_id = $this->input->post('id_retur', true);
        if (empty($retur_id)) {
            echo json_encode(['status' => false, 'message' => 'ID retur kosong']);
            return;
        }

        // ambil user gudang dari session
        $proses_by = $this->session->userdata('id_user') ?? $this->session->userdata('user_id') ?? 'gudang';

        // Eksekusi proses
        $res = $this->retur_model->process_retur($retur_id, $proses_by);

        $this->output->set_content_type('application/json');
        echo json_encode(['status' => $res['ok'], 'message' => $res['message']]);
    }

    public function viewReturBarang()
    {
        $id_pengeluaran = $this->input->post('id_pengeluaran');

        $detailBarangPengeluaran = $this->retur_model->getDetailPengeluaranById($id_pengeluaran);
        $pengeluaran = $this->retur_model->getPengeluaranById($id_pengeluaran);

        echo json_encode([
            'detailBarangPengeluaran' => $detailBarangPengeluaran,
            'pengeluaran' => $pengeluaran
        ]);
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

    public function retur_item()
    {
        // Ambil JSON/body atau form/query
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

        // Validasi minimal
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

        $tgl_retur_raw = trim($this->input->post('tgl_retur', true));
        $items_json    = $this->input->post('items'); // jangan xss_clean dulu karena JSON
        $items         = json_decode($items_json, true);

        // Validasi awal
        if (!$items || !is_array($items) || count($items) === 0) {
            echo json_encode(['status' => 'fail', 'message' => 'Daftar retur kosong']);
        }

        // Normalisasi tanggal -> Y-m-d H:i:s
        $tgl_retur = $this->_parse_datetime($tgl_retur_raw);

        // Ambil konteks user dari session (silakan sesuaikan key-nya)
        $created_by = $this->session->userdata('id_user') ?: null;
        $id_unit    = $this->session->userdata('id_unit') ?: null;

        // Gabungkan item dengan kode_barang yang sama (biar tidak duplikat baris detail)
        $detail_map = [];
        foreach ($items as $row) {
            $kode = isset($row['kode_barang']) ? trim($row['kode_barang']) : null;
            $qty  = isset($row['jumlah_retur']) ? (float) $row['jumlah_retur'] : 0;

            if (!$kode || $qty <= 0) continue;
            if (!isset($detail_map[$kode])) $detail_map[$kode] = 0.0;
            $detail_map[$kode] += $qty;
        }
        if (empty($detail_map)) {
            echo json_encode(['status' => 'fail', 'message' => 'Tidak ada item retur yang valid']);
        }

        $this->db->trans_begin();

        // Coba insert header dengan perlindungan duplikat retur_id (up to 3 kali)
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
                'status_retur' => 0, // 0 = diajukan/menunggu verifikasi (silakan sesuaikan)
            ];
            $this->db->insert('tbl_retur', $header);

            if ($this->db->affected_rows() === 1) {
                $retur_id = $retur_id_try;
                break;
            } else {
                // Cek apakah gagal karena unique key (duplikat)
                $err_no = $this->db->_error_number();
                if ((int)$err_no !== 1062) {
                    // Bukan duplikat, hentikan
                    $this->db->trans_rollback();
                    echo json_encode([
                        'status'  => 'fail',
                        'message' => 'Gagal menyimpan retur (header): ' . $this->db->_error_message()
                    ]);
                }
                // Kalau 1062, ulangi generate ID
            }
        }

        if (!$retur_id) {
            $this->db->trans_rollback();
            echo json_encode([
                'status'  => 'fail',
                'message' => 'Tidak dapat menghasilkan retur_id yang unik. Coba lagi.'
            ]);
        }

        // Siapkan detail
        $detail_rows = [];
        foreach ($detail_map as $kode => $qty) {
            $detail_rows[] = [
                'retur_id'    => $retur_id,
                'kode_barang' => $kode,
                'no_batch'    => null, // jika nanti ada batch, isi di sini
                'jml_retur'   => number_format((float)$qty, 2, '.', '')
            ];
        }

        // Insert batch detail
        if (!empty($detail_rows)) {
            $this->db->insert_batch('tbl_detail_retur', $detail_rows);
            if ($this->db->affected_rows() <= 0) {
                $this->db->trans_rollback();
                echo json_encode([
                    'status'  => 'fail',
                    'message' => 'Gagal menyimpan retur (detail): ' . $this->db->_error_message()
                ]);
            }
        }

        // Sukses
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode(['status' => 'fail', 'message' => 'Transaksi gagal dibatalkan']);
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
