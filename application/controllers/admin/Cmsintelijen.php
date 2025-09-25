<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cmsintelijen extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_cmsintelijen');
    }

    public function index()
    {
        $data['konten'] = $this->M_cmsintelijen->get_data();
        $this->load->view('admin/v_cmsintelijen', $data);
    }

    public function save()
    {
        $konten = $this->input->post('konten');
        $data = ['konten' => $konten];
        $this->M_cmsintelijen->save($data);

        $this->session->set_flashdata('success', 'Data berhasil disimpan');
        redirect('admin/cmsintelijen');
    }
}
