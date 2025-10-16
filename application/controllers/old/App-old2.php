<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class App extends CI_Controller {
	public function __construct(){
		parent::__construct();
		// GET MODEL 
		$this->load->model('app_model');
		$this->load->helper('url');
		$this->load->library('email');	
		// CHECK SESSION
		if(empty($this->session->userdata('sessid'))) {
			redirect(base_url());
			return 0;
		}
	}
	// ---------------------------------------------------
	public function dashboard(){
		$mentor = $this->app_model->checkassess();
		if($mentor->num_rows() == 0){
				$data['mentor'] = '0';
			}else{
				$data['mentor'] = '1';
		}
		$magang = $this->app_model->checkactivity();
		if($magang->num_rows() == 0){
				$data['magang'] = '0';
			}else{
				$data['magang'] = '1';
		}		
		// return false;
		$this->load->view('dashboard',$data);
	}
	public function profile(){
		$npk 	= $this->session->userdata('sessusr');
		$data['data_profile'] 	= $this->app_model->getuserdata($npk);
		
		$this->load->view('profile',$data);
	}
	public function logbook(){
		$npk 			= $this->session->userdata('sessusr');
		$dept 			= $this->app_model->getuserdata($npk);
		
		$checkdata 		= $this->app_model->confrimdata($npk);
		$data['confirm']= $checkdata;
		$data['dept']	= !empty($dept->dept) ? $dept->dept : '';
		$data['id_dept']= !empty($dept->id_dept) ? $dept->id_dept : '';
		$id_dept 		= !empty($dept->id_dept) ? $dept->id_dept : '';
		$data['listcompetence'] = $this->app_model->getcompetence($id_dept);	

		// return false;
		$this->load->view('logbook',$data);
	}
	public function input_logbook(){
		$dept 			= $this->input->get('dept');
		$comp 			= $this->input->get('comp');
		$comp_active 	= $this->app_model->getcompetence2($dept,$comp);
		$data['id_dept']= $comp_active->id_dept;
		$data['id_comp']= $comp_active->id_comp;
		$data['comp']	= $comp_active->competence;
		$dataPost = array(
			'comp'				=> $comp,
			'npk'				=> $this->session->userdata('sessusr'),
			'activity_date'		=> date('Y-m-d')
		);		
		$cekdata			= $this->app_model->logbooktoday($dataPost);
		if($cekdata->num_rows() == 0){
			$data['code'] 	= 0;
		}else{
			$data['code'] 	= 1;
		}	
		// data list
		$data['listlogbook'] = $this->app_model->getlogbook($dept,$comp);	
		$this->load->view('input_logbook',$data);
	}	
	public function users1(){
		$data['list_area']		= $this->app_model->getarea();
		$data['list_dept']		= $this->app_model->dept();
		$data['list_mp']		= $this->app_model->getmentor();
		$data['list_magang']	= $this->app_model->getmagang();
		$this->load->view('user_magang',$data);
	}	
	public function users2(){
		$data['list_area']		= $this->app_model->getarea();
		$data['list_dept']		= $this->app_model->dept();		
		$data['list_mp']		= $this->app_model->getmpall();	
		$data['list_employee']	= $this->app_model->getmentor();	
		$this->load->view('user_mentor',$data);
	}
	public function competence(){
		$data['list_area']		= $this->app_model->getarea();		
		$data['list_dept']		= $this->app_model->dept();
		$data['total_comp'] 	= $this->app_model->gettotal();
		$this->load->view('competence',$data);
	}
	public function listcompetence(){
		$id_dept 				= $this->input->get('id');
		$data['dept']			= $this->app_model->getdept($id_dept);		
		$data['list_comp']		= $this->app_model->getcomp($id_dept);
		$this->load->view('list_competence',$data);
	}
	public function assessment(){
		$npk 					= $this->session->userdata('sessusr');
		$data['magangbymentor']	= $this->app_model->magangbymentor($npk);
		$data['magangall']		= $this->app_model->magangall();
		$data['gettotalact']	= $this->app_model->totalact();
		// $data['list_dept']		= $this->app_model->dept();
		$this->load->view('assessment',$data);
	}	
	public function listassessment(){
		$npk_mentor				= $this->session->userdata('sessusr');
		$npk_magang				= $this->input->get('id');
		$data['data_profile'] 	= $this->app_model->getuserdata($npk_magang);
		$data['list_activity']	= $this->app_model->getactivity($npk_magang,$npk_mentor);
		$data['list_activity2']	= $this->app_model->getactivity2($npk_magang);
		// $data['magangbymentor']	= $this->app_model->magangbymentor($npk);
		// $data['list_dept']		= $this->app_model->dept();
		$this->load->view('list_assessment',$data);
	}
	
	public function comp_employee(){
		$npk			= $this->session->userdata('sessusr');
		if($this->session->userdata('sesslvl')=='3'):
		$personal 		= $this->app_model->getuserdata($npk);
		$id_dept 		= $personal->id_dept;
		$data['competence'] = $this->app_model->getdeptcomp($npk);
		$data['listcomp']	= $this->app_model->getlistcomp($id_dept);
		$data['listassess']	= $this->app_model->getassess($npk,$id_dept);
		endif;
		if($this->session->userdata('sesslvl')=='2'){
		$data['dataemp']	= $this->app_model->getdataemp($npk);
		}else{
		$data['dataemp']	= $this->app_model->getdataemp2();			
		}		
		$data['datasses'] 	= $this->app_model->getdataassessment();
		// $dataemp	= $this->app_model->getdataemp($npk);
		// $datasses 	= $this->app_model->getdataassessment();
		// $ar_emp 	= array();
		// $templete 	= array('name' =>'',);
		// foreach ($dataemp as $data) {
		// 	echo $data['name']."<br>";
		// 	foreach ($datasses as $assess) {
		// 		if ($assess['npk'] == $data['npk']) {
		// 			echo $assess['discipline']."<br>";
		// 		}
		// 	}
			
		// }
		// array_push($ar_emp, $templete);

		// foreach ($ar_emp as $list) {
		// 	echo $list['name'];
		// }
		// echo "<pre>";
		// var_dump($ar_emp);
		// echo "</pre>";
		// return false;
		$this->load->view('competence_employee',$data);
	}

	public function detail_aseesment(){
		echo $npk 	= $this->input->get('id');
		$data['dataassesment'] = $this->app_model->getassessmentactivity($npk);
		// echo "<pre>";
		// var_dump($data);
		// echo "</pre>";
		// return false;
		$this->load->view('detail_aseesment',$data);
	}
	// ---------------------------------------------------

	public function submit_users1(){
		$data['messageText'] = "";
		$data['messageIcon'] = "";		
		if ($this->input->post()) {
			// insert into users (untuk login)
			$dataInsert1 = array(
						'npk'			=> $this->input->post('txt_npk'),
						'password'		=> md5('pakogroup'),
						'displayname'	=> $this->input->post('txt_name'),
						'auth'			=> 3,
						'created_date'	=> date('Y-m-d H:i:s')
						);
			// insert into mgg_personal (sebagai data diri)
			$dataInsert2 = array(
						'npk'			=> $this->input->post('txt_npk'),
						'name'			=> $this->input->post('txt_name'),
						'id_area'		=> $this->input->post('txt_area'),
						'id_dept'		=> $this->input->post('txt_dept'),
						'npk_mentor'	=> $this->input->post('txt_mentor')
						);
			// insert into mgg_dept (historical dept)
			$dataInsert3 = array(
						'npk'			=> $this->input->post('txt_npk'),
						'id_area'		=> $this->input->post('txt_area'),
						'id_dept'		=> $this->input->post('txt_dept'),
						'created_date'	=> date('Y-m-d H:i:s')
						);															

			$npk 		= $this->input->post('txt_npk');
			$dept 		= $this->input->post('txt_dept');

			$cekdata 	= $this->app_model->getusers($npk);

			if($cekdata->num_rows() == 0){ 
				$result 	 = $this->app_model->input_data($dataInsert1,'users');
				$result 	.= $this->app_model->input_data($dataInsert2,'mgg_personal');
				$result 	.= $this->app_model->input_data($dataInsert3,'mgg_dept');

				$datacomp 	 = $this->app_model->getcompetence($dept);
				foreach ($datacomp as $datalist) {
					$dataAssess = array(
						'npk'			=> $npk,
						'id_dept' 		=> $dept,
						'id_comp'		=> $datalist['id_comp']
					);					
					$result .= $this->app_model->input_data($dataAssess,'mgg_assessment');					
				}
				
				if ($result) {
					$data['messageText'] = "Data berhasil di simpan";
					$data['messageIcon'] = "success";
					$this->session->set_flashdata('success','Data berhasil di simpan');
				}else{
					$data['messageText'] = "Data gagal di simpan";
					$data['messageIcon'] = "error";
					$this->session->set_flashdata('error','Data gagal di simpan');
				}
			}else{
				$data['messageText'] = "NPK sudah terdaftar";
				$data['messageIcon'] = "error";
				$this->session->set_flashdata('error','NPK sudah terdaftar');				
			}			
		}
	redirect('app/users1',$data);			
	}

	public function submit_users2(){
		$data['messageText'] = "";
		$data['messageIcon'] = "";

		$npk 		= $this->input->post('txt_npk');
		$cekdata 	= $this->app_model->getemployee($npk);
		$datamp 	= $cekdata->row();

		if ($this->input->post()) {
			$dataInsert1 = array(
						'npk'			=> $datamp->npk,
						'password'		=> md5('pakogroup'),
						'displayname'	=> $datamp->name,
						'auth'			=> 2
						);	
			$dataInsert2 = array(
						'npk_mentor'	=> $this->input->post('txt_npk'),
						'id_area'  	 	=> $this->input->post('txt_area'),
						'id_dept'		=> $this->input->post('txt_dept'),
						'created_date' 	=> date('Y-m-d H:i:s')
						);														 
			$result = $this->app_model->input_data($dataInsert1,'users');
			$result .= $this->app_model->input_data($dataInsert2,'mgg_mentor');
			if ($result) {
				$data['messageText'] = "Data berhasil di simpan";
				$data['messageIcon'] = "success";
				$this->session->set_flashdata('success','Data berhasil di simpan');
			}else{
				$data['messageText'] = "Data gagal di simpan";
				$data['messageIcon'] = "error";
				$this->session->set_flashdata('error','Data gagal di simpan');
			}			
		}
	redirect('app/users2',$data);			
	}	

	public function submit_profile(){
		$data['messageText'] = "";
		$data['messageIcon'] = "";		
		$npk  = array('npk'	=> $this->session->userdata('sessusr'));
		if ($this->input->post()) {
			$dataPost = array(
				'birthday'	=> $this->input->post('txt_date'),
				'school'	=> $this->input->post('txt_school'),
				'address'	=> $this->input->post('txt_address'),
				'phone1'	=> $this->input->post('txt_phone1'),
				'phone2'	=> $this->input->post('txt_phone2'),
				'confirm'	=> 'done'
			);

			$result = $this->app_model->update_data($npk,$dataPost,'mgg_personal');
			if ($result) {
					$data['messageText'] = "Data berhasil di simpan";
					$data['messageIcon'] = "success";
					$this->session->set_flashdata('success','Data berhasil di simpan');
				}else{
					$data['messageText'] = "Data gagal di ubah";
					$data['messageIcon'] = "error";
					$this->session->set_flashdata('error','Data gagal di ubah');
			}			
		}
		redirect('app/profile',$data);			
	}

	public function submit_logbook(){
		$data['messageText'] = "";
		$data['messageIcon'] = "";		
		$npk 	=  $this->session->userdata('sessusr');
		$dept 	= $this->input->get('dept');
		$comp 	= $this->input->get('comp');

		if ($this->input->post()) {
			$dataInsert = array(
				'id_dept' 		=> $this->input->get('dept'),
				'id_comp' 		=> $this->input->get('comp'),
				'npk'			=> $this->session->userdata('sessusr'),
				'activity_date'	=> $this->input->post('txt_date'),
				'activity'		=> $this->input->post('txt_name'),
				'experience'	=> $this->input->post('txt_experience')
			);
		
			$dataPost = array(
				'comp'			=> $comp,
				'npk'			=> $this->session->userdata('sessusr'),
				'activity_date'	=> $this->input->post('txt_date')
			);	

			$cekdata	= $this->app_model->logbooktoday($dataPost);

			if($cekdata->num_rows() == 0){
				// start
				$result = $this->app_model->input_data($dataInsert,'mgg_activity');

				// $cek_assess = $this->db->query("SELECT * FROM mgg_assessment WHERE npk = '$npk' AND id_dept = '$dept' AND id_comp = '$comp'");

				// if($cek_assess->num_rows() == 0){
				// 	$dataInsert2 = array(
				// 		'npk'			=> $this->session->userdata('sessusr'),
				// 		'id_dept' 		=> $this->input->get('dept'),
				// 		'id_comp' 		=> $this->input->get('comp')
				// 	);					
				// 	$result .= $this->app_model->input_data($dataInsert2,'mgg_assessment');
				// }

				if ($result) {
					$data['messageText'] = "Data berhasil di simpan";
					$data['messageIcon'] = "success";
					$this->session->set_flashdata('success','Data berhasil di simpan');
				}else{
					$data['messageText'] = "Data gagal di simpan";
					$data['messageIcon'] = "error";
					$this->session->set_flashdata('error','Data gagal di simpan');
				}
				// end
			}else{
				$data['messageText'] = "Anda sudah mengisi survey di tanggal ini";
				$data['messageIcon'] = "error";
				$this->session->set_flashdata('error','Anda sudah mengisi survey hari ini');	
			}			
		}
		redirect('app/input_logbook?dept='.$dept.'&comp='.$comp.'',$data);			
	}

	public function submit_dept(){
		$data['messageText'] = "";
		$data['messageIcon'] = "";

		if ($this->input->post()) {
			$dataInsert = array(
						'id_area'		=> $this->input->post('txt_area'),				
						'dept'			=> $this->input->post('txt_dept'),
						'created_date'	=> date('Y-m-d H:i:s')
						);								 
			$result = $this->app_model->input_data($dataInsert,'departement');
			if ($result) {
				$data['messageText'] = "Data berhasil di simpan";
				$data['messageIcon'] = "success";
				$this->session->set_flashdata('success','Data berhasil di simpan');
			}else{
				$data['messageText'] = "Data gagal di simpan";
				$data['messageIcon'] = "error";
				$this->session->set_flashdata('error','Data gagal di simpan');
			}			
		}
	redirect('app/competence',$data);			
	}

	public function submit_competence(){
		$data['messageText'] = "";
		$data['messageIcon'] = "";
		$id = $this->input->post('txt_id');
		if ($this->input->post()) {
			$dataInsert = array(
						'id_dept'		=> $this->input->post('txt_id'),
						'competence'	=> $this->input->post('txt_comp'),
						'description'	=> $this->input->post('txt_desc'),
						'created_date'	=> date('Y-m-d H:i:s')
						);								 
			$result = $this->app_model->input_data($dataInsert,'competence');
			if ($result) {
				$data['messageText'] = "Data berhasil di simpan";
				$data['messageIcon'] = "success";
				$this->session->set_flashdata('success','Data berhasil di simpan');
			}else{
				$data['messageText'] = "Data gagal di simpan";
				$data['messageIcon'] = "error";
				$this->session->set_flashdata('error','Data gagal di simpan');
			}			
		}
	redirect('app/listcompetence?id='.$id.'',$data);			
	}

	public function getdataassessment(){
		$id = $this->input->post('id');
		$data 	= $this->app_model->assessmentactivity($id);
		echo json_encode($data);
	}

	public function submit_assessment(){
		$data['messageText'] = "";
		$data['messageIcon'] = "";

		$npk 	= $this->input->post('txt_npk');
		$comp 	= $this->input->post('txt_comp');
		$dept 	= $this->input->post('txt_dept');
		$id 	= array('id_act' => $this->input->post('txt_id'));
		if ($this->input->post()) {
			$dataUpdate = array(
						'discipline'	=> $this->input->post('txt_discipline'),
						'cooperation'	=> $this->input->post('txt_cooperation'),
						'attitude'		=> $this->input->post('txt_attitude'),
						'quality'		=> $this->input->post('txt_kualitas'),
						'quantity'		=> $this->input->post('txt_kuantitas'),
						'note'			=> $this->input->post('txt_comment'),
						'comment_date'	=> date('Y-m-d H:i:s')
						);								 
			$result = $this->app_model->update_data($id,$dataUpdate,'mgg_activity');

			$asses 	= $this->db->query("SELECT 
										npk,
										id_dept,
										id_comp,
										COUNT(id_comp) AS total_act, 
										SUM(discipline) AS total_discipline,
										SUM(cooperation) AS total_cooperation,
										SUM(attitude) AS total_attitude,
										SUM(quality) AS total_quality,
										SUM(QUANTITY) AS total_quantity
										FROM mgg_activity WHERE npk = '$npk' AND id_comp = '$comp'"
										)->row();	
			$dataUpdate2 = array(
						'total_act'		=> $asses->total_act,
						'discipline'	=> $asses->total_discipline,
						'cooperation'	=> $asses->total_cooperation,
						'attitude'		=> $asses->total_attitude,
						'quality'		=> $asses->total_quality,
						'quantity'		=> $asses->total_quantity
						);		
			$result .= $this->app_model->update_assess($npk,$comp,$dept,$dataUpdate2);			
			if ($result) {
				$data['messageText'] = "Data berhasil di simpan";
				$data['messageIcon'] = "success";
				$this->session->set_flashdata('success','Data berhasil di simpan');
			}else{
				$data['messageText'] = "Data gagal di simpan";
				$data['messageIcon'] = "error";
				$this->session->set_flashdata('error','Data gagal di simpan');
			}			
		}
	redirect('app/listassessment?id='.$npk.'',$data);			
	}	

	public function samplegetdata(){
		echo $npk = $this->session->userdata('sessusr');
		// echo $id  = $this->input->get('id');
		// $query = $this->db->query("SELECT * FROM mgg_activity WHERE npk = '$npk'")->reuslt_array();
		echo json_decode($npk);
	}

	public function delmentor(){
		$data['messageText'] = "";
		$data['messageIcon'] = "";		
			$id 	= array('npk' 	=> $this->input->get('id'));
			$id2 	= array('npk_mentor' 	=> $this->input->get('id'));
			$result = $this->app_model->delete_data($id,'users');
			$result .= $this->app_model->delete_data($id2,'mgg_mentor');
			if ($result) {
					$data['messageText'] = "Data berhasil di hapus";
					$data['messageIcon'] = "success";
					$this->session->set_flashdata('success','Data berhasil di hapus');
				}else{
					$data['messageText'] = "Data gagal di hapus";
					$data['messageIcon'] = "error";
					$this->session->set_flashdata('error','Data gagal di hapus');
			}			
	redirect('app/users2',$data);
	}

	public function delmagang(){
		$data['messageText'] = "";
		$data['messageIcon'] = "";		
			$id 	= array('npk' 	=> $this->input->get('id'));
			$result = $this->app_model->delete_data($id,'users');
			// $result .= $this->app_model->delete_data($id2,'mgg_personal');
			if ($result) {
					$data['messageText'] = "Data berhasil di hapus";
					$data['messageIcon'] = "success";
					$this->session->set_flashdata('success','Data berhasil di hapus');
				}else{
					$data['messageText'] = "Data gagal di hapus";
					$data['messageIcon'] = "error";
					$this->session->set_flashdata('error','Data gagal di hapus');
			}			
	redirect('app/users1',$data);
	}	

	public function delcomp(){
		$data['messageText'] = "";
		$data['messageIcon'] = "";		
			$id 	= array('id_comp' 	=> $this->input->get('id'));
			$dept 	= $this->input->get('dept');
			$result = $this->app_model->delete_data($id,'competence');
			// $result .= $this->app_model->delete_data($id2,'mgg_personal');
			if ($result) {
					$data['messageText'] = "Data berhasil di hapus";
					$data['messageIcon'] = "success";
					$this->session->set_flashdata('success','Data berhasil di hapus');
				}else{
					$data['messageText'] = "Data gagal di hapus";
					$data['messageIcon'] = "error";
					$this->session->set_flashdata('error','Data gagal di hapus');
			}			
	redirect('app/listcompetence?id='.$dept.'',$data);
	}		

	public function update_magang(){
		$data['messageText'] = "";
		$data['messageIcon'] = "";		
		$npk  = array('npk' => $this->input->post('txt_npk'));
		if ($this->input->post()) {
			$dataUpdate = array(
						'name'			=> $this->input->post('txt_name'),
						'id_area'		=> $this->input->post('txt_area'),
						'id_dept'		=> $this->input->post('txt_dept'),
						'npk_mentor'	=> $this->input->post('txt_mentor')
						);

			// insert into mgg_dept (historical dept)
			$dataInsert = array(
						'npk'			=> $this->input->post('txt_npk'),
						'id_area'		=> $this->input->post('txt_area'),
						'id_dept'		=> $this->input->post('txt_dept'),
						'created_date'	=> date('Y-m-d H:i:s')
						);					

			$result 	= $this->app_model->update_data($npk,$dataUpdate,'mgg_personal');

			$cekdata	= $this->app_model->checkdept($dataInsert);
			if($cekdata->num_rows() == 0){
				$reuslt .= $this->app_model->input_data($dataInsert,"mgg_dept");
			}

			if ($result) {
					$data['messageText'] = "Data berhasil di simpan";
					$data['messageIcon'] = "success";
					$this->session->set_flashdata('success','Data berhasil di simpan');
				}else{
					$data['messageText'] = "Data gagal di ubah";
					$data['messageIcon'] = "error";
					$this->session->set_flashdata('error','Data gagal di ubah');
			}			
		}
		redirect('app/users1',$data);			
	}	

	public function update_dept(){
		$data['messageText'] = "";
		$data['messageIcon'] = "";		
		$id  = array('id_dept' => $this->input->post('txt_id'));
		if ($this->input->post()) {
			$dataUpdate = array(
						'id_area'		=> $this->input->post('txt_area'),
						'dept'			=> $this->input->post('txt_dept'),
						'created_date'	=> date('Y-m-d H:i:s')
						);

			$result 	= $this->app_model->update_data($id,$dataUpdate,'departement');

			if ($result) {
					$data['messageText'] = "Data berhasil di ubah";
					$data['messageIcon'] = "success";
					$this->session->set_flashdata('success','Data berhasil di ubah');
				}else{
					$data['messageText'] = "Data gagal di ubah";
					$data['messageIcon'] = "error";
					$this->session->set_flashdata('error','Data gagal di ubah');
			}			
		}
		redirect('app/competence',$data);			
	}	

	public function update_comp(){
		$data['messageText'] = "";
		$data['messageIcon'] = "";		
		$dept 	= $this->input->post('txt_dept_id');
		$id  	= array('id_comp' => $this->input->post('txt_id'));
		if ($this->input->post()) {
			$dataUpdate = array(
						'competence'	=> $this->input->post('txt_comp'),
						'description'	=> $this->input->post('txt_desc'),
						'created_date'	=> date('Y-m-d H:i:s')
						);

			$result 	= $this->app_model->update_data($id,$dataUpdate,'competence');

			if ($result) {
					$data['messageText'] = "Data berhasil di ubah";
					$data['messageIcon'] = "success";
					$this->session->set_flashdata('success','Data berhasil di ubah');
				}else{
					$data['messageText'] = "Data gagal di ubah";
					$data['messageIcon'] = "error";
					$this->session->set_flashdata('error','Data gagal di ubah');
			}			
		}
		redirect('app/listcompetence?id='.$dept.'',$data);			
	}			
}