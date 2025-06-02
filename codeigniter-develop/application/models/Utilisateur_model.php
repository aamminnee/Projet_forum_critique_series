<?php
class Utilisateur_model extends CI_Model {

    public function __construct() {
        $this->load->database();
    }

    public function create_table() {
        $query = "CREATE TABLE IF NOT EXISTS utilisateur (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(20) NOT NULL,
            password VARCHAR(20) NOT NULL
        )";
        return $this->db->query($query);
    }

    public function login($name, $password) {
        return $this->db->get_where('utilisateur', [
            'name' => $name,
            'password' => $password
        ])->row();
    }
}