<?php 
class Dosen extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Mahasiswa_model');
        $this->load->model('Absensi_model');
        $this->load->model('Izin_model');
    }

    // Fitur untuk mengelola data mahasiswa
    public function mahasiswa() {
        $data['mahasiswa'] = $this->Mahasiswa_model->get_all_mahasiswa();
        $this->load->view('dosen/mahasiswa', $data);
    }

    public function add_mahasiswa() {
        $data = array(
            'nama' => $this->input->post('nama'),
            'semester' => $this->input->post('semester'),
            'jurusan' => $this->input->post('jurusan')
        );
        $this->Mahasiswa_model->insert_mahasiswa($data);
        redirect('dosen/mahasiswa');
    }

    public function edit_mahasiswa($id) {
        $data = array(
            'nama' => $this->input->post('nama'),
            'semester' => $this->input->post('semester'),
            'jurusan' => $this->input->post('jurusan')
        );
        $this->Mahasiswa_model->update_mahasiswa($id, $data);
        redirect('dosen/mahasiswa');
    }

    public function delete_mahasiswa($id) {
        $this->Mahasiswa_model->delete_mahasiswa($id);
        redirect('dosen/mahasiswa');
    }

    // Fitur untuk mengelola data absensi per mata kuliah
    public function absensi($matakuliah_id) {
        $data['absensi'] = $this->Absensi_model->get_absensi_by_matakuliah($matakuliah_id);
        $this->load->view('dosen/absensi', $data);
    }

    // Fitur untuk mengelola data izin mahasiswa
    public function izin() {
        $dosen_id = 1; // Gantilah dengan ID dosen yang sedang login
        $data['izin'] = $this->Izin_model->get_izin_by_dosen($dosen_id);
        $this->load->view('dosen/izin', $data);
    }

    public function update_izin($id, $status) {
        $data = array('status' => $status);
        $this->Izin_model->update_izin($id, $data);
        redirect('dosen/izin');
    }
}

?>