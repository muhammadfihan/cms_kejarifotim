<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cmspidum extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_cmspidum');
    }

    public function index()
    {
        $data['konten'] = $this->M_cmspidum->get_data();
        $this->load->view('admin/v_cmspidum', $data);
    }

    public function save()
    {
        $konten = $this->input->post('konten');
        $data = ['konten' => $konten];
        $this->M_cmspidum->save($data);

        $this->session->set_flashdata('success', 'Data berhasil disimpan');
        redirect('admin/cmspidum');
    }
}
