<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Trainer extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->library('email');
		$this->sessdata = $this->session->userdata('sess_userdata_pakopintar');
		$uid = $this->sessdata['id'];

		$this->load->model('app_model');
		$this->load->model('trainer_model');
		$npk_trainer = $this->sessdata['trainer_npk'];

		$this->data['list_notifications'] = $this->db->query("SELECT * from notifications WHERE user_id = '$uid'  limit 15")->result_array();
		$this->data['unread_notifications'] = $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$uid'  ")->row()->n_unread;
		$this->data['count_assignment'] = (int) $this->trainer_model->need_to_view_assignment_count($npk_trainer);
		check_access();

		if (empty($this->session->userdata('sess_userdata_pakopintar'))) {
			redirect(base_url('auth/login'));
			return 0;
		}

		// if ($this->session->userdata('sess_userdata_pakopintar')['allow_preform'] == 'Y') {
		// 	redirect('preform');
		// }
	}

	public function index()
	{
		$this->my_class();
	}

	public function my_class()
	{
		$this->data['page_title'] = 'PAKO PINTAR';
		$this->data['menu_name'] = 'my_class';
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		// print_r($this->data['sess_userdata_pakopintar']);
		$this->data['page_view'] = "menu_trainer";

		$this->data['data_stats_nav'] = $this->trainer_model->muy_class_nav_stats($this->sessdata['npk']);
		$this->data['trainer_class'] = $this->trainer_model->get_trainer_class($this->sessdata['npk']);

		$this->data['all_class_assignment'] = $this->trainer_model->list_assignment_done($this->sessdata['npk']);

		$this->load->view('trainer/my_class', $this->data);
	}


	public function assignments($p_class_id)
	{
		$this->data['page_title'] = 'PAKO PINTAR';
		$this->data['menu_name'] = 'my_class';
		$npk_trainer = $this->sessdata['npk'];
		$this->data['class_id'] = $p_class_id;
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$this->data['sess'] = $this->sessdata;
		$this->data['page_view'] = "menu_trainer";

		if ($this->sessdata['dept_id'] == 200) {
			$this->data['list_assignment_by_class'] = $this->trainer_model->list_assignment_by_pako_class($p_class_id, $npk_trainer);
		} else {
			$this->data['list_assignment_by_class'] = $this->trainer_model->list_assignment_by_class($p_class_id, $npk_trainer);
		}

		// LIST QUESTION
		$this->data['list_question'] = $this->trainer_model->list_question_user($p_class_id);

		if (!empty($_POST)) {

			$post_enroll_id = $this->input->post('hd_enroll');
			$nilai_1 = $this->input->post('nilai_1');
			$nilai_2 = $this->input->post('nilai_2');
			$nilai_3 = $this->input->post('nilai_3');
			$nilai_4 = $this->input->post('nilai_4');
			$nilai_5 = $this->input->post('nilai_5');
			$nilai_6 = $this->input->post('nilai_6');

			$avg_nilai = round(($nilai_1 + $nilai_2 + $nilai_3 + $nilai_4 + $nilai_5) / 5);

			$feedback = $this->input->post('feedback');

			// INSERT ASSIGNMENT SCORE
			// $this->db->query(
			// 	"INSERT INTO assignment_score (id,creation_date,enroll_id,class_id,npk,score_1,score_2,score_3,score_4,score_5,final_score,scored_by,feedback)
			// 	VALUES(
			// 			$post_enroll_id,
			// 			NOW(),
			// 			$post_enroll_id,
			// 			$p_class_id,
			// 			(SELECT npk FROM enroll_progress WHERE progress_name = 'ASSIGNMENT' AND enroll_id = $post_enroll_id),
			// 			$nilai_1,
			// 			$nilai_2,
			// 			$nilai_3,
			// 			$nilai_4,
			// 			$nilai_5,
			// 			$avg_nilai,
			// 			$npk_trainer,
			// 			'$feedback'
			// 		)
			// "
			// );

			$npk_users = $this->db->query("SELECT npk FROM enroll_progress WHERE progress_name = 'ASSIGNMENT' AND enroll_id = $post_enroll_id")->row()->npk;

			$data = array(
				'creation_date' => date('Y-m-d H:i:s'), // atau gunakan NOW() di dalam query jika lebih sesuai
				'enroll_id' => $post_enroll_id,
				'class_id' => $p_class_id,
				'npk' => $npk_users,
				'score_1' => $nilai_1,
				'score_2' => $nilai_2,
				'score_3' => $nilai_3,
				'score_4' => $nilai_4,
				'score_5' => $nilai_5,
				'matrix_score' => $nilai_6,
				'final_score' => $avg_nilai,
				'scored_by' => $npk_trainer,
				'feedback' => $feedback
			);
			$inserted = $this->db->insert('assignment_score', $data);

			// UPDATE PROGRESS
			$this->db->query(
				"UPDATE enroll_progress
				SET is_taken = 'Y', finish_date = NOW(), assignment_score = $avg_nilai
				WHERE progress_name = 'ASSIGNMENT' 
				AND enroll_id = $post_enroll_id
			"
			);

			//update nilai 
			$this->db->query(
				" UPDATE transaksi_class 
				SET nilai_skill = $avg_nilai 
				WHERE enroll_id = $post_enroll_id
			"
			);

			redirect('trainer/assignments/' . $p_class_id);
		}

		$this->load->view('trainer/assignments', $this->data);
	}
	public function assignments_package($p_class_id)
	{
		$this->data['page_title'] = 'PAKO PINTAR';
		$this->data['menu_name'] = 'my_class';
		$npk_trainer = $this->sessdata['npk'];
		$this->data['class_id'] = $p_class_id;
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$this->data['sess'] = $this->sessdata;
		$this->data['page_view'] = "menu_trainer";

		$this->data['list_assignment_by_class'] = $this->trainer_model->list_assignment_by_package($p_class_id, $npk_trainer);


		if (!empty($_POST)) {

			$post_enroll_id = $this->input->post('hd_enroll');
			$nilai_1 = $this->input->post('nilai_1');
			$nilai_2 = $this->input->post('nilai_2');
			$nilai_3 = $this->input->post('nilai_3');
			$nilai_4 = $this->input->post('nilai_4');
			$nilai_5 = $this->input->post('nilai_5');
			$nilai_6 = $this->input->post('nilai_6');

			$avg_nilai = round(($nilai_1 + $nilai_2 + $nilai_3 + $nilai_4 + $nilai_5) / 5);

			$feedback = $this->input->post('feedback');
			$npk_users = $this->db->query("SELECT npk FROM assignment_files WHERE is_package = 'Y' AND enroll_id = $post_enroll_id")->row()->npk;

			$data = array(
				'creation_date' => date('Y-m-d H:i:s'), // atau gunakan NOW() di dalam query jika lebih sesuai
				'enroll_id' => $post_enroll_id,
				'class_id' => $p_class_id,
				'npk' => $npk_users,
				'score_1' => $nilai_1,
				'score_2' => $nilai_2,
				'score_3' => $nilai_3,
				'score_4' => $nilai_4,
				'score_5' => $nilai_5,
				'matrix_score' => $nilai_6,
				'final_score' => $avg_nilai,
				'scored_by' => $npk_trainer,
				'is_package' => 'Y',
				'feedback' => $feedback
			);
			$inserted = $this->db->insert('assignment_score', $data);

			// UPDATE PROGRESS
			$this->db->query(
				"UPDATE enroll_progress
				SET is_taken = 'Y', finish_date = NOW(), assignment_score = $avg_nilai
				WHERE progress_name = 'ASSIGNMENT' 
				AND enroll_id = $post_enroll_id
			"
			);

			//update nilai 
			$this->db->query(
				" UPDATE transaksi_class 
				SET nilai_skill = $avg_nilai 
				WHERE enroll_id = $post_enroll_id
			"
			);

			redirect('trainer/assignments/' . $p_class_id);
		}

		$this->load->view('trainer/assignments_package', $this->data);
	}

	public function submit_question($class_id)
	{
		$ses = $this->session->userdata('sess_userdata_pakopintar');
		$array = array(
			'id_class' => $class_id,
			'npk' => $ses['npk'],
			'name' => $ses['display_name'],
			'topic' => $_POST['topic'],
			'discus' => $_POST['discus'],
			'create_date' => date('Y-m-d H:i:s'),
		);

		$result = $this->db->insert('discusion_forum', $array);
		if ($result) {
			$this->session->set_flashdata('success', 'Pertanyaan berhasil diajukan');
		} else {
			$this->session->set_flashdata('error', 'Terjadi kesalah, silakan coba lagi.');
		}
		redirect('trainer/assignments/' . $class_id);
	}


	public function assignments_done($p_class_id, $is_package = null)
	{
		$this->data['page_title'] = 'PAKO PINTAR';
		$this->data['menu_name'] = 'my_class';
		$this->data['page_view'] = 'menu_trainer';
		$npk_trainer = $this->sessdata['npk'];
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$this->data['sess'] = $this->session->userdata('sess_userdata_pakopintar');
		if (!empty($is_package)) {
			$this->data['class_name'] = $this->db->query("SELECT package_name FROM learning_package_hd a WHERE a.id = $p_class_id")->row()->package_name;
		} else {
			$this->data['class_name'] = $this->db->query("SELECT * FROM learning_class a WHERE a.id = $p_class_id")->row()->class_name;
		}
		$this->data['list_assignment_by_class'] = $this->trainer_model->list_done_assignment($p_class_id, $npk_trainer, $is_package);

		$this->load->view('trainer/assignments_all', $this->data);
	}

	public function detail_assignment_by_enroll($enroll_id, $id_class, $npk = null)
	{
		// $this->data['soal_assignment'] = $this->db->query("SELECT * from assignment WHERE id_class = '$id_class' ")->result_array();
		if (!empty($npk)) {
			$this->data['soal_assignment'] = $this->db->query("SELECT a.*, b.package_name as class_name FROM assignment a join learning_package_hd b on a.package_id  = b.id where a.package_id = $id_class")->result_array();
		} else {
			$this->data['soal_assignment'] = $this->db->query("SELECT a.*, b.class_name FROM assignment a join learning_class b on a.id_class = b.id where a.id_class = '$id_class'")->result_array();
		}
		$this->data['enroll_id'] = $enroll_id;
		$this->data['id_class'] = $id_class;
		$q_data = "SELECT
				(CASE 
					WHEN 
						CHAR_LENGTH(client_name) > 50 THEN CONCAT(SUBSTRING(client_name, 1, 46) , '_' , file_ext)
					ELSE client_name
				END) nama_file,
				full_path,
				file_size,
				file_name
			FROM assignment_files
			WHERE enroll_id = $enroll_id
			";
		if (!empty($npk)) {
			$q_data .= " AND is_package = 'Y' and npk = '$npk' ";
		}
		$this->data['file_assignment'] = $this->db->query($q_data)->row();
		$this->load->view('trainer/detail_assignment_by_enroll', $this->data);
	}


	public function detail_assignment_by_enroll_done($enroll_id, $id_class, $npk = null)
	{
		if (!empty($npk)) {
			$data['soal_assignment'] = $this->db->query("SELECT a.*, b.package_name as class_name FROM assignment a join learning_package_hd b on a.package_id  = b.id where a.package_id = $id_class")->result_array();
		} else {
			$data['soal_assignment'] = $this->db->query("SELECT a.*, b.class_name FROM assignment a join learning_class b on a.id_class = b.id where a.id_class = '$id_class'")->result_array();
		}
		$data['enroll_id'] = $enroll_id;
		$data['id_class'] = $id_class;
		$q_data = "
					SELECT
						(CASE 
							WHEN CHAR_LENGTH(client_name) > 50 THEN CONCAT(SUBSTRING(client_name, 1, 46) , '_' , file_ext)
							ELSE client_name
						END) nama_file,
						full_path,
						file_size,
						file_name
					FROM assignment_files
					WHERE enroll_id = '$enroll_id'
				";
		if (!empty($npk)) {
			$q_data .= " AND is_package = 'Y' and npk = '$npk' ";
		}
		$data['file_assignment'] = $this->db->query($q_data)->row();
		$q_score = "SELECT * FROM assignment_score a WHERE a.enroll_id = $enroll_id AND a.class_id = $id_class";
		if (!empty($is_package)) {
			$q_score .= " AND is_package = 'Y' ";
		}
		$data['nilai_ass'] = $this->db->query($q_score)->row_array();

		$this->load->view('trainer/detail_assignment_by_enroll_done', $data);
	}
}