<?php
class M_end extends CI_Model
{

    private $table = "tbl_end";

    public function get_end()
    {
        return $this->db->get($this->table)->row();
    }

    public function update_end($data, $id)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }
    public function insert_end($data)
    {
        return $this->db->insert($this->table, $data);
    }
    public function delete_end($id)
    {
        $old = $this->db->get_where($this->table, ['id' => $id])->row();

        if ($old) {
            if (!empty($old->gambar1) && file_exists(FCPATH . 'uploads/' . $old->gambar1)) {
                unlink(FCPATH . 'uploads/' . $old->gambar1);
            }
            if (!empty($old->gambar2) && file_exists(FCPATH . 'uploads/' . $old->gambar2)) {
                unlink(FCPATH . 'uploads/' . $old->gambar2);
            }
            return $this->db->delete($this->table, ['id' => $id]);
        }
        return false;
    }
}
