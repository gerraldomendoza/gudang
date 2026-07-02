<?php
defined('BASEPATH') or exit('No direct script access allowed');

include_once APPPATH . '/libraries/phpjasperxml/PHPJasperXML.inc.php';

class Cetak_admin extends CI_Controller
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

    public function cetak_amprah_permintaan($id_permintaan = null, $id_user = null)
    {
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

        $path = "report/cetak_bukti_pengeluaran.jrxml";
        //echo $path;
        //echo htmlspecialchars($path);
        $this->load->helper('url');
        $base_url = base_url();
        $xml =  simplexml_load_file($path);
        //var_dump($xml);
        $PHPJasperXML = new PHPJasperXML();
        //$PHPJasperXML->debugsql = true;        
        $PHPJasperXML->arrayParameter = array(
            "id_permintaan" => $id_permintaan,
            "id_user" => $id_user,
            "BASE_URL" => $base_url,
            'nama_asmen' => $namaAsmen,
            'nip' => $nip
        );
        $PHPJasperXML->xml_dismantle($xml);
        $PHPJasperXML->transferDBtoArray($this->db->hostname, $this->db->username, $this->db->password, $this->db->database);
        $PHPJasperXML->outpage("D");    //page output method I:standard output  D:Download file
    }

    public function cetak_bukti_pengeluaran_admin($id_unit = null, $id_pengeluaran = null, $tgl_pengeluaran = null)
    {

        $asmenGudang = $this->Cetakan_model->get_asisten_manajer();
        $namaAsmen = $asmenGudang->nama_pegawai;
        $nip = $asmenGudang->nip;
        $nama_unit = $this->Cetakan_model->getNamaUnit($id_unit);
        $nama_unit = $nama_unit['nama_unit'] ?? '-';

        $dataUnit = $this->db
            ->where('id_unit', $id_unit)
            ->where('id_akses', '6')
            ->where('is_active', 'yes')
            ->get('tbl_user')
            ->row_array();

        if (!$dataUnit) {
            $dataUnit = $this->db
                ->where('id_unit', $id_unit)
                ->where('id_akses', '3')
                ->where('is_active', 'yes')
                ->get('tbl_user')
                ->row_array();
        }

        if (!$dataUnit) {
            $kepalaUnit = [
                'nama_pegawai' => '-',
                'nama_unit' => '-'
            ];
        } else {
            if (empty($dataUnit['id_instalasi'])) {
                $kepalaUnit = $dataUnit;
            } else {
                $kepalaUnit = $this->Cetakan_model->getKepalaUnitbyInstalasi($dataUnit['id_instalasi']);

                // fallback kalau query instalasi gagal
                if (!$kepalaUnit) {
                    $kepalaUnit = $dataUnit;
                }
            }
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

        $path = "report/cetak_bukti_pengeluaran.jrxml";
        //echo $path;
        //echo htmlspecialchars($path);
        $this->load->helper('url');
        $base_url = base_url();
        $xml =  simplexml_load_file($path);
        // var_dump($xml);
        $PHPJasperXML = new PHPJasperXML();
        // $PHPJasperXML->debugsql = true;
        $PHPJasperXML->arrayParameter = array(
            "id_unit" => $id_unit,
            "id_pengeluaran" => $id_pengeluaran,
            "tgl_pengeluaran" => $tgl_pengeluaran,
            "BASE_URL" => $base_url,
            'nama_asmen' => $namaAsmen,
            "kepala_unit" => $kepalaUnit['nama_pegawai'],
            'nip' => $nip,
            'nama_unit' => $nama_unit
        );
        $PHPJasperXML->xml_dismantle($xml);
        $PHPJasperXML->transferDBtoArray($this->db->hostname, $this->db->username, $this->db->password, $this->db->database);
        $PHPJasperXML->outpage("I");    //page output method I:standard output  D:Download file
    }

    public function cetak_faktur_penerimaan($no_faktur = null)
    {
        $dataStatusKontrak = $this->Cetakan_model->cetakan_get_kontrak_by_faktur($no_faktur);
        $st = $dataStatusKontrak->st_kontrak;
        $jbk = $dataStatusKontrak->jml_brg_kontrak;
        $jmt = $dataStatusKontrak->jml_brg_terima;

        if ($st == 2) {
            $st_kontrak = 'Belum Lengkap';
        } else if ($st == 3) {
            $st_kontrak = 'Lengkap';
        } else if ($st == 4) {
            $st_kontrak = 'Lengkap';
        } else if ($st == 5) {
            $st_kontrak = 'Lengkap';
        } else {
            $st_kontrak = 'Belum Lengkap';
        }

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

        $path = "report/cetak_faktur_penerimaan_gudang.jrxml";
        //echo $path;
        //echo htmlspecialchars($path);
        $this->load->helper('url');
        $base_url = base_url();
        $xml =  simplexml_load_file($path);
        // var_dump($xml);
        $PHPJasperXML = new PHPJasperXML();
        // $PHPJasperXML->debugsql = true;        
        $PHPJasperXML->arrayParameter = array(
            "no_faktur" => $no_faktur,
            "BASE_URL" => $base_url,
            'nama_asmen' => $namaAsmen,
            'nip' => $nip,
            'st_kontrak' => $st_kontrak
        );
        $PHPJasperXML->xml_dismantle($xml);
        $PHPJasperXML->transferDBtoArray($this->db->hostname, $this->db->username, $this->db->password, $this->db->database);
        $PHPJasperXML->outpage("I");    //page output method I:standard output  D:Download file
    }

    public function cetakFakturperBarang($id = null, $tgl_trans = null, $st = null)
    {

        if ($st == 2) {
            $st_kontrak = 'Belum Lengkap';
        } else if ($st == 3) {
            $st_kontrak = 'Lengkap';
        } else if ($st == 4) {
            $st_kontrak = 'Lengkap';
        } else if ($st == 5) {
            $st_kontrak = 'Lengkap';
        } else {
            $st_kontrak = 'Belum Lengkap';
        }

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

        $path = "report/cetak_faktur_penerimaan_gudangPerBarang.jrxml";
        // echo $path;
        // echo htmlspecialchars($path);
        $this->load->helper('url');
        $base_url = base_url();
        $xml =  simplexml_load_file($path);
        $PHPJasperXML = new PHPJasperXML();
        // $PHPJasperXML->debugsql = true;        
        $PHPJasperXML->arrayParameter = array(
            "id" => $id,
            "tgl_trans" => $tgl_trans,
            "BASE_URL" => $base_url,
            'nama_asmen' => $namaAsmen,
            'nip' => $nip,
            'st_kontrak' => $st_kontrak
        );
        $PHPJasperXML->xml_dismantle($xml);
        $PHPJasperXML->transferDBtoArray($this->db->hostname, $this->db->username, $this->db->password, $this->db->database);
        $PHPJasperXML->outpage("I");    //page output method I:standard output  D:Download file
    }

    public function cetak_acc_retur($retur_id = null, $id_unit = null)
    {
        $path = "report/cetak_bukti_acc_retur.jrxml";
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
        $id_instalasi = $this->Cetakan_model->getidInstalasi($id_unit)['instalasi'] ?? null;
        if (empty($id_instalasi)) {
            $kepalaUnit = $this->Cetakan_model->getKepalaUnit($id_unit);
        } else {
            $kepalaUnit = $this->Cetakan_model->getKepalaUnitbyInstalasi($id_instalasi);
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
            "retur_id" => $retur_id,
            "id_unit" => $id_unit,
            "kepala_unit" => $kepalaUnit['nama_pegawai'],
            "BASE_URL" => $base_url,
            "nama_asmen" => $namaAsmen,
            "nip" => $nip
        );
        $PHPJasperXML->xml_dismantle($xml);
        $PHPJasperXML->transferDBtoArray($this->db->hostname, $this->db->username, $this->db->password, $this->db->database);
        $PHPJasperXML->outpage("I");    //page output method I:standard output  D:Download file
    }
}
