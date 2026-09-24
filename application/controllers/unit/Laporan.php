<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Laporan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('AuthMiddleware');
        $this->load->model('Report_model');
        $this->load->model('Report_model_eksekusi');
        $this->load->model('Laporan_unit_model');
        $this->authmiddleware->check_login();
    }

    public function cetak_barang_masuk()
    {

        $tgl_awal = $this->input->post('tgl_awal', true);
        $tgl_akhir = $this->input->post('tgl_akhir', true);

        $data['barang_masuk'] = $this->Report_model->get_barang_masuk($tgl_awal, $tgl_akhir);

        $this->load->view('reports/laporan_pengadaan', $data);
    }

    public function laporanPengeluaranUnit()
    {
        $this->load->view('unit/laporan/laporan_pengeluaran_unit');
    }

    public function cetak_barang_keluar()
    {

        $tgl_awal = $this->input->post('tgl_awal', true);
        $tgl_akhir = $this->input->post('tgl_akhir', true);

        $data['barang_keluar'] = $this->Report_model->get_barang_keluar($tgl_awal, $tgl_akhir);

        $this->load->view('reports/laporan_pengeluaran', $data);
    }

    public function persediaan()
    {
        $this->load->view('unit/reports/laporan_persediaan_bulanan');
    }

    public function cetak_laporan()
    {
        try {
            $tgl_awal_input = $this->input->post('tgl_awal', true);
            $tgl_akhir_input = $this->input->post('tgl_akhir', true);

            if (empty($tgl_awal_input) && empty($tgl_akhir_input)) {
                $this->session->set_flashdata('error', 'Pilih tanggal laporan terlebih dahulu!');
                redirect('laporan/laporan_bulanan');
            }

            $tgl_awal = new DateTime($tgl_awal_input);

            if ($tgl_awal->format('d') === '01') {
                $tgl_akhir = clone $tgl_awal;
                $tgl_akhir->modify('last day of previous month');
            } else {
                $tgl_akhir = clone $tgl_awal;
                $tgl_akhir->modify('+1 month');
                $tgl_akhir->modify('last day of this month');
            }

            $tgl_awal->modify('-1 month');

            $tgl_awal_output = $tgl_awal->format('Y-m-d');
            $tgl_akhir_output = $tgl_akhir->format('Y-m-d');

            $data_barang = $this->Report_model->data_barang();
            $grouped_laporan = [];

            foreach ($data_barang as $dbr) {
                $kode_barang = $dbr['kode_barang'];
                $no_batch = $dbr['no_batch'];

                $cek_sisa_akhir = $this->Report_model_eksekusi->cek_sisa_akhir_tanggal_sebelumnya($kode_barang, $no_batch, $tgl_awal_output, $tgl_akhir_output);
                $sisa_awal = $this->Report_model_eksekusi->cek_sisa_awal($kode_barang, $no_batch, $tgl_awal_input);
                $barang_masuk = $this->Report_model_eksekusi->cek_barang_masuk($kode_barang, $no_batch, $tgl_awal_input, $tgl_akhir_input);
                $barang_keluar = $this->Report_model_eksekusi->cek_data_keluar($kode_barang, $no_batch, $tgl_awal_input, $tgl_akhir_input);

                $total_masuk_awal = isset($sisa_awal['total_masuk']) ? $sisa_awal['total_masuk'] : 0;
                $total_keluar_awal = isset($sisa_awal['total_keluar']) ? $sisa_awal['total_keluar'] : 0;
                $stok_awal = $total_masuk_awal - $total_keluar_awal;

                $barang_masuk = array_map(function ($item) {
                    return ['jml_pengadaan' => $item['jml_pengadaan'] ?? 0];
                }, $barang_masuk);
                $jml_masuk = array_sum(array_column($barang_masuk, 'jml_pengadaan'));

                $barang_keluar = array_map(function ($item) {
                    return ['jml_keluar' => $item['jml_keluar'] ?? 0];
                }, $barang_keluar);
                $jml_keluar = array_sum(array_column($barang_keluar, 'jml_keluar'));

                $stok_akhir = $cek_sisa_akhir['sisa_akhir'];

                if ($jml_masuk == 0) {
                    $jml_masuk += $stok_akhir;
                }
                $grouped_laporan[] = [
                    'kode_barang' => $kode_barang,
                    'nama_barang' => $dbr['nama_barang'],
                    'satuan' => $dbr['satuan'],
                    'sisa_awal' => $stok_akhir,
                    'harga_sisa_awal' => $dbr['harga'],
                    'total_harga_sisa_awal' => $stok_akhir * $dbr['harga'],
                    'jml_masuk' => $jml_masuk,
                    'harga_masuk' => $dbr['harga'],
                    'total_harga_masuk' => $jml_masuk * $dbr['harga'],
                    'jml_keluar' => $jml_keluar,
                    'harga_keluar' => $dbr['harga'],
                    'total_harga_keluar' => $jml_keluar * $dbr['harga'],
                    'sisa_akhir' => $jml_masuk - $jml_keluar,
                    'harga_sisa_akhir' => $dbr['harga'],
                    'total_harga_sisa_akhir' => ($jml_masuk - $jml_keluar) * $dbr['harga']
                ];
            }

            $data['grouped_laporan'] = $grouped_laporan;
            $data['tgl_awal_input'] = $tgl_awal_input;
            $data['tgl_akhir_input'] = $tgl_akhir_input;
            $this->load->view('reports/laporan_bulanan', $data);
        } catch (Exception $e) {
            $data['error_message'] = "Terjadi kesalahan database: " . $e->getMessage();
            $this->load->view('reports/laporan_bulanan', $data);
        }
    }

    public function laporan_persediaan()
    {
        $tgl_awal  = $this->input->post('tgl_awal');
        $tgl_akhir = $this->input->post('tgl_akhir');
        // opsional: ambil id_unit jika nanti ditambahkan ke form
        $id_unit   = $this->session->userdata('id_unit') ?: null;

        if (!$tgl_awal || !$tgl_akhir) {
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['data' => [], 'error' => 'Tanggal wajib diisi']));
        }

        $data = $this->Laporan_unit_model->stok_periode($tgl_awal, $tgl_akhir, $id_unit);

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['data' => $data]));
    }


    public function cetak_laporan_persediaan()
    {
        try {
            $tgl_awal_input = $this->input->post('tgl_awal', true);
            $tgl_akhir_input = $this->input->post('tgl_akhir', true);
            $id_user = $this->session->userdata('id_user');

            if (empty($tgl_awal_input) && empty($tgl_akhir_input)) {
                $this->session->set_flashdata('error', 'Pilih tanggal laporan terlebih dahulu!');
                redirect('unit/laporan/persediaan');
            }

            $tgl_awal = new DateTime($tgl_awal_input);

            if ($tgl_awal->format('d') === '01') {
                $tgl_akhir = clone $tgl_awal;
                $tgl_akhir->modify('last day of previous month');
            } else {
                $tgl_akhir = clone $tgl_awal;
                $tgl_akhir->modify('+1 month');
                $tgl_akhir->modify('last day of this month');
            }

            $tgl_awal->modify('-1 month');

            $tgl_awal_output = $tgl_awal->format('Y-m-d');
            $tgl_akhir_output = $tgl_akhir->format('Y-m-d');

            $data_barang = $this->Laporan_unit_model->get_barang_unit($id_user);
            $grouped_laporan = [];
            $unit_asal = !empty($data_barang) ? $data_barang[0]['unit_asal'] : '';
            $nama_pegawai = !empty($data_barang) ? $data_barang[0]['nama_pegawai'] : '';

            foreach ($data_barang as $dbr) {
                $kode_barang = $dbr['kode_barang'];

                $penerimaan_barang = $this->Laporan_unit_model->cek_sisa_akhir_tanggal_sebelumnya($kode_barang, $id_user, $tgl_awal_input, $tgl_awal_output, $tgl_akhir_output);
                // $query_str = $this->db->last_query();
                // echo '<pre>' . htmlspecialchars($query_str) . '</pre>';
                $cek_sisa_awal = $this->Laporan_unit_model->get_total_masuk_keluar($kode_barang, $id_user, $tgl_awal_input);
                // $query_str = $this->db->last_query();
                // echo '<pre>' . htmlspecialchars($query_str) . '</pre>';
                $barang_masuk = $this->Laporan_unit_model->get_detail_penerimaan($kode_barang, $id_user, $tgl_awal_input, $tgl_akhir_input);
                // $query_str = $this->db->last_query();
                // echo '<pre>' . htmlspecialchars($query_str) . '</pre>';
                $barang_keluar = $this->Laporan_unit_model->get_detail_pengeluaran($kode_barang, $id_user, $tgl_awal_input, $tgl_akhir_input);
                // $query_str = $this->db->last_query();
                // echo '<pre>' . htmlspecialchars($query_str) . '</pre>';
                if ($penerimaan_barang === false || empty($penerimaan_barang)) {
                    $this->session->set_flashdata('error', 'Data penerimaan barang tidak ditemukan untuk kode barang ' . $kode_barang);
                    redirect('unit/laporan/persediaan');
                }
                if ($cek_sisa_awal === false || empty($cek_sisa_awal)) {
                    $this->session->set_flashdata('error', 'Data sisa awal tidak ditemukan untuk kode barang ' . $kode_barang);
                    redirect('unit/laporan/persediaan');
                }
                if ($barang_masuk === false || empty($barang_masuk)) {
                    $this->session->set_flashdata('error', 'Data barang masuk tidak ditemukan untuk kode barang ' . $kode_barang);
                    redirect('unit/laporan/persediaan');
                }
                if ($barang_keluar === false || empty($barang_keluar)) {
                    $this->session->set_flashdata('error', 'Data barang keluar tidak ditemukan untuk kode barang ' . $kode_barang);
                    redirect('unit/laporan/persediaan');
                }

                $total_masuk_awal = isset($cek_sisa_awal['total_masuk']) ? $cek_sisa_awal['total_masuk'] : 0;
                $total_keluar_awal = isset($cek_sisa_awal['total_keluar']) ? $cek_sisa_awal['total_keluar'] : 0;
                $stok_awal = $total_masuk_awal - $total_keluar_awal;

                $barang_masuk = array_map(function ($item) {
                    return ['jml_masuk' => $item['jml_masuk'] ?? 0];
                }, $barang_masuk);
                $jml_masuk = array_sum(array_column($barang_masuk, 'jml_masuk'));

                $barang_keluar = array_map(function ($item) {
                    return ['jml_pengeluaran' => $item['jml_pengeluaran'] ?? 0];
                }, $barang_keluar);
                $jml_keluar = array_sum(array_column($barang_keluar, 'jml_pengeluaran'));

                $stok_akhir = $penerimaan_barang['sisa_akhir'];

                if ($jml_masuk == 0) {
                    $jml_masuk += $stok_akhir;
                }
                $grouped_laporan[] = [
                    'kode_barang' => $kode_barang,
                    'nama_barang' => $dbr['nama_barang'],
                    'satuan' => $dbr['satuan'],
                    'sisa_awal' => $stok_akhir,
                    'jml_masuk' => $jml_masuk,
                    'jml_keluar' => $jml_keluar,
                    'sisa_akhir' => $jml_masuk - $jml_keluar
                ];
            }

            $data['unit_asal'] = $unit_asal;
            $data['nama_pegawai'] = $nama_pegawai;
            $data['grouped_laporan'] = $grouped_laporan;
            $data['tgl_awal_input'] = $tgl_awal_input;
            $data['tgl_akhir_input'] = $tgl_akhir_input;
            $this->load->view('reports/laporan_persediaan_bulanan', $data);
        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'Tidak ada data!');
            redirect('unit/laporan/persediaan');
        }
    }

    public function getLaporanPengeluaran()
    {
        $id_unit  = $this->session->userdata('id_unit');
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
