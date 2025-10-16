<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Preform extends CI_Controller {
	public function __construct(){
		parent::__construct();
		$this->load->helper('url');
		$this->load->library('email');

		$this->wa 							= $this->load->database('wa', TRUE);
		$this->sessdata 					= $this->session->userdata('sess_userdata_pakopintar');
		$uid 								= $this->sessdata['id'];

		$this->load->model('app_model');

		$this->data['list_notifications']	= $this->db->query("SELECT * from notifications WHERE user_id = '$uid'  limit 15")->result_array();
		$this->data['unread_notifications']	= $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$uid'  ")->row()->n_unread;


		if(empty($this->session->userdata('sess_userdata_pakopintar'))) {
			redirect(base_url('auth/login'));
			return 0;
		}	
	}

	public function index(){
		
	}

}