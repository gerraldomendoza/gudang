<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Retur_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    var $table = 'tbl_retur';
    var $column_order = ['tbl_retur.retur_id', 'tbl_retur.tgl_retur', 'tbl_unit_name.nama_unit'];
    var $column_search = ['tbl_retur.retur_id', 'tbl_retur.tgl_retur', 'tbl_unit_name.nama_unit'];
    var $order = ['tbl_retur.retur_id' => 'desc'];

    private function _get_datatables_query_retur()
    {
        $id_unit = $this->session->userdata('id_unit');
        $this->db->select('    
                            tbl_retur.retur_id
                            , tbl_retur.tgl_retur
                            , tbl_retur.id_unit
                            , tbl_unit_name.nama_unit
                            , tbl_retur.is_active
                            , tbl_retur.verif_at
                            , tbl_retur.status_retur
                            , tbl_user.nama_pegawai
                        ');
        $this->db->from($this->table);
        $this->db->join('tbl_detail_retur', 'tbl_retur.retur_id = tbl_detail_retur.retur_id', 'left');
        $this->db->join('tbl_unit_name', 'tbl_retur.id_unit = tbl_unit_name.id', 'left');
        $this->db->join('tbl_user', 'tbl_retur.created_by = tbl_user.id_user', 'left');
        $this->db->where('tbl_retur.id_unit', $id_unit);
        $this->db->where('tbl_retur.is_active', 'yes');
        $this->db->group_by('tbl_retur.retur_id');
        $this->db->order_by('tbl_retur.tgl_retur', 'DESC');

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

    public function getReturDatatable()
    {
        $id_unit = $this->session->userdata('id_unit');
        $this->_get_datatables_query_retur();
        $this->db->where('tbl_retur.id_unit', $id_unit);
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        return $this->db->get()->result();
    }

    public function countAllRetur()
    {
        $id_unit = $this->session->userdata('id_unit');
        $this->db->from('tbl_retur');
        $this->db->where('tbl_retur.id_unit', $id_unit);
        return $this->db->count_all_results();
    }

    public function countFilteredRetur()
    {
        $id_unit = $this->session->userdata('id_unit');
        $this->_get_datatables_query_retur();
        $this->db->where('tbl_retur.id_unit', $id_unit);
        return $this->db->get()->num_rows();
    }


    private function _get_datatables_query_returINAP($id_instalasi)
    {
        $id_unit = $this->session->userdata('id_unit');
        $this->db->select('    
                            tbl_retur.retur_id
                            , tbl_retur.tgl_retur
                            , tbl_retur.id_unit
                            , tbl_unit_name.nama_unit
                            , tbl_retur.is_active
                            , tbl_retur.verif_at
                            , tbl_retur.status_retur
                            , tbl_user.nama_pegawai
                        ');
        $this->db->from($this->table);
        $this->db->join('tbl_detail_retur', 'tbl_retur.retur_id = tbl_detail_retur.retur_id', 'left');
        $this->db->join('tbl_unit_name', 'tbl_retur.id_unit = tbl_unit_name.id', 'left');
        $this->db->join('tbl_user', 'tbl_retur.created_by = tbl_user.id_user', 'left');
        if ($id_instalasi == 1) {
            $this->db->where('tbl_unit_name.instalasi', $id_instalasi);
        } else {
            $id_unit = $this->session->userdata('id_unit');
            $this->db->where('tbl_detail_retur.id_unit', $id_unit);
        }
        $this->db->where('tbl_retur.is_active', 'yes');
        $this->db->group_by('tbl_retur.retur_id');
        $this->db->order_by('tbl_retur.tgl_retur', 'DESC');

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

    public function getReturDatatableINAP($id_instalasi)
    {
        $this->_get_datatables_query_returINAP($id_instalasi);
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        return $this->db->get()->result();
    }

    public function countAllReturINAP($id_instalasi)
    {
        $this->_get_datatables_query_returINAP($id_instalasi);
        return $this->db->count_all_results();
    }

    public function countFilteredReturINAP($id_instalasi)
    {
        $this->_get_datatables_query_returINAP($id_instalasi);
        return $this->db->get()->num_rows();
    }


    public function getIdInstalasi($id_unit)
    {
        $this->db->select('tbl_unit_name.*, tbl_instalasi.nama_instalasi');
        $this->db->from('tbl_unit_name');
        $this->db->join('tbl_instalasi', 'tbl_instalasi.id = tbl_unit_name.instalasi', 'left');
        $this->db->where('tbl_unit_name.id', $id_unit);
        $query = $this->db->get();
        return $query->row_array();
    }


    private function _get_datatables_query_returGudang()
    {
        $this->db->select('    
                            tbl_retur.retur_id
                            , tbl_retur.tgl_retur
                            , tbl_unit_name.nama_unit
                            , tbl_retur.is_active
                            , tbl_retur.is_active
                            , tbl_retur.verif_at
                            , tbl_retur.status_retur
                            , tbl_user.nama_pegawai
                        ');
        $this->db->from($this->table);
        $this->db->join('tbl_detail_retur', 'tbl_retur.retur_id = tbl_detail_retur.retur_id', 'left');
        $this->db->join('tbl_unit_name', 'tbl_retur.id_unit = tbl_unit_name.id', 'left');
        $this->db->join('tbl_user', 'tbl_retur.created_by = tbl_user.id_user', 'left');
        $this->db->where('tbl_retur.is_active', 'yes');
        $this->db->where('tbl_retur.status_retur', 1);
        $this->db->group_by('tbl_retur.retur_id');
        $this->db->order_by('tbl_retur.tgl_retur', 'DESC');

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

    public function getReturDatatableGudang()
    {
        $this->_get_datatables_query_returGudang();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        return $this->db->get()->result();
    }

    public function countAllReturGudang()
    {
        $this->db->from('tbl_retur');
        return $this->db->count_all_results();
    }

    public function countFilteredReturGudang()
    {
        $this->_get_datatables_query_retur();
        return $this->db->get()->num_rows();
    }


    private function _get_datatables_query_returGudangRiwayat()
    {
        $this->db->select('    
                            tbl_retur.retur_id
                            , tbl_retur.tgl_retur
                            , tbl_unit_name.nama_unit
                            , tbl_retur.is_active
                            , tbl_retur.is_active
                            , tbl_retur.verif_at
                            , tbl_retur.status_retur
                            , tbl_user.nama_pegawai
                            , tbl_retur.id_unit
                        ');
        $this->db->from($this->table);
        $this->db->join('tbl_detail_retur', 'tbl_retur.retur_id = tbl_detail_retur.retur_id', 'left');
        $this->db->join('tbl_unit_name', 'tbl_retur.id_unit = tbl_unit_name.id', 'left');
        $this->db->join('tbl_user', 'tbl_retur.created_by = tbl_user.id_user', 'left');
        $this->db->where('tbl_retur.is_active', 'yes');
        $this->db->where('tbl_retur.status_retur', 2);
        $this->db->group_by('tbl_retur.retur_id');
        $this->db->order_by('tbl_retur.tgl_retur', 'DESC');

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

    public function getReturDatatableGudangRiwayat()
    {
        $this->_get_datatables_query_returGudangRiwayat();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        return $this->db->get()->result();
    }

    public function countAllReturGudangRiwayat()
    {
        $this->db->from('tbl_retur');
        return $this->db->count_all_results();
    }

    public function countFilteredReturGudangRiwayat()
    {
        $this->_get_datatables_query_returGudangRiwayat();
        return $this->db->get()->num_rows();
    }

    public function getDetailReturForVerif($retur_id)
    {
        $sql = "
            SELECT d.id, d.retur_id, d.kode_barang, b.nama_barang, d.no_batch, d.jml_retur,
                   COALESCE(su.stok_unit,0) AS stok_unit
            FROM tbl_detail_retur d
            JOIN tbl_retur r ON r.retur_id = d.retur_id
            LEFT JOIN tbl_barang b ON b.kode_barang = d.kode_barang
            LEFT JOIN (
                SELECT id_unit, kode_barang, SUM(stok_unit) AS stok_unit
                FROM tbl_barang_unit
                GROUP BY id_unit, kode_barang
            ) su ON su.id_unit = r.id_unit AND su.kode_barang = d.kode_barang
            WHERE d.retur_id = ?
            ORDER BY d.id ASC
        ";
        return $this->db->query($sql, [$retur_id])->result_array();
    }

    private function derive_unit_for_retur($retur_id)
    {
        $hdr = $this->db->select('id_unit')->get_where('tbl_retur', ['retur_id' => $retur_id])->row_array();
        $id_unit = (int)($hdr['id_unit'] ?? 0);
        if ($id_unit > 0) return $id_unit;

        // fallback: pilih id_unit dengan total stok terbesar untuk barang di retur ini
        $sql = "
            SELECT bu.id_unit, SUM(bu.stok_unit) AS total_stok
            FROM tbl_detail_retur d
            JOIN tbl_barang_unit bu ON TRIM(bu.kode_barang) = TRIM(d.kode_barang)
            WHERE d.retur_id = ?
            GROUP BY bu.id_unit
            ORDER BY total_stok DESC
            LIMIT 1
        ";
        $row = $this->db->query($sql, [$retur_id])->row_array();
        return (int)($row['id_unit'] ?? 0);
    }

    public function getStokUnitMap($id_unit, array $kode_list)
    {
        if (empty($kode_list)) return [];
        $kode_list = array_values(array_unique(array_filter($kode_list)));
        if (empty($kode_list)) return [];

        $placeholders = implode(',', array_fill(0, count($kode_list), '?'));
        $params = $kode_list;
        array_unshift($params, $id_unit);

        $sql = "
        SELECT TRIM(kode_barang) AS kode_barang, COALESCE(SUM(stok_unit),0) AS stok_unit
        FROM tbl_barang_unit
        WHERE id_unit = ? AND TRIM(kode_barang) IN ($placeholders)
        GROUP BY TRIM(kode_barang)
        ";
        $rows = $this->db->query($sql, $params)->result_array();

        $map = [];
        foreach ($rows as $r) $map[$r['kode_barang']] = (int)$r['stok_unit'];
        return $map;
    }

    public function verify_retur($retur_id, array $updates, array $deletes, $verifier_id)
    {
        $this->db->trans_begin();

        $hdr = $this->getReturById($retur_id);
        if (!$hdr) {
            $this->db->trans_rollback();
            return ['ok' => false, 'message' => 'Retur tidak ditemukan'];
        }
        if (($hdr['is_active'] ?? 'yes') === 'no') {
            $this->db->trans_rollback();
            return ['ok' => false, 'message' => 'Retur sudah tidak aktif'];
        }
        if ((int)($hdr['status_retur'] ?? 0) === 1) {
            $this->db->trans_rollback();
            return ['ok' => false, 'message' => 'Retur sudah diverifikasi'];
        }

        $id_unit = (int)($hdr['id_unit'] ?? 0);

        // Ambil detail existing untuk safety (id->kode)
        $exist = $this->db->select('id, kode_barang')
            ->from('tbl_detail_retur')
            ->where('retur_id', $retur_id)
            ->get()->result_array();
        $id2kode = [];
        foreach ($exist as $e) $id2kode[(int)$e['id']] = $e['kode_barang'];

        // Hitung total permintaan verif per kode (setelah perubahan & penghapusan)
        $reqByKode = []; // kode => total qty_new
        foreach ($updates as $u) {
            $id  = (int)($u['id'] ?? 0);
            $qty = (int)($u['qty_new'] ?? 0);
            if ($id <= 0) continue;
            if (in_array($id, $deletes, true)) continue; // kalau dihapus, abaikan
            $kode = $id2kode[$id] ?? null;
            if (!$kode) continue;
            if (!isset($reqByKode[$kode])) $reqByKode[$kode] = 0;
            $reqByKode[$kode] += max(0, $qty);
        }

        // Validasi stok_unit
        $stokMap = $this->getStokUnitMap($id_unit, array_keys($reqByKode));
        $over = [];
        foreach ($reqByKode as $kode => $req) {
            $stok = (int)($stokMap[$kode] ?? 0);
            if ($req > $stok) $over[] = ['kode' => $kode, 'req' => $req, 'stok' => $stok];
        }
        if (!empty($over)) {
            $this->db->trans_rollback();

            $lines = [];
            foreach ($over as $o) {
                $kode = isset($o['kode']) ? $o['kode'] : '';
                $req  = isset($o['req'])  ? $o['req']  : 0;
                $stok = isset($o['stok']) ? $o['stok'] : 0;
                $lines[] = $kode . ': retur ' . $req . ', stok ' . $stok;
            }
            $msg = "Jumlah retur melebihi stok unit:\n" . implode("\n", $lines);

            return ['ok' => false, 'message' => $msg, 'over' => $over];
        }
        // Terapkan perubahan:
        // 1) Hapus
        if (!empty($deletes)) {
            $this->db->where('retur_id', $retur_id)
                ->where_in('id', $deletes)
                ->delete('tbl_detail_retur');
        }
        // 2) Update qty
        foreach ($updates as $u) {
            $id  = (int)($u['id'] ?? 0);
            $qty = (int)($u['qty_new'] ?? 0);
            if ($id <= 0) continue;
            if (in_array($id, $deletes, true)) continue;
            if ($qty <= 0) {
                // qty zero -> hapus
                $this->db->where(['retur_id' => $retur_id, 'id' => $id])->delete('tbl_detail_retur');
            } else {
                $this->db->where(['retur_id' => $retur_id, 'id' => $id])
                    ->set('jml_retur', $qty)
                    ->update('tbl_detail_retur');
            }
        }

        // Update header verifikasi
        $now = date('Y-m-d H:i:s');
        $this->db->where('retur_id', $retur_id)
            ->set('status_retur', 1)
            ->set('id_user_verif', $verifier_id)
            ->set('verif_at', $now)
            ->update('tbl_retur');

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return ['ok' => false, 'message' => 'Transaksi gagal'];
        }
        $this->db->trans_commit();
        return ['ok' => true, 'message' => 'Retur berhasil diverifikasi'];
    }


    public function getBadgeCountRetur()
    {
        $this->db->select('COUNT(*) AS retur_count')
            ->from('tbl_retur')
            ->where('is_active', 'yes')
            ->where('status_retur', 1);

        $query = $this->db->get();
        $result = $query->row();

        return $result->retur_count;
    }

    public function get_badge_count_retur()
    {
        $retur_count = $this->getBadgeCountRetur();

        echo json_encode(array('retur_count' => $retur_count));
    }

    public function getDetailReturyId($retur_id)
    {
        $this->db->select('
            tbl_detail_retur.id
            , tbl_detail_retur.retur_id
            , tbl_detail_retur.kode_barang
            , tbl_barang.nama_barang
            , tbl_detail_retur.no_batch
            , tbl_detail_retur.jml_retur
            , tbl_barang_unit.stok_unit
        ');
        $this->db->from('tbl_detail_retur');
        $this->db->join('tbl_retur', 'tbl_detail_retur.retur_id = tbl_retur.retur_id', 'left');
        $this->db->join('tbl_barang', 'tbl_detail_retur.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->join('tbl_barang_unit', 'tbl_barang_unit.kode_barang = tbl_detail_retur.kode_barang AND
        tbl_barang_unit.no_batch = tbl_detail_retur.no_batch', 'left');
        $this->db->where('tbl_detail_retur.retur_id', $retur_id);
        $this->db->group_by('tbl_detail_retur.kode_barang, tbl_detail_retur.no_batch');

        $query = $this->db->get();
        return $query->result_array();
    }

    public function update_retur($retur_id, $tgl_retur, array $updates, array $inserts, array $deletes)
    {
        $this->db->trans_begin();

        // header
        $hdr = $this->getReturById($retur_id);
        if (!$hdr) {
            $this->db->trans_rollback();
            return ['ok' => false, 'message' => 'Retur tidak ditemukan'];
        }
        if (($hdr['is_active'] ?? 'yes') === 'no') {
            $this->db->trans_rollback();
            return ['ok' => false, 'message' => 'Retur sudah tidak aktif'];
        }

        // Normalisasi id_unit
        $id_unit = (int)($hdr['id_unit'] ?? 0);
        if ($id_unit <= 0) $id_unit = $this->derive_unit_for_retur($retur_id);

        // Ambil snapshot detail existing (id -> kode, qty)
        $existRows = $this->db->select('id, TRIM(kode_barang) AS kode_barang, jml_retur', false)
            ->from('tbl_detail_retur')
            ->where('retur_id', $retur_id)
            ->get()->result_array();
        $id2kode   = [];
        $id2qtyNow = [];
        foreach ($existRows as $row) {
            $id2kode[(int)$row['id']]   = trim($row['kode_barang']);
            $id2qtyNow[(int)$row['id']] = (int)$row['jml_retur'];
        }

        // ===== RENCANA AKHIR SETELAH EDIT (untuk validasi) =====
        // Mulai dari qty sekarang
        $planById = $id2qtyNow;

        // Terapkan DELETE
        foreach ($deletes as $did) {
            $did = (int)$did;
            if ($did > 0 && isset($planById[$did])) $planById[$did] = 0;
        }

        // Terapkan UPDATE existing (override qty)
        foreach ($updates as $u) {
            $id  = (int)($u['id'] ?? 0);
            $qty = (int)($u['qty_new'] ?? 0);
            if ($id <= 0) continue;
            // kalau id dihapus, anggap 0 (sudah ditangani di atas)
            if (isset($planById[$id])) $planById[$id] = max(0, $qty);
        }

        // Hitung total per KODE dari existing setelah rencana
        $reqByKode = []; // kode => total qty
        foreach ($planById as $id => $qtyPlan) {
            $kode = isset($id2kode[$id]) ? trim($id2kode[$id]) : null;
            if (!$kode) continue;
            if (!isset($reqByKode[$kode])) $reqByKode[$kode] = 0;
            $reqByKode[$kode] += max(0, (int)$qtyPlan);
        }

        // Tambahkan INSERT baru (berdasarkan kode)
        foreach ($inserts as $ins) {
            $k = trim($ins['kode_barang'] ?? '');
            $q = (int)($ins['qty'] ?? 0);
            if (!$k || $q <= 0) continue;
            if (!isset($reqByKode[$k])) $reqByKode[$k] = 0;
            $reqByKode[$k] += $q;
        }

        // Validasi stok_unit per KODE (pakai id_unit yang sudah fix)
        $stokMap = $this->getStokUnitMap($id_unit, array_keys($reqByKode));
        $over = [];
        foreach ($reqByKode as $kode => $totalReq) {
            $stok = (int)($stokMap[$kode] ?? 0);
            if ($totalReq > $stok) {
                $over[] = ['kode' => $kode, 'req' => $totalReq, 'stok' => $stok];
            }
        }
        if (!empty($over)) {
            $this->db->trans_rollback();
            // format pesan kompatibel PHP lama
            $lines = [];
            foreach ($over as $o) {
                $lines[] = $o['kode'] . ': diminta ' . $o['req'] . ', stok ' . $o['stok'];
            }
            $msg = "Jumlah retur melebihi stok unit:\n" . implode("\n", $lines);
            return ['ok' => false, 'message' => $msg, 'over' => $over];
        }

        // ===== Jika valid, baru eksekusi perubahan =====
        if (!empty($tgl_retur)) {
            $this->db->where('retur_id', $retur_id)->set('tgl_retur', $tgl_retur)->update('tbl_retur');
        }

        // DELETE
        if (!empty($deletes)) {
            $this->db->where('retur_id', $retur_id)->where_in('id', $deletes)->delete('tbl_detail_retur');
        }

        // UPDATE existing
        foreach ($updates as $u) {
            $id  = (int)($u['id'] ?? 0);
            $qty = (int)($u['qty_new'] ?? 0);
            if ($id <= 0) continue;

            if ($qty <= 0) {
                $this->db->where(['retur_id' => $retur_id, 'id' => $id])->delete('tbl_detail_retur');
            } else {
                $this->db->where(['retur_id' => $retur_id, 'id' => $id])->set('jml_retur', $qty)->update('tbl_detail_retur');
            }
        }

        // INSERT baru
        if (!empty($inserts)) {
            $rows = [];
            foreach ($inserts as $ins) {
                $kode = trim($ins['kode_barang'] ?? '');
                $qty  = (int)($ins['qty'] ?? 0);
                $nb   = $ins['no_batch'] ?? null;
                if (!$kode || $qty <= 0) continue;

                $rows[] = [
                    'retur_id'    => $retur_id,
                    'kode_barang' => $kode,
                    'no_batch'    => $nb,
                    'jml_retur'   => $qty
                ];
            }
            if ($rows) $this->db->insert_batch('tbl_detail_retur', $rows);
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return ['ok' => false, 'message' => 'Transaksi gagal'];
        }
        $this->db->trans_commit();
        return ['ok' => true, 'message' => 'Retur berhasil diperbarui'];
    }


    public function getBarangUnitbyIdUnit($term, $id_unit)
    {
        $this->db->select('
        tbl_barang_unit.kode_barang,
        tbl_barang.nama_barang,
        SUM(tbl_barang_unit.stok_unit) AS stok_unit,
        tbl_barang_unit.id_unit
        ');
        $this->db->from('tbl_barang_unit');
        $this->db->join(
            'tbl_barang',
            'tbl_barang_unit.kode_barang = tbl_barang.kode_barang',
            'left'
        );

        $this->db->where('tbl_barang_unit.id_unit', $id_unit);
        $this->db->where('tbl_barang_unit.stok_unit >', 0);

        $this->db->where("
        (
            tbl_barang.nama_barang LIKE " . $this->db->escape('%' . $term . '%') . "
            OR tbl_barang_unit.kode_barang LIKE " . $this->db->escape('%' . $term . '%') . "
        )
        ", null, false);

        $this->db->group_by([
            'tbl_barang_unit.kode_barang',
            'tbl_barang.nama_barang',
            'tbl_barang_unit.id_unit'
        ]);

        return $this->db->get()->result();
    }

    public function cariStokBarangUnit($id_unit, $kode_barang)
    {
        $this->db->select('
            tbl_barang_unit.kode_barang
            , tbl_barang_unit.no_batch
            , tbl_barang.nama_barang
            , SUM(tbl_barang_unit.stok_unit) AS stok_unit
            , tbl_barang_unit.id_unit
        ');
        $this->db->from('tbl_barang_unit');
        $this->db->join('tbl_barang', 'tbl_barang_unit.kode_barang = tbl_barang.kode_barang', 'left');
        $this->db->where('tbl_barang_unit.id_unit', $id_unit);
        $this->db->where('tbl_barang.kode_barang', $kode_barang);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function cancel_by_retur_id($retur_id)
    {
        $this->db->where('retur_id', $retur_id)
            ->where('is_active', 'yes') // hanya yang masih aktif
            ->set('is_active', 'no')
            ->set('status_retur', 9);   // sesuaikan jika punya kode lain

        $this->db->update('tbl_retur');
        return $this->db->affected_rows() > 0; // true kalau memang ada yang berubah
    }

    public function get_by_retur_id($retur_id)
    {
        return $this->db->get_where('tbl_retur', ['retur_id' => $retur_id])->row_array();
    }

    public function getReturById($retur_id)
    {
        $this->db->select('tbl_retur.*, tbl_unit_name.nama_unit');
        $this->db->from('tbl_retur');
        $this->db->join('tbl_unit_name', 'tbl_unit_name.id = tbl_retur.id_unit', 'left');
        $this->db->where('tbl_retur.retur_id', $retur_id);
        $query = $this->db->get();
        return $query->row_array();
    }


    public function countOpenReturByUnit($id_unit)
    {
        $this->db->from('tbl_retur');
        $this->db->where('id_unit', (int)$id_unit);
        $this->db->where('is_active', 'yes');
        $this->db->where_in('status_retur', [0, 1]);
        return (int) $this->db->count_all_results();
    }

    public function getLatestOpenReturByUnit($id_unit)
    {
        return $this->db->select('retur_id, tgl_retur, status_retur')
            ->from('tbl_retur')
            ->where('id_unit', (int)$id_unit)
            ->where('is_active', 'yes')
            ->where_in('status_retur', [0, 1])
            ->order_by('tgl_retur', 'DESC')
            ->limit(1)
            ->get()->row_array();
    }

    public function syncReturToPengeluaran(string $id_pengeluaran, string $tgl_retur, string $id_permintaan): array
    {
        // Hitung sisa per (kode_barang, no_batch) yang belum pernah diretur
        $items = $this->buildRemainingItems($id_pengeluaran);
        if (empty($items)) {
            return ['status' => true, 'message' => 'Tidak ada sisa retur. Sudah sinkron.', 'updated' => []];
        }

        $this->db->trans_begin();

        $id_trans = $this->generateIdRun('tbl_trans_barang', 'id_trans', 'TR');
        $id_retur = $this->generateIdRun('tbl_trans_barang', 'id_retur', 'RT');

        $updated = [];
        $errors  = [];

        foreach ($items as $it) {
            $kode  = $it['kode_barang'];
            $batch = $it['no_batch'];
            $qty   = (int)$it['qty_retur']; // sisa (keluar - retur_tercatat)

            if ($qty <= 0) continue;

            // Ambil & kunci baris batch (untuk keamanan concurrency)
            $batchRow = $this->db->query(
                "SELECT id_batch, id_satuan, stok_batch, harga
                 FROM tbl_batch
                 WHERE kode_barang=? AND no_batch=?
                 ORDER BY id_batch DESC
                 LIMIT 1 FOR UPDATE",
                [$kode, $batch]
            )->row_array();

            if (!$batchRow) {
                $errors[] = "Batch tidak ditemukan: $kode/$batch";
                continue;
            }

            $id_batch    = (int)$batchRow['id_batch'];
            $id_satuan   = $batchRow['id_satuan'];
            $stok_before = (float)$batchRow['stok_batch'];
            $harga       = (float)$batchRow['harga'];
            $stok_after  = $stok_before + $qty;

            // Update stok batch (+)
            $this->db->set('stok_batch', "stok_batch + {$qty}", false)
                ->where('id_batch', $id_batch)
                ->update('tbl_batch');

            // Update stok global barang (+)
            $this->db->set('stok_global', "stok_global + {$qty}", false)
                ->where('kode_barang', $kode)
                ->update('tbl_barang');

            $this->db->insert('tbl_trans_barang', [
                'id_trans'        => $id_trans,
                'jenis_trans'     => 4,
                'id_pengeluaran'  => $id_pengeluaran,
                'id_pengadaan'    => null,
                'id_retur'        => $id_retur,
                'tgl_trans'       => $tgl_retur,
                'no_batch'        => $batch,
                'kode_barang'     => $kode,
                'id_satuan'       => $id_satuan,
                'stok_batch'      => (int)$stok_before,
                'jml_masuk'       => $qty,
                'jml_pengeluaran' => 0,
                'sisa'            => (int)$stok_after,
                'harga'           => $harga,
            ]);

            $updated[] = ['kode_barang' => $kode, 'no_batch' => $batch, 'qty' => $qty];
        }

        $this->db->set('jumlah_pengeluaran', 0)
            ->where('id_pengeluaran', $id_pengeluaran)
            ->update('tbl_detail_pengeluaran');

        $this->db->set('is_active', 'no')
            ->where('id_pengeluaran', $id_pengeluaran)
            ->update('tbl_pengeluaran');

        $this->db->where('id_permintaan', $id_permintaan)
            ->update('tbl_detail_permintaan', [
                'stat_permintaan' => 2,
                'jumlah_disetujui' => 0,
                'status'          => 'belum',
            ]);

        if ($this->db->trans_status() === FALSE || (empty($updated) && !empty($errors))) {
            $this->db->trans_rollback();
            return ['status' => false, 'message' => 'Gagal sinkron retur: ' . implode('; ', $errors), 'errors' => $errors];
        }

        $this->db->trans_commit();
        return [
            'status'   => true,
            'message'  => 'Retur disinkronkan (retur = pengeluaran).',
            'id_trans' => $id_trans,
            'id_retur' => $id_retur,
            'updated'  => $updated,
            'warnings' => $errors
        ];
    }

    // ===== Hitung sisa retur per item (hanya jumlah_keluar > 0) =====
    public function buildRemainingItems(string $id_pengeluaran): array
    {
        // total pengeluaran per (kode,no_batch), hanya yang > 0
        $keluar = $this->db->select('dp.kode_barang, dp.no_batch, SUM(dp.jumlah_pengeluaran) AS jml_keluar', false)
            ->from('tbl_detail_pengeluaran dp')
            ->where('dp.id_pengeluaran', $id_pengeluaran)
            ->group_by('dp.kode_barang, dp.no_batch')
            ->having('jml_keluar >', 0)
            ->get()->result_array();

        if (empty($keluar)) return [];

        $retur = $this->db->select('t.kode_barang, t.no_batch, COALESCE(SUM(t.jml_masuk),0) AS jml_retur', false)
            ->from('tbl_trans_barang t')
            ->where('t.jenis_trans', 4)
            ->where('t.id_pengeluaran', $id_pengeluaran)
            ->group_by('t.kode_barang, t.no_batch')
            ->get()->result_array();

        $retMap = [];
        foreach ($retur as $r) {
            $retMap[$r['kode_barang'] . '|' . $r['no_batch']] = (int)$r['jml_retur'];
        }

        $items = [];
        foreach ($keluar as $k) {
            $kode = $k['kode_barang'];
            $bat  = $k['no_batch'];
            $kel  = (int)$k['jml_keluar'];
            $sdh  = (int)($retMap[$kode . '|' . $bat] ?? 0);
            $sisa = $kel - $sdh;
            if ($sisa > 0) {
                $items[] = ['kode_barang' => $kode, 'no_batch' => $bat, 'qty_retur' => $sisa];
            }
        }
        return $items;
    }

    // ===== Generator ID (TR/RT + YYYY + running) =====
    private function generateIdRun(string $table, string $field, string $prefix): string
    {
        $year = date('Y');
        $like = $prefix . $year . '%';

        $row = $this->db->select("MAX($field) AS maxid", false)
            ->like($field, $like, 'after')
            ->get($table)->row_array();

        $max = $row['maxid'] ?? null;
        if (!$max) return $prefix . $year . str_pad('1', 8, '0', STR_PAD_LEFT);

        $run   = substr($max, strlen($prefix . $year));
        $len   = max(1, strlen($run));
        $next  = (int)$run + 1;
        return $prefix . $year . str_pad((string)$next, $len, '0', STR_PAD_LEFT);
    }

    // Ambil sisa DP (outstanding) utk item ini saja (tanpa hitung histori retur)
    private function getOutstandingDPQty(string $id_pengeluaran, string $kode, string $no_batch): int
    {
        $row = $this->db->select('COALESCE(SUM(jumlah_pengeluaran),0) AS sisa', false)
            ->from('tbl_detail_pengeluaran')
            ->where('id_pengeluaran', $id_pengeluaran)
            ->where('kode_barang', $kode)
            ->where('no_batch', $no_batch)
            ->get()->row_array();
        return (int)($row['sisa'] ?? 0);
    }

    private function generateIdRunLocked(string $table, string $field, string $prefix): string
    {
        $year     = date('Y');
        $base     = $prefix . $year;   // tanpa %
        $likeBind = $base . '%';

        // Ambil ID terbesar dan kunci range-nya
        $sql = "
        SELECT {$field} AS last_id
        FROM {$table}
        WHERE {$field} LIKE ?
        ORDER BY {$field} DESC
        LIMIT 1
        FOR UPDATE
    ";
        $row = $this->db->query($sql, [$likeBind])->row_array();

        if (!$row || empty($row['last_id'])) {
            $num = 1;
        } else {
            $runStr = substr($row['last_id'], strlen($base));
            $num    = (int)$runStr + 1;
        }
        return $base . str_pad((string)$num, 8, '0', STR_PAD_LEFT);
    }

    // Kurangi DP sebagian tanpa id_detail, pakai FIFO via ORDER BY ... LIMIT 1 berulang
    private function reduceDPSingleRowAtomic(string $id_pengeluaran, string $kode, string $no_batch, int $qty_req): array
    {
        // Lock baris DP
        $row = $this->db->query("
        SELECT jumlah_pengeluaran
        FROM tbl_detail_pengeluaran
        WHERE id_pengeluaran = ? AND kode_barang = ? AND no_batch = ?
        LIMIT 1
        FOR UPDATE
    ", [$id_pengeluaran, $kode, $no_batch])->row_array();

        if (!$row) return ['ok' => false, 'before' => 0, 'used' => 0, 'after' => 0];

        $before   = (int)$row['jumlah_pengeluaran'];
        if ($before <= 0) return ['ok' => true, 'before' => 0, 'used' => 0, 'after' => 0];

        $used     = min($qty_req, $before);
        $after    = $before - $used;

        // Kurangi sekali (aman, tidak akan negatif)
        $this->db->query("
        UPDATE tbl_detail_pengeluaran
        SET jumlah_pengeluaran = ?
        WHERE id_pengeluaran = ? AND kode_barang = ? AND no_batch = ?
        LIMIT 1
    ", [$after, $id_pengeluaran, $kode, $no_batch]);

        return ['ok' => true, 'before' => $before, 'used' => $used, 'after' => $after];
    }

    // Nol-kan semua DP untuk item (full retur)
    private function zeroDPItem(string $id_pengeluaran, string $kode, string $no_batch): int
    {
        $this->db->set('jumlah_pengeluaran', 0)
            ->where('id_pengeluaran', $id_pengeluaran)
            ->where('kode_barang', $kode)
            ->where('no_batch', $no_batch)
            ->update('tbl_detail_pengeluaran');
        return $this->db->affected_rows();
    }

    // === API inti: retur 1 item saja (atomic) ===
    public function returSingleItemAtomic(
        string $id_pengeluaran,
        string $id_permintaan,
        string $kode,
        string $no_batch,
        int $qty_req,
        string $tgl_retur
    ): array {
        $this->db->trans_begin();

        // Kunci batch (stok) lebih dulu
        $batchRow = $this->db->query("
        SELECT id_batch, id_satuan, stok_batch, harga
        FROM tbl_batch
        WHERE kode_barang = ? AND no_batch = ?
        ORDER BY id_batch DESC
        LIMIT 1 FOR UPDATE
    ", [$kode, $no_batch])->row_array();

        if (!$batchRow) {
            $this->db->trans_rollback();
            return ['status' => false, 'message' => "Batch tidak ditemukan: {$kode}/{$no_batch}"];
        }

        // Kunci baris DP & hitung pengurangan sekali saja
        $dp = $this->reduceDPSingleRowAtomic($id_pengeluaran, $kode, $no_batch, $qty_req);
        if (!$dp['ok']) {
            $this->db->trans_rollback();
            return ['status' => false, 'message' => 'Item DP tidak ditemukan untuk dikurangi.'];
        }
        $dp_before = $dp['before'];
        $qty_used  = $dp['used'];   // qty retur aktual
        $dp_after  = $dp['after'];

        if ($qty_used <= 0) {
            $this->db->trans_rollback();
            return ['status' => false, 'message' => 'Tidak ada jumlah_pengeluaran yang bisa diretur (sudah 0).'];
        }

        // Update stok (kembalikan ke batch & global)
        $id_batch    = (int)$batchRow['id_batch'];
        $id_satuan   = $batchRow['id_satuan'];
        $stok_before = (int)$batchRow['stok_batch'];
        $harga_batch = (float)$batchRow['harga'];
        $stok_after  = $stok_before + $qty_used;

        $this->db->set('stok_batch', "stok_batch + {$qty_used}", false)
            ->where('id_batch', $id_batch)
            ->update('tbl_batch');

        $this->db->set('stok_global', "stok_global + {$qty_used}", false)
            ->where('kode_barang', $kode)
            ->update('tbl_barang');

        $id_trans = $this->generateIdRunLocked('tbl_trans_barang', 'id_trans', 'TR');
        $id_retur = $this->generateIdRunLocked('tbl_trans_barang', 'id_retur', 'RT');
        $this->db->insert('tbl_trans_barang', [
            'id_trans'        => $id_trans,
            'jenis_trans'     => 4,
            'id_pengeluaran'  => $id_pengeluaran,
            'id_pengadaan'    => null,
            'id_retur'        => $id_retur,
            'tgl_trans'       => $tgl_retur,
            'no_batch'        => $no_batch,
            'kode_barang'     => $kode,
            'id_satuan'       => $id_satuan,
            'stok_batch'      => $stok_before,
            'jml_masuk'       => $qty_used,
            'jml_pengeluaran' => 0,
            'sisa'            => $stok_after,
            'harga'           => $harga_batch,
        ]);

        $this->db->set('jumlah_disetujui', $dp_after)
            ->where('id_permintaan', $id_permintaan)
            ->where('kode_barang', $kode)
            ->update('tbl_detail_permintaan');

        // Tutup dokumen bila semua DP = 0
        $total_sisa_doc = (int)($this->db->select('COALESCE(SUM(jumlah_pengeluaran),0) AS sisa', false)
            ->from('tbl_detail_pengeluaran')
            ->where('id_pengeluaran', $id_pengeluaran)
            ->get()->row()->sisa ?? 0);

        $pengeluaran_closed = false;
        if ($total_sisa_doc === 0) {
            $this->db->set('is_active', 'no')
                ->where('id_pengeluaran', $id_pengeluaran)
                ->update('tbl_pengeluaran');

            $this->db->where('id_permintaan', $id_permintaan)
                ->update('tbl_detail_permintaan', [
                    'stat_permintaan'  => 2,
                    'jumlah_disetujui' => 0,
                    'status'           => 'belum',
                ]);
            $pengeluaran_closed = true;
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return ['status' => false, 'message' => 'Transaksi retur gagal (rollback).'];
        }

        $this->db->trans_commit();

        return [
            'status'   => true,
            'message'  => 'Retur 1 item berhasil.',
            'id_trans' => $id_trans,
            'id_retur' => $id_retur,
            'item'     => [
                'id_pengeluaran' => $id_pengeluaran,
                'id_permintaan'  => $id_permintaan,
                'kode_barang'    => $kode,
                'no_batch'       => $no_batch,
                'qty_retur'      => $qty_used,
                'dp_before'      => $dp_before,
                'dp_after'       => $dp_after,
                'stok_before'    => $stok_before,
                'stok_after'     => $stok_after,
                'tgl_retur'      => $tgl_retur,
            ],
            'pengeluaran_closed' => $pengeluaran_closed
        ];
    }


    public function getDetailReturForProcess($retur_id)
    {
        return $this->db->select('d.id, d.retur_id, d.kode_barang, b.nama_barang, d.no_batch, d.jml_retur, bt.harga, bt.id_satuan')
            ->from('tbl_detail_retur d')
            ->join('tbl_barang b', 'b.kode_barang = d.kode_barang', 'left')
            ->join('tbl_batch bt', 'bt.kode_barang = d.kode_barang AND bt.no_batch = d.no_batch', 'left')
            ->where('d.retur_id', $retur_id)
            ->order_by('d.id', 'ASC')
            ->get()->result_array();
    }

    private function genYearRunningId($table, $field, $tailDigits = 8)
    {
        $year = date('Y');
        // Ambil max tail dari record tahun berjalan
        $sql = "SELECT MAX(CAST(SUBSTRING($field, 5) AS UNSIGNED)) AS mx
                FROM $table
                WHERE LEFT($field, 4) = ?";
        $row = $this->db->query($sql, [$year])->row_array();
        $next = (int)($row['mx'] ?? 0) + 1;
        return $year . str_pad($next, $tailDigits, '0', STR_PAD_LEFT);
    }

    private function reduceUnitStockFIFO($id_unit, $kode_barang, $qty)
    {
        $sisa = (int)$qty;
        if ($sisa <= 0) return true;

        // Ambil baris stok > 0 urut FIFO
        $rows = $this->db->select('id, stok_unit')
            ->from('tbl_barang_unit')
            ->where(['id_unit' => $id_unit, 'kode_barang' => $kode_barang])
            ->where('stok_unit >', 0)
            ->order_by('tgl_masuk_unit ASC, id ASC')
            ->get()->result_array();

        foreach ($rows as $r) {
            if ($sisa <= 0) break;
            $take = min((int)$r['stok_unit'], $sisa);
            if ($take <= 0) continue;

            $this->db->set('stok_unit', 'stok_unit - ' . (int)$take, false)
                ->where('id', (int)$r['id'])
                ->update('tbl_barang_unit');

            $sisa -= $take;
        }

        return ($sisa === 0);
    }

    public function process_retur($retur_id, $proses_by)
    {
        $this->db->trans_begin();

        // 1) Header retur
        $hdr = $this->getReturById($retur_id);
        if (!$hdr) {
            $this->db->trans_rollback();
            return ['ok' => false, 'message' => 'Retur tidak ditemukan'];
        }
        if ((int)($hdr['status_retur'] ?? 0) !== 1) {
            $this->db->trans_rollback();
            return ['ok' => false, 'message' => 'Retur belum diverifikasi atau sudah diproses'];
        }
        if (($hdr['is_active'] ?? 'yes') === 'no') {
            $this->db->trans_rollback();
            return ['ok' => false, 'message' => 'Retur tidak aktif'];
        }

        $id_unit = (int)($hdr['id_unit'] ?? 0);
        if ($id_unit <= 0) {
            $this->db->trans_rollback();
            return ['ok' => false, 'message' => 'Unit tidak valid pada header retur'];
        }

        // 2) Ambil detail (fix jumlah dari DB, bukan dari form)
        $details = $this->getDetailReturForProcess($retur_id);
        if (empty($details)) {
            $this->db->trans_rollback();
            return ['ok' => false, 'message' => 'Detail retur kosong'];
        }

        // 3) Validasi stok_unit total per kode (lagi)
        $sumByKode = [];
        foreach ($details as $d) {
            $k = trim($d['kode_barang']);
            $q = (int)$d['jml_retur'];
            if (!isset($sumByKode[$k])) $sumByKode[$k] = 0;
            $sumByKode[$k] += $q;
        }
        $stokMap = $this->getStokUnitMap($id_unit, array_keys($sumByKode));
        $over = [];
        foreach ($sumByKode as $k => $q) {
            $stok = (int)($stokMap[$k] ?? 0);
            if ($q > $stok) $over[] = ['kode' => $k, 'req' => $q, 'stok' => $stok];
        }
        if (!empty($over)) {
            $this->db->trans_rollback();
            $lines = [];
            foreach ($over as $o) $lines[] = $o['kode'] . ': diminta ' . $o['req'] . ', stok ' . $o['stok'];
            return ['ok' => false, 'message' => "Jumlah retur melebihi stok unit:\n" . implode("\n", $lines)];
        }

        // 4) Siapkan ID transaksi
        $id_trans  = $this->genYearRunningId('tbl_trans_barang', 'id_trans', 8); // contoh: 202500000023
        $id_pl_unit = $this->genYearRunningId('tbl_pengeluaran_unit', 'id_pl_unit', 7); // contoh: 20250000027
        $today = date('Y-m-d');

        // 5) Header pengeluaran unit
        $this->db->insert('tbl_pengeluaran_unit', [
            'id_pl_unit'      => $id_pl_unit,
            'tgl_pengeluaran' => $today,
            'id_user'         => $proses_by,
            'id_unit'         => $id_unit
        ]);

        // 6) Kurangi stok_unit (FIFO) per kode, dan catat trans_unit aggregated per kode
        foreach ($sumByKode as $kode => $totalQty) {
            // stok_awal = total stok_unit sebelum pengurangan (ambil dari map)
            $stok_awal = (int)($stokMap[$kode] ?? 0);

            // FIFO kurangi stok_unit totalQty
            $ok = $this->reduceUnitStockFIFO($id_unit, $kode, $totalQty);
            if (!$ok) {
                $this->db->trans_rollback();
                return ['ok' => false, 'message' => "Gagal mengurangi stok unit (FIFO) untuk $kode"];
            }

            // cari id_satuan dari batch pertama yang cocok, kalau tidak ada, null
            $rowSat = $this->db->select('id_satuan')->from('tbl_batch')
                ->where(['kode_barang' => $kode])->order_by('id_batch', 'ASC')->get()->row_array();
            $id_satuan = isset($rowSat['id_satuan']) ? (int)$rowSat['id_satuan'] : null;

            // trans detail pengeluaran unit (per kode)
            $this->db->insert('tbl_detail_pengeluaran_unit', [
                'id_pl_unit'       => $id_pl_unit,
                'id_user'          => $proses_by,
                'id_unit'          => $id_unit,
                'kode_barang'      => $kode,
                'id_satuan'        => $id_satuan,
                'jml_pengeluaran'  => (int)$totalQty,
                'ket'              => 'Barang Retur (' . $retur_id . ')'
            ]);

            // trans_unit (per kode, jenis_trans = 4)
            $sisa = max(0, $stok_awal - (int)$totalQty);
            $this->db->insert('tbl_trans_unit', [
                'jenis_trans'     => 4,
                'id_trans'        => $id_trans,
                'id_pl_unit'      => $id_pl_unit,
                'tgl_trans'       => $today,
                'id_user'         => $proses_by,
                'id_unit'         => $id_unit,
                'kode_barang'     => $kode,
                'id_satuan'       => $id_satuan,
                'stok_awal'       => (int)$stok_awal,
                'jml_masuk'       => 0,
                'jml_pengeluaran' => (int)$totalQty,
                'sisa'            => (int)$sisa,
                'ket'             => 'Barang Retur (' . $retur_id . ')'
            ]);
        }

        // 7) Kembalikan ke stok_batch (per detail by no_batch) + trans_barang + update stok_global
        foreach ($details as $d) {
            $kode = trim($d['kode_barang']);
            $nb   = trim((string)$d['no_batch']);
            $qty  = (int)$d['jml_retur'];

            // pastikan batch ada
            $bt = $this->db->select('id_batch, stok_batch, harga, id_satuan')
                ->from('tbl_batch')
                ->where(['kode_barang' => $kode, 'no_batch' => $nb])
                ->get()->row_array();
            if (!$bt) {
                $this->db->trans_rollback();
                return ['ok' => false, 'message' => "Batch tidak ditemukan: $kode / $nb"];
            }

            $stok_awal_batch = (int)$bt['stok_batch'];
            $harga           = (float)$bt['harga'];
            $id_satuan       = isset($bt['id_satuan']) ? (int)$bt['id_satuan'] : null;

            // tambah stok_batch
            $this->db->set('stok_batch', 'stok_batch + ' . (int)$qty, false)
                ->where('id_batch', (int)$bt['id_batch'])
                ->update('tbl_batch');

            $sisa_batch = $stok_awal_batch + (int)$qty;

            // trans_barang (jenis_trans = 4; jml_masuk = qty)
            $this->db->insert('tbl_trans_barang', [
                'id_trans'        => $id_trans,
                'jenis_trans'     => 4,
                'id_retur'        => $retur_id,
                'tgl_trans'       => $today,
                'no_batch'        => $nb,
                'kode_barang'     => $kode,
                'id_satuan'       => $id_satuan,
                'stok_batch'      => (int)$stok_awal_batch,
                'jml_masuk'       => (int)$qty,
                'jml_pengeluaran' => 0,
                'sisa'            => (int)$sisa_batch,
                'harga'           => $harga
            ]);

            // update stok_global barang
            $this->db->set('stok_global', 'stok_global + ' . (int)$qty, false)
                ->where('kode_barang', $kode)
                ->update('tbl_barang');
        }

        // 8) Update header retur -> status_retur=2, proses_by, proses_at
        $this->db->where('retur_id', $retur_id)
            ->set('status_retur', 2)
            ->set('proses_by', $proses_by)
            ->set('proses_at', date('Y-m-d H:i:s'))
            ->update('tbl_retur');

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return ['ok' => false, 'message' => 'Transaksi gagal diproses'];
        }
        $this->db->trans_commit();
        return ['ok' => true, 'message' => 'Retur berhasil diproses'];
    }
}
