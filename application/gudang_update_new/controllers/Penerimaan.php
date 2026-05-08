<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Penerimaan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('pagination');
        $this->load->library('AuthMiddleware');
        $this->load->model('kontrak_model');
        $this->load->model('barang_model');
        $this->load->model('pengadaan_model');
        $this->load->model('opname_model');
        $this->load->model('penerimaan_model');
        $this->load->library('form_validation');
        $this->authmiddleware->check_login();
    }

    public function index()
    {
        $search = $this->input->get('search');

        $config = array();
        $config['base_url'] = base_url('penerimaan/index');
        $config['total_rows'] = $this->penerimaan_model->countDetailKontrak($search);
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
        $data['penerimaan'] = $this->penerimaan_model->getDetailKontrak($config['per_page'], $page, $search);
        $data['search'] = $search;
        $data['page'] = $page;

        if ($this->input->is_ajax_request()) {
            $this->load->view('admin/penerimaan/list_ajax', $data);
        } else {
            $this->load->view('admin/penerimaan/list', $data);
        }
    }

    public function index_penerimaan()
    {
        $this->load->view('admin/penerimaan/list');
    }

    public function getDatatablePenerimaanGudang()
    {
        $list = $this->penerimaan_model->getPenerimaanDatatable();
        $role_spi = $this->session->userdata('id_akses');
        $btn_view = '';
        $data = [];
        $no = $_POST['start'];
        foreach ($list as $penerimaan) {
            if ($role_spi == 9) {
                $btn_view = '                           
                            <button type="button" title="Lihat Barang" class="btn btn-icon btn-primary"
                                onclick="lihatPenerimaanGudang(this, \'' . htmlspecialchars($penerimaan->id_kontrak, ENT_QUOTES, 'UTF-8') . '\', \'' . htmlspecialchars($penerimaan->termin_ke, ENT_QUOTES, 'UTF-8') . '\')">
                                <i class="fa-solid fa-eye"></i>
                            </button>';
            } else {
                $btn_view = '
                            <button type="button" title="Terima Barang" class="btn btn-icon btn-success"
                                onclick="prosesPenerimaanGudang(this, \'' . htmlspecialchars($penerimaan->id_kontrak, ENT_QUOTES, 'UTF-8') . '\', \'' . htmlspecialchars($penerimaan->termin_ke, ENT_QUOTES, 'UTF-8') . '\')">
                                <i class="fa-solid fa-box-open"></i>
                            </button>
                            <button type="button" title="Retur ke PPK" class="btn btn-icon btn-warning"
                                onclick="returToTphp(this, \'' . htmlspecialchars($penerimaan->id_kontrak, ENT_QUOTES, 'UTF-8') . '\', \'' . htmlspecialchars($penerimaan->termin_ke, ENT_QUOTES, 'UTF-8') . '\')">
                                <i class="fa-solid fa-arrow-rotate-left"></i>
                            </button>
                            ';
            }
            $no++;
            $row = [];
            $row['no'] = $no;
            $row['id_tbl_termin'] = 'FT-' . $penerimaan->id_tbl_termin;
            $row['no_kontrak'] = $penerimaan->no_kontrak;
            $row['tgl_kontrak_range'] = date('d-m-Y', strtotime($penerimaan->tgl_kontrak_awal)) . ' s/d ' . date('d-m-Y', strtotime($penerimaan->tgl_kontrak_akhir));
            $row['keterangan'] = $penerimaan->keterangan;
            $row['termin_ke'] = $penerimaan->termin_ke;
            $row['aksi'] =
                '<div class="btn-group" role="group" aria-label="Aksi">'
                . $btn_view .
                '</div>';
            $data[] = $row;
        }

        $output = [
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->penerimaan_model->countAllPenerimaan(),
            "recordsFiltered" => $this->penerimaan_model->countFilteredPenerimaan(),
            "data" => $data,
        ];
        echo json_encode($output);
    }

    public function viewPenerimaanBarang()
    {
        $id_kontrak = $this->input->post('id');
        $termin_ke = $this->input->post('termin_ke');
        $barangPenerimaan = $this->penerimaan_model->getDetailBarangPenerimaan($id_kontrak, $termin_ke);
        $kontrak = $this->penerimaan_model->getKontrakByIdKontrak($id_kontrak);

        $year = date('Y');
        $last_batch = $this->pengadaan_model->get_last_batch();

        $next_batch = $last_batch + 1;
        $no_batch = $year . str_pad($next_batch, 8, '0', STR_PAD_LEFT);

        $timestamp_part = substr(time(), 0, 5);
        $last_id = $this->pengadaan_model->get_last_id();

        $next_id = $last_id + 1;
        $id_pengadaan = 'IPD' . $timestamp_part . str_pad($next_id, 5, '0', STR_PAD_LEFT);

        echo json_encode([
            'barang_penerimaan' => $barangPenerimaan,
            'kontrak' => $kontrak,
            'no_batch' => $no_batch,
            'id_pengadaan' => $id_pengadaan
        ]);
    }

    public function getDatatablePenerimaan()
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
            $dataRecords = $this->penerimaan_model->getDatatablePenerimaan($postData);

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

    public function getBarangSelect2()
    {
        $search = $this->input->post('search');
        $result = $this->penerimaan_model->cariBarangSelect2($search);
        echo json_encode($result);
    }

    public function kartu_stok()
    {
        $this->load->view('admin/penerimaan/kartu_stok');
    }

    public function prosesRetur()
    {
        $json = $this->input->raw_input_stream;
        $data = json_decode($json, true);

        if (!$data || !isset($data['no_kontrak'], $data['tgl_retur'], $data['barang']) || !is_array($data['barang'])) {
            $this->session->set_flashdata('error', 'Harap lengkapi semua data retur.');
            return;
        }

        $no_kontrak = $data['no_kontrak'];
        $tgl_retur = $data['tgl_retur'];
        $created_by = $this->session->userdata('username');

        $retur_id = $this->kontrak_model->get_idRetur();
        if ($retur_id) {
            $tahun = date('Y');
            $tahundb = substr($retur_id->id, 0, 4);
            $id = substr($retur_id->id, 4);
            if ($tahun == $tahundb) {
                $retur_id = (int)$retur_id->id + 1;
            } else {
                $retur_id = date('Y') . '00000001';
            }
        } else {
            $retur_id = date('Y') . '00000001';
        }

        $data_retur = [
            'retur_id'    => $retur_id,
            'jenis_retur' => 2, // 1 Retur Kontrak, 2 Retur Penerimaan
            'no_kontrak'  => $no_kontrak,
            'tgl_retur'   => $tgl_retur,
            'created_by'  => $created_by,
            'is_active'   => 'yes',
            'status_retur' => 1, // 1 Retur Masuak, 2 Retur alah Proses
        ];
        $this->db->insert('tbl_retur', $data_retur);

        foreach ($data['barang'] as $item) {
            $kode_barang = $item['kode_barang'];
            $jml_retur = (int)$item['jumlah_retur'];

            if ($jml_retur > 0) {
                $data_detail = [
                    'retur_id'    => $retur_id,
                    'no_faktur'   => $no_kontrak,
                    'no_batch'    => '',
                    'kode_barang' => $kode_barang,
                    'jml_retur'   => $jml_retur
                ];
                $this->db->insert('tbl_detail_retur', $data_detail);
            }
        }

        $this->db->set('retur_id', $retur_id);
        $this->db->set('st_kontrak', 5); // 1 Retur Masuk, 2 Retur dalam Proses
        $this->db->where('no_kontrak', $no_kontrak);
        $this->db->update('tbl_kontrak');

        $response = ['status' => 'success', 'message' => 'Retur berhasil diproses.'];
        echo json_encode($response);
    }

    public function create()
    {
        $data['barang'] = $this->barang_model->get_barang_pengadaan();
        $data['barang_saja'] = $this->barang_model->get_all_barang();
        $data['suppliers'] = $this->kontrak_model->get_all_suppliers();
        $data['user'] = $this->session->userdata('user_id');

        $timestamp_part = substr(time(), 0, 5);
        $last_id = $this->kontrak_model->get_last_id();

        $next_id = $last_id + 1;
        $data['no_faktur'] = 'FTR' . $timestamp_part . str_pad($next_id, 5, '0', STR_PAD_LEFT);
        $this->load->view('admin/penerimaan/proses_form', $data);
    }

    public function proses($no_faktur)
    {
        $kontrak = $this->kontrak_model->get_kontrak_by_noFaktur($no_faktur);
        $data['kontrak'] = $this->kontrak_model->get_kontrak_by_noFaktur($no_faktur);
        $data['detail_kontrak'] = $this->kontrak_model->get_detail_kontrak($no_faktur);
        $data['barang_saja'] = $this->barang_model->get_all_barang();
        $data['suppliers'] = $this->kontrak_model->get_all_suppliers();

        $timestamp_part = substr(time(), 0, 5);
        $last_id = $this->pengadaan_model->get_last_id();

        $next_id = $last_id + 1;
        $data['id_pengadaan'] = 'IPD' . $timestamp_part . str_pad($next_id, 5, '0', STR_PAD_LEFT);

        $year = date('Y');
        $last_batch = $this->pengadaan_model->get_last_batch();

        $next_batch = $last_batch + 1;
        $data['no_batch'] = $year . str_pad($next_batch, 8, '0', STR_PAD_LEFT);

        $data_kontrak = $this->kontrak_model->get_detail_kontrak($no_faktur);

        $group_data = [];
        foreach ($data_kontrak as $dk) {
            $kode_barang_array = $dk['kode_barang'];
            $no_faktur_array = $dk['no_faktur'];
            $sisa_brg = $this->penerimaan_model->getdetail_pengadaan_sisa($kode_barang_array, $no_faktur_array);
            $group_data[] = [
                'kode_barang' => $dk['kode_barang'],
                'nama_barang' => $dk['nama_barang'],
                'no_faktur' => $dk['no_faktur'],
                'harga' => $dk['harga'],
                'jml_brg_terima' => $dk['jml_brg_terima'],
                'jml_brg_kontrak' => $dk['jml_brg_kontrak'],
                'total_brg_kontrak' => $dk['total_brg_kontrak'],
                'jml_pengadaan' => $dk['jml_pengadaan'],
                'total_harga' => $dk['total_harga']
            ];
        }
        $data['group_data'] = $group_data;
        $this->load->view('admin/penerimaan/proses_form', $data);
    }

    public function prosesPengadaan()
    {
        $role_spi = $this->session->userdata('id_akses');
        if ($role_spi == 9) {
            echo json_encode(['status' => false, 'message' => 'Anda tidak memiliki akses untuk melakukan proses penerimaan.']);
            return;
        }
        $user_id         = $this->session->userdata('id_user');
        $id_pengadaan    = $this->input->post('id_pengadaan');
        $no_batch        = $this->input->post('no_batch');
        $no_kontrak      = $this->input->post('no_kontrak');
        $no_faktur       = $this->input->post('no_faktur');
        $id_termin       = $this->input->post('id_termin');
        $tgl_pengadaan   = $this->input->post('tgl_terima');
        $kode_barang     = $this->input->post('kode_barang');
        $harga           = $this->input->post('harga');
        $jumlahPengadaan = $this->input->post('jml_pengadaan');
        $termin_ke       = $this->input->post('termin_ke');
        $st_kontrak      = '0';
        $modeGudang      = '1';

        if ($this->opname_model->cekSesiAktifHariIniGudang($modeGudang)) {
            echo json_encode(['status' => false, 'message' => 'Tidak dapat memproses. Sedang stok opname.']);
            return;
        }

        $data_pengadaan = [
            'id_pengadaan' => $id_pengadaan,
            'tgl_pengadaan' => $tgl_pengadaan,
            'no_batch' => $no_batch,
            'id_user' => $user_id,
            'id_termin' => $id_termin
        ];
        $ins_pengadaan = $this->pengadaan_model->insert_pengadaan($data_pengadaan);

        if (!$ins_pengadaan) {
            echo json_encode(['status' => false, 'message' => 'Gagal menyimpan data pengadaan.']);
            return;
        }

        $detail_pengadaan = [];
        $trans_masuk = [];
        $data_batch = [];

        $lastTrans = $this->penerimaan_model->get_idTrans();
        $tahunNow = date('Y');
        $last_id_trans = $lastTrans ? (int)(substr($lastTrans->id, 4)) : 0;
        $tahun_db = $lastTrans ? substr($lastTrans->id, 0, 4) : $tahunNow;

        for ($i = 0; $i < count($kode_barang); $i++) {
            $kode = $kode_barang[$i];
            $jml = $jumlahPengadaan[$i];
            $hrg = $harga[$i];

            if ($tahunNow == $tahun_db) {
                $last_id_trans += 1;
            } else {
                $tahun_db = $tahunNow;
                $last_id_trans = 1;
            }
            $id_trans = $tahun_db . str_pad($last_id_trans, 8, '0', STR_PAD_LEFT);

            $detail_pengadaan[] = [
                'id_pengadaan' => $id_pengadaan,
                'kode_barang' => $kode,
                'jml_pengadaan' => $jml,
                'harga' => $hrg,
                'no_faktur' => $no_faktur,
                'no_batch' => $no_batch,
                'no_kontrak' => $no_kontrak
            ];

            $trans_masuk[] = [
                'id_trans' => $id_trans,
                'id_pengadaan' => $id_pengadaan,
                'tgl_trans' => $tgl_pengadaan,
                'no_batch' => $no_batch,
                'kode_barang' => $kode,
                'stok_batch' => $jml,
                'jml_masuk' => $jml,
                'jenis_trans' => '1'
            ];

            $data_batch[] = [
                'id_pengadaan' => $id_pengadaan,
                'tgl_pengadaan' => $tgl_pengadaan,
                'no_batch' => $no_batch,
                'kode_barang' => $kode,
                'stok_batch' => $jml,
                'harga' => $hrg
            ];
        }

        $this->pengadaan_model->insert_detail_pengadaan_batch($detail_pengadaan);
        $this->pengadaan_model->insertTransBarangMasukBatch($trans_masuk);
        $this->pengadaan_model->insert_batch_barang($data_batch);

        foreach (array_unique($kode_barang) as $kode) {
            $this->barang_model->sync_stok_global_from_batch($kode);
        }

        $isBertahap = $this->penerimaan_model->isBertahap($id_termin);

        if ($isBertahap) {
            // --- BERTAHAP: naikkan posted per item sesuai delta ---
            $rows = $this->db->select('kode_barang, jml_terima, COALESCE(jml_terima_posted,0) AS posted', false)
                ->from('tbl_detail_termin')
                ->where('id_termin', $id_termin)
                ->where('termin_ke', (int)$termin_ke)
                ->get()->result();

            $deltaMap = [];
            foreach ($rows as $r) {
                $deltaMap[$r->kode_barang] = max(0, (int)$r->jml_terima - (int)$r->posted);
            }

            // Naikkan posted hanya sebesar delta (anti dobel)
            for ($i = 0; $i < count($kode_barang); $i++) {
                $kode   = $kode_barang[$i];
                $reqQty = (int)$jumlahPengadaan[$i];
                $delta  = (int)($deltaMap[$kode] ?? 0);
                if ($delta <= 0) continue;

                $postQty = min($reqQty, $delta);
                if ($postQty <= 0) continue;

                $this->db->where([
                    'id_termin'   => $id_termin,
                    'termin_ke'   => (int)$termin_ke,
                    'kode_barang' => $kode
                ])->set('jml_terima_posted', 'COALESCE(jml_terima_posted,0) + ' . $postQty, false)
                    ->set('last_posted_at', date('Y-m-d H:i:s'))
                    ->set('last_posted_by', $user_id)
                    ->update('tbl_detail_termin');
            }

            // Status termin (bertahap): 0 kalau masih ada delta posted; 2 kalau semua posted==terima
            $aggTerm = $this->db->select("
                    COALESCE(SUM(CASE WHEN COALESCE(jml_terima_posted,0) < jml_terima THEN 1 ELSE 0 END),0) AS kurang_posted
                ", false)->from('tbl_detail_termin')
                ->where('id_termin', $id_termin)
                ->where('termin_ke', (int)$termin_ke)
                ->get()->row();

            $statusTermin = ((int)($aggTerm->kurang_posted ?? 0) > 0) ? 0 : 2;
            $this->db->where(['id_termin' => $id_termin, 'termin_ke' => (int)$termin_ke])
                ->update('tbl_termin', ['status' => $statusTermin]);

            // Status kontrak (bertahap): delta posted? -> 9; masih sisa terima? -> 8; tuntas -> 0
            $qKurangTerima = $this->db->query("
                SELECT COUNT(*) AS n FROM (
                  SELECT kode_barang,
                         MAX(jml_brg_kontrak) AS kontrak_qty,
                         SUM(jml_terima)      AS terima_qty
                  FROM tbl_detail_termin
                  WHERE id_termin = ?
                  GROUP BY kode_barang
                ) x WHERE x.terima_qty < x.kontrak_qty
            ", [$id_termin])->row();
            $kurangTerimaAll = (int)($qKurangTerima->n ?? 0);

            $qKurangPosted = $this->db->query("
                SELECT COUNT(*) AS n FROM (
                  SELECT kode_barang,
                         SUM(COALESCE(jml_terima_posted,0)) AS posted_qty,
                         SUM(jml_terima)                    AS terima_qty
                  FROM tbl_detail_termin
                  WHERE id_termin = ?
                  GROUP BY kode_barang
                ) y WHERE y.posted_qty < y.terima_qty
            ", [$id_termin])->row();
            $kurangPostedAll = (int)($qKurangPosted->n ?? 0);

            $st_kontrak = 0;
            if ($kurangPostedAll > 0)      $st_kontrak = 9;
            elseif ($kurangTerimaAll > 0)  $st_kontrak = 8;

            $this->db->where('no_faktur', $no_faktur)->update('tbl_kontrak', ['st_kontrak' => $st_kontrak]);
        } else {
            // --- NORMAL: tidak pakai posted; begitu gudang proses, termin selesai ---
            // termin yang diproses -> 2 (Selesai)
            $this->db->where(['id_termin' => $id_termin, 'termin_ke' => (int)$termin_ke])
                ->update('tbl_termin', ['status' => 2]);

            // termin berikutnya (kalau ada) -> 1 (Siap TPHP); yang lebih jauh biarkan 3 (non-aktif)
            $next = ((int)$termin_ke) + 1;
            $this->db->where(['id_termin' => $id_termin, 'termin_ke' => $next])
                ->update('tbl_termin', ['status' => 1]);

            // Status kontrak (normal): target = SUM kontrak semua termin; bila belum penuh -> 8; bila penuh -> 0
            $q = $this->db->query("
                SELECT COUNT(*) AS n FROM (
                  SELECT kode_barang,
                         SUM(jml_brg_kontrak) AS kontrak_qty,
                         SUM(jml_terima)      AS terima_qty
                  FROM tbl_detail_termin
                  WHERE id_termin = ?
                  GROUP BY kode_barang
                ) x WHERE x.terima_qty < x.kontrak_qty
            ", [$id_termin])->row();
            $kurangAll = (int)($q->n ?? 0);
            $st_kontrak = ($kurangAll > 0) ? 8 : 0;

            $this->db->where('no_faktur', $no_faktur)->update('tbl_kontrak', ['st_kontrak' => $st_kontrak]);
        }

        // ======================================================
        // PATCH SELESAI – JANGAN panggil updateStatusTermin/Kontrak lama
        // ======================================================

        $this->db->trans_commit();
        echo json_encode(['status' => true, 'message' => 'Proses penerimaan barang berhasil.']);
    }

    public function prosesPengadaan_V1()
    {
        $user_id       = $this->session->userdata('id_user');
        $id_pengadaan  = $this->input->post('id_pengadaan');
        $no_batch      = $this->input->post('no_batch');
        $no_kontrak    = $this->input->post('no_kontrak');
        $no_faktur     = $this->input->post('no_faktur');
        $id_termin     = $this->input->post('id_termin');
        $termin_ke     = (int)$this->input->post('termin_ke');
        $tgl_pengadaan = $this->input->post('tgl_terima'); // gunakan tgl terima sebagai tgl masuk gudang

        if ($this->opname_model->cekSesiAktifHariIniGudang('1')) {
            echo json_encode(['status' => false, 'message' => 'Tidak dapat memproses. Sedang stok opname.']);
            return;
        }

        $this->db->trans_begin();

        // 1) Ambil SEMUA item di termin ini yang masih punya delta (jml_terima > jml_terima_posted)
        $items = $this->db->select('kode_barang, jml_brg_kontrak, jml_terima, COALESCE(jml_terima_posted,0) AS jml_terima_posted, harga')
            ->from('tbl_detail_termin')
            ->where('id_termin', $id_termin)
            ->where('termin_ke', $termin_ke)
            ->where('jml_terima > COALESCE(jml_terima_posted,0)', null, false)
            ->get()->result();

        if (!$items) {
            // Tidak ada yang perlu dipost ke gudang
            echo json_encode(['status' => false, 'message' => 'Tidak ada delta penerimaan untuk diproses.']);
            return;
        }

        // 2) Simpan header pengadaan
        $ins_header = $this->pengadaan_model->insert_pengadaan([
            'id_pengadaan'  => $id_pengadaan,
            'tgl_pengadaan' => $tgl_pengadaan,
            'no_batch'      => $no_batch,
            'id_user'       => $user_id,
            'id_termin'     => $id_termin
        ]);
        if (!$ins_header) {
            $this->db->trans_rollback();
            echo json_encode(['status' => false, 'message' => 'Gagal menyimpan header pengadaan.']);
            return;
        }

        // 3) Siapkan batch insert
        $detail_pengadaan = [];
        $trans_masuk      = [];
        $data_batch       = [];

        $lastTrans    = $this->penerimaan_model->get_idTrans();
        $tahunNow     = date('Y');
        $last_id_num  = $lastTrans ? (int)substr($lastTrans->id, 4) : 0;
        $tahun_db     = $lastTrans ? substr($lastTrans->id, 0, 4) : $tahunNow;

        foreach ($items as $it) {
            $kode  = $it->kode_barang;
            $delta = (int)$it->jml_terima - (int)$it->jml_terima_posted; // inilah qty yang HARUS dipost
            if ($delta <= 0) continue; // safety

            // Generate id_trans
            if ($tahunNow == $tahun_db) {
                $last_id_num += 1;
            } else {
                $tahun_db = $tahunNow;
                $last_id_num = 1;
            }
            $id_trans = $tahun_db . str_pad($last_id_num, 8, '0', STR_PAD_LEFT);

            $harga = (float)($it->harga ?? 0); // kalau harga mau diambil dari detail termin

            $detail_pengadaan[] = [
                'id_pengadaan'  => $id_pengadaan,
                'kode_barang'   => $kode,
                'jml_pengadaan' => $delta,
                'harga'         => $harga,
                'no_faktur'     => $no_faktur,
                'no_batch'      => $no_batch,
                'no_kontrak'    => $no_kontrak
            ];
            $trans_masuk[] = [
                'id_trans'     => $id_trans,
                'id_pengadaan' => $id_pengadaan,
                'tgl_trans'    => $tgl_pengadaan,
                'no_batch'     => $no_batch,
                'kode_barang'  => $kode,
                'stok_batch'   => $delta,
                'jml_masuk'    => $delta,
                'jenis_trans'  => '1'
            ];
            $data_batch[] = [
                'id_pengadaan'  => $id_pengadaan,
                'tgl_pengadaan' => $tgl_pengadaan,
                'no_batch'      => $no_batch,
                'kode_barang'   => $kode,
                'stok_batch'    => $delta,
                'harga'         => $harga
            ];

            // 4) Kunci progress posted (anti dobel kirim)
            $this->db->where([
                'id_termin'   => $id_termin,
                'termin_ke'   => $termin_ke,
                'kode_barang' => $kode
            ])->set('jml_terima_posted', 'jml_terima_posted + ' . $delta, false)
                ->set('last_posted_at', date('Y-m-d H:i:s'))
                ->set('last_posted_by', $user_id)
                ->update('tbl_detail_termin');
        }

        if ($detail_pengadaan) $this->pengadaan_model->insert_detail_pengadaan_batch($detail_pengadaan);
        if ($trans_masuk)      $this->pengadaan_model->insertTransBarangMasukBatch($trans_masuk);
        if ($data_batch)       $this->pengadaan_model->insert_batch_barang($data_batch);

        // 5) Sync stok global
        foreach ($items as $it) {
            $this->barang_model->sync_stok_global_from_batch($it->kode_barang);
        }

        // 6) Update status:
        // Termin: 2 jika semua item jml_terima==jml_brg_kontrak dan posted==terima; selain itu 0
        $row = $this->db->select("
        SUM(jml_terima < jml_brg_kontrak) AS kurang_terima,
        SUM(COALESCE(jml_terima_posted,0) < jml_terima) AS kurang_posted
    ", false)->from('tbl_detail_termin')
            ->where('id_termin', $id_termin)
            ->where('termin_ke', $termin_ke)
            ->get()->row();

        $statusTermin = ((int)$row->kurang_terima === 0 && (int)$row->kurang_posted === 0) ? 2 : 0;
        $this->db->where(['id_termin' => $id_termin, 'termin_ke' => $termin_ke])->update('tbl_termin', ['status' => $statusTermin]);

        // Kontrak: 0 jika semua termin selesai; selain itu 9 (sedang proses gudang)
        $unfinished = $this->db->select("
        SUM(jml_terima < jml_brg_kontrak OR COALESCE(jml_terima_posted,0) < jml_terima) AS n
    ", false)->from('tbl_detail_termin')
            ->where('id_termin', $id_termin)
            ->get()->row()->n ?? 1;

        $st_kontrak = ((int)$unfinished > 0) ? 9 : 0;
        $this->db->where('no_faktur', $no_faktur)->update('tbl_kontrak', ['st_kontrak' => $st_kontrak]);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            echo json_encode(['status' => false, 'message' => 'Transaksi gagal.']);
            return;
        }
        $this->db->trans_commit();

        // Pesan sesuai maumu: “sudah diproses ke gudang, tapi masih ada yang belum terpenuhi”
        $msg = ($statusTermin === 0 || $st_kontrak === 9)
            ? 'Sebagian penerimaan dipost ke gudang. Status dikembalikan karena masih ada barang belum terpenuhi.'
            : 'Semua penerimaan sudah dipost dan termin/faktur selesai.';
        echo json_encode(['status' => true, 'message' => $msg]);
    }


    public function prosesReturTPHP()
    {
        $user_id         = $this->session->userdata('id_user');
        $id_pengadaan    = $this->input->post('id_pengadaan');
        $no_batch        = $this->input->post('no_batch');
        $no_kontrak      = $this->input->post('no_kontrak');
        $no_faktur       = $this->input->post('no_faktur');
        $id_termin       = $this->input->post('id_termin');
        $tgl_pengadaan   = $this->input->post('tgl_terima');
        $kode_barang     = $this->input->post('kode_barang');
        $harga           = $this->input->post('harga');
        $jumlahPengadaan = $this->input->post('jml_pengadaan');
        $termin_ke       = $this->input->post('termin_ke');
        $st_kontrak      = '8';
        $modeGudang      = '1';

        if ($this->opname_model->cekSesiAktifHariIniGudang($modeGudang)) {
            echo json_encode(['status' => false, 'message' => 'Tidak dapat memproses. Sedang stok opname.']);
            return;
        }

        $this->penerimaan_model->updateStatusKontrakRetur($no_faktur, $st_kontrak);
        $this->penerimaan_model->updateStatusTerminRetur($id_termin, $termin_ke);

        echo json_encode(['status' => true, 'message' => 'Proses penerimaan barang berhasil.']);
    }

    public function getBadgeCountPenerimaan()
    {
        $count = $this->penerimaan_model->getBadgeCount();
        echo json_encode(['count' => $count]);
    }

    private function updateBadgeCount()
    {
        $badgeCount = $this->penerimaan_model->getBadgeCount();
        $this->cache->save('badge_count', $badgeCount, 300);
    }

    // public function update()
    // {
    //     $no_faktur = $this->input->post('no_faktur');
    //     $tgl_pengadaan = $this->input->post('tgl_terima');
    //     $no_faktur = $this->input->post('no_faktur');
    //     $dataKontrakDiterima = json_decode($this->input->post('dataKontrakDiterima'), true);

    //     if (empty($dataKontrakDiterima)) {
    //         $this->session->set_flashdata('error', 'Harap lengkapi semua data kontrak.');
    //         redirect('penerimaan/edit/' . $no_faktur);
    //     }
    //     foreach ($dataKontrakDiterima as $item) {
    //         $kode_barang = $item['kode_barang'];
    //         $jml_brg_input = $item['jml_brg_terima'];
    //     }

    //     $this->form_validation->set_rules('tgl_terima', 'Tanggal Barang Diterima', 'required');

    //     if ($this->form_validation->run() == FALSE) {
    //         $this->edit($no_faktur);
    //     } else {

    //         $this->kontrak_model->updatePenerimaanKontrak($dataKontrakDiterima);
    //         $this->kontrak_model->updateStatKontrak($dataKontrakDiterima);

    //         $this->session->set_flashdata('success', 'Data Pengadaan berhasil diperbarui.');

    //         redirect('penerimaan/index');
    //     }
    // }
}
