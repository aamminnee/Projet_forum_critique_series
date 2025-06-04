<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Saison extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Tvshow_model'); 
        $this->load->helper(['html', 'url']);
    }

    public function index() {
        $id_saison = $this->input->get('id', true);
        if (!is_numeric($id_saison)) {
            redirect(site_url('tvshow'));
        }

        $data['saison'] = $this->Tvshow_model->get_saison_by_id($id_saison);
        if (!$data['saison']) {
            show_404();
        }

        $data['episodes'] = $this->Tvshow_model->get_episodes_by_season_id($id_saison);
        $data['comment'] = $this->traiter_formulaire_commentaire($id_saison);
        $data['comments'] = $this->Tvshow_model->get_comments_season($id_saison);
        $data['genre'] = $this->Tvshow_model->get_genre($data['saison']->tvShowId);
        $data['average_note'] = $this->Tvshow_model->get_average_note_season($id_saison);
        $data['session'] = $this->session;

        $id_utilisateur = $this->session->userdata('id');
        $data['in_table_saison'] = $id_utilisateur
            ? $this->Tvshow_model->in_table_season($id_saison, $id_utilisateur)
            : false;

        $this->load->view('layout/header');
        $this->load->view('saison_view', $data);
        $this->load->view('layout/footer');
    }

    private function traiter_formulaire_commentaire($id_saison) {
        if ($this->session->userdata('name')) {
            $note = (int) $this->input->post('note');
            $commentaire = trim((string) $this->input->post('commentaire'));
            $id_utilisateur = $this->session->userdata('id');

            if ($note >= 1 && $note <= 5 && !empty($commentaire)) {
                if (!$this->Tvshow_model->in_table_season($id_saison, $id_utilisateur)) {
                    $this->Tvshow_model->set_comment_season($id_saison, $commentaire, $note, $id_utilisateur);
                    redirect('saison?id=' . $id_saison);
                    exit;
                }
            }

            return $commentaire;
        }

        return null;
    }
}
