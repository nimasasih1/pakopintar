<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class App extends CI_Controller {
	public function __construct(){
		parent::__construct();
		// GET MODEL 
		$this->load->model('mtc');
		$this->load->helper('url');
		$this->load->library('email');	
		// CHECK SESSION
		if(empty($this->session->userdata('sessid'))) {
			redirect(base_url());
			return 0;
		}
	}

	public function dashboard(){
		$this->load->view('dashboard');
	}
}