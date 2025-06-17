<?php
class CommentaireNotationSerie_model extends CI_Model {

    public function __construct() {
        $this->load->database();
    }

    public function create_table() {
        $query = "CREATE TABLE IF NOT EXISTS commentaire_et_notation_serie (
            id INT AUTO_INCREMENT PRIMARY KEY,
            tvShowId INT NOT NULL,
            utilisateurId INT NOT NULL,
            note INT CHECK (note BETWEEN 0 AND 20),
            commentaire VARCHAR(500),
            FOREIGN KEY (tvShowId) REFERENCES tvshow(id),
            FOREIGN KEY (utilisateurId) REFERENCES utilisateur(id)
        )";
        return $this->db->query($query);
    }

    public function get_all() {
        return $this->db->get('commentaire_et_notation_serie')->result();
    }
}
?>
