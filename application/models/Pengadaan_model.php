<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Pengadaan_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_last_id()
    {
        $last_id = $this->db->select('RIGHT(id_pengadaan, 4) as last_id')
            ->order_by('id_pengadaan', 'DESC')
            ->limit(1)
            ->get('tbl_pengadaan')
            ->row_array();

        return isset($last_id['last_id']) ? (int)$last_id['last_id'] : 0;
    }

    public function get_last_batch()
    {
        $last_id = $this->db->select('RIGHT(no_batch, 4) as last_id')
            ->order_by('no_batch', 'DESC')
            ->limit(1)
            ->get('tbl_batch')
            ->row_array();

        return isset($last_id['last_id']) ? (int)$last_id['last_id'] : 0;
    }



    public function getDetailPengadaan($limit, $offset, $search = '')
    {
        $this->db->select('
                            tbl_detail_pengadaan.no_kontrak,
                            tbl_detail_pengadaan.no_faktur,
                            tbl_pengadaan.id_pengadaan,   
                            tbl_barang.kode_barang, 
                            COUNT(tbl_barang.kode_barang) AS jumlah_barang,
                            tbl_barang.nama_barang,
                            tbl_barang.satuan,
                            tbl_barang.jenis_barang,
                            tbl_barang.kategori_barang,
                            tbl_barang.stok_global,
                            tbl_pengadaan.tgl_pengadaan,
                            SUM(tbl_detail_pengadaan.jml_pengadaan) total_barang,
                            tbl_detail_pengadaan.jml_pengadaan,
                            tbl_detail_pengadaan.no_batch,
                            tbl_detail_pengadaan.harga
        ');
        $this->db->from('tbl_detail_pengadaan');
        $this->db->join('tbl_pengadaan', 'tbl_detail_pengadaan.id_pengadaan = tbl_pengadaan.id_pengadaan');
        $this->db->join('tbl_barang', 'tbl_barang.kode_barang = tbl_detail_pengadaan.kode_barang');
        $this->db->group_by('tbl_detail_pengadaan.no_faktur');
        $this->db->order_by('tbl_pengadaan.tgl_pengadaan', 'desc');



        if (!empty($search)) {
            $this->db->like('tbl_barang.kode_barang', $search);
            $this->db->or_like('tbl_barang.nama_barang', $search);
            $this->db->or_like('tbl_detail_pengadaan.no_kontrak', $search);
            $this->db->or_like('tbl_detail_pengadaan.no_faktur', $search);
            $this->db->or_like('tbl_pengadaan.tgl_pengadaan', $search);
            $this->db->or_like('tbl_detail_pengadaan.no_batch', $search);
        }

        $this->db->limit($limit, $offset);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function countDetailPengadaan($search = '')
    {
        $this->db->select('tbl_detail_pengadaan.id_pengadaan')
            ->from('tbl_detail_pengadaan')
            ->join('tbl_pengadaan', 'tbl_detail_pengadaan.id_pengadaan = tbl_pengadaan.id_pengadaan')
            ->join('tbl_barang', 'tbl_barang.kode_barang = tbl_detail_pengadaan.kode_barang')
            ->group_by('tbl_detail_pengadaan.no_faktur');

        if (!empty($search)) {
            $this->db->like('tbl_barang.kode_barang', $search);
            $this->db->or_like('tbl_barang.nama_barang', $search);
            $this->db->or_like('tbl_detail_pengadaan.no_kontrak', $search);
            $this->db->or_like('tbl_detail_pengadaan.no_faktur', $search);
            $this->db->or_like('tbl_pengadaan.tgl_pengadaan', $search);
            $this->db->or_like('tbl_detail_pengadaan.no_batch', $search);
        }

        $sql = $this->db->get_compiled_select();

        $query = $this->db->query("SELECT COUNT(*) AS numrows FROM ($sql) AS subquery");
        $result = $query->row();

        return $result->numrows;
    }


    public function count_all_pengadaan()
    {
        return $this->db->count_all('tbl_pengadaan');
    }

    public function getDetailPengadaan1()
    {
        $query = $this->db->select('
            tbl_barang.kode_barang,
            tbl_barang.nama_barang,
            tbl_barang.satuan,
            tbl_barang.jenis_barang,
            tbl_barang.kategori_barang,
            tbl_barang.stok_global,
            tbl_pengadaan.tgl_pengadaan,            
            tbl_detail_pengadaan.jml_pengadaan,
            tbl_detail_pengadaan.no_batch,
            tbl_detail_pengadaan.harga,
            tbl_pengadaan.id_pengadaan
        ')
            ->from('tbl_detail_pengadaan')
            ->join('tbl_pengadaan', 'tbl_detail_pengadaan.id_pengadaan = tbl_pengadaan.id_pengadaan')
            ->join('tbl_barang', 'tbl_barang.kode_barang = tbl_detail_pengadaan.kode_barang')
            ->get();

        return $query->result_array();
    }

    public function get_pengadaan_by_id($id_pengadaan)
    {
        return $this->db->get_where('tbl_pengadaan', array('id_pengadaan' => $id_pengadaan))->row_array();
    }

    public function get_pengadaan_by_no_faktur($no_faktur)
    {
        return $this->db->get_where('tbl_detail_pengadaan', array('no_faktur' => $no_faktur))->row_array();
    }

    public function get_detail_pengadaan($no_faktur)
    {
        $this->db->select('
                            tbl_detail_pengadaan.kode_barang,
                            tbl_detail_pengadaan.no_kontrak,
                            tbl_detail_pengadaan.no_faktur,
                            tbl_barang.nama_barang,
                            tbl_pengadaan.tgl_pengadaan,
                            tbl_detail_pengadaan.harga,
                            tbl_detail_pengadaan.id_pengadaan,
                            tbl_detail_pengadaan.jml_pengadaan
                        ');
        $this->db->from('tbl_barang');
        $this->db->join('tbl_detail_pengadaan', 'tbl_barang.kode_barang = tbl_detail_pengadaan.kode_barang', 'inner');
        $this->db->join('tbl_pengadaan', 'tbl_pengadaan.id_pengadaan = tbl_detail_pengadaan.id_pengadaan AND tbl_detail_pengadaan.no_batch = tbl_pengadaan.no_batch', 'inner');
        $this->db->where('tbl_detail_pengadaan.no_faktur', $no_faktur);

        $query = $this->db->get();
        return $query->result();
    }


    public function update_pengadaan($id_pengadaan, $data)
    {
        $this->db->where('id_pengadaan', $id_pengadaan);
        $this->db->update('tbl_pengadaan', $data);
    }

    public function get_all_pengadaan()
    {
        return $this->db->get('tbl_pengadaan')->result_array();
    }

    public function get_all_detail_pengadaan()
    {
        return $this->db->get('tbl_detail_pengadaan')->result_array();
    }

    public function get_all_suppliers()
    {
        return $this->db->get('tbl_supplier')->result_array();
    }

    public function insert_detail_pengadaan_batch($data)
    {
        $this->db->insert_batch('tbl_detail_pengadaan', $data);
    }

    public function insertTransBarangMasukBatch($data)
    {
        $this->db->insert_batch('tbl_trans_barang', $data);
    }

    public function insert_batch_barang($data)
    {
        $this->db->insert_batch('tbl_batch', $data);
    }

    public function insert_pengadaan($data)
    {
        $this->db->insert('tbl_pengadaan', $data);
        if ($this->db->affected_rows() <= 0) {
            log_message('error', 'Insert pengadaan failed: ' . $this->db->last_query());
            return false;
        }
        return true;
    }

    public function insert_detail_pengadaan($id_pengadaan, $data)
    {
        $data['id_pengadaan'] = $id_pengadaan;
        $this->db->insert('tbl_detail_pengadaan', $data);
        if ($this->db->affected_rows() > 0) {
            return true;
        } else {
            log_message('error', 'Insert detail_pengadaan failed: ' . $this->db->last_query());
            return false;
        }
    }

    public function get_idTrans()
    {
        $this->db->select_max('id_trans', 'id');
        $query = $this->db->get('tbl_trans_barang');
        return $query->row();
    }

    public function insertTransBarangMasuk($data)
    {
        $this->db->insert('tbl_trans_barang', $data);
        if ($this->db->affected_rows() > 0) {
            return true;
        } else {
            log_message('error', 'Gagal memproses data transaksi barang masuk: ' . $this->db->last_query());
            return false;
        }
    }

    public function insert_batch($id_pengadaan, $data)
    {
        $data['id_pengadaan'] = $id_pengadaan;
        $this->db->insert('tbl_batch', $data);

        if ($this->db->affected_rows() > 0) {
            log_message('debug', 'Berhasil menyimpan data Batch: ' . json_encode($data));
        } else {
            $query_str = $this->db->last_query();
            echo '<pre>' . htmlspecialchars($query_str) . '</pre>';
        }
    }


    public function delete_pengadaan($id_pengadaan)
    {
        $this->db->select('kode_barang, jml_pengadaan');
        $this->db->from('tbl_detail_pengadaan');
        $this->db->where('id_pengadaan', $id_pengadaan);
        $query = $this->db->get();
        $detail_pengadaan = $query->result_array();

        foreach ($detail_pengadaan as $detail) {
            $this->db->select('stok_global');
            $this->db->where('kode_barang', $detail['kode_barang']);
            $query = $this->db->get('tbl_barang');
            $current_stok = $query->row()->stok_global;

            $new_stok_global = $current_stok - $detail['jml_pengadaan'];

            $this->db->set('stok_global', $new_stok_global);
            $this->db->where('kode_barang', $detail['kode_barang']);
            $this->db->update('tbl_barang');
        }

        $this->db->where('id_pengadaan', $id_pengadaan);
        $this->db->delete('tbl_detail_pengadaan');

        $this->db->where('id_pengadaan', $id_pengadaan);
        $this->db->delete('tbl_pengadaan');
    }

    public function insert_to_cart($data)
    {
        $this->db->insert('tbl_detail_pengadaan', $data);
    }

    public function update_cart_item($id_pengadaan, $kode_barang, $data)
    {
        $this->db->where('id_pengadaan', $id_pengadaan);
        $this->db->where('kode_barang', $kode_barang);
        $this->db->update('tbl_detail_pengadaan', $data);
    }

    public function delete_cart_item($id_pengadaan, $kode_barang)
    {
        $this->db->where('id_pengadaan', $id_pengadaan);
        $this->db->where('kode_barang', $kode_barang);
        $this->db->delete('tbl_detail_pengadaan');
    }
}
