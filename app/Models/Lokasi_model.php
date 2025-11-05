<?php 
class Lokasi_model extends CI_Model {
    public function get_all_lokasi() {
        return $this->db->get('lokasi')->result();
    }

    public function insert_lokasi($data) {
        return $this->db->insert('lokasi', $data);
    }

    public function update_lokasi($id, $data) {
        return $this->db->where('id', $id)->update('lokasi', $data);
    }

    public function delete_lokasi($id) {
        return $this->db->where('id', $id)->delete('lokasi');
    }
}

?>