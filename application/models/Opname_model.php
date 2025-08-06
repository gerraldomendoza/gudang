<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Opname_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_last_id()
    {
        $last_id = $this->db->select('RIGHT(id_opname, 8) as last_id')
            ->order_by('id_opname', 'DESC')
            ->limit(1)
            ->get('tbl_opname')
            ->row_array();

        return isset($last_id['last_id']) ? (int)$last_id['last_id'] : 0;
    }

    public function get_last_idUnit()
    {
        $last_id = $this->db->select('RIGHT(id_opname, 8) as last_id')
            ->order_by('id_opname', 'DESC')
            ->limit(1)
            ->get('tbl_opname_unit')
            ->row_array();

        return isset($last_id['last_id']) ? (int)$last_id['last_id'] : 0;
    }


    public function data_opname()
    {
        $this->db->select('`tbl_barang`.`kode_barang`
                            , `tbl_barang`.`nama_barang`
                            , `tbl_barang`.`kategori_barang`
                            , `tbl_barang`.`jenis_barang`
                            , `tbl_batch`.`id_batch`
                            , `tbl_batch`.`no_batch`
                            , `tbl_batch`.`stok_batch`
                            , `tbl_batch`.`tgl_pengadaan`
                            , `tbl_batch`.`harga`');
        $this->db->from('tbl_batch');
        $this->db->join('tbl_barang', 'tbl_batch.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->group_by(array('tbl_barang.kode_barang', 'tbl_batch.no_batch'));
        $this->db->order_by('`tbl_batch`.`tgl_pengadaan`', 'desc');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function data_opname_unit($id_user)
    {
        $this->db->select('
            tbl_barang_unit.kode_barang,
            tbl_barang.nama_barang,
            tbl_barang.satuan,
            tbl_barang.kategori_barang,
            tbl_barang.jenis_barang,
            tbl_barang_unit.tgl_masuk_unit,
            tbl_barang_unit.stok_unit,
            tbl_barang_unit.id_user,
            tbl_barang_unit.opname_at
        ');

        $this->db->from('tbl_barang');
        $this->db->join('tbl_barang_unit', 'tbl_barang.kode_barang = tbl_barang_unit.kode_barang', 'inner');
        $this->db->where('tbl_barang_unit.id_user', $id_user);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_opname_unit($id_unit)
    {
        $this->db->select('
            tb.kode_barang,
            tb.nama_barang,
            tb.satuan,
            tbu.stok_unit,
            latest_opname_unit.stok_fisik,
            latest_opname_unit.selisih,
            tbu.tgl_masuk_unit,
            tbu.id_unit,
            latest_opname_unit.id
        ');

        $this->db->from('tbl_barang_unit AS tbu');
        $this->db->join('tbl_barang AS tb', 'tbu.kode_barang = tb.kode_barang', 'left');
        $this->db->join('tbl_user AS tu', 'tbu.id_user = tu.id_user', 'left');
        $this->db->join('tbl_unit_name AS tun', 'tbu.id_unit = tun.id AND tu.id_unit = tun.id', 'left');

        $latest_opname_unit_subquery = "(
                SELECT
                    tou_inner.id,
                    tou_inner.kode_barang,
                    tou_inner.id_unit,
                    tou_inner.stok_fisik,
                    tou_inner.selisih,
                    tou_inner.tgl_opname
                FROM
                    tbl_opname_unit_pending AS tou_inner
                INNER JOIN (
                    SELECT
                        kode_barang,
                        id_unit,
                        MAX(tgl_opname) AS max_tgl_opname,
                        MAX(id) AS max_id_opname_unit_for_date
                    FROM
                        tbl_opname_unit_pending
                    WHERE status = '1'
                    GROUP BY
                        kode_barang,
                        id_unit
                ) AS latest_info
                ON tou_inner.kode_barang = latest_info.kode_barang
                AND tou_inner.id_unit = latest_info.id_unit
                AND tou_inner.tgl_opname = latest_info.max_tgl_opname
                AND tou_inner.id = latest_info.max_id_opname_unit_for_date
                WHERE tou_inner.status = '1'
            ) AS latest_opname_unit";

        $this->db->join($latest_opname_unit_subquery, 'latest_opname_unit.kode_barang = tbu.kode_barang AND latest_opname_unit.id_unit = tbu.id_unit', 'left');

        $this->db->where('tbu.stok_unit !=', 0);
        $this->db->where('tbu.id_unit', $id_unit);

        $query = $this->db->get();
        return $query->result();
    }

    public function get_last_batch()
    {
        $last_id = $this->db->select('RIGHT(no_batch, 4) as last_id')
            ->order_by('no_batch', 'DESC')
            ->limit(1)
            ->get('tbl_batch')
            ->row_array();

        return isset($last_id['last_id']) ? (int)$last_id['last_id'] : 0;
    }

    public function get_last_idPengadaan()
    {
        $last_id = $this->db->select('RIGHT(id_pengadaan, 4) as last_id')
            ->order_by('id_pengadaan', 'DESC')
            ->limit(1)
            ->get('tbl_pengadaan')
            ->row_array();

        return isset($last_id['last_id']) ? (int)$last_id['last_id'] : 0;
    }

    public function cari_barangDetail($kode_barang)
    {
        return $this->db
            ->select('satuan')
            ->from('tbl_barang')
            ->where('kode_barang', $kode_barang)
            ->where('active', 'Y')
            ->get()
            ->row();
    }

    public function insertDetailKontrakOpname($data)
    {
        return $this->db->insert('tbl_detail_kontrak', $data);
    }

    public function insertDataBatch($data)
    {
        $this->db->insert('tbl_batch', $data);
        return $this->db->insert_id();
    }

    public function insertPengadaanOpname($data)
    {
        return $this->db->insert('tbl_pengadaan', $data);
    }

    public function insertDetailPengadaanOpname($data)
    {
        return $this->db->insert('tbl_detail_pengadaan', $data);
    }

    public function cari_kontrakDetail($no_kontrak, $no_faktur)
    {
        $this->db->select('tbl_kontrak.no_kontrak, tbl_kontrak.no_faktur, tbl_kontrak.kode_anggaran, tbl_kontrak.tgl_kontrak_awal, tbl_kontrak.tgl_kontrak_akhir, tbl_supplier.nama_supplier, tbl_kontrak.st_kontrak');
        $this->db->from('tbl_kontrak');
        $this->db->join('tbl_supplier', 'tbl_supplier.id_supplier = tbl_kontrak.id_supplier', 'left');
        $this->db->where('tbl_kontrak.st_kontrak', '9');
        $this->db->where('tbl_kontrak.no_kontrak', $no_kontrak);
        $this->db->where('tbl_kontrak.no_faktur', $no_faktur);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function getDetailOpnameUnit($kode_barang, $id_unit)
    {
        $this->db->select('
            tbl_barang.kode_barang,
            tbl_barang.nama_barang,
            tbl_barang.satuan,
            tbl_barang_unit.stok_unit,
            tbl_opname_unit.stok_fisik,
            tbl_opname_unit.selisih,
            tbl_barang_unit.tgl_masuk_unit,
            tbl_barang_unit.id_unit,
            tbl_opname_unit.id_opname
        ');

        $this->db->from('tbl_barang_unit');
        $this->db->join('tbl_barang', 'tbl_barang_unit.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->join('tbl_opname_unit', 'tbl_opname_unit.kode_barang = tbl_barang_unit.kode_barang AND tbl_opname_unit.id_unit = tbl_barang_unit.id_unit', 'left');
        $this->db->join('tbl_user', 'tbl_barang_unit.id_user = tbl_user.id_user', 'left');
        $this->db->join('tbl_unit_name', 'tbl_barang_unit.id_unit = tbl_unit_name.id AND tbl_user.id_unit = tbl_unit_name.id', 'left');

        $this->db->where('tbl_barang_unit.stok_unit !=', 0);
        $this->db->where('tbl_barang_unit.id_unit', $id_unit);
        $this->db->where('tbl_barang.kode_barang', $kode_barang);

        $query = $this->db->get();
        return $query->row_array();
    }

    public function deleteBarangUnit($kode_barang, $id_unit)
    {
        $this->db->where('kode_barang', $kode_barang);
        $this->db->where('id_unit', $id_unit);
        return $this->db->delete('tbl_barang_unit');
    }

    public function deleteBarangOpnamePending($kode_barang, $id_batch)
    {
        $this->db->trans_start();

        $this->db->select('status');
        $this->db->from('tbl_opname_pending');
        $this->db->where('kode_barang', $kode_barang);
        $this->db->where('id_batch', $id_batch);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            $row = $query->row();
            if ($row->status == 2) {
                $this->db->trans_complete();
                return false; // Tidak bisa hapus jika status = 2 (bukan barang baru)
            }
        }

        $this->db->where('kode_barang', $kode_barang);
        $this->db->where('id_batch', $id_batch);
        $this->db->delete('tbl_opname_pending');

        $this->db->select('id_pengadaan, no_batch');
        $this->db->from('tbl_batch');
        $this->db->where('kode_barang', $kode_barang);
        $this->db->where('id_batch', $id_batch);
        $batch = $this->db->get()->row_array();

        if ($batch) {
            $id_pengadaan = $batch['id_pengadaan'];
            $no_batch = $batch['no_batch'];

            $this->db->where('id_pengadaan', $id_pengadaan);
            $this->db->where('kode_barang', $kode_barang);
            $this->db->where('no_batch', $no_batch);
            $this->db->delete('tbl_detail_pengadaan');

            $this->db->where('id_pengadaan', $id_pengadaan);
            $this->db->delete('tbl_pengadaan');
        }

        $this->db->where('kode_barang', $kode_barang);
        $this->db->where('id_batch', $id_batch);
        $this->db->delete('tbl_batch');

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return false; // Gagal, rollback otomatis
        } else {
            return true; // Berhasil
        }
    }


    public function data_after_opname()
    {
        $query = $this->db->get('tbl_opname');
        return $query->result_array();
    }

    public function get_idTrans()
    {
        $this->db->select_max('id_trans', 'id');
        $query = $this->db->get('tbl_trans_barang');
        return $query->row();
    }

    public function get_idTransUnit()
    {
        $this->db->select_max('id_trans', 'id');
        $query = $this->db->get('tbl_trans_unit');
        return $query->row();
    }

    public function getLapOpnameBySesi($id_ses_opname)
    {
        $this->db->select('
        tbl_opname.kode_barang,
        tbl_barang.nama_barang,
        tbl_barang.satuan,
        tbl_batch.no_batch,
        tbl_batch.tgl_pengadaan,
        tbl_opname.stok_batch AS stok_sistem,
        tbl_opname.stok_fisik,
        tbl_opname.selisih,
        tbl_user.nama_pegawai,
        tbl_ses_opname.id,
        tbl_opname.tgl_opname
    ');

        $this->db->from('tbl_batch');
        $this->db->join('tbl_barang', 'tbl_batch.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->join('tbl_opname', 'tbl_opname.kode_barang = tbl_batch.kode_barang AND tbl_opname.id_batch = tbl_batch.id_batch', 'right');
        $this->db->join('tbl_user', 'tbl_user.id_user = tbl_opname.id_user', 'left');
        $this->db->join('tbl_ses_opname', 'tbl_ses_opname.id = tbl_opname.id_ses_opname', 'left');
        $this->db->where('tbl_ses_opname.id', $id_ses_opname);

        return $this->db->get()->result();
    }

    public function getLapOpnameUnitBySesi($id_ses_opname)
    {
        $this->db->select('
            tbl_barang_unit.kode_barang,
            tbl_barang.nama_barang,
            tbl_barang.satuan,
            tbl_barang_unit.tgl_masuk_unit,
            tbl_opname_unit.stok_sistem,
            tbl_opname_unit.stok_fisik,
            tbl_opname_unit.selisih,
            tbl_user.nama_pegawai,
            tbl_unit_name.nama_unit,
            tbl_ses_opname.id,
            tbl_opname_unit.tgl_opname
        ');

        $this->db->from('tbl_barang_unit');

        $this->db->join('tbl_barang', 'tbl_barang_unit.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->join('tbl_opname_unit', 'tbl_opname_unit.kode_barang = tbl_barang_unit.kode_barang AND tbl_opname_unit.id_unit = tbl_barang_unit.id_unit', 'left');
        $this->db->join('tbl_ses_opname', 'tbl_ses_opname.id = tbl_opname_unit.id_ses_opname', 'left');
        $this->db->join('tbl_user', 'tbl_user.id_user = tbl_ses_opname.id_user', 'left');
        $this->db->join('tbl_unit_name', 'tbl_barang_unit.id_unit = tbl_unit_name.id AND tbl_user.id_unit = tbl_unit_name.id', 'left');

        $this->db->where('tbl_ses_opname.id', $id_ses_opname);

        return $this->db->get()->result();
    }

    public function simpanDataOpname($data)
    {
        $this->db->where('id_batch', $data['id_batch']);
        $this->db->where('DATE(tgl_opname)', date('Y-m-d'));
        $this->db->where('kode_barang', $data['kode_barang']);
        $cek = $this->db->get('tbl_opname')->row();

        $data_opname = [
            'id_opname'    => $data['id_opname'],
            'kode_barang'  => $data['kode_barang'],
            'id_batch'     => $data['id_batch'],
            'stok_batch'   => $data['stok_batch'],
            'stok_fisik'   => $data['stok_fisik'],
            'selisih'      => $data['selisih'],
            'id_ses_opname' => $data['id_ses_opname'],
            'tgl_opname'   => date('Y-m-d'),
            'id_user'      => $this->session->userdata('id_user')
        ];

        $this->db->trans_start();

        if ($cek) {
            $this->db->where('id_opname', $cek->id_opname);
            $this->db->update('tbl_opname', $data_opname);
        } else {
            $data_opname['id_opname'] = $data['id_opname'];
            $this->db->insert('tbl_opname', $data_opname);
        }


        $this->db->set('stok_batch', $data['stok_fisik']);
        $this->db->where('kode_barang', $data['kode_barang']);
        $this->db->where('id_batch', $data['id_batch']);
        $this->db->update('tbl_batch');


        $this->db->select_sum('stok_batch');
        $this->db->where('kode_barang', $data['kode_barang']);
        $total = $this->db->get('tbl_batch')->row()->stok_batch;

        $this->db->set(['stok_global' => $total]);
        $this->db->where('kode_barang', $data['kode_barang']);
        $this->db->update('tbl_barang');


        $selisih_masuk = 0;
        $selisih_keluar = 0;

        if ($data['stok_fisik'] > $data['stok_batch']) {
            $selisih_masuk = $data['stok_fisik'] - $data['stok_batch'];
        } elseif ($data['stok_fisik'] < $data['stok_batch']) {
            $selisih_keluar = $data['stok_batch'] - $data['stok_fisik'];
        }

        $last_id = $this->get_idTrans();
        if ($last_id) {
            $tahun = date('Y');
            $tahun_db = substr($last_id->id, 0, 4);
            $urutan = substr($last_id->id, 4);
            $new_id = ($tahun == $tahun_db) ? ($last_id->id + 1) : $tahun . '00000001';
        } else {
            $new_id = date('Y') . '00000001';
        }

        $trans_data = [
            'id_trans' => $new_id,
            'jenis_trans' => '3',
            'tgl_trans' => date('Y-m-d'),
            'no_batch' => $data['no_batch'],
            'kode_barang' => $data['kode_barang'],
            'stok_batch' => $data['stok_batch'],
            'jml_masuk' => $selisih_masuk,
            'jml_pengeluaran' => $selisih_keluar
        ];

        $this->db->insert('tbl_trans_barang', $trans_data);

        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    public function simpanDataOpnameUnit($data)
    {
        $this->db->where('id_unit', $data['id_unit']);
        $this->db->where('DATE(tgl_opname)', date('Y-m-d'));
        $this->db->where('kode_barang', $data['kode_barang']);
        $cek = $this->db->get('tbl_opname_unit')->row();

        $data_opname = [
            'id_opname'    => $data['id_opname'],
            'kode_barang'  => $data['kode_barang'],
            'id_unit'     => $data['id_unit'],
            'stok_sistem'   => $data['stok_unit'],
            'stok_fisik'   => $data['stok_fisik'],
            'selisih'      => $data['selisih'],
            'id_ses_opname' => $data['id_ses_opname'],
            'tgl_opname'   => date('Y-m-d')
        ];

        $this->db->trans_start();

        if ($cek) {
            $this->db->where('id_opname', $cek->id_opname);
            $this->db->update('tbl_opname_unit', $data_opname);
        } else {
            $data_opname['id_opname'] = $data['id_opname'];
            $this->db->insert('tbl_opname_unit', $data_opname);
        }


        $this->db->set('stok_unit', $data['stok_fisik']);
        $this->db->where('kode_barang', $data['kode_barang']);
        $this->db->where('id_unit', $data['id_unit']);
        $this->db->update('tbl_barang_unit');

        $selisih_masuk = 0;
        $selisih_keluar = 0;

        if ($data['stok_fisik'] > $data['stok_unit']) {
            $selisih_masuk = $data['stok_fisik'] - $data['stok_unit'];
        } elseif ($data['stok_fisik'] < $data['stok_unit']) {
            $selisih_keluar = $data['stok_unit'] - $data['stok_fisik'];
        }

        $last_id = $this->get_idTransUnit();
        if ($last_id) {
            $tahun = date('Y');
            $tahun_db = substr($last_id->id, 0, 4);
            $urutan = substr($last_id->id, 4);
            $new_id = ($tahun == $tahun_db) ? ($last_id->id + 1) : $tahun . '00000001';
        } else {
            $new_id = date('Y') . '00000001';
        }

        $trans_data = [
            'id_trans' => $new_id,
            'jenis_trans' => '3',
            'id_opname' => $data['id_opname'],
            'tgl_trans' => date('Y-m-d'),
            'id_unit' => $data['id_unit'],
            'id_user' => $this->session->userdata('id_user'),
            'kode_barang' => $data['kode_barang'],
            'stok_awal' => $data['stok_unit'],
            'jml_masuk' => $selisih_masuk,
            'jml_pengeluaran' => $selisih_keluar
        ];

        $this->db->insert('tbl_trans_unit', $trans_data);

        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    public function get_data_permintaan_unit($jenis_barang, $id_user)
    {
        $this->db->select('
        tbl_detail_permintaan.id,
        tbl_detail_permintaan.kode_barang,
        tbl_barang.nama_barang,
        tbl_barang.jenis_barang,
        tbl_detail_permintaan.jumlah_permintaan,
        tbl_detail_permintaan.jumlah_disetujui,
        tbl_user.id_user,
        tbl_user.unit_asal,
        tbl_detail_permintaan.stat_opname,
        tbl_detail_permintaan.stat_opname_unit,
        tbl_detail_permintaan.stok_unit_real,
        tbl_barang_unit.stok_unit,
        tbl_barang_unit.tgl_masuk_unit,
        tbl_barang_unit.opname_at
        ');

        $this->db->from('tbl_barang');
        $this->db->join('tbl_detail_permintaan', 'tbl_barang.kode_barang = tbl_detail_permintaan.kode_barang', 'left');
        $this->db->join('tbl_user', 'tbl_user.id_user = tbl_detail_permintaan.id_user', 'inner');
        $this->db->join('tbl_barang_unit', 'tbl_barang_unit.kode_barang = tbl_detail_permintaan.kode_barang AND AND tbl_barang_unit.id_user = tbl_detail_permintaan.id_user', 'inner');
        $this->db->where('tbl_barang.jenis_barang', $jenis_barang);
        $this->db->where('tbl_barang_unit.opname_at', null);
        $this->db->where('tbl_user.id_user', $id_user);
        $this->db->group_by(array('tbl_detail_permintaan.id'));
        $this->db->order_by('tbl_barang_unit.tgl_masuk_unit', 'desc');

        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_data_permintaan_unit_belum($jenis_barang, $id_user)
    {
        $this->db->select('
            tbl_detail_permintaan.id,
            tbl_detail_permintaan.kode_barang, 
            tbl_barang.nama_barang, 
            tbl_barang.jenis_barang, 
            tbl_detail_permintaan.jumlah_permintaan, 
            tbl_detail_permintaan.jumlah_disetujui, 
            tbl_user.id_user, 
            tbl_user.unit_asal, 
            tbl_detail_permintaan.opname_at, 
            tbl_detail_permintaan.stat_opname
        ');
        $this->db->from('tbl_detail_permintaan');
        $this->db->join('tbl_user', 'tbl_detail_permintaan.id_user = tbl_user.id_user', 'left');
        $this->db->join('tbl_barang', 'tbl_detail_permintaan.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->where('tbl_barang.jenis_barang', $jenis_barang);
        $this->db->where('tbl_user.id_user', $id_user);
        $this->db->where('tbl_detail_permintaan.stat_opname = 1');
        $query = $this->db->get();

        return $query->result_array();
    }

    public function get_data_permintaan_unit_sudah($jenis_barang, $id_user)
    {
        $this->db->select('
            tbl_detail_permintaan.id,
            tbl_detail_permintaan.kode_barang, 
            tbl_barang.nama_barang, 
            tbl_barang.jenis_barang, 
            tbl_detail_permintaan.jumlah_permintaan, 
            tbl_detail_permintaan.jumlah_disetujui, 
            tbl_user.id_user, 
            tbl_user.unit_asal, 
            tbl_detail_permintaan.opname_at, 
            tbl_detail_permintaan.stat_opname
        ');
        $this->db->from('tbl_detail_permintaan');
        $this->db->join('tbl_user', 'tbl_detail_permintaan.id_user = tbl_user.id_user', 'left');
        $this->db->join('tbl_barang', 'tbl_detail_permintaan.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->where('tbl_barang.jenis_barang', $jenis_barang);
        $this->db->where('tbl_user.id_user', $id_user);
        $this->db->where('tbl_detail_permintaan.stat_opname = 2');
        $query = $this->db->get();

        return $query->result_array();
    }

    public function get_data_opname($kode_barang, $id_batch)
    {
        $this->db->select('tbl_barang.kode_barang, tbl_barang.nama_barang, tbl_batch.id_batch, tbl_batch.stok_batch, tbl_opname.sel_krg, tbl_opname.sel_tbh, tbl_batch.no_batch');
        $this->db->from('tbl_batch');
        $this->db->join('tbl_barang', 'tbl_batch.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->join('tbl_opname', 'tbl_opname.id_batch = tbl_batch.id_batch', 'left');
        $this->db->where('tbl_barang.kode_barang', $kode_barang);
        $this->db->where('tbl_batch.id_batch', $id_batch);
        $this->db->group_by(array('tbl_barang.kode_barang', 'tbl_batch.no_batch'));

        $query = $this->db->get();
        return $query->result();
    }

    public function getBarangByJenis($jenis_barang)
    {
        $this->db->select('tbl_barang.kode_barang, tbl_barang.nama_barang, tbl_barang.kategori_barang, tbl_barang.jenis_barang, tbl_batch.id_batch, tbl_batch.no_batch, tbl_batch.stok_batch, tbl_batch.tgl_pengadaan, tbl_batch.harga, tbl_opname.tgl_opname, tbl_opname.selisih');
        $this->db->from('tbl_barang');
        $this->db->join('tbl_batch', 'tbl_barang.kode_barang = tbl_batch.kode_barang', 'left');
        $this->db->join('tbl_opname', 'tbl_opname.id_batch = tbl_batch.id_batch', 'left');
        $this->db->where('tbl_barang.jenis_barang', $jenis_barang);
        return $this->db->get()->result_array();
    }

    public function getBarangByJenisAndMonth($jenis_barang)
    {
        $current_month = date('Y-m');

        $this->db->select('tbl_barang.kode_barang, tbl_barang.nama_barang, 
        tbl_barang.kategori_barang, tbl_barang.jenis_barang, 
        tbl_batch.id_batch, tbl_batch.no_batch, tbl_batch.stok_batch, 
        tbl_batch.tgl_pengadaan, tbl_batch.harga, tbl_opname.tgl_opname,
        tbl_opname.selisih');
        $this->db->from('tbl_barang');
        $this->db->join('tbl_batch', 'tbl_barang.kode_barang = tbl_batch.kode_barang', 'left');
        $this->db->join('tbl_opname', 'tbl_opname.id_batch = tbl_batch.id_batch', 'left');
        $this->db->where("MONTH(tbl_opname.tgl_opname) = MONTH('$current_month')");
        $this->db->where("YEAR(tbl_opname.tgl_opname) = YEAR('$current_month')");
        $this->db->where('tbl_barang.jenis_barang', $jenis_barang);
        // $query_str = $this->db->last_query();
        // echo '<pre>' . htmlspecialchars($query_str) . '</pre>';
        return $this->db->get()->result_array();
    }

    public function getSesiOpname($id_unit, $modeGudang)
    {
        $this->db->select('tbl_ses_opname.id, tbl_user.nama_pegawai, tbl_ses_opname.tgl_aktif, tbl_ses_opname.tgl_selesai, tbl_ses_opname.status');
        $this->db->from('tbl_ses_opname');
        $this->db->join('tbl_user', 'tbl_user.id_user = tbl_ses_opname.id_user');
        $this->db->where('tbl_ses_opname.mode', $modeGudang);
        $this->db->where('tbl_ses_opname.id_unit', $id_unit);
        $this->db->order_by('tbl_ses_opname.tgl_aktif', 'DESC');

        $query = $this->db->get();
        return $query->result();
    }

    public function getSesiOpnameCetak($id_unit, $modeGudang)
    {
        $this->db->select('tbl_ses_opname.id, tbl_user.nama_pegawai, tbl_ses_opname.tgl_aktif, tbl_ses_opname.tgl_selesai, tbl_ses_opname.status');
        $this->db->from('tbl_ses_opname');
        $this->db->join('tbl_user', 'tbl_user.id_user = tbl_ses_opname.id_user', 'left');
        $this->db->where('tbl_ses_opname.mode', $modeGudang);
        $this->db->where('tbl_ses_opname.id_unit', $id_unit);
        $this->db->order_by('tbl_ses_opname.tgl_aktif', 'DESC');
        $query = $this->db->get();
        return $query->row_array();
    }

    public function cekSesiDalamRentang($id_unit, $modeGudang, $tgl_awal, $tgl_akhir)
    {
        $this->db->select('*');
        $this->db->from('tbl_ses_opname');
        $this->db->where('id_unit', $id_unit);
        $this->db->where('mode', $modeGudang);
        $this->db->where('tgl_aktif <=', $tgl_akhir);
        $this->db->where('tgl_selesai >=', $tgl_awal);
        $this->db->order_by('tgl_aktif', 'DESC');
        return $this->db->get()->row_array();
    }


    public function getSesiOpnameUnit($id_unit, $modeUnit)
    {
        $this->db->select('tbl_ses_opname.id, tbl_user.nama_pegawai, tbl_ses_opname.tgl_aktif, tbl_ses_opname.tgl_selesai, tbl_ses_opname.status');
        $this->db->from('tbl_ses_opname');
        $this->db->join('tbl_user', 'tbl_user.id_user = tbl_ses_opname.id_user');
        $this->db->where('tbl_ses_opname.mode', $modeUnit);
        $this->db->where('tbl_ses_opname.id_unit', $id_unit);
        $this->db->order_by('tbl_ses_opname.tgl_aktif', 'DESC');

        $query = $this->db->get();
        return $query->result();
    }

    public function getDetailSesiOpname($id_sesi)
    {
        $this->db->select('
        tbl_barang.kode_barang,
        tbl_barang.nama_barang,
        tbl_barang.satuan,
        tbl_batch.no_batch,
        tbl_opname.stok_batch AS stok_sistem,
        tbl_opname.stok_fisik,
        tbl_opname.selisih
    ');
        $this->db->from('tbl_batch');
        $this->db->join('tbl_barang', 'tbl_batch.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->join('tbl_opname', 'tbl_opname.kode_barang = tbl_batch.kode_barang AND tbl_opname.id_batch = tbl_batch.id_batch', 'left');
        $this->db->join('tbl_ses_opname', 'tbl_ses_opname.id = tbl_opname.id_ses_opname', 'left');
        $this->db->where('tbl_ses_opname.id', $id_sesi);
        return $this->db->get()->result_array();
    }

    public function getDetailSesiOpnameUnit($id_sesi)
    {
        $this->db->select('
        tbl_barang.kode_barang,
        tbl_barang.nama_barang,
        tbl_barang.satuan,
        tbl_barang_unit.id_unit,
        tbl_opname_unit.stok_sistem,
        tbl_opname_unit.stok_fisik,
        tbl_opname_unit.selisih
    ');
        $this->db->from('tbl_barang_unit');
        $this->db->join('tbl_barang', 'tbl_barang_unit.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->join('tbl_opname_unit', 'tbl_opname_unit.id_unit = tbl_barang_unit.id_unit AND tbl_opname_unit.kode_barang = tbl_barang_unit.kode_barang', 'left');
        $this->db->join('tbl_ses_opname', 'tbl_ses_opname.id = tbl_opname_unit.id_ses_opname', 'left');
        $this->db->where('tbl_ses_opname.id', $id_sesi);
        return $this->db->get()->result_array();
    }

    public function generateNewId()
    {
        $year = date('Y');

        $this->db->select('MAX(id_opname) AS max_id');
        $this->db->like('id_opname', $year, 'after');
        $query = $this->db->get('tbl_opname');

        $row = $query->row();
        $last_id = $row && $row->max_id ? (int)substr($row->max_id, 4) : 0;

        $next_id_number = $last_id + 1;
        $id_opname = $year . str_pad($next_id_number, 8, '0', STR_PAD_LEFT);

        return $id_opname;
    }

    public function generateNewIdUnit()
    {
        $year = date('Y');

        $this->db->select('MAX(id_opname) AS max_id');
        $this->db->like('id_opname', $year, 'after');
        $query = $this->db->get('tbl_opname_unit');

        $row = $query->row();
        $last_id = $row && $row->max_id ? (int)substr($row->max_id, 4) : 0;

        $next_id_number = $last_id + 1;
        $id_opname = $year . str_pad($next_id_number, 8, '0', STR_PAD_LEFT);

        return $id_opname;
    }

    public function generateNewIdOpnamePending()
    {
        $year = date('Y');

        $this->db->select('MAX(id) AS max_id');
        $this->db->like('id', $year, 'after');
        $query = $this->db->get('tbl_opname_pending');

        $row = $query->row();
        $last_id = $row && $row->max_id ? (int)substr($row->max_id, 4) : 0;

        $next_id_number = $last_id + 1;
        $id_opname = $year . str_pad($next_id_number, 8, '0', STR_PAD_LEFT);

        return $id_opname;
    }

    public function generateNewIdOpnameUnitPending()
    {
        $year = date('Y');

        $this->db->select('MAX(id) AS max_id');
        $this->db->like('id', $year, 'after');
        $query = $this->db->get('tbl_opname_unit_pending');

        $row = $query->row();
        $last_id = $row && $row->max_id ? (int)substr($row->max_id, 4) : 0;

        $next_id_number = $last_id + 1;
        $id_opname = $year . str_pad($next_id_number, 8, '0', STR_PAD_LEFT);

        return $id_opname;
    }

    public function getDataOpnameBarang()
    {

        $this->db->select('
            tb.kode_barang,
            tb.nama_barang,
            tb.satuan,
            tbl_batch.stok_batch,
            tbl_batch.no_batch,
            latest_opname.stok_fisik,
            latest_opname.selisih,
            tbl_batch.no_batch,
            tbl_batch.id_batch,
            tbl_pengadaan.tgl_pengadaan,
            tbl_detail_pengadaan.no_kontrak,
            tbl_detail_pengadaan.harga,
            latest_opname.tgl_opname
        ');

        $this->db->from('tbl_barang AS tb');
        $this->db->join('tbl_batch', 'tbl_batch.kode_barang = tb.kode_barang', 'left');
        $this->db->join('tbl_detail_pengadaan', 'tbl_detail_pengadaan.kode_barang = tbl_batch.kode_barang AND tbl_detail_pengadaan.no_batch = tbl_batch.no_batch', 'left');
        $this->db->join('tbl_pengadaan', 'tbl_detail_pengadaan.id_pengadaan = tbl_pengadaan.id_pengadaan', 'left');

        $latest_opname_subquery = "(
               SELECT
                    to_inner.id_batch,
                    to_inner.stok_fisik,
                    to_inner.selisih,
                    to_inner.tgl_opname
                FROM
                    tbl_opname_pending AS to_inner
                INNER JOIN (
                    SELECT
                        id_batch,
                        MAX(tgl_opname) AS max_tgl_opname,
                        MAX(id) AS max_id_opname_for_date
                    FROM
                        tbl_opname_pending
                    WHERE status = '1'  
                    GROUP BY id_batch
                ) AS latest_info
                    ON to_inner.id_batch = latest_info.id_batch
                    AND to_inner.tgl_opname = latest_info.max_tgl_opname
                    AND to_inner.id = latest_info.max_id_opname_for_date
                WHERE to_inner.status = '1'
            ) AS latest_opname";
        $this->db->join($latest_opname_subquery, 'latest_opname.id_batch = tbl_batch.id_batch', 'left');

        $this->db->where('tb.stok_global !=', 0);
        $this->db->where('tbl_batch.stok_batch !=', 0);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function cekSesiAktifHariIni($id_unit, $mode)
    {
        $this->db->from('tbl_ses_opname');
        $this->db->where('mode', $mode);
        $this->db->where('id_unit', $id_unit);
        $this->db->where('status', 'yes');
        return $this->db->get()->row();
    }
    public function cekSesiAktifHariIniGudang($mode)
    {
        $this->db->from('tbl_ses_opname');
        $this->db->where('mode', $mode);
        $this->db->where('status', 'yes');
        return $this->db->get()->row();
    }

    public function cekSesiAktifHariIniDetail($id_unit, $mode)
    {
        $this->db->select('id, id_user, tgl_aktif, status');
        $this->db->from('tbl_ses_opname');
        $this->db->where('id_unit', $id_unit);
        $this->db->where('status', 'yes');
        $this->db->where('mode', $mode);
        return $this->db->get()->result();
    }

    public function cekSesiAktifHariIniDetails($id_unit, $mode)
    {
        $this->db->select('id, id_user, tgl_aktif, status');
        $this->db->from('tbl_ses_opname');
        $this->db->where('id_unit', $id_unit);
        $this->db->where('status', 'yes');
        $this->db->where('mode', $mode);
        $this->db->limit(1);
        return $this->db->get()->row_array();
    }


    public function cekSesiAktifHariIniDetailUnit($id_unit, $mode)
    {
        $this->db->select('id, id_user, tgl_aktif, status');
        $this->db->from('tbl_ses_opname');
        $this->db->where('status', 'yes');
        $this->db->where('id_unit', $id_unit);
        $this->db->where('mode', $mode);
        return $this->db->get()->result();
    }

    public function insertSesiOpname($data)
    {
        return $this->db->insert('tbl_ses_opname', $data);
    }

    public function updateSelesaiOpname($data)
    {
        $this->db->set('status', $data['status']);
        $this->db->set('tgl_selesai', date('Y-m-d H:i:s'));
        $this->db->where('id_unit', $data['id_unit']);
        $this->db->where('status', 'yes');
        return $this->db->update('tbl_ses_opname');
    }

    public function updateSelesaiOpnames($id_session, $status)
    {
        $this->db->set('status', $status);
        $this->db->set('tgl_selesai', date('Y-m-d H:i:s'));
        $this->db->where('id', $id_session);
        $this->db->where('status', 'yes');
        return $this->db->update('tbl_ses_opname');
    }

    public function getDetailOpname($kode_barang, $id_batch)
    {
        $this->db->select('
        tbl_barang.kode_barang,
        tbl_barang.nama_barang,
        tbl_barang.satuan,
        tbl_batch.stok_batch,
        tbl_opname.stok_fisik,
        tbl_opname.selisih,
        tbl_batch.id_batch,
        tbl_batch.no_batch,
        tbl_pengadaan.tgl_pengadaan,
        tbl_detail_pengadaan.no_kontrak,
        tbl_detail_pengadaan.harga
    ');

        $this->db->from('tbl_batch');

        $this->db->join('tbl_barang', 'tbl_batch.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->join('tbl_opname', 'tbl_opname.id_batch = tbl_batch.id_batch', 'left');
        $this->db->join(
            'tbl_detail_pengadaan',
            'tbl_detail_pengadaan.kode_barang = tbl_batch.kode_barang 
         AND tbl_detail_pengadaan.no_batch = tbl_batch.no_batch',
            'left'
        );
        $this->db->join('tbl_pengadaan', 'tbl_detail_pengadaan.id_pengadaan = tbl_pengadaan.id_pengadaan', 'left');

        $this->db->where('tbl_batch.stok_batch >', 0);
        $this->db->where('tbl_barang.kode_barang', $kode_barang);
        $this->db->where('tbl_batch.id_batch', $id_batch);

        $query = $this->db->get();
        return $query->row_array(); // karena hanya satu baris
    }

    public function getBarangWithNullOpname($jenis_barang)
    {
        $this->db->select('tbl_barang.kode_barang, tbl_barang.nama_barang, 
        tbl_barang.kategori_barang, tbl_barang.jenis_barang, 
        tbl_batch.id_batch, tbl_batch.no_batch, 
        tbl_batch.stok_batch, tbl_batch.tgl_pengadaan, 
        tbl_batch.harga, tbl_opname.tgl_opname, tbl_opname.selisih');
        $this->db->from('tbl_barang');
        $this->db->join('tbl_batch', 'tbl_barang.kode_barang = tbl_batch.kode_barang', 'left');
        $this->db->join('tbl_opname', 'tbl_opname.id_batch = tbl_batch.id_batch', 'left');
        $this->db->where('tbl_barang.jenis_barang', $jenis_barang);
        $this->db->where('tbl_opname.tgl_opname IS NULL');
        // $query_str = $this->db->last_query();
        // echo '<pre>' . htmlspecialchars($query_str) . '</pre>';
        return $this->db->get()->result_array();
    }

    public function getBarangByJenis1($jenis_barang)
    {
        $currentMonth = date('m');
        $currentYear = date('Y');

        $this->db->select('tbl_barang.kode_barang, tbl_barang.nama_barang, tbl_barang.kategori_barang, tbl_barang.jenis_barang, tbl_batch.id_batch, tbl_batch.no_batch, tbl_batch.stok_batch, tbl_batch.tgl_pengadaan, tbl_batch.harga, tbl_opname.tgl_opname, tbl_opname.selisih');
        $this->db->from('tbl_barang');
        $this->db->join('tbl_batch', 'tbl_barang.kode_barang = tbl_batch.kode_barang', 'left');
        $this->db->join('tbl_opname', 'tbl_opname.id_batch = tbl_batch.id_batch', 'left');
        $this->db->where('tbl_barang.jenis_barang', $jenis_barang);

        $this->db->group_start();
        $this->db->where('tbl_opname.tgl_opname IS NULL');
        $this->db->or_group_start();
        $this->db->where("MONTH(tbl_opname.tgl_opname) != $currentMonth");
        $this->db->or_where("YEAR(tbl_opname.tgl_opname) != $currentYear");
        $this->db->group_end();
        $this->db->group_end();
        return $this->db->get()->result_array();
    }

    public function cetakOpnameBarang1($tgl_opname)
    {
        $this->db->select('tbl_barang.kode_barang, tbl_barang.nama_barang, tbl_barang.satuan, tbl_batch.stok_batch, tbl_batch.harga, tbl_opname.tgl_opname');
        $this->db->from('tbl_batch');
        $this->db->join('tbl_barang', 'tbl_batch.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->where('tbl_opname.tgl_opname', $tgl_opname);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function cetakOpnameBarang($tgl_awal, $tgl_akhir, $id_ses_opname)
    {
        $this->db->select('tbl_batch.kode_barang, tbl_barang.nama_barang, tbl_barang.satuan, tbl_batch.harga, tbl_opname.stok_batch, tbl_opname.stok_fisik, tbl_opname.selisih, tbl_barang.stok_global, tbl_opname.tgl_opname');
        $this->db->from('tbl_opname');
        $this->db->join('tbl_barang', 'tbl_barang.kode_barang = tbl_opname.kode_barang', 'left');
        $this->db->join('tbl_batch', 'tbl_batch.id_batch = tbl_opname.id_batch', 'left');
        $this->db->where('tbl_opname.tgl_opname >=', $tgl_awal);
        $this->db->where('tbl_opname.tgl_opname <=', $tgl_akhir);
        $this->db->where('tbl_opname.id_ses_opname', $id_ses_opname);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function cetakOpnameBarangUnit($id_user, $tgl_awal, $tgl_akhir)
    {
        $this->db->select('
            tbl_barang_unit.kode_barang,
            tbl_barang.nama_barang,
            tbl_barang.satuan,
            tbl_barang.kategori_barang,
            tbl_barang.jenis_barang,
            tbl_barang_unit.tgl_masuk_unit,
            tbl_barang_unit.stok_unit,
            tbl_barang_unit.id_user,
            tbl_barang_unit.opname_at,
            tbl_user.unit_asal
        ');

        $this->db->from('tbl_barang');
        $this->db->join('tbl_barang_unit', 'tbl_barang.kode_barang = tbl_barang_unit.kode_barang', 'inner');
        $this->db->join('tbl_user', 'tbl_user.id_user = tbl_barang_unit.id_user', 'inner');
        $this->db->where('tbl_barang_unit.id_user', $id_user);
        $this->db->where('tbl_barang_unit.opname_at >=', $tgl_awal);
        $this->db->where('tbl_barang_unit.opname_at <=', $tgl_akhir);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function simpanStokOpname($prosesOpname)
    {
        $this->db->trans_start();

        $this->db->insert_batch('tbl_opname', $prosesOpname);
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }

    public function simpanSatuRecordOpname($data)
    {
        return $this->db->insert('tbl_opname', $data);
    }

    public function simpanSatuRecordOpnameUnit($data)
    {
        return $this->db->insert('tbl_opname_unit', $data);
    }

    public function simpanTransBarangOpname($data)
    {
        return $this->db->insert('tbl_trans_barang', $data);
    }

    public function simpanTransBarangOpnameUnit($data)
    {
        return $this->db->insert('tbl_trans_unit', $data);
    }

    public function generate_id_pengadaan()
    {
        $timestamp_part = substr(time(), 0, 5);
        $last_id = $this->get_last_idPengadaan();
        $next_id = $last_id + 1;
        return 'IPD' . $timestamp_part . str_pad($next_id, 5, '0', STR_PAD_LEFT);
    }

    public function getPendingStokUpdates($id_session, $id_user)
    {
        $this->db->where('id_session', $id_session);
        $this->db->where('id_user', $id_user);
        $this->db->where('status', 1); //1 undone
        $query = $this->db->get('tbl_opname_pending');
        return $query->result_array();
    }

    public function getPendingStokUnitUpdates($id_session, $id_unit)
    {
        $this->db->where('id_session', $id_session);
        $this->db->where('id_unit', $id_unit);
        $this->db->where('status', 1); //1 undone
        $query = $this->db->get('tbl_opname_unit_pending');
        return $query->result_array();
    }

    public function clearPendingStokUpdates($id_session, $id_user)
    {
        $this->db->where('id_session', $id_session);
        $this->db->where('id_user', $id_user);
        return $this->db->update('tbl_opname_pending', ['status' => '2']); //1 undone, 2 done
    }

    public function clearPendingStokUnitUpdates($id_session, $id_unit)
    {
        $this->db->where('id_session', $id_session);
        $this->db->where('id_unit', $id_unit);
        return $this->db->update('tbl_opname_unit_pending', ['status' => '2']); //1 undone, 2 done
    }

    public function addPendingStokUpdate($data, $id_session, $id_user)
    {
        $data_to_insert = [
            'id' => $this->generateNewIdOpnamePending(),
            'kode_barang' => $data['kode_barang'],
            'id_batch' => $data['id_batch'],
            'no_batch' => $data['no_batch'],
            'stok_sistem' => $data['stok_sistem'],
            'stok_fisik' => $data['stok_fisik'],
            'selisih' => $data['selisih'],
            'tgl_opname' => $data['tgl_opname'],
            'id_session' => $id_session,
            'id_user' => $id_user,
            'jenis_so' => $data['jenis_so'],
            'status'    => '1', // 1 for undone
        ];
        return $this->db->insert('tbl_opname_pending', $data_to_insert);
    }

    public function addPendingStokUnitUpdate($data, $id_session, $id_user)
    {
        $data_to_insert = [
            'id' => $this->generateNewIdOpnameUnitPending(),
            'id_unit' => $data['id_unit'],
            'kode_barang' => $data['kode_barang'],
            'stok_sistem' => $data['stok_sistem'],
            'stok_fisik' => $data['stok_fisik'],
            'selisih' => $data['selisih'],
            'tgl_opname' => $data['tgl_opname'],
            'id_session' => $id_session,
            'id_user' => $id_user,
            'jenis_so' => '2',
            'status'    => '1', // 1 for undone
        ];
        return $this->db->insert('tbl_opname_unit_pending', $data_to_insert);
    }

    public function updateStokOpnameUnit($prosesOpname)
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
}
