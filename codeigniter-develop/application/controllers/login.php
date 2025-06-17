<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->library('session');
        $this->load->helper(['html', 'url']);
        $this->load->model('Utilisateur_model');
    }

    public function index(){
        $this->load->view('layout/header', ['session' => $this->session]);
        $this->load->view('login_view');
        $this->load->view('layout/footer');
    }

    public function verifier(){
        $name = $this->input->post('pseudo');
        $password = $this->input->post('mdp');
        $user = $this->Utilisateur_model->login($name, $password);
        if ($user) {
            $this->session->set_userdata('name', $name);
            $this->session->set_userdata('id', $user->id);
            redirect('tvshow');
        } else {
            $data['error'] = "Échec de la connexion.";
            $this->load->view('layout/header');
            $this->load->view('login_view', $data);
            $this->load->view('layout/footer');
        }
    }

    public function deconnecter() {
        $this->load->library('session');
        $this->session->sess_destroy();
        redirect('tvshow');
    }

}
?>