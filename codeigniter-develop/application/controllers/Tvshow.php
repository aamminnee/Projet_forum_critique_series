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

}
