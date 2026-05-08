<?php

defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_last_id()
    {
        $last_id = $this->db->select('RIGHT(id_user, 8) as last_id')
            ->order_by('id_user', 'DESC')
            ->limit(1)
            ->get('tbl_user')
            ->row_array();

        return isset($last_id['last_id']) ? (int)$last_id['last_id'] : 0;
    }

    public function get_count($search = '')
    {
        if (!empty($search)) {
            $this->db->like('nama_pegawai', $search);
            $this->db->or_like('unit_asal', $search);
            $this->db->or_like('username', $search);
        }
        return $this->db->count_all_results('tbl_user');
    }

    public function get_unit_name($id_unit)
    {
        $this->db->select('nama_unit');
        $this->db->where('id', $id_unit);
        $query = $this->db->get('tbl_unit_name');
        return $query->row_array();
    }

    public function get_users($limit, $offset, $search = '')
    {
        $this->db->select('tbl_user.*, tbl_unit_name.nama_unit');
        $this->db->from('tbl_user');
        $this->db->join('tbl_unit_name', 'tbl_unit_name.id = tbl_user.id_unit', 'left');
        $this->db->where('tbl_user.is_active', 'yes');

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('tbl_user.nama_pegawai', $search);
            $this->db->or_like('tbl_user.unit_asal', $search);
            $this->db->or_like('tbl_user.username', $search);
            $this->db->or_like('tbl_unit_name.nama_unit', $search);
            $this->db->group_end();
        }

        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_all_jabatan()
    {
        return $this->db->get('tbl_jabatan')->result_array();
    }

    public function get_all_users()
    {
        return $this->db->get('tbl_user')->result_array();
    }

    public function get_allUnit()
    {
        $this->db->select('id, nama_unit');
        $this->db->where('status', 'yes');
        return $this->db->get('tbl_unit_name')->result_array();
    }

    public function get_user($id_user)
    {
        $this->db->select('tbl_user.*, tbl_instalasi.nama_instalasi');
        $this->db->from('tbl_user');
        $this->db->join('tbl_instalasi', 'tbl_user.id_instalasi = tbl_instalasi.id', 'left');
        $this->db->where('tbl_user.id_user', $id_user);
        $query = $this->db->get();
        return $query->row_array();
    }

    public function insert_user($data)
    {
        return $this->db->insert('tbl_user', $data);
    }

    public function update_user($id_user, $data)
    {
        $this->db->where('id_user', $id_user);
        $this->db->update('tbl_user', $data);
    }

    public function delete_user($id_user)
    {
        $this->db->where('id_user', $id_user);
        $this->db->update('tbl_user', ['is_active' => 'no']);
    }


    public function get_user_by_username($username)
    {
        $this->db->select('tbl_user.*, tbl_instalasi.nama_instalasi');
        $this->db->from('tbl_user');
        $this->db->join('tbl_unit_name', 'tbl_user.id_unit = tbl_unit_name.id', 'left');
        $this->db->join('tbl_jabatan', 'tbl_user.id_jabatan = tbl_jabatan.id', 'left');
        $this->db->join('tbl_instalasi', 'tbl_user.id_instalasi = tbl_instalasi.id', 'left');
        $this->db->join('tbl_akses', 'tbl_user.id_akses = tbl_akses.id', 'left');
        $this->db->where('tbl_user.username', $username);
        $query = $this->db->get();
        return $query->row_array();
    }
}
