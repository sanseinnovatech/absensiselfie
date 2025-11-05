<?php 
class Mahasiswa extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Absensi_model');
        $this->load->model('Izin_model');
    }

    // Fitur untuk absensi
    public function absensi() {
        // Logika untuk absensi dengan selfie dan geolokasi
        $data = array(
            'mahasiswa_id' => 1, // Gantilah dengan ID mahasiswa yang sedang login
            'matakuliah_id' => $this->input->post('matakuliah_id'),
            'dosen_id' => $this->input->post('dosen_id'),
            'tanggal' => date('Y-m-d'),
            'waktu' => date('H:i:s'),
            'foto_path' => $this->upload_foto(),
            'latitude' => $this->input->post('latitude'),
            'longitude' => $this->input->post('longitude')
        );
        $this->Absensi_model->insert_absensi($data);
        redirect('mahasiswa/absensi');
    }

    private function upload_foto() {
        // Logika untuk meng-upload foto
    }

    // Fitur untuk profil
    public function profil() {
        // Logika untuk menampilkan dan mengedit profil
    }

    // Fitur untuk mengajukan izin
    public function izin() {
        $data = array(
            'mahasiswa_id' => 1, // Gantilah dengan ID mahasiswa yang sedang login
            'dosen_id' => $this->input->post('dosen_id'),
            'alasan' => $this->input->post('alasan'),
            'tanggal' => $this->input->post('tanggal')
        );
        $this->Izin_model->insert_izin($data);
        redirect('mahasiswa/izin');
    }
}

?>