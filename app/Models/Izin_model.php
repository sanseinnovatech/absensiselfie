<?php 
class Izin_model extends CI_Model {
    public function get_all_izin() {
        return $this->db->get('izin')->result();
    }

    public function get_izin_by_dosen($dosen_id) {
        return $this->db->where('dosen_id', $dosen_id)->get('izin')->result();
    }

    public function insert_izin($data) {
        return $this->db->insert('izin', $data);
    }

    public function update_izin($id, $data) {
        return $this->db->where('id', $id)->update('izin', $data);
    }
}

?>