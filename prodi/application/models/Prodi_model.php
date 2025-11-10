<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Prodi_model extends CI_Model {

    public function get_all_prodi() {
        return $this->db->order_by('id_prodi', 'ASC')->get('prodi')->result();
    }

    public function insert_prodi($data) {
        return $this->db->insert('prodi', $data);
    }

    public function get_prodi_by_id($id) {
        return $this->db->get_where('prodi', array('id_prodi' => $id))->row();
    }

    public function update_prodi($id, $data) {
        $this->db->where('id_prodi', $id);
        return $this->db->update('prodi', $data);
    }

    public function delete_prodi($id) {
        $this->db->where('id_prodi', $id);
        return $this->db->delete('prodi');
    }
}
