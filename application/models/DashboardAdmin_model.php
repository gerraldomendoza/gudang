<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DashboardAdmin_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function jumlah_pengadaan_barang() {
        $this->db->select('
        SUM(`jml_pengadaan`) AS total_pengadaan 
        ');
        $this->db->from('tbl_detail_pengadaan');        
        $query = $this->db->get();
        return $query->row();
    }

    public function jumlah_pengeluaran_barang() {
        $this->db->select('
        SUM(`jumlah_pengeluaran`) AS total_pengeluaran
        ');
        $this->db->from('tbl_detail_pengeluaran');        
        $query = $this->db->get();
        return $query->row();
    }

    public function total_aset() {
        $this->db->select('
        SUM(jml_pengadaan * harga) AS total_aset
        ');
        $this->db->from('tbl_detail_pengadaan');        
        $query = $this->db->get();
        return $query->row();
    }

    public function cek_stok_barang_sedikit() {
        $this->db->select('kode_barang, nama_barang, stok_global');
        $this->db->from('tbl_barang');
        $this->db->order_by('stok_global', 'ASC');
        $this->db->limit(5);
        $query = $this->db->get();
        return $query->result('array'); 
    }
    
    
}
?>
