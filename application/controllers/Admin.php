<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->model('admin_model');
		$this->load->model('app_model');
		$this->load->library('upload');
		$this->load->library('email');
		$this->load->library('excel');
		$this->load->library('session');
		$this->load->model('Trainer_model', 'model');
		check_access();

		if (empty($this->session->userdata('sess_userdata_pakopintar'))) {
			redirect(base_url('auth/login'));
		}
	}

	public function getDetailEmployee($npk)
	{
		$data = $this->admin_model->getDetailEmployee($npk);
		echo json_encode($data);
	}

	public function get_data_emp()
	{
		$npk = $_POST['npk'];

		$query = "SELECT *, a.dept AS dept_user FROM users a join master_employee b on a.npk = b.npk where a.npk = '$npk'";
		echo json_encode($this->db->query($query)->row_array());
	}

	public function generate()
	{
		$data = array(
			'2W ALLOY ENGINEERING',
			'2W ALLOY PRODUCTION',
			'2W CHIEF ENGINEERING',
			'4W ALLOY ENGINEERING',
			'4W ALLOY PRODUCTION',
			'4W STEEL PRODUCTION',
			'4W STEEL ENGINEERING',
			'DIESHOP PRODUCTION',
			'FINANCE & ACCOUNTING',
			'IR PGA',
			'MARKETING',
			'PROCUREMENT',
			'QUALITY ASSURANCE',
			'CORPORATION GROUP OFFICE',
			'HRD',
			'INFORMATION TECHNOLOGLY ',
			'INTERNAL AUDIT & RISK MANAGEMENT',
			'SHE',
			'LEGAL',
			'MANAGEMENT IMPROVEMENT'
		);

		for ($i = 0; $i < count($data); $i++) {
			$query_in = "insert into master_div_copy values('','" . $data[$i] . "')";

			$this->db->query($query_in);
		}
	}
	//------------------------------------------------------------------------------
	public function id_users()
	{
		$id = $this->session->userdata('sessid');
		return $id;
	}
	public function name_users()
	{
		$name = $this->session->userdata('sessname');
		return $name;
	}
	public function level_users()
	{
		$level = $this->session->userdata('sesslvl');
		return $level;
	}
	//------------------------------------------------------------------------------
	public function index()
	{
		$this->dashboard_2();
	}

	public function alihdata()
	{
		$query = "
			SELECT a.*
			FROM users a
			LEFT JOIN master_employee b on a.username = b.npk
			WHERE b.npk IS NULL
			-- AND DATE(a.create_date) >= CURDATE()-7
		";
		$data = $this->db->query($query)->result_array();

		foreach ($data as $key => $value) {
			$query_in = "
				INSERT INTO master_employee
				(npk,nama,area,plant,id_area,dept_old,dept,id_dept,id_dept2,head_dept,kdiv,dic,grade)
				VALUES
				('" . $value['username'] . "','" . $value['display_name'] . "','PAKO','OFFICE',4,'TRAINING',0,0,0,'200014','090002','090002',1)
			";

			$this->db->query($query_in);
		}
	}

	public function leaderboard()
	{
		$data['page_title']					= 'PAKO PINTAR';
		$data['menu_name']					= 'leaderboard';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');

		$data['leaderboard_gol4'] = $this->app_model->leaderboard_gol4_rank();
		$data['leaderboard_gol3'] = $this->app_model->leaderboard_gol3_rank();
		$data['leaderboard_gol12'] = $this->app_model->leaderboard_gol12_rank();
		$data['leaderboard_pmdp'] = $this->app_model->leaderboard_pmdp_rank();
		$data['leaderboard_magang'] = $this->app_model->leaderboard_magang_rank();
		$data['leaderboard_intern'] = $this->app_model->leaderboard_intern_rank();
		$data['leaderboard_pclass'] = $this->app_model->leaderboard_pclass_rank();

		$this->load->view('admin/leaderboard', $data);
	}

	public function setting_class_leaderboard()
	{
		$data['page_title']					= 'PAKO PINTAR';
		$data['menu_name']					= 'leaderboard';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');

		// Tangani POST
		if ($this->input->method() === 'post') {
			$semester = $this->input->post('semester');
			$sub_gol = $this->input->post('sub_gol');
			$mp = $this->input->post('mp'); // array

			if (!empty($semester) && !empty($sub_gol) && !empty($mp)) {
				foreach ($mp as $id_mp) {
					$this->db->insert('class_setting', [
						'semester' => $semester,
						'sub_gol'  => $sub_gol,
						'id_mp'    => $id_mp,
						'created_at' => date('Y-m-d H:i:s')
					]);
				}

				$this->session->set_flashdata('success', 'Data berhasil disimpan.');
			} else {
				$this->session->set_flashdata('error', 'Lengkapi semua field.');
			}

			redirect('admin/setting_class_leaderboard');
		}

		// Ambil data untuk view
		$data['master_class'] = $this->db->query("SELECT * FROM learning_class a WHERE a.is_publish = 'Y' ORDER BY a.id DESC")->result_array();

		$data['list_class'] = $this->db->query("
			SELECT b.*, c.display_name, a.gol
			FROM class_quartal a
			JOIN learning_class b ON b.id = a.id_class
			JOIN users c ON c.npk = b.trainer
		")->result_array();

		$this->load->view('admin/setting_class_leaderboard', $data);
	}

	public function delete_setting()
	{
		$trainings_id = $this->input->post('id');

		if (!$trainings_id) {
			echo 'error';
			return;
		}

		$this->db->where('id_trainings', $trainings_id);
		$result = $this->db->delete('class_quartal');

		if ($result) {
			echo 'sukses';
		} else {
			echo 'error';
		}
	}

	public function delete_class_leaderboard($class_id)
	{
		$this->db->where('id_class', $class_id);
		$result = $this->db->delete('class_quartal');
		if ($result) {
			$this->session->set_flashdata('success', 'Class remove.');
		} else {
			$this->session->set_flashdata('error', 'Something wrong.');
		}
		redirect('admin/setting_class_leaderboard');
	}

	// public function unset_setting_leaderboard($id_class)
	// {
	// 	$this->db->where('id_class', $id_class);
	// 	$result = $this->db->update('leaderboard_setting', array('active' => 0) );

	// 	if($result){
	// 		$this->session->set_flashdata('success', 'Class Dihilangakan');
	// 		redirect('admin/setting_class_leaderboard');
	// 	}else{
	// 		$this->session->set_flashdata('error', 'Class Gagal Dihilangakan!');
	// 		redirect('admin/setting_class_leaderboard');
	// 	}
	// }

	public function add_class_leaderboard()
	{
		$id_class = $_POST['id_class'];
		$check = $this->db->query("SELECT * FROM class_quartal a WHERE a.id_class = $id_class")->num_rows();

		if ($check == 0) {
			$data = array(
				'id_class' 		=> $id_class,
				'gol'			=> $_POST['gol'],
				'last_update'		=> date('Y-m-d H:i:s'),
				'start_date'		=> $_POST['start_date'],
				'end_date'		=> $_POST['end_date'],
			);

			$result = $this->db->insert('class_quartal', $data);
			$update = $this->db->query("UPDATE publish_class SET is_hold = '' WHERE id_publish = $id_class");
			if ($result) {
				$this->session->set_flashdata('success', 'Class berhasil di setting ke Quartal berjalan');
				redirect('admin/setting_class_leaderboard');
			} else {
				$this->session->set_flashdata('error', 'Terjadi kendala saat setting class');
				redirect('admin/setting_class_leaderboard');
			}
		} else {
			$this->session->set_flashdata('error', 'Kelas sudaha ada.');
			redirect('admin/setting_class_leaderboard');
		}
	}

	public function showtrainer()
	{
		$id_class = $_POST['id_class'];
		$data = $this->db->query("
				SELECT a.*, b.display_name trainer, b.npk
				FROM learning_class a
				JOIN users b ON b.npk = a.trainer
				WHERE a.id = $id_class
			")->row_array();

		echo json_encode($data);
	}

	public function leaderboard_settings()
	{
		$data['page_title']					= 'PAKO PINTAR';
		$data['menu_name']					= 'leaderboard';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');

		$period_q = 1;
		$period_y = date("Y");

		if (date("n") == 1 || date("n") == 2 || date("n") == 3) {
			$period_q = 1;
		} else if (date("n") == 4 || date("n") == 5 || date("n") == 6) {
			$period_q = 2;
		} else if (date("n") == 7 || date("n") == 8 || date("n") == 9) {
			$period_q = 3;
		} else if (date("n") == 10 || date("n") == 11 || date("n") == 12) {
			$period_q = 4;
		}

		$query_leaderboard = "
			select lr.*, u.avatar,
			ifnull(get_last_pos(lr.npk, lr.period_q, lr.period_y),0) last_pos
			from leaderboard_result lr
			join users u on lr.npk = u.npk
			where lr.period_q = $period_q 
			and lr.period_y = $period_y 
			order by lr.pos asc";

		$data['data_leaderboard'] = $this->db->query($query_leaderboard)->result_array();

		$this->load->view('admin/leaderboard_settings', $data);
	}

	public function progress_idp1_detail($kode_request, $npk_emp)
	{
		$data['page_title']					= 'PAKO PINTAR';
		$data['menu_name']					= 'report';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		// $npk = $this->data['sess_userdata_pakopintar']['npk'];
		$data['request_tna']	= $kode = $this->db->query("
			select 
				a.request_by,
				b.id, b.kode_request, b.kode_competency, b.competency_name, b.npk, 
				b.nama, b.assignment_taken_date, b.score, c.grade, d.id_area, f.min_score,
				case
					when f.min_score <= b.score then 'PASSED'
					else 'FAIL'
				end status,
				(
					select 
						case
							when aa.status = 0 then 'Menunggu Approval Karyawan'
							when aa.status = 1 then 'Tidak Disetujui Karyawan'
							when aa.status = 2 then 'Menunggu Approval Division Head'
							when aa.status = 3 then 'Tidak Disetujui Div. Head'
							when aa.status = 4 then 'Menunggu Approval DIC'
							when aa.status = 5 then 'Tidak Disetujui DIC'
							when aa.status = 6 then 'Menunggu Approval DIC HRD'
							when aa.status = 7 then 'Tidak Disetujui DIC HRD'
							when aa.status = 8 then 'Disetujui'
							else 'IDP Belum Dibuat'
						end
					from idp_request_form aa
					where aa.kode_request_idp= a.kode_request
					and aa.npk_emp = b.npk
				) statusnya,
				(
					select aa.status
					from idp_request_form aa
					where aa.kode_request_idp= a.kode_request
					and aa.npk_emp = b.npk
				) statusnya1
			from idp_request a
			join idp_request_result b on a.kode_request = b.kode_request
			join euclid.masterdata c on b.npk = c.NPK
			join master_employee d on b.npk = d.npk,
			list_competency_detail f
			where a.kode_request = '$kode_request'
			and b.npk = $npk_emp
			and f.kode_competency = b.kode_competency 
			and f.plant = d.id_area
			and f.gol = c.GRADE
			and b.assignment_taken_date is not null
			group by a.kode_request, b.kode_competency, b.npk, b.id
		")->result_array();

		$data['request_tna_fail']	= $kode = $this->db->query("
			select 
				a.npk_emp, c.name area_of_development, d.name metode_development, b.metode_development_others, 
				b.detail_aktivitas_development, b.due_date, b.target_achievement, b.review, b.result
			from idp_request_form a
			join idp_request_form_detail b on a.kode_request = b.kode_request
			join list_competency c on b.area_of_development = c.kode_transaksi
			join list_metode_development d on b.metode_development = d.kode_transaksi
			where a.npk_emp = $npk_emp
			and a.kode_request_idp = '$kode_request'
			order by c.name asc, d.name asc
		")->result_array();
		$data['employee']	= $this->app_model->get_all_emp();

		$this->load->view('admin/idp_form_dev1_detail', $data);
	}

	public function progress_idp1()
	{
		$data['page_title']					= 'PAKO PINTAR';
		$data['menu_name']					= 'report';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');

		$data['request_tna']	= $this->db->query("
			select 
				a.request_by,
				b.id, b.kode_request, b.kode_competency, GROUP_CONCAT(b.competency_name) competency_name, b.npk, 
				b.nama, b.assignment_taken_date, b.score, c.grade, d.id_area, f.min_score,
				case
					when f.min_score < b.score then 'PASSED'
					else 'FAIL'
				end status,
				(
					select 
						case
							when aa.status = 0 then 'Menunggu Approval Karyawan'
							when aa.status = 1 then 'Tidak Disetujui Karyawan'
							when aa.status = 2 then 'Menunggu Approval Division Head'
							when aa.status = 3 then 'Tidak Disetujui Div. Head'
							when aa.status = 4 then 'Menunggu Approval DIC'
							when aa.status = 5 then 'Tidak Disetujui DIC'
							when aa.status = 6 then 'Menunggu Approval DIC HRD'
							when aa.status = 7 then 'Tidak Disetujui DIC HRD'
							when aa.status = 8 then 'Disetujui'
							else 'IDP Belum Dibuat'
						end
					from idp_request_form aa
					where aa.kode_request_idp= a.kode_request
					and aa.npk_emp = b.npk
				) statusnya,
				(
					select aa.status
					from idp_request_form aa
					where aa.kode_request_idp= a.kode_request
					and aa.npk_emp = b.npk
				) statusnya1,
				(
					select aa.id
					from idp_request_form aa
					where aa.kode_request_idp= a.kode_request
					and aa.npk_emp = b.npk
				) idnya1
			from idp_request a
			join idp_request_result b on a.kode_request = b.kode_request
			join euclid.masterdata c on b.npk = c.NPK
			join master_employee d on b.npk = d.npk,
			list_competency_detail f
			where f.kode_competency = b.kode_competency 
			and f.plant = d.id_area
			and f.gol = c.GRADE
			and b.assignment_taken_date is not null
			group by a.kode_request, b.npk
		")->result_array();

		$data['employee']	= $this->app_model->get_all_emp();

		$this->load->view('admin/idp_form_dev1', $data);
	}

	public function dashboard_2_ajax()
	{

		$year = $_POST['year'];
		$jenis = $_POST['jenis'];
		// $year = 2022;
		// $jenis = "dash";

		if ($jenis == "dash") {
			$enroll = $this->admin_model->dashboard_enrollment($year);
			$data_enrollment = array();

			foreach ($enroll as $key => $value) {
				$data_enrollment[$value['gol']][$value['sudah_enroll']] = $value['counter'];
			}

			$data_kelas = $this->admin_model->dashboard_kelas_dibuka($year);
			$data_kelas_dibuka = array();
			$data_kelas_dibuka1 = array();
			$data_kelas_dibuka4 = array();
			$data_kelas_dibuka5 = array();

			foreach ($data_kelas as $key => $value) {
				$data_kelas_dibuka[$value['category_name']][$value['gol']] = $value['total'];
				if ($value['gol'] == 1) {
					if ($value['total'] > 0) {
						array_push($data_kelas_dibuka1, $value['total']);
					} else {
						array_push($data_kelas_dibuka1, 0);
					}
				} else if ($value['gol'] == 4) {
					if ($value['total'] > 0) {
						array_push($data_kelas_dibuka4, $value['total']);
					} else {
						array_push($data_kelas_dibuka4, 0);
					}
				} else if ($value['gol'] == 5) {
					if ($value['total'] > 0) {
						array_push($data_kelas_dibuka5, $value['total']);
					} else {
						array_push($data_kelas_dibuka5, 0);
					}
				}
			}

			$result = array();

			$result['enrollment'] = $data_enrollment;
			$result['data_kelas_dibuka'] = $data_kelas_dibuka;
			$result['data_kelas_dibuka1'] = $data_kelas_dibuka1;
			$result['data_kelas_dibuka4'] = $data_kelas_dibuka4;
			$result['data_kelas_dibuka5'] = $data_kelas_dibuka5;

			echo json_encode($result);
		} else if ($jenis == "enrollment") {
			$gol = $_POST['gol'];
			$enroll1 = $_POST['enroll'];

			$enroll = $this->admin_model->dashboard_enrollment_plant($year, $gol, $enroll1);
			$data_enrollment = array();

			$enroll_val = array();
			$enroll_label = array();
			$enroll_col = array();

			$color = ['#26de81', '#4b7bec', '#fa8231', '#a55eea'];

			$index = 0;
			foreach ($enroll as $key => $value) {
				array_push($enroll_val, $value['counter']);
				array_push($enroll_label, $value['plant']);
				array_push($enroll_col, $color[$index]);
				$index++;
			}

			$result['enroll_val'] = $enroll_val;
			$result['enroll_label'] = $enroll_label;
			$result['enroll_col'] = $enroll_col;
			echo json_encode($result);
		}
	}

	public function dashboard_2()
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'dashboard';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');

		$data['cur_date']					= date("d-M-Y");

		$year = date("Y");

		$data['kelas_dibuka_gol_13'] = $this->admin_model->get_publish_class_by_gol('1-3');
		$data['kelas_dibuka_gol_4'] = $this->admin_model->get_publish_class_by_gol('4');
		$data['kelas_dibuka_gol_5'] = $this->admin_model->get_publish_class_by_gol('5');

		$data['enrollment_class_gol_13'] = $this->admin_model->get_enrollment_class_by_gol('1-3');
		$data['enrollment_class_gol_4'] = $this->admin_model->get_enrollment_class_by_gol('4');
		$data['enrollment_class_gol_5'] = $this->admin_model->get_enrollment_class_by_gol('5');

		//nilai & feedback
		$data_nilai_r = $this->admin_model->dashboard_nilai($year);
		$data_nilai = array();

		foreach ($data_nilai_r as $key => $value) {
			$data_nilai[$value['class_category']]['min_score'] = $value['min_score'];
			$data_nilai[$value['class_category']]['pretest'] = $value['pretest'];
			$data_nilai[$value['class_category']]['posttest'] = $value['posttest'];
		}

		$data['data_nilai'] = $data_nilai;

		$data_feedback = array();

		foreach ($this->admin_model->dashboard_feedback($year) as $key => $value) {
			$data_feedback[$value['feedback_category']] = $value['total'];
		}

		$data['data_feedback'] = $data_feedback;

		//basic mentality dkk donat
		$data_nilai_r_bm = $this->admin_model->dashboard_nilai_cat($year, 1);
		$data_nilai_bm_label = array();
		$data_nilai_bm_val = array();
		$data_nilai_bm_col = array();

		$i = 0;
		foreach ($data_nilai_r_bm as $key => $value) {
			$data_nilai_bm_label[$value['class_category']][$i] = "'" . $value['class_name'] . "'";
			$data_nilai_bm_val[$value['class_category']][$i] = $value['koef'];
			$data_nilai_bm_col[$value['class_category']][$i] = "'#" . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT) . "'";
			$i++;
		}

		$data['data_nilai_bm_label'] = $data_nilai_bm_label;
		$data['data_nilai_bm_val'] = $data_nilai_bm_val;
		$data['data_nilai_bm_col'] = $data_nilai_bm_col;

		//basic mentality stacked
		$data_nilai_bm_stacked_r = $this->admin_model->dashboard_nilai_cat_stacked($year, 1);
		$data_nilai_bm_stacked_label = array();
		$data_nilai_bm_stacked_val = array();
		$data_nilai_bm_stacked_col = array("'#63c0f4'", "'#dd900c'", "'#0d9308'", "'#1edeb7'", "'#e05eb9'", "'#c1c47d'");


		foreach ($data_nilai_bm_stacked_r as $key => $value) {
			array_push($data_nilai_bm_stacked_label, $value['progress_name']);
			array_push($data_nilai_bm_stacked_val, $value['koef']);
			// array_push($data_nilai_bm_stacked_col, "'#" . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT)."'");
		}
		$data['data_nilai_bm_stacked_label'] = $data_nilai_bm_stacked_label;
		$data['data_nilai_bm_stacked_val'] = $data_nilai_bm_stacked_val;
		$data['data_nilai_bm_stacked_col'] = $data_nilai_bm_stacked_col;

		//leadership stacked
		$data_nilai_ld_stacked_r = $this->admin_model->dashboard_nilai_cat_stacked($year, 2);
		$data_nilai_ld_stacked_label = array();
		$data_nilai_ld_stacked_val = array();
		$data_nilai_ld_stacked_col = array("'#63c0f4'", "'#dd900c'", "'#0d9308'", "'#1edeb7'", "'#e05eb9'", "'#c1c47d'");

		foreach ($data_nilai_ld_stacked_r as $key => $value) {
			array_push($data_nilai_ld_stacked_label, $value['progress_name']);
			array_push($data_nilai_ld_stacked_val, $value['koef']);
			// array_push($data_nilai_ld_stacked_col, "'#" . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT)."'");
		}

		$data['data_nilai_ld_stacked_label'] = $data_nilai_ld_stacked_label;
		$data['data_nilai_ld_stacked_val'] = $data_nilai_ld_stacked_val;
		$data['data_nilai_ld_stacked_col'] = $data_nilai_ld_stacked_col;

		//technical skill stacked
		$data_nilai_ts_stacked_r = $this->admin_model->dashboard_nilai_cat_stacked($year, 3);
		$data_nilai_ts_stacked_label = array();
		$data_nilai_ts_stacked_val = array();
		$data_nilai_ts_stacked_col = array("'#63c0f4'", "'#dd900c'", "'#0d9308'", "'#1edeb7'", "'#e05eb9'", "'#c1c47d'");

		foreach ($data_nilai_ts_stacked_r as $key => $value) {
			array_push($data_nilai_ts_stacked_label, $value['progress_name']);
			array_push($data_nilai_ts_stacked_val, $value['koef']);
			// array_push($data_nilai_ts_stacked_col, "'#" . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT)."'");
		}

		$data['data_nilai_ts_stacked_label'] = $data_nilai_ts_stacked_label;
		$data['data_nilai_ts_stacked_val'] = $data_nilai_ts_stacked_val;
		$data['data_nilai_ts_stacked_col'] = $data_nilai_ts_stacked_col;
		$data['year'] = $year;

		// var_dump($data['enrollment_class_gol_5']);
		// return false;
		$this->load->view('admin/dashboard_2', $data);
	}

	public function dashboard_1()
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'dashboard_1';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');

		$data['cur_date']					= date("d-M-Y");
		$data['general_enrollment'] 		= $this->admin_model->dash1_general_enrollment();
		$data['persebaran_mp_per_plant'] 	= $this->admin_model->dash1_persebaran_mp_per_plant();
		$data['enrollment_per_kategori']	= $this->admin_model->dash1_enroll_by_cat();
		$data['enrollment_tiap_plant']		= $this->admin_model->get_sum_persebaran_enroll_mp_tiap_plant();
		$data['resume_nilai_general']		= $this->admin_model->get_dash1_resume_nilai_general();
		$data['feedback_general']			= $this->admin_model->get_dash1_feedback_general();
		$data['fav_trainer']				= $this->admin_model->get_dash1_fav_trainer();

		// BASIC MENTALITY 
		$data['progress_basic_mentality']	= $this->admin_model->get_dash1_progress_training_by_cat(1);
		$data['enrollment_basic_mentality']	= $this->admin_model->get_dash1_qty_enroll_by_cat(1);
		$data['nilai_basic_mentality']		= $this->admin_model->get_dash1_resume_nilai_by_cat(1);
		$data['feedback_basic_mentality']	= $this->admin_model->get_dash1_feedback_by_cat(1);
		$data['total_enroll_by_cat']	= $this->admin_model->get_total_enroll_by_cat(1);


		//LEADERSHIP
		$data['progress_leadership']	= $this->admin_model->get_dash1_progress_training_by_cat(2);
		$data['enrollment_leadership']	= $this->admin_model->get_dash1_qty_enroll_by_cat(2);
		$data['nilai_leadership']		= $this->admin_model->get_dash1_resume_nilai_by_cat(2);
		$data['feedback_leadership']	= $this->admin_model->get_dash1_feedback_by_cat(2);
		$data['total_enroll_by_cat_leadership']	= $this->admin_model->get_total_enroll_by_cat(2);


		//TECHNICAL SKILL
		$data['progress_technical_skill']	= $this->admin_model->get_dash1_progress_training_by_cat(3);
		$data['enrollment_technical_skill']	= $this->admin_model->get_dash1_qty_enroll_by_cat(3);
		$data['nilai_technical_skill']		= $this->admin_model->get_dash1_resume_nilai_by_cat(3);
		$data['feedback_technical_skill']	= $this->admin_model->get_dash1_feedback_by_cat(3);
		$data['total_enroll_by_cat_technical_skill']	= $this->admin_model->get_total_enroll_by_cat(3);


		$this->load->view('admin/dashboard_1', $data);
	}

	public function persebaran_mp_by_plant($p_plant, $year = null, $gol = null, $enroll = null)
	{
		if ($p_plant == 'INKO') {
			$p_plant = 'INKO';
		} else if ($p_plant == 'OFFICE') {
			$p_plant = 'OFFICE';
		} else if ($p_plant == 'PAKO%202W') {
			$p_plant = 'PAKO 2W';
		} else if ($p_plant == 'PAKO%204W') {
			$p_plant = 'PAKO 4W';
		} else {
			$p_plant = '';
		}

		$data['page_title']					= 'PAKO PINTAR';
		$data['menu_name']					= 'dashboard_1';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');

		$data['cur_date']					= date("d-M-Y");
		$data['enroll_by_dept'] 			= $this->admin_model->get_sum_qty_enrolled_by_plant($p_plant);
		$data['plant_name']					= $p_plant;
		$this->load->view('admin/persebaran_mp_by_plant', $data);
	}

	public function persebaran_mp_by_dept($p_dept)
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'dashboard_1';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['cur_date']					= date("d-M-Y");
		$data['enroll_mp_by_dept'] 		= $this->admin_model->get_enroll_mp_by_dept($p_dept);
		$data['dept_name']					= $this->db->query("SELECT nama_dept from master_dept where id = $p_dept ")->row()->nama_dept;
		$this->load->view('admin/persebaran_mp_by_dept', $data);
	}

	public function submited_assignment()
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'submited_assignment';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$this->load->view('admin/submited_assignment', $data);
	}


	/*
	 * MENU SETTING CLASS BARU
	 */

	public function setting()
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'development program';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['list_kelas']				= $this->db->query("SELECT id_trainings,kurikulum, jenis_training, sub_training, nama_training, sub_gol
											FROM setup_class
											ORDER BY sub_gol ASC ")->result_array();
		$data['get_gol']				= $this->db->query(" SELECT sub_gol FROM master_subgol ORDER BY sub_gol ASC")->result_array();

		if (isset($_FILES["csv_file"]["name"])) {
			$path = $_FILES["csv_file"]["tmp_name"];
			$object = PHPExcel_IOFactory::load($path);
			foreach ($object->getWorksheetIterator() as $worksheet) {
				$highestRow = $worksheet->getHighestRow();
				$highestColumn = $worksheet->getHighestColumn();
				for ($row = 2; $row <= $highestRow; $row++) {
					$no = $worksheet->getCellByColumnAndRow(0, $row)->getValue();
					$kurikulum = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
					$jenis_training = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
					$sub_training = $worksheet->getCellByColumnAndRow(3, $row)->getValue();
					$nama_training = $worksheet->getCellByColumnAndRow(4, $row)->getValue();
					$sub_gol = $worksheet->getCellByColumnAndRow(5, $row)->getValue();

					$temp_data[] = array(
						'seq'				=> $this->generateRandomString(6),
						'kurikulum'			=> $kurikulum,
						'jenis_training'	=> $jenis_training,
						'sub_training'		=> $sub_training,
						'nama_training'		=> $nama_training,
						'sub_gol'			=> $sub_gol,
						'creation_date'		=> date('Y-m-d H:i:s'),
					);
				}
			}
			$insert = $this->db->insert_batch('setup_class', $temp_data);
			redirect("admin/setting");
		}

		$this->load->view('admin/setting', $data);
	}

	public function get_edit_details()
	{
		$id = $_POST['id_trainings'];
		$data = $this->db->query("SELECT * FROM setup_class WHERE id_trainings = '$id' ")->row_array();
		echo json_encode($data);
	}

	public function save_edit_details()
	{
		$id = $_POST['id_trainings'];
		if (empty($id)) {
			echo json_encode(array('status' => 'error', 'message' => 'ID training tidak ditemukan'));
			return;
		} else {
			$data = array(
				'kurikulum' => $_POST['kurikulum'],
				'jenis_training' => $_POST['jenis_training'],
				'sub_training' => $_POST['sub_training'],
				'nama_training' => $_POST['nama_training'],
				'sub_gol' => $_POST['sub_gol'],
			);
			$insert = $this->db->update('setup_class', $data, array('id_trainings' => $id));

			$data2 = array(
				'jenis_training' => $_POST['jenis_training'],
				'nama_training' => $_POST['nama_training'],
				'sub_gol' => $_POST['sub_gol'],
			);

			$insert2 = $this->db->update('publish_class', $data2, array('setup_id' => $id));
			echo json_encode(array('status' => 'success', 'message' => 'Data berhasil diupdate'));
		}
		redirect("admin/setting");
	}

	public function get_data_by_golongan()
	{
		$id = $_POST['sub_gol'];
		$data = $this->db->query(
			"SELECT id_trainings, kurikulum, nama_training, sub_gol, jenis_training, sub_training
			 FROM setup_class 
			 WHERE sub_gol = '$id'
			"
		)->result_array();
		$json_data = json_encode($data);
		echo $json_data;
	}

	public function get_data_listMP()
	{
		$listMP = $this->input->post('sub_gol');

		if (!$listMP || !is_string($listMP)) {
			return $this->output
				->set_content_type('application/json')
				->set_output(json_encode(['error' => 'Invalid input']));
		}
		if ($listMP == "MGN") {
			$whre = " level in ('PG5', 'PG6') ";
		} else {
			$whre = " a.grade = '$listMP' ";
		}
		$query = $this->db->query(
			"SELECT a.npk, a.name, a.unit_name dept FROM v_master_mp_euclid a WHERE $whre ORDER BY a.name ASC"
		);
		$data = $query->result_array();

		return $this->output
			->set_content_type('application/json')
			->set_output(json_encode($data));
	}

	public function input_data_publish()
	{

		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');

		//tangkap data dari form
		$semester = $this->input->post('semester');
		$year = $this->input->post('year');
		$sub_gol = $this->input->post('sub_gol');
		$data_training = $this->input->post('target'); // Array of selected target checkboxes
		$list_emp = $this->input->post('mp');

		//cek apakah data sudah ada di database
		// $cek = $this->db->query("SELECT * FROM publish_class WHERE semester = '$semester' AND tahun = '$year' ")->num_rows();
		//insert database
		// if ($cek == 0) { 
		//mulai transaksi
		$this->db->trans_start();

		foreach ($data_training as $key => $value) {
			$data_publish = array(
				'setup_id' => $value,
				'semester' => $semester,
				'tahun' => $year,
				'is_hold' => 'locked',
				'creation_date' => date('Y-m-d H:i:s')
			);
			$insert = $this->db->insert('publish_class', $data_publish);
		}

		//kondisi jika sub_training adalah Pako Pintar dan dojo
		$data_learning_class = array();
		foreach ($data_training as $key => $value) {
			$cek_sub_training = $this->db->query("SELECT sub_training FROM setup_class WHERE id_trainings = '$value' ")->row()->sub_training;
			if ($cek_sub_training == 'Pako Pintar' || $cek_sub_training == 'Dojo') {
				$data_learning_class[] = array(
					'setup_id' => $value,
					'class_name' => $this->db->query("SELECT nama_training FROM setup_class WHERE id_trainings = '$value' ")->row()->nama_training,
					'class_category' => $this->db->query("SELECT kurikulum FROM setup_class WHERE id_trainings = '$value' ")->row()->kurikulum,
					'created_by' => $data['sess_userdata_pakopintar']['id'],
					'creation_date' => date('Y-m-d H:i:s')
				);
			}
		}

		$learning_insert = true;
		if (!empty($data_learning_class)) {
			$learning_insert = $this->db->insert_batch('learning_class', $data_learning_class);
		}

		$this->db->trans_complete(); // Selesaikan transaksi

		if ($this->db->trans_status() === FALSE) {
			// Jika transaksi gagal
			echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan saat menyimpan data.']);
		} else {
			echo json_encode(['success' => true, 'message' => 'Data berhasil disimpan.']);
		}
		// } else {
		// 	echo json_encode(['success' => false, 'message' => 'Data sudah ada di database publish class!, Lihat Di Monitoring Setting']);
		// }
	}

	public function publish_class_new()
	{
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$user_id =  $data['sess_userdata_pakopintar']['id'];
		$data_publish_class = array();
		$data_learning_class = array();

		$target = $this->input->post('target');
		$id_trainings = $this->input->post('id_trainings');
		$jenis_training = $this->input->post('jenis_training');
		$nama_training = $this->input->post('nama_training');
		$sub_training = $this->input->post('sub_training');
		$kurikulum = $this->input->post('kurikulum');
		$sub_gol = $this->input->post('sub_gol');
		$tahun = $this->input->post('year');
		$semester = $this->input->post('semester');


		foreach ($target as $key => $value) {
			$data_publish[] = array(
				'setup_id' => $id_trainings[$key],
				'tahun' => $tahun,
				'semester' => $semester,
				'creation_date' => date('Y-m-d H:i:s')
			);

			if ($sub_training[$key] == 'Pako Pintar') {
				$data_learning_class[] = array(
					'setup_id' => $id_trainings[$key],
					'class_name' => $nama_training[$key],
					'class_category' => $kurikulum[$key],
					'created_by' => $user_id,
					'creation_date' => date('Y-m-d H:i:s')
				);
			}
		}

		// Insert data into publish_class table
		$publish_insert = $this->db->insert_batch('publish_class', $data_publish_class);
		$learning_insert = true;

		if (!empty($data_learning_class)) {
			$learning_insert = $this->db->insert_batch('learning_class', $data_learning_class);
		}
		if ($publish_insert && $learning_insert) {
			$this->session->set_flashdata('success', 'Data Berhasil di Publish');
			// echo $this->db->last_query();
			$response = array('success' => true, 'message' => 'Data berhasil di Publish');
		} else {
			$this->session->set_flashdata('error', 'Terjadi Kesalahan');
			// echo $this->db->last_query();
			$response = array('success' => false, 'message' => 'Gagal menyimpan data');
		}

		echo json_encode($response);
	}


	public function delete_kelas()
	{
		$id = $this->input->post('id');

		if (!$id) {
			$this->session->set_flashdata('error', 'ID kelas tidak ditemukan');
			redirect('admin/setting'); // arahkan ke halaman setting
			return;
		}

		$this->db->where('id_trainings', $id);
		$deleted = $this->db->delete('setup_class');

		if ($deleted) {
			$this->session->set_flashdata('success', 'Kelas berhasil dihapus');
		} else {
			$this->session->set_flashdata('error', 'Gagal menghapus kelas');
		}

		redirect('admin/setting');
	}


	public function monitoring_setting()
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'monitoring';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['list_plant']			= $this->admin_model->get_list_plant();
		$data['monclass']			= $this->db->query("SELECT a.id_trainings, a.kurikulum, a.jenis_training, a.sub_training, a.nama_training, a.sub_gol, b.semester, b.tahun, b.is_hold
												FROM setup_class a
												LEFT JOIN publish_class AS b ON b.setup_id = a.id_trainings
												WHERE b.semester IS NOT NULL 
												ORDER BY a.sub_gol ASC")->result_array();
		$this->load->view('admin/monitoring_setting', $data);
	}

	public function unlock_class($id)
	{
		$id = $this->input->post('setup_id');
		$unlock = $this->db->query("UPDATE publish_class SET is_hold = 'unlocked' WHERE setup_id = '$id' ");
		if ($unlock) {
			echo json_encode(array('status' => 'success', 'message' => 'Data berhasil di unlock'));
		} else {
			echo json_encode(array('status' => 'error', 'message' => 'Data gagal di unlock'));
		}
	}

	public function monitoring()
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'development program';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['list_plant']			= $this->admin_model->get_list_plant();
		$data['monclass']			= $this->db->query("SELECT a.*, b.semester
												FROM transaksi_class a
												LEFT JOIN publish_class AS b ON a.setup_id = b.id_publish
												WHERE NOT EXISTS ( SELECT 1 FROM transaksi_class WHERE sub_training = 'Pako Pintar' AND a.sub_training = 'Pako Pintar')
												ORDER BY a.sub_gol ASC ")->result_array();
		$this->load->view('admin/monitoring', $data);
	}


	public function monitoring_agenda()
	{
		$data['page_title']			= 'PAKO PINTAR';
		$data['menu_name']		= 'development program';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['list_plant']			= $this->admin_model->get_list_plant();
		$data['monclass']			= $this->db->query("
		SELECT a.setup_id, a.enroll_id, a.kurikulum, a.sub_training, a.jenis_training, a.nama_training, a.sub_gol, b.semester, a.start_date, a.end_date,
		GROUP_CONCAT(a.nama_user ORDER BY a.nama_user ASC SEPARATOR '<br>') AS name_user
		-- CONCAT(a.start_date, ' - ', a.end_date) AS available_waktu
		FROM transaksi_class a
		LEFT JOIN publish_class b ON a.setup_id = b.id_publish
		GROUP BY a.enroll_id")->result_array();

		$this->load->view('admin/monitoring_agenda', $data);
	}

	public function get_detail_setup()
	{
		$id = $this->input->post('setup_id');
		$data = $this->db->query("SELECT tc.*, b.semester, GROUP_CONCAT(tc.nama_user) AS name_user,GROUP_CONCAT(tc.npk) AS npk FROM transaksi_class tc LEFT JOIN publish_class AS b ON tc.setup_id = b.id_publish WHERE tc.setup_id = '$id' ")->result_array();
		if (!empty($data)) {
			$data = $data[0];
		};
		echo json_encode($data);
	}

	public function get_training_details()
	{
		$id_trx_class = $this->input->post('id_trx_class');
		$training_details = $this->admin_model->get_training_details($id_trx_class);
		header('Content-Type: application/json');
		echo json_encode($training_details);
	}

	public function update_training_details()
	{
		$id_trx_class = $this->input->post('id_trx_class');
		if (empty($id_trx_class)) {
			echo json_encode(array('status' => 'error', 'message' => 'ID transaksi tidak ditemukan'));
			return;
		} else {
			$data = array(
				'kurikulum' => $this->input->post('kurikulum'),
				'npk' => $this->input->post('npk'),
				'jenis_training' => $this->input->post('jenis_training'),
				'sub_training' => $this->input->post('sub_training'),
				'nama_training' => $this->input->post('nama_training'),
				'sub_gol' => $this->input->post('sub_gol'),
				'nama_user' => $this->input->post('nama_user'),
				'start' => $this->input->post('start_date'),
				'end' => $this->input->post('end_date'),
				'last_update' => date('Y-m-d H:i:s')
			);

			$awal = $data['start'];
			$akhir = $data['end'];

			$start_date = date('l, j F Y', strtotime($awal));
			$end_date = date('l, j F Y', strtotime($akhir));

			$update = $this->db->query(" UPDATE transaksi_class 
									SET 	start_date = '" . date('Y-m-d', strtotime($data['start'])) . "',
										end_date = '" . date('Y-m-d', strtotime($data['end'])) . "',
										last_update = '" . date('Y-m-d H:i:s') . "'
									WHERE id_trx_class = '" . $id_trx_class . "' ");
		}
		redirect("admin/monitoring");
	}


	public function update_agenda()
	{
		$id = $this->input->post('setup_id');
		if (empty($id)) {
			echo json_encode(array('status' => 'error', 'message' => 'ID transaksi tidak ditemukan : ' . $id));
			return;
		} else {
			$data = array(
				'kurikulum' => $this->input->post('kurikulum'),
				'npk' => $this->input->post('npk'),
				'jenis_training' => $this->input->post('jenis_training'),
				'sub_training' => $this->input->post('sub_training'),
				'nama_training' => $this->input->post('nama_training'),
				'sub_gol' => $this->input->post('sub_gol'),
				'user' => $this->input->post('user'),
				'start' => $this->input->post('start_date'),
				'end' => $this->input->post('end_date'),
				'lokasi' => $this->input->post('lokasi'),
				'silabus' => $this->input->post('silabus'),
				'last_update' => date('Y-m-d H:i:s')
			);

			$awal = $data['start'];
			$akhir = $data['end'];

			$start_date = date('l, j F Y', strtotime($awal));
			$end_date = date('l, j F Y', strtotime($akhir));
			$update = $this->db->query(" UPDATE transaksi_class 
                                     SET lokasi = '" . $data['lokasi'] . "',
                                         silabus = '" . $data['silabus'] . "',
                                         last_update = '" . $data['last_update'] . "'
                                     WHERE setup_id = '" . $id . "' ");

			// Memisahkan string menjadi array
			$nama_user_array = explode(",", $data['user']);
			$npk_array = explode(",", $data['npk']);

			// Mengirim email satu per satu
			foreach ($nama_user_array as $index => $nama_user) {
				$npk = $npk_array[$index];
				// Query untuk mengambil data email
				$data_email = $this->db->query("SELECT a.WORKMAIL, a.NAME, a.NPK
                                        FROM euclid.masterdata AS a
                                        WHERE a.WORKMAIL NOT LIKE '%@gmail.com'
                                        AND a.NAME = '" . $nama_user . "' 
                                        AND a.NPK ='" . $npk . "'")->row_array();

				if (!empty($data_email)) {
					// Email notification
					// $to = $data_email['WORKMAIL'];
					$to = 'pebry.prakoso@pakoakuina.com';
					$cc = array('pebry.prakoso@pakoakuina.com');
					$subject = "Jadwal Training | " . $data['nama_training'];
					$message = "Hai, <strong>" . $data_email['NAME'] . "</strong> <br><br> 
                        Jadwal Training yang sudah Anda ambil di Pako Pintar adalah sebagai berikut : <br><br>
                        <table>
                            <tr>
                                <td>Nama Training</td>
                                <td> : </td>
                                <td> </td>
                                <td><b>" . $data['nama_training'] . "</b></td>
                            </tr>
                            <tr>
                                <td>Jenis Training</td>
                                <td> : </td>
                                <td> </td>
                                <td><b>" . $data['jenis_training'] . "</b></td>
                            </tr>
                            <tr>
                                <td>Waktu Training</td>
                                <td> : </td>
                                <td> </td>
                                <td><b>" . $start_date . " - " . $end_date . "</b></td>
                            </tr>
                            <tr>
                                <td>Lokasi</td>
                                <td> : </td>
                                <td> </td>
                                <td><b>" . $data['lokasi'] . "</b></td>
                            </tr>
                        </table>
                        <br><br>
                        Mohon diusahakan untuk bisa mengikuti dan mempersiapkan diri terkait training tersebut.<br>
                        <span style='color: red; font-weight: bold;'>*Jika training eksternal, tim training akan Follow up peserta terkait transportasi/akomodasi.</span><br><br>
                        <b>More Information</b> : <span style='color: blue; font-weight: bold;'><a href='https://wa.me/6288802703870'>088802703870</a></span></span> (Adi), 
                        <span style='color: blue; font-weight: bold;'><a href='https://wa.me/6285719626891'>085719626891</a></span>(Ericka)";

					// Create .ics file content
					$ics_content = "BEGIN:VCALENDAR\r\n"
						. "VERSION:2.0\r\n"
						. "PRODID:-//PAKOGROUP//Pako Training//EN\r\n"
						. "METHOD:REQUEST\r\n"
						. "BEGIN:VEVENT\r\n"
						. "UID:" . uniqid() . "\r\n"
						. "DTSTAMP:" . gmdate('Ymd') . 'T' . gmdate('His') . "Z\r\n"
						. "DTSTART:" . gmdate('Ymd\THis\Z', strtotime($data['start'])) . "\r\n"
						. "DTEND:" . gmdate('Ymd\THis\Z', strtotime($data['end'])) . "\r\n"
						. "SUMMARY:" . $data['nama_training'] . "\r\n"
						. "DESCRIPTION:" . $data['jenis_training'] . "\r\n"
						. "LOCATION:PAKOAKUINA CAR WHEEL\r\n"
						. "END:VEVENT\r\n"
						. "END:VCALENDAR\r\n";

					// Write .ics file to a temporary location
					$file_path = "./tmp/appointment.ics";
					file_put_contents($file_path, $ics_content);

					// Send email with .ics file as attachment
					$config = array(
						'protocol'  => 'smtp',
						'smtp_host' => '192.168.10.9',
						'smtp_port' => 25,
						'smtp_user' => 'no-reply.pakopintar@pakoakuina.com',
						'smtp_pass' => 'Pako.2022',
						'mailtype'  => 'html',
						'charset'   => 'utf-8'
					);

					$this->email->initialize($config);
					$this->email->set_mailtype("html");
					$this->email->set_newline("\r\n");
					$this->email->to($to);
					$this->email->cc($cc);
					$this->email->from('no-reply.pakopintar', 'Pako Pintar');
					$this->email->subject($subject);
					$this->email->message($message);

					// Send email
					$this->email->attach($file_path);
					$this->email->send();
					unlink($file_path);
				} else {
					echo json_encode(array('status' => 'error', 'message' => 'Data email tidak ditemukan untuk pengguna ' . $nama_user . ' dengan NPK ' . $npk));
				}
			}
		}
		// echo $this->db->last_query();
		redirect("admin/monitoring_agenda");
	}

	public function delete_detail($id)
	{
		$delete = $this->db->query("DELETE FROM publish_class WHERE setup_id = '$id' ");
		$this->db->query("DELETE FROM learning_class WHERE setup_id = '$id' ");
		if ($delete) {
			echo json_encode(array('status' => 'success', 'message' => 'Data berhasil dihapus'));
		} else {
			echo json_encode(array('status' => 'error', 'message' => 'Terjadi kesalahan saat menghapus data'));
		}
	}

	public function tna_calender()
	{
		$data['page_title']					= 'PAKO PINTAR';
		$data['menu_name']					= 'development program';
		$data['sess_userdata_pakopintar'] 		= $this->session->userdata('sess_userdata_pakopintar');
		$all_data = $this->db->query("SELECT kurikulum, sub_training, jenis_training, nama_training, enroll_id, 		lokasi, silabus,
								is_feedback, date_feedback, id_trx_class, setup_id, report_id, start_date, end_date, nama_user,
								GROUP_CONCAT(CONCAT(nama_user)) AS name_user
								FROM transaksi_class
								GROUP BY nama_training ")->result_array();

		// Format data untuk FullCalendar
		$v_arr = array();
		foreach ($all_data as $value) {
			if (empty($value['is_feedback'])) {
				$finish = 'Belum Terlaksana';
			} else {
				$finish = 'Sudah Terlaksana';
			}
			$tmp = array(
				'title' => $value['nama_training'],
				'start' => $value['start_date'],
				'end' => $value['end_date'],
				'extendedProps' => array(
					'description' => $value['silabus'],
					'location' => $value['lokasi'],
					'type' => $value['jenis_training'],
					'sub' => $value['sub_training'],
					'user' => $value['name_user'],
					'finish' => $finish
				),
				'color' => "#3646C9",
				'textColor' => '#fff'
			);
			array_push($v_arr, $tmp);
		}
		// Encode data ke JSON
		$data['data_calendar'] = json_encode($v_arr);

		$this->load->view('admin/calendar', $data);
	}

	public function input_laporan()
	{
		$data['page_title']					= 'PAKO PINTAR';
		$data['menu_name']					= 'Laporan Training';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['laporan'] = $this->db->query(" SELECT kurikulum, sub_training, jenis_training, nama_training, enroll_id,
										CASE 
										WHEN status = 1 THEN 'Belum Dibuat' 
										WHEN status = 2 THEN 'Menunggu Approval' 
										WHEN status = 3 THEN 'Approve by' 
										WHEN status = 4 THEN 'Reject' 
										ELSE 'status tidak dikenal'
										END AS status,
										GROUP_CONCAT(CONCAT(nama_user, ' (', npk, ')') ORDER BY npk SEPARATOR '<br>,') AS name_user,
										is_feedback, date_feedback, id_trx_class, setup_id, report_id, start_date, end_date
										FROM transaksi_class
										WHERE status IN (1, 2)
										GROUP BY nama_training ")->result_array();

		$this->load->view('admin/input_laporan', $data);
	}


	public function input_laporan_add($kode_request)
	{
		$this->data['page_title']                  = 'PAKO PINTAR';
		$this->data['menu_name']                   = 'Add Laporan Training';
		$this->data['sess_userdata_pakopintar']   = $this->session->userdata('sess_userdata_pakopintar');

		$this->data['data_update'] = $this->db->query(" SELECT a.kurikulum, a.sub_training, a.jenis_training, a.nama_training, a.dokumentasi, a.lokasi,
                                            GROUP_CONCAT(a.npk) npk,
                                            GROUP_CONCAT(a.dokumentasi) lampiran,
                                            GROUP_CONCAT(CONCAT(a.nama_user)) AS name_user,
                                            GROUP_CONCAT(IFNULL(euclid.masterdata.UNIT_NAME,'-')) dept_old,
                                            a.is_feedback, a.date_feedback, a.id_trx_class, a.setup_id, a.report_id, 
                                            DATE(a.start_date) AS start_date, DATE(a.end_date) AS end_date,
                                            DATEDIFF(a.end_date, a.start_date) + 1 AS date_diff
                                            FROM transaksi_class a
                                            LEFT JOIN euclid.masterdata ON euclid.masterdata.NPK = a.npk
                                            WHERE a.setup_id = '$kode_request'
                                            GROUP BY a.nama_training ")->row_array();

		$this->data['data_update1'] = $this->db->query(" SELECT GROUP_CONCAT(a.konfirmasi) confirm
                                            FROM transaksi_absensi AS a
                                            WHERE a.id_training = '$kode_request' ")->row_array();

		$this->data['attachment'] = $this->db->query(" SELECT DISTINCT b.file_path
                                          FROM transaksi_class a
                                          LEFT JOIN transaksi_dokumentasi AS b ON b.id_training = a.setup_id
                                          WHERE setup_id = '$kode_request'
                                          AND b.file_path NOT LIKE '%dok_ext%'")->result_array();

		$this->data['lampiran'] = $this->db->query(" SELECT file_path
                                            FROM laporan_dokumentasi
                                            WHERE file_path NOT LIKE '%dok_%'")->result_array();

		$this->data['kode_request'] = $kode_request;

		// Tambahkan baris ini untuk ambil data trainer dari model
		$this->data['data_trainer'] = $this->model->get_trainer($kode_request);

		$this->load->view('admin/input_laporan_add', $this->data);
	}


	public function report_dojoTraining()
	{
		$data['page_title']					= 'PAKO PINTAR';
		$data['menu_name'] 					= 'report';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['list_plant']					= $this->db->query("SELECT distinct plant from history_training")->result_array();
		$data['list_namaTraining']			= $this->db->query("SELECT distinct nama_training from history_training")->result_array();
		$data['month'] 						= isset($_GET['opt_month']) ? $_GET['opt_month'] : date('m');
		$data['nama_plant']					= isset($_GET['opt_plant']) ? $_GET['opt_plant'] : '';
		$data['nama_training']				= isset($_GET['opt_training']) ? $_GET['opt_training'] : '';
		$data['dojoHistory'] 				= $this->admin_model->get_dojoHistory($data['month'], $data['nama_plant'], $data['nama_training']);
		$this->load->view('admin/report/report_dojoTraining', $data);
	}

	public function approval_training()
	{
		$data['page_title']					= 'PAKO PINTAR';
		$data['menu_name']					= 'Laporan Training';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['laporan'] = $this->db->query(" SELECT kurikulum, sub_training, jenis_training, nama_training, enroll_id, apv_by,
										CASE 
										WHEN status = 1 THEN 'Belum Dibuat' 
										WHEN status = 2 THEN 'Menunggu Approval' 
										WHEN status = 3 THEN 'Approve by' 
										WHEN status = 4 THEN 'Reject' 
										ELSE 'status tidak dikenal'
										END AS status,
										GROUP_CONCAT(CONCAT(nama_user, ' (', npk, ')') ORDER BY npk SEPARATOR '<br>,') AS name_user,
										is_feedback, date_feedback, id_trx_class, setup_id, report_id, start_date, end_date
										FROM transaksi_class
										WHERE status IN (2, 3, 4)
										GROUP BY nama_training ")->result_array();

		$this->load->view('admin/approval_training', $data);
	}

	public function update_status($setup_id)
	{
		if (!is_numeric($setup_id)) {
			show_error('ID tidak valid.');
		}
		$this->db->query("UPDATE transaksi_class SET status = '3', apv_by = 'Admin' WHERE setup_id = '$setup_id' ");
		redirect('admin/approval_training');
	}


	public function data_lampiran($setup_id)
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		if (!is_numeric($setup_id)) {
			show_error('ID tidak valid.');
		}
		$data['data_lampiran'] = $this->db->query("
		SELECT xx.id_training, xx.nama_user,
		COUNT(xx.konfirmasi) AS jumlah_konfirmasi,
			CASE
				when xx.konfirmasi = 'Y' THEN 'HADIR'
				when xx.konfirmasi = 'null' THEN 'TIDAK HADIR'
			ELSE 'TIDAK HADIR'
			END AS confirm,
		ROUND((xx.MQ1 + xx.MQ2 + xx.MQ3) / 3) AS avg_media,
		ROUND((xx.TQ1 + xx.TQ2 + xx.TQ3) / 3) AS avg_trainer,
		ROUND((xx.OQ1 + xx.OQ2 + xx.OQ3 + xx.OQ4) / 4) AS avg_materi,
		ROUND((xx.FQ1 + xx.FQ2 + xx.FQ3 + xx.FQ4 + xx.FQ5) / 5) AS avg_fasilitas,
		ROUND((xx.MPQ1 + xx.MPQ2 + xx.MPQ3) / 3) AS avg_MP,
		CONCAT(xx.OQS1, '<br>', xx.OQS2) AS comment,
		GROUP_CONCAT(xn.file_path ORDER BY xn.file_path SEPARATOR '<br>') AS file_paths,
		    GROUP_CONCAT(CONCAT(DATE_FORMAT(xx.creation_date, '%e %M %Y'), ' - ', 
		    CASE
        			WHEN xx.konfirmasi = 'Y' THEN 'HADIR'
        			WHEN xx.konfirmasi IS NULL THEN 'TIDAK HADIR'
        		ELSE 'TIDAK HADIR'
    			END ) ORDER BY xx.creation_date SEPARATOR '<br>' ) AS konfirmasi_list,
		xx.MQS, xx.TQS, xx.FQS, xx.MPQS, xx.creation_date
		FROM transaksi_absensi xx
		LEFT JOIN transaksi_dokumentasi AS xn ON xx.id_absen = xn.absensi_id
		WHERE xn.file_path NOT LIKE '%dok_int%' AND xx.id_training = '$setup_id'
		GROUP BY 
		xx.id_training, xx.nama_user, xx.konfirmasi, xx.MQ1, xx.MQ2, xx.MQ3, xx.TQ1, xx.TQ2, xx.TQ3,
		xx.OQ1, xx.OQ2, xx.OQ3, xx.OQ4, xx.FQ1, xx.FQ2, xx.FQ3, xx.FQ4, xx.FQ5, xx.MPQ1, xx.MPQ2, xx.MPQ3,
		xx.OQS1, xx.OQS2, xx.MQS, xx.TQS, xx.FQS, xx.MPQS ")->result_array();


		$this->load->view('admin/data_lampiran', $data);
	}

	public function input_laporan_detail()
	{
		$id = $this->input->post('id');
		if ($id) {
			$data = $this->db->query("SELECT kurikulum, sub_training, jenis_training, nama_training,
									GROUP_CONCAT(CONCAT(nama_user) ORDER BY nama_user ) AS name_user,
									is_feedback, date_feedback, id_trx_class, setup_id, report_id, DATE(start_date) AS start_date, DATE(end_date) AS end_date
									FROM transaksi_class
									WHERE setup_id = '$id' GROUP BY nama_training ")->row_array();

			echo json_encode($data);
		} else {
			echo json_encode(array('error' => 'Invalid ID'));
			echo json_encode($data);
		}
	}

	public function submit_input_laporan()
	{
		$id_training = $this->input->post('idtrx');
		$create_by = $this->input->post('createby');
		$lokasi = $this->input->post('lokasi');
		$instruktur = $this->input->post('trainer');
		$durasi_hari = $this->input->post('durasi_hari');
		$durasi_jam = $this->input->post('durasi_jam');
		$durasi_total = $this->input->post('durasi_total');
		$pemahaman_peserta = $this->input->post('pemahaman_peserta');
		$catatan = $this->input->post('catatan');

		$counter_npk = $this->input->post('counter_npk');

		$data_insert = array(
			'id_training' => $id_training,
			'creatby' => $create_by,
			'lokasi' => $lokasi,
			'instruktur' => $instruktur,
			'durasi_hari' => $durasi_hari,
			'durasi_jam' => $durasi_jam,
			'durasi_total' => $durasi_total,
			'pemahaman_peserta' => $pemahaman_peserta,
			'remaks' => $catatan,
			'creation_date' => date('Y-m-d H:i:s')
		);

		$insert = $this->db->insert('transaksi_report', $data_insert);
		$report_id = $this->db->insert_id();

		// Loop through each participant and insert their data
		for ($i = 0; $i < $counter_npk; $i++) {
			$participant_data = array(
				'report_id' => $report_id,
				'id_training' => $id_training,
				'npk' => $this->input->post('npk' . $i),
				'nama_user' => $this->input->post('nama' . $i),
				'dept' => $this->input->post('dept' . $i),
				'nilai_pretest' => $this->input->post('pretest' . $i),
				'nilai_posttest' => $this->input->post('posttest' . $i),
				'nilai_skill' => $this->input->post('levelskill' . $i),
				'nilai_attitude' => $this->input->post('attitude' . $i),
				'keterangan' => $this->input->post('ket' . $i),
				'creation_date' => date('Y-m-d H:i:s'),
			);
			$insert = $this->db->insert('transaksi_employee', $participant_data);

			//update
			$pretest = $this->input->post('pretest' . $i);
			$posttest = $this->input->post('posttest' . $i);
			$levelskill = $this->input->post('levelskill' . $i);
			$attitude = $this->input->post('attitude' . $i);
			$avg_nilai = ($pretest + $posttest + $levelskill + $attitude) / 4;
			$update = $this->db->query("UPDATE transaksi_class SET 
										nilai_knowlage = '" . $posttest . "', nilai_skill = '" . $levelskill . "', 
										report_id = '" . $report_id . "', nilai_attitude = '" . $attitude . "', 
										avg_nilai = '" . $avg_nilai . "', status = '2' WHERE setup_id = '" . $id_training . "' ");
		}

		$config['upload_path'] = './uploads/laporan_attachment';
		$config['allowed_types'] = '*';
		for ($i = 1; $i <= 6; $i++) {
			if (!empty($_FILES['dok' . $i]['name'])) {
				// Set file_name secara dinamis
				$config['file_name'] = 'dokumen' . $report_id . $i;
				$this->upload->initialize($config);

				if ($this->upload->do_upload('dok' . $i)) {
					$upload_data = $this->upload->data();
					$file_data = array(
						'report_id' => $report_id,
						'file_path' => $upload_data['file_name'],
						'creation_date' => date('Y-m-d H:i:s')
					);
					$insert = $this->db->insert('laporan_dokumentasi', $file_data);
					// Optional: Add success message or logging
				} else {
					// Optional: Handle upload error
					$error = $this->upload->display_errors();
					// Log error or display message
				}
			}
		}

		// Konfigurasi upload untuk lampiran (jika diperlukan)
		$config['upload_path'] = './uploads/laporan_attachment';
		$config['allowed_types'] = '*';
		$this->upload->initialize($config);

		// Upload lampiran
		for ($i = 1; $i <= 3; $i++) {
			if (!empty($_FILES['lampiran' . $i]['name'])) {
				$config['file_name'] = 'lampiran' . $report_id . $i;
				$this->upload->initialize($config);

				if ($this->upload->do_upload('lampiran' . $i)) {
					$upload_data = $this->upload->data();
					$file_data2 = array(
						'report_id' => $report_id,
						'file_path' => $upload_data['file_name'],
						'creation_date' => date('Y-m-d H:i:s')
					);
					$insert = $this->db->insert('laporan_dokumentasi', $file_data2);
				} else {
					$error = $this->upload->display_errors();
				}
			}
		}
		redirect('admin/approval_training');
	}

	public function resume_laporan()
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'development program';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');

		$data['tahun'] 		= isset($_GET['opt_tahun']) ? $_GET['opt_tahun'] : date('Y');
		$data['semester'] 		= isset($_GET['opt_semester']) ? $_GET['opt_semester'] : '';
		$data['plant'] 		= isset($_GET['opt_plant']) ? $_GET['opt_plant'] : '';
		$data['dept'] 			= isset($_GET['opt_dept']) ? $_GET['opt_dept'] : '';
		$data['list_plant']		= $this->db->query("SELECT a.* FROM euclid.masterdata a WHERE a.AREA <> 'PLDA' GROUP BY a.SUBAREA_NAME")->result_array();

		// $data['list_nilai']		= $this->admin_model->list_nilai_mp($data['tahun'], $data['plant'], $data['training']);
		$data['list_peserta'] = $this->db->query(" SELECT a.*, b.UNIT_NAME, c.semester, b.SUBAREA_NAME, YEAR(a.creation_date) AS tahun
										   FROM transaksi_class a
										   LEFT JOIN euclid.masterdata AS b ON a.npk = b.NPK
										   LEFT JOIN publish_class AS c ON a.setup_id = c.id_publish
										   WHERE YEAR(a.creation_date) = '{$data['tahun']}' 
										   AND c.semester = '{$data['semester']}' AND b.UNIT_NAME LIKE '%{$data['dept']}%'
										   AND b.SUBAREA_NAME LIKE '%{$data['plant']}%'
										   GROUP BY a.user_id
										")->result_array();

		$this->load->view('admin/resume_laporan', $data);
	}

	public function get_unit()
	{
		$subarea = $_GET['subarea'];
		$data = $this->db->query("SELECT DISTINCT UNIT_NAME FROM euclid.masterdata WHERE SUBAREA_NAME = '$subarea' GROUP BY UNIT_NAME ")->result_array();
		echo json_encode($data);
	}

	public function get_detail()
	{
		$id = $this->input->get('user_id');
		$semester = $this->input->get('semester');
		$data = $this->db->query(
			"SELECT a.*, b.remaks, c.semester, d.UNIT_NAME, d.SUBAREA_NAME
				FROM transaksi_class AS a
				LEFT JOIN transaksi_report AS b ON a.report_id = b.id_report
				LEFT JOIN publish_class AS c ON a.setup_id = c.id_publish
				LEFT JOIN euclid.masterdata AS d ON a.npk = d.NPK
				WHERE a.user_id = '$id' AND c.semester = '$semester' 
				"
		)->result_array();
		echo json_encode($data);
	}
	// END SETTING CLASS BARU

	public function learning_class()
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'learning_class';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['list_kelas']		= $this->admin_model->get_data_kelas();
		/*$data['list_kelas1']	= $this->db->query("
		        SELECT 
		            lc.id,
		            lc.setup_id,
		            lc.class_name,
		            lc.class_category category_id,
		            mc.category_name,
		            lc.description,
		            lc.description2,
		            lc.dept dept_id,
		            md.nama_dept,
		            lc.skill skill_id,
		            DATE_FORMAT(lc.creation_date, '%d %b %Y') creation_date,
		            lc.created_by,
		            lc.img,
		            lc.trainer trainer_id,
		            f_get_name_by_npk(lc.trainer) nama_trainer,
		            lc.is_publish,
		            lc.private_emp 
		        FROM learning_class lc
		        LEFT JOIN master_category mc ON lc.class_category = mc.id
		        LEFT JOIN master_dept md ON lc.dept = md.id
		        ORDER BY lc.id DESC 
		    ")->result_array();*/
		$this->load->view('admin/learning_class', $data);
	}

	public function upload_header()
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'setup_homepage';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['list_kelas']		= $this->admin_model->get_data_kelas();

		$data['datanya'] = $this->db->query("
			select a.menu, a.`file`, GROUP_CONCAT(a.gol) gol, a.no_trx
			from master_banner a
			where a.status !=0
			group by a.no_trx
		")->result_array();

		$this->load->view('admin/upload_header', $data);
	}

	public function upload_header_del($id)
	{
		$this->db->query("update master_banner set status = 0 where no_trx = '" . $id . "'");
		$this->upload_header();
	}

	public function upload_header_new()
	{
		$data['page_title']         = 'PAKO PINTAR';
		$data['menu_name']          = 'setup_homepage';
		$data['sess_userdata_pakopintar']     = $this->session->userdata('sess_userdata_pakopintar');
		$data['alertnya'] = null;

		if (!empty($_POST)) {

			// echo "halo yutuber";
			$gol_val = "";
			foreach ($_POST['opt-gol'] as $key => $val2) {
				// $this->db->query("INSERT INTO map_kelas_golongan(id_class,golongan) values('$id_class','$val2') ");
				$gol_val .= $val2 . ";";
			}

			// echo $gol_val;
			//upload image
			$config['upload_path']      = './uploads/banner';
			$config['allowed_types']    = 'gif|jpg|png|jpeg';
			$config['file_name']        = 'cover_' . $_POST['opt_menu'];
			$config['overwrite']        = true;
			$config['width']            = 300;
			$config['encrypt_name']     = true;

			$this->load->library('upload', $config);
			$this->upload->initialize($config);

			if (!empty($_FILES['uploadImg']) && $_FILES['uploadImg']['name'] != '') {
				if (!$this->upload->do_upload('uploadImg')) {
					$error = array('error' => $this->upload->display_errors());
				} else {
					// RESIZE
					$conf_img['image_library'] = 'gd2';
					$conf_img['source_image'] = './uploads/banner/' . $config['file_name'];
					$conf_img['create_thumb'] = TRUE;
					$conf_img['maintain_ratio'] = TRUE;
					// $conf_img['quality']= '50%';
					$conf_img['width'] = 500;
					$conf_img['thumb_marker'] = '_thumb';
					$conf_img['new_image'] = './uploads/banner/thumbs_' . $config['file_name'];
					$this->load->library('image_lib', $conf_img);
					$this->image_lib->resize();
					$this->image_lib->clear();
					$data_img = array('image_metadata' => $this->upload->data());

					//filename
					$filename =  $data_img['image_metadata']['file_name'];
					$data['alertnya'] = "true";
					$querynya = "
                    select CONCAT_WS('','IMG',lpad(count(aa.no_trx)+1,5,0)) no_trx
                    from(
                        select *
                        from master_banner a
                        group by a.no_trx
                    ) aa
                ";
					$no_trx = $this->db->query($querynya)->result_array();

					// print_r($no_trx);
					// echo $no_trx[0]['no_trx'];

					$all_inserts_success = true; // flag untuk cek semua insert sukses

					foreach ($_POST['opt-gol'] as $key => $val2) {
						$data_insert = array(
							'no_trx' => $no_trx[0]['no_trx'],
							'menu' => $_POST['opt_menu'],
							'gol' => $val2,
							'file' => $filename,
							'create_date' => date("Y-m-d H:i:s"),
							'status' => 1
						);
						$q_insert = $this->admin_model->insertdata($data_insert, 'master_banner');

						if (!$q_insert) {
							$all_inserts_success = false; // ada insert yang gagal
						}
					}

					// Jika semua insert berhasil, redirect ke halaman upload_header
					if ($all_inserts_success) {
						redirect('admin/upload_header');
						return;
					} else {
						$data['alertnya'] = "false";
					}
				}
			} else {
				$data['alertnya'] = "false";
			}
		}

		// load view form upload
		$this->load->view('admin/upload_header_new1', $data);
	}

	public function learning_class_setup($id_class, $p_menu = null)
	{
		if (!$id_class) {
			redirect('admin/learning_class');
		} else {
			if ($p_menu == 'details' || $p_menu === null) {
				$this->learning_class_setup_details($id_class);
			} elseif ($p_menu == 'materi') {
				$this->learning_class_setup_materi($id_class);
			} elseif ($p_menu == 'bank_soal') {
				$this->learning_class_setup_bank_soal($id_class);
			} elseif ($p_menu == 'pretest') {
				$this->learning_class_setup_pretest($id_class);
			} elseif ($p_menu == 'posttest') {
				$this->learning_class_setup_posttest($id_class);
			} elseif ($p_menu == 'assignment') {
				$this->learning_class_setup_assignment($id_class);
			} elseif ($p_menu == 'trainer') {
				$this->learning_class_setup_trainer($id_class);
			} else {
				redirect('admin/learning_class');
			}
		}
	}

	public function get_request_list_employee()
	{
		$get_nama = strtoupper($this->input->get('nama', TRUE));

		$this->db->select('NPK npk, UPPER(NAME) nama, UPPER(UNIT_NAME) dept');
		$this->db->from('euclid.masterdata');
		$this->db->like('UPPER(NAME)', $get_nama);
		$this->db->where('TERMINATION', NULL);
		$this->db->order_by('NAME', 'ASC');
		$q = $this->db->get()->result_array();

		echo json_encode($q);
	}

	public function get_request_list_employee2()
	{
		$get_nama = strtoupper(!empty($_GET['nama']) ? $_GET['nama'] : '');

		$q = $this->db->query("SELECT a.npk,UPPER(a.display_name) nama
								FROM users a
								WHERE a.display_name LIKE '%$get_nama%'
								ORDER BY a.display_name ASC 
						")->result_array();

		header('Content-Type: application/json');
		echo json_encode($q);
	}

	public function get_list_trainer_opt()
	{
		$get_nama = strtoupper(!empty($_GET['nama']) ? $_GET['nama'] : '');

		$q = $this->db->query("SELECT a.npk,UPPER(a.display_name) nama
								FROM users a
								WHERE a.display_name LIKE '%$get_nama%'
								and is_trainer = 'Y'
								ORDER BY a.display_name ASC 
						")->result_array();

		header('Content-Type: application/json');
		echo json_encode($q);
	}
	public function get_request_list_competency()
	{

		$get_nama = strtoupper(!empty($_GET['nama']) ? $_GET['nama'] : '');


		$q = $this->db->query("SELECT kode_transaksi,upper(name) name from list_competency where upper(name) like '%$get_nama%' order by name asc ")->result_array();

		header('Content-Type: application/json');
		echo json_encode($q);
	}

	// OLD FUNCTION
	/*
	public function learning_class_setup_details_old($id_class)
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'learning_class';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['id_class'] 		= $id_class;
		$data['nav_menu']		= 'details';
		$data['detail_kelas']	= $this->admin_model->get_data_kelas($id_class);
		$data['']		= $this->db->query("SELECT * FROM master_dept where id <> 1")->result_array();
		$data['list_grade']		= $this->db->query("SELECT * FROM master_golongan")->result_array();
		$data['list_kategori']	= $this->db->query("SELECT
														mc.*,
														(CASE WHEN lc.class_category IS NOT NULL THEN 'Y' ELSE 'N' END) IS_SELECTED
													FROM master_category mc
													LEFT JOIN learning_class lc ON mc.id = lc.class_category
													AND lc.id = $id_class
								")->result_array();
		$data['list_aspek']		= $this->db->query("SELECT
														ma.*,
														(CASE WHEN mka.id IS NOT NULL THEN 'Y' ELSE 'N' END) IS_SELECTED
													FROM master_aspek ma
													LEFT JOIN map_kelas_aspek mka ON ma.id = mka.id_aspek  
													AND mka.id_class = $id_class
								")->result_array();

		if (!empty($_POST)) {

			$data_upd = array(
				'class_name'			=> $_POST['txt_nama_kelas'],
				'description'			=> $_POST['txt_deskripsi'],
				'description2'			=> $_POST['txt_deskripsi2'],
				'quiz_minimum_score'	=> $_POST['txt_min_nilai'],
				'acak_soal'				=> !empty($_POST['cb_acak']) ? 'Y' : 'N',
				'kelas_wajib'			=> !empty($_POST['cb_kelas_wajib']) ? 'Y' : 'N',
				'limit_waktu'			=> $_POST['txt_limit'],
				'dept'					=> $_POST['opt_dept'],
				'trainer'				=> $_POST['opt-trainer'],
				'class_category'		=> $_POST['opt-category']
			);

			$this->db->query("DELETE FROM map_kelas_aspek WHERE id_class = $id_class ");
			foreach ($_POST['opt-aspek'] as $key => $val) {
				$this->db->query("INSERT INTO map_kelas_aspek(id_class,id_aspek) values ($id_class,$val) ");
			}

			$cond_where = array(
				'id'	=> $id_class
			);

			// UPDATE DATA
			$this->admin_model->updatedata($cond_where, $data_upd, 'learning_class');

			//upload image
			$config['upload_path'] 		= './uploads/class_cover';
			$config['allowed_types'] 	= 'gif|jpg|png';
			$config['file_name']		= 'cover_' . $id_class;
			$config['overwrite']		= true;
			$config['width']			= 300;
			$config['encrypt_name']		= true;

			$this->load->library('upload', $config);
			$this->upload->initialize($config);

			if (!empty($_FILES['uploadImg']) & $_FILES['uploadImg']['name'] != '') {
				if (!$this->upload->do_upload('uploadImg')) {
					$error = array('error' => $this->upload->display_errors());

					// $this->load->view('imageupload_form', $error);
					// var_dump($error);
				} else {

					// RESIZE
					$conf_img['image_library'] = 'gd2';
					$conf_img['source_image'] = './uploads/class_cover/' . $config['file_name'];
					$conf_img['create_thumb'] = TRUE;
					$conf_img['maintain_ratio'] = TRUE;
					// $conf_img['quality']= '50%';
					$conf_img['width'] = 500;
					$conf_img['thumb_marker'] = '_thumb';
					$conf_img['new_image'] = './uploads/class_cover/thumbs_' . $config['file_name'];
					$this->load->library('image_lib', $conf_img);
					$this->image_lib->resize();

					$this->image_lib->clear();

					$data_img = array('image_metadata' => $this->upload->data());


					$data_upd_img = array('img' => $data_img['image_metadata']['file_name']);

					$q_update = $this->admin_model->updatedata($cond_where, $data_upd_img, 'learning_class');

					if ($data['detail_kelas']['img'] != '') {
						unlink($config['upload_path'] . '/' . $data['detail_kelas']['img']);
					}
				}

				if ($q_update) {
					redirect('admin/learning_class_setup/' . $id_class . '/details');
				} else {
					print_r($cond_where);
					echo "well, unable to update";
				}
			}

			$q_update = $this->admin_model->updatedata($cond_where, $data_upd, 'learning_class');
			redirect('admin/learning_class_setup/' . $id_class . '/details');
		}

		$this->load->view('admin/learning_class_setup_details', $data);
	}
	*/
	public function setting_golongan_kelas($id_class)
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'learning_class';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['id_class'] 		= $id_class;
		$data['nav_menu']		= 'details';
		$data['detail_kelas']	= $this->admin_model->get_data_kelas($id_class);
		$data['']		= $this->db->query("SELECT * FROM master_dept where id <> 1")->result_array();
		$data['list_grade']		= $this->db->query("SELECT * FROM master_golongan")->result_array();
		$data['list_kategori']	= $this->db->query("SELECT
														mc.*,
														(CASE WHEN lc.class_category IS NOT NULL THEN 'Y' ELSE 'N' END) IS_SELECTED
													FROM master_category mc
													LEFT JOIN learning_class lc ON mc.id = lc.class_category
													AND lc.id = $id_class")->result_array();
		$data['list_aspek']		= $this->db->query("SELECT
														ma.*,
														(CASE WHEN mka.id IS NOT NULL THEN 'Y' ELSE 'N' END) IS_SELECTED
													FROM master_aspek ma
													LEFT JOIN map_kelas_aspek mka ON ma.id = mka.id_aspek  
													AND mka.id_class = $id_class")->result_array();
	}

	public function learning_class_setup_details($id_class)
	{
		$data['page_title'] = 'PAKO PINTAR';
		$data['menu_name'] = 'learning_class';
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['id_class'] = $id_class;
		$data['nav_menu'] = 'details';
		$data['all_trainer'] = $this->admin_model->get_all_trainer_this_class($id_class);
		$data['all_users'] = $this->db->query("SELECT a.npk, b.NAME FROM map_users_class a LEFT JOIN euclid.masterdata b ON b.NPk = a.npk WHERE a.id_class = $id_class")->result_array();
		$data[''] = $this->db->query("SELECT * FROM master_dept WHERE category IS NOT NULL")->result_array();
		$data['list_grade'] = $this->db->query("SELECT * FROM master_golongan")->result_array();
		$data['list_kategori'] = $this->db->query("SELECT mc.*,
        (CASE WHEN lc.class_category IS NOT NULL THEN 'Y' ELSE 'N' END) IS_SELECTED
        FROM master_category mc
        LEFT JOIN learning_class lc ON mc.id = lc.class_category
        AND lc.id = $id_class")->result_array();

		$data['list_aspek'] = $this->db->query("SELECT ma.*,
        (CASE WHEN mka.id IS NOT NULL THEN 'Y' ELSE 'N' END) IS_SELECTED
        FROM master_aspek ma
        LEFT JOIN map_kelas_aspek mka ON ma.id = mka.id_aspek  
        AND mka.id_class = $id_class")->result_array();

		if (!empty($_POST)) {
			$private_emp = !empty($_POST['opt-users']) ? implode(',', $_POST['opt-users']) : '';
			$trainers = !empty($_POST['opt-trainer']) ? implode(',', $_POST['opt-trainer']) : '';
			$setup_id = $this->input->post('setup_id');

			$data_upd = array(
				'class_name'         => $this->input->post('txt_nama_kelas', TRUE),
				'description'        => $this->input->post('txt_deskripsi', TRUE),
				'description2'       => $this->input->post('txt_deskripsi2', TRUE),
				'quiz_minimum_score' => $this->input->post('txt_min_nilai', TRUE),
				'acak_soal'          => !empty($_POST['cb_acak']) ? 'Y' : 'N',
				'kelas_wajib'        => !empty($_POST['cb_kelas_wajib']) ? 'Y' : 'N',
				'limit_waktu'        => $this->input->post('txt_limit', TRUE),
				'dept'               => $this->input->post('opt_dept', TRUE),
				'private_emp'        => $private_emp,
				'trainer'            => $trainers,
				'class_category'     => $this->input->post('opt-category', TRUE),
				'is_publish'         => !empty($_POST['cb_publish']) ? 'Y' : 'N',
				'is_package'         => !empty($_POST['cb_package']) ? 'Y' : 'N'
			);

			$this->db->update('publish_class', ['enroll_id' => $id_class], ['setup_id' => $setup_id]);

			// Clear and insert aspek
			$this->db->delete('map_kelas_aspek', ['id_class' => $id_class]);
			if (!empty($_POST['opt-aspek'])) {
				foreach ($_POST['opt-aspek'] as $val) {
					$this->db->insert('map_kelas_aspek', ['id_class' => $id_class, 'id_aspek' => $val]);
				}
			}

			// Clear and insert users
			$this->db->delete('map_users_class', ['id_class' => $id_class]);
			if (!empty($_POST['opt-users'])) {
				foreach ($_POST['opt-users'] as $val) {
					$this->db->insert('map_users_class', ['id_class' => $id_class, 'npk' => $val]);
				}
			}

			// Clear and insert trainers
			$this->db->delete('setup_trainer_class', ['id_class' => $id_class]);
			if (!empty($_POST['opt-trainer'])) {
				foreach ($_POST['opt-trainer'] as $val) {
					$this->db->insert('setup_trainer_class', ['npk' => $val, 'id_class' => $id_class]);
				}
			}

			// Clear and insert golongan
			$this->db->delete('map_kelas_golongan', ['id_class' => $id_class]);
			if (!empty($_POST['opt-gol'])) {
				foreach ($_POST['opt-gol'] as $val2) {
					$this->db->insert('map_kelas_golongan', ['id_class' => $id_class, 'golongan' => $val2]);
				}
			}

			// Update class
			$this->admin_model->updatedata(['id' => $id_class], $data_upd, 'learning_class');

			// Upload cover image
			$config['upload_path'] = './uploads/class_cover';
			$config['allowed_types'] = 'gif|jpg|png';
			$config['file_name'] = 'cover_' . $id_class;
			$config['overwrite'] = true;
			$config['width'] = 300;
			$config['encrypt_name'] = true;

			$this->load->library('upload', $config);
			$this->upload->initialize($config);

			if (!empty($_FILES['uploadImg']['name'])) {
				if ($this->upload->do_upload('uploadImg')) {
					$data_img = $this->upload->data();

					$conf_img = [
						'image_library'    => 'gd2',
						'source_image'     => $data_img['full_path'],
						'create_thumb'     => TRUE,
						'maintain_ratio'   => TRUE,
						'width'            => 500,
						'thumb_marker'     => '_thumb',
						'new_image'        => './uploads/class_cover/thumbs_' . $data_img['file_name']
					];

					$this->load->library('image_lib', $conf_img);
					$this->image_lib->resize();
					$this->image_lib->clear();

					$data_upd_img = ['img' => $data_img['file_name']];
					$this->admin_model->updatedata(['id' => $id_class], $data_upd_img, 'learning_class');
				}
			}

			// ✅ Redirect setelah semua berhasil diproses
			redirect('admin/learning_class_setup/' . $id_class);
			return;
		}

		// Jika bukan POST, maka tampilkan view-nya
		$data['detail_kelas'] = $this->admin_model->get_data_kelas($id_class);
		$this->load->view('admin/learning_class_setup_details2', $data);
	}

	public function formatSizeUnits($bytes)
	{
		if ($bytes == 0) {
			return '0 bytes';
		}

		$units = ['bytes', 'KB', 'MB', 'GB', 'TB'];
		$power = floor(log($bytes, 1024));
		$bytes = number_format($bytes / pow(1024, $power), 2) . ' ' . $units[$power];

		return $bytes;
	}


	// public function formatSizeUnits($bytes)
	// {
	// 	if ($bytes >= 1073741824) {
	// 		$bytes = number_format($bytes / 1073741824, 2) . ' TB';
	// 	} elseif ($bytes >= 1048576) {
	// 		$bytes = number_format($bytes / 1048576, 2) . ' GB';
	// 	} elseif ($bytes >= 1024) {
	// 		$bytes = number_format($bytes / 1024, 2) . ' MB';
	// 	} elseif ($bytes > 1) {
	// 		$bytes = $bytes . ' KB';
	// 	} elseif ($bytes == 1) {
	// 		$bytes = $bytes . ' byte';
	// 	} else {
	// 		$bytes = '0 bytes';
	// 	}
	// 	return $bytes;
	// }


	public function upload_video($idClass)
	{
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['id_class'] = $idClass;

		if (!empty($_POST['nama_kelas'])) {
			$data_insert = array(
				'id_learning_class' => $idClass,
				'nama_materi'       => $_POST['nama_kelas'],
				'jenis_materi'      => null  // nanti di-set tergantung jenis file
			);

			// cek apakah ada file di input 'vid' atau 'pdf_file'
			if (!empty($_FILES['vid']['name'])) {
				// Setup config untuk video
				$config['upload_path']   = './uploads/materi/videos';
				$config['allowed_types'] = 'mp4|m4v|avi|mov';
				$config['max_size']      = 1500000;
				$config['overwrite']     = true;
				$config['encrypt_name']  = true;

				$this->upload->initialize($config);

				if (!$this->upload->do_upload('vid')) {
					$error = array('error' => $this->upload->display_errors());
					echo json_encode($error);
					return;
				} else {
					$upload_data = $this->upload->data();

					// simpan ke database
					$data_insert['jenis_materi'] = 'MAT1'; // video
					$data_insert['source'] = $upload_data['file_name'];
					$data_insert['file_size'] = $upload_data['file_size'];
					$data_insert['file_type'] = $upload_data['file_ext'];
					$data_insert['file_path'] = $upload_data['file_path'];

					$this->admin_model->insertdata($data_insert, 'class_materi');
					echo json_encode(['upload_data' => $upload_data]);
					return;
				}
			} elseif (!empty($_FILES['pdf_file']['name'])) {
				// Setup config untuk PDF
				$config['upload_path']   = './uploads/pdf';
				$config['allowed_types'] = 'pdf';
				$config['max_size']      = 1500000;
				$config['overwrite']     = true;
				$config['encrypt_name']  = true;

				$this->upload->initialize($config);

				if (!$this->upload->do_upload('pdf_file')) {
					$error = array('error' => $this->upload->display_errors());
					echo json_encode($error);
					return;
				} else {
					$upload_data = $this->upload->data();

					// simpan ke database
					$data_insert['jenis_materi'] = 'MAT2'; // pdf
					$data_insert['source'] = $upload_data['file_name'];
					$data_insert['file_size'] = $upload_data['file_size'];
					$data_insert['file_type'] = $upload_data['file_ext'];
					$data_insert['file_path'] = $upload_data['file_path'];

					$this->admin_model->insertdata($data_insert, 'class_materi');
					echo json_encode(['upload_data' => $upload_data]);
					return;
				}
			} else {
				// Tidak ada file yg diupload
				echo json_encode(['error' => 'Tidak ada file yang diupload']);
				return;
			}
		} else {
			echo json_encode(['error' => 'Nama materi harus diisi']);
		}
	}

	public function upload_materi_pdf($idClass)
	{
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['id_class'] 		= $idClass;
		if (!empty($_POST['nama_kelas'])) {
			$data_insert = array(
				'id_learning_class' => $idClass,
				'nama_materi'		=> $_POST['nama_kelas'],
				'jenis_materi'		=> 'MAT2'
			);
			if (1 > 2) {
				$data['error'] = '<p>Ukuran file melebihi batas upload, ukuran maksimum yang file materi adalah ' . $this->formatSizeUnits($config['max_size'] . '</p>');
			} else {
				if (!empty($_FILES['pdf_file'])) {
					$config['upload_path'] 		= './uploads/materi';
					$config['allowed_types'] 	= '*';
					$config['max_size'] 		= 1500000;
					$data['max_upload_size']	= $config['max_size'];
					$config['overwrite']		= true;
					$config['width']			= 300;
					$config['quality']			= '80%';
					$config['encrypt_name']		= true;
					$this->upload->initialize($config);
					if (!$this->upload->do_upload('pdf_file')) {
						$error = array('error' => $this->upload->display_errors());
						echo json_encode($error);
					} else {
						$data = array('upload_data' => $this->upload->data());
						$data_vid = $this->upload->data();
						// Save the file information to the database or perform other operations
						$data_insert['source'] 		= $data_vid['file_name'];
						$data_insert['file_size'] 	= $data_vid['file_size'];
						$data_insert['file_type'] 	= $data_vid['file_ext'];
						$data_insert['file_path'] 	= $data_vid['file_path'];
						$this->admin_model->insertdata($data_insert, 'class_materi');
						echo json_encode($data);
					}
				}
			}
		}
	}

	/* data upload old
	public function upload_materi_ajx($idClass)
	{
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['id_class'] 		= $idClass;

		//for upload purpose
		$json_output = array(
			'upload_id' => 212
		);

		//VIDEO SETTINGS
		$config['upload_path'] 		= './uploads/materi';
		$config['allowed_types'] 	= '*';
		$config['max_size'] 		= 1500000;
		$data['max_upload_size']		= $config['max_size'];
		$config['overwrite']		= true;
		$config['width']			= 300;
		$config['quality']			= '80%';
		$config['encrypt_name']		= true;

		if (!empty($_POST['nama_kelas'])) {
			$data_insert = array(
				'id_learning_class' => $idClass,
				'nama_materi'		=> $_POST['nama_kelas'],
				'jenis_materi'		=> 'MAT1'
			);

			$this->load->library('upload', $config);

			if (!empty($_FILES['vid'])) {

				//Check file size
				if (1 > 2) {
					$data['error'] = '<p>Ukuran file melebihi batas upload, ukuran maksimum yang file materi adalah ' . $this->formatSizeUnits($config['max_size'] . '</p>');
				} else {

					if (!$this->upload->do_upload('vid')) {
						$data['error'] = $this->upload->display_errors();
						$json['upload_result'] = 'failed';
						// print_r($error);
					} else {
						$data_vid = $this->upload->data();

						$data_insert['source'] 		= $data_vid['file_name'];
						$data_insert['file_size'] 	= $data_vid['file_size'];
						$data_insert['file_type'] 	= $data_vid['file_ext'];
						$data_insert['file_path'] 	= $data_vid['file_path'];

						$q_insert = $this->admin_model->insertdata($data_insert, 'class_materi');

						if ($q_insert) {
							$json_output['upload_msg'] = 'success';
							// redirect('admin/learning_class_setup/' . $id_class . '/materi');
						} else {
							$json_output['upload_msg'] = 'failed';
							$json_output['error'] = $this->upload->display_errors();
							// echo "well, unable to update";
						}
					}
				}
			}
		}

		header('Content-Type: application/json');
		echo json_encode($json_output);
	}
	*/



	public function upload_materi_pdf_ajx($idClass)
	{
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['id_class'] 		= $idClass;


		//for upload purpose
		$json_output = array(
			'upload_id' => 212
		);

		//VIDEO SETTINGS
		$config['upload_path'] 		= './uploads/materi';
		$config['allowed_types'] 	= '*';
		$config['max_size'] 		= 1500000;
		$data['max_upload_size']		= $config['max_size'];
		$config['overwrite']		= true;
		$config['width']			= 300;
		// $config['quality']			= '80%';
		$config['encrypt_name']		= true;

		// phpinfo();

		if (!empty($_POST['nama_kelas'])) {
			$data_insert = array(
				'id_learning_class' => $idClass,
				'nama_materi'		=> $_POST['nama_kelas'],
				'jenis_materi'		=> 'MAT2'
			);

			$this->load->library('upload', $config);

			if (!empty($_FILES['pdf_file'])) {

				//Check file size
				if (1 > 2) {
					$data['error'] = '<p>Ukuran file melebihi batas upload, ukuran maksimum yang file materi adalah ' . $this->formatSizeUnits($config['max_size'] . '</p>');
				} else {


					if (!$this->upload->do_upload('pdf_file')) {
						$data['error'] = $this->upload->display_errors();
						$json_output['upload_result'] = 'failed';
						$json_output['error'] = $data['error'];

						// print_r($error);


					} else {
						$data_vid = $this->upload->data();


						$data_insert['source'] 		= $data_vid['file_name'];
						$data_insert['file_size'] 	= $data_vid['file_size'];
						$data_insert['file_type'] 	= $data_vid['file_ext'];
						$data_insert['file_path'] 	= $data_vid['file_path'];



						$q_insert = $this->admin_model->insertdata($data_insert, 'class_materi');

						if ($q_insert) {
							$json_output['upload_msg'] = 'success';
							// redirect('admin/learning_class_setup/' . $id_class . '/materi');
						} else {
							$json_output['upload_msg'] = 'failed';
							$json_output['error'] = $this->upload->display_errors();
							echo "well, unable to update";
						}
					}
				}
			}
		}

		header('Content-Type: application/json');
		echo json_encode($json_output);
	}

	public function learning_class_setup_materi($id_class)
	{

		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'learning_class';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['id_class'] 		= $id_class;
		$data['nav_menu']		= 'materi';
		$data['detail_kelas']	= $this->admin_model->get_data_kelas($id_class);
		$data['list_materi']	= $this->db->query("
			SELECT * from class_materi
			WHERE id_learning_class = $id_class
		")->result_array();

		//for upload purpose
		$json = array();

		//VIDEO SETTINGS
		$config['upload_path'] 		= './uploads/materi';
		$config['allowed_types'] 	= '*';
		$config['max_size'] 		= 500000;
		$data['max_upload_size']	= $config['max_size'];
		$config['overwrite']		= true;
		$config['width']			= 300;
		$config['quality']			= '80%';
		$config['encrypt_name']		= true;

		if (isset($_POST['btn_add_materi'])) {
			$data_insert = array(
				'id_learning_class' => $id_class,
				'nama_materi'		=> $_POST['nama_kelas']
			);

			$this->load->library('upload', $config);

			if (!empty($_FILES['vid'])) {

				//Check file size
				if (1 > 2) {
					$data['error'] = '<p>Ukuran file melebihi batas upload, ukuran maksimum yang file materi adalah ' . $this->formatSizeUnits($config['max_size'] . '</p>');
				} else {

					if (!$this->upload->do_upload('vid')) {
						$data['error'] = $this->upload->display_errors();
						$json['upload_result'] = 'failed';
						// print_r($error);
					} else {
						$data_vid = $this->upload->data();

						$data_insert['source'] 			= $data_vid['file_name'];
						$data_insert['file_size'] 		= $data_vid['file_size'];
						$data_insert['file_type'] 		= $data_vid['file_ext'];
						$data_insert['file_path'] 		= $data_vid['file_path'];

						$q_insert = $this->admin_model->insertdata($data_insert, 'class_materi');

						if ($q_insert) {
							$json['upload_result'] = 'success';
							// redirect('admin/learning_class_setup/' . $id_class . '/materi');
						} else {

							echo "well, unable to update";
						}
					}
				}

				header('Content-Type: application/json');
				echo json_encode($json);

				return false;
			}
		}

		if (!empty($_POST['btn_del_vid'])) {
			$v_id 	= $_POST['vid_id'];
			$q_vid 	= $this->db->query("SELECT * from class_materi where id = $v_id ")->row_array();

			$video_name = $q_vid['file_path'] . '/' . $q_vid['source'];
			$this->db->query("DELETE FROM class_materi where id = $v_id");

			//remove video file
			unlink($video_name);

			redirect('admin/learning_class_setup/' . $id_class . '/materi');
		}

		// $this->load->view('admin/base/header',$data);
		$this->load->view('admin/learning_class_setup_materi', $data);
		// $this->load->view('admin/base/footer',$data);
	}


	public function update_video()
	{

		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		//for upload purpose
		$json = array();
		//VIDEO SETTINGS
		$config['upload_path'] 		= './uploads/materi';
		$config['allowed_types'] 	= '*';
		$config['max_size'] 		= 500000;
		$data['max_upload_size']	= $config['max_size'];
		$config['overwrite']		= true;
		$config['width']			= 300;
		$config['quality']			= '80%';
		$config['encrypt_name']		= true;

		$this->load->library('upload', $config);
		if (!empty($_FILES['vid'])) {

			//Check file size
			if (1 > 2) {
				$data['error'] = '<p>Ukuran file melebihi batas upload, ukuran maksimum yang file materi adalah ' . $this->formatSizeUnits($config['max_size'] . '</p>');
			} else {

				if (!$this->upload->do_upload('vid')) {
					$data['error'] = $this->upload->display_errors();
					$json['upload_result'] = 'failed';
					print_r($error);
				} else {

					$key 		= $_POST['idclass'];
					$id_class	= $_POST['idlearn'];
					$data_vid 	= $this->upload->data();
					$data_insert['source'] 			= $data_vid['file_name'];
					$data_insert['file_size'] 		= $data_vid['file_size'];
					$data_insert['file_type'] 		= $data_vid['file_ext'];
					$data_insert['file_path'] 		= $data_vid['file_path'];

					$q_insert = $this->admin_model->updatedata(array('id' => $key), $data_insert, 'class_materi');

					if ($q_insert) {
						$json['upload_result'] = 'success';
					}
				}
			}

			redirect('admin/learning_class_setup/' . $id_class . '/materi');
			// header('Content-Type: application/json');
			// echo json_encode($json);
			return false;
		}
	}

	public function learning_class_setup_bank_soal($id_class)
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'learning_class';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['id_class'] 		= $id_class;
		$data['nav_menu']		= 'bank_soal';
		$data['detail_kelas']	= $this->admin_model->get_data_kelas($id_class);
		$data['list_soal']	= $this->admin_model->get_all_soal_by_id($id_class);



		// $this->load->view('admin/base/header',$data);
		$this->load->view('admin/learning_class_setup_bank_soal', $data);
		// $this->load->view('admin/base/footer',$data);
	}

	private function generateRandomString($length = 10)
	{
		$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
		$charactersLength = strlen($characters);
		$randomString = '';
		for ($i = 0; $i < $length; $i++) {
			$randomString .= $characters[rand(0, $charactersLength - 1)];
		}
		return $randomString;
	}
	/*
	public function learning_class_setup_pretest2($id_class)
	{
		$data['page_title']		= 'Learning class Details - Pako Pintar';
		$data['menu_name']		= 'learning_class';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['id_class'] 		= $id_class;
		$data['nav_menu']		= 'pretest';
		$data['detail_kelas']	= $this->admin_model->get_data_kelas($id_class);
		$data['list_soal']		= $this->admin_model->get_all_soal($id_class, 'PRETEST');

		// FILE UPLOAD SETUP
		// $config['upload_path'] 		= './uploads/tmp';
		// $config['allowed_types'] 	= '.xls';
		// $config['max_size'] 		= 10000;
		// $config['overwrite']		= true;
		// $config['encrypt_name']		= true;
		// $this->load->library('upload', $config);

		if (!empty($_FILES)) {

			if (!$this->upload->do_upload('upl_soal')) {
				$data['error'] = $this->upload->display_errors();
			} else {
				$file_data = $this->upload->data();
				$excel = new Spreadsheet_Excel_Reader();

				$excel->read($file_data['full_path']); // set the excel file name here
				$data_excell = $excel->sheets[0]['cells'];
				unlink($config['upload_path'] . '/' . $file_data['file_name']);

				//RESET DATA
				$this->db->query("DELETE FROM soal where id_learning_class = $id_class AND jenis_soal = 'PRETEST' ");

				$n = 1;
				foreach ($data_excell as $key => $value) {
					if ($n > 1) {
						$tmp_ins = array(
							'soal_seq'				=> $this->generateRandomString(6),
							'jenis_soal'			=> 'PRETEST',
							'id_learning_class'		=> $id_class,
							'soal'					=> $value[2],
							'A'						=> $value[3],
							'B'						=> $value[4],
							'C'						=> $value[5],
							'D'						=> $value[6],
							'jawaban'				=> $value[7]
						);

						$this->admin_model->insertdata($tmp_ins, 'soal');
					}
					$n++;
				}
			}
		}

		// $this->load->view('admin/base/header',$data);
		$this->load->view('admin/learning_class_setup_pretest', $data);
		// $this->load->view('admin/base/footer',$data);
	}
	*/

	public function learning_class_setup_posttest($id_class)
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'learning_class';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['id_class'] 		= $id_class;
		$data['nav_menu']		= 'posttest';
		$data['detail_kelas']	= $this->admin_model->get_data_kelas($id_class);
		$data['list_soal']		= $this->admin_model->get_all_soal($id_class, 'POSTTEST');
		/*
		FILE UPLOAD SETUP
		$config['upload_path'] 		= './uploads/tmp';
		$config['allowed_types'] 	= '*';
		$config['max_size'] 		= 10000;
		$config['overwrite']		= true;
		$config['encrypt_name']		= true;
		$this->load->library('upload', $config);

		if (!empty($_FILES)) {
			if (!$this->upload->do_upload('upl_soal')) {
				$data['error'] = $this->upload->display_errors();
				// print_r($error);
			} else {
				$file_data = $this->upload->data();

				// var_dump($file_data);
				$excel = new Spreadsheet_Excel_Reader();

				$excel->read($file_data['full_path']); // set the excel file name here   
				$data_excell = $excel->sheets[0]['cells'];
				unlink($config['upload_path'] . '/' . $file_data['file_name']);

				$n = 1;
				foreach ($data_excell as $key => $value) {
					if ($n > 1) {
						$tmp_ins = array(
							'soal_seq'				=> $this->generateRandomString(6),
							'jenis_soal'			=> 'POSTTEST',
							'id_learning_class'		=> $id_class,
							'soal'					=> $value[2],
							'A'						=> $value[3],
							'B'						=> $value[4],
							'C'						=> $value[5],
							'D'						=> $value[6],
							'jawaban'				=> $value[7]
						);

						// var_dump($tmp_ins);
						$this->admin_model->insertdata($tmp_ins, 'soal');
					}
					$n++;
				}
			}

			redirect('admin/learning_class_setup/' . $id_class . '/posttest');
			
		}
*/
		if (isset($_FILES["upl_soal"]["name"])) {

			// RESET DATA
			$this->db->query("DELETE FROM soal where id_learning_class = $id_class AND jenis_soal = 'POSTTEST' ");

			$path = $_FILES["upl_soal"]["tmp_name"];
			$object = PHPExcel_IOFactory::load($path);
			foreach ($object->getWorksheetIterator() as $worksheet) {
				$highestRow = $worksheet->getHighestRow();
				$highestColumn = $worksheet->getHighestColumn();
				for ($row = 2; $row <= $highestRow; $row++) {
					$no = $worksheet->getCellByColumnAndRow(0, $row)->getValue();
					$soal = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
					$opsi_a = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
					$opsi_b = $worksheet->getCellByColumnAndRow(3, $row)->getValue();
					$opsi_c = $worksheet->getCellByColumnAndRow(4, $row)->getValue();
					$opsi_d = $worksheet->getCellByColumnAndRow(5, $row)->getValue();
					$key = $worksheet->getCellByColumnAndRow(6, $row)->getValue();

					$temp_data[] = array(
						'soal_seq'				=> $this->generateRandomString(6),
						'jenis_soal'			=> 'POSTTEST',
						'id_learning_class'		=> $id_class,
						'soal'					=> $soal,
						'A'						=> $opsi_a,
						'B'						=> $opsi_b,
						'C'						=> $opsi_c,
						'D'						=> $opsi_d,
						'jawaban'				=> $key
					);
				}
			}
			$insert = $this->db->insert_batch('soal', $temp_data);

			if ($insert) {
				$this->session->set_flashdata('success', 'Data Berhasil di Import ke Database');
				redirect('admin/learning_class_setup/' . $id_class . '/posttest');
			} else {
				$this->session->set_flashdata('error', 'Terjadi Kesalahan');
				redirect('admin/learning_class_setup/' . $id_class . '/posttest');
			}
		}

		$this->load->view('admin/learning_class_setup_posttest', $data);
	}

	public function learning_class_setup_pretest($id_class)
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'learning_class';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['id_class'] 		= $id_class;
		$data['nav_menu']		= 'pretest';
		$data['detail_kelas']	= $this->admin_model->get_data_kelas($id_class);
		$data['list_soal']		= $this->admin_model->get_all_soal($id_class, 'PRETEST');

		/*FILE UPLOAD SETUP
		$config['upload_path'] 		= './uploads/tmp';
		$config['allowed_types'] 	= '*';
		$config['max_size'] 		= 10000;
		$config['overwrite']		= true;
		$config['encrypt_name']		= true;
		$this->load->library('upload', $config);

		if (!empty($_FILES)) {
			if (!$this->upload->do_upload('upl_soal')) {
				$data['error'] = $this->upload->display_errors();
			} else {
				$file_data = $this->upload->data();
				$excel = new Spreadsheet_Excel_Reader();

				$excel->read($file_data['full_path']); // set the excel file name here   
				$data_excell = $excel->sheets[0]['cells'];
				unlink($config['upload_path'] . '/' . $file_data['file_name']);

				$n = 1;
				foreach ($data_excell as $key => $value) {
					if ($n > 1) {
						$tmp_ins = array(
							'soal_seq'				=> $this->generateRandomString(6),
							'jenis_soal'			=> 'PRETEST',
							'id_learning_class'		=> $id_class,
							'soal'					=> $value[2],
							'A'						=> $value[3],
							'B'						=> $value[4],
							'C'						=> $value[5],
							'D'						=> $value[6],
							'jawaban'				=> $value[7]
						);

						// var_dump($tmp_ins);
						$this->admin_model->insertdata($tmp_ins, 'soal');
					}
					$n++;
				}
			}
			redirect('admin/learning_class_setup/' . $id_class . '/pretest');
		}*/

		if (isset($_FILES["upl_soal"]["name"])) {

			//RESET DATA
			$this->db->query("DELETE FROM soal where id_learning_class = $id_class AND jenis_soal = 'PRETEST' ");

			$path = $_FILES["upl_soal"]["tmp_name"];
			$object = PHPExcel_IOFactory::load($path);
			foreach ($object->getWorksheetIterator() as $worksheet) {
				$highestRow = $worksheet->getHighestRow();
				$highestColumn = $worksheet->getHighestColumn();
				for ($row = 2; $row <= $highestRow; $row++) {
					$no = $worksheet->getCellByColumnAndRow(0, $row)->getValue();
					$soal = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
					$opsi_a = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
					$opsi_b = $worksheet->getCellByColumnAndRow(3, $row)->getValue();
					$opsi_c = $worksheet->getCellByColumnAndRow(4, $row)->getValue();
					$opsi_d = $worksheet->getCellByColumnAndRow(5, $row)->getValue();
					$key = $worksheet->getCellByColumnAndRow(6, $row)->getValue();

					$temp_data[] = array(
						'soal_seq'				=> $this->generateRandomString(6),
						'jenis_soal'			=> 'PRETEST',
						'id_learning_class'		=> $id_class,
						'soal'					=> $soal,
						'A'						=> $opsi_a,
						'B'						=> $opsi_b,
						'C'						=> $opsi_c,
						'D'						=> $opsi_d,
						'jawaban'				=> $key
					);
				}
			}
			$insert = $this->db->insert_batch('soal', $temp_data);

			if ($insert) {
				$this->session->set_flashdata('success', 'Data Berhasil di Import ke Database');
				redirect('admin/learning_class_setup/' . $id_class . '/pretest');
			} else {
				$this->session->set_flashdata('error', 'Terjadi Kesalahan');
				redirect('admin/learning_class_setup/' . $id_class . '/pretest');
			}
		}
		$this->load->view('admin/learning_class_setup_pretest', $data);
	}


	public function learning_class_setup_posttest2($id_class)
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'learning_class';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['id_class'] 		= $id_class;
		$data['nav_menu']		= 'posttest';
		$data['detail_kelas']	= $this->admin_model->get_data_kelas($id_class);
		$data['list_soal']		= $this->admin_model->get_all_soal_by_id($id_class);
		$this->load->view('admin/learning_class_setup_posttest', $data);
	}

	public function download_template_soal()
	{
		force_download(base_url('assets/files/') . 'template_soal.xlsx', NULL);
	}


	public function learning_class_setup_trainer($id_class)
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'learning_class';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['id_class'] 		= $id_class;
		$data['nav_menu']		= 'trainer';
		$data['detail_kelas']	= $this->admin_model->get_data_kelas($id_class);

		// $this->load->view('admin/base/header',$data);
		$this->load->view('admin/learning_class_setup_details', $data);
		// $this->load->view('admin/base/footer',$data);
	}


	public function f_learning_class_buat_kelas()
	{
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$create_by 					= $data['sess_userdata_pakopintar']['id'];

		if (isset($_POST['nama_kelas'])) {
			$ins_data = array(
				'class_name' 	=> $_POST['nama_kelas'],
				'created_by'	=> $create_by
			);
			$q_insert = $this->admin_model->insertdata($ins_data, 'learning_class');
			$insert_id = $this->db->insert_id();

			if ($q_insert) {
				redirect('admin/learning_class_setup/' . $insert_id);
			}
		}
	}

	public function report()
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'report';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');

		$data['tahun'] 		= isset($_GET['opt_tahun']) ? $_GET['opt_tahun'] : date('Y');
		$data['plant'] 		= isset($_GET['opt_plant']) ? $_GET['opt_plant'] : '';
		$data['training'] 		= isset($_GET['opt_training']) ? $_GET['opt_training'] : '';

		$data['list_kelas']		= $this->admin_model->get_data_kelas();
		$data['']		= $this->db->query("SELECT * FROM master_dept WHERE id <> 1")->result_array();
		$data['list_plant']		= $this->admin_model->list_sub_area();
		$data['list_category']	= $this->db->query("SELECT * FROM learning_class WHERE is_publish = 'Y' ORDER BY id DESC")->result_array();

		$data['list_nilai']		= $this->admin_model->list_nilai_mp($data['tahun'], $data['plant'], $data['training']);

		$this->load->view('admin/report/report_enroll', $data);
	}


	public function report1()
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'report';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');

		$data['tahun'] 		= isset($_GET['opt_tahun']) ? $_GET['opt_tahun'] : '';
		$data['bulan'] 		= isset($_GET['opt_bulan']) ? $_GET['opt_bulan'] : '';
		$data['plant'] 		= isset($_GET['opt_plant']) ? $_GET['opt_plant'] : '';
		$data['training'] 		= isset($_GET['opt_training']) ? $_GET['opt_training'] : '';

		$data['list_kelas']		= $this->admin_model->get_data_kelas();
		$data['list_nilai']		= $this->admin_model->list_nilai_mp($data['tahun'], $data['bulan'], $data['plant'], $data['training']);
		$data['']		= $this->db->query("SELECT * FROM master_dept where id <> 1")->result_array();
		$data['list_plant']		= $this->db->query("SELECT * FROM master_plant")->result_array();
		$data['list_category'] 	= $this->db->query("SELECT * FROM learning_class")->result_array();
		// $tmpstart 			= $data['start_date']; 
		// $tmpend			= $data['finish_date'];		
		$this->load->view('admin/report_1', $data);
	}

	public function monitoring_kelas($id_categ = null, $gol = null, $year = null)
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'report';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['list_kelas']		= $this->admin_model->get_data_kelas();
		$data['']		= $this->db->query("SELECT * FROM master_dept where id <> 1")->result_array();
		$data['list_plant']		= $this->db->query("SELECT * FROM master_plant")->result_array();

		$data['gol'] = $gol;
		$data['year'] = $year;
		if ($id_categ != null) {
			/*
				$data['mon_kelas'] 		= $this->db->query("
					SELECT
						lc.id,	
						lc.class_name,
						mc.category_name,
						me.NAME, me.GRADE,
						sum( CASE WHEN u.role =4 and u.display_name is not null then 1 ELSE 0 END) pick_qty,
						sum(
							case
								when me.grade in ('1','1A','1B','1C','1D','1E','1F','2A','2B','2C','2D','2E','2F','3','3A','3B','3C','3D','3E','3F') and u.role = 4 and u.display_name is not null then 1
								else 0
							end
						) pick_qty1,
						sum(
							case
								when me.grade in ('4','4A','4B','4C','4D','4E','4F') and u.role = 4 and u.display_name is not null then 1
								else 0
							end
						) pick_qty4,
						sum(
							case
								when me.grade not in ('1','1A','1B','1C','1D','1E','1F','2A','2B','2C','2D','2E','2F','3','3A','3B','3C','3D','3E','3F','4','4A','4B','4C','4D','4E','4F') and u.role = 4 and u.display_name is not null then 1
								else 0
							end
						) pick_qty5
					FROM learning_class lc
					LEFT JOIN enroll_class ec ON lc.id = ec.id_class 
					LEFT JOIN master_category mc ON lc.class_category = mc.id
					LEFT JOIN users u ON ec.id_user = u.id 
					join euclid.masterdata me on u.username = me.NPK
					where year(ec.enroll_time) = $year
					and lc.class_category = $id_categ
					GROUP BY lc.class_name, mc.category_name
					ORDER BY pick_qty desc
				")->result_array();
			*/
			$data['mon_kelas'] 		= $this->db->query("
				select 
					sq1.id, sq1.category_name, sq1.class_name, sq1.gol, 
					count(sq1.id_class) pick_qty,
					count(sq1.id_class) pick_qty1,
					count(sq1.id_class) pick_qty4,
					count(sq1.id_class) pick_qty5
				from(
					select 
						b.id, b.class_category,a.id_class, e.category_name,b.class_name, d.GRADE, 
						case
							when d.GRADE like '%1%' or d.GRADE like '%2%' or d.GRADE like '%3%' then 1
							when d.GRADE like '%4%' then 4
							when d.grade not in ('1','1A','1B','1C','1D','1E','1F','2A','2B','2C','2D','2E','2F','3','3A','3B','3C','3D','3E','3F','4','4A','4B','4C','4D','4E','4F')  then 5
						end gol
					from enroll_class a
					join learning_class b on a.id_class = b.id
					join users c on a.id_user = c.id
					join euclid.masterdata d on c.npk = d.NPK
					join master_category e on b.class_category = e.id
					where year(a.enroll_time) = $year
				) sq1
				where sq1.class_category = $id_categ
				and sq1.gol = $gol
				group by sq1.gol, sq1.class_name
			")->result_array();
		} else {

			/*
			$data['mon_kelas'] 		= $this->db->query("
				SELECT
					lc.id,	
					lc.class_name,
					mc.category_name,
					-- COUNT(ec.id) pick_qty
					SUM( CASE WHEN u.role =4 then 1 ELSE 0 END) pick_qty
				FROM learning_class lc
				LEFT JOIN enroll_class ec ON lc.id = ec.id_class 
				LEFT JOIN master_category mc ON lc.class_category = mc.id
				LEFT JOIN users u ON ec.id_user = u.id 
				GROUP BY lc.class_name, mc.category_name
				ORDER BY pick_qty desc
			")->result_array();*/

			$data['mon_kelas'] 		= $this->db->query("
				SELECT 
					q1.*,
					case
						when q1.class_name LIKE '%5R%' then 100
						ELSE ROUND((q1.pick_qty / q1.total_emp)*100,1)
					END percentage
				FROM(
					SELECT
						lc.id,	
						lc.class_name,
						mc.category_name,
						-- COUNT(ec.id) pick_qty
						SUM( CASE WHEN u.role =4 then 1 ELSE 0 END) pick_qty,
						(
							SELECT COUNT(*)
							FROM euclid.masterdata a
							WHERE a.grade LIKE '%4%'
						) total_emp	
					FROM learning_class lc
					LEFT JOIN enroll_class ec ON lc.id = ec.id_class 
					LEFT JOIN master_category mc ON lc.class_category = mc.id
					LEFT JOIN users u ON ec.id_user = u.id 
					WHERE lc.class_name NOT LIKE '%MT TIA%'
					and lc.class_name NOT LIKE '%PMDP%'
					and lc.class_name NOT LIKE '%SUBCON%'
					#AND lc.class_name NOT LIKE '%MAGANG%'
					AND lc.class_name NOT LIKE '%QCC%'
					GROUP BY lc.class_name, mc.category_name
					ORDER BY lc.class_name ASC 
				) q1
			")->result_array();
		}
		// $tmpstart 				= $data['start_date']; 
		// $tmpend				= $data['finish_date'];		
		$data['percentage'] = $someValue ?? 0;
		$this->load->view('admin/monitoring_kelas', $data);
	}



	public function monitoring_kelas_enrolled_user($p_idClass, $gol = null, $year = null)
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'report';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['list_kelas']		= $this->admin_model->get_data_kelas();
		$data['']		= $this->db->query("SELECT * FROM master_dept where id <> 1")->result_array();
		$data['list_plant']		= $this->db->query("SELECT * FROM master_plant")->result_array();
		$data['id_class']		= $p_idClass;
		$data['detail_kelas']	= $this->admin_model->get_data_kelas($p_idClass);

		$data['gol'] = $gol;
		$data['year'] = $year;

		$gol_text = "";
		if ($gol == 1) {
			$gol_text = "Golongan 1 - 3";
		} else if ($gol == 4) {
			$gol_text = "Golongan 4";
		} else if ($gol == 5) {
			$gol_text = "Golongan 5 Up.";
		}

		$data['gol_text'] = $gol_text;

		if ($gol == null) {
			// echo "sini";
			$data['enrolled_user'] = $this->db->query("
				SELECT
					ec.id,
					ec.id_class,
					ec.id_user,
					ec.enroll_time,
					me.nama,
					me.dept_old,
					me.npk,0 qtygol
				FROM enroll_class ec
				LEFT JOIN users u ON ec.id_user = u.id
				LEFT JOIN master_employee me ON u.npk = me.npk
				WHERE id_class = $p_idClass
				AND u.role = 4
			")->result_array();
		} else {
			// echo "sini dong";
			$where = "";
			$data['enrolled_user'] = $this->db->query("
				select *
				from(
					select 
						ec.id_class,lc.class_name, 1 qtygol,
						emd.npk, emd.name nama, emd.UNIT_NAME dept, 
						mc.category_name, emd.GRADE, 
						case
							when emd.GRADE like '%1%' or emd.GRADE like '%2%' or emd.GRADE like '%3%' then 1
							when emd.GRADE like '%4%' then 4
							when emd.grade not in ('1','1A','1B','1C','1D','1E','1F','2A','2B','2C','2D','2E','2F','3','3A','3B','3C','3D','3E','3F','4','4A','4B','4C','4D','4E','4F') and u.role!=4 then 5
						end gol,ec.id,
						ifnull((
							select 
								case
									when ep.progress_name = 'ASSIGNMENT' then 'Menunggu Pengisian Feedback'	
									when ep.progress_name = 'FEED_BACK' then 'Sudah Menyelesaikan Kelas'	
									when ep.progress_name = 'POSTTEST' then 'Sudah Mengerjakan Posttest'
									when ep.progress_name = 'PRETEST' then 'Sudah Mengerjakan Pretest'
									when ep.progress_name = 'MATERI' then 'Sedang Mengerjakan Materi'
									else 'Sudah Enroll Kelas'
								end 
							from enroll_progress ep
							where ep.enroll_id = ec.id
							and is_taken = 'Y'
							order by ep.id desc limit 1
						),'Sudah Enroll Kelas') enroll_time
					from enroll_class ec
					join learning_class lc on ec.id_class = lc.id
					join users u on ec.id_user = u.id
					join euclid.masterdata emd on emd.NPK = u.npk
					join master_category mc on mc.id = lc.class_category
					where year(ec.enroll_time) = $year					
				) sq1
				where sq1.id_class = $p_idClass
				and gol = $gol
			")->result_array();
		}
		/*
		$data['mon_kelas'] 		= $this->db->query("
			SELECT	
				lc.id,
				lc.class_name,
				mc.category_name,
				COUNT(ec.id) pick_qty
			FROM learning_class lc
			LEFT JOIN enroll_class ec ON lc.id = ec.id_class 
			LEFT JOIN master_category mc ON lc.class_category = mc.id
			GROUP BY lc.class_name, mc.category_name
			ORDER BY pick_qty desc
		")->result_array();
		*/
		// $tmpstart 				= $data['start_date']; 
		// $tmpend				= $data['finish_date'];		
		$this->load->view('admin/monitoring_kelas_enrolled_user', $data);
	}

	public function monitoring_kelas_detail()
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'report';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['list_kelas']		= $this->admin_model->get_data_kelas();
		$data['']		= $this->db->query("SELECT * FROM master_dept where id <> 1")->result_array();
		$data['list_plant']		= $this->db->query("SELECT * FROM master_plant")->result_array();

		$data['mon_kelas'] 		= $this->db->query("
			SELECT	
				lc.class_name,
				mc.category_name,
				COUNT(ec.id) pick_qty
			FROM learning_class lc
			LEFT JOIN enroll_class ec ON lc.id = ec.id_class 
			LEFT JOIN master_category mc ON lc.class_category = mc.id
			GROUP BY lc.class_name, mc.category_name
			ORDER BY pick_qty desc
		")->result_array();

		$this->load->view('admin/monitoring_kelas', $data);
	}


	public function trainee()
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'man_power';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		// $data['list_kelas']		= $this->admin_model->get_data_kelas();
		// $data['']		= $this->db->query("SELECT * FROM master_dept")->result_array();
		// $data['list_plant']		= $this->db->query("SELECT * FROM master_plant")->result_array();

		$data['all_trainee']	= $this->admin_model->get_all_trainee();
		// $data['list_kdept']		= $this->admin_model->get_all_kdapet();
		// $data['list_kdiv']		= $this->admin_model->get_all_kdiv();
		// $data['list_dic']			= $this->admin_model->get_all_dic();

		$this->load->view('admin/trainee', $data);
	}

	// public function cari_data_employee()
	// {
	// 	$npk = $_POST['npk'];
	// 	echo json_encode($this->admin_model->get_all_employee($npk));
	// }

	// public function master_employee()
	// {
	// 	$data['page_title']		= 'PAKO PINTAR';
	// 	$data['menu_name']		= 'report';
	// 	$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
	// 	$data['list_kelas']		= $this->admin_model->get_data_kelas();
	// 	$data['']		= $this->db->query("SELECT * FROM master_dept where id <> 1")->result_array();
	// 	$data['list_plant']		= $this->db->query("SELECT * FROM master_plant")->result_array();

	// 	$data['all_trainee']	= $this->admin_model->get_all_employee();
	// 	$data['list_kdept']		= $this->admin_model->get_all_kdapet();
	// 	$data['list_kdiv']		= $this->admin_model->get_all_kdiv();
	// 	$data['list_dic']			= $this->admin_model->get_all_dic();

	// 	$this->load->view('admin/master_employee', $data);
	// }


	public function users_login()
	{
		error_reporting(E_ALL);
		ini_set('display_errors', 1);

		$data['page_title'] = 'PAKO PINTAR';
		$data['menu_name'] = 'man_power';
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');

		$data['users_list'] = $this->db->query(
			"SELECT 
            a.*, 
            a.id AS idusers,
            CASE
                WHEN c.UNIT_NAME IS NOT NULL THEN c.UNIT_NAME
                ELSE b.nama_dept
            END AS nama_dept,
            ur.roles AS desc_role,
            CASE
                WHEN a.is_access IS NULL 
                     AND (
                         SELECT COUNT(npk) 
                         FROM euclid.masterdata aa 
                         WHERE aa.npk = a.npk OR aa.npk = a.username
                     ) = 0 
                THEN 'bg-info'
            END AS stats_employee
        FROM pakopintar_prod.users a
        LEFT JOIN pakopintar_prod.master_dept b ON a.dept = b.id
        LEFT JOIN euclid.masterdata c ON c.NPK = a.npk
        LEFT JOIN pakopintar_prod.user_roles ur ON ur.id = a.role
        ORDER BY a.id DESC"
		)->result_array();

		$data['']		= $this->db->query("SELECT * FROM master_dept")->result_array();
		$data['list_div']		= $this->db->query("SELECT * FROM master_div")->result_array();
		$data['user_roles']		= $this->db->query("SELECT * FROM user_roles ")->result_array();

		$this->load->view('admin/list_users', $data);
	}


	/*$data['users_list']		= $this->db->query(
			"
			SELECT u.id idusers, u.display_name, u.npk, vm.UNIT_NAME nama_dept, ur.roles desc_role, u.last_login, u.is_access
FROM users u
LEFT JOIN euclid.masterdata vm ON u.npk = vm.NPK
LEFT JOIN user_roles ur ON u.role = ur.id
ORDER BY u.id DESC
				
				"
		)->result_array();

		$data['']		= $this->db->query("SELECT * FROM master_dept")->result_array();
		$data['list_div']		= $this->db->query("SELECT * FROM master_div")->result_array();
		$data['user_roles']		= $this->db->query("SELECT * FROM user_roles ")->result_array();

		$this->load->view('admin/list_users', $data);
	}*/

	public function down_template()
	{
		force_download('assets/excel_upload/template.xlsx', NULL);
	}

	public function import_user_magang()
	{
		if (isset($_FILES["fileExcel"]["name"])) {
			$path = $_FILES["fileExcel"]["tmp_name"];
			$object = PHPExcel_IOFactory::load($path);
			foreach ($object->getWorksheetIterator() as $worksheet) {
				$highestRow = $worksheet->getHighestRow();
				$highestColumn = $worksheet->getHighestColumn();
				for ($row = 2; $row <= $highestRow; $row++) {
					$npk 		= $worksheet->getCellByColumnAndRow(0, $row)->getValue();
					$nama 		= $worksheet->getCellByColumnAndRow(1, $row)->getValue();
					$no_hp 		= $worksheet->getCellByColumnAndRow(2, $row)->getValue();
					$email 		= $worksheet->getCellByColumnAndRow(3, $row)->getValue();
					$tgl_lahir 	= $worksheet->getCellByColumnAndRow(4, $row)->getValue();
					$category 	= $worksheet->getCellByColumnAndRow(5, $row)->getValue();

					$temp_data[] = array(
						'username'		=> $npk,
						'password' 		=> md5($npk),
						'display_name'	=> $nama,
						'role'			=> 4,
						'npk'			=> $npk,
						'dept'			=> $category,
						'phone_number' 	=> $no_hp,
						'avatar' 		=> 'avatar/default.png',
						'email' 		=> $email,
						'create_date' 	=> date('Y-m-d H:i:s'),
						'allow_preform' => 'Y',
						'is_trainer' 	=> 'N',
						'is_pmdp' 		=> 'N',
						'is_access' 	=> 'EXTERNAL',
						'tgl_lahir' 	=> $tgl_lahir,
						'updated' 		=> date('Y-m-d H:i:s'),
					);

					$data_emp[] = array(
						'npk' => $npk,
						'nama' => $nama,
						'id_dept' => $category,
						'email' => $email,
						'phone' => $no_hp,
						'grade' => 1,
						'updated' => date('Y-m-d H:i:s'),
					);
				}
				$insert = $this->db->insert_batch('users', $temp_data);
				$insert = $this->db->insert_batch('master_employee', $data_emp);
				redirect('admin/users_login');
			}
		}
	}

	public function sertifikat()
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'man_power';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['users_list']		= $this->db->query("
										SELECT a.*, b.nama 
										FROM file_sertif a
										JOIN master_employee b
										ON a.npk = b.npk
									")->result_array();

		$this->load->view('admin/sertif', $data);
	}

	public function delete_users($id)
	{
		$check = $this->db->query("SELECT * FROM users a WHERE a.id = $id")->row();

		// DELETE EMPLOYEE
		$this->db->delete('master_employee', array('npk' => $check->npk));
		$this->db->delete('employee', array('npk' => $check->npk));

		// DELETE ENROLL CLASS & PROGRESS
		$this->db->delete('enroll_class', array('id_user' => $id));
		$this->db->delete('enroll_progress', array('npk' => $check->npk));

		// DELETE TB ASSIGNMENT
		$this->db->delete('assignment_files', array('npk' => $check->npk));
		$this->db->delete('assignment_score', array('npk' => $check->npk));

		$this->db->delete('users', array('npk' => $check->npk));

		// DELETE USER TB
		$result = $this->db->delete('users', array('id' => $id));
		if ($result) {
			$this->session->set_flashdata('success', 'Data berhasil di hapus');
		} else {
			$this->session->set_flashdata('error', 'Data gagal di hapus');
		}
		redirect('admin/users_login');
	}

	public function change_user($id)
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'man_power';
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['dept'] = $this->db->query("SELECT * from master_dept a WHERE a.category = 'EXTERNAL'")->result_array();
		// $data['div'] = $this->db->query("select * from master_div")->result_array();

		$data['data_user'] = $this->db->query("SELECT * FROM users a WHERE a.id = $id")->row_array();

		if ($this->input->post('npk') != null) {
			$npk_new = $_POST['npk'];

			$check_mp = $this->db->query("SELECT * FROM users a WHERE a.npk = '$npk_new' and a.id <> $id")->num_rows();
			if ($check_mp > 0) {
				$this->session->set_flashdata('error', 'Npk already exist.');
				redirect('admin/users_login');
			} else {
				$name = urldecode($_POST['name']);
				$npk_old = $_POST['npk_old'];
				$dept = $_POST['dept'];
				// $div = $_POST['div'];
				// $id_plant = $_POST['id_plant'];
				// $grade = $_POST['grade'];

				$cek_me = $this->db->query("SELECT * FROM master_employee a where a.npk = '$npk_old'")->num_rows();

				$array = [
					'username' => $npk_new,
					'password' => md5($npk_new),
					'display_name' => $name,
					'npk' => $npk_new,
					'dept' => $dept,
					// 'div' => $div,
					'is_access' => null,
				];

				// update users
				$this->db->where('id', $id);
				$this->db->update('users', $array);

				// update master_employee
				$this->db->query("UPDATE master_employee a SET npk = '$npk_new' WHERE a.npk = '$npk_old' ");

				// update enroll_progress
				$result = $this->db->query("UPDATE enroll_progress a SET a.npk = '$npk_new' WHERE a.npk = '$npk_old' ");

				if ($result) {
					$this->session->set_flashdata('success', 'Data User Berhasil dirubah');
				} else {
					$this->session->set_flashdata('error', 'Data User Gagal dirubah');
				}
				redirect('admin/users_login');
			}
		}

		$this->load->view('admin/change_user', $data);
	}

	public function add_doc($npk = null)
	{
		if ($npk === null) {
			// misal redirect ke halaman lain atau tampilkan pesan khusus
			redirect('admin/users_login'); // sesuaikan dengan halaman tujuan
			return;
		}
		$this->data['page_title'] = 'PAKO PINTAR';
		$this->data['menu_name'] = 'report';
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$this->data['his_training'] = $this->db->query("SELECT * FROM euclid.training WHERE npk = ? ORDER BY START_DATE ASC", [$npk])->result_array();
		$this->data['sertif'] = $this->db->query("SELECT * FROM file_sertif WHERE npk = ? ORDER BY end_date", [$npk])->result_array();
		$this->load->view('admin/add_doc', $this->data);
	}


	public function submitnewdoc()
	{
		$id											= $this->input->post('id');
		$title										= $this->input->post('title');
		$date										= $this->input->post('date');
		// $softcopy								= $this->input->post('softcopy');
		$npk										= $this->input->post('npk');
		$place										= $this->input->post('place');
		$end										= $this->input->post('end');
		$rand 										= random_string('alnum', 10);
		// echo count($_FILES['softcopy']['name']);
		// $databatch = array();
		$i0 = 0;
		for ($i = 0; $i < count($_FILES['softcopy']['name']); $i++) {
			//  echo $i;
			if (isset($_FILES['softcopy']['name'][$i]) != '') {
				$_FILES['file']['name']		= $rand . $_FILES['softcopy']['name'][$i];
				$_FILES['file']['type']		= $_FILES['softcopy']['type'][$i];
				$_FILES['file']['tmp_name']	= $_FILES['softcopy']['tmp_name'][$i];
				$_FILES['file']['size'] = $_FILES['softcopy']['size'][$i];

				$config['upload_path'] = './uploads/sertifikat/';
				// $config['allowed_types']	= 'pdf|docx|doc|jpg|jpeg|png';
				$config['allowed_types'] 	= '*';
				// $config['width']        	= 500;
				// $config['height']       	= 500;
				// $this->upload->initialize($config);
				// $this->load->library('upload', $config);
				//  $this->upload->initialize($config);
				$this->upload->initialize($config);

				if (!$this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
					$this->load->view('404', $error);
				} else {
					$filedata = $this->upload->data();
					$randfile 								= random_string('alnum', 10);
					// $selnpk									= $this->db->query("select * from employee where npk = '$npk'");
					$databatch								= [
						'npk'								=> $npk[$i],
						// 'id'								=> $id[$i],
						'title'								=> $title[$i],
						'create_date'						=> $date[$i],
						'place'								=> $place[$i],
						'end_date'							=> $end[$i],
						// 'softcopy'							=> $softcopy[$i],
						'file_name'							=> $filedata['file_name'],
						'client_name'						=> $_FILES['softcopy']['name'][$i],
						'file_path'							=> $filedata['file_path'],
						'full_path'							=> $filedata['full_path'],
						'file_ext'							=> $filedata['file_ext'],
						'file_size'							=> $filedata['file_size'],
					];
					$insert					= $this->db->insert('file_sertif', $databatch);
				}
			} else {
				$error = array('error' => $this->upload->display_errors());

				$this->load->view('404', $error);
			}
			$i0++;
		}
		if ($i0 == count($_FILES['softcopy']['name'])) {
			// echo "woi1";
			$this->session->set_flashdata('success', 'Data berhasil diinput!');
			redirect('admin/sertifikat');
		} else {
			echo "woi";
		}




		// $this->input->post('date');
	}

	public function wa()
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'report';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');



		if (!empty($_POST['inp_msg'])) {
			$data_wa = array(
				'type'			=> 'number',
				'app'			=> 'ITHelpdesk',
				'dest'			=> '081359123288',
				// 'dest'			=> '[TEST] Notif IT',
				'header'		=> 'IT_Helpdesk',
				'msg1'			=> 'Hello if you are reading this notification, it means this trial is such a god damn succesfull trial!',
				'msg2'			=> $this->input->post('inp_msg'),
				'msg3'			=> '',
				'datetime'		=> date('Y-m-d H:i:s'),
				// 'datetime'		=> '',
				'footer'		=> 'IT_SQUAD',
				'exec_flag'		=> ''

			);

			$this->wa->insert('whatsapp_api', $data_wa);
		}

		$this->load->view('admin/wa', $data);
	}


	public function wa_blast()
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'report';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');

		if (!empty($_POST)) {

			$list_blasting = $this->admin_model->get_list_blasting();

			foreach ($list_blasting as $key => $value) {
				$datapost_api = array(
					'type'			=> 'nomor',
					'app'				=> 'PAKO PINTAR',
					'dest'			=> $value['no_tlp'],
					'header'		=> ' ',
					'msg1'			=> 'Halo ' . $value['nama'],
					'msg2'			=> ' ',
					'msg3'			=> 'Mengingat Training Pako Pintar akan segera berakhir',
					'msg4'			=> 'kamu masih memiliki *' . $value['total_kelas'] . '* kelas yang belum selesai',
					'msg5'			=> 'Yuk buka kembali dan selesaikan pako pintarmu :-)',
					'msg6'			=> ' ',
					'msg7'			=> 'Luar Jaringan PAKO : https://bit.ly/pakopintar1',
					'msg8'			=> 'Jaringan PAKO : https://bit.ly/pakopintar2',
					'msg9'			=> ' ',
					'msg10'			=> 'Salam Pako Pintar!',
					'msg11'			=> ' ',
					'msg12'			=> 'Regards,',
					'msg13'			=> 'HR Learning & Development Pako Group',
					'footer'		=> '*PAKO PINTAR*',
					'datetime'	=> date('Y-m-d H:i:s'),
					'exec_flag'	=> ' '
				);
				$this->wa->insert('whatsapp_api', $datapost_api);
			}

			$this->session->set_flashdata('message_display', 'Notif has been send !');
			redirect('admin/wa_blast', $data);
		}

		$this->load->view('admin/wa_blast', $data);
	}



	public function sendMail()
	{

		$to = "rizky.widdie@pakoakuina.com";
		// $to = "ericka.hanna@pakoakuina.com";
		$subject = "Approval Permintaan Training";
		$activity = "Permintaan Training";
		$peminjaman = "1";
		$plan_borrow_time = "2";
		$plan_return_time = "3";
		$namaUser = "4";
		$laptop = "5";
		$kode_peminjaman = "6";
		$hari = "7";
		$act_pengembalian = "8";

		if ($to != null) {
			$config = array(
				'protocol'  => 'smtp',
				'smtp_host' => '192.168.10.9',
				'smtp_port' => 25,
				'smtp_user' => 'no-reply.pakopintar@pakoakuina.com',
				'smtp_pass' => 'Pako.2022',
				'mailtype'  => 'html',
				'charset'   => 'utf-8'
			);
			$this->email->initialize($config);
			$this->email->set_mailtype("html");
			$this->email->set_newline("\r\n");

			//Email content
			$htmlContent = '
			<style>
				body {
					font-family: Arial;
					-webkit-font-smoothing: antialiased; 
					-moz-osx-font-smoothing: grayscale; 
					text-rendering: optimizeLegibility;
					color:#2f3542;
					font-size:12px;
				}
				.green {
					color:#27ae60;
					font-weight:600;
				}
				.tfield {
					width: 50%;font-weight:bolder;color:#27ae60;font-size:11px;
				}
				.tval {
					width: 50%;font-size:18px;			
				}
				.boxInfo {
					display:block;
					background:#FBE3E4;
					width:100%;
					line-height:15px;
					vertical-align:middle;
					font-size:11px;
					border-top:2px solid #fbb3b4;
					border-bottom:2px solid #fbb3b4;
					border-left:2px solid #FBE3E4; 
					border-right:2px solid #FBE3E4; 
					text-align:center;
				}
				.star{
					font-weight: bold;
					font-size: 14px;
				}
				.table-detail {
				    width: 800px;
				    border-spacing: 2px;
				    border: 1px solid;
				}
				.table-detail th {
				    background-color: #DDD;
				    border: 1px solid;
				}
				.table-detail td {
				    border: 1px solid;
				}

				.td-button{
					width: 20%;
					font-size: 12px;
					border-radius: 5px;
					text-align: center;
					border: 1px solid;
				}

				.td-button-text-success{
					text-decoration: none;
					color:green;
					font-weight:bold;
				}
				.td-button-text-danger{
					text-decoration: none;
					color:red;
					font-weight:bold;
				}
				.td-button-text-primary{
					text-decoration: none;
					color: #77939d;
					font-weight:bold;
				}
			</style>
			<body>
				<center>
				<table style="height: 5px; margin-top: auto; margin-bottom: auto; border-radius:5px; border: 1px solid #ddd;" width="494">
			        <tbody>
			            <tr>
			                <td style="padding: 20px; text-align: center; font-size: 20px; background: #27ae60; color: #fff; border-radius: 5px 5px 0px 0px;"><strong>PAKO PINTAR</strong></td>
			            </tr>
			            <tr style="height: 78px;">
			                <td style="width: 484px; height: 78px; background: #fff; padding: 10px;">
			                    <p>Hai, <strong>' . '<nama_user>' . '</strong></p>
			                    <p>Terdapat pengajuan ' . $activity . ' yang perlu disetujui.</p>
			                    <p>Berikut detail dari pengajuan:</p>
			                    <table style="width: 100%;border-collapse: collapse;" class="table-detail">
				                    <tr>
			                    		<th>No.</th>
			                    		<th>Nama Pemohon</th>
			                    		<th>Dept</th>
			                    		<th>Nama Peserta</th>
			                    		<th>Nama Training</th>
			                    		<th>Agenda</th>
			                    	</tr>
			                    	<tr>
			                    		<td>1</td>
			                    		<td>1</td>
			                    		<td>1</td>
			                    		<td>1</td>
			                    		<td>1</td>
			                    		<td>1</td>
			                    	</tr>
			                    </table>
			                    <p>Untuk memproses silahkan tekan:</p>
			                    <table style="width: 100%;text-align: center;">
			                    	<tr>
			                    		<td style="text-align: center;" class="td-button"><a href="#" class="td-button-text-success">Approve</a></td>
			                    		<td style="text-align: center;" class="td-button"><a href="" class="td-button-text-danger">Reject</a></td>
			                    		<td style="text-align: center;" class="td-button"><a href="" class="td-button-text-primary">Detail</a></td>
			                    	</tr>
			                    </table>
			                    <p>Terima Kasih</p>
			                    <table style="width: 100%;display:block;margin:auto;">
			                    	<tbody>
			                    		<tr><td style="height:20px;"></td></tr>
			                    		<tr>
			                    			<td class="boxInfo"><span class="star">*</span> Email ini dibuat secara otomatis. Mohon tidak mengirimkan balasan ke email ini.</td>
			                    		</tr>
			                    	</tbody>
			                    </table>
			                </td>
			            </tr>
			            <tr><td style="height:10px;"></td></tr>
			            <tr>
			            	<td style="font-size: 11px; color: #57606f;width:100%;background:#eee;text-align:center;padding:10px;height:20px;font-face:"><b>Pakopintar</b> 2022</td>
			            </tr>
			        </tbody>
			    </table>
				</center>
			</body>
			';

			$this->email->to($to);
			$this->email->from('no-reply.pakopintar', 'Pako Pintar');
			$this->email->subject($subject);
			$this->email->message($htmlContent);

			//Send email
			$this->email->send();
		}
	}

	public function template_email()
	{
		$this->load->view('template_email');
	}

	public function upload_training()
	{
		$data['header']	= 'upload';
		$this->load->view('admin/upload_training', $data);
	}

	public function bank_soal()
	{
		$data['header']	= 'kelas';
		$get_data 			= $this->input->get();
		$data['getdept'] 	= !empty($get_data['txt_dept']) ? $get_data['txt_dept'] : '';
		$data['getskill']	= !empty($get_data['txt_skill']) ? $get_data['txt_skill'] : '';
		$data['dept'] 		= $this->admin_model->dept();
		$data['skill'] 		= $this->admin_model->skill();
		$tmp_dept			= $data['getdept'];
		$tmp_skill			= $data['getskill'];
		$data['list_topic']	= $this->admin_model->get_data_topic($tmp_dept, $tmp_skill);
		// $data['list_topic']	= $this->admin_model->get_table_data('topic')->result_array();
		$this->load->view('admin2/base/header', $data);
		$this->load->view('admin2/list_kelas', $data);
		$this->load->view('admin2/base/footer', $data);
	}

	public function list_kelas()
	{
		$data['page_title']	= 'PAKO PINTAR';
		$data['menu_name']	= 'admin/list_kelas';


		$get_data 			= $this->input->get();
		$data['getdept'] 	= !empty($get_data['txt_dept']) ? $get_data['txt_dept'] : '';
		$data['getskill']	= !empty($get_data['txt_skill']) ? $get_data['txt_skill'] : '';
		$data['dept'] 		= $this->admin_model->dept();
		$data['skill'] 		= $this->admin_model->skill();
		$tmp_dept			= $data['getdept'];
		$tmp_skill			= $data['getskill'];
		$data['list_topic']	= $this->admin_model->get_data_topic($tmp_dept, $tmp_skill);
		// $data['list_topic']	= $this->admin_model->get_table_data('topic')->result_array();
		$this->load->view('admin2/base/header', $data);
		$this->load->view('admin2/list_kelas', $data);
		$this->load->view('admin2/base/footer', $data);
	}

	public function bank_soal_input()
	{
		$data['header']	= 'kelas';
		$get_data 			= $this->input->get();
		$data['getdept'] 	= !empty($get_data['txt_dept']) ? $get_data['txt_dept'] : '';
		$data['getskill']	= !empty($get_data['txt_skill']) ? $get_data['txt_skill'] : '';
		$data['gettopic']	= !empty($get_data['txt_topic']) ? $get_data['txt_topic'] : '';
		$tmp_dept			= $data['getdept'];
		$tmp_skill			= $data['getskill'];
		$tmp_topic			= $data['gettopic'];
		$data['list_soal']	= $this->admin_model->get_data_soal($tmp_topic);
		$this->load->view('admin/bank_soal_input', $data);
	}

	public function bank_assignment()
	{
		$data['header']	= 'kelas';
		$get_data 			= $this->input->get();
		$data['getdept'] 	= !empty($get_data['txt_dept']) ? $get_data['txt_dept'] : '';
		$data['getskill']	= !empty($get_data['txt_skill']) ? $get_data['txt_skill'] : '';
		$data['dept'] 		= $this->admin_model->dept();
		$data['skill'] 		= $this->admin_model->skill();
		$tmp_dept			= $data['getdept'];
		$tmp_skill			= $data['getskill'];
		$data['list_topic']	= $this->admin_model->get_data_topic_ass($tmp_dept, $tmp_skill);
		$this->load->view('admin/bank_assignment', $data);
	}
	public function bank_assignment_input()
	{
		$data['header']	= 'kelas';
		$get_data 			= $this->input->get();
		$data['getdept'] 	= !empty($get_data['txt_dept']) ? $get_data['txt_dept'] : '';
		$data['getskill']	= !empty($get_data['txt_skill']) ? $get_data['txt_skill'] : '';
		$data['gettopic']	= !empty($get_data['txt_topic']) ? $get_data['txt_topic'] : '';
		$tmp_dept			= $data['getdept'];
		$tmp_skill			= $data['getskill'];
		$tmp_topic			= $data['gettopic'];
		$data['list_assignment']	= $this->admin_model->get_data_assignment($tmp_topic);
		$this->load->view('admin/bank_assignment_input', $data);
	}
	public function bank_materi()
	{
		$data['header']	= 'kelas';
		$this->load->view('admin/bank_materi', $data);
	}
	public function list_trainer()
	{
		$data['header']	= 'kelas';
		$this->load->view('admin/list_trainer', $data);
	}
	public function list_trainee()
	{
		$data['header']	= 'kelas';
		$this->load->view('admin/list_trainee', $data);
	}
	public function add_trainer()
	{
		$data['header']	= 'kelas';
		$this->load->view('admin/trainer', $data);
	}



	// AREA GET DATA---------------------------------------------------------------------------------------
	public function get_skill()
	{
		$id_post 		= $this->input->post('id_dept');
		$json_data 		= $this->admin_model->get_data_skill($id_post);
		echo json_encode($json_data);
	}
	public function get_assignment()
	{
		$data = $this->input->post('id');
		$dataajax = $this->admin_model->get_assignment_by_id($data);
		echo json_encode($dataajax);
	}
	// AREA SUBMIT DATA------------------------------------------------------------------------------------ 
	public function submit_topic()
	{
		$data['messageText'] = "";
		$data['messageIcon'] = "";
		$get_dept  = $this->input->get('txt_dept');
		$get_skill  = $this->input->get('txt_skill');
		$ar_insert 	= array(
			'id_dept'		=> $get_dept,
			'id_skill'		=> $get_skill,
			'topic'  		=> $this->input->post('txt_topic'),
			'create_by'		=> $this->name_users(),
			'created_date'	=> date('Y-m-d H:i:s'),
		);
		//   	var_dump($ar_insert);
		// return false;
		$result 	= $this->admin_model->insertdata($ar_insert, 'topic_soal');
		if ($result) {
			$data['messageText'] = "Data berhasil di tambahkan";
			$data['messageIcon'] = "success";
			$this->session->set_flashdata('success', 'Data berhasil di tambahkan');
		} else {
			$data['messageText'] = "Gagal menyimpan data";
			$data['messageIcon'] = "error";
			$this->session->set_flashdata('error', 'Gagal menyimpan data');
		}
		// back to halaman dengan parameter sebelumnya
		// $dept  = $this->input->get('txt_dept');
		// $skill  = $this->input->get('txt_skill');
		redirect('admin/bank_soal?txt_dept=' . $get_dept . '&txt_skill=' . $get_skill . '', $data);
	}

	public function submit_topic_ass()
	{
		$data['messageText'] = "";
		$data['messageIcon'] = "";
		$get_dept  = $this->input->get('txt_dept');
		$get_skill  = $this->input->get('txt_skill');
		$ar_insert 	= array(
			'id_dept'		=> $get_dept,
			'id_skill'		=> $get_skill,
			'topic_ass'		=> $this->input->post('txt_topic'),
			'create_by'		=> $this->name_users(),
			'created_date'	=> date('Y-m-d H:i:s'),
		);
		//   	var_dump($ar_insert);
		// return false;
		$result 	= $this->admin_model->insertdata($ar_insert, 'topic_assignment');
		if ($result) {
			$data['messageText'] = "Data berhasil di tambahkan";
			$data['messageIcon'] = "success";
			$this->session->set_flashdata('success', 'Data berhasil di tambahkan');
		} else {
			$data['messageText'] = "Gagal menyimpan data";
			$data['messageIcon'] = "error";
			$this->session->set_flashdata('error', 'Gagal menyimpan data');
		}
		// back to halaman dengan parameter sebelumnya
		// $dept  = $this->input->get('txt_dept');
		// $skill  = $this->input->get('txt_skill');
		redirect('admin/bank_assignment?txt_dept=' . $get_dept . '&txt_skill=' . $get_skill . '', $data);
	}

	public function submit_soal()
	{
		$data['messageText'] = "";
		$data['messageIcon'] = "";
		$ar_insert 	= array(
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
		// echo "<pre>";
		// var_dump($ar_insert);
		// echo "</pre>";
		// return false;
		$result 	= $this->admin_model->insertdata($ar_insert, 'soal');
		if ($result) {
			$data['messageText'] = "Data berhasil di tambahkan";
			$data['messageIcon'] = "success";
			$this->session->set_flashdata('success', 'Data berhasil di tambahkan');
		} else {
			$data['messageText'] = "Gagal menyimpan data";
			$data['messageIcon'] = "error";
			$this->session->set_flashdata('error', 'Gagal menyimpan data');
		}
		// parameter halaman sebelumnya
		$dept  = $this->input->post('txt_dept');
		$skill  = $this->input->post('txt_skill');
		$topic  = $this->input->post('txt_topic');
		redirect('admin/bank_soal_input?txt_dept=' . $dept . '&txt_skill=' . $skill . '&txt_topic=' . $topic . '', $data);
	}

	public function submit_assignment()
	{
		$data['messageText'] = "";
		$data['messageIcon'] = "";
		$ar_insert 	= array(
			// 'id_dept'		=> $get_dept,
			// 'id_skill'		=> $get_skill,
			'id_topic_ass'	=> $this->input->post('txt_topic'),
			'kasus'			=> $this->input->post('txt_kasus'),
			'tugas_1'		=> $this->input->post('tugas1'),
			'tugas_2'		=> $this->input->post('tugas2'),
			'create_by'		=> $this->name_users(),
			'created_date'	=> date('Y-m-d H:i:s'),
		);
		$result 	= $this->admin_model->insertdata($ar_insert, 'assignment');
		if ($result) {
			$data['messageText'] = "Data berhasil di tambahkan";
			$data['messageIcon'] = "success";
			$this->session->set_flashdata('success', 'Data berhasil di tambahkan');
		} else {
			$data['messageText'] = "Gagal menyimpan data";
			$data['messageIcon'] = "error";
			$this->session->set_flashdata('error', 'Gagal menyimpan data');
		}
		// parameter halaman sebelumnya
		$dept  = $this->input->post('txt_dept');
		$skill  = $this->input->post('txt_skill');
		$topic  = $this->input->post('txt_topic');
		redirect('admin/bank_assignment_input?txt_dept=' . $dept . '&txt_skill=' . $skill . '&txt_topic=' . $topic . '', $data);
	}

	public function add_users()
	{
		$data['messageText'] = "";
		$data['messageIcon'] = "";

		$is_access = ($_POST['confirm_emp'] == 'Tidak' ? 'EXTERNAL' : null);

		$arInsert 	= array(
			'username'			=> $this->input->post('txt_npk'),
			'password'			=> md5($this->input->post('txt_npk')),
			'display_name' 		=> $this->input->post('txt_name'),
			'role'				=> $this->input->post('txt_role'),
			// 'gol'				=> $this->input->post('txt_subgol'),
			'npk'				=> $this->input->post('txt_npk'),
			'dept'				=> $this->input->post('txt_dept'),
			'div'				=> $this->input->post('txt_div'),
			'avatar'				=> 'avatar/default.png',
			'email'				=> $this->input->post('txt_mail'),
			'create_date'			=> date('Y-m-d H:i:s'),
			'allow_preform' 		=> 'Y',
			'is_access'			=> $is_access
		);

		$check = $this->admin_model->check_user_login($arInsert['npk']);

		if ($check->num_rows() == 0) {

			$result = $this->admin_model->insertdata($arInsert, 'users');

			if ($result) {
				$data['messageText'] = "Data berhasil di tambahkan";
				$data['messageIcon'] = "success";
				$this->session->set_flashdata('success', 'Data berhasil di tambahkan');
			}
		} else {

			$data['messageText'] = "Data sudah ada";
			$data['messageIcon'] = "error";
			$this->session->set_flashdata('error', 'Data sudah ada');
		}

		$this->alihdata();

		redirect('admin/users_login', $data);
	}

	public function add_users1()
	{
		// echo " halo yutuber";

		$data = array(
			array('ABI SAPUTRO', 'MAGANG172', 'PEMAGANGAN', 'ALLOY PROD', 'Abisaputraboy28@gmail.com'),
			array('ADITIYA DWI PRASETYO', 'MAGANG173', 'PEMAGANGAN', 'ALLOY PROD', 'aditiyaprasetyo22@gmail.com'),
			array('ADITYA PANGGIH PRASETYO', 'MAGANG174', 'PEMAGANGAN', 'ALLOY PROD', 'adityapanggih080@gmail.com'),
			array('AHMAD DIDI RAKHMAN', 'MAGANG175', 'PEMAGANGAN', 'ALLOY PROD', 'ahmaddidi069@gmail.com'),
			array('AHMAD NURCHOLIS', 'MAGANG176', 'PEMAGANGAN', 'ALLOY PROD', 'cholieztfhz@gmail.com'),
			array('ALBERTUS VITTO PUTRA ARDANA', 'MAGANG177', 'PEMAGANGAN', 'ALLOY PROD', 'vittozero123@gmail.com'),
			array('ALDI RIYATMO', 'MAGANG178', 'PEMAGANGAN', 'ALLOY PROD', 'aldirytm@gmail.com'),
			array('ALDO FERDIANSYAH', 'MAGANG179', 'PEMAGANGAN', 'ALLOY PROD', 'aldoprdi87@gmail.com'),
			array('ALEXANDER KELVIN ARYA ADI SAPUTRA', 'MAGANG180', 'PEMAGANGAN', 'ALLOY PROD', 'kelvinarya223@gmail.com'),
			array('ALFIAN QUENTINO', 'MAGANG181', 'PEMAGANGAN', 'ALLOY PROD', 'fianquentino1@gmail.com'),
			array('ALFIANDRO BINTANG PUTRATAMA', 'MAGANG182', 'PEMAGANGAN', 'ALLOY PROD', 'bintangalfiandro@gmail.com'),
			array('ALFIN TEGUH WIBOWO', 'MAGANG183', 'PEMAGANGAN', 'ALLOY PROD', 'teguhalfin5@gmail.com'),
			array('ALFITO ARYO KUNCORO', 'MAGANG184', 'PEMAGANGAN', 'ALLOY PROD', 'vitokuncoro764@gmail.com'),
			array('ALIF DARMA IKHSANDY', 'MAGANG185', 'PEMAGANGAN', 'ALLOY PROD', 'alifsatu70@gmail.com'),
			array('ALIF KURNIAWAN', 'MAGANG186', 'PEMAGANGAN', 'ALLOY PROD', 'kurniawanalif544@gmail.com'),
			array('ALRIO EKA PURNAMANDA', 'MAGANG187', 'PEMAGANGAN', 'ALLOY PROD', 'alrioeka5@gmail.com'),
			array('AMAT ADANI', 'MAGANG188', 'PEMAGANGAN', 'ALLOY PROD', 'amatadani010@gmail.com'),
			array('AMJAADZUHDI SURYA GUMELAR', 'MAGANG189', 'PEMAGANGAN', 'ALLOY PROD', 'amjaadzuhdisurya@gmail.com'),
			array('ANANDA SAPUTRA', 'MAGANG190', 'PEMAGANGAN', 'ALLOY PROD', 'anandasaputra1606@gmail.com'),
			array('ANDHIKA SATRIYO WICAKSONO', 'MAGANG191', 'PEMAGANGAN', 'ALLOY PROD', 'andhikasatriyo3@gmail.com'),
			array('ANDIKA ICHWAN ARISTIAN', 'MAGANG192', 'PEMAGANGAN', 'ALLOY PROD', 'andikaia12354@gmail.com'),
			array('ANGGORO NUR CAHYO', 'MAGANG193', 'PEMAGANGAN', 'ALLOY PROD', 'anggoronurcahyo21@gmail.com'),
			array('ANGGY BAGAS SUKMA', 'MAGANG194', 'PEMAGANGAN', 'ALLOY PROD', 'anggybgs23@gmail.com'),
			array('APIN WAHYU ROHMADHON', 'MAGANG195', 'PEMAGANGAN', 'ALLOY PROD', 'faintowahyu@gmail.com'),
			array('APRI NUR CHOLIN', 'MAGANG196', 'PEMAGANGAN', 'ALLOY PROD', 'apprianc@gmail.com'),
			array('APRIYAN ARDI WIBOWO', 'MAGANG197', 'PEMAGANGAN', 'ALLOY PROD', 'apriyanwibowo69@gmail.com'),
			array('APRYA PUTRA AMANTO', 'MAGANG198', 'PEMAGANGAN', 'ALLOY PROD', 'aprya.putra18@gmail.com'),
			array('ARDYTAMA PUTRA', 'MAGANG199', 'PEMAGANGAN', 'ALLOY PROD', 'ardytamaputra5079@gmail.com'),
			array('ARI TRIANSAH', 'MAGANG200', 'PEMAGANGAN', 'ALLOY PROD', 'yansaharitri@gmail.com'),
			array('ARI YULIANTO', 'MAGANG201', 'PEMAGANGAN', 'ALLOY PROD', 'ariyulianto4321@gmail.com'),
			array('ARIEF KURNIAWAN', 'MAGANG202', 'PEMAGANGAN', 'ALLOY PROD', 'kurniawanarief026@gmail.com'),
			array('ARYA PASHA KUSUMA DEWA', 'MAGANG203', 'PEMAGANGAN', 'ALLOY PROD', 'aryapasha1213@gmail.com'),
			array('ASHARI FAJAR SIDIQ', 'MAGANG204', 'PEMAGANGAN', 'ALLOY PROD', 'asharifajarsidiq1@gmail.com'),
			array('BAGAS AJI PRASETYO', 'MAGANG205', 'PEMAGANGAN', 'ALLOY PROD', 'bagasaji0805@gmail.com'),
			array('BAGAS BUDI SANTOSO', 'MAGANG206', 'PEMAGANGAN', 'ALLOY PROD', 'bagasbudisantoso07@gmail.com'),
			array('BAGAS KRIS BIHANDOKO AJI', 'MAGANG207', 'PEMAGANGAN', 'ALLOY PROD', 'bagaskrisaji@gmail.com'),
			array('BAGAS RAMADANY PRATAMA', 'MAGANG208', 'PEMAGANGAN', 'ALLOY PROD', 'bagasramadanyramadany@gmail.com'),
			array('BAGUS RIO KRISTYAWAN', 'MAGANG209', 'PEMAGANGAN', 'ALLOY PROD', 'bagusrio426@gmail.com'),
			array('BAYU ADI HARSABBIANTORO', 'MAGANG210', 'PEMAGANGAN', 'ALLOY PROD', 'bayuadhiharsabbiantoro@gmail.com'),
			array('BAYU PRASETIO', 'MAGANG211', 'PEMAGANGAN', 'ALLOY PROD', 'bayuprasetyo9920@gmail.com'),
			array('BUDI SANTOSO', 'MAGANG212', 'PEMAGANGAN', 'ALLOY PROD', 'budisantoso86561@gmail.com'),
			array('CORNELLY HARIS', 'MAGANG213', 'PEMAGANGAN', 'ALLOY PROD', 'kakcornel02@gmail.com'),
			array('DADANG ADHI SASONGKO', 'MAGANG214', 'PEMAGANGAN', 'ALLOY PROD', 'dadangadhi01@gmail.com'),
			array('DANANG DWI PRASETYO', 'MAGANG215', 'PEMAGANGAN', 'ALLOY PROD', 'dananglimit57@gmail.com'),
			array('DARMAWAN SUKO RAHARJO', 'MAGANG216', 'PEMAGANGAN', 'ALLOY PROD', 'Dar6108@gmail.com'),
			array('DEDE SETIYAWAN', 'MAGANG217', 'PEMAGANGAN', 'ALLOY PROD', 'dedestywn16@gmail.com'),
			array('DHENDY RESTU PUTRA', 'MAGANG218', 'PEMAGANGAN', 'ALLOY PROD', 'mikatsugaming2019@gmail.com'),
			array('DHIMAS FAJAR PURWANTO', 'MAGANG219', 'PEMAGANGAN', 'ALLOY PROD', 'dhimasoke1@gmail.com'),
			array('DHIMAS SATRIA', 'MAGANG220', 'PEMAGANGAN', 'ALLOY PROD', 'dhimasshogun1@gmail.com'),
			array('DIMAS MAULANA', 'MAGANG221', 'PEMAGANGAN', 'ALLOY PROD', 'maulanadimas573@gmail.com'),
			array('DIMAS SETIYAWAN', 'MAGANG222', 'PEMAGANGAN', 'ALLOY PROD', 'dimassetiyawan980@gmail.com'),
			array('DIYAN ADI NUGROHO', 'MAGANG223', 'PEMAGANGAN', 'ALLOY PROD', 'dianadynugroho555@gmail.com'),
			array('DONI ARIYANSYAH', 'MAGANG224', 'PEMAGANGAN', 'ALLOY PROD', 'doniariyansyah305@gmail.com'),
			array('DWI DAMAR FERIANTO', 'MAGANG225', 'PEMAGANGAN', 'ALLOY PROD', 'dwidamar966@gmail.com'),
			array('FADHILAH HARVIANTO', 'MAGANG226', 'PEMAGANGAN', 'ALLOY PROD', 'fadhilahharvianto65@gmail.com'),
			array('FAJAR KURNIAWAN', 'MAGANG227', 'PEMAGANGAN', 'ALLOY PROD', 'fjrkrnwn8@gmail.com'),
			array('FALDHI ADITYA FIRMANSYAH', 'MAGANG228', 'PEMAGANGAN', 'ALLOY PROD', 'faldhiadf15@gmail.com'),
			array('FENDI ARDIYANTO', 'MAGANG229', 'PEMAGANGAN', 'ALLOY PROD', 'fendiardianto31@gmail.com'),
			array('FERI FEBRIANSYAH', 'MAGANG230', 'PEMAGANGAN', 'ALLOY PROD', 'ferijbx@gmail.com'),
			array('FIAN SONU SAPUTRO', 'MAGANG231', 'PEMAGANGAN', 'ALLOY PROD', 'fiiansonu@gmail.com'),
			array('GALANG FEBRIAN ARDANA', 'MAGANG232', 'PEMAGANGAN', 'ALLOY PROD', 'galangfa777@gmail.com'),
			array('GARINDRA REGI PANGESTU', 'MAGANG233', 'PEMAGANGAN', 'ALLOY PROD', 'regipangestu567@gmail.com'),
			array('GILANG ARI NUGROHO', 'MAGANG234', 'PEMAGANGAN', 'ALLOY PROD', 'gilangarieshu@gmail.com'),
			array('GILANG ISMAIL KUSUMA WARDANA', 'MAGANG235', 'PEMAGANGAN', 'ALLOY PROD', 'gilangismaill16@gmail.com'),
			array('GILANG TRI AGUSTA', 'MAGANG236', 'PEMAGANGAN', 'ALLOY PROD', 'agustagilang53@gmail.com'),
			array('HANGGA WIDI ARDIKA', 'MAGANG237', 'PEMAGANGAN', 'ALLOY PROD', 'hanggawidi870@gmail.com'),
			array('HANIF WISNU ARDHANI', 'MAGANG238', 'PEMAGANGAN', 'ALLOY PROD', 'ardhanihanif@gmail.com'),
			array('HELMI GIAN ROHALI', 'MAGANG239', 'PEMAGANGAN', 'ALLOY PROD', 'helmigian43@gmail.com'),
			array('HERU KURNIA SETYAWAN', 'MAGANG240', 'PEMAGANGAN', 'ALLOY PROD', 'herzie1512@gmail.com'),
			array('HERU SETYA KURNIAWAN', 'MAGANG241', 'PEMAGANGAN', 'ALLOY PROD', 'setyakurniaone33@gmail.com'),
			array('HIAN ARFAN ARRAYYANANDO', 'MAGANG242', 'PEMAGANGAN', 'ALLOY PROD', 'hian.arfan@gmail.com'),
			array('HIERONYMUS ADITYA PRATAMA', 'MAGANG243', 'PEMAGANGAN', 'ALLOY PROD', 'hieronymusadityapratama@gmail.com'),
			array('ICHWAN SAHAJI', 'MAGANG244', 'PEMAGANGAN', 'ALLOY PROD', 'ichwanhjl@gmail.com'),
			array('ILHAM BAGUS SAPUTRO', 'MAGANG245', 'PEMAGANGAN', 'ALLOY PROD', 'ilhambagus031@gmail.com'),
			array('INDRAS SETIYAWAN', 'MAGANG246', 'PEMAGANGAN', 'ALLOY PROD', 'indrassetiyawan86@gmail.com'),
			array('IRFAN SYAHPUTRA', 'MAGANG247', 'PEMAGANGAN', 'ALLOY PROD', 'irfansyahputra264@gmail.com'),
			array('IVAN FAUZI', 'MAGANG248', 'PEMAGANGAN', 'ALLOY PROD', 'ivanfauzy093@gmail.com'),
			array('JEFRI ADI SAPUTRO', 'MAGANG249', 'PEMAGANGAN', 'ALLOY PROD', 'adijefri04@gmail.com'),
			array('KEVIN THOFIH BISYRON', 'MAGANG250', 'PEMAGANGAN', 'ALLOY PROD', 'kevintofehbisron@gmail.com'),
			array('KHAFID DANANG CHOIRUL HIDAYAT', 'MAGANG251', 'PEMAGANGAN', 'ALLOY PROD', 'khafiddanang908@gmail.com'),
			array('LIPUT ARIANTO', 'MAGANG252', 'PEMAGANGAN', 'ALLOY PROD', 'liputarnt21@gmail.com'),
			array('MGR DIFA PUTRA', 'MAGANG253', 'PEMAGANGAN', 'ALLOY PROD', 'gitrifdifa47@gmail.com'),
			array('MOHAMAD ARHAM SAPUTRA', 'MAGANG254', 'PEMAGANGAN', 'ALLOY PROD', 'arhamsaputraa@gmail.com'),
			array('MOHAMAD DIAN PRADANA', 'MAGANG255', 'PEMAGANGAN', 'ALLOY PROD', 'dhiantzpratama@gmail.com'),
			array('MUHAMMAD ABDURRAHMAN AL-HAKIM', 'MAGANG256', 'PEMAGANGAN', 'ALLOY PROD', 'abdurrahmanalakeem2001@gmail.com'),
			array('MUHAMMAD ALFIAN SAPUTRO', 'MAGANG257', 'PEMAGANGAN', 'ALLOY PROD', 'alfiansaputro08@gmail.com'),
			array('MUHAMMAD ILHAM NUR ROFIQ', 'MAGANG258', 'PEMAGANGAN', 'ALLOY PROD', 'ilhamrofiq58@gmail.com'),
			array('MUHAMMAD IMAM TAUFIK HIDAYATULLAH', 'MAGANG259', 'PEMAGANGAN', 'ALLOY PROD', 'taufikimam574@gmail.com'),
			array('MUHAMMAD LUTFI', 'MAGANG260', 'PEMAGANGAN', 'ALLOY PROD', 'lutfiammad@gmail.com'),
			array('MUHAMMAD MAULANA KUSUMA', 'MAGANG261', 'PEMAGANGAN', 'ALLOY PROD', 'maulanakusuma113@gmail.com'),
			array('MUHAMMAD NURDIN', 'MAGANG262', 'PEMAGANGAN', 'ALLOY PROD', 'nurdindynn@gmail.com'),
			array('MUHAMMAD PATRA ANANDA', 'MAGANG263', 'PEMAGANGAN', 'ALLOY PROD', 'patrasjasa@gmail.com'),
			array('NOVA RYAN RHAMADHAN', 'MAGANG264', 'PEMAGANGAN', 'ALLOY PROD', 'novaryanrhamadhan@gmail.com'),
			array('PUTRA RIYANDANA', 'MAGANG265', 'PEMAGANGAN', 'ALLOY PROD', 'putrariyandana04@gmail.com'),
			array('RAFAEL DWIKI SEPTIAWAN', 'MAGANG266', 'PEMAGANGAN', 'ALLOY PROD', 'rafaelmbendol911@gmail.com'),
			array('RAHMAD BASUKI', 'MAGANG267', 'PEMAGANGAN', 'ALLOY PROD', 'rahmadsabyan2305@gmail.com'),
			array('RENDY YOGA PRATAMA', 'MAGANG268', 'PEMAGANGAN', 'ALLOY PROD', 'yogaapratama422@gmail.com'),
			array('RIAN CHANDRA KURNIAWAN', 'MAGANG269', 'PEMAGANGAN', 'ALLOY PROD', 'riancandra00@gmail.com'),
			array('RIAN ZANUAR', 'MAGANG270', 'PEMAGANGAN', 'ALLOY PROD', 'rianzanuar@gmail.com'),
			array('RIDWAN ARYA KLANA', 'MAGANG271', 'PEMAGANGAN', 'ALLOY PROD', 'ridwana5135e@gmail.com'),
			array('RIDWAN TRI WIBOWO', 'MAGANG272', 'PEMAGANGAN', 'ALLOY PROD', 'ridwantriwibowo25@gmail.com'),
			array('RIO BETA ADIPRATAMA', 'MAGANG273', 'PEMAGANGAN', 'ALLOY PROD', 'riobetaa@gmail.com'),
			array('RISKY NUGROHO', 'MAGANG274', 'PEMAGANGAN', 'ALLOY PROD', 'kunyutkuntul@gmail.com'),
			array('RISKY SETIAWAN', 'MAGANG275', 'PEMAGANGAN', 'ALLOY PROD', 'kekrizkek@gmail.com'),
			array('RIYAN RAMADANI', 'MAGANG276', 'PEMAGANGAN', 'ALLOY PROD', 'riyan112233@gmail.com'),
			array('RIZKI DIAN PRATAMA', 'MAGANG277', 'PEMAGANGAN', 'ALLOY PROD', 'riskidian0101@gmail.com'),
			array('RIZKI DWI SAPUTRO', 'MAGANG278', 'PEMAGANGAN', 'ALLOY PROD', 'Rizkidwisaputro2003@gmail.com'),
			array('SAHID TRIYULIANTO', 'MAGANG279', 'PEMAGANGAN', 'ALLOY PROD', 'sahidtriyulianto@gmail.com'),
			array('SAKA DWI ARDANA', 'MAGANG280', 'PEMAGANGAN', 'ALLOY PROD', 'sakahardana@gmail.com'),
			array('SAKTI DWI PRAKOSO', 'MAGANG281', 'PEMAGANGAN', 'ALLOY PROD', 'prakosodwisakti@gmail.com'),
			array('SANDI SAPUTRA', 'MAGANG282', 'PEMAGANGAN', 'ALLOY PROD', 'sandisaputra0578@gmail.com'),
			array('SENO DWI HARYO SAPUTRO', 'MAGANG283', 'PEMAGANGAN', 'ALLOY PROD', 'senosaputro288@gmail.com'),
			array('SEPTIAN ADITYA CHRISWANTO', 'MAGANG284', 'PEMAGANGAN', 'ALLOY PROD', 'adityachriswanto69@gmail.com'),
			array('SINGGIH BAYUSETYO', 'MAGANG285', 'PEMAGANGAN', 'ALLOY PROD', 'singgihbayu421@gmail.com'),
			array('SONI SETIAWAN', 'MAGANG286', 'PEMAGANGAN', 'ALLOY PROD', 'sonset792@gmail.com'),
			array('SULISTIANTO', 'MAGANG287', 'PEMAGANGAN', 'ALLOY PROD', 'sulissulistyanto02@gmail.com'),
			array('TAKARA FITRA ANANDAR', 'MAGANG288', 'PEMAGANGAN', 'ALLOY PROD', 'gaminglucifer252@gmail.com'),
			array('THIMOTIUS BRIANTIKA PERMANA', 'MAGANG289', 'PEMAGANGAN', 'ALLOY PROD', 'briantikapermana01@gmail.com'),
			array('TOPAN SETIYAWAN', 'MAGANG290', 'PEMAGANGAN', 'ALLOY PROD', 'topansetiyawan58@gmail.com'),
			array('TRIMARGONO', 'MAGANG291', 'PEMAGANGAN', 'ALLOY PROD', 'trimargonotri20@gmail.com'),
			array('TYO REFAQI', 'MAGANG292', 'PEMAGANGAN', 'ALLOY PROD', 'tyorefaqi01@gmail.com'),
			array('VICTOR ARDHI HIDAYAT', 'MAGANG293', 'PEMAGANGAN', 'ALLOY PROD', 'victorardhi5@gmail.com'),
			array('WAHID SUHADHA', 'MAGANG294', 'PEMAGANGAN', 'ALLOY PROD', 'wahidsuhadha@gmail.com'),
			array('WAHYU PRIYADI', 'MAGANG295', 'PEMAGANGAN', 'ALLOY PROD', 'priyadiwahyu324@gmail.com'),
			array('WAHYU SAPUTRA', 'MAGANG296', 'PEMAGANGAN', 'ALLOY PROD', 'wahyusaputra.or17@gmail.com'),
			array('WILIBRORDUS GANGSAR KURNIANTA', 'MAGANG297', 'PEMAGANGAN', 'ALLOY PROD', 'wilibrods639@gmail.com'),
			array('WILLYAN MAHENDRA WARDAYA', 'MAGANG298', 'PEMAGANGAN', 'ALLOY PROD', 'willyanwardaya@gmail.com'),
			array('YOGI ADI PRASTIKA', 'MAGANG299', 'PEMAGANGAN', 'ALLOY PROD', 'yhogiadhi@gmail.com'),
			array('YUDHA KURNIA NUGRAHA', 'MAGANG300', 'PEMAGANGAN', 'ALLOY PROD', 'yudhakurnia2818@gmail.com'),
			array('YUDHAWAN AJI PRATAMA WIJAYA', 'MAGANG301', 'PEMAGANGAN', 'ALLOY PROD', 'yudhawanaji24@gmail.com'),
			array('YUDHIANTA', 'MAGANG302', 'PEMAGANGAN', 'ALLOY PROD', 'yudhinta1999@gmail.com'),
			array('YULIANO AMIEN SUSILO', 'MAGANG303', 'PEMAGANGAN', 'ALLOY PROD', 'yamiens07@gmail.com'),
			array('YUNUS REGAR ARDIANSYAH', 'MAGANG304', 'PEMAGANGAN', 'ALLOY PROD', 'Yunusregar713@gmail.com'),
			array('TEGAR GIGIH PERKASA', 'MAGANG305', 'PEMAGANGAN', 'ALLOY PROD', 'tegargigih07@gmail.com'),
			array('CHORI EFENDI', 'MAGANG306', 'PEMAGANGAN', 'ALLOY PROD', 'choriefendi@gmail.com'),
			array('TEGARRA SANKAR PRIHADI KRISNANDIYANTO', 'MAGANG307', 'PEMAGANGAN', 'ALLOY PROD', 'tegarrasankar@gmail.com'),
			array('AFIF FAJRI DZAKWANNUDIN', 'MAGANG308', 'PEMAGANGAN', 'ALLOY PROD', 'fajriafif28@gmail.com'),
			array('DICKY SETIAWAN', 'MAGANG309', 'PEMAGANGAN', 'ALLOY PROD', 'bangdic123@gmail.com')
		);

		for ($i = 0; $i < count($data); $i++) {
			print_r($data[$i]);
			echo "<br>";

			$arInsert 	= array(
				'username'		=> $data[$i][1],
				'password'		=> md5('pakogroup'),
				'display_name'	=> $data[$i][0],
				'role'			=> 4,
				'npk'			=> $data[$i][1],
				'dept'			=> 923,
				'div'			=> 6,
				'avatar'		=> 'avatar/default.png',
				'email'			=> $data[$i][4],
				'create_date'	=> date('Y-m-d H:i:s'),
				'allow_preform'	=> 'Y',
			);

			$result = $this->admin_model->insertdata($arInsert, 'users');
		}

		$this->alihdata();
	}

	public function set_trainer()
	{
		$data['messageText'] = "";
		$data['messageIcon'] = "";

		$param 	= $this->input->post('txt_dept');
		$dept	= $this->db->query("SELECT * FROM master_dept WHERE id = '$param' ")->row();

		$data_upd = array('is_trainer'	=> !empty($_POST['is_trainer']) ? 'Y' : 'N');
		$data_emp = array(
			'plant'			=> $this->input->post('txt_plant'),
			'id_dept'		=> $param,
			'id_dept'		=> $dept->id_dept,
			'dept_old'		=> $dept->desc_dept,
			'dept'			=> $dept->desc_dept,
			'head_dept'		=> $this->input->post('txt_kdept'),
			'kdiv'			=> $this->input->post('txt_kdiv'),
			'dic'			=> $this->input->post('txt_dic'),
		);

		$cond_where = array('npk'	=> $_POST['npk']);
		$result	=	$this->admin_model->updatedata($cond_where, $data_upd, 'users');
		$result	.=	$this->admin_model->updatedata($cond_where, $data_emp, 'master_employee');

		if ($result) {
			$data['messageText'] = "Status users telah di rubah";
			$data['messageIcon'] = "success";
			$this->session->set_flashdata('success', 'Status users telah di rubah');
		}
		redirect('admin/trainee', $data);
	}

	// AREA UPDATE DATA------------------------------------------------------------------------------------
	public function update_assignment()
	{
		$data['messageText'] = "";
		$data['messageIcon'] = "";
		$ar_id		= array('id_ass'	=> $this->input->post('txt_id'));
		$ar_insert 	= array(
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
		$result 	= $this->admin_model->updatedata($ar_id, $ar_insert, 'assignment');
		if ($result) {
			$data['messageText'] = "Data berhasil di tambahkan";
			$data['messageIcon'] = "success";
			$this->session->set_flashdata('success', 'Data berhasil di tambahkan');
		} else {
			$data['messageText'] = "Gagal menyimpan data";
			$data['messageIcon'] = "error";
			$this->session->set_flashdata('error', 'Gagal menyimpan data');
		}
		// parameter halaman sebelumnya
		$dept  = $this->input->post('txt_dept');
		$skill  = $this->input->post('txt_skill');
		$topic  = $this->input->post('txt_topic');
		redirect('admin/bank_assignment_input?txt_dept=' . $dept . '&txt_skill=' . $skill . '&txt_topic=' . $topic . '', $data);
	}
	// AREA DELETE DATA------------------------------------------------------------------------------------
	public function delete_assignment()
	{
		$data['messageText'] = "";
		$data['messageIcon'] = "";
		$id 	= array('id_ass' 	=> $this->input->post('txt_id'));
		$result = $this->admin_model->deletedata($id, 'assignment');
		if ($result) {
			$data['messageText'] = "Data berhasil di hapus";
			$data['messageIcon'] = "success";
			$this->session->set_flashdata('success', 'Data berhasil di hapus');
		} else {
			$data['messageText'] = "Data gagal di hapus";
			$data['messageIcon'] = "error";
			$this->session->set_flashdata('error', 'Data gagal di hapus');
		}
		$dept  = $this->input->post('txt_dept');
		$skill  = $this->input->post('txt_skill');
		$topic  = $this->input->post('txt_topic');
		redirect('admin/bank_assignment_input?txt_dept=' . $dept . '&txt_skill=' . $skill . '&txt_topic=' . $topic . '', $data);
	}





	// ADD Ali
	public function detail_progress()
	{
		$catname = isset($_GET['cat']) ? $_GET['cat'] : '';
		$data['page_title']	= 'PAKO PINTAR';
		$data['menu_name']	= 'report';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['enroll']	=	$this->admin_model->get_enroll_by_plant($catname);
		$this->load->view('admin/progress_detail_plant', $data);
	}

	public function detail_progress_by_dept_plant()
	{
		$catname 	= isset($_GET['cat']) ? $_GET['cat'] : '';
		$plant 		= isset($_GET['plant']) ? $_GET['plant'] : '';
		$dept 		= isset($_GET['dept']) ? $_GET['dept'] : '';
		$progress 	= isset($_GET['progress']) ? $_GET['progress'] : '';


		$data['page_title']					= 'PAKO PINTAR';
		$data['menu_name']					= 'report';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['enroll']						=	$this->admin_model->get_enroll_by_plant_dept($catname, $plant);
		$data['progress_mp_dept']			= $this->admin_model->get_mp_dept_enroll_progress($catname, $plant, $dept);
		$data['class_name']					= $catname;
		$data['plant']						= $plant;
		$data['dept']						= $dept;
		$data['progress']					= $progress;



		$this->load->view('admin/progress_detail_plant_dept', $data);
	}

	public function report_feedback()
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'report';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['list_kelas']		= $this->admin_model->get_data_kelas();
		$data['list_dept']		= $this->db->query("SELECT * FROM master_dept where id <> 1")->result_array();
		$data['list_plant']		= $this->db->query("SELECT * FROM master_plant")->result_array();
		$data['list_class']		= $this->db->query("SELECT * FROM learning_class")->result_array();
		// $tmpstart 				= $data['start_date']; 
		// $tmpend					= $data['finish_date'];

		// $test_nganu = $this->db->query("SELECT a.* FROM feed_back a WHERE a.feedback_category = 'MEDIA'")->result_array();
		// for ($i=0; $i < count($test_nganu); $i++) {

		// 	$avg[$i] = ($test_nganu[$i]['q1']+$test_nganu[$i]['q2']+$test_nganu[$i]['q3'])/3;
		// 	$array[$i] = array(
		// 		'count_score' => $avg[$i]
		// 	);
		// 	print_r($array);
		// 	$this->db->where('id', $test_nganu[$i]['id']);
		// 	$this->db->update('feed_back', $array[$i]);
		// }

		if (!empty($_GET)) {
			$qwhere = "";
			if (!empty($_GET['opt_kelas'])) {
				$qwhere .= " AND fb.class_id = '" . $_GET['opt_kelas'] . "' ";
			}

			if (!empty($_GET['opt_category']) && $_GET['opt_category'] != 'ALL') {
				$qwhere .= " AND fb.feedback_category = '" . $_GET['opt_category'] . "' ";
			}

			$data['list_feedback'] = $this->db->query("
				SELECT
					fb.class_id,
					lc.class_name,
					lc.class_category,
					fb.feedback_category,
					fb.npk,
					me.nama,
					fb.suggestion_1,
					FORMAT(fb.count_score,1)count_score
				FROM feed_back fb
				LEFT JOIN master_employee me ON fb.npk = me.npk
				LEFT JOIN learning_class lc ON fb.class_id = lc.id
				WHERE 1=1 
				$qwhere
			")->result_array();
		}

		$this->load->view('admin/report_feedback', $data);
	}


	public function export_pdf($id)
	{
		$array_month = array('', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
		// $data['month'] = $array_month[intval($month)];
		// $data['year'] = $year;

		$datanya = $this->admin_model->export_data($id);

		$data['data'] = $datanya;
		$peserta = '';

		if ($datanya[0]['kode_request'] != null || $datanya[0]['kode_request'] != '') {
			$peserta_temp = $this->admin_model->export_data_peserta($datanya[0]['kode_request']);

			for ($i = 0; $i < count($peserta_temp); $i++) {
				$peserta .= ($i + 1) . ". " . $peserta_temp[$i]['nama'] . " - " . $peserta_temp[$i]['npk'] . "<br>";
			}
		}

		$data['peserta'] = $peserta;

		$this->load->view('admin/export_pdf2', $data);
	}

	public function export_pdf_laporan_training_act($id_trx)
	{
		$array_month = array('', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');

		$data_header = $this->db->query("SELECT * FROM tna_report WHERE id = $id_trx")->result_array();
		$data['data_employee'] = $this->db->query("SELECT * FROM tna_report_employee WHERE kode_transaksi = '" . $data_header[0]['kode_transaksi'] . "'")->result_array();
		$data['data_dok'] = $this->db->query("SELECT * FROM tna_report_dokumentasi WHERE kode_transaksi = '" . $data_header[0]['kode_transaksi'] . "'")->result_array();

		$data['data_header'] = $data_header;

		$this->load->view('admin/export_pdf23', $data);
	}

	public function export_pdf_laporan_training_act_exp($id_trx = null)
	{
		$array_month = array('', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');

		$query_header = "SELECT * FROM tna_report where id = $id_trx";
		$data_header = $this->db->query($query_header)->result_array();

		$query_emp = "SELECT * FROM tna_report_employee where kode_transaksi = '" . $data_header[0]['kode_transaksi'] . "'";
		$data_employee = $this->db->query($query_emp)->result_array();

		$query_dok = "SELECT * FROM tna_report_dokumentasi where kode_transaksi = '" . $data_header[0]['kode_transaksi'] . "'";
		$data_dok = $this->db->query($query_dok)->result_array();

		$data['data_header']  = $data_header;
		$data['data_employee']  = $data_employee;
		$data['data_dok']  = $data_dok;
		$parts = str_split($data_employee[0]['dept'], 50);

		$this->load->view('admin/export_pdf233', $data);
	}

	public function export_pdf_idp($id)
	{
		$array_month = array('', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');

		$datanya = $this->admin_model->export_data($id);

		$data['data'] = $datanya;

		if ($datanya[0]['kode_request'] != null || $datanya[0]['kode_request'] != '') {
			$peserta_temp = $this->admin_model->export_data_peserta($datanya[0]['kode_request']);

			for ($i = 0; $i < count($peserta_temp); $i++) {
				$peserta .= ($i + 1) . ". " . $peserta_temp[$i]['nama'] . " - " . $peserta_temp[$i]['npk'] . "<br>";
			}
		}

		$data['peserta'] = $peserta;

		$this->load->view('admin/export_pdf_idp1', $data);
	}


	public function tna_request()
	{
		$data['page_title']					= 'PAKO PINTAR';
		$data['menu_name']					= 'training_request';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['request_tna']				= $this->admin_model->get_apv_tna_hrd_step1();
		$this->load->view('admin/tna_request1', $data);
	}


	public function setting_request_time()
	{
		$data['page_title']					= 'PAKO PINTAR';
		$data['menu_name']					= 'training_request';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['status'] = $this->db->query("SELECT status FROM setting_cut_off_training")->row()->status;

		$this->load->view('admin/setting_time', $data);
	}

	public function change_status_($status)
	{
		$this->db->where('id', 1);
		$this->db->update('setting_cut_off_training', array('status' => $status, 'last_update' => date('Y-m-d H:i:s')));

		redirect('admin/setting_request_time');
	}

	public function tna_request_update($kode_request)
	{
		$this->data['page_title']					= 'PAKO PINTAR';
		$this->data['menu_name']					= 'training_request';
		$this->data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$this->data['request_tna']				= $this->app_model->get_list_tna_by_member1($this->data['sess_userdata_pakopintar']['npk']);

		$param2 = "";
		$param = "";

		$this->data['data_update'] = $this->app_model->get_detail_tna1($kode_request);

		if ($param2 == 1) {
			$develop = 'TRAINING';
		} elseif ($param2 == 2) {
			$develop = 'REFRESHMENT';
		} elseif ($param2 == 3) {
			$develop = 'PROJECT';
		} elseif ($param2 == 4) {
			$develop = 'MENTORING';
		} elseif ($param2 == 5) {
			$develop = 'BENCHMARK';
		} else {
			$develop = '';
		}

		$this->data['param'] 		= $param;
		$this->data['param2'] 	= $param2;
		$this->data['training'] = $develop;
		// $this->data['employee']	= $this->app_model->get_data_emp($param);

		if (!empty($_POST)) {

			$desc_class = null; // tambahkan default nilai agar tidak undefined

			$_cat = $this->input->post('txt_categoryclass');
			if ($_cat == 1) {
				$desc_class = 'BASIC MENTALITY';
			} elseif ($_cat == 2) {
				$desc_class = 'LEADERSHIP';
			} elseif ($_cat == 3) {
				$desc_class = 'TECHNICAL SKILL';
			}

			$npk_temp = explode(",", $this->input->post('txt_npk1'));
			$data_employee = array();

			$kode_request1 = $this->db->query("select a.kode_request from tna_request a where a.id = " . $kode_request)->row()->kode_request;

			if (count($npk_temp) == 1) {
				$data_employee[0][0] = $this->input->post('txt_npk1');
				$data_employee[0][1] = $this->db->query("select a.nama from master_employee a where a.npk = '" . $this->input->post('txt_npk1') . "'")->row()->nama;
			} else {
				for ($i = 0; $i < count($npk_temp); $i++) {
					$data_employee[$i][0] = $npk_temp[$i];
					$data_employee[$i][1] = $this->db->query("select a.nama from master_employee a where a.npk = '" . $npk_temp[$i] . "'")->row()->nama;
				}
			}

			$penyelenggara = $this->input->post('txt_penyelenggara');
			$trainer = $this->input->post('txt_trainer');
			$biaya = $this->input->post('txt_biaya');

			$datanya = array(
				'class_tipe'			=> $this->input->post('classtipe'),
				'class_category'		=> $desc_class,
				'type_process'			=> $this->input->post('txt_process'),
				'class_name'			=> $this->input->post('txt_classname'),
				'other_class'			=> $this->input->post('otherclass'),
				'start_date'			=> date('Y-m-d', strtotime($this->input->post('start_date'))),
				'end_date'				=> date('Y-m-d', strtotime($this->input->post('end_date'))),
				'latar_belakang'		=> $this->input->post('txt_latar_belakang'),
				'lokasi'				=> $this->input->post('txt_lokasi'),
				'tujuan'				=> $this->input->post('txt_tujuan_pelatihan'),
				'materi'				=> $this->input->post('txt_materi'),
				'penyelenggara'			=> $this->input->post('txt_penyelenggara'),
				'trainer'				=> $this->input->post('txt_trainer'),
				'biaya'					=> $this->input->post('txt_biaya'),
				'npk'					=> $data_employee[0][0],
				'nama'					=> $data_employee[0][1]
			);

			$where = array('id' => $kode_request);

			$result = $this->app_model->update_data($where, $datanya, 'tna_request');

			// $querynya = "
			// 	UPDATE tna_request
			// 	SET
			// 		penyelenggara 		= '$penyelenggara',
			// 		trainer 			= '$trainer',
			// 		biaya 				= '$biaya',
			// 		class_tipe			= $this->input->post('classtipe'),
			// 		class_category		= $desc_class,
			// 		type_process		= $this->input->post('txt_process'),
			// 		class_name			= $this->input->post('txt_classname'),
			// 		other_class			= $this->input->post('otherclass'),
			// 		start_date			= date('Y-m-d',strtotime($this->input->post('start_date'))),
			// 		end_date			= date('Y-m-d',strtotime($this->input->post('end_date'))),
			// 		latar_belakang		= $this->input->post('txt_latar_belakang'),
			// 		lokasi				= $this->input->post('txt_lokasi'),
			// 		tujuan				= $this->input->post('txt_tujuan_pelatihan'),
			// 		materi				= $this->input->post('txt_materi'),
			// 		npk					= $data_employee[0][0],
			// 		nama				= $data_employee[0][1]
			// 	where id = '$kode_request'
			// ";

			// $this->db->query($querynya);

			$querynya = "
				DELETE FROM tna_request_employee where kode_request = '$kode_request1'
			";

			$this->db->query($querynya);

			for ($i = 0; $i < count($data_employee); $i++) {
				$datanya = array(
					'kode_request'	=> $kode_request1,
					'npk'			=> $data_employee[$i][0],
					'nama'			=> $data_employee[$i][1],
					'status'		=> 0
				);
				$result = $this->app_model->input_data($datanya, 'tna_request_employee');
			}

			redirect('admin/tna_request');
		}

		$this->load->view('admin/tna_request_update', $this->data);
	}

	public function tna_act_report_add($kode_request)
	{
		$this->data['page_title']				= 'PAKO PINTAR';
		$this->data['menu_name']					= 'report';
		$this->data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$this->data['request_tna']				= $this->app_model->get_list_tna_by_member1($this->data['sess_userdata_pakopintar']['npk']);
		$this->data['data_update'] 				= $this->app_model->get_detail_tna1($kode_request);

		$this->data['kode_request'] = $kode_request;

		$this->load->view('admin/tna_act_report_add', $this->data);
	}

	public function tna_act_report_edit($kode_request)
	{
		$this->data['page_title']				    = 'PAKO PINTAR';
		$this->data['menu_name']					= 'training_request';
		$this->data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$this->data['request_tna']				= $this->app_model->get_list_tna_by_member1($this->data['sess_userdata_pakopintar']['npk']);

		$this->data['data_update'] 	= $this->app_model->get_detail_tna_report($kode_request);
		$this->data['kode_request'] 	= $kode_request;

		$this->data['employee'] = $this->db->query("SELECT b.*
													FROM tna_report a
													LEFT JOIN tna_report_employee b ON b.kode_transaksi = a.kode_transaksi
													WHERE a.id = $kode_request
											")->result_array();
		$this->data['attachment'] = $this->db->query("SELECT b.*
													FROM tna_report a
													LEFT JOIN tna_report_dokumentasi b ON b.kode_transaksi = a.kode_transaksi
													WHERE a.id = $kode_request
											")->result_array();

		$this->load->view('admin/tna_act_report_edit_m', $this->data);
	}

	public function list_employee_ajax($npk = null)
	{
		echo json_encode($this->app_model->getlistemp($npk));
	}

	public function tna_act_report_add_m()
	{
		$this->data['page_title']				= 'PAKO PINTAR';
		$this->data['menu_name']					= 'training_request';
		$this->data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$this->data['request_tna']				= $this->app_model->get_list_tna_by_member1($this->data['sess_userdata_pakopintar']['npk']);

		$this->load->view('admin/tna_act_report_add_m', $this->data);
	}

	public function tna_act_report_add_act()
	{
		$id = $_POST['idtrx'];
		$createby = $_POST['createby'];
		$nama_training = $_POST['nama_training'];
		$lokasi = $_POST['lokasi'];
		$tgltraining = $_POST['tgltraining'];
		$trainer = $_POST['trainer'];
		$durasi_training = $_POST['durasi_training'];
		$pemahaman_peserta = $_POST['pemahaman_peserta'];
		$catatan = $_POST['catatan'];
		$counter_npk = $_POST['counter_npk'];

		$querynya = "select * from tna_report where kode_request = (select kode_request from tna_request where id = '$id')"; {
			$query_kode_trx = "SELECT 
						CONCAT('RPT',DATE_FORMAT(NOW(),'%y'),DATE_FORMAT(NOW(),'%m'),DATE_FORMAT(NOW(),'%d'), LPAD((COUNT(*)+1),5,'0')) kode_transaksi,ifnull((SELECT kode_request FROM tna_request WHERE id = $id),'-') kode_request
						FROM tna_report
						WHERE YEAR(creation_date) = YEAR(NOW())
						AND MONTH(creation_date) = MONTH(NOW())";
			$run_kode_trx = $this->db->query($query_kode_trx)->row();

			$kode_trx = $run_kode_trx->kode_transaksi;

			$config['upload_path'] 		= './uploads/report_attachment';
			$config['allowed_types'] 	= 'gif|jpg|png|jpeg|pdf|xls|xslx|doc|docx';
			$config['file_name']		= $_FILES['lampiran']['name'];
			$config['overwrite']		= true;
			// $config['width']			= 300;
			$config['encrypt_name']		= true;
			$this->load->library('upload', $config);
			$this->upload->initialize($config);

			$nama_file = "";
			if (!empty($_FILES['lampiran']) & $_FILES['lampiran']['name'] != '') {
				if ($this->upload->do_upload('lampiran')) {
					$data_img  = array('image_metadata' => $this->upload->data());
					$nama_file =  $data_img['image_metadata']['file_name'];
				}
			}

			$query_in = "
        		INSERT INTO tna_report
				(kode_transaksi, kode_request,create_by,nama_training,lokasi,tgl_training,instruktur,durasi_training,
				tingkat_pemahaman,catatan,STATUS,lampiran)
				VALUES
				('$run_kode_trx->kode_transaksi','$run_kode_trx->kode_request','$createby','$nama_training','$lokasi','$tgltraining','$trainer','$durasi_training','$pemahaman_peserta','$catatan',1,'$nama_file')
        	";
			$this->db->query($query_in);

			for ($i = 1; $i <= $counter_npk; $i++) {
				$query_in_emp = "
        			INSERT INTO tna_report_employee
					(kode_transaksi,npk,nama,dept,nilai_pretest,nilai_posttest,level_skill,keterangan,STATUS)
					values
					('$run_kode_trx->kode_transaksi','" . $_POST['npk' . ($i - 1)] . "','" . $_POST['nama' . ($i - 1)] . "','" . $_POST['dept' . ($i - 1)] . "','" . $_POST['pretest' . ($i - 1)] . "','" . $_POST['posttest' . ($i - 1)] . "','" . $_POST['levelskill' . ($i - 1)] . "','" . $_POST['ket' . ($i - 1)] . "',1);
        		";
				$this->db->query($query_in_emp);
			}


			for ($i = 1; $i <= 6; $i++) {
				$config['upload_path'] 		= './uploads/report_attachment';
				$config['allowed_types'] 	= 'gif|jpg|png|jpeg';
				$config['file_name']		= $_FILES['dok' . $i]['name'];
				$config['overwrite']		= true;
				// $config['width']			= 300;
				$config['encrypt_name']		= true;

				$this->load->library('upload', $config);
				$this->upload->initialize($config);

				$nama_file = "";
				if (!empty($_FILES['dok' . $i]) & $_FILES['dok1']['name'] != '') {
					if ($this->upload->do_upload('dok' . $i)) {
						$data_img = array('image_metadata' => $this->upload->data());
						$nama_file =  $data_img['image_metadata']['file_name'];
						$query_dok = "
				        	INSERT INTO tna_report_dokumentasi
							(kode_transaksi, FILE,STATUS)
							values
							('$kode_trx','$nama_file',1)
				        ";

						$this->db->query($query_dok);
					}
				}
			}

			// $insert_data = array(
			// 	'kode_trx' => "hrd",
			// 	'send_date' => date("Y-m-d H:i:s"),
			// 	'jenis_trx' => 'RPT',
			// 	'send_date' => date("Y_m-d H:i:s"),
			// 	'recipient_name' => 'SEPTHRI SIRINGORINGO',
			// 	'recipient_email' => 'septhri.ringo@pakoakuina.com	',
			// 	'att1' => $run_kode_trx->kode_transaksi,
			// 	'att2' => $nama_training
			// );
			// $result = $this->app_model->input_data($insert_data, 'email_notification');

			$notif_msg 			= '<b>' . explode(" ", 'Admin HRD')[0] . '</b> Telah Meminta Persetujuan Laporan Training ' .  $nama_training;
			$target_link 		= base_url('app/tna_act_report_app');
			$this->db->query("
				INSERT INTO notifications (notif_bg,notif_icon,notif_img,user_id,message,target_link)
				VALUES(
					'primary',
					'fas fa-address-card',
					'',
					'10',
					'$notif_msg',
					'$target_link'
				)(
			");

			echo "success";
			// MAKE NOTIFICATION
		}
	}

	public function tna_act_report_add_act_m()
	{
		$id = $_POST['idtrx'];
		$createby = $_POST['createby'];
		$nama_training = $_POST['nama_training'];
		$lokasi = $_POST['lokasi'];
		$tgltraining = $_POST['tgltraining'];
		$trainer = $_POST['trainer'];
		$durasi_training = $_POST['durasi_training'];
		$pemahaman_peserta = $_POST['pemahaman_peserta'];
		$catatan = $_POST['catatan'];
		$counter_npk = $_POST['counter_npk'];

		$querynya = "select * from tna_report where kode_request = (select kode_request from tna_request where id = '$id')";
		// if(count($this->db->query($querynya)->result_array())){
		// 	echo "error";
		// }else
		// {
		$query_kode_trx = "SELECT 
						CONCAT('RPT',DATE_FORMAT(NOW(),'%y'),DATE_FORMAT(NOW(),'%m'),DATE_FORMAT(NOW(),'%d'), LPAD((COUNT(*)+1),5,'0')) kode_transaksi,ifnull((SELECT kode_request FROM tna_request WHERE id = $id),'-') kode_request
						FROM tna_report
						WHERE YEAR(creation_date) = YEAR(NOW())
						AND MONTH(creation_date) = MONTH(NOW())";
		$run_kode_trx = $this->db->query($query_kode_trx)->row();

		$kode_trx = $run_kode_trx->kode_transaksi;

		$config['upload_path'] 		= './uploads/report_attachment';
		$config['allowed_types'] 	= 'gif|jpg|png|jpeg|pdf|xls|xslx|doc|docx';
		$config['file_name']		= $_FILES['lampiran']['name'];
		$config['overwrite']		= true;
		// $config['width']			= 300;
		$config['encrypt_name']		= true;

		$this->load->library('upload', $config);
		$this->upload->initialize($config);

		$nama_file = "";
		if (!empty($_FILES['lampiran']) & $_FILES['lampiran']['name'] != '') {
			if ($this->upload->do_upload('lampiran')) {
				$data_img = array('image_metadata' => $this->upload->data());
				//filename
				$nama_file =  $data_img['image_metadata']['file_name'];
			}
		}

		$query_in = "
        		INSERT INTO tna_report
				(kode_transaksi, kode_request,create_by,nama_training,lokasi,tgl_training,instruktur,durasi_training,
				tingkat_pemahaman,catatan,STATUS,lampiran)
				VALUES
				('$run_kode_trx->kode_transaksi','$run_kode_trx->kode_request','$createby','$nama_training','$lokasi','$tgltraining','$trainer','$durasi_training','$pemahaman_peserta','$catatan',1,'$nama_file')
        	";
		$this->db->query($query_in);

		for ($i = 1; $i <= $counter_npk; $i++) {
			$query_in_emp = "
        			INSERT INTO tna_report_employee
					(kode_transaksi,npk,nama,dept,nilai_pretest,nilai_posttest,level_skill,keterangan,STATUS)
					values
					('$run_kode_trx->kode_transaksi','" . $_POST['npk' . $i] . "','" . $_POST['nama' . $i] . "','" . $_POST['dept' . $i] . "','" . $_POST['pretest' . $i] . "','" . $_POST['posttest' . $i] . "','" . $_POST['levelskill' . $i] . "','" . $_POST['ket' . $i] . "',1);
        		";
			$this->db->query($query_in_emp);
		}

		for ($i = 1; $i <= 6; $i++) {
			//upload image
			$config['upload_path'] 		= './uploads/report_attachment';
			$config['allowed_types'] 	= 'gif|jpg|png|jpeg';
			$config['file_name']		= $_FILES['dok' . $i]['name'];
			$config['overwrite']		= true;
			// $config['width']			= 300;
			$config['encrypt_name']		= true;

			$this->load->library('upload', $config);
			$this->upload->initialize($config);


			$nama_file = "";
			if (!empty($_FILES['dok' . $i]) & $_FILES['dok1']['name'] != '') {
				if ($this->upload->do_upload('dok' . $i)) {
					$data_img = array('image_metadata' => $this->upload->data());
					//filename
					$nama_file =  $data_img['image_metadata']['file_name'];
					$query_dok = "
				        	INSERT INTO tna_report_dokumentasi
							(kode_transaksi, FILE,STATUS)
							values
							('$kode_trx','$nama_file',1)
				        ";

					$this->db->query($query_dok);
				}
			}
		}

		// $insert_data = array(
		// 	'kode_trx' => "hrd",
		// 	'send_date' => date("Y-m-d H:i:s"),
		// 	'jenis_trx' => 'RPT',
		// 	'send_date' => date("Y_m-d H:i:s"),
		// 	'recipient_name' => 'SEPTHRI SIRINGORINGO',
		// 	'recipient_email' => 'septhri.ringo@pakoakuina.com	',
		// 	'att1' => $run_kode_trx->kode_transaksi,
		// 	'att2' => $nama_training
		// );
		// $result = $this->app_model->input_data($insert_data, 'email_notification');

		$notif_msg 			= '<b>' . explode(" ", 'Admin HRD')[0] . '</b> Telah Meminta Persetujuan Laporan Training ' .  $nama_training;
		$target_link 			= base_url('app/tna_act_report_app');

		$this->db->query("
				INSERT INTO notifications (notif_bg,notif_icon,notif_img,user_id,message,target_link)
				VALUES(
					'primary',
					'fas fa-address-card',
					'',
					'10',
					'$notif_msg',
					'$target_link'
				)
			");

		echo "success";
		// }
	}

	public function tna_act_report_edit_act_m()
	{
		$id 				= $_POST['id'];
		$createby 		= $_POST['createby'];
		$nama_training 	= $_POST['nama_training'];
		$lokasi 			= $_POST['lokasi'];
		$tgltraining 		= $_POST['tgltraining'];
		$trainer 			= $_POST['trainer'];
		$durasi_training 	= $_POST['durasi_training'];
		$pemahaman_peserta 	= $_POST['pemahaman_peserta'];
		$catatan 			= $_POST['catatan'];
		$counter_npk 		= $_POST['counter_npk'];
		// $lampir 		= $_POST['lampiran'];

		$kode_trx = $this->db->query("SELECT kode_transaksi,kode_request,lampiran FROM tna_report WHERE id = $id")->row()->kode_transaksi;

		$config['upload_path'] 		= './uploads/report_attachment';
		$config['allowed_types'] 	= 'gif|jpg|png|jpeg|pdf|xls|xslx|doc|docx';
		$config['file_name']		= $_FILES['lampiran']['name'];
		$config['overwrite']		= true;
		$config['encrypt_name']		= true;
		$this->load->library('upload', $config);
		$this->upload->initialize($config);

		$nama_file = "";
		if (!empty($_FILES['lampiran']) & $_FILES['lampiran']['name'] != '') {
			if ($this->upload->do_upload('lampiran')) {
				$data_img = array('image_metadata' => $this->upload->data());
				$nama_file =  $data_img['image_metadata']['file_name'];

				$data_update = array(
					'create_by' 	=> $createby,
					'nama_training'	=> $nama_training,
					'lokasi'		=> $lokasi,
					'tgl_training'	=> $tgltraining,
					'instruktur'	=> $trainer,
					'durasi_training'	=> $durasi_training,
					'tingkat_pemahaman'	=> $pemahaman_peserta,
					'catatan'		=> $catatan,
					'lampiran'		=> $nama_file
				);
				$this->db->where('id', $id);
				$this->db->update('tna_report', $data_update);
			}
		} else {
			$data_update = array(
				'create_by' 	=> $createby,
				'nama_training'	=> $nama_training,
				'lokasi'		=> $lokasi,
				'tgl_training'	=> $tgltraining,
				'instruktur'	=> $trainer,
				'durasi_training'	=> $durasi_training,
				'tingkat_pemahaman'	=> $pemahaman_peserta,
				'catatan'		=> $catatan
			);
			$this->db->where('id', $id);
			$this->db->update('tna_report', $data_update);
		}

		// UPDATE EMPLOYEE
		$this->db->query("DELETE FROM tna_report_employee WHERE kode_transaksi = '$kode_trx' ");
		for ($i = 0; $i < count($_POST['npk']); $i++) {
			$data_insert = array(
				'kode_transaksi'	=> $kode_trx,
				'npk'				=> $_POST['npk'][$i],
				'nama'				=> $_POST['nama'][$i],
				'dept'				=> $_POST['dept'][$i],
				'nilai_pretest'		=> $_POST['pretest'][$i],
				'nilai_posttest'	=> $_POST['posttest'][$i],
				'level_skill'		=> $_POST['levelskill'][$i],
				'keterangan'		=> $_POST['ket'][$i],
				'status'			=> 1
			);
			$this->db->insert('tna_report_employee', $data_insert);
		}

		// RENEW DOKUMENTASI
		for ($i = 1; $i <= $_POST['counter_dok']; $i++) {
			$config['upload_path'] 		= './uploads/report_attachment';
			$config['allowed_types'] 	= 'gif|jpg|png|jpeg';
			$config['file_name']		= $_FILES['dok' . $i]['name'];
			$config['overwrite']		= true;
			$config['encrypt_name']		= true;
			$this->load->library('upload', $config);
			$this->upload->initialize($config);

			if (!empty($_FILES['dok' . $i]) && $_FILES['dok' . $i]['name'] != '') {

				if ($this->upload->do_upload('dok' . $i)) {
					$data_img = array('image_metadata' => $this->upload->data());
					$file_name =  $data_img['image_metadata']['file_name'];
					$id_dok = $_POST['id_dok' . $i];

					$this->db->query("UPDATE tna_report_dokumentasi a SET a.file = '$file_name' WHERE a.kode_transaksi = '$kode_trx' AND a.id = $id_dok");
				}
			}
		}

		echo "success";
	}

	public function tna_act_report_update()
	{
		// Ambil data dari post
		$counter = $this->input->post('counter_npk');  // jumlah data baris

		for ($i = 0; $i < $counter; $i++) {
			$npk = $this->input->post('npk' . $i);
			$nama = $this->input->post('nama' . $i);
			$dept = $this->input->post('dept' . $i);
			$pretest = $this->input->post('pretest' . $i);
			$posttest = $this->input->post('posttest' . $i);
			$levelskill = $this->input->post('levelskill' . $i);
			$ket = $this->input->post('ket' . $i);

			// Proses simpan/update ke database
			// Contoh:
			$data = [
				'pretest' => $pretest,
				'posttest' => $posttest,
				'levelskill' => $levelskill,
				'keterangan' => $ket,
			];

			// Misal update berdasarkan npk
			$this->db->where('npk', $npk);
			$this->db->update('tna_report_table', $data);
		}

		// Setelah selesai redirect atau kasih pesan
		redirect('admin/tna_act_report');
	}


	public function idp_request()
	{
		$data['page_title']					= 'PAKO PINTAR';
		$data['menu_name']					= 'report';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['request_tna']	= $this->admin_model->get_apv_idp(4);
		$this->load->view('admin/idp_request1', $data);
	}
	public function idp_report()
	{
		$data['page_title']					= 'PAKO PINTAR';
		$data['menu_name']					= 'report';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['request_tna']	= $this->admin_model->get_apv_idp(10);
		$this->load->view('admin/idp_report', $data);
	}

	public function tna_report()
	{
		$data['page_title']					= 'PAKO PINTAR';
		$data['menu_name']					= 'training_request';
		$data['sess_userdata_pakopintar'] 		= $this->session->userdata('sess_userdata_pakopintar');
		$data['request_tna']				= $this->admin_model->get_report_tna_hrd();

		$this->load->view('admin/tna_report', $data);
	}

	public function tna_act_report($id = 'lap')
	{
		$data['page_title']					= 'PAKO PINTAR';
		$data['menu_name']					= 'training_request';
		$data['sess_userdata_pakopintar'] 		= $this->session->userdata('sess_userdata_pakopintar');
		$data['request_tna']				= $this->admin_model->get_report_tna_act($id);
		$data['list_plant']					= $this->db->query("SELECT a.* FROM euclid.masterdata a WHERE a.AREA <> 'PLDA' GROUP BY a.SUBAREA_NAME")->result_array();


		// if ($id == "lap") {
		// 	$data['request_tna']	= $this->admin_model->get_report_tna_act(" and tnar.kode_transaksi is null");
		// } else if ($id == "mon") {
		// 	$data['request_tna']	= $this->admin_model->get_report_tna_act();
		// }
		$data['type']				= $id;

		$this->load->view('admin/tna_act_report', $data);
	}

	public function export_excel()
	{
		$tahun = isset($_GET['opt_tahun']) ? $_GET['opt_tahun'] : date('Y');
		$plant = isset($_GET['opt_plant']) ? $_GET['opt_plant'] : '';
		$dept = isset($_GET['opt_dept']) ? $_GET['opt_dept'] : '';

		// Ambil data dari model
		$data['list_data'] = $this->admin_model->get_resume_training($dept, $tahun, $plant);

		// Kirim variabel $tahun, $plant, dan $dept ke view
		$data['tahun'] = $tahun;
		$data['plant'] = $plant;
		$data['dept'] = $dept;

		// Load view yang berisi template HTML untuk export Excel
		$this->load->view('admin/export_excel_view', $data);
	}


	public function calender0f_tna()
	{
		$data['page_title']					= 'PAKO PINTAR';
		$data['menu_name']					= 'Calender Of Training';
		$data['sess_userdata_pakopintar'] 		= $this->session->userdata('sess_userdata_pakopintar');
		$this->load->view('admin/calendertraining', $data);
	}

	public function tna_monitoring()
	{
		$data['page_title']					= 'PAKO PINTAR';
		$data['menu_name']					= 'training_request';
		$data['sess_userdata_pakopintar'] 		= $this->session->userdata('sess_userdata_pakopintar');
		$data['list_plant']			= $this->admin_model->get_list_plant();
		$data['opt_plant'] 			= !empty($_POST['opt_plant']) ? $_POST['opt_plant'] : '';

		if ($data['opt_plant'] != '') {
			$data['request_tna']	= $this->admin_model->get_tna_monitoring_by_key($data['opt_plant']);
		} else {
			$data['request_tna']	= $this->admin_model->get_tna_monitoring();
		}

		$this->load->view('admin/tna_monitoring', $data);
	}

	public function app_idp($param, $key)
	{
		if ($param == 'apv') {
			$status = 10;
		} else {
			$status = 3;
		}

		$_apv = array('status' => $status);
		$result = $this->app_model->update_data(array('id' => $key), $_apv, 'idp_request');
		if ($result) {
			$data['messageIcon'] = "success";
			$this->session->set_flashdata('success', 'Pengajuan di approve');
		} else {
			$data['messageIcon'] = "error";
			$this->session->set_flashdata('success', 'Pengajuan di reject !');
		}

		redirect('admin/idp_request', $data);
	}

	public function app_tna($param, $key)
	{
		if ($param == 'apv') {
			$status = 10;
			$cekdic2 = $this->db->query("select * from tna_request where id = " . $key)->row();

			if ($cekdic2->type_process == "EKSTERNAL") {
				if (isset($cekdic2->double_approve) && $cekdic2->double_approve == "090002") {
					$status = 10;
				} else {
					$status = 8;
				}
			}
		} else {
			$status = 3;
		}


		$_apv = array('status' => $status);
		$result = $this->app_model->update_data(array('id' => $key), $_apv, 'tna_request');
		if ($result) {
			$data['messageIcon'] = "success";
			$this->session->set_flashdata('success', 'Pengajuan di approve');

			$query_email = "
				SELECT 
					a.id, a.kode_request, 
					a.request_by npk_requester, b.nama requester_name, b.email requester_email,
					dept.npk npk_kdept, dept.nama dept_name, dept.email dept_email,
					c.npk npk_kdiv, c.nama kdiv_name, c.email kdiv_email,
					d.npk npk_dic, d.nama dic_name, d.email dic_email,
					'Septhri' hrd_name, 'septhri.ringo@pakoauina.com' hrd_email,
					'Ericka Hanna' hrd_name1, 'ericka.hanna@pakoauina.com' hrd_email1
				FROM tna_request a
				JOIN master_employee b ON a.request_by = b.npk
				JOIN master_employee dept ON b.head_dept = dept.npk
				JOIN master_employee c ON b.kdiv = c.npk
				JOIN master_employee d ON b.dic = d.npk
				WHERE a.id = $key
			";

			$run = $this->db->query($query_email)->result_array();

			if ($status == 6) {
				$insert_data = array(
					'kode_trx' => $run[0]['kode_request'],
					'jenis_trx' => 'TRN',
					'send_date' => date("Y_m-d H:i:s"),
					'recipient_name' => $run[0]['hrd_name'],
					'recipient_email' => $run[0]['hrd_email'],
					'att1' => $status
				);
				$result = $this->app_model->input_data($insert_data, 'email_notification_sent');
			} else if ($status == 8) {
				$insert_data = array(
					'kode_trx' => $run[0]['kode_request'],
					'jenis_trx' => 'TRN',
					'send_date' => date("Y_m-d H:i:s"),
					'recipient_name' => $run[0]['dic_name'],
					'recipient_email' => $run[0]['dic_email'],
					'att1' => $status
				);
				$result = $this->app_model->input_data($insert_data, 'email_notification_sent');
			} else if ($status == 10) {
				$insert_data = array(
					'kode_trx' => $run[0]['kode_request'],
					'jenis_trx' => 'TRN',
					'send_date' => date("Y_m-d H:i:s"),
					'recipient_name' => $run[0]['requester_name'],
					'recipient_email' => $run[0]['requester_email'],
					'att1' => $status
				);
				$result = $this->app_model->input_data($insert_data, 'email_notification_sent');
				$insert_data = array(
					'kode_trx' => $run[0]['kode_request'],
					'jenis_trx' => 'TRN',
					'send_date' => date("Y_m-d H:i:s"),
					'recipient_name' => $run[0]['hrd_name1'],
					'recipient_email' => $run[0]['hrd_email1'],
					'att1' => $status
				);
				$result = $this->app_model->input_data($insert_data, 'email_notification_sent');
			}
		} else {
			$data['messageIcon'] = "error";
			$this->session->set_flashdata('success', 'Pengajuan di reject !');
		}

		redirect('admin/tna_request', $data);
	}


	public function get_calendar()
	{
		$item = $this->admin_model->get_calendar_tna();
		foreach ($item as $row) {
			$data[] = array(
				'id' 			=> $row['id'],
				'title' 			=> $row['class_name'],
				'start' 			=> $row['start_date'],
				'end' 			=> $row['end_date'],
				'backgroundColor'  	=> '#0984e3',
			);
		}
		echo json_encode($data);
	}

	public function user_trainer()
	{
		$data['page_title']		= 'PAKO PINTAR';
		$data['menu_name']		= 'man_power';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['list_kelas']		= $this->admin_model->get_data_kelas();
		$data['list_dept']		= $this->db->query("SELECT * FROM master_dept")->result_array();
		$data['list_plant']		= $this->db->query("SELECT * FROM master_plant")->result_array();

		$data['all_trainer']	= $this->admin_model->get_all_trainer();
		$data['all_trainee']	= $this->admin_model->get_all_trainee();
		$data['list_kdept']		= $this->admin_model->get_all_kdapet();
		$data['list_kdiv']		= $this->admin_model->get_all_kdiv();
		$data['list_dic']		= $this->admin_model->get_all_dic();

		// var_dump($data['all_trainer']);
		// return false;

		$this->load->view('admin/user_trainer', $data);
	}

	public function kebutuhan_training()
	{
		$data['page_title']					= 'PAKO PINTAR';
		$data['menu_name']					= 'training_request';
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$npk = $this->session->userdata['sess_userdata_pakopintar']['npk'];

		$data['list_approval'] = $this->admin_model->list_approval_form();
		$data['data_form'] = $this->admin_model->list_monitoring_form();
		$data['list_permintaan'] = $this->admin_model->list_permintaan_form();

		$this->load->view('admin/form/kebuhan_training', $data);
	}

	// public function ajax_check_detail()
	// {
	// 	$code = $_POST['code'];

	// 	$data = $this->db->query(
	// 		"SELECT a.id, a.code_txn, a.category, a.judul_training, a.tujuan_training, a.lembaga, FORMAT(a.biaya,0)biaya, DATE_FORMAT(STR_TO_DATE(a.agenda, '%Y-%m'), '%M %Y') agenda,
	// 			(SELECT COUNT(b.npk)
	// 			FROM form_kebutuhan_training_users b
	// 			WHERE b.id_form = a.id
	// 			) peserta,
	// 			(SELECT GROUP_CONCAT(c.display_name SEPARATOR '<br>- ')
	// 			FROM form_kebutuhan_training_users d
	// 			JOIN users c ON c.npk = d.npk
	// 			WHERE d.id_form = a.id
	// 			) participant
	// 		FROM form_kebutuhan_training_detail a
	// 		WHERE a.code_txn = '$code'"
	// 	)->result_array();

	// 	echo json_encode($data);
	// }

	public function detail_form($code_txn)
	{
		$data['page_view'] = "kebutuhan_training";
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['menu_name'] = 'training_request';
		$data['npk'] = $npk = $this->session->userdata['sess_userdata_pakopintar']['npk'];
		$uid = $_SESSION['sess_userdata_pakopintar']['id'];

		$data['list_training'] = $this->app_model->get_detail_form($code_txn);
		$data['header'] = $this->app_model->header_form($code_txn);

		$this->load->view('admin/form/detail_form', $data);
	}

	public function approve_form_training($status, $id_form)
	{
		if ($status == "approve") {
			$this->db->where('id', $id_form);
			$this->db->update('form_permintaan_training', array('status' => '7'));
			$this->session->set_flashdata('success' . 'Approve Success.');
			redirect('admin/kebutuhan_training');
		} elseif ($status == "reject") {
			$this->db->where('id', $id_form);
			$this->db->update('form_permintaan_training', array('status' => '8'));
			$this->session->set_flashdata('success' . 'Reject Success.');
			redirect('admin/kebutuhan_training');
		}
	}

	public function show_detail_form($id)
	{
		$data['menu_name'] = "training_request";
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['npk'] = $npk = $this->session->userdata['sess_userdata_pakopintar']['npk'];
		$uid = $_SESSION['sess_userdata_pakopintar']['id'];

		$data['detail'] = $this->app_model->data_detail_form($id);

		$this->load->view('admin/form/detail_form_report', $data);
	}

	public function pako_library()
	{
		$data['menu_name'] = "pako_library";
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['npk'] = $npk = $this->session->userdata['sess_userdata_pakopintar']['npk'];
		$uid = $_SESSION['sess_userdata_pakopintar']['id'];
		$data['page_title'] = "PAKO PINTAR";

		$data['list_user'] = $this->db->query("SELECT * FROM euclid.masterdata")->result_array();
		$data['get_pako_library'] = $this->admin_model->get_pako_library();
		$data['get_list_user'] = $this->admin_model->get_list_user();

		$this->load->view('admin/pako_library', $data);
	}

	public function submit_materi_library()
	{
		$config['upload_path']          = './uploads/pako_library';
		$config['allowed_types']        = '*';
		$config['max_size']             = 100000;
		$config['encrypt_name'] 		= TRUE;
		$this->load->library('upload');
		$this->upload->initialize($config);

		if (!$this->upload->do_upload('materi')) {
			$this->session->set_flashdata('error', $this->upload->display_errors());
			redirect('admin/pako_library');
		} else {
			$upload_data = $this->upload->data();
			$file_name = $upload_data['file_name'];

			$data = array(
				'title'			=> $_POST['tittle'],
				'src'			=> 'uploads/pako_library/' . $file_name,
				'create_date'	=> date('Y-m-d H:i:s'),
			);
			$result = $this->db->insert('pako_library', $data);

			$id_materi = $this->db->insert_id();
			// $id_materi = 0;
			$user = $_POST['user'];

			// $insert = array();
			foreach ($user as $list) {
				$insert[] = array(
					'id_materi'	=> $id_materi,
					'npk'		=> $list,
				);
			}
			$this->db->insert_batch('mapping_user_library', $insert);

			if ($result) {
				$this->session->set_flashdata('success', 'Upload successfully.');
			} else {
				$this->session->set_flashdata('error', 'Something wrong.');
			}

			redirect('admin/pako_library');
		}
	}

	public function pako_library_detail($id_materi)
	{
		$data['menu_name'] = "pako_library";
		$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
		$data['npk'] = $npk = $this->session->userdata['sess_userdata_pakopintar']['npk'];
		$uid = $_SESSION['sess_userdata_pakopintar']['id'];
		$data['page_title'] = "PAKO PINTAR";

		$data['list_user'] = $this->db->query("SELECT * FROM euclid.masterdata")->result_array();
		$data['detail_materi'] = $this->db->query("SELECT * FROM pako_library a WHERE a.id = $id_materi")->row_array();
		$data['get_list_log_library'] = $this->admin_model->get_list_log_library($id_materi);

		$data['get_list_user'] = $this->db->query("
						SELECT a.*, b.name
						FROM mapping_user_library a
						JOIN euclid.masterdata b ON b.NPK = a.npk
						WHERE a.id_materi = $id_materi
						LIMIT 7
					")->result_array();

		$data['get_list_user_all'] = $this->db->query("
					SELECT a.*, b.name
					FROM mapping_user_library a
					JOIN euclid.masterdata b ON b.NPK = a.npk
					WHERE a.id_materi = $id_materi
				")->result_array();
		$data['id_materi'] = $id_materi;


		if (isset($_POST['user_add'])) {
			$user = $_POST['user_add'];
			$array = array();
			foreach ($user as $a) {
				$array[] = array(
					'id_materi'	=> $id_materi,
					'npk'	=> $a
				);
			}
			$result = $this->db->insert_batch('mapping_user_library', $array);
			if ($result) {
				$this->session->set_flashdata('success', 'User add successfully.');
			} else {
				$this->session->set_flashdata('error', 'Something wrong.');
			}
			redirect('admin/pako_library_detail/' . $id_materi);
		}

		$this->load->view('admin/pako_library_detail', $data);
	}

	public function delete_user_library($npk, $id_materi)
	{
		$where = array('npk' => $npk, 'id_materi' => $id_materi);

		$this->db->where($where);
		$this->db->delete('log_user_library');

		$this->db->where($where);
		$result = $this->db->delete('mapping_user_library');
		if ($result) {
			$this->session->set_flashdata('success', 'User delete successfully.');
		} else {
			$this->session->set_flashdata('error', 'Something wrong.');
		}
		redirect('admin/pako_library_detail/' . $id_materi);
	}

	public function delete_materi_library($id_materi)
	{
		$this->db->where('id', $id_materi);
		$this->db->delete('pako_library');

		$this->db->where('id_materi', $id_materi);
		$this->db->delete('mapping_user_library');

		$this->db->where('id_materi', $id_materi);
		$this->db->delete('log_user_library');

		$this->session->set_flashdata('success', 'Deleteed success.');
		redirect('admin/pako_library');
	}

	public function delete_all_class_user($npk)
	{
		$this->db->where('npk', $npk);
		$this->db->delete('mapping_user_library');

		$this->db->where('npk', $npk);
		$this->db->delete('log_user_library');

		$this->session->set_flashdata('success', 'Delete successfully.');
		redirect('admin/pako_library');
	}

	public function ajax_search_materi()
	{
		$tittle = $_POST['tittle'];

		$data = $this->db->query(
			"SELECT a.*
					FROM pako_library a
					WHERE a.title LIKE '%$tittle%'
				"
		)->result_array();

		echo json_encode($data);
	}

	public function list_dept()
	{
		$data['page_title']	= 'PAKO PINTAR';
		$data['menu_name'] = 'man_power';
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['list_dept'] = $this->db->query("SELECT * FROM master_dept a WHERE a.category = 'EXTERNAL' and del_flag is null ")->result_array();

		if (!empty($this->input->post('type'))) {
			if ($this->input->post('type') == 'edit') { // Edit Dept
				$this->db->query("UPDATE master_dept a SET a.nama_dept = '" . $this->input->post('name_dept') . "' WHERE a.id = " . $this->input->post('id'));
				$this->session->set_flashdata('success', 'Nama dept berhasil dirubah');
				redirect('admin/list_dept');
			} elseif ($this->input->post('type') == 'add') { // Add Dept
				$this->db->query("INSERT INTO master_dept (nama_dept,category) VALUES ('" . $this->input->post('name_dept') . "','EXTERNAL') ");
				$this->session->set_flashdata('success', 'Dept berhasil ditambahkan');
				redirect('admin/list_dept');
			} elseif ($this->input->post('type') == 'delete') { // Delete Dept
				$this->db->query("UPDATE  master_dept set del_flag = 'Y' WHERE id = " . $this->input->post('id'));
				$this->session->set_flashdata('success', 'Dept berhasil dihapus');
				redirect('admin/list_dept');
			}
		}

		$this->load->view('admin/setup/setup_list_dept', $data);
	}

	public function report_class_external()
	{
		$data['page_title']	= 'PAKO PINTAR';
		$data['menu_name'] = 'report';
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['option'] = $this->admin_model->list_option_year();
		$data['list_category']	= $this->db->query("SELECT * FROM learning_class WHERE is_publish = 'Y' ORDER BY id DESC")->result_array();

		$data['year'] = isset($_GET['year']) ? $_GET['year'] : date('Y');
		$data['training'] = isset($_GET['opt_training']) ? $_GET['opt_training'] : '';
		$data['list'] = $this->admin_model->list_report_external($data['year'], $data['training']);

		$this->load->view('admin/report/report_class_external', $data);
	}


	//PAKOPEDIA NEW VERSION BY @AGUNG CATUR
	//====================================================================================================PAKOPEDA FUNCTION===========================================================================================================================================================//
	public function pakopedia()
	{
		$data['page_title']	= 'PAKO PINTAR';
		$data['menu_name'] = 'pako_library';
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$this->load->view('admin/pakopedia', $data);
	}
	public function v_glossarium()
	{
		$data['page_title']	= 'PAKO PINTAR';
		$data['menu_name'] = 'pako_library';
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['list_glossarium'] = $this->db->query("SELECT * FROM p_glossarium")->result_array();

		if ($this->input->get('delete_id')) {
			$delete_id = $this->input->get('delete_id');
			$this->db->where('id', $delete_id);
			$delete = $this->db->delete('p_glossarium');

			if ($delete) {
				$this->session->set_flashdata('success', 'Data berhasil dihapus');
			} else {
				$this->session->set_flashdata('error', 'Data gagal dihapus');
			}
			redirect('admin/v_glossarium');
		}

		if ($_POST) {
			if ($this->input->post('id')) {
				$data_update = array(
					'nama_glossarium' 	=> $this->input->post('nama_glossarium'),
					'dept' 				=> $this->input->post('dept'),
					'keyword' 			=> $this->input->post('keyword'),
					'user_kj' 			=> $this->input->post('user_kj'),
					'detail' 			=> $this->input->post('detail'),
					'is_publish' 		=> $this->input->post('is_publish'),
					'updated' 			=> date('Y-m-d H:i:s'),
				);
				$this->db->where('id', $this->input->post('id'));
				$update = $this->db->update('p_glossarium', $data_update);

				if ($update) {
					$this->session->set_flashdata('success', 'Data berhasil diubah');
				} else {
					$this->session->set_flashdata('error', 'Data gagal diubah');
				}
				redirect('admin/v_glossarium');
			} else {
				$data_insert = array(
					'nama_glossarium' 	=> $this->input->post('nama'),
					'dept' 				=> $this->input->post('dept'),
					'keyword' 			=> $this->input->post('keyword'),
					'user_kj' 			=> $this->input->post('user_gol'),
					'detail' 			=> $this->input->post('detail_informasi'),
					'creation_date' 	=> date('Y-m-d H:i:s'),
				);
				$insert = $this->db->insert('p_glossarium', $data_insert);

				if ($insert) {
					$this->session->set_flashdata('success', 'Data berhasil ditambahkan');
				} else {
					$this->session->set_flashdata('error', 'Data gagal ditambahkan');
				}
				redirect('admin/v_glossarium');
			}
		}
		$this->load->view('admin/v_glossarium', $data);
	}

	public function v_monitoring()
	{
		$data['page_title'] = 'PAKO PINTAR';
		$data['menu_name']  = 'pako_library';
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['list_glossarium'] = $this->db->query(" SELECT * FROM p_glossarium")->result_array();

		$this->load->view('admin/v_monitoring', $data);
	}

	public function filterData()
	{
		$year 	= $this->input->post('year');
		$dept 	= $this->input->post('dept');
		$materi = $this->input->post('materi');
		$sql 	= "SELECT * FROM p_glossarium WHERE 1=1";

		// Filter berdasarkan Year
		if (!empty($year)) {
			$sql .= " AND YEAR(creation_date) = " . $this->db->escape($year);
		}

		// Filter berdasarkan Dept
		if (!empty($dept)) {
			$sql .= " AND dept = " . $this->db->escape($dept);
		}

		// Filter berdasarkan Materi dengan LIKE
		// if (!empty($materi)) {
		// 	$sql .= " AND nama_glossarium LIKE '%" . $this->db->escape_like_str($materi) . "%'";
		// }

		// Eksekusi query
		$query = $this->db->query($sql);
		$result = $query->result_array();
		echo json_encode($result);
	}

	public function delete_infografis($id)
	{
		$delete = $this->db->query("DELETE FROM p_infografis WHERE id = '$id' ");
		if ($delete) {
			echo json_encode(array('status' => 'success', 'message' => 'Data berhasil dihapus'));
		} else {
			echo json_encode(array('status' => 'error', 'message' => 'Terjadi kesalahan saat menghapus data'));
		}
	}

	public function infografis()
	{
		$data['page_title']	= 'PAKO PINTAR';
		$data['menu_name']  = 'pako_library';
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['infografis'] = $this->db->query("SELECT * FROM p_infografis")->result_array();

		if ($this->input->server('REQUEST_METHOD') === 'POST') {
			$judul = $this->input->post('judul', true);
			$dept = $this->input->post('dept', true);
			$user_gol = $this->input->post('user_gol', true);
			$publish = $this->input->post('publish') ? Y : N;
			$email = $this->input->post('email') ? Y : N;

			// File upload handling
			$config['upload_path']   = './uploads/infografis/';
			$config['allowed_types'] = 'jpg|jpeg|png|gif|mp4|avi|mov';
			$config['max_size']      = 10240; // Maksimal 10MB
			$config['encrypt_name']  = true;
			$this->upload->initialize($config);

			if (!$this->upload->do_upload('upload')) {
				$upload_error = $this->upload->display_errors();
				$this->session->set_flashdata('error', $upload_error);
				redirect('admin/infografis');
			} else {
				$file_data = $this->upload->data();
				$file_path = 'uploads/infografis/' . $file_data['file_name'];
			}

			$data = [
				'judul' => $judul,
				'dept' => $dept,
				'user_gol' => $user_gol,
				'file_path' => $file_path,
				'is_publish' => $publish,
				'email_publish' => $email,
				'creation_date' => date('Y-m-d H:i:s'),
			];

			$this->db->insert('p_infografis', $data);

			$this->session->set_flashdata('success', 'Infografis berhasil disimpan!');
			redirect('admin/infografis');
		}

		$this->load->view('admin/v_infografis', $data);
	}

	public function general_technical()
	{
		$data['page_title']	= 'PAKO PINTAR';
		$data['menu_name'] = 'pako_library';
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$this->load->view('admin/directory', $data);
	}

	public function general()
	{
		$data['page_title'] = 'PAKO PINTAR';
		$data['menu_name'] = 'pako_library';
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['listing'] = $this->db->query("SELECT * FROM p_general")->result_array();
		$this->load->view('admin/v_general', $data);
	}

	public function insert_general()
	{
		$judul = $this->input->post('title', true);
		$dept = $this->input->post('dept', true);
		$category = $this->input->post('category', true);
		$user = $this->input->post('user', true);
		$email = $this->input->post('email') ? 'Y' : 'N';

		// File upload handling
		$config['upload_path']   = './uploads/pakopedia/01.general/';
		$config['allowed_types'] = 'jpg|jpeg|png|mp4|avi|mov';
		$config['max_size']      = 10240; // Maksimal 10MB
		$config['encrypt_name']  = true;
		$this->upload->initialize($config);

		if (!$this->upload->do_upload('upload')) {
			$error = $this->upload->display_errors();
			$response = array('status' => 'error', 'message' => $error);
			echo json_encode($response); // Kirim response error sebagai JSON
		} else {
			$upload_data = $this->upload->data();
			$file_path = $config['upload_path'] . $upload_data['file_name'];

			$data = [
				'j_modul'       => $judul,
				'kategori'      => $category,
				'dept'          => $dept,
				'valid_user'    => $user,
				'is_publish'    => $email,
				'file_path'     => $file_path, // Gunakan $file_path yang benar
				'creation_date' => date('Y-m-d H:i:s'),
			];

			$this->db->insert('p_general', $data);
			$this->session->set_flashdata('success', 'Data berhasil disimpan!');
			$response = array('status' => 'success', 'message' => 'Data berhasil disimpan!');
			echo json_encode($response); // Kirim response success sebagai JSON
		}
	}
	public function update_general()
	{
		$id = $this->input->post('id');
		$judul = $this->input->post('judul');
		$dept = $this->input->post('dept');
		$creation_date = $this->input->post('creation_date');
		$user_gol = $this->input->post('user_gol');
		$is_publish = $this->input->post('is_publish');

		$data = array(
			'j_modul' => $judul,
			'dept' => $dept,
			'creation_date' => $creation_date,
			'valid_user' => $user_gol,
			'is_publish' => $is_publish,
			'updated_date' => date('Y-m-d H:i:s'),
		);

		$this->db->where('id', $id);
		$this->db->update('p_general', $data);

		if ($this->db->affected_rows() > 0) {
			$this->session->set_flashdata('success', 'Data berhasil diupdate!');
		} else {
			$this->session->set_flashdata('error', 'Gagal mengupdate data.');
		}

		redirect('admin/general'); // Ganti 'admin/glossarium' dengan URL halaman glossarium
	}

	public function delete_general($id)
	{
		$delete = $this->db->query("DELETE FROM p_general WHERE id = '$id' ");
		if ($delete) {
			echo json_encode(array('status' => 'success', 'message' => 'Data berhasil dihapus'));
		} else {
			echo json_encode(array('status' => 'error', 'message' => 'Terjadi kesalahan saat menghapus data'));
		}
	}

	public function getGeneral()
	{
		$year = $this->input->post('year');
		$dept = $this->input->post('dept');
		$materi = $this->input->post('materi');

		$data = $this->app_model->getFiltered_modul($year, $dept, $materi);
		echo json_encode($data);
	}

	public function spesific()
	{
		$data['page_title']	= 'PAKO PINTAR';
		$data['menu_name'] = 'pako_library';
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['listing'] = $this->db->query("SELECT * FROM p_specific")->result_array();
		$this->load->view('admin/v_spesifik', $data);
	}

	public function insertSpesific()
	{
		$judul = $this->input->post('title', true);
		$dept = $this->input->post('dept', true);
		$category = $this->input->post('category', true);
		$user = $this->input->post('user', true);
		$email = $this->input->post('email') ? 'Y' : 'N';

		// File upload handling
		$config['upload_path']   = './uploads/pakopedia/02.spesific/';
		$config['allowed_types'] = 'jpg|jpeg|png|mp4|avi|mov';
		$config['max_size']      = 10240; // Maksimal 10MB
		$config['encrypt_name']  = true;
		$this->upload->initialize($config);

		if (!$this->upload->do_upload('upload')) {
			$error = $this->upload->display_errors();
			$response = array('status' => 'error', 'message' => $error);
			echo json_encode($response);
		} else {
			$upload_data = $this->upload->data();
			$file_path = $config['upload_path'] . $upload_data['file_name'];

			$data = [
				'judul'       => $judul,
				'kategori'      => $category,
				'dept'          => $dept,
				'valid_user'    => $user,
				'is_publish'    => $email,
				'file_path'     => $file_path,
				'creation_date' => date('Y-m-d H:i:s'),
			];

			$this->db->insert('p_specific', $data);
			$this->session->set_flashdata('success', 'Data berhasil disimpan!');
			$response = array('status' => 'success', 'message' => 'Data berhasil disimpan!');
			echo json_encode($response);
		}
	}

	public function specificUpdate()
	{
		$id = $this->input->post('id');
		$judul = $this->input->post('judul');
		$dept = $this->input->post('dept');
		$creation_date = $this->input->post('creation_date');
		$user_gol = $this->input->post('user_gol');
		$is_publish = $this->input->post('is_publish');

		$data = array(
			'judul' => $judul,
			'dept' => $dept,
			'creation_date' => $creation_date,
			'valid_user' => $user_gol,
			'is_publish' => $is_publish,
			'updated_date' => date('Y-m-d H:i:s'),
		);

		$this->db->where('id', $id);
		$this->db->update('p_specific', $data);

		if ($this->db->affected_rows() > 0) {
			$this->session->set_flashdata('success', 'Data berhasil diupdate!');
		} else {
			$this->session->set_flashdata('error', 'Gagal mengupdate data.');
		}

		redirect('admin/spesific');
	}
	public function specificDel($id)
	{
		$delete = $this->db->query("DELETE FROM p_specific WHERE id = '$id' ");
		if ($delete) {
			echo json_encode(array('status' => 'success', 'message' => 'Data berhasil dihapus'));
		} else {
			echo json_encode(array('status' => 'error', 'message' => 'Terjadi kesalahan saat menghapus data'));
		}
	}

	public function get_modul_data()
	{
		$year = $this->input->post('year');
		$dept = $this->input->post('dept');
		$materi = $this->input->post('materi');

		$data = $this->app_model->get_filtered_modul($year, $dept, $materi);
		echo json_encode($data);
	}

	public function m_infografis()
	{
		$data['page_title']	= 'PAKO PINTAR';
		$data['menu_name'] = 'pako_library';
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$this->load->view('admin/m_infografis', $data);
	}


	public function v_user()
	{
		$data['page_title'] = 'PAKO PINTAR';
		$data['menu_name'] = 'pako_library';
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$this->load->view('admin/v_user', $data);
	}

	public function learning_package()
	{
		$data['page_title'] = 'PAKO PINTAR';
		$data['menu_name'] = 'learning_package';
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['list_package'] = $this->admin_model->get_data_package();
		$this->load->view('admin/learning_package', $data);
	}
	public function learning_package_setup($id_package, $p_menu = null)
	{
		if (!$id_package) {
			redirect('admin/learning_package');
		} else {
			if ($p_menu == 'details' || $p_menu === null) {
				$this->learning_package_setup_details($id_package);
			} elseif ($p_menu == 'assignment') {
				$this->learning_package_setup_assignment($id_package);
			} elseif ($p_menu == 'materi') {
				$this->learning_package_setup_materi($id_package);
			} else {
				redirect('admin/learning_package');
			}
		}
	}
	public function get_mappingclasspackage($id_package)
	{
		return $this->db->query("
						select
							id,
							class_name
						from
							learning_class a
						where
							a.is_package = 'Y'
							and id not in (
							select
								class_id
							from
								learning_package_detail
							where
								package_id = $id_package)
						order by
							class_name
		    		")->result_array();
	}

	public function learning_package_setup_details($id_package)
	{
		if (!empty($_POST)) {
			// Sanitize and validate inputs
			$private_emp = !empty($_POST['opt-users']) ? implode(',', $_POST['opt-users']) : '';
			$setup_id = $this->input->post('setup_id');
			$data_upd = array(
				'package_name'         => $this->input->post('txt_nama_kelas', TRUE),
				'description'        => $this->input->post('txt_deskripsi', TRUE),
				'minimum_score' 	=> $this->input->post('txt_min_nilai', TRUE),
				'dept'               => $this->input->post('opt_dept', TRUE),
				'trainer'            => $this->input->post('opt_trainer', TRUE),
			);
			// Update learning class data
			$this->admin_model->updatedata(['id' => $id_package], $data_upd, 'learning_package_hd');
		}
		$data['page_title'] = 'PAKO PINTAR';
		$data['menu_name'] = 'learning_package';
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['id_package'] = $id_package;
		$data['list_trainer'] = $this->admin_model->get_all_trainer();
		$data['list_dept']		= $this->db->query("SELECT * FROM master_dept WHERE category IS NOT NULL")->result_array();
		$data['nav_menu'] = 'details';
		$data['detail_package'] = $this->admin_model->get_data_package($id_package); # OK


		$this->load->view('admin/learning_package_setup_details2', $data);
	}

	public function learning_class_setup_assignment($id_class)
	{
		$data['page_title'] = 'PAKO PINTAR';
		$data['menu_name'] = 'learning_class';
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['id_class'] = $id_class;
		$data['nav_menu'] = 'assignment';
		$data['detail_kelas'] = $this->admin_model->get_data_kelas($id_class);
		$data['list_assignment'] = $this->db->query("SELECT * from assignment WHERE id_class = $id_class ")->result_array();


		if (!empty($_POST['btn_add_assignment'])) {
			$data_insert = array(
				'kasus' => $_POST['inp_kasus'],
				'id_class' => $id_class,
				'soal_1' => $_POST['inp_soal_1'],
				'soal_2' => $_POST['inp_soal_2'],
				'soal_3' => $_POST['inp_soal_3'],
				'create_by' => ''
			);

			$this->admin_model->insertdata($data_insert, 'assignment');

			redirect('admin/learning_class_setup/' . $id_class . '/assignment');
		}

		if (!empty($_POST['DELETE'])) {
			$id_asgn = $_POST['id_asgn'];
			$this->db->query("DELETE FROM assignment where id = $id_asgn ");
			redirect('admin/learning_class_setup/' . $id_class . '/assignment');
		}


		// $this->load->view('admin/base/header',$data);
		$this->load->view('admin/learning_class_setup_assignment', $data);
		// $this->load->view('admin/base/footer',$data);
	}

	public function learning_package_setup_assignment($id_package)
	{
		$data['page_title'] = 'PAKO PINTAR';
		$data['menu_name'] = 'learning_package';
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['id_package'] = $id_package;
		$data['nav_menu'] = 'assignment';
		$data['detail_package'] = $this->admin_model->get_data_package($id_package);
		$data['list_assignment'] = $this->db->query("SELECT * from assignment WHERE package_id = $id_package ")->result_array();


		if (!empty($_POST['btn_add_assignment'])) {
			$data_insert = array(
				'kasus' => $_POST['inp_kasus'],
				'package_id' => $id_package,
				'soal_1' => $_POST['inp_soal_1'],
				'soal_2' => $_POST['inp_soal_2'],
				'soal_3' => $_POST['inp_soal_3'],
				'create_by' => ''
			);

			$this->admin_model->insertdata($data_insert, 'assignment');

			redirect('admin/learning_package_setup/' . $id_package . '/assignment');
		}

		if (!empty($_POST['DELETE'])) {
			$id_asgn = $_POST['id_asgn'];
			$this->db->query("DELETE FROM assignment where id = $id_asgn ");
			redirect('admin/learning_package_setup/' . $id_package . '/assignment');
		}


		// $this->load->view('admin/base/header',$data);
		$this->load->view('admin/learning_package_setup_assignment', $data);
		// $this->load->view('admin/base/footer',$data);
	}


	public function learning_package_setup_materi($id_package)
	{
		$data['page_title'] = 'PAKO PINTAR';
		$data['menu_name'] = 'learning_package';
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['id_package'] = $id_package;
		$data['nav_menu'] = 'materi';
		$data['detail_package'] = $this->admin_model->get_data_package($id_package);
		$data['list_kelas'] = $this->get_mappingclasspackage($id_package);
		$data['list_materi'] = $this->admin_model->get_data_package_materi($id_package);

		// $this->load->view('admin/base/header',$data);
		$this->load->view('admin/learning_package_setup_materi', $data);
		// $this->load->view('admin/base/footer',$data);
	}
	public function f_learning_class_buat_package()
	{
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$create_by = $data['sess_userdata_pakopintar']['id'];

		if (isset($_POST['nama_package'])) {
			$ins_data = array(
				'package_name' => $_POST['nama_package'],
				'created_by' => $create_by
			);
			$q_insert = $this->admin_model->insertdata($ins_data, 'learning_package_hd');
			$insert_id = $this->db->insert_id();

			if ($q_insert) {
				redirect('admin/learning_package_setup/' . $insert_id);
			}
		}
	}

	public function add_mapping_kelas($id_package)
	{
		if ($_POST) {
			if ($this->input->post('opt-kelas')) {
				$ins_data = array(
					'package_id' => $id_package,
					'class_id' => $this->input->post('opt-kelas')
				);
				$insert = $this->db->insert('learning_package_detail', $ins_data);

				if ($insert) {
					$this->session->set_flashdata('success', 'Data berhasil ditambahkan');
				} else {
					$this->session->set_flashdata('error', 'Data gagal ditambahkan');
				}
				redirect('admin/learning_package_setup/' . $id_package . '/materi');
			}
		}
	}

	public function pdf_new()
	{
		$keyword = $this->input->get('search');

		if (!empty($keyword)) {
			$data['pdf_files'] = $this->admin_model->search_pdfs($keyword);
		} else {
			$data['pdf_files'] = $this->admin_model->get_all_pdfs();
		}

		$data['sess_userdata_pakopintar'] = $this->session->userdata('pakopintar');
		$data['menu_name'] = 'Infografis';

		// Ambil semua tags dari tabel pdf_files
		$tags_result = $this->db->select('tags')->from('pdf_files')->get()->result();

		$all_tags = [];
		foreach ($tags_result as $t) {
			if (!empty($t->tags)) {
				$tags_array = array_map('trim', explode(',', $t->tags));
				$all_tags = array_merge($all_tags, $tags_array);
			}
		}

		$all_tags = array_unique($all_tags);
		sort($all_tags);

		$data['tags_list'] = $all_tags; // ini yang harus dikirim ke view

		$this->load->view('admin/pakopedia_infografis', $data);
	}

	public function pdf_preview()
	{
		$search = $this->input->get('search'); // ambil keyword dari GET
		$data['pdf_files'] = $this->admin_model->get_all_pdfs($search); // kirim ke model
		$data['sess_userdata_pakopintar'] = $this->session->userdata('pakopintar');
		$data['menu_name'] = 'Infografis';

		$this->load->view('admin/pakopedia_preview', $data);
	}

	public function upload_pdf()
	{
		$this->load->view('admin/pakopedia_info_upload');
	}

	public function upload_pdf_action()
	{
		// Pastikan ada data judul
		if (!empty($_POST['judul'])) {

			// Siapkan array untuk data yang akan disimpan ke database
			$data_insert = array(
				'judul'       => $_POST['judul'],
				'deskripsi'   => $_POST['deskripsi'],
				'categori_id' => $_POST['categori'], // ✅ disesuaikan
				'tags'        => $_POST['tags'],
				'visibility'  => $_POST['visibility'],
				'status'      => $_POST['status'],
				'appload_by' => $this->session->userdata('sess_userdata_pakopintar')['display_name'],
				'created_at'  => date('Y-m-d H:i:s'),
				'updated_at'  => date('Y-m-d H:i:s'),
				'views_count' => 0
			);

			// ==========================
			// UPLOAD COVER (gambar)
			// ==========================
			if (!empty($_FILES['cover']['name'])) {
				// Konfigurasi upload cover
				$config_cover['upload_path']   = FCPATH . 'uploads/info/covers/';
				$config_cover['allowed_types'] = 'jpg|jpeg|png|gif';
				$config_cover['max_size']      = 2048; // 2MB
				$config_cover['encrypt_name']  = true;
				$config_cover['overwrite']     = false;

				// Load library upload untuk cover
				$this->load->library('upload', $config_cover);
				$this->upload->initialize($config_cover);

				// Jalankan proses upload cover
				if ($this->upload->do_upload('cover')) {
					$cover_data = $this->upload->data();
					$data_insert['cover'] = 'uploads/info/covers/' . $cover_data['file_name'];
				}
			}

			// ==========================
			// UPLOAD FILE PDF
			// ==========================
			if (!empty($_FILES['pdf_file']['name'])) {
				// Konfigurasi upload PDF
				$config['upload_path']   = FCPATH . 'uploads/info/';
				$config['allowed_types'] = 'pdf';
				$config['max_size']      = 5120; // 5MB
				$config['overwrite']     = false;
				$config['encrypt_name']  = true;

				// Load library upload untuk PDF
				$this->load->library('upload', $config);
				$this->upload->initialize($config);

				// Jalankan proses upload PDF
				if (!$this->upload->do_upload('pdf_file')) {
					$error = array('error' => $this->upload->display_errors());
					echo "<h3>Upload gagal:</h3><p>" . $error['error'] . "</p>
					  <p><a href='" . base_url('admin/pakopedia_infografis') . "'>Kembali</a></p>";
					return;
				} else {
					$upload_data = $this->upload->data();

					// Simpan detail file yang diupload
					$data_insert['file_path'] = 'uploads/info/' . $upload_data['file_name'];

					// Simpan ke database
					$this->admin_model->insert_pdf($data_insert);

					// Redirect setelah sukses
					redirect('admin/pdf_new');
				}
			} else {
				echo "<h3>Upload gagal:</h3><p>Tidak ada file PDF yang dipilih.</p>
				  <p><a href='" . base_url('admin/pakopedia_infografis') . "'>Kembali</a></p>";
				return;
			}
		} else {
			echo "<h3>Upload gagal:</h3><p>Judul harus diisi.</p>
			  <p><a href='" . base_url('admin/pdf_new') . "'>Kembali</a></p>";
			return;
		}
	}

	public function update_pdf_action($id)
	{
		$data_update = [
			'judul'       => $this->input->post('judul'),
			'deskripsi'   => $this->input->post('deskripsi'),
			'categori_id' => $this->input->post('categori_id'),
			'tags'        => $this->input->post('tags'),
			'visibility'  => $this->input->post('visibility'),
			'status'      => $this->input->post('status'),
			'updated_at'  => date('Y-m-d H:i:s')
		];

		// ========== Update COVER jika ada ==========
		if (!empty($_FILES['cover']['name'])) {
			$config['upload_path']   = FCPATH . 'uploads/info/cover_update/';
			$config['allowed_types'] = 'jpg|jpeg|png|gif';
			$config['max_size']      = 2048;
			$config['encrypt_name']  = TRUE;

			$this->upload->initialize($config);

			if ($this->upload->do_upload('cover')) {
				$upload_data = $this->upload->data();
				$data_update['cover'] = 'uploads/info/cover_update/' . $upload_data['file_name'];
			} else {
				echo $this->upload->display_errors();
				die;
			}
		}

		// ========== Update PDF jika ada ==========
		if (!empty($_FILES['pdf_file']['name'])) {
			$config['upload_path'] = FCPATH . 'uploads/info/';
			$config['allowed_types'] = 'pdf';
			$config['max_size'] = 5120;
			$config['encrypt_name'] = TRUE;
			$this->upload->initialize($config);

			if ($this->upload->do_upload('pdf_file')) {
				$upload_data = $this->upload->data();
				$data_update['file_path'] = 'uploads/info/' . $upload_data['file_name'];
			}
		}

		$this->admin_model->update_pdf($id, $data_update);
		redirect('admin/pdf_new');
	}

	public function delete_pdf($id)
	{
		$pdf = $this->admin_model->get_pdf_by_id($id);
		if ($pdf) {
			if (file_exists(FCPATH . $pdf->file_path)) {
				unlink(FCPATH . $pdf->file_path);
			}
			$this->admin_model->delete_pdf($id);
		}
		redirect('admin/pdf_new');
	}

	public function glo_new()
	{
		$keyword = $this->input->get('search');

		if (!empty($keyword)) {
			$data['glosa'] = $this->admin_model->search_glosarium($keyword);
		} else {
			$data['glosa'] = $this->admin_model->get_all_glosa();
		}

		$data['sess_userdata_pakopintar'] = $this->session->userdata('pakopintar');
		$data['menu_name'] = 'Glosarium';

		// Ambil daftar departemen
		$data['departments'] = $this->admin_model->get_departments();

		// Ambil daftar golongan dari database euclid
		$euclid_db = $this->load->database('euclid', TRUE);
		$data['users_gol'] = $euclid_db->distinct()->select('grade')->from('masterdata')->get()->result();

		// --- Tambahan dari kode atas: ambil daftar kata_kunci unik dari glosa ---
		$this->db->distinct()->select('kata_kunci')->from('glosa');
		$data['kata_kunci_list'] = $this->db->get()->result();

		$this->load->view('admin/pakopedia_glosarium', $data);
	}

	public function add()
	{
		$data = [
			'nama_glosarium'     => $this->input->post('nama_glosarium'),
			'kata_kunci'         => $this->input->post('kata_kunci'),
			'detail_informasi'   => $this->input->post('detail_informasi'),
			'dept_terkait'       => $this->input->post('dept_terkait'),
			'username_golongan'  => $this->input->post('username_golongan')
		];

		$this->admin_model->insert_glosa($data);
		redirect('admin/glo_new');
	}

	public function update_glosarium()
	{
		$id = $this->input->post('id_glosa');
		$data = [
			'nama_glosarium' => $this->input->post('nama_glosarium'),
			'kata_kunci' => $this->input->post('kata_kunci'),
			'detail_informasi' => $this->input->post('detail_informasi'),
			'dept_terkait' => $this->input->post('dept_terkait'),
			'username_golongan' => $this->input->post('username_golongan')
		];
		$this->db->where('id_glosa', $id)->update('glosa', $data);
		redirect('admin/glo_new');
	}

	public function delete_glosarium($id_glosa)
	{
		$this->load->model('admin_model');
		$glosa = $this->admin_model->getById($id_glosa);

		if (!$glosa) {
			$this->session->set_flashdata('error', 'Data glosarium tidak ditemukan.');
			redirect('admin/glo_new');
			return;
		}

		$delete = $this->admin_model->delete($id_glosa);

		if ($delete) {
			$this->session->set_flashdata('success', 'Data glosarium berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error', 'Gagal menghapus data glosarium.');
		}
		redirect('admin/glo_new');
	}
}
