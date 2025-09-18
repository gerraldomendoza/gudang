<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Unitmaster extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('pagination');
        $this->load->library('AuthMiddleware');
        $this->load->model('Unit_model');
        $this->load->library('form_validation');
        $this->authmiddleware->check_login();
    }

    public function instalasi()
    {
        $this->load->view('admin/unit_tab/list_instalasi');
    }

    public function unit()
    {
        $this->load->view('admin/unit_tab/list_unit');
    }

    public function search_instalasi()
    {
        $term = $this->input->get('q');

        $this->db->where('is_active', 'yes');
        $this->db->like('nama_instalasi', $term);
        $this->db->or_like('id', $term);
        $this->db->limit(20);

        $instalasi = $this->db->get('tbl_instalasi')->result();

        $results = [];
        foreach ($instalasi as $b) {
            $results[] = [
                'id' => $b->id,
                'text' => $b->nama_instalasi
            ];
        }

        echo json_encode(['results' => $results]);
    }

    public function getDatatableInstalasi()
    {
        $list = $this->Unit_model->getInstalasiDatatable();
        $data = [];
        $no = $_POST['start'];
        foreach ($list as $instalasi) {
            $no++;
            $row = [];
            $row['no'] = $no;
            $row['view'] = '
                                <a href="javascript:void(0)"  onclick="viewInstalasi(\'' . $instalasi->id . '\')">
                                    <strong>' . $instalasi->nama_instalasi . '</strong>
                                </a>
                            ';
            if ($instalasi->is_active == 'yes') {
                $row['status'] =
                    '<a href="javascript:void(0)" class="btn rounded-pill btn-icon btn-danger bx-flashing-hover" ' .
                    'onclick="delInstalasi(\'' . addslashes((string)$instalasi->id) . '\', 2)">' .
                    '<i class="fa-solid fa-toggle-off"></i>' .
                    '</a>';
            } else {
                $row['status'] =
                    '<a href="javascript:void(0)" class="btn rounded-pill btn-icon btn-warning bx-flashing-hover" ' .
                    'onclick="delInstalasi(\'' . addslashes((string)$instalasi->id) . '\', 1)">' .
                    '<i class="fa-solid fa-toggle-on"></i>' .
                    '</a>';
            }
            $data[] = $row;
        }

        $output = [
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Unit_model->countAllInstalasi(),
            "recordsFiltered" => $this->Unit_model->countFilteredInstalasi(),
            "data" => $data,
        ];
        echo json_encode($output);
    }

    public function getDatatableUnit()
    {
        $list = $this->Unit_model->getUnitDatatable();
        $data = [];
        $no = $_POST['start'];
        foreach ($list as $unit) {
            $no++;
            $row = [];
            $row['no'] = $no;
            $row['view'] = '
                                <a href="javascript:void(0)"  onclick="viewUnit(\'' . $unit->id . '\')">
                                    <strong>' . $unit->nama_unit . '</strong>
                                </a>
                            ';
            $row['nama_instalasi'] = $unit->nama_instalasi;
            if ($unit->status == 'yes') {
                $row['status'] =
                    '<a href="javascript:void(0)" class="btn rounded-pill btn-icon btn-danger bx-flashing-hover" ' .
                    'onclick="delUnit(\'' . addslashes((string)$unit->id) . '\', 2)">' .
                    '<i class="fa-solid fa-toggle-off"></i>' .
                    '</a>';
            } else {
                $row['status'] =
                    '<a href="javascript:void(0)" class="btn rounded-pill btn-icon btn-warning bx-flashing-hover" ' .
                    'onclick="delUnit(\'' . addslashes((string)$unit->id) . '\', 1)">' .
                    '<i class="fa-solid fa-toggle-on"></i>' .
                    '</a>';
            }
            $data[] = $row;
        }

        $output = [
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Unit_model->countAllUnit(),
            "recordsFiltered" => $this->Unit_model->countFilteredUnit(),
            "data" => $data,
        ];
        echo json_encode($output);
    }

    public function addInstalasi()
    {
        $nama_instalasi = $this->input->post('nama_instalasiAdd');
        $is_active = $this->input->post('is_activeAdd');

        if (!$nama_instalasi || !$is_active) {
            echo json_encode(['status' => false, 'message' => 'Data tidak lengkap']);
            return;
        }

        $data = [
            'nama_instalasi' => $nama_instalasi,
            'is_active' => $is_active
        ];

        $insert = $this->db->insert('tbl_instalasi', $data);

        if ($insert) {
            echo json_encode(['status' => true, 'message' => 'Data berhasil disimpan']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal menyimpan data']);
        }
    }

    public function addUnit()
    {
        $nama_unit = $this->input->post('nama_unitAdd');
        $instalasi = $this->input->post('instalasiAdd');
        $status = $this->input->post('is_activeAdd');

        if (!$nama_unit || !$status) {
            echo json_encode(['status' => false, 'message' => 'Data tidak lengkap']);
            return;
        }

        $data = [
            'nama_unit' => $nama_unit,
            'instalasi' => $instalasi ? $instalasi : 0,
            'is_active' => $status
        ];

        $insert = $this->db->insert('tbl_unit_name', $data);

        if ($insert) {
            echo json_encode(['status' => true, 'message' => 'Data berhasil disimpan']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal menyimpan data']);
        }
    }

    public function viewInstalasi()
    {
        $id_instalasi = $this->input->post('id');
        $dataInstalasi = $this->Unit_model->getInstalasi($id_instalasi);
        echo json_encode([
            'dataInstalasi' => $dataInstalasi
        ]);
    }

    public function viewUnit()
    {
        $id_unit = $this->input->post('id');
        $dataUnit = $this->Unit_model->getUnit($id_unit);
        echo json_encode([
            'dataUnit' => $dataUnit
        ]);
    }

    public function updateInstalasi()
    {
        $id      = $this->input->post('id');
        $nama_instalasi = $this->input->post('nama_instalasi');
        $is_active      = $this->input->post('is_active');

        if (!$id || !$nama_instalasi || !$is_active) {
            echo json_encode([
                'status' => false,
                'message' => 'ID, Nama Instalasi, dan Status Aktif wajib diisi.'
            ]);
            return;
        }

        $this->db->where('id', $id);
        $updateData = $this->db->update('tbl_instalasi', [
            'nama_instalasi'     => $nama_instalasi,
            'is_active'     => $is_active
        ]);

        if ($updateData) {
            echo json_encode([
                'status' => true,
                'message' => 'Data instalasi berhasil diperbarui.'
            ]);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'Update data instalasi gagal.'
            ]);
        }
    }

    public function updateUnit()
    {
        $id      = $this->input->post('id');
        $nama_unit = $this->input->post('nama_unitView');
        $nama_instalasi = $this->input->post('instalasiView');
        $status      = $this->input->post('is_activeView');

        if (!$id || !$nama_unit || !$status) {
            echo json_encode([
                'status' => false,
                'message' => 'ID, Nama Unit, dan Status Aktif wajib diisi.'
            ]);
            return;
        }

        $this->db->where('id', $id);
        $updateData = $this->db->update('tbl_unit_name', [
            'nama_unit'     => $nama_unit,
            'instalasi'     => $nama_instalasi ? $nama_instalasi : 0,
            'status'     => $status
        ]);

        if ($updateData) {
            echo json_encode([
                'status' => true,
                'message' => 'Data unit berhasil diperbarui.'
            ]);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'Update data unit gagal.'
            ]);
        }
    }

    public function deleteInstalasi()
    {
        $num    = $this->input->post('num');
        $id      = $this->input->post('idNon');

        if (!$id) {
            echo json_encode([
                'status' => false,
                'message' => 'Gagal menonaktifkan Instalasi.'
            ]);
            return;
        }

        if ($num == 2) {
            $is_active = 'no';
        } else {
            $is_active = 'yes';
        }

        $this->db->where('id', $id);
        $updateData = $this->db->update('tbl_instalasi', [
            'is_active'     => $is_active
        ]);

        if ($updateData) {
            echo json_encode([
                'status' => true,
                'message' => 'Data Instalasi berhasil dinonaktifkan.'
            ]);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'Data Instalasi gagal dinonaktifkan.'
            ]);
        }
    }

    public function deleteUnit()
    {
        $num    = $this->input->post('num');
        $id      = $this->input->post('idNon');

        if (!$id) {
            echo json_encode([
                'status' => false,
                'message' => 'Gagal menonaktifkan Unit.'
            ]);
            return;
        }

        if ($num == 2) {
            $is_active = 'no';
        } else {
            $is_active = 'yes';
        }

        $this->db->where('id', $id);
        $updateData = $this->db->update('tbl_unit_name', [
            'status'     => $is_active
        ]);

        if ($updateData) {
            echo json_encode([
                'status' => true,
                'message' => 'Data Unit berhasil dinonaktifkan.'
            ]);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'Data Unit gagal dinonaktifkan.'
            ]);
        }
    }
}
