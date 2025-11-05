<?php 
class Dosen_model extends CI_Model {
    public function get_all_dosen() {
        return $this->db->get('dosen')->result();
    }

    public function insert_dosen($data) {
        return $this->db->insert('dosen', $data);
    }

    public function update_dosen($id, $data) {
        return $this->db->where('id', $id)->update('dosen', $data);
    }

    public function delete_dosen($id) {
        return $this->db->where('id', $id)->delete('dosen');
    }
}

?>