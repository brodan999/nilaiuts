<?php
class Auth_model extends CI_Model {
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_user($username) {
        return $this->db->get_where('users', ['username' => $username])->row();
    }
}
?>
