<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tvshow extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('model_tvshow');
		$this->load->helper("html");
		$this->load->helper("url");

	}
	public function index(){
		$tvshow = $this->model_tvshow->getTvshow();
		$this->load->view('layout/header');
		$this->load->view('tvshow_list',['tvshow'=>$tvshow]);
		$this->load->view('layout/footer');
	}
	public function series($id = null) {
		if ($id === null) {
			show_404();
		}
	
		$this->load->model('Model_tvshow');
		$data['show'] = $this->Model_tvshow->get_show_by_id($id);
	
		if ($data['show'] === null) {
			show_404();
		}
	
		$this->load->view('series', $data); // appelle la vue "series"
	}
	
	
}
