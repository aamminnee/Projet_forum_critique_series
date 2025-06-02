<?php
class Season_model extends CI_Model {

    public function __construct() {
        $this->load->database();
    }

    public function create_table() {
        $query = "CREATE TABLE IF NOT EXISTS season (
            id INT AUTO_INCREMENT PRIMARY KEY,
            tvShowId INT NOT NULL,
            name VARCHAR(255),
            seasonNumber INT,
            posterId INT,
            FOREIGN KEY (tvShowId) REFERENCES tvshow(id)
        )";
        return $this->db->query($query);
    }

    public function get_by_tvshow($tvShowId) {
        return $this->db->get_where('season', ['tvShowId' => $tvShowId])->result();
    }
}