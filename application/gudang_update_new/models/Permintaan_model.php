<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Permintaan_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_last_id()
    {
        $last_id = $this->db->select('RIGHT(id_permintaan, 4) as last_id')
            ->order_by('id_permintaan', 'DESC')
            ->limit(1)
            ->get('tbl_detail_permintaan')
            ->row_array();

        return isset($last_id['last_id']) ? (int)$last_id['last_id'] : 0;
    }

    public function getDetailPermintaan($id_unit, $limit, $offset, $search = '')
    {
        $this->db->select('
            tbl_detail_permintaan.id_permintaan,
            tbl_detail_permintaan.tgl_permintaan AS tgl_permintaan,
            SUM(tbl_detail_permintaan.jumlah_permintaan) AS jumlah_permintaan,
            tbl_detail_permintaan.status,
            tbl_detail_permintaan.id_user,
            tbl_detail_permintaan.id_unit,
            tbl_detail_permintaan.stat_permintaan,
            tbl_pengeluaran.tgl_pengeluaran,
            tbl_pengeluaran.id_pengeluaran
        ');
        $this->db->from('tbl_detail_permintaan');
        $this->db->join('tbl_pengeluaran', 'tbl_detail_permintaan.id_permintaan = tbl_pengeluaran.id_permintaan', 'left');
        $this->db->join('tbl_detail_pengeluaran', 'tbl_detail_permintaan.kode_barang = tbl_detail_pengeluaran.kode_barang AND tbl_pengeluaran.id_pengeluaran = tbl_detail_pengeluaran.id_pengeluaran', 'left');
        $this->db->where('tbl_detail_permintaan.id_unit', $id_unit);
        $this->db->where_in('tbl_detail_permintaan.stat_permintaan', [0, 1, 2, 3]);
        $this->db->group_by('tbl_detail_permintaan.id_permintaan, tbl_detail_permintaan.status, tbl_detail_permintaan.id_user, tbl_pengeluaran.tgl_pengeluaran');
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

    public function countDetailPermintaan($id_unit, $search = '')
    {
        $this->db->select('tbl_detail_permintaan.id_permintaan')
            ->from('tbl_detail_permintaan')
            ->join('tbl_pengeluaran', 'tbl_detail_permintaan.id_permintaan = tbl_pengeluaran.id_permintaan', 'left');

        $this->db->where('tbl_detail_permintaan.id_unit', $id_unit);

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

    public function getDetailPermintaanByUser1($user_id)
    {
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

    public function getBelumDiprosesByUser($id_unit)
    {
        $this->db->where('id_unit', $id_unit);
        $this->db->where_in('stat_permintaan', [0, 3]);
        return $this->db->limit(1)->get('tbl_detail_permintaan')->num_rows() > 0;
    }

    public function getIdInstalasi($id_unit)
    {
        $this->db->select('tbl_unit_name.*, tbl_instalasi.nama_instalasi');
        $this->db->from('tbl_unit_name');
        $this->db->join('tbl_instalasi', 'tbl_instalasi.id = tbl_unit_name.instalasi', 'left');
        $this->db->where('tbl_unit_name.id', $id_unit);
        $query = $this->db->get();
        return $query->row_array();
    }

    private function resolveUnitsForVerification($id_unit)
    {
        $cluster_perkeu = [51, 52, 43, 39, 20];

        // jika id_unit user ada di cluster perkeu → kembalikan seluruh cluster
        if (in_array((int)$id_unit, $cluster_perkeu, true)) {
            return $cluster_perkeu;
        }
        // default: hanya unitnya sendiri
        return [(int)$id_unit];
    }

    var $table = 'tbl_detail_permintaan';
    var $column_order = ['tbl_detail_permintaan.id', 'tbl_detail_permintaan.id_permintaan', 'tbl_detail_permintaan.tgl_permintaan', 'tbl_detail_permintaan.jumlah_permintaan', null];
    var $column_search = ['tbl_detail_permintaan.id', 'tbl_detail_permintaan.id_permintaan', 'tbl_detail_permintaan.tgl_permintaan'];
    var $order = ['tbl_detail_permintaan.id' => 'desc'];

    private function _get_datatables_query_permintaan_verif($id_instalasi)
    {
        $this->db->select('tbl_detail_permintaan.id_permintaan,
            tbl_detail_permintaan.tgl_permintaan AS tgl_permintaan,
            SUM(tbl_detail_permintaan.jumlah_permintaan) AS jumlah_permintaan,
            tbl_detail_permintaan.status,
            tbl_detail_permintaan.id_user,
            tbl_detail_permintaan.id_unit,
            tbl_detail_permintaan.stat_permintaan,
            tbl_unit_name.nama_unit,
            tbl_pengeluaran.tgl_pengeluaran,
            tbl_pengeluaran.id_pengeluaran,
            tbl_instalasi.id');
        $this->db->from($this->table);
        $this->db->join('tbl_pengeluaran', 'tbl_detail_permintaan.id_permintaan = tbl_pengeluaran.id_permintaan', 'left');
        $this->db->join('tbl_detail_pengeluaran', 'tbl_detail_permintaan.kode_barang = tbl_detail_pengeluaran.kode_barang AND tbl_pengeluaran.id_pengeluaran = tbl_detail_pengeluaran.id_pengeluaran', 'left');
        $this->db->join('tbl_unit_name', 'tbl_unit_name.id = tbl_detail_permintaan.id_unit', 'left');
        $this->db->join('tbl_instalasi', 'tbl_instalasi.id = tbl_unit_name.instalasi', 'left');
        if ($id_instalasi != 0) {
            $this->db->where('tbl_unit_name.instalasi', $id_instalasi);
        } else {
            $id_unit = $this->session->userdata('id_unit');
            $this->db->where('tbl_detail_permintaan.id_unit', $id_unit);
        }
        $this->db->group_by('tbl_detail_permintaan.id_permintaan, tbl_detail_permintaan.status, tbl_detail_permintaan.id_user, tbl_pengeluaran.tgl_pengeluaran');
        $this->db->order_by('tbl_detail_permintaan.stat_permintaan', 'DESC');
        $this->db->order_by('tbl_detail_permintaan.tgl_permintaan', 'DESC');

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

    public function getPermintaanVerifDatatable($id_instalasi)
    {
        $this->_get_datatables_query_permintaan_verif($id_instalasi);

        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        return $this->db->get()->result();
    }

    public function countAllPermintaanVerif($id_instalasi)
    {
        $this->db->from('tbl_detail_permintaan dp');
        $this->db->join('tbl_unit_name un', 'un.id = dp.id_unit', 'left');
        $this->db->join('tbl_instalasi i', 'i.id = un.instalasi', 'left');

        if ((int)$id_instalasi === 1) {
            $this->db->where('i.id', 1);
        } else {
            $this->db->where('dp.id_unit', $this->session->userdata('id_unit'));
        }

        $this->db->distinct();
        $this->db->select('dp.id_permintaan');
        return $this->db->count_all_results();
    }

    public function countFilteredPermintaanVerif($id_instalasi)
    {
        $this->_get_datatables_query_permintaan_verif($id_instalasi);
        return $this->db->get()->num_rows();
    }


    var $tableKonfirm = 'tbl_detail_permintaan';
    var $column_orderKonfirm = ['tbl_detail_permintaan.id', 'tbl_detail_permintaan.id_permintaan', 'tbl_detail_permintaan.tgl_permintaan', 'tbl_detail_permintaan.jumlah_permintaan', null];
    var $column_searchKonfirm = ['tbl_detail_permintaan.id', 'tbl_detail_permintaan.id_permintaan', 'tbl_detail_permintaan.tgl_permintaan'];
    var $orderKonfirm = ['tbl_detail_permintaan.id' => 'desc'];

    private function _get_datatables_query_permintaan_konfirm()
    {
        $id_unit = $this->session->userdata('id_unit');
        $this->db->select('tbl_detail_permintaan.id_permintaan,
            tbl_detail_permintaan.tgl_permintaan AS tgl_permintaan,
            SUM(tbl_detail_permintaan.jumlah_permintaan) AS jumlah_permintaan,
            tbl_detail_permintaan.status,
            tbl_detail_permintaan.id_user,
            tbl_detail_permintaan.id_unit,
            tbl_detail_permintaan.stat_permintaan,
            tbl_pengeluaran.tgl_pengeluaran,
            tbl_pengeluaran.id_pengeluaran');
        $this->db->from($this->tableKonfirm);
        $this->db->join('tbl_pengeluaran', 'tbl_detail_permintaan.id_permintaan = tbl_pengeluaran.id_permintaan', 'left');
        $this->db->join('tbl_detail_pengeluaran', 'tbl_detail_permintaan.kode_barang = tbl_detail_pengeluaran.kode_barang AND tbl_pengeluaran.id_pengeluaran = tbl_detail_pengeluaran.id_pengeluaran', 'left');
        $this->db->where('tbl_detail_permintaan.id_unit', $id_unit);
        $this->db->where('tbl_detail_permintaan.stat_permintaan', '4');
        $this->db->group_by('tbl_detail_permintaan.id_permintaan, tbl_detail_permintaan.status, tbl_detail_permintaan.id_user, tbl_pengeluaran.tgl_pengeluaran');
        $this->db->order_by('tbl_detail_permintaan.stat_permintaan', 'DESC');
        $this->db->order_by('tbl_detail_permintaan.tgl_permintaan', 'DESC');

        $i = 0;
        foreach ($this->column_searchKonfirm as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
                if (count($this->column_searchKonfirm) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }

        if (isset($_POST['order'])) {
            $this->db->order_by(
                $this->column_orderKonfirm[$_POST['order']['0']['column']],
                $_POST['order']['0']['dir']
            );
        } else if ($this->orderKonfirm) {
            $this->db->order_by(key($this->orderKonfirm), $this->orderKonfirm[key($this->orderKonfirm)]);
        }
    }

    public function getPermintaanKonfirmDatatable()
    {
        $this->_get_datatables_query_permintaan_konfirm();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        return $this->db->get()->result();
    }

    public function countAllPermintaanKonfirm()
    {
        $id_unit = $this->session->userdata('id_unit');
        $this->db->from('tbl_detail_permintaan');
        $this->db->where('id_unit', $id_unit);
        return $this->db->count_all_results();
    }

    public function countFilteredPermintaanKonfirm()
    {
        $this->_get_datatables_query_permintaan_konfirm();
        return $this->db->get()->num_rows();
    }


    private function _get_datatables_query_permintaan_konfirmRiwayat()
    {
        $id_unit = $this->session->userdata('id_unit');
        $this->db->select('tbl_detail_permintaan.id_permintaan,
            tbl_detail_permintaan.tgl_permintaan AS tgl_permintaan,
            SUM(tbl_detail_permintaan.jumlah_permintaan) AS jumlah_permintaan,
            tbl_detail_permintaan.status,
            tbl_detail_permintaan.id_user,
            tbl_detail_permintaan.id_unit,
            tbl_detail_permintaan.stat_permintaan,
            tbl_pengeluaran.tgl_pengeluaran,
            tbl_pengeluaran.id_pengeluaran');
        $this->db->from($this->tableKonfirm);
        $this->db->join('tbl_pengeluaran', 'tbl_detail_permintaan.id_permintaan = tbl_pengeluaran.id_permintaan', 'left');
        $this->db->join('tbl_detail_pengeluaran', 'tbl_detail_permintaan.kode_barang = tbl_detail_pengeluaran.kode_barang AND tbl_pengeluaran.id_pengeluaran = tbl_detail_pengeluaran.id_pengeluaran', 'left');
        $this->db->where('tbl_detail_permintaan.id_unit', $id_unit);
        $this->db->group_by('tbl_detail_permintaan.id_permintaan, tbl_detail_permintaan.status, tbl_detail_permintaan.id_user, tbl_pengeluaran.tgl_pengeluaran');
        $this->db->order_by('tbl_detail_permintaan.stat_permintaan', 'DESC');
        $this->db->order_by('tbl_detail_permintaan.tgl_permintaan', 'DESC');

        $i = 0;
        foreach ($this->column_searchKonfirm as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
                if (count($this->column_searchKonfirm) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }

        if (isset($_POST['order'])) {
            $this->db->order_by(
                $this->column_orderKonfirm[$_POST['order']['0']['column']],
                $_POST['order']['0']['dir']
            );
        } else if ($this->orderKonfirm) {
            $this->db->order_by(key($this->orderKonfirm), $this->orderKonfirm[key($this->orderKonfirm)]);
        }
    }

    public function getPermintaanKonfirmRiwayatDatatable()
    {
        $this->_get_datatables_query_permintaan_konfirmRiwayat();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        return $this->db->get()->result();
    }

    public function countAllPermintaanKonfirmRiwayat()
    {
        $id_unit = $this->session->userdata('id_unit');
        $this->db->from('tbl_detail_permintaan');
        $this->db->where('id_unit', $id_unit);
        return $this->db->count_all_results();
    }

    public function countFilteredPermintaanKonfirmRiwayat()
    {
        $this->_get_datatables_query_permintaan_konfirmRiwayat();
        return $this->db->get()->num_rows();
    }


    // public function get_detail_permintaan($id_permintaan)
    // {
    //     $this->db->select('tbl_detail_permintaan.kode_barang, tbl_barang.nama_barang, 
    //     tbl_detail_permintaan.jumlah_disetujui, tbl_detail_permintaan.jumlah_permintaan, 
    //     tbl_detail_permintaan.tgl_permintaan, tbl_detail_permintaan.id_permintaan, tbl_barang.stok_global');
    //     $this->db->from('tbl_detail_permintaan');
    //     $this->db->join('tbl_barang', 'tbl_detail_permintaan.kode_barang = tbl_barang.kode_barang');
    //     $this->db->where('tbl_detail_permintaan.id_permintaan', $id_permintaan);
    //     $query = $this->db->get();
    //     return $query->result();
    // }

    public function get_detail_permintaanVerif($id_permintaan)
    {
        $this->db->select('tbl_detail_permintaan.id, tbl_detail_permintaan.id_permintaan, tbl_detail_permintaan.kode_barang, tbl_barang.nama_barang, 
        tbl_detail_permintaan.jumlah_disetujui, tbl_detail_permintaan.jumlah_permintaan, 
        tbl_detail_permintaan.tgl_permintaan, tbl_barang.stok_global, tbl_unit_name.nama_unit');
        $this->db->from('tbl_detail_permintaan');
        $this->db->join('tbl_barang', 'tbl_detail_permintaan.kode_barang = tbl_barang.kode_barang');
        $this->db->join('tbl_unit_name', 'tbl_detail_permintaan.id_unit = tbl_unit_name.id');
        $this->db->where('tbl_detail_permintaan.id_permintaan', $id_permintaan);
        $query = $this->db->get();
        return $query->row_array();
    }

    public function get_detail_permintaanKonfirm($id_permintaan)
    {
        $this->db->select('tbl_detail_permintaan.id, tbl_detail_permintaan.id_permintaan, tbl_detail_permintaan.kode_barang, tbl_barang.nama_barang, 
        tbl_detail_permintaan.jumlah_disetujui, tbl_detail_permintaan.jumlah_permintaan, 
        tbl_detail_permintaan.tgl_permintaan, tbl_barang.stok_global');
        $this->db->from('tbl_detail_permintaan');
        $this->db->join('tbl_barang', 'tbl_detail_permintaan.kode_barang = tbl_barang.kode_barang');
        $this->db->where('tbl_detail_permintaan.id_permintaan', $id_permintaan);
        $query = $this->db->get();
        return $query->row_array();
    }

    public function get_detail_permintaan_with_stok($id_permintaan)
    {
        $sql = "
        SELECT
            dp.id,
            dp.id_permintaan,
            dp.tgl_permintaan,
            dp.kode_barang,
            b.nama_barang,
            b.satuan,
            b.stok_global,                                
            dp.jumlah_permintaan,
            dp.jumlah_disetujui,            
            COALESCE(su.stok_unit, 0) AS stok_unit        
        FROM tbl_detail_permintaan dp
        LEFT JOIN tbl_barang b
               ON b.kode_barang = dp.kode_barang
        LEFT JOIN (
            SELECT id_unit, kode_barang, SUM(stok_unit) AS stok_unit
            FROM tbl_barang_unit
            GROUP BY id_unit, kode_barang
        ) su
               ON su.id_unit = dp.id_unit
              AND su.kode_barang = dp.kode_barang
        WHERE dp.id_permintaan = ?
        ORDER BY dp.id ASC
    ";
        return $this->db->query($sql, [$id_permintaan])->result_array();
    }

    public function get_detail_permintaan_with_stok_konfirm($id_permintaan)
    {
        $this->db->select('
            dp.id,
            dp.id_permintaan,
            dp.tgl_permintaan,
            dp.kode_barang,
            b.nama_barang,
            COALESCE(SUM(bu.stok_unit), 0) AS stok_unit,
            dp.jumlah_permintaan,
            dp.jumlah_disetujui,
            b.stok_global
        ', FALSE);
        $this->db->from('tbl_detail_permintaan dp');
        $this->db->join('tbl_barang b', 'b.kode_barang = dp.kode_barang', 'left');
        $this->db->join('tbl_barang_unit bu', 'dp.id_unit = bu.id_unit AND dp.kode_barang = bu.kode_barang', 'left');
        $this->db->where('dp.id_permintaan', $id_permintaan);
        $this->db->group_by(['dp.id', 'dp.kode_barang']);
        $this->db->order_by('dp.id', 'ASC');

        $query = $this->db->get();
        return $query->result_array();
    }

    // public function get_permintaan_by_id($id_permintaan)
    // {
    //     return $this->db->get_where('tbl_detail_permintaan', array('id_permintaan' => $id_permintaan))->row_array();
    // }
    // new

    public function get_permintaan_by_id($id_permintaan)
    {
        $this->db->select('tbl_detail_permintaan.id_permintaan, tbl_detail_permintaan.tgl_permintaan, tbl_detail_permintaan.id_unit, tbl_detail_permintaan.id_user, tbl_detail_permintaan.stat_permintaan, tbl_detail_permintaan.alsn_tolak, tbl_unit_name.nama_unit');
        $this->db->from('tbl_detail_permintaan');
        $this->db->join('tbl_unit_name', 'tbl_unit_name.id = tbl_detail_permintaan.id_unit', 'left');
        $this->db->where('id_permintaan', $id_permintaan);
        $this->db->order_by('tgl_permintaan', 'DESC');
        return $this->db->get()->row_array();
    }

    public function get_detail_permintaan($id_permintaan)
    {
        $this->db->select('dp.id as id, dp.kode_barang, b.nama_barang, dp.jumlah_permintaan, dp.jumlah_disetujui');
        $this->db->from('tbl_detail_permintaan dp');
        $this->db->join('tbl_barang b', 'b.kode_barang = dp.kode_barang');
        $this->db->where('dp.id_permintaan', $id_permintaan);
        $this->db->order_by('b.nama_barang', 'ASC');
        return $this->db->get()->result();
    }

    public function update_jumlah_by_id($id_detail, $jumlah)
    {
        $this->db->where('id', (int)$id_detail)
            ->update('tbl_detail_permintaan', ['jumlah_permintaan' => (int)$jumlah]);
        return $this->db->affected_rows() >= 0;
    }

    public function delete_detail_by_ids($ids)
    {
        if (empty($ids)) return true;
        $ids = array_map('intval', $ids);
        $this->db->where_in('id', $ids)->delete('tbl_detail_permintaan');
        return $this->db->affected_rows() >= 0;
    }

    public function upsert_detail($id_permintaan, $kode_barang, $jumlah_permintaan, $id_user, $id_unit)
    {
        $exists = $this->db->get_where('tbl_detail_permintaan', [
            'id_permintaan' => $id_permintaan,
            'kode_barang'   => $kode_barang
        ])->row_array();

        if ($exists) {
            $this->db->where('id', (int)$exists['id'])
                ->update('tbl_detail_permintaan', [
                    'jumlah_permintaan' => (int)$jumlah_permintaan,
                    'tgl_permintaan'    => date('Y-m-d'),
                ]);
        } else {
            $this->db->insert('tbl_detail_permintaan', [
                'id_permintaan'     => $id_permintaan,
                'kode_barang'       => $kode_barang,
                'jumlah_permintaan' => (int)$jumlah_permintaan,
                'jumlah_disetujui'  => null,
                'tgl_permintaan'    => date('Y-m-d'),
                'id_user'           => $id_user,
                'id_unit'           => $id_unit,
                'status'            => 'belum',
                'stat_opname'       => '0',
                'stat_permintaan'   => '3',
                'status_verif'        => '1'
            ]);
        }
        return $this->db->affected_rows() >= 0;
    }


    public function cari_barang_permintaan($kode_barang)
    {
        $this->db->select('kode_barang, nama_barang, stok_global, satuan');
        $this->db->from('tbl_barang');
        $this->db->where('tbl_barang.kode_barang', $kode_barang);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function insert_detail_permintaan($data)
    {
        $this->db->insert('tbl_detail_permintaan', $data);
    }

    public function cekSukuCadangVerif($kode_barang)
    {
        $this->db->from('tbl_barang')
            ->where('kode_barang', $kode_barang)
            ->where_in('id_jenis', [4, 5, 16, 9]);
        return $this->db->count_all_results() > 0;
    }

    public function cekStokGlobalUpdate($kode_barang, $jumlah_permintaan)
    {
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

    public function get_all_detail_by_id_permintaan($id_permintaan)
    {
        $this->db->where('id_permintaan', $id_permintaan);
        $query = $this->db->get('tbl_detail_permintaan');

        return $query->result_array();
    }

    public function get_detail_by_kode_barang($id_permintaan, $kode_barang)
    {
        $this->db->where('id_permintaan', $id_permintaan);
        $this->db->where('kode_barang', $kode_barang);
        $query = $this->db->get('tbl_detail_permintaan');

        return $query->row();
    }

    public function delete_detail_permintaan($id_permintaan, $kode_barang)
    {
        $this->db->where('id_permintaan', $id_permintaan);
        $this->db->where('kode_barang', $kode_barang);
        $this->db->delete('tbl_detail_permintaan');
    }

    public function update_detail_permintaan($id_permintaan, $kode_barang, $jumlah_permintaan)
    {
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

    public function delete_permintaan($id_permintaan)
    {
        $this->db->where('id_permintaan', $id_permintaan);
        $this->db->delete('tbl_detail_permintaan');

        return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
    }
}
