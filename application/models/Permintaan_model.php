<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Permintaan_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_last_id() {
        $last_id = $this->db->select('RIGHT(id_permintaan, 4) as last_id')
                            ->order_by('id_permintaan', 'DESC')
                            ->limit(1)
                            ->get('tbl_detail_permintaan')
                            ->row_array();
        
        return isset($last_id['last_id']) ? (int)$last_id['last_id'] : 0;
    }

        public function getDetailPermintaan($user_id, $limit, $offset, $search = '')
    {
        $this->db->select('
            tbl_detail_permintaan.id_permintaan,
            tbl_detail_permintaan.tgl_permintaan AS tgl_permintaan,
            SUM(tbl_detail_permintaan.jumlah_permintaan) AS jumlah_permintaan,
            tbl_detail_permintaan.status,
            tbl_detail_permintaan.id_user,
            tbl_detail_permintaan.stat_permintaan,
            tbl_pengeluaran.tgl_pengeluaran,
            tbl_pengeluaran.id_pengeluaran
        ');
        $this->db->from('tbl_detail_permintaan');
        $this->db->join('tbl_pengeluaran', 'tbl_detail_permintaan.id_permintaan = tbl_pengeluaran.id_permintaan', 'left');
        $this->db->join('tbl_detail_pengeluaran', 'tbl_detail_permintaan.kode_barang = tbl_detail_pengeluaran.kode_barang AND tbl_pengeluaran.id_pengeluaran = tbl_detail_pengeluaran.id_pengeluaran', 'left');
        $this->db->where('tbl_detail_permintaan.id_user', $user_id);
        $this->db->group_by('tbl_detail_permintaan.id_permintaan, tbl_detail_permintaan.status, tbl_detail_permintaan.id_user, tbl_pengeluaran.tgl_pengeluaran');
        $this->db->order_by('tbl_detail_permintaan.stat_permintaan', 'ASC');
        $this->db->order_by('tbl_detail_permintaan.tgl_permintaan', 'DESC');

        if (!empty($search)) {
            $this->db->like('tbl_detail_permintaan.id_permintaan', $search);
            $this->db->or_like('tbl_detail_permintaan.tgl_permintaan', $search);
            $this->db->or_like('tbl_detail_permintaan.stat_permintaan', $search);
        }

        $this->db->limit($limit, $offset);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function countDetailPermintaan($user_id, $search = '')
    {
        $this->db->select('tbl_detail_permintaan.id_permintaan')
                 ->from('tbl_detail_permintaan')
                 ->join('tbl_pengeluaran', 'tbl_detail_permintaan.id_permintaan = tbl_pengeluaran.id_permintaan', 'left');
        
        $this->db->where('tbl_detail_permintaan.id_user', $user_id);

        if (!empty($search)) {
            $this->db->like('tbl_detail_permintaan.id_permintaan', $search);
            $this->db->or_like('tbl_detail_permintaan.tgl_permintaan', $search);
            $this->db->or_like('tbl_detail_permintaan.stat_permintaan', $search);
        }

        $sql = $this->db->get_compiled_select();

        $query = $this->db->query("SELECT COUNT(*) AS numrows FROM ($sql) AS subquery");
        $result = $query->row();
        
        return $result->numrows;
    }

    public function getDetailPermintaanByUser1($user_id) {
        $sql = "
            SELECT
                tbl_detail_permintaan.id_permintaan,
                tbl_detail_permintaan.tgl_permintaan AS tgl_permintaan,
                tbl_detail_permintaan.jumlah_permintaan AS jumlah_permintaan,
                tbl_detail_permintaan.status,
                tbl_detail_permintaan.id_user,
                tbl_detail_permintaan.stat_permintaan,
                tbl_pengeluaran.tgl_pengeluaran  
            FROM
                tbl_detail_permintaan
                LEFT JOIN tbl_pengeluaran 
                    ON tbl_detail_permintaan.id_permintaan = tbl_pengeluaran.id_permintaan
                LEFT JOIN tbl_detail_pengeluaran 
                    ON tbl_detail_permintaan.kode_barang = tbl_detail_pengeluaran.kode_barang 
                    AND tbl_pengeluaran.id_pengeluaran = tbl_detail_pengeluaran.id_pengeluaran
            WHERE 
                tbl_detail_permintaan.id_user = ?
            GROUP BY
                tbl_detail_permintaan.id_permintaan,
                tbl_detail_permintaan.status,
                tbl_detail_permintaan.id_user,
                tbl_pengeluaran.tgl_pengeluaran
            ORDER BY 
                tbl_pengeluaran.tgl_pengeluaran DESC
        ";

        $query = $this->db->query($sql, array($user_id));

        return $query->result_array();
    }

    public function getBelumDiprosesByUser($user_id) {
        $this->db->where('stat_permintaan', '0');
        $this->db->where('id_user', $user_id);
        return $this->db->get('tbl_detail_permintaan')->num_rows() > 0;
    }
    
    
    public function get_detail_permintaan($id_permintaan) {
        $this->db->select('tbl_detail_permintaan.kode_barang, tbl_barang.nama_barang, 
        tbl_detail_permintaan.jumlah_disetujui, tbl_detail_permintaan.jumlah_permintaan, 
        tbl_detail_permintaan.tgl_permintaan, tbl_detail_permintaan.id_permintaan, tbl_barang.stok_global');
        $this->db->from('tbl_detail_permintaan');
        $this->db->join('tbl_barang', 'tbl_detail_permintaan.kode_barang = tbl_barang.kode_barang');
        $this->db->where('tbl_detail_permintaan.id_permintaan', $id_permintaan);
        $query = $this->db->get();
        return $query->result();
    }

    public function get_permintaan_by_id($id_permintaan) {
        return $this->db->get_where('tbl_detail_permintaan', array('id_permintaan' => $id_permintaan))->row_array();
    }
    
    public function cari_barang_permintaan($kode_barang) {
        $this->db->select('kode_barang, nama_barang, stok_global, satuan');
        $this->db->from('tbl_barang');
        $this->db->where('tbl_barang.kode_barang', $kode_barang);
        $query = $this->db->get();
        return $query->result_array();
    }
    
    public function insert_detail_permintaan($data) {
        $this->db->insert('tbl_detail_permintaan', $data);
    }

    public function cekStokGlobalUpdate($kode_barang, $jumlah_permintaan) {
        $this->db->select('stok_global');
        $this->db->from('tbl_barang');
        $this->db->where('kode_barang', $kode_barang);
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            $stok_global = $query->row()->stok_global;
            return ($stok_global >= $jumlah_permintaan);
        }
        
        return FALSE; 
    }

    public function get_all_detail_by_id_permintaan($id_permintaan) {
        $this->db->where('id_permintaan', $id_permintaan);
        $query = $this->db->get('tbl_detail_permintaan'); 

        return $query->result_array();
    }

    public function get_detail_by_kode_barang($id_permintaan, $kode_barang) {
        $this->db->where('id_permintaan', $id_permintaan);
        $this->db->where('kode_barang', $kode_barang);
        $query = $this->db->get('tbl_detail_permintaan');

        return $query->row(); 
    }

    public function delete_detail_permintaan($id_permintaan, $kode_barang) {
        $this->db->where('id_permintaan', $id_permintaan);
        $this->db->where('kode_barang', $kode_barang);
        $this->db->delete('tbl_detail_permintaan');
    }

    public function update_detail_permintaan($id_permintaan, $kode_barang, $jumlah_permintaan) {
        $data = array(
            'jumlah_permintaan' => $jumlah_permintaan
        );

        $this->db->where('id_permintaan', $id_permintaan);
        $this->db->where('kode_barang', $kode_barang);
        $this->db->update('tbl_detail_permintaan', $data);
        // $query_str = $this->db->last_query();
        // echo '<pre>' . htmlspecialchars($query_str) . '</pre>';
        // exit();
    }

    public function delete_permintaan($id_permintaan) {
        $this->db->where('id_permintaan', $id_permintaan);
        $this->db->delete('tbl_detail_permintaan');

        return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
    }

}
