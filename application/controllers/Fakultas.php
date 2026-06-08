<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Fakultas extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Proteksi halaman: jika belum login, tendang ke halaman auth
        if (!$this->session->userdata('user')) {
            redirect('auth');
        }
        // Load model fakultas agar bisa dipakai di semua method
        $this->load->model('FakultasModel');
        $this->load->library('form_validation');
    }

    // Halaman Utama: Daftar Fakultas
    public function index() {
        $data['title'] = 'Daftar Fakultas';
        $data['fakultas'] = $this->FakultasModel->getAll();
        
        $this->load->view('layout/header', $data);
        $this->load->view('fakultas/index', $data);
        $this->load->view('layout/footer');
    }

    // Tambah Data
    public function tambah() {
        // Aturan Validasi (ID manual wajib diisi, Nama minimal 3 karakter)
        $this->form_validation->set_rules('fakultas_id', 'ID Fakultas', 'required|numeric|is_unique[fakultas.fakultas_id]');
        $this->form_validation->set_rules('fakultas_name', 'Nama Fakultas', 'required|min_length[3]|max_length[100]');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah Fakultas';
            $data['action'] = site_url('fakultas/tambah');
            $data['button'] = 'Simpan';
            $data['fakultas'] = null; // null karena form tambah kosong

            $this->load->view('layout/header', $data);
            $this->load->view('fakultas/form', $data);
            $this->load->view('layout/footer');
        } else {
            $insert_data = [
                'fakultas_id'   => $this->input->post('fakultas_id'),
                'fakultas_name' => $this->input->post('fakultas_name')
            ];
            $this->FakultasModel->insert($insert_data);
            $this->session->set_flashdata('swal', ['icon' => 'success', 'title' => 'Berhasil!', 'text' => 'Data fakultas berhasil ditambahkan.']);
            redirect('fakultas');
        }
    }

    // Ubah Data
    public function ubah($id) {
        $fakultas = $this->FakultasModel->getById($id);
        if (!$fakultas) {
            $this->session->set_flashdata('swal', ['icon' => 'warning', 'title' => 'Tidak Ditemukan!', 'text' => 'Data tidak ditemukan.']);
            redirect('fakultas');
        }

        $this->form_validation->set_rules('fakultas_name', 'Nama Fakultas', 'required|min_length[3]|max_length[100]');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Ubah Fakultas';
            $data['action'] = site_url('fakultas/ubah/' . $id);
            $data['button'] = 'Update';
            $data['fakultas'] = $fakultas; // lempar data lama untuk repopulate

            $this->load->view('layout/header', $data);
            $this->load->view('fakultas/form', $data);
            $this->load->view('layout/footer');
        } else {
            $update_data = [
                'fakultas_name' => $this->input->post('fakultas_name')
            ];
            $this->FakultasModel->update($id, $update_data);
            $this->session->set_flashdata('swal', ['icon' => 'success', 'title' => 'Berhasil!', 'text' => 'Data fakultas berhasil diubah.']);
            redirect('fakultas');
        }
    }

    // Hapus Data
    public function hapus($id) {
        $fakultas = $this->FakultasModel->getById($id);
        if ($fakultas) {
            $this->FakultasModel->delete($id);
            $this->session->set_flashdata('swal', ['icon' => 'success', 'title' => 'Berhasil!', 'text' => 'Data fakultas berhasil dihapus.']);
        } else {
            $this->session->set_flashdata('swal', ['icon' => 'warning', 'title' => 'Gagal!', 'text' => 'Data tidak ditemukan.']);
        }
        redirect('fakultas'); 
    }
}