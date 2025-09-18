<?php
defined('BASEPATH') or exit('No direct script access allowed');

include_once APPPATH . '/libraries/phpjasperxml/PHPJasperXML.inc.php';

class Cetak extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->library('AuthMiddleware');
        $this->load->model('Cetakan_model');
        $this->authmiddleware->check_login();
    }

    public function cetak_amprah_permintaan($id_permintaan = null, $id_unit = null)
    {
        $path = "report/cetak_amprah_permintaan.jrxml";
        $status_permintaan = $this->Cetakan_model->get_permintaan_by_id($id_permintaan, $id_unit);
        $id_instalasi = $this->session->userdata('id_instalasi');
        if (empty($id_instalasi)) {
            $kepalaUnit = $this->Cetakan_model->getKepalaUnit($id_unit);
        } else {
            $kepalaUnit = $this->Cetakan_model->getKepalaUnitbyInstalasi($id_instalasi);
        }
        $header_tolak = null;
        $alasan_tolak = null;
        if ($status_permintaan['stat_permintaan'] == 3) {
            $status = "Belum Verifikasi Kepala Instalasi / Unit";
        } else if ($status_permintaan['stat_permintaan'] == 2) {
            $status = "Di Tolak Gudang Rumah Tangga";
            $header_tolak = "Alasan Tolak";
            $alasan_tolak = $status_permintaan['alsn_tolak'];
        } else if ($status_permintaan['stat_permintaan'] == 1) {
            $status = "Sudah Proses Gudang Rumah Tangga";
        } else if ($status_permintaan['stat_permintaan'] == 4) {
            $status = "Sudah Proses Gudang Rumah Tangga";
        } else if ($status_permintaan['stat_permintaan'] == 0) {
            $status = "Sudah Verifikasi Kepala Instalasi / Unit";
        } else {
            $status = "";
        }
        //echo $path;
        //echo htmlspecialchars($path);    
        $this->load->helper('url');
        $base_url = base_url();
        $xml =  simplexml_load_file($path);
        //var_dump($xml);
        $PHPJasperXML = new PHPJasperXML();
        // $PHPJasperXML->debugsql = true;
        $PHPJasperXML->arrayParameter = array(
            "id_permintaan" => $id_permintaan,
            "id_unit" => $id_unit,
            "status" => $status,
            "header_tolak" => $header_tolak,
            "alasan_tolak" => $alasan_tolak,
            "kepala_unit" => $kepalaUnit['nama_pegawai'],
            "BASE_URL" => $base_url
        );
        $PHPJasperXML->xml_dismantle($xml);
        $PHPJasperXML->transferDBtoArray($this->db->hostname, $this->db->username, $this->db->password, $this->db->database);
        $PHPJasperXML->outpage("I");    //page output method I:standard output  D:Download file
    }

    public function cetak_amprah_penerimaan($id_permintaan = null, $id_unit = null, $tgl_pengeluaran = null)
    {
        $path = "report/cetak_bukti_penerimaan_unit_OKE_riwayat.jrxml";
        $asmenGudang = $this->Cetakan_model->get_asisten_manajer();
        $namaAsmen = $asmenGudang->nama_pegawai;
        $nip = $asmenGudang->nip;

        $nama_pegawai = "-";
        $nip = "-";

        if (!empty($asmenGudang) && is_array($asmenGudang)) {
            $asmen = $asmenGudang[0];

            $nama_pegawai = $asmen->nama_pegawai ?? "-";
            $nip = $asmen->nip ?? "-";

            if (empty($nip)) {
                $nip = "-";
            }
        }
        $status_permintaan = $this->Cetakan_model->get_permintaan_by_id($id_permintaan, $id_unit);
        $id_instalasi = $this->session->userdata('id_instalasi');
        if (empty($id_instalasi)) {
            $kepalaUnit = $this->Cetakan_model->getKepalaUnit($id_unit);
        } else {
            $kepalaUnit = $this->Cetakan_model->getKepalaUnitbyInstalasi($id_instalasi);
        }
        $header_tolak = null;
        $alasan_tolak = null;
        if ($status_permintaan['stat_permintaan'] == 3) {
            $status = "Belum Verifikasi Kepala Instalasi / Unit";
        } else if ($status_permintaan['stat_permintaan'] == 2) {
            $status = "Di Tolak Gudang Rumah Tangga";
            $header_tolak = "Alasan Tolak";
            $alasan_tolak = $status_permintaan['alsn_tolak'];
        } else if ($status_permintaan['stat_permintaan'] == 1) {
            $status = "Sudah Proses Gudang Rumah Tangga";
        } else if ($status_permintaan['stat_permintaan'] == 4) {
            $status = "Sudah Proses Gudang Rumah Tangga";
        } else if ($status_permintaan['stat_permintaan'] == 0) {
            $status = "Sudah Verifikasi Kepala Instalasi / Unit";
        } else {
            $status = "";
        }
        //echo $path;
        //echo htmlspecialchars($path);    
        $this->load->helper('url');
        $base_url = base_url();
        $xml =  simplexml_load_file($path);
        //var_dump($xml);
        $PHPJasperXML = new PHPJasperXML();
        // $PHPJasperXML->debugsql = true;
        $PHPJasperXML->arrayParameter = array(
            "id_permintaan" => $id_permintaan,
            "id_unit" => $id_unit,
            "status" => $status,
            "header_tolak" => $header_tolak,
            "alasan_tolak" => $alasan_tolak,
            "kepala_unit" => $kepalaUnit['nama_pegawai'],
            "BASE_URL" => $base_url,
            "nama_asmen" => $namaAsmen,
            "tgl_pengeluaran" => $tgl_pengeluaran,
            "nip" => $nip
        );
        $PHPJasperXML->xml_dismantle($xml);
        $PHPJasperXML->transferDBtoArray($this->db->hostname, $this->db->username, $this->db->password, $this->db->database);
        $PHPJasperXML->outpage("I");    //page output method I:standard output  D:Download file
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

    public function cetak_bukti_pengeluaran($id_unit = null, $id_pengeluaran = null, $tgl_pengeluaran = null)
    {
        $id_instalasi = $this->session->userdata('id_instalasi');
        $asmenGudang = $this->Cetakan_model->get_asisten_manajer();
        $namaAsmen = $asmenGudang->nama_pegawai;
        $nip = $asmenGudang->nip;
        if (empty($id_instalasi)) {
            $kepalaUnit = $this->Cetakan_model->getKepalaUnit($id_unit);
        } else {
            $kepalaUnit = $this->Cetakan_model->getKepalaUnitbyInstalasi($id_instalasi);
        }
        $nama_pegawai = "-";
        $nip = "-";

        if (!empty($asmenGudang) && is_array($asmenGudang)) {
            $asmen = $asmenGudang[0];

            $nama_pegawai = $asmen->nama_pegawai ?? "-";
            $nip = $asmen->nip ?? "-";

            if (empty($nip)) {
                $nip = "-";
            }
        }

        if ($tgl_pengeluaran !== null) {
            $tgl_pengeluaran = $this->format_tanggal_indonesia($tgl_pengeluaran);
        }
        $path = "report/cetak_bukti_pengeluaran.jrxml";            //echo $path;
        //echo htmlspecialchars($path);
        $this->load->helper('url');
        $base_url = base_url();
        $xml =  simplexml_load_file($path);
        //var_dump($xml);
        $PHPJasperXML = new PHPJasperXML();
        // $PHPJasperXML->debugsql = true;
        $PHPJasperXML->arrayParameter = array(
            "id_unit" => $id_unit,
            "id_pengeluaran" => $id_pengeluaran,
            "tgl_pengeluaran" => $tgl_pengeluaran,
            "BASE_URL" => $base_url,
            "kepala_unit" => $kepalaUnit['nama_pegawai'],
            "nama_asmen" => $namaAsmen,
            "nip" => $nip
        );
        $PHPJasperXML->xml_dismantle($xml);
        $PHPJasperXML->transferDBtoArray($this->db->hostname, $this->db->username, $this->db->password, $this->db->database);
        $nama_file = 'Bukti Permintaan Approve' . $id_pengeluaran . '.pdf';
        $PHPJasperXML->outpage("I", $nama_file);
        //page output method I:standard output  D:Download file
    }


    public function cetak_bukti_KonfirmasiPenerimaan($id_unit = null, $id_permintaan = null, $tgl_permintaan = null)
    {
        $id_instalasi = $this->session->userdata('id_instalasi');
        $asmenGudang = $this->Cetakan_model->get_asisten_manajer();
        $namaAsmen = $asmenGudang->nama_pegawai;
        $nip = $asmenGudang->nip;
        if (empty($id_instalasi)) {
            $kepalaUnit = $this->Cetakan_model->getKepalaUnit($id_unit);
        } else {
            $kepalaUnit = $this->Cetakan_model->getKepalaUnitbyInstalasi($id_instalasi);
        }
        $nama_pegawai = "-";
        $nip = "-";

        if (!empty($asmenGudang) && is_array($asmenGudang)) {
            $asmen = $asmenGudang[0];

            $nama_pegawai = $asmen->nama_pegawai ?? "-";
            $nip = $asmen->nip ?? "-";

            if (empty($nip)) {
                $nip = "-";
            }
        }

        if ($tgl_permintaan !== null) {
            $tgl_permintaan = $this->format_tanggal_indonesia($tgl_permintaan);
        }
        $path = "report/cetak_bukti_penerimaan_unit_OKE.jrxml";
        //echo $path;
        //echo htmlspecialchars($path);
        $this->load->helper('url');
        $base_url = base_url();
        $xml =  simplexml_load_file($path);
        //var_dump($xml);
        $PHPJasperXML = new PHPJasperXML();
        // $PHPJasperXML->debugsql = true;
        $PHPJasperXML->arrayParameter = array(
            "id_unit" => $id_unit,
            "id_permintaan" => $id_permintaan,
            "tgl_permintaan" => $tgl_permintaan,
            "BASE_URL" => $base_url,
            "kepala_unit" => $kepalaUnit['nama_pegawai'],
            "nama_asmen" => $namaAsmen,
            "nip" => $nip
        );
        $PHPJasperXML->xml_dismantle($xml);
        $PHPJasperXML->transferDBtoArray($this->db->hostname, $this->db->username, $this->db->password, $this->db->database);
        $nama_file = 'Bukti Permintaan Approve' . $id_permintaan . '.pdf';
        $PHPJasperXML->outpage("I", $nama_file);
        //page output method I:standard output  D:Download file
    }

    // public function cetak_bukti_pengeluaran1($set = null, $id_unit = null, $id_permintaan = null, $tgl_permintaan = null)
    // {
    //     // ----- Ambil pejabat (aman untuk array/object) -----
    //     $asmenGudang = $this->Cetakan_model->get_asisten_manajer();
    //     $namaAsmen = '-';
    //     $nipAsmen = '-';
    //     if ($asmenGudang) {
    //         if (is_array($asmenGudang)) {
    //             $as = (object)$asmenGudang[0];
    //         } else {
    //             $as = (object)$asmenGudang;
    //         }
    //         $namaAsmen = $as->nama_pegawai ?? '-';
    //         $nipAsmen  = $as->nip ?? '-';
    //     }

    //     $id_instalasi = $this->session->userdata('id_instalasi');
    //     $kep = empty($id_instalasi)
    //         ? $this->Cetakan_model->getKepalaUnit($id_unit)
    //         : $this->Cetakan_model->getKepalaUnitbyInstalasi($id_instalasi);
    //     $kepalaNama = is_array($kep) ? ($kep['nama_pegawai'] ?? '-') : (is_object($kep) ? ($kep->nama_pegawai ?? '-') : '-');

    //     // ====== KUNCI: pisahkan RAW date vs LABEL ======
    //     $tgl_raw   = $tgl_permintaan; // pakai apa adanya (YYYY-MM-DD) untuk WHERE
    //     $tgl_label = $tgl_permintaan ? $this->format_tanggal_indonesia($tgl_permintaan) : '';

    //     // Tentukan file
    //     $relPath = ($set == 1)
    //         ? 'report/cetak_bukti_penerimaan_unit_OKE.jrxml'
    //         : 'report/cetak_bukti_pengeluaran.jrxml';

    //     // Resolve absolute path
    //     $candidates = [FCPATH . $relPath, APPPATH . $relPath, FCPATH . ltrim($relPath, '/'), APPPATH . ltrim($relPath, '/')];
    //     $jrxml = null;
    //     foreach ($candidates as $p) {
    //         if (is_readable($p)) {
    //             $jrxml = $p;
    //             break;
    //         }
    //     }
    //     if (!$jrxml) {
    //         show_error('JRXML tidak ditemukan: ' . implode(' | ', $candidates), 500);
    //         return;
    //     }

    //     // Siapkan parameter sesuai JRXML
    //     $this->load->helper('url');
    //     $params = [
    //         'BASE_URL'    => base_url(),
    //         'kepala_unit' => $kepalaNama,
    //         'nama_asmen'  => $namaAsmen,
    //         'nip'         => $nipAsmen,
    //         'id_unit'     => $id_unit,
    //     ];

    //     if ($set == 1) {
    //         // Pastikan JRXML benar-benar pakai $P{id_permintaan} & $P{tgl_permintaan}
    //         $params['id_permintaan']        = $id_permintaan; // <- ini ID PERMINTAAN
    //         $params['tgl_permintaan']       = $tgl_raw;       // raw untuk WHERE
    //         $params['tgl_permintaan_label'] = $tgl_label;     // label untuk tampilan
    //         $nama_file = 'Bukti Permintaan Approve ' . $id_permintaan . '.pdf';
    //     } else {
    //         // Pastikan JRXML pakai $P{id_pengeluaran} & $P{tgl_pengeluaran}
    //         $params['id_pengeluaran']       = $id_permintaan; // <- pastikan arg ke-3 memang ID PENGELUARAN
    //         $params['tgl_pengeluaran']      = $tgl_raw;
    //         $params['tgl_pengeluaran_label'] = $tgl_label;
    //         $nama_file = 'Bukti Pengeluaran ' . $id_permintaan . '.pdf';
    //     }

    //     // Render
    //     $PHPJasperXML = new PHPJasperXML();
    //     $PHPJasperXML->load_xml_file($jrxml);
    //     // Aktifkan debug untuk melihat SQL final + param yang dipakai
    //     $PHPJasperXML->debugsql = true;
    //     $PHPJasperXML->arrayParameter = $params;
    //     $PHPJasperXML->transferDBtoArray($this->db->hostname, $this->db->username, $this->db->password, $this->db->database);
    //     $PHPJasperXML->outpage('I', $nama_file);
    // }
}
