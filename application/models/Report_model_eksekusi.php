<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Report_model_eksekusi extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function cek_sisa_akhir($kode_barang, $no_batch, $tgl_awal_output, $tgl_akhir_output) {

        $this->db->select('`tbl_trans_barang`.`kode_barang`
                            , `tbl_barang`.`nama_barang`
                            , `tbl_trans_barang`.`no_batch`
                            , `tbl_barang`.`satuan`
                            , `tbl_trans_barang`.`tgl_trans`
                            , `tbl_trans_barang`.`stok_batch`
                            , `tbl_trans_barang`.`jml_pengeluaran`
                            , (`tbl_trans_barang`.`stok_batch` - `tbl_trans_barang`.`jml_pengeluaran`) AS `sisa_akhir`');
        $this->db->from('tbl_trans_barang');
        $this->db->join('tbl_barang', '`tbl_trans_barang`.`kode_barang` = `tbl_barang`.`kode_barang`','left');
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

    public function cek_fallback1($kode_barang, $no_batch) {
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
    
    public function cek_sisa_akhir_tanggal_sebelumnya($kode_barang, $no_batch, $tgl_awal_input, $tgl_awal_output, $tgl_akhir_output) {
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
                                , (`tbl_trans_barang`.`stok_batch` - `tbl_trans_barang`.`jml_pengeluaran`) AS `sisa_akhir`');
            $this->db->from('tbl_trans_barang');
            $this->db->join('tbl_barang', '`tbl_trans_barang`.`kode_barang` = `tbl_barang`.`kode_barang`', 'left');
            $this->db->where('`tbl_trans_barang`.`kode_barang`', $kode_barang);
            $this->db->where('`tbl_trans_barang`.`no_batch`', $no_batch);
            $this->db->where('`tbl_trans_barang`.`tgl_trans` <=', $start_date->format('Y-m-d'));
            $this->db->where('`tbl_trans_barang`.`tgl_trans` >=', $current_date->format('Y-m-d'));
            $this->db->order_by('`tbl_trans_barang`.`tgl_trans`', 'DESC');
            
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
    
    

    public function cek_sisa_awal($kode_barang, $no_batch, $tgl_awal) {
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

    public function cek_barang_masuk($kode_barang, $no_batch, $tgl_awal, $tgl_akhir) {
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

    public function cek_data_keluar($kode_barang, $no_batch, $tgl_awal, $tgl_akhir) {
        $this->db->select('p.tgl_pengeluaran, dp.kode_barang, SUM(dp.jumlah_pengeluaran) AS jml_keluar');
        $this->db->from('tbl_detail_pengeluaran dp');
        $this->db->join('tbl_pengeluaran p', 'dp.id_pengeluaran = p.id_pengeluaran', 'left');
        $this->db->where('dp.kode_barang', $kode_barang);
        $this->db->where('dp.no_batch', $no_batch);
        $this->db->where('p.tgl_pengeluaran >=', $tgl_awal);
        $this->db->where('p.tgl_pengeluaran <=', $tgl_akhir);
        $this->db->group_by(array('dp.kode_barang', 'dp.no_batch'));
        $this->db->order_by('p.tgl_pengeluaran', 'ASC');
        $query = $this->db->get();
        return $query->result_array();
    }
    

}
