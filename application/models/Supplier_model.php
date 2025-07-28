<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Supplier_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_countSupplier($search = '') {
        if (!empty($search)) {
            $this->db->like('nama_supplier', $search);
            $this->db->or_like('alamat', $search);
            $this->db->or_like('telp', $search);
        }
        return $this->db->count_all_results('tbl_supplier');
    }

    public function get_supplierTable($limit, $offset, $search = '') {
        if (!empty($search)) {
            $this->db->like('nama_supplier', $search);
            $this->db->or_like('alamat', $search);
            $this->db->or_like('telp', $search);
        }
        $query = $this->db->get('tbl_supplier', $limit, $offset);
        return $query->result_array();
    }

    public function get_all_suppliers() {
        return $this->db->get('tbl_supplier')->result_array();
    }

    public function get_supplier($id_supplier) {
        return $this->db->get_where('tbl_supplier', array('id_supplier' => $id_supplier))->row_array();
    }

    public function insert_supplier($data) {
        $last_id = $this->get_last_id() + 1;
        $formatted_last_id = sprintf('%04d', $last_id); 
    
        $id_supplier = 'IDS' . date('Ymd') . $formatted_last_id;
        $data['id_supplier'] = $id_supplier;
        
        $this->db->insert('tbl_supplier', $data);
    }
    
    

    public function update_supplier($id_supplier, $data) {
        $this->db->where('id_supplier', $id_supplier);
        $this->db->update('tbl_supplier', $data);
    }

    private function get_last_id() {
        $last_id = $this->db->select('RIGHT(id_supplier, 4) as last_id')
                            ->order_by('id_supplier', 'DESC')
                            ->limit(1)
                            ->get('tbl_supplier')
                            ->row_array();
        
        return isset($last_id['last_id']) ? (int)$last_id['last_id'] : 0;
    }

    public function delete_supplier($id_supplier) {
        $this->db->where('id_supplier', $id_supplier);
        return $this->db->delete('tbl_supplier');
    }

}
