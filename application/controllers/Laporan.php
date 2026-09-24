<?php
defined('BASEPATH') or exit('No direct script access allowed');

// require_once APPPATH . 'third_party/tcpdf/tcpdf.php';
include_once APPPATH . '/libraries/phpjasperxml/PHPJasperXML.inc.php';

class Laporan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('AuthMiddleware');
        $this->load->model('laporan_model');
        $this->load->model('report_model');
        $this->authmiddleware->check_login();
    }
    public function laporan_harga_barang_unit()
    {
        $data['title'] = 'Laporan Harga Barang Per Unit';
        $this->load->view('admin/laporan/laporan_harga_barang_unit', $data);
    }

    public function getUnit()
    {
        $q = $this->input->get('q');

        $this->db->select('id,nama_unit');
        $this->db->from('tbl_unit_name');

        if (!empty($q)) {
            $this->db->like('nama_unit', $q);
        }

        $this->db->order_by('nama_unit', 'ASC');

        $data = $this->db->get()->result();

        $result = [];

        foreach ($data as $row) {
            $result[] = [
                'id'   => $row->id,
                'text' => $row->nama_unit
            ];
        }

        echo json_encode([
            'results' => $result
        ]);
    }

    public function cetak_laporan_harga_barang_unit()
    {
        $tgl_awal  = $this->input->post('tgl_awal');
        $tgl_akhir = $this->input->post('tgl_akhir');
        $id_unit   = $this->input->post('id_unit');

        $data['tgl_awal']  = $tgl_awal;
        $data['tgl_akhir'] = $tgl_akhir;

        if (!empty($id_unit)) {
            $data['laporan'] = $this->laporan_model
                ->getDetailNilaiDistribusiUnit(
                    $id_unit,
                    $tgl_awal,
                    $tgl_akhir
                );

            $data['nama_unit'] = !empty($data['laporan'])
                ? $data['laporan'][0]->nama_unit
                : '';

            $this->load->view(
                'reports/cetak_laporan_harga_barang_unit',
                $data
            );
        } else {

            $data['laporan'] = $this->laporan_model
                ->getNilaiDistribusiPerUnit(
                    $tgl_awal,
                    $tgl_akhir
                );

            $this->load->view(
                'reports/cetak_laporan_harga_barang',
                $data
            );
        }
    }

    public function pengadaan()
    {
        $data['pengadaan_report'] = $this->report_model->pengadaan_report();
        $this->load->view('admin/laporan/pengadaan_form', $data);
    }

    public function pengeluaran()
    {
        $data['pengeluaran_report'] = $this->report_model->pengeluaran_report();
        $this->load->view('admin/laporan/pengeluaran_form', $data);
    }

    public function penerimaan()
    {
        $this->load->view('admin/laporan/laporan_penerimaan');
    }

    public function laporan_pengeluaran_unit()
    {
        $this->load->view('admin/laporan/laporan_pengeluaran_unit');
    }

    public function penerimaanPertanggal()
    {
        $this->load->view('admin/laporan/laporan_penerimaan_pertanggal');
    }

    public function laporan_bulanan()
    {
        $data['laporan'] = $this->report_model->report_stok();
        $this->load->view('admin/laporan/laporan_bulanan', $data);
    }


    public function laporan_stok()
    {
        $data['title'] = 'Laporan Stok per Unit';
        $data['unit_names'] = $this->laporan_model->getUnitNames();
        $this->load->view('admin/laporan/laporan_stok', $data);
    }

    public function getDataStokUnit()
    {
        $data = $this->laporan_model->getLaporanStok();
        echo json_encode(['data' => $data]);
    }

    public function laporan_pengadaan_perbulan()
    {
        $base_url = base_url();
        $this->load->helper('url');
        $tgl_awal = $this->input->post('tgl_awal', true);
        $tgl_akhir = $this->input->post('tgl_akhir', true);


        $path = "report/Laporan_pengadaan_perbulan.jrxml";
        //echo $path;
        //echo htmlspecialchars($path);
        $xml =  simplexml_load_file($path);
        //var_dump($xml);
        $PHPJasperXML = new PHPJasperXML();
        //$PHPJasperXML->debugsql = true;        
        $PHPJasperXML->arrayParameter = array(
            "tgl_awal" => $tgl_awal,
            "tgl_akhir" => $tgl_akhir,
            "BASE_URL" => $base_url
        );
        $PHPJasperXML->xml_dismantle($xml);
        $PHPJasperXML->transferDBtoArray($this->db->hostname, $this->db->username, $this->db->password, $this->db->database);
        $PHPJasperXML->outpage("I");    //page output method I:standard output  D:Download file
    }


    public function cetak_laporan_pengadaan_perbulan()
    {
        // Load TCPDF library
        require_once APPPATH . 'third_party/tcpdf/tcpdf.php';

        // Create new PDF document
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

        // Set document information
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('Your Name');
        $pdf->SetTitle('Laporan Pengadaan Barang');
        $pdf->SetSubject('Laporan Pengadaan Barang menggunakan TCPDF');
        $pdf->SetKeywords('TCPDF, PDF, laporan, pengadaan, barang');

        // Add a page
        $pdf->AddPage();

        // Set some content to display
        $pdf->SetFont('helvetica', '', 12);

        // Retrieve data pengadaan barang dari database
        $data_pengadaan = $this->laporan_model->get_laporan_pengadaan_barang();

        // Add data to PDF
        $html = '<h1>Laporan Pengadaan Barang</h1>';
        $html .= '<div class="table-responsive">
                    <table class="table table-bordered">';
        $html .= '<thead>
        <tr>
            <th scope="col">No</th>
            <th scope="col">Tanggal Pengadaan</th>
            <th scope="col">No Batch</th>
            <th scope="col">Kode Barang</th>
            <th scope="col">Nama Barang</th>
            <th scope="col">Jumlah Pengadaan</th>
            <th scope="col">Harga Barang Satuan</th>
        </tr>
    </thead><tbody>';
        $no = 1;
        foreach ($data_pengadaan as $row) {
            $html .= '<tr>';
            $html .= '<td>' . $no . '</td>';
            $html .= '<td>' . $row['tgl_pengadaan'] . '</td>';
            $html .= '<td>' . $row['no_batch'] . '</td>';
            $html .= '<td>' . $row['kode_barang'] . '</td>';
            $html .= '<td>' . $row['nama_barang'] . '</td>';
            $html .= '<td>' . $row['stok_batch'] . '</td>';
            $html .= '<td>' . $row['harga'] . '</td>';
            $html .= '</tr>';
            $no++;
        }

        $html .= '</tbody></table>
        </div>';

        $pdf->writeHTML($html, true, false, true, false, '');

        $pdf->Output('laporan_pengadaan_barang.pdf', 'I');
    }
}
