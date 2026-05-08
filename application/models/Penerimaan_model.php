<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Penerimaan_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    var $table = 'tbl_kontrak';
    var $column_order = ['id_tbl_termin', 'tbl_termin.no_kontrak', null, null, 'tbl_termin.termin_ke', null];
    var $column_search = ['tbl_termin.no_kontrak'];
    var $order = ['id_tbl_termin' => 'desc'];

    private function _get_datatables_query_penerimaan()
    {
        $this->db->select('tbl_termin.id AS id_tbl_termin
                            , tbl_termin.id_kontrak
                            , tbl_termin.no_kontrak
                            , tbl_kontrak.tgl_kontrak_awal
                            , tbl_kontrak.tgl_kontrak_akhir
                            , tbl_kontrak.st_kontrak
                            , tbl_termin.keterangan
                            , tbl_termin.termin_ke
                            , tbl_termin.status');
        $this->db->from($this->table);
        $this->db->join('tbl_termin', 'tbl_kontrak.id_termin = tbl_termin.id_termin', 'left');
        $this->db->where_in('tbl_termin.status', [0, 4]);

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

    public function getPenerimaanDatatable()
    {
        $this->_get_datatables_query_penerimaan();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        return $this->db->get()->result();
    }

    public function countAllPenerimaan()
    {
        $this->db->from('tbl_kontrak');
        $this->db->where('st_kontrak', 7);
        return $this->db->count_all_results();
    }

    public function countFilteredPenerimaan()
    {
        $this->_get_datatables_query_penerimaan();
        return $this->db->get()->num_rows();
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

    public function getDetailBarangPenerimaan($id_kontrak, $termin_ke)
    {
        $this->db->select('tbl_detail_termin.kode_barang
                        , tbl_barang.nama_barang
                        , tbl_barang.satuan
                        , tbl_detail_termin.tgl_terima
                        , tbl_detail_termin.harga
                        , tbl_detail_termin.jml_terima
                        , tbl_termin.id_kontrak
                        , tbl_detail_termin.termin_ke');
        $this->db->from('tbl_detail_termin');
        $this->db->join('tbl_termin', '(tbl_termin.termin_ke = tbl_detail_termin.termin_ke) AND (tbl_termin.id_termin = tbl_detail_termin.id_termin)', 'left');
        $this->db->join('tbl_kontrak', 'tbl_termin.id_termin = tbl_kontrak.id_termin', 'left');
        $this->db->join('tbl_barang', 'tbl_detail_termin.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->where('tbl_termin.id_kontrak', $id_kontrak);
        $this->db->where('tbl_detail_termin.termin_ke', $termin_ke);
        return $this->db->get()->result_array();
    }

    public function getKontrakByIdKontrak($id_kontrak)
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
        $this->db->where('tbl_kontrak.id', $id_kontrak);
        $query = $this->db->get();
        return $query->row_array();
    }

    public function getDetailKontrak($limit, $offset, $search = '')
    {
        $this->db->select('
            `tbl_kontrak`.`no_kontrak`,
            `tbl_kontrak`.`no_faktur`,
            `tbl_kontrak`.`tgl_faktur`,
            `tbl_kontrak`.`tgl_kontrak_awal`,
            `tbl_kontrak`.`tgl_kontrak_akhir`,
            `tbl_supplier`.`nama_supplier`,
            `tbl_kontrak`.`st_kontrak`,
            SUM(`tbl_detail_kontrak`.`jml_brg_terima`) AS total_jml_brg_terima,
            SUM(`tbl_detail_kontrak`.`jml_brg_kontrak`) AS total_jml_brg_kontrak
        ');
        $this->db->from('tbl_kontrak');
        $this->db->join('tbl_detail_kontrak', '`tbl_kontrak`.`no_kontrak` = `tbl_detail_kontrak`.`no_kontrak` AND `tbl_kontrak`.`no_faktur` = `tbl_detail_kontrak`.`no_faktur`');
        $this->db->join('tbl_supplier', '`tbl_kontrak`.`id_supplier` = `tbl_supplier`.`id_supplier`');
        $this->db->group_by('tbl_kontrak.no_faktur');
        $this->db->where('tbl_kontrak.st_kontrak', '2');
        $this->db->or_where('tbl_kontrak.st_kontrak', '3');
        $this->db->order_by('tbl_kontrak.tgl_faktur', 'desc');

        if (!empty($search)) {
            $this->db->like('tbl_kontrak.no_kontrak', $search);
            $this->db->or_like('tbl_kontrak.no_faktur', $search);
            $this->db->or_like('tbl_supplier.nama_supplier', $search);
        }

        $this->db->limit($limit, $offset);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function cariBarangSelect2($search)
    {
        $this->db->select('kode_barang, nama_barang');
        $this->db->from('tbl_barang');
        if (!empty($search)) {
            $this->db->like('nama_barang', $search);
        }
        $query = $this->db->get();

        $data = [];
        foreach ($query->result() as $row) {
            $data[] = [
                "id" => $row->kode_barang,
                "text" => $row->nama_barang
            ];
        }

        return $data;
    }

    public function getDatatablePenerimaan($postData)
    {
        $draw           = (int)($postData['draw'] ?? 1);
        $start          = (int)($postData['start'] ?? 0);
        $length         = (int)($postData['length'] ?? 10);
        $orderColIdx    = (int)($postData['order'][0]['column'] ?? 0);
        $orderDir       = (($postData['order'][0]['dir'] ?? 'desc') === 'asc') ? 'ASC' : 'DESC';
        $searchValue    = trim($postData['search']['value'] ?? '');
        $fromDate       = $postData['startDate'] ?? null;
        $toDate         = $postData['endDate'] ?? null;
        $kodeBarang     = trim($postData['kode_barang'] ?? '');

        // Map kolom DataTables -> kolom DB
        $columnsMap = [
            'nomor'            => 't.id_trans',
            'kode_barang'      => 't.kode_barang',
            'nama_barang'      => 'b.nama_barang',
            'tgl_trans'        => 't.tgl_trans',
            'stok_awal'        => 't.stok_batch',
            'jml_masuk'        => 't.jml_masuk',
            'jml_pengeluaran'  => 't.jml_pengeluaran',
            'sisa'             => 't.sisa',
            'no_batch'         => 't.no_batch',
            'keterangan'       => 't.jenis_trans',
        ];
        $columnName = $postData['columns'][$orderColIdx]['data'] ?? 'tgl_trans';
        $orderByCol = $columnsMap[$columnName] ?? 't.tgl_trans';

        // ===== Base builder (DARI tbl_trans_barang sebagai sumber utama) =====
        $base = $this->db->from('tbl_trans_barang t')
            ->join('tbl_barang b', 'b.kode_barang = t.kode_barang', 'left');

        // ===== recordsTotal (tanpa filter cari/tanggal/kode) =====
        $totalRecords = (clone $base)->count_all_results();

        // ===== Terapkan filter (tanggal, kode_barang, global search) =====
        $filtered = clone $base;

        if (!empty($fromDate)) {
            $filtered->where('t.tgl_trans >=', $fromDate);
        }
        if (!empty($toDate)) {
            // kalau tgl_trans DATETIME, pakai end-of-day
            $filtered->where('t.tgl_trans <=', $toDate . ' 23:59:59');
        }
        if ($kodeBarang !== '') {
            $filtered->where('t.kode_barang', $kodeBarang);
        }
        if ($searchValue !== '') {
            $filtered->group_start()
                ->like('b.kode_barang', $searchValue)
                ->or_like('b.nama_barang', $searchValue)
                ->or_like('t.no_batch', $searchValue)
                ->group_end();
        }

        // ===== recordsFiltered (semua filter diterapkan) =====
        $recordsFiltered = (clone $filtered)->count_all_results();

        // ===== Data query (select kolom + order + limit/offset) =====
        $select = 't.kode_barang, b.nama_barang, t.tgl_trans, t.jenis_trans,
               t.stok_batch AS stok_awal, t.jml_masuk, t.jml_pengeluaran, t.sisa,
               t.no_batch, t.id_trans AS id';

        $dataQuery = (clone $filtered)->select($select)
            ->order_by('t.tgl_trans', 'DESC')
            ->order_by('t.id', 'DESC');

        // Hanya pasang LIMIT/OFFSET jika length != -1
        if ($length !== -1) {
            $dataQuery->limit($length, $start);
        } else {
            // untuk keamanan performa, kamu bisa set batas maksimum di sini jika perlu
            // $dataQuery->limit(50000);
        }

        $rows = $dataQuery->get()->result();

        // ===== Transformasi baris -> data DataTables =====
        $data   = [];
        $nomor  = $start; // nomor urut per halaman
        foreach ($rows as $r) {
            $nomor++;

            // Keterangan jenis_trans
            if ($r->jenis_trans == 1)       $ket = 'Barang Masuk';
            else if ($r->jenis_trans == 2)  $ket = 'Barang Keluar';
            else if ($r->jenis_trans == 3)  $ket = 'Stok Opname';
            else if ($r->jenis_trans == 4)  $ket = 'Barang Retur';
            else                            $ket = '';

            // Stok awal/akhir (logika seperti kodenya)
            if ((int)$r->jml_masuk > 0) {
                // $stok_awal  = 0;
                $stok_awal  = (int)$r->stok_awal;
                $stok_akhir = $stok_awal + (int)$r->jml_masuk - (int)$r->jml_pengeluaran;
            } else {
                $stok_awal  = (int)$r->stok_awal;
                $stok_akhir = (int)$r->sisa;
            }

            $data[] = [
                'nomor'           => $nomor,
                'kode_barang'     => $r->kode_barang,
                'nama_barang'     => $r->nama_barang,
                'tgl_trans'       => $r->tgl_trans,
                'stok_awal'       => $stok_awal,
                'jml_masuk'       => (int)$r->jml_masuk,
                'jml_pengeluaran' => (int)$r->jml_pengeluaran,
                'sisa'            => $stok_akhir,
                'no_batch'        => $r->no_batch,
                'keterangan'      => $ket,
            ];
        }

        // ===== Response standar DataTables v1.10+ =====
        return [
            'draw'            => $draw,
            'recordsTotal'    => $totalRecords,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
        ];
    }


    public function get_idTrans()
    {
        $this->db->select_max('id_trans', 'id');
        $query = $this->db->get('tbl_trans_barang');
        return $query->row();
    }

    // public function updateStatusKontrak($no_faktur, $id_termin, $termin_ke)
    // {
    //     $this->db->select('jml_terima, jml_brg_kontrak');
    //     $this->db->where('id_termin', $id_termin);
    //     $this->db->where('termin_ke', $termin_ke);
    //     $query = $this->db->get('tbl_detail_termin');

    //     $jumlahTermin = $this->db->where('id_termin', $id_termin)->count_all_results('tbl_termin');
    //     if ($jumlahTermin <= 1) {
    //         $row = $query->row();
    //         $jml_terima = (int) $row->jml_terima;
    //         $jml_kontrak     = (int) $row->jml_brg_kontrak;
    //         $sisa = (int)($jml_kontrak - $jml_terima);

    //         if ($sisa <= 0) {
    //             $st_kontrak = 0;
    //         } else {
    //             $st_kontrak = 8;
    //         }
    //     } else {
    //         $row = $query->row();
    //         $jml_terima = (int) $row->jml_terima;
    //         $jml_kontrak     = (int) $row->jml_brg_kontrak;
    //         $sisa = (int)($jml_kontrak - $jml_terima);

    //         if ($sisa <= 0) {
    //             $st_kontrak = 0;
    //         } else {
    //             $st_kontrak = 8;
    //         }
    //     }
    //     $this->db->where('no_faktur', $no_faktur);
    //     $this->db->update('tbl_kontrak', [
    //         'st_kontrak' => $st_kontrak
    //     ]);
    // }

    public function updateStatusKontrakRetur($no_faktur, $st_kontrak)
    {
        $this->db->where('no_faktur', $no_faktur);
        $this->db->update('tbl_kontrak', [
            'st_kontrak' => $st_kontrak
        ]);
    }

    // public function updateStatusTermin($id_termin, $termin_ke)
    // {
    //     $this->db->select('jml_terima, jml_brg_kontrak');
    //     $this->db->where('id_termin', $id_termin);
    //     $this->db->where('termin_ke', $termin_ke);
    //     $query = $this->db->get('tbl_detail_termin');

    //     $jumlahTermin = $this->db->where('id_termin', $id_termin)->count_all_results('tbl_termin');

    //     if ($jumlahTermin <= 1) {
    //         $row = $query->row();

    //         $jml_terima = (int) $row->jml_terima;
    //         $jml_kontrak     = (int) $row->jml_brg_kontrak;
    //         $sisa = (int)($jml_kontrak - $jml_terima);

    //         if ($sisa <= 0) {
    //             $status = 2;
    //         } else {
    //             $status = 1;
    //         }
    //     } else {
    //         $status = 2;
    //     }
    //     $this->db->where('id_termin', $id_termin);
    //     $this->db->where('termin_ke', $termin_ke);
    //     $this->db->update('tbl_termin', [
    //         'status' => $status
    //     ]);
    // }

    public function updateStatusTermin($id_termin, $termin_ke)
    {
        // cek mode
        $rowFlag = $this->db->select('bertahap')->from('tbl_termin')
            ->where('id_termin', $id_termin)
            ->order_by('termin_ke', 'DESC')->limit(1)->get()->row();
        $isBertahap = $rowFlag && strtolower($rowFlag->bertahap ?? 'no') === 'yes';

        if ($isBertahap) {
            // --- MODE BERTAHAP (tetap seperti sebelumnya): termin selesai jika delta=0
            $agg = $this->db->select("
            COALESCE(SUM(CASE WHEN COALESCE(jml_terima_posted,0) < jml_terima THEN 1 ELSE 0 END), 0) AS kurang_posted
        ", false)->from('tbl_detail_termin')
                ->where('id_termin', $id_termin)
                ->where('termin_ke', $termin_ke)
                ->get()->row();

            $kurangPosted = (int)($agg->kurang_posted ?? 0);
            $status = ($kurangPosted > 0) ? 0 : 2; // 0 kirim gudang, 2 selesai

        } else {
            // --- MODE NORMAL:
            // Penentuan status per-termin *hanya* dari progress gudang pada termin ini:
            // - Belum ada terima  -> 1 (TPHP)
            // - Ada terima & masih ada delta (posted < terima) -> 0 (kirim gudang)
            // - Semua yang diterima sudah dipost -> 2 (selesai), walau "kurang" dibanding rencana per-termin
            $agg = $this->db->select("
            SUM(jml_terima)                            AS terima_qty,
            SUM(COALESCE(jml_terima_posted,0))         AS posted_qty
        ", false)->from('tbl_detail_termin')
                ->where('id_termin', $id_termin)
                ->where('termin_ke', $termin_ke)
                ->get()->row();

            $terima = (int)($agg->terima_qty ?? 0);
            $posted = (int)($agg->posted_qty ?? 0);

            if ($terima <= 0) {
                $status = 1; // belum ada TPHP
            } elseif ($posted < $terima) {
                $status = 0; // sudah kirim gudang tapi belum selesai dipost
            } else {
                $status = 2; // gudang selesai mempost termin ini
            }
        }

        $this->db->where(['id_termin' => $id_termin, 'termin_ke' => $termin_ke])
            ->update('tbl_termin', ['status' => $status]);
    }


    public function updateStatusKontrak($no_faktur, $id_termin)
    {
        // Short-circuit: bila semua termin selesai (≠0 & ≠1) maka kontrak = 0
        $unfinished = (int) ($this->db->select('COUNT(*) AS n')
            ->from('tbl_termin')
            ->where('id_termin', $id_termin)
            ->where_in('status', [0, 1])
            ->get()->row()->n ?? 0);
        if ($unfinished === 0) {
            $this->db->where('no_faktur', $no_faktur)->update('tbl_kontrak', ['st_kontrak' => 0]);
            return;
        }

        // cek mode
        $rowFlag = $this->db->select('bertahap')->from('tbl_termin')
            ->where('id_termin', $id_termin)
            ->order_by('termin_ke', 'DESC')->limit(1)->get()->row();
        $isBertahap = $rowFlag && strtolower($rowFlag->bertahap ?? 'no') === 'yes';

        if ($isBertahap) {
            // --- BERTAHAP: target MAX, kontrak 9 jika masih delta; 8 jika masih sisa; 0 bila tuntas
            $qKurangTerima = $this->db->query("
            SELECT COUNT(*) AS n FROM (
              SELECT kode_barang,
                     MAX(jml_brg_kontrak) AS kontrak_qty,
                     SUM(jml_terima)      AS terima_qty
              FROM tbl_detail_termin
              WHERE id_termin = ?
              GROUP BY kode_barang
            ) x WHERE x.terima_qty < x.kontrak_qty
        ", [$id_termin])->row();
            $kurangTerimaAll = (int)($qKurangTerima->n ?? 0);

            $qKurangPosted = $this->db->query("
            SELECT COUNT(*) AS n FROM (
              SELECT kode_barang,
                     SUM(COALESCE(jml_terima_posted,0)) AS posted_qty,
                     SUM(jml_terima)                    AS terima_qty
              FROM tbl_detail_termin
              WHERE id_termin = ?
              GROUP BY kode_barang
            ) y WHERE y.posted_qty < y.terima_qty
        ", [$id_termin])->row();
            $kurangPostedAll = (int)($qKurangPosted->n ?? 0);

            $st = 0;
            if ($kurangPostedAll > 0)      $st = 9;
            elseif ($kurangTerimaAll > 0)  $st = 8;

            $this->db->where('no_faktur', $no_faktur)->update('tbl_kontrak', ['st_kontrak' => $st]);
        } else {
            // --- NORMAL: target SUM lintas-termin (bukan MAX)
            $qKurangTerima = $this->db->query("
            SELECT COUNT(*) AS n FROM (
              SELECT kode_barang,
                     SUM(jml_brg_kontrak) AS kontrak_qty,  -- <== bedanya di sini: SUM
                     SUM(jml_terima)      AS terima_qty
              FROM tbl_detail_termin
              WHERE id_termin = ?
              GROUP BY kode_barang
            ) x WHERE x.terima_qty < x.kontrak_qty
        ", [$id_termin])->row();

            $kurangTerimaAll = (int)($qKurangTerima->n ?? 0);
            $st = ($kurangTerimaAll > 0) ? 8 : 0;

            $this->db->where('no_faktur', $no_faktur)->update('tbl_kontrak', ['st_kontrak' => $st]);
        }
    }


    public function isBertahap($id_termin)
    {
        $row = $this->db->select('bertahap')->from('tbl_termin')
            ->where('id_termin', $id_termin)
            ->order_by('termin_ke', 'DESC')->limit(1)->get()->row();
        return $row && strtolower($row->bertahap ?? 'no') === 'yes';
    }

    // Termin selesai jika SEMUA item: jml_terima == jml_brg_kontrak DAN jml_terima_posted == jml_terima
    public function updateStatusTermin_v2($id_termin, $termin_ke)
    {
        $row = $this->db->select("
        SUM(CASE WHEN jml_terima < jml_brg_kontrak THEN 1 ELSE 0 END) AS kurang_terima,
        SUM(CASE WHEN COALESCE(jml_terima_posted,0) < jml_terima THEN 1 ELSE 0 END) AS kurang_posted
    ", false)->from('tbl_detail_termin')
            ->where('id_termin', $id_termin)
            ->where('termin_ke', $termin_ke)
            ->get()->row();

        $kurang_terima  = (int)($row->kurang_terima ?? 0);
        $kurang_posted  = (int)($row->kurang_posted ?? 0);

        $status = ($kurang_terima === 0 && $kurang_posted === 0) ? 2 : 0; // 2=selesai, 0=kirim gudang
        $this->db->where('id_termin', $id_termin)->where('termin_ke', $termin_ke)
            ->update('tbl_termin', ['status' => $status]);
    }

    // Kontrak (per faktur) selesai jika SEMUA termin item-nya sudah posted penuh
    public function updateStatusKontrak_v2($no_faktur, $id_termin)
    {
        // Cari semua termin_ke yang terkait id_termin ini
        $termins = $this->db->select('termin_ke')->from('tbl_termin')
            ->where('id_termin', $id_termin)->get()->result_array();
        if (!$termins) return;

        $unfinished = 0;
        foreach ($termins as $t) {
            $row = $this->db->select("
            SUM(CASE WHEN jml_terima < jml_brg_kontrak THEN 1 ELSE 0 END) AS kurang_terima,
            SUM(CASE WHEN COALESCE(jml_terima_posted,0) < jml_terima THEN 1 ELSE 0 END) AS kurang_posted
        ", false)->from('tbl_detail_termin')
                ->where('id_termin', $id_termin)
                ->where('termin_ke', (int)$t['termin_ke'])
                ->get()->row();

            if ((int)$row->kurang_terima > 0 || (int)$row->kurang_posted > 0) {
                $unfinished++;
                break;
            }
        }

        // Jika masih unfinished → 9 (kirim gudang), jika semua selesai → 0 (selesai)
        $st_kontrak = ($unfinished > 0) ? 9 : 0;
        $this->db->where('no_faktur', $no_faktur)->update('tbl_kontrak', ['st_kontrak' => $st_kontrak]);
    }


    public function updateStatusTerminRetur($id_termin, $termin_ke)
    {
        $this->db->where('id_termin', $id_termin);
        $this->db->where('termin_ke', $termin_ke);
        $this->db->update('tbl_termin', [
            'status' => '-1'
        ]);
    }
    public function countDetailKontrak($search = '')
    {
        $this->db->select('tbl_kontrak.no_kontrak')
            ->from('tbl_kontrak')
            ->join('tbl_detail_kontrak', 'tbl_kontrak.no_kontrak = tbl_detail_kontrak.no_kontrak AND tbl_kontrak.no_faktur = tbl_detail_kontrak.no_faktur')
            ->join('tbl_supplier', 'tbl_kontrak.id_supplier = tbl_supplier.id_supplier')
            ->where('tbl_kontrak.st_kontrak', '2')
            ->or_where('tbl_kontrak.st_kontrak', '3')
            ->group_by('tbl_kontrak.no_faktur');

        if (!empty($search)) {
            $this->db->like('tbl_kontrak.no_kontrak', $search);
            $this->db->or_like('tbl_kontrak.no_faktur', $search);
            $this->db->or_like('tbl_supplier.nama_supplier', $search);
        }

        $sql = $this->db->get_compiled_select();

        $query = $this->db->query("SELECT COUNT(*) AS numrows FROM ($sql) AS subquery");
        $result = $query->row();

        return $result->numrows;
    }

    public function getBadgeCount()
    {
        $this->db->select('COUNT(*) AS badge_count')
            ->from('tbl_kontrak')
            ->join('tbl_termin', 'tbl_kontrak.id_termin = tbl_termin.id_termin', 'left')
            ->where('tbl_termin.status', 0);

        $query = $this->db->get();
        $result = $query->row();

        return $result->badge_count;
    }

    public function get_badge_count()
    {
        $this->load->model('kontrak_model');
        $badgeCount = $this->getBadgeCount();

        echo json_encode(array('badge_count' => $badgeCount));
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

    public function dataKontrak_byStatKontrak($st_kontrak)
    {
        $this->db->select('*');
        $this->db->from('tbl_kontrak');
        $this->db->where('st_kontrak', $st_kontrak);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_kontrak_by_no_faktur($no_faktur)
    {
        $this->db->select('
            tbl_kontrak.no_kontrak,
            tbl_kontrak.kode_anggaran,
            tbl_kontrak.no_faktur,
            tbl_kontrak.tgl_faktur,
            tbl_kontrak.tgl_terima,
            tbl_kontrak.tgl_kontrak_awal,
            tbl_kontrak.tgl_kontrak_akhir,
            tbl_supplier.nama_supplier,
            tbl_detail_kontrak.kode_barang,
            tbl_barang.nama_barang,
            tbl_barang.satuan,
            tbl_barang.jenis_barang,
            tbl_barang.kategori_barang,
            tbl_detail_kontrak.jml_brg_kontrak,
            tbl_detail_kontrak.jml_brg_terima,
            tbl_detail_kontrak.harga,
            tbl_user.nama_pegawai,
            tbl_kontrak.st_kontrak
        ');
        $this->db->from('tbl_kontrak');
        $this->db->join('tbl_detail_kontrak', 'tbl_kontrak.no_kontrak = tbl_detail_kontrak.no_kontrak AND tbl_kontrak.no_faktur = tbl_detail_kontrak.no_faktur');
        $this->db->join('tbl_barang', 'tbl_detail_kontrak.kode_barang = tbl_barang.kode_barang');
        $this->db->join('tbl_supplier', 'tbl_kontrak.id_supplier = tbl_supplier.id_supplier');
        $this->db->join('tbl_user', 'tbl_user.id_user = tbl_kontrak.id_user');
        $this->db->where('tbl_kontrak.no_faktur', $no_faktur);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_detail_pengadaan($id_pengadaan)
    {
        $this->db->distinct();
        $this->db->select('tbl_detail_pengadaan.kode_barang, tbl_barang.nama_barang, tbl_detail_pengadaan.jml_pengadaan, tbl_detail_pengadaan.harga, tbl_detail_pengadaan.id_pengadaan');
        $this->db->from('tbl_batch');
        $this->db->join('tbl_barang', 'tbl_batch.kode_barang = tbl_barang.kode_barang');
        $this->db->join('tbl_detail_pengadaan', 'tbl_detail_pengadaan.kode_barang = tbl_batch.kode_barang');
        $this->db->where('tbl_detail_pengadaan.id_pengadaan', $id_pengadaan);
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

    public function getdetail_pengadaan_sisa($kode_barang_array, $no_faktur_array)
    {
        $this->db->select('id_pengadaan, no_kontrak, no_faktur, no_batch, kode_barang, SUM(jml_pengadaan) AS jml_pengadaan');
        $this->db->from('tbl_detail_pengadaan');
        $this->db->where('kode_barang', $kode_barang_array);
        $this->db->where('no_faktur', $no_faktur_array);
        $query = $this->db->get();
        return $query->row_array();
    }

    public function get_all_suppliers()
    {
        return $this->db->get('tbl_supplier')->result_array();
    }

    public function insert_pengadaan($data)
    {
        $this->db->insert('tbl_pengadaan', $data);
        return $this->db->insert_id();
    }

    public function insert_detail_pengadaan($id_pengadaan, $data)
    {
        $data['id_pengadaan'] = $id_pengadaan;
        $this->db->insert('tbl_detail_pengadaan', $data);
    }

    public function insert_batch($id_pengadaan, $data)
    {
        $data['id_pengadaan'] = $id_pengadaan;
        $this->db->insert('tbl_batch', $data);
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
