<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tvshow extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->library('session');
		$this->load->model('tvshow_model');
		$this->load->helper("html");
		$this->load->helper("url");
	}

	public function index(){
		$tvshow = $this->tvshow_model->getTvshow();
		$this->load->view('layout/header');
		$this->load->view('tvshow_list',['tvshow'=>$tvshow]);
		$this->load->view('layout/footer');
	}

	public function tri_selection() {
		$genre = $this->input->get('type');
		$recherche = $this->input->get('search');
		$note = (int)$this->input->get('note');
	
		if (!empty($recherche)) {
			$recherche_by_name = $this->tvshow_model->getTvshow_by_name($recherche);
			if ($recherche_by_name === null) {
				redirect('tvshow');
			} else {
				redirect('Series?id=' . $recherche_by_name->id);
			}						
		} else {
			if (!empty($genre) && empty($note)) {
				$par_genre = $this->tvshow_model->getTvshow_by_genre($genre);
				$this->load->view('layout/header');
				$this->load->view('tvshow_list', ['tvshow' => $par_genre]);
				$this->load->view('layout/footer');
			} elseif (!empty($note) && empty($genre)) {
				$par_note = $this->tvshow_model->getTvshow_by_note($note);
				$this->load->view('layout/header');
				$this->load->view('tvshow_list', ['tvshow' => $par_note]);
				$this->load->view('layout/footer');
			} elseif (!empty($note) && !empty($genre)) {
				$par_genre = $this->tvshow_model->getTvshow_by_genre($genre);
				$par_note = $this->tvshow_model->getTvshow_by_note($note);
				$filtre = $this->tvshow_model->get_assertion_filter($par_note, $par_genre);
				$this->load->view('layout/header');
				$this->load->view('tvshow_list', ['tvshow' => $filtre]);
				$this->load->view('layout/footer');
			} else {
				redirect(site_url('tvshow'));
			}
		}
	}
	
}
?>