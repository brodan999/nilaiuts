<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Auth_model');
        $this->load->library('session');
        $this->load->helper(['url', 'form']);
    }

    public function login() {
        if ($this->input->post()) {
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            $user = $this->Auth_model->get_user($username);

            if ($user && password_verify($password, $user->password)) {
                // Simpan data user ke session
                $this->session->set_userdata([
                    'username'      => $user->username,
                    'nama_lengkap'  => $user->nama_lengkap,
                    'logged_in'     => true
                ]);
                redirect('nilai');
            } else {
                $this->session->set_flashdata('error', 'Username atau password salah.');
                redirect('auth/login');
            }
        } else {
            $this->load->view('login_view');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}