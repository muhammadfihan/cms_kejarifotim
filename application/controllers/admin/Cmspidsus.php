<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cmspidsus extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_cmspidsus');
    }

    public function index()
    {
        $data['konten'] = $this->M_cmspidsus->get_data();
        $this->load->view('admin/v_cmspidsus', $data);
    }

    public function save()
    {
        $konten = $this->input->post('konten');
        $data = ['konten' => $konten];
        $this->M_cmspidsus->save($data);

        $this->session->set_flashdata('success', 'Data berhasil disimpan');
        redirect('admin/cmspidsus');
    }
}
