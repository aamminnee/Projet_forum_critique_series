<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class register extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('model_tvshow');
		$this->load->helper("html");
		$this->load->helper("url");

	}
	public function index(){
		$tvshow = $this->model_tvshow->getTvshow();
		$this->load->view('layout/header');
		$this->load->view('register_view');
		$this->load->view('layout/footer');
	}
}
