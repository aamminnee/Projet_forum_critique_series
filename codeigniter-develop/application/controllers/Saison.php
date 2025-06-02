<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Saison extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Tvshow_model');
        $this->load->helper(['html', 'url']);
    }

    public function index() {
        $id_saison = $this->input->get('id');
        if ($id_saison) {
            $data['saison'] = $this->Tvshow_model->get_saison_by_id($id_saison);
            $data['episodes'] = $this->Tvshow_model->get_episodes_by_saison_id($id_saison);
            $this->load->view('layout/header', ['session' => $this->session]);
            $this->load->view('saison_view', $data);
            $this->load->view('layout/footer');
        }
    }
}
