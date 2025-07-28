<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Stokunit_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_barang_masuk($tgl_awal, $tgl_akhir) {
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

    public function pengadaan_report() {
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

    public function get_barang_keluar($tgl_awal, $tgl_akhir) {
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

    public function pengeluaran_report() {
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
    
}
