<?php
class Episode_model extends CI_Model {

    public function __construct() {
        $this->load->database();
    }

    public function create_table() {
        $query = "CREATE TABLE IF NOT EXISTS episode (
            id INT AUTO_INCREMENT PRIMARY KEY,
            seasonId INT NOT NULL,
            name VARCHAR(255),
            episodeNumber INT,
            overview TEXT,
            FOREIGN KEY (seasonId) REFERENCES season(id)
        )";
        return $this->db->query($query);
    }

    public function get_by_season($seasonId) {
        return $this->db->get_where('episode', ['seasonId' => $seasonId])->result();
    }
}
?>