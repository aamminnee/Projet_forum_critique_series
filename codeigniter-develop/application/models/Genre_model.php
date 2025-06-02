<?php
class Genre_model extends CI_Model {

    public function __construct() {
        $this->load->database();
    }

    public function create_table() {
        $query = "CREATE TABLE IF NOT EXISTS genre (
            id INT AUTO_INCREMENT PRIMARY KEY,
            genre VARCHAR(25) NOT NULL
        )";
        return $this->db->query($query);
    }

    public function get_all() {
        return $this->db->get('genre')->result();
    }
	public function get_by_id($id) {
		return $this->db->get_where('genre', ['id' => $id])->row();
	}

}
