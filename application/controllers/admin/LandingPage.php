<?php
class LandingPage extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		if (!isset($_SESSION['logged_in'])) {
			$url = base_url('administrator');
			redirect($url);
		};
		$this->load->model('m_header');
		$this->load->model('m_hero');
		$this->load->model('m_main');
		$this->load->model('m_end');
		$this->load->model('M_layanan');
	}


	function index()
	{
		$data['tbl_header'] = $this->m_header->get_header();
		$data['tbl_hero'] = $this->m_hero->get_hero();
		$data['tbl_main'] = $this->m_main->get_main();
		$data['tbl_end'] = $this->m_end->get_end();
		$data['layanan'] = $this->M_layanan->get_all();
		$this->load->view('admin/cms/v_landing_page', $data);
	}

	public function update()
	{
		$nama_instansi = $this->input->post('nama_instansi', true);
		$updateData = ['nama_instansi' => $nama_instansi];

		if (!empty($_FILES['logo']['name'])) {
			$config['upload_path']   = FCPATH . 'uploads/';
			$config['allowed_types'] = 'jpg|jpeg|png';
			$config['max_size']      = 2048;
			$config['file_name']     = time() . '_' . $_FILES['logo']['name'];

			$this->load->library('upload', $config);

			if ($this->upload->do_upload('logo')) {
				$uploadData = $this->upload->data();
				$updateData['logo'] = $uploadData['file_name'];
			} else {
				$this->session->set_flashdata('error', $this->upload->display_errors());
				redirect('admin/landingpage');
			}
		}

		// cek apakah ada data di tbl_header
		$cek = $this->db->get('tbl_header')->row();

		if ($cek) {
			// hapus logo lama kalau upload baru
			if (!empty($updateData['logo']) && $cek->logo && file_exists(FCPATH . 'uploads/' . $cek->logo)) {
				unlink(FCPATH . 'uploads/' . $cek->logo);
			}
			$this->m_header->update_header($updateData, $cek->id);
		} else {
			$this->m_header->insert_header($updateData);
		}

		$this->session->set_flashdata('success', 'Data Berhasil Disimpan');
		redirect('admin/landingpage');
	}

	public function delete_header($id = 1)
	{
		$this->load->model('M_header');

		if ($this->M_header->delete_header($id)) {
			$this->session->set_flashdata('success', 'Data header berhasil dihapus');
		} else {
			$this->session->set_flashdata('error', 'Gagal menghapus data header');
		}

		redirect('admin/landingpage');
	}

	public function update_hero()
	{
		$title    = $this->input->post('title', true);
		$subtitle = $this->input->post('subtitle', false);

		$updateData = [
			'title'    => $title,
			'subtitle' => $subtitle
		];

		// === Upload Logo ===
		if (!empty($_FILES['logo']['name'])) {
			$config['upload_path']   = FCPATH . 'uploads/';
			$config['allowed_types'] = 'jpg|jpeg|png';
			$config['max_size']      = 2048;
			$config['file_name']     = time() . '_logo_' . $_FILES['logo']['name'];

			$this->load->library('upload', $config);

			if ($this->upload->do_upload('logo')) {
				$uploadData = $this->upload->data();
				$updateData['logo'] = $uploadData['file_name'];
			} else {
				$this->session->set_flashdata('error', strip_tags($this->upload->display_errors()));
				redirect('admin/landingpage');
			}
		}

		// === Upload Background Hero ===
		if (!empty($_FILES['bghero']['name'])) {
			$config['upload_path']   = FCPATH . 'uploads/';
			$config['allowed_types'] = 'jpg|jpeg|png';
			$config['max_size']      = 4096;
			$config['file_name']     = time() . '_bghero_' . $_FILES['bghero']['name'];

			$this->load->library('upload', $config);

			if ($this->upload->do_upload('bghero')) {
				$uploadData = $this->upload->data();
				$updateData['bghero'] = $uploadData['file_name'];
			} else {
				$this->session->set_flashdata('error', strip_tags($this->upload->display_errors()));
				redirect('admin/landingpage');
			}
		}

		// cek apakah ada data di tbl_hero
		$cek = $this->db->get('tbl_hero')->row();

		if ($cek) {
			// hapus logo lama kalau upload baru
			if (!empty($updateData['logo']) && $cek->logo && file_exists(FCPATH . 'uploads/' . $cek->logo)) {
				unlink(FCPATH . 'uploads/' . $cek->logo);
			}
			// hapus background lama kalau upload baru
			if (!empty($updateData['bghero']) && $cek->bghero && file_exists(FCPATH . 'uploads/' . $cek->bghero)) {
				unlink(FCPATH . 'uploads/' . $cek->bghero);
			}
			$this->m_hero->update_hero($updateData, $cek->id);
		} else {
			$this->m_hero->insert_hero($updateData);
		}

		$this->session->set_flashdata('success', 'Data Berhasil Disimpan');
		redirect('admin/landingpage');
	}
	public function delete_hero($id)
	{
		if ($this->m_hero->delete_hero($id)) {
			$this->session->set_flashdata('success', 'Data hero berhasil dihapus');
		} else {
			$this->session->set_flashdata('error', 'Gagal menghapus data hero');
		}
		redirect('admin/landingpage');
	}
	public function update_main()
	{
		$updateData = [];

		// === upload gambar jika ada ===
		if (!empty($_FILES['gambar_kajari']['name'])) {
			$config['upload_path']   = FCPATH . 'uploads/';
			$config['allowed_types'] = 'jpg|jpeg|png';
			$config['max_size']      = 2048;
			$config['file_name']     = time() . '_' . $_FILES['gambar_kajari']['name'];

			$this->load->library('upload', $config);

			if ($this->upload->do_upload('gambar_kajari')) {
				$uploadData = $this->upload->data();
				$updateData['gambar_kajari'] = $uploadData['file_name'];
			} else {
				$this->session->set_flashdata('error', strip_tags($this->upload->display_errors()));
				redirect('admin/landingpage');
				return; // penting biar gak lanjut
			}
		}

		// cek apakah sudah ada data di tabel
		$cek = $this->db->get('tbl_main')->row();

		if ($cek) {
			// === kalau ada data dan ada file baru, hapus lama ===
			if (!empty($updateData['gambar_kajari']) && $cek->gambar_kajari && file_exists(FCPATH . 'uploads/' . $cek->gambar_kajari)) {
				unlink(FCPATH . 'uploads/' . $cek->gambar_kajari);
			}

			// hanya update kalau ada data baru
			if (!empty($updateData)) {
				$this->m_main->update_main($updateData, $cek->id);
			}
		} else {
			// === kalau tidak ada data, insert hanya kalau ada data ===
			if (!empty($updateData)) {
				$this->m_main->insert_main($updateData);
			}
		}

		$this->session->set_flashdata('success', 'Data Berhasil Disimpan');
		redirect('admin/landingpage');
	}
	public function delete_main($id)
	{
		if ($this->m_main->delete_main($id)) {
			$this->session->set_flashdata('success', 'Data main berhasil dihapus');
		} else {
			$this->session->set_flashdata('error', 'Gagal menghapus data main');
		}
		redirect('admin/landingpage');
	}

	public function update_end()
	{
		$updateData = [];

		// === Upload Gambar 1 ===
		if (!empty($_FILES['gambar1']['name'])) {
			$config['upload_path']   = FCPATH . 'uploads/';
			$config['allowed_types'] = 'jpg|jpeg|png';
			$config['max_size']      = 2048;
			$config['file_name']     = time() . '_g1_' . $_FILES['gambar1']['name'];

			$this->load->library('upload', $config);

			if ($this->upload->do_upload('gambar1')) {
				$uploadData = $this->upload->data();
				$updateData['gambar1'] = $uploadData['file_name'];
			} else {
				$this->session->set_flashdata('error', strip_tags($this->upload->display_errors()));
				redirect('admin/landingpage');
			}
		}

		// === Upload Gambar 2 ===
		if (!empty($_FILES['gambar2']['name'])) {
			$config['upload_path']   = FCPATH . 'uploads/';
			$config['allowed_types'] = 'jpg|jpeg|png';
			$config['max_size']      = 2048;
			$config['file_name']     = time() . '_g2_' . $_FILES['gambar2']['name'];

			$this->load->library('upload', $config);

			if ($this->upload->do_upload('gambar2')) {
				$uploadData = $this->upload->data();
				$updateData['gambar2'] = $uploadData['file_name'];
			} else {
				$this->session->set_flashdata('error', strip_tags($this->upload->display_errors()));
				redirect('admin/landingpage');
			}
		}

		// === Cek apakah sudah ada data di tbl_end ===
		$cek = $this->db->get('tbl_end')->row();

		if ($cek) {
			// kalau ada data, hapus file lama jika ada file baru
			if (!empty($updateData['gambar1'])) {
				if ($cek->gambar1 && file_exists(FCPATH . 'uploads/' . $cek->gambar1)) {
					unlink(FCPATH . 'uploads/' . $cek->gambar1);
				}
			}
			if (!empty($updateData['gambar2'])) {
				if ($cek->gambar2 && file_exists(FCPATH . 'uploads/' . $cek->gambar2)) {
					unlink(FCPATH . 'uploads/' . $cek->gambar2);
				}
			}

			// update data
			$this->m_end->update_end($updateData, $cek->id);
		} else {
			// kalau tidak ada data, insert baru
			$this->m_end->insert_end($updateData);
		}

		$this->session->set_flashdata('success', 'Data Berhasil Disimpan');
		redirect('admin/landingpage');
	}

	public function delete_end($id)
	{
		if ($this->m_end->delete_end($id)) {
			$this->session->set_flashdata('success', 'Data end berhasil dihapus');
		} else {
			$this->session->set_flashdata('error', 'Gagal menghapus data end');
		}
		redirect('admin/landingpage');
	}
	public function update_layanan()
	{
		$layanan    = $this->input->post('layanan', true);
		$link = $this->input->post('link', true);

		$updateData = [
			'layanan'    => $layanan,
			'link' => $link
		];

		// === Upload Logo ===
		if (!empty($_FILES['logo']['name'])) {
			$config['upload_path']   = FCPATH . 'uploads/';
			$config['allowed_types'] = 'jpg|jpeg|png';
			$config['max_size']      = 2048;
			$config['file_name']     = time() . '_logo_' . $_FILES['logo']['name'];

			$this->load->library('upload', $config);

			if ($this->upload->do_upload('logo')) {
				$uploadData = $this->upload->data();
				$updateData['logo'] = $uploadData['file_name'];
			} else {
				$this->session->set_flashdata('error', strip_tags($this->upload->display_errors()));
				redirect('admin/landingpage');
			}
		}


		// cek apakah ada data di tbl_hero
		$cek = $this->db->get('tbl_hero')->row();

		if ($cek) {
			// hapus logo lama kalau upload baru
			if (!empty($updateData['logo']) && $cek->logo && file_exists(FCPATH . 'uploads/' . $cek->logo)) {
				unlink(FCPATH . 'uploads/' . $cek->logo);
			}
			$this->m_hero->update_hero($updateData, $cek->id);
		} else {
			$this->m_hero->insert_hero($updateData);
		}

		$this->session->set_flashdata('success', 'Data Berhasil Disimpan');
		redirect('admin/landingpage');
	}
}
