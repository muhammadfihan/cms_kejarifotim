<?php 
class M_pengumuman extends CI_Model{

	function get_all_pengumuman(){
		$hsl=$this->db->query("SELECT tbl_pengumuman.*,DATE_FORMAT(pengumuman_tanggal,'%d %M %Y') AS tanggal FROM tbl_pengumuman ORDER BY pengumuman_id DESC");
		return $hsl;
	} 
	
	function simpan_pengumuman($nama,$deskripsi,$tempat,$waktu,$keterangan,$user_nama){
		$hsl=$this->db->query("INSERT INTO tbl_pengumuman (pengumuman_nama,pengumuman_deskripsi,pengumuman_tempat,pengumuman_waktu,pengumuman_keterangan,pengumuman_author) VALUES ('$nama','$deskripsi','$tempat','$waktu','$keterangan','$user_nama')");
		return $hsl;
	}

	function get_pengumuman_by_kode($kode){
		$hsl=$this->db->query("SELECT * FROM tbl_pengumuman WHERE pengumuman_id='$kode'");
		return $hsl;
	}

	function update_pengumuman($pengumuman_id,$nama,$deskripsi,$tempat,$waktu,$keterangan,$user_nama){
		$hsl=$this->db->query("UPDATE tbl_pengumuman SET pengumuman_nama='$nama',pengumuman_deskripsi='$deskripsi',pengumuman_tempat='$tempat',pengumuman_waktu='$waktu',pengumuman_keterangan='$keterangan',pengumuman_author='$user_nama' WHERE pengumuman_id='$pengumuman_id'");
		return $hsl;
	}
	
	function hapus_pengumuman($kode){
		$hsl=$this->db->query("DELETE FROM tbl_pengumuman WHERE pengumuman_id='$kode'");
		return $hsl;
	}


	//Frontend
	function get_pengumuman(){
		$hsl=$this->db->query("SELECT tbl_pengumuman.*,DATE_FORMAT(pengumuman_tanggal,'%d %M %Y') AS tanggal FROM tbl_pengumuman ORDER BY pengumuman_id DESC limit 2");
		return $hsl;
	}

	function get_pengumuman_per_page($offset,$limit){
		$hsl=$this->db->query("SELECT tbl_pengumuman.*,DATE_FORMAT(pengumuman_tanggal,'%d %M %Y') AS tanggal FROM tbl_pengumuman ORDER BY pengumuman_id DESC LIMIT $offset,$limit");
		return $hsl;
	}
}