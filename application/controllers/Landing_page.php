<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Landing_page extends CI_Controller {
	public function __construct(){
		parent::__construct();
		$this->load->helper('url');

	}

	public function index(){
		
		if (empty($this->session->userdata('sess_userdata_pakopintar'))) {
			$this->load->view('landing_page');
		}else{
			$this->check_role();
		}
	}

	public function check_role() {
		$r = $_SESSION['sess_userdata_pakopintar']['role_id'];
    	if($r =='1' || $r =='2' || $r =='5'){ //Akses admin
            redirect('admin');	            
        }else if($r=='4' || $r=='3'){ //akses user
            redirect('app');
        }
	}

	public function news() {
		$this->load->view('pako_news');
	}

	public function ngode() {
		$this->load->view('ngode');
	}

	
}