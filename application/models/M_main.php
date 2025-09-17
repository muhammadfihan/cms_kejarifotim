<?php
class M_main extends CI_Model
{

    private $table = "tbl_main";

    public function get_main()
    {
        return $this->db->get($this->table)->row();
    }

    public function update_main($data, $id = 1)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }
    public function insert_main($data)
    {
        return $this->db->insert($this->table, $data);
    }
    public function delete_main($id)
    {
        $old = $this->db->get_where($this->table, ['id' => $id])->row();

        if ($old) {
            if (!empty($old->gambar_kajari) && file_exists(FCPATH . 'uploads/' . $old->gambar_kajari)) {
                unlink(FCPATH . 'uploads/' . $old->gambar_kajari);
            }
            return $this->db->delete($this->table, ['id' => $id]);
        }
        return false;
    }
}
