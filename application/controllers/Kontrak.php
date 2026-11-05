<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Kontrak extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('pagination');
        $this->load->library('AuthMiddleware');
        $this->load->model('kontrak_model');
        $this->load->model('barang_model');
        $this->load->model('penerimaan_model');
        $this->load->library('form_validation');
        $this->authmiddleware->check_login();
    }

    public function index()
    {
        $search = $this->input->get('search');

        $config = array();
        $config['base_url'] = base_url('kontrak/index');
        $config['total_rows'] = $this->kontrak_model->countDetailKontrak($search);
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
        $data['kontrak'] = $this->kontrak_model->getDetailKontrak($config['per_page'], $page, $search);
        $data['search'] = $search;
        $data['page'] = $page;

        if ($this->input->is_ajax_request()) {
            $this->load->view('admin/kontrak/list_ajax', $data);
        } else {
            $this->load->view('admin/kontrak/list', $data);
        }
    }

    //Unused
    public function index_tphp1()
    {
        $search = $this->input->get('search');

        $config = array();
        $config['base_url'] = base_url('kontrak/index_tphp');
        $config['total_rows'] = $this->kontrak_model->countDetailKontrak($search);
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
        $data['kontrak'] = $this->kontrak_model->getDetailKontrak($config['per_page'], $page, $search);
        $data['search'] = $search;
        $data['page'] = $page;

        if ($this->input->is_ajax_request()) {
            $this->load->view('admin/kontrak/list_ajax_tphp', $data);
        } else {
            $this->load->view('admin/kontrak/list_tphp', $data);
        }
    }

    public function adendum()
    {
        $this->load->view('admin/kontrak/list_adendum');
    }


    public function getDatatableAdendum()
    {
        $list = $this->kontrak_model->getKontrakAdendumDatatable();
        $data = [];
        $no   = (int)($_POST['start'] ?? 0);

        foreach ($list as $adendum) {
            $no++;
            $row = [];
            $row['no']          = $no;
            $row['no_kontrak']  = $adendum->no_kontrak;
            $row['no_faktur']   = $adendum->no_faktur;
            $row['masa_kontrak'] = date('d-m-Y', strtotime($adendum->tgl_kontrak_awal)) . ' s/d ' . date('d-m-Y', strtotime($adendum->tgl_kontrak_akhir));
            $row['jml_termin']  = $adendum->jml_termin ?: 0;
            $row['created_at']  = isset($adendum->created_at) ? $adendum->created_at : $adendum->tgl_faktur;

            if ($adendum->st_kontrak == 0) {
                $row['status']      = ' <span class="btn rounded-pill btn-icon btn-warning " onclick="showWarningToast(\'Kontrak Barang diadendum!\');">
                                            <i class="fa-solid fa-clock-rotate-left"></i>
                                        </span>';
            }
            if ($adendum->st_kontrak == 1) {
                $row['status']      = ' <span class="btn rounded-pill btn-icon btn-primary " onclick="showWarningToast(\'Belum Input Termin!\');">
                                            <i class="fa-solid fa-clock-rotate-left"></i>
                                        </span>';
                $row['aksi']        = ' <div class="btn-group" role="group" aria-label="Third group" bis_skin_checked="1">
                                        <button type="button" title="Tambah Termin" class="btn btn-icon btn-success " onclick="addTermin(\'' . $adendum->no_faktur . '\', \'' . $adendum->no_kontrak . '\', \'' . $adendum->id . '\')">
                                            <i class="bx bx-plus-medical"></i>
                                        </button>
                                        <button type="button" title="Edit Adendum Kontrak" class="btn btn-icon btn-warning" onclick="editKontrak(\'' . $adendum->id . '\', 2)">
                                            <i class="fa-solid fa-pencil"></i>
                                        </button>                
                                        <button type="button" title="Riwayat Adendum" class="btn btn-icon btn-secondary " onclick="riwayatAdendum(\'' . $adendum->id . '\')">
                                            <i class="fa-solid fa-list-ul"></i>
                                        </button>
                                        </div>';
            }

            if ($adendum->st_kontrak == 7) {
                $row['status']      = ' <span class="btn rounded-pill btn-icon btn-warning " onclick="showWarningToast(\'Kontrak ini diadendum\');">
                                            <i class="fa-solid fa-hourglass-half"></i>
                                        </span>';
                $row['aksi']        = ' <div class="btn-group" role="group" aria-label="Third group" bis_skin_checked="1">';

                if ($adendum->status == 1) {
                    $row['aksi'] .= '<button type="button" title="Kirim ke TPHP" class="btn btn-icon btn-success"
                                        onclick="sendToTPHP(\'' . $adendum->no_faktur . '\', \'' . $adendum->no_kontrak . '\', \'' . $adendum->id . '\')">
                                        <i class="fa-solid fa-paper-plane"></i>
                                     </button>';
                }

                $row['aksi']        .= ' <button type="button" title="Adendum Kontrak" class="btn btn-icon btn-warning " onclick="addAdendum(\'' . $adendum->id . '\')">
                                            <i class="fa-solid fa-right-left"></i>
                                        </button>
                                        <button type="button" title="Edit Adendum Kontrak" class="btn btn-icon btn-primary" onclick="editKontrak(\'' . $adendum->id . '\', 2)">
                                            <i class="fa-solid fa-pencil"></i>
                                        </button>                
                                        <button type="button" title="Riwayat Adendum" class="btn btn-icon btn-secondary " onclick="riwayatAdendum(\'' . $adendum->id . '\')">
                                            <i class="fa-solid fa-list-ul"></i>
                                        </button>
                                        <button type="button" title="Hapus Kontrak" class="btn btn-icon btn-danger " onclick="hapusKontrak(\'' . $adendum->id . '\', \'' . $adendum->no_kontrak . '\')">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                        </div>';
            }
            if ($adendum->st_kontrak == 8) {
                $row['status']      = ' <span class="btn rounded-pill btn-icon btn-secondary " onclick="showWarningToast(\'Menunggu barang masuk di TPHP!\');">
                                            <i class="bx bx-time bx-tada-hover"></i>
                                        </span>';
            }

            if ($adendum->st_kontrak == 9) {
                $row['status']      = ' <span class="btn rounded-pill btn-icon btn-success " onclick="showWarningToast(\'Penerimaan Barang Kontrak Sudah Selesai!\');">
                                            <i class="bx bx-time bx-tada-hover"></i>
                                        </span>';
            }

            $data[] = $row;
        }

        $output = [
            'draw'            => (int)($_POST['draw'] ?? 0),
            'recordsTotal'    => (int)$this->kontrak_model->countAllAdendum(),
            'recordsFiltered' => (int)$this->kontrak_model->countFilteredAdendum(),
            'data'            => $data,
        ];

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($output));
    }



    public function getDatatableRiwayatAdendum()
    {
        $id = (int)$this->input->post('id');
        $list = $this->kontrak_model->getRiwayatAdendumDatatable($id);
        $data = [];
        $no = $_POST['start'];
        foreach ($list as $adendum) {
            $no++;
            $row = [];
            $row['no'] = $no;
            $row['no_adendum'] = $adendum->no_adendum;
            $row['no_kontrak_lama'] = $adendum->no_kontrak;
            $row['tgl_kontrak_range'] = date('d-m-Y', strtotime($adendum->tgl_awal_adendum)) . ' s/d ' . date('d-m-Y', strtotime($adendum->tgl_akhir_adendum));
            $row['jml_termin'] = $adendum->jml_termin;
            $row['created_at'] = $adendum->created_at;
            $row['aksi'] = ' <button type="button" title="Lihat Detail Adendum" class="btn btn-icon btn-info " onclick="viewDetailAdendum(\'' . $adendum->id . '\')">
                                <i class="fa-solid fa-eye"></i>
                            </button>';
            $data[] = $row;
        }

        $output = [
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->kontrak_model->countAllRiwayatAdendum($id),
            "recordsFiltered" => $this->kontrak_model->countFilteredRiwayatAdendum($id),
            "data" => $data,
        ];
        echo json_encode($output);
    }

    public function getDetailAdendum()
    {
        $id = (int)$this->input->post('id');
        $header = $this->kontrak_model->getAdendumByID($id);
        if (!$header) {
            echo json_encode(['status' => false]);
            return;
        }
        $details = $this->kontrak_model->get_detail_adendum($id);
        echo json_encode(['status' => true, 'header' => $header, 'details' => $details]);
    }

    public function getDatatableRiwayatRetur()
    {
        $role_spi = $this->session->userdata('id_akses');
        $list = $this->kontrak_model->getRiwayatReturDatatable();
        $data = [];
        $no = $_POST['start'];
        $btn_view = '';
        foreach ($list as $retur) {
            if ($role_spi == 9) {
                $btn_view = '';
            } else {
                $btn_view = '   
                                    <button type="button" title="Terima Barang" class="btn btn-icon btn-success " onclick="prosesBarangMasuk(\'' . $retur->id_kontrak . '\')">
                                        <i class="fa-solid fa-box-open"></i>
                                    </button>';
            }
            $no++;
            $row = [];
            $row['no'] = $no;
            $row['no_kontrak'] = $retur->no_kontrak;
            $row['jml_termin'] = $retur->jml_termin;
            $row['nama_supplier'] = $retur->nama_supplier;
            $row['aksi'] = $btn_view;
            $data[] = $row;
        }

        $output = [
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->kontrak_model->countAllRiwayatRetur(),
            "recordsFiltered" => $this->kontrak_model->countFilteredRiwayatRetur(),
            "data" => $data,
        ];
        echo json_encode($output);
    }

    public function index_tphp()
    {
        $this->load->view('admin/kontrak/list_tphp');
    }

    public function getDataKontrakTermin()
    {
        $role_spi = $this->session->userdata('id_akses');
        $btn_view = '';
        $list = $this->kontrak_model->getKontrakTerminDatatable();
        $data = [];
        $no = $_POST['start'];

        foreach ($list as $kontrak) {
            if ($role_spi == 9) {
                $btn_view =
                    '                                
             <button type="button" title="Lihat Penerimaan Barang" class="btn btn-icon btn-primary " onclick="lihatBarangMasuk(\'' . $kontrak->id . '\')">
                <i class="fa-solid fa-eye"></i>
            </button>';
            } else {
                $btn_view = '   
                                <button type="button" title="Terima Barang" class="btn btn-icon btn-success " onclick="prosesBarangMasuk(\'' . $kontrak->id . '\')">
                                    <i class="fa-solid fa-box-open"></i>
                                </button>
                                <button type="button" title="Retur ke TPHP" class="btn btn-icon btn-warning " onclick="returToPpk(\'' . $kontrak->id . '\')">
                                    <i class="fa-solid fa-arrow-rotate-left"></i>
                                </button>';
            }
            $no++;
            $row = [];
            $row['no'] = $no;
            $row['no_kontrak'] = $kontrak->no_kontrak;
            $row['tgl_kontrak_awal'] = date('d-m-Y', strtotime($kontrak->tgl_kontrak_awal));
            $row['nama_supplier'] = $kontrak->nama_supplier;
            $row['aksi'] = '<div class="btn-group" role="group" aria-label="First group" bis_skin_checked="1">
                                ' . $btn_view . '
                            </div>';
            $data[] = $row;
        }

        $output = [
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->kontrak_model->countAllTermin(),
            "recordsFiltered" => $this->kontrak_model->countFilteredTermin(),
            "data" => $data,
        ];
        echo json_encode($output);
    }


    public function getDataKontrakTerminRiwayat()
    {
        $list = $this->kontrak_model->getKontrakTerminDatatableRiwayat();
        $data = [];
        $no = $_POST['start'];
        foreach ($list as $kontrak) {
            $no++;
            $row = [];
            $row['no'] = $no;
            $row['no_kontrak'] = '
                                <a href="javascript:void(0)"  onclick="viewKontrak(\'' . $kontrak->id . '\')">
                                    <strong>' . $kontrak->no_kontrak . '</strong>
                                </a>
                            ';
            $row['tgl_kontrak_awal'] = date('d-m-Y', strtotime($kontrak->tgl_kontrak_awal));
            $row['nama_supplier'] = $kontrak->nama_supplier;
            $row['status'] = '
                                <span class="btn rounded-pill btn-icon btn-primary bx-flashing-hover" onclick="showWarningToast(\'Kontrak Barang Sudah Selesai!\');">
                                <i class="fa-solid fa-circle-check"></i>
                                </span>
                            ';
            $data[] = $row;
        }

        $output = [
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->kontrak_model->countAllTerminRiwayat(),
            "recordsFiltered" => $this->kontrak_model->countAllTerminRiwayat(),
            "data" => $data,
        ];
        echo json_encode($output);
    }

    public function getEditKontrak()
    {
        $id = (int)$this->input->post('id');
        $header = $this->kontrak_model->get_kontrak_by_Id($id);
        if (!$header) {
            echo json_encode(['status' => false]);
            return;
        }

        $details = $this->kontrak_model->get_detail_by_no_kontrak($header['no_kontrak']);
        // $detailKontrakLama = $this->kontrak_model->getDetailHeaderKontrakLama($id);
        // $detailsAdendum = $this->kontrak_model->get_detail_by_no_kontrak_adendum($header['no_kontrak']);
        echo json_encode(['status' => true, 'header' => $header, 'details' => $details]);
    }




    //Unused
    public function updateKontrak()
    {
        $id               = (int)$this->input->post('idEditKontrak');
        $no_kontrak_old   = $this->input->post('no_kontrak_old', true);
        $no_kontrak_new   = $this->input->post('no_kontrakEditKontrak', true);
        $no_faktur        = $this->input->post('no_fakturEditKontrak', true);
        $kode_anggaran    = $this->input->post('kode_anggaranEditKontrak', true);
        $tgl_awal         = $this->input->post('tgl_awal_kontrakEditKontrak', true);
        $tgl_akhir        = $this->input->post('tgl_akhir_kontrakEditKontrak', true);
        $id_supplier      = $this->input->post('id_supplierEditKontrak', true);

        // existing arrays
        $id_detail        = $this->input->post('id_detail');        // []
        $harga            = $this->input->post('harga');            // []
        $qty              = $this->input->post('qty');              // []
        $jml_terima       = $this->input->post('jml_terima');       // []

        // new arrays
        $new_kode         = $this->input->post('new_kode_barang');  // []
        $new_harga        = $this->input->post('new_harga');        // []
        $new_qty          = $this->input->post('new_qty');          // []

        // deletions
        $delete_detail    = $this->input->post('delete_detail');    // []

        if (!$id || !$no_kontrak_new) {
            echo json_encode(['status' => false, 'message' => 'Data header tidak lengkap']);
            return;
        }

        $this->db->trans_start();

        // 1) Update header
        $this->kontrak_model->update_kontrak_header($id, [
            'no_kontrak'       => $no_kontrak_new,
            'no_faktur'        => $no_faktur,
            'kode_anggaran'    => $kode_anggaran,
            'tgl_kontrak_awal' => $tgl_awal ?: null,
            'tgl_kontrak_akhir' => $tgl_akhir ?: null,
            'id_supplier'      => $id_supplier ?: null,
        ]);

        // Jika nomor kontrak berubah → migrasi detail ke nomor baru
        if ($no_kontrak_old && $no_kontrak_old !== $no_kontrak_new) {
            $this->kontrak_model->reassign_detail_no_kontrak($no_kontrak_old, $no_kontrak_new);
        }

        // 2) Hapus detail yang ditandai
        if (is_array($delete_detail) && !empty($delete_detail)) {
            $this->kontrak_model->delete_detail_by_ids($delete_detail);
        }

        // 3) Update existing detail (harga + qty, dan sisa_brg = max(qty - jml_terima, 0))
        if (is_array($id_detail) && is_array($harga) && is_array($qty)) {
            foreach ($id_detail as $i => $idd) {
                $idd = (int)$idd;
                $h   = isset($harga[$i]) ? (float)$harga[$i] : 0;
                $q   = isset($qty[$i]) ? (int)$qty[$i] : 0;
                $jt  = isset($jml_terima[$i]) ? (int)$jml_terima[$i] : 0;
                $sisa = max($q - $jt, 0);
                $this->kontrak_model->update_detail($idd, [
                    'harga'            => $h,
                    'jml_brg_kontrak'  => $q,
                    'sisa_brg'         => $sisa,
                ]);
            }
        }

        // 4) Insert new detail
        if (is_array($new_kode) && is_array($new_harga) && is_array($new_qty)) {
            foreach ($new_kode as $i => $kb) {
                $kb = trim($kb);
                if ($kb === '') continue;
                $h  = isset($new_harga[$i]) ? (float)$new_harga[$i] : 0;
                $q  = isset($new_qty[$i]) ? (int)$new_qty[$i] : 0;
                if ($q <= 0) continue;

                $this->kontrak_model->insert_detail([
                    'no_kontrak'      => $no_kontrak_new,
                    'no_faktur'       => $no_faktur ?: null,
                    'kode_barang'     => $kb,
                    'id_satuan'       => null, // isi jika perlu
                    'jml_brg_kontrak' => $q,
                    'jml_brg_terima'  => 0,
                    'sisa_brg'        => $q,
                    'harga'           => $h,
                ]);
            }
        }

        $this->db->trans_complete();
        $ok = $this->db->trans_status();

        echo json_encode([
            'status' => $ok,
            'message' => $ok ? 'OK' : 'Transaksi gagal',
        ]);
    }

    public function saveEdit()
    {
        $mode            = (string)$this->input->post('modeEdit'); // '1' kontrak, '2' adendum
        $id              = (int)$this->input->post('idEditKontrak');
        $no_kontrak_old  = $this->input->post('no_kontrak_old', true);
        $no_kontrak_new  = $this->input->post('no_kontrakEditKontrak', true);
        $no_faktur       = $this->input->post('no_fakturEditKontrak', true);
        $kode_anggaran   = $this->input->post('kode_anggaranEditKontrak', true);
        $tgl_awal        = $this->input->post('tgl_awal_kontrakEditKontrak', true);
        $tgl_akhir       = $this->input->post('tgl_akhir_kontrakEditKontrak', true);
        $id_supplier     = $this->input->post('id_supplierEditKontrak', true);

        $id_detail       = $this->input->post('id_detail');
        $exist_kode      = $this->input->post('exist_kode_barang');
        $harga           = $this->input->post('harga');
        $qty             = $this->input->post('qty');
        $jml_terima      = $this->input->post('jml_terima');

        $new_kode        = $this->input->post('new_kode_barang');
        $new_harga       = $this->input->post('new_harga');
        $new_qty         = $this->input->post('new_qty');

        $delete_detail   = $this->input->post('delete_detail');
        $delete_kode     = $this->input->post('delete_kode_barang');

        if (!$id || !$no_kontrak_new || ($mode !== '1' && $mode !== '2')) {
            echo json_encode(['status' => false, 'message' => 'Input utama kurang lengkap (id/no_kontrak).']);
            return;
        }

        $now        = date('Y-m-d H:i:s');
        $created_by = $this->session->userdata('nama_pegawai') ?: 'system';
        $no_adendum = $no_kontrak_new;

        $pool = [];
        if (is_array($exist_kode)) foreach ($exist_kode as $k) if ($k !== '') $pool[] = trim($k);
        if (is_array($new_kode))   foreach ($new_kode as $k)   if ($k !== '') $pool[] = trim($k);
        $dup = array_diff_assoc($pool, array_unique($pool));
        if (!empty($dup)) {
            echo json_encode(['status' => false, 'message' => 'Terdapat kode barang ganda: ' . implode(', ', array_unique($dup))]);
            return;
        }

        $this->db->trans_begin();

        $header = $this->db->query("SELECT id, no_kontrak FROM tbl_kontrak WHERE id=? LIMIT 1 FOR UPDATE", [$id])->row();
        if (!$header) {
            $this->db->trans_rollback();
            echo json_encode(['status' => false, 'message' => 'Header kontrak tidak ditemukan.']);
            return;
        }

        $this->kontrak_model->update_kontrak_header($id, [
            'no_kontrak'        => $no_kontrak_new,
            'no_faktur'         => $no_faktur ?: null,
            'kode_anggaran'     => $kode_anggaran,
            'tgl_kontrak_awal'  => $tgl_awal ?: null,
            'tgl_kontrak_akhir' => $tgl_akhir ?: null,
            'id_supplier'       => $id_supplier ?: null,
        ]);

        if ($no_kontrak_old && $no_kontrak_old !== $no_kontrak_new) {
            $this->kontrak_model->reassign_detail_no_kontrak($no_kontrak_old, $no_kontrak_new);
        }

        if ($mode === '2') {
            $this->kontrak_model->upsert_adendum_header_flexible([
                'no_adendum'        => $no_adendum,
                'id_kontrak'        => $id,
                'kode_anggaran'     => $kode_anggaran,
                'no_kontrak'        => $no_kontrak_old,
                'tgl_adendum'       => $now,
                'tgl_awal_adendum'  => $tgl_awal ?: null,
                'tgl_akhir_adendum' => $tgl_akhir ?: null,
                'id_supplier'       => $id_supplier ?: null,
                'created_at'        => $now,
                'created_by'        => $created_by,
                'id_termin'         => null,
                'status'            => 1,
                'is_active'         => 'yes'
            ]);
        }

        // if (is_array($id_detail) && is_array($harga) && is_array($qty)) {
        //     foreach ($id_detail as $i => $idd) {
        //         $idd = (int)$idd;
        //         $k   = isset($exist_kode[$i]) ? trim($exist_kode[$i]) : '';
        //         $h   = isset($harga[$i]) ? (float)$harga[$i] : 0;
        //         $q   = isset($qty[$i])   ? (int)$qty[$i]   : 0;
        //         $jt  = isset($jml_terima[$i]) ? (int)$jml_terima[$i] : 0;

        //         if ($q < $jt) {
        //             $this->db->trans_rollback();
        //             echo json_encode(['status' => false, 'message' => "Qty < jumlah terima pada ID detail: $idd"]);
        //             return;
        //         }

        //         $this->kontrak_model->update_detail_kontrak($idd, [
        //             'harga'            => $h,
        //             'jml_brg_kontrak'  => $q,
        //             'sisa_brg'         => max($q - $jt, 0),
        //         ]);

        //         if ($mode === '2' && $k !== '') {
        //             $this->kontrak_model->upsert_detail_adendum($no_adendum, $k, [
        //                 'jml_brg_adendum' => $q,
        //                 'jml_brg_terima'  => 0,
        //                 'harga'           => $h
        //             ]);
        //         }
        //     }
        // }

        if (is_array($id_detail) && is_array($harga) && is_array($qty)) {
            foreach ($id_detail as $i => $idd) {
                $idd = (int)$idd;
                $k   = isset($exist_kode[$i]) ? trim($exist_kode[$i]) : '';
                $h   = isset($harga[$i]) ? (float)$harga[$i] : 0;
                $q   = isset($qty[$i])   ? (int)$qty[$i]   : 0;
                $jt  = isset($jml_terima[$i]) ? (int)$jml_terima[$i] : 0;

                if ($q < $jt) {
                    $this->db->trans_rollback();
                    echo json_encode(['status' => false, 'message' => "Qty < jumlah terima pada ID detail: $idd"]);
                    return;
                }

                $tarif = 0.11;

                $harga_final = $h;
                $harga_dpp = $harga_final / (1 + $tarif);
                $ppn = $harga_final - $harga_dpp;

                $harga_dpp = round($harga_dpp, 2);
                $ppn = round($ppn, 2);

                $this->kontrak_model->update_detail_kontrak($idd, [
                    'harga'           => $harga_final,
                    'harga_dpp'       => $harga_dpp,
                    'ppn'             => $ppn,
                    'jml_brg_kontrak' => $q,
                    'sisa_brg'        => max($q - $jt, 0),
                ]);

                if ($mode === '2' && $k !== '') {
                    $this->kontrak_model->upsert_detail_adendum($no_adendum, $k, [
                        'jml_brg_adendum' => $q,
                        'jml_brg_terima'  => 0,
                        'harga'           => $harga_final
                    ]);
                }
            }
        }

        // if (is_array($new_kode) && is_array($new_harga) && is_array($new_qty)) {
        //     foreach ($new_kode as $i => $kb) {
        //         $kb = trim((string)$kb);
        //         if ($kb === '') continue;

        //         $h  = isset($new_harga[$i]) ? (float)$new_harga[$i] : 0;
        //         $q  = isset($new_qty[$i])   ? (int)$new_qty[$i]   : 0;
        //         if ($q <= 0) continue;

        //         $this->kontrak_model->insert_detail_kontrak([
        //             'no_kontrak'       => $no_kontrak_new,
        //             'no_faktur'        => $no_faktur ?: null,
        //             'kode_barang'      => $kb,
        //             'id_satuan'        => null,
        //             'jml_brg_kontrak'  => $q,
        //             'jml_brg_terima'   => 0,
        //             'sisa_brg'         => $q,
        //             'harga'            => $h,
        //         ]);

        //         if ($mode === '2') {
        //             $this->kontrak_model->upsert_detail_adendum($no_adendum, $kb, [
        //                 'jml_brg_adendum' => $q,
        //                 'jml_brg_terima'  => 0,
        //                 'harga'           => $h
        //             ]);
        //         }
        //     }
        // }

        if (is_array($new_kode) && is_array($new_harga) && is_array($new_qty)) {
            foreach ($new_kode as $i => $kb) {
                $kb = trim((string)$kb);
                if ($kb === '') continue;

                $h  = isset($new_harga[$i]) ? (float)$new_harga[$i] : 0;
                $q  = isset($new_qty[$i])   ? (int)$new_qty[$i]   : 0;
                if ($q <= 0) continue;

                // 🔥 HITUNG PPN DI BACKEND
                $tarif = 0.11;

                $harga_final = $h;
                $harga_dpp = $harga_final / (1 + $tarif);
                $ppn = $harga_final - $harga_dpp;

                $harga_dpp = round($harga_dpp, 2);
                $ppn = round($ppn, 2);

                $this->kontrak_model->insert_detail_kontrak([
                    'no_kontrak'       => $no_kontrak_new,
                    'no_faktur'        => $no_faktur ?: null,
                    'kode_barang'      => $kb,
                    'id_satuan'        => null,
                    'jml_brg_kontrak'  => $q,
                    'jml_brg_terima'   => 0,
                    'sisa_brg'         => $q,

                    'harga'            => $harga_final,
                    'harga_dpp'        => $harga_dpp,
                    'ppn'              => $ppn,
                ]);

                if ($mode === '2') {
                    $this->kontrak_model->upsert_detail_adendum($no_adendum, $kb, [
                        'jml_brg_adendum' => $q,
                        'jml_brg_terima'  => 0,
                        'harga'           => $harga_final
                    ]);
                }
            }
        }

        if (is_array($delete_detail) && !empty($delete_detail)) {
            $blocked = $this->kontrak_model->cek_detail_kontrak_yang_tidak_boleh_dihapus($delete_detail);
            if (!empty($blocked)) {
                $this->db->trans_rollback();
                echo json_encode(['status' => false, 'message' => 'Tidak bisa hapus detail yang sudah ada penerimaan. ID: ' . implode(',', $blocked)]);
                return;
            }

            $this->kontrak_model->delete_detail_kontrak_by_ids($delete_detail);

            if ($mode === '2' && is_array($delete_kode) && !empty($delete_kode)) {
                $this->kontrak_model->delete_detail_adendum_by_no_adendum_and_kodes($no_adendum, $delete_kode);
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo json_encode(['status' => false, 'message' => 'Transaksi gagal.']);
        } else {
            $this->db->trans_commit();
            echo json_encode(['status' => true, 'message' => ($mode === '1' ? 'Kontrak diperbarui' : 'Adendum disimpan & kontrak diperbarui')]);
        }
    }


    //Unused
    public function listRetur()
    {
        $this->load->view('admin/kontrak/list_retur');
    }

    public function create()
    {
        $data['barang'] = $this->barang_model->get_barang_pengadaan();
        $data['suppliers'] = $this->kontrak_model->get_all_suppliers();
        $data['user'] = $this->session->userdata('user_id');

        $timestamp_part = substr(time(), 0, 5);
        $date = date('Y');
        $last_id = $this->kontrak_model->get_last_id();

        $next_id = $last_id + 1;
        $data['no_faktur'] = 'FTR' . $date . str_pad($next_id, 8, '0', STR_PAD_LEFT);
        $this->load->view('admin/kontrak/input_form', $data);
    }

    public function get_detail_kontrak_termin()
    {
        $no_faktur = $this->input->post('no_faktur');
        $no_kontrak = $this->input->post('no_kontrak');
        $id = $this->input->post('id');
        $data = $this->kontrak_model->getKontrakToTermin($no_faktur, $no_kontrak);

        echo json_encode([
            'id_kontrak' => $id,
            'no_kontrak' => $no_kontrak,
            'no_faktur' => $no_faktur,
            'detail' => $data
        ]);
    }

    public function get_detail_kontrak_termin_edit()
    {
        $id_termin = $this->input->get('id_termin');

        $termin = $this->kontrak_model->getDataTermin($id_termin);

        echo json_encode($termin);
    }

    public function update_termin()
    {
        $id_termin   = $this->input->post('id_terminEdit');
        $jml_termin  = $this->input->post('jml_terminEdit');
        $keterangan  = $this->input->post('keteranganEdit');

        if (!$jml_termin) {
            echo json_encode(['status' => false, 'message' => 'Jumlah Termin tidak valid']);
            return;
        }
        if (!$id_termin) {
            echo json_encode(['status' => false, 'message' => 'ID termin tidak valid']);
            return;
        }

        if (empty($jml_termin) || $jml_termin <= 0) {
            echo json_encode(['status' => false, 'message' => 'Jumlah termin tidak boleh kosong atau minimal 1']);
            return;
        }

        $termin = $this->db->get_where('tbl_termin', ['id_termin' => $id_termin])->row();

        if (!$termin) {
            echo json_encode(['status' => false, 'message' => 'Data termin tidak ditemukan']);
            return;
        }

        $id_kontrak   = $termin->id_kontrak;
        $no_kontrak   = $termin->no_kontrak;
        $created_by   = $this->session->userdata('id_user');

        $this->db->where('id_kontrak', $id_kontrak);
        $existing_termins = $this->db->get('tbl_termin')->result();
        $current_count = count($existing_termins);

        $this->db->where('id_kontrak', $id_kontrak);
        $this->db->set('jml_termin', $jml_termin);
        $this->db->update('tbl_termin');

        $this->db->where('id_termin', $id_termin);
        $this->db->update('tbl_termin', ['keterangan' => $keterangan]);

        if ($jml_termin < $current_count) {
            $this->db->where('id_kontrak', $id_kontrak);
            $this->db->where('termin_ke >', $jml_termin);
            $this->db->delete('tbl_termin');

            $this->db->where('no_kontrak', $no_kontrak);
            $this->db->where('termin_ke >', $jml_termin);
            $this->db->delete('tbl_detail_termin');
        }

        if ($jml_termin > $current_count) {
            $this->db->where('no_kontrak', $no_kontrak);
            $this->db->where('termin_ke', 1);
            $sample_details = $this->db->get('tbl_detail_termin')->result();

            for ($i = $current_count + 1; $i <= $jml_termin; $i++) {

                $this->db->insert('tbl_termin', [
                    'id_termin'   => $id_termin,
                    'no_kontrak'  => $no_kontrak,
                    'id_kontrak'  => $id_kontrak,
                    'jml_termin'  => $jml_termin,
                    'termin_ke'   => $i,
                    'keterangan'  => 'Termin - Termin ' . $i,
                    'status'      => 3
                ]);

                foreach ($sample_details as $detail) {
                    $this->db->insert('tbl_detail_termin', [
                        'id_termin'        => $id_termin,
                        'no_kontrak'       => $no_kontrak,
                        'no_faktur'        => $detail->no_faktur,
                        'kode_barang'      => $detail->kode_barang,
                        'jml_brg_kontrak'  => $detail->jml_brg_kontrak,
                        'jml_terima'       => 0,
                        'sisa'             => 0,
                        'harga'            => $detail->harga,
                        'termin_ke'        => $i,
                        'tgl_terima'       => NULL,
                        'created_at'       => date('Y-m-d H:i:s'),
                        'created_by'       => $created_by
                    ]);
                }
            }
        }

        echo json_encode(['status' => true, 'message' => 'Termin dan detail berhasil diperbarui']);
    }


    public function kirim_tphp()
    {
        $id_kontrak = $this->input->post('id_kontrak_kirim');
        $no_kontrak = $this->input->post('no_kontrak_kirim');
        $no_faktur = $this->input->post('no_faktur_kirim');
        $status = 8;

        if (!$id_kontrak || !$no_kontrak || !$no_faktur) {
            echo json_encode(['status' => false, 'message' => 'Data tidak lengkap']);
            return;
        }

        $data = [
            'st_kontrak' => $status
        ];

        $this->db->where('id', $id_kontrak);
        $updated = $this->db->update('tbl_kontrak', $data);

        if ($updated) {
            echo json_encode(['status' => true, 'message' => 'Data berhasil dikirim ke TPHP']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal gagal mengirim ke TPHP']);
        }
    }


    public function simpan_termin()
    {
        $no_kontrak   = $this->input->post('no_kontrak');
        $id_kontrak   = $this->input->post('id_kontrak');
        $jml_termin   = (int) $this->input->post('jml_termin');
        $keterangan   = $this->input->post('keterangan');
        $no_faktur    = $this->input->post('no_faktur');

        $data_barang_json = $this->input->post('data_barang');
        $data_barang = json_decode($data_barang_json, true);
        $created_by = $this->session->userdata('id_user');

        if (empty($jml_termin) || $jml_termin <= 0) {
            echo json_encode(['status' => false, 'message' => 'Jumlah termin tidak boleh kosong atau minimal 1 ']);
            return;
        }
        if (empty($data_barang)) {
            echo json_encode(['status' => false, 'message' => 'Data barang tidak ditemukan']);
            return;
        }

        $id_termin = $this->kontrak_model->generateNewIdTermin();

        $simpan = $this->kontrak_model->simpanTerminDanDetail($id_termin, $id_kontrak, $no_kontrak, $jml_termin, $keterangan, $no_faktur, $data_barang, $created_by);

        if ($simpan['status']) {
            echo json_encode(['status' => true, 'message' => 'Termin berhasil disimpan']);
        } else {
            echo json_encode(['status' => false, 'message' => $simpan['message'] ?? 'Gagal menyimpan data termin']);
        }
    }

    public function addAdendum()
    {
        $no_kontrak = trim($this->input->post('no_kontrakAdendum', true));
        $id_kontrak = trim($this->input->post('id_kontrakAdendum', true));
        $no_adendum = trim($this->input->post('no_adendum', true));
        $created_by = $this->session->userdata('nama_pegawai');

        $this->output->set_content_type('application/json');

        if (empty($no_adendum) || empty($no_kontrak) || empty($id_kontrak)) {
            echo json_encode([
                'status'  => false,
                'message' => 'No. Adendum, No. Kontrak, dan ID Kontrak kosong.'
            ]);
            return;
        }

        $result = $this->kontrak_model->simpanNoAdendum($no_adendum, $id_kontrak, $no_kontrak, $created_by);

        if (is_array($result)) {
            echo json_encode([
                'status'  => !empty($result['ok']),
                'message' => !empty($result['ok']) ? 'Adendum berhasil disimpan' : ($result['msg'] ?? 'Gagal menyimpan data adendum')
            ]);
            return;
        }

        $ok = (bool)$result;
        echo json_encode([
            'status'  => $ok,
            'message' => $ok ? 'Adendum berhasil disimpan' : 'Gagal menyimpan data adendum'
        ]);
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
                'text' => $b->nama_barang . ' (' . $b->satuan . ')'
            ];
        }

        echo json_encode(['results' => $results]);
    }

    public function search_supplier()
    {
        $term = $this->input->get('q');

        $this->db->like('nama_supplier', $term);
        $this->db->or_like('id_supplier', $term);
        $this->db->limit(20);

        $barang = $this->db->get('tbl_supplier')->result();

        $results = [];
        foreach ($barang as $b) {
            $results[] = [
                'id' => $b->id_supplier,
                'text' => $b->nama_supplier
            ];
        }

        echo json_encode(['results' => $results]);
    }

    public function store()
    {

        if (empty($this->input->post('detail_kontrak'))) {
            $this->session->set_flashdata('error', 'Belum ada barang yang ditambahkan!!.');
            redirect('kontrak/create');
            return;
        }

        $this->form_validation->set_rules('tgl_kontrak_awal', 'Tanggal Awal Kontrak', 'required');
        $this->form_validation->set_rules('tgl_kontrak_akhir', 'Tanggal Akhir Kontrak', 'required');
        $this->form_validation->set_rules('no_kontrak', 'No Kontrak', 'required');
        $this->form_validation->set_rules('kode_anggaran', 'Kode Anggaran', 'required');
        $this->form_validation->set_rules('id_supplier', 'ID Supplier', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            $this->create();
        } else {

            $no_kontrak = $this->input->post('no_kontrak');

            $cek = $this->kontrak_model->cek_no_kontrak($no_kontrak);
            if ($cek) {
                $this->session->set_flashdata('error', 'Tidak bisa menambahkan Kontrak, No Kontrak sudah ada!');
                redirect('kontrak/create');
                return;
            }
            $id_user = $this->session->userdata('id_user');
            $no_faktur = $this->input->post('no_faktur');
            $kode_anggaran = $this->input->post('kode_anggaran');
            $tgl_kontrak_awal = $this->input->post('tgl_kontrak_awal');
            $tgl_kontrak_akhir = $this->input->post('tgl_kontrak_akhir');
            $id_supplier = $this->input->post('id_supplier');
            $st_kontrak = '1'; // 1 Kontrak Masuk atau Baru
            $data_kontrak = array(
                'no_kontrak' => $no_kontrak,
                'no_faktur' => $no_faktur,
                'kode_anggaran' => $kode_anggaran,
                'tgl_kontrak_awal' => $tgl_kontrak_awal,
                'tgl_kontrak_akhir' => $tgl_kontrak_akhir,
                'id_supplier' => $id_supplier,
                'st_kontrak' => $st_kontrak,
                'id_user' => $id_user
            );

            $this->kontrak_model->insert_kontrak($data_kontrak);

            $detail_kontrak = $this->input->post('detail_kontrak');

            foreach ($detail_kontrak as $detail) {
                $data_detail_kontrak = array(
                    'no_kontrak'       => $no_kontrak,
                    'no_faktur'        => $no_faktur,
                    'kode_barang'      => $detail['kode_barang'],
                    'jml_brg_kontrak'  => $detail['jml_brg_kontrak'],

                    'harga'            => $detail['harga'],
                    'harga_dpp'        => $detail['harga_dpp'],
                    'ppn'              => $detail['ppn']
                );
                $this->kontrak_model->insert_detail_kontrakS($no_kontrak, $data_detail_kontrak);
            }

            $this->session->set_flashdata('success', 'Kontrak Berhasil Tersimpan.');
            redirect('kontrak/index');
        }
    }

    public function cek_no_kontrak_ajax()
    {
        $no_kontrak = $this->input->post('no_kontrak');

        $cek = $this->kontrak_model->cek_no_kontrak($no_kontrak);

        if ($cek) {
            echo json_encode([
                'status' => 'exist'
            ]);
        } else {
            echo json_encode([
                'status' => 'ok'
            ]);
        }
    }

    public function edit($no_faktur, $status = null)
    {
        $data['kontrak'] = $this->kontrak_model->get_kontrak_by_noFaktur($no_faktur);
        $data['detail_kontrak'] = $this->kontrak_model->get_detail_kontrak($no_faktur);
        $data['barang_saja'] = $this->barang_model->get_all_barang();
        $data['suppliers'] = $this->kontrak_model->get_all_suppliers();
        $data['status'] = $status;

        $this->load->view('admin/kontrak/edit_form', $data);
    }

    //Unused
    public function editKontrak()
    {
        $id = $this->input->post('id');
        $no_faktur = $this->input->post('no_faktur');
        $no_kontrak = $this->input->post('no_kontrak');

        $kontrakById = $this->kontrak_model->get_kontrak_by_Id($id);
        $detailKontrak = $this->kontrak_model->get_detail_kontrak($no_kontrak, $no_faktur);

        echo json_encode([
            'kontrak' => $kontrakById,
            'detailKontrak' => $detailKontrak
        ]);
    }

    public function hapus_kontrak()
    {
        $id = $this->input->post('id');
        $no_kontrak = $this->input->post('no_kontrak');

        $result = $this->kontrak_model->hapus_kontrak($id, $no_kontrak);

        if ($result) {
            echo json_encode(['status' => true]);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal menghapus data']);
        }
    }

    public function viewProsesBarang()
    {
        $id_kontrak = $this->input->post('id');
        $kontrak = $this->kontrak_model->getKontrakByFaktur($id_kontrak);
        $barang = $this->kontrak_model->getDetailBarangKontrak($id_kontrak);
        $termin_ke = $this->kontrak_model->getTerminKe($kontrak['id_termin']);
        $termin = $this->kontrak_model->getTerminByFaktur($kontrak['no_kontrak']);
        $dataSupplier = $this->kontrak_model->getSupplierById($kontrak['id_supplier']);
        $maxTermin = $this->kontrak_model->getMaxTermin($kontrak['id_kontrak']);

        $dataToTableBarang = [];
        foreach ($barang as $item) {
            $kode_barang = $item['kode_barang'];
            $dataTotalTerima = $this->kontrak_model->getTotalTerimaBarangKontrak($kontrak['id_kontrak'], $kode_barang);
            $jml_terima = $dataTotalTerima ?? 0;
            $dataToTableBarang[] = [
                'kode_barang'     => $item['kode_barang'],
                'nama_barang'     => $item['nama_barang'],
                'jml_brg_kontrak' => $item['jml_brg_kontrak'],
                'harga'           => $item['harga'],
                'jml_terima'      => $jml_terima,
                'sisa'            => $item['jml_brg_kontrak'] - $jml_terima,
                'termin_ke'       => $item['termin_ke']
            ];
        }

        echo json_encode([
            'kontrak' => $kontrak,
            'barang' => $dataToTableBarang,
            'termin' => $termin,
            'termin_ke' => $termin_ke,
            'maxTermin' => $maxTermin,
            'dataSupplier' => $dataSupplier
        ]);
    }


    public function viewReturBarang()
    {
        $id_kontrak = $this->input->post('id');
        $kontrak = $this->kontrak_model->getKontrakByFaktur($id_kontrak);
        $barang = $this->kontrak_model->getDetailBarangKontrakRetur($id_kontrak);
        $termin_ke = $this->kontrak_model->getTerminKeRetur($kontrak['id_termin']);
        $termin = $this->kontrak_model->getTerminByFaktur($kontrak['no_kontrak']);
        $dataSupplier = $this->kontrak_model->getSupplierById($kontrak['id_supplier']);
        $maxTermin = $this->kontrak_model->getMaxTermin($kontrak['id_kontrak']);

        $dataToTableBarang = [];
        foreach ($barang as $item) {
            $kode_barang = $item['kode_barang'];
            $dataTotalTerima = $this->kontrak_model->getTotalTerimaBarangKontrak($kontrak['id_kontrak'], $kode_barang);
            $jml_terima = $dataTotalTerima ?? 0;
            $dataToTableBarang[] = [
                'kode_barang'     => $item['kode_barang'],
                'nama_barang'     => $item['nama_barang'],
                'jml_brg_kontrak' => $item['jml_brg_kontrak'],
                'harga'           => $item['harga'],
                'jml_terima'      => $jml_terima,
                'sisa'            => $item['jml_brg_kontrak'] - $jml_terima,
                'termin_ke'       => $item['termin_ke']
            ];
        }

        echo json_encode([
            'kontrak' => $kontrak,
            'barang' => $dataToTableBarang,
            'termin' => $termin,
            'termin_ke' => $termin_ke,
            'maxTermin' => $maxTermin,
            'dataSupplier' => $dataSupplier
        ]);
    }


    public function viewReturBarangGudang()
    {
        $id_kontrak = $this->input->post('id');
        $kontrak = $this->kontrak_model->getKontrakByFaktur($id_kontrak);
        $barang = $this->kontrak_model->getDetailBarangKontrakReturGudang($id_kontrak);
        $termin_ke = $this->kontrak_model->getTerminKeReturGudang($kontrak['id_termin']);
        $termin = $this->kontrak_model->getTerminByFaktur($kontrak['no_kontrak']);
        $dataSupplier = $this->kontrak_model->getSupplierById($kontrak['id_supplier']);
        $maxTermin = $this->kontrak_model->getMaxTermin($kontrak['id_kontrak']);

        $dataToTableBarang = [];
        foreach ($barang as $item) {
            $kode_barang = $item['kode_barang'];
            $dataTotalTerima = $this->kontrak_model->getTotalTerimaBarangKontrak($kontrak['id_kontrak'], $kode_barang);
            $jml_terima = $dataTotalTerima ?? 0;
            $dataToTableBarang[] = [
                'kode_barang'     => $item['kode_barang'],
                'nama_barang'     => $item['nama_barang'],
                'jml_brg_kontrak' => $item['jml_brg_kontrak'],
                'harga'           => $item['harga'],
                'jml_terima'      => $jml_terima,
                'sisa'            => $item['jml_brg_kontrak'] - $jml_terima,
                'termin_ke'       => $item['termin_ke']
            ];
        }

        echo json_encode([
            'kontrak' => $kontrak,
            'barang' => $dataToTableBarang,
            'termin' => $termin,
            'termin_ke' => $termin_ke,
            'maxTermin' => $maxTermin,
            'dataSupplier' => $dataSupplier
        ]);
    }

    public function simpanBarangMasukTermin()
    {
        $id_kontrak     = $this->input->post('id_kontrak');         // <- FK kontrak
        $id_termin      = $this->input->post('id_termin');
        $termin_ke      = (int) $this->input->post('termin_ke');    // termin_ke aktif
        $tgl_terima     = $this->input->post('tgl_terima');
        $kode_barang    = $this->input->post('kode_barang') ?? [];
        $jumlah_masuk   = $this->input->post('jumlah_masuk') ?? [];
        $bertahapFlag   = (int) ($this->input->post('bertahap') ?? 0); // 1 = bertahap (checkbox ON)
        $no_kontrak     = $this->input->post('no_kontrak');

        if (!$id_kontrak || !$id_termin || !$termin_ke || !$tgl_terima) {
            echo json_encode(['status' => false, 'message' => 'Data termin tidak lengkap']);
            return;
        }

        $this->db->trans_begin();

        $adaInput = false;
        $masihAdaSisaGlobal = false;

        foreach ($kode_barang as $i => $kode) {
            $kode = trim($kode);
            $qty  = (int)($jumlah_masuk[$i] ?? 0);
            if ($qty <= 0) continue;
            $adaInput = true;

            // Ambil baris detail termin_ke aktif
            $row = $this->kontrak_model->getDetailTerminRow($id_termin, $termin_ke, $kode);
            if (!$row) {
                $this->db->trans_rollback();
                echo json_encode(['status' => false, 'message' => "Barang $kode tidak ditemukan"]);
                return;
            }

            $jml_kontrak     = (int)$row->jml_brg_kontrak;
            $jml_terima_lama = (int)$row->jml_terima;

            if ($bertahapFlag === 0) {
                // =========================
                // MODE NORMAL (TIDAK BERTAHAP)
                // =========================
                // Validasi seperti biasa: tidak melebihi sisa pada termin ini
                $allowed = $jml_kontrak - $jml_terima_lama;
                if ($qty > $allowed) {
                    $this->db->trans_rollback();
                    echo json_encode(['status' => false, 'message' => "Qty $kode melebihi sisa kontrak termin ini (maks $allowed)."]);
                    return;
                }

                // Panggil fungsi lama-mu (logika existing)
                // Fungsi ini sudah mengelola status termin/kontrak sesuai model awal
                $res = $this->kontrak_model->updateBarangMasuk($id_termin, $tgl_terima, $termin_ke, $kode, $qty);
                if (!$res || (is_array($res) && empty($res['status']))) {
                    $this->db->trans_rollback();
                    echo json_encode(['status' => false, 'message' => is_array($res) ? ($res['message'] ?? 'Gagal') : 'Gagal']);
                    return;
                }
            } else {
                // =========================
                // MODE BERTAHAP (CHAIN termin_ke)
                // =========================
                // Validasi terhadap sisa GLOBAL (akumulasi lintas termin_ke) agar total tidak melampaui kontrak
                $total_terima_all     = (int)$this->kontrak_model->getTotalTerimaAllTermin($id_termin, $kode);
                $sisa_global_sebelum  = $jml_kontrak - $total_terima_all;
                if ($qty > $sisa_global_sebelum) {
                    $this->db->trans_rollback();
                    echo json_encode(['status' => false, 'message' => "Qty $kode melebihi sisa global kontrak (maks $sisa_global_sebelum)."]);
                    return;
                }

                // Update TERIMA pada termin_ke aktif (TPHP only)
                $jml_terima_baru = $jml_terima_lama + $qty;
                $ok = $this->db->where([
                    'id_termin' => $id_termin, 'termin_ke' => $termin_ke, 'kode_barang' => $kode
                ])->update('tbl_detail_termin', [
                    'jml_terima' => $jml_terima_baru,
                    'tgl_terima' => $tgl_terima
                ]);
                if (!$ok) {
                    $this->db->trans_rollback();
                    echo json_encode(['status' => false, 'message' => "Gagal update $kode"]);
                    return;
                }

                // Cek sisa global sesudah tambah
                $total_terima_all_after = $total_terima_all + $qty;
                $sisa_global_sesudah    = $jml_kontrak - $total_terima_all_after;
                if ($sisa_global_sesudah > 0) $masihAdaSisaGlobal = true;
            }
        }

        if (!$adaInput) {
            $this->db->trans_rollback();
            echo json_encode(['status' => false, 'message' => 'Tidak ada qty > 0']);
            return;
        }

        if ($bertahapFlag === 0) {
            // MODE NORMAL:
            // Biarkan status diatur oleh fungsi lama (updateBarangMasuk) yang sudah kamu punya.
            // Namun kalau mau pastikan minimal ke "kirim gudang" bila ada penerimaan:
            foreach ($jumlah_masuk as $i => $qty) {
                $qty = (int)$qty;

                if ($qty <= 0) {
                    $kode = $kode_barang[$i] ?? '';

                    echo json_encode([
                        'status'  => false,
                        'message' => "Barang {$kode} belum diisi. Jika ada barang yang belum datang, silakan centang opsi Penerimaan Bertahap."
                    ]);
                    return;
                }
            }
            $this->db->where(['id_termin' => $id_termin, 'termin_ke' => $termin_ke])
                ->set('status', '0')->update('tbl_termin');           // 0 = kirim gudang
            $this->db->where('id_termin', $id_termin)
                ->set('st_kontrak', '9')->update('tbl_kontrak');      // 9 = in-progress gudang

            $this->kontrak_model->seedKontrakNormalSemuaTermin($id_termin);
        } else {
            // MODE BERTAHAP:
            // Termin aktif -> 0 (kirim gudang), kontrak -> 9
            $this->db->where(['id_termin' => $id_termin, 'termin_ke' => $termin_ke])
                ->update('tbl_termin', ['status' => '0', 'bertahap' => 'Yes']);
            $this->db->where('id_termin', $id_termin)
                ->update('tbl_kontrak', ['st_kontrak' => '9']);
            $q = $this->db->query("
                    SELECT COUNT(*) AS jml
                    FROM (
                        SELECT
                            kode_barang,
                            MAX(jml_brg_kontrak) AS kontrak,
                            SUM(jml_terima) AS terima
                        FROM tbl_detail_termin
                        WHERE id_termin = ?
                        GROUP BY kode_barang
                    ) x
                    WHERE terima < kontrak
                ", [$id_termin])->row();

            $masihAdaSisaGlobal = ($q->jml > 0);
            // Jika masih ada sisa global → siapkan termin_ke berikutnya (status=1)
            if ($masihAdaSisaGlobal) {
                $next = $termin_ke + 1;
                if (!$this->kontrak_model->existsTerminKe($id_termin, $next)) {
                    // PERHATIKAN: pakai $id_kontrak (FK) yang benar!
                    $this->kontrak_model->createNextTermin($id_termin, $no_kontrak, $id_kontrak, $next, 'Termin bertahap');
                    $this->kontrak_model->cloneDetailTermin($id_termin, $termin_ke, $next);
                } else {
                    $this->db->where(['id_termin' => $id_termin, 'termin_ke' => $next])
                        ->update('tbl_termin', ['status' => '1', 'bertahap' => 'Yes']);
                }
            }
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            echo json_encode(['status' => false, 'message' => 'Transaksi gagal']);
            return;
        }
        $this->db->trans_commit();

        echo json_encode([
            'status'  => true,
            'message' => ($bertahapFlag === 0 ? 'Penerimaan termin normal tersimpan.' : 'TPHP bertahap tersimpan. Termin berikutnya disiapkan jika masih ada sisa.')
        ]);
    }



    //Unused
    public function simpanBarangMasukTermin_V1()
    {
        $id_kontrak     = $this->input->post('id_kontrak');
        $id_termin      = $this->input->post('id_termin');
        $termin_ke      = $this->input->post('termin_ke');
        $tgl_terima     = $this->input->post('tgl_terima');
        $kode_barang    = $this->input->post('kode_barang');
        $jumlah_masuk   = $this->input->post('jumlah_masuk');
        $bertahap     = (int) ($this->input->post('bertahap') ?? 0);


        if (!$id_kontrak) {
            echo json_encode(['status' => false, 'message' => 'Data termin tidak lengkap ID kontrak']);
            return;
        }

        if (!$id_termin) {
            echo json_encode(['status' => false, 'message' => 'Data termin tidak lengkap ID termin']);
            return;
        }
        if (!$termin_ke) {
            echo json_encode(['status' => false, 'message' => 'Data termin tidak lengkap termin ke']);
            return;
        }

        foreach ($kode_barang as $i => $kode) {
            $jumlah = (int) $jumlah_masuk[$i];

            if ($jumlah <= 0) continue;

            $data_detail = $this->kontrak_model->getDetailBarangKontrakCek($id_kontrak, $kode);

            if (!$data_detail) {
                echo json_encode(['status' => false, 'message' => "Data barang tidak ditemukan untuk kode $kode"]);
                return;
            }

            $jml_kontrak = (int) $data_detail->jml_brg_kontrak;
            $jml_terima_sebelumnya = (int) $data_detail->total_terima;

            $sisa = $jml_kontrak - $jml_terima_sebelumnya;

            if ($jumlah > $sisa) {
                echo json_encode([
                    'status' => false,
                    'message' => "Jumlah masuk untuk barang $kode melebihi sisa kontrak. Maksimal: $sisa"
                ]);
                return;
            }

            $this->kontrak_model->updateBarangMasuk($id_termin, $tgl_terima, $termin_ke, $kode, $jumlah);
        }

        echo json_encode(['status' => true, 'message' => 'Data barang masuk berhasil disimpan']);
    }

    //Unused
    public function simpanBarangMasukTermin_V2()
    {
        $id_kontrak   = $this->input->post('id_kontrak');
        $id_termin    = $this->input->post('id_termin');
        $termin_ke    = (int) $this->input->post('termin_ke');
        $tgl_terima   = $this->input->post('tgl_terima');
        $kode_barang  = $this->input->post('kode_barang') ?? [];
        $jumlah_masuk = $this->input->post('jumlah_masuk') ?? [];
        $bertahap     = (int) ($this->input->post('bertahap') ?? 0);
        $user_id      = $this->session->userdata('id_user');

        if (!$id_kontrak) {
            echo json_encode(['status' => false, 'message' => 'Data termin tidak lengkap ID kontrak']);
            return;
        }
        if (!$id_termin) {
            echo json_encode(['status' => false, 'message' => 'Data termin tidak lengkap ID termin']);
            return;
        }
        if (!$termin_ke) {
            echo json_encode(['status' => false, 'message' => 'Data termin tidak lengkap termin ke']);
            return;
        }
        if (!$tgl_terima) {
            echo json_encode(['status' => false, 'message' => 'Tanggal terima wajib diisi']);
            return;
        }

        $this->db->trans_begin();
        $jumlahTermin = (int)$this->kontrak_model->getJumlahTerminByIdTermin($id_termin);
        $modeBertahapSingle = ($bertahap === 1 && $jumlahTermin === 1);

        foreach ($kode_barang as $i => $kode) {
            $kode = trim($kode);
            $qtyTambah = (int)($jumlah_masuk[$i] ?? 0);
            if ($qtyTambah <= 0) continue;

            $row = $this->kontrak_model->getDetailTerminRow($id_termin, $termin_ke, $kode);
            if (!$row) {
                $this->db->trans_rollback();
                echo json_encode(['status' => false, 'message' => "Barang $kode tidak ditemukan"]);
                return;
            }

            $jml_kontrak     = (int)$row->jml_brg_kontrak;
            $jml_terima_lama = (int)$row->jml_terima;
            $allowed         = $jml_kontrak - $jml_terima_lama;

            if ($qtyTambah > $allowed) {
                $this->db->trans_rollback();
                echo json_encode(['status' => false, 'message' => "Qty $kode melebihi sisa kontrak (maks $allowed)."]);
                return;
            }

            if (!$modeBertahapSingle) {
                // === KONDISI 1: PROSES NORMAL (seperti model awal) ===
                // Gunakan fungsi lama-mu (tidak menyentuh posted).
                $res = $this->kontrak_model->updateBarangMasuk($id_termin, $tgl_terima, $termin_ke, $kode, $qtyTambah);
                if (!$res || (is_array($res) && empty($res['status']))) {
                    $this->db->trans_rollback();
                    echo json_encode(['status' => false, 'message' => is_array($res) ? ($res['message'] ?? 'Gagal') : 'Gagal']);
                    return;
                }
            } else {
                // === KONDISI 2: TERMIN TUNGGAL BERTAHAP (TPHP SAJA) ===
                $jml_terima_baru = $jml_terima_lama + $qtyTambah;
                $sisa            = $jml_kontrak - $jml_terima_baru;

                // HANYA update terima (tanpa posted!)
                $ok = $this->kontrak_model->updateDetailTerimaOnly(
                    $id_termin,
                    $termin_ke,
                    $kode,
                    $jml_terima_baru,
                    $sisa,
                    $tgl_terima
                );
                if (!$ok) {
                    $this->db->trans_rollback();
                    echo json_encode(['status' => false, 'message' => "Gagal update terima $kode"]);
                    return;
                }

                // Status kirim gudang
                $this->db->where(['id_termin' => $id_termin, 'termin_ke' => $termin_ke])->update('tbl_termin', ['status' => '0']);
                $this->db->where('id_termin', $id_termin)->update('tbl_kontrak', ['st_kontrak' => '9']);
            }
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            echo json_encode(['status' => false, 'message' => 'Transaksi gagal.']);
            return;
        }
        $this->db->trans_commit();
        echo json_encode(['status' => true, 'message' => 'TPHP berhasil disimpan (siap proses Gudang).']);
    }

    public function prosesAdendumToPPK()
    {
        $id_kontrak     = $this->input->post('id_kontrak');
        $no_kontrak      = $this->input->post('no_kontrak');
        $tgl_retur     = $this->input->post('tgl_retur');
        $id_termin     = $this->input->post('id_terminRetur');
        $termin_ke     = $this->input->post('termin_keRetur');


        if (!$id_kontrak || !$no_kontrak || !$tgl_retur) {
            echo json_encode(['status' => false, 'message' => 'Data retur tidak lengkap']);
            return;
        }

        $dataRetur = [
            'id_kontrak' => $id_kontrak,
            'no_kontrak' => $no_kontrak,
            'tgl_retur' => $tgl_retur,
            'created_by' => $this->session->userdata('id_user')
        ];

        $updateKontrakToPPK = $this->kontrak_model->updateKontrakToPPK($dataRetur);
        $updateTerminRetur = $this->kontrak_model->updateStatusTerminRetur($id_termin, $termin_ke);


        if (!$updateKontrakToPPK && !$updateTerminRetur) {
            echo json_encode(['status' => false, 'message' => 'Gagal mengembalikan kontrak ke PPK']);
            return;
        }
        echo json_encode(['status' => true, 'message' => 'Kontrak dikembalikan ke PPK']);
    }


    //Unused
    public function prosesAdendumToPPK1()
    {
        $id_kontrak     = $this->input->post('id_kontrak');
        $no_kontrak      = $this->input->post('no_kontrak');
        $tgl_retur     = $this->input->post('tgl_retur');


        if (!$id_kontrak || !$no_kontrak || !$tgl_retur) {
            echo json_encode(['status' => false, 'message' => 'Data retur tidak lengkap']);
            return;
        }

        $dataRetur = [
            'id_kontrak' => $id_kontrak,
            'no_kontrak' => $no_kontrak,
            'tgl_retur' => $tgl_retur,
            'created_by' => $this->session->userdata('id_user')
        ];

        $updateKontrakToPPK = $this->kontrak_model->updateKontrakToPPK($dataRetur);


        if (!$updateKontrakToPPK) {
            echo json_encode(['status' => false, 'message' => 'Gagal mengembalikan kontrak ke PPK']);
            return;
        }
        echo json_encode(['status' => true, 'message' => 'Kontrak dikembalikan ke PPK']);
    }

    public function getDetailBarangByKode()
    {
        $kode_barang = $this->input->get('kode_barang');
        $no_faktur = $this->input->get('no_faktur');
        $barang = $this->kontrak_model->getDetailBarangKontrakAdd($no_faktur, $kode_barang);
        echo json_encode($barang);
    }

    public function simpanDetailTermin()
    {
        $barangList = $this->input->post('barang');

        if (!$barangList || !is_array($barangList)) {
            echo json_encode(['status' => false, 'message' => 'Data barang kosong.']);
            return;
        }

        $created_by = $this->session->userdata('id_user');

        foreach ($barangList as $item) {
            $data = [
                'id_termin'       => $item['id_termin'],
                'no_kontrak'      => $item['no_kontrak'],
                'no_faktur'       => $item['no_faktur'],
                'kode_barang'     => $item['kode_barang'],
                'jml_brg_kontrak' => $item['jml_brg_kontrak'],
                'jml_terima'      => $item['qty_masuk'],
                'sisa'            => $item['sisa'] - $item['qty_masuk'],
                'harga'           => $item['harga'],
                'termin_ke'       => $item['termin_ke'],
                'created_by'      => $created_by,
            ];

            $dataUpdateKontrak = [
                'no_kontrak'        => $item['no_kontrak'],
                'no_faktur'         => $item['no_faktur'],
                'kode_barang'       => $item['kode_barang'],
                'jml_brg_terima'    => $item['qty_masuk'],
            ];

            $this->kontrak_model->insertDetailTermin($data);
            $this->kontrak_model->updateDetailKontrak($dataUpdateKontrak);
        }

        echo json_encode(['status' => true]);
    }


    public function search_barangKontrak()
    {
        $no_faktur = $this->input->get('no_faktur');
        $barang = $this->kontrak_model->getDetailBarangKontrak($no_faktur);

        $results = [];
        foreach ($barang as $b) {
            $results[] = [
                'id' => $b['kode_barang'],
                'text' => $b['nama_barang']
            ];
        }

        echo json_encode(['results' => $results]);
    }

    public function view($no_faktur)
    {
        $data['kontrak'] = $this->kontrak_model->get_kontrak_by_noFaktur($no_faktur);
        $data['detail_kontrak'] = $this->kontrak_model->get_detail_kontrak($no_faktur);
        $data['barang_saja'] = $this->barang_model->get_all_barang();
        $data['suppliers'] = $this->kontrak_model->get_all_suppliers();
        $this->load->view('admin/kontrak/update_form', $data);
    }

    public function viewKontrakRetur($retur_id)
    {
        $data = $this->kontrak_model->getDetailKontrakRetur($retur_id);
        echo json_encode($data);
    }

    public function proses()
    {
        $id_kontrak = $this->input->post('id_kontrak');
        $no_faktur = $this->input->post('no_faktur');
        $tgl_pengadaan = $this->input->post('tgl_terima');
        $dataKontrakDiterima = json_decode($this->input->post('dataKontrakDiterima'), true);


        if (empty($tgl_pengadaan)) {
            $this->session->set_flashdata('error', 'Harap isi tanggal barang diterima.');
            redirect('kontrak/edit/' . $no_faktur);
        }

        if (empty($dataKontrakDiterima)) {
            $this->session->set_flashdata('error', 'Harap lengkapi semua data kontrak.');
            redirect('kontrak/edit/' . $no_faktur);
        }

        foreach ($dataKontrakDiterima as $item) {
            $kode_barang = $item['kode_barang'];
            $tgl_terima_kontrak = $tgl_pengadaan;
            $jml_brg_input = $item['jml_brg_terima'];
            $jml_brg_kontrak = $item['jml_brg_kontrak'];

            if ($jml_brg_input > $jml_brg_kontrak) {
                $this->session->set_flashdata('error', 'Jumlah barang diterima melebihi jumlah kontrak.');
                redirect('kontrak/edit/' . $no_faktur);
            }

            if ($jml_brg_input < 0) {
                $this->session->set_flashdata('error', 'Jumlah barang diterima tidak valid.');
                redirect('kontrak/edit/' . $no_faktur);
            }

            $tgl_transaksi = $tgl_pengadaan;
            $id_trans_kontrak = $this->kontrak_model->get_idTransKontrak();
            if ($id_trans_kontrak) {
                $tahun = date('Y');
                $tahundb = substr($id_trans_kontrak->id, 0, 4);
                $id = substr($id_trans_kontrak->id, 4);
                if ($tahun == $tahundb) {
                    $id_trans_kontrak = (int)$id_trans_kontrak->id + 1;
                } else {
                    $id_trans_kontrak = date('Y') . '00000001';
                    //$code = date('Y') . sprintf("%08s", (int)$id + 1);
                }
            } else {
                $id_trans_kontrak = date('Y') . '00000001';
            }

            $dataTransKontrak = array(
                'id_trans_k' => $id_trans_kontrak,
                'id_kontrak' => $id_kontrak,
                'tgl_trans' => $tgl_transaksi,
                'kode_barang' => $kode_barang,
                'jml_brg_kontrak' => $jml_brg_kontrak,
                'jml_brg_terima' => $jml_brg_input,
            );

            $this->kontrak_model->insertTransKontrak($dataTransKontrak);
        }

        $this->kontrak_model->updatePenerimaanKontrak($dataKontrakDiterima);
        $this->kontrak_model->updateStatKontrak($dataKontrakDiterima);

        $this->session->set_flashdata('success', 'Data Pengadaan berhasil diperbarui.');

        redirect('kontrak/index');
    }

    public function getDatatableReturKontrak()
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
            $dataRecords = $this->kontrak_model->getDatatableReturKontrak($postData);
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

    public function getDatatableReturKontrakRiwayat()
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
            $dataRecords = $this->kontrak_model->getDatatableReturKontrakRiwayat($postData);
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

    public function getDatatableTransKontrak()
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
            $dataRecords = $this->kontrak_model->getDatatableTransKontrak($postData);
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

    public function tableKontrakMasuk()
    {
        $this->load->view('admin/kontrak/trans_kontrak');
    }

    public function prosesPerbaikanRetur()
    {
        $retur_id = $this->input->post('retur_id');
        $no_kontrak = $this->input->post('no_kontrak');
        $no_faktur = $this->input->post('no_faktur');
        $kode_barang = $this->input->post('kode_barang_retur');
        $jml_perbaikan = $this->input->post('perbaikan');

        $this->db->trans_start();

        for ($i = 0; $i < count($kode_barang); $i++) {
            $kode = $kode_barang[$i];
            $jumlah = (int) $jml_perbaikan[$i];

            if ($jumlah > 0) {
                $this->db->set('jml_retur_perbaikan', 'IFNULL(jml_retur_perbaikan, 0) + ' . $jumlah, false);
                $this->db->where('retur_id', $retur_id);
                $this->db->where('kode_barang', $kode);
                $this->db->update('tbl_detail_retur');

                $this->db->set('jml_brg_kontrak', $jumlah);
                $this->db->where('no_faktur', $no_faktur);
                $this->db->where('kode_barang', $kode);
                $this->db->update('tbl_detail_kontrak');
            }
        }

        $this->db->set('status_retur', 2);
        $this->db->set('tgl_perbaikan_retur', date('Y-m-d'));
        $this->db->where('retur_id', $retur_id);
        $this->db->update('tbl_retur');

        $this->db->select('SUM(jml_brg_kontrak) AS total_kontrak, SUM(jml_brg_terima) AS total_terima');
        $this->db->where('no_faktur', $no_faktur);
        $totals = $this->db->get('tbl_detail_kontrak')->row();

        $status_kontrak = 0;

        if ($totals->total_kontrak == $totals->total_terima) {
            $status_kontrak = 4;
        } elseif ($totals->total_kontrak > $totals->total_terima) {
            $status_kontrak = 6;
        } else {
            $status_kontrak = 2;
        }

        $this->db->set('st_kontrak', $status_kontrak);
        $this->db->where('retur_id', $retur_id);
        $this->db->update('tbl_kontrak');


        $this->db->trans_complete();

        echo json_encode([
            'status' => ($this->db->trans_status() === FALSE) ? 'error' : 'success',
            'msg' => ($this->db->trans_status() === FALSE) ? 'Gagal menyimpan perbaikan retur.' : 'Perbaikan retur berhasil disimpan.'
        ]);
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
            'jenis_retur' => 1,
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
}
