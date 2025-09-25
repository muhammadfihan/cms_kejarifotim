<?php
class Visimisi extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model('m_pengunjung');
		$this->m_pengunjung->count_visitor();
		$this->load->model('m_tulisan');
		$this->load->model('m_header');
	}

	function index()
	{
		$x['header'] = $this->m_header->get_header();
		$this->load->view('layout/header_home');
		$this->load->view('layout/navbar_home', $x);
		$x['populer'] = $this->m_tulisan->get_tulisan_populer();
		$this->load->view('pages/visimisi', $x);
		$this->load->view('layout/footer_home');
	}
}
