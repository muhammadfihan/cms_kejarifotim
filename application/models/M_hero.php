<?php
class M_hero extends CI_Model
{

    private $table = "tbl_hero";

    public function get_hero()
    {
        return $this->db->get($this->table)->row();
    }

    public function update_hero($data, $id = 1)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function insert_hero($data)
    {
        return $this->db->insert($this->table, $data);
    }
    public function delete_hero($id)
    {
        $old = $this->db->get_where($this->table, ['id' => $id])->row();

        if ($old) {
            // hapus logo
            if (!empty($old->logo) && file_exists(FCPATH . 'uploads/' . $old->logo)) {
                unlink(FCPATH . 'uploads/' . $old->logo);
            }
            // hapus background hero
            if (!empty($old->bghero) && file_exists(FCPATH . 'uploads/' . $old->bghero)) {
                unlink(FCPATH . 'uploads/' . $old->bghero);
            }
            // hapus record
            return $this->db->delete($this->table, ['id' => $id]);
        }
        return false;
    }
}
