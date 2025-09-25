<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cmspapbb extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_cmspapbb');
    }

    public function index()
    {
        $data['konten'] = $this->M_cmspapbb->get_data();
        $this->load->view('admin/v_cmspapbb', $data);
    }

    public function save()
    {
        $konten = $this->input->post('konten');
        $data = ['konten' => $konten];
        $this->M_cmspapbb->save($data);

        $this->session->set_flashdata('success', 'Data berhasil disimpan');
        redirect('admin/cmspapbb');
    }
}
