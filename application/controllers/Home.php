<?php
class Home extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model('m_tulisan');
		$this->load->model('m_pegawai');
		$this->load->model('m_pengumuman');
		$this->load->model('m_pengunjung');
		$this->load->model('m_hero');
		$this->load->model('m_header');
		$this->load->model('m_main');
		$this->load->model('m_end');
		$this->load->model('m_layanan');
		$this->m_pengunjung->count_visitor();
	}
	function index()
	{
		$x['post'] = $this->m_tulisan->get_post_home();
		$x['data'] = $this->m_pegawai->get_all_pegawai();
		$x['pengumuman'] = $this->m_pengumuman->get_pengumuman();
		$x['header'] = $this->m_header->get_header();
		$x['hero'] = $this->m_hero->get_hero();
		$x['main'] = $this->m_main->get_main();
		$x['end'] = $this->m_end->get_end();
		$x['layanan'] = $this->m_layanan->get_all();
		$this->load->view('layout/header_home', $x);
		$this->load->view('layout/navbar_home', $x);
		$this->load->view('pages/index', $x);
		$this->load->view('layout/footer_home', $x);
	}
}
