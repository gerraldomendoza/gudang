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
    var $column_order = ['id_tbl_termin', 'no_kontrak', 'termin_ke', null];
    var $column_search = ['no_kontrak'];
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
        $this->db->where('tbl_termin.status', 0);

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

    public function getDatatablePenerimaan($postData = null)
    {


        $response = array();

        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length'];
        $columnIndex = $postData['order'][0]['column'];
        $columnName = $postData['columns'][$columnIndex]['data'];
        $columnSortOrder = $postData['order'][0]['dir'];
        $searchValue = $postData['search']['value'];
        $searchByFromdate = $postData['startDate'];
        $searchByTodate = $postData['endDate'];
        $searchByKodeBarang = $postData['kode_barang'];

        $searchQuery = "1=1";
        if ($searchValue != '') {
            $searchQuery = " (tbl_barang.kode_barang LIKE '%" . $searchValue . "%' OR  
                            tbl_barang.nama_barang LIKE '%" . $searchValue . "%' OR
                            tbl_trans_barang.no_batch LIKE '%" . $searchValue . "%') ";
        }


        $searchQueryDate = "";
        if (!empty($searchByFromdate) && !empty($searchByTodate)) {
            $searchQueryDate = " AND tbl_trans_barang.tgl_trans BETWEEN '$searchByFromdate' AND '$searchByTodate'";
        }

        $searchQueryKodeBarang = "";
        if (!empty($searchByKodeBarang)) {
            $searchQueryKodeBarang = " AND tbl_barang.kode_barang = '$searchByKodeBarang'";
        }

        ## Total number of records without filtering
        $query1 = $this->db->query("SELECT
                                        `tbl_barang`.`kode_barang`
                                        , `tbl_barang`.`nama_barang`
                                        , `tbl_trans_barang`.`tgl_trans`  
                                        , `tbl_trans_barang`.`jenis_trans`
                                        , `tbl_trans_barang`.`stok_batch` AS `stok_awal`
                                        , `tbl_trans_barang`.`jml_masuk`
                                        , `tbl_trans_barang`.`jml_pengeluaran`
                                        , `tbl_trans_barang`.`sisa`
                                        , `tbl_trans_barang`.`no_batch`
                                        , `tbl_trans_barang`.`id`
                                    FROM
                                        `tbl_batch`
                                        LEFT JOIN `tbl_barang` 
                                            ON (`tbl_batch`.`kode_barang` = `tbl_barang`.`kode_barang`)
                                        LEFT JOIN `tbl_trans_barang` 
                                            ON (`tbl_trans_barang`.`kode_barang` = `tbl_barang`.`kode_barang`) AND (`tbl_trans_barang`.`no_batch` = `tbl_batch`.`no_batch`)
                                        LEFT JOIN `tbl_pengeluaran` 
                                            ON (`tbl_pengeluaran`.`id_pengeluaran` = `tbl_trans_barang`.`id_pengeluaran`)
                                        LEFT JOIN `tbl_detail_pengeluaran` 
                                            ON (`tbl_detail_pengeluaran`.`id_pengeluaran` = `tbl_pengeluaran`.`id_pengeluaran`)
                                    GROUP BY `tbl_trans_barang`.`id`
                                    ORDER BY tbl_trans_barang.tgl_trans DESC");
        $result1 = $query1->result_array();
        $totalRecords = count($result1);

        ## Total number of record with filtering
        $query2 = $this->db->query("SELECT
                                        `tbl_barang`.`kode_barang`
                                        , `tbl_barang`.`nama_barang`
                                        , `tbl_trans_barang`.`tgl_trans`  
                                        , `tbl_trans_barang`.`jenis_trans`  
                                        , `tbl_trans_barang`.`stok_batch` AS `stok_awal`
                                        , `tbl_trans_barang`.`jml_masuk`
                                        , `tbl_trans_barang`.`jml_pengeluaran`
                                        , `tbl_trans_barang`.`sisa`
                                        , `tbl_trans_barang`.`no_batch`
                                        , `tbl_trans_barang`.`id`
                                    FROM
                                        `tbl_batch`
                                        LEFT JOIN `tbl_barang` 
                                            ON (`tbl_batch`.`kode_barang` = `tbl_barang`.`kode_barang`)
                                        LEFT JOIN `tbl_trans_barang` 
                                            ON (`tbl_trans_barang`.`kode_barang` = `tbl_barang`.`kode_barang`) AND (`tbl_trans_barang`.`no_batch` = `tbl_batch`.`no_batch`)
                                        LEFT JOIN `tbl_pengeluaran` 
                                            ON (`tbl_pengeluaran`.`id_pengeluaran` = `tbl_trans_barang`.`id_pengeluaran`)
                                        LEFT JOIN `tbl_detail_pengeluaran` 
                                            ON (`tbl_detail_pengeluaran`.`id_pengeluaran` = `tbl_pengeluaran`.`id_pengeluaran`)
                                     WHERE $searchQuery
                                    GROUP BY `tbl_trans_barang`.`id`
                                    ORDER BY tbl_trans_barang.tgl_trans DESC");
        $result2 = $query2->result_array();
        $totalRecordwithFilter = count($result2);


        ## Fetch records
        if ($searchQuery != '') {
            $records = $this->db->query("SELECT
                                            `tbl_barang`.`kode_barang`
                                            , `tbl_barang`.`nama_barang`
                                            , `tbl_trans_barang`.`tgl_trans`    
                                            , `tbl_trans_barang`.`jenis_trans`
                                            , `tbl_trans_barang`.`stok_batch` AS `stok_awal`
                                            , `tbl_trans_barang`.`jml_masuk`
                                            , `tbl_trans_barang`.`jml_pengeluaran`
                                            , `tbl_trans_barang`.`sisa`
                                            , `tbl_trans_barang`.`no_batch`
                                            , `tbl_trans_barang`.`id`
                                        FROM
                                            `tbl_batch`
                                            LEFT JOIN `tbl_barang` 
                                                ON (`tbl_batch`.`kode_barang` = `tbl_barang`.`kode_barang`)
                                            LEFT JOIN `tbl_trans_barang` 
                                                ON (`tbl_trans_barang`.`kode_barang` = `tbl_barang`.`kode_barang`) AND (`tbl_trans_barang`.`no_batch` = `tbl_batch`.`no_batch`)
                                            LEFT JOIN `tbl_pengeluaran` 
                                                ON (`tbl_pengeluaran`.`id_pengeluaran` = `tbl_trans_barang`.`id_pengeluaran`)
                                            LEFT JOIN `tbl_detail_pengeluaran` 
                                                ON (`tbl_detail_pengeluaran`.`id_pengeluaran` = `tbl_pengeluaran`.`id_pengeluaran`)
                                        WHERE $searchQuery $searchQueryDate $searchQueryKodeBarang
                                        GROUP BY `tbl_trans_barang`.`id`
                                        ORDER BY tbl_trans_barang.tgl_trans DESC
                                        LIMIT $rowperpage OFFSET $start");
            $records = $records->result();
        } else {
            $records = $this->db->query("SELECT
                                            `tbl_barang`.`kode_barang`
                                            , `tbl_barang`.`nama_barang`
                                            , `tbl_trans_barang`.`tgl_trans`  
                                            , `tbl_trans_barang`.`jenis_trans`  
                                            , `tbl_trans_barang`.`stok_batch` AS `stok_awal`
                                            , `tbl_trans_barang`.`jml_masuk`
                                            , `tbl_trans_barang`.`jml_pengeluaran`
                                            , `tbl_trans_barang`.`sisa`
                                            , `tbl_trans_barang`.`no_batch`
                                            , `tbl_trans_barang`.`id`
                                        FROM
                                            `tbl_batch`
                                            LEFT JOIN `tbl_barang` 
                                                ON (`tbl_batch`.`kode_barang` = `tbl_barang`.`kode_barang`)
                                            LEFT JOIN `tbl_trans_barang` 
                                                ON (`tbl_trans_barang`.`kode_barang` = `tbl_barang`.`kode_barang`) AND (`tbl_trans_barang`.`no_batch` = `tbl_batch`.`no_batch`)
                                            LEFT JOIN `tbl_pengeluaran` 
                                                ON (`tbl_pengeluaran`.`id_pengeluaran` = `tbl_trans_barang`.`id_pengeluaran`)
                                            LEFT JOIN `tbl_detail_pengeluaran` 
                                                ON (`tbl_detail_pengeluaran`.`id_pengeluaran` = `tbl_pengeluaran`.`id_pengeluaran`)
                                        WHERE $searchQuery $searchQueryDate $searchQueryKodeBarang
                                        GROUP BY `tbl_trans_barang`.`id`
                                        ORDER BY tbl_trans_barang.tgl_trans DESC
                                        LIMIT $rowperpage OFFSET $start");
            $records = $records->result();
        }

        $nomor = 0;
        $data = array();
        foreach ($records as $record) {
            $nomor++;
            $delete = '';
            $ket = '';
            if ($record->jenis_trans == 1) {
                $ket = 'Barang Masuk';
            } elseif ($record->jenis_trans == 2) {
                $ket = 'Barang Keluar';
            } elseif ($record->jenis_trans == 3) {
                $ket = 'Stok Opname';
            }

            $stok_awal = '';
            $stok_akhir = '';
            if ($record->jml_masuk > 0) {
                $stok_awal = '0';
                $stok_akhir = $stok_awal + $record->jml_masuk - $record->jml_pengeluaran;
            } else {
                $stok_awal = $record->stok_awal;
                $stok_akhir = $record->sisa;
            }



            $data[] = array(
                "nomor" => $nomor,
                "kode_barang" => $record->kode_barang,
                "nama_barang" => $record->nama_barang,
                "tgl_trans" => $record->tgl_trans,
                "stok_awal" => $stok_awal,
                "jml_masuk" => $record->jml_masuk,
                "jml_pengeluaran" => $record->jml_pengeluaran,
                "sisa" => $stok_akhir,
                "no_batch" => $record->no_batch,
                "keterangan" => $ket,
            );
        }


        ## Response
        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordwithFilter,
            "aaData" => $data
        );

        return $response;
    }

    public function get_idTrans()
    {
        $this->db->select_max('id_trans', 'id');
        $query = $this->db->get('tbl_trans_barang');
        return $query->row();
    }

    public function updateStatusKontrak($no_faktur, $st_kontrak)
    {
        $this->db->where('no_faktur', $no_faktur);
        $this->db->update('tbl_kontrak', [
            'st_kontrak' => $st_kontrak
        ]);
    }

    public function updateStatusTermin($id_termin, $termin_ke)
    {
        $this->db->where('id_termin', $id_termin);
        $this->db->where('termin_ke', $termin_ke);
        $this->db->update('tbl_termin', [
            'status' => 2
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
            ->join('tbl_supplier', 'tbl_kontrak.id_supplier = tbl_supplier.id_supplier')
            ->where('tbl_kontrak.st_kontrak', '2')
            ->or_where('tbl_kontrak.st_kontrak', '3');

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
