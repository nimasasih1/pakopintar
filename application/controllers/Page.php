<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Page extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->model('app_model');
		$this->load->model('page_model');
		$this->load->library('email');
		$this->load->library('excel');
	}
	//------------------------------------------------------------------------------

	public function apv($id_notif)
	{
		$cek = $this->db->query("SELECT * FROM email_notification a WHERE MD5(a.id) = '$id_notif'")->row();
		$data['id_notif'] = $id_notif;

		$data['data'] = $this->page_model->detail_apv($cek->mail_type, $id_notif);

		if ($cek->mail_type == 'FPT') {
			if ($data['data']['id'] != null) {
				$this->load->view('approval/page_fpt', $data);
			} else {
				$this->load->view('404_new');
			}
		} elseif ($cek->mail_type == 'APC') { // Approval Kelas

		} elseif ($cek->mail_type == 'LAT') { // Laporan Aktivitas Training

		} elseif ($cek->mail_type == 'AR') { // Assessment Request
			if (count($data['data']) > 0) {
				$this->load->view('approval/page_ar', $data);
			} else {
				$this->load->view('404_new');
			}
		}
	}

	public function tna_form_detail()
	{
		$id = $this->input->post('id');
		echo json_encode($this->app_model->get_detail_tna1($id));
	}

	public function approve_($action, $id_notif)
	{
		$cek = $this->db->query("SELECT * FROM email_notification a WHERE MD5(a.id) = '$id_notif'")->row();

		if ($cek->mail_type == 'FPT') {
			$this->db->query("UPDATE tna_request a SET a.status = $action WHERE a.id = " . $cek->id_form . "");
			if ($action == 2) { // Next approval atasan 2 jika training external
				$insert_data = array(
					'id_form'	=> $cek->id_form,
					'mail_type'	=> 'FPT',
					'npk'		=> $cek->npk,
					'status'	=> $action,
				);
				$this->db->insert('email_notification', $insert_data);
				$this->approval($this->db->insert_id());
			}
			redirect('page/apv/' . $id_notif);
		} elseif ($cek->mail_type == 'APC') { // Approval Kelas

		} elseif ($cek->mail_type == 'LAT') { // Laporan Aktivitas Training

		} elseif ($cek->mail_type == 'AR') { // Assessment Request
			for ($i = 0; $i < count($_POST['id']); $i++) {
				$check = $this->db->query("SELECT * FROM assessment_request a WHERE a.id = " . $_POST['id'][$i])->row();
				if ($check->status_hrd == 'N') {
					$update = array(
						'status_txn' 	=> $action,
						'status_hrd' 	=> $_POST['status_hrd'][$i] == '' ? null : $_POST['status_hrd'][$i],
						'desc_user' 	=> $_POST['desc_user'][$i] == '' ? null : $_POST['desc_user'][$i],
						'desc_hrd' 		=> $_POST['desc_hrd'][$i] == '' ? null : $_POST['desc_hrd'][$i],
					);
				} else {
					$update = array(
						'status_txn' 	=> $action,
						'status_user' 	=> $_POST['status_user'][$i] == 'Y' ? 'Y' : 'N',
						'status_hrd'	=> $_POST['status_hrd'][$i] == '' ? null : $_POST['status_hrd'][$i],
						'desc_user' 	=> $_POST['desc_user'][$i] == '' ? null : $_POST['desc_user'][$i],
						'desc_hrd' 		=> $_POST['desc_hrd'][$i] == '' ? null : $_POST['desc_hrd'][$i],
					);
				}

				$this->db->where('id', $_POST['id'][$i]);
				$this->db->update('assessment_request', $update);
			}

			$this->db->query("UPDATE email_notification a SET a.action = 'apv' WHERE MD5(a.id) = '$id_notif'");

			if ($action != 12) { // 12 status selesai proses approve
				$notif = array(
					'id_form'		=> $cek->id_form,
					'mail_type' 	=> 'AR',
					'status'		=> $action,
					'npk'		=> $cek->npk
				);
				$this->db->insert('email_notification', $notif);
				$this->approval($this->db->insert_id());
			}

			$this->session->set_flashdata('success', '');
			redirect('page/apv/' . $id_notif);
		}
	}

	public function reject_($action, $id_notif)
	{
		$cek = $this->db->query("SELECT * FROM email_notification a WHERE MD5(a.id) = '$id_notif'")->row();

		if ($cek->mail_type == 'AR') { // Assessment Request
			$this->db->where('code_txn', $cek->id_form);
			$this->db->update('assessment_request', array('status_txn' => $action));

			$this->db->query("UPDATE email_notification a SET a.action = 'reject' WHERE MD5(a.id) = '$id_notif'");

			$this->session->set_flashdata('error', 'Data reject success');
			redirect('page/apv/' . $id_notif);
		}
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
			'protocol'  => 'smtp',
			'smtp_host' => '192.168.10.9',
			'smtp_port' => 25,
			'smtp_user' => '',
			'smtp_pass' => 'Pako.2021',
			'mailtype'  => 'html',
			'charset'   => 'utf-8'
		);

		$data['data_content'] = md5($id_notif);
		$mesg 	= $this->load->view('approval/send_email', $data, TRUE);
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

	// =========================================================================================

	public function import()
	{
		if (isset($_FILES["fileExcel"]["name"])) {
			$path = $_FILES["fileExcel"]["tmp_name"];
			$object = PHPExcel_IOFactory::load($path);
			foreach ($object->getWorksheetIterator() as $worksheet) {
				$highestRow = $worksheet->getHighestRow();
				$highestColumn = $worksheet->getHighestColumn();
				for ($row = 2; $row <= $highestRow; $row++) {
					$soal 	= $worksheet->getCellByColumnAndRow(0, $row)->getValue();
					$opsi_1 	= $worksheet->getCellByColumnAndRow(1, $row)->getValue();
					$opsi_2 	= $worksheet->getCellByColumnAndRow(2, $row)->getValue();
					$opsi_3 	= $worksheet->getCellByColumnAndRow(3, $row)->getValue();
					$opsi_4 	= $worksheet->getCellByColumnAndRow(4, $row)->getValue();
					$opsi_5 	= $worksheet->getCellByColumnAndRow(5, $row)->getValue();
					$opsi_6 	= $worksheet->getCellByColumnAndRow(6, $row)->getValue();
					$bag		= $worksheet->getCellByColumnAndRow(7, $row)->getValue();
					$key 	= $worksheet->getCellByColumnAndRow(8, $row)->getValue();

					if ($soal != null) {
						$temp_data[] = array(
							'bag'	=> $bag,
							'soal' 	=> $soal,
							'opsi_1' 	=> $opsi_1,
							'opsi_2' 	=> $opsi_2,
							'opsi_3' 	=> $opsi_3,
							'opsi_4' 	=> $opsi_4,
							'opsi_5' 	=> $opsi_5,
							'opsi_6' 	=> $opsi_6,
							'key' 	=> $key,
						);
					}
				}
			}
			$insert = $this->db->insert_batch('masterdata_survey', $temp_data);

			if ($insert) {
				echo "success";
			} else {
				echo "error";
			}
		} else {
			echo "error nih";
		}
	}


	public function page404()
	{
		$this->load->view('404_new');
	}
}
