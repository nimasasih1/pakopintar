<?php
class Page_model extends CI_Model
{

	public function __construct()
	{
		$this->load->database();
	}

	public function detail_apv($mail_type, $id_notif)
	{
		if ($mail_type == 'AR') { // Assessment Request
			return $this->db->query("
						SELECT q1.*,
							CASE
								WHEN q1.status = 0 THEN CASE WHEN bb.KJ = 'KJ7' THEN '6' ELSE '2' END
								WHEN q1.status = 2 THEN CASE WHEN bb.KJ = 'KJ7' THEN '6' ELSE '4' END
								WHEN q1.status = 4 THEN '6'
								WHEN q1.status = 6 THEN CASE WHEN bb.KJ = 'KJ7' THEN '12' ELSE '8' END
								WHEN q1.status = 8 THEN CASE WHEN bb.KJ = 'KJ7' THEN '12' ELSE '10' END
								WHEN q1.status = 10 THEN '12'
							END next_apv
						FROM (
								SELECT a.`status`, a.action, b.*, c.NAME requester, c.UNIT_NAME, YEAR(b.create_date) period, c.KJ,
									CASE 
										WHEN a.status = '0' THEN d.LVL1 
										WHEN a.status = '2' THEN d.LVL2 
										WHEN a.status = '4' THEN d.LVL3
										WHEN a.status = '6' THEN 'THRO'
										WHEN a.status = '8' THEN 'VHRO'
										WHEN a.status = '10' THEN 'DIC4'
									END apv,
									CASE 
										WHEN c.KJ = 'KJ4' THEN 'Ka.Dept'
										WHEN c.KJ = 'KJ5' THEN 'Ka.Div'
										ELSE 'DIC'
									END atasan1,
									CASE 
										WHEN c.KJ = 'KJ4' THEN 'Ka.Div'
										WHEN c.KJ = 'KJ5' THEN 'DIC'
									END atasan2,
									CASE 
										WHEN c.KJ = 'KJ4' THEN 'DIC'
									END atasan3,
									IFNULL(b.status_user, b.status_hrd) curr_status,
									IFNULL(b.desc_user, b.desc_hrd) curr_desc,
									CASE
										WHEN b.status_hrd = 'N' AND b.status_user IS NULL THEN '(Reject HRD)'
										WHEN b.status_hrd IS NULL AND b.status_user = 'N' THEN '(Reject User)'
									END curr_status_type
								FROM email_notification a
								JOIN assessment_request b ON b.code_txn = a.id_form
								JOIN euclid.masterdata c ON c.NPK = b.create_by
								JOIN v_approval d ON d.UNIT = c.UNIT
								WHERE MD5(a.id) = '$id_notif'
							)q1
						JOIN v_added_unit aa ON aa.UNIT = q1.apv
						JOIN euclid.masterdata bb ON bb.NPK = aa.NPK
						GROUP BY q1.id
					")->result_array();
		} elseif ($mail_type == 'FPT') { // Form Permintaan Training
			return $this->db->query("
							SELECT a.`status` sts_form, b.*, d.NAME, d.UNIT_NAME dept, DATE(b.time_submit) date_submit, GROUP_CONCAT('- ',c.nama SEPARATOR '<br>') list_employee,
								CASE WHEN b.class_name = 'lainnya' THEN b.other_class ELSE b.class_tipe END this_class,
								CASE
									WHEN b.`status` = 0 AND b.type_process = 'INTERNAL' THEN 4
									WHEN b.status 	 = 0 AND b.type_process = 'EKSTERNAL' THEN 2
									WHEN b.status 	 = 2 AND b.type_process = 'EKSTERNAL' THEN 4
								END next_apv,
								YEAR(b.start_date) period
							FROM email_notification a
							JOIN tna_request b ON b.id = a.id_form
							JOIN tna_request_employee c ON c.kode_request = b.kode_request
							JOIN euclid.masterdata d ON d.NPK = b.request_by
							WHERE MD5(a.id) = '$id_notif'
						")->row_array();
		}
	}
}
