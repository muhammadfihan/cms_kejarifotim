<?php

class Struktur extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('m_pengunjung');
        $this->m_pengunjung->count_visitor();
        $this->load->model('m_pegawai');
        $this->load->model('m_tulisan');
        $this->load->model('m_header');
    }

    public function index()
    {
        $this->load->view('layout/header_home');
        $x['header'] = $this->m_header->get_header();
        $x['data'] = $this->m_pegawai->get_all_pegawai();
        $x['populer'] = $this->m_tulisan->get_tulisan_populer();
        $this->load->view('pages/struktur', $x);
        $this->load->view('layout/navbar_home', $x);
        $this->load->view('layout/footer_home');
    }
}
