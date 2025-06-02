<?php
class TVShowGenre_model extends CI_Model {

    public function __construct() {
        $this->load->database();
    }

    public function get_by_tvshow($tvShowId) {
        return $this->db->get_where('tvshow_genre', ['tvShowId' => $tvShowId])->result();
    }
}
?>