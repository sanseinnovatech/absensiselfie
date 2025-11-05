<?php 
class Mahasiswa_model extends CI_Model {
    public function get_all_mahasiswa() {
        return $this->db->get('mahasiswa')->result();
    }

    public function insert_mahasiswa($data) {
        return $this->db->insert('mahasiswa', $data);
    }

    public function update_mahasiswa($id, $data) {
        return $this->db->where('id', $id)->update('mahasiswa', $data);
    }

    public function delete_mahasiswa($id) {
        return $this->db->where('id', $id)->delete('mahasiswa');
    }
}

?>