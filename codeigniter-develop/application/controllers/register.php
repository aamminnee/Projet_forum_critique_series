<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Register extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->library('session');
		$this->load->model('Utilisateur_model');
		$this->load->helper(["html", "url"]);
	}

	public function index(){
		$this->load->view('layout/header', ['session' => $this->session]);
		$this->load->view('register_view');
		$this->load->view('layout/footer');
	}

	public function creer_utilisateur() {
		$name = $this->input->post('pseudo');
		$password = $this->input->post('mdp');
		$password2 = $this->input->post('mdp2');
		if ($password === $password2) {
			if (!$this->Utilisateur_model->in_table($name)) {
				$this->Utilisateur_model->insert_utilisateur($name, $password);
				redirect('login');
			} else {
				echo "Le compte existe déjà";
			}
		} else {
			echo "Les mots de passe sont différents";
		}
	}
}
?>
