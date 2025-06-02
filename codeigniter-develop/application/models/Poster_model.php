<?php
class Poster_model extends CI_Model {

    public function __construct() {
        $this->load->database();
    }

    public function create_table() {
        $query = "CREATE TABLE IF NOT EXISTS poster (
            id INT AUTO_INCREMENT PRIMARY KEY,
            jpeg BLOB
        )";
        return $this->db->query($query);
    }

    public function get($id) {
        return $this->db->get_where('poster', ['id' => $id])->row();
    }
}