<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class FakultasModel extends CI_Model {

    // Ambil semua data fakultas untuk ditampilkan di tabel
    public function getAll() {
        return $this->db->get('fakultas')->result_array();
    }

    // Ambil 1 data fakultas berdasarkan ID (untuk form ubah)
    public function getById($id) {
        return $this->db->get_where('fakultas', ['fakultas_id' => $id])->row_array();
    }

    // Simpan data fakultas baru
    public function insert($data) {
        return $this->db->insert('fakultas', $data);
    }

    // Update data fakultas
    public function update($id, $data) {
        $this->db->where('fakultas_id', $id);
        return $this->db->update('fakultas', $data);
    }

    // Hapus data fakultas
    public function delete($id) {
        $this->db->where('fakultas_id', $id);
        return $this->db->delete('fakultas');
    }
}