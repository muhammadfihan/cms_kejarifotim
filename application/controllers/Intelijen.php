<?php
class Intelijen extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model('m_pengunjung');
		$this->m_pengunjung->count_visitor();
		$this->load->model('m_tulisan');
		$this->load->model('m_header');
		$this->load->model('m_end');
		$this->load->model('m_cmsintelijen');
	}

	function index()
	{
		$this->load->view('layout/header_home');
		$x['konten'] = $this->m_cmsintelijen->get_data();
		$x['header'] = $this->m_header->get_header();
		$x['end'] = $this->m_end->get_end();
		$this->load->view('layout/navbar_home', $x);
		$x['populer'] = $this->m_tulisan->get_tulisan_populer();
		$this->load->view('pages/intelijen', $x);
		$this->load->view('layout/footer_home');
	}
}
