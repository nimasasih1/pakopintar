<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

function __construct(){
	parent::__construct();
	$this->load->library('session');
	$this->load->library('form_validation');		
	$this->load->model('authapp');

	if($this->session->userdata('sessid') == null){

	}
}

	function index(){
		echo "string";
		return false;

		if (empty($this->session->userdata('sessid'))) {
			$this->login();
		}
	}

	function login(){
		
		$data=array(
			'message_display' => '',
			'message_logout' => ''
		);

        $username=htmlspecialchars($this->input->post('username',TRUE),ENT_QUOTES);
        $password=md5($this->input->post('password'));

        if (!empty($username)) {
	        $cek_login=$this->authapp->auth_login($username,$password);
	        if($cek_login->num_rows() > 0){ // cek data
				$data=$cek_login->row_array();
	    		$this->session->set_userdata('sesslogin',TRUE);
		        if($data['auth']=='1'){ //Akses admin
		            $this->session->set_userdata('sesslvl','1');
		            $this->session->set_userdata('sessid',$data['id_users']);
		            $this->session->set_userdata('sessname',$data['nama']);
		            $this->session->set_userdata('sessusr',$data['npk']);
		            $this->session->set_userdata('sesspwsd',$data['password']);
		            redirect('admin');	            
		         	// }elseif ($data['auth']=='2') {
		          //   $this->session->set_userdata('sesslvl','2');
		          //   $this->session->set_userdata('sessid',$data['id_users']);
		          //   $this->session->set_userdata('sessname',$data['displayname']);
		          //   $this->session->set_userdata('sessusr',$data['npk']);
		          //   $this->session->set_userdata('sesspwsd',$data['password']);
		          //   redirect('app/dashboard');
		         	// }else{ //akses user
		          //   $this->session->set_userdata('sesslvl','3');
		          //   $this->session->set_userdata('sessid',$data['id_users']);
		          //   $this->session->set_userdata('sessname',$data['displayname']);
		          //   $this->session->set_userdata('sessusr',$data['npk']);
		          //   $this->session->set_userdata('sesspwsd',$data['password']);
		          //   redirect('app/dashboard');
		         }
	        }else{ 
					$data['message_display'] = 'Username / Password salah!';
			}  
		} 
		$this->load->view('login',$data);  
    }

    function logout(){
		$this->session->unset_userdata('sesslvl');
		$this->session->unset_userdata('sessid');
		$this->session->unset_userdata('sessname');
		$this->session->unset_userdata('sessusr');
		$this->session->unset_userdata('sesspwsd');
		$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert"> 
		Anda telah logout
		</div>');
		redirect('started');		
    }
}
