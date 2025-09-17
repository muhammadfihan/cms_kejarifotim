<?php

class Pidanaumum extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('m_pengunjung');
        $this->m_pengunjung->count_visitor();
        $this->load->model('m_tulisan');
    }

    public function index()
    {
        $this->load->view('layout/header_home');
        $this->load->view('layout/navbar_home');
        $x['populer'] = $this->m_tulisan->get_tulisan_populer();
        $this->load->view('pages/pidanaumum', $x);
        $this->load->viewå('layout/footer_home');
    }
}