<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengeluaran_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_last_id()
    {
        $last_id = $this->db->select('RIGHT(id_pengeluaran, 4) as last_id')
            ->order_by('id_pengeluaran', 'DESC')
            ->limit(1)
            ->get('tbl_pengeluaran')
            ->row_array();

        return isset($last_id['last_id']) ? (int)$last_id['last_id'] : 0;
    }

    public function get_last_id_penerimaan_unit()
    {
        $last_id = $this->db->select('RIGHT(id_pn_unit, 4) as last_id')
            ->order_by('id_pn_unit', 'DESC')
            ->limit(1)
            ->get('tbl_penerimaan_unit')
            ->row_array();

        return isset($last_id['last_id']) ? (int)$last_id['last_id'] : 0;
    }


    public function getDetailPermintaanAdmin()
    {
        $this->db->select(
            '
            tbl_detail_permintaan.id_permintaan, 
            tbl_detail_permintaan.tgl_permintaan, 
            tbl_detail_permintaan.id_user, 
            tbl_user.unit_asal, 
            tbl_detail_permintaan.kode_barang, 
            tbl_barang.nama_barang, 
            tbl_detail_permintaan.jumlah_permintaan,
            tbl_detail_permintaan.status'
        );
        $this->db->from('tbl_detail_pengadaan');
        $this->db->join('tbl_barang', 'tbl_detail_pengadaan.kode_barang = tbl_barang.kode_barang', 'inner');
        $this->db->join('tbl_batch', 'tbl_batch.id_pengadaan = tbl_detail_pengadaan.id_pengadaan', 'inner');
        $this->db->join('tbl_detail_permintaan', 'tbl_detail_permintaan.kode_barang = tbl_batch.kode_barang', 'inner');
        $this->db->join('tbl_user', 'tbl_detail_permintaan.id_user = tbl_user.id_user', 'inner');
        $this->db->group_by('tbl_detail_permintaan.id_permintaan, tbl_detail_permintaan.kode_barang');
        $this->db->order_by('tbl_detail_permintaan.tgl_permintaan', 'ASC');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function getPermintaanUnitTolak()
    {
        $this->db->select('
            tbl_detail_permintaan.id_permintaan,
            tbl_detail_permintaan.tgl_permintaan,
            tbl_user.unit_asal,
            tbl_detail_permintaan.id_user,
            tbl_detail_permintaan.stat_permintaan
        ');
        $this->db->from('tbl_detail_permintaan');
        $this->db->join('tbl_barang', 'tbl_detail_permintaan.kode_barang = tbl_barang.kode_barang');
        $this->db->join('tbl_user', 'tbl_user.id_user = tbl_detail_permintaan.id_user');
        $this->db->where('tbl_detail_permintaan.stat_permintaan', '2');
        $this->db->group_by('tbl_detail_permintaan.id_permintaan');

        $query = $this->db->get();
        return $query->result_array();
    }

    public function getPermintaanUnitBelum()
    {
        $this->db->select(
            '
        tbl_detail_permintaan.id_permintaan,
        tbl_detail_permintaan.tgl_permintaan,
        tbl_user.unit_asal,
        tbl_user.id_user,
        tbl_detail_permintaan.id_unit,
        tbl_detail_permintaan.status'
        );
        $this->db->from('tbl_detail_permintaan');
        $this->db->join('tbl_user', 'tbl_detail_permintaan.id_user = tbl_user.id_user', 'inner');
        $this->db->where('tbl_detail_permintaan.status', 'belum');
        $this->db->where('tbl_detail_permintaan.stat_permintaan', '0');
        $this->db->order_by('tbl_detail_permintaan.tgl_permintaan', 'ASC');
        $this->db->group_by('tbl_detail_permintaan.id_permintaan');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function getPermintaanUnitBelumCount()
    {
        $this->db->select('COUNT(DISTINCT id_permintaan) AS count');
        $this->db->from('tbl_detail_permintaan');
        $this->db->where('status', 'belum');
        $this->db->where('stat_permintaan', '0');

        $query = $this->db->get();
        $result = $query->row();
        return $result->count;
    }


    public function detailPenolakan($id_permintaan)
    {
        $this->db->select('
                        `tbl_detail_permintaan`.`id_permintaan`
                        , `tbl_detail_permintaan`.`tgl_permintaan`
                        , `tbl_user`.`unit_asal`
                        , `tbl_detail_permintaan`.`id_user`
                        , `tbl_detail_permintaan`.`stat_permintaan`
                        , `tbl_detail_permintaan`.`kode_barang`
                        , `tbl_detail_permintaan`.`id_unit`
                        , `tbl_barang`.`nama_barang`
                        , `tbl_detail_permintaan`.`jumlah_permintaan`
                        , `tbl_detail_permintaan`.`alsn_tolak`
        ');
        $this->db->from('tbl_detail_permintaan');
        $this->db->join('tbl_barang', 'tbl_detail_permintaan.kode_barang = tbl_barang.kode_barang');
        $this->db->join('tbl_user', 'tbl_user.id_user = tbl_detail_permintaan.id_user');
        $this->db->where('tbl_detail_permintaan.id_permintaan', $id_permintaan);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function detailPenolakanID($id_permintaan)
    {
        $this->db->select('
                        `tbl_detail_permintaan`.`id_permintaan`
                        , `tbl_detail_permintaan`.`tgl_permintaan`
                        , `tbl_user`.`unit_asal`
                        , `tbl_detail_permintaan`.`id_user`
                        , `tbl_detail_permintaan`.`stat_permintaan`
                        , `tbl_detail_permintaan`.`kode_barang`
                        , `tbl_barang`.`nama_barang`
                        , `tbl_detail_permintaan`.`jumlah_permintaan`
                        , tbl_detail_permintaan.id_unit
                        , `tbl_detail_permintaan`.`alsn_tolak`
        ');
        $this->db->from('tbl_detail_permintaan');
        $this->db->join('tbl_barang', 'tbl_detail_permintaan.kode_barang = tbl_barang.kode_barang');
        $this->db->join('tbl_user', 'tbl_user.id_user = tbl_detail_permintaan.id_user');
        $this->db->where('tbl_detail_permintaan.id_permintaan', $id_permintaan);

        $query = $this->db->get();
        return $query->row_array();
    }

    public function get_detail_pengeluaran($id_pengeluaran)
    {
        $sql = "
            SELECT
                tbl_pengeluaran.id_pengeluaran,
                tbl_pengeluaran.tgl_pengeluaran,
                tbl_batch.tgl_pengadaan,
                tbl_barang.kode_barang,
                tbl_barang.nama_barang,
                tbl_barang.satuan,
                tbl_detail_pengeluaran.jumlah_pengeluaran,
                tbl_detail_pengeluaran.harga,
                tbl_detail_pengeluaran.no_batch
            FROM
                tbl_barang
            INNER JOIN tbl_detail_pengeluaran 
                ON tbl_barang.kode_barang = tbl_detail_pengeluaran.kode_barang
            INNER JOIN tbl_pengeluaran 
                ON tbl_pengeluaran.id_pengeluaran = tbl_detail_pengeluaran.id_pengeluaran
            INNER JOIN tbl_batch 
                ON tbl_batch.no_batch = tbl_detail_pengeluaran.no_batch
            INNER JOIN tbl_trans_barang 
                ON tbl_trans_barang.id_pengeluaran = tbl_detail_pengeluaran.id_pengeluaran 
                AND tbl_trans_barang.kode_barang = tbl_detail_pengeluaran.kode_barang 
                AND tbl_trans_barang.kode_barang = tbl_batch.kode_barang
            WHERE tbl_pengeluaran.id_pengeluaran = ?
            GROUP BY tbl_batch.tgl_pengadaan, tbl_barang.kode_barang, tbl_detail_pengeluaran.no_batch
            ORDER BY tbl_batch.tgl_pengadaan ASC
        ";

        $query = $this->db->query($sql, array($id_pengeluaran));
        return $query->result();
    }


    public function get_pengeluaran_by_id($id_pengeluaran)
    {
        $this->db->select('*');
        $this->db->from('tbl_pengeluaran');
        $this->db->join('tbl_detail_pengeluaran', 'tbl_pengeluaran.id_pengeluaran = tbl_detail_pengeluaran.id_pengeluaran');
        $this->db->where('tbl_detail_pengeluaran.id_pengeluaran', $id_pengeluaran);
        return $this->db->get()->row_array();
    }

    public function getPermintaanUnitSudah()
    {
        $this->db->select('
            tbl_detail_pengeluaran.id_pengeluaran,
            tbl_pengeluaran.tgl_pengeluaran,
            tbl_barang.kode_barang,
            tbl_barang.nama_barang,
            tbl_barang.satuan,
            tbl_detail_pengeluaran.jumlah_pengeluaran,
            tbl_detail_pengeluaran.harga,
            tbl_detail_permintaan.id_permintaan,
            tbl_detail_permintaan.tgl_permintaan,
            tbl_detail_permintaan.status,
            tbl_detail_permintaan.stat_permintaan,
            tbl_user.unit_asal,
            tbl_user.id_user,
            tbl_user.id_unit,
            tbl_unit_name.id,
            tbl_unit_name.nama_unit
        ');
        $this->db->from('tbl_barang');
        $this->db->join('tbl_detail_pengeluaran', 'tbl_barang.kode_barang = tbl_detail_pengeluaran.kode_barang');
        $this->db->join('tbl_pengeluaran', 'tbl_pengeluaran.id_pengeluaran = tbl_detail_pengeluaran.id_pengeluaran');
        $this->db->join('tbl_detail_permintaan', 'tbl_detail_permintaan.id_permintaan = tbl_pengeluaran.id_permintaan');
        $this->db->join('tbl_user', 'tbl_user.id_user = tbl_detail_permintaan.id_user');
        $this->db->join('tbl_unit_name', 'tbl_unit_name.id = tbl_user.id_unit');
        $this->db->where_in('tbl_detail_permintaan.stat_permintaan', [1, 2, 4]);
        $this->db->where('tbl_pengeluaran.is_active', 'yes');
        $this->db->group_by('tbl_detail_pengeluaran.id_pengeluaran, tbl_detail_permintaan.id_permintaan');
        $this->db->order_by('tbl_pengeluaran.tgl_pengeluaran', 'DESC');
        $query = $this->db->get();
        return $query->result_array();
    }


    public function getPermintaanUnitRiwayat()
    {
        $this->db->select('
            tbl_detail_permintaan.id_permintaan
            , tbl_detail_permintaan.tgl_permintaan
            , tbl_detail_permintaan.status
            , tbl_detail_permintaan.stat_permintaan
            , tbl_detail_permintaan.id_unit
            , tbl_unit_name.nama_unit
        ');
        $this->db->from('tbl_detail_permintaan');
        $this->db->join('tbl_unit_name', 'tbl_detail_permintaan.id_unit = tbl_unit_name.id', 'left');
        $this->db->join('tbl_user', 'tbl_detail_permintaan.id_user = tbl_user.id_user', 'left');
        $this->db->where_in('tbl_detail_permintaan.stat_permintaan', [1, 2, 4]);
        $this->db->group_by('tbl_detail_permintaan.id_permintaan');
        $this->db->order_by('tbl_detail_permintaan.tgl_permintaan', 'DESC');
        $query = $this->db->get();
        return $query->result_array();
    }


    public function getDetailPermintaanUnitPengeluaran($id_pengeluaran)
    {
        $this->db->select('
                        tbl_pengeluaran.id_pengeluaran
                        , tbl_pengeluaran.tgl_pengeluaran
                        , tbl_pengeluaran.id_permintaan
                        , tbl_unit_name.nama_unit
                        , tbl_detail_pengeluaran.kode_barang
                        , tbl_barang.nama_barang
                        , tbl_detail_pengeluaran.jumlah_pengeluaran
        ');
        $this->db->from('tbl_detail_pengeluaran');
        $this->db->join('tbl_pengeluaran', 'tbl_detail_pengeluaran.id_pengeluaran = tbl_pengeluaran.id_pengeluaran', 'left');
        $this->db->join('tbl_user', 'tbl_pengeluaran.id_user = tbl_user.id_user', 'left');
        $this->db->join('tbl_barang', 'tbl_detail_pengeluaran.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->join('tbl_unit_name', 'tbl_user.id_unit = tbl_unit_name.id', 'inner');
        $this->db->where('tbl_pengeluaran.id_pengeluaran', $id_pengeluaran);
        $query = $this->db->get();
        return $query->result();
    }

    public function get_pengeluaran_by_idPL($id_pengeluaran)
    {
        $this->db->select('tbl_pengeluaran.*, tbl_unit_name.nama_unit');
        $this->db->from('tbl_pengeluaran');
        $this->db->join('tbl_user', 'tbl_pengeluaran.id_user = tbl_user.id_user', 'left');
        $this->db->join('tbl_unit_name', 'tbl_user.id_unit = tbl_unit_name.id', 'inner');
        $this->db->where('tbl_pengeluaran.id_pengeluaran', $id_pengeluaran);
        $this->db->order_by('tbl_pengeluaran.tgl_pengeluaran', 'DESC');
        return $this->db->get()->row_array();
    }


    public function getPermintaanDetailById($id_permintaan)
    {
        $this->db->select('tbl_detail_permintaan.id_permintaan,
                    tbl_detail_pengeluaran.id_pengeluaran,
                    tbl_detail_permintaan.kode_barang, 
                    tbl_barang.nama_barang, 
                    tbl_detail_permintaan.jumlah_permintaan, 
                    tbl_detail_permintaan.status, 
                    tbl_detail_pengadaan.no_batch, 
                    tbl_detail_pengadaan.harga, 
                    tbl_pengadaan.tgl_pengadaan, 
                    tbl_detail_permintaan.id_user,   
                    tbl_barang.stok_global,
                    tbl_unit_name.nama_unit,
                    tbl_detail_permintaan.id_unit');
        $this->db->from('tbl_detail_pengadaan');
        $this->db->join('tbl_barang', 'tbl_detail_pengadaan.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->join('tbl_detail_permintaan', 'tbl_detail_permintaan.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->join('tbl_pengadaan', 'tbl_detail_pengadaan.id_pengadaan = tbl_pengadaan.id_pengadaan', 'left');
        $this->db->join('tbl_user', 'tbl_detail_permintaan.id_unit = tbl_user.id_unit', 'left');
        $this->db->join('tbl_unit_name', 'tbl_detail_permintaan.id_unit = tbl_unit_name.id', 'left');
        $this->db->join('tbl_detail_pengeluaran', 'tbl_detail_pengeluaran.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->join('tbl_pengeluaran', 'tbl_detail_pengeluaran.id_pengeluaran = tbl_pengeluaran.id_pengeluaran', 'left');
        $this->db->where('tbl_detail_permintaan.id_permintaan', $id_permintaan);
        $this->db->group_by('tbl_detail_permintaan.id_permintaan, 
                                tbl_detail_permintaan.kode_barang');
        $query = $this->db->get();
        return $query->result_array();
    }


    public function getPermintaanById($id_permintaan)
    {
        $query = $this->db->query("
            SELECT *
            FROM `gudang-rsmdj`.`tbl_detail_permintaan`
            INNER JOIN `gudang-rsmdj`.`tbl_batch` 
                ON (`tbl_detail_permintaan`.`kode_barang` = `tbl_batch`.`kode_barang`)
            INNER JOIN `gudang-rsmdj`.`tbl_user` 
                ON (`tbl_detail_permintaan`.`id_user` = `tbl_user`.`id_user`)
            INNER JOIN `gudang-rsmdj`.`tbl_barang` 
                ON (`tbl_barang`.`kode_barang` = `tbl_batch`.`kode_barang`)
            INNER JOIN `gudang-rsmdj`.`tbl_pengadaan` 
                ON (`tbl_pengadaan`.`id_pengadaan` = `tbl_batch`.`id_pengadaan`)
            WHERE (`tbl_detail_permintaan`.`id_permintaan` = '$id_permintaan')
            GROUP BY `tbl_batch`.`kode_barang`
        ");

        return $query->result_array();
    }

    public function get_barang_unit($kode_barang, $id_unit)
    {
        $this->db->select('tbl_barang_unit.kode_barang, tbl_barang.nama_barang, tbl_barang.stok_global, tbl_barang_unit.stok_unit, tbl_barang_unit.id_user, tbl_barang_unit.id_unit');
        $this->db->from('tbl_barang_unit');
        $this->db->join('tbl_barang', 'tbl_barang_unit.kode_barang = tbl_barang.kode_barang', 'inner');
        $this->db->where('tbl_barang_unit.kode_barang', $kode_barang);
        $this->db->where('tbl_barang_unit.id_unit', $id_unit);
        $this->db->group_by('tbl_barang_unit.kode_barang, tbl_barang_unit.id_unit');

        $query = $this->db->get();
        return $query->result_array();
    }

    public function getPermintaanDetailByKodeBarangAndUser($kode_barang, $id_user)
    {
        $this->db->select('tbl_detail_permintaan.kode_barang, 
                           tbl_barang.nama_barang, 
                           tbl_detail_permintaan.status, 
                           tbl_detail_permintaan.stat_opname, 
                           SUM(tbl_detail_pengeluaran.jumlah_pengeluaran) AS stok_unit, 
                           tbl_user.unit_asal, 
                           tbl_pengeluaran.id_pengeluaran, 
                           tbl_user.id_user');
        $this->db->from('tbl_detail_pengeluaran');
        $this->db->join('tbl_barang', 'tbl_detail_pengeluaran.kode_barang = tbl_barang.kode_barang', 'right');
        $this->db->join('tbl_pengeluaran', 'tbl_detail_pengeluaran.id_pengeluaran = tbl_pengeluaran.id_pengeluaran', 'inner');
        $this->db->join('tbl_detail_permintaan', 'tbl_detail_permintaan.kode_barang = tbl_barang.kode_barang AND tbl_pengeluaran.id_permintaan = tbl_detail_permintaan.id_permintaan', 'right');
        $this->db->join('tbl_user', 'tbl_detail_permintaan.id_user = tbl_user.id_user', 'inner');
        $this->db->where('tbl_detail_permintaan.kode_barang', $kode_barang);
        $this->db->where('tbl_user.id_user', $id_user);
        $this->db->where('tbl_detail_permintaan.stat_opname <= 0');
        $this->db->group_by('tbl_detail_permintaan.kode_barang', 'tbl_user.id_user');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function insert_detail_pengeluaran($data)
    {
        $this->db->insert('tbl_detail_pengeluaran', $data);
    }

    public function insert_barang_unit($data)
    {
        $this->db->insert('tbl_barang_unit', $data);
    }

    public function insert_penerimaan_unit($data)
    {
        $this->db->insert('tbl_penerimaan_unit', $data);
        if ($this->db->affected_rows() <= 0) {
            log_message('error', 'Insert pengadaan failed: ' . $this->db->last_query());
            return false;
        }
        return true;
    }

    public function insert_detail_penerimaan_unit($data)
    {
        $this->db->insert('tbl_detail_penerimaan_unit', $data);
        if ($this->db->affected_rows() > 0) {
            return true;
        } else {
            log_message('error', 'Insert detail_pengadaan failed: ' . $this->db->last_query());
            return false;
        }
    }

    public function insert_pengeluaran($data)
    {
        $this->db->insert('tbl_pengeluaran', $data);
    }

    public function getDetailPengeluaranById($id_pengeluaran)
    {
        $this->db->where('id_pengeluaran', $id_pengeluaran);
        $query = $this->db->get('tbl_detail_pengeluaran');
        return $query->result_array();
    }

    public function get_barang_by_kode($kode_barang, $id_unit)
    {
        $this->db->where('kode_barang', $kode_barang);
        $this->db->where('id_unit', $id_unit);
        $query = $this->db->get('tbl_barang_unit');
        return $query->row_array();
    }

    public function getPengeluaranById($id_pengeluaran)
    {
        $this->db->where('id_pengeluaran', $id_pengeluaran);
        $query = $this->db->get('tbl_pengeluaran');
        return $query->row_array();
    }

    public function deleteDetailPengeluaran($id_pengeluaran)
    {
        $this->db->where('id_pengeluaran', $id_pengeluaran);
        $this->db->delete('tbl_detail_pengeluaran');
    }

    public function deletePengeluaran($id_pengeluaran)
    {
        $this->db->where('id_pengeluaran', $id_pengeluaran);
        $this->db->delete('tbl_pengeluaran');
    }

    public function simpan_trans($keranjang_pengeluaran, $data_pengeluaran)
    {

        $this->db->insert('tbl_trans', $data_pengeluaran);
    }

    public function cekUnitAsal($id_user)
    {
        $this->db->where('id_unit', $id_user);
        $query = $this->db->get('tbl_user');
        return $query->result_array();
    }

    public function simpanDataPengeluaran($keranjang_pengeluaran, $data_pengeluaran)
    {
        foreach ($keranjang_pengeluaran as $item) {
            $kode = $item['kode_barang'] ?? null;
            $qty  = isset($item['jumlahDisetujui']) ? (int)$item['jumlahDisetujui'] : (int)($item['jumlah_pengeluaran'] ?? 0);

            if (!$kode) return false;
            if ($qty <= 0) continue;

            if (!$this->cekStokBatch($kode, $qty)) {
                return false;
            }
        }

        $this->db->insert('tbl_pengeluaran', $data_pengeluaran);
        if ($this->db->error()['code']) {
            return false;
        }

        return true;
    }

    // public function simpanDataPengeluaran(array $keranjang_pengeluaran, array $data_pengeluaran)
    // {
    //     $valid = [];
    //     foreach ($keranjang_pengeluaran as $it) {
    //         $kode = $it['kode_barang'] ?? null;
    //         $qty  = isset($it['jumlahDisetujui']) ? (int)$it['jumlahDisetujui'] : 0;
    //         if (!$kode || $qty <= 0) continue;
    //         $valid[] = ['kode_barang' => $kode, 'jumlah_pengeluaran' => $qty];
    //     }

    //     if (empty($valid)) {
    //         log_message('error', 'simpanDataPengeluaran: tidak ada item valid .');
    //         return false;
    //     }

    //     // 2) Cek stok cukup untuk semua item (sebelum insert)
    //     foreach ($valid as $row) {
    //         if (!$this->cekStokBatch($row['kode_barang'], $row['jumlah_pengeluaran'])) {
    //             log_message('error', 'simpanDataPengeluaran: stok kurang untuk ' . $row['kode_barang'] . ' qty=' . $row['jumlah_pengeluaran']);
    //             return false;
    //         }
    //     }

    //     // 3) Insert header
    //     $this->db->insert('tbl_pengeluaran', $data_pengeluaran);
    //     if ($this->db->error()['code']) {
    //         log_message('error', 'simpanDataPengeluaran: header ERR ' . json_encode($this->db->error()));
    //         return false;
    //     }

    //     // 4) Insert detail
    //     foreach ($valid as $row) {
    //         $detail = [
    //             'id_pengeluaran'     => $data_pengeluaran['id_pengeluaran'],
    //             'kode_barang'        => $row['kode_barang'],
    //             'jumlah_pengeluaran' => $row['jumlah_pengeluaran'],
    //             // tambahkan kolom lain jika ada: harga, satuan, dsb.
    //         ];
    //         $this->db->insert('tbl_detail_pengeluaran', $detail);
    //         if ($this->db->error()['code']) {
    //             log_message('error', 'simpanDataPengeluaran: detail ERR ' . json_encode($this->db->error()) . ' last_q=' . $this->db->last_query());
    //             return false;
    //         }
    //     }

    //     return true;
    // }


    public function getStatPermintaanBef($id_permintaan)
    {
        return $this->db->select('*')
            ->from('tbl_detail_permintaan')
            ->where('id_permintaan', $id_permintaan)
            ->get()
            ->row_array();
    }

    /** Lock and load all detail rows while a request is being issued. */
    public function getPermintaanDetailsForUpdate($id_permintaan)
    {
        return $this->db->query(
            'SELECT id_permintaan, kode_barang, id_user, id_unit, jumlah_permintaan,
                    jumlah_disetujui, status, stat_permintaan
             FROM tbl_detail_permintaan
             WHERE id_permintaan = ?
             FOR UPDATE',
            [$id_permintaan]
        )->result_array();
    }

    public function updateStatusPermintaanBef($id_permintaan, $kode_barang, $jumlah_pengeluaran)
    {
        $this->db->trans_start();
        $stat = 'belum';
        $stat_opname = 0;
        $stat_permintaan = 4;
        $data = array(
            'status' => $stat,
            'stat_permintaan' => $stat_permintaan,
            'jumlah_disetujui' => $jumlah_pengeluaran,
            'stat_opname' => $stat_opname
        );

        $this->db->set($data);
        $this->db->where('id_permintaan', $id_permintaan);
        $this->db->where('kode_barang', $kode_barang);
        $this->db->update('tbl_detail_permintaan');

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }

    public function updateStatusPermintaan($id_permintaan, $kode_barang, $jumlah_pengeluaran)
    {
        $ownsTransaction = !$this->db->trans_active();
        if ($ownsTransaction) $this->db->trans_begin();
        $stat = 'sudah';
        $stat_opname = 0;
        $stat_permintaan = 1;
        $data = array(
            'status' => $stat,
            'stat_permintaan' => $stat_permintaan,
            'jumlah_disetujui' => $jumlah_pengeluaran,
            'stat_opname' => $stat_opname
        );

        $this->db->set($data);
        $this->db->where('id_permintaan', $id_permintaan);
        $this->db->where('kode_barang', $kode_barang);
        $this->db->update('tbl_detail_permintaan');

        if ($this->db->trans_status() === FALSE) {
            if ($ownsTransaction) $this->db->trans_rollback();
            return FALSE;
        }
        return $ownsTransaction ? $this->db->trans_commit() : TRUE;
    }

    public function tolakPermintaanUnit($id_permintaan, $alsn_tolak)
    {
        $this->db->trans_start();
        $stat_permintaan = 2;
        $data = array(
            'stat_permintaan' => $stat_permintaan,
            'alsn_tolak' => $alsn_tolak
        );

        $this->db->set($data);
        $this->db->where('id_permintaan', $id_permintaan);
        $this->db->update('tbl_detail_permintaan');

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }

    public function insert_or_update_barang_unit($data_barang_unit)
    {
        $kode_barang = $data_barang_unit['kode_barang'];
        $id_user = $data_barang_unit['id_user'];
        $jumlah_pengeluaran = $data_barang_unit['stok_unit'];
        $no_batch = $data_barang_unit['no_batch'];
        $id_unit = $data_barang_unit['id_unit'];

        $this->db->where('kode_barang', $kode_barang);
        $this->db->where('id_unit', $id_unit);
        $query = $this->db->get('tbl_barang_unit');

        if ($query->num_rows() > 0) {
            $this->updateBarangUnit($kode_barang, $id_user, $id_unit, $no_batch, $jumlah_pengeluaran);
        } else {
            $this->db->insert('tbl_barang_unit', $data_barang_unit);
        }
    }


    public function updateBarangUnit($kode_barang, $id_user, $id_unit, $no_batch, $jumlah_pengeluaran)
    {
        $ownsTransaction = !$this->db->trans_active();
        if ($ownsTransaction) $this->db->trans_begin();
        $barang = $this->get_barang_by_kode($kode_barang, $id_unit);

        if ($barang) {
            $stok_unit = $barang['stok_unit'];
            $stok_unit += $jumlah_pengeluaran;

            $this->db->set('stok_unit', $stok_unit);
            $this->db->set('no_batch', $no_batch);
            $this->db->where('kode_barang', $kode_barang);
            $this->db->where('id_unit', $id_unit);
            $this->db->update('tbl_barang_unit');
        }

        if ($this->db->trans_status() === FALSE) {
            if ($ownsTransaction) $this->db->trans_rollback();
            return FALSE;
        }
        return $ownsTransaction ? $this->db->trans_commit() : TRUE;
    }

    public function ambilHargaBarang($kode_barang, $no_batch)
    {
        $query = $this->db->select('harga')
            ->from('tbl_batch')
            ->where('kode_barang', $kode_barang)
            ->where('no_batch', $no_batch)
            ->get();

        if ($query->num_rows() > 0) {
            $row = $query->row();
            return $row->harga;
        } else {
            return 0;
        }
    }

    public function get_idTrans()
    {
        $this->db->select_max('id_trans', 'id');
        $query = $this->db->get('tbl_trans_barang');
        return $query->row();
    }

    // public function kurangiStokBatch($kode_barang, $jumlah_pengeluaran, $id_pengeluaran, $tgl_pengeluaran, $id_user, $id_unit)
    // {
    //     $query = $this->db->select('no_batch, stok_batch')
    //         ->from('tbl_batch')
    //         ->where('kode_barang', $kode_barang)
    //         ->where('stok_batch >', 0)
    //         ->order_by('tgl_pengadaan', 'ASC')
    //         ->get();

    //     $sisa_pengeluaran = $jumlah_pengeluaran;
    //     $date = date('Y');
    //     $last_id = $this->get_last_id();

    //     $next_id = $last_id + 1;
    //     $id_transaksi = 'TR' . $date . str_pad($next_id, 8, '0', STR_PAD_LEFT);

    //     $bef_stok = 0;

    //     foreach ($query->result() as $batch) {
    //         $pengeluaran = min($batch->stok_batch, $sisa_pengeluaran);

    //         $bef_stok = $batch->stok_batch;

    //         $this->db->set('stok_batch', 'stok_batch - ' . $pengeluaran, false)
    //             ->where('no_batch', $batch->no_batch)
    //             ->where('kode_barang', $kode_barang)
    //             ->update('tbl_batch');

    //         $data_detail_pengeluaran = array(
    //             'id_pengeluaran' => $id_pengeluaran,
    //             'kode_barang' => $kode_barang,
    //             'jumlah_pengeluaran' => $pengeluaran,
    //             'harga' => $this->ambilHargaBarang($kode_barang, $batch->no_batch),
    //             'no_batch' => $batch->no_batch,
    //         );

    //         $data_transaksi = array(
    //             'id_trans' => $id_transaksi,
    //             'id_pengeluaran' => $id_pengeluaran,
    //             'tgl_trans' => $tgl_pengeluaran,
    //             'kode_barang' => $kode_barang,
    //             'jml_pengeluaran' => $jumlah_pengeluaran,
    //             'jml_masuk' => 0,
    //             'harga' => $this->ambilHargaBarang($kode_barang, $batch->no_batch),
    //             'no_batch' => $batch->no_batch,
    //             'stok_batch' => $bef_stok,
    //             'sisa' => $bef_stok - $jumlah_pengeluaran,
    //             'jenis_trans' => '2'
    //         );
    //         $this->db->insert('tbl_detail_pengeluaran', $data_detail_pengeluaran);
    //         $this->db->insert('tbl_trans_barang', $data_transaksi);

    //         $this->insert_or_update_barang_unit([
    //             'tgl_masuk_unit' => $tgl_pengeluaran,
    //             'kode_barang'    => $kode_barang,
    //             'no_batch'       => $batch->no_batch,
    //             'stok_unit'      => $jumlah_pengeluaran,
    //             'id_user'        => $id_user,
    //             'id_unit'        => $id_unit
    //         ]);

    //         $sisa_pengeluaran -= $pengeluaran;

    //         if ($sisa_pengeluaran <= 0) {
    //             break;
    //         }
    //     }
    // }

    public function kurangiStokBatch($kode_barang, $jumlah_pengeluaran, $id_pengeluaran, $tgl_pengeluaran, $id_user, $id_unit)
    {
        $ownsTransaction = !$this->db->trans_active();
        if ($ownsTransaction) $this->db->trans_begin();

        // Ambil batch FIFO + kunci barisnya
        $batches = $this->db->query("
        SELECT no_batch, stok_batch, tgl_pengadaan
        FROM tbl_batch
        WHERE kode_barang = ?
          AND stok_batch > 0
        ORDER BY tgl_pengadaan ASC, no_batch ASC
        FOR UPDATE
    ", [$kode_barang])->result();

        $sisa_pengeluaran = (int)$jumlah_pengeluaran;

        // Buat 1 id_trans untuk 1 transaksi pengeluaran (boleh dipakai di banyak row)
        $date = date('Y');
        $last_id = $this->get_last_id();            // pastikan aman dari race; idealnya pakai AUTO_INCREMENT
        $next_id = $last_id + 1;
        $id_transaksi = 'TR' . $date . str_pad($next_id, 8, '0', STR_PAD_LEFT);

        foreach ($batches as $batch) {
            if ($sisa_pengeluaran <= 0) break;

            $ambil = min($batch->stok_batch, $sisa_pengeluaran);
            if ($ambil <= 0) continue;

            $bef_stok = (int)$batch->stok_batch;

            // Update stok batch
            $this->db->set('stok_batch', 'stok_batch - ' . (int)$ambil, false)
                ->where('no_batch', $batch->no_batch)
                ->where('kode_barang', $kode_barang)
                ->update('tbl_batch');

            // Detail pengeluaran (CATAT per-batch!)
            $this->db->insert('tbl_detail_pengeluaran', [
                'id_pengeluaran'      => $id_pengeluaran,
                'kode_barang'         => $kode_barang,
                'jumlah_pengeluaran'  => $ambil, // <-- per-batch
                'harga'               => $this->ambilHargaBarang($kode_barang, $batch->no_batch),
                'no_batch'            => $batch->no_batch,
            ]);

            // Log transaksi (CATAT per-batch!)
            $hargaBatch = $this->ambilHargaBarang($kode_barang, $batch->no_batch);
            $this->db->insert('tbl_trans_barang', [
                'id_trans'        => $id_transaksi,
                'id_pengeluaran'  => $id_pengeluaran,
                'tgl_trans'       => $tgl_pengeluaran,
                'kode_barang'     => $kode_barang,
                'jml_pengeluaran' => $ambil,             // <-- per-batch (BUKAN total)
                'jml_masuk'       => 0,
                'harga'           => $hargaBatch,
                'no_batch'        => $batch->no_batch,
                'stok_batch'      => $bef_stok,
                'sisa'            => $bef_stok - $ambil, // <-- per-batch
                'jenis_trans'     => 2
            ]);

            // Update stok unit penerima per-batch
            $this->insert_or_update_barang_unit([
                'tgl_masuk_unit' => $tgl_pengeluaran,
                'kode_barang'    => $kode_barang,
                'no_batch'       => $batch->no_batch,
                'stok_unit'      => $ambil,     // <-- per-batch
                'id_user'        => $id_user,
                'id_unit'        => $id_unit
            ]);

            $sisa_pengeluaran -= $ambil;
        }

        // Kalau stok tidak cukup, bisa pilih: rollback atau lanjutkan partial
        if ($sisa_pengeluaran > 0) {
            if ($ownsTransaction) $this->db->trans_rollback();
            return ['ok' => false, 'msg' => 'Stok tidak mencukupi. Sisa belum terpenuhi: ' . $sisa_pengeluaran];
        }

        if ($this->db->trans_status() === false) {
            if ($ownsTransaction) $this->db->trans_rollback();
            return ['ok' => false, 'msg' => 'Gagal simpan transaksi.'];
        }
        if ($ownsTransaction && !$this->db->trans_commit()) {
            return ['ok' => false, 'msg' => 'Gagal simpan transaksi.'];
        }
        return ['ok' => true, 'id_trans' => $id_transaksi];
    }

    public function cekStokBatch($kode_barang, $jumlah_pengeluaran)
    {
        $qty = (int)$jumlah_pengeluaran;
        if ($qty <= 0) {
            return TRUE; // qty 0 tidak perlu cek stok
        }

        $row = $this->db->select('COALESCE(SUM(stok_batch),0) AS total_stok', false)
            ->from('tbl_batch')
            ->where('kode_barang', $kode_barang)
            ->where('stok_batch >', 0)
            ->get()
            ->row();

        $total_stok = (int)($row->total_stok ?? 0);
        return $total_stok >= $qty;
    }



    public function cekStokGlobal($kode_barang, $jumlah_pengeluaran)
    {
        $query = $this->db->select('SUM(stok_batch) as total_stok')
            ->from('tbl_batch')
            ->where('kode_barang', $kode_barang)
            ->get();

        if ($query->num_rows() > 0) {
            $row = $query->row();
            $total_stok = $row->total_stok;
            if ($total_stok >= $jumlah_pengeluaran) {
                return TRUE;
            }
        }
        return FALSE;
    }

    public function kurangiStokGlobal($kode_barang, $jumlah_pengeluaran)
    {
        $this->db->set('stok_global', 'stok_global - ' . $jumlah_pengeluaran, false)
            ->where('kode_barang', $kode_barang)
            ->update('tbl_barang');
    }


    public function cekKekuranganStokKeranjangSimple(array $keranjang): array
    {
        $items = [];

        foreach ($keranjang as $it) {
            $kode = $it['kode_barang'] ?? null;
            $jml  = isset($it['jumlahDisetujui']) ? (int)$it['jumlahDisetujui'] : 0;
            if (!$kode || $jml <= 0) continue;

            // total stok tersedia (sum stok_batch > 0)
            $row  = $this->db->select_sum('stok_batch', 'stok')
                ->from('tbl_batch')
                ->where('kode_barang', $kode)
                ->where('stok_batch >', 0)
                ->get()->row();
            $stok = (int)($row->stok ?? 0);

            if ($stok < $jml) {
                $items[] = [
                    'nama_barang' => $this->getNamaBarang($kode) ?: $kode,
                    'keterangan'  => 'Stok gudang tidak cukup, harap kembalikan ke gudang'
                ];
            }
        }

        return $items; // kosong = aman
    }

    public function getNamaBarang($kode_barang): string
    {
        return (string) $this->db->select('nama_barang')
            ->from('tbl_barang')
            ->where('kode_barang', $kode_barang)
            ->get()->row('nama_barang');
    }


    public function cariKodeBarangLain($kode_barang, $jumlah_kekurangan)
    {
        $query = $this->db->select('tbl_batch.no_batch')
            ->from('tbl_batch')
            ->join('tbl_pengadaan', 'tbl_batch.id_pengadaan = tbl_pengadaan.id_pengadaan')
            ->where('tbl_batch.kode_barang', $kode_barang)
            ->where('tbl_batch.stok_batch >=', $jumlah_kekurangan)
            ->order_by('tbl_pengadaan.tgl_pengadaan', 'ASC')
            ->limit(1)
            ->get();

        if ($query->num_rows() > 0) {
            $batch = $query->row();
            $this->db->set('stok_batch', 'stok_batch - ' . $jumlah_kekurangan, false)
                ->where('no_batch', $batch->no_batch)
                ->update('tbl_batch');
        } else {
            echo '<script>alert("Stok barang kosong atau tidak mencukupi!");</script>';
        }
    }
}
