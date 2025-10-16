<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Cek username dan password
    public function cek_login($username, $password) {
        $this->db->where('username', $username);
        $user = $this->db->get('users')->row();

        // Jika user ditemukan dan password cocok
        if ($user && password_verify($password, $user->password)) {
            return $user; // login berhasil
        } else {
            return false; // gagal login
        }
    }
}