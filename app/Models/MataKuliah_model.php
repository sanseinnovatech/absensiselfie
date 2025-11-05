<?php 
class MataKuliah_model extends CI_Model {
    public function get_all_matakuliah() {
        return $this->db->get('matakuliah')->result();
    }

    public function insert_matakuliah($data) {
        return $this->db->insert('matakuliah', $data);
    }

    public function update_matakuliah($id, $data) {
        return $this->db->where('id', $id)->update('matakuliah', $data);
    }

    public function delete_matakuliah($id) {
        return $this->db->where('id', $id)->delete('matakuliah');
    }
}

?>