<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Series extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->library('session');
		$this->load->model('Tvshow_model'); 
		$this->load->helper(['html', 'url']);
	}

	public function index(){
        $id_tv = $this->input->get('id');
        if ($id_tv) {
            $data['serie'] = $this->Tvshow_model->get_serie_by_id($id_tv);
            $data['saisons'] = $this->Tvshow_model->get_saisons_by_tvshow_id($id_tv);
            if ($data['serie']) {
                $this->load->view('layout/header');
                $this->load->view('series_view', $data);
                $this->load->view('layout/footer');
            }
        }
    }
}
?>
