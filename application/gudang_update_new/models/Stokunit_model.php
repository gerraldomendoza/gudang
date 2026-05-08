<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Stokunit_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_barang_masuk($tgl_awal, $tgl_akhir)
    {
        $sql = "
        SELECT
            'Masuk' AS keterangan,
            tbl_pengadaan.tgl_pengadaan AS tanggal,
            tbl_detail_pengadaan.no_batch,
            tbl_detail_pengadaan.kode_barang,
            tbl_barang.nama_barang,
            tbl_detail_pengadaan.jml_pengadaan,
            tbl_detail_pengadaan.harga
        FROM
            tbl_pengadaan
            INNER JOIN tbl_detail_pengadaan ON tbl_pengadaan.id_pengadaan = tbl_detail_pengadaan.id_pengadaan
            INNER JOIN tbl_barang ON tbl_detail_pengadaan.kode_barang = tbl_barang.kode_barang
        WHERE
            tbl_pengadaan.tgl_pengadaan BETWEEN ? AND ?
        GROUP BY
            tbl_detail_pengadaan.no_batch, tbl_detail_pengadaan.kode_barang";

        return $this->db->query($sql, array($tgl_awal, $tgl_akhir))->result();
    }

    public function pengadaan_report()
    {
        $sql = "
        SELECT
            'Masuk' AS keterangan,
            tbl_pengadaan.tgl_pengadaan AS tanggal,
            tbl_detail_pengadaan.no_batch,
            tbl_detail_pengadaan.kode_barang,
            tbl_barang.nama_barang,
            tbl_detail_pengadaan.jml_pengadaan,
            tbl_detail_pengadaan.harga
        FROM
            tbl_pengadaan
            INNER JOIN tbl_detail_pengadaan ON tbl_pengadaan.id_pengadaan = tbl_detail_pengadaan.id_pengadaan
            INNER JOIN tbl_barang ON tbl_detail_pengadaan.kode_barang = tbl_barang.kode_barang
        GROUP BY
            tbl_detail_pengadaan.no_batch, tbl_detail_pengadaan.kode_barang";

        return $this->db->query($sql)->result();
    }

    public function get_barang_keluar($tgl_awal, $tgl_akhir)
    {
        $sql = "
        SELECT
            'Keluar' AS keterangan,
            tbl_pengeluaran.tgl_pengeluaran AS tanggal,
            tbl_detail_pengeluaran.no_batch,
            tbl_detail_pengeluaran.kode_barang,
            tbl_barang.nama_barang,
            tbl_detail_pengeluaran.jumlah_pengeluaran,
            tbl_detail_pengeluaran.harga
        FROM
            tbl_pengeluaran
            INNER JOIN tbl_detail_pengeluaran ON tbl_pengeluaran.id_pengeluaran = tbl_detail_pengeluaran.id_pengeluaran
            INNER JOIN tbl_barang ON tbl_detail_pengeluaran.kode_barang = tbl_barang.kode_barang
        WHERE
            tbl_pengeluaran.tgl_pengeluaran BETWEEN ? AND ?
        GROUP BY
            tbl_detail_pengeluaran.no_batch, tbl_detail_pengeluaran.kode_barang
        ORDER BY
            tanggal ASC";

        return $this->db->query($sql, array($tgl_awal, $tgl_akhir))->result();
    }

    public function pengeluaran_report()
    {
        $sql = "
        SELECT
            'Keluar' AS keterangan,
            tbl_pengeluaran.tgl_pengeluaran AS tanggal,
            tbl_detail_pengeluaran.no_batch,
            tbl_detail_pengeluaran.kode_barang,
            tbl_barang.nama_barang,
            tbl_detail_pengeluaran.jumlah_pengeluaran,
            tbl_detail_pengeluaran.harga
        FROM
            tbl_pengeluaran
            INNER JOIN tbl_detail_pengeluaran ON tbl_pengeluaran.id_pengeluaran = tbl_detail_pengeluaran.id_pengeluaran
            INNER JOIN tbl_barang ON tbl_detail_pengeluaran.kode_barang = tbl_barang.kode_barang
        GROUP BY
            tbl_detail_pengeluaran.no_batch, tbl_detail_pengeluaran.kode_barang
        ORDER BY
            tbl_pengeluaran.tgl_pengeluaran ASC";

        return $this->db->query($sql)->result();
    }

    var $table = 'tbl_barang_unit';
    var $column_order = ['tbl_barang_unit.kode_barang', 'tbl_barang.nama_barang', 'tbl_barang_unit.stok_unit', null];
    var $column_search = ['tbl_barang_unit.kode_barang', 'tbl_barang.nama_barang'];
    var $order = ['tbl_barang_unit.kode_barang' => 'desc'];

    private function _get_datatables_query_stok_unit()
    {
        $id_unit = $this->session->userdata('id_unit');
        $this->db->select('tbl_barang_unit.kode_barang,
        tbl_barang.nama_barang,
        SUM(tbl_barang_unit.stok_unit) AS stok_unit,
        tbl_barang_unit.id_unit,
        tbl_barang.satuan');
        $this->db->from($this->table);
        $this->db->join('tbl_barang', 'tbl_barang_unit.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->where('tbl_barang_unit.id_unit', $id_unit);
        $this->db->group_by('tbl_barang_unit.kode_barang');

        $i = 0;
        foreach ($this->column_search as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
                if (count($this->column_search) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }

        if (isset($_POST['order'])) {
            $this->db->order_by(
                $this->column_order[$_POST['order']['0']['column']],
                $_POST['order']['0']['dir']
            );
        } else if ($this->order) {
            $this->db->order_by(key($this->order), $this->order[key($this->order)]);
        }
    }

    public function getStokUnitDatatable()
    {
        $this->_get_datatables_query_stok_unit();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        return $this->db->get()->result();
    }

    public function countAllStokUnit()
    {
        $id_unit = $this->session->userdata('id_unit');
        $this->db->select('SUM(stok_unit) AS stok_unit');
        $this->db->from('tbl_barang_unit');
        $this->db->where('id_unit', $id_unit);
        $this->db->group_by('kode_barang');
        return $this->db->count_all_results();
    }

    public function countFilteredStokUnit()
    {
        $this->_get_datatables_query_stok_unit();
        return $this->db->get()->num_rows();
    }
}
