<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class App extends CI_Controller {
	public function __construct(){
		parent::__construct();
		$this->load->helper('url');
		$this->load->model('admin_model');

		if(empty($this->session->userdata('sessid'))) {
			redirect(base_url());
			return 0;
		}		
	}
	//------------------------------------------------------------------------------
	public function id_users(){
		$id = $this->session->userdata('sessid');
		return $id;
	}
	public function name_users(){
		$name = $this->session->userdata('sessname');
		return $name;
	}	
	public function level_users(){
		$level = $this->session->userdata('sesslvl');
		return $level;
	}		
	//------------------------------------------------------------------------------
	public function index(){
		$data['page_title']	= 'Registrasi - Pako Pintar';
		$data['menu_name']	= 'dashboard';

		$this->load->view('trainee/base/header',$data);
		$this->load->view('trainee/index',$data);
		$this->load->view('trainee/base/footer',$data);
	}

	public function registrasi_kelas(){
		$data['page_title']	= 'Registrasi Kelas - Pako Pintar';
		$data['menu_name']	= 'app/registrasi_kelas';

		$this->load->view('trainee/base/header',$data);
		$this->load->view('trainee/registrasi_kelas',$data);
		$this->load->view('trainee/base/footer',$data);
	}

	public function upload_training(){
		$data['header']	= 'upload';
		$this->load->view('admin/upload_training',$data);
	}
	public function report_training(){
		$data['header']			= 'report';
		$get_data 				= $this->input->get();
		$data['start_date']	 	= !empty($get_data['startdate']) ? $get_data['startdate'] : '';
		$data['finish_date']	= !empty($get_data['finishdate']) ? $get_data['finishdate'] : '';
		// $tmpstart 				= $data['start_date']; 
		// $tmpend					= $data['finish_date'];		
		$this->load->view('admin/report_training',$data);
	}
	public function bank_soal(){
		$data['header']	= 'kelas';


		$get_data 			= $this->input->get();
		$data['getdept'] 	= !empty($get_data['txt_dept']) ? $get_data['txt_dept'] : '';
		$data['getskill']	= !empty($get_data['txt_skill']) ? $get_data['txt_skill'] : '';		
		$data['dept'] 		= $this->admin_model->dept();
		$data['skill'] 		= $this->admin_model->skill();
		$tmp_dept			= $data['getdept'];
		$tmp_skill			= $data['getskill'];
		$data['list_topic']	= $this->admin_model->get_data_topic($tmp_dept,$tmp_skill);
		// $data['list_topic']	= $this->admin_model->get_table_data('topic')->result_array();
		$this->load->view('admin2/base/header',$data);
		$this->load->view('admin2/list_kelas',$data);
		$this->load->view('admin2/base/footer',$data);
	}

	public function list_kelas(){
		$data['page_title']	= 'List Kelas - Pako Pintar';
		$data['menu_name']	= 'admin/list_kelas';


		$get_data 			= $this->input->get();
		$data['getdept'] 	= !empty($get_data['txt_dept']) ? $get_data['txt_dept'] : '';
		$data['getskill']	= !empty($get_data['txt_skill']) ? $get_data['txt_skill'] : '';		
		$data['dept'] 		= $this->admin_model->dept();
		$data['skill'] 		= $this->admin_model->skill();
		$tmp_dept			= $data['getdept'];
		$tmp_skill			= $data['getskill'];
		$data['list_topic']	= $this->admin_model->get_data_topic($tmp_dept,$tmp_skill);
		// $data['list_topic']	= $this->admin_model->get_table_data('topic')->result_array();
		$this->load->view('admin2/base/header',$data);
		$this->load->view('admin2/list_kelas',$data);
		$this->load->view('admin2/base/footer',$data);
	}

	public function add_kelas() {
		$data['messageText'] = "";
		$data['messageIcon'] = "";	
		$get_dept  = $this->input->get('txt_dept');
		$get_skill  = $this->input->get('txt_skill');
    	$ar_insert 	= array
    					(
    					'id_dept'		=> $get_dept,
    					'id_skill'		=> $get_skill,
						'topic_ass'		=> $this->input->post('txt_topic'),
						'create_by'		=> $this->name_users(),
						'created_date'	=> date('Y-m-d H:i:s'),
						);
  //   	var_dump($ar_insert);
		// return false;
		$result 	= $this->admin_model->insertdata($ar_insert,'topic_assignment');
		if ($result) {
				$data['messageText'] = "Data berhasil di tambahkan";
				$data['messageIcon'] = "success";
				$this->session->set_flashdata('success','Data berhasil di tambahkan');
			}else{
				$data['messageText'] = "Gagal menyimpan data";
				$data['messageIcon'] = "error";
				$this->session->set_flashdata('error','Gagal menyimpan data');
		}		
		// back to halaman dengan parameter sebelumnya
		// $dept  = $this->input->get('txt_dept');
		// $skill  = $this->input->get('txt_skill');
		redirect('admin/bank_assignment?txt_dept='.$get_dept.'&txt_skill='.$get_skill.'',$data);		
	}


	public function kelas_saya(){
		$data['page_title']	= 'Kelas Saya - Pako Pintar';
		$data['menu_name']	= 'app/kelas_saya';

		$get_data 			= $this->input->get();
		$data['getdept'] 	= !empty($get_data['txt_dept']) ? $get_data['txt_dept'] : '';
		$data['getskill']	= !empty($get_data['txt_skill']) ? $get_data['txt_skill'] : '';		
		$data['gettopic']	= !empty($get_data['txt_topic']) ? $get_data['txt_topic'] : '';		
		$tmp_dept			= $data['getdept'];
		$tmp_skill			= $data['getskill'];	
		$tmp_topic			= $data['gettopic'];
		$data['list_soal']	= $this->admin_model->get_data_soal($tmp_topic);			
		$this->load->view('trainee/base/header',$data);
		$this->load->view('trainee/kelas_saya',$data);
		$this->load->view('trainee/base/footer',$data);
	}

	public function bank_soal_input(){
		$data['header']	= 'kelas';
		$get_data 			= $this->input->get();
		$data['getdept'] 	= !empty($get_data['txt_dept']) ? $get_data['txt_dept'] : '';
		$data['getskill']	= !empty($get_data['txt_skill']) ? $get_data['txt_skill'] : '';		
		$data['gettopic']	= !empty($get_data['txt_topic']) ? $get_data['txt_topic'] : '';		
		$tmp_dept			= $data['getdept'];
		$tmp_skill			= $data['getskill'];	
		$tmp_topic			= $data['gettopic'];
		$data['list_soal']	= $this->admin_model->get_data_soal($tmp_topic);			
		$this->load->view('admin/bank_soal_input',$data);
	}
	public function bank_assignment(){
		$data['header']	= 'kelas';
		$get_data 			= $this->input->get();
		$data['getdept'] 	= !empty($get_data['txt_dept']) ? $get_data['txt_dept'] : '';
		$data['getskill']	= !empty($get_data['txt_skill']) ? $get_data['txt_skill'] : '';		
		$data['dept'] 		= $this->admin_model->dept();
		$data['skill'] 		= $this->admin_model->skill();
		$tmp_dept			= $data['getdept'];
		$tmp_skill			= $data['getskill'];	
		$data['list_topic']	= $this->admin_model->get_data_topic_ass($tmp_dept,$tmp_skill);		
		$this->load->view('admin/bank_assignment',$data);
	}
	public function bank_assignment_input(){
		$data['header']	= 'kelas';
		$get_data 			= $this->input->get();
		$data['getdept'] 	= !empty($get_data['txt_dept']) ? $get_data['txt_dept'] : '';
		$data['getskill']	= !empty($get_data['txt_skill']) ? $get_data['txt_skill'] : '';		
		$data['gettopic']	= !empty($get_data['txt_topic']) ? $get_data['txt_topic'] : '';		
		$tmp_dept			= $data['getdept'];
		$tmp_skill			= $data['getskill'];	
		$tmp_topic			= $data['gettopic'];
		$data['list_assignment']	= $this->admin_model->get_data_assignment($tmp_topic);			
		$this->load->view('admin/bank_assignment_input',$data);
	}		
	public function bank_materi(){
		$data['header']	= 'kelas';
		$this->load->view('admin/bank_materi',$data);
	}	
	public function list_trainer(){
		$data['header']	= 'kelas';
		$this->load->view('admin/list_trainer',$data);
	}	
	public function list_trainee(){
		$data['header']	= 'kelas';
		$this->load->view('admin/list_trainee',$data);
	}
	public function add_trainer(){
		$data['header']	= 'kelas';
		$this->load->view('admin/trainer',$data);
	}
	// AREA GET DATA---------------------------------------------------------------------------------------
	public function get_skill(){
        $id_post 		= $this->input->post('id_dept');
        $json_data 		= $this->admin_model->get_data_skill($id_post);
        echo json_encode($json_data);		
	}	
	public function get_assignment(){
		$data = $this->input->post('id');
		$dataajax = $this->admin_model->get_assignment_by_id($data);
		echo json_encode($dataajax);
	}	
	// AREA SUBMIT DATA------------------------------------------------------------------------------------ 
	public function submit_topic(){
		$data['messageText'] = "";
		$data['messageIcon'] = "";	
		$get_dept  = $this->input->get('txt_dept');
		$get_skill  = $this->input->get('txt_skill');
    	$ar_insert 	= array
    					(
    					'id_dept'		=> $get_dept,
    					'id_skill'		=> $get_skill,
						'topic'  		=> $this->input->post('txt_topic'),
						'create_by'		=> $this->name_users(),
						'created_date'	=> date('Y-m-d H:i:s'),
						);
  //   	var_dump($ar_insert);
		// return false;
		$result 	= $this->admin_model->insertdata($ar_insert,'topic_soal');
		if ($result) {
				$data['messageText'] = "Data berhasil di tambahkan";
				$data['messageIcon'] = "success";
				$this->session->set_flashdata('success','Data berhasil di tambahkan');
			}else{
				$data['messageText'] = "Gagal menyimpan data";
				$data['messageIcon'] = "error";
				$this->session->set_flashdata('error','Gagal menyimpan data');
		}		
		// back to halaman dengan parameter sebelumnya
		// $dept  = $this->input->get('txt_dept');
		// $skill  = $this->input->get('txt_skill');
		redirect('admin/bank_soal?txt_dept='.$get_dept.'&txt_skill='.$get_skill.'',$data);		
	}

	public function submit_topic_ass(){
		$data['messageText'] = "";
		$data['messageIcon'] = "";	
		$get_dept  = $this->input->get('txt_dept');
		$get_skill  = $this->input->get('txt_skill');
    	$ar_insert 	= array
    					(
    					'id_dept'		=> $get_dept,
    					'id_skill'		=> $get_skill,
						'topic_ass'		=> $this->input->post('txt_topic'),
						'create_by'		=> $this->name_users(),
						'created_date'	=> date('Y-m-d H:i:s'),
						);
  //   	var_dump($ar_insert);
		// return false;
		$result 	= $this->admin_model->insertdata($ar_insert,'topic_assignment');
		if ($result) {
				$data['messageText'] = "Data berhasil di tambahkan";
				$data['messageIcon'] = "success";
				$this->session->set_flashdata('success','Data berhasil di tambahkan');
			}else{
				$data['messageText'] = "Gagal menyimpan data";
				$data['messageIcon'] = "error";
				$this->session->set_flashdata('error','Gagal menyimpan data');
		}		
		// back to halaman dengan parameter sebelumnya
		// $dept  = $this->input->get('txt_dept');
		// $skill  = $this->input->get('txt_skill');
		redirect('admin/bank_assignment?txt_dept='.$get_dept.'&txt_skill='.$get_skill.'',$data);		
	}	

	public function submit_soal(){
		$data['messageText'] = "";
		$data['messageIcon'] = "";	
    	$ar_insert 	= array
    					(
    					// 'id_dept'		=> $get_dept,
    					// 'id_skill'		=> $get_skill,
    					'id_topic'		=> $this->input->post('txt_topic'),
    					'soal'			=> $this->input->post('txt_soal'),
    					'A'				=> $this->input->post('jawab_A'),
    					'B'				=> $this->input->post('jawab_B'),
    					'C'				=> $this->input->post('jawab_C'),
    					'D'				=> $this->input->post('jawab_D'),
    					'jawaban'		=> $this->input->post('jawaban'),
						'create_by'		=> $this->name_users(),
						'created_date'	=> date('Y-m-d H:i:s'),
						);	
		echo "<pre>";					
    	var_dump($ar_insert);
    	echo "</pre>";
		// return false;
		$result 	= $this->admin_model->insertdata($ar_insert,'soal');
		if ($result) {
				$data['messageText'] = "Data berhasil di tambahkan";
				$data['messageIcon'] = "success";
				$this->session->set_flashdata('success','Data berhasil di tambahkan');
			}else{
				$data['messageText'] = "Gagal menyimpan data";
				$data['messageIcon'] = "error";
				$this->session->set_flashdata('error','Gagal menyimpan data');
		}		
		// parameter halaman sebelumnya
		$dept  = $this->input->post('txt_dept');
		$skill  = $this->input->post('txt_skill');
		$topic  = $this->input->post('txt_topic');
		redirect('admin/bank_soal_input?txt_dept='.$dept.'&txt_skill='.$skill.'&txt_topic='.$topic.'',$data);		
	}

	public function submit_assignment(){
		$data['messageText'] = "";
		$data['messageIcon'] = "";	
    	$ar_insert 	= array
    					(
    					// 'id_dept'		=> $get_dept,
    					// 'id_skill'		=> $get_skill,
    					'id_topic_ass'	=> $this->input->post('txt_topic'),
    					'kasus'			=> $this->input->post('txt_kasus'),
    					'tugas_1'		=> $this->input->post('tugas1'),
    					'tugas_2'		=> $this->input->post('tugas2'),
						'create_by'		=> $this->name_users(),
						'created_date'	=> date('Y-m-d H:i:s'),
						);	
		$result 	= $this->admin_model->insertdata($ar_insert,'assignment');
		if ($result) {
				$data['messageText'] = "Data berhasil di tambahkan";
				$data['messageIcon'] = "success";
				$this->session->set_flashdata('success','Data berhasil di tambahkan');
			}else{
				$data['messageText'] = "Gagal menyimpan data";
				$data['messageIcon'] = "error";
				$this->session->set_flashdata('error','Gagal menyimpan data');
		}		
		// parameter halaman sebelumnya
		$dept  = $this->input->post('txt_dept');
		$skill  = $this->input->post('txt_skill');
		$topic  = $this->input->post('txt_topic');
		redirect('admin/bank_assignment_input?txt_dept='.$dept.'&txt_skill='.$skill.'&txt_topic='.$topic.'',$data);		
	}		
	// AREA UPDATE DATA------------------------------------------------------------------------------------
	public function update_assignment(){
		$data['messageText'] = "";
		$data['messageIcon'] = "";
		$ar_id		= array('id_ass'	=> $this->input->post('txt_id'));	
    	$ar_insert 	= array
    					(
    					// 'id_dept'		=> $get_dept,
    					// 'id_skill'		=> $get_skill,
    					'kasus'			=> $this->input->post('txt_kasus'),
    					'tugas_1'		=> $this->input->post('tugas1'),
    					'tugas_2'		=> $this->input->post('tugas2'),
						'create_by'		=> $this->name_users(),
						'last_update'	=> date('Y-m-d H:i:s'),
						);	

		var_dump($ar_insert);
		// return false;
		$result 	= $this->admin_model->updatedata($ar_id,$ar_insert,'assignment');
		if ($result) {
				$data['messageText'] = "Data berhasil di tambahkan";
				$data['messageIcon'] = "success";
				$this->session->set_flashdata('success','Data berhasil di tambahkan');
			}else{
				$data['messageText'] = "Gagal menyimpan data";
				$data['messageIcon'] = "error";
				$this->session->set_flashdata('error','Gagal menyimpan data');
		}		
		// parameter halaman sebelumnya
		$dept  = $this->input->post('txt_dept');
		$skill  = $this->input->post('txt_skill');
		$topic  = $this->input->post('txt_topic');
		redirect('admin/bank_assignment_input?txt_dept='.$dept.'&txt_skill='.$skill.'&txt_topic='.$topic.'',$data);		
	}	
	// AREA DELETE DATA------------------------------------------------------------------------------------
	public function delete_assignment(){
		$data['messageText'] = "";
		$data['messageIcon'] = "";		
			$id 	= array('id_ass' 	=> $this->input->post('txt_id'));
			$result = $this->admin_model->deletedata($id,'assignment');
			if ($result) {
					$data['messageText'] = "Data berhasil di hapus";
					$data['messageIcon'] = "success";
					$this->session->set_flashdata('success','Data berhasil di hapus');
				}else{
					$data['messageText'] = "Data gagal di hapus";
					$data['messageIcon'] = "error";
					$this->session->set_flashdata('error','Data gagal di hapus');
			}			
		$dept  = $this->input->post('txt_dept');
		$skill  = $this->input->post('txt_skill');
		$topic  = $this->input->post('txt_topic');
		redirect('admin/bank_assignment_input?txt_dept='.$dept.'&txt_skill='.$skill.'&txt_topic='.$topic.'',$data);		
	}
}