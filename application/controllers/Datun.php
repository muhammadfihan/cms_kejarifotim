<?php
class Datun extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model('m_pengunjung');
		$this->m_pengunjung->count_visitor();
		$this->load->model('m_tulisan');
		$this->load->model('m_header');
		$this->load->model('m_end');
		$this->load->model('m_cmsdatun');
	}

	function index()
	{
		$this->load->view('layout/header_home');
		$x['end'] = $this->m_end->get_end();
		$x['konten'] = $this->m_cmsdatun->get_data();
		$x['populer'] = $this->m_tulisan->get_tulisan_populer();
		$x['header'] = $this->m_header->get_header();
		$this->load->view('layout/navbar_home', $x);
		$this->load->view('pages/datun', $x);
		$this->load->view('layout/footer_home');
	}
}
