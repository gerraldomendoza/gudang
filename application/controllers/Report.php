<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Report extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('AuthMiddleware');
        $this->load->model('Report_model');
        $this->load->model('laporan_model');
        $this->load->model('Report_model_eksekusi');
        $this->authmiddleware->check_login();
    }

    public function cetak_barang_masuk()
    {

        $tgl_awal = $this->input->post('tgl_awal', true);
        $tgl_akhir = $this->input->post('tgl_akhir', true);

        $data['barang_masuk'] = $this->Report_model->get_barang_masuk($tgl_awal, $tgl_akhir);

        $this->load->view('reports/laporan_pengadaan', $data);
    }

    public function cetak_barang_keluar()
    {

        $tgl_awal = $this->input->post('tgl_awal', true);
        $tgl_akhir = $this->input->post('tgl_akhir', true);

        $data['barang_keluar'] = $this->Report_model->get_barang_keluar($tgl_awal, $tgl_akhir);

        $this->load->view('reports/laporan_pengeluaran', $data);
    }

    // public function cetak_laporan() {
    //     try {
    //         $tgl_awal_input = $this->input->post('tgl_awal', true); 
    //         $tgl_akhir_input = $this->input->post('tgl_akhir', true); 

    //         if(empty($tgl_awal_input) && empty($tgl_akhir_input)){
    //             $this->session->set_flashdata('error', 'Pilih tanggal laporan terlebih dahulu!');
    //             redirect('laporan/laporan_bulanan');
    //         }

    //         $tgl_awal = new DateTime($tgl_awal_input);

    //         if ($tgl_awal->format('d') === '01') {
    //             $tgl_akhir = clone $tgl_awal;
    //             $tgl_akhir->modify('last day of previous month');
    //         } else {
    //             $tgl_akhir = clone $tgl_awal;
    //             $tgl_akhir->modify('+1 month');
    //             $tgl_akhir->modify('last day of this month');
    //         }

    //         $tgl_awal->modify('-1 month');

    //         $tgl_awal_output = $tgl_awal->format('Y-m-d');
    //         $tgl_akhir_output = $tgl_akhir->format('Y-m-d');

    //         $data_barang = $this->Report_model->data_barang();
    //         $grouped_laporan = [];

    //         foreach ($data_barang as $dbr) {
    //             $kode_barang = $dbr['kode_barang'];
    //             $no_batch = $dbr['no_batch'];

    //             $cek_sisa_akhir = $this->Report_model_eksekusi->cek_sisa_akhir_tanggal_sebelumnya($kode_barang, $no_batch, $tgl_awal_output, $tgl_akhir_output);
    //             $sisa_awal = $this->Report_model_eksekusi->cek_sisa_awal($kode_barang, $no_batch, $tgl_awal_input);
    //             $barang_masuk = $this->Report_model_eksekusi->cek_barang_masuk($kode_barang, $no_batch, $tgl_awal_input, $tgl_akhir_input);
    //             $barang_keluar = $this->Report_model_eksekusi->cek_data_keluar($kode_barang, $no_batch, $tgl_awal_input, $tgl_akhir_input);

    //             $total_masuk_awal = isset($sisa_awal['total_masuk']) ? $sisa_awal['total_masuk'] : 0;
    //             $total_keluar_awal = isset($sisa_awal['total_keluar']) ? $sisa_awal['total_keluar'] : 0;
    //             $stok_awal = $total_masuk_awal - $total_keluar_awal;

    //             $barang_masuk = array_map(function($item) {
    //                 return ['jml_pengadaan' => $item['jml_pengadaan'] ?? 0];
    //             }, $barang_masuk);
    //             $jml_masuk = array_sum(array_column($barang_masuk, 'jml_pengadaan'));

    //             $barang_keluar = array_map(function($item) {
    //                 return ['jml_keluar' => $item['jml_keluar'] ?? 0];
    //             }, $barang_keluar);
    //             $jml_keluar = array_sum(array_column($barang_keluar, 'jml_keluar'));

    //             $stok_akhir = $cek_sisa_akhir['sisa_akhir'];

    //             if ($jml_masuk == 0){
    //                 $jml_masuk += $stok_akhir;
    //             }
    //             $grouped_laporan[] = [
    //                 'kode_barang' => $kode_barang,
    //                 'nama_barang' => $dbr['nama_barang'],
    //                 'satuan' => $dbr['satuan'],
    //                 'sisa_awal' => $stok_akhir,
    //                 'harga_sisa_awal' => $dbr['harga'],
    //                 'total_harga_sisa_awal' => $stok_akhir * $dbr['harga'],
    //                 'jml_masuk' => $jml_masuk,
    //                 'harga_masuk' => $dbr['harga'],
    //                 'total_harga_masuk' => $jml_masuk * $dbr['harga'],
    //                 'jml_keluar' => $jml_keluar,
    //                 'harga_keluar' => $dbr['harga'],
    //                 'total_harga_keluar' => $jml_keluar * $dbr['harga'],
    //                 'sisa_akhir' => $jml_masuk - $jml_keluar,
    //                 'harga_sisa_akhir' => $dbr['harga'],
    //                 'total_harga_sisa_akhir' => ($jml_masuk - $jml_keluar) * $dbr['harga']
    //             ];
    //         }

    //         $data['grouped_laporan'] = $grouped_laporan;
    //         $data['tgl_awal_input'] = $tgl_awal_input;
    //         $data['tgl_akhir_input'] = $tgl_akhir_input;
    //         $this->load->view('reports/laporan_bulanan', $data);
    //     } catch (Exception $e) {
    //         $data['error_message'] = "Terjadi kesalahan database: " . $e->getMessage();
    //         $this->load->view('reports/laporan_bulanan', $data);
    //     }
    // }

    public function getJenisBarang()
    {
        $query = $this->db->select('id, nama_jenis')
            ->from('tbl_jenis_barang')
            ->where('status', 'yes')
            ->order_by('nama_jenis', 'ASC')
            ->get();

        $data = $query->result();

        $result = [];
        foreach ($data as $row) {
            $result[] = [
                'id'   => $row->id,
                'text' => $row->nama_jenis
            ];
        }

        echo json_encode(['results' => $result]);
    }


    // public function cetak_laporan()
    // {
    //     // $this->output->enable_profiler(TRUE);
    //     try {
    //         $tgl_awal_input = $this->input->post('tgl_awal', true);
    //         $tgl_akhir_input = $this->input->post('tgl_akhir', true);
    //         $kat_barang = $this->input->post('kat_barang', true);
    //         $jenis_barang = $this->input->post('jenis_barang', true);
    //         $debug           = $this->input->get('debug') === '1';

    //         if (empty($tgl_awal_input) || empty($tgl_akhir_input) || empty($kat_barang)) {
    //             $this->session->set_flashdata('error', 'Pilih tanggal atau kategori barang terlebih dahulu!');
    //             redirect('laporan/laporan_bulanan');
    //         }

    //         $tgl_awal = new DateTime($tgl_awal_input);

    //         if ($tgl_awal->format('d') === '01') {
    //             $tgl_akhir = clone $tgl_awal;
    //             $tgl_akhir->modify('last day of previous month');
    //         } else {
    //             $tgl_akhir = clone $tgl_awal;
    //             $tgl_akhir->modify('+1 month');
    //             $tgl_akhir->modify('last day of this month');
    //         }

    //         $tgl_awal->modify('-1 month');

    //         $tgl_awal_output = $tgl_awal->format('Y-m-d');
    //         $tgl_akhir_output = $tgl_akhir->format('Y-m-d');
    //         if (!empty($jenis_barang)) {
    //             $data_barang = $this->Report_model->data_barang($kat_barang, $jenis_barang);
    //             $dataJenis = $this->Report_model->getDataJenis($jenis_barang);
    //             $grouped_laporan = [];

    //             foreach ($data_barang as $dbr) {
    //                 $kode_barang = $dbr['kode_barang'];
    //                 $no_batch = $dbr['no_batch'];

    //                 // Cek sisa akhir tanggal sebelumnya
    //                 $cek_sisa_akhir = $this->Report_model_eksekusi->cek_sisa_akhir_tanggal_sebelumnya($kode_barang, $no_batch, $tgl_awal_input, $tgl_awal_output, $tgl_akhir_output);

    //                 // Cek sisa awal periode laporan
    //                 $sisa_awal = $this->Report_model_eksekusi->cek_sisa_awal($kode_barang, $no_batch, $tgl_awal_input);

    //                 // Cek barang masuk dalam periode laporan
    //                 $barang_masuk = $this->Report_model_eksekusi->cek_barang_masuk($kode_barang, $no_batch, $tgl_awal_input, $tgl_akhir_input);

    //                 // Cek barang keluar dalam periode laporan
    //                 $barang_keluar = $this->Report_model_eksekusi->cek_data_keluar($kode_barang, $no_batch, $tgl_awal_input, $tgl_akhir_input);

    //                 $total_masuk_awal = isset($sisa_awal['total_masuk']) ? $sisa_awal['total_masuk'] : 0;
    //                 $total_keluar_awal = isset($sisa_awal['total_keluar']) ? $sisa_awal['total_keluar'] : 0;
    //                 $stok_awal = $total_masuk_awal - $total_keluar_awal;

    //                 $barang_masuk = array_map(function ($item) {
    //                     return ['jml_pengadaan' => $item['jml_pengadaan'] ?? 0];
    //                 }, $barang_masuk);
    //                 $jml_masuk = array_sum(array_column($barang_masuk, 'jml_pengadaan'));

    //                 $barang_keluar = array_map(function ($item) {
    //                     return ['jml_keluar' => $item['jml_keluar'] ?? 0];
    //                 }, $barang_keluar);
    //                 $jml_keluar = array_sum(array_column($barang_keluar, 'jml_keluar'));

    //                 if ($jml_masuk == 0) {
    //                     $jml_masuk += $cek_sisa_akhir['sisa_akhir'];
    //                 }

    //                 $grouped_laporan[] = [
    //                     'kode_barang' => $kode_barang,
    //                     'nama_barang' => $dbr['nama_barang'],
    //                     'satuan' => $dbr['satuan'],
    //                     'sisa_awal' => $cek_sisa_akhir['sisa_akhir'],
    //                     'harga_sisa_awal' => $dbr['harga'],
    //                     'total_harga_sisa_awal' => $cek_sisa_akhir['sisa_akhir'] * $dbr['harga'],
    //                     'jml_masuk' => $jml_masuk,
    //                     'harga_masuk' => $dbr['harga'],
    //                     'total_harga_masuk' => $jml_masuk * $dbr['harga'],
    //                     'jml_keluar' => $jml_keluar,
    //                     'harga_keluar' => $dbr['harga'],
    //                     'total_harga_keluar' => $jml_keluar * $dbr['harga'],
    //                     'sisa_akhir' => $jml_masuk - $jml_keluar,
    //                     'harga_sisa_akhir' => $dbr['harga'],
    //                     'total_harga_sisa_akhir' => ($jml_masuk - $jml_keluar) * $dbr['harga']
    //                 ];
    //             }

    //             $data['grouped_laporan'] = $grouped_laporan;
    //             $data['tgl_awal_input'] = $tgl_awal_input;
    //             $data['tgl_akhir_input'] = $tgl_akhir_input;
    //             $data['kat_barang'] = $kat_barang;
    //             $data['jenis_barang'] = $dataJenis['nama_jenis'];

    //             $this->load->view('reports/laporan_bulanan', $data);
    //             echo json_encode(['status' => true]);
    //         } else {

    //             $data_barang = $this->Report_model->data_barangNonJenis($kat_barang);
    //             $grouped_laporan = [];

    //             foreach ($data_barang as $dbr) {
    //                 $kode_barang = $dbr['kode_barang'];
    //                 $no_batch = $dbr['no_batch'];

    //                 // Cek sisa akhir tanggal sebelumnya
    //                 $cek_sisa_akhir = $this->Report_model_eksekusi->cek_sisa_akhir_tanggal_sebelumnya($kode_barang, $no_batch, $tgl_awal_input, $tgl_awal_output, $tgl_akhir_output);

    //                 // Cek sisa awal periode laporan
    //                 $sisa_awal = $this->Report_model_eksekusi->cek_sisa_awal($kode_barang, $no_batch, $tgl_awal_input);

    //                 // Cek barang masuk dalam periode laporan
    //                 $barang_masuk = $this->Report_model_eksekusi->cek_barang_masuk($kode_barang, $no_batch, $tgl_awal_input, $tgl_akhir_input);

    //                 // Cek barang keluar dalam periode laporan
    //                 $barang_keluar = $this->Report_model_eksekusi->cek_data_keluar($kode_barang, $no_batch, $tgl_awal_input, $tgl_akhir_input);

    //                 $total_masuk_awal = isset($sisa_awal['total_masuk']) ? $sisa_awal['total_masuk'] : 0;
    //                 $total_keluar_awal = isset($sisa_awal['total_keluar']) ? $sisa_awal['total_keluar'] : 0;
    //                 $stok_awal = $total_masuk_awal - $total_keluar_awal;

    //                 $barang_masuk = array_map(function ($item) {
    //                     return ['jml_pengadaan' => $item['jml_pengadaan'] ?? 0];
    //                 }, $barang_masuk);
    //                 $jml_masuk = array_sum(array_column($barang_masuk, 'jml_pengadaan'));

    //                 $barang_keluar = array_map(function ($item) {
    //                     return ['jml_keluar' => $item['jml_keluar'] ?? 0];
    //                 }, $barang_keluar);
    //                 $jml_keluar = array_sum(array_column($barang_keluar, 'jml_keluar'));

    //                 // var_dump($jml_masuk);
    //                 // var_dump($jml_keluar);
    //                 if ($jml_masuk == 0) {
    //                     $jml_masuk += $cek_sisa_akhir['sisa_akhir'];
    //                 }

    //                 $grouped_laporan[] = [
    //                     'kode_barang' => $kode_barang,
    //                     'nama_barang' => $dbr['nama_barang'],
    //                     'satuan' => $dbr['satuan'],
    //                     'sisa_awal' => $cek_sisa_akhir['sisa_akhir'],
    //                     'harga_sisa_awal' => $dbr['harga'],
    //                     'total_harga_sisa_awal' => $cek_sisa_akhir['sisa_akhir'] * $dbr['harga'],
    //                     'jml_masuk' => $jml_masuk,
    //                     'harga_masuk' => $dbr['harga'],
    //                     'total_harga_masuk' => $jml_masuk * $dbr['harga'],
    //                     'jml_keluar' => $jml_keluar,
    //                     'harga_keluar' => $dbr['harga'],
    //                     'total_harga_keluar' => $jml_keluar * $dbr['harga'],
    //                     'sisa_akhir' => $jml_masuk - $jml_keluar,
    //                     'harga_sisa_akhir' => $dbr['harga'],
    //                     'total_harga_sisa_akhir' => ($jml_masuk - $jml_keluar) * $dbr['harga']
    //                 ];
    //             }

    //             $data['grouped_laporan'] = $grouped_laporan;
    //             $data['tgl_awal_input'] = $tgl_awal_input;
    //             $data['tgl_akhir_input'] = $tgl_akhir_input;
    //             $data['kat_barang'] = $kat_barang;
    //             $data['jenis_barang'] = 'Semua Jenis';
    //             $this->load->view('reports/laporan_bulanan', $data);
    //             echo json_encode(['status' => true]);
    //         }
    //     } catch (Exception $e) {
    //         $data['error_message'] = "Terjadi kesalahan database: " . $e->getMessage();
    //         $this->load->view('reports/laporan_bulanan', $data);
    //         echo json_encode(['status' => false]);
    //     }
    // }

    public function cetak_laporan()
    {
        try {
            $tgl_awal_input = $this->input->post('tgl_awal', true);
            $tgl_akhir_input = $this->input->post('tgl_akhir', true);
            $kat_barang = $this->input->post('kat_barang', true);
            $jenis_barang = $this->input->post('jenis_barang', true);
            $debug = $this->input->get('debug') === '1';

            if (empty($tgl_awal_input) || empty($tgl_akhir_input) || empty($kat_barang)) {
                $this->session->set_flashdata('error', 'Pilih tanggal atau kategori barang terlebih dahulu!');
                return redirect('laporan/laporan_bulanan');
            }

            // Hitung periode bulan sebelumnya dari tgl_awal_input (full month)
            $awalInput = new DateTime($tgl_awal_input);
            $prevStart = (clone $awalInput)->modify('first day of last month')->format('Y-m-d'); // contoh: 2025-08-01
            $prevEnd   = (clone $awalInput)->modify('last day of last month')->format('Y-m-d');  // contoh: 2025-08-31

            if (!empty($jenis_barang)) {
                $data_barang = $this->Report_model->data_barang($kat_barang, $jenis_barang);
                $dataJenis = $this->Report_model->getDataJenis($jenis_barang);
            } else {
                $data_barang = $this->Report_model->data_barangNonJenis($kat_barang);
            }

            $grouped_laporan = [];
            foreach ($data_barang as $dbr) {
                // $kode_barang = $dbr['kode_barang'];
                // $no_batch    = $dbr['no_batch'];

                // // 1) Sisa akhir bulan sebelumnya (jadi sisa_awal periode ini)
                // $sisa_awal = $this->Report_model_eksekusi
                //     ->sisa_akhir_bulan_sebelumnya($kode_barang, $no_batch, $tgl_awal_input);

                // // 2) Masuk & Keluar periode laporan, semuanya dari tbl_trans_barang
                // $jml_masuk  = $this->Report_model_eksekusi
                //     ->sum_masuk_trans($kode_barang, $no_batch, $tgl_awal_input, $tgl_akhir_input);

                // $jml_keluar = $this->Report_model_eksekusi
                //     ->sum_keluar_trans($kode_barang, $no_batch, $tgl_awal_input, $tgl_akhir_input);

                // $jml_retur = $this->Report_model_eksekusi
                //     ->sum_retur_trans($kode_barang, $no_batch, $tgl_awal_input, $tgl_akhir_input);

                // if ((int)$sisa_awal === 0 && (int)$jml_masuk > 0) {
                //     $sisa_awal_eff = (int)$jml_masuk;  // stok awal diambil dari masuk bulan ini
                //     $jml_masuk_eff = 0;                // supaya tidak double-count
                // } else {
                //     $sisa_awal_eff = (int)$sisa_awal;
                //     $jml_masuk_eff = (int)$jml_masuk;
                // }


                // // 3) Hitung sisa akhir periode
                // $sisa_sebelum_retur = $sisa_awal_eff + $jml_masuk_eff - (int)$jml_keluar - (int)$jml_retur;
                // $sisa_akhir = $sisa_awal_eff + $jml_masuk_eff + (int)$jml_retur - (int)$jml_keluar;

                // $grouped_laporan[] = [
                //     'kode_barang'             => $kode_barang,
                //     'nama_barang'             => $dbr['nama_barang'],
                //     'satuan'                  => $dbr['satuan'],

                //     'sisa_awal'               => $sisa_awal,
                //     'harga_sisa_awal'         => $dbr['harga'],
                //     'total_harga_sisa_awal'   => $sisa_awal * $dbr['harga'],

                //     'jml_masuk'               => $jml_masuk,
                //     'harga_masuk'             => $dbr['harga'],
                //     'total_harga_masuk'       => $jml_masuk * $dbr['harga'],

                //     'jml_keluar_bef_retur'    => $sisa_sebelum_retur,
                //     'harga__bef_retur'        => $dbr['harga'],
                //     'total_harga_bef_retur'   => $sisa_sebelum_retur * $dbr['harga'],

                //     'jml_retur'               => $jml_retur,
                //     'harga_retur'             => $dbr['harga'],
                //     'total_harga_retur'       => $jml_retur * $dbr['harga'],

                //     'jml_keluar'              => (int)$jml_keluar,
                //     'harga_keluar'            => $dbr['harga'],
                //     'total_harga_keluar'      => (int)$jml_keluar * $dbr['harga'],

                //     'sisa_akhir'              => $sisa_akhir,
                //     'harga_sisa_akhir'        => $dbr['harga'],
                //     'total_harga_sisa_akhir'  => $sisa_akhir * $dbr['harga'],
                //     'periode_prev'            => [$prevStart, $prevEnd],
                // ];

                $kode_barang = $dbr['kode_barang'];
                $no_batch    = $dbr['no_batch'];

                /** 1) Sisa awal bulan lalu (apa adanya) **/
                $sisa_awal = $this->Report_model_eksekusi
                    ->sisa_akhir_bulan_sebelumnya($kode_barang, $no_batch, $tgl_awal_input);

                /** 2) Masuk non-retur & Retur (retur hanya utk netting & display) **/
                $jml_masuk_non_retur = $this->Report_model_eksekusi
                    ->sum_masuk_trans($kode_barang, $no_batch, $tgl_awal_input, $tgl_akhir_input);

                $jml_retur_in = $this->Report_model_eksekusi
                    ->sum_retur_trans($kode_barang, $no_batch, $tgl_awal_input, $tgl_akhir_input);

                /** 3) Total keluar periode **/
                $keluar_total = $this->Report_model_eksekusi
                    ->sum_keluar_trans($kode_barang, $no_batch, $tgl_awal_input, $tgl_akhir_input);

                /** 4) Keluar BERSIH = Keluar Total - Jumlah Retur (tidak boleh negatif) **/
                $jml_keluar_bersih = max(0, (int)$keluar_total - (int)$jml_retur_in);

                /** 5) Sisa akhir = Sisa Awal + Masuk - Keluar Bersih **/
                $sisa_akhir = (int)$sisa_awal + (int)$jml_masuk_non_retur - (int)$jml_keluar_bersih;

                $sisa_akhir_plus_retur = (int)$sisa_awal + (int)$jml_masuk_non_retur + (int)$jml_retur_in - (int)$keluar_total;

                $sisa_awal_bersih = (int)$sisa_awal + (int)$jml_masuk_non_retur - (int)$jml_keluar_bersih;


                /** 6) Harga satuan dari $dbr **/
                $harga = (float)$dbr['harga'];

                /** 7) Totals (Qty × Harga) **/
                $total_sisa_awal   = $sisa_awal           * $harga;
                $total_masuk       = $jml_masuk_non_retur * $harga;
                $total_keluar_bers = $jml_keluar_bersih   * $harga;
                $total_retur       = $jml_retur_in        * $harga;
                $total_sisa_akhir  = $sisa_akhir          * $harga;
                $total_sisa_akhir_plus_retur = $sisa_akhir_plus_retur * $harga;

                /** 8) Push ke array view **/
                $grouped_laporan[] = [
                    'kode_barang'   => $kode_barang,
                    'nama_barang'   => $dbr['nama_barang'],
                    'satuan'        => $dbr['satuan'],

                    'sisa_awal'         => $sisa_awal,
                    'harga_sisa_awal'   => $harga,
                    'total_sisa_awal'   => $total_sisa_awal,

                    'barang_masuk'      => $jml_masuk_non_retur,
                    'harga_masuk'       => $harga,
                    'total_masuk'       => $total_masuk,

                    'keluar_bersih'     => $jml_keluar_bersih,
                    'harga_keluar'      => $harga,
                    'total_keluar'      => $total_keluar_bers,

                    'jumlah_retur'      => $jml_retur_in,      // tampilkan
                    'harga_retur'       => $harga,
                    'total_retur'       => $total_retur,

                    'sisa_akhir'        => $sisa_akhir_plus_retur,
                    'harga_sisa'        => $harga,
                    'total_sisa'        => $total_sisa_akhir_plus_retur,
                ];
            }

            $data = [
                'grouped_laporan' => $grouped_laporan,
                'tgl_awal_input'  => $tgl_awal_input,
                'tgl_akhir_input' => $tgl_akhir_input,
                'kat_barang'      => $kat_barang,
                'jenis_barang'    => !empty($jenis_barang) ? $dataJenis['nama_jenis'] : 'Semua Jenis',
            ];

            $this->load->view('reports/laporan_bulanan', $data);

            // MODE 2 (AJAX / JSON): kirim JSON saja
            // echo json_encode(['status' => true, 'data' => $data]);
        } catch (Exception $e) {
            // MODE 1:
            $data['error_message'] = "Terjadi kesalahan database: " . $e->getMessage();
            $this->load->view('reports/laporan_bulanan', $data);

            // MODE 2:
            // echo json_encode(['status' => false, 'error' => $e->getMessage()]);
        }
    }


    private function format_tanggal_indonesia($tanggal)
    {
        $bulan = array(
            1 => 'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        );

        $tanggal_array = explode('-', $tanggal);

        $tahun = $tanggal_array[0];
        $bulan_ke = (int)$tanggal_array[1];
        $hari = $tanggal_array[2];

        return $hari . ' ' . $bulan[$bulan_ke] . ' ' . $tahun;
    }


    public function cetak_laporan_penerimaan()
    {
        try {
            $tgl_awal_input = $this->input->post('tgl_awal', true);
            $tgl_akhir_input = $this->input->post('tgl_akhir', true);

            if (empty($tgl_awal_input) || empty($tgl_akhir_input)) {
                $this->session->set_flashdata('error', 'Pilih tanggal laporan terlebih dahulu!');
                redirect('laporan/laporan_penerimaan');
            }

            $data_header = $this->laporan_model->get_kontrak_data_groupby($tgl_awal_input, $tgl_akhir_input);

            if (empty($data_header)) {
                $this->session->set_flashdata('error', 'Data penerimaan tidak ditemukan untuk tanggal yang dipilih!');
                redirect('laporan/laporan_penerimaan');
            }

            $no_fakturhd = '0';
            $laporan = [];
            foreach ($data_header as $dh) {
                $tgl_kontrak_awalhd = $dh['tgl_kontrak_awal'];
                $no_fakturhd = $dh['no_faktur'];
                $tgl_kontrak_akhirhd = $dh['tgl_kontrak_akhir'];
                $tgl_fakturhd = $dh['tgl_faktur'];
                $tgl_terimahd = $dh['tgl_terima'];
                $no_kontrakhd = $dh['no_kontrak'];
                $kode_anggaranhd = $dh['kode_anggaran'];
                $nama_supplierhd = $dh['nama_supplier'];

                $kontrak_awalhd = $this->format_tanggal_indonesia($tgl_kontrak_awalhd);
                $kontrak_akhirhd = $this->format_tanggal_indonesia($tgl_kontrak_akhirhd);

                $data_penerimaan = $this->laporan_model->get_kontrak_data($tgl_awal_input, $tgl_akhir_input, $no_fakturhd);

                foreach ($data_penerimaan as $dpr) {
                    $st_kontrak = $dpr['st_kontrak'];
                    $jml_kontrak = $dpr['jml_brg_kontrak'];
                    $jml_terima = $dpr['jml_brg_terima'];

                    if ($jml_kontrak == $jml_terima) {
                        $lap_st_kontrak = 'Sudah Lengkap';
                    } else {
                        $lap_st_kontrak = 'Belum Lengkap';
                    }

                    $laporan[] = [
                        'no_kontrak' => $no_kontrakhd,
                        'no_faktur' => $no_fakturhd,
                        'kode_anggaran' => $kode_anggaranhd,
                        'tgl_faktur' => $tgl_fakturhd,
                        'tgl_terima' => $tgl_terimahd,
                        'tgl_kontrak_awal' => $kontrak_awalhd,
                        'tgl_kontrak_akhir' => $kontrak_akhirhd,
                        'kode_barang' => $dpr['kode_barang'],
                        'nama_barang' => $dpr['nama_barang'],
                        'nama_supplier' => $nama_supplierhd,
                        'satuan' => $dpr['satuan'],
                        'jml_brg_kontrak' => $dpr['jml_brg_kontrak'],
                        'jml_brg_terima' => $dpr['jml_brg_terima'],
                        'harga' => $dpr['harga'],
                        'total_harga' => $dpr['harga'] * $dpr['jml_brg_kontrak'],
                        'ket' => $lap_st_kontrak
                    ];
                }
            }

            $data['laporan'] = $laporan;
            // if (!empty($data_penerimaan)) {
            //     $data['no_kontrak'] = $data_penerimaan[0]['no_kontrak'];
            //     $data['kode_anggaran'] = $data_penerimaan[0]['kode_anggaran'];
            //     $data['tgl_faktur'] = $data_penerimaan[0]['tgl_faktur']; 
            //     $data['tgl_terima'] = $data_penerimaan[0]['tgl_terima'];
            //     $data['nama_supplier'] = $data_penerimaan[0]['nama_supplier'];
            //     $data['kontrak_awal'] = $this->format_tanggal_indonesia($data_penerimaan[0]['tgl_kontrak_awal']);
            //     $data['kontrak_akhir'] = $this->format_tanggal_indonesia($data_penerimaan[0]['tgl_kontrak_akhir']);
            // }

            $this->load->view('reports/laporan_penerimaan', $data);
        } catch (Exception $e) {
            $data['error_message'] = "Terjadi kesalahan database: " . $e->getMessage();
            $this->load->view('reports/laporan_penerimaan', $data);
        }
    }

    public function cetak_laporan_penerimaan_pertanggal()
    {
        try {
            $tgl_awal_input = $this->input->post('tgl_awal', true);

            if (empty($tgl_awal_input)) {
                $this->session->set_flashdata('error', 'Pilih tanggal laporan terlebih dahulu!');
                redirect('laporan/penerimaanPertanggal');
            }

            $data_header = $this->laporan_model->get_kontrak_data_pertanggal($tgl_awal_input);

            if (empty($data_header)) {
                $this->session->set_flashdata('error', 'Data penerimaan tidak ditemukan untuk tanggal yang dipilih!');
                redirect('laporan/penerimaanPertanggal');
            }

            $no_fakturhd = '0';
            $laporan = [];
            foreach ($data_header as $dh) {
                $tgl_kontrak_awalhd = $dh['tgl_kontrak_awal'];
                $no_fakturhd = $dh['no_faktur'];
                $tgl_kontrak_akhirhd = $dh['tgl_kontrak_akhir'];
                $tgl_fakturhd = $dh['tgl_faktur'];
                $tgl_terimahd = $dh['tgl_terima'];
                $no_kontrakhd = $dh['no_kontrak'];
                $kode_anggaranhd = $dh['kode_anggaran'];
                $nama_supplierhd = $dh['nama_supplier'];

                $kontrak_awalhd = $this->format_tanggal_indonesia($tgl_kontrak_awalhd);
                $kontrak_akhirhd = $this->format_tanggal_indonesia($tgl_kontrak_akhirhd);

                $data_penerimaan = $this->laporan_model->get_detail_kontrak_data($tgl_awal_input, $no_fakturhd);

                foreach ($data_penerimaan as $dpr) {
                    $st_kontrak = $dpr['st_kontrak'];
                    $jml_kontrak = $dpr['jml_brg_kontrak'];
                    $jml_terima = $dpr['jml_brg_terima'];

                    if ($jml_kontrak == $jml_terima) {
                        $lap_st_kontrak = 'Sudah Lengkap';
                    } else {
                        $lap_st_kontrak = 'Belum Lengkap';
                    }

                    $laporan[] = [
                        'no_kontrak' => $no_kontrakhd,
                        'no_faktur' => $no_fakturhd,
                        'kode_anggaran' => $kode_anggaranhd,
                        'tgl_faktur' => $tgl_fakturhd,
                        'tgl_terima' => $tgl_terimahd,
                        'tgl_kontrak_awal' => $kontrak_awalhd,
                        'tgl_kontrak_akhir' => $kontrak_akhirhd,
                        'kode_barang' => $dpr['kode_barang'],
                        'nama_barang' => $dpr['nama_barang'],
                        'nama_supplier' => $nama_supplierhd,
                        'satuan' => $dpr['satuan'],
                        'jml_brg_kontrak' => $dpr['jml_brg_kontrak'],
                        'jml_brg_terima' => $dpr['jml_brg_terima'],
                        'harga' => $dpr['harga'],
                        'total_harga' => $dpr['harga'] * $dpr['jml_brg_kontrak'],
                        'ket' => $lap_st_kontrak
                    ];
                }
            }

            $data['laporan'] = $laporan;
            // if (!empty($data_penerimaan)) {
            //     $data['no_kontrak'] = $data_penerimaan[0]['no_kontrak'];
            //     $data['kode_anggaran'] = $data_penerimaan[0]['kode_anggaran'];
            //     $data['tgl_faktur'] = $data_penerimaan[0]['tgl_faktur']; 
            //     $data['tgl_terima'] = $data_penerimaan[0]['tgl_terima'];
            //     $data['nama_supplier'] = $data_penerimaan[0]['nama_supplier'];
            //     $data['kontrak_awal'] = $this->format_tanggal_indonesia($data_penerimaan[0]['tgl_kontrak_awal']);
            //     $data['kontrak_akhir'] = $this->format_tanggal_indonesia($data_penerimaan[0]['tgl_kontrak_akhir']);
            // }

            $this->load->view('reports/laporan_penerimaan_pertanggal', $data);
        } catch (Exception $e) {
            $data['error_message'] = "Terjadi kesalahan database: " . $e->getMessage();
            $this->load->view('reports/laporan_penerimaan_pertanggal', $data);
        }
    }

    public function getUnit()
    {
        $data = $this->Report_model->getUnitAktif();

        echo json_encode([
            'status' => true,
            'data'   => $data
        ]);
    }

    public function getLaporanPengeluaran()
    {
        $id_unit  = $this->input->post('id_unit', true);
        $tgl_awal = $this->input->post('tgl_awal', true);
        $tgl_akhir = $this->input->post('tgl_akhir', true);

        if (empty($id_unit)) {
            echo json_encode([
                'status' => false,
                'message' => 'Unit harus dipilih'
            ]);
            return;
        }

        if (empty($tgl_awal) || empty($tgl_akhir)) {
            echo json_encode([
                'status' => false,
                'message' => 'Periode tanggal harus diisi'
            ]);
            return;
        }

        if ($tgl_awal > $tgl_akhir) {
            echo json_encode([
                'status' => false,
                'message' => 'Tanggal awal tidak boleh lebih besar dari tanggal akhir'
            ]);
            return;
        }

        $data = $this->Report_model->getLaporanPengeluaran(
            $id_unit,
            $tgl_awal,
            $tgl_akhir
        );

        echo json_encode([
            'status' => true,
            'data' => $data
        ]);
    }
}
