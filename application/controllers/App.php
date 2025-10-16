<?php
defined('BASEPATH') or exit('No direct script access allowed');

class App extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		date_default_timezone_set("Asia/Bangkok");


		$this->load->helper('url');
		$this->load->library('email');
		$this->sessdata = $this->session->userdata('sess_userdata_pakopintar');
		$uid = $this->sessdata['id'];
		$this->load->model('app_model');
		$this->data['list_notifications'] = $this->db->query("SELECT * from notifications WHERE user_id = '$uid' and is_seen = 'N' limit 15")->result_array();
		$this->data['unread_notifications'] = $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$uid'  ")->row()->n_unread;

		if (empty($this->session->userdata('sess_userdata_pakopintar'))) {
			redirect(base_url('auth/login'));
		}
	}

	public function index_info()
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$dept_name = $this->data['sess_userdata_pakopintar']['dept_name'];
		$dept_id = $this->data['sess_userdata_pakopintar']['dept_id'];
		$npk = $this->data['sess_userdata_pakopintar']['npk'];
		$grade = $this->data['sess_userdata_pakopintar']['grade'];
		$this->data['page_view'] = "dashboard";

		$this->load->view('app/index_l_info', $this->data);
	}

	public function index()
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$dept_name = $this->data['sess_userdata_pakopintar']['dept_name'];
		$dept_id = $this->data['sess_userdata_pakopintar']['dept_id'];
		$this->data['npk'] = $npk = $this->data['sess_userdata_pakopintar']['npk'];
		$kj = $this->data['sess_userdata_pakopintar']['KJ'];

		// return false;
		$this->data['page_view'] = 'dashboard';

		// CHECK DATA EMPLOYEE
		$check_employee = $this->db->query("SELECT * FROM master_employee a WHERE a.npk = '$npk'")->num_rows();
		if ($check_employee == 0) {
			$euclid = $this->db->query("SELECT * FROM euclid.masterdata a WHERE a.NPK = '$npk'")->row();
			$data_insert = array(
				'npk' => $this->data['npk'],
				'nama' => $this->sessdata['display_name'],
				// 'area'		=> 'PAKO',
				// 'plant'		=> 'PLANT',
				// 'id_area'	=> 4,
				// 'dept_old'	=> 0,
				'dept' => 0,
				// 'id_dept'	=> 0,
				// 'id_dept2'	=> 0,
				'grade' => $euclid->GRADE,
				'updated' => date('Y-m-d H:i:s'),
			);
			$this->db->insert('master_employee', $data_insert);
			redirect('auth/logout');
		}
		// ==========================================

		// ID DEPT PAKOCLASS
		if ($dept_id == 200) {
			$check_employee = $this->app_model->check_employee_pakoclass($this->data['npk'])->num_rows();
			if ($check_employee == 0) {
				redirect('app/entry_employee_pakoclass');
			}
		}
		$this->data['check_survey'] = $this->db->query("SELECT a.bag FROM survey_employee a WHERE a.npk = '$npk' GROUP BY a.bag")->num_rows();
		if ($dept_id == 991) {
			$this->dashboard_pmdp();
		} elseif ($dept_id == 1007) {
			$this->dashboard_pmdp_2025();
		} else {
			if ($kj == 'KJ4') {
				$this->dashboard_kj4();
			} elseif ($kj == 'KJ3') {
				$this->dashboard_kj3();
			} elseif ($kj == 'KJ1' || $kj == 'KJ2') {
				$this->dashboard_kj12();
			} elseif ($kj == 'KJ5' || $kj == 'KJ6' || $kj == 'KJ7') {
				$this->dashboard_ats();
			} else {
				$this->dash_other();
			}
		}
	}

	public function visitors()
	{
		return $this->db->query("
			select  'Today', count(1) total from traffic_log tl where date(visit_date) = curdate() 
			union all
			select 'Yesterday', count(1) total from traffic_log tl where date(visit_date) = curdate()-1
			union all
			select 'This Week', count(1) total from traffic_log tl where week(visit_date) = week(curdate())
			union all
			select 'This Month', count(1) total from traffic_log tl where month(visit_date) = month(curdate())
			union all
			select 'All Data', count(1) total from traffic_log tl
		")->result_array();
	}

	public function dashboard_kj4()
	{
		$this->data['npk'] = $npk = $this->data['sess_userdata_pakopintar']['npk'];
		$this->data['check_leaderboard'] = $this->db->query("SELECT * FROM pakopintar_prod.schedule_class WHERE gol = 4")->num_rows();
		if ($this->data['check_leaderboard'] > 0) {
			$this->data['leaderboard_gol4'] = $this->app_model->leaderboard_gol4();
			$this->data['leaderboard_gol4_me'] = $this->app_model->leaderboard_gol4_me($npk);
			$this->data['my_rank'] = $this->app_model->leaderboard_gol4_rank();
		} else {
			$this->data['leaderboard_gol4'] = array();
			$this->data['leaderboard_gol4_me'] = array('my_point' => 0, 'rank' => 'Bad');
			$this->data['my_rank'] = array();
		}
		$this->data['visitors'] = $this->visitors();
		$this->load->view('app/index_leaderboard', $this->data);
	}

	public function dashboard_kj3()
	{
		$this->data['npk'] = $npk = $this->data['sess_userdata_pakopintar']['npk'];
		$this->data['check_leaderboard'] = $this->db->query("SELECT * FROM pakopintar_prod.schedule_class WHERE gol = 3")->num_rows();
		if ($this->data['check_leaderboard'] > 0) {
			$this->data['leaderboard_gol4'] = $this->app_model->leaderboard_gol3();
			$this->data['leaderboard_gol4_me'] = $this->app_model->leaderboard_gol3_me($npk);
			$this->data['my_rank'] = $this->app_model->leaderboard_gol3_rank();
		} else {
			$this->data['leaderboard_gol4'] = array();
			$this->data['leaderboard_gol4_me'] = array('my_point' => 0, 'rank' => 'Bad');
			$this->data['my_rank'] = array();
		}
		$this->data['visitors'] = $this->visitors();
		$this->load->view('app/index_leaderboard', $this->data);
	}

	public function dashboard_kj12()
	{
		$this->data['npk'] = $npk = $this->data['sess_userdata_pakopintar']['npk'];
		$this->data['check_leaderboard'] = $this->db->query("SELECT * FROM pakopintar_prod.schedule_class WHERE gol IN (1,2)")->num_rows();
		if ($this->data['check_leaderboard'] > 0) {
			$this->data['leaderboard_gol4'] = $this->app_model->leaderboard_gol12();
			$this->data['leaderboard_gol4_me'] = $this->app_model->leaderboard_gol12_me($npk);
			$this->data['my_rank'] = $this->app_model->leaderboard_gol12_rank();
		} else {
			$this->data['leaderboard_gol4'] = array();
			$this->data['leaderboard_gol4_me'] = array('my_point' => 0, 'rank' => 'Bad');
			$this->data['my_rank'] = array();
		}

		$this->data['visitors'] = $this->visitors();
		$this->load->view('app/index_leaderboard', $this->data);
	}

	public function dashboard_ats()
	{
		$this->data['check_leaderboard_12'] = $this->db->query("SELECT * FROM pakopintar_prod.schedule_class WHERE gol IN (1,2)")->num_rows();
		$this->data['check_leaderboard_3'] = $this->db->query("SELECT * FROM pakopintar_prod.schedule_class WHERE gol = 3")->num_rows();
		$this->data['check_leaderboard_4'] = $this->db->query("SELECT * FROM pakopintar_prod.schedule_class WHERE gol = 4")->num_rows();
		$this->data['leaderboard_gol12'] = $this->app_model->leaderboard_gol12();
		$this->data['leaderboard_gol3'] = $this->app_model->leaderboard_gol3();
		$this->data['leaderboard_gol4'] = $this->app_model->leaderboard_gol4();

		$this->data['visitors'] = $this->visitors();
		$this->load->view('app/index_leaderboard_ats', $this->data);
	}

	public function dash_other()
	{
		$this->data['visitors'] = $this->visitors();
		$this->load->view('app/pakoclass/index_other', $this->data);
	}

	public function dashboard_pmdp()
	{
		$this->data['npk'] = $npk = $this->data['sess_userdata_pakopintar']['npk'];

		$this->data['leaderboard_pmdp'] = $this->app_model->leaderboard_pmdp();
		$this->data['leaderboard_pmdp_me'] = $this->app_model->leaderboard_pmdp_me($npk);
		$this->data['my_rank'] = $this->app_model->leaderboard_pmdp_rank();
		$this->data['visitors'] = $this->visitors();
		$this->load->view('app/index_pmdp', $this->data);
	}
	public function dashboard_pmdp_2025()
	{
		$this->data['npk'] = $npk = $this->data['sess_userdata_pakopintar']['npk'];

		$this->data['leaderboard_pmdp'] = $this->app_model->leaderboard_pmdp_2025();
		$this->data['leaderboard_pmdp_me'] = $this->app_model->leaderboard_pmdp_me_2025($npk);
		$this->data['my_rank'] = $this->app_model->leaderboard_pmdp_rank_2025();
		$this->data['visitors'] = $this->visitors();
		$this->load->view('app/index_pmdp', $this->data);
	}

	public function tna_act_report_app()
	{
		$data['page_title'] = 'Approval Laporan Aktivitas Training - Pako Pintar';
		$data['menu_name'] = 'report';
		$data['page_view'] = "";
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		// $data['request_tna']	= $this->admin_model->get_report_tna_app();
		$query = "SELECT a.*, (select id from tna_request where kode_request = a.kode_request) idnya from tna_report a where a.status = 1";
		$data['request_tna'] = $this->db->query($query)->result_array();
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$npk = $this->data['sess_userdata_pakopintar']['npk'];

		$data['list_notifications'] = $this->db->query("SELECT * from notifications WHERE user_id = '$user_id'  limit 15")->result_array();
		$data['unread_notifications'] = $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$user_id'  ")->row()->n_unread;
		$this->load->view('app/tna_report_app', $data);
	}

	public function tna_act_report_app_act($val, $id_trx)
	{
		// $query_app = "UPDATE tna_report set status = $val where kode_request = (select kode_request from tna_request where id = $id_trx)";
		$query_app = "UPDATE tna_report set status = $val where id = $id_trx";
		$this->db->query($query_app);
		redirect('app/tna_act_report_app');
	}

	public function export_pdf_laporan_training_act($id_trx = null)
	{
		$array_month = array('', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');

		$query_header = "SELECT * FROM tna_report where id = $id_trx";
		$data_header = $this->db->query($query_header)->result_array();

		$query_emp = "SELECT * FROM tna_report_employee where kode_transaksi = '" . $data_header[0]['kode_transaksi'] . "'";
		$data_employee = $this->db->query($query_emp)->result_array();

		$query_dok = "SELECT * FROM tna_report_dokumentasi where kode_transaksi = '" . $data_header[0]['kode_transaksi'] . "'";
		$data_dok = $this->db->query($query_dok)->result_array();

		$data['data_header'] = $data_header;
		$data['data_employee'] = $data_employee;
		$data['data_dok'] = $data_dok;

		$this->load->view('admin/export_pdf23', $data);
	}

	public function myclass()
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];

		$this->data['list_my_class'] = $this->db->query(
			"SELECT
												b.*,
												a.status
											FROM enroll_class a,
											learning_class b
											where a.id_class = b.id
											and a.id_user = $user_id
										"
		)->result_array();

		$this->load->view('app/myclass', $this->data);
	}

	public function isi_enroll_progress()
	{
		// return false;
		$enroll = $this->db->query("
			SELECT * from enroll_class
		")->result_array();

		foreach ($enroll as $key => $value) {
			$v_id_class = $value['id_class'];
			$v_id_user = $value['id_user'];
			$v_id_enroll = $value['id'];


			$p_nama_kelas = $this->db->query("SELECT class_name from learning_class where id = $v_id_class ")->row()->class_name;
			$p_npk = $this->db->query("SELECT npk from users where id = $v_id_user ")->row()->npk;


			$id_enroll = $v_id_enroll;
			$id_class = $v_id_class;
			$id_user = $v_id_user;
			$class_name = $p_nama_kelas;
			$npk = $p_npk;


			// INSERT ENROLL PROGRESS
			$this->db->query(
				"INSERT INTO enroll_progress(id_user,enroll_id,class_id,class_name,npk,progress_name)
				values($id_user,$id_enroll,$id_class,'$class_name','" . $npk . "','PRETEST')
			"
			);

			$this->db->query(
				"INSERT INTO enroll_progress(id_user,enroll_id,class_id,class_name,npk,progress_name,class_materi_name,class_materi_id)
				SELECT
					$id_user,
					$id_enroll ,
					$id_class ,
					'$class_name',
					'" . $npk . "' ,
					'MATERI',
					cm.nama_materi,
					cm.id
				FROM class_materi cm
				WHERE cm.id_learning_class = $id_class
				ORDER BY cm.id asc
			"
			);

			$this->db->query(
				"INSERT INTO enroll_progress(id_user,enroll_id,class_id,class_name,npk,progress_name)
				values
					($id_user,$id_enroll,$id_class,'$class_name','" . $npk . "','POSTTEST'),
					($id_user,$id_enroll,$id_class,'$class_name','" . $npk . "','ASSIGNMENT'),
					($id_user,$id_enroll,$id_class,'$class_name','" . $npk . "','FEED_BACK')
			"
			);
		}
	}

	public function progress_idp()
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$this->data['page_view'] = "progress_assesment";

		$databanner = $this->db->query(
			"SELECT * 
FROM master_banner a 
WHERE gol = (
    SELECT CASE 
        WHEN u.is_pmdp = 'Y' THEN 'PMDP' 
        ELSE (
            SELECT b.grade 
            FROM pakopintar_prod.master_employee b 
            WHERE b.npk = u.username
            LIMIT 1
        ) 
    END 
    FROM users u 
    WHERE u.id = 11048
    LIMIT 1
) 
AND a.menu = 'progress_kelas' 
AND a.status != 0 
ORDER BY create_date DESC 
LIMIT 1;"
		)->result_array();

		if (count($databanner) > 0) {
			$this->data['banner_url'] = $databanner[0]['file'];
		} else {
			$this->data['banner_url'] = null;
		}

		$this->data['count_progress'] = $this->db->query(
			"SELECT
				sum( CASE WHEN STATUS IN (1,2,3) THEN 1 ELSE 0 END) on_going_class,
				sum( CASE WHEN STATUS = 4 then 1 ELSE 0 END ) finished_class,
				COUNT(id) total_class 
			FROM enroll_class ec
			WHERE id_user = '$user_id'
		"
		)->row_array();

		$querynya =
			"SELECT 
				a.kode_request, a.start_date, c.kode_competency, 
				c.name, (DATEDIFF(a.start_date,date(now()))) sisa_hari, 'INCOMING' jenis_kelas
			from idp_request a
			join idp_request_employee b on a.kode_request = b.kode_request
			join idp_request_competency c on a.kode_request = c.kode_request
			where b.npk = (select username from users where id = $user_id)
			and (DATEDIFF(a.start_date,date(now()))) between 1 and 7
			group by a.kode_request, c.kode_competency
			union all
			select 
				a.kode_request, a.start_date, c.kode_competency, 
				c.name, 5+(DATEDIFF(a.start_date,date(now()))) sisa_hari, 'ON GOING' jenis_kelas
			from idp_request a
			join idp_request_employee b on a.kode_request = b.kode_request
			join idp_request_competency c on a.kode_request = c.kode_request
			where b.npk = (select username from users where id = $user_id)
			and (5+(DATEDIFF(a.start_date,date(now())))) between 0 and 5
			group by a.kode_request, c.kode_competency
			union all
			select 
				a.kode_request, a.start_date, c.kode_competency, 
				c.name, 5+(DATEDIFF(a.start_date,date(now()))) sisa_hari, 'HISTORY' jenis_kelas
			from idp_request a
			join idp_request_employee b on a.kode_request = b.kode_request
			join idp_request_competency c on a.kode_request = c.kode_request
			where b.npk = (select username from users where id = $user_id)
			and (5+(DATEDIFF(a.start_date,date(now())))) < 0
			group by a.kode_request, c.kode_competency
		";

		$querynya =
			"SELECT a.*,
			DATEDIFF(date(now()),a.start_date) diff,
			(DATEDIFF(date(now()),a.start_date)),
			case
				when a.assignment_taken_date is not null then 'SELESAI'
				else
					case
						when (DATEDIFF(date(now()),a.start_date)) between 0 and 5 then 'ON GOING'
						when (DATEDIFF(a.start_date,date(now()))) between 1 and 7 then 'INCOMING'
						when (DATEDIFF(date(now()),a.start_date)) > 5 then 'HISTORY'
						else 'NOT SHOWING'
					end
			end jenis_kelas,
			case
				when (DATEDIFF(date(now()),a.start_date)) between 1 and 5 then 5-(DATEDIFF(date(now()),a.start_date))
				when (DATEDIFF(date(now()),a.start_date))+7 between 1 and 7 then (DATEDIFF(date(now()),a.start_date))*-1
				when (DATEDIFF(date(now()),a.start_date)) > 5 then (DATEDIFF(date(now()),a.start_date))
				else 0
			end sisa_hari
			from idp_request_result a
			where a.npk = (select username from users where id = $user_id)
			and (select c.status from idp_request c where c.kode_request = a.kode_request) = 10
		";
		$this->data['list_my_class'] = $this->db->query($querynya)->result_array();

		$this->load->view('app/progress_idp', $this->data);
	}

	public function progress_kelas_list()
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$this->data['page_view'] = "progress_kelas";


		$this->data['count_progress'] = $this->db->query(
			"SELECT
				sum( CASE WHEN STATUS IN (1,2,3) THEN 1 ELSE 0 END) on_going_class,
				sum( CASE WHEN STATUS = 4 then 1 ELSE 0 END ) finished_class,
				COUNT(id) total_class
			FROM enroll_class ec
			WHERE id_user = '$user_id'
		"
		)->row_array();


		$this->data['list_my_class'] = $this->db->query(
			"SELECT
				ep.enroll_id,
				ep.class_id,
				ep.class_name,
				ep.npk,
				MAX(ep.pretest_score) nilai_pretest,
				MAX(ep.posttest_score) nilai_posttest,
				MAX(ep.assignment_score) nilai_assignment,
				COUNT(ep.id) n_progress,
				sum( CASE WHEN ep.is_taken = 'Y' THEN 1 ELSE 0 END) current_progress,
				ROUND(sum( CASE WHEN ep.is_taken = 'Y' THEN 1 ELSE 0 END) / COUNT(ep.id) * 100) percentage,
				a.enroll_time creation_date,
				a.status
			FROM enroll_class a,
			enroll_progress ep
			where a.id_class = ep.class_id
			and a.id_user = $user_id
			AND a.id = ep.enroll_id
			GROUP BY
				ep.enroll_id,
				ep.class_id,
				ep.class_name,
				ep.npk 
		"
		)->result_array();

		$this->load->view('app/progress_kelas_list', $this->data);
	}

	public function progress_kelas()
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$this->data['page_view'] = "progress_kelas";

		$databanner = $this->db->query(
			"SELECT *
			from master_banner a
			where gol = 
			(
				select
					case
						when a.is_pmdp = 'Y' then 'PMDP'
						else
							(
								select b.grade
								from pakopintar_prod.master_employee b
								where b.npk = a.username
							)
					end grade
				from users a
				where id = $user_id
			)
			and a.menu = 'progress_kelas'
			and a.status != 0
			order by create_date desc limit 0
		"
		)->result_array();

		if (count($databanner) > 0) {
			$this->data['banner_url'] = $databanner[0]['file'];
		} else {
			$this->data['banner_url'] = null;
		}

		$this->data['count_progress'] = $this->db->query(
			"SELECT
						sum( CASE WHEN STATUS IN (1,2,3) THEN 1 ELSE 0 END) on_going_class,
						sum( CASE WHEN STATUS = 4 then 1 ELSE 0 END ) finished_class,
						COUNT(id) total_class,
						sum(case when status != 99 then 1 else 0 end) total_class1
					FROM enroll_class ec
					WHERE id_user = '$user_id'
				"
		)->row_array();

		$this->data['list_my_class'] = $this->db->query(
			"SELECT
				YEAR(q1.creation_date) tahun,
				q1.*,
				b.*,
				c.start_date, c.end_date,
				case
					when CURDATE() > c.start_date then 'red'
					when CURDATE() >= c.start_date AND CURDATE() <= c.end_date then 'green'
					when CURDATE() > c.end_date then 'red'
				END open_class,
				case
					when CURDATE() > c.start_date then 'fas fa-lock'
					when CURDATE() >= c.start_date AND CURDATE() >= c.end_date then 'fas fa-unlock'
					when CURDATE() > c.end_date then 'fas fa-lock'
				END class_icon
			FROM (
					SELECT
						ep.enroll_id,
						ep.class_id,
						ep.class_name,
						ep.npk,
						MAX(ep.pretest_score) nilai_pretest,
						MAX(ep.posttest_score) nilai_posttest,
						COUNT(ep.id) n_progress,
						sum( CASE WHEN ep.is_taken = 'Y' THEN 1 ELSE 0 END) current_progress,
						ROUND(sum( CASE WHEN ep.is_taken = 'Y' THEN 1 ELSE 0 END)/COUNT(ep.id)*100) percentage,
						a.enroll_time creation_date,
						a.status
					FROM enroll_class a,
					enroll_progress ep
					where a.id_class = ep.class_id
					and a.id_user = $user_id
					AND a.id = ep.enroll_id
					GROUP BY ep.enroll_id, ep.class_id, ep.class_name, ep.npk
				) q1,
			learning_class b
			LEFT JOIN schedule_class c ON c.id_class = b.id 
			AND c.user_id = $user_id
			WHERE q1.class_id = b.id
			GROUP BY class_id
			ORDER BY b.creation_date DESC
		"
		)->result_array();
		$this->load->view('app/progress_kelas', $this->data);
	}
	public function progress_package()
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$this->data['page_view'] = "progress_package";

		$this->data['list_package'] = $this->app_model->get_list_package();
		$package_class_detail = $this->app_model->get_list_package_class();
		$seen = [];
		$list_class = [];

		foreach ($package_class_detail as $row) {
			$key = $row['class_id'] . '|' . $row['package_id']; // Create a unique key
			if (!isset($seen[$key])) {
				$seen[$key] = true;
				$list_class[] = $row;
			}
		}
		// $this->data['package_assignment_list'] = $list_class;
		$this->data['package_class_list'] = $list_class;
		$this->data['package_class_detail'] = $package_class_detail;
		$this->load->view('app/progress_package', $this->data);
	}

	public function cari_kelas()
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$dept_name = $this->data['sess_userdata_pakopintar']['dept_name'];
		$dept_id = $this->data['sess_userdata_pakopintar']['dept_id'];
		$npk = $this->data['sess_userdata_pakopintar']['npk'];
		$grade = $this->data['sess_userdata_pakopintar']['grade'];
		$grade = substr($grade, 0, 1);
		$this->data['is_access'] = $this->data['sess_userdata_pakopintar']['is_access'];
		$this->data['page_view'] = "cari_kelas";

		// Variabel filter pencarian
		$where_nama_kelas = $this->input->get('search');
		$where_category   = $this->input->get('category');
		$where_skill      = $this->input->get('skill');
		$where_dept       = $this->input->get('basic');
		$where_trainer    = $this->input->get('trainer');

		// Kirim ke view untuk set value dropdown
		$this->data['where_nama_kelas'] = $where_nama_kelas;
		$this->data['where_category']   = $where_category;
		$this->data['where_skill']      = $where_skill;
		$this->data['where_dept']       = $where_dept;
		$this->data['where_trainer']    = $where_trainer;

		$ip = $this->db->query("select * from master_dept where id = $dept_id and is_package = 'Y' ")->row_array();
		if (!empty($ip)) {
			$this->data['list_all_class'] = $this->db->query("
			select distinct c.*
			from learning_package_hd a,
				learning_package_detail b,
				learning_class c
			where a.id = b.package_id
				and b.class_id = c.id
				and c.is_publish = 'Y'
				and c.is_package = 'Y'
				and a.dept = $dept_id
				and c.id not in (
					select id_class from enroll_class where id_user = $user_id
				)
			order by c.class_name
		")->result_array();

			$this->load->view('app/cari_kelas_package', $this->data);
		} else {
			$this->data['datamp'] = $this->db->query("SELECT * FROM master_employee WHERE npk = '" . $npk . "'")->row();
			$this->data['list_dept'] = $this->db->query("SELECT id, nama_dept from master_dept where nama_dept <> '-' ")->result_array();
			$this->data['list_trainer'] = $this->db->query("
			SELECT lc.trainer, me.nama
			FROM learning_class lc
			LEFT JOIN master_employee me ON lc.trainer = me.npk
			GROUP BY lc.trainer, me.nama
		")->result_array();

			$this->data['list_my_class'] = $this->db->query("
			SELECT b.*, a.status
			FROM enroll_class a
			JOIN learning_class b ON a.id_class = b.id
			WHERE a.id_user = $user_id
		")->result_array();

			// Query utama berdasarkan grade
			$sql_where = "WHERE 1=1 AND lc.is_publish = 'Y' ";

			if (!empty($where_nama_kelas)) {
				$sql_where .= "AND lc.class_name LIKE '%$where_nama_kelas%' ";
			}
			if (!empty($where_category)) {
				$sql_where .= "AND lc.class_category LIKE '%$where_category%' ";
			}
			if (!empty($where_skill)) {
				$sql_where .= "AND lc.skill LIKE '%$where_skill%' ";
			}
			if (!empty($where_dept)) {
				$sql_where .= "AND lc.dept = '$where_dept' ";
			}
			if (!empty($where_trainer)) {
				$sql_where .= "AND lc.trainer = '$where_trainer' ";
			}

			if (!empty($grade)) {
				if ($grade == 4 || $grade == 5 || $grade == 8) {
					$this->data['list_all_class'] = $this->db->query("
					SELECT sq1.*
					FROM (
						SELECT lc.*, COUNT(mkg.golongan) total_golongan,
						CASE
							WHEN mkg.golongan IN ('4','4A','4B','4C','4D','4E','4F', '6') THEN 'GOLONGAN 4'
							ELSE 'GOLONGAN 3'
						END status_kelas
						FROM learning_class lc
						LEFT JOIN map_kelas_golongan mkg ON lc.id = mkg.id_class
						$sql_where
						AND lc.dept = 999
						GROUP BY lc.id
					) sq1
					WHERE sq1.status_kelas = 'GOLONGAN 4'
					ORDER BY sq1.creation_date DESC
				")->result_array();
				} else {
					$this->data['list_all_class'] = $this->db->query("
					SELECT sq1.*
					FROM (
						SELECT lc.*, COUNT(mkg.golongan) total_golongan,
						CASE
							WHEN mkg.golongan IN ('4','4A','4B','4C','4D','4E','4F') THEN 'GOLONGAN 4'
							ELSE 'GOLONGAN 3'
						END status_kelas
						FROM learning_class lc
						LEFT JOIN map_kelas_golongan mkg ON lc.id = mkg.id_class
						$sql_where
						AND lc.dept = 999
						GROUP BY lc.id
					) sq1
					WHERE sq1.status_kelas = 'GOLONGAN 3'
					ORDER BY sq1.creation_date DESC
				")->result_array();
				}
			} else {
				// Default (non-grade), berdasarkan dept
				$this->data['list_all_class'] = $this->db->query("
				SELECT lc.*
				FROM learning_class lc
				$sql_where
				AND lc.id NOT IN (SELECT id_class FROM enroll_class WHERE id_user = $user_id)
				AND lc.dept = $dept_id
			")->result_array();
			}

			// Tambahkan kelas personal
			$list_personal = $this->db->query("
			SELECT lc.*
			FROM learning_class lc
			WHERE lc.id NOT IN (SELECT id_class FROM enroll_class WHERE id_user = $user_id)
			AND lc.is_publish = 'Y'
			AND lc.private_emp LIKE '%$npk%'
		")->result_array();

			$this->data['list_all_class'] = array_merge($this->data['list_all_class'], $list_personal);

			$this->load->view('app/cari_kelas', $this->data);
		}
	}

	// public function dashboard_old()
	// {
	// 	$this->data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
	// 	$user_id				= $this->data['sess_userdata_pakopintar']['id'];

	// 	$this->data['list_my_class'] = $this->db->query("
	// 		SELECT
	// 			b.*,
	// 			a.status
	// 		FROM enroll_class a,
	// 		 learning_class b
	// 		where 
	// 			a.id_class = b.id AND
	// 			a.status = 2 AND 
	// 			a.id_user = $user_id 

	// 	")->result_array();

	// 	$this->load->view('app/dashboard', $this->data);
	// }




	// public function fix_error_kelas()
	// {
	// 	$qq = $this->db->query("
	// 		SELECT
	// 			q1.*,
	// 			b.*
	// 		FROM (
	// 			SELECT
	// 				ep.enroll_id,
	// 				ep.class_id,
	// 				ep.class_name,
	// 				ep.npk,
	// 				a.approved_date,
	// 				MAX(ep.pretest_score) nilai_pretest,
	// 				MAX(ep.posttest_score) nilai_posttest,
	// 				COUNT(ep.id) n_progress,
	// 				sum( CASE WHEN ep.is_taken = 'Y' THEN 1 ELSE 0 END) current_progress,
	// 				ROUND(sum( CASE WHEN ep.is_taken = 'Y' THEN 1 ELSE 0 END) / COUNT(ep.id) * 100) percentage,
	// 				a.enroll_time creation_date,
	// 				a.status
	// 			FROM enroll_class a,
	// 			 enroll_progress ep
	// 			where a.id_class = ep.class_id

	// 			AND a.id = ep.enroll_id
	// 			GROUP BY
	// 			ep.enroll_id,
	// 				ep.class_id,
	// 				ep.class_name,
	// 				ep.npk 

	// 		) q1,
	// 		learning_class b
	// 		where q1.class_id = b.id
	// 		 -- AND q1.enroll_id = 23
	// 		AND q1.class_id = 2

	// 	")->result_array();

	// 	foreach ($qq as $key => $value) {
	// 		$c_id = $value['enroll_id'];

	// 		if ($value['approved_date'] == '') {
	// 			$this->db->query("UPDATE enroll_class SET status = 1 where id = $c_id ");
	// 		} else if ($value['percentage'] == 0) {
	// 			$this->db->query("UPDATE enroll_class SET status = 2 where id = $c_id ");
	// 		} else if ($value['percentage'] > 0 && $value['percentage'] < 100) {
	// 			$this->db->query("UPDATE enroll_class SET status = 3 where id = $c_id ");
	// 		} else if ($value['percentage'] == 100) {
	// 			$this->db->query("UPDATE enroll_class SET status = 4 where id = $c_id ");
	// 		}
	// 	}
	// }


	public function kelas($enroll_id = null)
	{
		if ($enroll_id == null) {
			redirect('app/progress_kelas');
		}

		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$npk = $this->data['sess_userdata_pakopintar']['npk'];
		$this->data['enroll_id'] = $enroll_id;
		$this->data['page_view'] = "progress_kelas";
		$enroll_detail = $this->db->query("SELECT * from enroll_class WHERE id = '$enroll_id' ")->row_array();
		$this->data['enroll_detail'] = $enroll_detail;
		$id_class = $enroll_detail['id_class'];
		$this->data['detail_kelas'] = $this->db->query("
														select a.*, b.display_name nama_trainer
														from pakopintar_prod.learning_class a
														join pakopintar_prod.users b on b.npk = a.trainer
														where a.id = $id_class
													")->row_array();

		// CEK TIME KELAS QUARTAL
		$check_class = $this->app_model->check_propertise_class($id_class, $user_id);
		if (isset($check_class)) {
			if ($check_class['date_now'] < $check_class['start_date']) {
				$this->session->set_flashdata('error', 'Belum saatnya kelas dikerjakan.');
				redirect('app/progress_kelas');
			} elseif ($check_class['date_now'] > $check_class['start_date'] && $check_class['date_now'] > $check_class['end_date']) {
				$this->session->set_flashdata('error', 'Batas waktu pengerjaan telah selesai.');
				redirect('app/progress_kelas');
			}
		}

		$this->data['class_name'] = strtolower(str_replace(' ', '-', $this->data['detail_kelas']['class_name']));
		$this->data['rating_class'] = $this->app_model->rating_class($id_class);
		$this->data['qty_enroll_class'] = $this->db->query("SELECT COUNT(id) qty FROM enroll_class WHERE id_class = $id_class ")->row()->qty;
		$this->data['progress_materi'] = $this->app_model->get_progress_materi($enroll_id);
		// $this->data['progress_pengayaan'] 	= $this->app_model->get_progress_pengayaan($enroll_id);
		$this->data['progress_posttest'] = $this->app_model->get_progress_posttest($enroll_id);
		$this->data['progress_assignment'] = $this->app_model->get_progress_assignment($enroll_id);
		$this->data['progress_feedback'] = $this->app_model->get_progress_feedback($enroll_id);
		$this->data['progress_kelas'] = $this->app_model->get_progress_kelas($enroll_id);


		$this->data['tag_aspek'] = $this->db->query("
													SELECT ma.id, ma.nama_aspek
													FROM learning_class lc
													LEFT JOIN map_kelas_aspek mka ON lc.id = mka.id_class
													LEFT JOIN master_aspek ma ON mka.id_aspek = ma.id
													WHERE id_class = $id_class
												")->result_array();
		if (!empty($this->data['progress_assignment']['test_score'])) {
			$this->load->view('app/kelas', $this->data);
		} else {
			$this->load->view('app/kelas_package', $this->data);
		}
	}

	public function view_kelas($pstring = null, $class_id = null)
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$this->data['id_class'] = $class_id;
		$this->data['page_view'] = "cari_kelas";
		$this->data['detail_kelas'] = $this->db->query("SELECT lc.*,f_get_name_by_npk(lc.trainer) nama_trainer FROM learning_class lc WHERE lc.id = '$class_id'")->row_array();
		$this->data['class_name'] = strtolower(str_replace(' ', '-', $this->data['detail_kelas']['class_name']));
		$this->data['enroll_detail'] = $this->db->query("SELECT * from enroll_class where id_class = $class_id and id_user = $user_id")->row_array();
		$this->data['enroll_id'] = isset($this->data['enroll_detail']) ? $this->data['enroll_detail']['id'] : 0;
		$this->data['check_enroll_class'] = $this->db->query("SELECT * FROM enroll_class a WHERE a.id_user = $user_id AND id_class = $class_id")->num_rows();

		// DETAIL PREKETEK
		$this->data['tag_aspek'] = $this->db->query(
			"SELECT
				ma.id,
				ma.nama_aspek
			FROM  learning_class lc
			LEFT JOIN map_kelas_aspek mka ON lc.id = mka.id_class
			LEFT JOIN master_aspek ma ON mka.id_aspek = ma.id
			WHERE id_class = $class_id
		"
		)->result_array();

		$this->data['qty_enroll_class'] = $this->db->query(
			"SELECT count(id) qty
				FROM enroll_class
				WHERE id_class = $class_id 
			"
		)->row()->qty;

		$this->data['materi'] = $this->db->query("SELECT * FROM class_materi WHERE id_learning_class = '$class_id'")->result_array();
		$this->load->view('app/view_kelas', $this->data);
	}

	/*
		  public function class_d($enroll_id = null)
		  {
			  $this->data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
			  $user_id 	= $this->data['sess_userdata_pakopintar']['id'];
			  $this->data['enroll_id'] = $enroll_id;

			  // var_dump($this->data['enroll_id']); 

			  // $this->data['pretest'] 		= $this->db->query("SELECT * from pretest where test_type = 'pretest'")->row_array();
			  // $this->data['posttest'] 		= $this->db->query("SELECT * from pretest where test_type = 'posttest'")->row_array();
			  // $this->data['detail_kelas'] 	= $this->db->query("SELECT * from learning_class where id = (select id_class from enroll_class where id = $enroll_id ) ")->row_array();
			  $this->data['detail_kelas'] 	= $this->db->query("SELECT * from learning_class where id = '$enroll_id' ")->row_array();
			  $id_class = $this->data['detail_kelas']['id'];


			  $this->data['pretest']	= $this->db->query("SELECT * from activity_test where id_user = $user_id and enroll_id = $enroll_id and test_type = 'PRETEST'")->result_array();
			  $this->data['posttest']	= $this->db->query("SELECT * from activity_test where id_user = $user_id and enroll_id = $enroll_id and test_type = 'POSTTEST'")->result_array();

			  // mas ini komen dulu yah buat kebutuhan dummy ------------------------------------------- 

			  // $this->data['materi']		= $this->db->query("
			  // 								SELECT
			  // 									ec.*,
			  // 									cm.id id_materi,
			  // 									cm.nama_materi,
			  // 									cm.durasi,
			  // 									cm.source,
			  // 									cm.file_path,
			  // 									am.taken_date,
			  // 									am.finish_date,
			  // 									(CASE WHEN am.finish_date IS NULL THEN 'N' ELSE 'Y' END) is_watched
			  // 								FROM enroll_class ec
			  // 								LEFT JOIN class_materi cm ON cm.id_learning_class = ec.id_class
			  // 								LEFT JOIN activity_materi am ON ( ec.id = am.enroll_id AND cm.id = am.id_materi AND cm.id_learning_class = am.id_class )
			  // 								WHERE ec.id =  '$enroll_id'
			  // 							")->result_array();


			  // video condition

			  // foreach ($this->data['materi'] as $key => $value) {


			  // 	if ($key == 0) {

			  // 		if (count($this->data['pretest']) > 0) {
			  // 			$this->data['materi'][$key]['is_watched_prev'] = 'Y';
			  // 		}else{
			  // 			$this->data['materi'][$key]['is_watched_prev'] = 'N';
			  // 		}
			  // 	}else{
			  // 		if ($this->data['materi'][$key-1]['finish_date'] != '') {
			  // 			$this->data['materi'][$key]['is_watched_prev'] = 'Y';
			  // 		}else{
			  // 			$this->data['materi'][$key]['is_watched_prev'] = 'N';
			  // 		}
			  // 	}


			  // }

			  $this->data['materi']		= $this->db->query("SELECT * FROM class_materi WHERE id_learning_class = '$enroll_id'")->result_array();




			  $this->data['is_pretest'] 	= count($this->data['pretest']) > 0 ? true : false;
			  $this->data['is_posttest'] 	= count($this->data['posttest']) > 0 ? true : false;
			  // $this->data['is_materi'] 		= $this->db->query("SELECT * from class_materi where ")->num_rows() > 0 ? true : false;
			  $this->data['is_materi'] = 1;
			  // $this->data['is_score_assignment'] = $this->db->query("SELECT * from assignment_score where id_class = 2 and id_user = 1")->num_rows() > 0 ? true : false;
			  // $this->data['score_assignment'] = $this->db->query("SELECT * from assignment_score where id_class = 2 and id_user = 1")->row_array();

			  $this->load->view('app/class_d', $this->data);
		  }*/

	public function quiz($enroll_id = null, $p_test = null)
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$this->data['detail_kelas'] = $this->db->query("SELECT * from learning_class where id = (select id_class from enroll_class where id = $enroll_id ) ")->row_array();
		$id_class = $this->data['detail_kelas']['id'];
		$this->data['enroll_id'] = $enroll_id;

		$this->data['pretest'] = $this->db->query("SELECT * from pretest")->result_array();

		// mas aan ini nambahin ----------------
		$_param = $this->input->get('test');
		if ($_param == 'pretest') {
			$this->load->view('app/quiz', $this->data);
		} elseif ($_param == 'posttest') {
			$this->load->view('app/quiz_posttest', $this->data);
		}
	}

	/*
		  public function pretest_old($enroll_id = null, $p_test = null)
		  {
			  $this->data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
			  $user_id 									= $this->data['sess_userdata_pakopintar']['id'];
			  $this->data['detail_kelas'] 				= $this->db->query("SELECT * from learning_class where id = (select id_class from enroll_class where id = $enroll_id ) ")->row_array();
			  $id_class 									= $this->data['detail_kelas']['id'];
			  $this->data['enroll_id'] 					= $enroll_id;
			  $this->data['jenis_test']					= 'pretest';
			  $this->data['list_soal']					= $this->db->query("SELECT * from soal where id_learning_class = '$id_class' and jenis_soal = 'PRETEST' ")->result_array();
			  $this->data['total_soal']					= $this->db->query("SELECT count(id_soal) total_soal from soal where id_learning_class = '$id_class' and jenis_soal = 'PRETEST' ")->row()->total_soal;

			  // mas aan ini nambahin ----------------
			  $_param = $this->input->get('test');


			  if (!empty($_POST)) {
				  $n_benar 		= 0;
				  $n_salah 		= 0;
				  $total_soal		= $this->data['total_soal'];

				  foreach ($_POST as $key => $value) {
					  $id_soal 		= explode("_", $key)[1];
					  $jawaban_user 	= $value;
					  $jawaban_benar 	= $this->db->query("SELECT jawaban from soal where id_learning_class = '$id_class' and jenis_soal = 'PRETEST' and id_soal = '$id_soal' ")->row()->jawaban;



					  if (strtoupper($jawaban_user) == strtoupper($jawaban_benar)) {
						  $n_benar++;
					  } else {
						  $n_salah++;
					  }
				  }

				  $this->data['nilai'] = ($n_benar / $total_soal) * 100;
				  // $this->data['nilai']  = 85;

				  $this->load->view('app/result_pretest', $this->data);
				  return false;
			  }


			  $this->load->view('app/quiz_page_pretest', $this->data);
		  }*/

	public function pretest($enroll_id = null, $p_test = null)
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$npk = $this->data['sess_userdata_pakopintar']['npk'];
		$this->data['detail_kelas'] = $this->db->query("SELECT * from learning_class where id = (select id_class from enroll_class where id = $enroll_id ) ")->row_array();
		$id_class = $this->data['detail_kelas']['id'];
		$this->data['page_view'] = "progress_kelas";
		$this->data['enroll_id'] = $enroll_id;
		$this->data['jenis_test'] = 'pretest';
		$this->data['list_soal'] = $this->db->query("SELECT * from soal where id_learning_class = '$id_class' and jenis_soal = 'PRETEST'  ORDER BY RAND() ")->result_array();
		$this->data['total_soal'] = $this->db->query("SELECT count(id_soal) total_soal from soal where id_learning_class = '$id_class' and jenis_soal = 'PRETEST' ")->row()->total_soal;
		$this->data['url_kelas'] = base_url('app/kelas/') . $enroll_id;

		//CHECK IF PRETEST IS DONE
		$q_cek = $this->db->query("SELECT count(1) is_pretest from activity_test where test_type = 'PRETEST' and enroll_id = '$enroll_id'  ")->row()->is_pretest;
		if ($q_cek == 0) {
			// mas aan ini nambahin ----------------
			$_param = $this->input->get('test');
			// set start test date
			$this->db->query("UPDATE enroll_progress set start_date = CURRENT_TIMESTAMP() where enroll_id = $enroll_id and progress_name = 'PRETEST' ");

			if (!empty($_POST)) {
				$n_benar = 0;
				$n_salah = 0;
				$total_soal = $this->data['total_soal'];
				foreach ($_POST as $key => $value) {
					$id_soal = explode("_", $key)[1];
					$jawaban_user = $value;
					$jawaban_benar = $this->db->query("SELECT jawaban from soal where id_learning_class = '$id_class' and jenis_soal = 'PRETEST' and id_soal = '$id_soal' ")->row()->jawaban;
					if (strtoupper($jawaban_user) == strtoupper($jawaban_benar)) {
						$n_benar++;
					} else {
						$n_salah++;
					}
				}
				$this->data['nilai'] = ($n_benar / $total_soal) * 100;
				$nilai = $this->data['nilai'];

				$this->db->query("
					INSERT INTO activity_test (npk_user,enroll_id,test_type,creation_date,score,min_score,status)
					VALUES(
						'" . $npk . "',
						$enroll_id,
						'PRETEST',
						now(),
						$nilai,
						80,
						'PRETEST PASSED'
					)
				");

				//UPDATE ENROLL PROGRESS
				$this->db->query("UPDATE enroll_progress set is_taken = 'Y' , pretest_score = $nilai, finish_date = CURRENT_TIMESTAMP() where enroll_id = $enroll_id and progress_name = 'PRETEST' ");
				// $this->data['nilai']  = 85;
				redirect('app/result_pretest/' . $enroll_id);
				// $this->load->view('app/result_pretest',$this->data);
				return false;
			}
			$this->load->view('app/quiz_page_pretest', $this->data);
		} else {
			redirect('app/result_pretest/' . $enroll_id);
		}
	}

	public function idp_test($enroll_id = null)
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$npk = $this->data['sess_userdata_pakopintar']['npk'];
		$this->data['detail_kelas'] = $this->db->query("SELECT * from idp_assignment where kode_competency = '$enroll_id' ")->row_array();
		// $id_class 							= $this->data['detail_kelas']['id'];
		$this->data['enroll_id'] = $enroll_id;
		$this->data['jenis_test'] = 'pretest';
		$this->data['list_soal'] = $this->db->query("
			SELECT * 
			from idp_assignment a
			where a.kode_competency = (select c.kode_competency from idp_request_result c where c.id = $enroll_id )  
			ORDER BY RAND() limit 20
		")->result_array();
		$this->data['total_soal'] = $this->db->query("
			select count(aa.id_soal) total_soal
			from(
				SELECT * 
				from idp_assignment a
				where a.kode_competency = (select c.kode_competency from idp_request_result c where c.id = $enroll_id )  
				ORDER BY RAND() limit 20
			) aa
		")->row()->total_soal;
		// $this->data['url_kelas']					= base_url('app/kelas/') . strtolower(str_replace(' ', '-', $this->data['detail_kelas']['class_name'])) . '/' . $enroll_id;

		//CHECK IF PRETEST IS DONE
		$q_cek = $this->db->query("select assignment_taken_date from idp_request_result where id = $enroll_id")->row()->assignment_taken_date;
		$q_cek2 = $this->db->query("select assignment_taken_date_end from idp_request_result where id = $enroll_id")->row()->assignment_taken_date_end;

		if ($q_cek == null && $q_cek2 == null) {

			$this->db->query("UPDATE idp_request_result set assignment_taken_date = now() , score = 0 where id = $enroll_id");

			$this->load->view('app/idp_pretest', $this->data);
			// echo "sini kan";
			// mas aan ini nambahin ----------------
			$_param = $this->input->get('test');

			// set start test date
			// $this->db->query("UPDATE enroll_progress set start_date = CURRENT_TIMESTAMP() where enroll_id = $enroll_id and progress_name = 'PRETEST' ");
		} else if ($q_cek != null && $q_cek2 == null) {
			if (!empty($_POST)) {
				$n_benar = 0;
				$n_salah = 0;
				$total_soal = $this->data['total_soal'];

				foreach ($_POST as $key => $value) {
					$id_soal = explode("_", $key)[1];
					$jawaban_user = $value;
					// $jawaban_benar 	= $this->db->query("SELECT jawaban from soal where id_learning_class = '$id_class' and jenis_soal = 'PRETEST' and id_soal = '$id_soal' ")->row()->jawaban;

					$jawaban_benar = $this->db->query("
						SELECT jawaban
						from idp_assignment a
						where  a.id_soal = '$id_soal' 
					")->row()->jawaban;

					if (strtoupper($jawaban_user) == strtoupper($jawaban_benar)) {
						$n_benar++;
					} else {
						$n_salah++;
					}
				}

				$this->data['nilai'] = ($n_benar / $total_soal) * 100;
				$nilai = $this->data['nilai'];

				// $this->db->query("
				// 	INSERT INTO activity_test (npk_user,enroll_id,test_type,creation_date,score,min_score,status)
				// 	VALUES(
				// 		'$npk',
				// 		$enroll_id,
				// 		'PRETEST',
				// 		now(),
				// 		$nilai,
				// 		80,
				// 		'PRETEST PASSED'
				// 	)
				// ");

				//UPDATE ENROLL PROGRESS
				$this->db->query("UPDATE idp_request_result set assignment_taken_date_end = now() , score = $nilai where id = $enroll_id");

				// $this->data['nilai']  = 85;
				// redirect('app/result_pretest/' . $enroll_id);
				// $this->load->view('app/idp_result',$this->data);
				redirect('app/result_idp_test/' . $enroll_id);
				return false;
			}
			redirect('app/result_idp_test/' . $enroll_id);
		} else {
			redirect('app/result_idp_test/' . $enroll_id);
		}
	}

	function result_idp_test($enroll_id = null)
	{
		$data_test = $this->db->query("
			select *
			from idp_request_result a
			join list_competency b on a.kode_competency = b.kode_transaksi
			where a.id = $enroll_id
		")->result_array();

		if (count($data_test) == 0 || $enroll_id === NULL) {
			echo "invalid";
		} else {
			$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
			$user_id = $this->data['sess_userdata_pakopintar']['id'];
			$npk = $this->data['sess_userdata_pakopintar']['npk'];
			$this->data['detail_kelas'] = $this->db->query("SELECT * from learning_class where id = (select id_class from enroll_class where id = $enroll_id ) ")->row_array();
			$id_class = $this->data['detail_kelas']['id'];
			$this->data['enroll_id'] = $enroll_id;
			$this->data['jenis_test'] = 'pretest';
			$this->data['url_kelas'] = base_url('app/kelas/') . $enroll_id;
			$this->data['nilai'] = $data_test[0]['score'];

			$this->load->view('app/result_idp', $this->data);
		}
	}

	function result_pretest($enroll_id = null)
	{
		$this->data['page_view'] = "progress_kelas";

		$data_test = $this->db->query("
			SELECT * FROM activity_test
			WHERE enroll_id = $enroll_id
			AND test_type = 'PRETEST'
		")->result_array();

		if (count($data_test) == 0 || $enroll_id === NULL) {
			echo "invalid";
		} else {
			$this->data['status_test'] = $data_test[0]['status'];
			$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
			$user_id = $this->data['sess_userdata_pakopintar']['id'];
			$npk = $this->data['sess_userdata_pakopintar']['npk'];
			$this->data['detail_kelas'] = $this->db->query("SELECT * from learning_class where id = (select id_class from enroll_class where id = $enroll_id ) ")->row_array();
			$id_class = $this->data['detail_kelas']['id'];
			$this->data['enroll_id'] = $enroll_id;
			$this->data['jenis_test'] = 'posttest';
			$this->data['url_kelas'] = base_url('app/kelas/') . $enroll_id;
			$this->data['nilai'] = $data_test[0]['score'];
			$this->load->view('app/result_pretest', $this->data);
		}
	}

	function result_posttest($enroll_id = null)
	{

		$data_test = $this->db->query("
			SELECT *, count(1) total_test, max(score) max_score FROM activity_test
			WHERE enroll_id = $enroll_id
			AND test_type = 'POST TEST'
		")->result_array();

		if (count($data_test) == 0 || $enroll_id == NULL) {
			echo "invalid";
		} else {
			$this->data['status_test'] = $data_test[0]['status'];
			$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
			$user_id = $this->data['sess_userdata_pakopintar']['id'];
			$npk = $this->data['sess_userdata_pakopintar']['npk'];
			$this->data['detail_kelas'] = $this->db->query("SELECT * from learning_class where id = (select id_class from enroll_class where id = $enroll_id ) ")->row_array();
			$id_class = $this->data['detail_kelas']['id'];
			$this->data['enroll_id'] = $enroll_id;
			$this->data['jenis_test'] = 'posttest';
			$this->data['url_kelas'] = base_url('app/kelas/') . $enroll_id;

			$this->data['nilai'] = $data_test[0]['max_score'];
			$this->data['page_view'] = "progress_kelas";
			$this->data['count_test'] = $data_test[0]['total_test'];

			$this->load->view('app/result_posttest', $this->data);
		}
	}

	public function pengayaan($enroll_id)
	{
		$data['page_view'] = "progress_kelas";
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['enroll_id'] = $enroll_id;
		$data['jenis_test'] = 'pengayaan';
		$data['url_kelas'] = base_url('app/kelas/') . $enroll_id;
		$data['dtl_pengayaan'] = $this->db->query("select start_date from enroll_progress where progress_name = 'PENGAYAAN' and enroll_id = $enroll_id ")->row()->start_date;

		// $q_cek = $this->db->query("SELECT count(1) is_pretest FROM activity_test WHERE test_type = 'POST TEST' and enroll_id = '$enroll_id'")->row()->is_pretest;

		if (!empty($_POST)) {
			$tgl = $_POST['tanggal_pengayaan'] . ' ' . $_POST['jam_pengayaan'] . ':00';
			$this->db->query("update enroll_progress set pengayaan_submited = 'Y' where enroll_id = $enroll_id");
			$this->db->query("update enroll_progress set start_date = '$tgl', finish_date = '$tgl', is_taken = 'Y'  where progress_name = 'PENGAYAAN' and enroll_id = $enroll_id");
			redirect('app/kelas/' . $enroll_id);
		}

		$this->load->view('app/pengayaan', $data);
	}

	public function posttest($enroll_id)
	{

		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$npk = $this->data['sess_userdata_pakopintar']['npk'];
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$this->data['detail_kelas'] = $this->db->query("SELECT * FROM learning_class WHERE id = (SELECT id_class FROM enroll_class WHERE id = $enroll_id ) ")->row_array();
		$id_class = $this->data['detail_kelas']['id'];
		$this->data['enroll_id'] = $enroll_id;
		$this->data['jenis_test'] = 'pretest';
		$this->data['page_view'] = "progress_kelas";
		$this->data['list_soal'] = $this->db->query("SELECT * from soal where id_learning_class = '$id_class' and jenis_soal = 'POSTTEST' ORDER BY RAND() ")->result_array();
		$this->data['total_soal'] = $this->db->query("SELECT count(id_soal) total_soal from soal where id_learning_class = '$id_class' and jenis_soal = 'POSTTEST' ")->row()->total_soal;
		$this->data['url_kelas'] = base_url('app/kelas/') . $enroll_id;

		$q_cek = $this->db->query("SELECT count(1) is_pretest FROM activity_test WHERE test_type = 'POST TEST' and enroll_id = '$enroll_id'")->row()->is_pretest;

		// echo $q_cek;
		// return false;


		if ($q_cek == 0) {
			// $_param = $this->input->get('test');

			if (!empty($_POST)) {
				$n_benar = 0;
				$n_salah = 0;
				$total_soal = $this->data['total_soal'];

				foreach ($_POST as $key => $value) {
					$id_soal = explode("_", $key)[1];
					$jawaban_user = $value;
					$jawaban_benar = $this->db->query("SELECT jawaban from soal where id_learning_class = '$id_class' and jenis_soal = 'POSTTEST' and id_soal = '$id_soal' ")->row()->jawaban;

					if (strtoupper($jawaban_user) == strtoupper($jawaban_benar)) {
						$n_benar++;
					} else {
						$n_salah++;
					}
				}

				$this->data['nilai'] = ($n_benar / $total_soal) * 100;
				$nilai = $this->data['nilai'];

				if ($nilai < 80) {
					$v_status = 'POST TEST TRIAL #1';
				} else {
					$v_status = 'POST TEST PASSED';
				}

				$this->db->query("
					INSERT INTO activity_test (npk_user,enroll_id,test_type,creation_date,score,min_score,status)
					VALUES('$npk', $enroll_id, 'POST TEST', NOW(), $nilai, 80, '$v_status' )
				");

				//UPDATE ENROLL PROGRESS
				$this->db->query("UPDATE enroll_progress SET posttest_score = $nilai, finish_date = CURRENT_TIMESTAMP() WHERE enroll_id = $enroll_id and progress_name = 'POSTTEST' ");

				// FIRST POSTTEST LANGSUNG ASSIGNMENT
				// if ($nilai  >= 80) {
				$this->db->query("UPDATE enroll_progress SET is_taken = 'Y' WHERE enroll_id = $enroll_id AND progress_name = 'POSTTEST' ");
				// }

				redirect('app/result_posttest/' . $enroll_id);
				return false;
			}

			$this->load->view('app/quiz_page_posttest', $this->data);
		} elseif ($q_cek > 1 || $q_cek <= 2) {

			$q_cek2 = $this->db->query("SELECT * FROM activity_test WHERE test_type = 'POST TEST' AND enroll_id = '$enroll_id' ")->row_array();
			$id_test = $q_cek2['id'];

			// 30358

			if ($q_cek2['status'] == 'POST TEST PASSED') {
				redirect('app/result_posttest/' . $enroll_id);
			}

			if ($q_cek == 2) {
				redirect('app/result_posttest/' . $enroll_id);
			}

			$_param = $this->input->get('test');

			if (!empty($_POST)) {
				$n_benar = 0;
				$n_salah = 0;
				$total_soal = $this->data['total_soal'];

				foreach ($_POST as $key => $value) {
					$id_soal = explode("_", $key)[1];
					$jawaban_user = $value;
					$jawaban_benar = $this->db->query("SELECT jawaban from soal where id_learning_class = '$id_class' and jenis_soal = 'POSTTEST' and id_soal = '$id_soal' ")->row()->jawaban;

					if (strtoupper($jawaban_user) == strtoupper($jawaban_benar)) {
						$n_benar++;
					} else {
						$n_salah++;
					}
				}

				$this->data['nilai'] = ($n_benar / $total_soal) * 100;
				$nilai = $this->data['nilai'];

				$v_status = 'POST TEST PASSED';

				$this->db->query("
					INSERT INTO activity_test (npk_user,enroll_id,test_type,creation_date,score,min_score,status)
					VALUES('$npk', $enroll_id, 'POST TEST', NOW(), $nilai, 80, '$v_status' )
				");

				//UPDATE ENROLL PROGRESS
				$this->db->query("UPDATE enroll_progress SET posttest_score = $nilai WHERE enroll_id = $enroll_id and progress_name = 'POSTTEST' ");

				if ($nilai >= 80) {
					$this->db->query("
							UPDATE activity_test
							SET status = 'POST TEST PASSED',
								creation_date = NOW(),
								score = $nilai
							WHERE id = $id_test
						");
					$this->db->query("UPDATE enroll_progress SET is_taken = 'Y' , posttest_score = $nilai, finish_date = CURRENT_TIMESTAMP() WHERE enroll_id = $enroll_id AND progress_name = 'POSTTEST' ");
				} elseif ($nilai < 80) {
					$this->db->query("
						UPDATE activity_test
						SET status = 'POST TEST TRIAL #1',
							creation_date = NOW(),
							score = $nilai
						WHERE id = $id_test
					");

					$this->db->query("UPDATE enroll_progress SET posttest_score = $nilai, finish_date = CURRENT_TIMESTAMP() WHERE enroll_id = $enroll_id and progress_name = 'POSTTEST' ");
				}
				redirect('app/result_posttest/' . $enroll_id);
				return false;
			}

			$this->load->view('app/quiz_page_posttest', $this->data);
		} else {

			redirect('app/result_posttest/' . $enroll_id);
			return false;
		}
	}


	public function assignment($enroll_id)
	{
		if ($enroll_id == null) {
			redirect('app/progress_kelas');
		}

		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$npk = $this->data['sess_userdata_pakopintar']['npk'];
		$this->data['enroll_id'] = $enroll_id;
		$this->data['page_view'] = "progress_kelas";

		// ENROLL CLASS
		$enroll_detail = $this->db->query("SELECT * from enroll_class where id = '$enroll_id' ")->row_array();
		$this->data['enroll_detail'] = $enroll_detail;

		$id_class = $enroll_detail['id_class'];
		$this->data['detail_kelas'] = $this->db->query("SELECT lc.*,f_get_name_by_npk(lc.trainer) nama_trainer, b.phone FROM learning_class lc LEFT JOIN pakopintar_prod.master_employee b ON b.npk = lc.trainer WHERE lc.id = $id_class")->row_array();
		$this->data['class_name'] = strtolower(str_replace(' ', '-', $this->data['detail_kelas']['class_name']));

		$this->data['list_notifications'] = $this->db->query("SELECT * from notifications WHERE user_id = '$user_id'  limit 15")->result_array();
		$this->data['unread_notifications'] = $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$user_id'")->row()->n_unread;

		$this->data['soal_assignment'] = $this->db->query("SELECT * FROM assignment WHERE id_class = '$id_class' ")->result_array();

		// LIST COMMENT DISCUS
		$this->data['list_discus'] = $this->app_model->list_discus_class($id_class);

		$is_submit_asg = $this->db->query(
			"SELECT
				af.* ,
				(CASE WHEN b.id IS NULL then 'N' ELSE 'Y' END) IS_SCORED,
				b.score_1,
				b.score_2,
				b.score_3,
				b.score_4,
				b.score_5,
				b.final_score,
				b.scored_by
			from assignment_files af 
			LEFT JOIN assignment_score b ON af.enroll_id = b.enroll_id AND af.class_id = b.class_id AND af.npk = b.npk
			WHERE af.enroll_id = $enroll_id 
			AND af.class_id = $id_class 
			AND af.npk = '$npk' 
			-- LIMIT 1
		"
		)->row();

		$this->data['file_assignment'] = $is_submit_asg;
		$this->data['score_assignment'] = $this->db->query(
			"SELECT a.*,
					(
						SELECT b.file_name
						FROM assignment_files b 
						WHERE b.class_id = a.class_id
						AND b.enroll_id = a.enroll_id
						LIMIT 1
					) src_files,
					(
						SELECT b.client_name
						FROM assignment_files b 
						WHERE b.class_id = a.class_id
						AND b.enroll_id = a.enroll_id
						LIMIT 1
					) name_files,
					(
						SELECT c.feedback
						FROM assignment_score c 
						WHERE c.enroll_id = a.enroll_id
						AND c.class_id = a.class_id
						LIMIT 1
					) feedback
				FROM enroll_progress a
				WHERE a.enroll_id = $enroll_id
				AND a.progress_name = 'ASSIGNMENT'
				GROUP BY a.enroll_id
			"
		)->row_array();

		// POST HANDLER
		if (!empty($_POST)) {

			if (!empty($_FILES['uplfile']) & $_FILES['uplfile']['name'] != '') {

				$config['upload_path'] = './uploads/assignment';
				$config['allowed_types'] = '*';
				$config['max_size'] = 1500000;
				$config['file_name'] = 'assignment_' . $enroll_id . '_' . $npk;
				$config['overwrite'] = true;

				$this->load->library('upload', $config);
				// $this->upload->initialize($config);

				if (!$this->upload->do_upload('uplfile')) {
					$error = array('error' => $this->upload->display_errors());
					var_dump($error);
				} else {
					$data_asg = $this->upload->data();
					$asg_files = array(
						'enroll_id' => $enroll_id,
						'class_id' => $id_class,
						'npk' => $npk,
						'file_name' => $data_asg['file_name'],
						'client_name' => $data_asg['client_name'],
						'file_path' => $data_asg['file_path'],
						'full_path' => $data_asg['full_path'],
						'file_ext' => $data_asg['file_ext'],
						'file_size' => $data_asg['file_size'],
						'id_user' => $user_id
					);

					if (count($is_submit_asg) == 0) {
						$this->db->insert('assignment_files', $asg_files);
					} else {
						$this->db->where('id', $is_submit_asg->id);
						$this->db->delete('assignment_files');

						$this->db->insert('assignment_files', $asg_files);
					}

					// SEND WA NOTIF
					// $send_wa = array(
					// 	'app'		=> "PAKOPINTAR",
					// 	'type'		=> 'nomor',
					// 	'dest'		=> $this->data['detail_kelas']['phone'] == null ? '081939048569' : $this->data['detail_kelas']['phone'],
					// 	'msg'		=> '*~PAKOPINTAR ASSIGNMENT* ||Halo *'.$this->data['detail_kelas']['nama_trainer'].'*. Peserta atas nama *'.$this->data['sess_userdata_pakopintar']['display_name'].'* telah mengumpulkan assignment dikelas *'.$this->data['detail_kelas']['class_name'].'*. |Yuk lihat dan nilai serta kasih feedback ke mereka :)',
					// 	'datetime'	=> date('Y-m-d H:i:s'),
					// );
					// $this->wa->insert('wa_api', $send_wa);

					//UPDATE PROGRESS
					$this->db->query(
						"UPDATE enroll_progress SET assignment_submited = 'Y' , start_date = CURRENT_TIMESTAMP() , is_taken = 'Y' 
						WHERE enroll_id = $enroll_id AND progress_name = 'ASSIGNMENT' 
					"
					);
					redirect('app/assignment/' . $enroll_id);
				}
			}
		}

		$this->load->view('app/assignment', $this->data);
	}


	public function assignment_package($package_id)
	{
		if ($package_id == null) {
			redirect('app/progress_package');
		}

		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$npk = $this->data['sess_userdata_pakopintar']['npk'];
		$this->data['package_id'] = $package_id;
		$this->data['page_view'] = "progress_package";

		// $this->data['detail_kelas'] = $this->db->query("SELECT lc.*,f_get_name_by_npk(lc.trainer) nama_trainer, b.phone FROM learning_class lc LEFT JOIN pakopintar_prod.master_employee b ON b.npk = lc.trainer WHERE lc.id = $id_class")->row_array();
		// $this->data['class_name'] = strtolower(str_replace(' ', '-', $this->data['detail_kelas']['class_name']));

		// $this->data['list_notifications'] = $this->db->query("SELECT * from notifications WHERE user_id = '$user_id'  limit 15")->result_array();
		// $this->data['unread_notifications'] = $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$user_id'")->row()->n_unread;

		$this->data['soal_assignment'] = $this->db->query("SELECT * FROM assignment WHERE is_package = 'Y' and package_id	 = '$package_id' ")->result_array();


		$is_submit_asg = $this->db->query(
			"SELECT
				af.* ,
				(CASE WHEN b.id IS NULL then 'N' ELSE 'Y' END) IS_SCORED,
				b.score_1,
				b.score_2,
				b.score_3,
				b.score_4,
				b.score_5,
				b.final_score,
				b.scored_by
			from assignment_files af 
			LEFT JOIN assignment_score b ON af.enroll_id = b.enroll_id AND af.class_id = b.class_id AND af.npk = b.npk
			WHERE af.enroll_id = $package_id 
			AND af.is_package = 'Y' 
			AND af.npk = '$npk' 
			-- LIMIT 1
		"
		)->row();

		$this->data['file_assignment'] = $is_submit_asg;
		$this->data['score_assignment'] = $this->app_model->get_asg_package($package_id);

		// POST HANDLER
		if (!empty($_POST)) {

			if (!empty($_FILES['uplfile']) & $_FILES['uplfile']['name'] != '') {

				$config['upload_path'] = './uploads/assignment';
				$config['allowed_types'] = '*';
				$config['max_size'] = 1500000;
				$config['file_name'] = 'assignment' . $package_id . '_' . $npk;
				$config['overwrite'] = true;

				$this->load->library('upload', $config);
				// $this->upload->initialize($config);

				if (!$this->upload->do_upload('uplfile')) {
					$error = array('error' => $this->upload->display_errors());
					var_dump($config);
					var_dump($error);
				} else {
					$data_asg = $this->upload->data();
					$asg_files = array(
						'enroll_id' => $package_id,
						'class_id' => $package_id,
						'npk' => $npk,
						'file_name' => $data_asg['file_name'],
						'client_name' => $data_asg['client_name'],
						'file_path' => $data_asg['file_path'],
						'full_path' => $data_asg['full_path'],
						'file_ext' => $data_asg['file_ext'],
						'file_size' => $data_asg['file_size'],
						'is_package' => 'Y',
						'id_user' => $user_id
					);

					if (count($is_submit_asg) == 0) {
						$this->db->insert('assignment_files', $asg_files);
					} else {
						$this->db->where('id', $is_submit_asg->id);
						$this->db->delete('assignment_files');

						$this->db->insert('assignment_files', $asg_files);
					}

					//UPDATE PROGRESS
					$this->db->query(
						"UPDATE enroll_progress SET assignment_submited = 'Y' , start_date = CURRENT_TIMESTAMP() , is_taken = 'Y' 
						WHERE enroll_id = $package_id AND progress_name = 'ASSIGNMENT' 
					"
					);
					redirect('app/assignment_package/' . $package_id);
				}
			}
		}

		$this->load->view('app/assignment_package', $this->data);
	}
	public function submit_question($enroll_id)
	{
		$detail = $this->db->query("SELECT * FROM enroll_class a WHERE a.id = $enroll_id")->row_array();
		$class = $detail['id_class'];
		$id_user = $detail['id_user'];
		$userdata = $this->db->query("SELECT * FROM users a WHERE a.id = $id_user")->row_array();

		$array = array(
			'id_class' => $class,
			'npk' => $this->sessdata['npk'],
			'name' => $this->sessdata['display_name'],
			'topic' => html_escape($_POST['topic']),
			'discus' => html_escape($_POST['discus']),
			'create_date' => date('Y-m-d H:i:s'),
		);
		$result = $this->db->insert('discusion_forum', $array);

		if ($result) {
			if ($userdata['dept'] != 200) { // jika bukan dept PAKO CLASS
				$detail_class = $this->db->query("SELECT a.*, c.phone, c.nama
											FROM learning_class a
											LEFT JOIN pakopintar_prod.master_employee c ON c.npk = a.trainer
											WHERE a.id = $class
											")->row_array();
				$send_wa = array(
					'app' => "PAKOPINTAR",
					'type' => 'nomor',
					'dest' => $detail_class['phone'],
					'msg' => '*PAKOPINTAR FORUM DISKUSI* ||Halo *' . $detail_class['nama'] . '*. Ada user yang bertanya tentang assignemnt di kelas *' . $detail_class['class_name'] . '*. |Yuk bantu jawab mereka yang membutuhkan penjelasan :)',
					'datetime' => date('Y-m-d H:i:s'),
				);
				$this->wa->insert('wa_api', $send_wa);
			}

			$this->session->set_flashdata('success', 'Pertanyaan berhasil diajukan');
		} else {
			$this->session->set_flashdata('error', 'Terjadi kesalah, silakan coba lagi.');
		}
		redirect('app/assignment/' . $enroll_id);
	}

	public function detail_discus_forum($id_discus)
	{
		$data['header'] = $this->app_model->header_discus($id_discus);
		$data['id_discus'] = $id_discus;
		$data['list_reply'] = $this->db->query("
								SELECT a.*, b.id_class, c.trainer,
									case
										when a.npk = c.trainer then '- <span class='" . "'badge badge-warning'" . "'>Trainer</span>'
									END status
								FROM discusion_forum_detail a
								JOIN discusion_forum b ON b.id = a.id_discus
								JOIN learning_class c ON c.id = b.id_class
								WHERE a.id_discus = $id_discus
								ORDER BY a.create_date ASC
						")->result_array();

		$this->load->view('app/detail_discus_modal', $data);
	}

	public function ajax_submit_comment()
	{
		$ses = $this->session->userdata('sess_userdata_pakopintar');
		$id_discus = $_POST['id_discus'];
		$comment = html_escape($_POST['comment']);

		$dataInsert = array(
			'id_discus' => $id_discus,
			'npk' => $ses['npk'],
			'name' => $ses['display_name'],
			'comment' => $comment,
			'create_date' => date('Y-m-d H:i:s'),
		);
		$result = $this->db->insert('discusion_forum_detail', $dataInsert);
		if ($result) {
			echo json_encode("success");
		} else {
			echo json_encode("gagal");
		}
	}

	public function download_assignment($name_files)
	{
		$this->load->helper('download');
		force_download('uploads/assignment/' . $name_files, NULL);
	}

	public function assignmentx($enroll_id = null)
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$this->data['enroll_id'] = $enroll_id;

		$enroll_detail = $this->db->query("SELECT * from enroll_class where id = '$enroll_id' ")->row_array();
		$this->data['enroll_detail'] = $enroll_detail;

		$id_class = $enroll_detail['id_class'];
		$this->data['detail_kelas'] = $this->db->query(" 
			SELECT lc.*,f_get_name_by_npk(lc.trainer) nama_trainer from learning_class lc where lc.id = '$id_class'
		")->row_array();
		$id_class = $this->data['detail_kelas']['id'];
		$this->data['class_name'] = strtolower(str_replace(' ', '-', $this->data['detail_kelas']['class_name']));

		$this->data['list_notifications'] = $this->db->query("SELECT * from notifications WHERE user_id = '$user_id'  limit 15")->result_array();
		$this->data['unread_notifications'] = $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$user_id'  ")->row()->n_unread;
		$this->data['soal_assignment'] = $this->db->query("SELECT * from assignment WHERE id_class = '$id_class' ")->result_array();
		$this->load->view('app/assignmentx', $this->data);
	}


	public function quiz2()
	{
		$this->load->view('app/quiz2');
	}
	public function quiz3()
	{
		$this->load->view('app/quiz3');
	}
	public function quiz_score()
	{
		$is_pretest = $this->db->query("SELECT * from pretest where test_type='pretest'")->num_rows();
		$is_posttest = $this->db->query("SELECT * from pretest where test_type='posttest'")->num_rows();
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];


		if ($this->input->get('nilai') && ($is_pretest == 0) && $_GET['test'] = 'pretest') {
			$nilai = $_GET['nilai'];
			$test = $_GET['test'];

			$this->db->query("INSERT INTO pretest(nilai,test_type,id_user) values($nilai,'$test',$user_id)");
		}

		if ($this->input->get('nilai') && ($is_posttest == 0) && $_GET['test'] = 'posttest') {
			$nilai = $_GET['nilai'];
			$test = $_GET['test'];

			$this->db->query("INSERT INTO pretest(nilai,test_type,id_user) values($nilai,'$test',$user_id)");
		}

		$this->data['test'] = $_GET['test'];
		$this->load->view('app/quiz_score', $this->data);
	}

	public function materi1()
	{

		$_param = $this->input->get('idmateri');
		$this->data['materi_view'] = $this->db->query("SELECT * FROM class_materi WHERE id = '$_param'")->row();

		$this->load->view('app/materi1', $this->data);
	}

	public function class_materi($p_enroll_id, $p_class_id, $p_materi_id)
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$npk = $this->data['sess_userdata_pakopintar']['npk'];
		$this->data['page_view'] = "progress_kelas";

		$this->data['detail_materi'] = $this->app_model->get_class_materi_detail($p_enroll_id, $p_class_id, $p_materi_id, $user_id);
		$jenis_materi = $this->data['detail_materi']->jenis_materi;

		if (!isset($this->data['detail_materi'])) {
			$pretest = $this->db->query("SELECT * from enroll_progress a where a.enroll_id = $p_enroll_id and a.progress_name = 'PRETEST'")->row();
			$other = $this->db->query("SELECT * from enroll_progress a where a.enroll_id = $p_enroll_id and a.progress_name in ('ASSIGNMENT','FEED_BACK','POSTTEST')")->result_array();

			$this->db->query("DELETE FROM enroll_progress WHERE enroll_id = $p_enroll_id"); // delete progress

			$insert_pretest = array(
				'enroll_id' => $p_enroll_id,
				'class_id' => $p_class_id,
				'class_name' => $pretest->class_name,
				'npk' => $npk,
				'progress_name' => 'PRETEST',
				'is_taken' => $pretest->is_taken,
				'pretest_score' => $pretest->pretest_score,
				'start_date' => $pretest->start_date,
				'finish_date' => $pretest->finish_date
			);
			$this->db->insert('enroll_progress', $insert_pretest);

			$detail_insert = $this->db->query("SELECT a.class_name, b.id id_materi, b.nama_materi from learning_class a join class_materi b on b.id_learning_class = a.id where a.id = $p_class_id")->result_array();
			for ($i = 0; $i < count($detail_insert); $i++) {
				$array = array(
					'enroll_id' => $p_enroll_id,
					'class_id' => $p_class_id,
					'class_name' => $detail_insert[$i]['class_name'],
					'npk' => $npk,
					'progress_name' => 'MATERI',
					'class_materi_name' => $detail_insert[$i]['nama_materi'],
					'class_materi_id' => $detail_insert[$i]['id_materi'],
				);
				$this->db->insert('enroll_progress', $array);
			}

			for ($i = 0; $i < count($other); $i++) {
				$insert_other = array(
					'enroll_id' => $p_enroll_id,
					'class_id' => $p_class_id,
					'class_name' => $other[$i]['class_name'],
					'npk' => $npk,
					'progress_name' => $other[$i]['progress_name'],
					'is_taken' => $other[$i]['is_taken'],
					'posttest_score' => $other[$i]['posttest_score'],
					'assignment_submited' => $other[$i]['assignment_submited'],
					'assignment_score' => $other[$i]['assignment_score'],
					'start_date' => $other[$i]['start_date'],
					'finish_date' => $other[$i]['finish_date']
				);
				$this->db->insert('enroll_progress', $insert_other);
			}

			$this->session->set_flashdata('success', 'Ada pembaruan materi, silakan mengerjakan lagi.');
			redirect('app/kelas/' . $p_enroll_id);
		}

		if ($jenis_materi == 'MAT1') {
			$this->load->view('app/class_materi', $this->data);
		} else if ($jenis_materi == 'MAT2') {
			$this->load->view('app/class_materi_pdf', $this->data);
		}
	}

	private function clear_class_name($p_class_name)
	{
		$p_url_class_name = preg_replace("/[^A-Za-z0-9 ]/", '', $p_class_name);
		$p_url_class_name = str_replace(' ', '-', $p_url_class_name);
		$p_url_class_name = strtolower($p_url_class_name);
		$p_url_class_name = str_replace('&', '', $p_url_class_name);
		$p_url_class_name = str_replace('.', '', $p_url_class_name);

		return $p_url_class_name;
	}

	public function class_materi_finish($p_enroll_id, $p_class_id, $p_materi_id)
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$npk = $this->data['sess_userdata_pakopintar']['npk'];

		// $is_valid = $this->db->query("
		// 	SELECT
		// 		*
		// 	FROM enroll_progress
		// 	where enroll_id = $p_enroll_id
		// 	and class_id = $p_class_id
		// 	and class_materi_id = $p_materi_id
		// 	and npk like '%$npk%'
		// ")->row();
		$is_valid = $this->db->query("
			SELECT
				*
			FROM enroll_progress
			where enroll_id = $p_enroll_id
			and class_id = $p_class_id
			and class_materi_id = $p_materi_id
			-- and id_user = $user_id
		")->row();

		// if (count($is_valid) > 0 && $is_valid->is_taken == 'N') {
		// 	$this->db->query("
		// 		UPDATE enroll_progress
		// 		set is_taken = 'Y', finish_date = NOW()
		// 		where enroll_id = $p_enroll_id
		// 		and class_id = $p_class_id
		// 		and class_materi_id = $p_materi_id
		// 		and npk = '" . $npk . "'
		// 	");

		if (count($is_valid) > 0 && $is_valid->is_taken == 'N') {
			$this->db->query("
				UPDATE enroll_progress
				set is_taken = 'Y', finish_date = NOW()
				where enroll_id = $p_enroll_id
				and class_id = $p_class_id
				and class_materi_id = $p_materi_id
				-- and id_user = $user_id
			");

			redirect('app/kelas/' . $is_valid->enroll_id);
		} else if (count($is_valid) > 0 && $is_valid->is_taken == 'Y') {
			redirect('app/kelas/' . $is_valid->enroll_id);
		} else {
			show_404();
		}
	}


	public function sertif($id)
	{
		$this->data['sertifikat'] = $this->db->query("
			SELECT 
				d.class_name, b.finish_date, c.display_name,b.id
			FROM enroll_class a
			JOIN enroll_progress b ON a.id = b.enroll_id
			JOIN users c ON a.id_user = c.id
			JOIN learning_class d ON a.id_class = d.id
			WHERE
			b.finish_date IS NOT NULL
			AND b.id = $id
		")->result_array();
		$this->load->view('app/sertif1', $this->data);
	}


	// public function sertif($id)
	// {
	// 	$this->data['sertifikat'] = $this->db->query("
	// 		SELECT 
	// 			d.class_name, b.finish_date, c.display_name,b.id
	// 		FROM enroll_class a
	// 		JOIN enroll_progress b ON a.id = b.enroll_id
	// 		JOIN users c ON a.id_user = c.id
	// 		JOIN learning_class d ON a.id_class = d.id
	// 		WHERE b.progress_name = 'FEED_BACK'
	// 		AND b.finish_date IS NOT NULL
	// 		AND b.id = $id
	// 	")->result_array();
	// 	$this->load->view('app/sertif1', $this->data);
	// }

	public function user_profile()
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->sessdata['id'];
		$npk = $this->sessdata['npk'];
		// $this->data['his_training']				= $this->euclid->query("SELECT * FROM HRD_EVH031S WHERE pib_emp# = '$npk' order by END_DATE asc")->result_array();
		$this->data['his_training'] = $this->db->query("SELECT * FROM  euclid.training where npk = '$npk' order by start_date desc")->result_array();
		$this->data['detail_user'] = $this->db->query("SELECT * FROM euclid.masterdata WHERE npk = '$npk'")->row_array();
		$this->data['sertif'] = $this->db->query("SELECT * FROM  file_sertif WHERE npk = '$npk' ORDER BY end_date")->result_array();
		$this->data['page_view'] = "profile";
		$this->data['history_class'] = $this->db->query(" SELECT a.* FROM (SELECT e.category_name, d.class_name, b.finish_date, c.display_name,b.id, 
															 IFNULL(MAX(b.posttest_score),0) 	posttest_score, IFNULL(MAX(b.assignment_score),0) assignment_score
															 FROM enroll_class a
															 JOIN enroll_progress b ON a.id = b.enroll_id
															 JOIN users c ON a.id_user = c.id
															 JOIN learning_class d ON a.id_class = d.id
															 JOIN master_category e ON d.class_category = e.id
															 WHERE b.progress_name IN ('POSTTEST','ASSIGNMENT')
															 AND b.finish_date IS NOT NULL AND b.is_taken = 'Y' AND c.npk = '$npk'
															 GROUP BY b.class_id)a
															 WHERE a.assignment_score > 0
												")->result_array();



		// save profil 
		if (!empty($_POST)) {
			$email = $this->input->post('email');
			$name = $this->input->post('name');
			$date = $this->input->post('datepicker');
			$phone = $this->input->post('phone');

			$this->db->query("UPDATE users set name = '$name', email= '$email',phone = '$phone',tanggal_lahir = '$date'  WHERE npk = '$npk'");
			$this->session->set_flashdata('msg', 'Profil berhasil diperbarui!');
			redirect('app/profile_detail');
		}
		$this->load->view('app/profile_detail', $this->data);
	}

	public function suggestion()
	{
		$this->data['page_view'] = "cari_kelas";
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$grade = $this->data['sess_userdata_pakopintar']['grade'];

		$databanner = $this->db->query(
			"SELECT *
					from master_banner a
					where gol = '$grade'
					and a.menu = 'rekomendasi_kelas'
					and a.status != 0
					order by create_date desc 
					limit 1"
		)->row_array();
		$this->data['banner_url'] = isset($databanner) ? $databanner['file'] : null;
		$this->data['list_suggestion_class'] = $this->app_model->suggestion_class();
		// $this->data['list_suggestion_class_private'] = $this->app_model->suggestion_class_private();

		$this->load->view('app/suggestion', $this->data);
	}

	//=============================================================================================================DEVELOPMENT PLANNING NEW============================================================================================================//
	public function dev_plan()
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->sessdata['id'];
		$npk = $this->sessdata['npk'];
		$current_grade = $this->data['sess_userdata_pakopintar']['grade'];
		$this->data['nama_user'] = $this->data['sess_userdata_pakopintar']['display_name'];
		$grades_str = '4,4A,4B,4C,4D,4E,4F,5,5B,5A,5D,5C,6C,6B,6A,6';

		$this->data['page_view'] = "dev_plan";
		$this->data['request_tna'] = $this->app_model->get_list_tna1($this->data['sess_userdata_pakopintar']['npk']);
		$this->data['training'] = $this->app_model->get_listTraining($current_grade);
		$this->data['list_smt'] = $this->app_model->get_listSmt($current_grade, $npk);
		$this->data['his_training'] = $this->db->query("SELECT * FROM euclid.training WHERE npk = '$npk' order by START_DATE asc")->result_array();
		// $this->data['his_training'] = null;

		$this->data['sertif'] = $this->db->query("SELECT * FROM  file_sertif WHERE npk = '$npk' ORDER BY end_date")->result_array();
		$this->data['employee'] = $this->app_model->get_all_emp();
		$this->data['detail_user'] = $this->db->query("SELECT * FROM euclid.masterdata WHERE npk = '$npk'")->row_array();
		$this->data['history_class'] = $this->db->query(" SELECT a.* FROM (SELECT e.category_name, d.class_name, b.finish_date, c.display_name,b.id, 
															 IFNULL(MAX(b.posttest_score),0) 	posttest_score, IFNULL(MAX(b.assignment_score),0) assignment_score
															 FROM enroll_class a
															 JOIN enroll_progress b ON a.id = b.enroll_id
															 JOIN users c ON a.id_user = c.id
															 JOIN learning_class d ON a.id_class = d.id
															 JOIN master_category e ON d.class_category = e.id
															 WHERE b.progress_name IN ('POSTTEST','ASSIGNMENT')
															 AND b.finish_date IS NOT NULL AND b.is_taken = 'Y' AND c.npk = '$npk'
															 GROUP BY b.class_id)a
															 WHERE a.assignment_score > 0 ")->result_array();
		/*$this->data['smt'] 					= $this->db->query("SELECT b.kurikulum, b.jenis_training, b.sub_training, b.sub_gol, a.is_hold,
																		b.nama_training, a.semester, a.id_publish, c.start_date, c.end_date,
																		c.npk, c.nama_user, c.`status`, d.id as enroll_id
																		FROM publish_class a
																		LEFT JOIN setup_class AS b ON b.id_trainings = a.setup_id
																		LEFT JOIN transaksi_class AS c ON a.id_publish = c.setup_id AND c.npk = '$npk'
																		LEFT JOIN learning_class AS d ON d.id = a.enroll_id
																		WHERE (c.status IS NULL OR c.status = 1) AND
																		FIND_IN_SET(b.sub_gol, '$grades_str') <= FIND_IN_SET('$current_grade', '$grades_str')
																		ORDER BY FIND_IN_SET(b.sub_gol, '$grades_str') ASC")->result_array();*/
		$this->load->view('app/dev_plan', $this->data);
		// $this->load->view('404_new', $this->data);
	}

	public function enrollClass()
	{
		if (!$this->session->userdata('sess_userdata_pakopintar')) {
			echo json_encode(['success' => false, 'message' => 'Please login first']);
			return;
		}
		$npk = $this->session->userdata('sess_userdata_pakopintar')['npk'];

		if (!$this->input->is_ajax_request()) {
			exit('No direct script access allowed');
		}

		$class_id = $this->input->post('class_id');
		if (!is_numeric($class_id)) {
			echo json_encode(['success' => false, 'message' => 'Invalid class ID']);
			return;
		}

		$check_enroll = $this->db->where([
			'class_id' => $class_id,
			'enrolled_by' => $npk
		])->get('trx_enroll_class')->row();

		if ($check_enroll) {
			echo json_encode(['success' => false, 'message' => 'You have already enrolled in this class', 'status' => $check_enroll->enroll_status]);
			return;
		}

		$data = [
			'class_id' => $class_id,
			'enrolled_by' => $npk,
			'enroll_status' => '1',
			'enroll_time' => date('Y-m-d H:i:s')
		];

		$this->db->trans_start();
		$this->db->insert('trx_enroll_class', $data);
		$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
			echo json_encode(['success' => false, 'message' => 'Failed to enroll in class']);
			return;
		}

		echo json_encode([
			'success' => true,
			'message' => 'Successfully enrolled in class',
			'status' => 'ON PROGRESS'
		]);
	}

	public function classes()
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$this->data['page_view'] = "progress_kelas";

		$databanner = $this->db->query(
			"SELECT *
			from master_banner a
			where gol = 
			(
				select
					case
						when a.is_pmdp = 'Y' then 'PMDP'
						else
							(
								select b.grade
								from pakopintar_prod.master_employee b
								where b.npk = a.username
							)
					end grade
				from users a
				where id = $user_id
			)
			and a.menu = 'progress_kelas'
			and a.status != 0
			order by create_date desc limit 1  
		"
		)->result_array();

		if (count($databanner) > 0) {
			$this->data['banner_url'] = $databanner[0]['file'];
		} else {
			$this->data['banner_url'] = null;
		}

		$this->data['count_progress'] = $this->db->query(
			"SELECT
						sum( CASE WHEN STATUS IN (1,2,3) THEN 1 ELSE 0 END) on_going_class,
						sum( CASE WHEN STATUS = 4 then 1 ELSE 0 END ) finished_class,
						COUNT(id) total_class,
						sum(case when status != 99 then 1 else 0 end) total_class1
					FROM enroll_class ec
					WHERE id_user = '$user_id'
				"
		)->row_array();

		$this->data['list_my_class'] = $this->db->query(
			"SELECT
				YEAR(q1.creation_date) tahun,
				q1.*,
				b.*,
				c.start_date, c.end_date,
				case
					when CURDATE() > c.start_date then 'red'
					when CURDATE() >= c.start_date AND CURDATE() <= c.end_date then 'green'
					when CURDATE() > c.end_date then 'red'
				END open_class,
				case
					when CURDATE() > c.start_date then 'fas fa-lock'
					when CURDATE() >= c.start_date AND CURDATE() >= c.end_date then 'fas fa-unlock'
					when CURDATE() > c.end_date then 'fas fa-lock'
				END class_icon
			FROM (
					SELECT
						ep.enroll_id,
						ep.class_id,
						ep.class_name,
						ep.npk,
						MAX(ep.pretest_score) nilai_pretest,
						MAX(ep.posttest_score) nilai_posttest,
						COUNT(ep.id) n_progress,
						sum( CASE WHEN ep.is_taken = 'Y' THEN 1 ELSE 0 END) current_progress,
						ROUND(sum( CASE WHEN ep.is_taken = 'Y' THEN 1 ELSE 0 END)/COUNT(ep.id)*100) percentage,
						a.enroll_time creation_date,
						a.status
					FROM enroll_class a,
					enroll_progress ep
					where a.id_class = ep.class_id
					and a.id_user = $user_id
					AND a.id = ep.enroll_id
					GROUP BY ep.enroll_id, ep.class_id, ep.class_name, ep.npk
				) q1,
			learning_class b
			LEFT JOIN schedule_class c ON c.id_class = b.id AND c.user_id = $user_id
			WHERE q1.class_id = b.id
			GROUP BY class_id
			ORDER BY b.creation_date DESC
		"
		)->result_array();
		$this->load->view('app/enroll_class/classes', $this->data);
	}
	//=============================================================================================================END

	public function enroll_class($pkg = null)
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$npk = $this->data['sess_userdata_pakopintar']['npk'];
		$no_hp_user = $this->data['sess_userdata_pakopintar']['phone_number'];
		$email_user = $this->data['sess_userdata_pakopintar']['email'];
		$nama_user = $this->data['sess_userdata_pakopintar']['display_name'];

		if (!empty($_POST['btn_enroll'])) {
			$id_class = $_POST['hd_id_class'];
			$cek_enrol_class = $this->db->query("SELECT count(*)a FROM enroll_class a WHERE a.id_class = $id_class AND a.id_user = $user_id")->row()->a;
			$sub_training = $this->input->post('sub_training');

			if ($cek_enrol_class == 0) {
				// CEK KELAS WAJIB
				$cek_class = $this->db->query("SELECT * FROM learning_class a WHERE a.id = $id_class")->row_array();

				// INSERT ENROLL
				if ($cek_class['kelas_wajib'] == 'Y') {
					$this->db->query("
						INSERT INTO enroll_class(id_class,id_user,enrolled_by,enroll_type,status)
						values($id_class,$user_id,$user_id,'SELF ENROLL',2)
					");
				} else {
					$this->db->query("
						INSERT INTO enroll_class(id_class,id_user,enrolled_by,enroll_type,status)
						values($id_class,$user_id,$user_id,'SELF ENROLL',1)
					");
				}
				$id_enroll = $this->db->insert_id();
				$class_name = $this->db->query("SELECT class_name from learning_class where id = $id_class")->row()->class_name;

				// INSERT ENROLL PROGRESS
				$this->db->query("
					INSERT INTO enroll_progress(enroll_id,class_id,class_name,npk,progress_name)
					values($id_enroll,$id_class,'$class_name','" . $npk . "','PRETEST')
				");

				$this->db->query("
					INSERT INTO enroll_progress(enroll_id,class_id,class_name,npk,progress_name,class_materi_name,class_materi_id)
					SELECT
						$id_enroll ,
						$id_class ,
						'$class_name',
						'" . $npk . "' ,
						'MATERI',
						cm.nama_materi,
						cm.id
					FROM class_materi cm
					WHERE cm.id_learning_class = $id_class
					ORDER BY cm.id asc
				");

				//JIKA TRAINING DOJO
				if ($sub_training == 'Dojo') {
					$this->db->query("INSERT INTO enroll_progress(enroll_id,class_id,class_name,npk,progress_name)
									  values($id_enroll,$id_class,'$class_name','" . $npk . "','PENGAYAAN')
									  ");
				}

				$this->db->query("
					INSERT INTO enroll_progress(enroll_id,class_id,class_name,npk,progress_name)
					values
						($id_enroll,$id_class,'$class_name','" . $npk . "','POSTTEST'),
						($id_enroll,$id_class,'$class_name','" . $npk . "','FEED_BACK')
				");

				$this->session->set_flashdata('success', 'Silakan cek di progress kelas ya :)');
				if ($pkg == null) {
					$this->db->query("
						INSERT INTO enroll_progress(enroll_id,class_id,class_name,npk,progress_name)
						values
							($id_enroll,$id_class,'$class_name','" . $npk . "','ASSIGNMENT')
					");
					redirect('app/suggestion');
				} else {
					redirect('app/cari_kelas');
				}
			} else {
				$this->session->set_flashdata('error', 'Kelas sudah diambil, silakan cek di progress kelas');
				if ($pkg == null) {
					redirect('app/suggestion');
				} else {
					redirect('app/cari_kelas');
				}
			}
		}
	}

	public function submit_training()
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->sessdata['id'];
		$npk = $this->sessdata['npk'];
		$username = $this->sessdata['display_name'];
		$sub_gol = $this->sessdata['grade'];
		$this->data['page_view'] = "Pengajuan";

		// Ambil data dari form
		$data = array(
			'setup_id' => $this->input->post('id_publish'),
			'enroll_id' => $this->input->post('enroll_id'),
			'kurikulum' => $this->input->post('kurikulum'),
			'jenis_training' => $this->input->post('jenis_training'),
			'sub_training' => $this->input->post('sub_training'),
			'nama_training' => $this->input->post('nama_training'),
			'sub_gol' => $sub_gol,
			'user_id' => $user_id,
			'npk' => $npk,
			'nama_user' => $username,
			'status' => '1',
			'token' => random_string('alnum', 6),
			'creation_date' => date('Y-m-d H:i:s')
		);
		$inserted = $this->db->insert('transaksi_class', $data);

		if (!empty($_POST['btn_enroll'])) {
			echo 'ini enroll' . $id_class = $_POST['enroll_id'];
			echo "<br>";
			echo 'ini id publish' . $setup_id = $_POST['id_publish'];
			echo "<br>";
			echo 'ini cek enroll' . $cek_enrol_class = $this->db->query("SELECT count(*)a FROM enroll_class a WHERE a.id_class = $id_class AND a.id_user = $user_id")->row()->a;
			$sub_training = $this->input->post('sub_training');

			if ($cek_enrol_class == 0) {
				$current_date = date('Y-m-d');
				$nextmonth = date('Y-m-d', strtotime('+1 month', strtotime($current_date)));
				// CEK KELAS WAJIB
				$cek_class = $this->db->query("SELECT * FROM learning_class a WHERE a.id = $id_class")->row_array();

				//insert schedule untuk pako pintar
				$cek = $this->db->query("INSERT INTO schedule_class (gol,user_id, id_class, start_date, end_date, last_update, sysdate)
				VALUES ('$sub_gol', '$user_id',$id_class, '$current_date', '$nextmonth', '$current_date', NOW())");

				//update status
				// $this->db->query("UPDATE publish_class SET status = 1 WHERE enroll_id = $id_class");

				//insert tanggal ke transaksi class
				$data['get_date'] = $this->db->query("SELECT start_date, end_date FROM schedule_class WHERE user_id = $user_id")->row_array();
				$this->db->query("UPDATE transaksi_class SET start_date = '" . $data['get_date']['start_date'] . "', end_date = '" . $data['get_date']['end_date'] . "' WHERE user_id = $user_id");

				// INSERT ENROLL
				if ($cek_class['kelas_wajib'] == 'Y') {
					$this->db->query("
						INSERT INTO enroll_class(setup_id,id_class,id_user,enrolled_by,enroll_type,status)
						values($setup_id,$id_class,$user_id,$user_id,'SELF ENROLL',2)
					");
				} else {
					$this->db->query("
						INSERT INTO enroll_class(setup_id,id_class,id_user,enrolled_by,enroll_type,status)
						values($setup_id,$id_class,$user_id,$user_id,'SELF ENROLL',1)
					");
				}

				$id_enroll = $this->db->insert_id();
				$class_name = $this->db->query("SELECT class_name from learning_class where id = $id_class")->row()->class_name;

				// INSERT ENROLL PROGRESS
				$this->db->query("
					INSERT INTO enroll_progress(enroll_id,class_id,class_name,npk,progress_name)
					values($id_enroll,$id_class,'$class_name','" . $npk . "','PRETEST')
				");

				$this->db->query("
					INSERT INTO enroll_progress(enroll_id,class_id,class_name,npk,progress_name,class_materi_name,class_materi_id)
					SELECT
						$id_enroll ,
						$id_class ,
						'$class_name',
						'" . $npk . "' ,
						'MATERI',
						cm.nama_materi,
						cm.id
					FROM class_materi cm
					WHERE cm.id_learning_class = $id_class
					ORDER BY cm.id asc
				");

				//JIKA TRAINING DOJO
				if ($sub_training == 'Dojo') {
					$this->db->query("INSERT INTO enroll_progress(enroll_id,class_id,class_name,npk,progress_name)
									  values($id_enroll,$id_class,'$class_name','" . $npk . "','PENGAYAAN')
									  ");
				}

				$this->db->query("
					INSERT INTO enroll_progress(enroll_id,class_id,class_name,npk,progress_name)
					values
						($id_enroll,$id_class,'$class_name','" . $npk . "','POSTTEST'),
						($id_enroll,$id_class,'$class_name','" . $npk . "','ASSIGNMENT'),
						($id_enroll,$id_class,'$class_name','" . $npk . "','FEED_BACK')
				");


				$this->session->set_flashdata('success', 'Silakan cek di progress kelas ya :)');
				redirect('app/progress_kelas');
			} else {
				$this->session->set_flashdata('error', 'Kelas sudah diambil, silakan cek di progress kelas');
				redirect('app/progress_kelas');
			}
		}

		redirect('app/dev_plan');
	}

	public function resume_laporan_user()
	{
		$data = [
			'page_title' => 'PAKO PINTAR',
			'page_view' => 'dev_plan',
			'sess_userdata_pakopintar' => $this->session->userdata('sess_userdata_pakopintar')
		];

		$npk = $this->sessdata['npk'] ?? null;
		if (empty($npk)) {
			log_message('error', 'NPK not found in session');
			show_error('Invalid session data', 403);
			return;
		}
		$tahun = filter_input(INPUT_GET, 'opt_tahun', FILTER_VALIDATE_INT);
		$semester = filter_input(INPUT_GET, 'opt_semester', FILTER_SANITIZE_STRING);

		if ($tahun !== false && strlen((string) $tahun) === 4) {
			$data['tahun'] = $tahun;
		} else {
			$data['tahun'] = date('Y');
		}

		if (in_array($semester, ['1', '2'], true)) {
			$data['semester'] = $semester;
		} else {
			$data['semester'] = '';
		}
		if (!empty($data['tahun']) && !empty($data['semester'])) {
			try {
				$this->db->select([
					'DATE(c.enroll_time) as enroll_time',
					'YEAR(c.enroll_time) as tahun',
					'a.npk as NPK',
					'a.finish_date',
					'b.NAME as NAMA',
					'b.UNIT_NAME as nama_dept',
					'b.GRADE',
					'a.class_name',
					'tc.kurikulum',
					'tc.sub_training',
					'tc.jenis_training',
					'MAX(a.posttest_score) as knowledge',
					'MAX(a.assignment_score) as skill',
					'd.semester',
					'tc.start_date',
					'tc.end_date'
				]);
				$this->db->from('enroll_progress a');
				$this->db->join('euclid.masterdata b', 'b.NPK = a.npk');
				$this->db->join('enroll_class c', 'c.id = a.enroll_id');
				$this->db->join('transaksi_class tc', 'tc.enroll_id = a.class_id');
				$this->db->join('publish_class d', 'tc.setup_id = d.id_publish');
				$this->db->where([
					'a.npk' => $npk,
					'YEAR(c.enroll_time)' => $data['tahun'],
					'd.semester' => $data['semester']
				]);
				$this->db->order_by('a.enroll_id', 'DESC');
				$this->db->cache_on();
				$query = $this->db->get();
				$this->db->cache_off();

				if ($query->num_rows() > 0) {
					$data['list_peserta'] = $query->result_array();
				} else {
					$data['list_peserta'] = "no data available";
				}
			} catch (Exception $e) {
				log_message('error', 'Database error: ' . $e->getMessage());
				$data['list_peserta'] = "Error retrieving data";
			}
		} else {
			$data['list_peserta'] = "No Data Available";
		}
		try {
			$this->load->view('app/resume_laporan_user', $data);
		} catch (Exception $e) {
			log_message('error', 'View error: ' . $e->getMessage());
			show_error('Error loading page', 500);
		}
	}

	public function tna_calender()
	{
		$this->data['page_title'] = 'PAKO PINTAR';
		$this->data['page_view'] = "dev_plan";
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$npk = $this->data['sess_userdata_pakopintar']['npk'];
		$this->data['perkembangan'] = $this->db->query(" SELECT
    tc.kurikulum,
    tc.jenis_training,
    tc.sub_training,
    tc.nama_training,
    tc.start_date,
    tc.end_date,
    COALESCE(MAX(ep.pretest_score), 0) AS pretest_score,
    COALESCE(MAX(ep.posttest_score), 0) AS posttest_score,
    COALESCE(MAX(ep.assignment_score), 0) AS assignment_score,
    MIN(ep.finish_date) AS finish_date,
    CASE
        WHEN MAX(ep.progress_name) = 'FEED_BACK' AND MAX(ep.is_taken) = 'Y' THEN 'done'
        WHEN MAX(ep.progress_name) = 'ASSIGNMENT' THEN 'done'
        WHEN MAX(ep.progress_name) = 'POSTTEST' THEN 'done'
        WHEN MAX(ep.progress_name) = 'PRETEST' THEN 'done'
        WHEN MAX(ep.progress_name) = 'MATERI' THEN 'done'
        ELSE 'closed' 
    END AS status_feedback
FROM transaksi_class tc
LEFT JOIN enroll_progress ep 
    ON tc.enroll_id = ep.class_id 
    AND tc.npk = ep.npk
WHERE tc.npk = '$npk'
GROUP BY tc.kurikulum, tc.jenis_training, tc.sub_training, tc.nama_training, tc.start_date, tc.end_date;
")->result_array();
		$all_data = $this->db->query(" SELECT * FROM transaksi_class  WHERE npk = '$npk' ")->result_array();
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
					'finish' => $finish
				),
				'color' => "#3646C9",
				'textColor' => '#fff'
			);
			array_push($v_arr, $tmp);
		}
		$this->data['data_calendar'] = json_encode($v_arr);
		$this->load->view('app/tna_calender', $this->data);
	}



	public function update_user()
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$npk = $this->data['sess_userdata_pakopintar']['npk'];
		$this->data['page_view'] = "kelas";
		$this->data['detail_user'] = $this->db->query("SELECT * 
															FROM master_employee 
															where npk = (SELECT npk from users WHERE id = $user_id limit 1)")->row_array();
		$this->data['his_training'] = $this->db->query("SELECT * FROM euclid.training WHERE npk = '$npk' order by START_DATE asc")->result_array();
		// $this->data['his_training'] = null;

		$email = $this->input->post('email');
		$name = $this->input->post('name');
		$date = $this->input->post('datepicker');
		// $gol 	= $this->input->post('golongan');
		$phone = $this->input->post('phone');
		$newdate = date('Y-m-d H:i:s');

		$datane = [
			// 'id_doc'			=> $plantdoc.'.'.$sublocdoc.$lemaridoc.$lacidoc.'-'.$folderdoc,
			'email' => $email,
			'nama' => $name,
			'date' => $date,
			'phone' => $phone,

		];

		// $update = $this->db->query("UPDATE users set display_name = '$name', email= '$email',phone_number = '$phone',tgl_lahir = '$date' where npk = '" . $npk . "' and id = '$user_id'  ");
		$update = $this->db->query("UPDATE master_employee a join users b on a.npk=b.npk set a.nama = '$name', a.email= '$email',a.phone = '$phone',a.tgl_lahir = '$date',b.tgl_lahir = '$date',b.phone_number='$phone',a.updated ='$newdate',b.updated ='$newdate'  where a.npk = '" . $npk . "' ");

		$this->session->set_flashdata('msg', 'Password berhasil dirubah!');
		$this->load->view('app/profile_detail', $this->data);
	}

	public function account_setting()
	{

		$this->data['page_view'] = 'account_setting';
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$npk = $this->data['sess_userdata_pakopintar']['npk'];
		$this->data['list_notifications'] = $this->db->query("SELECT * from notifications WHERE user_id = '$user_id'  limit 15")->result_array();
		$this->data['unread_notifications'] = $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$user_id'  ")->row()->n_unread;


		$this->data['detail_user'] = $this->db->query("SELECT * FROM master_employee where npk = (SELECT npk from users WHERE id = $user_id limit 1)")->row_array();

		$this->data['msg'] = $this->session->flashdata('msg');

		if (!empty($_POST['txt_old_pw'])) {
			$p_old = $this->input->post('txt_old_pw');
			$p_new1 = $this->input->post('txt_new_pw1');
			$p_new2 = $this->input->post('txt_new_pw2');

			// CHEK USER PASSWORD
			$is_password_valid = count($this->db->query("SELECT * from users where password = md5('$p_old') and npk = '" . $npk . "' and id = '$user_id' ")->result_array());


			if ($is_password_valid == 0) {
				$this->session->set_flashdata('msg', 'Password lama salah!');
			} else if ($p_new1 != $p_new2) {
				$this->session->set_flashdata('msg', 'Password baru tidak sama!');
			} else {
				$this->db->query("UPDATE users set password = md5('$p_new1') where npk = '" . $npk . "' and id = '$user_id'  ");
				$this->session->set_flashdata('msg', 'Password berhasil dirubah!');
			}

			redirect('app/account_setting');
		}
		$this->load->view('app/account_setting', $this->data);
	}

	public function materi1_finish()
	{
		$is_materi = $this->db->query("SELECT * from materi")->num_rows();

		if (($is_materi == 0)) {
			$this->db->query("INSERT INTO materi(id_materi) values(1)");
		}
		$this->materi1();
	}

	public function feed_back($p_enroll_id, $p_class_id)
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$npk = $this->data['sess_userdata_pakopintar']['npk'];
		$nama_kelas = $this->db->query("SELECT class_name from learning_class where id = $p_class_id ")->row()->class_name;
		$this->data['is_feedback'] = $this->db->query("SELECT is_taken from enroll_progress where progress_name = 'FEED_BACK' and enroll_id = $p_enroll_id ")->row()->is_taken;
		$this->data['detail_user'] = $this->db->query("SELECT * FROM master_employee where npk = (SELECT npk from users WHERE id = $user_id limit 1)")->row_array();
		// $this->data['his_training']				= $this->euclid->query("SELECT * FROM HRD_EVH031S WHERE pib_emp# = '$npk' order by START_DATE asc")->result_array();
		$this->data['his_training'] = null;
		$this->data['page_view'] = "progress_kelas";

		if (!empty($_POST)) {

			$materi_q1 = $this->input->post('fb_materi_1');
			$materi_q2 = $this->input->post('fb_materi_2');
			$materi_q3 = $this->input->post('fb_materi_3');
			$materi_q4 = $this->input->post('fb_materi_4');
			$materi_q5 = $this->input->post('fb_materi_5');
			$materi_q6 = $this->input->post('fb_materi_6');
			$materi_suggestion = $this->input->post('fb_materi_suggestion_1');
			$avg_materi = ($materi_q1 + $materi_q2 + $materi_q3 + $materi_q4 + $materi_q5 + $materi_q6) / 6;

			$trainer_q1 = $this->input->post('fb_trainer_1');
			$trainer_q2 = $this->input->post('fb_trainer_2');
			$trainer_q3 = $this->input->post('fb_trainer_3');
			$trainer_q4 = $this->input->post('fb_trainer_4');
			$trainer_suggestion = $this->input->post('fb_trainer_suggestion_1');
			$avg_trainer = ($trainer_q1 + $trainer_q2 + $trainer_q3 + $trainer_q4) / 4;

			$media_q1 = $this->input->post('fb_media_1');
			$media_q2 = $this->input->post('fb_media_2');
			$media_q3 = $this->input->post('fb_media_3');
			$media_q4 = $this->input->post('fb_media_4');
			$media_suggestion = $this->input->post('fb_media_suggestion_1');
			$avg_media = ($media_q1 + $media_q2 + $media_q3 + $media_q4) / 4;

			//INSERT FEEDBACK
			$result = $this->db->query("
				INSERT INTO feed_back (feedback_category,enroll_id,class_id,npk,creation_date,q1,q2,q3,q4,q5,q6,suggestion_1,count_score)
				VALUES
				('MATERI',$p_enroll_id, $p_class_id, '" . $npk . "', NOW(),$materi_q1,$materi_q2,$materi_q3,$materi_q4,$materi_q5,$materi_q6,'$materi_suggestion','$avg_materi' ),
				('TRAINER',$p_enroll_id, $p_class_id, '" . $npk . "', NOW(),$trainer_q1,$trainer_q2,$trainer_q3,$trainer_q4,NULL,NULL,'$trainer_suggestion','$avg_trainer'  ),
				('MEDIA',$p_enroll_id, $p_class_id, '" . $npk . "', NOW(),$media_q1,$media_q2,$media_q3,$media_q4,NULL,NULL,'$media_suggestion','$avg_media'  )
			");

			//UPDATE PROGRESS
			$this->db->query("
				UPDATE enroll_progress
					SET is_taken = 'Y', finish_date = NOW(), start_date = NOW()
				WHERE progress_name ='FEED_BACK'
				AND enroll_id = $p_enroll_id
			");

			//UPDATE PROGRESS CLASS
			$this->db->query("
				UPDATE enroll_class
					SET status = 4
				WHERE id_class = $p_class_id
				AND id_user = $user_id
			");

			if ($result) {
				$this->session->set_flashdata('success', 'Terimakasih Telah Memberi Feedback :)');
			} else {
				$this->session->set_flashdata('error', 'Gagal Memberi Feedback :(');
			}
			redirect('app/kelas/' . $p_enroll_id);
		}


		$this->load->view('app/feed_back', $this->data);
	}

	public function menu_atasan()
	{
		$this->menu_atasan_approval_training();
	}

	public function approval_kelas()
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$npk = $this->data['sess_userdata_pakopintar']['npk'];
		$this->data['page_view'] = "monitoring";
		$this->data['detail_user'] = $this->db->query("SELECT * FROM master_employee where npk = (SELECT npk from users WHERE id = $user_id limit 1)")->row_array();
		// $this->data['his_training']				= $this->euclid->query("SELECT * FROM HRD_EVH031S WHERE pib_emp# = '$npk' order by START_DATE asc")->result_array();
		$this->data['his_training'] = null;
		$this->data['list_approval_training'] = $this->db->query("
												SELECT
													e.id,
													e.id_user,
													e.enroll_type,
													e.enroll_time,
													me.nama,
													me.head_dept,
													lc.class_name
												FROM enroll_class e
												LEFT JOIN users u ON e.id_user = u.id 
												LEFT JOIN master_employee me ON u.npk = me.npk
												LEFT JOIN learning_class lc ON e.id_class = lc.id
												WHERE STATUS = 1
												AND me.head_dept = '" . $npk . "'
		")->result_array();

		if (!empty($_POST['btn_approve'])) {

			if (!empty($_POST['opt_enroll'])) {

				foreach ($_POST['opt_enroll'] as $key => $value) {
					$this->db->query("
						UPDATE enroll_class
						SET status = 2, approved_date = NOW()
						WHERE id = $value
					");
				}
			}

			$query_email = "
			SELECT
				e.id,
				e.id_user,
				e.enroll_type,
				e.enroll_time,
				me.nama,
				me.head_dept,
				lc.class_name,
				e.id_class,
				me.npk,
				case when me.email = '' then 'ericka.hanna@pakoakuina.com'
				ELSE me.email END email
			FROM enroll_class e
			LEFT JOIN users u ON e.id_user = u.id 
			LEFT JOIN master_employee me ON u.npk = me.npk
			LEFT JOIN learning_class lc ON e.id_class = lc.id
			WHERE STATUS = 2
			AND me.head_dept = '$npk'
			ORDER BY id desc
			";

			$run = $this->db->query($query_email)->result_array();

			// $insert_data = array(
			// 	'kode_trx' => $run[0]['npk'],
			// 	'send_date' => date("Y-m-d H:i:s"),
			// 	'jenis_trx' => 'CLASS',
			// 	'send_date' => date("Y_m-d H:i:s"),
			// 	'recipient_name' => $run[0]['nama'],
			// 	'recipient_email' => $run[0]['email'],
			// 	'att1' => 0
			// );
			// $result = $this->app_model->input_data($insert_data, 'email_notification');

			$dept_id = $this->sessdata['dept_id'];
			$this->data_kadept = $this->db->query("SELECT * from master_employee where npk = (SELECT head_dept from master_employee where npk = '" . $npk . "' and head_dept is not null limit 1 ) ")->row();
			$uid = $run[0]['id_user'];
			$nama_kelas = $this->db->query("SELECT * from learning_class where id = '" . $run[0]['id_class'] . "' ")->row()->class_name;

			$notif_msg = '<b>' . explode(" ", $this->sessdata['display_name'])[0] . '</b> Telah menyetujui permintaan kelas ' . $nama_kelas;
			$target_link = base_url('app/progress_kelas');

			$this->db->query("
			INSERT INTO notifications (notif_bg,notif_icon,notif_img,user_id,message,target_link)
			VALUES(
				'primary',
				'fas fa-address-card',
				'',
				'$uid',
				'$notif_msg',
				'$target_link'
			)
		");


			redirect('app/menu_atasan');
		} else if (!empty($_POST['btn_reject'])) {
			if (!empty($_POST['opt_enroll'])) {

				foreach ($_POST['opt_enroll'] as $key => $value) {
					$this->db->query("
						UPDATE enroll_class
						SET status = 99, approved_date = NOW()
						WHERE id = $value
					");
				}
			}

			redirect('app/menu_atasan');
		}


		$this->load->view('app/approval_kelas', $this->data);
	}

	public function menu_atasan_approval_training()
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$npk = $this->data['sess_userdata_pakopintar']['npk'];
		$this->data['page_view'] = "";

		$this->data['detail_user'] = $this->db->query("SELECT * FROM master_employee where npk = (SELECT npk from users WHERE id = $user_id limit 1)")->row_array();
		// $this->data['his_training']				= $this->euclid->query("SELECT * FROM HRD_EVH031S WHERE pib_emp# = '$npk' order by START_DATE asc")->result_array();
		$this->data['his_training'] = null;
		$this->data['list_approval_training'] = $this->db->query("
												SELECT
													e.id,
													e.id_user,
													e.enroll_type,
													e.enroll_time,
													me.nama,
													me.head_dept,
													lc.class_name
												FROM enroll_class e
												LEFT JOIN users u ON e.id_user = u.id 
												LEFT JOIN master_employee me ON u.npk = me.npk
												LEFT JOIN learning_class lc ON e.id_class = lc.id
												WHERE STATUS = 1
												AND me.head_dept = '" . $npk . "'
							")->result_array();

		if (!empty($_POST['btn_approve'])) {

			if (!empty($_POST['opt_enroll'])) {

				foreach ($_POST['opt_enroll'] as $key => $value) {
					$this->db->query("
						UPDATE enroll_class
						SET status = 2, approved_date = NOW()
						WHERE id = $value
					");

					// NOTIF WA
					$data_enroll = $this->db->query("
						SELECT
							ec.id,
							lc.id class_id,
							lc.class_name,
							u.id user_id,
							me.npk npk_member,
							me.nama nama_member,
							me.no_tlp no_tlp_member,
							me.email email_member,
							me2.npk npk_kadept,
							me2.nama nama_kadept,
							me2.no_tlp no_tlp_kadept,
							me2.email email_kadept
						FROM enroll_class ec,
						learning_class lc,
						users u,
						master_employee me,
						master_employee me2
						WHERE 1=1
						AND ec.id_class = lc.id
						AND ec.id_user = u.id
						AND u.npk = me.npk
						AND me.head_dept = me2.npk
						AND ec.id = $value
					")->row();

					// NOTIFIKASI WA
					$data_wa = array(
						'type' => 'nomor',
						'app' => 'PAKO Pintar',
						'dest' => $data_enroll->no_tlp_member,
						// 'dest'			=> '[TEST] Notif IT',
						'header' => '*PAKO PINTAR*',
						'msg1' => 'Yey, kelas *' . $data_enroll->class_name . '* sudah diapprove oleh ' . $data_enroll->nama_kadept . '.',
						'msg2' => 'Kamu sudah bisa login ke PAKO Pintar, dan mengikuti materi kelas!',
						'datetime' => date('Y-m-d H:i:s'),
						// 'datetime'		=> '',
						'footer' => 'HR Team',
						'exec_flag' => ''
					);
					$this->wa->insert('whatsapp_api', $data_wa);
				}
			}
			redirect('app/menu_atasan');
		} else if (!empty($_POST['btn_reject'])) {
			if (!empty($_POST['opt_enroll'])) {

				foreach ($_POST['opt_enroll'] as $key => $value) {
					$this->db->query("
						UPDATE enroll_class
						SET status = 99, approved_date = NOW()
						WHERE id = $value
					");

					// NOTIF WA
					// $data_enroll = $this->db->query("
					// 	SELECT
					// 		ec.id,
					// 		lc.id class_id,
					// 		lc.class_name,
					// 		u.id user_id,
					// 		me.npk npk_member,
					// 		me.nama nama_member,
					// 		me.no_tlp no_tlp_member,
					// 		me.email email_member,
					// 		me2.npk npk_kadept,
					// 		me2.nama nama_kadept,
					// 		me2.no_tlp no_tlp_kadept,
					// 		me2.email email_kadept
					// 	FROM enroll_class ec,
					// 	learning_class lc,
					// 	users u,
					// 	master_employee me,
					// 	master_employee me2
					// 	WHERE 1=1
					// 	AND ec.id_class = lc.id
					// 	AND ec.id_user = u.id
					// 	AND u.npk = me.npk
					// 	AND me.head_dept = me2.npk
					// 	AND ec.id = $value
					// ")->row();


					// // NOTIFIKASI WA
					// $data_wa = array(
					// 	'type'			=> 'nomor',
					// 	'app'			=> 'PAKO Pintar',
					// 	'dest'			=> $data_enroll->no_tlp_member,
					// 	// 'dest'			=> '[TEST] Notif IT',
					// 	'header'		=> '*PAKO PINTAR*',
					// 	'msg1'			=> 'Yey, kelas *' . $data_enroll->class_name . '* sudah diapprove oleh ' . $data_enroll->nama_kadept . '.', 
					// 	'msg2'			=> 'Kamu sudah bisa login ke PAKO Pintar, dan mengikuti materi kelas!',
					// 	'datetime'		=> date('Y-m-d H:i:s'),
					// 	// 'datetime'		=> '',
					// 	'footer'		=> 'HR Team',
					// 	'exec_flag'		=> ''

					// );
					// $this->wa->insert('whatsapp_api',$data_wa);
				}
			}

			redirect('app/menu_atasan');
		}


		$this->load->view('app/menu_atasan_approval_training', $this->data);
	}

	public function menu_atasan_monitoring_member()
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$npk = $this->data['sess_userdata_pakopintar']['npk'];


		$this->data['detail_user'] = $this->db->query("SELECT * FROM master_employee where npk = (SELECT npk from users WHERE id = $user_id limit 1)")->row_array();
		// $this->data['his_training']				= $this->euclid->query("SELECT * FROM HRD_EVH031S WHERE pib_emp# = '$npk' order by START_DATE asc")->result_array();
		$this->data['his_training'] = null;
		$this->data['list_approval_training'] = $this->db->query("
												SELECT
													e.id,
													e.id_user,
													e.enroll_type,
													e.enroll_time,
													me.nama,
													me.head_dept,
													lc.class_name
												FROM enroll_class e
												LEFT JOIN users u ON e.id_user = u.id 
												LEFT JOIN master_employee me ON u.npk = me.npk
												LEFT JOIN learning_class lc ON e.id_class = lc.id
												WHERE STATUS = 1
												AND me.head_dept = '" . $npk . "'
		")->result_array();

		if (!empty($_POST['btn_approve'])) {

			if (!empty($_POST['opt_enroll'])) {

				foreach ($_POST['opt_enroll'] as $key => $value) {
					$this->db->query("
						UPDATE enroll_class
						SET status = 2, approved_date = NOW()
						WHERE id = $value
					");
				}
			}

			redirect('app/menu_atasan');
		} else if (!empty($_POST['btn_reject'])) {
		}


		$this->load->view('app/menu_atasan_approval_training', $this->data);
	}

	public function ajx_mark_read_notification($p_user_id = -1)
	{
		if ($p_user_id != -1) {
			$this->db->query("UPDATE notifications set is_seen = 'Y' WHERE user_id = '$p_user_id'  ");
		}
	}

	public function monitoring($p_menu = 'menus')
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$npk = $this->data['sess_userdata_pakopintar']['npk'];
		$role = $this->data['sess_userdata_pakopintar']['roles_id'];
		$roles_type = $this->data['sess_userdata_pakopintar']['roles_type'];
		$unit = $this->session->userdata['sess_userdata_pakopintar']['UNIT'];
		$this->data['role'] = $role;
		$this->data['role_type'] = $roles_type;
		$this->data['role_user'] = $npk;
		$this->data['page_view'] = "monitoring";
		$this->data['list_dept'] = $this->db->query("SELECT * FROM master_dept where id <> 1")->result_array();
		$this->data['list_plant'] = $this->db->query("SELECT * FROM master_plant")->result_array();

		if ($p_menu == 'menus') {
			$this->data['count'] = $this->app_model->list_apv_assessment($npk);

			$this->load->view('app/monitoring/menus', $this->data);
		} elseif ($p_menu == 'kelas') {

			if ($role == 6) {
				$this->data['list_dept'] = $this->db->query("
					SELECT
						id_dept,
						dept,
						COUNT(1) mp
					FROM master_employee
					WHERE dic = '$npk'
					GROUP BY id_dept,dept
				")->result_array();
			} else if ($role == 3) {
				$this->data['list_dept'] = $this->db->query("
					SELECT
						id_dept,
						dept,
						COUNT(1) mp
					FROM master_employee
					WHERE head_dept = '$npk'
					AND head_dept <> ''
					GROUP BY id_dept,dept
				")->result_array();
			}

			$this->load->view('app/monitoring/monitoring_kelas', $this->data);
		} elseif ($p_menu == 'enroll_mp_by_plant') {

			$this->data['data_plant'] = $this->app_model->monitoring_enroll_mp($unit);
			$this->load->view('app/monitoring/enroll_mp_by_plant', $this->data);
		} elseif ($p_menu == 'enroll_mp_by_plant_dept') {

			$p_area = $this->input->get('area');

			if ($role == 6) {
				$this->data['list_dept'] = $this->db->query("
						SELECT
							me.plant,
							me.id_dept,
							me.dept,
							SUM(CASE WHEN (SELECT COUNT(1) FROM enroll_class WHERE id_user = u.id ) = 0 THEN 0 ELSE 1 END) sudah_enroll,
							SUM(CASE WHEN (SELECT COUNT(1) FROM enroll_class WHERE id_user = u.id ) = 0 THEN 1 ELSE 0 END) belum_enroll
						FROM master_employee me,
						users u 
						WHERE 1=1
						AND me.npk = u.npk
						AND me.plant = '$p_area'
						AND me.dic = $npk
						GROUP BY me.dept
					")->result_array();
			} else if ($role == 3) {

				$this->data['list_dept'] = $this->db->query("
						SELECT
							me.plant,
							me.id_dept,
							me.dept,
							SUM(CASE WHEN (SELECT COUNT(1) FROM enroll_class WHERE id_user = u.id ) = 0 THEN 0 ELSE 1 END) sudah_enroll,
							SUM(CASE WHEN (SELECT COUNT(1) FROM enroll_class WHERE id_user = u.id ) = 0 THEN 1 ELSE 0 END) belum_enroll
						FROM master_employee me,
						users u 
						WHERE 1=1
						AND me.npk = u.npk
						AND me.plant = '$p_area'
						AND me.head_dept = '" . $npk . "'
						AND me.head_dept <> ''
						GROUP BY me.dept
						 

					")->result_array();
			}

			$this->load->view('app/monitoring/enroll_mp_by_plant_dept', $this->data);
		} elseif ($p_menu == 'enroll_mp_by_dept') {
			// $data['list_kelas']		= $this->admin_model->get_data_kelas();

			$p_dept = $this->input->get('dept');
			$p_area = $this->input->get('area');

			$this->data['nama_dept'] = $this->db->query("SELECT dept from master_employee where id_dept = '$p_dept' ")->row()->dept;

			$this->data['mp_by_dept'] = $this->db->query("
				SELECT
					me.plant,
					me.id_dept,
					me.dept,
					me.npk,
					me.nama,
					4 tot_kel,
					SUM((SELECT COUNT(1) FROM enroll_class WHERE id_user = u.id )) qty_enroll
				FROM master_employee me,
				users u 
				WHERE 1=1
				AND me.npk = u.npk
				AND me.plant = '$p_area'
				AND me.id_dept = '$p_dept'
				AND me.npk <> '" . $npk . "'
				GROUP BY me.id_dept, me.npk

			")->result_array();

			$this->load->view('app/monitoring/enroll_mp_by_dept', $this->data);

			// $p_id_dept = $this->input->get('dept');
			// $this->data['mp_by_dept'] = $this->db->query("
			// 	SELECT
			// 		u.id,
			// 		me.npk,
			// 		me.nama,
			// 		me.area,
			// 		me.plant,
			// 		me.id_dept,
			// 		me.dept,
			// 		(SELECT COUNT(1) FROM enroll_class WHERE id_user = u.id ) kelas_di_enroll,
			// 		(SELECT COUNT(1) FROM learning_class WHERE is_publish = 'Y') tot_kelas
			// 	FROM master_employee me
			// 	LEFT JOIN users u ON me.npk = u.npk
			// 	WHERE id_dept = $p_id_dept
			// ")->result_array();

			// $this->load->view('app/monitoring/enroll_mp_by_dept', $this->data);
		} elseif ($p_menu == 'enroll_mp_detail') {
			// $data['list_kelas']		= $this->admin_model->get_data_kelas();

			$p_id_dept = $this->input->get('dept');
			$p_npk = $this->input->get('npk');
			$this->data['nama_mp'] = $this->db->query("
				SELECT nama from master_employee where npk = '$p_npk'
			")->row()->nama;

			$this->data['enroll_class'] = $this->db->query("
				SELECT
					ec.id_class,
					ec.enroll_time,
					DATE_FORMAT(ec.enroll_time, '%d-%M-%Y') enroll_time_formated,
					lc.class_name,
					lc.class_category,
					mc.category_name,
					lc.is_publish,
					me.npk,
					me.nama
				FROM enroll_class ec
				LEFT JOIN learning_class lc ON ec.id_class = lc.id
				LEFT JOIN users u ON ec.id_user = u.id
				LEFT JOIN master_employee me ON u.npk = me.npk
				LEFT JOIN master_category mc ON lc.class_category = mc.id
				WHERE me.npk = '$p_npk'
			")->result_array();


			$this->load->view('app/monitoring/enroll_mp_detail', $this->data);
		}
	}

	public function monitoring_all_kelas()
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$npk = $this->data['sess_userdata_pakopintar']['npk'];
		$role = $this->data['sess_userdata_pakopintar']['roles_id'];
		$this->data['role'] = $role;
		$this->data['page_view'] = "monitoring";
		// var_dump($this->session->userdata('sess_userdata_pakopintar'));
		// return false;

		// $this->data['list_kelas']							= $this->db->query("
		// 	SELECT 
		// 		lc.*,
		// 		mc.category_name
		// 	FROM learning_class lc,
		// 	master_category mc 
		// 	WHERE 1=1
		// 	AND lc.class_category = mc.id
		// 	AND is_publish = 'Y' 
		// 	AND (SELECT
		// 		COUNT(1)
		// 		FROM enroll_progress ep,
		// 		master_employee me
		// 		WHERE ep.npk = me.npk
		// 		AND me.head_dept = '$npk'
		// 		AND ep.class_id = lc.id
		// 		) > 0
		// 	")->result_array();

		$this->data['list_kelas'] = array();


		$this->load->view('app/monitoring/monitoring_all_kelas', $this->data);
	}

	public function monitoring_all_kelas_dept()
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$user_id = $this->data['sess_userdata_pakopintar']['id'];
		$npk = $this->data['sess_userdata_pakopintar']['npk'];
		$role = $this->data['sess_userdata_pakopintar']['roles_id'];

		$catname = isset($_GET['cat']) ? $_GET['cat'] : '';
		$plant = isset($_GET['plant']) ? $_GET['plant'] : '';
		$dept = isset($_GET['dept']) ? $_GET['dept'] : '';
		$progress = isset($_GET['progress']) ? $_GET['progress'] : '';



		$this->data['page_title'] = 'Detail Enroll - Pako Pintar';
		$this->data['menu_name'] = 'report';
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$this->data['enroll'] = $this->app_model->get_enroll_by_plant_dept($catname, $npk);
		$this->data['progress_mp_dept'] = $this->app_model->get_mp_dept_enroll_progress($catname, $dept);
		$this->data['class_name'] = $catname;
		$this->data['plant'] = $plant;
		$this->data['dept'] = $dept;
		$this->data['progress'] = $progress;


		$this->load->view('app/monitoring/monitoring_all_kelas_dept', $this->data);
	}




	public function tna_form_old()
	{
		$this->data['page_title'] = 'TNA Request - Pako Pintar';
		$this->data['menu_name'] = 'report';
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$this->data['request_tna'] = $this->app_model->get_list_tna($this->data['sess_userdata_pakopintar']['npk']);
		$this->data['employee'] = $this->app_model->get_all_emp();

		if (!empty($_POST)) {

			$_cat = $this->input->post('categoryclass');
			if ($_cat == 1) {
				$desc_class = 'BASIC MENTALITY';
			} elseif ($_cat == 2) {
				$desc_class = 'LEADERSHIP';
			} elseif ($_cat == 3) {
				$desc_class = 'TECHNICAL SKILL';
			}

			$_insert = array(
				'request_by' => $this->data['sess_userdata_pakopintar']['npk'],
				'npk' => $this->input->post('npk'),
				'nama' => $this->input->post('nama'),
				'class_tipe' => $this->input->post('classtipe'),
				'class_category' => $desc_class,
				'type_process' => $this->input->post('type_process'),
				'class_name' => $this->input->post('classname'),
				'other_class' => $this->input->post('otherclass'),
				'start_date' => $this->input->post('start_date'),
				'end_date' => $this->input->post('start_date'),
				'status' => 0,
			);

			$result = $this->app_model->input_data($_insert, 'tna_request');
			if ($result) {
				$data['messageIcon'] = "success";
				$this->session->set_flashdata('success', 'Data berhasil di submit');
				redirect('app/tna_form', $data);
			} else {
				$data['messageIcon'] = "error";
				$this->session->set_flashdata('error', 'Ups ada kesalahan');
				redirect('app/tna_form', $data);
			}
		}

		$this->load->view('app/tna_form', $this->data);
	}

	public function tna_form_detail()
	{
		$id = $this->input->post('id');
		echo json_encode($this->app_model->get_detail_tna1($id));
	}

	public function idp_form_detail()
	{
		$id = $this->input->post('id');
		echo json_encode($this->app_model->get_detail_idp1($id));
	}

	public function idp_form_detail2()
	{
		$id = $this->input->post('id');

		$querynya = "
			select a.*,
			case
				when a.assignment_taken_date is not null then a.score
				else 'Belum Melakukan Tes'
			end scorenya,
			case
				when a.assignment_taken_date is not null then 
				case
					when a.score >= b.min_score then 'Lulus'
					else 'Tidak Lulus'
				end
				else 'Belum Melakukan Tes'
			end hasilnya
			from idp_request_result a
			join list_competency b on a.kode_competency = b.kode_transaksi
			where a.kode_request = (select cc.kode_request from idp_request cc where cc.id = $id)
		";
		echo json_encode($this->db->query($querynya)->result_array());
	}

	public function tna_form()
	{
		$this->data['page_title'] = 'PAKO PINTAR';
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$this->data['request_tna'] = $this->app_model->get_list_tna1($this->data['sess_userdata_pakopintar']['npk']);
		$this->data['employee'] = $this->app_model->get_all_emp();
		$this->data['page_view'] = "tna_form";

		$this->load->view('app/tna_form_dev', $this->data);
	}

	public function idp_form_entry($param = null, $param2 = null)
	{
		$this->data['page_title'] = 'Form Permintaan Training - Pako Pintar';
		$this->data['menu_name'] = 'idp_form';
		$this->data['page_view'] = "idp_form";
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$this->data['request_tna'] = $this->app_model->get_list_tna_by_member1($this->data['sess_userdata_pakopintar']['npk']);

		if (!empty($_POST)) {

			$kode = $this->db->query("select concat('IDP',LPAD(count(a.kode_request)+1,5,'0')) kode from idp_request a where year(a.creation_date) = year(now())")->row()->kode;

			$npk_temp = explode(",", $this->input->post('txt_npk1'));
			$data_employee = array();

			if (count($npk_temp) == 1) {
				$data_employee[0][0] = $this->input->post('txt_npk1');
				$data_employee[0][1] = $this->db->query("select a.nama from master_employee a where a.npk = " . $this->input->post('txt_npk1'))->row()->nama;
			} else {
				for ($i = 0; $i < count($npk_temp); $i++) {
					$data_employee[$i][0] = $npk_temp[$i];
					$data_employee[$i][1] = $this->db->query("select a.nama from master_employee a where a.npk = " . $npk_temp[$i])->row()->nama;
				}
			}

			$competency_temp = explode(",", $this->input->post('txt_competency1'));
			$data_competency = array();

			if (count($competency_temp) == 1) {
				$data_competency[0][0] = $this->input->post('txt_competency1');
				$data_competency[0][1] = $this->db->query("select a.name from list_competency a where a.kode_transaksi = '" . $this->input->post('txt_competency1') . "'")->row()->name;
			} else {
				for ($i = 0; $i < count($competency_temp); $i++) {
					$data_competency[$i][0] = $competency_temp[$i];
					$data_competency[$i][1] = $this->db->query("select a.name from list_competency a where a.kode_transaksi = '" . $competency_temp[$i] . "'")->row()->name;
				}
			}

			$datanya = array(
				'kode_request' => $kode,
				'request_by' => $this->data['sess_userdata_pakopintar']['npk'],
				'start_date' => date('Y-m-d', strtotime($this->input->post('start_date'))),
				'end_date' => date('Y-m-d', strtotime($this->input->post('end_date'))),
				'status' => 0
			);

			$result = $this->app_model->input_data($datanya, 'idp_request');


			for ($i = 0; $i < count($data_employee); $i++) {
				$datanya = array(
					'kode_request' => $kode,
					'npk' => $data_employee[$i][0],
					'nama' => $data_employee[$i][1],
					'status' => 0
				);
				$result = $this->app_model->input_data($datanya, 'idp_request_employee');
			}

			for ($i = 0; $i < count($data_competency); $i++) {
				$datanya = array(
					'kode_request' => $kode,
					'kode_competency' => $data_competency[$i][0],
					'name' => $data_competency[$i][1]
				);
				$result = $this->app_model->input_data($datanya, 'idp_request_competency');
			}

			for ($i = 0; $i < count($data_employee); $i++) {
				for ($j = 0; $j < count($data_competency); $j++) {
					$datanya = array(
						'kode_request' => $kode,
						'kode_competency' => $data_competency[$j][0],
						'competency_name' => $data_competency[$j][1],
						'npk' => $data_employee[$i][0],
						'nama' => $data_employee[$i][1],
						'status' => 1,
						'start_date' => date('Y-m-d', strtotime($this->input->post('start_date')))
					);
					$result = $this->app_model->input_data($datanya, 'idp_request_result');
				}
			}

			if ($result) {
				$data['messageIcon'] = "success";
				$this->session->set_flashdata('success', 'Data berhasil di submit');
			} else {
				$data['messageIcon'] = "error";
				$this->session->set_flashdata('error', 'Ups ada kesalahan');
			}

			redirect('app/idp_form', $this->data);
		}
		$this->load->view('app/idp_form_entry1', $this->data);
	}

	public function idp_form()
	{
		$this->data['page_title'] = 'Form Permintaan Training - Pako Pintar';
		$this->data['menu_name'] = 'report';
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$npk = $this->data['sess_userdata_pakopintar']['npk'];
		$this->data['page_view'] = "idp_form";

		$this->data['request_tna'] = $kode = $this->db->query("
			select a.id, a.kode_request, GROUP_CONCAT(c.npk) npk, GROUP_CONCAT(c.nama) nama, 
			a.start_date, a.end_date,
			/*
			case
				when a.start_date = a.end_date 
					then date_format(a.start_date,'%M %Y')
				when year(a.start_date) = year(a.end_date) and month(a.start_date) = month(a.end_date)
					then concat(date_format(a.start_date,'%e'),concat(' - '),date_format(a.end_date,'%e %M %Y'))
				when year(a.start_date) = year(a.end_date)
					then concat(date_format(a.start_date,'%e %M'),concat(' - '),date_format(a.end_date,'%e %M %Y'))
				else 
					concat(date_format(a.start_date,'%e %M %Y'),concat(' - '),date_format(a.end_date,'%e %M %Y'))
			end period,*/
			date_format(a.start_date,'%e %M %Y') period,
			(
				select group_concat(b.name)
				from idp_request_competency b
				where b.kode_request = a.kode_request
			) competency,
			case
			 when a.status = 0 then 'Waiting Div. Head Approval'
                when a.status = 2 then 'Waiting DIC Approval'
                when a.status = 4 then 'Waiting HRD Admin Approval'
                when a.status = 6 then 'Waiting HRD Dept. Head Approval'
                when a.status = 8 then 'Waiting HRD DIC Approval'
                when a.status = 10 then 'Approved'
			end status
			from idp_request a
			join idp_request_employee c on a.kode_request = c.kode_request
			where a.request_by = $npk
			group by a.kode_request
		")->result_array();
		$this->data['employee'] = $this->app_model->get_all_emp();
		$this->load->view('app/idp_form_dev', $this->data);
	}

	public function export_pdf_idp($id)
	{
		$array_month = array('', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
		$data_emp = $this->db->query("
			select 
				b.npk,b.name,
				concat(date_format(date(b.BIRTH_DATE),'%e %M %Y'),concat(' / ',concat(TIMESTAMPDIFF(YEAR, date(b.BIRTH_DATE),date(now())),' Th'))) tgl_lahir,
				'-' join_date,b.GRADE subgol,b.POSITION_NAME posisi,b.UNIT_NAME dept,
				concat((
					select 
						case	
							when c.proyeksi_karir1 = 'SPC' then 'Spesialis'
							else 'Generalis'
						end
					from idp_request_form c
					where c.id = $id
				),concat(' - ',
				(
					select d.name
					from idp_request_form c
					join list_proyeksi_karir d on c.proyeksi_karir2 = d.kode_transaksi
					where c.id = $id
				))) proyeksi_karir,
				(
					select c.promosi_terakhir
					from idp_request_form c
					where c.id = $id
				) promosi_terakhir
			from euclid.masterdata b
			where b.NPK = (select a.npk_emp from idp_request_form a where a.id = $id)
		")->row();

		$data_fail = $this->db->query("
			select 
				b.area_of_development, c.name area_of_development_text, d.name metode_development, b.metode_development_others, 
				b.detail_aktivitas_development,b.due_date, b.target_achievement, b.review, b.result,
				(
					select count(cc.id)
					from idp_request_form_detail cc
					where cc.kode_request = a.kode_request
					and cc.area_of_development = b.area_of_development
				) rowspan
			from idp_request_form a
			join idp_request_form_detail b on a.kode_request = b.kode_request
			join list_competency c on b.area_of_development = c.kode_transaksi
			join list_metode_development d on b.metode_development = d.kode_transaksi
			where a.id = $id
			order by b.area_of_development asc
		")->result_array();


		$data_pass = $this->db->query("
			#pass
			select a.competency_name, a.score, b.*
			from idp_request_result a
			join list_competency_detail b on a.kode_competency = b.kode_competency
			where a.kode_request = (select b.kode_request_idp from idp_request_form b where b.id = $id)
			and a.npk = (select b.npk_emp from idp_request_form b where b.id = $id)
			and b.gol = 
			(
				select f.GRADE
				from euclid.masterdata f
				where f.npk = a.npk
			)
			and b.plant = 
			(
				select g.id_area
				from master_employee g
				where g.npk = a.npk
			)
			and a.score >= b.min_score
		")->result_array();

		$data['data_pass'] = $data_pass;
		$data['data_emp'] = $data_emp;
		$data['data_fail'] = $data_fail;
		// $data['month'] = $array_month[intval($month)];
		// $data['year'] = $year;

		// $datanya = $this->admin_model->export_data($id);

		// $data['data'] = $datanya;

		// if($datanya[0]['kode_request']!=null||$datanya[0]['kode_request']!=''){
		// 	$peserta_temp = $this->admin_model->export_data_peserta($datanya[0]['kode_request']);

		// 	for($i=0;$i<count($peserta_temp);$i++){
		// 		$peserta.=($i+1).". ".$peserta_temp[$i]['nama']." - ".$peserta_temp[$i]['npk']."<br>";
		// 	}
		// }

		// $data['peserta'] = $peserta;

		$this->load->view('admin/export_pdf_idp', $data);
	}

	public function progress_idp1()
	{
		$this->data['page_title'] = 'Progress IDP - Pako Pintar';
		$this->data['menu_name'] = 'report';
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$npk = $this->data['sess_userdata_pakopintar']['npk'];
		$this->data['page_view'] = "progress_idp";

		$this->data['request_tna'] = $kode = $this->db->query("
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
				) statusnya1
			from idp_request a
			join idp_request_result b on a.kode_request = b.kode_request
			join euclid.masterdata c on b.npk = c.NPK
			join master_employee d on b.npk = d.npk,
			list_competency_detail f
			where a.request_by = $npk
			and f.kode_competency = b.kode_competency 
			and f.plant = d.id_area
			and f.gol = c.GRADE
			and b.assignment_taken_date is not null
			group by a.kode_request, b.npk
		")->result_array();
		$this->data['employee'] = $this->app_model->get_all_emp();

		$this->load->view('app/idp_form_dev1', $this->data);
	}

	public function progress_idp1_app_act($kode_request_idp, $npk_emp, $act)
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');

		$role = $this->data['sess_userdata_pakopintar']['roles_id'];
		$role_type = $this->data['sess_userdata_pakopintar']['roles_type'];
		$npk = $this->data['sess_userdata_pakopintar']['npk'];

		$datanya = $this->db->query("
			select sqb.head_dept,sqb.kdiv,sqb.dic, sqa.`status`,sqa.double_approve,sqa.npk_emp
			from idp_request_form sqa
			join master_employee sqb on sqa.npk_emp = sqb.npk
			where sqa.kode_request_idp = '$kode_request_idp' 
			and sqa.npk_emp = '$npk_emp'
		")->row();

		$statusnya = 0;

		echo "statusnya" . $datanya->status;
		echo "<br>";
		echo "npk nya" . $npk;
		echo "<br>";
		//echo "head_dept".$datanya->head_dept;echo "<br>";
		echo "div" . $datanya->kdiv;
		echo "<br>";
		echo "dic" . $datanya->dic;
		echo "<br>";

		echo "<pre>";
		print_r($datanya);
		echo "</pre>";

		if ($datanya->status == 0 && $datanya->npk_emp == $npk) {
			$statusnya = 2;
		} else if ($datanya->status == 2 && str_replace(" ", "", $datanya->kdiv) == str_replace(" ", "", $npk)) {
			echo "sini";
			if ($datanya->kdiv == $datanya->dic) {
				//cek apakah dic nya adalah dic hrd
				if ($datanya->dic == "090002") {
					$statusnya = 8;
				} else {
					$statusnya = 6;
				}
			} else {
				$statusnya = 4;
			}
		} else if ($datanya->status == 4 && $datanya->dic == $npk) {
			$statusnya = 6;
		} else if ($datanya->status == 6) {
			echo "sini gasih";
			if (str_replace(" ", "", $npk) == str_replace(" ", "", "090002")) {
				echo "ga sini?";
				$statusnya = 8;
			}
		}

		echo $statusnya;

		if ($statusnya > 0) {
			if ($act != 1) {
				$statusnya -= 1;
			}
			$querynya = "UPDATE idp_request_form SET status = $statusnya WHERE kode_request_idp = '$kode_request_idp' and npk_emp = $npk_emp ";
			$this->db->query($querynya);
		}

		redirect('app/progress_idp1_app1');
	}

	public function progress_idp1_app()
	{
		$this->data['page_title'] = 'Progress IDP - Pako Pintar';
		$this->data['menu_name'] = 'report';
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$npk = $this->data['sess_userdata_pakopintar']['npk'];
		$this->data['page_view'] = "approval_idp";

		$role = $this->data['sess_userdata_pakopintar']['roles_id'];
		$role_type = $this->data['sess_userdata_pakopintar']['roles_type'];
		$npk = $this->data['sess_userdata_pakopintar']['npk'];

		$statusnya = 0;

		if ($role_type == 'HRD') {
			if ($role == 6) {
				$statusnya = 6;
			}
			// else{
			// 	$this->data['request_tna']	= $this->app_model->get_apv_tna_hrd(6,$npk);
			// }
		} else {
			if ($role == 6 || $role == 3) {
				$statusnya = 2;
			} else if ($role == 6) {
				$statusnya = 4;
			}
		}


		$this->data['request_tna'] = $kode = $this->db->query("
			SELECT *
			FROM (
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
						) statusnya1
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
				) sq1
			where sq1.npk = '$npk'
			and sq1.statusnya1 = '$statusnya'
		")->result_array();
		$this->data['employee'] = $this->app_model->get_all_emp();

		$this->load->view('app/idp_form_dev1_app', $this->data);
	}

	public function progress_idp1_app1()
	{
		$this->data['page_title'] = 'Progress IDP - Pako Pintar';
		$this->data['menu_name'] = 'report';
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$npk = $this->data['sess_userdata_pakopintar']['npk'];
		$this->data['page_view'] = "monitoring";

		$role = $this->data['sess_userdata_pakopintar']['roles_id'];
		$role_type = $this->data['sess_userdata_pakopintar']['roles_type'];
		$npk = $this->data['sess_userdata_pakopintar']['npk'];

		$statusnya = 0;

		if ($role_type == 'HRD') {
			if ($role == 6) {
				$statusnya = 6;
			}
			// else{
			// 	$this->data['request_tna']	= $this->app_model->get_apv_tna_hrd(6,$npk);
			// }
		} else {
			if ($role == 6 || $role == 3) {
				$statusnya = 2;
			} else if ($role == 6) {
				$statusnya = 4;
			}
		}

		$this->data['request_tna'] = $kode = $this->db->query("
			select *
			from(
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
					) statusnya1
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
			) sq1
			where sq1.statusnya1 = $statusnya
		")->result_array();
		$this->data['employee'] = $this->app_model->get_all_emp();

		$this->load->view('app/idp_form_dev1_app', $this->data);
	}
	public function progress_idp1_detail($kode_request, $npk_emp)
	{
		$this->data['page_title'] = 'Progress IDP - Pako Pintar';
		$this->data['menu_name'] = 'report';
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$npk = $this->data['sess_userdata_pakopintar']['npk'];
		$this->data['request_tna'] = $kode = $this->db->query("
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

		$this->data['request_tna_fail'] = $kode = $this->db->query("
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
		$this->data['employee'] = $this->app_model->get_all_emp();

		$this->load->view('app/idp_form_dev1_detail', $this->data);
	}

	public function progress_idp1_req_save()
	{
		echo "halo yutuber";
		$npk_emp = $this->input->post('npk_emp');
		$kode_request = $this->input->post('kode_request');
		$proyeksi = $this->input->post('proyeksi');
		$posisi = $this->input->post('posisi');
		$promosi_terakhir = $this->input->post('promosi_terakhir');
		$data_temp = explode("&&&&", $this->input->post('data'));

		$kode = $this->db->query("select concat('IDPREQ',LPAD(count(a.kode_request)+1,5,'0')) kode from idp_request_form a where year(a.creation_date) = year(now())")->row()->kode;

		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$npk = $this->data['sess_userdata_pakopintar']['npk'];

		$_insert = array(
			'kode_request' => $kode,
			'kode_request_idp' => $kode_request,
			'request_by' => $npk,
			'npk_emp' => $npk_emp,
			'proyeksi_karir1' => $proyeksi,
			'proyeksi_karir2' => $posisi,
			'promosi_terakhir' => $promosi_terakhir,
			'status' => 0
		);

		$result = $this->app_model->input_data($_insert, 'idp_request_form');

		for ($i = 0; $i < count($data_temp) - 1; $i++) {
			$data_temp1 = explode("||||", $data_temp[$i]);

			$_insert = array(
				'kode_request' => $kode,
				'area_of_development' => $data_temp1[0],
				'metode_development' => $data_temp1[1],
				'metode_development_others' => $data_temp1[2],
				'detail_aktivitas_development' => $data_temp1[3],
				'due_date' => $data_temp1[4],
				'target_achievement' => $data_temp1[5],
				'review' => $data_temp1[6],
				'result' => $data_temp1[7],
				'status' => 0
			);
			$result = $this->app_model->input_data($_insert, 'idp_request_form_detail');
		}

		echo "success";
	}

	public function progress_idp1_req($kode_request, $npk_emp)
	{
		$this->data['page_title'] = 'Progress IDP - Pako Pintar';
		$this->data['menu_name'] = 'report';
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$npk = $this->data['sess_userdata_pakopintar']['npk'];
		$this->data['request_tna'] = $kode = $this->db->query("
			select 
				a.request_by,
				b.id, b.kode_request, b.kode_competency, b.competency_name, b.npk, 
				b.nama, b.assignment_taken_date, b.score, c.grade, d.id_area, f.min_score,
				case
					when f.min_score <= b.score then 'PASSED'
					else 'FAIL'
				end status
			from idp_request a
			join idp_request_result b on a.kode_request = b.kode_request
			join euclid.masterdata c on b.npk = c.NPK
			join master_employee d on b.npk = d.npk,
			list_competency_detail f
			where a.request_by = $npk
			and a.kode_request = '$kode_request'
			and b.npk = $npk_emp
			and f.kode_competency = b.kode_competency 
			and f.plant = d.id_area
			and f.gol = c.GRADE
			and b.assignment_taken_date is not null
			group by a.kode_request, b.kode_competency, b.npk, b.id
		")->result_array();
		$this->data['list_proyeksi_karir'] = $kode = $this->db->query("
			select * from list_proyeksi_karir
		")->result_array();
		$this->data['list_metode_development'] = $kode = $this->db->query("
			select * from list_metode_development
		")->result_array();
		$this->data['employee'] = $this->app_model->get_all_emp();
		$this->data['kode_request'] = $kode_request;
		$this->data['npk_emp'] = $npk_emp;

		$this->load->view('app/idp_form_dev1_request', $this->data);
	}

	public function tna_form_entry($param = null, $param2 = null)
	{
		$this->data['page_title'] = 'Form Permintaan Training - Pako Pintar';
		$this->data['menu_name'] = 'report';
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$this->data['request_tna'] = $this->app_model->get_list_tna_by_member($this->data['sess_userdata_pakopintar']['npk'], $param);
		$kode = $this->db->query("select concat('TNA',LPAD(count(a.kode_request)+1,5,'0')) kode from tna_request a where year(a.creation_date) = year(now())")->row()->kode;
		if ($param2 == 1) {
			$develop = 'INDUKSI';
		} elseif ($param2 == 2) {
			$develop = 'REFRESHMENT';
		} elseif ($param2 == 3) {
			$develop = 'SKILL UP';
		} elseif ($param2 == 4) {
			$develop = 'BENCHMARK';
		} elseif ($param2 == 5) {
			$develop = 'SOSIALIASAI';
		} else {
			$develop = '';
		}

		$this->data['param'] = $param;
		$this->data['param2'] = $param2;
		$this->data['training'] = $develop;
		$this->data['employee'] = $this->app_model->get_data_emp($param);

		if (!empty($_GET)) {
			$npk = $this->input->get('employee');
			$key = $this->input->get('classtipe');
			redirect('app/tna_form_entry/' . $npk . '/' . $key . '', $this->data);
		}

		if (!empty($_POST)) {

			$_cat = $this->input->post('txt_categoryclass');
			if ($_cat == 1) {
				$desc_class = 'BASIC MENTALITY';
			} elseif ($_cat == 2) {
				$desc_class = 'LEADERSHIP';
			} elseif ($_cat == 3) {
				$desc_class = 'TECHNICIAL SKILL';
			}

			$_insert = array(
				'request_by' => $this->data['sess_userdata_pakopintar']['npk'],
				'npk' => $this->input->post('txt_npk'),
				'nama' => $this->input->post('txt_nama'),
				'class_tipe' => $develop,
				'class_category' => $desc_class,
				'type_process' => $this->input->post('txt_process'),
				'class_name' => $this->input->post('txt_classname'),
				'other_class' => $this->input->post('otherclass'),
				'start_date' => date('Y-m-d', strtotime($this->input->post('start_date'))),
				'end_date' => date('Y-m-d', strtotime($this->input->post('end_date'))),
				'status' => 0,
			);

			$result = $this->app_model->input_data($_insert, 'tna_request');

			// $insert_data = array(
			// 	'kode_trx' => $kode,
			// 	'send_date' => date("Y-m-d H:i:s"),
			// 	'jenis_trx' => 'TRN',
			// 	'send_date' => date("Y_m-d H:i:s"),
			// 	'recipient_name' => $run[0]['kdiv_name'],
			// 	'recipient_email' => $run[0]['kdiv_email'],
			// 	'att1' => $kadal,
			// 	'sent' => 0
			// );
			// $result = $this->app_model->input_data($insert_data, 'email_notification');

			$dept_id = $this->sessdata['dept_id'];
			$this->data_kadept = $this->db->query("SELECT * from master_employee where npk = (SELECT head_dept from master_employee where npk = '" . $npk . "' and head_dept is not null limit 1 ) ")->row();
			$npk_kadept = $this->data_kadept->npk;
			$uid_kadept = $this->db->query("SELECT * from users where npk = '$npk_kadept' ")->row()->id;
			$nama_kelas = $this->db->query("SELECT * from tna_request where kode_request = '$kode' ")->row()->class_name;

			$notif_msg = '<b>' . explode(" ", $this->sessdata['display_name'])[0] . '</b> meminta persetujuan untuk training ' . $nama_kelas;
			$target_link = base_url('app/menu_atasan');

			$this->db->query("
			INSERT INTO notifications (notif_bg,notif_icon,notif_img,user_id,message,target_link)
			VALUES(
				'primary',
				'fas fa-address-card',
				'',
				'$uid_kadept',
				'$notif_msg',
				'$target_link'
			)
		");


			if ($result) {
				$data['messageIcon'] = "success";
				$this->session->set_flashdata('success', 'Data berhasil di submit');
			} else {
				$data['messageIcon'] = "error";
				$this->session->set_flashdata('error', 'Ups ada kesalahan');
			}

			redirect('app/tna_form_entry/' . $param . '/' . $param2 . '', $this->data);
		}

		$this->load->view('app/tna_form_entry', $this->data);
	}

	public function tna_form_entry_m($param = null, $param2 = null)
	{
		$this->data['page_title'] = 'PAKO PINTAR';
		$this->data['menu_name'] = 'report';
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$this->data['request_tna'] = $this->app_model->get_list_tna_by_member1($this->data['sess_userdata_pakopintar']['npk']);
		$npk = $this->data['sess_userdata_pakopintar']['npk'];
		$created_by = $this->data['sess_userdata_pakopintar']['display_name'];
		$this->data['page_view'] = "tna_form";

		if (!empty($_POST)) {

			$_cat = $this->input->post('txt_categoryclass');
			if ($_cat == 1) {
				$desc_class = 'BASIC MENTALITY';
			} elseif ($_cat == 2) {
				$desc_class = 'LEADERSHIP';
			} elseif ($_cat == 3) {
				$desc_class = 'TECHNICAL SKILL';
			}

			$kode = $this->db->query("SELECT CONCAT('TNA',LPAD(COUNT(a.kode_request)+1,5,'0'),'-','$npk') kode FROM tna_request a")->row()->kode;
			$datanya = array(
				'request_by' => $this->data['sess_userdata_pakopintar']['npk'],
				'class_tipe' => $this->input->post('classtipe'),
				'kode_request' => $kode,
				'class_category' => $desc_class,
				'type_process' => $this->input->post('txt_process'),
				'class_name' => $this->input->post('txt_classname'),
				'competence' => $this->input->post('txt_target'),
				// 'other_class'			=> $this->input->post('txt_target'),
				'level_target' => $this->input->post('lv_target'),
				'start_date' => date('Y-m-d', strtotime($this->input->post('start_date'))),
				'status' => 0,
				'latar_belakang' => $this->input->post('txt_latar_belakang'),
				'tujuan' => $this->input->post('txt_tujuan_pelatihan'),
				'materi' => $this->input->post('txt_materi'),
				'penyelenggara' => $this->input->post('txt_penyelenggara'),
				'trainer' => $this->input->post('txt_trainer'),
				'biaya' => $this->input->post('txt_biaya'),
				'npk' => $npk,
				'nama' => $created_by
			);
			/*
							  echo "<hr><br><pre>";
							  print_r($datanya);
							  echo "</pre><br><hr>";
							  return false;
							  */
			$result = $this->app_model->input_data($datanya, 'tna_request');
			$id_form = $this->db->insert_id();
			print_r($id_form);

			$insert_data = array(
				'id_form' => $id_form,
				'mail_type' => 'FPT',
				'npk' => $npk,
				'status' => 0,
			);
			$this->db->insert('email_notification', $insert_data);

			//================= TRANSAKSI CLASS BARU ========================
			/*
							  $insert2 = array(
								  'kode_request'		=> $kode,
								  'id_request'		=> $id_form,
								  'npk'				=> $npk,
								  'nama_user'			=> $this->data['sess_userdata_pakopintar']['display_name'],
								  'nama_training' 	=> $this->input->post('txt_classname'),
								  'jenis_training'	=> $this->input->post('txt_process'),
								  'kurikulum'			=> $desc_class
							  );
							  $this->db->insert('transaksi_class', $insert2);
							  */

			$this->approval($this->db->insert_id());
			// ======== INSERT EMAIL APPROVAL END ========================

			$dept_id = $this->sessdata['dept_id'];
			$this->data_kadept = $this->db->query("SELECT * from master_employee where npk = (SELECT head_dept from master_employee where npk = '" . $npk . "' and head_dept is not null limit 1 ) ")->row();
			$npk_kadept = $this->data_kadept->npk;
			$uid_kadept = $this->db->query("SELECT * from users where npk = '$npk_kadept' ")->row()->id;
			$nama_kelas = $this->db->query("SELECT * from tna_request where kode_request = '$kode' ")->row()->class_name;
			$notif_msg = '<b>' . explode(" ", $this->sessdata['display_name'])[0] . '</b> meminta persetujuan untuk training ' . $nama_kelas;
			$target_link = base_url('app/menu_atasan');

			// INSERT EMPLOYEE
			foreach ($_POST['select-trainer'] as $user) {
				$cek_nama = $this->db->query("SELECT * FROM euclid.masterdata a WHERE a.NPK = '$user' ")->row()->NAME;
				$datanya = array(
					'kode_request' => $kode,
					'npk' => $user,
					'nama' => $cek_nama,
					'status' => 0
				);
				$result = $this->app_model->input_data($datanya, 'tna_request_employee');
			}
			if ($result) {
				$this->session->set_flashdata('success', 'Data berhasil di submit');
			} else {
				$this->session->set_flashdata('error', 'Ups ada kesalahan');
			}
			redirect('app/tna_form', $this->data);
		}
		$this->load->view('app/tna_form_entry1', $this->data);
	}

	public function tna_form_edit($kode_req)
	{
		$data['page_title'] = 'Assessment Request - Pako Pintar';
		$data['menu_name'] = 'report';
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['page_view'] = "monitoring";
		$uid = $this->sessdata['id'];
		$data['unread_notifications'] = $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$uid'  ")->row()->n_unread;
		$data['list_notifications'] = $this->db->query("SELECT * from notifications WHERE user_id = '$uid' and is_seen = 'N' limit 15")->result_array();
		$data['tna_form'] = $this->db->query("
											SELECT a.*,
												CASE WHEN a.start_date = '1970-01-01' THEN NULL ELSE DATE_FORMAT(a.start_date,'%Y-%m') END start_date2
												-- CASE WHEN a.end_date = '1970-01-01' THEN NULL ELSE DATE_FORMAT(a.end_date,'%Y-%m') END end_date2
											FROM tna_request a 
											WHERE MD5(a.kode_request) = '$kode_req'
										")->row_array();
		$data['list_employee'] = $this->db->query("SELECT * FROM tna_request_employee a WHERE MD5(a.kode_request) = '$kode_req'")->result_array();

		if (!empty($_POST)) {

			$_cat = $this->input->post('txt_categoryclass');
			if ($_cat == 1) {
				$desc_class = 'BASIC MENTALITY';
			} elseif ($_cat == 2) {
				$desc_class = 'LEADERSHIP';
			} elseif ($_cat == 3) {
				$desc_class = 'TECHNICAL SKILL';
			}

			$datanya = array(
				'request_by' => $this->sessdata['npk'],
				'class_tipe' => $this->input->post('classtipe'),
				'kode_request' => $this->input->post('kode_request'),
				'class_category' => $desc_class,
				'type_process' => $this->input->post('txt_process'),
				'class_name' => $this->input->post('txt_classname'),
				'competence' => $this->input->post('txt_target'),
				'level_target' => $this->input->post('txt_level'),
				'start_date' => date('Y-m-d', strtotime($this->input->post('start_date'))),
				'status' => 0,
				'latar_belakang' => $this->input->post('txt_latar_belakang'),
				'tujuan' => $this->input->post('txt_tujuan_pelatihan'),
				'materi' => $this->input->post('txt_materi'),
				'penyelenggara' => $this->input->post('txt_penyelenggara'),
				'trainer' => $this->input->post('txt_trainer'),
				'biaya' => $this->input->post('txt_biaya'),
				'npk' => $this->sessdata['npk'],
				'nama' => $this->sessdata['display_name']
			);

			$this->db->where('kode_request', $_POST['kode_request']);
			$this->db->update('tna_request', $datanya);

			// INERT EMPLOYEE
			$this->db->query("DELETE FROM tna_request_employee WHERE kode_request = '" . $_POST['kode_request'] . "'");
			foreach ($_POST['select-trainer'] as $user) {
				$cek_nama = $this->db->query("SELECT * FROM euclid.masterdata a WHERE a.NPK = '$user' ")->row()->NAME;
				$datanya = array(
					'kode_request' => $this->input->post('kode_request'),
					'npk' => $user,
					'nama' => $cek_nama,
					'status' => 0
				);
				$result = $this->db->insert('tna_request_employee', $datanya);
			}

			if ($result) {
				$this->session->set_flashdata('success', 'Data berhasil di update');
			} else {
				$this->session->set_flashdata('error', 'Ups ada kesalahan');
			}

			redirect('app/tna_form');
		}

		$this->load->view('app/tna_form_edit', $data);
	}

	public function tna_form_delete($kode_req)
	{
		$this->db->query("DELETE FROM tna_request WHERE MD5(kode_request) = '$kode_req'");
		$this->db->query("DELETE FROM tna_request_employee WHERE MD5(kode_request) = '$kode_req'");

		$this->session->set_flashdata('success', 'Delete berhasil');
		redirect('app/tna_form');
	}

	// public function delete_tna_request($npk, $training, $key)
	// {
	// 	$this->app_model->delete_data(array('id' => $key), 'tna_request');
	// 	redirect('app/tna_form_entry/' . $npk . '/' . $training . '');
	// }


	public function tna_request()
	{
		$this->data['page_title'] = 'PAKO PINTAR';
		$this->data['menu_name'] = 'report';
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$this->data['page_view'] = "monitoring";

		$role = $this->data['sess_userdata_pakopintar']['roles_id'];
		$role_type = $this->data['sess_userdata_pakopintar']['roles_type'];
		$npk = $this->data['sess_userdata_pakopintar']['npk'];

		if ($role_type == 'HRD') {
			if ($role == 6) { // DIC HRD
				$this->data['request_tna'] = $this->app_model->get_apv_tna_hrd1($npk);
			} else { // KA DEPT HRD
				$this->data['request_tna'] = $this->app_model->get_apv_tna_hrd($npk);
			}
		} else {
			if ($role == 6 || $role == 3 || $role == 4) { // KA BODY or SUPERVISOR or ADMINISTRATOR
				$this->data['request_tna'] = $this->app_model->get_apv_tna($npk);
			}
		}

		$this->load->view('app/tna_request', $this->data);
	}

	public function idp_request()
	{
		$this->data['page_title'] = 'Assessment Request - Pako Pintar';
		$this->data['menu_name'] = 'report';
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$this->data['page_view'] = "monitoring";

		$role = $this->data['sess_userdata_pakopintar']['roles_id'];
		$role_type = $this->data['sess_userdata_pakopintar']['roles_type'];
		$npk = $this->data['sess_userdata_pakopintar']['npk'];

		if ($role_type == 'HRD') {
			if ($role == 6) {
				// $where = " WHERE a.status IN(0,) ";
				$this->data['request_tna'] = $this->app_model->get_apv_idp_hr($npk);
			} else {
				$where = " WHERE a.status = 0 ";
				$this->data['request_tna'] = $this->app_model->get_apv_idp($where);
			}
		} else {
			if ($role == 6 || $role == 3) {
				$where = " WHERE (a.status = 0 AND emp.kdiv = '" . $npk . "') OR (a.status = 2 AND emp.dic = '" . $npk . "') ";
				$this->data['request_tna'] = $this->app_model->get_apv_idp($where);
			}
		}

		// if ($role == 6 && $role_type = 'HRD') {
		// 	$this->data['request_tna']	= $this->app_model->get_apv_tna_hrd(8);
		// }elseif ($role == 3 && $role_type = 'HRD') {
		// 	$this->data['request_tna']	= $this->app_model->get_apv_tna_hrd(6);
		// }elseif ($role == 6) {
		// 	$this->data['request_tna']	= $this->app_model->get_apv_tna($npk);
		// }else{
		// 	$this->data['request_tna'] = array();
		// }

		$this->load->view('app/idp_request', $this->data);
	}

	public function idp_app()
	{
		$this->data['page_title'] = 'PAKO PINTAR';
		$this->data['menu_name'] = 'report';
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');

		$role = $this->data['sess_userdata_pakopintar']['roles_id'];
		$role_type = $this->data['sess_userdata_pakopintar']['roles_type'];
		$npk = $this->data['sess_userdata_pakopintar']['npk'];

		if ($role_type == 'HRD') {
			if ($role == 6) {
				// $where = " WHERE a.status IN(0,) ";
				$this->data['request_tna'] = $this->app_model->get_apv_idp_hr($npk);
			} else {
				$where = " WHERE a.status = 0 ";
				$this->data['request_tna'] = $this->app_model->get_apv_idp($where);
			}
		} else {
			if ($role == 6 || $role == 3) {
				$where = " WHERE (a.status = 0 AND emp.kdiv = '" . $npk . "') OR (a.status = 2 AND emp.dic = '" . $npk . "') ";
				$this->data['request_tna'] = $this->app_model->get_apv_idp($where);
			} else if ($role == 4) {
				$where = " WHERE (a.status = 0 AND emp.kdiv = '" . $npk . "') OR (a.status = 2 AND emp.dic = '" . $npk . "') ";
				$this->data['request_tna'] = $this->app_model->get_apv_idp($where);
			}
		}
		$this->load->view('app/idp_request', $this->data);
	}

	public function app_tna2($id, $status, $type)
	{
		$status_apv = '';
		if ($status == 0) {
			$status_apv = 2;
		} elseif ($status == 2) {
			$status_apv = 4;
		} elseif ($status == 4) {
			$status_apv = 10;
		}

		// $status_apv = '';
		// if ($status == 0) {
		// 	$status_apv = 2;
		// } elseif ($status == 2) {
		// 	$status_apv = 4;
		// } elseif ($status == 4) {
		// 	$status_apv = 10;
		// }

		if ($type == "INTERNAL") { // INTERNAL
			if ($status == 0) {
				$this->db->where('id', $id);
				$result = $this->db->update('tna_request', array('status' => 4));
				if ($result) {
					$this->session->set_flashdata('success', 'Approve success');
				} else {
					$this->session->set_flashdata('success', 'Approve success');
				}
				redirect('app/tna_request');
			} else {

				$this->db->where('id', $id);
				$result = $this->db->update('tna_request', array('status' => $status_apv));
				if ($result) {
					$this->session->set_flashdata('success', 'Approve success');
				} else {
					$this->session->set_flashdata('success', 'Approve success');
				}
				redirect('app/tna_request');
			}
		} else { // EXTERNAL
			$this->db->where('id', $id);
			$result = $this->db->update('tna_request', array('status' => $status_apv));
			if ($result) {
				$this->session->set_flashdata('success', 'Approve success');
			} else {
				$this->session->set_flashdata('success', 'Approve success');
			}
			redirect('app/tna_request');
		}
	}

	// public function app_tna($param, $key)
	// {
	// 	$roles_id 	= $_SESSION['sess_userdata_pakopintar']['roles_id'];
	// 	$role_type 	= $_SESSION['sess_userdata_pakopintar']['roles_type'];
	// 	$npk 		= $_SESSION['sess_userdata_pakopintar']['npk'];
	// 	$_check 		= $this->app_model->get_detail_tna($key);

	// 	$status = 0;

	// 	if ($param == 'apv') {

	// 		$datanya = $this->db->query("select * from tna_request where id = $key")->row();

	// 		if ($datanya->status > 4) {
	// 			if ($datanya->type_process == "INTERNAL") {
	// 				$status = 10;
	// 			} else {
	// 				$status = 8;

	// 				if (str_replace(" ", "", $npk) == "090002") {
	// 					$status = 10;
	// 				}
	// 				//cek apakah dic sebelumnya pak davy juga, jika iya langsung 10
	// 				if (isset($datanya->double_approve) && $datanya->double_approve == "090002") {
	// 					$status = 10;
	// 				}
	// 			}
	// 		} else {
	// 			//save npk pak davy kalo dic nya itu pak davy
	// 			// $cekdic = $this->db->query("select * from employee where npk = $npk")->row();
	// 			$cekdic = $this->db->query("select * from tna_request a join employee b on a.request_by = b.npk where a.id = " . $key)->row();
	// 			if ($cekdic->dic == "090002") {
	// 				// echo "sini ga";
	// 				$querynya = "update tna_request set double_approve = '090002' where id = " . $key;
	// 				$this->db->query($querynya);
	// 			}

	// 			if ($datanya->status == 0) {
	// 				if ($datanya->type_process == "INTERNAL") {
	// 					$status = 4;
	// 				} else {
	// 					$status = 2;

	// 					$querynya2 = "select * from employee where npk = " . $datanya->request_by;
	// 					$cekdiv = $this->db->query($querynya2)->row();

	// 					if ($cekdiv->kdiv == $cekdiv->dic) {
	// 						$status = 4;
	// 					}

	// 					//cek dic apakah pak davy
	// 					$querynya2 = "select * from tna_request where id = " . $key;
	// 					$cekdic2 = $this->db->query($querynya2)->row();
	// 					if (isset($cekdic2->double_approve) && $cekdic2->double_approve == "090002") {
	// 						// echo "sini ga";
	// 						$status = 4;
	// 					}
	// 				}
	// 			} else if ($datanya->status == 2) {
	// 				$status = 4;
	// 			}
	// 		}
	// 	}

	// 	//notifikasi email
	// 	$_apv = array('status' => $status);
	// 	$result = $this->app_model->update_data(array('id' => $key), $_apv, 'tna_request');
	// 	if ($result) {
	// 		$data['messageIcon'] = "success";
	// 		$this->session->set_flashdata('success', 'Pengajuan di approve');
	// 		if ($param == 'apv') {
	// 			// $this->sendmail($key);

	// 			$query_email = "
	// 				SELECT 
	// 					a.id, a.kode_request, 
	// 					a.request_by npk_requester, b.nama requester_name, b.email requester_email,
	// 					dept.npk npk_kdept, dept.nama dept_name, dept.email dept_email,
	// 					c.npk npk_kdiv, c.nama kdiv_name, c.email kdiv_email,
	// 					d.npk npk_dic, d.nama dic_name, d.email dic_email,
	// 					'Ericka Hanna' hrd_name, 'ericka.hanna@pakoauina.com' hrd_email
	// 				FROM tna_request a
	// 				JOIN master_employee b ON a.request_by = b.npk
	// 				JOIN master_employee dept ON b.head_dept = dept.npk
	// 				JOIN master_employee c ON b.kdiv = c.npk
	// 				JOIN master_employee d ON b.dic = d.npk
	// 				WHERE a.id = $key
	// 			";

	// 			$run = $this->db->query($query_email)->result_array();
	// 			$dept_id 			= $this->sessdata['dept_id'];
	// 			$this->data_kadept 	= $this->db->query("SELECT * from master_employee where npk = (SELECT head_dept from master_employee where npk = '" . $npk . "' and head_dept is not null limit 1 ) ")->row();
	// 			$uid				= '9570';
	// 			$nama_kelas 		= $run['materi'];
	// 			$notif_msg 			= '<b>' . explode(" ", $this->sessdata['display_name'])[0] . '</b> Telah menyetujui permintaan Training ' .  $nama_kelas;
	// 			$target_link 		= base_url('app/progress_kelas');

	// 			$this->db->query("
	// 				INSERT INTO notifications (notif_bg,notif_icon,notif_img,user_id,message,target_link)
	// 				VALUES(
	// 					'primary',
	// 					'fas fa-address-card',
	// 					'',
	// 					'$uid',
	// 					'$notif_msg',
	// 					'$target_link'
	// 					)
	// 				");

	// 			$insert_data = array();

	// 			if (count($run) > 0) {
	// 				if ($status == 2) {
	// 					$insert_data = array(
	// 						'kode_trx' => $run[0]['kode_request'],
	// 						'send_date' => date("Y-m-d H:i:s"),
	// 						'jenis_trx' => 'TRN',
	// 						'send_date' => date("Y_m-d H:i:s"),
	// 						'recipient_name' => $run[0]['dic_name'],
	// 						'recipient_email' => $run[0]['dic_email'],
	// 						'att1' => $status,
	// 						'sent' => 0
	// 					);
	// 					$result = $this->app_model->input_data($insert_data, 'email_notification');
	// 				} else if ($status == 4) {
	// 					$insert_data = array(
	// 						'kode_trx' => $run[0]['kode_request'],
	// 						'send_date' => date("Y-m-d H:i:s"),
	// 						'jenis_trx' => 'TRN',
	// 						'send_date' => date("Y_m-d H:i:s"),
	// 						'recipient_name' => $run[0]['hrd_name'],
	// 						'recipient_email' => $run[0]['hrd_email'],
	// 						'att1' => $status,
	// 						'sent' => 0
	// 					);
	// 					$result = $this->app_model->input_data($insert_data, 'email_notification');
	// 				} else if ($status == 8) {
	// 					$insert_data = array(
	// 						'kode_trx' => $run[0]['kode_request'],
	// 						'send_date' => date("Y-m-d H:i:s"),
	// 						'jenis_trx' => 'TRN',
	// 						'send_date' => date("Y_m-d H:i:s"),
	// 						'recipient_name' => $run[0]['dic_name'],
	// 						'recipient_email' => $run[0]['dic_email'],
	// 						'att1' => $status,
	// 						'sent' => 0
	// 					);
	// 					$result = $this->app_model->input_data($insert_data, 'email_notification');
	// 				} else if ($status == 10) {
	// 					$insert_data = array(
	// 						'kode_trx' => $run[0]['kode_request'],
	// 						'send_date' => date("Y-m-d H:i:s"),
	// 						'jenis_trx' => 'TRN',
	// 						'send_date' => date("Y_m-d H:i:s"),
	// 						'recipient_name' => $run[0]['requester_name'],
	// 						'recipient_email' => $run[0]['requester_email'],
	// 						'att1' => $status,
	// 						'sent' => 0
	// 					);
	// 					$result = $this->app_model->input_data($insert_data, 'email_notification');
	// 				}
	// 			}
	// 		}
	// 	} else {
	// 		$data['messageIcon'] = "error";
	// 		$this->session->set_flashdata('success', 'Pengajuan di reject !');
	// 	}
	// 	redirect('app/tna_request', $data);
	// }


	public function app_idp($param, $key)
	{
		$roles_id = $_SESSION['sess_userdata_pakopintar']['roles_id'];
		$role_type = $_SESSION['sess_userdata_pakopintar']['roles_type'];
		$npk = $_SESSION['sess_userdata_pakopintar']['npk'];
		$_check = $this->app_model->get_detail_tna($key);


		if ($param == 'apv') {

			$datanya = $this->db->query("select * from idp_request where id = $key")->row();

			if ($datanya->status < 4) {
				// echo "333";
				// $cekdic = $this->db->query("select * from idp_request a join employee b on a.request_by = b.npk where a.id = ".$key)->row();
				// if($cekdic->dic=="090002"){
				// 	// echo "sini ga";
				// 	$querynya ="update idp_request set double_approve = '090002' where id = ".$key;
				// 	$this->db->query($querynya);
				// }

				$status = 4;

				/*
										if($datanya->kdiv==$datanya->dic){

										}else{
											$status = 2;
										}*/
			} else if ($datanya->status == 4) {
				// echo "122";
				// if(isset($datanya->double_approve) && $datanya->double_approve=="090002"){
				$status = 10;
				// }else{
				// 	$status = 8;
				// }
			} else {
				// echo "1";
				$status = 2;
			}
		}


		$_apv = array('status' => $status);
		$result = $this->app_model->update_data(array('id' => $key), $_apv, 'idp_request');
		if ($result) {
			$data['messageIcon'] = "success";
			$this->session->set_flashdata('success', 'Pengajuan di approve');
			if ($param == 'apv') {
				$this->sendmail($key);
			}
		} else {
			$data['messageIcon'] = "error";
			$this->session->set_flashdata('success', 'Pengajuan di reject !');
		}
		redirect('app/idp_request', $data);
	}




	public function app_tna_hrd($param, $level, $key)
	{
		if ($param == 'apv') {
			if ($level == 'mgr') {
				$status = 8;
			} elseif ($level == 'dic') {
				$status = 10;
			}
		} else {
			if ($level == 'mgr') {
				$status = 5;
			} elseif ($level == 'dic') {
				$status = 7;
			}
		}

		//notifikasi email
		$_apv = array('status' => $status);
		$result = $this->app_model->update_data(array('id' => $key), $_apv, 'tna_request');

		if ($result) {
			$data['messageIcon'] = "success";
			$this->session->set_flashdata('success', 'Pengajuan di approve');
		} else {
			$data['messageIcon'] = "error";
			$this->session->set_flashdata('success', 'Pengajuan di reject !');
		}

		redirect('app/tna_request', $data);
	}




	public function fetch_detail_tna()
	{
		$key = $this->input->get('key');
		$data = $this->app_model->get_detail_tna($key);
		echo json_encode($data);
	}


	public function fetch_employee_data()
	{
		$key = $this->input->get('key');
		$data = $this->app_model->get_data_emp($key);
		echo json_encode($data);
	}


	public function get_class()
	{
		$key = $this->input->post('key');
		$param = $this->input->post('param');

		if ($param == 'INTERNAL') {
			$data = $this->app_model->get_data_class($key);
		} else {
			$data = $this->app_model->get_data_class_external($key);
		}

		echo json_encode($data);
	}

	public function get_metode_development()
	{
		$data = $this->db->query("select * from list_metode_development")->result_array();
		echo json_encode($data);
	}

	// public function get_class_by_id()
	// {
	// 	$key 	= $this->input->post('key');
	// 	$data = $this->app_model->get_adta_class($key);
	// 	echo json_encode($data);
	// }	


	public function sendmail($key)
	{
		// 	$to = array('ali.almansyur@pakoakuina.com');
		// 	$penerima 	= array_filter($to,'strlen');
		// 	$data['key'] = $key;
		// 	$mesg 	= $this->load->view('app/v_approval',$data,TRUE);
		// 	$config = array(
		// 		'protocol'  => 'smtp',
		// 		'smtp_host' => '192.168.10.9',
		// 		'smtp_port' => 25,
		// 		'smtp_user' => 'ali.almansyur@pakoakuina.com',
		// 		'smtp_pass' => 'Pako.2020',
		// 		'mailtype'  => 'html',
		// 		'charset'   => 'utf-8'
		// 	);
		// 	$this->email->initialize($config);
		// 	$this->email->set_mailtype("html");
		// 	$this->email->set_newline("\r\n");
		// 	$this->email->to($penerima);
		// 	$this->email->from('no.reply@pakoakuina.com','PAKOPINTAR');
		// 	$this->email->subject('APPROVAL PENGAJUAN TNA - PAKOPINTAR #'.$key.'');
		// 	$this->email->message($mesg);
		// 	$this->email->send();
	}
	public function update_phone()
	{
		$roles_id = $_SESSION['sess_userdata_pakopintar']['roles_id'];
		$role_type = $_SESSION['sess_userdata_pakopintar']['roles_type'];

		$_key = array('npk' => $this->input->post('txt_npk'));
		$_data = array('phone' => $this->input->post('txt_phone'));
		$result = $this->app_model->update_data($_key, $_data, 'master_employee');
		if ($result) {
			$data['messageIcon'] = "success";
			$this->session->set_flashdata('success', 'Data berhasil di perbaharui');
		} else {
			$data['messageIcon'] = "error";
			$this->session->set_flashdata('success', 'Pembaruan Data gagal !');
		}
		redirect('app/cari_kelas', $data);
	}

	public function kebutuhan_training()
	{
		$npk = $this->session->userdata['sess_userdata_pakopintar']['npk'];
		$data['page_view'] = "kebutuhan_training";
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$uid = $_SESSION['sess_userdata_pakopintar']['id'];
		// $data['role'] = $_SESSION['sess_userdata_pakopintar']['role'];
		$data['unread_notifications'] = $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$uid'  ")->row()->n_unread;
		$data['list_notifications'] = $this->db->query("SELECT * from notifications WHERE user_id = '$uid' and is_seen = 'N' limit 15")->result_array();

		$data['code'] = "AP-" . date('m') . $npk . '-' . date('dh');

		$this->load->view("app/form/menu_form_dept", $data);
	}

	public function input_form($code, $jenis_training)
	{
		$data['page_view'] = "kebutuhan_training";
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$uid = $_SESSION['sess_userdata_pakopintar']['id'];
		// $data['role'] = $_SESSION['sess_userdata_pakopintar']['role'];
		$data['unread_notifications'] = $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$uid'  ")->row()->n_unread;
		$data['list_notifications'] = $this->db->query("SELECT * from notifications WHERE user_id = '$uid' and is_seen = 'N' limit 15")->result_array();
		$data['jenis_training'] = $jenis_training;
		$data['code'] = $code;

		$this->load->view('app/form/kebutuhan-training', $data);
	}

	public function next_input_form()
	{
		$npk = $this->session->userdata['sess_userdata_pakopintar']['npk'];

		if (!isset($_POST['judul'])) {
			redirect('app/kebutuhan_training');
		}

		$code = $_POST['code'];
		$judul = $_POST['judul'];
		$jenis_training = $_POST['jenis_training'];
		$sasaran = $_POST['sasaran_training'];
		$category = $_POST['category'];
		$bulan = $_POST['bulan'];
		$jml_peserta = $_POST['jml_peserta'];

		$input = array(
			'code_txn' => $code,
			'npk' => $npk,
			'jenis_training' => $jenis_training,
			'status' => '1',
			'step' => 1,
			'create_date' => date('Y-m-d H:i:s'),
		);
		$this->db->insert('form_kebutuhan_training', $input);

		for ($i = 0; $i < count($judul); $i++) {
			$data = array(
				'code_txn' => $code,
				'judul_training' => $judul[$i],
				'category' => $category[$i],
				'sasaran_training' => $sasaran[$i],
				'agenda' => $bulan[$i],
				'jml_peserta' => $jml_peserta[$i],
				'create_date' => date('Y-m-d H:i:s'),
			);
			$this->db->insert('form_kebutuhan_training_detail', $data);
		}

		redirect('app/monitoring_form/' . $code);
	}

	// public function input_users($code)
	// {
	// 	$data['page_view'] = "kebutuhan_training";
	// 	$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
	// 	$uid = $_SESSION['sess_userdata_pakopintar']['id'];
	// 	$data['unread_notifications']	= $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$uid'  ")->row()->n_unread;
	// 	$data['list_notifications']	= $this->db->query("SELECT * from notifications WHERE user_id = '$uid' and is_seen = 'N' limit 15")->result_array();
	// 	$data['code'] = $code;

	// 	$data['list'] = $this->db->query(
	// 				"SELECT a.id, a.code_txn, a.category, a.judul_training, a.tujuan_training, a.lembaga, a.biaya, DATE_FORMAT(STR_TO_DATE(a.agenda, '%Y-%m'), '%M %Y') agenda,
	// 					(SELECT COUNT(b.npk)
	// 					FROM form_kebutuhan_training_users b
	// 					WHERE b.id_form = a.id
	// 					) peserta
	// 				FROM form_kebutuhan_training_detail a
	// 				WHERE a.code_txn = '$code'"
	// 			)->result_array();

	// 	$data['list_user'] = $this->db->query(
	// 				"SELECT *
	// 				FROM users a
	// 				WHERE a.display_name != ''
	// 				ORDER BY a.display_name ASC"
	// 			)->result_array();

	// 	$data['filter'] = $this->db->query(
	// 				"SELECT X.*
	// 				FROM (
	// 					SELECT a.id, a.code_txn, a.category, a.judul_training, a.tujuan_training, a.lembaga, a.biaya, DATE_FORMAT(STR_TO_DATE(a.agenda, '%Y-%m'), '%M %Y') agenda,
	// 						(SELECT COUNT(b.npk)
	// 						FROM form_kebutuhan_training_users b
	// 						WHERE b.id_form = a.id) peserta
	// 					FROM form_kebutuhan_training_detail a
	// 					WHERE a.code_txn = '$code'
	// 					)x
	// 				WHERE x.peserta = 0"
	// 		)->num_rows();

	// 	$this->load->view('app/form/input_users_',$data);
	// }

	// public function submit_input_peserta()
	// {
	// 	$peserta = $_POST['select_peserta'];
	// 	$id = $_POST['id'];
	// 	$code = $_POST['code'];

	// 	for ($i=0; $i < count($peserta); $i++) { 
	// 		$data = array(
	// 			'code_txn' => $code,
	// 			'id_form' => $id,
	// 			'npk' => $peserta[$i],
	// 		);
	// 		$this->db->insert('form_kebutuhan_training_users', $data);
	// 	}

	// 	redirect('app/input_users/'.$code);
	// }

	public function monitoring_form()
	{
		$data['page_view'] = "kebutuhan_training";
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$npk = $this->session->userdata['sess_userdata_pakopintar']['npk'];
		$uid = $_SESSION['sess_userdata_pakopintar']['id'];
		$data['unread_notifications'] = $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$uid'  ")->row()->n_unread;
		$data['list_notifications'] = $this->db->query("SELECT * from notifications WHERE user_id = '$uid' and is_seen = 'N' limit 15")->result_array();

		$data['data'] = $this->db->query(
			"SELECT a.*, DATE_FORMAT(a.create_date, '%d-%m-%Y') tgl,
				(SELECT COUNT(b.judul_training)
				FROM form_kebutuhan_training_detail b
				WHERE b.code_txn = a.code_txn) jml_training,
				(SELECT SUM(b.jml_peserta)
				FROM form_kebutuhan_training_detail b
				WHERE b.code_txn = a.code_txn) jml_peserta,
				case
					when a.`status` = '1' then 'Waiting Div'
					when a.status = '2' AND (SELECT COUNT(s.id) 
											FROM form_permintaan_training s 
											JOIN form_kebutuhan_training_detail d ON d.id = s.id_form_detail 
											WHERE d.code_txn = a.code_txn) 
											!= 
											(SELECT COUNT(b.judul_training)
											FROM form_kebutuhan_training_detail b
											WHERE b.code_txn = a.code_txn) then 'Lengkapi Form!'
					when a.status = '2' AND (SELECT COUNT(s.id) 
											FROM form_permintaan_training s 
											JOIN form_kebutuhan_training_detail d ON d.id = s.id_form_detail 
											WHERE d.code_txn = a.code_txn) 
											= 
											(SELECT COUNT(b.judul_training)
											FROM form_kebutuhan_training_detail b
											WHERE b.code_txn = a.code_txn) then 'OK'
				END status_
			FROM form_kebutuhan_training a
			WHERE a.npk = '$npk'
			ORDER BY a.id DESC
		"
		)->result_array();

		$this->load->view('app/form/monitoring_form', $data);
	}

	public function detail_form($code_txn)
	{
		$data['page_view'] = "kebutuhan_training";
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['npk'] = $this->session->userdata['sess_userdata_pakopintar']['npk'];
		$uid = $_SESSION['sess_userdata_pakopintar']['id'];
		$data['unread_notifications'] = $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$uid'  ")->row()->n_unread;
		$data['list_notifications'] = $this->db->query("SELECT * from notifications WHERE user_id = '$uid' and is_seen = 'N' limit 15")->result_array();
		$data['list_training'] = $this->app_model->get_detail_form($code_txn);
		$data['header'] = $this->app_model->header_form($code_txn);
		$data['list_user'] = $this->db->query("SELECT * FROM euclid.masterdata a ORDER BY a.NAME ASC")->result_array();
		$data['code_txn'] = $code_txn;

		$this->load->view('app/form/detail_form', $data);
	}

	public function approval_form()
	{
		$data['page_view'] = "kebutuhan_training";
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$npk = $this->session->userdata['sess_userdata_pakopintar']['npk'];
		$uid = $_SESSION['sess_userdata_pakopintar']['id'];
		$data['unread_notifications'] = $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$uid'  ")->row()->n_unread;
		$data['data'] = $this->db->query(
			"SELECT q1.*
			FROM (
					SELECT a.*, DATE_FORMAT(a.create_date, '%d-%m-%Y') tgl, us.display_name pemohon,
						(SELECT COUNT(b.judul_training)
						FROM form_kebutuhan_training_detail b
						WHERE b.code_txn = a.code_txn) jml_training,
						(SELECT SUM(c.jml_peserta)
						FROM form_kebutuhan_training_detail c
						WHERE c.code_txn = a.code_txn
						GROUP BY c.code_txn) jml_peserta,
						case
							when a.`status` = '1' AND a.step = 1 then 'Waiting Div'
							when a.status = '2' AND a.step = 1 then 'Waiting HRD'
						END status_,
						case
							when a.status = '1' AND a.step = 1 then d.kdiv
						END curent_apv
					FROM form_kebutuhan_training a
					JOIN master_employee d ON d.npk = a.npk
					JOIN users us ON us.npk = a.npk
			)q1
			WHERE q1.curent_apv = '$npk'"
		)->result_array();
		$data['list_approval'] = $this->app_model->list_approval_form();

		$this->load->view('app/form/approval_form', $data);
	}

	public function approve_kdiv($status, $code_txn)
	{
		if ($status == "approve") {
			$this->db->where('code_txn', $code_txn);
			$this->db->update('form_kebutuhan_training', array('status' => '2'));
			$this->session->set_flashdata('success', 'Form Berhasil di approve');
			redirect('app/approval_form');
		} elseif ($status == "reject") {
			$this->db->where('code_txn', $code_txn);
			$this->db->update('form_kebutuhan_training', array('status' => '3'));
			$this->session->set_flashdata('error', 'Form reject');
			redirect('app/approval_form');
		}
	}

	public function submit_form_permintaan_training($code_txn)
	{
		$data = array(
			'code_txn' => $code_txn,
			'id_form_detail' => $_POST['id_form'],
			'jenis_pelatihan' => $_POST['jenis_pelatihan'],
			'latar_belakang' => $_POST['latar_belakang'],
			'tujuan' => $_POST['tujuan_pelatihan'],
			'materi' => $_POST['materi'],
			'tempat' => $_POST['tempat'],
			'penyelenggara' => $_POST['penyelenggara'],
			'instruktur' => $_POST['instruktur'],
			'biaya' => $_POST['biaya'],
			'create_date' => date('Y-m-d H:i:s'),
		);
		$this->db->insert('form_permintaan_training', $data);

		$no = 1;
		$peserta = [];
		foreach ($_POST['peserta'] as $man) {
			$peserta = array(
				'code_txn' => $code_txn,
				'id_form' => $_POST['id_form'],
				'no' => $no++,
				'npk' => $man,
				'create_date' => date('Y-m-d H:i:s'),
			);

			$this->db->insert('form_kebutuhan_training_users', $peserta);
		}

		$this->session->set_flashdata('success', 'Form Submited.');
		redirect('app/detail_form/' . $code_txn);
	}


	public function show_detail_form($id)
	{
		$data['page_view'] = "kebutuhan_training";
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['npk'] = $npk = $this->session->userdata['sess_userdata_pakopintar']['npk'];
		$uid = $_SESSION['sess_userdata_pakopintar']['id'];
		$data['unread_notifications'] = $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$uid'  ")->row()->n_unread;
		$data['list_notifications'] = $this->db->query("SELECT * from notifications WHERE user_id = '$uid' and is_seen = 'N' limit 15")->result_array();
		$data['detail'] = $this->app_model->data_detail_form($id);

		$this->load->view('app/form/detail_form_report', $data);
	}


	public function approve_form_training($status, $id_form)
	{
		$check = $this->db->query(
			"SELECT a.*, b.jenis_training
			FROM form_permintaan_training a
			JOIN form_kebutuhan_training b ON b.code_txn = a.code_txn
			where a.id = $id_form
		"
		)->row_array();

		if ($status == "approve") {

			$update_stats = '';
			if ($check['status'] == 1 && $check['jenis_training'] == "INTERNAL") {
				$update_stats = 4;
			} elseif ($check['status'] == 1 && $check['jenis_training'] == "EXTERNAL") {
				$update_stats = 2;
			} elseif ($check['status'] == 2 && $check['jenis_training'] == "EXTERNAL") {
				$update_stats = 5;
			} elseif ($check['status'] == 7 && $check['jenis_training'] == "INTERNAL") {
				$update_stats = 11;
			} elseif ($check['status'] == 7 && $check['jenis_training'] == "EXTERNAL") {
				$update_stats = 9;
			} elseif ($check['status'] == 9) {
				$update_stats = 11;
			}
			$this->db->where('id', $id_form);
			$this->db->update('form_permintaan_training', array('status' => $update_stats));

			$this->session->set_flashdata('success', 'Approve success.');
			redirect('app/approval_form');
		} elseif ($status == "reject") {

			$update_stats = '';
			if ($check['status'] == 1) {
				$update_stats = 3;
			} elseif ($check['status'] == 2) {
				$update_stats = 5;
			}
			$this->db->where('id', $id_form);
			$this->db->update('form_permintaan_training', array('status' => $update_stats));

			$this->session->set_flashdata('success', 'Reject success.');
			redirect('app/approval_form');
		}
	}

	// public function pako_libraryst_old()
	// {
	// $data['files'] = scandir('\\\192.168.31.5\cdc-pakogroup\1. ALLOY WHEEL PROCESS\A. CASTING\01. Flow Process');
	// echo '<pre>';
	// var_dump($files);

	// $base_path = '/192.168.31.5/cdc-pakogroup/1. ALLOY WHEEL PROCESS/A. CASTING/01. Flow Process/';

	// foreach ($data['files'] as $val) {
	// 	echo "<a href='" . $base_path . $val . "' download>asas</a>";
	// }

	// header('Content-Type: application/csv');
	// header('Content-Disposition: attachment; filename=2W - PROSES GRAVITY DIE CASTING REV 1.pptx');
	// header('Pragma: no-cache');
	// readfile("/192.168.31.5/cdc-pakogroup/1. ALLOY WHEEL PROCESS/A. CASTING/01. Flow Process/2W - PROSES GRAVITY DIE CASTING REV 1.pptx");

	// 	$data['page_view'] = "pako_library";
	// 	$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
	// 	$data['npk'] = $npk = $this->session->userdata['sess_userdata_pakopintar']['npk'];
	// 	$uid = $_SESSION['sess_userdata_pakopintar']['id'];
	// 	$data['unread_notifications']	= $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$uid'  ")->row()->n_unread;
	// 	$data['list_notifications']	= $this->db->query("SELECT * from notifications WHERE user_id = '$uid' and is_seen = 'N' limit 15")->result_array();


	// 	if(!isset($_POST['linknow'])){
	// 		// $data['files'] = scandir('\\\192.168.31.5\cdc-pakogroup');
	// 		$data['files'] = scandir('\\'.'\192.168.31.5\cdc-pakogroup');
	// 	}else{
	// 		$data['datalink'] = $this->input->post('linkbefore');
	// 		$data['files'] = scandir(strval( "'" . $data['datalink']. $_POST['linknow'] . "'"));

	// 		// $data['files'] = scandir('//192.168.31.5/cdc-pakogroup/' . $_POST['linknow']);
	// 	}	

	// 	$this->load->view('app/pako_libraryst', $data);
	// }

	public function pako_libraryst()
	{
		$data['page_view'] = "pako_library";
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['npk'] = $npk = $data['sess_userdata_pakopintar']['npk'];
		$uid = $data['sess_userdata_pakopintar']['id'];
		$data['unread_notifications'] = $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$uid'")->row()->n_unread;
		$data['list_notifications'] = $this->db->query("SELECT * from notifications WHERE user_id = '$uid' and is_seen = 'N' limit 15")->result_array();

		// Base path to root of library files
		$data['base_default_path'] = 'C:/laragon/www/cdc-pakogroup/';

		// Ambil URL parameter `furl` atau kosong jika tidak ada
		$furl = $this->input->get('furl') ?? '';

		// Normalisasi path
		$furl = urldecode($furl);

		// Set default path jika kosong
		if (empty($furl)) {
			$furl = ''; // atau misalnya 'Spesific Technical/' jika ingin default
		}

		// Gabungkan path penuh
		$full_path = $data['base_default_path'] . $furl;
		$data['current_path'] = $furl;

		$list_dir = array();

		if (is_dir($full_path)) {
			$data['files'] = scandir($full_path);
		} else {
			$data['files'] = []; // fallback jika folder tidak valid
		}

		// Loop semua isi folder dan simpan info nama & tipe
		foreach ($data['files'] as $key => $value) {
			if ($key > 1) { // abaikan "." dan ".."
				$is_files = !is_dir($full_path . '/' . $value);
				array_push($list_dir, array(
					'dir_name' => $value,
					'is_files' => $is_files,
					'file_type' => $is_files ? pathinfo($full_path . '/' . $value, PATHINFO_EXTENSION) : ''
				));
			}
		}

		$data['list_dir'] = $list_dir;

		$this->load->view('app/pako_libraryst', $data);
	}

	public function download_filedir()
	{

		$path = urldecode($_GET['furl']);

		$file = 'C:/laragon/www/cdc-pakogroup/' . $path; // Replace with the actual file path

		if (file_exists($file)) {
			header('Content-Description: File Transfer');
			header('Content-Type: application/octet-stream');
			header('Content-Disposition: attachment; filename=' . basename($file));
			header('Content-Transfer-Encoding: binary');
			header('Expires: 0');
			header('Cache-Control: must-revalidate');
			header('Pragma: public');
			header('Content-Length: ' . filesize($file));
			ob_clean();
			flush();
			readfile($file);
			exit;
		} else {
			echo "File not found.";
		}
	}

	public function pako_library()
	{
		$data['page_view'] = "pako_library";
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['npk'] = $npk = $this->session->userdata['sess_userdata_pakopintar']['npk'];
		$uid = $_SESSION['sess_userdata_pakopintar']['id'];
		$data['unread_notifications'] = $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$uid'")->row()->n_unread;
		$data['list_notifications'] = $this->db->query("SELECT * from notifications WHERE user_id = '$uid' and is_seen = 'N' limit 15")->result_array();

		// ==== Tambahan untuk pencarian & filter ====
		$keyword = trim($this->input->get('search')); // ambil nilai dari input pencarian / filter

		if ($keyword === '' || strtolower($keyword) === 'semua kata kunci') {
			// Jika kosong atau pilih "Semua Kata Kunci", ambil semua data
			$data['glosa'] = $this->app_model->get_all_glosa();
		} else {
			// Jika ada kata pencarian, ambil data sesuai keyword
			$this->db->like('nama_glosarium', $keyword);
			$this->db->or_like('kata_kunci', $keyword);
			$data['glosa'] = $this->db->get('glosa')->result();
		}
		// ==== Akhir tambahan ====

		// Ambil daftar departemen (jika perlu di view)
		$data['departments'] = $this->app_model->get_departments();

		// Ambil daftar golongan dari database euclid
		$euclid_db = $this->load->database('euclid', TRUE);
		$data['users_gol'] = $euclid_db->distinct()->select('grade')->from('masterdata')->get()->result();

		// Ambil daftar kata_kunci unik dari tabel glosa
		$this->db->distinct()->select('kata_kunci')->from('glosa');
		$data['kata_kunci_list'] = $this->db->get()->result();

		// Load view yang sudah menggunakan container & card glosarium
		$this->load->view('app/pako_library', $data);
	}



	public function view_pako_library($id_materi)
	{
		$data['page_view'] = "pako_library";
		$npk = $this->session->userdata['sess_userdata_pakopintar']['npk'];
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$uid = $_SESSION['sess_userdata_pakopintar']['id'];
		$data['unread_notifications'] = $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$uid'  ")->row()->n_unread;
		$data['list_notifications'] = $this->db->query("SELECT * from notifications WHERE user_id = '$uid' and is_seen = 'N' limit 15")->result_array();

		date_default_timezone_set("Asia/Bangkok");

		$check = $this->db->query("SELECT * FROM log_user_library a WHERE a.npk = '$npk' AND a.id_materi = '$id_materi'")->num_rows();
		if ($check == 0) {
			$insert = array(
				'id_materi' => $id_materi,
				'npk' => $npk,
				'create_date' => date('Y-m-d H:i:s'),
			);
			$this->db->insert('log_user_library', $insert);
		}

		$data['detail_materi'] = $this->app_model->detail_materi_library($id_materi);

		$this->load->view('app/class_materi_library', $data);
	}

	public function entry_employee_pakoclass()
	{
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$npk = $data['sess_userdata_pakopintar']['npk'];
		if ($_POST) {
			$insert = array(
				'npk' => $npk,
				'study' => $_POST['study'],
				'jurusan' => strtoupper($_POST['jurusan']),
				'angkatan' => $_POST['angkatan'],
				'batch' => $_POST['batch'],
			);
			$result = $this->db->insert('employee_pakoclass', $insert);
			if ($result) {
				$this->session->set_flashdata('success', 'Terimakasih sudah melengkapi data diri.');
			} else {
				$this->session->set_flashdata('error', 'Terjadi kendala saat pengisian');
			}
			redirect(base_url());
		}
		$this->load->view('app/pakoclass/entry_employee', $data);
	}

	public function submit_pakoclass()
	{
		$npk =  $this->data['sess_userdata_pakopintar']['npk'];
		if ($_POST['study']) {
			$insert = array(
				'npk' => $npk,
				'study' => $_POST['study'],
				'jurusan' => strtoupper($_POST['jurusan']),
				'angkatan' => $_POST['angkatan'],
				'batch' => $_POST['batch'],
			);
			$result = $this->db->insert('employee_pakoclass', $insert);
			if ($result) {
				$this->session->set_flashdata('success', 'Terimakasih sudah melengkapi data diri.');
			} else {
				$this->session->set_flashdata('error', 'Terjadi kendala saat pengisian');
			}
			redirect('app');
		}
	}

	public function survey($bag = 1)
	{
		$data['page_view'] = "dashboard";
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['npk'] = $npk = $this->session->userdata['sess_userdata_pakopintar']['npk'];
		$uid = $_SESSION['sess_userdata_pakopintar']['id'];
		$data['unread_notifications'] = $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$uid'  ")->row()->n_unread;
		$data['list_notifications'] = $this->db->query("SELECT * from notifications WHERE user_id = '$uid' and is_seen = 'N' limit 15")->result_array();

		$data['bag'] = $bag;
		$data['list_survey'] = $this->db->query("SELECT * FROM masterdata_survey a WHERE a.bag = '$bag'")->result_array();
		$data['total_soal_all'] = $this->db->query("SELECT * FROM masterdata_survey")->num_rows();
		$data['total_entry'] = $this->db->query("SELECT * FROM survey_employee a WHERE a.npk = '$npk'")->num_rows();

		$check_entry = $this->db->query("SELECT * FROM survey_employee a WHERE a.npk = '$npk' AND a.bag = $bag")->num_rows();

		if ($check_entry > 0) {
			if ($bag != 3) {
				redirect('app/survey/' . ($bag + 1));
			} else {
				redirect('app');
			}
		}

		$this->load->view('app/pakoclass/survey', $data);
	}

	public function submit_survey($bag)
	{
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['npk'] = $npk = $this->session->userdata['sess_userdata_pakopintar']['npk'];

		$this->db->query("DELETE FROM survey_employee WHERE bag = '$bag' AND npk = '$npk'");
		for ($i = 0; $i < count($_POST['id_soal']); $i++) {
			$id = $_POST['id_soal'][$i];

			$insert = array(
				'npk' => $npk,
				'name' => $data['sess_userdata_pakopintar']['display_name'],
				'id_soal' => $_POST['id_soal'][$i],
				'bag' => $bag,
				'soal' => $_POST['soal' . $id],
				'answer' => $_POST['rad_' . $id],
				'key' => $_POST['key' . $id],
			);

			$this->db->insert('survey_employee', $insert);
		}

		$this->session->set_flashdata('success', 'Survey submited');
		if ($bag == 3) {
			// redirect('app');
			$this->load->view('app/pakoclass/done_survey', $data);
		} else {
			redirect('app/survey/' . ($bag + 1));
		}
	}

	public function assessment_req()
	{
		$data['page_view'] = "assessment_req";
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['npk'] = $npk = $this->session->userdata['sess_userdata_pakopintar']['npk'];
		$uid = $_SESSION['sess_userdata_pakopintar']['id'];
		$data['unread_notifications'] = $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$uid'  ")->row()->n_unread;
		$data['list_notifications'] = $this->db->query("SELECT * from notifications WHERE user_id = '$uid' and is_seen = 'N' limit 15")->result_array();

		$data['list_request'] = $this->app_model->list_request_assessment($npk);
		$data['list_manage'] = $this->app_model->list_manage_assessment($data['sess_userdata_pakopintar']['UNIT']);
		$data['list_monitoring'] = $this->app_model->list_monitoring_ass();

		$this->load->view('app/assessment/assessment_req', $data);
	}

	public function assessment_req_entry()
	{
		$data['page_view'] = "assessment_req";
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['npk'] = $npk = $this->session->userdata['sess_userdata_pakopintar']['npk'];
		$unit = $this->session->userdata['sess_userdata_pakopintar']['UNIT'];
		$uid = $_SESSION['sess_userdata_pakopintar']['id'];
		$data['unread_notifications'] = $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$uid'  ")->row()->n_unread;
		$data['list_notifications'] = $this->db->query("SELECT * from notifications WHERE user_id = '$uid' and is_seen = 'N' limit 15")->result_array();

		$data['my_user'] = $this->app_model->list_user_assess_req($npk, $unit);

		if (isset($_POST['npk'])) {
			$count = $this->db->query("SELECT * FROM assessment_request")->num_rows();
			$code_txn = 'ASS' . $npk . '-' . $count . date('ymds');

			for ($i = 0; $i < count($_POST['npk']); $i++) {
				$data_insert = array(
					'code_txn' => $code_txn,
					'create_by' => $npk,
					'type' => $_POST['type'][$i],
					'npk' => $_POST['npk'][$i],
					'name' => $_POST['name'][$i],
					'job_area' => $_POST['job_area'][$i],
					'level' => $_POST['level'][$i],
					'grade' => $_POST['grade'][$i],
					'position' => $_POST['position'][$i],
					'reason' => $_POST['reason'][$i],
					'planning_level' => $_POST['planning_level'][$i],
					'planning_position' => $_POST['planning_position'][$i],
					'billing' => $_POST['billing_addres'][$i],
					'no_wa' => $_POST['no_wa'][$i],
					'email' => $_POST['email'][$i],
					'sub_area' => $_POST['sub_area'][$i]
				);

				$this->db->insert('assessment_request', $data_insert);
			}

			$this->session->set_flashdata('success', 'Pengajuan berhasil');
			redirect('app/assessment_req');
		}

		$this->load->view('app/assessment/assessment_req_entry', $data);
	}

	public function get_data_employee($npk)
	{
		$data = $this->db->query("SELECT a.NPK, a.NAME, a.UNIT_NAME, a.KJ, a.GRADE, a.POSITION_NAME, CONCAT('KJ',RIGHT(a.KJ,1)+1) KJ_PLAN,
									a.AREA, a.SUBAREA_NAME, a.UNIT, a.PMTELP, a.EMAIL
								FROM euclid.masterdata a
								WHERE a.NPK = '$npk'
								AND a.TERMINATION IS NULL
							")->row_array();
		echo json_encode($data);
	}

	public function get_list_position($kj)
	{
		$data = $this->db->query("SELECT a.POSITION_NAME
								FROM euclid.masterdata a
								WHERE a.TERMINATION IS NULL
								AND a.KJ = '$kj'
								GROUP BY a.POSITION_NAME
								ORDER BY a.POSITION_NAME ASC
							")->result_array();
		echo json_encode($data);
	}

	public function get_detail_form_ass($code_txn)
	{
		$data = $this->db->query("
						SELECT q1.*,
							CASE WHEN q1.curr_status = 'N' THEN 'text-danger' END status_class,
							CASE WHEN q1.curr_status = 'Y' THEN 'fas fa-check text-success' WHEN q1.curr_status = 'N' THEN 'fas fa-times text-danger' END icon_class
						FROM (
								SELECT a.*,
									IFNULL(a.status_user, a.status_hrd) curr_status,
									IFNULL(IFNULL(a.desc_user, a.desc_hrd),'') curr_desc,
									IFNULL(CASE
										WHEN a.status_hrd = 'N' AND a.status_user IS NULL THEN '(Reject HRD)'
										WHEN a.status_hrd IS NULL AND a.status_user = 'N' THEN '(Reject User)'
									END,'') curr_status_form
								FROM assessment_request a 
								WHERE a.code_txn = '$code_txn'
							)q1
					")->result_array();

		echo json_encode($data);
	}

	// public function manage_assessment()
	// {
	// 	$data['page_view'] = "assessment_req";
	// 	$data['sess_userdata_pakopintar'] 	= $this->session->userdata('sess_userdata_pakopintar');
	// 	$data['npk'] = $npk = $this->session->userdata['sess_userdata_pakopintar']['npk'];
	// 	$uid = $_SESSION['sess_userdata_pakopintar']['id'];
	// 	$data['unread_notifications']	= $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$uid'  ")->row()->n_unread;
	// 	$data['list_notifications']	= $this->db->query("SELECT * from notifications WHERE user_id = '$uid' and is_seen = 'N' limit 15")->result_array();

	// 	$data['list_request'] = $this->app_model->list_manage_assessment($_SESSION['sess_userdata_pakopintar']['UNIT']);

	// 	$this->load->view('app/assessment/manage_assessment', $data);
	// }

	public function get_detail_mng_ass($code_txn)
	{
		$data['page_view'] = "assessment_req";
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['npk'] = $npk = $this->session->userdata['sess_userdata_pakopintar']['npk'];
		$uid = $_SESSION['sess_userdata_pakopintar']['id'];
		$data['unread_notifications'] = $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$uid'  ")->row()->n_unread;
		$data['list_notifications'] = $this->db->query("SELECT * from notifications WHERE user_id = '$uid' and is_seen = 'N' limit 15")->result_array();

		$data['list_grade'] = $this->app_model->list_grade_employee();
		$data['list_kj'] = $this->db->query("SELECT * FROM euclid.masterdata a GROUP BY a.KJ")->result_array();
		$data['data'] = $this->app_model->detail_manage_assessment($code_txn);

		if (isset($_POST['id'])) {
			for ($i = 0; $i < count($_POST['id']); $i++) {

				$update = array(
					// 'grade'			=> $_POST['grade'.$i],
					'planning_level' => $_POST['kj' . $i],
					'status_txn' => '0',
					'status_hrd' => $_POST['status' . $i] == 'Y' ? null : 'N',
					'desc_hrd' => $_POST['desc' . $i],
				);

				$this->db->where('id', $_POST['id'][$i]);
				$this->db->update('assessment_request', $update);
			}

			$notif = array(
				'id_form' => $data['data'][0]['code_txn'],
				'mail_type' => 'AR',
				'status' => '0',
				'npk' => $data['data'][0]['create_by']
			);
			$this->db->insert('email_notification', $notif);
			$this->approval($this->db->insert_id());

			$this->session->set_flashdata('success', 'Checking clear');
			redirect('app/assessment_req');
		}

		$this->load->view('app/assessment/detail_mng_assessment', $data);
	}

	public function assessment_apv()
	{
		$data['page_view'] = "monitoring";
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['npk'] = $npk = $this->session->userdata['sess_userdata_pakopintar']['npk'];
		$uid = $_SESSION['sess_userdata_pakopintar']['id'];
		$data['unread_notifications'] = $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$uid'  ")->row()->n_unread;
		$data['list_notifications'] = $this->db->query("SELECT * from notifications WHERE user_id = '$uid' and is_seen = 'N' limit 15")->result_array();

		$data['list_request'] = $this->app_model->list_apv_assessment($npk);

		$this->load->view('app/assessment/assessment_apv', $data);
	}

	public function get_detail_apv_ass($code_txn)
	{
		$data['page_view'] = "monitoring";
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['npk'] = $npk = $this->session->userdata['sess_userdata_pakopintar']['npk'];
		$uid = $_SESSION['sess_userdata_pakopintar']['id'];
		$data['unread_notifications'] = $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$uid'  ")->row()->n_unread;
		$data['list_notifications'] = $this->db->query("SELECT * from notifications WHERE user_id = '$uid' and is_seen = 'N' limit 15")->result_array();

		$data['data'] = $this->app_model->detail_apv_assessment($code_txn, $npk);

		$this->load->view('app/assessment/detail_apv_assessment', $data);
	}

	public function apv_ass_req($action)
	{
		for ($i = 0; $i < count($_POST['id']); $i++) {
			$cek = $this->db->query("SELECT * FROM assessment_request a WHERE a.id = " . $_POST['id'][$i])->row();
			if ($cek->status_hrd == 'N') {
				$update = array(
					'status_txn' => $action,
					'status_hrd' => $_POST['status_hrd'][$i] == '' ? null : $_POST['status_hrd'][$i],
					'desc_user' => $_POST['desc_user'][$i] == '' ? null : $_POST['desc_user'][$i],
					'desc_hrd' => $_POST['desc_hrd'][$i] == '' ? null : $_POST['desc_hrd'][$i],
				);
			} else {
				$update = array(
					'status_txn' => $action,
					'status_user' => $_POST['status_user'][$i] == 'Y' ? 'Y' : 'N',
					'status_hrd' => $_POST['status_hrd'][$i] == '' ? null : $_POST['status_hrd'][$i],
					'desc_user' => $_POST['desc_user'][$i] == '' ? null : $_POST['desc_user'][$i],
					'desc_hrd' => $_POST['desc_hrd'][$i] == '' ? null : $_POST['desc_hrd'][$i],
				);
			}

			$this->db->where('id', $_POST['id'][$i]);
			$this->db->update('assessment_request', $update);
		}

		$notif = array(
			'id_form' => $data['data'][0]['code_txn'],
			'mail_type' => 'AR',
			'status' => $action,
			'npk' => $data['data'][0]['create_by']
		);
		$this->db->insert('email_notification', $notif);
		$this->approval($this->db->insert_id());

		$this->session->set_flashdata('success', '');
		redirect('app/assessment_apv');
	}

	public function reject_ass_req($action, $code_txn)
	{
		$this->db->where('code_txn', $code_txn);
		$this->db->update('assessment_request', array('status_txn' => $action));

		$this->session->set_flashdata('success', 'Reject');
		redirect('app/assessment_apv');
	}

	public function achive_ass_req($code_txn)
	{
		$data['page_view'] = "assessment_req";
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['npk'] = $npk = $this->session->userdata['sess_userdata_pakopintar']['npk'];
		$uid = $_SESSION['sess_userdata_pakopintar']['id'];
		$data['unread_notifications'] = $this->db->query("SELECT count(id) n_unread from notifications where is_seen = 'N' AND user_id = '$uid'  ")->row()->n_unread;
		$data['list_notifications'] = $this->db->query("SELECT * from notifications WHERE user_id = '$uid' and is_seen = 'N' limit 15")->result_array();

		$data['data'] = $this->app_model->detail_manage_assessment($code_txn);

		if (isset($_POST['id'])) {
			for ($i = 0; $i < count($_POST['id']); $i++) {

				$config['upload_path'] = './uploads/assessment';
				$config['allowed_types'] = '*';
				$config['max_size'] = 1500000;
				// $config['overwrite']		= true;
				$config['encrypt_name'] = TRUE;
				$this->load->library('upload', $config);
				$this->upload->initialize($config);

				// if (!$this->upload->do_upload('nilai'.$i)) {
				// $error = array('error' => $this->upload->display_errors());
				// $data_upload = array(
				// 	'start_date'		=> $this->input->post('start_date'.$i),
				// 	'end_date'		=> $this->input->post('end_date'.$i),
				// 	'vendor'			=> $this->input->post('vendor'.$i),
				// 	'keterangan'		=> $this->input->pzost('ket'.$i),
				// 	'flag'			=> '0'
				// );
				// $this->db->where('id', $_POST['id'][$i]);
				// $this->db->update('assessment_request', $data_upload);

				// $this->session->set_flashdata('success','Checking clear');
				// redirect('app/assessment_req');
				// } else {

				$this->upload->do_upload('nilai' . $i);
				$data_asg = $this->upload->data();
				$data_upload = array(
					'start_date' => $this->input->post('start_date' . $i),
					'end_date' => $this->input->post('end_date' . $i),
					'vendor' => $this->input->post('vendor' . $i),
					'keterangan' => $this->input->post('ket' . $i) == '' ? null : $this->input->post('ket' . $i),
					'budget' => $this->input->post('budget' . $i) == '' ? null : $this->input->post('budget' . $i),
					'nilai' => $data_asg['file_name'] == '' ? null : $data_asg['file_name'],
				);
				$this->db->where('id', $_POST['id'][$i]);
				$this->db->update('assessment_request', $data_upload);
				// }
			}

			$check = $this->db->query("SELECT *
							from assessment_request a
							where md5(a.code_txn) = '$code_txn'
							AND (a.nilai is not null OR a.nilai != '')
						")->num_rows();
			if ($check > 0) {
				$this->db->query("UPDATE assessment_request a SET a.flag = '0' WHERE MD5(a.code_txn) = '$code_txn'");
			}

			$this->session->set_flashdata('success', 'Checking clear');
			redirect('app/assessment_req');
		}

		$this->load->view('app/assessment/achive_ass_req', $data);
	}

	public function laporan()
	{
		$this->load->view('app/laporan/laporan');
	}


	public function approval($id_notif)
	{
		$data = $this->app_model->detail_mail_($id_notif);
		foreach ($data as $value) {
			$this->send_mail($value['mail'], $value['id']);
		}
	}

	public function send_mail($receipt, $id_notif)
	{
		$config = array(
			'protocol' => 'smtp',
			'smtp_host' => '192.168.10.9',
			'smtp_port' => 25,
			'smtp_user' => '',
			'smtp_pass' => 'Pako.2021',
			'mailtype' => 'html',
			'charset' => 'utf-8'
		);

		$data['data_content'] = md5($id_notif);
		$mesg = $this->load->view('approval/send_email', $data, TRUE);
		$this->email->initialize($config);
		$this->email->set_mailtype("html");
		$this->email->set_newline("\r\n");
		$this->email->to($receipt);
		// $this->email->to('');
		$this->email->from('no.reply@pakoakuina.com', 'PAKO-PINTAR');
		$this->email->subject('APPROVAL PAKO-PINTAR');
		$this->email->message($mesg);
		$this->email->send();
	}

	public function report_pakoclass()
	{
		$this->data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');

		echo "<hr><br><pre>";
		print_r($this->data);
		echo "</pre><br><hr>";
		// $this->load->view('app/laporan/report_pakoclass', $this->data);
	}

	public function report_class_guru()
	{
		$data['page_title'] = 'PAKO PINTAR';
		$data['page_view'] = 'report_class_guru';
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$data['option'] = $this->db->query("SELECT YEAR(a.enroll_time) year FROM enroll_class a GROUP BY YEAR(a.enroll_time)")->result_array();
		$data['list_category'] = $this->db->query("SELECT * FROM learning_class WHERE is_publish = 'Y' AND class_name LIKE '%CLASS%' ORDER BY id DESC")->result_array();

		$data['year'] = isset($_GET['year']) ? $_GET['year'] : date('Y');
		$data['training'] = isset($_GET['opt_training']) ? $_GET['opt_training'] : '';
		$data['list'] = $this->app_model->list_report_guru($data['year'], $data['training']);

		$this->load->view('app/report_class_guru', $data);
	}

	public function workPassport()
	{
		$data['sess_userdata_pakopintar'] = $this->session->userdata('sess_userdata_pakopintar');
		$npk = $this->sessdata['npk'];  // pastikan ini benar, atau bisa ambil dari $data['sess_userdata_pakopintar']['npk']
		$data['list_workPassport'] = $this->app_model->getWorkPassport($npk);

		if (empty($data['list_workPassport'])) {
			log_message('error', 'getWorkPassport returned empty for npk: ' . $npk);
		}

		$this->load->view('app/workPassport', $data);
	}

	public function get_kontenkelas($enroll_id = null)
	{
		$data['enroll_id'] = $enroll_id;
		$data['class_name'] = $this->app_model->get_class_name_by_enroll($enroll_id);

		// Debug
		var_dump($data['class_name']);
		exit;

		$this->load->view('app/konten_kelas', $data);
	}

	public function get_kontenass($package_id = null)
	{
		$data['upl_asg'] = null;
		$data['package_id'] = $package_id;
		$data['upl_asg'] = $this->app_model->get_upload_asg($package_id);
		$data['progress_package'] = $this->app_model->get_progress_package($package_id);
		$this->load->view('app/konten_assignment', $data);
	}

	public function increment_view()
	{
		$id = $this->input->post('id');
		if ($id) {
			$this->db->set('views_count', 'views_count+1', FALSE);
			$this->db->where('id', $id);
			$this->db->update('pdf_files');
		}
		echo "ok"; // optional
		exit;
	}

	public function pdf_new()
	{
		$keyword = trim($this->input->get('search'));

		// --- Ambil PDF ---
		$this->db->order_by('created_at', 'DESC');
		if (!empty($keyword)) {
			// Filter tag persis menggunakan FIND_IN_SET
			$this->db->where("FIND_IN_SET('" . $keyword . "', tags) > 0");
		}
		$pdf_files = $this->db->get('pdf_files')->result();

		// --- Ambil komentar per PDF ---
		$comments = [];
		foreach ($pdf_files as $pdf) {
			if (!is_object($pdf) || !isset($pdf->id)) continue;

			// Komentar utama (parent_id = 0)
			$pdf_comments = $this->db
				->select('comments.*, users.display_name, users.username')
				->from('comments')
				->join('users', 'comments.id_user = users.id', 'left') // pakai id_user
				->where('comments.pdf_id', $pdf->id)
				->where('comments.parent_id', 0)
				->order_by('comments.tanggal_komentar', 'DESC')
				->get()
				->result();

			// Reply komentar
			foreach ($pdf_comments as $key => $c) {
				$replies = $this->db
					->select('comments.*, users.display_name, users.username')
					->from('comments')
					->join('users', 'comments.id_user = users.id', 'left') // pakai id_user
					->where('comments.parent_id', $c->id)
					->order_by('comments.tanggal_komentar', 'ASC')
					->get()
					->result();

				$pdf_comments[$key]->replies = $replies ?: [];
			}

			$comments[$pdf->id] = $pdf_comments ?: [];
		}

		// --- Ambil semua tags ---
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

		$sess_userdata = $this->session->userdata('sess_userdata_pakopintar');
		if (!$sess_userdata) {
			$sess_userdata = $this->session->userdata('pakopintar'); // fallback jika session berbeda key
		}

		// --- Siapkan data untuk view ---
		$data = [
			'pdf_files' => $pdf_files,
			'comments' => $comments,
			'sess_userdata_pakopintar' => $sess_userdata,
			'tags_list' => $all_tags,
			'menu_name' => 'Infografis',
			'page_view' => 'pdf_new'
		];

		$this->load->view('app/pakopedia_infografis', $data);
	}

	// Post komentar utama
	public function post_comment()
	{
		$user = $this->session->userdata('sess_userdata_pakopintar');
		$pdf_id = $this->input->post('pdf_id');
		$content = $this->input->post('content');

		if (!$user || !$pdf_id || !$content) {
			echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
			return;
		}

		$insert = [
			'pdf_id' => $pdf_id,
			'parent_id' => 0,
			'id_user' => $user['id'], // pakai id_user
			'isi_komentar' => $content,
			'tanggal_komentar' => date('Y-m-d H:i:s')
		];
		$this->db->insert('comments', $insert);
		$id = $this->db->insert_id();

		$data = [
			'id' => $id,
			'display_name' => $user['display_name'] ?? $user['username'],
			'foto' => $user['foto'] ?? null,
			'isi_komentar' => $content
		];

		echo json_encode(['status' => 'success', 'comment' => $data]);
	}

	// Post reply
	public function post_reply()
	{
		$user = $this->session->userdata('sess_userdata_pakopintar');
		$pdf_id = $this->input->post('pdf_id');
		$parent_id = $this->input->post('parent_id');
		$content = $this->input->post('content');

		if (!$user || !$pdf_id || !$parent_id || !$content) {
			echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
			return;
		}

		$insert = [
			'pdf_id' => $pdf_id,
			'parent_id' => $parent_id,
			'id_user' => $user['id'], // pakai id_user
			'isi_komentar' => $content,
			'tanggal_komentar' => date('Y-m-d H:i:s')
		];
		$this->db->insert('comments', $insert);
		$id = $this->db->insert_id();

		$data = [
			'id' => $id,
			'display_name' => $user['display_name'] ?? $user['username'],
			'foto' => $user['foto'] ?? null,
			'isi_komentar' => $content
		];

		echo json_encode(['status' => 'success', 'reply' => $data]);
	}

	// GET semua komentar untuk PDF tertentu
	public function get_comments($pdf_id)
	{
		$comments = $this->app_model->get_comments_by_pdf($pdf_id);
		echo json_encode($comments);
	}

	// Toggle like komentar
	public function toggle_like()
	{
		$user = $this->session->userdata('sess_userdata_pakopintar');
		$comment_id = $this->input->post('comment_id');
		if (!$user || !$comment_id) {
			echo json_encode(['status' => 'error']);
			return;
		}

		// Cek apakah user sudah like
		$check = $this->db->get_where('comment_likes', [
			'comment_id' => $comment_id,
			'user_id' => $user['id']
		])->row();

		if ($check) {
			// Unlike
			$this->db->delete('comment_likes', ['id' => $check->id]);
			$this->db->set('likes', 'likes - 1', FALSE)
				->where('id', $comment_id)
				->update('comments');
			$liked = false;
		} else {
			// Like
			$this->db->insert('comment_likes', [
				'comment_id' => $comment_id,
				'user_id' => $user['id']
			]);
			$this->db->set('likes', 'likes + 1', FALSE)
				->where('id', $comment_id)
				->update('comments');
			$liked = true;
		}

		$likes = $this->db->select('likes')->where('id', $comment_id)->get('comments')->row()->likes ?? 0;
		echo json_encode(['status' => 'success', 'liked' => $liked, 'likes' => $likes]);
	}
}
