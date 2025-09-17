<?php 
class About extends CI_Controller{
	function __construct(){
		parent::__construct();
		$this->load->model('m_pengunjung');
		$this->m_pengunjung->count_visitor();
	}

	function index(){
		$this->load->view('layout/header_home');
		$this->load->view('layout/navbar_home');
		$this->load->view('pages/about');
		$this->load->view('layout/footer_home');
	}
}