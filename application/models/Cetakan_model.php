<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cetakan_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_Cetak_Permintaan($id_permintaan, $id_user)
    {
        $this->db->select('
            tbl_detail_permintaan.kode_barang,
            tbl_barang.nama_barang,
            tbl_barang.satuan,
            tbl_detail_permintaan.jumlah_permintaan,
            tbl_detail_permintaan.status,
            tbl_detail_permintaan.tgl_permintaan,
            tbl_detail_permintaan.id_permintaan,
            tbl_detail_permintaan.id_user,
            tbl_user.unit_asal
            tbl_user.nama_pegawai
        ');
        $this->db->from('tbl_detail_permintaan');
        $this->db->join('tbl_barang', 'tbl_detail_permintaan.kode_barang = tbl_barang.kode_barang');
        $this->db->join('tbl_user', 'tbl_detail_permintaan.id_user = tbl_user.id_user');
        $this->db->where('tbl_detail_permintaan.id_permintaan', $id_permintaan);
        $this->db->where('tbl_detail_permintaan.id_user', $id_user);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function getKepalaUnit($id_unit)
    {
        $this->db->select('tbl_user.id_user
                    , tbl_user.username
                    , tbl_user.password
                    , tbl_user.level
                    , tbl_user.id_akses
                    , tbl_user.nip
                    , tbl_user.nama_pegawai
                    , tbl_user.id_unit
                    , tbl_user.unit_asal
                    , tbl_user.jabatan
                    , tbl_user.id_jabatan
                    , tbl_user.id_instalasi
                    , tbl_user.is_active
                    , tbl_instalasi.nama_instalasi,
                    tbl_unit_name.nama_unit');
        $this->db->from('tbl_user');
        $this->db->join('tbl_unit_name', 'tbl_user.id_unit = tbl_unit_name.id', 'left');
        $this->db->join('tbl_jabatan', 'tbl_user.id_jabatan = tbl_jabatan.id', 'left');
        $this->db->join('tbl_akses', 'tbl_user.id_akses = tbl_akses.id', 'left');
        $this->db->join('tbl_instalasi', 'tbl_user.id_instalasi = tbl_instalasi.id', 'left');
        $this->db->where('tbl_user.id_akses', '6');
        $this->db->where('tbl_user.is_active', 'yes');
        $this->db->where('tbl_user.id_unit', $id_unit);
        return $this->db->get()->row_array();
    }

    public function getNamaUnit($id_unit)
    {
        $this->db->select('nama_unit');
        $this->db->from('tbl_unit_name');
        $this->db->where('id', $id_unit);
        return $this->db->get()->row_array();
    }
    public function getidInstalasi($id_unit)
    {
        $this->db->select('instalasi');
        $this->db->from('tbl_unit_name');
        $this->db->where('id', $id_unit);
        return $this->db->get()->row_array();
    }

    public function getKepalaUnitbyInstalasi($id_instalasi)
    {
        $this->db->select('tbl_user.id_user
                    , tbl_user.username
                    , tbl_user.password
                    , tbl_user.level
                    , tbl_user.id_akses
                    , tbl_user.nip
                    , tbl_user.nama_pegawai
                    , tbl_user.id_unit
                    , tbl_user.unit_asal
                    , tbl_user.jabatan
                    , tbl_user.id_jabatan
                    , tbl_user.id_instalasi
                    , tbl_user.is_active
                    , tbl_instalasi.nama_instalasi');
        $this->db->from('tbl_user');
        $this->db->join('tbl_unit_name', 'tbl_user.id_unit = tbl_unit_name.id', 'left');
        $this->db->join('tbl_instalasi', 'tbl_unit_name.instalasi = tbl_instalasi.id', 'left');
        $this->db->join('tbl_jabatan', 'tbl_user.id_jabatan = tbl_jabatan.id', 'left');
        $this->db->join('tbl_akses', 'tbl_user.id_akses = tbl_akses.id', 'left');
        $this->db->where('tbl_user.id_akses', '6');
        $this->db->where('tbl_user.is_active', 'yes');
        $this->db->where('tbl_unit_name.instalasi', $id_instalasi);
        return $this->db->get()->row_array();
    }

    public function get_permintaan_by_id($id_permintaan, $id_unit)
    {
        $this->db->select('id_permintaan, tgl_permintaan, id_unit, id_user, stat_permintaan, alsn_tolak');
        $this->db->from('tbl_detail_permintaan');
        $this->db->where('id_permintaan', $id_permintaan);
        $this->db->where('id_unit', $id_unit);
        $this->db->order_by('tgl_permintaan', 'DESC');
        return $this->db->get()->row_array();
    }

    public function get_data_buktiPengeluaran($id_user, $status, $id_permintaan)
    {
        $this->db->select('
            tbl_barang.kode_barang,
            tbl_barang.nama_barang,
            tbl_barang.satuan,
            tbl_detail_permintaan.jumlah_permintaan,
            total_pengeluaran.total_jumlah_pengeluaran,
            tbl_user.id_user,
            tbl_detail_permintaan.tgl_permintaan,
            tbl_detail_permintaan.status
        ');
        $this->db->from('tbl_barang');
        $this->db->join('tbl_detail_permintaan', 'tbl_barang.kode_barang = tbl_detail_permintaan.kode_barang');
        $this->db->join('tbl_user', 'tbl_detail_permintaan.id_user = tbl_user.id_user');
        $this->db->join('(SELECT kode_barang, SUM(jumlah_pengeluaran) AS total_jumlah_pengeluaran FROM tbl_detail_pengeluaran GROUP BY kode_barang) AS total_pengeluaran', 'tbl_barang.kode_barang = total_pengeluaran.kode_barang', 'left');
        $this->db->where('tbl_user.id_user', $id_user);
        $this->db->where('tbl_detail_permintaan.status', $status);
        $this->db->where('tbl_detail_permintaan.id_permintaan', $id_permintaan);
        $this->db->group_by('tbl_barang.kode_barang, tbl_detail_permintaan.tgl_permintaan');

        $query = $this->db->get();
        return $query->result_array();
    }


    public function get_asisten_manajer()
    {
        $this->db->select('*');
        $this->db->from('tbl_user');
        $this->db->where('jabatan', 'Asisten Manajer');
        $query = $this->db->get();

        return $query->row();
    }

    public function cetakan_get_kontrak_by_faktur($no_faktur)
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
        $this->db->group_by('tbl_kontrak.no_faktur');

        $query = $this->db->get();
        return $query->row();
    }
}
