<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Unit_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    var $table = 'tbl_instalasi';
    var $column_order = ['id', 'nama_instalasi', 'is_active'];
    var $column_search = ['id', 'nama_instalasi', 'is_active'];
    var $order = ['id' => 'asc'];


    private function _get_datatables_query_instalasi()
    {
        $this->db->select('*');
        $this->db->from($this->table);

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

    public function getInstalasiDatatable()
    {
        $this->_get_datatables_query_instalasi();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        return $this->db->get()->result();
    }

    public function countAllInstalasi()
    {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }

    public function countFilteredInstalasi()
    {
        $this->_get_datatables_query_instalasi();
        return $this->db->get()->num_rows();
    }

    var $tableUnit = 'tbl_unit_name';
    var $column_orderUnit = ['id', 'nama_unit', 'nama_instalasi', 'status'];
    var $column_searchUnit = ['nama_unit', 'nama_instalasi', 'status'];
    var $orderUnit = ['id' => 'asc'];


    private function _get_datatables_query_unit()
    {
        $this->db->select('tbl_unit_name.id, tbl_unit_name.nama_unit, tbl_unit_name.instalasi, tbl_unit_name.status, tbl_instalasi.nama_instalasi, tbl_instalasi.is_active AS is_active_instalasi');
        $this->db->from($this->tableUnit);
        $this->db->join('tbl_instalasi', 'tbl_instalasi.id = tbl_unit_name.instalasi', 'left');

        $i = 0;
        foreach ($this->column_searchUnit as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
                if (count($this->column_searchUnit) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }

        if (isset($_POST['order'])) {
            $this->db->order_by(
                $this->column_orderUnit[$_POST['order']['0']['column']],
                $_POST['order']['0']['dir']
            );
        } else if ($this->orderUnit) {
            $this->db->order_by(key($this->orderUnit), $this->orderUnit[key($this->orderUnit)]);
        }
    }

    public function getUnitDatatable()
    {
        $this->_get_datatables_query_unit();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        return $this->db->get()->result();
    }

    public function countAllUnit()
    {
        $this->db->from($this->tableUnit);
        return $this->db->count_all_results();
    }

    public function countFilteredUnit()
    {
        $this->_get_datatables_query_unit();
        return $this->db->get()->num_rows();
    }

    public function getInstalasi($id_instalasi)
    {
        $this->db->select('*');
        $this->db->from('tbl_instalasi');
        $this->db->where('id', $id_instalasi);
        $query = $this->db->get();
        return $query->row_array();
    }

    public function getUnit($id_unit)
    {
        $this->db->select('tbl_unit_name.*, tbl_instalasi.nama_instalasi, tbl_instalasi.is_active AS is_active_instalasi');
        $this->db->from('tbl_unit_name');
        $this->db->join('tbl_instalasi', 'tbl_instalasi.id = tbl_unit_name.instalasi', 'left');
        $this->db->where('tbl_unit_name.id', $id_unit);
        $query = $this->db->get();
        return $query->row_array();
    }

    public function getUnitSelect()
    {
        return $this->db
            ->order_by('nama_unit', 'ASC')
            ->get('tbl_unit_name')
            ->result();
    }
}
