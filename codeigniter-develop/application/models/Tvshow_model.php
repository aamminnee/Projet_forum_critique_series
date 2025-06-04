<?php
class Tvshow_model extends CI_Model {

    public function __construct() {
        $this->load->database();
    }

    public function getAll($filter = 'all') {
        $where_filter = ['recent' => 'ORDER BY release_year DESC', 'all' => ''];
        $query = "SELECT * FROM tvshow " . ($where_filter[$filter] ?? '');
        return $this->db->query($query)->result();
    }

    public function getTvshow(){
		$query = $this->db->query("
			SELECT tvshow.name,tvshow.id,jpeg,
					(SELECT COUNT(*) from season
					 WHERE season.tvShowId = tvshow.id) as nb
			FROM tvshow
			JOIN poster ON tvshow.posterId = poster.id"
	    );
	    return $query->result();
    }

    public function get_serie_by_id($id_tv) {
        $sql = "SELECT * FROM tvshow 
                JOIN poster ON tvshow.posterid = poster.id 
                WHERE tvshow.id = ?";
        return $this->db->query($sql, [$id_tv])->row();
    }

    public function get_saisons_by_tvshow_id($id_tv) {
        $sql = "SELECT s.id, s.name, p.jpeg 
                FROM season s
                JOIN poster p ON s.posterId = p.id
                WHERE s.tvshowId = ?
                ORDER BY s.seasonNumber ASC";
        return $this->db->query($sql, [$id_tv])->result();
    }

    public function get_saison_by_id($id_saison) {
        $sql = "SELECT s.*, p.jpeg, tv.name AS tvshow_name, tv.id AS tvshowid
                FROM season s
                JOIN poster p ON s.posterId = p.id
                JOIN tvshow tv ON s.tvshowId = tv.id
                WHERE s.id = ?";
        return $this->db->query($sql, [$id_saison])->row();
    }
    
    public function get_episodes_by_season_id($id_saison) {
        $sql = "SELECT * FROM episode WHERE seasonId = ? ORDER BY episodeNumber ASC";
        return $this->db->query($sql, [$id_saison])->result();
    }

    public function get_comments_season($id_saison) {
        $query = "SELECT u.name, c.commentaire, c.note
                  FROM comm_note_season c JOIN Utilisateur u
                  ON c.id_utilisateur = u.id
                  WHERE c.id_season = ?";
        return $this->db->query($query, [$id_saison])->result();
    }

    public function get_comments_serie($id_serie) {
        $query = "SELECT u.name, c.commentaire, c.note
                  FROM comm_note_serie c JOIN Utilisateur u
                  ON c.id_utilisateur = u.id
                  WHERE c.id_tvshow = ?";
        return $this->db->query($query, [$id_serie])->result();
    }
    
    public function set_comment_season($id_season, $comment, $note, $id_utilisateur) {
        $query = "INSERT INTO comm_note_season (id_season, id_utilisateur, note, commentaire)
                  VALUES (?, ?, ?, ?)";
        return $this->db->query($query, [$id_season, $id_utilisateur, $note, $comment]);
    }

    public function set_comment_serie($id_serie, $comment, $note, $id_utilisateur) {
        $query = "INSERT INTO comm_note_serie (id_tvshow, id_utilisateur, note, commentaire)
                  VALUES (?, ?, ?, ?)";
        return $this->db->query($query, [$id_serie, $id_utilisateur, $note, $comment]);
    }
    
    public function get_average_note_season($id_season) {
        $query = "SELECT AVG(note) AS average_note FROM comm_note_season WHERE id_season = ?";
        return $this->db->query($query, [$id_season])->row();
    }
    
    public function get_average_note_serie($id_serie) {
        $query = "SELECT AVG(note) AS average_note FROM comm_note_serie WHERE id_tvshow = ?";
        return $this->db->query($query, [$id_serie])->row();
    }

    public function in_table_serie($id_serie, $id_utilisateur) {
        $query = "SELECT 1 FROM comm_note_serie WHERE id_tvshow = ? AND id_utilisateur = ? LIMIT 1";
        $result = $this->db->query($query, [$id_serie, $id_utilisateur]);
        return $result->num_rows() > 0;
    }

    public function in_table_season($id_season, $id_utilisateur) {
        $query = "SELECT 1 FROM comm_note_season WHERE id_season = ? AND id_utilisateur = ? LIMIT 1";
        $result = $this->db->query($query, [$id_season, $id_utilisateur]);
        return $result->num_rows() > 0;
    }

    public function get_genre($id_serie) {
        $query = "SELECT g.name 
                  FROM genre g JOIN tvshow_genre tv ON g.id = tv.genreId
                  WHERE tv.tvShowId = ?";
        return $this->db->query($query, $id_serie)->result();
    }
    
}
?>