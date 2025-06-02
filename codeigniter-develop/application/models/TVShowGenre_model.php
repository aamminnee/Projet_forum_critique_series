<?php
class TVShowGenre_model extends CI_Model {

    public function __construct() {
        $this->load->database();
    }

    public function create_table() {
        $query = "CREATE TABLE IF NOT EXISTS tvshow_genre (
            id INT AUTO_INCREMENT PRIMARY KEY,
            tvShowId INT NOT NULL,
            genreId INT NOT NULL,
            FOREIGN KEY (tvShowId) REFERENCES tvshow(id),
            FOREIGN KEY (genreId) REFERENCES genre(id)
        )";
        return $this->db->query($query);
    }

    public function get_by_tvshow($tvShowId) {
        return $this->db->get_where('tvshow_genre', ['tvShowId' => $tvShowId])->result();
    }
}