<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model 
{

    // Ambil data mahasiswa + nama_prodi
    public function lihatdata()
    {
        $this->db->select('mahasiswa.*, prodi.nama_prodi');
        $this->db->from('mahasiswa');
        $this->db->join('prodi', 'prodi.id_prodi = mahasiswa.id_prodi', 'left');
        return $this->db->get()->result();
    }

    // Simpan data
    public function simpan($data)
    {
        return $this->db->insert('mahasiswa', $data);
    }

    // Ambil data berdasarkan ID (Untuk edit)
    public function getById($id)
    {
        $this->db->select('mahasiswa.*, prodi.nama_prodi');
        $this->db->from('mahasiswa');
        $this->db->join('prodi', 'prodi.id_prodi = mahasiswa.id_prodi', 'left');
        $this->db->where('mahasiswa.id_mahasiswa', $id);
        return $this->db->get()->row();
    }

    // Update data
    public function perbaharui($id, $data)
    {
        return $this->db->update('mahasiswa', $data, ['id_mahasiswa' => $id]);
    }

    // Hapus data
    public function hapus($id)
    {
        return $this->db->delete('mahasiswa', ['id_mahasiswa' => $id]);
    }
}
