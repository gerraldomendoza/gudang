<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Report_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_barang_masuk($tgl_awal, $tgl_akhir)
    {
        $sql = "
        SELECT
            'Masuk' AS keterangan,
            tbl_pengadaan.tgl_pengadaan AS tanggal,
            tbl_detail_pengadaan.no_batch,
            tbl_detail_pengadaan.kode_barang,
            tbl_barang.nama_barang,
            tbl_detail_pengadaan.jml_pengadaan,
            tbl_detail_pengadaan.harga
        FROM
            tbl_pengadaan
            INNER JOIN tbl_detail_pengadaan ON tbl_pengadaan.id_pengadaan = tbl_detail_pengadaan.id_pengadaan
            INNER JOIN tbl_barang ON tbl_detail_pengadaan.kode_barang = tbl_barang.kode_barang
        WHERE
            tbl_pengadaan.tgl_pengadaan BETWEEN ? AND ?
        GROUP BY
            tbl_detail_pengadaan.no_batch, tbl_detail_pengadaan.kode_barang";

        return $this->db->query($sql, array($tgl_awal, $tgl_akhir))->result();
    }

    public function pengadaan_report()
    {
        $sql = "
        SELECT
            'Masuk' AS keterangan,
            tbl_pengadaan.tgl_pengadaan AS tanggal,
            tbl_detail_pengadaan.no_batch,
            tbl_detail_pengadaan.kode_barang,
            tbl_barang.nama_barang,
            tbl_detail_pengadaan.jml_pengadaan,
            tbl_detail_pengadaan.harga
        FROM
            tbl_pengadaan
            INNER JOIN tbl_detail_pengadaan ON tbl_pengadaan.id_pengadaan = tbl_detail_pengadaan.id_pengadaan
            INNER JOIN tbl_barang ON tbl_detail_pengadaan.kode_barang = tbl_barang.kode_barang
        GROUP BY
            tbl_detail_pengadaan.no_batch, tbl_detail_pengadaan.kode_barang";

        return $this->db->query($sql)->result();
    }

    public function get_barang_keluar($tgl_awal, $tgl_akhir)
    {
        $sql = "
        SELECT
            'Keluar' AS keterangan,
            tbl_pengeluaran.tgl_pengeluaran AS tanggal,
            tbl_detail_pengeluaran.no_batch,
            tbl_detail_pengeluaran.kode_barang,
            tbl_barang.nama_barang,
            tbl_detail_pengeluaran.jumlah_pengeluaran,
            tbl_detail_pengeluaran.harga
        FROM
            tbl_pengeluaran
            INNER JOIN tbl_detail_pengeluaran ON tbl_pengeluaran.id_pengeluaran = tbl_detail_pengeluaran.id_pengeluaran
            INNER JOIN tbl_barang ON tbl_detail_pengeluaran.kode_barang = tbl_barang.kode_barang
        WHERE
            tbl_pengeluaran.tgl_pengeluaran BETWEEN ? AND ?
        GROUP BY
            tbl_detail_pengeluaran.no_batch, tbl_detail_pengeluaran.kode_barang
        ORDER BY
            tanggal ASC";

        return $this->db->query($sql, array($tgl_awal, $tgl_akhir))->result();
    }

    public function pengeluaran_report()
    {
        $sql = "
        SELECT
            'Keluar' AS keterangan,
            tbl_pengeluaran.id_pengeluaran,
            tbl_pengeluaran.tgl_pengeluaran AS tanggal,
            tbl_detail_pengeluaran.no_batch,
            tbl_detail_pengeluaran.kode_barang,
            tbl_barang.nama_barang,
            tbl_detail_pengeluaran.jumlah_pengeluaran,
            tbl_detail_pengeluaran.harga
        FROM
            tbl_pengeluaran
            INNER JOIN tbl_detail_pengeluaran ON tbl_pengeluaran.id_pengeluaran = tbl_detail_pengeluaran.id_pengeluaran
            INNER JOIN tbl_barang ON tbl_detail_pengeluaran.kode_barang = tbl_barang.kode_barang
        GROUP BY
            tbl_detail_pengeluaran.no_batch, tbl_pengeluaran.id_pengeluaran, tbl_detail_pengeluaran.kode_barang
        ORDER BY
            tbl_pengeluaran.tgl_pengeluaran ASC";

        return $this->db->query($sql)->result();
    }

    public function report_stok()
    {
        $this->db->select('
            tbl_barang.kode_barang,
            tbl_barang.nama_barang,
            tbl_detail_pengadaan.jml_pengadaan,
            tbl_batch.stok_batch,
            tbl_batch.no_batch,
            tbl_batch.harga,
            tbl_pengadaan.tgl_pengadaan
        ');

        $this->db->from('tbl_batch');
        $this->db->join('tbl_barang', 'tbl_batch.kode_barang = tbl_barang.kode_barang');
        $this->db->join('tbl_detail_pengadaan', 'tbl_detail_pengadaan.kode_barang = tbl_batch.kode_barang AND tbl_detail_pengadaan.id_pengadaan = tbl_batch.id_pengadaan');
        $this->db->join('tbl_pengadaan', 'tbl_pengadaan.id_pengadaan = tbl_detail_pengadaan.id_pengadaan');

        $this->db->group_by('tbl_barang.kode_barang, tbl_batch.no_batch');
        $this->db->order_by('tbl_pengadaan.tgl_pengadaan', 'ASC');

        $query = $this->db->get();
        return $query->result();
    }

    public function data_barang($kat_barang, $jenis_barang = null)
    {
        $sql = "SELECT
                    `tbl_barang`.`kode_barang`
                    , `tbl_barang`.`nama_barang`
                    , `tbl_barang`.`jenis_barang`
                    , `tbl_batch`.`tgl_pengadaan`
                    , `tbl_batch`.`stok_batch`
                    , `tbl_detail_pengadaan`.`jml_pengadaan`
                    , `tbl_batch`.`no_batch`
                    , `tbl_barang`.`satuan`
                    , `tbl_batch`.`harga`
                FROM
                    `tbl_batch`
                    LEFT JOIN `tbl_barang` 
                        ON (`tbl_batch`.`kode_barang` = `tbl_barang`.`kode_barang`)
                    LEFT JOIN `tbl_detail_pengadaan` 
                        ON (`tbl_detail_pengadaan`.`id_pengadaan` = `tbl_batch`.`id_pengadaan`)
                WHERE tbl_barang.kategori_barang = '$kat_barang' and tbl_barang.id_jenis = '$jenis_barang'
                GROUP BY `tbl_barang`.`kode_barang`, `tbl_batch`.`no_batch`";

        return $this->db->query($sql)->result_array();
    }

    public function data_barangNonJenis($kat_barang)
    {
        $sql = "SELECT
                    `tbl_barang`.`kode_barang`
                    , `tbl_barang`.`nama_barang`
                    , `tbl_barang`.`jenis_barang`
                    , `tbl_batch`.`tgl_pengadaan`
                    , `tbl_batch`.`stok_batch`
                    , `tbl_detail_pengadaan`.`jml_pengadaan`
                    , `tbl_batch`.`no_batch`
                    , `tbl_barang`.`satuan`
                    , `tbl_batch`.`harga`
                FROM
                    `tbl_batch`
                    LEFT JOIN `tbl_barang` 
                        ON (`tbl_batch`.`kode_barang` = `tbl_barang`.`kode_barang`)
                    LEFT JOIN `tbl_detail_pengadaan` 
                        ON (`tbl_detail_pengadaan`.`id_pengadaan` = `tbl_batch`.`id_pengadaan`)
                WHERE tbl_barang.kategori_barang = '$kat_barang' 
                GROUP BY `tbl_barang`.`kode_barang`, `tbl_batch`.`no_batch`";

        return $this->db->query($sql)->result_array();
    }

    public function getDataJenis($jenis_barang)
    {
        $this->db->select('*');
        $this->db->from('tbl_jenis_barang');
        $this->db->where('id', $jenis_barang);
        $this->db->where('status', 'yes');
        return $this->db->get()->row_array();
    }
    public function cek_sisa_akhir($kode_barang, $tgl_awal_output, $tgl_akhir_output)
    {
        $current_end_date = new DateTime($tgl_akhir_output);
        $limit_start_date = new DateTime($tgl_awal_output);
        $limit_date = (clone $limit_start_date)->modify('-1 year');

        do {
            $start_of_month = $current_end_date->format('Y-m-01');
            $end_of_month = $current_end_date->format('Y-m-t');

            $this->db->select('tgl_trans, no_batch, kode_barang, stok_batch, jml_pengeluaran, harga, (stok_batch - jml_pengeluaran) AS sisa_akhir');
            $this->db->from('tbl_trans_barang');
            $this->db->where('kode_barang', $kode_barang);
            $this->db->where('tgl_trans >=', $start_of_month);
            $this->db->where('tgl_trans <=', $end_of_month);
            $this->db->order_by('tgl_trans', 'DESC');
            $this->db->limit(1);
            $query = $this->db->get();
            $result = $query->result_array();

            if (!empty($result)) {
                break;
            }

            $current_end_date->modify('-1 month');
        } while ($current_end_date >= $limit_date);

        if (empty($result)) {
            $result = [['sisa_akhir' => 0, 'message' => 'No data found within the last year']];
        }

        // $query_str = $this->db->last_query();
        // echo '<pre>' . htmlspecialchars($query_str) . '</pre>';

        return $result;
    }

    public function get_sisa_akhir_bulk($kode_barang_list, $tgl_awal_output, $tgl_akhir_output)
    {
        $current_end_date = new DateTime($tgl_akhir_output);
        $limit_start_date = new DateTime($tgl_awal_output);
        $limit_date = (clone $limit_start_date)->modify('-1 year');

        $sisa_akhir_data = [];

        do {
            $start_of_month = $current_end_date->format('Y-m-01');
            $end_of_month = $current_end_date->format('Y-m-t');

            $this->db->select('kode_barang, tgl_trans, no_batch, stok_batch, jml_pengeluaran, harga, (stok_batch - jml_pengeluaran) AS sisa_akhir');
            $this->db->from('tbl_trans_barang');
            $this->db->where_in('kode_barang', $kode_barang_list);
            $this->db->where('tgl_trans >=', $start_of_month);
            $this->db->where('tgl_trans <=', $end_of_month);
            $this->db->order_by('tgl_trans', 'DESC');
            $query = $this->db->get();
            $result = $query->result_array();

            foreach ($result as $row) {
                $sisa_akhir_data[$row['kode_barang']] = $row;
            }

            $current_end_date->modify('-1 month');
        } while ($current_end_date >= $limit_date && count($sisa_akhir_data) < count($kode_barang_list));

        $not_found_kode_barang_list = array_diff($kode_barang_list, array_keys($sisa_akhir_data));
        if (!empty($not_found_kode_barang_list)) {
            foreach ($not_found_kode_barang_list as $kode_barang) {
                $this->db->select('*, SUM(jml_pengadaan) as total_jml_pengadaan');
                $this->db->from('tbl_detail_pengadaan');
                $this->db->where('kode_barang', $kode_barang);
                $query = $this->db->get();
                $additional_results = $query->result_array();

                foreach ($additional_results as $row) {
                    $sisa_akhir_data[$row['kode_barang']] = [
                        'kode_barang' => $row['kode_barang'],
                        'tgl_trans' => null,
                        'no_batch' => null,
                        'stok_batch' => 0,
                        'jml_pengeluaran' => 0,
                        'harga' => $row['harga'],
                        'sisa_akhir' => $row['total_jml_pengadaan']
                    ];
                }
            }
        }

        return $sisa_akhir_data;
    }

    public function cek_sisa_akhir1($kode_barang, $no_batch, $tgl_awal_output, $tgl_akhir_output)
    {

        $this->db->select('tbl_barang.kode_barang, tbl_barang.nama_barang, tbl_batch.tgl_pengadaan, tbl_batch.harga, tbl_batch.stok_batch as sisa_akhir, tbl_detail_pengadaan.jml_pengadaan, tbl_batch.no_batch, tbl_barang.satuan, tbl_pengadaan.tgl_pengadaan AS tgl_pengadaan_pengadaan');
        $this->db->from('tbl_barang');
        $this->db->join('tbl_batch', 'tbl_batch.kode_barang = tbl_barang.kode_barang AND tbl_batch.tgl_pengadaan BETWEEN \'' . $tgl_awal_output . '\' AND \'' . $tgl_akhir_output . '\' AND tbl_batch.no_batch = \'' . $no_batch . '\'', 'left');
        $this->db->join('tbl_detail_pengadaan', 'tbl_detail_pengadaan.kode_barang = tbl_barang.kode_barang AND tbl_detail_pengadaan.id_pengadaan = tbl_batch.id_pengadaan', 'left');
        $this->db->join('tbl_pengadaan', 'tbl_pengadaan.id_pengadaan = tbl_detail_pengadaan.id_pengadaan', 'left');

        if (!empty($kode_barang)) {
            $this->db->where('tbl_barang.kode_barang', $kode_barang);
        }

        $query = $this->db->get();
        // $query_str = $this->db->last_query();
        // echo '<pre>' . htmlspecialchars($query_str) . '</pre>';
        return $query->result_array();
    }

    public function cek_sisa_awal($kode_barang, $no_batch, $tgl_awal, $tgl_akhir)
    {
        $this->db->select('tbl_pengadaan.tgl_pengadaan, tbl_detail_pengadaan.kode_barang, tbl_barang.satuan, tbl_barang.nama_barang, tbl_detail_pengadaan.no_batch, tbl_detail_pengadaan.jml_pengadaan, tbl_detail_pengadaan.harga');
        $this->db->from('tbl_detail_pengadaan');
        $this->db->join('tbl_barang', 'tbl_detail_pengadaan.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->join('tbl_pengadaan', 'tbl_detail_pengadaan.id_pengadaan = tbl_pengadaan.id_pengadaan', 'left');
        $this->db->where('tbl_detail_pengadaan.kode_barang =', $kode_barang);
        $this->db->where('tbl_detail_pengadaan.no_batch =', $no_batch);
        $this->db->where('tbl_pengadaan.tgl_pengadaan >=', $tgl_awal);
        $this->db->where('tbl_pengadaan.tgl_pengadaan <=', $tgl_akhir);
        $this->db->group_by(array('tbl_detail_pengadaan.kode_barang', 'tbl_detail_pengadaan.no_batch'));
        $this->db->order_by('tbl_pengadaan.tgl_pengadaan', 'ASC');

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->result_array();
        } else {
            return array();
        }
    }

    public function cek_barang_masuk($kode_barang, $no_batch, $tgl_awal, $tgl_akhir)
    {
        $this->db->select('tbl_pengadaan.tgl_pengadaan, tbl_detail_pengadaan.kode_barang, tbl_barang.satuan, tbl_barang.nama_barang, tbl_detail_pengadaan.no_batch, tbl_detail_pengadaan.jml_pengadaan, tbl_detail_pengadaan.harga');
        $this->db->from('tbl_detail_pengadaan');
        $this->db->join('tbl_barang', 'tbl_detail_pengadaan.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->join('tbl_pengadaan', 'tbl_detail_pengadaan.id_pengadaan = tbl_pengadaan.id_pengadaan', 'left');
        $this->db->where('tbl_detail_pengadaan.kode_barang', $kode_barang);
        $this->db->where('`tbl_detail_pengadaan`.`no_batch`', $no_batch);
        $this->db->where('tbl_pengadaan.tgl_pengadaan >=', $tgl_awal);
        $this->db->where('tbl_pengadaan.tgl_pengadaan <=', $tgl_akhir);
        $this->db->group_by(array('tbl_detail_pengadaan.kode_barang', 'tbl_detail_pengadaan.no_batch'));
        $this->db->order_by('tbl_pengadaan.tgl_pengadaan', 'ASC');

        $query = $this->db->get();
        // $query_str = $this->db->last_query();
        // echo '<pre>' . htmlspecialchars($query_str) . '</pre>';
        return $query->result_array();
    }

    public function cek_data_batch($kode_barang,  $no_batch, $tgl_awal, $tgl_akhir)
    {
        $this->db->select('*, tbl_trans_barang.stok_batch AS stok_sebelum');
        $this->db->from('tbl_trans_barang');
        $this->db->join('tbl_barang', 'tbl_trans_barang.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->where('tbl_trans_barang.kode_barang', $kode_barang);
        $this->db->where('`tbl_trans_barang`.`no_batch`', $no_batch);
        $this->db->where('tbl_trans_barang.tgl_trans >=', $tgl_awal);
        $this->db->where('tbl_trans_barang.tgl_trans <=', $tgl_akhir);
        $this->db->group_by(array('tbl_trans_barang.kode_barang', 'tbl_trans_barang.no_batch'));
        $this->db->order_by('tbl_trans_barang.tgl_trans', 'ASC');

        $query = $this->db->get();
        // $query_str = $this->db->last_query();
        // echo '<pre>' . htmlspecialchars($query_str) . '</pre>';
        return $query->result_array();
    }

    public function cek_data_keluar($kode_barang, $no_batch, $tgl_awal, $tgl_akhir)
    {
        $this->db->select('`tbl_pengeluaran`.`tgl_pengeluaran`
                            , `tbl_detail_pengeluaran`.`kode_barang`
                            , SUM(`tbl_detail_pengeluaran`.`jumlah_pengeluaran`) AS `jml_keluar`');
        $this->db->from('tbl_detail_pengeluaran');
        $this->db->join('tbl_pengeluaran', 'tbl_detail_pengeluaran.id_pengeluaran = tbl_pengeluaran.id_pengeluaran', 'left');
        $this->db->where('tbl_detail_pengeluaran.kode_barang', $kode_barang);
        $this->db->where('`tbl_detail_pengeluaran`.`no_batch`', $no_batch);
        $this->db->where('tbl_pengeluaran.tgl_pengeluaran >=', $tgl_awal);
        $this->db->where('tbl_pengeluaran.tgl_pengeluaran <=', $tgl_akhir);
        $this->db->group_by(array('tbl_detail_pengeluaran.kode_barang', 'tbl_detail_pengeluaran.no_batch'));
        $this->db->order_by('tbl_pengeluaran.tgl_pengeluaran', 'ASC');

        $query = $this->db->get();
        // $query_str = $this->db->last_query();
        // echo '<pre>' . htmlspecialchars($query_str) . '</pre>';
        return $query->result_array();
    }

    public function cetak_report_stok()
    {
        $sql = "SELECT
                    tbl_pengadaan.tgl_pengadaan,
                    tbl_batch.no_batch,
                    tbl_barang.kode_barang,
                    tbl_barang.satuan,
                    tbl_detail_pengadaan.jml_pengadaan,
                    tbl_batch.stok_batch AS stok_sekarang,
                    tbl_batch.harga,
                    tbl_barang.nama_barang
                FROM
                    tbl_batch
                LEFT JOIN tbl_barang ON tbl_batch.kode_barang = tbl_barang.kode_barang
                LEFT JOIN tbl_detail_pengadaan ON tbl_detail_pengadaan.no_batch = tbl_batch.no_batch
                LEFT JOIN tbl_pengadaan ON tbl_batch.id_pengadaan = tbl_pengadaan.id_pengadaan
                    AND tbl_detail_pengadaan.kode_barang = tbl_barang.kode_barang
                    AND tbl_pengadaan.id_pengadaan = tbl_detail_pengadaan.id_pengadaan
                GROUP BY
                    tbl_batch.no_batch, tbl_barang.kode_barang
                ORDER BY
                    tbl_pengadaan.tgl_pengadaan ASC";

        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return array();
        }
    }

    public function report_pengeluaran1($kode_barang, $tgl_awal, $tgl_akhir)
    {
        $this->db->select('tbl_pengeluaran.tgl_pengeluaran,
                           tbl_detail_pengeluaran.kode_barang,
                           tbl_barang.nama_barang,
                           SUM(tbl_detail_pengeluaran.jumlah_pengeluaran) AS jumlah_pengeluaran,
                           tbl_pengeluaran.id_pengeluaran,
                           tbl_pengeluaran.id_permintaan,
                           tbl_user.unit_asal,
                           tbl_trans_barang.stok_batch AS stok_sebelum,
                           tbl_batch.stok_batch AS stok_sisa');
        $this->db->from('tbl_detail_pengeluaran');
        $this->db->join('tbl_barang', 'tbl_detail_pengeluaran.kode_barang = tbl_barang.kode_barang', 'inner');
        $this->db->join('tbl_pengeluaran', 'tbl_detail_pengeluaran.id_pengeluaran = tbl_pengeluaran.id_pengeluaran', 'inner');
        $this->db->join('tbl_detail_permintaan', 'tbl_detail_permintaan.kode_barang = tbl_barang.kode_barang AND tbl_detail_permintaan.id_permintaan = tbl_pengeluaran.id_permintaan', 'inner');
        $this->db->join('tbl_user', 'tbl_detail_permintaan.id_user = tbl_user.id_user', 'inner');
        $this->db->join('tbl_batch', 'tbl_batch.kode_barang = tbl_barang.kode_barang AND tbl_batch.no_batch = tbl_detail_pengeluaran.no_batch', 'inner');
        $this->db->join('tbl_trans_barang', 'tbl_trans_barang.id_pengeluaran = tbl_detail_pengeluaran.id_pengeluaran', 'inner');
        $this->db->where('tbl_pengeluaran.tgl_pengeluaran >=', $tgl_awal);
        $this->db->where('tbl_pengeluaran.tgl_pengeluaran <=', $tgl_akhir);
        $this->db->where('tbl_detail_pengeluaran.kode_barang', $kode_barang);
        $this->db->group_by('tbl_detail_pengeluaran.kode_barang');

        $query = $this->db->get();
        return $query->result_array();
    }

    public function report_pengeluaran($kode_barang, $tgl_awal, $tgl_akhir)
    {
        $sql = "SELECT
                tbl_trans_barang.tgl_trans,
                tbl_trans_barang.kode_barang,
                tbl_barang.nama_barang,
                SUM(tbl_trans_barang.jml_pengeluaran) AS jumlah_pengeluaran,
                tbl_trans_barang.stok_batch AS stok_sebelum,
                tbl_trans_barang.harga,
                tbl_trans_barang.no_batch,
                tbl_trans_barang.id_trans
            FROM
                tbl_trans_barang
            RIGHT JOIN tbl_barang ON tbl_trans_barang.kode_barang = tbl_barang.kode_barang
            WHERE
                tbl_trans_barang.tgl_trans BETWEEN ? AND ?
                AND tbl_trans_barang.kode_barang = ?
            ORDER BY
                tbl_trans_barang.tgl_trans ASC";

        $query = $this->db->query($sql, array($tgl_awal, $tgl_akhir, $kode_barang));
        return $query->result();
    }

    public function getUnitAktif()
    {
        return $this->db
            ->select('id, nama_unit')
            ->where('status', 'yes')
            ->order_by('nama_unit', 'ASC')
            ->get('tbl_unit_name')
            ->result();
    }

    public function getLaporanPengeluaran($id_unit, $tgl_awal, $tgl_akhir)
    {
        $this->db->select('
        tpu.id_unit,
        tun.nama_unit,
        tdpu.kode_barang,
        tbr.nama_barang,

        (
            SELECT tdp.harga
            FROM tbl_detail_pengeluaran tdp
            INNER JOIN tbl_pengeluaran tp
                ON tp.id_pengeluaran = tdp.id_pengeluaran
            WHERE tdp.kode_barang = tdpu.kode_barang
              AND tp.tgl_pengeluaran <= ' . $this->db->escape($tgl_akhir) . '
              AND tp.is_active = "yes"
            ORDER BY tp.tgl_pengeluaran DESC, tdp.id DESC
            LIMIT 1
        ) AS harga,

        SUM(tdpu.jml_pengeluaran) AS total_pengeluaran
    ', false);

        $this->db->from('tbl_pengeluaran_unit tpu');

        $this->db->join(
            'tbl_detail_pengeluaran_unit tdpu',
            'tdpu.id_pl_unit = tpu.id_pl_unit',
            'inner'
        );

        $this->db->join(
            'tbl_barang tbr',
            'tdpu.kode_barang = tbr.kode_barang',
            'left'
        );

        $this->db->join(
            'tbl_unit_name tun',
            'tpu.id_unit = tun.id',
            'left'
        );

        $this->db->where('tpu.id_unit', $id_unit);
        $this->db->where('tpu.tgl_pengeluaran >=', $tgl_awal);
        $this->db->where('tpu.tgl_pengeluaran <=', $tgl_akhir);

        $this->db->group_by([
            'tpu.id_unit',
            'tun.nama_unit',
            'tdpu.kode_barang',
            'tbr.nama_barang'
        ]);

        $this->db->order_by('tbr.nama_barang', 'ASC');

        return $this->db->get()->result();
    }

    public function getLaporanPengeluaranUnit($id_unit, $tgl_awal, $tgl_akhir)
    {
        $this->db->select('
        tpu.id_unit,
        tun.nama_unit,
        tdpu.kode_barang,
        tbr.nama_barang,

        (
            SELECT tdp.harga
            FROM tbl_detail_pengeluaran tdp
            INNER JOIN tbl_pengeluaran tp
                ON tp.id_pengeluaran = tdp.id_pengeluaran
            WHERE tdp.kode_barang = tdpu.kode_barang
              AND tp.tgl_pengeluaran <= ' . $this->db->escape($tgl_akhir) . '
              AND tp.is_active = "yes"
            ORDER BY tp.tgl_pengeluaran DESC, tdp.id DESC
            LIMIT 1
        ) AS harga,

        SUM(tdpu.jml_pengeluaran) AS total_pengeluaran
    ', false);

        $this->db->from('tbl_pengeluaran_unit tpu');

        $this->db->join(
            'tbl_detail_pengeluaran_unit tdpu',
            'tdpu.id_pl_unit = tpu.id_pl_unit',
            'inner'
        );

        $this->db->join(
            'tbl_barang tbr',
            'tdpu.kode_barang = tbr.kode_barang',
            'left'
        );

        $this->db->join(
            'tbl_unit_name tun',
            'tpu.id_unit = tun.id',
            'left'
        );

        $this->db->where('tpu.id_unit', $id_unit);
        $this->db->where('tpu.tgl_pengeluaran >=', $tgl_awal);
        $this->db->where('tpu.tgl_pengeluaran <=', $tgl_akhir);

        $this->db->group_by([
            'tpu.id_unit',
            'tun.nama_unit',
            'tdpu.kode_barang',
            'tbr.nama_barang'
        ]);

        $this->db->order_by('tbr.nama_barang', 'ASC');

        return $this->db->get()->result();
    }
}
