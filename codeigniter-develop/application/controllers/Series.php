<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Series extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Tvshow_model'); 
        $this->load->helper(['html', 'url']);
    }

    public function index() {
        $option = ['options' => ['min_range' => 1, 'max_range' => 89]];
        $id_tv = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, $option);
        if ($id_tv === false) {
            redirect(site_url('tvshow'));
        }

        
        $data['serie'] = $this->Tvshow_model->get_serie_by_id($id_tv);
        $data['saisons'] = $this->Tvshow_model->get_saisons_by_tvshow_id($id_tv);

        if (!$data['serie']) {
            redirect(site_url('tvshow'));
        }

        $data['comment'] = $this->traiter_formulaire_commentaire($id_tv);
        $data['comments'] = $this->Tvshow_model->get_comments_serie($id_tv);

        $data['session'] = $this->session;
        $data['genre'] = $this->Tvshow_model->get_genre($id_tv);
        $data['average_note'] = $this->Tvshow_model->get_average_note_serie($id_tv);

        $id_utilisateur = $this->session->userdata('id');
        if ($id_utilisateur) {
            $data['in_table_serie'] = $this->Tvshow_model->in_table_serie($id_tv, $id_utilisateur);
        } else {
            $data['in_table_serie'] = false;
        }



        $this->load->view('layout/header');
        $this->load->view('series_view', $data);
        $this->load->view('layout/footer');
    }



    private function traiter_formulaire_commentaire($id_tv) {
        if ($this->session->userdata('name')) {
            $note = (int) $this->input->post('note');
            $commentaire = trim((string) $this->input->post('commentaire'));
            $id_utilisateur = $this->session->userdata('id');
    
            if ($note >= 1 && $note <= 5 && !empty($commentaire)) {
                $this->Tvshow_model->set_comment_serie($id_tv, $commentaire, $note, $id_utilisateur);
                redirect('series?id=' . $id_tv);
                exit;
            }
    
            return $commentaire;
        }
    
        return null;
    }
    
}
