<?php
class Tvshow_model extends CI_Model {

    public function __construct() {
        $this->load->database();
    }

    public function create_table() {
        $query = "CREATE TABLE IF NOT EXISTS tvshow (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            summary TEXT,
            release_year INT,
            posterId INT
        )";
        return $this->db->query($query);
    }

    public function getAll($filter = 'all') {
        $where_filter = ['recent' => 'ORDER BY release_year DESC', 'all' => ''];
        $query = "SELECT * FROM tvshow " . ($where_filter[$filter] ?? '');
        return $this->db->query($query)->result();
    }
	public function get_by_id($id) {
		return $this->db->get_where('tvshow', ['id' => $id])->row();
	}

}
