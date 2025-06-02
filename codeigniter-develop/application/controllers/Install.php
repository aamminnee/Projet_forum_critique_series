<?php
class Install extends CI_Controller {

    public function index() {
        $this->load->model('Tvshow_model');
        $this->load->model('Utilisateur_model');
        $this->load->model('Season_model');
        $this->load->model('Episode_model');
        $this->load->model('Genre_model');
        $this->load->model('Poster_model');
        $this->load->model('TVShowGenre_model');
        $this->load->model('CommentaireNotationSerie_model');
        $this->load->model('CommentaireNotationSeason_model');

        $this->Tvshow_model->create_table();
        $this->Utilisateur_model->create_table();
        $this->Season_model->create_table();
        $this->Episode_model->create_table();
        $this->Genre_model->create_table();
        $this->Poster_model->create_table();
        $this->TVShowGenre_model->create_table();
        $this->CommentaireNotationSerie_model->create_table();
        $this->CommentaireNotationSeason_model->create_table();

        echo "✅ Toutes les tables ont été créées avec succès.";
    }
}
