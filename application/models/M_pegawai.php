<?php
class M_pegawai extends CI_Model{

	function get_all_pegawai(){
		$hsl=$this->db->query("SELECT tbl_pegawai.*,DATE_FORMAT(pegawai_tanggal,'%d %M %Y') AS tanggal FROM tbl_pegawai ORDER BY pegawai_id DESC");
		return $hsl;
	} 
	
	function simpan_pegawai($judul,$isi,$user_nama,$gambar){
		$hsl=$this->db->query("INSERT INTO tbl_pegawai (pegawai_judul,pegawai_deskripsi,pegawai_author,pegawai_image) VALUES ('$judul','$isi','$user_nama','$gambar')");
		return $hsl;
	}

	function get_pegawai_by_kode($kode){
		$hsl=$this->db->query("SELECT * FROM tbl_pegawai WHERE pegawai_id='$kode'");
		return $hsl;
	}

	function update_pegawai($pegawai_id,$judul,$isi,$user_nama,$gambar){
		$hsl=$this->db->query("UPDATE tbl_pegawai SET pegawai_judul='$judul',pegawai_deskripsi='$isi',pegawai_author='$user_nama',pegawai_image='$gambar' WHERE pegawai_id='$pegawai_id'");
		return $hsl;
	}

	function update_pegawai_tanpa_img($pegawai_id,$judul,$isi,$user_nama){
		$hsl=$this->db->query("UPDATE tbl_pegawai SET pegawai_judul='$judul',pegawai_deskripsi='$isi',pegawai_author='$user_nama' WHERE pegawai_id='$pegawai_id'");
		return $hsl;
	}

	function hapus_pegawai($kode){
		$hsl=$this->db->query("DELETE FROM tbl_pegawai WHERE pegawai_id='$kode'");
		return $hsl;
	}


	//Frontend
	function get_pegawai(){
		$hsl=$this->db->query("SELECT tbl_pegawai.*,DATE_FORMAT(pegawai_tanggal,'%d %M %Y') AS tanggal FROM tbl_pegawai ORDER BY pegawai_id DESC");
		return $hsl;
	}

	function get_pegawai_per_page($offset,$limit){
		$hsl=$this->db->query("SELECT tbl_pegawai.*,DATE_FORMAT(pegawai_tanggal,'%d %M %Y') AS tanggal FROM tbl_pegawai ORDER BY pegawai_id DESC LIMIT $offset,$limit");
		return $hsl;
	}
}