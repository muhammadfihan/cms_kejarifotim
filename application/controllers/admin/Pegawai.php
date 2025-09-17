<?php
class Pegawai extends CI_Controller{
	function __construct(){
		parent::__construct();
		if(!isset($_SESSION['logged_in'])){
			$url=base_url('administrator');
			redirect($url);
		};
		$this->load->model('m_pengguna');
		$this->load->model('m_pegawai');
		$this->load->library('upload');
	}


	function index(){
		$x['data']=$this->m_pegawai->get_all_pegawai();
		$this->load->view('admin/v_pegawai',$x);
	}
	function add_pegawai(){
		$this->load->view('admin/v_add_pegawai');
	}
	function get_edit(){
		$kode=$this->uri->segment(4);
		$x['data']=$this->m_pegawai->get_pegawai_by_kode($kode);
		$this->load->view('admin/v_edit_pegawai',$x);
	}
	function simpan_pegawai(){
				$config['upload_path'] = './assets/images/'; //path folder
	            $config['allowed_types'] = 'gif|jpg|png|jpeg|bmp'; //type yang dapat diakses bisa anda sesuaikan
	            $config['encrypt_name'] = TRUE; //nama yang terupload nantinya

	            $this->upload->initialize($config);
	            if(!empty($_FILES['filefoto']['name']))
	            {
	            	if ($this->upload->do_upload('filefoto'))
	            	{
	            		$gbr = $this->upload->data();
	                        //Compress Image
	            		$config['image_library']='gd2';
	            		$config['source_image']='./assets/images/'.$gbr['file_name'];
	            		$config['create_thumb']= FALSE;
	            		$config['maintain_ratio']= FALSE;
	            		$config['quality']= '60%';
	            		$config['new_image']= './assets/images/'.$gbr['file_name'];
	            		$this->load->library('image_lib', $config);
	            		$this->image_lib->resize();

	            		$gambar=$gbr['file_name'];
	            		$judul=strip_tags($this->input->post('xjudul'));
	            		$isi=$this->input->post('xisi');
	            		$kode=$this->session->userdata('idadmin');
	            		$user=$this->m_pengguna->get_pengguna_login($kode);
	            		$p=$user->row_array();
	            		$user_id=$p['pengguna_id'];
	            		$user_nama=$p['pengguna_nama'];
	            		$this->m_pegawai->simpan_pegawai($judul,$isi,$user_nama,$gambar);
	            		echo $this->session->set_flashdata('msg','success');
	            		redirect('admin/pegawai');
	            	}else{
	            		echo $this->session->set_flashdata('msg','warning');
	            		redirect('admin/pegawai');
	            	}

	            }else{
	            	redirect('admin/pegawai');
	            }

	        }

	        function update_pegawai(){

	            $config['upload_path'] = './assets/images/'; //path folder
	            $config['allowed_types'] = 'gif|jpg|png|jpeg|bmp'; //type yang dapat diakses bisa anda sesuaikan
	            $config['encrypt_name'] = TRUE; //nama yang terupload nantinya

	            $this->upload->initialize($config);
	            if(!empty($_FILES['filefoto']['name']))
	            {
	            	if ($this->upload->do_upload('filefoto'))
	            	{
	            		$gbr = $this->upload->data();
	                        //Compress Image
	            		$config['image_library']='gd2';
	            		$config['source_image']='./assets/images/'.$gbr['file_name'];
	            		$config['create_thumb']= FALSE;
	            		$config['maintain_ratio']= FALSE;
	            		$config['quality']= '60%';
	            		$config['new_image']= './assets/images/'.$gbr['file_name'];
	            		$this->load->library('image_lib', $config);
	            		$this->image_lib->resize();

	            		$gambar=$gbr['file_name'];
	            		$pegawai_id=$this->input->post('kode');
	            		$judul=strip_tags($this->input->post('xjudul'));
	            		$isi=$this->input->post('xisi');
	            		$kode=$this->session->userdata('idadmin');
	            		$user=$this->m_pengguna->get_pengguna_login($kode);
	            		$p=$user->row_array();
	            		$user_id=$p['pengguna_id'];
	            		$user_nama=$p['pengguna_nama'];
	            		$this->m_pegawai->update_pegawai($pegawai_id,$judul,$isi,$user_nama,$gambar);
	            		echo $this->session->set_flashdata('msg','info');
	            		redirect('admin/pegawai');

	            	}else{
	            		echo $this->session->set_flashdata('msg','warning');
	            		redirect('admin/pegawai');
	            	}

	            }else{
	            	$pegawai_id=$this->input->post('kode');
	            	$judul=strip_tags($this->input->post('xjudul'));
	            	$isi=$this->input->post('xisi');
	            	$kode=$this->session->userdata('idadmin');
	            	$user=$this->m_pengguna->get_pengguna_login($kode);
	            	$p=$user->row_array();
	            	$user_id=$p['pengguna_id'];
	            	$user_nama=$p['pengguna_nama'];
	            	$this->m_pegawai->update_pegawai_tanpa_img($pegawai_id,$judul,$isi,$user_nama);
	            	echo $this->session->set_flashdata('msg','info');
	            	redirect('admin/pegawai');
	            } 

	        }

	        function hapus_pegawai(){
	        	$kode=$this->input->post('kode');
	        	$gambar=$this->input->post('gambar');
	        	$path='./assets/images/'.$gambar;
	        	unlink($path);
	        	$this->m_pegawai->hapus_pegawai($kode);
	        	echo $this->session->set_flashdata('msg','success-hapus');
	        	redirect('admin/pegawai');
	        }

	    }