<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DashboardUnit_model extends CI_Model {    

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function data_barang_unit($id_user) {
        $this->db->select('
        tbl_barang_unit.kode_barang,
        tbl_barang.nama_barang,
        tbl_barang.satuan,
        tbl_barang.kategori_barang,
        tbl_barang.jenis_barang,
        tbl_barang_unit.tgl_masuk_unit,
        tbl_barang_unit.stok_unit,
        tbl_barang_unit.id_user,
        tbl_barang_unit.opname_at,
        tbl_user.unit_asal
        ');

        $this->db->from('tbl_barang');
        $this->db->join('tbl_barang_unit', 'tbl_barang.kode_barang = tbl_barang_unit.kode_barang', 'inner');
        $this->db->join('tbl_user', 'tbl_user.id_user = tbl_barang_unit.id_user', 'inner');
        $this->db->where('tbl_barang_unit.id_user', $id_user);

        $query = $this->db->get();
        return $query->result();
    }
    
}
?>
