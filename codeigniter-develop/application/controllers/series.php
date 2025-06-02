<?php
class series extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Tvshow_model');
        $this->load->model('Poster_model');
        $this->load->model('Season_model');
        $this->load->model('TVShowGenre_model');
        $this->load->model('Genre_model');
        $this->load->model('CommentaireNotationSerie_model');
        $this->load->helper("html");
		$this->load->helper("url");
    }

    public function index($id) {
        $this->load->view('layout/header');
        $show = $this->Tvshow_model->get_by_id($id);
        if (!$show) {
            show_404();
        }
        

        $poster = $this->Poster_model->get($show->posterId);
        $seasons = $this->Season_model->get_by_tvshow($id);
        $links = $this->TVShowGenre_model->get_by_tvshow($id);
        $commentaires = $this->CommentaireNotationSerie_model->get_by_tvshow($id);

        $genres = [];
        foreach ($links as $link) {
            $genre = $this->Genre_model->get_by_id($link->genreId);
            if ($genre) {
                $genres[] = $genre;
            }
        }
    

        $this->load->view('series_view', [
            'show' => $show,
            'poster' => $poster,
            'seasons' => $seasons,
            'genres' => $genres,
            'commentaires' => $commentaires
        ]);
        $this->load->view('layout/footer');
    }
    public function rate() {
        $this->load->model('CommentaireNotationSerie_model');
    
        $tvShowId = $this->input->post('tvShowId');
        $note = $this->input->post('note');
    
        // ID utilisateur temporaire : 1 (à adapter selon session)
        $utilisateurId = 1;
    
        // On vérifie que la note est bien entre 1 et 5
        if ($tvShowId && $note >= 1 && $note <= 5) {
            $this->CommentaireNotationSerie_model->ajouter_note($tvShowId, $utilisateurId, $note);
        }
    
        redirect('series/index/' . $tvShowId);
    }
    
}
?>
