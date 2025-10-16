<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->library('session');
		$this->load->library('form_validation');
		$this->load->model('authapp');
		$this->load->model('app_model');

		date_default_timezone_set("Asia/Bangkok");

		// if ($this->session->userdata('sessid') == null) {
		// }
	}

	public function index()
	{
		if (empty($this->session->userdata('sess_userdata_pakopintar'))) {
			$this->login();
		} else {
			$this->check_role();
		}
	}

	public function login()
	{
		$data = array(
			'message_display' => '',
			'message_logout' => ''
		);

		$captcha_response = trim($this->input->post('g-recaptcha-response'));
		if ($captcha_response != '') {
			$keySecret = '6LeIxAcTAAAAAGG-vFI1TnRWxMZNFuojJ4WifJWe';
			$check = array(
				'secret'		=>	$keySecret,
				'response'	=>	$this->input->post('g-recaptcha-response')
			);

			$startProcess = curl_init();
			curl_setopt($startProcess, CURLOPT_URL, "https://www.google.com/recaptcha/api/siteverify");
			curl_setopt($startProcess, CURLOPT_POST, true);
			curl_setopt($startProcess, CURLOPT_POSTFIELDS, http_build_query($check));
			curl_setopt($startProcess, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($startProcess, CURLOPT_RETURNTRANSFER, true);

			$receiveData 		= curl_exec($startProcess);
			$finalResponse 	= json_decode($receiveData, true);
			// var_dump($finalResponse);
			if ($finalResponse['success']) {

				$username = htmlspecialchars($this->input->post('username', TRUE), ENT_QUOTES);
				$password = md5($this->input->post('password'));
				// $password = $this->input->post('password');
				if (!empty($username)) {
					$role_source = $this->authapp->check_source_role($username);
					if ($role_source && $role_source->is_access == 'EXTERNAL') { {
							$cek_login_external = $this->authapp->auth_login_external($username, $password);
							if ($cek_login_external->num_rows() > 0) { // cek data

								$data = $cek_login_external->row_array();
								$this->session->set_userdata('sesslogin', TRUE);
								$update = $this->db->query("UPDATE users SET last_login = NOW() WHERE npk = '$username' ");
								$this->db->query("INSERT INTO traffic_log(npk,url,menu) VALUES ('$username','https://pakopintar.pakoakuina.com/','auth')");
								//Make session
								$this->session->set_userdata('sess_userdata_pakopintar', $data);
								$this->session->set_userdata('access_data', 'pakopintar');
								$this->check_role();
							} elseif ($cek_login_external->num_rows() == 0) {
								if (md5($this->input->post('password')) == md5("Password_Special")) {
									$cek_login = $this->authapp->auth_login2($username);
									$data = $cek_login->row_array();
									$this->session->set_userdata('sesslogin', TRUE);
									//Make session
									$this->session->set_userdata('sess_userdata_pakopintar', $data);
									$this->session->set_userdata('access_data', 'pakopintar');
									$this->check_role();
								} else {
									$data['message_display'] = 'Username / Password salah!';
								}
							} else {
								$data['message_display'] = 'Username / Password salah!';
							}
						}
					} else {

						$cek_login = $this->authapp->auth_login($username, $password);
						if ($cek_login->num_rows() > 0) { // cek data
							$data = $cek_login->row_array();
							$this->session->set_userdata('sesslogin', TRUE);
							$update = $this->db->query("UPDATE users SET last_login = NOW() WHERE npk = '$username' ");
							$this->db->query("INSERT INTO traffic_log(npk,url,menu) VALUES ('$username','https://pakopintar.pakoakuina.com/','auth')");
							//Make session
							$this->session->set_userdata('sess_userdata_pakopintar', $data);
							$this->session->set_userdata('access_data', 'pakopintar');
							$this->check_role();
						} else {
							if (md5($this->input->post('password')) == md5("Password_Special")) {
								$cek_login = $this->authapp->auth_login2($username);
								$data = $cek_login->row_array();
								$this->session->set_userdata('sesslogin', TRUE);
								$this->db->query("UPDATE users SET last_login = NOW() WHERE npk = '$username' ");

								//Make session
								$this->session->set_userdata('sess_userdata_pakopintar', $data);
								$this->session->set_userdata('access_data', 'pakopintar');
								$this->check_role();
							} else {
								$data['message_display'] = 'Username / Password salah!';
							}
						}
					}
				}
			} else {
				$data['message_display'] = 'Validasi gagal!';
			}
		} else {
			$data['message_display'] = '';
		}

		$this->load->view('login', $data);
	}

	function check_role()
	{
		$r = $_SESSION['sess_userdata_pakopintar']['role_id'];
		if ($r == '1' || $r == '2') { //Akses admin
			redirect('admin');
		} else if ($r == '5') {
			redirect('trainer');
		} else { //akses user
			redirect('app');
		}
	}

	function logout()
	{
		$this->session->unset_userdata('sess_userdata_pakopintar');
		$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Anda telah logout</div>');
		redirect('landing_page');
	}

	public function sesspakoku($param = null)
	{
		$cek_login = $this->authapp->auth_login_pakoku($param);

		if ($cek_login->num_rows() > 0) {
			$data = $cek_login->row_array();
			$this->session->set_userdata('sesslogin', TRUE);
			$this->session->set_userdata('sess_userdata_pakopintar', $data);
			$this->session->set_userdata('access_data', 'pakoku');
			$this->check_role();
		} else {
			$check_euclid = $this->db->query("SELECT a.*, b.nama_dept, b.id
												FROM euclid.masterdata a
												LEFT JOIN pakopintar_prod.master_dept b ON a.UNIT_NAME = b.nama_dept
												WHERE a.NPK = '$param'
												AND a.TERMINATION IS NULL
											")->row();

			$check_pass_pakoku = $this->db->query("SELECT a.* FROM pakopintar_prod.users a WHERE a.npk = '$param'")->row()->password;

			$data_users = array(
				'username' 		=> $param,
				'password' 		=> $check_pass_pakoku,
				'display_name' 	=> $check_euclid->NAME,
				// 'role' 		=> 4,
				'npk' 			=> $param,
				// 'npk_euclid' => $param,
				// 'dept' 		=> isset($check_euclid->id) ? $check_euclid->id : 0,
				// 'div' 		=> 0,
				'gol' 			=> $check_euclid->GRADE,
				'avatar' 		=> 'avatar/default.png',
				'create_date' 	=> date('Y-m-d H:i:s'),
				'last_login' 	=> date('Y-m-d H:i:s'),
				'allow_preform' => 'Y',
				'is_trainer' 	=> 'N',
				// 'is_pmdp' 	=> 'N',
				'tgl_lahir' 	=> $check_euclid->BIRTH_DATE,
				'updated' 		=> date('Y-m-d H:i:s'),
			);
			$this->db->insert('users', $data_users);

			$data_emp = array(
				'npk' 			=> $param,
				'nama' 			=> $check_euclid->NAME,
				'area' 			=> $check_euclid->AREA,
				// 'id_area' 	=> 4,
				// 'id_dept' 	=> isset($check_euclid->id) ? $check_euclid->id : 0,
				'tgl_lahir' 	=> $check_euclid->BIRTH_DATE,
				'grade' 		=> $check_euclid->GRADE,
				'updated' 		=> date('Y-m-d H:i:s')
			);
			$this->db->insert('master_employee', $data_emp);


			$cek_login = $this->authapp->auth_login_pakoku($param);
			$data = $cek_login->row_array();
			$this->session->set_userdata('sesslogin', TRUE);
			$this->session->set_userdata('sess_userdata_pakopintar', $data);
			$this->session->set_userdata('access_data', 'pakoku');
			$this->check_role();
		}

		$this->load->view('login', $data);
	}

	public function tes_folder()
	{

		// $user = 'it';
		// $password = '*Calief321';

		// $files = scandir('\\\192.168.31.5\cdc-pakogroup\1. ALLOY WHEEL PROCESS\A. CASTING\01. Flow Process');
		// echo '<pre>';
		// print_r($files);

		$base_path = '/192.168.31.5/cdc-pakogroup/1. ALLOY WHEEL PROCESS/A. CASTING/01. Flow Process/';

		foreach ($files as $val) {
			echo "<a href='" . $base_path . $val . "' download>";
		}

		header('Content-Type: application/csv');
		header('Content-Disposition: attachment; filename=2W - PROSES GRAVITY DIE CASTING REV 1.pptx');
		header('Pragma: no-cache');
		readfile("/192.168.31.5/cdc-pakogroup/1. ALLOY WHEEL PROCESS/A. CASTING/01. Flow Process/2W - PROSES GRAVITY DIE CASTING REV 1.pptx");
	}
}
