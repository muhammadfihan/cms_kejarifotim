<?php
class M_cmspidum extends CI_Model
{

    private $table = "tbl_cmspidum";

    public function get_data()
    {
        return $this->db->get($this->table)->row(); // hanya ambil 1 baris
    }

    public function save($data)
    {
        $cek = $this->db->get($this->table)->row();
        if ($cek) {
            // update
            return $this->db->update($this->table, $data, ['id' => $cek->id]);
        } else {
            // insert
            return $this->db->insert($this->table, $data);
        }
    }
}
