<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Prodi extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Prodi_model');
        $this->load->helper('url');
        $this->load->library('session');
    }

    public function index() {
        $data['prodi'] = $this->Prodi_model->get_all_prodi();
        $this->load->view('prodi/index', $data);
    }

    public function tambah() {
        $this->load->view('prodi/tambah');
    }

    public function simpan() {
        $data = array(
            'kode_prodi' => $this->input->post('kode_prodi'),
            'nama_prodi' => $this->input->post('nama_prodi')
        );
        $this->Prodi_model->insert_prodi($data);
        $this->session->set_flashdata('success', 'Data berhasil disimpan.');
        redirect('prodi');
    }

    public function edit($id) {
        $data['prodi'] = $this->Prodi_model->get_prodi_by_id($id);
        if (!$data['prodi']) {
            show_404();
        }
        $this->load->view('prodi/edit', $data);
    }

    public function update() {
        $id = $this->input->post('id_prodi');
        $data = array(
            'kode_prodi' => $this->input->post('kode_prodi'),
            'nama_prodi' => $this->input->post('nama_prodi')
        );
        $this->Prodi_model->update_prodi($id, $data);
        $this->session->set_flashdata('success', 'Data berhasil diupdate.');
        redirect('prodi');
    }

    public function hapus($id) {
        $this->Prodi_model->delete_prodi($id);
        $this->session->set_flashdata('success', 'Data berhasil dihapus.');
        redirect('prodi');
    }
}
