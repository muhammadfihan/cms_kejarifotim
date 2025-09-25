<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cmsdatun extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_cmsdatun');
    }

    public function index()
    {
        $data['konten'] = $this->M_cmsdatun->get_data();
        $this->load->view('admin/v_cmsdatun', $data);
    }

    public function save()
    {
        $konten = $this->input->post('konten');
        $data = ['konten' => $konten];
        $this->M_cmsdatun->save($data);

        $this->session->set_flashdata('success', 'Data berhasil disimpan');
        redirect('admin/cmsdatun');
    }
}
