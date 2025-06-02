<?php
class Utilisateur_model extends CI_Model {

    public function __construct() {
        $this->load->database();
    }

    public function login($name, $password) {
        $user = $this->db->get_where('Utilisateur', ['name' => $name])->row();
        if ($user && password_verify($password, $user->password)) {
            return $user;
        }
        return false;
    }    

    public function in_table($name) {
        $query = $this->db->get_where('Utilisateur', ['name' => $name]);
        return $query->num_rows() > 0;
    }

    public function insert_utilisateur($name, $password) {
        $data = ['name' => $name, 'password' => password_hash($password, PASSWORD_DEFAULT)];
        return $this->db->insert('Utilisateur', $data);
    }
}
?>
