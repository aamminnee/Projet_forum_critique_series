<?php
class CommentaireNotationSeason_model extends CI_Model {

    public function __construct() {
        $this->load->database();
    }

    public function create_table() {
        $query = "CREATE TABLE IF NOT EXISTS commentaire_et_notation_season (
            id INT AUTO_INCREMENT PRIMARY KEY,
            seasonId INT NOT NULL,
            utilisateurId INT NOT NULL,
            note INT CHECK (note BETWEEN 0 AND 20),
            commentaire VARCHAR(500),
            FOREIGN KEY (seasonId) REFERENCES season(id),
            FOREIGN KEY (utilisateurId) REFERENCES utilisateur(id)
        )";
        return $this->db->query($query);
    }

    public function get_all() {
        return $this->db->get('commentaire_et_notation_season')->result();
    }
}
?>