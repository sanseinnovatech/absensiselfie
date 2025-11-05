<?php
class Absensi_model extends CI_Model {
    public function get_all_absensi() {
        return $this->db->get('absensi')->result();
    }

    public function get_absensi_by_matakuliah($matakuliah_id) {
        return $this->db->where('matakuliah_id', $matakuliah_id)->get('absensi')->result();
    }

    public function insert_absensi($data) {
        return $this->db->insert('absensi', $data);
    }
}

?>