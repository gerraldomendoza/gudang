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
        public function index_unit1()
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

        public function index_unit()
        {
            $id_akses = $this->session->userdata('id_akses');
            $level = $this->session->userdata('level');
            if ($id_akses == '6') {
                $this->load->view('unit/permintaan/list_verif');
            } elseif ($level == 'Unit' || $id_akses == '3') {
                $this->index_unit1();
            } else {
                $this->index_unit1();
            }
        }

        public function penerimaanUnit()
        {
            $this->load->view('unit/permintaan/list_penerimaan');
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

            $this->db->where('active', 'Y');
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

        public function search_barang_permintaanSukuCadang()
        {
            $term = $this->input->get('q', true);

            $this->db->from('tbl_barang');
            $this->db->where('active', 'Y');
            $this->db->where('stok_global >', 0);

            $this->db->where_in('id_jenis', [4, 5, 9, 16]);

            if (!empty($term)) {
                $this->db->group_start()
                    ->like('nama_barang', $term)
                    ->or_like('kode_barang', $term)
                    ->group_end();
            }

            $this->db->order_by('nama_barang', 'ASC');
            $this->db->limit(20);

            $barang = $this->db->get()->result();

            $results = [];
            foreach ($barang as $b) {
                $results[] = [
                    'id'   => $b->kode_barang,
                    'text' => $b->nama_barang . ' (' . $b->satuan . ')'
                ];
            }

            echo json_encode(['results' => $results]);
        }


        public function simpanPermintaanSukuCadang()
        {
            $unit    = $this->input->post('unit', true);
            $tgl     = $this->input->post('tgl_permintaanSK', true); // format d-m-Y dari view
            $kodes   = $this->input->post('kode_barang');            // array
            $jumlahs = $this->input->post('jumlah_permintaan');      // array

            if (!is_array($kodes) || !is_array($jumlahs) || count($kodes) === 0) {
                echo json_encode(['status' => false, 'message' => 'Data kosong']);
                return;
            }

            $timestamp_part = substr(time(), 0, 5);
            $last_id = $this->permintaan_model->get_last_id();

            $next_id = $last_id + 1;
            $id_permintaan = 'IPR' . $timestamp_part . str_pad($next_id, 5, '0', STR_PAD_LEFT);

            // convert tgl ke Y-m-d
            $tgl_sql = date('Y-m-d', strtotime(str_replace('/', '-', $tgl)));

            $this->db->trans_start();

            // 1) buat header permintaan baru (kategori suku cadang)
            // $header = [
            //     'id_permintaan'  => uniqid('SK'),     // atau pakai sequence
            //     'tgl_permintaan' => $tgl_sql,
            //     'id_unit'        => $this->session->userdata('id_unit'),
            //     'id_user'        => $this->session->userdata('id_user'),
            //     'jenis'          => 'Suku Cadang',
            //     'stat_permintaan' => 3, // mis. 3 = belum verif
            // ];
            // $this->db->insert('tbl_detail_permintaan', $header);
            // $id_permintaan = $header['id_permintaan'];

            // 2) insert detail
            foreach ($kodes as $i => $kode) {
                $qty = isset($jumlahs[$i]) ? (int)$jumlahs[$i] : 0;
                if ($qty <= 0) continue;
                $this->db->insert('tbl_detail_permintaan', [
                    'id_permintaan'     => $id_permintaan,
                    'kode_barang'       => $kode,
                    'jumlah_permintaan' => $qty,
                    'tgl_permintaan'    => $tgl_sql,
                    'id_unit'           => $this->session->userdata('id_unit'),
                    'id_user'           => $this->session->userdata('id_user'),
                    'status'            => 'belum',
                    'stat_opname'       => 0,
                    'stat_permintaan'   => 3
                ]);
            }

            $this->db->trans_complete();
            $ok = $this->db->trans_status();

            echo json_encode([
                'status' => $ok,
            ]);
        }



        public function store()
        {
            $id_unit = $this->session->userdata('id_unit');
            $permintaan_belum_diproses = $this->permintaan_model->getBelumDiprosesByUser($id_unit);

            $data['barang_permintaan'] = $this->barang_model->get_all_barang();
            $data['user'] = $this->session->userdata('id_user');

            $user_id = $this->session->userdata('id_user');


            $tanggal_permintaan = $this->input->post('tgl_permintaan');
            $today = date('Y-m-d');
            $max_date = date('Y-m-20', strtotime($today));
            $bulan_ini = (int) date('n');
            $modeGudang = '1';
            $modeUnit = '2';
            $id_unit = $this->session->userdata('id_unit');
            $opname_aktif = $this->opname_model->cekSesiAktifHariIniGudang($modeGudang);
            $opnameUnitAktif = $this->opname_model->cekSesiAktifHariIni($id_unit, $modeUnit);

            if ($permintaan_belum_diproses > 0) {
                $this->session->set_flashdata('error', 'Tidak dapat melakukan permintaan! Anda memiliki permintaan yang belum diproses!!');
                $this->load->view('unit/permintaan/input_form', $data);
                return;
            }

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
            // TANGGAL MAX 20
            if ($bulan_ini !== 12 && $tanggal_permintaan > $max_date) {
                $this->session->set_flashdata('error', 'Anda hanya bisa melakukan permintaan barang sebelum tanggal 20 setiap bulannya!.');
                $this->load->view('unit/permintaan/input_form', $data);
                return;
            } else {
                $detail_permintaan = $this->input->post('detail_permintaan');
                $timestamp_part = substr(time(), 0, 5);
                $last_id = $this->permintaan_model->get_last_id();

                $next_id = $last_id + 1;
                $id_permintaan = 'IPR' . $timestamp_part . str_pad($next_id, 5, '0', STR_PAD_LEFT);
                $id_unit = $this->input->post('id_unit');
                $status = 'belum';
                $status_verif = '1'; //1 tu belum verifikasi kepala unit
                $stat_opname = '0';
                $stat_permintaan = '3';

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
                            'status_verif' => $status_verif,
                            'stat_opname' => $stat_opname,
                            'stat_permintaan' => $stat_permintaan
                        );
                        $this->permintaan_model->insert_detail_permintaan($data_permintaan);
                    }
                }
                $this->session->set_flashdata('success', 'Data permintaan berhasil disimpan!. Menunggu konfirmasi kepala unit!');
                redirect('permintaan/index_unit');
            }
        }

        public function getDataPermintaanUnitVerif()
        {
            $id_unit = $this->session->userdata('id_unit');
            $getId_instalasi = $this->permintaan_model->getIdInstalasi($id_unit);
            $id_instalasi = $getId_instalasi['instalasi'];
            if ($id_instalasi != 0) {
                $list = $this->permintaan_model->getPermintaanVerifDatatable($id_instalasi);
                $data = [];
                $no = $_POST['start'];
                foreach ($list as $permintaanverif) {
                    $no++;
                    $row = [];
                    $row['no'] = $no;
                    if ($permintaanverif->stat_permintaan == '3') {
                        $row['view'] = '
                                <a href="javascript:void(0)"  onclick="viewPermintaanVerif(\'' . $permintaanverif->id_permintaan . '\')">
                                    <strong>' . $permintaanverif->id_permintaan . '</strong>
                                </a>
                            ';
                    } else {
                        $row['view'] = '
                                <a href="javascript:void(0)"  onclick="viewPermintaan(\'' . $permintaanverif->id_permintaan . '\')">
                                    <strong>' . $permintaanverif->id_permintaan . '</strong>
                                </a>
                            ';
                    }
                    $row['tgl_permintaan'] = date('d-m-Y', strtotime($permintaanverif->tgl_permintaan));
                    $row['jumlah_permintaan'] = $permintaanverif->jumlah_permintaan;
                    $row['nama_unit'] = $permintaanverif->nama_unit;

                    if ($permintaanverif->stat_permintaan == '1') {
                        $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('unit/cetak/cetak_amprah_permintaan/' . $permintaanverif->id_permintaan . '/' . $permintaanverif->id_unit) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';
                        $row['status'] = '
                                    <span class="btn rounded-pill btn-icon btn-success bx-flashing-hover" onclick="showWarningToast(\'Permintaan anda sudah diproses!!\');"><i class="bx bxs-check-shield bx-flashing-hover"></i>

                                ';
                    } elseif ($permintaanverif->stat_permintaan == '2') {
                        $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('unit/cetak/cetak_amprah_permintaan/' . $permintaanverif->id_permintaan . '/' . $permintaanverif->id_unit) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';

                        $row['status'] = '
                                    <span class="btn rounded-pill btn-icon btn-danger bx-flashing-hover" onclick="showWarningToast(\'Permintaan anda tidak disetujui oleh gudang rumah tangga!!\');">
                                    <i class="bx bxs-shield-x bx-flashing-hover"></i>
                                    </span>

                                ';
                    } elseif ($permintaanverif->stat_permintaan == '3') {
                        $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('unit/cetak/cetak_amprah_permintaan/' . $permintaanverif->id_permintaan . '/' . $permintaanverif->id_unit) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';
                        $row['status'] = '
                                    <span class="btn rounded-pill btn-icon btn-primary bx-flashing-hover" onclick="showWarningToast(\'Menunggu Verifikasi!\');"><i class="fa-solid fa-hourglass-start"></i></span> ||

                                    <a class="btn rounded-pill btn-icon btn-danger bx-flashing-hover" onclick="return confirm(\'Are you sure you want to delete this item?\');" href="' . base_url('permintaan/delete/' . $permintaanverif->id_permintaan) . '">
                                        <i class="bx bxs-trash"></i>
                                    </a>
                                ';
                    } elseif ($permintaanverif->stat_permintaan == '4') {
                        $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('unit/cetak/cetak_bukti_KonfirmasiPenerimaan/' . $permintaanverif->id_unit . '/' . $permintaanverif->id_permintaan . '/' . $permintaanverif->tgl_permintaan) . '">
                                        <i class="fa-solid fa-print"></i>
                                    </a>
                                ';
                        $row['status'] = '
                                    <span class="btn rounded-pill btn-icon btn-success bx-flashing-hover" onclick="showWarningToast(\'Permintaan sudah disetujui, menunggu Konfirmasi Penerimaan Unit\');"><i class="fa-solid fa-hourglass-start"></i></span>
                                ';
                    } else {
                        $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('unit/cetak/cetak_amprah_permintaan/' . $permintaanverif->id_permintaan . '/' . $permintaanverif->id_unit) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';
                        $row['status'] = '
                                    <span class="btn rounded-pill btn-icon btn-primary bx-flashing-hover" onclick="showWarningToast(\'Mohon Tunggu! Permintaan anda sedang diproses oleh gudang rumah tangga!!\');">
                                        <i class="bx bxs-up-arrow-circle bx-fade-up"></i>
                                    </span> ||

                                    <a class="btn rounded-pill btn-icon btn-danger bx-flashing-hover" onclick="return confirm(\'Are you sure you want to delete this item?\');" href="' . base_url('permintaan/delete/' . $permintaanverif->id_permintaan) . '">
                                        <i class="bx bxs-trash"></i>
                                    </a>
                                ';
                    }
                    $data[] = $row;
                }

                $output = [
                    "draw" => $_POST['draw'],
                    "recordsTotal" => $this->permintaan_model->countAllPermintaanVerif($id_instalasi),
                    "recordsFiltered" => $this->permintaan_model->countFilteredPermintaanVerif($id_instalasi),
                    "data" => $data,
                ];
                echo json_encode($output);
            } else {
                $list = $this->permintaan_model->getPermintaanVerifDatatable($id_instalasi);
                $data = [];
                $no = $_POST['start'];
                foreach ($list as $permintaanverif) {
                    $no++;
                    $row = [];
                    $row['no'] = $no;
                    if ($permintaanverif->stat_permintaan == '3') {
                        $row['view'] = '
                                <a href="javascript:void(0)"  onclick="viewPermintaanVerif(\'' . $permintaanverif->id_permintaan . '\')">
                                    <strong>' . $permintaanverif->id_permintaan . '</strong>
                                </a>
                            ';
                    } else {
                        $row['view'] = '
                                <a href="javascript:void(0)"  onclick="viewPermintaan(\'' . $permintaanverif->id_permintaan . '\')">
                                    <strong>' . $permintaanverif->id_permintaan . '</strong>
                                </a>
                            ';
                    }
                    $row['tgl_permintaan'] = date('d-m-Y', strtotime($permintaanverif->tgl_permintaan));
                    $row['jumlah_permintaan'] = $permintaanverif->jumlah_permintaan;
                    $row['nama_unit'] = $permintaanverif->nama_unit;
                    if ($permintaanverif->stat_permintaan == '1') {
                        $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('unit/cetak/cetak_amprah_permintaan/' . $permintaanverif->id_permintaan . '/' . $permintaanverif->id_unit) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';
                        $row['status'] = '
                                    <span class="btn rounded-pill btn-icon btn-success bx-flashing-hover" onclick="showWarningToast(\'Permintaan anda sudah diproses!!\');"><i class="bx bxs-check-shield bx-flashing-hover"></i>

                                ';
                    } elseif ($permintaanverif->stat_permintaan == '2') {
                        $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('unit/cetak/cetak_amprah_permintaan/' . $permintaanverif->id_permintaan . '/' . $permintaanverif->id_unit) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';

                        $row['status'] = '
                                    <span class="btn rounded-pill btn-icon btn-danger bx-flashing-hover" onclick="showWarningToast(\'Permintaan anda tidak disetujui oleh gudang rumah tangga!!\');">
                                    <i class="bx bxs-shield-x bx-flashing-hover"></i>
                                    </span>

                                ';
                    } elseif ($permintaanverif->stat_permintaan == '3') {
                        $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('unit/cetak/cetak_amprah_permintaan/' . $permintaanverif->id_permintaan . '/' . $permintaanverif->id_unit) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';
                        $row['status'] = '
                                    <span class="btn rounded-pill btn-icon btn-primary bx-flashing-hover" onclick="showWarningToast(\'Menunggu Verifikasi!\');"><i class="fa-solid fa-hourglass-start"></i></span> ||

                                    <a class="btn rounded-pill btn-icon btn-danger bx-flashing-hover" onclick="return confirm(\'Are you sure you want to delete this item?\');" href="' . base_url('permintaan/delete/' . $permintaanverif->id_permintaan) . '">
                                        <i class="bx bxs-trash"></i>
                                    </a>
                                ';
                    } elseif ($permintaanverif->stat_permintaan == '4') {
                        $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('unit/cetak/cetak_bukti_KonfirmasiPenerimaan/' . $permintaanverif->id_unit . '/' . $permintaanverif->id_permintaan . '/' . $permintaanverif->tgl_permintaan) . '">
                                        <i class="fa-solid fa-print"></i>
                                    </a>
                                ';
                        $row['status'] = '
                                    <span class="btn rounded-pill btn-icon btn-success bx-flashing-hover" onclick="showWarningToast(\'Permintaan sudah disetujui, menunggu Konfirmasi Penerimaan Unit\');"><i class="fa-solid fa-hourglass-start"></i></span>
                                ';
                    } else {
                        $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('unit/cetak/cetak_amprah_permintaan/' . $permintaanverif->id_permintaan . '/' . $permintaanverif->id_unit) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';
                        $row['status'] = '
                                    <span class="btn rounded-pill btn-icon btn-primary bx-flashing-hover" onclick="showWarningToast(\'Mohon Tunggu! Permintaan anda sedang diproses oleh gudang rumah tangga!!\');">
                                        <i class="bx bxs-up-arrow-circle bx-fade-up"></i>
                                    </span> ||

                                    <a class="btn rounded-pill btn-icon btn-danger bx-flashing-hover" onclick="return confirm(\'Are you sure you want to delete this item?\');" href="' . base_url('permintaan/delete/' . $permintaanverif->id_permintaan) . '">
                                        <i class="bx bxs-trash"></i>
                                    </a>
                                ';
                    }
                    $data[] = $row;
                }

                $output = [
                    "draw" => $_POST['draw'],
                    "recordsTotal" => $this->permintaan_model->countAllPermintaanVerif($id_instalasi),
                    "recordsFiltered" => $this->permintaan_model->countFilteredPermintaanVerif($id_instalasi),
                    "data" => $data,
                ];
                echo json_encode($output);
            }
        }

        public function getDataPermintaanUnitKonfirm()
        {
            $list = $this->permintaan_model->getPermintaanKonfirmDatatable();
            $data = [];
            $no = $_POST['start'];
            foreach ($list as $permintaanverif) {
                $no++;
                $row = [];
                $row['no'] = $no;
                if ($permintaanverif->stat_permintaan == '4') {
                    $row['view'] = '
                                <a href="javascript:void(0)"  onclick="viewPermintaanVerif(\'' . $permintaanverif->id_permintaan . '\')">
                                    <strong>' . $permintaanverif->id_permintaan . '</strong>
                                </a>
                            ';
                } else {
                    $row['view'] = '<strong>' . $permintaanverif->id_permintaan . '</strong>';
                }
                $row['tgl_permintaan'] = date('d-m-Y', strtotime($permintaanverif->tgl_permintaan));
                $row['jumlah_permintaan'] = $permintaanverif->jumlah_permintaan;

                if ($permintaanverif->status == 'sudah') {
                } else {
                }
                if ($permintaanverif->stat_permintaan == '1') {
                    $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('unit/cetak/cetak_amprah_permintaan/' . $permintaanverif->id_permintaan . '/' . $permintaanverif->id_unit) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';
                    $row['status'] = '
                                    <span class="btn rounded-pill btn-icon btn-success bx-flashing-hover" onclick="showWarningToast(\'Permintaan anda sudah diproses!!\');"><i class="bx bxs-check-shield bx-flashing-hover"></i>

                                ';
                } elseif ($permintaanverif->stat_permintaan == '2') {

                    $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('unit/cetak/cetak_amprah_permintaan/' . $permintaanverif->id_permintaan . '/' . $permintaanverif->id_unit) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';

                    $row['status'] = '
                                    <span class="btn rounded-pill btn-icon btn-danger bx-flashing-hover" onclick="showWarningToast(\'Permintaan anda tidak disetujui oleh gudang rumah tangga!!\');">
                                    <i class="bx bxs-shield-x bx-flashing-hover"></i>
                                    </span>

                                ';
                } elseif ($permintaanverif->stat_permintaan == '3') {
                    $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('unit/cetak/cetak_amprah_permintaan/' . $permintaanverif->id_permintaan . '/' . $permintaanverif->id_unit) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';
                    $row['status'] = '
                                    <span class="btn rounded-pill btn-icon btn-primary bx-flashing-hover" onclick="showWarningToast(\'Menunggu Verifikasi!\');"><i class="fa-solid fa-hourglass-start"></i></span> ||

                                    <a class="btn rounded-pill btn-icon btn-danger bx-flashing-hover" onclick="return confirm(\'Are you sure you want to delete this item?\');" href="' . base_url('permintaan/delete/' . $permintaanverif->id_permintaan) . '">
                                        <i class="bx bxs-trash"></i>
                                    </a>
                                ';
                } elseif ($permintaanverif->stat_permintaan == '4') {
                    $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('unit/cetak/cetak_bukti_KonfirmasiPenerimaan/' . $permintaanverif->id_unit . '/' . $permintaanverif->id_permintaan . '/' . $permintaanverif->tgl_permintaan) . '">
                                    <i class="fa-solid fa-print"></i></a>

                                ';
                    $row['status'] = '
                                    <span class="btn rounded-pill btn-icon btn-success bx-flashing-hover" onclick="showWarningToast(\'Permintaan disetujui, mohon konfirmasi penerimaan barang\');"><i class="fa-solid fa-hourglass-start"></i></span>
                                ';
                } else {
                    $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('unit/cetak/cetak_amprah_permintaan/' . $permintaanverif->id_permintaan . '/' . $permintaanverif->id_unit) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';
                    $row['status'] = '
                                    <span class="btn rounded-pill btn-icon btn-primary bx-flashing-hover" onclick="showWarningToast(\'Mohon Tunggu! Permintaan anda sedang diproses oleh gudang rumah tangga!!\');">
                                        <i class="bx bxs-up-arrow-circle bx-fade-up"></i>
                                    </span> ||

                                    <a class="btn rounded-pill btn-icon btn-danger bx-flashing-hover" onclick="return confirm(\'Are you sure you want to delete this item?\');" href="' . base_url('permintaan/delete/' . $permintaanverif->id_permintaan) . '">
                                        <i class="bx bxs-trash"></i>
                                    </a>
                                ';
                }
                $data[] = $row;
            }

            $output = [
                "draw" => $_POST['draw'],
                "recordsTotal" => $this->permintaan_model->countAllPermintaanKonfirm(),
                "recordsFiltered" => $this->permintaan_model->countFilteredPermintaanKonfirm(),
                "data" => $data,
            ];
            echo json_encode($output);
        }


        public function getDataPermintaanUnitKonfirmRiwayat()
        {
            $list = $this->permintaan_model->getPermintaanKonfirmRiwayatDatatable();
            $data = [];
            $no = $_POST['start'];
            foreach ($list as $permintaanverif) {
                $no++;
                $row = [];
                $row['no'] = $no;
                if ($permintaanverif->stat_permintaan == '4') {
                    $row['view'] = '
                                <a href="javascript:void(0)"  onclick="viewPermintaanVerif(\'' . $permintaanverif->id_permintaan . '\')">
                                    <strong>' . $permintaanverif->id_permintaan . '</strong>
                                </a>
                            ';
                } else {
                    $row['view'] = '<strong>' . $permintaanverif->id_permintaan . '</strong>';
                }
                $row['tgl_permintaan'] = date('d-m-Y', strtotime($permintaanverif->tgl_permintaan));
                $row['jumlah_permintaan'] = $permintaanverif->jumlah_permintaan;

                if ($permintaanverif->status == 'sudah') {
                } else {
                }
                if ($permintaanverif->stat_permintaan == '1') {
                    $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('unit/cetak/cetak_amprah_penerimaan/' . $permintaanverif->id_permintaan . '/' . $permintaanverif->id_unit . '/' . $permintaanverif->tgl_pengeluaran) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';
                    $row['status'] = '
                                    <span class="btn rounded-pill btn-icon btn-success bx-flashing-hover" onclick="showWarningToast(\'Permintaan anda sudah diproses!!\');"><i class="bx bxs-check-shield bx-flashing-hover"></i>

                                ';
                } elseif ($permintaanverif->stat_permintaan == '2') {

                    $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('unit/cetak/cetak_amprah_permintaan/' . $permintaanverif->id_permintaan . '/' . $permintaanverif->id_unit) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';

                    $row['status'] = '
                                    <span class="btn rounded-pill btn-icon btn-danger bx-flashing-hover" onclick="showWarningToast(\'Permintaan anda tidak disetujui oleh gudang rumah tangga!!\');">
                                    <i class="bx bxs-shield-x bx-flashing-hover"></i>
                                    </span>

                                ';
                } elseif ($permintaanverif->stat_permintaan == '3') {
                    $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('unit/cetak/cetak_amprah_permintaan/' . $permintaanverif->id_permintaan . '/' . $permintaanverif->id_unit) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';
                    $row['status'] = '
                                    <span class="btn rounded-pill btn-icon btn-primary bx-flashing-hover" onclick="showWarningToast(\'Menunggu Verifikasi!\');"><i class="fa-solid fa-hourglass-start"></i></span> ||

                                    <a class="btn rounded-pill btn-icon btn-danger bx-flashing-hover" onclick="return confirm(\'Are you sure you want to delete this item?\');" href="' . base_url('permintaan/delete/' . $permintaanverif->id_permintaan) . '">
                                        <i class="bx bxs-trash"></i>
                                    </a>
                                ';
                } elseif ($permintaanverif->stat_permintaan == '4') {
                    $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('unit/cetak/cetak_bukti_KonfirmasiPenerimaan/' . $permintaanverif->id_unit . '/' . $permintaanverif->id_permintaan . '/' . $permintaanverif->tgl_permintaan) . '">
                                    <i class="fa-solid fa-print"></i></a>

                                ';
                    $row['status'] = '
                                    <span class="btn rounded-pill btn-icon btn-success bx-flashing-hover" onclick="showWarningToast(\'Permintaan disetujui, mohon konfirmasi penerimaan barang\');"><i class="fa-solid fa-hourglass-start"></i></span>
                                ';
                } else {
                    $row['aksi'] = '
                                    <a target="_blank" class="btn btn-sm btn-success" href="' . base_url('unit/cetak/cetak_amprah_permintaan/' . $permintaanverif->id_permintaan . '/' . $permintaanverif->id_unit) . '">
                                    <i class="fa-solid fa-print"></i></a>
                                ';
                    $row['status'] = '
                                    <span class="btn rounded-pill btn-icon btn-primary bx-flashing-hover" onclick="showWarningToast(\'Mohon Tunggu! Permintaan anda sedang diproses oleh gudang rumah tangga!!\');">
                                        <i class="bx bxs-up-arrow-circle bx-fade-up"></i>
                                    </span> ||

                                    <a class="btn rounded-pill btn-icon btn-danger bx-flashing-hover" onclick="return confirm(\'Are you sure you want to delete this item?\');" href="' . base_url('permintaan/delete/' . $permintaanverif->id_permintaan) . '">
                                        <i class="bx bxs-trash"></i>
                                    </a>
                                ';
                }
                $data[] = $row;
            }

            $output = [
                "draw" => $_POST['draw'],
                "recordsTotal" => $this->permintaan_model->countAllPermintaanKonfirmRiwayat(),
                "recordsFiltered" => $this->permintaan_model->countFilteredPermintaanKonfirmRiwayat(),
                "data" => $data,
            ];
            echo json_encode($output);
        }

        public function viewVerifPermintaan()
        {
            $id_permintaan = $this->input->post('id_permintaan');
            $detail_permintaan = $this->permintaan_model->get_detail_permintaanVerif($id_permintaan);
            $barang_permintaan = $this->permintaan_model->get_detail_permintaan_with_stok($id_permintaan);
            $isSukuCadang = $this->permintaan_model->cekSukuCadangVerif($detail_permintaan['kode_barang']);
            $sukuCadangMode = 0;
            if ($isSukuCadang) {
                $sukuCadangMode = 1;
            }

            echo json_encode([
                'detail_permintaan' => $detail_permintaan,
                'barang_permintaan' => $barang_permintaan,
                'sukuCadangMode' => $sukuCadangMode
            ]);
        }

        public function getEditPermintaan()
        {
            $id_permintaan = $this->input->post('id_permintaan');
            $detail_permintaan = $this->permintaan_model->get_detail_permintaan($id_permintaan);
            $permintaan = $this->permintaan_model->get_permintaan_by_id($id_permintaan);
            echo json_encode([
                'detail_permintaan' => $detail_permintaan,
                'permintaan' => $permintaan
            ]);
        }

        public function simpanEditPermintaan()
        {
            $id_permintaan = $this->input->post('id_permintaan');

            // Existing rows
            $ids  = $this->input->post('id_detail');            // array
            $qtys = $this->input->post('jumlah_permintaan');    // array

            // Staged delete
            $hapus = $this->input->post('hapus_detail');        // array

            // New rows
            $new_kodes = $this->input->post('new_kode_barang');        // array
            $new_qtys  = $this->input->post('new_jumlah_permintaan');  // array

            if (!$id_permintaan) {
                echo json_encode(['status' => false, 'message' => 'id_permintaan wajib']);
                return;
            }

            // Header (untuk id_user, id_unit saat insert baru)
            $header = $this->permintaan_model->get_permintaan_by_id($id_permintaan);
            if (!$header) {
                echo json_encode(['status' => false, 'message' => 'Permintaan tidak ditemukan']);
                return;
            }

            $hapusSet = [];
            if (is_array($hapus)) foreach ($hapus as $h) $hapusSet[(int)$h] = true;

            $this->db->trans_start();

            // 1) HAPUS yang ditandai
            if (!empty($hapusSet)) {
                $this->permintaan_model->delete_detail_by_ids(array_keys($hapusSet));
            }

            // 2) UPDATE jumlah untuk existing (skip yang dihapus)
            if (is_array($ids) && is_array($qtys)) {
                foreach ($ids as $i => $id_detail) {
                    $id_detail = (int)$id_detail;
                    if (isset($hapusSet[$id_detail])) continue;
                    $jml = isset($qtys[$i]) ? (int)$qtys[$i] : 0;
                    $this->permintaan_model->update_jumlah_by_id($id_detail, $jml);
                }
            }

            // 3) INSERT/UPSERT baris BARU
            if (is_array($new_kodes) && is_array($new_qtys)) {
                foreach ($new_kodes as $i => $kode) {
                    $kode = trim($kode);
                    if ($kode === '') continue;
                    $jml = isset($new_qtys[$i]) ? (int)$new_qtys[$i] : 0;
                    if ($jml <= 0) continue;
                    // upsert: jika sudah ada kombinasi (id_permintaan, kode_barang) → replace jumlah
                    $this->permintaan_model->upsert_detail(
                        $id_permintaan,
                        $kode,
                        $jml,
                        $header['id_user'],
                        $header['id_unit']
                    );
                }
            }

            $this->db->trans_complete();
            $ok = $this->db->trans_status();

            // Ambil ulang list terbaru untuk refresh tabel
            $detail = $this->permintaan_model->get_detail_permintaan($id_permintaan);

            echo json_encode(['status' => $ok, 'detail_permintaan' => $detail]);
        }

        public function viewKonfirmPermintaan()
        {
            $id_permintaan = $this->input->post('id_permintaan');
            $detail_permintaan = $this->permintaan_model->get_detail_permintaanKonfirm($id_permintaan);
            $barang_permintaan = $this->permintaan_model->get_detail_permintaan_with_stok_konfirm($id_permintaan);

            echo json_encode([
                'detail_permintaan' => $detail_permintaan,
                'barang_permintaan' => $barang_permintaan
            ]);
        }

        public function updateVerifPermintaan()
        {
            $id_user = $this->session->userdata('id_user');
            $id_permintaan     = $this->input->post('id_permintaan');
            $jumlahPermintaan  = $this->input->post('jumlahPermintaan');
            $kode_barang       = $this->input->post('kode_barang');
            $id_detail         = $this->input->post('id');
            $hapus             = $this->input->post('hapus') ?? [];

            $hariIni = (int) date('j');

            $kbUntukCek = is_array($kode_barang) ? ($kode_barang[0] ?? null) : $kode_barang;
            $isSukuCadang = $this->permintaan_model->cekSukuCadangVerif($kbUntukCek);
            // var_dump($isSukuCadang);
            // die;

            // if ($hariIni >= 21 && !$isSukuCadang) {
            //     echo json_encode([
            //         'status'  => false,
            //         'message' => 'Maaf, verifikasi hanya bisa dilakukan sebelum tanggal 21 setiap bulannya.'
            //     ]);
            //     return;
            // }

            $tgl_verifikasi = date('Y-m-d H:i:s');

            $this->db->trans_start();

            if (!empty($hapus)) {
                $this->db->where_in('id', $hapus);
                $this->db->delete('tbl_detail_permintaan');
            }

            if (!empty($id_detail)) {
                foreach ($id_detail as $key => $id) {
                    $this->db->where('id', $id);
                    $this->db->update('tbl_detail_permintaan', [
                        'jumlah_permintaan' => $jumlahPermintaan[$key],
                        'verif_at'   => $tgl_verifikasi,
                        'id_user_verif' => $id_user,
                        'stat_permintaan' => '0',
                        'status_verif' => '0'
                    ]);
                }
            }

            $this->db->trans_complete();

            if ($this->db->trans_status()) {
                echo json_encode(['status' => true]);
            } else {
                echo json_encode(['status' => false, 'message' => 'Gagal verifikasi']);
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
