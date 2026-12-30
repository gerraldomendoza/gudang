<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Barang_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    var $table = 'tbl_barang_unit';
    var $column_order = [
        'tbl_barang_unit.kode_barang',   // index 0
        'tbl_barang.nama_barang',        // index 1
        'tbl_barang_unit.stok_unit',     // index 2
        'tbl_unit_name.nama_unit'        // index 3
    ];
    var $column_search = ['tbl_barang_unit.kode_barang', 'tbl_barang.nama_barang'];
    var $order = ['tbl_barang_unit.kode_barang' => 'asc'];


    private function _get_datatables_query_stok_unit()
    {
        $id_unit = $this->session->userdata('id_unit');
        // $this->db->select('tbl_barang_unit.id
        //             , tbl_barang_unit.kode_barang
        //             , tbl_barang_unit.no_batch
        //             , tbl_barang.nama_barang                
        //             , tbl_barang_unit.stok_unit
        //             , tbl_barang_unit.id_unit
        //             , tbl_unit_name.nama_unit');

        $this->db->select('
                            tbl_barang_unit.id,
                            tbl_barang_unit.kode_barang,
                            tbl_barang_unit.no_batch,
                            tbl_barang.nama_barang,                
                            tbl_barang_unit.stok_unit,
                            tbl_barang_unit.id_unit,
                            tbl_unit_name.nama_unit,
                            CASE 
                                WHEN dup.total IS NULL THEN 0
                                WHEN dup.total_null > 0 AND tbl_barang_unit.no_batch IS NULL THEN 1
                                WHEN dup.total_null = 0 THEN 1
                                ELSE 0
                            END as can_delete
                        ', FALSE);
        $this->db->from($this->table);
        $this->db->join('tbl_barang', 'tbl_barang_unit.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->join('tbl_unit_name', 'tbl_unit_name.id = tbl_barang_unit.id_unit', 'left');
        $this->db->join(
            '(SELECT 
                kode_barang,
                COUNT(*) as total,
                SUM(CASE WHEN no_batch IS NULL THEN 1 ELSE 0 END) as total_null
                FROM tbl_barang_unit
                WHERE id_unit = ' . $id_unit . '
                GROUP BY kode_barang
                HAVING COUNT(*) > 1) dup',
            'dup.kode_barang = tbl_barang_unit.kode_barang',
            'left',
            FALSE
        );
        $this->db->where('tbl_barang_unit.id_unit', $id_unit);
        // $this->db->group_by('tbl_barang_unit.kode_barang', 'tbl_barang_unit.no_batch');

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

    public function getStokUnitDatatable()
    {
        $this->_get_datatables_query_stok_unit();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        return $this->db->get()->result();
    }

    public function countAllStokUnit()
    {
        $id_unit = $this->session->userdata('id_unit');
        $this->db->from('tbl_barang_unit');
        $this->db->where('id_unit', $id_unit);
        return $this->db->count_all_results();
    }

    public function countFilteredStokUnit()
    {
        $this->_get_datatables_query_stok_unit();
        return $this->db->get()->num_rows();
    }



    var $tableJenis = 'tbl_jenis_barang';
    var $column_orderJenis = ['id', 'nama_jenis'];
    var $column_searchJenis = ['id', 'nama_jenis'];
    var $orderJenis = ['id' => 'asc'];


    private function _get_datatables_query_jenis_barang()
    {
        $this->db->select('*');
        $this->db->from($this->tableJenis);

        $i = 0;
        foreach ($this->column_searchJenis as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
                if (count($this->column_searchJenis) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }

        if (isset($_POST['order'])) {
            $this->db->order_by(
                $this->column_orderJenis[$_POST['order']['0']['column']],
                $_POST['order']['0']['dir']
            );
        } else if ($this->orderJenis) {
            $this->db->order_by(key($this->orderJenis), $this->orderJenis[key($this->orderJenis)]);
        }
    }

    public function getJenisDatatable()
    {
        $this->_get_datatables_query_jenis_barang();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        return $this->db->get()->result();
    }

    public function countAllJenis()
    {
        $this->db->from($this->tableJenis);
        return $this->db->count_all_results();
    }

    public function countFilteredJenis()
    {
        $this->_get_datatables_query_jenis_barang();
        return $this->db->get()->num_rows();
    }

    var $tblBarang = 'tbl_barang';
    var $column_orderBarang = ['id', 'nama_barang'];
    var $column_searchBarang = ['id', 'nama_barang', 'kode_barang'];
    var $orderBarang = ['id' => 'asc'];


    private function _get_datatables_query_barang()
    {
        $tahun = date('Y') - 1;

        $this->db->select("
        tbl_barang.id,
        tbl_barang.kode_barang,
        tbl_barang.nama_barang,
        tbl_barang.stok_global,
        COALESCE(SUM(tbl_detail_pengadaan.jml_pengadaan), 0) AS total_pengadaan,
        COALESCE((SUM(tbl_detail_pengadaan.jml_pengadaan) / 12) * 1.5, 0) AS buffer_stok,
        {$tahun} AS tahun
        ", FALSE);
        $this->db->from('tbl_barang');
        $this->db->join('tbl_detail_pengadaan', 'tbl_detail_pengadaan.kode_barang = tbl_barang.kode_barang', 'LEFT');
        $this->db->join('tbl_pengadaan', "tbl_pengadaan.id_pengadaan = tbl_detail_pengadaan.id_pengadaan AND YEAR(tbl_pengadaan.tgl_pengadaan) = '$tahun'", 'LEFT');
        $this->db->group_by('tbl_barang.kode_barang, tbl_barang.nama_barang, tbl_barang.stok_global');
        $this->db->order_by('total_pengadaan', 'DESC');

        $i = 0;
        foreach ($this->column_searchBarang as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
                if (count($this->column_searchBarang) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }

        if (isset($_POST['order'])) {
            $this->db->order_by(
                $this->column_orderBarang[$_POST['order']['0']['column']],
                $_POST['order']['0']['dir']
            );
        } else if ($this->orderBarang) {
            $this->db->order_by(key($this->orderBarang), $this->orderBarang[key($this->orderBarang)]);
        }
    }

    public function getBarangDatatable()
    {
        $this->_get_datatables_query_barang();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        return $this->db->get()->result();
    }

    public function countAllBarang()
    {
        $this->_get_datatables_query_barang();
        return $this->db->count_all_results();
    }

    public function countFilteredBarang()
    {
        $this->_get_datatables_query_barang();
        return $this->db->get()->num_rows();
    }

    public function updateKodeBarangBaru($kode_barang, $kode_barang_baru)
    {
        $this->db->trans_begin();

        // Urutkan child -> parent (tbl_barang terakhir)
        $tables = [
            // detail/child & transaksi
            'tbl_barang_unit',
            'tbl_batch',
            'tbl_detail_adendum',
            'tbl_detail_kontrak',
            'tbl_detail_penerimaan_unit',
            'tbl_detail_pengadaan',
            'tbl_detail_pengeluaran',
            'tbl_detail_pengeluaran_unit',
            'tbl_detail_permintaan',
            'tbl_detail_retur',
            // 'tbl_detail_retur_tphp',
            'tbl_detail_termin',
            'tbl_opname',
            'tbl_opname_pending',
            'tbl_opname_unit',
            'tbl_opname_unit_pending',
            'tbl_trans_barang',
            'tbl_trans_kontrak',
            'tbl_trans_unit',

            // parent/master
            'tbl_barang'
        ];

        $updateResults = [];

        foreach ($tables as $table) {
            $this->db->set('kode_barang', $kode_barang_baru);
            $this->db->where('kode_barang', $kode_barang);
            $result = $this->db->update($table);

            $updateResults[$table] = $result;
            if ($result === false) {
                // kalau ada gagal, hentikan loop supaya cepat rollback
                break;
            }
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return [
                'status'  => false,
                'message' => 'Gagal memperbarui kode_barang. Perubahan dibatalkan.',
                'detail'  => $updateResults
            ];
        } else {
            $this->db->trans_commit();
            return [
                'status'  => true,
                'message' => 'Kode barang berhasil diperbarui di semua tabel.',
                'detail'  => $updateResults
            ];
        }
    }

    public function getDataBarang($id)
    {
        $this->db->select('tbl_detail_kontrak.id AS id_detail_kontrak
                        , tbl_kontrak.id AS id_kontrak
                        , tbl_kontrak.no_kontrak
                        , tbl_kontrak.no_faktur
                        , tbl_kontrak.kode_anggaran
                        , tbl_kontrak.tgl_kontrak_awal
                        , tbl_kontrak.tgl_kontrak_akhir
                        , tbl_kontrak.id_supplier
                        , tbl_supplier.nama_supplier
                        , tbl_detail_kontrak.kode_barang
                        , tbl_barang.nama_barang
                        , tbl_detail_kontrak.jml_brg_kontrak
                        , tbl_detail_kontrak.harga
                        , tbl_kontrak.id_termin');
        $this->db->from('tbl_kontrak');
        $this->db->join('tbl_detail_kontrak', 'tbl_kontrak.no_kontrak = tbl_detail_kontrak.no_kontrak AND tbl_kontrak.no_faktur = tbl_detail_kontrak.no_faktur', 'left');
        $this->db->join('tbl_barang', 'tbl_barang.kode_barang = tbl_detail_kontrak.kode_barang', 'left');
        $this->db->join('tbl_supplier', 'tbl_supplier.id_supplier = tbl_kontrak.id_supplier', 'left');
        $this->db->where('tbl_kontrak.id', $id);
        $query = $this->db->get();
        return $query->row_array();
    }




    public function get_countBarang($search = '')
    {
        if (!empty($search)) {
            $this->db->like('kode_barang', $search);
            $this->db->or_like('nama_barang', $search);
            $this->db->or_like('jenis_barang', $search);
        }
        return $this->db->count_all_results('tbl_barang');
    }

    public function get_barangTable($limit, $offset, $search = '')
    {
        $tahun = date('Y') - 1;

        $this->db->select("
            tbl_barang.id,
            tbl_barang.kode_barang, 
            tbl_barang.nama_barang, 
            tbl_barang.stok_global,
            COALESCE(SUM(tbl_detail_pengadaan.jml_pengadaan), 0) AS total_pengadaan,
            COALESCE((SUM(tbl_detail_pengadaan.jml_pengadaan) / 12) * 1.5, 0) AS buffer_stok,
            '$tahun' AS tahun
        ");
        $this->db->from('tbl_barang');
        $this->db->join('tbl_detail_pengadaan', 'tbl_detail_pengadaan.kode_barang = tbl_barang.kode_barang', 'LEFT');
        $this->db->join('tbl_pengadaan', "tbl_pengadaan.id_pengadaan = tbl_detail_pengadaan.id_pengadaan AND YEAR(tbl_pengadaan.tgl_pengadaan) = '$tahun'", 'LEFT');

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('tbl_barang.kode_barang', $search);
            $this->db->or_like('tbl_barang.nama_barang', $search);
            $this->db->or_like('tbl_barang.jenis_barang', $search);
            $this->db->group_end();
        }

        $this->db->group_by('tbl_barang.kode_barang, tbl_barang.nama_barang, tbl_barang.stok_global');
        $this->db->order_by('total_pengadaan', 'DESC');
        $this->db->limit($limit, $offset);

        $query = $this->db->get();
        return $query->result_array();
    }


    public function get_buffer_stok()
    {
        $tahun = date('Y') - 1;
        $this->db->select("
            tbl_barang.kode_barang, 
            tbl_barang.nama_barang, 
            tbl_barang.stok_global,
            SUM(tbl_detail_pengadaan.jml_pengadaan) AS total_pengadaan,
            (SUM(tbl_detail_pengadaan.jml_pengadaan) / 12) * 1.5 AS buffer_stok,
            YEAR(tbl_pengadaan.tgl_pengadaan) AS tahun
        ");
        $this->db->from('tbl_detail_pengadaan');
        $this->db->join('tbl_barang', 'tbl_detail_pengadaan.kode_barang = tbl_barang.kode_barang', 'inner');
        $this->db->join('tbl_pengadaan', 'tbl_pengadaan.id_pengadaan = tbl_detail_pengadaan.id_pengadaan', 'inner');
        $this->db->where('YEAR(tbl_pengadaan.tgl_pengadaan)', $tahun);
        $this->db->group_by(['tbl_barang.kode_barang', 'tbl_barang.nama_barang', 'tahun']);
        $this->db->order_by('total_pengadaan', 'DESC');

        $query = $this->db->get();
        return $query->result_array();
    }


    private function _get_datatables_query()
    {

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
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else if (isset($this->order)) {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    function get_datatables()
    {
        $this->_get_datatables_query();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }

    function count_filtered()
    {
        $this->_get_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all()
    {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }

    public function get_all_barang()
    {
        $query = $this->db->get('tbl_barang');
        return $query->result_array();
    }

    public function get_barang_export()
    {
        $this->db->select('tbl_barang.kode_barang, tbl_barang.nama_barang, tbl_barang.stok_global, tbl_batch.no_batch, tbl_batch.stok_batch, tbl_batch.harga');
        $this->db->from('tbl_barang');
        $this->db->join('tbl_batch', 'tbl_batch.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->order_by('tbl_barang.kode_barang', 'ASC');
        $this->db->order_by('tbl_batch.id_batch', 'ASC');

        return $this->db->get()->result_array();
    }

    public function simpanBarangMasukUnit($id_unit, $id_user, $tgl_masuk_unit, $kode_barang, $stok_unit)
    {
        $dataBarangUnit = [
            'id_unit' => $id_unit,
            'id_user' => $id_user,
            'tgl_masuk_unit' => $tgl_masuk_unit,
            'kode_barang' => $kode_barang,
            'stok_unit' => $stok_unit
        ];

        $dataTransBarangUnit = [
            'id_unit' => $id_unit,
            'id_user' => $id_user,
            'tgl_masuk_unit' => $tgl_masuk_unit,
            'kode_barang' => $kode_barang,
            'stok_unit' => $stok_unit
        ];

        $this->db->trans_begin();
        $this->db->insert('tbl_barang_unit', $dataBarangUnit);


        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return ['status' => false, 'message' => 'Gagal simpan data barang unit'];
        } else {
            $this->db->trans_commit();
            return ['status' => true];
        }
    }

    public function get_all_barang_stok($kode_barang)
    {
        $this->db->select('stok_global');
        $this->db->from('tbl_barang');
        $this->db->where('kode_barang', $kode_barang);
        $query = $this->db->get();
        return $query->result();
    }

    public function get_all_barang_unit()
    {
        $this->db->select('*');
        $this->db->from('tbl_barang');
        $this->db->where('stok_global >', 0);
        $query = $this->db->get();
        return $query->result_array();
    }


    public function get_kategori_barang()
    {
        $this->db->distinct();
        $this->db->select('kategori_barang');
        $this->db->from('tbl_barang');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_jenis_barang_by_kategori($kategori_barang)
    {
        $this->db->distinct();
        $this->db->select('jenis_barang');
        $this->db->from('tbl_barang');
        $this->db->like('kategori_barang', $kategori_barang);
        $query = $this->db->get();
        return $query->result_array();
    }


    public function get_stock_barang()
    {
        $this->db->select('tbl_batch.kode_barang, tbl_barang.nama_barang, SUM(tbl_batch.stok_batch) as total_stok');
        $this->db->from('tbl_batch');
        $this->db->join('tbl_barang', 'tbl_batch.kode_barang = tbl_barang.kode_barang');
        $this->db->group_by('tbl_batch.kode_barang, tbl_barang.nama_barang');
        $query = $this->db->get();
        return $query->result();
    }

    public function updateStokOpname($kode_barang, $id_batch, $stok_real, $tgl_opname)
    {
        $data = array(
            'stok_batch' => $stok_real,
            'opname_at' => $tgl_opname
        );

        $this->db->set($data);
        $this->db->where('kode_barang', $kode_barang);
        $this->db->where('id_batch', $id_batch);
        $result = $this->db->update('tbl_batch');

        if ($result) {
            $this->db->select_sum('stok_batch');
            $this->db->where('kode_barang', $kode_barang);
            $query = $this->db->get('tbl_batch');
            $total_stok = $query->row()->stok_batch;

            $this->db->set('stok_global', $total_stok);
            $this->db->where('kode_barang', $kode_barang);
            $update_barang = $this->db->update('tbl_barang');

            return $update_barang;
        } else {
            return false;
        }
    }

    public function updateStokOpnameUnit($kode_barang, $id_unit, $stok_real, $tgl_opname)
    {
        $data = array(
            'stok_unit' => $stok_real,
            'opname_at' => $tgl_opname
        );

        $this->db->where('kode_barang', $kode_barang);
        $this->db->where('id_unit', $id_unit);
        return $this->db->update('tbl_barang_unit', $data);
    }

    public function updateStokOpnameNew($kode_barang, $id_batch, $stok_real, $tgl_opname)
    {
        $this->db->where('kode_barang', $kode_barang);
        $this->db->where('id_batch', $id_batch);
        $this->db->set('jumlah_stok', $stok_real);
        $this->db->set('tgl_terakhir_opname', $tgl_opname);
        return $this->db->update('nama_tabel_stok_barang');
    }

    public function get_barang_pengadaan()
    {
        $query = $this->db->select('tbl_barang.kode_barang, tbl_barang.nama_barang, tbl_barang.satuan, tbl_barang.jenis_barang, tbl_barang.kategori_barang, tbl_barang.stok_global, tbl_pengadaan.tgl_pengadaan, tbl_detail_pengadaan.no_batch, tbl_detail_pengadaan.jml_pengadaan, tbl_detail_pengadaan.harga')
            ->from('tbl_detail_pengadaan')
            ->join('tbl_pengadaan', 'tbl_detail_pengadaan.id_pengadaan = tbl_pengadaan.id_pengadaan')
            ->join('tbl_barang', 'tbl_barang.kode_barang = tbl_detail_pengadaan.kode_barang')
            ->get();
        return $query->result_array();
    }

    public function is_kode_barang_unique($kode_barang)
    {
        $this->db->where('kode_barang', $kode_barang);
        $query = $this->db->get('tbl_barang');
        return $query->num_rows() == 0;
    }

    public function insert_barang($data)
    {
        return $this->db->insert('tbl_barang', $data);
    }

    public function get_barang($id)
    {
        $query = $this->db->get_where('tbl_barang', array('id' => $id));
        return $query->row_array();
    }

    public function get_barang_by_kode($kode_barang)
    {
        $this->db->where('id', $kode_barang);
        $query = $this->db->get('tbl_barang');
        return $query->row_array();
    }

    public function get_barangDanJenisByKode($kode_barang)
    {
        $this->db->select('tbl_barang.*, tbl_jenis_barang.nama_jenis');
        $this->db->from('tbl_barang');
        $this->db->join('tbl_jenis_barang', 'tbl_barang.id_jenis = tbl_jenis_barang.id', 'left');
        $this->db->where('tbl_barang.id', $kode_barang);
        $query = $this->db->get();
        return $query->row_array();
    }


    public function get_JenisBarang_by_id($id)
    {
        $this->db->where('id', $id);
        $query = $this->db->get('tbl_jenis_barang');
        return $query->row_array();
    }

    public function get_BarangUnit_by_id($id)
    {
        return $this->db->select('tbu.id, tbu.kode_barang, b.nama_barang')
            ->from('tbl_barang_unit tbu')
            ->join('tbl_barang b', 'b.kode_barang = tbu.kode_barang', 'inner')
            ->where('tbu.id', $id)
            ->limit(1)
            ->get()
            ->row_array();
    }


    public function getBatchByKodeBarang($kode_barang)
    {
        $this->db->select('
            tbl_batch.no_batch,
            tbl_batch.kode_barang,
            tbl_barang.nama_barang,
            tbl_batch.stok_batch,
            tbl_detail_pengadaan.harga,
            tbl_detail_pengadaan.no_kontrak,
            tbl_pengadaan.tgl_pengadaan
        ');
        $this->db->from('tbl_detail_pengadaan');
        $this->db->join(
            'tbl_batch',
            'tbl_detail_pengadaan.kode_barang = tbl_batch.kode_barang 
             AND tbl_detail_pengadaan.no_batch = tbl_batch.no_batch 
             AND tbl_batch.id_pengadaan = tbl_detail_pengadaan.id_pengadaan',
            'left'
        );
        $this->db->join(
            'tbl_pengadaan',
            'tbl_pengadaan.id_pengadaan = tbl_detail_pengadaan.id_pengadaan',
            'left'
        );
        $this->db->join(
            'tbl_barang',
            'tbl_batch.kode_barang = tbl_barang.kode_barang',
            'inner'
        );
        $this->db->where('tbl_batch.kode_barang', $kode_barang);
        $this->db->where('tbl_batch.stok_batch != 0');

        $query = $this->db->get();
        return $query->result();
    }

    public function getDatatableTraceBarang($postData = null, $kode_barang)
    {
        $response = array();
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length'];
        $columnIndex = isset($postData['order'][0]['column']) ? $postData['order'][0]['column'] : 0;
        $columnName = isset($postData['columns'][$columnIndex]['data']) ? $postData['columns'][$columnIndex]['data'] : '';
        $columnSortOrder = isset($postData['order'][0]['dir']) ? $postData['order'][0]['dir'] : 'asc';
        $searchValue = isset($postData['search']['value']) ? $postData['search']['value'] : '';


        $baseQuery = "
            FROM tbl_detail_pengadaan
            LEFT JOIN tbl_batch 
                ON tbl_detail_pengadaan.kode_barang = tbl_batch.kode_barang 
                AND tbl_detail_pengadaan.no_batch = tbl_batch.no_batch 
                AND tbl_batch.id_pengadaan = tbl_detail_pengadaan.id_pengadaan
            LEFT JOIN tbl_pengadaan 
                ON tbl_pengadaan.id_pengadaan = tbl_detail_pengadaan.id_pengadaan
            INNER JOIN tbl_barang 
                ON tbl_batch.kode_barang = tbl_barang.kode_barang
            WHERE tbl_batch.kode_barang = '$kode_barang'
        ";

        $searchQuery = "";
        if ($searchValue != '') {
            $searchQuery = "AND (tbl_barang.nama_barang LIKE '%" . $searchValue . "%'
                            OR tbl_detail_pengadaan.no_kontrak LIKE '%" . $searchValue . "%')";
        }

        $this->db->query("SET SQL_BIG_SELECTS=1");
        $totalRecords = $this->db->query("SELECT COUNT(*) as allcount $baseQuery")->row()->allcount;

        $totalRecordwithFilter = $this->db->query("SELECT COUNT(*) as allcount $baseQuery $searchQuery")->row()->allcount;

        $records = $this->db->query("
            SELECT
                tbl_batch.no_batch,
                tbl_batch.kode_barang,
                tbl_barang.nama_barang,
                tbl_batch.stok_batch,
                tbl_detail_pengadaan.harga,
                tbl_detail_pengadaan.no_kontrak,
                tbl_pengadaan.tgl_pengadaan,
            $baseQuery
            $searchQuery
            ORDER BY tbl_pengadaan.tgl_pengadaan DESC            
            LIMIT $start, $rowperpage
        ")->result();

        $data = [];
        foreach ($records as $index => $row) {

            $data[] = [
                'no' => $start + $index + 1,
                'no_kontrak' => $row->kode_barang,
                'nama_barang' => $row->nama_barang,
                'no_batch' => $row->no_batch,
                'tgl_masuk' => $row->tgl_pengadaan,
                'no_kontrak' => $row->no_kontrak,
                'harga' => $row->total_harga,
                'stok' => $row->stok_batch
            ];
        }

        $response = [
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordwithFilter,
            "aaData" => $data
        ];

        return $response;
    }

    public function update_barang($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('tbl_barang', $data);
    }

    public function update_stok_global($kode_barang, $jumlah)
    {
        // Pastikan barang ada
        $barang = $this->get_barang_by_kode($kode_barang);
        if (!$barang) {
            log_message('error', 'Barang dengan kode: ' . $kode_barang . ' tidak ditemukan');
            return false;
        }

        // Update langsung stok_global tanpa ambil dan tambah manual
        $this->db->set('stok_global', 'stok_global + ' . (int)$jumlah, false);
        $this->db->where('kode_barang', $kode_barang);
        $this->db->update('tbl_barang');

        if ($this->db->affected_rows() > 0) {
            log_message('debug', 'Berhasil melakukan update pada barang: ' . $kode_barang);
            return true;
        } else {
            log_message('error', 'Gagal melakukan update data barang: ' . $this->db->last_query());
            return false;
        }
    }

    public function sync_stok_global_from_batch($kode_barang)
    {
        $this->db->select_sum('stok_batch');
        $this->db->where('kode_barang', $kode_barang);
        $query = $this->db->get('tbl_batch');

        $total_stok = $query->row()->stok_batch ?? 0;

        $this->db->set('stok_global', $total_stok);
        $this->db->where('kode_barang', $kode_barang);
        $this->db->update('tbl_barang');

        if ($this->db->affected_rows() > 0) {
            log_message('debug', "Stok global untuk $kode_barang disinkronkan menjadi $total_stok");
        } else {
            log_message('error', 'Gagal update stok_global: ' . $this->db->last_query());
        }
    }


    public function delete_barang($kode_barang)
    {
        $this->db->where('kode_barang', $kode_barang);
        return $this->db->delete('tbl_barang');
    }
}
