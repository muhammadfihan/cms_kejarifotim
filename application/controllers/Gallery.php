<?php
class Gallery extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model('m_galeri');
		$this->load->model('m_album');
		$this->load->model('m_pengunjung');
		$this->load->model('m_header');
		$this->m_pengunjung->count_visitor();
	}

	function index()
	{
		$x['header'] = $this->m_header->get_header();
		$x['alb'] = $this->m_album->get_all_album();
		$x['data'] = $this->m_galeri->get_all_galeri();
		$this->load->view('layout/header_home');
		$this->load->view('layout/navbar_home', $x);
		$this->load->view('pages/gallery', $x);
		$this->load->view('layout/footer_home');
	}
}
