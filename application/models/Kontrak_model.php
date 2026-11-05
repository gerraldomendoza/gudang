<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Kontrak_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    private function _get_datatables_query()
    {
        $this->db->from($this->table);
        $this->db->where('st_kontrak', 8);

        $i = 0;
        foreach ($this->column_search as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
            }
            $i++;
        }

        if (isset($_POST['order'])) {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else if ($this->order) {
            $this->db->order_by(key($this->order), $this->order[key($this->order)]);
        }
    }

    function get_datatables()
    {
        $this->_get_datatables_query();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        return $this->db->get()->result();
    }

    function count_filtered()
    {
        $this->_get_datatables_query();
        return $this->db->count_all_results();
    }

    function count_all()
    {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }

    var $tableAdendum = 'tbl_adendum';
    var $column_order_adendum = ['tbl_adendum.no_adendum', 'tbl_adendum.no_kontrak', null];
    var $column_search_adendum = ['tbl_adendum.no_adendum', 'tbl_adendum.no_kontrak', 'tbl_supplier.nama_supplier'];
    var $order_adendum = ['tbl_adendum.no_adendum' => 'desc'];

    private function _get_datatables_query_riwayatAdendum($id)
    {
        $this->db->select('tbl_adendum.*, tbl_supplier.nama_supplier, tbl_termin.jml_termin');
        $this->db->from($this->tableAdendum);
        $this->db->join('tbl_supplier', 'tbl_adendum.id_supplier = tbl_supplier.id_supplier', 'left');
        $this->db->join('tbl_termin', 'tbl_adendum.id_termin = tbl_termin.id_termin', 'left');
        $this->db->where('tbl_adendum.id_kontrak', $id);
        $this->db->group_by('tbl_adendum.no_adendum');

        $i = 0;
        foreach ($this->column_search_adendum as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
                if (count($this->column_search_adendum) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }

        if (isset($_POST['order'])) {
            $this->db->order_by(
                $this->column_order_adendum[$_POST['order']['0']['column']],
                $_POST['order']['0']['dir']
            );
        } else if ($this->order_adendum) {
            $this->db->order_by(key($this->order_adendum), $this->order_adendum[key($this->order_adendum)]);
        }
    }

    public function getRiwayatAdendumDatatable($id)
    {
        $this->_get_datatables_query_riwayatAdendum($id);
        $this->db->where('tbl_adendum.id_kontrak', $id);
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        return $this->db->get()->result();
    }

    public function countAllRiwayatAdendum($id)
    {
        $this->db->from('tbl_adendum');
        $this->db->where('tbl_adendum.id_kontrak', $id);
        return $this->db->count_all_results();
    }

    public function countFilteredRiwayatAdendum($id)
    {
        $this->_get_datatables_query_riwayatAdendum($id);
        return $this->db->get()->num_rows();
    }

    var $tableReturGudang = 'tbl_termin';
    var $column_order_retur = ['tbl_termin.id_termin', 'tbl_termin.no_kontrak', null];
    var $column_search_retur = ['tbl_termin.id_termin', 'tbl_termin.no_kontrak'];
    var $order_retur = ['tbl_termin.id_termin' => 'desc'];

    private function _get_datatables_query_riwayatRetur()
    {
        $this->db->select('tbl_termin.id
                        , tbl_termin.id_termin
                        , tbl_termin.no_kontrak
                        , tbl_termin.id_kontrak
                        , tbl_termin.jml_termin
                        , tbl_termin.termin_ke
                        , tbl_termin.keterangan
                        , tbl_termin.status
                        , tbl_supplier.nama_supplier');
        $this->db->from($this->tableReturGudang);
        $this->db->join('tbl_kontrak', 'tbl_termin.id_kontrak = tbl_kontrak.id', 'left');
        $this->db->join('tbl_supplier', 'tbl_kontrak.id_supplier = tbl_supplier.id_supplier', 'left');
        $this->db->group_by('tbl_termin.id_termin');
        $this->db->where('tbl_termin.status', '-1');
        $this->db->where('tbl_kontrak.st_kontrak', '8');

        $i = 0;
        foreach ($this->column_search_retur as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
                if (count($this->column_search_retur) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }

        if (isset($_POST['order'])) {
            $this->db->order_by(
                $this->column_order_retur[$_POST['order']['0']['column']],
                $_POST['order']['0']['dir']
            );
        } else if ($this->order_retur) {
            $this->db->order_by(key($this->order_retur), $this->order_retur[key($this->order_retur)]);
        }
    }

    public function getRiwayatReturDatatable()
    {
        $this->_get_datatables_query_riwayatRetur();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        return $this->db->get()->result();
    }

    public function countAllRiwayatRetur()
    {
        $this->db->from('tbl_termin');
        $this->db->where('status', '-1');
        return $this->db->count_all_results();
    }

    public function countFilteredRiwayatRetur()
    {
        $this->_get_datatables_query_riwayatRetur();
        return $this->db->get()->num_rows();
    }

    public function get_last_id()
    {
        $last_id = $this->db->select('RIGHT(no_faktur, 8) as last_id')
            ->order_by('no_faktur', 'DESC')
            ->limit(1)
            ->get('tbl_kontrak')
            ->row_array();

        return isset($last_id['last_id']) ? (int)$last_id['last_id'] : 0;
    }

    public function get_idRetur()
    {
        $this->db->select_max('retur_id', 'id');
        $query = $this->db->get('tbl_retur');
        return $query->row();
    }

    public function get_last_id_termin()
    {
        $last_id = $this->db->select('RIGHT(id_termin, 8) as last_id')
            ->order_by('id_termin', 'DESC')
            ->limit(1)
            ->get('tbl_termin')
            ->row_array();

        return isset($last_id['last_id']) ? (int)$last_id['last_id'] : 0;
    }

    public function get_idTransKontrak()
    {
        $this->db->select_max('id_trans_k', 'id');
        $query = $this->db->get('tbl_trans_kontrak');
        return $query->row();
    }

    public function insertTransKontrak($data)
    {
        $this->db->insert('tbl_trans_kontrak', $data);
        if ($this->db->affected_rows() > 0) {
            return true;
        } else {
            log_message('error', 'Gagal memproses data transaksi kontrak: ' . $this->db->last_query());
            return false;
        }
    }

    public function getKontrakToTermin($no_faktur, $no_kontrak)
    {
        $this->db->select('
            tbl_kontrak.id,
            tbl_detail_kontrak.no_kontrak,
            tbl_detail_kontrak.kode_barang,
            tbl_kontrak.kode_anggaran,
            tbl_detail_kontrak.jml_brg_kontrak,
            tbl_detail_kontrak.harga        
        ');
        $this->db->from('tbl_kontrak');
        $this->db->join('tbl_detail_kontrak', 'tbl_kontrak.no_kontrak = tbl_detail_kontrak.no_kontrak AND tbl_kontrak.no_faktur = tbl_detail_kontrak.no_faktur', 'left');
        $this->db->where('tbl_kontrak.no_kontrak', $no_kontrak);
        $this->db->where('tbl_kontrak.no_faktur', $no_faktur);

        return $this->db->get()->result_array();
    }

    public function getDataTermin($id_termin)
    {
        $this->db->select('tbl_termin.*, tbl_kontrak.no_kontrak');
        $this->db->from('tbl_termin');
        $this->db->join('tbl_kontrak', 'tbl_kontrak.id_termin = tbl_termin.id_termin');
        $this->db->where('tbl_termin.id_termin', $id_termin);
        return $this->db->get()->row_array();
    }

    public function generateNewIdTermin()
    {
        $year = date('Y');

        $this->db->select('MAX(id_termin) AS max_id');
        $this->db->like('id_termin', $year, 'after');
        $query = $this->db->get('tbl_termin');

        $row = $query->row();
        $last_id = $row && $row->max_id ? (int)substr($row->max_id, 4) : 0;

        $next_id_number = $last_id + 1;
        $id_termin = $year . str_pad($next_id_number, 8, '0', STR_PAD_LEFT);

        return $id_termin;
    }

    // public function simpanTerminDanDetail($id_termin, $id_kontrak, $no_kontrak, $jml_termin, $keterangan, $no_faktur, $data_barang, $created_by)
    // {
    //     $this->db->trans_begin();

    //     for ($i = 1; $i <= $jml_termin; $i++) {
    //         if ($i === 1) {
    //             $status = 1;
    //         } else {
    //             $status = 3;
    //         }
    //         $data = [
    //             'id_termin'   => $id_termin,
    //             'no_kontrak'  => $no_kontrak,
    //             'id_kontrak'  => $id_kontrak,
    //             'jml_termin'  => $jml_termin,
    //             'termin_ke'   => $i,
    //             'status'      => $status,
    //             'keterangan'  => $keterangan . ' - Termin ' . $i,
    //         ];
    //         $this->db->insert('tbl_termin', $data);

    //         foreach ($data_barang as $barang) {
    //             $detail = [
    //                 'id_termin'    => $id_termin,
    //                 'no_kontrak'   => $no_kontrak,
    //                 'no_faktur'    => $no_faktur,
    //                 'kode_barang'  => $barang['kode_barang'],
    //                 'jml_brg_kontrak' => $barang['jml_brg_kontrak'],
    //                 'jml_terima'   => 0,
    //                 'sisa'         => 0,
    //                 'harga'        => $barang['harga'],
    //                 'termin_ke'    => $i,
    //                 'created_by'   => $created_by
    //             ];
    //             $this->db->insert('tbl_detail_termin', $detail);
    //         }
    //     }

    //     $this->db->where('no_faktur', $no_faktur);
    //     $this->db->where('no_kontrak', $no_kontrak);
    //     $this->db->update('tbl_kontrak', [
    //         'id_termin' => $id_termin,
    //         'st_kontrak' => 7
    //     ]);

    //     $this->db->where('no_adendum', $no_kontrak);
    //     $this->db->update('tbl_adendum', [
    //         'id_termin' => $id_termin,
    //         'status' => 2
    //     ]);

    //     if ($this->db->trans_status() === FALSE) {
    //         $this->db->trans_rollback();
    //         return ['status' => false, 'message' => 'Gagal simpan termin dan detail barang'];
    //     } else {
    //         $this->db->trans_commit();
    //         return ['status' => true];
    //     }
    // }

    public function simpanTerminDanDetail($id_termin, $id_kontrak, $no_kontrak, $jml_termin, $keterangan, $no_faktur, $data_barang, $created_by)
    {
        $this->db->trans_begin();

        $isMultiTermin = ((int)$jml_termin > 1);

        for ($i = 1; $i <= $jml_termin; $i++) {
            $status = ($i === 1) ? 1 : 3;

            $dataTermin = [
                'id_termin'  => $id_termin,
                'no_kontrak' => $no_kontrak,
                'id_kontrak' => $id_kontrak,
                'jml_termin' => $jml_termin,
                'termin_ke'  => $i,
                'status'     => $status,
                'keterangan' => $keterangan . ' - Termin ' . $i,
            ];
            $this->db->insert('tbl_termin', $dataTermin);

            foreach ($data_barang as $barang) {
                // kalau multi-termin: isi jml_brg_kontrak hanya di termin 1, sisanya 0
                $jmlKontrakDetail = $isMultiTermin
                    ? (($i === 1) ? (int)$barang['jml_brg_kontrak'] : 0)
                    : (int)$barang['jml_brg_kontrak'];

                $detail = [
                    'id_termin'        => $id_termin,
                    'no_kontrak'       => $no_kontrak,
                    'no_faktur'        => $no_faktur,
                    'kode_barang'      => $barang['kode_barang'],
                    'jml_brg_kontrak'  => $jmlKontrakDetail,
                    'jml_terima'       => 0,
                    'sisa'             => 0, // kalau ingin tracking sisa sejak awal, bisa ganti ke $jmlKontrakDetail
                    'harga'            => $barang['harga'],
                    'termin_ke'        => $i,
                    'created_by'       => $created_by
                ];
                $this->db->insert('tbl_detail_termin', $detail);
            }
        }

        // update status kontrak & relasi id_termin
        $this->db->where('no_faktur', $no_faktur);
        $this->db->where('no_kontrak', $no_kontrak);
        $this->db->update('tbl_kontrak', [
            'id_termin'  => $id_termin,
            'st_kontrak' => 7
        ]);

        $this->db->where('no_adendum', $no_kontrak);
        $this->db->update('tbl_adendum', [
            'id_termin' => $id_termin,
            'status'    => 2
        ]);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return ['status' => false, 'message' => 'Gagal simpan termin dan detail barang'];
        } else {
            $this->db->trans_commit();
            return ['status' => true];
        }
    }


    public function hapus_kontrak($id, $no_kontrak)
    {
        $this->db->trans_start();

        // soft delete kontrak
        $this->db->where('id', $id);
        $this->db->update('tbl_kontrak', [
            'is_active' => 'no'
        ]);

        // delete detail kontrak
        $this->db->where('no_kontrak', $no_kontrak);
        $this->db->delete('tbl_detail_kontrak');

        $this->db->trans_complete();

        return $this->db->trans_status();
    }


    public function getDetailKontrak($limit, $offset, $search = '')
    {
        $this->db->select('
            tbl_kontrak.id,
            `tbl_kontrak`.`no_kontrak`,
            `tbl_kontrak`.`no_faktur`,
            `tbl_kontrak`.`tgl_faktur`,
            `tbl_kontrak`.`tgl_kontrak_awal`,
            `tbl_kontrak`.`tgl_kontrak_akhir`,
            `tbl_supplier`.`nama_supplier`,
            `tbl_kontrak`.`st_kontrak`,
            `tbl_kontrak`.`id_termin`,
            `tbl_kontrak`.`is_adendum`,
            tbl_termin.jml_termin,
            SUM(`tbl_detail_kontrak`.`jml_brg_terima`) AS total_jml_brg_terima,
            SUM(`tbl_detail_kontrak`.`jml_brg_kontrak`) AS total_jml_brg_kontrak
        ');
        $this->db->from('tbl_kontrak');
        $this->db->join('tbl_detail_kontrak', '`tbl_kontrak`.`no_kontrak` = `tbl_detail_kontrak`.`no_kontrak` AND `tbl_kontrak`.`no_faktur` = `tbl_detail_kontrak`.`no_faktur`');
        $this->db->join('tbl_supplier', '`tbl_kontrak`.`id_supplier` = `tbl_supplier`.`id_supplier`');
        $this->db->join('tbl_termin', '`tbl_kontrak`.`id_termin` = `tbl_termin`.`id_termin`', 'left');
        $this->db->group_by('tbl_kontrak.no_faktur');
        // $this->db->order_by('tbl_kontrak.st_kontrak', 'desc');
        $this->db->order_by('tbl_kontrak.tgl_faktur', 'desc');
        $this->db->order_by('tbl_kontrak.id', 'desc');
        $this->db->where('tbl_kontrak.st_kontrak BETWEEN 0 AND 9', null, false);
        $this->db->where('tbl_kontrak.is_active', 'yes');
        // $this->db->where('tbl_termin.status !=', -1);

        if (!empty($search)) {
            $this->db->like('tbl_kontrak.no_kontrak', $search);
            $this->db->or_like('tbl_kontrak.no_faktur', $search);
            $this->db->or_like('tbl_supplier.nama_supplier', $search);
        }

        $this->db->limit($limit, $offset);

        $query = $this->db->get();
        return $query->result_array();
    }


    public function getDatatableDetailKontrak()
    {
        $this->db->select('
            tbl_kontrak.id,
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
        $this->db->order_by('tbl_kontrak.st_kontrak', 'asc');
        $this->db->order_by('tbl_kontrak.tgl_faktur', 'desc');
        $this->db->where('tbl_kontrak.st_kontrak !=', '0');
        $this->db->where('tbl_kontrak.st_kontrak !=', '6');

        $query = $this->db->get();
        return $query->result_array();
    }

    public function countDetailKontrak($search = '')
    {
        $this->db->select('tbl_kontrak.no_kontrak')
            ->from('tbl_kontrak')
            ->join('tbl_detail_kontrak', 'tbl_kontrak.no_kontrak = tbl_detail_kontrak.no_kontrak AND tbl_kontrak.no_faktur = tbl_detail_kontrak.no_faktur')
            ->join('tbl_supplier', 'tbl_kontrak.id_supplier = tbl_supplier.id_supplier')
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

    //Unused
    public function count_all_kontrak()
    {
        return $this->db->count_all('tbl_kontrak');
    }

    public function insert_kontrak($data)
    {
        $this->db->insert('tbl_kontrak', $data);
        return $this->db->insert_id();
    }

    public function cek_no_kontrak($no_kontrak)
    {
        $this->db->where('no_kontrak', $no_kontrak);
        $this->db->where('is_active', 'yes');
        return $this->db->get('tbl_kontrak')->row();
    }

    public function insert_detail_kontrak($data)
    {
        $this->db->insert('tbl_detail_kontrak', $data);
        return $this->db->insert_id();
    }

    public function insert_detail_kontrakS($no_kontrak, $data)
    {
        $data['no_kontrak'] = $no_kontrak;
        $this->db->insert('tbl_detail_kontrak', $data);
    }


    public function cek_detail_kontrak_yang_tidak_boleh_dihapus($ids)
    {
        if (empty($ids)) return [];
        $rows = $this->db->select('id')
            ->from('tbl_detail_kontrak')
            ->where_in('id', $ids)
            ->where('jml_brg_terima >', 0)
            ->get()->result();
        return array_map(function ($r) {
            return $r->id;
        }, $rows);
    }

    public function delete_detail_kontrak_by_ids($ids)
    {
        if (empty($ids)) return true;
        return $this->db->where_in('id', $ids)->delete('tbl_detail_kontrak');
    }

    public function upsert_detail_adendum($no_adendum, $kode_barang, $payload)
    {
        $where = ['no_adendum' => $no_adendum, 'kode_barang' => $kode_barang];
        $row = $this->db->get_where('tbl_detail_adendum', $where, 1)->row();
        if ($row) {
            return $this->db->where('id', $row->id)->update('tbl_detail_adendum', $payload);
        } else {
            $payload['no_adendum'] = $no_adendum;
            $payload['kode_barang'] = $kode_barang;
            return $this->db->insert('tbl_detail_adendum', $payload);
        }
    }

    public function delete_detail_adendum_by_no_adendum_and_kodes($no_adendum, $kodes)
    {
        if (empty($kodes)) return true;
        return $this->db->where('no_adendum', $no_adendum)
            ->where_in('kode_barang', $kodes)
            ->delete('tbl_detail_adendum');
    }

    public function upsert_adendum_header_flexible($payload)
    {
        // $byNoAd  = $this->db->get_where('tbl_adendum', ['no_adendum' => $payload['no_adendum']], 1)->row();
        // if ($byNoAd) {
        //     $update = $payload;
        //     unset($update['created_at'], $update['created_by']);
        //     return $this->db->where('id', $byNoAd->id)->update('tbl_adendum', $update);
        // }

        // $byNoKon = $this->db->get_where('tbl_adendum', ['no_kontrak' => $payload['no_kontrak']], 1)->row();
        // if ($byNoKon) {
        //     $update = $payload;
        //     unset($update['created_at'], $update['created_by']);
        //     return $this->db->where('id', $byNoKon->id)->update('tbl_adendum', $update);
        // }
        $no_kontrak_lama = $payload['no_kontrak'];
        $no_adendum = $payload['no_adendum'];
        if ($no_kontrak_lama === $no_adendum) {
            return false;
        } else {
            $this->db->where('id_kontrak', $payload['id_kontrak'])
                ->where('is_active', 'yes')
                ->update('tbl_adendum', [
                    'is_active'  => 'no'
                ]);
            return $this->db->insert('tbl_adendum', $payload);
        }
    }

    public function update_detail_kontrak($id_detail, $data)
    {
        return $this->db->where('id', $id_detail)->update('tbl_detail_kontrak', $data);
    }

    public function get_all_suppliers()
    {
        return $this->db->get('tbl_supplier')->result_array();
    }

    public function getDatasuppliers($id_supplier)
    {
        $this->db->select('id_supplier, nama_supplier');
        $this->db->from('tbl_supplier');
        $this->db->where('id_supplier', $id_supplier);
        $query = $this->db->get();
        return $query->row_array();
    }

    public function get_kontrak_by_noFaktur($no_faktur)
    {
        $this->db->select('tbl_kontrak.*, tbl_termin.id_termin, tbl_termin.jml_termin');
        $this->db->from('tbl_kontrak');
        $this->db->join('tbl_termin', 'tbl_termin.id_termin = tbl_kontrak.id_termin', 'left');
        $this->db->where('tbl_kontrak.no_faktur', $no_faktur);
        return $this->db->get()->row_array();
    }

    public function get_kontrak_by_Id($id)
    {
        $this->db->select('tbl_kontrak.*, tbl_termin.id_termin, tbl_termin.jml_termin, tbl_supplier.nama_supplier');
        $this->db->from('tbl_kontrak');
        $this->db->join('tbl_termin', 'tbl_termin.id_termin = tbl_kontrak.id_termin', 'left');
        $this->db->join('tbl_supplier', 'tbl_supplier.id_supplier = tbl_kontrak.id_supplier', 'left');
        $this->db->where('tbl_kontrak.id', $id);
        return $this->db->get()->row_array();
    }

    public function getAdendumByID($id)
    {
        $this->db->select('tbl_adendum.*, tbl_supplier.nama_supplier');
        $this->db->from('tbl_adendum');
        $this->db->join('tbl_supplier', 'tbl_supplier.id_supplier = tbl_adendum.id_supplier', 'left');
        $this->db->where('id', $id);
        return $this->db->get()->row_array();
    }

    public function get_detail_adendum($id)
    {
        $this->db->select('tbl_adendum.id
                        , tbl_detail_adendum.no_adendum
                        , tbl_detail_adendum.kode_barang
                        , tbl_barang.nama_barang
                        , tbl_detail_adendum.jml_brg_adendum
                        , tbl_detail_adendum.jml_brg_terima
                        , tbl_detail_adendum.harga');
        $this->db->from('tbl_detail_adendum');
        $this->db->join('tbl_adendum', 'tbl_detail_adendum.no_adendum = tbl_adendum.no_adendum', 'left');
        $this->db->join('tbl_barang', 'tbl_detail_adendum.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->where('tbl_adendum.id', $id);
        return $this->db->get()->result_array();
    }

    public function get_detail_by_no_kontrak($no_kontrak)
    {
        $this->db->select('d.id, d.no_kontrak, d.kode_barang, b.nama_barang, d.jml_brg_kontrak, d.jml_brg_terima, d.harga, d.harga_dpp, d.ppn');
        $this->db->from('tbl_detail_kontrak d');
        $this->db->join('tbl_barang b', 'b.kode_barang = d.kode_barang', 'left');
        $this->db->where('d.no_kontrak', $no_kontrak);
        $this->db->order_by('b.nama_barang', 'ASC');
        return $this->db->get()->result_array();
    }

    public function update_kontrak_header($id, $data)
    {
        return $this->db->where('id', $id)->update('tbl_kontrak', $data);
    }


    public function update_kontrak_adendum_header($id, $data)
    {
        $this->db->where('id_kontrak', (int)$id)->update('tbl_adendum', $data);
        return $this->db->affected_rows() >= 0;
    }

    public function reassign_detail_no_kontrak($oldNo, $newNo)
    {
        return $this->db->where('no_kontrak', $oldNo)
            ->update('tbl_detail_kontrak', ['no_kontrak' => $newNo]);
    }

    public function delete_detail_by_ids($ids)
    {
        if (empty($ids)) return true;
        $ids = array_map('intval', $ids);
        $this->db->where_in('id', $ids)->delete('tbl_detail_kontrak');
        return $this->db->affected_rows() >= 0;
    }

    //Unused
    public function delete_detail_adendum_by_ids($ids)
    {
        if (empty($ids)) return true;
        $ids = array_map('intval', $ids);
        $this->db->where_in('id', $ids)->delete('tbl_detail_adendum');
        return $this->db->affected_rows() >= 0;
    }

    public function update_detail($id_detail, $data)
    {
        $this->db->where('id', (int)$id_detail)->update('tbl_detail_kontrak', $data);
        return $this->db->affected_rows() >= 0;
    }

    public function insert_detail($data)
    {
        $this->db->insert('tbl_detail_kontrak', $data);
        return $this->db->insert_id();
    }

    public function insert_detail_adendum($data)
    {
        $this->db->insert('tbl_detail_adendum', $data);
        return $this->db->insert_id();
    }

    public function get_detail_kontrak($no_faktur)
    {
        $subquery = "(
        SELECT 
            no_kontrak,
            kode_barang,
            SUM(jml_pengadaan) AS total_pengadaan
        FROM tbl_detail_pengadaan
        GROUP BY no_kontrak, kode_barang
    ) dp";

        $this->db->select('
        k.no_kontrak,
        k.no_faktur,
        k.tgl_faktur,
        k.tgl_kontrak_awal,
        k.tgl_kontrak_akhir,
        s.nama_supplier,
        dk.kode_barang,
        b.nama_barang,
        b.satuan,
        b.jenis_barang,
        b.kategori_barang,
        dk.harga,
        dk.jml_brg_kontrak,
        dk.jml_brg_terima,
        dk.jml_brg_kontrak AS total_brg_kontrak,
        (dk.jml_brg_kontrak * dk.harga) AS total_harga,
        IFNULL(dp.total_pengadaan, 0) AS jml_pengadaan
    ');

        $this->db->from('tbl_kontrak k');
        $this->db->join('tbl_detail_kontrak dk', 'k.no_kontrak = dk.no_kontrak AND k.no_faktur = dk.no_faktur');
        $this->db->join('tbl_barang b', 'dk.kode_barang = b.kode_barang');
        $this->db->join('tbl_supplier s', 'k.id_supplier = s.id_supplier');
        $this->db->join($subquery, 'dp.no_kontrak = dk.no_kontrak AND dp.kode_barang = dk.kode_barang', 'left');
        $this->db->where('k.no_faktur', $no_faktur);

        // $this->db->select('
        //     tbl_kontrak.no_kontrak,
        //     tbl_kontrak.no_faktur,
        //     tbl_kontrak.tgl_faktur,
        //     tbl_kontrak.tgl_kontrak_awal,
        //     tbl_kontrak.tgl_kontrak_akhir,
        //     tbl_supplier.nama_supplier,
        //     tbl_detail_kontrak.kode_barang,
        //     tbl_barang.nama_barang,
        //     tbl_barang.satuan,
        //     tbl_barang.jenis_barang,
        //     tbl_barang.kategori_barang,
        //     tbl_detail_kontrak.harga,
        //     tbl_detail_kontrak.jml_brg_kontrak,
        //     tbl_detail_kontrak.jml_brg_terima,
        //     tbl_detail_kontrak.jml_brg_kontrak AS total_brg_kontrak,
        //     (tbl_detail_kontrak.jml_brg_kontrak * tbl_detail_kontrak.harga) AS total_harga
        // ');
        // $this->db->from('tbl_kontrak');
        // $this->db->join('tbl_detail_kontrak', 'tbl_kontrak.no_kontrak = tbl_detail_kontrak.no_kontrak AND tbl_kontrak.no_faktur = tbl_detail_kontrak.no_faktur');
        // $this->db->join('tbl_barang', 'tbl_detail_kontrak.kode_barang = tbl_barang.kode_barang');
        // $this->db->join('tbl_supplier', 'tbl_kontrak.id_supplier = tbl_supplier.id_supplier');
        // $this->db->where('tbl_kontrak.no_faktur', $no_faktur);

        // $this->db->select('
        //     k.no_kontrak,
        //     k.no_faktur,
        //     k.tgl_faktur,
        //     k.tgl_kontrak_awal,
        //     k.tgl_kontrak_akhir,
        //     s.id_supplier,
        //     s.nama_supplier,
        //     dk.kode_barang,
        //     b.nama_barang,
        //     b.satuan,
        //     b.jenis_barang,
        //     b.kategori_barang,
        //     dk.jml_brg_kontrak,
        //     dk.jml_brg_kontrak AS total_brg_kontrak,
        //     dk.jml_brg_terima,
        //     dk.harga,
        //     (dk.jml_brg_kontrak * dk.harga) AS total_harga,
        //     r.retur_id,
        //     r.tgl_retur,
        //     r.tgl_perbaikan_retur,
        //     r.created_by,
        //     r.status_retur,
        //     dr.jml_retur,
        //     dr.jml_retur_perbaikan
        // ');
        // $this->db->from('tbl_detail_kontrak dk');
        // $this->db->join('tbl_barang b', 'dk.kode_barang = b.kode_barang', 'left');
        // $this->db->join('tbl_kontrak k', 'dk.no_kontrak = k.no_kontrak', 'left');
        // $this->db->join('tbl_retur r', 'r.no_kontrak = k.no_kontrak AND k.retur_id = r.retur_id', 'left');
        // $this->db->join('tbl_supplier s', 'k.id_supplier = s.id_supplier', 'left');
        // $this->db->join('tbl_detail_retur dr', 'dr.kode_barang = dk.kode_barang AND dr.retur_id = r.retur_id', 'left');
        // $this->db->where('k.no_faktur', $no_faktur);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_kontrak_with_termin($no_faktur)
    {
        $this->db->select('
        tbl_detail_kontrak.no_kontrak,
        tbl_detail_kontrak.kode_barang,
        tbl_kontrak.kode_anggaran,
        tbl_detail_kontrak.jml_brg_kontrak,
        tbl_detail_kontrak.harga,
        tbl_detail_kontrak.no_faktur,
        tbl_termin.jml_termin,
        tbl_kontrak.id,
        tbl_kontrak.tgl_kontrak_awal,
        tbl_kontrak.tgl_kontrak_akhir,
        tbl_kontrak.kode_anggaran,
        tbl_detail_kontrak.jml_brg_terima,
        tbl_detail_kontrak.harga,
        tbl_barang.nama_barang
    ');

        $this->db->from('tbl_kontrak');
        $this->db->join('tbl_detail_kontrak', 'tbl_kontrak.no_kontrak = tbl_detail_kontrak.no_kontrak AND tbl_kontrak.no_faktur = tbl_detail_kontrak.no_faktur', 'left');
        $this->db->join('tbl_termin', 'tbl_termin.id_termin = tbl_kontrak.id_termin', 'left');
        $this->db->join('tbl_detail_termin', 'tbl_detail_termin.id_termin = tbl_termin.id_termin', 'left');
        $this->db->join('tbl_barang', 'tbl_detail_kontrak.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->where('tbl_detail_kontrak.no_faktur', $no_faktur);

        $query = $this->db->get();
        return $query->result_array();
    }


    public function getDetailKontrakRetur($retur_id)
    {
        $this->db->select('
            tbl_detail_retur.retur_id,
            tbl_detail_kontrak.no_kontrak,
            tbl_kontrak.no_faktur,
            tbl_kontrak.kode_anggaran,
            tbl_kontrak.tgl_kontrak_awal,
            tbl_kontrak.tgl_kontrak_akhir,
            tbl_kontrak.id_supplier,
            tbl_supplier.nama_supplier,
            tbl_retur.tgl_retur,
            tbl_barang.kode_barang,
            tbl_barang.nama_barang,
            tbl_detail_kontrak.jml_brg_kontrak,
            tbl_detail_kontrak.jml_brg_terima,
            tbl_detail_kontrak.harga,
            tbl_detail_retur.jml_retur,
            tbl_detail_retur.jml_retur_perbaikan
        ');

        $this->db->from('tbl_detail_kontrak');
        $this->db->join('tbl_barang', 'tbl_detail_kontrak.kode_barang = tbl_barang.kode_barang');
        $this->db->join('tbl_detail_retur', 'tbl_detail_retur.kode_barang = tbl_barang.kode_barang');
        $this->db->join('tbl_retur', 'tbl_detail_retur.retur_id = tbl_retur.retur_id');
        $this->db->join('tbl_kontrak', 'tbl_kontrak.retur_id = tbl_retur.retur_id AND tbl_detail_kontrak.no_kontrak = tbl_kontrak.no_kontrak AND tbl_retur.no_kontrak = tbl_kontrak.no_kontrak');
        $this->db->join('tbl_supplier', 'tbl_kontrak.id_supplier = tbl_supplier.id_supplier');

        $this->db->where('tbl_detail_retur.retur_id', $retur_id);
        $query = $this->db->get();
        return $query->result_array();
    }



    public function getDatatableReturKontrak($postData = null)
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
            FROM tbl_detail_kontrak
            JOIN tbl_barang ON tbl_detail_kontrak.kode_barang = tbl_barang.kode_barang
            JOIN tbl_detail_retur ON tbl_detail_retur.kode_barang = tbl_barang.kode_barang
            JOIN tbl_kontrak ON tbl_detail_kontrak.no_kontrak = tbl_kontrak.no_kontrak
            JOIN tbl_retur ON tbl_retur.no_kontrak = tbl_kontrak.no_kontrak
                        AND tbl_detail_retur.retur_id = tbl_retur.retur_id
                        AND tbl_kontrak.retur_id = tbl_retur.retur_id
            WHERE tbl_retur.is_active = 'yes' AND tbl_retur.status_retur = '1'
        ";

        $searchQuery = "";
        if ($searchValue != '') {
            $searchQuery = "AND (tbl_barang.nama_barang LIKE '%" . $searchValue . "%'
                            OR tbl_kontrak.no_kontrak LIKE '%" . $searchValue . "%')";
        }

        $this->db->query("SET SQL_BIG_SELECTS=1");
        $totalRecords = $this->db->query("SELECT COUNT(*) as allcount $baseQuery")->row()->allcount;

        $totalRecordwithFilter = $this->db->query("SELECT COUNT(*) as allcount $baseQuery $searchQuery")->row()->allcount;

        $records = $this->db->query("
            SELECT
                tbl_kontrak.no_kontrak,
                tbl_retur.retur_id,
                tbl_retur.jenis_retur,
                tbl_barang.kode_barang,
                tbl_barang.nama_barang,
                tbl_detail_kontrak.jml_brg_kontrak,
                tbl_detail_retur.jml_retur,
                tbl_retur.tgl_retur,
                tbl_retur.status_retur,
                tbl_retur.is_active,
                SUM(tbl_detail_retur.jml_retur) AS jml_retur_total
            $baseQuery
            $searchQuery
            GROUP BY tbl_retur.retur_id
            ORDER BY tbl_retur.tgl_retur DESC            
            LIMIT $start, $rowperpage
        ")->result();

        $data = [];
        foreach ($records as $index => $row) {

            if ($row->jenis_retur > 1) {
                $jenis_retur = '<td for="smallInput" class="form-label"><span class="badge bg-warning">TPHP</span></td>';
            } else {
                $jenis_retur = '<td for="smallInput" class="form-label"><span class="badge bg-warning">Gudang Rumah Tangga</span></td>';
            }

            $data[] = [
                'no' => $start + $index + 1,
                'no_kontrak' => $row->no_kontrak,
                'retur_id' => '<a class="bx-flashing-hover" onclick="viewKontrak(\'' . $row->retur_id . '\', \'' . $row->jenis_retur . '\', \'' . $row->status_retur . '\')" href="#">' . $row->retur_id . '</a>',
                'kode_barang' => $row->kode_barang,
                'nama_barang' => $row->nama_barang,
                'jml_brg_kontrak' => $row->jml_brg_kontrak,
                'jml_retur' => $row->jml_retur_total,
                'tgl_retur' => $row->tgl_retur,
                'status_retur' => $row->status_retur,
                'is_active' => $row->is_active,
                'button' => '<button class="btn btn-primary btn-sm" title="Perbaiki Retur" onclick="edit_retur_kontrak(\'' . $row->retur_id . '\', \'' . $row->jenis_retur . '\')"><i class="bx bx-refresh"></i></button> 
                            <!-- <button class="btn btn-danger btn-sm" title="Hapus Kontrak" onclick="delete_retur_kontrak(\'' . $row->retur_id . '\')"><i class="bx bxs-trash"></i></button> -->'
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

    public function getDatatableReturKontrakRiwayat($postData = null)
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
            FROM tbl_detail_kontrak
            JOIN tbl_barang ON tbl_detail_kontrak.kode_barang = tbl_barang.kode_barang
            JOIN tbl_detail_retur ON tbl_detail_retur.kode_barang = tbl_barang.kode_barang
            JOIN tbl_kontrak ON tbl_detail_kontrak.no_kontrak = tbl_kontrak.no_kontrak
            JOIN tbl_retur ON tbl_retur.no_kontrak = tbl_kontrak.no_kontrak
                        AND tbl_detail_retur.retur_id = tbl_retur.retur_id
                        AND tbl_kontrak.retur_id = tbl_retur.retur_id
            WHERE tbl_retur.is_active = 'yes' AND tbl_retur.status_retur = '2'
        ";

        $searchQuery = "";
        if ($searchValue != '') {
            $searchQuery = "AND (tbl_barang.nama_barang LIKE '%" . $searchValue . "%'
                            OR tbl_kontrak.no_kontrak LIKE '%" . $searchValue . "%')";
        }

        $this->db->query("SET SQL_BIG_SELECTS=1");
        $totalRecords = $this->db->query("SELECT COUNT(*) as allcount $baseQuery")->row()->allcount;

        $totalRecordwithFilter = $this->db->query("SELECT COUNT(*) as allcount $baseQuery $searchQuery")->row()->allcount;

        $records = $this->db->query("
            SELECT
                tbl_kontrak.no_kontrak,
                tbl_retur.retur_id,
                tbl_retur.jenis_retur,
                tbl_barang.kode_barang,
                tbl_barang.nama_barang,
                tbl_detail_kontrak.jml_brg_kontrak,
                tbl_detail_retur.jml_retur,
                tbl_detail_retur.jml_retur_perbaikan,
                tbl_retur.tgl_retur,
                tbl_retur.status_retur,
                tbl_retur.is_active,
                SUM(tbl_detail_retur.jml_retur) AS jml_retur_total
            $baseQuery
            $searchQuery
            GROUP BY tbl_retur.retur_id
            ORDER BY tbl_retur.tgl_retur DESC            
            LIMIT $start, $rowperpage
        ")->result();

        $data = [];
        foreach ($records as $index => $row) {

            $data[] = [
                'no' => $start + $index + 1,
                'no_kontrak' => $row->no_kontrak,
                'retur_id' => '<a class="bx-flashing-hover" onclick="viewKontrak(\'' . $row->retur_id . '\', \'' . $row->jenis_retur . '\', \'' . $row->status_retur . '\')" href="#">' . $row->retur_id . '</a>',
                'kode_barang' => $row->kode_barang,
                'nama_barang' => $row->nama_barang,
                'jml_brg_kontrak' => $row->jml_brg_kontrak,
                'jml_retur' => $row->jml_retur_total,
                'tgl_retur' => $row->tgl_retur,
                'status_retur' => $row->status_retur,
                'is_active' => $row->is_active,
                'button' => '<button class="btn btn-primary btn-sm" title="Perbaiki Retur" onclick="edit_retur_kontrak(\'' . $row->retur_id . '\', \'' . $row->jenis_retur . '\')"><i class="bx bx-refresh"></i></button> 
                            <!-- <button class="btn btn-danger btn-sm" title="Hapus Kontrak" onclick="delete_retur_kontrak(\'' . $row->retur_id . '\')"><i class="bx bxs-trash"></i></button> -->'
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

    public function getDatatableTransKontrak($postData = null)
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

        $searchQuery = "1=1";
        if ($searchValue != '') {
            $searchQuery = " (tbl_barang.kode_barang LIKE '%" . $searchValue . "%' OR  
                            tbl_barang.nama_barang LIKE '%" . $searchValue . "%' OR
                            tbl_kontrak.no_kontrak LIKE '%" . $searchValue . "%') ";
        }


        $searchQueryDate = "";
        if (!empty($searchByFromdate) && !empty($searchByTodate)) {
            $searchQueryDate = " AND tbl_trans_kontrak.tgl_trans BETWEEN '$searchByFromdate' AND '$searchByTodate'";
        }


        ## Total number of records without filtering
        $query1 = $this->db->query("SELECT
                                        tbl_trans_kontrak.id_trans_k,
                                        tbl_trans_kontrak.tgl_trans,
                                        tbl_kontrak.id,
                                        tbl_kontrak.no_kontrak,
                                        tbl_kontrak.no_faktur,
                                        tbl_kontrak.st_kontrak,
                                        tbl_trans_kontrak.kode_barang,
                                        tbl_barang.nama_barang,
                                        tbl_trans_kontrak.jml_brg_kontrak,
                                        tbl_trans_kontrak.jml_brg_terima,
                                        COUNT(tbl_trans_kontrak.jml_brg_terima) AS jumlah_item,
                                        SUM(tbl_trans_kontrak.jml_brg_terima) AS jumlah_total_barang_terima
                                        FROM
                                            tbl_detail_kontrak
                                            JOIN tbl_kontrak 
                                                ON tbl_detail_kontrak.no_kontrak = tbl_kontrak.no_kontrak
                                            JOIN tbl_trans_kontrak 
                                                ON tbl_trans_kontrak.id_kontrak = tbl_kontrak.id
                                            JOIN tbl_barang 
                                                ON tbl_detail_kontrak.kode_barang = tbl_barang.kode_barang 
                                                AND tbl_trans_kontrak.kode_barang = tbl_barang.kode_barang
                                        GROUP BY tbl_kontrak.id
                                        ORDER BY tbl_trans_kontrak.tgl_trans DESC");
        $result1 = $query1->result_array();
        $totalRecords = count($result1);

        ## Total number of record with filtering
        $query2 = $this->db->query("SELECT
                                        tbl_trans_kontrak.id_trans_k,
                                        tbl_trans_kontrak.tgl_trans,
                                        tbl_kontrak.id,
                                        tbl_kontrak.no_kontrak,
                                        tbl_kontrak.no_faktur,
                                        tbl_kontrak.st_kontrak,
                                        tbl_trans_kontrak.kode_barang,
                                        tbl_barang.nama_barang,
                                        tbl_trans_kontrak.jml_brg_kontrak,
                                        tbl_trans_kontrak.jml_brg_terima,
                                        COUNT(tbl_trans_kontrak.jml_brg_terima) AS jumlah_item,
                                        SUM(tbl_trans_kontrak.jml_brg_terima) AS jumlah_total_barang_terima
                                        FROM
                                            tbl_detail_kontrak
                                            JOIN tbl_kontrak 
                                                ON tbl_detail_kontrak.no_kontrak = tbl_kontrak.no_kontrak
                                            JOIN tbl_trans_kontrak 
                                                ON tbl_trans_kontrak.id_kontrak = tbl_kontrak.id
                                            JOIN tbl_barang 
                                                ON tbl_detail_kontrak.kode_barang = tbl_barang.kode_barang 
                                                AND tbl_trans_kontrak.kode_barang = tbl_barang.kode_barang
                                    WHERE $searchQuery
                                    GROUP BY tbl_kontrak.id
                                    ORDER BY tbl_trans_kontrak.tgl_trans DESC");
        $result2 = $query2->result_array();
        $totalRecordwithFilter = count($result2);


        ## Fetch records
        if ($searchQuery != '') {
            $records = $this->db->query("SELECT
                                        tbl_trans_kontrak.id_trans_k,
                                        tbl_trans_kontrak.tgl_trans,
                                        tbl_kontrak.id,
                                        tbl_kontrak.no_kontrak,
                                        tbl_kontrak.no_faktur,
                                        tbl_kontrak.st_kontrak,
                                        tbl_trans_kontrak.kode_barang,
                                        tbl_barang.nama_barang,
                                        tbl_trans_kontrak.jml_brg_kontrak,
                                        tbl_trans_kontrak.jml_brg_terima,
                                        COUNT(tbl_trans_kontrak.jml_brg_terima) AS jumlah_item,
                                        SUM(tbl_trans_kontrak.jml_brg_terima) AS jumlah_total_barang_terima
                                        FROM
                                            tbl_detail_kontrak
                                            JOIN tbl_kontrak 
                                                ON tbl_detail_kontrak.no_kontrak = tbl_kontrak.no_kontrak
                                            JOIN tbl_trans_kontrak 
                                                ON tbl_trans_kontrak.id_kontrak = tbl_kontrak.id
                                            JOIN tbl_barang 
                                                ON tbl_detail_kontrak.kode_barang = tbl_barang.kode_barang 
                                                AND tbl_trans_kontrak.kode_barang = tbl_barang.kode_barang
                                        WHERE $searchQuery $searchQueryDate 
                                        GROUP BY tbl_kontrak.id
                                        ORDER BY tbl_trans_kontrak.tgl_trans DESC
                                        LIMIT $rowperpage OFFSET $start");
            $records = $records->result();
        } else {
            $records = $this->db->query("SELECT
                                        tbl_trans_kontrak.id_trans_k,
                                        tbl_trans_kontrak.tgl_trans,
                                        tbl_kontrak.id,
                                        tbl_kontrak.no_kontrak,
                                        tbl_kontrak.no_faktur,
                                        tbl_kontrak.st_kontrak,
                                        tbl_trans_kontrak.kode_barang,
                                        tbl_barang.nama_barang,
                                        tbl_trans_kontrak.jml_brg_kontrak,
                                        tbl_trans_kontrak.jml_brg_terima,
                                        COUNT(tbl_trans_kontrak.jml_brg_terima) AS jumlah_item,
                                        SUM(tbl_trans_kontrak.jml_brg_terima) AS jumlah_total_barang_terima
                                        FROM
                                            tbl_detail_kontrak
                                            JOIN tbl_kontrak 
                                                ON tbl_detail_kontrak.no_kontrak = tbl_kontrak.no_kontrak
                                            JOIN tbl_trans_kontrak 
                                                ON tbl_trans_kontrak.id_kontrak = tbl_kontrak.id
                                            JOIN tbl_barang 
                                                ON tbl_detail_kontrak.kode_barang = tbl_barang.kode_barang 
                                                AND tbl_trans_kontrak.kode_barang = tbl_barang.kode_barang
                                        WHERE $searchQuery $searchQueryDate 
                                        GROUP BY tbl_kontrak.id
                                        ORDER BY tbl_trans_kontrak.tgl_trans DESC
                                        LIMIT $rowperpage OFFSET $start");
            $records = $records->result();
        }

        $nomor = 0;
        $data = array();
        foreach ($records as $record) {
            $nomor++;
            $buttonCetak = '<button class="btn btn-secondary btn-sm" title="Cetak Faktur" onclick="cetakFakturBarang(\'' . $record->id . '\', \'' . $record->tgl_trans . '\', \'' . $record->st_kontrak . '\')"><i class="bx bx-printer"></i></button>';
            $data[] = array(
                "nomor" => $nomor,
                "tgl_trans" => $record->tgl_trans,
                "no_kontrak" => $record->no_kontrak,
                "jml_item" => $record->jumlah_item,
                "jml_total_brg_terima" => $record->jumlah_total_barang_terima,
                "button" => $buttonCetak,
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


    public function dataKontrak($no_faktur, $kode_barang)
    {
        $this->db->select('*');
        $this->db->from('tbl_detail_kontrak');
        $this->db->where('no_faktur', $no_faktur);
        $this->db->where('kode_barang', $kode_barang);
        $query = $this->db->get();
        return $query->result_array();
    }

    // public function updateStatKontrak($dataKontrakDiterima) 
    // {
    //     $no_faktur = $dataKontrakDiterima[0]['no_faktur'];
    //     $tgl_terima = $dataKontrakDiterima[0]['tgl_terima'];
    //     $created_by = $this->session->userdata('username');

    //     $this->db->select('kode_barang, jml_brg_kontrak');
    //     $this->db->from('tbl_detail_kontrak');
    //     $this->db->where('no_faktur', $no_faktur);
    //     $dataKontrakAwal = $this->db->get()->result_array();

    //     $retur_dibuat = false;
    //     $retur_id = null;

    //     foreach ($dataKontrakAwal as $dk) {
    //         $kode_barang = $dk['kode_barang'];
    //         $jml_brg_kontrak = $dk['jml_brg_kontrak'];

    //         $this->db->select('jml_brg_terima');
    //         $this->db->from('tbl_detail_kontrak');
    //         $this->db->where('no_faktur', $no_faktur);
    //         $this->db->where('kode_barang', $kode_barang);
    //         $row = $this->db->get()->row_array();
    //         $jml_brg_terima = $row ? $row['jml_brg_terima'] : 0;

    //         if ($is_retur) {
    //             $status_kontrak = '2';

    //             if (!$retur_dibuat) {
    //                 $retur_id = $this->get_idRetur();
    //                 if ($retur_id) {
    //                     $tahun = date('Y');
    //                     $tahundb = substr($retur_id->id, 0, 4);
    //                     $id = substr($retur_id->id, 4);
    //                     if ($tahun == $tahundb) {
    //                         $retur_id = (int)$retur_id->id + 1;
    //                     } else {
    //                         $retur_id = date('Y') . '00000001';
    //                         //$code = date('Y') . sprintf("%08s", (int)$id + 1);
    //                     }
    //                 } else {
    //                     $retur_id = date('Y') . '00000001';
    //                 }

    //                 $this->db->insert('tbl_retur', [
    //                     'retur_id'    => $retur_id,
    //                     'jenis_retur' => 1,
    //                     'no_kontrak'  => $no_faktur,
    //                     'tgl_retur'   => $tgl_terima,
    //                     'created_by'  => $created_by,
    //                     'is_active'   => 'yes'
    //                 ]);
    //                 $retur_dibuat = true;
    //             }

    //             $this->db->insert('tbl_detail_retur', [
    //                 'retur_id'    => $retur_id,
    //                 'no_faktur'   => $no_faktur,
    //                 'kode_barang' => $kode_barang,
    //                 'jml_retur'   => $jml_brg_kontrak - $jml_brg_terima
    //             ]);
    //         }
    //     }

    //     if ($jml_brg_diterima < $jml_brg_kontrak) {
    //         $status = '2'; 
    //     } elseif ($is_retur) {
    //         $status = '4';
    //     } else {
    //         $status = '3'; 
    //     }

    //     $this->db->where('no_faktur', $no_faktur);
    //     $this->db->update('tbl_kontrak', [
    //         'tgl_terima_kontrak' => $tgl_terima,
    //         'st_kontrak'         => $status
    //     ]);
    // }


    public function updateStatKontrak($dataKontrakDiterima)
    {
        $no_faktur = $dataKontrakDiterima[0]['no_faktur'];
        $tgl_terima = $dataKontrakDiterima[0]['tgl_terima'];

        $this->db->select('kode_barang, jml_brg_kontrak');
        $this->db->from('tbl_detail_kontrak');
        $this->db->where('no_faktur', $no_faktur);
        $query = $this->db->get();
        $dataKontrakAwal = $query->result_array();

        $status = '1';

        foreach ($dataKontrakAwal as $dk) {
            $kode_barang = $dk['kode_barang'];
            $jml_brg_kontrak = $dk['jml_brg_kontrak'];

            $this->db->select('jml_brg_terima');
            $this->db->from('tbl_detail_kontrak');
            $this->db->where('no_faktur', $no_faktur);
            $this->db->where('kode_barang', $kode_barang);
            $query = $this->db->get();
            $result = $query->row_array();
            $jml_brg_diterima = isset($result['jml_brg_terima']) ? $result['jml_brg_terima'] : 0;

            if ($jml_brg_diterima < $jml_brg_kontrak) {
                $status = '2';
                break;
            } else {
                $status = '3';
            }
        }

        $this->db->where('no_faktur', $no_faktur);
        $this->db->update('tbl_kontrak', [
            'tgl_terima_kontrak' => $tgl_terima,
            'st_kontrak' => $status
        ]);
    }

    public function updatePenerimaanKontrak($dataKontrakDiterima)
    {
        foreach ($dataKontrakDiterima as $item) {
            $is_retur = $item['is_retur'];
            if (!$is_retur) {
                $this->db->select('*');
                $this->db->from('tbl_detail_kontrak');
                $this->db->where('no_faktur', $item['no_faktur']);
                $this->db->where('kode_barang', $item['kode_barang']);
                $query = $this->db->get();
                $existingData = $query->row_array();

                if ($existingData) {
                    $existing_jml_brg_terima = $existingData['jml_brg_terima'];
                    $existing_sisa_brg = $existingData['sisa_brg'];
                    $existing_jml_brg_kontrak = $existingData['jml_brg_kontrak'];

                    if ($existing_jml_brg_terima != 0) {
                        $new_jml_brg_terima = $existing_jml_brg_terima + $item['jml_brg_terima'];
                    } else {
                        $new_jml_brg_terima = $item['jml_brg_terima'];
                    }

                    $this->db->where('no_faktur', $item['no_faktur']);
                    $this->db->where('kode_barang', $item['kode_barang']);
                    $this->db->update('tbl_detail_kontrak', [
                        'jml_brg_terima' => $new_jml_brg_terima
                    ]);
                }
            }
        }
    }

    // Get detail barang dari kontrak
    public function getDetailKontrakTermin($no_faktur, $kode_barang)
    {
        return $this->db->get_where('tbl_detail_kontrak', [
            'no_faktur' => $no_faktur,
            'kode_barang' => $kode_barang
        ])->row_array();
    }

    // Hitung total jumlah yang sudah dibayarkan sebelumnya di semua termin
    public function getTotalTerminSebelumnya($no_faktur, $kode_barang)
    {
        $this->db->select_sum('jumlah');
        $this->db->from('tbl_detail_termin');
        $this->db->join('tbl_termin', 'tbl_termin.id_termin = tbl_detail_termin.id_termin');
        $this->db->where('tbl_termin.no_kontrak IN (SELECT no_kontrak FROM tbl_kontrak WHERE no_faktur = "' . $no_faktur . '")');
        $this->db->where('kode_barang', $kode_barang);

        $query = $this->db->get();
        $row = $query->row();
        return $row ? floatval($row->jumlah) : 0;
    }

    // Ambil id_termin berdasarkan no_kontrak
    public function getIdTerminByNoKontrak($id_kontrak)
    {
        $this->db->select('id_termin');
        $this->db->from('tbl_termin');
        $this->db->where('id_kontrak', $id_kontrak);
        $query = $this->db->get();
        $row = $query->row();
        return $row ? $row->id_termin : null;
    }

    public function getRekapTerminBarang($id_kontrak)
    {
        $this->db->select('
        tbl_detail_kontrak.kode_barang
        , tbl_barang.nama_barang
        , tbl_detail_kontrak.jml_brg_kontrak
        , tbl_detail_termin.jml_terima
        , tbl_detail_termin.termin_ke
        , tbl_detail_kontrak.harga
    ');
        $this->db->from('tbl_kontrak');
        $this->db->join('tbl_detail_kontrak', 'tbl_kontrak.no_faktur = tbl_detail_kontrak.no_faktur AND tbl_kontrak.no_kontrak = tbl_detail_kontrak.no_kontrak', 'left');
        $this->db->join('tbl_barang', 'tbl_detail_kontrak.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->join('tbl_detail_termin', 'tbl_detail_termin.id_termin = tbl_kontrak.id_termin', 'left');
        $this->db->where('tbl_kontrak.id ', $id_kontrak);

        return $this->db->get()->result_array();
    }
    var $table = 'tbl_kontrak';
    var $column_order = ['id', 'no_kontrak', 'no_faktur', null];
    var $column_search = ['no_kontrak', 'no_faktur'];
    var $order = ['id' => 'desc'];

    private function _get_datatables_query_termin()
    {
        $this->db->from($this->table);
        $this->db->join('tbl_supplier', 'tbl_supplier.id_supplier = tbl_kontrak.id_supplier', 'left');
        $this->db->where('st_kontrak', 8);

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

    public function getKontrakTerminDatatable()
    {
        $this->_get_datatables_query_termin();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        return $this->db->get()->result();
    }

    public function countAllTermin()
    {
        $this->db->from('tbl_kontrak');
        $this->db->where('st_kontrak', 7);
        return $this->db->count_all_results();
    }

    public function countFilteredTermin()
    {
        $this->_get_datatables_query_termin();
        return $this->db->get()->num_rows();
    }



    var $tableAdendumKontrak          = 'tbl_kontrak';
    var $column_orderAdendumKontrak   = ['k.id', 'k.no_kontrak', 'k.no_faktur', null];
    var $column_searchAdendumKontrak  = ['k.no_kontrak', 'k.no_faktur'];
    var $orderAdendumKontrak          = ['k.id' => 'desc'];

    private function _get_datatables_query_Adendum()
    {
        $this->db->select("
        k.id,
        k.no_kontrak,
        k.no_faktur,
        k.tgl_faktur,
        k.tgl_kontrak_awal,
        k.tgl_kontrak_akhir,
        s.nama_supplier,
        k.st_kontrak,
        k.id_termin,
        k.is_adendum,
        t.jml_termin,
        t.status,
        COALESCE(SUM(dk.jml_brg_terima),0)  AS total_jml_brg_terima,
        COALESCE(SUM(dk.jml_brg_kontrak),0) AS total_jml_brg_kontrak
    ");
        $this->db->from($this->tableAdendumKontrak . ' k');
        $this->db->join('tbl_detail_kontrak dk', 'k.no_kontrak = dk.no_kontrak AND k.no_faktur = dk.no_faktur', 'left');
        $this->db->join('tbl_supplier s', 'k.id_supplier = s.id_supplier', 'left');
        $this->db->join('tbl_termin t', 'k.id_termin = t.id_termin', 'left');

        $this->db->group_by(['k.id', 'k.no_faktur']);

        $this->db->order_by('k.st_kontrak', 'asc');
        $this->db->order_by('k.tgl_faktur', 'desc');
        $this->db->where('k.is_adendum', 'yes');
        $this->db->where('k.st_kontrak BETWEEN 0 AND 9', null, false);
        $this->db->where('k.is_active', 'yes');

        if (!empty($_POST['search']['value'])) {
            $this->db->group_start();
            foreach ($this->column_searchAdendumKontrak as $i => $item) {
                $this->db->or_like($item, $_POST['search']['value']);
            }
            $this->db->group_end();
        }

        if (isset($_POST['order'])) {
            $colIndex = (int)$_POST['order'][0]['column'];
            $dir      = $_POST['order'][0]['dir'] === 'asc' ? 'asc' : 'desc';
            $colName  = $this->column_orderAdendumKontrak[$colIndex] ?? 'k.id';
            if ($colName) $this->db->order_by($colName, $dir);
        } else {
            $this->db->order_by(key($this->orderAdendumKontrak), current($this->orderAdendumKontrak));
        }
    }

    public function getKontrakAdendumDatatable()
    {
        $this->_get_datatables_query_Adendum();
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        return $this->db->get()->result();
    }

    public function countAllAdendum()
    {
        $this->_get_datatables_query_Adendum();
        return $this->db->count_all_results();
    }

    public function countFilteredAdendum()
    {
        $this->_get_datatables_query_Adendum();
        return $this->db->get()->num_rows();
    }


    var $coloumn_search_riwayat = ['tb.no_kontrak', 'tb.tgl_kontrak_awal', 'ts.nama_supplier'];
    var $column_order_riwayat = ['tb.id', 'tb.no_kontrak', 'tb.tgl_kontrak_awal', 'ts.nama_supplier'];
    var $order_riwayat = ['tb.tgl_kontrak_awal' => 'desc'];

    private function _get_datatables_query_terminRiwayat()
    {
        $this->db->select("tb.id, tb.no_kontrak, tb.tgl_kontrak_awal, ts.nama_supplier");
        $this->db->from("tbl_detail_kontrak tbd");
        $this->db->join('tbl_kontrak tb', 'tbd.no_kontrak = tb.no_kontrak AND tbd.no_faktur = tb.no_faktur', 'left');
        $this->db->join('tbl_supplier ts', 'ts.id_supplier = tb.id_supplier', 'left');
        $this->db->where('tb.st_kontrak', 0);
        $this->db->group_by('tb.no_kontrak');

        $i = 0;
        foreach ($this->coloumn_search_riwayat as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
                if (count($this->coloumn_search_riwayat) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }

        if (isset($_POST['order'])) {
            $this->db->order_by(
                $this->column_order_riwayat[$_POST['order']['0']['column']],
                $_POST['order']['0']['dir']
            );
        } else if ($this->order_riwayat) {
            $this->db->order_by(key($this->order_riwayat), $this->order_riwayat[key($this->order_riwayat)]);
        }
    }

    public function getKontrakTerminDatatableRiwayat()
    {
        $this->_get_datatables_query_terminRiwayat();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        return $this->db->get()->result();
    }

    public function countAllTerminRiwayat()
    {
        $this->db->from('tbl_kontrak tb');
        $this->db->where('tb.st_kontrak', 0);
        return $this->db->count_all_results();
    }

    public function countFilteredTerminRiwayat()
    {
        $this->_get_datatables_query_terminRiwayat();
        return $this->db->get()->num_rows();
    }

    public function getKontrakByFaktur($id_kontrak)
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

    public function updateDetailKontrak($dataUpdateKontrak)
    {
        $no_faktur = $dataUpdateKontrak['no_faktur'];
        $kode_barang = $dataUpdateKontrak['kode_barang'];

        $dataToUpdate = [
            'jml_brg_terima' => $dataUpdateKontrak['jml_brg_terima']
        ];

        $this->db->where('no_faktur', $no_faktur);
        $this->db->where('kode_barang', $kode_barang);
        return $this->db->update('tbl_detail_kontrak', $dataToUpdate);
    }

    public function getTotalTerimaBarangKontrak($id_kontrak, $kode_barang)
    {
        $this->db->select('SUM(tbl_detail_termin.jml_terima) AS total_terima');
        $this->db->from('tbl_detail_termin');
        $this->db->join('tbl_termin', 'tbl_detail_termin.id_termin = tbl_termin.id_termin AND tbl_detail_termin.termin_ke = tbl_termin.termin_ke', 'left');
        $this->db->join('tbl_kontrak', 'tbl_kontrak.id = tbl_termin.id_kontrak', 'left');
        $this->db->where('tbl_kontrak.id', $id_kontrak);
        $this->db->where('tbl_detail_termin.kode_barang', $kode_barang);
        $this->db->where('tbl_kontrak.is_active', 'yes');
        return $this->db->get()->row()->total_terima;
    }


    public function getDetailBarangKontrak($id_kontrak)
    {
        $this->db->select('tbl_kontrak.id AS id_tbl_kontrak
                        , tbl_kontrak.no_kontrak
                        , tbl_kontrak.no_faktur
                        , tbl_kontrak.kode_anggaran
                        , tbl_kontrak.tgl_kontrak_awal
                        , tbl_kontrak.tgl_kontrak_akhir
                        , tbl_kontrak.id_supplier
                        , tbl_supplier.nama_supplier
                        , tbl_kontrak.id_termin
                        , tbl_termin.jml_termin
                        , tbl_termin.termin_ke
                        , tbl_detail_termin.kode_barang
                        , tbl_barang.nama_barang
                        , tbl_detail_termin.jml_brg_kontrak
                        , tbl_detail_termin.jml_terima
                        , tbl_detail_termin.sisa
                        , tbl_detail_termin.harga
                        , tbl_termin.status');
        $this->db->from('tbl_detail_termin');
        $this->db->join('tbl_termin', '(tbl_termin.termin_ke = tbl_detail_termin.termin_ke) AND (tbl_termin.id_termin = tbl_detail_termin.id_termin)', 'left');
        $this->db->join('tbl_kontrak', 'tbl_termin.id_termin = tbl_kontrak.id_termin', 'left');
        $this->db->join('tbl_barang', 'tbl_detail_termin.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->join('tbl_supplier', 'tbl_supplier.id_supplier = tbl_kontrak.id_supplier', 'left');
        $this->db->where('tbl_kontrak.id', $id_kontrak);
        $this->db->where('tbl_termin.status', '1');
        return $this->db->get()->result_array();
    }


    public function getDetailBarangKontrakRetur($id_kontrak)
    {
        $this->db->select('tbl_kontrak.id AS id_tbl_kontrak
                        , tbl_kontrak.no_kontrak
                        , tbl_kontrak.no_faktur
                        , tbl_kontrak.kode_anggaran
                        , tbl_kontrak.tgl_kontrak_awal
                        , tbl_kontrak.tgl_kontrak_akhir
                        , tbl_kontrak.id_supplier
                        , tbl_supplier.nama_supplier
                        , tbl_kontrak.id_termin
                        , tbl_termin.jml_termin
                        , tbl_termin.termin_ke
                        , tbl_detail_termin.kode_barang
                        , tbl_barang.nama_barang
                        , tbl_detail_termin.jml_brg_kontrak
                        , tbl_detail_termin.jml_terima
                        , tbl_detail_termin.sisa
                        , tbl_detail_termin.harga
                        , tbl_termin.status');
        $this->db->from('tbl_detail_termin');
        $this->db->join('tbl_termin', '(tbl_termin.termin_ke = tbl_detail_termin.termin_ke) AND (tbl_termin.id_termin = tbl_detail_termin.id_termin)', 'left');
        $this->db->join('tbl_kontrak', 'tbl_termin.id_termin = tbl_kontrak.id_termin', 'left');
        $this->db->join('tbl_barang', 'tbl_detail_termin.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->join('tbl_supplier', 'tbl_supplier.id_supplier = tbl_kontrak.id_supplier', 'left');
        $this->db->where('tbl_kontrak.id', $id_kontrak);
        $this->db->where('tbl_termin.status', '1');
        return $this->db->get()->result_array();
    }

    public function getDetailBarangKontrakReturGudang($id_kontrak)
    {
        $this->db->select('tbl_kontrak.id AS id_tbl_kontrak
                        , tbl_kontrak.no_kontrak
                        , tbl_kontrak.no_faktur
                        , tbl_kontrak.kode_anggaran
                        , tbl_kontrak.tgl_kontrak_awal
                        , tbl_kontrak.tgl_kontrak_akhir
                        , tbl_kontrak.id_supplier
                        , tbl_supplier.nama_supplier
                        , tbl_kontrak.id_termin
                        , tbl_termin.jml_termin
                        , tbl_termin.termin_ke
                        , tbl_detail_termin.kode_barang
                        , tbl_barang.nama_barang
                        , tbl_detail_termin.jml_brg_kontrak
                        , tbl_detail_termin.jml_terima
                        , tbl_detail_termin.sisa
                        , tbl_detail_termin.harga
                        , tbl_termin.status');
        $this->db->from('tbl_detail_termin');
        $this->db->join('tbl_termin', '(tbl_termin.termin_ke = tbl_detail_termin.termin_ke) AND (tbl_termin.id_termin = tbl_detail_termin.id_termin)', 'left');
        $this->db->join('tbl_kontrak', 'tbl_termin.id_termin = tbl_kontrak.id_termin', 'left');
        $this->db->join('tbl_barang', 'tbl_detail_termin.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->join('tbl_supplier', 'tbl_supplier.id_supplier = tbl_kontrak.id_supplier', 'left');
        $this->db->where('tbl_kontrak.id', $id_kontrak);
        $this->db->where('tbl_termin.status', '-1');
        return $this->db->get()->result_array();
    }

    public function getMaxTermin($id_kontrak)
    {
        $this->db->select_max('termin_ke');
        $this->db->from('tbl_termin');
        $this->db->where('id_kontrak', $id_kontrak);
        return $this->db->get()->row();
    }

    public function getDetailBarangKontrakCek($id_kontrak, $kode_barang)
    {
        $this->db->select('tbl_kontrak.id AS id_tbl_kontrak
                        , tbl_kontrak.no_kontrak
                        , tbl_kontrak.no_faktur
                        , tbl_kontrak.kode_anggaran
                        , tbl_kontrak.tgl_kontrak_awal
                        , tbl_kontrak.tgl_kontrak_akhir
                        , tbl_kontrak.id_supplier
                        , tbl_supplier.nama_supplier
                        , tbl_kontrak.id_termin
                        , tbl_termin.jml_termin
                        , tbl_termin.termin_ke
                        , tbl_detail_termin.kode_barang
                        , tbl_barang.nama_barang
                        , tbl_detail_termin.jml_brg_kontrak
                        , SUM(tbl_detail_termin.jml_terima) AS total_terima
                        , tbl_detail_termin.jml_terima
                        , tbl_detail_termin.sisa
                        , tbl_detail_termin.harga
                        , tbl_termin.status');
        $this->db->from('tbl_detail_termin');
        $this->db->join('tbl_termin', '(tbl_termin.termin_ke = tbl_detail_termin.termin_ke) AND (tbl_termin.id_termin = tbl_detail_termin.id_termin)', 'left');
        $this->db->join('tbl_kontrak', 'tbl_termin.id_termin = tbl_kontrak.id_termin', 'left');
        $this->db->join('tbl_barang', 'tbl_detail_termin.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->join('tbl_supplier', 'tbl_supplier.id_supplier = tbl_kontrak.id_supplier', 'left');
        $this->db->where('tbl_kontrak.id', $id_kontrak);
        $this->db->where('tbl_detail_termin.kode_barang', $kode_barang);
        return $this->db->get()->row();
    }

    public function getJumlahTerminByIdTermin($id_termin)
    {
        return (int) $this->db->where('id_termin', $id_termin)->count_all_results('tbl_termin');
    }


    //Unused
    public function updateBarangMasuk1($id_termin, $tgl_terima, $termin_ke, $kode_barang, $jumlah_masuk)
    {
        $this->db->select('jml_terima, jml_brg_kontrak');
        $this->db->where('id_termin', $id_termin);
        $this->db->where('termin_ke', $termin_ke);
        $this->db->where('kode_barang', $kode_barang);
        $query = $this->db->get('tbl_detail_termin');

        if ($query->num_rows() == 0) {
            return ['status' => false, 'message' => 'Data tidak ditemukan'];
        }

        $row = $query->row();
        $jml_terima_lama = (int) $row->jml_terima;
        $jml_kontrak     = (int) $row->jml_brg_kontrak;
        $jumlah_masuk    = (int) $jumlah_masuk;

        $jml_terima_baru = $jml_terima_lama + $jumlah_masuk;

        $jumlahTermin = $this->db->where('id_termin', $id_termin)->count_all_results('tbl_termin');
        if ($jumlahTermin <= 1 && $jml_terima_baru < $jml_kontrak) {
            return [
                'status'  => false,
                'message' => 'Termin tunggal: harus terima penuh = ' . $jml_kontrak . ' untuk kode ' . $kode_barang
            ];
        }

        if ($jml_terima_baru > $jml_kontrak) {
            return ['status' => false, 'message' => 'Jumlah masuk melebihi jumlah kontrak'];
        }

        $sisa = $jml_kontrak - $jml_terima_baru;

        $this->db->where('id_termin', $id_termin);
        $this->db->where('termin_ke', $termin_ke);
        $this->db->where('kode_barang', $kode_barang);
        $update = $this->db->update('tbl_detail_termin', [
            'jml_terima' => $jml_terima_baru,
            'sisa'       => $sisa,
            'tgl_terima' => $tgl_terima
        ]);

        $updateTerminBerikutnya = true;
        $updateDetailTerminBerikutnya = true;

        if ($sisa == 0) {

            $this->db->where('id_termin', $id_termin);
            $this->db->where('termin_ke', $termin_ke);
            $updateTerminSekarang = $this->db->update('tbl_termin', [
                'status' => '0'
            ]);

            $this->db->where('id_termin', $id_termin);
            $this->db->update('tbl_kontrak', [
                'st_kontrak' => '9'
            ]);

            $this->db->where('id_termin', $id_termin)
                ->where('termin_ke >', $termin_ke)
                ->delete('tbl_detail_termin');

            $this->db->where('id_termin', $id_termin)
                ->where('termin_ke >', $termin_ke)
                ->delete('tbl_termin');
        } else {

            $this->db->where('id_termin', $id_termin);
            $this->db->where('termin_ke', $termin_ke);
            $updateTerminSekarang = $this->db->update('tbl_termin', [
                'status' => '0'
            ]);

            $this->db->where('id_termin', $id_termin);
            $this->db->where('termin_ke', $termin_ke + 1);
            $cekTerminBerikutnya = $this->db->get('tbl_termin');

            if ($cekTerminBerikutnya->num_rows() > 0) {
                $this->db->where('id_termin', $id_termin);
                $this->db->where('termin_ke', $termin_ke + 1);
                $updateTerminBerikutnya = $this->db->update('tbl_termin', [
                    'status' => '1'
                ]);

                $this->db->where('id_termin', $id_termin);
                $this->db->where('termin_ke', $termin_ke + 1);
                $this->db->where('kode_barang', $kode_barang);
                $updateDetailTerminBerikutnya = $this->db->update('tbl_detail_termin', [
                    'jml_brg_kontrak' => $sisa,
                ]);
            } else {
                $this->db->where('id_termin', $id_termin);
                $this->db->update('tbl_kontrak', [
                    'st_kontrak' => '9'
                ]);
            }
        }

        if ($update && $updateTerminSekarang && $updateTerminBerikutnya && $updateDetailTerminBerikutnya) {
            return ['status' => true, 'message' => 'Data berhasil diperbarui'];
        } else {
            return ['status' => false, 'message' => 'Gagal memperbarui data'];
        }
    }


    //Unused
    public function updateBarangMasuk_V2($id_termin, $tgl_terima, $termin_ke, $kode_barang, $jumlah_masuk)
    {
        $this->db->select('jml_terima, jml_brg_kontrak');
        $this->db->where('id_termin', $id_termin);
        $this->db->where('termin_ke', $termin_ke);
        $this->db->where('kode_barang', $kode_barang);
        $query = $this->db->get('tbl_detail_termin');

        if ($query->num_rows() == 0) {
            return ['status' => false, 'message' => 'Data tidak ditemukan'];
        }

        $row = $query->row();
        $jml_terima_lama = (int) $row->jml_terima;
        $jml_kontrak     = (int) $row->jml_brg_kontrak;
        $jumlah_masuk    = (int) $jumlah_masuk;

        $jml_terima_baru = $jml_terima_lama + $jumlah_masuk;

        $jumlahTermin = $this->db->where('id_termin', $id_termin)->count_all_results('tbl_termin');
        if ($jumlahTermin <= 1 && $jml_terima_baru < $jml_kontrak) {
            return [
                'status'  => false,
                'message' => 'Termin tunggal: harus terima penuh = ' . $jml_kontrak . ' untuk kode ' . $kode_barang
            ];
        }

        if ($jml_terima_baru > $jml_kontrak) {
            return ['status' => false, 'message' => 'Jumlah masuk melebihi jumlah kontrak'];
        }

        $sisa = $jml_kontrak - $jml_terima_baru;

        $this->db->where('id_termin', $id_termin);
        $this->db->where('termin_ke', $termin_ke);
        $this->db->where('kode_barang', $kode_barang);
        $update = $this->db->update('tbl_detail_termin', [
            'jml_terima' => $jml_terima_baru,
            'sisa'       => $sisa,
            'tgl_terima' => $tgl_terima
        ]);

        $updateTerminBerikutnya = true;

        if ($sisa == 0) {

            $this->db->where('id_termin', $id_termin);
            $this->db->where('termin_ke', $termin_ke);
            $updateTerminSekarang = $this->db->update('tbl_termin', [
                'status' => '0'
            ]);

            $this->db->where('id_termin', $id_termin);
            $this->db->update('tbl_kontrak', [
                'st_kontrak' => '9'
            ]);

            $this->db->where('id_termin', $id_termin)
                ->where('termin_ke >', $termin_ke)
                ->delete('tbl_detail_termin');

            $this->db->where('id_termin', $id_termin)
                ->where('termin_ke >', $termin_ke)
                ->delete('tbl_termin');
        } else {

            $this->db->where('id_termin', $id_termin);
            $this->db->where('termin_ke', $termin_ke);
            $updateTerminSekarang = $this->db->update('tbl_termin', [
                'status' => '0'
            ]);

            $this->db->where('id_termin', $id_termin);
            $this->db->where('termin_ke', $termin_ke + 1);
            $cekTerminBerikutnya = $this->db->get('tbl_termin');

            if ($cekTerminBerikutnya->num_rows() > 0) {
                $this->db->where('id_termin', $id_termin);
                $this->db->where('termin_ke', $termin_ke + 1);
                $updateTerminBerikutnya = $this->db->update('tbl_termin', [
                    'status' => '1'
                ]);
            } else {
                $this->db->where('id_termin', $id_termin);
                $this->db->update('tbl_kontrak', [
                    'st_kontrak' => '9'
                ]);
            }
        }

        if ($update && $updateTerminSekarang && $updateTerminBerikutnya) {
            return ['status' => true, 'message' => 'Data berhasil diperbarui'];
        } else {
            return ['status' => false, 'message' => 'Gagal memperbarui data'];
        }
    }

    public function updateBarangMasuk($id_termin, $tgl_terima, $termin_ke, $kode_barang, $jumlah_masuk)
    {
        // Ambil baris item pada termin_ke aktif
        $row = $this->db->select('jml_terima, jml_brg_kontrak')
            ->from('tbl_detail_termin')
            ->where('id_termin', $id_termin)
            ->where('termin_ke', $termin_ke)
            ->where('kode_barang', $kode_barang)
            ->get()->row();

        if (!$row) return ['status' => false, 'message' => 'Data tidak ditemukan'];

        $jml_terima_lama = (int)$row->jml_terima;
        $jml_kontrak     = (int)$row->jml_brg_kontrak;
        $qty             = (int)$jumlah_masuk;

        $jml_terima_baru = $jml_terima_lama + $qty;

        // Validasi model lama (termin tunggal wajib full, tidak boleh melebihi kontrak)
        $jumlahTermin = $this->db->where('id_termin', $id_termin)->count_all_results('tbl_termin');
        if ($jumlahTermin <= 1 && $jml_terima_baru < $jml_kontrak) {
            return ['status' => false, 'message' => 'Termin tunggal: harus terima penuh = ' . $jml_kontrak . ' untuk ' . $kode_barang];
        }
        if ($jml_terima_baru > $jml_kontrak) {
            return ['status' => false, 'message' => 'Jumlah masuk melebihi jumlah kontrak'];
        }

        // Update detail item (TERIMA SAJA – jangan sentuh posted di sini)
        $sisa = $jml_kontrak - $jml_terima_baru;
        $okDetail = $this->db->where([
            'id_termin' => $id_termin, 'termin_ke' => $termin_ke, 'kode_barang' => $kode_barang
        ])->update('tbl_detail_termin', [
            'jml_terima' => $jml_terima_baru,
            'sisa'       => $sisa,
            'tgl_terima' => $tgl_terima
        ]);
        if (!$okDetail) return ['status' => false, 'message' => 'Gagal update detail item'];

        // ===== Re-kalkulasi di LEVEL TERMIN (semua barang pada termin_ke ini) =====
        $agg = $this->db->select("
            COALESCE(SUM(CASE WHEN jml_terima < jml_brg_kontrak THEN 1 ELSE 0 END),0) AS kurang_terima
        ", false)->from('tbl_detail_termin')
            ->where('id_termin', $id_termin)
            ->where('termin_ke', $termin_ke)
            ->get()->row();
        $kurangTerima = (int)($agg->kurang_terima ?? 0);

        // Termin current minimal = 0 (kirim gudang), kontrak = 9 (kirim gudang)
        $okTerminNow = $this->db->where(['id_termin' => $id_termin, 'termin_ke' => $termin_ke])
            ->update('tbl_termin', ['status' => '0']);
        $okKontrak = $this->db->where('id_termin', $id_termin)
            ->update('tbl_kontrak', ['st_kontrak' => '9']);
        if (!$okTerminNow || !$okKontrak) {
            return ['status' => false, 'message' => 'Gagal update status termin/kontrak'];
        }

        // Jika SEMUA item termin_ke ini sudah full → siapkan termin_ke+1 (tanpa clone/hapus)
        if ($kurangTerima === 0) {
            $next = $termin_ke + 1;

            // Ada termin berikutnya? (PPK sudah input dari awal)
            $cekNext = $this->db->where(['id_termin' => $id_termin, 'termin_ke' => $next])->get('tbl_termin');
            if ($cekNext->num_rows() > 0) {
                // Pastikan jml_brg_kontrak di termin+1 TERISI (kalau 0/null, isi dari termin_ke=1)
                $this->db->query("
                UPDATE tbl_detail_termin d_next
                JOIN tbl_detail_termin d1
                  ON d1.id_termin = d_next.id_termin
                 AND d1.kode_barang = d_next.kode_barang
                 AND d1.termin_ke = 1
                SET d_next.jml_brg_kontrak = COALESCE(NULLIF(d_next.jml_brg_kontrak,0), d1.jml_brg_kontrak)
                WHERE d_next.id_termin = ?
                  AND d_next.termin_ke = ?
            ", [$id_termin, $next]);

                // Init sisa termin+1 = jml_brg_kontrak (model normal)
                $this->db->query("
                UPDATE tbl_detail_termin
                SET sisa = jml_brg_kontrak
                WHERE id_termin = ?
                  AND termin_ke = ?
                  AND (sisa IS NULL OR sisa = 0)
            ", [$id_termin, $next]);

                // Termin berikutnya siap diinput
                $this->db->where(['id_termin' => $id_termin, 'termin_ke' => $next])
                    ->update('tbl_termin', ['status' => '1']);
            }
        }

        return ['status' => true, 'message' => 'Data berhasil diperbarui (mode normal)'];
    }

    public function seedKontrakNormalSemuaTermin($id_termin)
    {
        $rowFlag = $this->db->select('bertahap')->from('tbl_termin')
            ->where('id_termin', $id_termin)
            ->order_by('termin_ke', 'DESC')->limit(1)->get()->row();
        $isBertahap = $rowFlag && strtolower($rowFlag->bertahap ?? 'no') === 'yes';
        if ($isBertahap) return true;

        $sql = "
        UPDATE tbl_detail_termin d_next
        JOIN tbl_detail_termin d_ref
             ON d_ref.id_termin = d_next.id_termin
            AND d_ref.kode_barang = d_next.kode_barang
            AND d_ref.termin_ke = 1
        SET
            d_next.jml_brg_kontrak = CASE
                WHEN d_next.jml_brg_kontrak IS NULL OR d_next.jml_brg_kontrak = 0
                THEN d_ref.jml_brg_kontrak ELSE d_next.jml_brg_kontrak END,
            d_next.sisa = CASE
                WHEN (d_next.sisa IS NULL OR d_next.sisa = 0)
                     AND (d_next.jml_terima IS NULL OR d_next.jml_terima = 0)
                THEN d_ref.jml_brg_kontrak ELSE d_next.sisa END
        WHERE d_next.id_termin = ?
          AND d_next.termin_ke > 1
    ";
        return $this->db->query($sql, [$id_termin]);
    }


    // total terima lintas-termin_ke untuk 1 barang
    public function getTotalTerimaAllTermin($id_termin, $kode_barang)
    {
        return (int) $this->db->select('COALESCE(SUM(jml_terima),0) AS total', false)
            ->from('tbl_detail_termin')
            ->where('id_termin', $id_termin)
            ->where('kode_barang', $kode_barang)
            ->get()->row()->total;
    }

    // ambil maksimum termin_ke sekarang
    public function getMaxTerminKe($id_termin)
    {
        $row = $this->db->select('COALESCE(MAX(termin_ke),0) AS mx', false)
            ->from('tbl_termin')
            ->where('id_termin', $id_termin)
            ->get()->row();
        return (int) ($row->mx ?? 0);
    }

    // cek apakah termin_ke tertentu sudah ada
    public function existsTerminKe($id_termin, $termin_ke)
    {
        return $this->db->where('id_termin', $id_termin)
            ->where('termin_ke', $termin_ke)
            ->count_all_results('tbl_termin') > 0;
    }

    // buat termin_ke baru
    public function createNextTermin($id_termin, $no_kontrak, $id_kontrak, $termin_ke_baru, $keterangan = 'Termin bertahap')
    {
        $data = [
            'id_termin'  => $id_termin,
            'no_kontrak' => $no_kontrak,
            'id_kontrak' => $id_kontrak,
            'jml_termin' => 1,                 // tetap 1 sesuai requirement
            'termin_ke'  => $termin_ke_baru,
            'keterangan' => $keterangan,
            'status'     => 1,                 // siap diinput TPHP berikutnya
            'bertahap'   => 'Yes'
        ];
        return $this->db->insert('tbl_termin', $data);
    }

    // clone semua detail barang dari termin_ke sumber ke termin_ke tujuan
    public function cloneDetailTermin($id_termin, $termin_ke_sumber, $termin_ke_tujuan)
    {
        $rows = $this->db->from('tbl_detail_termin')
            ->where('id_termin', $id_termin)
            ->where('termin_ke', $termin_ke_sumber)
            ->get()->result();

        if (!$rows) return true; // tidak apa-apa

        $inserts = [];
        foreach ($rows as $r) {
            $inserts[] = [
                'id_termin'       => $r->id_termin,
                'no_kontrak'      => $r->no_kontrak,
                'no_faktur'       => $r->no_faktur,
                'kode_barang'     => $r->kode_barang,
                'id_satuan'       => $r->id_satuan,
                'jml_brg_kontrak' => $r->jml_brg_kontrak, // tetap total kontrak
                'jml_terima'      => 0,                   // reset untuk termin_ke baru
                'sisa'            => 0,                   // 0 (akan dihitung via SUM global)
                'harga'           => $r->harga,
                'termin_ke'       => $termin_ke_tujuan,
                'tgl_terima'      => null,
                'created_at'      => date('Y-m-d H:i:s'),
                'created_by'      => $r->created_by
            ];
        }
        if ($inserts) $this->db->insert_batch('tbl_detail_termin', $inserts);
        return true;
    }


    public function updateDetailTerimaOnly($id_termin, $termin_ke, $kode_barang, $jml_terima_baru, $sisa, $tgl_terima)
    {
        return $this->db->where([
            'id_termin' => $id_termin, 'termin_ke' => $termin_ke, 'kode_barang' => $kode_barang
        ])->update('tbl_detail_termin', [
            'jml_terima' => $jml_terima_baru,
            'sisa' => $sisa,
            'tgl_terima' => $tgl_terima
        ]);
    }

    // Ambil 1 baris detail termin
    public function getDetailTerminRow($id_termin, $termin_ke, $kode_barang)
    {
        return $this->db->select('jml_brg_kontrak, jml_terima, COALESCE(jml_terima_posted,0) AS jml_terima_posted')
            ->from('tbl_detail_termin')
            ->where('id_termin', $id_termin)
            ->where('termin_ke', $termin_ke)
            ->where('kode_barang', $kode_barang)
            ->get()->row();
    }

    // Update kedua angka kumulatif + meta
    public function updateDetailTerimaDanPosted(
        $id_termin,
        $termin_ke,
        $kode_barang,
        $jml_terima_baru,
        $jml_posted_baru,
        $sisa,
        $tgl_terima,
        $user_id
    ) {
        return $this->db->where('id_termin', $id_termin)
            ->where('termin_ke', $termin_ke)
            ->where('kode_barang', $kode_barang)
            ->update('tbl_detail_termin', [
                'jml_terima'        => $jml_terima_baru,
                'jml_terima_posted' => $jml_posted_baru,
                'sisa'              => $sisa,
                'tgl_terima'        => $tgl_terima,
                'last_posted_at'    => date('Y-m-d H:i:s'),
                'last_posted_by'    => $user_id
            ]);
    }

    // Hitung masih ada item yang belum lunas / belum ter-post penuh
    public function countBelumLunasAtauBelumPosted($id_termin, $termin_ke)
    {
        $row = $this->db->select('COUNT(*) AS n')->from('tbl_detail_termin')
            ->where('id_termin', $id_termin)
            ->where('termin_ke', $termin_ke)
            ->group_start()
            ->where('jml_terima < jml_brg_kontrak')
            ->or_where('jml_terima_posted < jml_terima')
            ->group_end()
            ->get()->row();

        return (int) ($row->n ?? 0);
    }


    //Unused
    public function updateBarangMasukBertahapSingleTermin($id_termin, $tgl_terima, $termin_ke, $kode_barang, $jumlah_masuk)
    {
        $this->db->trans_start(); // transaksi aplikasi

        $row = $this->db->select('jml_terima, jml_brg_kontrak, COALESCE(jml_terima_posted,0) AS jml_terima_posted')
            ->from('tbl_detail_termin')
            ->where(compact('id_termin', 'termin_ke', 'kode_barang'))
            ->get()->row();

        if (!$row) {
            $this->db->trans_complete();
            return ['status' => false, 'message' => 'Data tidak ditemukan'];
        }

        $jml_terima_lama   = (int)$row->jml_terima;
        $jml_kontrak       = (int)$row->jml_brg_kontrak;
        $jml_terima_baru   = $jml_terima_lama + (int)$jumlah_masuk;

        if ($jml_terima_baru > $jml_kontrak) {
            $this->db->trans_complete();
            return ['status' => false, 'message' => 'Jumlah masuk melebihi jumlah kontrak'];
        }

        $sisa = $jml_kontrak - $jml_terima_baru;

        $okDetail = $this->db->where(compact('id_termin', 'termin_ke', 'kode_barang'))
            ->update('tbl_detail_termin', [
                'jml_terima' => $jml_terima_baru,
                'sisa'       => $sisa,
                'tgl_terima' => $tgl_terima
            ]);

        // Kirim ke gudang dilakukan terpisah (lihat fungsi #2)
        // Status kontrak & termin di-set ke kirim gudang (0) agar alur gudang lanjut
        $okTermin  = $this->db->where(compact('id_termin', 'termin_ke'))
            ->update('tbl_termin', ['status' => '0']); // 0 = kirim ke gudang
        $okKontrak = $this->db->where('id_termin', $id_termin)
            ->update('tbl_kontrak', ['st_kontrak' => '9']); // 9 = kirim ke gudang

        $this->db->trans_complete();

        if ($this->db->trans_status() && $okDetail && $okTermin && $okKontrak) {
            return ['status' => true, 'message' => 'Data diperbarui (bertahap), siap kirim gudang'];
        }
        return ['status' => false, 'message' => 'Gagal memperbarui data'];
    }


    //Unused
    private function recalcStatusBerantai($id_termin)
    {
        $rows = $this->db->query(
            "SELECT dt.termin_ke,
                SUM(GREATEST(dt.jml_brg_kontrak - dt.jml_terima,0)) AS sisa_total
         FROM tbl_detail_termin dt
         WHERE dt.id_termin = ?
         GROUP BY dt.termin_ke
         ORDER BY dt.termin_ke",
            [$id_termin]
        )->result();

        if (!$rows) return true;

        $this->db->update('tbl_termin', ['status' => '3'], ['id_termin' => $id_termin]);

        $aktifSet = false;
        $sisaAll  = 0;

        foreach ($rows as $r) {
            $sisa = (int)$r->sisa_total;
            $sisaAll += $sisa;

            if ($sisa === 0) {
                $this->db->update('tbl_termin', ['status' => '0'], [
                    'id_termin' => $id_termin, 'termin_ke' => $r->termin_ke
                ]);
            } else if (!$aktifSet) {
                $this->db->update('tbl_termin', ['status' => '1'], [
                    'id_termin' => $id_termin, 'termin_ke' => $r->termin_ke
                ]);
                $aktifSet = true;
            } // sisanya tetap 3
        }

        if ($sisaAll === 0) {
            $this->db->update('tbl_kontrak', ['st_kontrak' => '9'], ['id_termin' => $id_termin]);
        }

        return true;
    }

    //Unused
    private function normalizeSisaTermin($id_termin, $termin_ke = null)
    {
        if ($termin_ke === null) {
            $this->db->query(
                "UPDATE tbl_detail_termin
             SET sisa = GREATEST(jml_brg_kontrak - jml_terima, 0)
             WHERE id_termin = ?",
                [$id_termin]
            );
        } else {
            $this->db->query(
                "UPDATE tbl_detail_termin
             SET sisa = GREATEST(jml_brg_kontrak - jml_terima, 0)
             WHERE id_termin = ? AND termin_ke = ?",
                [$id_termin, $termin_ke]
            );
        }
    }

    // public function updateBarangMasuk($id_termin, $tgl_terima, $termin_ke, $kode_barang, $jumlah_masuk)
    // {
    //     // Ambil detail item
    //     $this->db->select('jml_terima, jml_brg_kontrak');
    //     $this->db->where('id_termin', $id_termin);
    //     $this->db->where('termin_ke', $termin_ke);
    //     $this->db->where('kode_barang', $kode_barang);
    //     $query = $this->db->get('tbl_detail_termin');

    //     if ($query->num_rows() == 0) {
    //         return ['status' => false, 'message' => 'Data tidak ditemukan'];
    //     }

    //     $row = $query->row();
    //     $jml_terima_lama = (int) $row->jml_terima;
    //     $jml_kontrak     = (int) $row->jml_brg_kontrak;
    //     $jumlah_masuk    = (int) $jumlah_masuk;

    //     $jml_terima_baru = $jml_terima_lama + $jumlah_masuk;

    //     // HAPUS aturan lama "termin tunggal harus penuh"
    //     if ($jml_terima_baru > $jml_kontrak) {
    //         return ['status' => false, 'message' => 'Jumlah masuk melebihi jumlah kontrak'];
    //     }

    //     $sisa_item = $jml_kontrak - $jml_terima_baru;

    //     // Update detail item
    //     $this->db->where('id_termin', $id_termin);
    //     $this->db->where('termin_ke', $termin_ke);
    //     $this->db->where('kode_barang', $kode_barang);
    //     $update = $this->db->update('tbl_detail_termin', [
    //         'jml_terima' => $jml_terima_baru,
    //         'sisa'       => $sisa_item,
    //         'tgl_terima' => $tgl_terima
    //     ]);

    //     $updateTerminSekarang   = true;
    //     $updateTerminBerikutnya = true;

    //     // Hitung jumlah termin pada kontrak ini
    //     $jumlahTermin = $this->db->where('id_termin', $id_termin)->count_all_results('tbl_termin');

    //     if ($jumlahTermin <= 1) {
    //         // ==== KHUSUS TERMIN TUNGGAL ====
    //         // Cek total sisa seluruh item pada termin ini (pakai perhitungan langsung, lebih aman)
    //         $sisaTermin = $this->db->query(
    //             "SELECT COALESCE(SUM(GREATEST(jml_brg_kontrak - jml_terima, 0)), 0) AS sisa_total
    //          FROM tbl_detail_termin
    //          WHERE id_termin = ? AND termin_ke = ?",
    //             [$id_termin, $termin_ke]
    //         )->row()->sisa_total;

    //         if ((int)$sisaTermin > 0) {
    //             // Parsial pada termin tunggal → status = 4
    //             $this->db->where('id_termin', $id_termin);
    //             $this->db->where('termin_ke', $termin_ke);
    //             $updateTerminSekarang = $this->db->update('tbl_termin', [
    //                 'status' => '4'
    //             ]);
    //             // Kontrak jangan ditutup; tidak ada perubahan termin berikutnya (memang tidak ada)
    //             // Tidak hapus apapun (biar bisa lanjut isi sisa di input berikutnya)
    //         } else {
    //             // Lunas pada termin tunggal → ikuti logika lama: tutup termin & kontrak
    //             $this->db->where('id_termin', $id_termin);
    //             $this->db->where('termin_ke', $termin_ke);
    //             $updateTerminSekarang = $this->db->update('tbl_termin', [
    //                 'status' => '0'
    //             ]);

    //             $this->db->where('id_termin', $id_termin);
    //             $this->db->update('tbl_kontrak', [
    //                 'st_kontrak' => '9'
    //             ]);

    //             // Ikuti pola lama (aman walau tidak ada termin di atasnya)
    //             $this->db->where('id_termin', $id_termin)
    //                 ->where('termin_ke >', $termin_ke)
    //                 ->delete('tbl_detail_termin');

    //             $this->db->where('id_termin', $id_termin)
    //                 ->where('termin_ke >', $termin_ke)
    //                 ->delete('tbl_termin');
    //         }
    //     } else {
    //         // ==== MULTI-TERMIN → PERTAHANKAN PROSES LAMA ====
    //         if ($sisa_item == 0) {
    //             // Item ini sudah penuh → set termin saat ini selesai (sesuai logika lama)
    //             $this->db->where('id_termin', $id_termin);
    //             $this->db->where('termin_ke', $termin_ke);
    //             $updateTerminSekarang = $this->db->update('tbl_termin', [
    //                 'status' => '0'
    //             ]);

    //             $this->db->where('id_termin', $id_termin);
    //             $this->db->update('tbl_kontrak', [
    //                 'st_kontrak' => '9'
    //             ]);

    //             $this->db->where('id_termin', $id_termin)
    //                 ->where('termin_ke >', $termin_ke)
    //                 ->delete('tbl_detail_termin');

    //             $this->db->where('id_termin', $id_termin)
    //                 ->where('termin_ke >', $termin_ke)
    //                 ->delete('tbl_termin');
    //         } else {
    //             // Item masih ada sisa → logika lama (tetap set termin sekarang 0 dan aktifkan berikutnya jika ada)
    //             $this->db->where('id_termin', $id_termin);
    //             $this->db->where('termin_ke', $termin_ke);
    //             $updateTerminSekarang = $this->db->update('tbl_termin', [
    //                 'status' => '0'
    //             ]);

    //             $this->db->where('id_termin', $id_termin);
    //             $this->db->where('termin_ke', $termin_ke + 1);
    //             $cekTerminBerikutnya = $this->db->get('tbl_termin');

    //             if ($cekTerminBerikutnya->num_rows() > 0) {
    //                 $this->db->where('id_termin', $id_termin);
    //                 $this->db->where('termin_ke', $termin_ke + 1);
    //                 $updateTerminBerikutnya = $this->db->update('tbl_termin', [
    //                     'status' => '1'
    //                 ]);
    //             } else {
    //                 $this->db->where('id_termin', $id_termin);
    //                 $this->db->update('tbl_kontrak', [
    //                     'st_kontrak' => '9'
    //                 ]);
    //             }
    //         }
    //     }

    //     if ($update && $updateTerminSekarang && $updateTerminBerikutnya) {
    //         return ['status' => true, 'message' => 'Data berhasil diperbarui'];
    //     } else {
    //         return ['status' => false, 'message' => 'Gagal memperbarui data'];
    //     }
    // }



    //Unused
    public function insertTransKontrakTermin($data)
    {
        $this->db->insert('tbl_trans_kontrak', $data);
        if ($this->db->affected_rows() > 0) {
            return true;
        } else {
            log_message('error', 'Gagal memproses data transaksi kontrak: ' . $this->db->last_query());
            return false;
        }
    }

    //Unused
    public function insertRetur($data)
    {
        $this->db->insert('tbl_adendum', $data);
        if ($this->db->affected_rows() > 0) {
            return true;
        } else {
            log_message('error', 'Gagal memproses data transaksi kontrak: ' . $this->db->last_query());
            return false;
        }
    }

    public function updateKontrakToPPK($dataRetur)
    {
        $this->db->where('id', $dataRetur['id_kontrak']);
        return $this->db->update('tbl_kontrak', [
            'st_kontrak' => '7',
            'is_adendum' => 'yes'
        ]);
    }

    public function updateStatusTerminRetur($id_termin, $termin_ke)
    {
        $this->db->where('id_termin', $id_termin);
        $this->db->where('termin_ke', $termin_ke);
        $this->db->update('tbl_termin', [
            'status' => '-1'
        ]);
    }

    public function simpanNoAdendum($no_adendum, $id_kontrak, $no_kontrak, $created_by)
    {
        $this->db->trans_strict(TRUE);
        $this->db->trans_start();

        $kontrak = $this->db->query(
            "SELECT * FROM tbl_kontrak WHERE id = ? LIMIT 1 FOR UPDATE",
            [$id_kontrak]
        )->row();

        // $dataDetailKontrak = $this->db->get_where('tbl_detail_kontrak', ['no_kontrak' => $no_kontrak])->result_array();

        // $detailKontrak = [];
        // foreach ($dataDetailKontrak as $item) {
        //     $detailKontrak[] = [
        //         'no_adendum'      => $no_adendum,
        //         'kode_barang'     => $item['kode_barang'],
        //         'jml_brg_adendum' => $item['jml_brg_kontrak'],
        //         'jml_brg_terima'  => $item['jml_brg_terima'],
        //         'harga'           => $item['harga']
        //     ];
        // }

        if (!$kontrak) {
            $this->db->trans_complete();
            return ['ok' => false, 'msg' => 'Data kontrak tidak ditemukan.'];
        }

        if (!empty($no_kontrak) && $kontrak->no_kontrak !== $no_kontrak) {
            $this->db->trans_complete();
            return ['ok' => false, 'msg' => 'No. kontrak tidak sesuai dengan data master.'];
        }

        $exists = $this->db->select('1')->from('tbl_adendum')
            ->where('no_adendum', $no_adendum)
            ->limit(1)->get()->num_rows();
        if ($exists > 0) {
            $this->db->trans_complete();
            return ['ok' => false, 'msg' => 'No. adendum sudah ada.'];
        }

        $this->db->where('id_kontrak', $id_kontrak)
            ->where('is_active', 'yes')
            ->update('tbl_adendum', [
                'is_active'  => 'no'
            ]);

        $this->db->insert('tbl_adendum', [
            'no_adendum' => $no_adendum,
            'id_kontrak' => $id_kontrak,
            'no_kontrak' => $kontrak->no_kontrak,
            'kode_anggaran' => $kontrak->kode_anggaran,
            'tgl_awal_adendum' => $kontrak->tgl_kontrak_awal,
            'tgl_akhir_adendum' => $kontrak->tgl_kontrak_akhir,
            'id_supplier' => $kontrak->id_supplier,
            'created_by' => $created_by,
            'status'     => '1',
            'is_active'  => 'yes',
        ]);

        // $this->db->insert_batch('tbl_detail_adendum', $detailKontrak);

        $this->db->where('id', $id_kontrak)->update('tbl_kontrak', [
            'no_kontrak' => $no_adendum,
            'id_termin' => null,
            'st_kontrak' => '1',
            'is_adendum' => 'yes'
        ]);

        $this->db->where('no_kontrak', $kontrak->no_kontrak)->update('tbl_detail_kontrak', ['no_kontrak' => $no_adendum]);
        $this->db->where('no_kontrak', $kontrak->no_kontrak)->delete('tbl_termin');
        $this->db->where('no_kontrak', $kontrak->no_kontrak)->delete('tbl_detail_termin');

        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            $err = $this->db->error();
            return ['ok' => false, 'msg' => 'Gagal simpan (DB): ' . ($err['message'] ?? 'unknown')];
        }

        return ['ok' => true];
    }


    public function simpanBarangMasuk($dataBarangMasuk, $id_termin, $termin_ke)
    {
        foreach ($dataBarangMasuk as $barang) {
            $kode_barang = $barang['kode_barang'];
            $jumlah_baru = $barang['jumlah_masuk'];

            // Ambil total jml_brg_kontrak untuk barang ini
            $this->db->select('jml_brg_kontrak');
            $this->db->from('tbl_detail_termin');
            $this->db->where('kode_barang', $kode_barang);
            $this->db->where('no_kontrak', $barang['no_kontrak']);
            $total_kontrak = $this->db->get()->row()->jml_brg_kontrak;

            // Hitung total yang sudah diterima sebelumnya
            $this->db->select_sum('jml_terima');
            $this->db->from('tbl_detail_termin');
            $this->db->where('kode_barang', $kode_barang);
            $this->db->where('no_kontrak', $barang['no_kontrak']);
            $this->db->where('termin_ke <', $termin_ke); // termin sebelumnya
            $total_terima_sebelumnya = $this->db->get()->row()->jml_terima ?? 0;

            $sisa_kontrak = $total_kontrak - $total_terima_sebelumnya;

            if ($jumlah_baru > $sisa_kontrak) {
                // Validasi gagal
                return ['status' => false, 'msg' => "Barang {$kode_barang} melebihi jumlah kontrak"];
            }

            // Update jml_terima dan sisa di termin sekarang
            $this->db->where('id_termin', $id_termin);
            $this->db->where('kode_barang', $kode_barang);
            $this->db->update('tbl_detail_termin', [
                'jml_terima' => $jumlah_baru,
                'sisa' => $total_kontrak - ($total_terima_sebelumnya + $jumlah_baru)
            ]);
        }

        return ['status' => true];
    }


    public function getDetailBarangKontrakAdd($no_faktur, $kode_barang)
    {
        $this->db->select('tbl_detail_kontrak.*, tbl_barang.nama_barang');
        $this->db->from('tbl_detail_kontrak');
        $this->db->join('tbl_barang', 'tbl_detail_kontrak.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->where('tbl_detail_kontrak.no_faktur', $no_faktur);
        $this->db->where('tbl_detail_kontrak.kode_barang', $kode_barang);
        return $this->db->get()->row_array();
    }

    public function insertDetailTermin($data)
    {
        return $this->db->insert('tbl_detail_termin', $data);
    }

    public function getTerminByFaktur($no_kontrak)
    {
        $count = $this->db
            ->where('no_kontrak', $no_kontrak)
            ->count_all_results('tbl_kontrak');

        $this->db->select('t.*');
        $this->db->from('tbl_termin t');
        $this->db->join('tbl_kontrak k', 'k.id_termin = t.id_termin');
        $this->db->where('k.no_kontrak', $no_kontrak);

        if ($count > 1) {
            $this->db->where('k.is_active', 'yes');
        }

        return $this->db->get()->result_array();
    }

    public function getTerminKe($id_termin)
    {
        $this->db->select('*');
        $this->db->from('tbl_termin');
        $this->db->where('id_termin', $id_termin);
        $this->db->where('status', '1');
        $query = $this->db->get();
        return $query->row_array();
    }

    public function getTerminKeRetur($id_termin)
    {
        $this->db->select('*');
        $this->db->from('tbl_termin');
        $this->db->where('id_termin', $id_termin);
        $this->db->where('status', '1');
        $query = $this->db->get();
        return $query->row_array();
    }

    public function getTerminKeReturGudang($id_termin)
    {
        $this->db->select('*');
        $this->db->from('tbl_termin');
        $this->db->where('id_termin', $id_termin);
        $this->db->where('status', '-1');
        $query = $this->db->get();
        return $query->row_array();
    }

    public function getSupplierById($id_supplier)
    {
        $this->db->select('*');
        $this->db->from('tbl_supplier');
        $this->db->where('id_supplier', $id_supplier);
        $query = $this->db->get();
        return $query->row_array();
    }
}
