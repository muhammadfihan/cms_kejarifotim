<?php
class M_header extends CI_Model
{

    private $table = "tbl_header";

    public function get_header()
    {
        return $this->db->get($this->table)->row();
    }

    public function update_header($data, $id = 1)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }
    public function insert_header($data)
    {
        return $this->db->insert($this->table, $data);
    }
    public function delete_header($id = 1)
    {
        // ambil data lama dulu (misalnya ada file logo)
        $old = $this->db->get_where($this->table, ['id' => $id])->row();

        if ($old && !empty($old->logo) && file_exists(FCPATH . 'uploads/' . $old->logo)) {
            unlink(FCPATH . 'uploads/' . $old->logo); // hapus file logo
        }

        return $this->db->delete($this->table, ['id' => $id]);
    }
}
