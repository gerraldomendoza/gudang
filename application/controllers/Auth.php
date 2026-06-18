<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('user_model');
        $this->load->model('penerimaan_model');
        $this->load->model('pengeluaran_model');
        $this->load->library('form_validation');
        $this->load->library('AuthMiddleware');
    }

    public function index()
    {
        if ($this->authmiddleware->isAuthenticated()) {
            if ($this->session->userdata('level') == 'Unit' || $this->session->userdata('id_akses') == '6') {
                redirect('unit/home');
            } else {
                redirect('home');
            }
        }

        $this->load->view('login');
    }

    public function login()
    {
        if ($this->authmiddleware->isAuthenticated()) {
            if ($this->session->userdata('level') == 'Unit' || $this->session->userdata('id_akses') == '6') {
                redirect('unit/home');
            } else {
                redirect('home');
            }
        }

        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('login');
        } else {
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            $user = $this->user_model->get_user_by_username($username);

            if (password_verify($password, $user['password'])) {
                if ($user['is_active'] === 'no') {
                    $this->session->set_flashdata('error', 'Akun tidak ditemukan. Silakan hubungi admin.');
                    redirect('auth');
                    return;
                }

                if (password_verify($password, $user['password'])) {
                    $namaPegawai = $user['nama_pegawai'];
                    $detailKontrakCount = $this->penerimaan_model->countDetailKontrak();
                    $detailPengeluaranCount = $this->pengeluaran_model->getPermintaanUnitBelumCount();
                    $nama_unit = $this->user_model->get_unit_name($user['id_unit']);

                    if ($user['level'] == 'Admin' || $user['level'] == 'Admin Gudang' || $user['id_akses'] == '2') {
                        $this->session->set_userdata('logged_in', TRUE);
                        $this->session->set_userdata('user_id', $user['user_id']);
                        $this->session->set_userdata('id_user', $user['id_user']);
                        $this->session->set_userdata('username', $user['username']);
                        $this->session->set_userdata('nama_pegawai', $namaPegawai);
                        $this->session->set_userdata('unit_asal', $nama_unit['nama_unit']);
                        $this->session->set_userdata('id_unit', $user['id_unit']);
                        $this->session->set_userdata('id_jabatan', $user['id_jabatan']);
                        $this->session->set_userdata('level', $user['level']);
                        $this->session->set_userdata('id_instalasi', $user['id_instalasi']);
                        $this->session->set_userdata('nama_instalasi', $user['nama_instalasi']);
                        if ($detailKontrakCount > 0) {
                            $this->session->set_flashdata('info', 'Ada penerimaan barang baru dari TPHP');
                        } else {
                            $this->session->set_flashdata('success', 'Selamat Datang' . $namaPegawai);
                        }
                        if ($detailPengeluaranCount > 0) {
                            $this->session->set_flashdata('info', 'Ada permintaan barang baru dari unit');
                        } else {
                            $this->session->set_flashdata('success', 'Selamat Datang' . $namaPegawai);
                        }
                        redirect('home');
                    } elseif ($user['level'] == 'Unit' || $user['id_akses'] == '3') {
                        $this->session->set_userdata('logged_in', TRUE);
                        $this->session->set_userdata('id_user', $user['id_user']);
                        $this->session->set_userdata('user_id', $user['user_id']);
                        $this->session->set_userdata('username', $user['username']);
                        $this->session->set_userdata('nama_pegawai', $namaPegawai);
                        $this->session->set_userdata('unit_asal', $nama_unit['nama_unit']);
                        $this->session->set_userdata('id_unit', $user['id_unit']);
                        $this->session->set_userdata('id_jabatan', $user['id_jabatan']);
                        $this->session->set_userdata('level', $user['level']);
                        $this->session->set_userdata('id_akses', $user['id_akses']);
                        $this->session->set_userdata('id_instalasi', $user['id_instalasi']);
                        $this->session->set_userdata('nama_instalasi', $user['nama_instalasi']);
                        $this->session->set_flashdata('success', 'Selamat datang ' . $namaPegawai);
                        redirect('unit/home');
                    } elseif ($user['level'] == 'Super Admin' || $user['id_akses'] == '1') {
                        $this->session->set_userdata('logged_in', TRUE);
                        $this->session->set_userdata('user_id', $user['user_id']);
                        $this->session->set_userdata('id_user', $user['id_user']);
                        $this->session->set_userdata('username', $user['username']);
                        $this->session->set_userdata('nama_pegawai', $namaPegawai);
                        $this->session->set_userdata('unit_asal', $nama_unit['nama_unit']);
                        $this->session->set_userdata('id_unit', $user['id_unit']);
                        $this->session->set_userdata('level', $user['level']);
                        $this->session->set_userdata('id_jabatan', $user['id_jabatan']);
                        $this->session->set_userdata('id_akses', $user['id_akses']);
                        $this->session->set_userdata('id_instalasi', $user['id_instalasi']);
                        $this->session->set_userdata('nama_instalasi', $user['nama_instalasi']);
                        $this->session->set_userdata('detail_kontrak_count', $detailKontrakCount);
                        $this->session->set_flashdata('success', 'Selamat datang ' . $namaPegawai);
                        redirect('home');
                    } elseif ($user['level'] == 'TPHP' || $user['id_akses'] == '4') {
                        $this->session->set_userdata('logged_in', TRUE);
                        $this->session->set_userdata('user_id', $user['user_id']);
                        $this->session->set_userdata('id_user', $user['id_user']);
                        $this->session->set_userdata('username', $user['username']);
                        $this->session->set_userdata('nama_pegawai', $namaPegawai);
                        $this->session->set_userdata('unit_asal', $nama_unit['nama_unit']);
                        $this->session->set_userdata('id_unit', $user['id_unit']);
                        $this->session->set_userdata('level', $user['level']);
                        $this->session->set_userdata('id_jabatan', $user['id_jabatan']);
                        $this->session->set_userdata('id_akses', $user['id_akses']);
                        $this->session->set_userdata('id_instalasi', $user['id_instalasi']);
                        $this->session->set_userdata('nama_instalasi', $user['nama_instalasi']);
                        $this->session->set_flashdata('success', 'Selamat datang ' . $namaPegawai);
                        redirect('home');
                    } elseif ($user['level'] == 'PPK' || $user['id_akses'] == '5') {
                        $this->session->set_userdata('logged_in', TRUE);
                        $this->session->set_userdata('id_user', $user['id_user']);
                        $this->session->set_userdata('username', $user['username']);
                        $this->session->set_userdata('nama_pegawai', $namaPegawai);
                        $this->session->set_userdata('unit_asal', $nama_unit['nama_unit']);
                        $this->session->set_userdata('id_unit', $user['id_unit']);
                        $this->session->set_userdata('id_jabatan', $user['id_jabatan']);
                        $this->session->set_userdata('level', $user['level']);
                        $this->session->set_userdata('id_akses', $user['id_akses']);
                        $this->session->set_userdata('id_instalasi', $user['id_instalasi']);
                        $this->session->set_userdata('nama_instalasi', $user['nama_instalasi']);
                        $this->session->set_flashdata('success', 'Selamat datang ' . $namaPegawai);
                        redirect('home');
                    } elseif ($user['id_akses'] == '6') { //Kepala Instalasi
                        $this->session->set_userdata('logged_in', TRUE);
                        $this->session->set_userdata('id_user', $user['id_user']);
                        $this->session->set_userdata('username', $user['username']);
                        $this->session->set_userdata('nama_pegawai', $namaPegawai);
                        $this->session->set_userdata('unit_asal', $nama_unit['nama_unit']);
                        $this->session->set_userdata('id_unit', $user['id_unit']);
                        $this->session->set_userdata('id_jabatan', $user['id_jabatan']);
                        $this->session->set_userdata('level', $user['level']);
                        $this->session->set_userdata('id_akses', $user['id_akses']);
                        $this->session->set_userdata('id_instalasi', $user['id_instalasi']);
                        $this->session->set_userdata('nama_instalasi', $user['nama_instalasi']);
                        $this->session->set_flashdata('success', 'Selamat datang ' . $namaPegawai);
                        redirect('unit/home');
                    } elseif ($user['id_akses'] == '7') { //Sekre PPK
                        $this->session->set_userdata('logged_in', TRUE);
                        $this->session->set_userdata('id_user', $user['id_user']);
                        $this->session->set_userdata('username', $user['username']);
                        $this->session->set_userdata('nama_pegawai', $namaPegawai);
                        $this->session->set_userdata('unit_asal', $nama_unit['nama_unit']);
                        $this->session->set_userdata('id_unit', $user['id_unit']);
                        $this->session->set_userdata('id_jabatan', $user['id_jabatan']);
                        $this->session->set_userdata('level', $user['level']);
                        $this->session->set_userdata('id_akses', $user['id_akses']);
                        $this->session->set_userdata('id_instalasi', $user['id_instalasi']);
                        $this->session->set_userdata('nama_instalasi', $user['nama_instalasi']);
                        $this->session->set_flashdata('success', 'Selamat datang ' . $namaPegawai);
                        redirect('unit/home');
                    } elseif ($user['id_akses'] == '9') { //SPI
                        $this->session->set_userdata('logged_in', TRUE);
                        $this->session->set_userdata('id_user', $user['id_user']);
                        $this->session->set_userdata('username', $user['username']);
                        $this->session->set_userdata('nama_pegawai', $namaPegawai);
                        $this->session->set_userdata('unit_asal', $nama_unit['nama_unit']);
                        $this->session->set_userdata('id_unit', $user['id_unit']);
                        $this->session->set_userdata('id_jabatan', $user['id_jabatan']);
                        $this->session->set_userdata('level', $user['level']);
                        $this->session->set_userdata('id_akses', $user['id_akses']);
                        $this->session->set_userdata('id_instalasi', $user['id_instalasi']);
                        $this->session->set_userdata('nama_instalasi', $user['nama_instalasi']);
                        $this->session->set_flashdata('success', 'Selamat datang ' . $namaPegawai);
                        redirect('home');
                    } else {
                        $this->session->set_flashdata('error', 'Invalid role.');
                        redirect('auth');
                    }
                } else {
                    $this->session->set_flashdata('error', 'Username atau Password salah.');
                    redirect('auth');
                }
            } else {
                $this->session->set_flashdata('error', 'Username atau Password salah.');
                redirect('auth');
            }
        }
    }


    public function logout()
    {
        $this->session->sess_destroy();

        redirect('auth');
    }
}
