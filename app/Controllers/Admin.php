<?php 
class Admin extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Dosen_model');
        $this->load->model('MataKuliah_model');
        $this->load->model('Mahasiswa_model');
        $this->load->model('Lokasi_model');
        $this->load->model('Izin_model');
        $this->load->model('Absensi_model');
    }

    // Fitur untuk mengelola data dosen
    public function dosen() {
        $data['dosen'] = $this->Dosen_model->get_all_dosen();
        $this->load->view('admin/dosen', $data);
    }

    public function add_dosen() {
        $data = array(
            'nip' => $this->input->post('nip'),
            'nama' => $this->input->post('nama')
        );
        $this->Dosen_model->insert_dosen($data);
        redirect('admin/dosen');
    }

    public function edit_dosen($id) {
        $data = array(
            'nip' => $this->input->post('nip'),
            'nama' => $this->input->post('nama')
        );
        $this->Dosen_model->update_dosen($id, $data);
        redirect('admin/dosen');
    }

    public function delete_dosen($id) {
        $this->Dosen_model->delete_dosen($id);
        redirect('admin/dosen');
    }

    // Fitur untuk mengelola data mata kuliah
    public function matakuliah() {
        $data['matakuliah'] = $this->MataKuliah_model->get_all_matakuliah();
        $this->load->view('admin/matakuliah', $data);
    }

    public function add_matakuliah() {
        $data = array(
            'kode' => $this->input->post('kode'),
            'nama' => $this->input->post('nama'),
            'semester' => $this->input->post('semester')
        );
        $this->MataKuliah_model->insert_matakuliah($data);
        redirect('admin/matakuliah');
    }

    public function edit_matakuliah($id) {
        $data = array(
            'kode' => $this->input->post('kode'),
            'nama' => $this->input->post('nama'),
            'semester' => $this->input->post('semester')
        );
        $this->MataKuliah_model->update_matakuliah($id, $data);
        redirect('admin/matakuliah');
    }

    public function delete_matakuliah($id) {
        $this->MataKuliah_model->delete_matakuliah($id);
        redirect('admin/matakuliah');
    }

    // Fitur untuk mengelola data mahasiswa
    public function mahasiswa() {
        $data['mahasiswa'] = $this->Mahasiswa_model->get_all_mahasiswa();
        $this->load->view('admin/mahasiswa', $data);
    }

    public function add_mahasiswa() {
        $data = array(
            'nama' => $this->input->post('nama'),
            'semester' => $this->input->post('semester'),
            'jurusan' => $this->input->post('jurusan')
        );
        $this->Mahasiswa_model->insert_mahasiswa($data);
        redirect('admin/mahasiswa');
    }

    public function edit_mahasiswa($id) {
        $data = array(
            'nama' => $this->input->post('nama'),
            'semester' => $this->input->post('semester'),
            'jurusan' => $this->input->post('jurusan')
        );
        $this->Mahasiswa_model->update_mahasiswa($id, $data);
        redirect('admin/mahasiswa');
    }

    public function delete_mahasiswa($id) {
        $this->Mahasiswa_model->delete_mahasiswa($id);
        redirect('admin/mahasiswa');
    }

    // Fitur untuk mengelola data lokasi
    public function lokasi() {
        $data['lokasi'] = $this->Lokasi_model->get_all_lokasi();
        $this->load->view('admin/lokasi', $data);
    }

    public function add_lokasi() {
        $data = array(
            'nama' => $this->input->post('nama'),
            'latitude' => $this->input->post('latitude'),
            'longitude' => $this->input->post('longitude')
        );
        $this->Lokasi_model->insert_lokasi($data);
        redirect('admin/lokasi');
    }

    public function edit_lokasi($id) {
        $data = array(
            'nama' => $this->input->post('nama'),
            'latitude' => $this->input->post('latitude'),
            'longitude' => $this->input->post('longitude')
        );
        $this->Lokasi_model->update_lokasi($id, $data);
        redirect('admin/lokasi');
    }

    public function delete_lokasi($id) {
        $this->Lokasi_model->delete_lokasi($id);
        redirect('admin/lokasi');
    }

    // Fitur untuk merekap data izin
    public function izin() {
        $data['izin'] = $this->Izin_model->get_all_izin();
        $this->load->view('admin/izin', $data);
    }

    // Fitur untuk merekap data absensi per tanggal
    public function absensi() {
        $data['absensi'] = $this->Absensi_model->get_all_absensi();
        $this->load->view('admin/absensi', $data);
    }
}

?>