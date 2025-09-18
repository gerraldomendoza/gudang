<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengeluaranunit_model extends CI_Model
{


    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_last_id()
    {
        $last_id = $this->db->select('RIGHT(id_pl_unit, 4) as last_id')
            ->order_by('id_pl_unit', 'DESC')
            ->limit(1)
            ->get('tbl_pengeluaran_unit')
            ->row_array();

        return isset($last_id['last_id']) ? (int)$last_id['last_id'] : 0;
    }


    public function get_stok_unit($id_user)
    {
        $this->db->select('
        tbl_barang_unit.kode_barang,
        tbl_barang.nama_barang,
        tbl_barang_unit.stok_unit,
        tbl_barang_unit.id_user,
        tbl_user.unit_asal,
        tbl_barang.satuan
        ');
        $this->db->from('tbl_barang_unit');
        $this->db->join('tbl_barang', 'tbl_barang_unit.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->join('tbl_user', 'tbl_user.id_user = tbl_barang_unit.id_user', 'left');
        $this->db->where('tbl_barang_unit.id_user', $id_user);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_penerimaan_unit_details()
    {
        $this->db->select('*');
        $this->db->from('tbl_penerimaan_unit');
        $this->db->join('tbl_detail_penerimaan_unit', 'tbl_penerimaan_unit.id_pn_unit = tbl_detail_penerimaan_unit.id_pn_unit');

        $query = $this->db->get();
        return $query->result_array();
    }

    // public function getDatatablePengeluaranUnit($postData = null)
    // {

    //     $response = array();

    //     $draw = $postData['draw'];
    //     $start = $postData['start'];
    //     $rowperpage = $postData['length'];
    //     $columnIndex = $postData['order'][0]['column'];
    //     $columnName = $postData['columns'][$columnIndex]['data'];
    //     $columnSortOrder = $postData['order'][0]['dir'];
    //     $searchValue = $postData['search']['value'];
    //     $searchByFromdate = $postData['startDate'];
    //     $searchByTodate = $postData['endDate'];
    //     $searchByKodeBarang = $postData['kode_barang'];
    //     $id_user = $this->session->userdata('id_user');
    //     $id_unit = $this->session->userdata('id_unit');

    //     $searchQuery = "1=1";
    //     if ($searchValue != '') {
    //         $searchQuery = " (tbl_barang.kode_barang LIKE '%" . $searchValue . "%' OR  
    //                         tbl_barang.nama_barang LIKE '%" . $searchValue . "%' OR
    //                         tbl_trans_unit.kode_barang LIKE '%" . $searchValue . "%') ";
    //     }


    //     $searchQueryDate = "";
    //     if (!empty($searchByFromdate) && !empty($searchByTodate)) {
    //         $searchQueryDate = " AND tbl_trans_unit.tgl_trans BETWEEN '$searchByFromdate' AND '$searchByTodate'";
    //     }

    //     $searchQueryKodeBarang = "";
    //     if (!empty($searchByKodeBarang)) {
    //         $searchQueryKodeBarang = " AND tbl_barang.kode_barang = '$searchByKodeBarang'";
    //     }

    //     ## Total number of records without filtering
    //     $query1 = $this->db->query("SELECT
    //                                     `tbl_trans_unit`.`kode_barang`
    //                                     , `tbl_barang`.`nama_barang`
    //                                     , `tbl_trans_unit`.`jenis_trans`
    //                                     , `tbl_trans_unit`.`tgl_trans`
    //                                     , `tbl_trans_unit`.`stok_awal`
    //                                     , `tbl_trans_unit`.`jml_masuk`
    //                                     , `tbl_trans_unit`.`jml_pengeluaran`
    //                                     , `tbl_trans_unit`.`sisa`
    //                                     , `tbl_trans_unit`.`ket`
    //                                     , `tbl_user`.`id_user`
    //                                     , `tbl_user`.`unit_asal`
    //                                     , `tbl_user`.`id_unit`
    //                                 FROM
    //                                     `tbl_barang_unit`
    //                                     JOIN `tbl_trans_unit` 
    //                                         ON (`tbl_barang_unit`.`kode_barang` = `tbl_trans_unit`.`kode_barang`) AND (`tbl_trans_unit`.`id_user` = `tbl_barang_unit`.`id_user`)
    //                                     JOIN `tbl_barang` 
    //                                         ON (`tbl_barang_unit`.`kode_barang` = `tbl_barang`.`kode_barang`)
    //                                     JOIN `tbl_user` 
    //                                         ON (`tbl_user`.`id_user` = `tbl_trans_unit`.`id_user`)
    //                                 WHERE `tbl_barang_unit`.`id_user` = '$id_user'
    //                                 ORDER BY tbl_trans_unit.tgl_trans DESC");
    //     $result1 = $query1->result_array();
    //     $totalRecords = count($result1);

    //     ## Total number of record with filtering
    //     $query2 = $this->db->query("SELECT
    //                                     `tbl_trans_unit`.`kode_barang`
    //                                     , `tbl_barang`.`nama_barang`
    //                                     , `tbl_trans_unit`.`jenis_trans`
    //                                     , `tbl_trans_unit`.`tgl_trans`
    //                                     , `tbl_trans_unit`.`stok_awal`
    //                                     , `tbl_trans_unit`.`jml_masuk`
    //                                     , `tbl_trans_unit`.`jml_pengeluaran`
    //                                     , `tbl_trans_unit`.`sisa`
    //                                     , `tbl_trans_unit`.`ket`
    //                                     , `tbl_user`.`id_user`
    //                                     , `tbl_user`.`unit_asal`
    //                                 FROM
    //                                     `tbl_barang_unit`
    //                                     JOIN `tbl_trans_unit` 
    //                                         ON (`tbl_barang_unit`.`kode_barang` = `tbl_trans_unit`.`kode_barang`) AND (`tbl_trans_unit`.`id_user` = `tbl_barang_unit`.`id_user`)
    //                                     JOIN `tbl_barang` 
    //                                         ON (`tbl_barang_unit`.`kode_barang` = `tbl_barang`.`kode_barang`)
    //                                     JOIN `tbl_user` 
    //                                         ON (`tbl_user`.`id_user` = `tbl_trans_unit`.`id_user`)
    //                                  WHERE `tbl_barang_unit`.`id_user` = '$id_user' AND $searchQuery
    //                                 GROUP BY `tbl_trans_unit`.`id`
    //                                 ORDER BY tbl_trans_unit.tgl_trans DESC");
    //     $result2 = $query2->result_array();
    //     $totalRecordwithFilter = count($result2);


    //     ## Fetch records
    //     if ($searchQuery != '') {
    //         $records = $this->db->query("SELECT
    //                                     `tbl_trans_unit`.`kode_barang`
    //                                     , `tbl_barang`.`nama_barang`
    //                                     , `tbl_trans_unit`.`jenis_trans`
    //                                     , `tbl_trans_unit`.`tgl_trans`
    //                                     , `tbl_trans_unit`.`stok_awal`
    //                                     , `tbl_trans_unit`.`jml_masuk`
    //                                     , `tbl_trans_unit`.`jml_pengeluaran`
    //                                     , `tbl_trans_unit`.`sisa`
    //                                     , `tbl_trans_unit`.`ket`
    //                                     , `tbl_user`.`id_user`
    //                                     , `tbl_user`.`unit_asal`
    //                                 FROM
    //                                     `tbl_barang_unit`
    //                                     JOIN `tbl_trans_unit` 
    //                                         ON (`tbl_barang_unit`.`kode_barang` = `tbl_trans_unit`.`kode_barang`) AND (`tbl_trans_unit`.`id_user` = `tbl_barang_unit`.`id_user`)
    //                                     JOIN `tbl_barang` 
    //                                         ON (`tbl_barang_unit`.`kode_barang` = `tbl_barang`.`kode_barang`)
    //                                     JOIN `tbl_user` 
    //                                         ON (`tbl_user`.`id_user` = `tbl_trans_unit`.`id_user`)
    //                                     WHERE `tbl_barang_unit`.`id_user` = '$id_user' AND $searchQuery $searchQueryDate $searchQueryKodeBarang
    //                                     GROUP BY `tbl_trans_unit`.`id`
    //                                     ORDER BY tbl_trans_unit.tgl_trans DESC
    //                                     LIMIT $rowperpage OFFSET $start");
    //         $records = $records->result();
    //     } else {
    //         $records = $this->db->query("SELECT
    //                                     `tbl_trans_unit`.`kode_barang`
    //                                     , `tbl_barang`.`nama_barang`
    //                                     , `tbl_trans_unit`.`jenis_trans`
    //                                     , `tbl_trans_unit`.`tgl_trans`
    //                                     , `tbl_trans_unit`.`stok_awal`
    //                                     , `tbl_trans_unit`.`jml_masuk`
    //                                     , `tbl_trans_unit`.`jml_pengeluaran`
    //                                     , `tbl_trans_unit`.`sisa`
    //                                     , `tbl_trans_unit`.`ket`
    //                                     , `tbl_user`.`id_user`
    //                                     , `tbl_user`.`unit_asal`
    //                                 FROM
    //                                     `tbl_barang_unit`
    //                                     JOIN `tbl_trans_unit` 
    //                                         ON (`tbl_barang_unit`.`kode_barang` = `tbl_trans_unit`.`kode_barang`) AND (`tbl_trans_unit`.`id_user` = `tbl_barang_unit`.`id_user`)
    //                                     JOIN `tbl_barang` 
    //                                         ON (`tbl_barang_unit`.`kode_barang` = `tbl_barang`.`kode_barang`)
    //                                     JOIN `tbl_user` 
    //                                         ON (`tbl_user`.`id_user` = `tbl_trans_unit`.`id_user`)
    //                                     WHERE `tbl_barang_unit`.`id_user` = '$id_user' AND $searchQuery $searchQueryDate $searchQueryKodeBarang
    //                                     GROUP BY `tbl_trans_unit`.`id`
    //                                     ORDER BY tbl_trans_unit.tgl_trans DESC
    //                                     LIMIT $rowperpage OFFSET $start");
    //         $records = $records->result();
    //     }

    //     $nomor = 0;
    //     $data = array();
    //     foreach ($records as $record) {
    //         $nomor++;
    //         $delete = '';
    //         $ket = '';

    //         if ($record->jenis_trans == '3') {
    //             $ket = 'Barang Opname';
    //         } else if ($record->jml_masuk > 0) {
    //             $ket = 'Barang Masuk';
    //         } else {
    //             $ket = 'Barang Keluar';
    //         }

    //         $stok_awal = '';
    //         $stok_akhir = '';
    //         if ($record->jml_masuk > 0) {
    //             $stok_awal = '0';
    //             $stok_akhir = $stok_awal + $record->jml_masuk - $record->jml_pengeluaran;
    //         } else {
    //             $stok_awal = $record->stok_awal;
    //             $stok_akhir = $record->sisa;
    //         }

    //         if (empty($record->ket)) {
    //             $inputKet = '-';
    //         } else {
    //             $inputKet = $record->ket;
    //         }



    //         $data[] = array(
    //             "nomor" => $nomor,
    //             "kode_barang" => $record->kode_barang,
    //             "nama_barang" => $record->nama_barang,
    //             "tgl_trans" => $record->tgl_trans,
    //             "stok_awal" => $record->stok_awal,
    //             "jml_masuk" => $record->jml_masuk,
    //             "jml_pengeluaran" => $record->jml_pengeluaran,
    //             "sisa" => $record->sisa,
    //             "jenis_transaksi" => $ket,
    //             "keterangan" => $inputKet
    //         );
    //     }


    //     ## Response
    //     $response = array(
    //         "draw" => intval($draw),
    //         "iTotalRecords" => $totalRecords,
    //         "iTotalDisplayRecords" => $totalRecordwithFilter,
    //         "aaData" => $data
    //     );

    //     return $response;
    // }

    public function getDatatablePengeluaranUnit($postData = null)
    {
        $id_user = $this->session->userdata('id_user');
        $id_unit = $this->session->userdata('id_unit');

        // --- Ambil parameter DataTables ---
        $draw        = (int)($postData['draw'] ?? 1);
        $start       = (int)($postData['start'] ?? 0);
        $rowperpage  = isset($postData['length']) ? (int)$postData['length'] : 10; // -1 = ambil semua
        $columnIndex = (int)($postData['order'][0]['column'] ?? 0);
        $columnSortOrder = strtolower($postData['order'][0]['dir'] ?? 'desc');

        // search bisa dikirim default (obj) atau di-override string oleh preXhr
        $searchValue = '';
        if (isset($postData['search'])) {
            $searchValue = is_array($postData['search'])
                ? trim($postData['search']['value'] ?? '')
                : trim((string)$postData['search']);
        }

        $searchByFromdate   = trim($postData['startDate'] ?? '');
        $searchByTodate     = trim($postData['endDate'] ?? '');
        $searchByKodeBarang = trim($postData['kode_barang'] ?? '');

        // Pemetaan kolom DataTables -> kolom DB (untuk ORDER BY)
        $columnsMap = [
            'nomor'            => 'tbl_trans_unit.tgl_trans',     // fallback
            'kode_barang'      => 'tbl_trans_unit.kode_barang',
            'nama_barang'      => 'tbl_barang.nama_barang',
            'tgl_trans'        => 'tbl_trans_unit.tgl_trans',
            'stok_awal'        => 'tbl_trans_unit.stok_awal',
            'jml_masuk'        => 'tbl_trans_unit.jml_masuk',
            'jml_pengeluaran'  => 'tbl_trans_unit.jml_pengeluaran',
            'sisa'             => 'tbl_trans_unit.sisa',
            'jenis_transaksi'  => 'tbl_trans_unit.jenis_trans',   // diturunkan jadi label di PHP
            'keterangan'       => 'tbl_trans_unit.ket',
        ];

        $columnName = $postData['columns'][$columnIndex]['data'] ?? 'tgl_trans';
        $orderByCol = $columnsMap[$columnName] ?? 'tbl_trans_unit.tgl_trans';
        $orderDir   = ($columnSortOrder === 'asc') ? 'asc' : 'desc';

        // Helper untuk apply join & where dasar
        $applyBase = function () use ($id_unit) {
            $this->db->from('tbl_barang_unit')
                ->join('tbl_trans_unit', 'tbl_barang_unit.kode_barang = tbl_trans_unit.kode_barang AND tbl_trans_unit.id_unit = tbl_barang_unit.id_unit', 'left')
                ->join('tbl_barang', 'tbl_barang_unit.kode_barang = tbl_barang.kode_barang', 'left')
                ->join('tbl_user', 'tbl_user.id_unit = tbl_trans_unit.id_unit', 'left')
                ->where('tbl_barang_unit.id_unit', $id_unit);
        };

        // Helper filter pencarian/ rentang tanggal/ kode
        $applyFilters = function () use ($searchValue, $searchByFromdate, $searchByTodate, $searchByKodeBarang) {
            if ($searchValue !== '') {
                $this->db->group_start()
                    ->like('tbl_barang.kode_barang', $searchValue)
                    ->or_like('tbl_barang.nama_barang', $searchValue)
                    ->or_like('tbl_trans_unit.kode_barang', $searchValue)
                    ->group_end();
            }
            if ($searchByFromdate !== '' && $searchByTodate !== '') {
                $this->db->where('tbl_trans_unit.tgl_trans >=', $searchByFromdate)
                    ->where('tbl_trans_unit.tgl_trans <=', $searchByTodate);
            }
            if ($searchByKodeBarang !== '') {
                $this->db->where('tbl_barang.kode_barang', $searchByKodeBarang);
            }
        };

        // ---- Total tanpa filter ----
        $this->db->reset_query();
        $applyBase();
        $totalRecords = (int)$this->db->count_all_results();

        // ---- Total dengan filter ----
        $this->db->reset_query();
        $this->db->select('COUNT(DISTINCT tbl_trans_unit.id) AS cnt', false);
        $applyBase();
        $applyFilters();
        $rowCnt = $this->db->get()->row();
        $totalRecordwithFilter = (int)($rowCnt->cnt ?? 0);

        // ---- Data utama (filtered + order + paging/ekspor) ----
        $this->db->reset_query();
        $this->db->select('
        tbl_trans_unit.id,
        tbl_trans_unit.kode_barang,
        tbl_barang.nama_barang,
        tbl_trans_unit.jenis_trans,
        tbl_trans_unit.tgl_trans,
        tbl_trans_unit.stok_awal,
        tbl_trans_unit.jml_masuk,
        tbl_trans_unit.jml_pengeluaran,
        tbl_trans_unit.sisa,
        tbl_trans_unit.ket
    ', false);
        $applyBase();
        $applyFilters();

        // DISTINCT untuk antisipasi duplikasi join
        $this->db->distinct();

        // ORDER
        $this->db->order_by($orderByCol, $orderDir);

        // LIMIT (jika bukan ekspor semua)
        if ($rowperpage !== -1) {
            $this->db->limit($rowperpage, $start);
        }

        $records = $this->db->get()->result();

        // --- Susun data untuk DataTables (termasuk perhitungan ket/stok akhir) ---
        $data = [];
        $nomor = ($rowperpage === -1) ? 1 : ($start + 1); // ekspor mulai dari 1, paging sesuai posisi

        foreach ($records as $r) {
            // jenis transaksi label
            if ((string)$r->jenis_trans === '3') {
                $jenisLabel = 'Barang Opname';
            } elseif ((int)$r->jml_masuk > 0) {
                $jenisLabel = 'Barang Masuk';
            } else {
                $jenisLabel = 'Barang Keluar';
            }

            // stok awal & akhir untuk tampilan
            if ((int)$r->jml_masuk > 0) {
                $stok_awal_display = 0;
                $sisa_display      = $stok_awal_display + (int)$r->jml_masuk - (int)$r->jml_pengeluaran;
            } else {
                $stok_awal_display = (int)$r->stok_awal;
                $sisa_display      = (int)$r->sisa;
            }

            $data[] = [
                'nomor'            => $nomor++,
                'kode_barang'      => $r->kode_barang,
                'nama_barang'      => $r->nama_barang,
                'tgl_trans'        => $r->tgl_trans,
                'stok_awal'        => $r->stok_awal,
                'jml_masuk'        => (int)$r->jml_masuk,
                'jml_pengeluaran'  => (int)$r->jml_pengeluaran,
                'sisa'             => $r->sisa,
                'jenis_transaksi'  => $jenisLabel,
                'keterangan'       => ($r->ket === null || $r->ket === '') ? '-' : $r->ket,
            ];
        }

        // --- Response untuk DataTables ---
        return [
            'draw'                 => $draw,
            'iTotalRecords'        => $totalRecords,
            'iTotalDisplayRecords' => $totalRecordwithFilter,
            'aaData'               => $data,
        ];
    }


    public function get_last_id_trans_unit()
    {
        $last_id = $this->db->select('RIGHT(id_trans, 4) as last_id')
            ->order_by('id_trans', 'DESC')
            ->limit(1)
            ->get('tbl_trans_unit')
            ->row_array();

        return isset($last_id['last_id']) ? (int)$last_id['last_id'] : 0;
    }


    public function getDataTransUnit()
    {
        $this->db->select('
            tbl_trans_unit.kode_barang,
            tbl_barang.nama_barang,
            tbl_trans_unit.tgl_trans,
            tbl_trans_unit.stok_awal,
            tbl_trans_unit.jml_masuk,
            tbl_trans_unit.jml_pengeluaran,
            tbl_trans_unit.sisa,
            tbl_user.id_user,
            tbl_user.unit_asal
        ');
        $this->db->from('tbl_barang_unit');
        $this->db->join('tbl_trans_unit', 'tbl_barang_unit.kode_barang = tbl_trans_unit.kode_barang AND tbl_trans_unit.id_user = tbl_barang_unit.id_user');
        $this->db->join('tbl_barang', 'tbl_barang_unit.kode_barang = tbl_barang.kode_barang');
        $this->db->join('tbl_user', 'tbl_user.id_user = tbl_trans_unit.id_user');

        $query = $this->db->get();
        return $query->result();
    }


    public function get_stok_unit_perBarang($id_unit)
    {
        $this->db->select('
        tbl_barang_unit.kode_barang,
        tbl_barang.nama_barang,
        tbl_barang_unit.stok_unit,
        tbl_barang_unit.id_user,
        tbl_barang_unit.id_unit,
        tbl_user.unit_asal,
        tbl_barang.satuan
        ');
        $this->db->from('tbl_barang_unit');
        $this->db->join('tbl_barang', 'tbl_barang_unit.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->join('tbl_user', 'tbl_user.id_user = tbl_barang_unit.id_user', 'left');
        $this->db->where('tbl_barang_unit.id_unit', $id_unit);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function ajax_get_stok_unit($id_unit, $kode_barang)
    {
        $this->db->select('
                        tbl_barang_unit.kode_barang
                        , tbl_barang.nama_barang
                        , tbl_barang_unit.stok_unit
                        , tbl_barang_unit.id_unit
                        , tbl_unit_name.nama_unit
        ');
        $this->db->from('tbl_barang_unit');
        $this->db->join('tbl_unit_name', 'tbl_barang_unit.id_unit = tbl_unit_name.id', 'left');
        $this->db->join('tbl_barang', 'tbl_barang_unit.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->where('tbl_barang_unit.id_unit', $id_unit);
        $this->db->where('tbl_barang_unit.kode_barang', $kode_barang);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function insert_batch($id_pl_unit, $data)
    {
        $data['id_pl_unit'] = $id_pl_unit;
        $this->db->insert('tbl_detail_pengeluaran_unit', $data);
    }

    public function insert_trans_unit($data)
    {
        $this->db->insert('tbl_trans_unit', $data);
    }

    public function simpanDataPengeluaran($data_pengeluaran)
    {
        $this->db->trans_start();

        $this->db->insert('tbl_pengeluaran_unit', $data_pengeluaran);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }

    public function updateStatusOpname($prosesOpname)
    {
        $this->db->trans_start();

        foreach ($prosesOpname as $item) {
            $data = array(
                'selisih' => $item['selisih'],
                'opname_at' => $item['tgl_opname'],
                'stat_opname' => '1',
                'stok_unit_real' => $item['stok_real']
            );
            $this->db->set($data);
            $this->db->where('id', $item['id']);
            $this->db->update('tbl_detail_permintaan');

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                return FALSE;
            }
        }

        foreach ($prosesOpname as $item_pengeluaran) {
            $data = array(
                'stok_unit' => $item_pengeluaran['stok_real'],
                'opname_at' => $item_pengeluaran['tgl_opname']
            );

            $this->db->set($data);
            $this->db->where('kode_barang', $item_pengeluaran['kode_barang']);
            $this->db->where('id_user', $item_pengeluaran['id_user']);
            $this->db->update('tbl_barang_unit');

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                return FALSE;
            }
        }


        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return FALSE;
        } else {
            return TRUE;
        }
    }

    public function cekStokBatch($kode_barang, $id_unit, $jml_pengeluaran)
    {
        $query = $this->db->select('stok_unit')
            ->from('tbl_barang_unit')
            ->where('kode_barang', $kode_barang)
            ->where('id_unit', $id_unit)
            ->get();

        if ($query->num_rows() > 0) {
            $row = $query->row();
            $stok_unit = $row->stok_unit;
            if ($stok_unit >= $jml_pengeluaran) {
                return TRUE;
            }
        }
        return FALSE;
    }

    public function viewStokUnit($kode_barang, $id_unit)
    {
        $this->db->select('stok_unit');
        $this->db->from('tbl_barang_unit');
        $this->db->where('kode_barang', $kode_barang);
        $this->db->where('id_unit', $id_unit);

        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            return $query->row()->stok_unit;
        } else {
            return 0;
        }
    }

    public function kurangiStokBatch($kode_barang, $id_unit, $jml_pengeluaran)
    {
        $this->db->set('stok_unit', 'stok_unit - ' . $jml_pengeluaran, false);
        $this->db->where('kode_barang', $kode_barang);
        $this->db->where('id_unit', $id_unit);
        $this->db->update('tbl_barang_unit');
    }
}
