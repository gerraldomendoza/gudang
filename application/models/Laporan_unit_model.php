<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporan_unit_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_pengadaan_report($tgl_awal, $tgl_akhir)
    {
        $this->db->select('
            tbl_detail_pengadaan.kode_barang,
            tbl_barang.nama_barang,
            tbl_barang.satuan,
            tbl_detail_pengadaan.jml_pengadaan,
            tbl_batch.stok_batch,
            tbl_pengadaan.tgl_pengadaan,
            tbl_detail_pengadaan.harga,
            tbl_detail_pengadaan.no_batch,
            (tbl_detail_pengadaan.jml_pengadaan - tbl_batch.stok_batch) AS jml_pengeluaran,
            (tbl_batch.stok_batch * tbl_detail_pengadaan.harga) AS total_harga
        ');

        $this->db->from('tbl_batch');
        $this->db->join('tbl_barang', 'tbl_batch.kode_barang = tbl_barang.kode_barang');
        $this->db->join('tbl_detail_pengadaan', 'tbl_detail_pengadaan.kode_barang = tbl_batch.kode_barang');
        $this->db->join('tbl_pengadaan', 'tbl_pengadaan.id_pengadaan = tbl_batch.id_pengadaan AND tbl_detail_pengadaan.id_pengadaan = tbl_pengadaan.id_pengadaan');

        $this->db->where('tbl_pengadaan.tgl_pengadaan >=', $tgl_awal);
        $this->db->where('tbl_pengadaan.tgl_pengadaan <=', $tgl_akhir);

        $this->db->group_by('tbl_detail_pengadaan.kode_barang, tbl_pengadaan.tgl_pengadaan, tbl_detail_pengadaan.no_batch');

        $query = $this->db->get();
        return $query->result();
    }





    public function get_pengeluaran_unit_details($kode_barang, $tgl_awal, $tgl_akhir, $id_user)
    {
        $this->db->select('
            tbl_detail_pengeluaran_unit.kode_barang,
            tbl_barang.nama_barang,
            tbl_barang.satuan,
            tbl_pengeluaran_unit.tgl_pengeluaran,
            tbl_pengeluaran_unit.id_user,
            SUM(tbl_detail_pengeluaran_unit.jml_pengeluaran) AS jml_pengeluaran,
            tbl_user.unit_asal,
            tbl_user.nama_pegawai
        ');
        $this->db->from('tbl_barang');
        $this->db->join('tbl_detail_pengeluaran_unit', 'tbl_barang.kode_barang = tbl_detail_pengeluaran_unit.kode_barang');
        $this->db->join('tbl_pengeluaran_unit', 'tbl_detail_pengeluaran_unit.id_pl_unit = tbl_pengeluaran_unit.id_pl_unit');
        $this->db->join('tbl_user', 'tbl_user.id_user = tbl_pengeluaran_unit.id_user');
        $this->db->where('tbl_detail_pengeluaran_unit.kode_barang', $kode_barang);
        $this->db->where('tbl_pengeluaran_unit.tgl_pengeluaran >=', $tgl_awal);
        $this->db->where('tbl_pengeluaran_unit.tgl_pengeluaran <=', $tgl_akhir);
        $this->db->where('tbl_pengeluaran_unit.id_user', $id_user);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_barang_unit($id_user)
    {
        $this->db->select('
                            `tbl_barang_unit`.`kode_barang`
                            , `tbl_barang`.`nama_barang`
                            , `tbl_barang`.`satuan`
                            , `tbl_barang_unit`.`id_user`
                            , `tbl_user`.`nama_pegawai`
                            , `tbl_user`.`unit_asal`
                            , `tbl_user`.`jabatan`
                            , `tbl_user`.`nip` 
        ');
        $this->db->from('tbl_barang');
        $this->db->join('tbl_barang_unit', 'tbl_barang.kode_barang = tbl_barang_unit.kode_barang', 'left');
        $this->db->join('tbl_user', 'tbl_user.id_user = tbl_barang_unit.id_user');
        $this->db->where('tbl_barang_unit.id_user', $id_user);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_penerimaan_unit_details($kode_barang, $tgl_awal, $tgl_akhir, $id_user)
    {
        $this->db->select('
            tbl_detail_penerimaan_unit.kode_barang,
            tbl_barang.nama_barang,
            tbl_barang.satuan,
            tbl_penerimaan_unit.tgl_masuk,
            tbl_detail_penerimaan_unit.jml_masuk,
            tbl_penerimaan_unit.id_user,
            tbl_user.unit_asal
        ');
        $this->db->from('tbl_barang');
        $this->db->join('tbl_detail_penerimaan_unit', 'tbl_barang.kode_barang = tbl_detail_penerimaan_unit.kode_barang');
        $this->db->join('tbl_penerimaan_unit', 'tbl_penerimaan_unit.id_pn_unit = tbl_detail_penerimaan_unit.id_pn_unit');
        $this->db->join('tbl_user', 'tbl_user.id_user = tbl_penerimaan_unit.id_user');
        $this->db->where('tbl_detail_penerimaan_unit.kode_barang', $kode_barang);
        $this->db->where('tbl_penerimaan_unit.tgl_masuk >=', $tgl_awal);
        $this->db->where('tbl_penerimaan_unit.tgl_masuk <=', $tgl_akhir);
        $this->db->where('tbl_penerimaan_unit.id_user', $id_user);

        $query = $this->db->get();
        return $query->result_array();
    }

    // public function stok_periode($tgl_awal, $tgl_akhir, $id_unit = null)
    // {
    //     $sql = "
    //     SELECT
    //       b.nama_barang,
    //       COALESCE(b.satuan,'')             AS stn,
    //       COALESCE(mov.barang_masuk, 0)     AS barang_masuk,
    //       COALESCE(mov.barang_keluar, 0)    AS barang_keluar,
    //       COALESCE(last_sum.sisa_akhir, 0)  AS sisa_akhir
    //     FROM
    //     (
    //       /* HEAD: ambil daftar kode_barang dari stok unit */
    //       SELECT DISTINCT bu.kode_barang
    //       FROM tbl_barang_unit bu
    //       WHERE (? IS NULL OR bu.id_unit = ?)
    //     ) base
    //     JOIN tbl_barang b
    //       ON b.kode_barang = base.kode_barang
    //     LEFT JOIN
    //     (
    //       /* AGREGAT MUTASI DALAM PERIODE */
    //       SELECT t.kode_barang,
    //              SUM(t.jml_masuk)       AS barang_masuk,
    //              SUM(t.jml_pengeluaran) AS barang_keluar
    //       FROM tbl_trans_unit t
    //       WHERE t.tgl_trans BETWEEN ? AND ?
    //         AND (? IS NULL OR t.id_unit = ?)
    //       GROUP BY t.kode_barang
    //     ) mov
    //       ON mov.kode_barang = base.kode_barang
    //     LEFT JOIN
    //     (
    //       /* SISA AKHIR s.d. tgl_akhir = jumlah sisa terakhir tiap unit per barang */
    //       SELECT lu.kode_barang, SUM(lu.sisa) AS sisa_akhir
    //       FROM (
    //         SELECT t1.id_unit, t1.kode_barang, t1.sisa
    //         FROM tbl_trans_unit t1
    //         WHERE t1.tgl_trans <= ?
    //           AND (? IS NULL OR t1.id_unit = ?)
    //           AND NOT EXISTS (
    //             SELECT 1
    //             FROM tbl_trans_unit t2
    //             WHERE t2.id_unit = t1.id_unit
    //               AND t2.kode_barang = t1.kode_barang
    //               AND t2.tgl_trans <= ?
    //               AND (t2.tgl_trans > t1.tgl_trans
    //                    OR (t2.tgl_trans = t1.tgl_trans AND t2.id > t1.id))
    //           )
    //       ) lu
    //       GROUP BY lu.kode_barang
    //     ) last_sum
    //       ON last_sum.kode_barang = base.kode_barang
    //     ORDER BY b.nama_barang ASC
    //     ";

    //     $binds = [
    //         // base (tbl_barang_unit)
    //         $id_unit, $id_unit,

    //         // mov (trans periode)
    //         $tgl_awal, $tgl_akhir, $id_unit, $id_unit,

    //         // last_sum (snapshot s.d. akhir)
    //         $tgl_akhir, $id_unit, $id_unit, $tgl_akhir
    //     ];

    //     return $this->db->query($sql, $binds)->result_array();
    // }

    public function stok_periode($tgl_awal, $tgl_akhir, $id_unit = null)
    {
        $sql = "
        SELECT
          b.nama_barang,
          COALESCE(b.satuan,'') AS stn,

          -- LOGIKA barang_masuk:
          -- Jika transaksi pertama di bulan ini jml_masuk = 0,
          -- maka barang_masuk = SUM(jml_masuk) + stok_awal.
          CASE
            WHEN COALESCE(first_tr.jml_masuk_pertama, 0) = 0
              THEN COALESCE(mov.barang_masuk, 0) + COALESCE(first_tr.stok_awal, 0)
            ELSE
              COALESCE(mov.barang_masuk, 0)
          END AS barang_masuk,

          COALESCE(mov.barang_keluar, 0)    AS barang_keluar,
          COALESCE(last_sum.sisa_akhir, 0)  AS sisa_akhir
        FROM
        (
          /* HEAD: ambil daftar kode_barang dari stok unit */
          SELECT DISTINCT bu.kode_barang
          FROM tbl_barang_unit bu
          WHERE (? IS NULL OR bu.id_unit = ?)
        ) base
        JOIN tbl_barang b
          ON b.kode_barang = base.kode_barang
        LEFT JOIN
        (
          /* AGREGAT MUTASI DALAM PERIODE */
          SELECT t.kode_barang,
                 SUM(t.jml_masuk)       AS barang_masuk,
                 SUM(t.jml_pengeluaran) AS barang_keluar
          FROM tbl_trans_unit t
          WHERE t.tgl_trans BETWEEN ? AND ?
            AND (? IS NULL OR t.id_unit = ?)
          GROUP BY t.kode_barang
        ) mov
          ON mov.kode_barang = base.kode_barang
        LEFT JOIN
        (
          /* SISA AKHIR s.d. tgl_akhir = jumlah sisa terakhir tiap unit per barang */
          SELECT lu.kode_barang, SUM(lu.sisa) AS sisa_akhir
          FROM (
            SELECT t1.id_unit, t1.kode_barang, t1.sisa
            FROM tbl_trans_unit t1
            WHERE t1.tgl_trans <= ?
              AND (? IS NULL OR t1.id_unit = ?)
              AND NOT EXISTS (
                SELECT 1
                FROM tbl_trans_unit t2
                WHERE t2.id_unit = t1.id_unit
                  AND t2.kode_barang = t1.kode_barang
                  AND t2.tgl_trans <= ?
                  AND (
                        t2.tgl_trans > t1.tgl_trans
                        OR (t2.tgl_trans = t1.tgl_trans AND t2.id > t1.id)
                      )
              )
          ) lu
          GROUP BY lu.kode_barang
        ) last_sum
          ON last_sum.kode_barang = base.kode_barang
        LEFT JOIN
        (
          /* TRANSAKSI PERTAMA DALAM PERIODE (per barang & unit) */
          SELECT
              t3.kode_barang,
              t3.stok_awal,
              t3.jml_masuk AS jml_masuk_pertama
          FROM tbl_trans_unit t3
          WHERE t3.tgl_trans BETWEEN ? AND ?
            AND (? IS NULL OR t3.id_unit = ?)
            AND NOT EXISTS (
              SELECT 1
              FROM tbl_trans_unit t4
              WHERE t4.id_unit = t3.id_unit
                AND t4.kode_barang = t3.kode_barang
                AND t4.tgl_trans BETWEEN ? AND ?
                AND (
                      t4.tgl_trans < t3.tgl_trans
                      OR (t4.tgl_trans = t3.tgl_trans AND t4.id < t3.id)
                    )
            )
        ) first_tr
          ON first_tr.kode_barang = base.kode_barang
        ORDER BY b.nama_barang ASC
    ";

        $binds = [
            // base (tbl_barang_unit)
            $id_unit, $id_unit,

            // mov (trans periode)
            $tgl_awal, $tgl_akhir, $id_unit, $id_unit,

            // last_sum (snapshot s.d. akhir)
            $tgl_akhir, $id_unit, $id_unit, $tgl_akhir,

            // first_tr (transaksi pertama di periode)
            $tgl_awal, $tgl_akhir, $id_unit, $id_unit, $tgl_awal, $tgl_akhir,
        ];

        return $this->db->query($sql, $binds)->result_array();
    }

    public function cek_sisa_akhir_tanggal_sebelumnya($kode_barang, $id_user, $tgl_awal_input, $tgl_awal_output, $tgl_akhir_output)
    {
        $current_date = new DateTime($tgl_akhir_output);
        $start_date = new DateTime($tgl_awal_output);
        $start_year = (new DateTime($tgl_awal_output))->format('Y-01-01');

        $this->db->select('
            tbl_detail_penerimaan_unit.kode_barang,
            tbl_barang.nama_barang,
            tbl_barang.satuan,
            tbl_penerimaan_unit.tgl_masuk,
            tbl_detail_penerimaan_unit.jml_masuk as sisa_akhir,
            tbl_penerimaan_unit.id_user,
            tbl_user.unit_asal
        ');
        $this->db->from('tbl_barang');
        $this->db->join('tbl_detail_penerimaan_unit', 'tbl_barang.kode_barang = tbl_detail_penerimaan_unit.kode_barang');
        $this->db->join('tbl_penerimaan_unit', 'tbl_penerimaan_unit.id_pn_unit = tbl_detail_penerimaan_unit.id_pn_unit');
        $this->db->join('tbl_user', 'tbl_user.id_user = tbl_penerimaan_unit.id_user');
        $this->db->where('tbl_detail_penerimaan_unit.kode_barang', $kode_barang);
        $this->db->where('tbl_penerimaan_unit.tgl_masuk <', $tgl_awal_input);
        $this->db->where('tbl_penerimaan_unit.id_user', $id_user);
        $this->db->order_by('tbl_penerimaan_unit.tgl_masuk', 'DESC');
        $pengadaan_query = $this->db->get();

        if ($pengadaan_query->num_rows() > 0) {
            $pengadaan_result = $pengadaan_query->row_array();
            $sisa_akhir = $pengadaan_result['sisa_akhir'];
        } else {
            $sisa_akhir = 0;
        }

        while ($current_date >= new DateTime($start_year)) {
            $this->db->select('
                tbl_trans_unit.kode_barang,
                tbl_barang.nama_barang,
                tbl_trans_unit.id_user,
                tbl_barang.satuan,
                tbl_trans_unit.tgl_trans,
                tbl_trans_unit.jml_masuk,
                tbl_trans_unit.jml_pengeluaran,
                (tbl_trans_unit.jml_masuk - tbl_trans_unit.jml_pengeluaran) AS sisa_akhir
            ');
            $this->db->from('tbl_trans_unit');
            $this->db->join('tbl_barang', 'tbl_trans_unit.kode_barang = tbl_barang.kode_barang', 'left');
            $this->db->where('tbl_trans_unit.kode_barang', $kode_barang);
            $this->db->where('tbl_trans_unit.id_user', $id_user);
            $this->db->where('tbl_trans_unit.tgl_trans >=', $start_date->format('Y-m-d'));
            $this->db->where('tbl_trans_unit.tgl_trans <=', $current_date->format('Y-m-d'));
            $this->db->order_by('tbl_trans_unit.tgl_trans', 'DESC');

            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                $trans_result = $query->row_array();
                return $trans_result;
            }

            $current_date->modify('-1 month');
        }

        return [
            'kode_barang' => $kode_barang,
            'id_user' => $id_user,
            'sisa_akhir' => $sisa_akhir,
        ];
    }

    public function get_total_masuk_keluar($kode_barang, $id_user, $tgl_trans)
    {
        $this->db->select('
            SUM(dp.jml_masuk) AS total_masuk,
            SUM(tp.jml_pengeluaran) AS total_keluar
        ');
        $this->db->from('tbl_detail_penerimaan_unit dp');
        $this->db->join('tbl_trans_unit tp', 'dp.kode_barang = tp.kode_barang AND dp.id_user = tp.id_user', 'left');
        $this->db->where('dp.kode_barang', $kode_barang);
        $this->db->where('dp.id_user', $id_user);
        $this->db->where('tp.tgl_trans <', $tgl_trans);

        $query = $this->db->get();
        return $query->row_array();
    }

    public function get_detail_penerimaan($kode_barang, $id_user, $tgl_awal, $tgl_akhir)
    {
        $this->db->select('
            tbl_detail_penerimaan_unit.kode_barang,
            tbl_barang.nama_barang,
            tbl_barang.satuan,
            tbl_detail_penerimaan_unit.id_user,
            tbl_penerimaan_unit.tgl_masuk,
            SUM(tbl_detail_penerimaan_unit.jml_masuk) AS jml_masuk
        ');
        $this->db->from('tbl_detail_penerimaan_unit');
        $this->db->join('tbl_penerimaan_unit', 'tbl_detail_penerimaan_unit.id_pn_unit = tbl_penerimaan_unit.id_pn_unit AND tbl_penerimaan_unit.id_user = tbl_detail_penerimaan_unit.id_user', 'inner');
        $this->db->join('tbl_barang', 'tbl_detail_penerimaan_unit.kode_barang = tbl_barang.kode_barang', 'inner');
        $this->db->where('tbl_detail_penerimaan_unit.kode_barang', $kode_barang);
        $this->db->where('tbl_detail_penerimaan_unit.id_user', $id_user);
        $this->db->where('tbl_penerimaan_unit.tgl_masuk >=', $tgl_awal);
        $this->db->where('tbl_penerimaan_unit.tgl_masuk <=', $tgl_akhir);


        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_detail_pengeluaran($kode_barang, $id_user, $tgl_awal, $tgl_akhir)
    {
        $this->db->select('
            tbl_detail_pengeluaran_unit.kode_barang,
            tbl_barang.nama_barang,
            tbl_barang.satuan,
            tbl_detail_pengeluaran_unit.id_user,
            tbl_pengeluaran_unit.tgl_pengeluaran,
            SUM(tbl_detail_pengeluaran_unit.jml_pengeluaran) AS jml_pengeluaran
        ');
        $this->db->from('tbl_pengeluaran_unit');
        $this->db->join('tbl_detail_pengeluaran_unit', 'tbl_pengeluaran_unit.id_pl_unit = tbl_detail_pengeluaran_unit.id_pl_unit AND tbl_detail_pengeluaran_unit.id_user = tbl_pengeluaran_unit.id_user', 'inner');
        $this->db->join('tbl_barang', 'tbl_barang.kode_barang = tbl_detail_pengeluaran_unit.kode_barang', 'inner');
        $this->db->where('tbl_detail_pengeluaran_unit.kode_barang', $kode_barang);
        $this->db->where('tbl_detail_pengeluaran_unit.id_user', $id_user);
        $this->db->where('tbl_pengeluaran_unit.tgl_pengeluaran >=', $tgl_awal);
        $this->db->where('tbl_pengeluaran_unit.tgl_pengeluaran <=', $tgl_akhir);


        $query = $this->db->get();
        return $query->result_array();
    }
}
