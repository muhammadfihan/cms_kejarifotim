<?php

class Pidanaumum extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('m_pengunjung');
        $this->m_pengunjung->count_visitor();
        $this->load->model('m_tulisan');
        $this->load->model('m_header');
        $this->load->model('m_end');
        $this->load->model('m_cmspidum');
    }

    public function index()
    {
        $this->load->view('layout/header_home');
        $x['end'] = $this->m_end->get_end();
        $x['header'] = $this->m_header->get_header();
        $x['konten'] = $this->m_cmspidum->get_data();
        $this->load->view('layout/navbar_home', $x);
        $x['populer'] = $this->m_tulisan->get_tulisan_populer();
        $this->load->view('pages/pidanaumum', $x);
        $this->load->view('layout/footer_home');
    }
}
