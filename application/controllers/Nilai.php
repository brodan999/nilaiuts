<?php
class Nilai extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Nilai_model');
        $this->load->helper(['url', 'form']);
        $this->load->library('form_validation');
        $this->load->library(['form_validation', 'session']);
        $this->load->library('session');
    }

    public function index() {
        $data['nilai'] = $this->Nilai_model->get_all();
        $data['mahasiswa'] = $this->Nilai_model->get_mahasiswa();
        $data['matkul'] = $this->Nilai_model->get_matkul();
        $data['dosen'] = $this->Nilai_model->get_dosen();
        $data['kelas'] = $this->Nilai_model->get_kelas();
        $data['count_semua'] = count($data['nilai']);
        $data['count_lebih'] = count(array_filter($data['nilai'], fn($n) => $n->nilai > 75));
        $data['count_kurang'] = count(array_filter($data['nilai'], fn($n) => $n->nilai <= 75));
        $this->load->view('nilai_view', $data);
    }

    public function insert() {
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $this->form_validation->set_rules('id_nilai', 'ID Nilai', 'required');
            $this->form_validation->set_rules('id_mhs', 'Mahasiswa', 'required');
            $this->form_validation->set_rules('id_matkul', 'Mata Kuliah', 'required');
            $this->form_validation->set_rules('nilai', 'Nilai', 'required|numeric');
            $this->form_validation->set_rules('semester', 'Semester', 'required');
            $this->form_validation->set_rules('id_dosen', 'Dosen', 'required');
            $this->form_validation->set_rules('id_kelas', 'Kelas', 'required');

            if ($this->form_validation->run() === FALSE) {
                $this->index(); // reload form with errors
            } else {
                // Tangkap data dari input form
                $id_nilai  = $this->input->post('id_nilai');
                $id_mhs    = $this->input->post('id_mhs');
                $semester  = $this->input->post('semester');
                $id_dosen  = $this->input->post('id_dosen');
                $id_kelas  = $this->input->post('id_kelas');

                // Simpan ke tabel header
                $this->Nilai_model->insert_header($id_nilai, $id_mhs, $semester, $id_dosen, $id_kelas);

                // Simpan ke tabel detail
                $this->Nilai_model->insert();
                $this->session->set_flashdata('success', 'Data berhasil ditambahkan');

                redirect('nilai');
            }
        } else {
            redirect('nilai');
        }
    }
    public function edit($id) {
        $data['nilai'] = $this->Nilai_model->get_by_id($id);
        $data['mahasiswa'] = $this->Nilai_model->get_mahasiswa();
        $data['matkul'] = $this->Nilai_model->get_matkul();
        $data['dosen'] = $this->Nilai_model->get_dosen();
        $data['kelas'] = $this->Nilai_model->get_kelas();
        $this->load->view('edit_nilai_view', $data);
    }

    public function update($id) {
        $this->Nilai_model->update($id);
        $this->Nilai_model->update_header($id);
        $this->session->set_flashdata('success', 'Data berhasil diubah');
        redirect('nilai');
    }

    public function delete($id) {
        $this->Nilai_model->delete($id);
        $this->session->set_flashdata('success', 'Data berhasil dihapus');
        redirect('nilai');
    }
    public function filter($kategori = 'semua') {
        if ($kategori === 'lebih') {
            $data['nilai'] = $this->Nilai_model->filter('lebih');
        } elseif ($kategori === 'kurang') {
            $data['nilai'] = $this->Nilai_model->filter('kurang');
        } else {
            $data['nilai'] = $this->Nilai_model->get_all();
        }

        $data['count_semua'] = count($data['nilai']);
        $data['count_lebih'] = count(array_filter($data['nilai'], fn($n) => $n->nilai > 75));
        $data['count_kurang'] = count(array_filter($data['nilai'], fn($n) => $n->nilai <= 75));
        $data['mahasiswa'] = $this->Nilai_model->get_mahasiswa();
        $data['matkul'] = $this->Nilai_model->get_matkul();
        $data['dosen'] = $this->Nilai_model->get_dosen();
        $data['kelas'] = $this->Nilai_model->get_kelas();
        $this->load->view('nilai_view', $data);
    }
}
?>