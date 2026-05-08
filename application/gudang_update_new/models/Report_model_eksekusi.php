<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Report_model_eksekusi extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function cek_sisa_akhir($kode_barang, $no_batch, $tgl_awal_output, $tgl_akhir_output)
    {

        $this->db->select('`tbl_trans_barang`.`kode_barang`
                            , `tbl_barang`.`nama_barang`
                            , `tbl_trans_barang`.`no_batch`
                            , `tbl_barang`.`satuan`
                            , `tbl_trans_barang`.`tgl_trans`
                            , `tbl_trans_barang`.`stok_batch`
                            , `tbl_trans_barang`.`jml_pengeluaran`
                            , (`tbl_trans_barang`.`stok_batch` - `tbl_trans_barang`.`jml_pengeluaran`) AS `sisa_akhir`');
        $this->db->from('tbl_trans_barang');
        $this->db->join('tbl_barang', '`tbl_trans_barang`.`kode_barang` = `tbl_barang`.`kode_barang`', 'left');
        $this->db->where('`tbl_trans_barang`.`kode_barang`', $kode_barang);
        $this->db->where('`tbl_trans_barang`.`no_batch`', $no_batch);
        $this->db->where('`tbl_trans_barang`.`tgl_trans` >=', $tgl_awal_output);
        $this->db->where('`tbl_trans_barang`.`tgl_trans` <=', $tgl_akhir_output);
        $this->db->order_by('`tbl_trans_barang`.`tgl_trans`', 'DESC');

        if (!empty($kode_barang)) {
            $this->db->where('tbl_barang.kode_barang', $kode_barang);
        }

        $query = $this->db->get();
        return $query->row_array();
    }

    // public function cek_fallback($kode_barang, $no_batch) {
    //     $this->db->select('`tbl_detail_pengadaan`.`kode_barang`
    //                         , `tbl_barang`.`nama_barang`
    //                         , `tbl_barang`.`satuan`
    //                         , `tbl_detail_pengadaan`.`no_batch`
    //                         , `tbl_detail_pengadaan`.`jml_pengadaan` as sisa_akhir
    //                         , `tbl_pengadaan`.`tgl_pengadaan`');
    //     $this->db->from('tbl_pengadaan');
    //     $this->db->join('tbl_detail_pengadaan', '`tbl_pengadaan`.`id_pengadaan` = `tbl_detail_pengadaan`.`id_pengadaan`');
    //     $this->db->join('tbl_barang', '`tbl_detail_pengadaan`.`kode_barang` = `tbl_barang`.`kode_barang`');
    //     $this->db->where('`tbl_detail_pengadaan`.`kode_barang`', $kode_barang);
    //     $this->db->where('`tbl_detail_pengadaan`.`no_batch`', $no_batch);

    //     $query = $this->db->get();        
    //     // $query_str = $this->db->last_query();
    //     // echo '<pre>' . htmlspecialchars($query_str) . '</pre>';
    //     return $query->row_array();
    // }

    // public function cek_sisa_akhir_tanggal_sebelumnya($kode_barang, $no_batch, $tgl_awal_output, $tgl_akhir_output) {
    //     $current_date = new DateTime($tgl_akhir_output);
    //     $start_year = (new DateTime($tgl_awal_output))->format('Y-01-01');
    //     $start_date = new DateTime($tgl_awal_output);

    //     while ($current_date >= new DateTime($start_year)) {
    //         $this->db->select('`tbl_trans_barang`.`kode_barang`
    //                             , `tbl_barang`.`nama_barang`
    //                             , `tbl_trans_barang`.`no_batch`
    //                             , `tbl_barang`.`satuan`
    //                             , `tbl_trans_barang`.`tgl_trans`
    //                             , `tbl_trans_barang`.`stok_batch`
    //                             , `tbl_trans_barang`.`jml_pengeluaran`
    //                             , (`tbl_trans_barang`.`stok_batch` - `tbl_trans_barang`.`jml_pengeluaran`) AS `sisa_akhir`');
    //         $this->db->from('tbl_trans_barang');
    //         $this->db->join('tbl_barang', '`tbl_trans_barang`.`kode_barang` = `tbl_barang`.`kode_barang`', 'left');
    //         $this->db->where('`tbl_trans_barang`.`kode_barang`', $kode_barang);
    //         $this->db->where('`tbl_trans_barang`.`no_batch`', $no_batch);
    //         $this->db->where('`tbl_trans_barang`.`tgl_trans` <=', $start_date->format('Y-m-d'));
    //         $this->db->where('`tbl_trans_barang`.`tgl_trans` >=', $current_date->format('Y-m-d'));
    //         $this->db->order_by('`tbl_trans_barang`.`tgl_trans`', 'DESC');

    //         $query = $this->db->get();

    //         if ($query->num_rows() > 0) {
    //             return $query->row_array();
    //         }

    //         $current_date->modify('-1 month');
    //     }
    //     //         $query_str = $this->db->last_query();
    //     // echo '<pre>' . htmlspecialchars($query_str) . '</pre>';    

    //     return $this->cek_fallback($kode_barang, $no_batch);
    // }

    public function cek_fallback1($kode_barang, $no_batch)
    {
        $this->db->select('`tbl_detail_pengadaan`.`kode_barang`
                            , `tbl_barang`.`nama_barang`
                            , `tbl_barang`.`satuan`
                            , `tbl_detail_pengadaan`.`no_batch`
                            , `tbl_detail_pengadaan`.`jml_pengadaan` as sisa_akhir
                            , `tbl_pengadaan`.`tgl_pengadaan`');
        $this->db->from('tbl_pengadaan');
        $this->db->join('tbl_detail_pengadaan', '`tbl_pengadaan`.`id_pengadaan` = `tbl_detail_pengadaan`.`id_pengadaan`');
        $this->db->join('tbl_barang', '`tbl_detail_pengadaan`.`kode_barang` = `tbl_barang`.`kode_barang`');
        $this->db->where('`tbl_detail_pengadaan`.`kode_barang`', $kode_barang);
        $this->db->where('`tbl_detail_pengadaan`.`no_batch`', $no_batch);

        $query = $this->db->get();
        return $query->row_array();
    }

    public function cek_sisa_akhir_tanggal_sebelumnya1($kode_barang, $no_batch, $tgl_awal_input, $tgl_awal_output, $tgl_akhir_output)
    {
        $current_date = new DateTime($tgl_akhir_output);
        $start_date = new DateTime($tgl_awal_output);
        $start_year = (new DateTime($tgl_awal_output))->format('Y-01-01');

        $this->db->select('tgl_pengadaan, `tbl_detail_pengadaan`.`jml_pengadaan` as sisa_akhir');
        $this->db->from('tbl_pengadaan');
        $this->db->join('tbl_detail_pengadaan', '`tbl_pengadaan`.`id_pengadaan` = `tbl_detail_pengadaan`.`id_pengadaan`');
        $this->db->where('`tbl_detail_pengadaan`.`kode_barang`', $kode_barang);
        $this->db->where('`tbl_detail_pengadaan`.`no_batch`', $no_batch);
        $this->db->where('`tbl_pengadaan`.`tgl_pengadaan` <', $tgl_awal_input);
        $this->db->order_by('`tbl_pengadaan`.`tgl_pengadaan`', 'DESC');
        $pengadaan_query = $this->db->get();

        if ($pengadaan_query->num_rows() > 0) {
            $pengadaan_result = $pengadaan_query->row_array();
            $sisa_akhir = $pengadaan_result['sisa_akhir'];
        } else {
            $sisa_akhir = 0;
        }

        while ($current_date >= new DateTime($start_year)) {
            $this->db->select('`tbl_trans_barang`.`kode_barang`
                                , `tbl_barang`.`nama_barang`
                                , `tbl_trans_barang`.`no_batch`
                                , `tbl_barang`.`satuan`
                                , `tbl_trans_barang`.`tgl_trans`
                                , `tbl_trans_barang`.`stok_batch`
                                , `tbl_trans_barang`.`jml_pengeluaran`
                                , `tbl_trans_barang`.`sisa`
                                , (`tbl_trans_barang`.`stok_batch` - `tbl_trans_barang`.`jml_pengeluaran`) AS `sisa_akhir`');
            $this->db->from('tbl_trans_barang');
            $this->db->join('tbl_barang', '`tbl_trans_barang`.`kode_barang` = `tbl_barang`.`kode_barang`', 'left');
            $this->db->where('`tbl_trans_barang`.`kode_barang`', $kode_barang);
            $this->db->where('`tbl_trans_barang`.`no_batch`', $no_batch);
            $this->db->where('tbl_trans_barang.tgl_trans >=', $start_date->format('Y-m-d'));
            $this->db->where('tbl_trans_barang.tgl_trans <=', $current_date->format('Y-m-d'));
            $this->db->order_by('`tbl_trans_barang`.`tgl_trans`', 'DESC');
            $this->db->order_by('`tbl_trans_barang`.`id`', 'DESC');

            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                $trans_result = $query->row_array();
                return $trans_result;
            }

            $current_date->modify('-1 month');
        }

        return [
            'kode_barang' => $kode_barang,
            'no_batch' => $no_batch,
            'sisa_akhir' => $sisa_akhir,
        ];
    }
    // Ambil sisa akhir bulan sebelumnya dari tbl_trans_barang saja
    public function sisa_akhir_bulan_sebelumnya($kode_barang, $no_batch, $tgl_awal_input)
    {
        $awal    = new DateTime($tgl_awal_input);
        $cutoff  = (clone $awal)->modify('last day of last month')->format('Y-m-d');

        $row = $this->db->select("
            COALESCE(t.sisa, t.stok_batch - COALESCE(t.jml_pengeluaran,0)) AS sisa_akhir
        ", false)
            ->from('tbl_trans_barang t')
            ->where('t.kode_barang', $kode_barang)
            ->where('t.no_batch', $no_batch)
            ->where('t.tgl_trans <=', $cutoff)
            // pastikan ada sumber nilai (hindari semua null)
            ->where('(t.sisa IS NOT NULL OR t.stok_batch IS NOT NULL)', null, false)
            ->order_by('t.tgl_trans', 'DESC')
            ->order_by('t.id', 'DESC')
            ->limit(1)
            ->get()
            ->row();

        return (float)($row->sisa_akhir ?? 0.0);
    }

    // Total keluar pada periode laporan dari tbl_trans_barang
    public function sum_keluar_trans($kode_barang, $no_batch, $tgl_awal, $tgl_akhir)
    {
        $this->db->select('COALESCE(SUM(t.jml_pengeluaran),0) AS jml_keluar', false);
        $this->db->from('tbl_trans_barang t');
        $this->db->where('t.kode_barang', $kode_barang);
        $this->db->where('t.no_batch', $no_batch);
        $this->db->where('t.tgl_trans >=', $tgl_awal);
        $this->db->where('t.tgl_trans <=', $tgl_akhir);
        $this->db->where('t.jml_pengeluaran >', 0);
        // Jika punya kode jenis_trans utk keluar, aktifkan ini:
        // $this->db->where('t.jenis_trans', 2);

        $row = $this->db->get()->row_array();
        return (int)($row['jml_keluar'] ?? 0);
    }

    public function sum_masuk_trans($kode_barang, $no_batch, $tgl_awal, $tgl_akhir)
    {
        $this->db->select('COALESCE(SUM(t.jml_masuk), 0) AS jml_masuk', false);
        $this->db->from('tbl_trans_barang t');
        $this->db->where('t.id_retur IS NULL');
        $this->db->where('t.kode_barang', $kode_barang);
        $this->db->where('t.no_batch', $no_batch);
        $this->db->where('t.tgl_trans >=', $tgl_awal);
        $this->db->where('t.tgl_trans <=', $tgl_akhir);
        $this->db->where('t.jml_masuk >', 0);
        // Jika Anda punya penanda jenis_trans untuk MASUK (mis. 1), bisa aktifkan:
        // $this->db->where('t.jenis_trans', 1);

        $row = $this->db->get()->row_array();
        return (int)($row['jml_masuk'] ?? 0);
    }


    public function sum_retur_trans($kode_barang, $no_batch, $tgl_awal, $tgl_akhir)
    {
        $this->db->select('COALESCE(SUM(t.jml_masuk), 0) AS jml_retur', false);
        $this->db->from('tbl_trans_barang t');
        $this->db->where('t.id_retur IS NOT NULL');
        $this->db->where('t.kode_barang', $kode_barang);
        $this->db->where('t.no_batch', $no_batch);
        $this->db->where('t.tgl_trans >=', $tgl_awal);
        $this->db->where('t.tgl_trans <=', $tgl_akhir);
        $this->db->where('t.jml_masuk >', 0);
        // Jika Anda punya penanda jenis_trans untuk MASUK (mis. 1), bisa aktifkan:
        // $this->db->where('t.jenis_trans', 1);

        $row = $this->db->get()->row_array();
        return (int)($row['jml_retur'] ?? 0);
    }

    // Cari tanggal retur pertama + id batas di hari itu (id retur pertama pada hari tsb)
    public function first_retur_boundary($kode_barang, $no_batch, $tgl_awal, $tgl_akhir)
    {
        $this->db->select('MIN(t.tgl_trans) AS first_date', false);
        $this->db->from('tbl_trans_barang t');
        $this->db->where('t.kode_barang', $kode_barang);
        $this->db->where('t.no_batch', $no_batch);
        $this->db->where('t.tgl_trans >=', $tgl_awal);
        $this->db->where('t.tgl_trans <=', $tgl_akhir);
        $this->db->where('t.id_retur IS NOT NULL');
        $this->db->where('t.jml_masuk >', 0);
        $row = $this->db->get()->row_array();

        if (!$row || empty($row['first_date'])) {
            return [null, null];
        }

        $firstDate = $row['first_date'];

        // Cari id retur pertama pada hari firstDate -> menjadi boundary_id
        $this->db->select('MIN(t.id) AS boundary_id', false);
        $this->db->from('tbl_trans_barang t');
        $this->db->where('t.kode_barang', $kode_barang);
        $this->db->where('t.no_batch', $no_batch);
        $this->db->where('t.tgl_trans', $firstDate);
        $this->db->where('t.id_retur IS NOT NULL');
        $this->db->where('t.jml_masuk >', 0);
        $r2 = $this->db->get()->row_array();

        return [$firstDate, ($r2['boundary_id'] ?? null)];
    }

    // Keluar sebelum retur (tanggal < first_date) + tanggal sama dengan id < boundary_id
    public function sum_keluar_before_retur($kode_barang, $no_batch, $tgl_awal, $tgl_akhir, $first_date, $boundary_id)
    {
        if ($first_date === null) {
            return $this->sum_keluar_trans($kode_barang, $no_batch, $tgl_awal, $tgl_akhir);
        }

        // Sum tanggal < first_date
        $this->db->select('COALESCE(SUM(t.jml_pengeluaran),0) AS val', false);
        $this->db->from('tbl_trans_barang t');
        $this->db->where('t.kode_barang', $kode_barang);
        $this->db->where('t.no_batch', $no_batch);
        $this->db->where('t.tgl_trans >=', $tgl_awal);
        $this->db->where('t.tgl_trans <',  $first_date);
        $this->db->where('t.jml_pengeluaran >', 0);
        $row1 = $this->db->get()->row_array();
        $sum1 = (int)($row1['val'] ?? 0);

        // Sum tanggal == first_date tapi id < boundary_id (kejadian sebelum retur pertama di hari tsb)
        $sum2 = 0;
        if (!empty($boundary_id)) {
            $this->db->select('COALESCE(SUM(t.jml_pengeluaran),0) AS val', false);
            $this->db->from('tbl_trans_barang t');
            $this->db->where('t.kode_barang', $kode_barang);
            $this->db->where('t.no_batch', $no_batch);
            $this->db->where('t.tgl_trans', $first_date);
            $this->db->where('t.id <', $boundary_id);
            $this->db->where('t.jml_pengeluaran >', 0);
            $row2 = $this->db->get()->row_array();
            $sum2 = (int)($row2['val'] ?? 0);
        }

        return $sum1 + $sum2;
    }

    // Keluar setelah retur (tanggal > first_date) + tanggal sama dengan id >= boundary_id
    public function sum_keluar_after_retur($kode_barang, $no_batch, $tgl_awal, $tgl_akhir, $first_date, $boundary_id)
    {
        if ($first_date === null) {
            return 0;
        }

        // Sum tanggal > first_date
        $this->db->select('COALESCE(SUM(t.jml_pengeluaran),0) AS val', false);
        $this->db->from('tbl_trans_barang t');
        $this->db->where('t.kode_barang', $kode_barang);
        $this->db->where('t.no_batch', $no_batch);
        $this->db->where('t.tgl_trans >',  $first_date);
        $this->db->where('t.tgl_trans <=', $tgl_akhir);
        $this->db->where('t.jml_pengeluaran >', 0);
        $row1 = $this->db->get()->row_array();
        $sum1 = (int)($row1['val'] ?? 0);

        // Sum tanggal == first_date tapi id >= boundary_id (kejadian setelah/tepat pada retur pertama)
        $sum2 = 0;
        if (!empty($boundary_id)) {
            $this->db->select('COALESCE(SUM(t.jml_pengeluaran),0) AS val', false);
            $this->db->from('tbl_trans_barang t');
            $this->db->where('t.kode_barang', $kode_barang);
            $this->db->where('t.no_batch', $no_batch);
            $this->db->where('t.tgl_trans', $first_date);
            $this->db->where('t.id >=', $boundary_id);
            $this->db->where('t.jml_pengeluaran >', 0);
            $row2 = $this->db->get()->row_array();
            $sum2 = (int)($row2['val'] ?? 0);
        }

        return $sum1 + $sum2;
    }

    public function harga_akhir_periode($kode_barang, $no_batch, $tgl_akhir)
    {
        $this->db->select('t.harga');
        $this->db->from('tbl_trans_barang t');
        $this->db->where('t.kode_barang', $kode_barang);
        $this->db->where('t.no_batch', $no_batch);
        $this->db->where('t.tgl_trans <=', $tgl_akhir);
        $this->db->where('t.harga IS NOT NULL', null, false);
        $this->db->order_by('t.tgl_trans', 'DESC');
        $this->db->order_by('t.id', 'DESC');
        $this->db->limit(1);
        $row = $this->db->get()->row_array();
        return (float)($row['harga'] ?? 0);
    }


    public function sum_stok_awal_trans($kode_barang, $no_batch, $tgl_awal, $tgl_akhir)
    {
        $this->db->select('COALESCE(SUM(t.stok_batch),0) AS stok_awal', false);
        $this->db->from('tbl_trans_barang t');
        $this->db->where('t.kode_barang', $kode_barang);
        $this->db->where('t.no_batch', $no_batch);
        $this->db->where('t.tgl_trans >=', $tgl_awal);
        $this->db->where('t.tgl_trans <=', $tgl_akhir);
        $this->db->where('t.stok_awal >', 0);
        // Jika Anda punya penanda jenis_trans untuk MASUK (mis. 1), bisa aktifkan:
        // $this->db->where('t.jenis_trans', 1);

        $row = $this->db->get()->row_array();
        return (int)($row['stok_awal'] ?? 0);
    }

    public function cek_sisa_awal($kode_barang, $no_batch, $tgl_awal)
    {
        $this->db->select('SUM(dp.jml_pengadaan) as total_masuk, SUM(tp.jml_pengeluaran) as total_keluar');
        $this->db->from('tbl_detail_pengadaan dp');
        $this->db->join('tbl_trans_barang tp', 'dp.kode_barang = tp.kode_barang AND dp.no_batch = tp.no_batch', 'left');
        $this->db->where('dp.kode_barang', $kode_barang);
        $this->db->where('dp.no_batch', $no_batch);
        $this->db->where('tp.tgl_trans <', $tgl_awal);
        $query = $this->db->get();
        // $query_str = $this->db->last_query();
        // echo '<pre>' . htmlspecialchars($query_str) . '</pre>';
        return $query->row_array();
    }

    public function cek_barang_masuk($kode_barang, $no_batch, $tgl_awal, $tgl_akhir)
    {
        $this->db->select('p.tgl_pengadaan, dp.kode_barang, b.satuan, b.nama_barang, dp.no_batch, SUM(dp.jml_pengadaan) as jml_pengadaan, dp.harga');
        $this->db->from('tbl_detail_pengadaan dp');
        $this->db->join('tbl_barang b', 'dp.kode_barang = b.kode_barang', 'left');
        $this->db->join('tbl_pengadaan p', 'dp.id_pengadaan = p.id_pengadaan', 'left');
        $this->db->where('dp.kode_barang', $kode_barang);
        $this->db->where('dp.no_batch', $no_batch);
        $this->db->where('p.tgl_pengadaan >=', $tgl_awal);
        $this->db->where('p.tgl_pengadaan <=', $tgl_akhir);
        $this->db->group_by(array('dp.kode_barang', 'dp.no_batch'));
        $this->db->order_by('p.tgl_pengadaan', 'ASC');
        $query = $this->db->get();
        // $query_str = $this->db->last_query();
        // echo '<pre>' . htmlspecialchars($query_str) . '</pre>';
        return $query->result_array();
    }

    // public function cek_data_keluar12($kode_barang, $no_batch, $tgl_awal, $tgl_akhir)
    // {
    //     $this->db->select('p.tgl_pengeluaran, dp.kode_barang, SUM(dp.jumlah_pengeluaran) AS jml_keluar');
    //     $this->db->from('tbl_detail_pengeluaran dp');
    //     $this->db->join('tbl_pengeluaran p', 'dp.id_pengeluaran = p.id_pengeluaran', 'left');
    //     $this->db->where('dp.kode_barang', $kode_barang);
    //     $this->db->where('dp.no_batch', $no_batch);
    //     $this->db->where('p.tgl_pengeluaran >=', $tgl_awal);
    //     $this->db->where('p.tgl_pengeluaran <=', $tgl_akhir);
    //     $this->db->group_by(array('dp.kode_barang', 'dp.no_batch'));
    //     $this->db->order_by('p.tgl_pengeluaran', 'ASC');
    //     $query = $this->db->get();
    //     return $query->result_array();
    // }


    // public function cek_data_keluar($kode_barang, $no_batch, $tgl_awal, $tgl_akhir)
    // {
    //     $this->db->select('COALESCE(SUM(t.jml_pengeluaran),0) AS jml_keluar, t.kode_barang, t.no_batch', false);
    //     $this->db->from('tbl_trans_barang t');
    //     $this->db->where('t.kode_barang', $kode_barang);
    //     $this->db->where('t.no_batch', $no_batch);
    //     $this->db->where('t.tgl_trans >=', $tgl_awal);
    //     $this->db->where('t.tgl_trans <=', $tgl_akhir);
    //     $this->db->group_by(array('t.kode_barang', 't.no_batch'));
    //     $this->db->where('t.jml_pengeluaran >', 0);
    //     $query = $this->db->get();
    //     return $query->result_array();
    // }

    // public function cek_data_keluar1($kode_barang, $no_batch, $tgl_awal, $tgl_akhir)
    // {
    //     $this->db->select('COALESCE(SUM(t.jml_pengeluaran),0) AS jml_keluar, t.kode_barang, t.no_batch', false);
    //     $this->db->from('tbl_trans_barang t');
    //     $this->db->where('t.kode_barang', $kode_barang);
    //     $this->db->where('t.no_batch', $no_batch);
    //     $this->db->where('t.tgl_trans >=', $tgl_awal);
    //     $this->db->where('t.tgl_trans <=', $tgl_akhir);
    //     $this->db->where('t.jml_pengeluaran >', 0);   // hindari baris nol
    //     // Opsional: jika Anda pakai kode jenis_trans (2=keluar), aktifkan baris ini:
    //     // $this->db->where('t.jenis_trans', 2);

    //     $row = $this->db->get()->row_array();
    //     return (int)($row['jml_keluar'] ?? 0);
    // }
}
