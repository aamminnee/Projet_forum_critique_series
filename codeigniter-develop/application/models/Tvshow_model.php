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
    
    public function get_episodes_by_saison_id($id_saison) {
        $sql = "SELECT * FROM episode WHERE seasonId = ? ORDER BY episodeNumber ASC";
        return $this->db->query($sql, [$id_saison])->result();
    }
    
}
?>