<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Nilai_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // INSERT HEADER
    public function insert_header($id_nilai, $id_mhs, $semester, $id_dosen, $id_kelas) {
        $data = array(
            'id_nilai'   => $id_nilai,
            'id_mhs'     => $id_mhs,
            'semester'   => $semester,
            'id_dosen'   => $id_dosen,
            'id_kelas'   => $id_kelas,
            'tgl_input'  => date('Y-m-d')
        );
        $this->db->insert('nilai_hdrs', $data);
    }

    // INSERT DETAIL
    public function insert() {
        $data = array(
            'id_nilai'  => $this->input->post('id_nilai'),
            'id_mhs'    => $this->input->post('id_mhs'),
            'id_matkul' => $this->input->post('id_matkul'),
            'nilai'     => $this->input->post('nilai')
        );
        $this->db->insert('nilai_dtl', $data);
    }

    // GET ALL
    public function get_all() {
        $this->db->select('nd.id_nilai, m.nim, m.nama, mk.nama_matkul, nd.nilai');
        $this->db->from('nilai_dtl nd');
        $this->db->join('mahasiswa m', 'm.nim = nd.id_mhs');
        $this->db->join('matkul mk', 'mk.id_matkul = nd.id_matkul');
        return $this->db->get()->result();
    }

    // GET BY ID
    public function get_by_id($id) {
        $this->db->select('nd.*, nh.semester, nh.id_dosen, nh.id_kelas');
        $this->db->from('nilai_dtl nd');
        $this->db->join('nilai_hdrs nh', 'nh.id_nilai = nd.id_nilai');
        $this->db->where('nd.id_nilai', $id);
        return $this->db->get()->row();
    }

    // UPDATE
    public function update($id) {
        // Update nilai_dtl
        $data_dtl = array(
            'id_mhs'    => $this->input->post('id_mhs'),
            'id_matkul'=> $this->input->post('id_matkul'),
            'nilai'    => $this->input->post('nilai'),
        );
        $this->db->where('id_nilai', $id);
        $this->db->update('nilai_dtl', $data_dtl);

        // Update nilai_hdrs
        $data_hdr = array(
            'id_mhs'     => $this->input->post('id_mhs'),
            'semester'   => $this->input->post('semester'),
            'id_dosen'   => $this->input->post('id_dosen'),
            'id_kelas'  => $this->input->post('id_kelas'),
            'tgl_input'  => date('Y-m-d')
        );
        $this->db->where('id_nilai', $id);  // id_nilai == id_hdr
        $this->db->update('nilai_hdrs', $data_hdr);
    }

    // DELETE
    public function delete($id) {
        $this->db->where('id_nilai', $id);
        $this->db->delete('nilai_dtl');

        $this->db->where('id_nilai', $id);
        $this->db->delete('nilai_hdrs');
    }

    // FILTER
    public function filter($kategori) {
        $this->db->select('nd.id_nilai, m.nim, m.nama, mk.nama_matkul, nd.nilai');
        $this->db->from('nilai_dtl nd');
        $this->db->join('mahasiswa m', 'm.nim = nd.id_mhs');
        $this->db->join('matkul mk', 'mk.id_matkul = nd.id_matkul');

        if ($kategori === 'lebih') {
            $this->db->where('CAST(nd.nilai AS SIGNED) >', 75);
        } elseif ($kategori === 'kurang') {
            $this->db->where('CAST(nd.nilai AS SIGNED) <=', 75);
        }

        return $this->db->get()->result();
    }

    // DROPDOWN
    public function get_mahasiswa() {
        return $this->db->get('mahasiswa')->result();
    }

    public function get_matkul() {
        return $this->db->get('matkul')->result();
    }

    public function get_dosen() {
        return $this->db->get('dosen')->result();
    }

    public function get_kelas() {
    return $this->db->get('kelas')->result();
    }

    public function update_header($id_nilai) {
        $data = array(
            'semester' => $this->input->post('semester'),
            'id_dosen' => $this->input->post('id_dosen'),
            'id_kelas' => $this->input->post('id_kelas'),
            'tgl_input' => date('Y-m-d')
        );
        $this->db->where('id_nilai', $id_nilai);
        $this->db->update('nilai_hdrs', $data);
    }
    public function count_total() {
    return $this->db->count_all_results('nilai_dtl');
    }
    public function count_lebih() {
    $this->db->where('nilai >', 75);
    return $this->db->count_all_results('nilai_dtl');
    }
    public function count_kurang() {
    $this->db->where('nilai <=', 75);
    return $this->db->count_all_results('nilai_dtl');
    }
}
?>