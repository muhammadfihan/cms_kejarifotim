<?php  
class Pengumuman extends CI_Controller{
	function __construct(){
		parent::__construct();
		if(!isset($_SESSION['logged_in'])){
			$url=base_url('administrator');
			redirect($url);
		};
		$this->load->model('m_pengguna');
		$this->load->model('m_pengumuman');
	}


	function index(){
		$x['pengumuman']=$this->m_pengumuman->get_all_pengumuman();
		$this->load->view('admin/v_pengumuman',$x);
	}
	function add_pengumuman(){
		$this->load->view('admin/v_add_pengumuman');
	}
	function get_edit(){
		$kode=$this->uri->segment(4);
		$x['pengumuman']=$this->m_pengumuman->get_pengumuman_by_kode($kode);
		$this->load->view('admin/v_edit_pengumuman',$x);
	}
	function simpan_pengumuman(){
		$nama=strip_tags($this->input->post('xnama'));
		$deskripsi=$this->input->post('xdeskripsi');
		$tempat=$this->input->post('xtempat');
		$waktu=$this->input->post('xwaktu');
		$keterangan=$this->input->post('xketerangan');
		$kode=$this->session->userdata('idadmin');
		$user=$this->m_pengguna->get_pengguna_login($kode);
		$p=$user->row_array();
		$user_id=$p['pengguna_id'];
		$user_nama=$p['pengguna_nama'];
		$this->m_pengumuman->simpan_pengumuman($nama,$deskripsi,$tempat,$waktu,$keterangan,$user_nama);
		echo $this->session->set_flashdata('msg','success');
		redirect('admin/pengumuman');
	}

	function update_pengumuman(){
		$pengumuman_id=$this->input->post('kode');
		$nama=strip_tags($this->input->post('xnama'));
		$deskripsi=$this->input->post('xdeskripsi');
		$tempat=$this->input->post('xtempat');
		$waktu=$this->input->post('xwaktu');
		$keterangan=$this->input->post('xketerangan');
		$kode=$this->session->userdata('idadmin');
		$user=$this->m_pengguna->get_pengguna_login($kode);
		$p=$user->row_array();
		$user_id=$p['pengguna_id'];
		$user_nama=$p['pengguna_nama'];
		$this->m_pengumuman->update_pengumuman($pengumuman_id,$nama,$deskripsi,$tempat,$waktu,$keterangan,$user_nama);
		echo $this->session->set_flashdata('msg','info');
		redirect('admin/pengumuman');
	} 

	function hapus_pengumuman(){
		$kode=$this->input->post('kode');
		$this->m_pengumuman->hapus_pengumuman($kode);
		echo $this->session->set_flashdata('msg','success-hapus');
		redirect('admin/pengumuman');
	}

}