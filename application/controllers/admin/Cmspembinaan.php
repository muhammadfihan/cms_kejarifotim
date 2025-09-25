<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cmspembinaan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_cmspembinaan');
    }

    public function index()
    {
        $data['konten'] = $this->M_cmspembinaan->get_data();
        $this->load->view('admin/v_cmspembinaan', $data);
    }

    public function save()
    {
        $konten = $this->input->post('konten');
        $data = ['konten' => $konten];
        $this->M_cmspembinaan->save($data);

        $this->session->set_flashdata('success', 'Data berhasil disimpan');
        redirect('admin/cmspembinaan');
    }
}
