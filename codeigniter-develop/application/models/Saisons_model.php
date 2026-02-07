<?php
class Saisons_model extends CI_Model {

    public function __construct() {
        $this->load->database();
    }

    public function get_by_tvshow($tvShowId) {
        return $this->db->get_where('season', ['tvShowId' => $tvShowId])->result();
    }
}
?>