<?php
defined('BASEPATH') or exit('No direct script access allowed');

class DashboardUnit_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function data_barang_unit($id_unit)
    {
        $this->db->select('
                        tbl_barang_unit.kode_barang
                        , tbl_barang.nama_barang
                        , tbl_barang.satuan
                        , tbl_barang.kategori_barang
                        , tbl_barang.jenis_barang
                        , tbl_barang_unit.tgl_masuk_unit
                        , tbl_barang_unit.stok_unit
                        , tbl_barang_unit.id_user
                        , tbl_barang_unit.id_unit
                        , tbl_unit_name.nama_unit
        ');

        $this->db->from('tbl_barang_unit');
        $this->db->join('tbl_barang', 'tbl_barang_unit.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->join('tbl_user', 'tbl_barang_unit.id_user = tbl_user.id_user', 'left');
        $this->db->join('tbl_unit_name', 'tbl_barang_unit.id_unit = tbl_unit_name.id', 'left');
        $this->db->where('tbl_barang_unit.id_unit', $id_unit);

        $query = $this->db->get();
        return $query->result();
    }
}
