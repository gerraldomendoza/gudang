<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporan_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function getNilaiDistribusiPerUnit($tgl_awal, $tgl_akhir)
    {
        $sql = "
                SELECT
                    u.id,
                    u.nama_unit,
                    SUM(dp.jumlah_pengeluaran * dp.harga) AS total_nilai

                FROM tbl_pengeluaran p

                JOIN tbl_detail_pengeluaran dp
                    ON dp.id_pengeluaran = p.id_pengeluaran

                JOIN tbl_unit_name u
                    ON u.id = p.id_unit

                WHERE p.tgl_pengeluaran BETWEEN ? AND ?

                GROUP BY
                    u.id,
                    u.nama_unit

                ORDER BY
                    u.nama_unit ASC
            ";

        return $this->db->query($sql, [$tgl_awal, $tgl_akhir])->result();
    }

    public function getDetailNilaiDistribusiUnit($id_unit, $tgl_awal, $tgl_akhir)
    {
        $sql = "
                SELECT
                    u.nama_unit,

                    b.kode_barang,
                    b.nama_barang,

                    SUM(dp.jumlah_pengeluaran) AS qty,

                    AVG(dp.harga) AS harga_rata,

                    SUM(dp.jumlah_pengeluaran * dp.harga) AS nilai

                FROM tbl_pengeluaran p

                JOIN tbl_detail_pengeluaran dp
                    ON dp.id_pengeluaran = p.id_pengeluaran

                JOIN tbl_barang b
                    ON b.kode_barang = dp.kode_barang

                JOIN tbl_unit_name u
                    ON u.id = p.id_unit

                WHERE p.id_unit = ?
                AND p.tgl_pengeluaran BETWEEN ? AND ?

                GROUP BY
                    b.kode_barang,
                    b.nama_barang,
                    u.nama_unit

                ORDER BY
                    b.nama_barang ASC
            ";

        return $this->db->query(
            $sql,
            [$id_unit, $tgl_awal, $tgl_akhir]
        )->result();
    }

    public function get_pengadaan_report($tgl_awal, $tgl_akhir)
    {
        $this->db->select('
            tbl_detail_pengadaan.kode_barang,
            tbl_barang.nama_barang,
            tbl_barang.satuan,
            tbl_detail_pengadaan.jml_pengadaan,
            tbl_batch.stok_batch,
            tbl_pengadaan.tgl_pengadaan,
            tbl_detail_pengadaan.harga,
            tbl_detail_pengadaan.no_batch,
            (tbl_detail_pengadaan.jml_pengadaan - tbl_batch.stok_batch) AS jml_pengeluaran,
            (tbl_batch.stok_batch * tbl_detail_pengadaan.harga) AS total_harga
        ');

        $this->db->from('tbl_batch');
        $this->db->join('tbl_barang', 'tbl_batch.kode_barang = tbl_barang.kode_barang');
        $this->db->join('tbl_detail_pengadaan', 'tbl_detail_pengadaan.kode_barang = tbl_batch.kode_barang');
        $this->db->join('tbl_pengadaan', 'tbl_pengadaan.id_pengadaan = tbl_batch.id_pengadaan AND tbl_detail_pengadaan.id_pengadaan = tbl_pengadaan.id_pengadaan');

        $this->db->where('tbl_pengadaan.tgl_pengadaan >=', $tgl_awal);
        $this->db->where('tbl_pengadaan.tgl_pengadaan <=', $tgl_akhir);

        $this->db->group_by('tbl_detail_pengadaan.kode_barang, tbl_pengadaan.tgl_pengadaan, tbl_detail_pengadaan.no_batch');

        $query = $this->db->get();
        return $query->result();
    }

    public function get_kontrak_data($tgl_awal, $tgl_akhir, $no_fakturhd)
    {
        $this->db->select('
            tbl_kontrak.no_kontrak,
            tbl_kontrak.no_faktur,
            tbl_kontrak.tgl_faktur,
            tbl_kontrak.tgl_terima,
            tbl_kontrak.tgl_kontrak_awal,
            tbl_kontrak.tgl_kontrak_akhir,
            tbl_kontrak.kode_anggaran,
            tbl_supplier.nama_supplier,
            tbl_detail_kontrak.kode_barang,
            tbl_barang.nama_barang,
            tbl_barang.satuan,
            tbl_barang.jenis_barang,
            tbl_barang.kategori_barang,
            tbl_detail_kontrak.jml_brg_kontrak,
            tbl_detail_kontrak.jml_brg_terima,
            tbl_detail_kontrak.harga,
            tbl_kontrak.st_kontrak
        ');
        $this->db->from('tbl_kontrak');
        $this->db->join('tbl_detail_kontrak', 'tbl_kontrak.no_kontrak = tbl_detail_kontrak.no_kontrak AND tbl_kontrak.no_faktur = tbl_detail_kontrak.no_faktur');
        $this->db->join('tbl_barang', 'tbl_detail_kontrak.kode_barang = tbl_barang.kode_barang');
        $this->db->join('tbl_supplier', 'tbl_kontrak.id_supplier = tbl_supplier.id_supplier');
        $this->db->where('tbl_kontrak.tgl_faktur >=', $tgl_awal);
        $this->db->where('tbl_kontrak.tgl_faktur <=', $tgl_akhir);
        $this->db->where('tbl_detail_kontrak.no_faktur', $no_fakturhd);
        $query = $this->db->get();
        // $query_str = $this->db->last_query();
        // echo '<pre>' . htmlspecialchars($query_str) . '</pre>';
        return $query->result_array();
    }

    public function getUnitNames()
    {
        $this->db->select('id, nama_unit');
        $this->db->from('tbl_unit_name');
        $this->db->where('status', 'yes');
        $this->db->order_by('nama_unit', 'ASC');
        return $this->db->get()->result_array();
    }

    public function getLaporanStok()
    {
        $units = $this->getUnitNames();
        $select = "b.kode_barang, b.nama_barang, b.satuan";

        foreach ($units as $unit) {
            $unit_label = trim($unit['id']);
            $unit_name = trim($unit['nama_unit']);
            $alias = str_replace([' ', '/', '-', '.', ','], '_', strtoupper($unit_name));
            $select .= ",
            SUM(CASE WHEN bu.id_unit = " . $this->db->escape($unit_label) . " THEN bu.stok_unit ELSE 0 END) AS `$alias`";
        }

        $select .= ", b.stok_global AS `TOTAL_RUMAH_SAKIT`";

        $this->db->select($select, false);
        $this->db->from('tbl_barang b');
        $this->db->join('tbl_barang_unit bu', 'b.kode_barang = bu.kode_barang', 'left');
        $this->db->join('tbl_user u', 'bu.id_user = u.id_user', 'left');
        $this->db->join('tbl_unit_name un', 'bu.id_unit = un.id', 'left');
        $this->db->group_by(['b.kode_barang', 'b.nama_barang', 'b.satuan']);
        $this->db->order_by('b.kode_barang', 'ASC');

        return $this->db->get()->result_array();
    }

    public function getUnitNamesArray()
    {
        $query = $this->db
            ->select('id, nama_unit')
            ->from('tbl_unit_name')
            ->where('status', 'yes')
            ->order_by('nama_unit', 'ASC')
            ->get();

        return $query->result_array();
    }

    public function getDataStokUnit($start, $length, $searchValue)
    {
        $this->db->select('b.kode_barang, b.nama_barang, b.satuan');
        $this->db->from('tbl_barang b');

        // Ambil semua unit
        $units = $this->getUnitNamesArray();
        foreach ($units as $unit) {
            $unit_id = $unit['id'];
            $unit_alias = str_replace([' ', '/', '-', '.', ',', "\n", "\r"], "_", strtoupper(trim($unit['nama_unit'])));
            $this->db->select("(SELECT SUM(stok) FROM tbl_barang_unit WHERE id_unit = '$unit_id' AND kode_barang = b.kode_barang) AS `$unit_alias`", false);
        }

        // Total Rumah Sakit
        $this->db->select('(SELECT SUM(stok) FROM tbl_barang_unit WHERE kode_barang = b.kode_barang) AS TOTAL_RUMAH_SAKIT', false);

        // Search
        if (!empty($searchValue)) {
            $this->db->group_start();
            $this->db->like('b.kode_barang', $searchValue);
            $this->db->or_like('b.nama_barang', $searchValue);
            $this->db->or_like('b.satuan', $searchValue);
            $this->db->group_end();
        }

        // Pagination
        $this->db->limit($length, $start);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function countAllData()
    {
        return $this->db->count_all('tbl_barang');
    }

    public function countFilteredData($searchValue)
    {
        $this->db->from('tbl_barang b');
        if (!empty($searchValue)) {
            $this->db->group_start();
            $this->db->like('b.kode_barang', $searchValue);
            $this->db->or_like('b.nama_barang', $searchValue);
            $this->db->or_like('b.satuan', $searchValue);
            $this->db->group_end();
        }
        return $this->db->count_all_results();
    }

    public function get_kontrak_data_groupby($tgl_awal, $tgl_akhir)
    {
        $this->db->select('
            tbl_kontrak.no_kontrak,
            tbl_kontrak.no_faktur,
            tbl_kontrak.tgl_faktur,
            tbl_kontrak.tgl_terima,
            tbl_kontrak.tgl_kontrak_awal,
            tbl_kontrak.tgl_kontrak_akhir,
            tbl_kontrak.kode_anggaran,
            tbl_supplier.nama_supplier,
            tbl_detail_kontrak.kode_barang,
            tbl_barang.nama_barang,
            tbl_barang.satuan,
            tbl_barang.jenis_barang,
            tbl_barang.kategori_barang,
            tbl_detail_kontrak.jml_brg_kontrak,
            tbl_detail_kontrak.jml_brg_terima,
            tbl_detail_kontrak.harga,
            tbl_kontrak.st_kontrak
        ');
        $this->db->from('tbl_kontrak');
        $this->db->join('tbl_detail_kontrak', 'tbl_kontrak.no_kontrak = tbl_detail_kontrak.no_kontrak AND tbl_kontrak.no_faktur = tbl_detail_kontrak.no_faktur');
        $this->db->join('tbl_barang', 'tbl_detail_kontrak.kode_barang = tbl_barang.kode_barang');
        $this->db->join('tbl_supplier', 'tbl_kontrak.id_supplier = tbl_supplier.id_supplier');
        $this->db->where('tbl_kontrak.tgl_faktur >=', $tgl_awal);
        $this->db->where('tbl_kontrak.tgl_faktur <=', $tgl_akhir);
        $this->db->group_by('tbl_kontrak.no_faktur');
        $query = $this->db->get();
        // $query_str = $this->db->last_query();
        // echo '<pre>' . htmlspecialchars($query_str) . '</pre>';
        return $query->result_array();
    }

    public function get_kontrak_data_pertanggal($tgl_awal)
    {
        $this->db->select('
            tbl_kontrak.no_kontrak,
            tbl_kontrak.no_faktur,
            tbl_kontrak.tgl_faktur,
            tbl_kontrak.tgl_terima,
            tbl_kontrak.tgl_kontrak_awal,
            tbl_kontrak.tgl_kontrak_akhir,
            tbl_kontrak.kode_anggaran,
            tbl_supplier.nama_supplier,
            tbl_detail_kontrak.kode_barang,
            tbl_barang.nama_barang,
            tbl_barang.satuan,
            tbl_barang.jenis_barang,
            tbl_barang.kategori_barang,
            tbl_detail_kontrak.jml_brg_kontrak,
            tbl_detail_kontrak.jml_brg_terima,
            tbl_detail_kontrak.harga,
            tbl_kontrak.st_kontrak
        ');
        $this->db->from('tbl_kontrak');
        $this->db->join('tbl_detail_kontrak', 'tbl_kontrak.no_kontrak = tbl_detail_kontrak.no_kontrak AND tbl_kontrak.no_faktur = tbl_detail_kontrak.no_faktur');
        $this->db->join('tbl_barang', 'tbl_detail_kontrak.kode_barang = tbl_barang.kode_barang');
        $this->db->join('tbl_supplier', 'tbl_kontrak.id_supplier = tbl_supplier.id_supplier');
        $this->db->where('tbl_kontrak.tgl_terima', $tgl_awal);
        $this->db->group_by('tbl_kontrak.no_faktur');
        $query = $this->db->get();
        // $query_str = $this->db->last_query();
        // echo '<pre>' . htmlspecialchars($query_str) . '</pre>';
        return $query->result_array();
    }

    public function get_trans_barang_penerimaan($tgl_awal)
    {
        $this->db->select(
            'tbl_barang.kode_barang,
             tbl_barang.nama_barang,
             tbl_trans_barang.tgl_trans,
             tbl_trans_barang.id_pengeluaran,
             tbl_trans_barang.id_pengadaan,
             tbl_trans_barang.stok_batch,
             tbl_trans_barang.jml_masuk,
             tbl_trans_barang.jml_pengeluaran,
             tbl_trans_barang.sisa,
             tbl_batch.no_batch,
             tbl_trans_barang.id'
        );
        $this->db->from('tbl_trans_barang');
        $this->db->join('tbl_barang', 'tbl_trans_barang.kode_barang = tbl_barang.kode_barang', 'inner');
        $this->db->join('tbl_batch', 'tbl_barang.kode_barang = tbl_batch.kode_barang AND tbl_trans_barang.no_batch = tbl_batch.no_batch', 'inner');
        $this->db->group_by('tbl_trans_barang.id');

        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_detail_kontrak_data($tgl_awal, $noFaktur)
    {
        $this->db->select('
            tbl_kontrak.no_kontrak,
            tbl_kontrak.no_faktur,
            tbl_kontrak.tgl_faktur,
            tbl_kontrak.tgl_terima,
            tbl_kontrak.tgl_kontrak_awal,
            tbl_kontrak.tgl_kontrak_akhir,
            tbl_kontrak.kode_anggaran,
            tbl_supplier.nama_supplier,
            tbl_detail_kontrak.kode_barang,
            tbl_barang.nama_barang,
            tbl_barang.satuan,
            tbl_barang.jenis_barang,
            tbl_barang.kategori_barang,
            tbl_detail_kontrak.jml_brg_kontrak,
            tbl_detail_kontrak.jml_brg_terima,
            tbl_detail_kontrak.harga,
            tbl_kontrak.st_kontrak
        ');
        $this->db->from('tbl_kontrak');
        $this->db->join('tbl_detail_kontrak', 'tbl_kontrak.no_kontrak = tbl_detail_kontrak.no_kontrak AND tbl_kontrak.no_faktur = tbl_detail_kontrak.no_faktur');
        $this->db->join('tbl_barang', 'tbl_detail_kontrak.kode_barang = tbl_barang.kode_barang');
        $this->db->join('tbl_supplier', 'tbl_kontrak.id_supplier = tbl_supplier.id_supplier');
        $this->db->where('tbl_kontrak.tgl_terima', $tgl_awal);
        $this->db->where('tbl_detail_kontrak.no_faktur', $noFaktur);
        $query = $this->db->get();
        // $query_str = $this->db->last_query();
        // echo '<pre>' . htmlspecialchars($query_str) . '</pre>';
        return $query->result_array();
    }

    public function getUnitById($id)
    {
        return $this->db->where('id', $id)->get('tbl_unit_name')->row();
    }

    public function getLaporanPengeluaranGudang($id_unit = null, $tgl_awal = null, $tgl_akhir = null)
    {
        $this->db->select('
            p.id_pengeluaran,
            p.tgl_pengeluaran,
            p.id_permintaan,
            COALESCE(u.nama_unit, u2.nama_unit, tu.unit_asal, "-") AS nama_unit,
            dp.kode_barang,
            b.nama_barang,
            b.satuan,
            dp.no_batch,
            dp.jumlah_pengeluaran,
            dp.harga,
            (dp.jumlah_pengeluaran * dp.harga) AS subtotal
        ', false);
        $this->db->from('tbl_pengeluaran p');
        $this->db->join('tbl_detail_pengeluaran dp', 'dp.id_pengeluaran = p.id_pengeluaran', 'inner');
        $this->db->join('tbl_barang b', 'b.kode_barang = dp.kode_barang', 'left');
        $this->db->join('tbl_unit_name u', 'u.id = p.id_unit', 'left');
        $this->db->join('tbl_user tu', 'tu.id_user = p.id_user', 'left');
        $this->db->join('tbl_unit_name u2', 'u2.id = tu.id_unit', 'left');

        $this->db->group_start();
        $this->db->where('p.is_active', 'yes');
        $this->db->or_where('p.is_active IS NULL');
        $this->db->group_end();

        $this->db->where('dp.jumlah_pengeluaran >', 0);

        if (!empty($tgl_awal) && !empty($tgl_akhir)) {
            $this->db->where('p.tgl_pengeluaran >=', $tgl_awal);
            $this->db->where('p.tgl_pengeluaran <=', $tgl_akhir);
        }

        if (!empty($id_unit)) {
            $this->db->group_start();
            $this->db->where('p.id_unit', $id_unit);
            $this->db->or_where('tu.id_unit', $id_unit);
            $this->db->group_end();
        }

        $this->db->order_by('p.tgl_pengeluaran', 'ASC');
        $this->db->order_by('p.id_pengeluaran', 'ASC');
        $this->db->order_by('b.nama_barang', 'ASC');

        return $this->db->get()->result();
    }
}
