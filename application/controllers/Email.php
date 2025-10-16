<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Email extends CI_Controller {
	public function __construct(){
		parent::__construct();
		$this->load->helper('url');
		$this->load->model('admin_model');
		$this->load->model('app_model');

		// $this->load->library('Spreadsheet_Excel_Reader');
		$this->load->library('email');

		$this->wa 		= $this->load->database('portal', TRUE);	 
	}	
	//------------------------------------------------------------------------------
	public function index(){
		echo "Halo Yutuber";
		// $this->emailapp();
		// return false;
	}

	public function emailapp($jenis_trx,$id,$stat){


		if($jenis_trx=="CLASS"){
			 $query_data = "
				SELECT *
				FROM(
					SELECT a.*,
						GROUP_CONCAT(b.nama) nama_emp,
						GROUP_CONCAT(b.npk) npk_emp,
						GROUP_CONCAT(b.dept_old) dept_emp,
						GROUP_CONCAT(a.att1) id_enroll,
						GROUP_CONCAT(a.att2) class_name,
						sum(a.sent) cekapp
					FROM email_notification a
					JOIN master_employee b ON a.kode_trx = b.npk
					WHERE a.sent= '1'
					GROUP BY a.jenis_trx, a.recipient_email,DATE(a.send_date)
				) q1
				WHERE q1.id = $id";

			foreach ($this->db->query($query_data)->result_array() as $key => $value) {
				// echo "<pre>";print_r($value);
				// echo "<pre>";

				$id_class = explode(",", $value['id_enroll']);
				$npk_emp = explode(",", $value['npk_emp']);
				
				if($value['cekapp']==0){
					for($i=0;$i<count($id_class);$i++){
						if($stat=="app"){
							echo $query_update = "UPDATE enroll_class
							SET status = 2, approved_date = NOW()
							WHERE id_class = ".$id_class[$i]." and id_user = (select id from users a where a.npk = '".$npk_emp[$i]."')";
							$this->db->query($query_update);
						}else{
							echo $query_update = "UPDATE enroll_class
							SET status = 99, approved_date = NOW()
							WHERE id_class = ".$id_class[$i]." and id_user = (select id from users a where a.npk = '".$npk_emp[$i]."')";
							$this->db->query($query_update);
						}
					}
				}					
			}
		}

		if($jenis_trx=="TRN"){
			$query_data = "
				SELECT *
				FROM(
					SELECT a.*,
						GROUP_CONCAT(b.nama) nama_emp,
						GROUP_CONCAT(b.npk) npk_emp,
						GROUP_CONCAT(b.dept_old) dept_emp,
						GROUP_CONCAT(a.att1) id_enroll,
						GROUP_CONCAT(a.att2) class_name,
						sum(a.sent) cekapp
					FROM email_notification a
					JOIN master_employee b ON a.kode_trx = b.npk
					WHERE a.sent= '1'
					GROUP BY a.jenis_trx, a.recipient_email,DATE(a.send_date)
				) q1
				WHERE q1.id = $id";

		   foreach ($this->db->query($query_data)->result_array() as $key => $value) {
			   // echo "<pre>";print_r($value);
			   // echo "<pre>";

			   $id_class = explode(",", $value['id_enroll']);
			   $npk_emp = explode(",", $value['npk_emp']);
			   
			   if($value['cekapp']==0){
				   for($i=0;$i<count($id_class);$i++){
					   if($stat=="app"){
						   echo $query_update = "UPDATE tna_report
						   SET status = 2
						   WHERE kode_transaksi = '$id_class[$i]'";
						   $this->db->query($query_update);
					   }else{
						   echo $query_update = "UPDATE tna_report
						   SET status = 99
						   WHERE kode_transaksi = '$id_class[$i]'";
						   $this->db->query($query_update);
					   }
				   }
			   }					
		   }
	   }

		if($stat!="view"){
			echo $htmlContent = '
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
					    font-size: 10px;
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
						border-radius: 10px;
						text-align: center;
						// border: 1px solid;
					}

					.td-button-text-success{
						text-decoration: none;
						color:#023805;
						font-weight:bold;
					}
					.td-button-text-danger{
						text-decoration: none;
						color:white;
						font-weight:bold;
					}
					.td-button-text-primary{
						text-decoration: none;
						color: white;
						font-weight:bold;
					}
				</style>
				<body>
					<center>
					<table style="height: 5px; margin-top: auto; margin-bottom: auto; border-radius:5px; border: 1px solid #ddd;" width="750">
				        <tbody>
				            <tr>
				                <td style="padding: 20px; text-align: center; font-size: 20px; background: #27ae60; color: #fff; border-radius: 5px 5px 0px 0px;"><strong>PAKO PINTAR</strong></td>
				            </tr>
				            <tr><td style="height:10px;text-align:center;padding:20px;">Data Sudah Diproses</td></tr>
				            <tr>
				            	<td style="font-size: 11px; color: #57606f;width:100%;background:#eee;text-align:center;padding:10px;height:20px;font-face:"><b>Pakopintar</b> 2022</td>
				            </tr>
				        </tbody>
				    </table>
					</center>
				</body>
			';
		}else{
			if($jenis_trx=="CLASS"){
				echo "view detail class";
			}else{
				echo "view detail training";
			}
		}
	}

	public function app_email($act,$id){
		// echo "halo yutuber";
		$appval = 0;
		$query_master = "SELECT * FROM email_notification a WHERE a.id_master = $id";

		foreach ($this->db->query($query_master)->result_array() as $key => $value) {
			// echo ($value['jenis_trx']);
			if($value['jenis_trx']=='CLASS'){

				if($value['is_action']==null){
					// echo "loh";
					if($act=="app"){$appval = 2;}else{$appval=99;}
					$query_app = "
						UPDATE enroll_class
						SET STATUS = $appval
						WHERE id_user = (SELECT id FROM users WHERE npk = '".$value['kode_trx']."')
						AND id_class = ".$value['att1'];
					$this->db->query($query_app);
				}	
			}else if($value['jenis_trx']=='TRN'){
				 // "sini";

				if($value['is_action']==null){
					$query_app = "
							SELECT 
								tr.kode_request, tr.`status`, tr.type_process,tr.double_approve,
								tr.request_by, me1.nama requester_name,me1.email requester_email,
								me2.npk div_npk, me2.nama div_name, me2.email div_email,
								me3.npk dic_npk, me3.nama dic_name, me3.email dic_email,
								'220055' hrd_npk, 'Ericka Hanna' hrd_name, 'ericka.hanna@pakoakuina.com' hrd_email,
								'100340' hrd_dept, 'Sephtri Siringoringo' hrd_dept, 'sephtri.ringo@pakoakuina.com' hrd_dept,
								'090002' hrd_dic, 'Davy Kurnia' hrd_dic, 'davy.kurnia@pakoakuina.com' hrd_dic,
								case
									when tr.type_process = 'INTERNAL' then
										case
											when tr.`status` = 0 then
												case
													when me2.npk = me3.npk then CONCAT('4||','Ericka Hanna||ericka.hanna@pakoakuina.com')
													ELSE CONCAT('2||',me2.nama,'||',me2.email)
												end
											when tr.`status` = 2 then CONCAT('4||','Ericka Hanna||ericka.hanna@pakoakuina.com')
											when tr.`status` = 4 then CONCAT('6||','Septhri Siringoringo||septhri.ringo@pakoakuina.com')
											when tr.status = 6 then CONCAT('10||','-||-')
										END
									else
										case
											when tr.`status` = 0 then
												case
													when me2.npk = me3.npk then CONCAT('4||','Ericka Hanna||ericka.hanna@pakoakuina.com')
													ELSE CONCAT('2||',me2.nama,'||',me2.email)
												end
											when tr.`status` = 2 then CONCAT('4||','Ericka Hanna||ericka.hanna@pakoakuina.com')
											when tr.`status` = 4 then CONCAT('6||','Septhri Siringoringo||septhri.ringo@pakoakuina.com')
											when tr.status = 6 then
												case
													when tr.double_approve is null then CONCAT('8||','Davy Kurnia||davy.kurnia@pakoakuina.com')
													ELSE CONCAT('10||','-||-')
												end
											when tr.status = 8 then CONCAT('10||','-||-')
										END
								end app_val,
								case
									when me1.npk = '090002' OR me2.npk = '090002' then 1
									ELSE 0
								END double_approve
							FROM tna_request tr
							JOIN master_employee me1 ON tr.request_by = me1.npk
							JOIN master_employee me2 ON me1.kdiv = me2.npk
							JOIN master_employee me3 ON me1.dic = me3.npk
							WHERE tr.kode_request = '".$value['kode_trx']."'
					";

					$hasil_app = $this->db->query($query_app)->result_array();

					if($hasil_app[0]['app_val']!=null){
						$val = explode("||", $hasil_app[0]['app_val']);

						// print_r($val);

						$app_val = $val[0];
						if($act!="app"){
							$app_val = ($val[0]-1);
						}

						$query_update = "
							UPDATE tna_request 
							SET status = ".$app_val."
							where kode_request = '".$hasil_app[0]['kode_request']."'
						";
						$this->db->query($query_update);

						$query_update = "UPDATE email_notification set is_action = 1 where id_master = $id";
						$this->db->query($query_update);

						$insert_data = array(
							'kode_trx' => $hasil_app[0]['kode_request'],
							'send_date' => date("Y-m-d H:i:s"),
							'jenis_trx' => 'TRN',
							'recipient_name' => $val[1],
							'recipient_email' => $val[2],
							'att1' => $val[0]
						);
						$result = $this->app_model->input_data($insert_data,'email_notification');
					}
				}				
			}

		}

		echo $htmlContent = '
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
					border-radius: 10px;
					text-align: center;
					// border: 1px solid;
				}

				.td-button-text-success{
					text-decoration: none;
					color:#023805;
					font-weight:bold;
				}
				.td-button-text-danger{
					text-decoration: none;
					color:white;
					font-weight:bold;
				}
				.td-button-text-primary{
					text-decoration: none;
					color: white;
					font-weight:bold;
				}
			</style>
			<body>
				<center>
				<table style="height: 5px; margin-top: auto; margin-bottom: auto; border-radius:5px; border: 1px solid #ddd;" width="669">
			        <tbody>
			            <tr>
			                <td style="padding: 20px; text-align: center; font-size: 20px; background: #27ae60; color: #fff; border-radius: 5px 5px 0px 0px;"><strong>PAKO PINTAR</strong></td>
			            </tr>
			            <tr style="height: 78px;">
			                <td style="width: 484px; height: 78px; background: #fff; padding: 10px;text-align:center;">
			                    <p>Permintaan Sudah Diproses</p>
			                    
			                </td>
			            </tr>
			        </tbody>
			    </table>
				</center>
			</body>
		';

	}
	
	public function sendMail()
	{
		$query_data = "
				SELECT x.* FROM (SELECT a.recipient_name,a.recipient_email,
				a.jenis_trx,
				GROUP_CONCAT(b.nama) nama_emp,
				GROUP_CONCAT(b.dept_old) dept_emp,
				GROUP_CONCAT(a.att1) id_trx,
				GROUP_CONCAT(a.att2) class_name,
				GROUP_CONCAT(a.id) id_all
				FROM email_notification a
				JOIN master_employee b ON a.kode_trx = b.npk
				WHERE 
				a.sent= '3'
				AND a.jenis_trx = 'CLASS'
				AND DATE(a.send_date) = DATE(NOW())
				GROUP BY a.recipient_email
				UNION 
				SELECT a.recipient_name,a.recipient_email,
				a.jenis_trx,
				GROUP_CONCAT(c.nama) nama_emp,
				GROUP_CONCAT(c.npk) dept_emp,
				GROUP_CONCAT(a.att1) id_trx,
				GROUP_CONCAT(b.class_name,' ',b.other_class) class_name,
				GROUP_CONCAT(a.id) id_all
				FROM email_notification a
				LEFT JOIN tna_request b ON b.kode_request = a.kode_trx
				LEFT JOIN tna_request_employee c ON c.kode_request = b.kode_request
				WHERE a.sent= '3'
				AND a.jenis_trx = 'TRN'
				AND DATE(a.send_date) = DATE(NOW())
				GROUP BY a.recipient_email
				UNION
				SELECT a.recipient_name,a.recipient_email,
				a.jenis_trx,
				GROUP_CONCAT(c.nama) nama_emp,
				GROUP_CONCAT(c.dept) dept_emp,
				GROUP_CONCAT(a.att1) id_trx,
				GROUP_CONCAT(a.att2) class_name,
				GROUP_CONCAT(a.id) id_all
				FROM email_notification a
				LEFT JOIN tna_report b ON b.kode_transaksi = a.att1
				LEFT JOIN tna_report_employee c ON c.kode_transaksi = b.kode_transaksi
				WHERE a.jenis_trx = 'RPT'
				AND a.sent= '3'
				AND DATE(a.send_date) = DATE(NOW())
				GROUP BY a.recipient_email) X
			";

		foreach ($this->db->query($query_data)->result_array() as $key => $value) {
			// print_r($value);
			echo "<br>";echo "<br>";

			// $to = "rizky.widdie@pakoakuina.com";
			$to = "mohamad.ridlo@pakoakuina.com";
			// $to = $value['recipient_email'];
			// $to = 00;
			$subject = "Approval Permintaan Training";
			$activity = "Permintaan Training";
			$namaUser = "";
			$btn_approve = "";
			$content_table  = "";
			$id_app = 0;
			$jenis_trx = $value['jenis_trx'];

			if($value['jenis_trx']=="CLASS"){
				$namaUser = $value['recipient_name'];
				$subject = "Approval Kelas";
				$activity = "Approval Kelas";
				$id_app = $value['id'];

				$content_table.="
					<tr>
	            		<th>No.</th>
	            		<th>Nama Pemohon</th>
	            		<th>Dept</th>
	            		<th>Nama Training</th>
	            	</tr>";
	            $data_temp = explode(",", $value['class_name']);
	            $emp_temp = explode(",", $value['nama_emp']);
	            $dept_temp = explode(",", $value['dept_emp']);

	            for($i=0;$i<count($data_temp);$i++){
	            	$content_table.="
					<tr>
	            		<td>".($i+1)."</td>
	            		<td>".$emp_temp[$i]."</td>
	            		<td>".$dept_temp[$i]."</td>
	            		<td>".$data_temp[$i]."</td>
	            	</tr>";
	            }
			}else if($value['jenis_trx']=="TRN"){
				$namaUser = $value['recipient_name'];
				$subject = "Permintaan Training";
				$activity = "Permintaan Training";
				$id_app = $value['id'];

				$content_table.="
					<tr>
	            		<th>No.</th>
	            		<th>Nama Pemohon</th>
	            		<th>Dept</th>
	            		<th>Nama Training</th>
	            	</tr>";
	            $data_temp = explode(",", $value['class_name']);
	            $emp_temp = explode(",", $value['nama_emp']);
	            $dept_temp = explode(",", $value['dept_emp']);

	            for($i=0;$i<count($data_temp);$i++){
	            	$content_table.="
					<tr>
	            		<td>".($i+1)."</td>
	            		<td>".$emp_temp[$i]."</td>
	            		<td>".$dept_temp[$i]."</td>
	            		<td>".$data_temp[$i]."</td>
	            	</tr>";
	            }
			}else if($value['jenis_trx']=="RPT"){
				$namaUser = $value['recipient_name'];
				$subject = "Laporan Training";
				$activity = "Laporan Training";
				$id_app = $value['id'];

				$content_table.="
					<tr>
	            		<th>No.</th>
	            		<th>Nama Pemohon</th>
	            		<th>Dept</th>
	            		<th>Nama Training</th>
	            	</tr>";
	            $data_temp = explode(",", $value['class_name']);
	            $emp_temp = explode(",", $value['nama_emp']);
	            $dept_temp = explode(",", $value['dept_emp']);

	            for($i=0;$i<count($data_temp);$i++){
	            	$content_table.="
					<tr>
	            		<td>".($i+1)."</td>
	            		<td>".$emp_temp[$i]."</td>
	            		<td>".$dept_temp[$i]."</td>
	            		<td>".$data_temp[$i]."</td>
	            	</tr>";
	            }
			}

			//Email content
			echo $htmlContent = '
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
					    font-size: 10px;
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
						border-radius: 10px;
						text-align: center;
						// border: 1px solid;
					}

					.td-button-text-success{
						text-decoration: none;
						color:#023805;
						font-weight:bold;
					}
					.td-button-text-danger{
						text-decoration: none;
						color:white;
						font-weight:bold;
					}
					.td-button-text-primary{
						text-decoration: none;
						color: white;
						font-weight:bold;
					}
				</style>
				<body>
					<center>
					<table style="height: 5px; margin-top: auto; margin-bottom: auto; border-radius:5px; border: 1px solid #ddd;" width="750">
				        <tbody>
				            <tr>
				                <td style="padding: 20px; text-align: center; font-size: 20px; background: #27ae60; color: #fff; border-radius: 5px 5px 0px 0px;"><strong>PAKO PINTAR</strong></td>
				            </tr>
				            <tr style="height: 78px;">
				                <td style="width: 484px; height: 78px; background: #fff; padding: 10px;">
				                    <p>Hai, <strong>'. $namaUser .'</strong></p>
				                    <p>Terdapat pengajuan '.$activity.' yang perlu disetujui.</p>
				                    <p>Berikut detail dari pengajuan:</p>
				                    <table style="width: 100%;border-collapse: collapse;" class="table-detail">
					                    '.$content_table.'
				                    </table>
				                    <p>Untuk memproses silahkan tekan:</p>
				                    <table style="width: 100%;text-align: center;">
				                    	<tr>
						            		<td style="text-align: center;background-color:lightgreen;border-color:#0f7000;" class="td-button"><a href="https://pakopintar.pakoakuina.com/email/emailapp/'.$jenis_trx.'/'.$id_app.'/app" class="td-button-text-success">Approve</a></td>
						            		<td style="text-align: center;background-color:#fa5252;border-color:#990909;" class="td-button"><a href="https://pakopintar.pakoakuina.com/email/emailapp/'.$jenis_trx.'/'.$id_app.'/rej" class="td-button-text-danger">Reject</a></td>
						            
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

				$this->email->to($to);
				$this->email->from('no-reply.pakopintar','Pako Pintar');
				$this->email->subject($subject);
				$this->email->message($htmlContent);

				//Send email
				$this->email->send();

				$this->db->query("update email_notification set sent = 1 where id in (".$value['id_all'].")");
			}
		}
	}

	public function data_email(){
		//query permintaan training

		$query_training ="
			#query training 
			SELECT 
				a.id, a.kode_request, a.request_by, c.display_name requester_name,d.dept_old,
				case 
					when a.class_name = 'lainnya' OR a.class_name = '' then a.other_class
					ELSE a.class_name
				END nama_training,
				case
					when a.start_date = a.end_date then DATE_FORMAT(a.start_date,'%M %Y')
					else
						case
							when YEAR(a.start_date) = YEAR(a.end_date) then 
								CONCAT(DATE_FORMAT(a.start_date,'%M'),' - ',DATE_FORMAT(a.end_date,'%M %Y'))
							ELSE CONCAT(DATE_FORMAT(a.start_date,'%M %Y'),' - ',DATE_FORMAT(a.end_date,'%M %Y'))
						END 
				END att2,
				a.status,
				case
					when a.status = 0 then CONCAT(e.display_name,'||', e.email)
					when a.`status` = 2 then CONCAT(f.display_name,'||', f.email)
					when a.`status` = 4 then CONCAT('Ericka Hanna','||', 'ericka.hanna@pakoakuina.com')
					when a.`status` = 6 then CONCAT('Septhri Siringoringo','||', 'septhri.ringo@pakoakuina.com')
					when a.`status` = 8 then CONCAT('Davy Kurnia','||', 'davy.kurnia@pakoakuina.com')
					when a.`status` = 10 then CONCAT('Ericka Hanna','||', 'ericka.hanna@pakoakuina.com')
				END nama_email
			FROM tna_request a
			JOIN tna_request_employee b ON a.kode_request = b.kode_request
			JOIN users c ON a.request_by = c.npk
			JOIN master_employee d ON a.request_by = d.npk
			JOIN users e ON d.kdiv = e.npk
			JOIN users f ON d.dic = f.npk
			WHERE a.kode_request != ''
			AND a.status != 10
			AND DATE(a.creation_date) >= DATE(NOW())-7
			AND a.id NOT IN
			(
				SELECT b.id_trx
				FROM email_notification b
			)
			GROUP BY a.kode_request
		";

		$run_query_training = $this->db->query($query_training)->result_array();

		$data_insert_training = array();
		foreach ($run_query_training as $key => $value){
			$data_temp = explode("||", $value['nama_email']);
			// echo $value['nama_email'];
			// echo "<pre>";
			// print_r($data_temp);
			// echo "</pre>";
			if(count($data_temp)>1){
				array_push($data_insert_training, 
					array(
						'id_trx' => $value['id'],
						'kode_trx' => $value['kode_request'],
						'jenis_trx' => 'TRN',
						'recipient_name' => $data_temp[0],
						'recipient_email' => $data_temp[1],
						'att1' => $value['nama_training'],
						'att2' => $value['att2'],
						'att3' => $value['requester_name'],
						'att4' => $value['dept_old']
					)
				);
			}				
		}
		// print_r($data_insert_training);
		$this->db->insert_batch('email_notification',$data_insert_training);
	}

	public function template_email(){
		$this->load->view('template_email');
	}

	public function npk(){
		$query = "
			SELECT *
			FROM(
				SELECT 
					(
						SELECT emd.npk
						FROM euclid.masterdata emd
						WHERE emd.NAME LIKE CONCAT('%',SUBSTRING(a.display_name,1,12),'%')
						LIMIT 1
					) npk_real,
					SUBSTRING(a.display_name, 1,12) namecut,
					a.*
				FROM users a
				WHERE a.npk_euclid = ''
			) sq1
			WHERE sq1.npk_real IS NOT null";

		foreach ($this->db->query($query)->result_array() as $key => $value) {
			echo "<br>".$query_update = "UPDATE users set npk_euclid = '".$value['npk_real']."' where id = '".$value['id']."'";
			$this->db->query($query_update);
		}
	}

	public function get_leaderboard(){
		echo $query_leaderboard = "
		SELECT 
			sq1.*,
			ROUND((sq1.point / (SELECT COUNT(distinct a.trainer)*100 total_kelas FROM leaderboard_setting a
			WHERE a.period_q = 3
			AND a.period_y = 2022
			AND a.active = 1))*100) progress_point,
					case
						when sq1.point <= round((SELECT COUNT(distinct a.trainer)*100 total_kelas FROM leaderboard_setting a
			WHERE a.period_q = 3
			AND a.period_y = 2022
			AND a.active = 1)*0.5) then 'Bad'
						when sq1.point <= round((SELECT COUNT(distinct a.trainer)*100 total_kelas FROM leaderboard_setting a
			WHERE a.period_q = 3
			AND a.period_y = 2022
			AND a.active = 1)*0.6) then 'Poor'
						when sq1.point <= round((SELECT COUNT(distinct a.trainer)*100 total_kelas FROM leaderboard_setting a
			WHERE a.period_q = 3
			AND a.period_y = 2022
			AND a.active = 1)*0.8) then 'Good'
						when sq1.point <= round((SELECT COUNT(distinct a.trainer)*100 total_kelas FROM leaderboard_setting a
			WHERE a.period_q = 3
			AND a.period_y = 2022
			AND a.active = 1)*0.9) then 'Best'
				ELSE 'Excellence'
			end level
		FROM(
		SELECT
			ls.period_y, ls.period_q,ls.sub_gol,
			me.npk, me.nama, me.dept_old dept,
			GROUP_CONCAT(IFNULL(ROUND((a.posttest_score*40)/100),0)) posttest_score, 
			GROUP_CONCAT(IFNULL(ROUND((a.assignment_score*60)/100),0)) assignment_score,
			case
				when SUM(case when a.is_taken = 'Y' then 1 ELSE 0 END) > 0 then
					ROUND((SUM(case when a.is_taken = 'Y' then 1 ELSE 0 END) / count(a.is_taken))*100)
				ELSE 0
			END progress,
			4 gol,
			100 progress_all,
			sum(
				case
					when a.progress_name = 'ASSIGNMENT' then IFNULL(ROUND((a.assignment_score*60)/100),0)
					when a.progress_name = 'POSTTEST' then IFNULL(ROUND((a.posttest_score*40)/100),0)
				END
			) point
			FROM enroll_progress a
			JOIN leaderboard_setting ls ON a.class_id = ls.id_class
			JOIN master_employee me ON a.npk = me.npk
			WHERE ls.period_q = quarter(now())
			AND ls.period_y = YEAR(NOW())
			AND ls.active = 1
			GROUP by
				ls.period_y, ls.period_q,
				me.npk, me.nama, me.dept_old
		) sq1
		ORDER BY sq1.gol ASC, sq1.point DESC
		";

		// $period_q = '';
		$period_q = 4;
		// $period_y = date("Y");
		$period_y = 2022;

		// if(date("n")==1||date("n")==2||date("n")==3){$period_q = 1;}
		// else if(date("n")==4||date("n")==5||date("n")==6){$period_q = 2;}
		// else if(date("n")==7||date("n")==8||date("n")==9){$period_q = 3;}
		// else if(date("n")==10||date("n")==11||date("n")==12){$period_q = 4;}

		$this->db->query("delete from leaderboard_result_temp where period_q = $period_q and period_y = $period_y");

		$data_insert_temp = array();
		$query_lbt ="select * from leaderboard_result where period_q = $period_q and period_y = $period_y";

		$hasil_lbt = $this->db->query($query_lbt)->result_array();
		foreach ($hasil_lbt as $key => $value) {

			$data_lbt = array(
				'pos'=> $value['pos'],
				'period_q' => $period_q,
				'period_y' => $value['period_y'],
				'npk'=>$value['npk'],
				'nama'=>$value['nama'],
				'gol'=>$value['gol'],
				'dept'=>$value['dept'],
				'point'=>$value['point'],
				'progress'=>$value['progress'],
				'progress_all'=>$value['progress_all'],
				'progress_point'=>$value['progress_point'],
				'level'=>$value['level']
			);
			$this->db->insert('leaderboard_result_temp',$data_lbt);
		}

		$this->db->query("delete from leaderboard_result where period_q = $period_q and period_y = $period_y");

		$pos1 = 1;
		$pos4 = 1;

		$data_insert = array();
		foreach ($this->db->query($query_leaderboard)->result_array() as $key => $value) {

			if($value['gol']==1){
				$data_insert_multiple= array(
					'pos'=> $pos1,
					'period_q' => $period_q,
					'period_y' => $period_y,
					'npk'=>$value['npk'],
					'nama'=>$value['nama'],
					'gol'=>$value['gol'],
					'dept'=>$value['dept'],
					'point'=>$value['point'],
					'progress'=>$value['progress'],
					'progress_all'=>$value['progress_all'],
					'progress_point'=>$value['progress_point'],
					'level'=>$value['level']
				);
				$pos1++;
			}else{
				$data_insert_multiple= array(
					'pos'=> $pos4,
					'period_q' => $period_q,
					'period_y' => $period_y,
					'npk'=>$value['npk'],
					'nama'=>$value['nama'],
					'gol'=>$value['gol'],
					'dept'=>$value['dept'],
					'point'=>$value['point'],
					'progress'=>$value['progress'],
					'progress_all'=>$value['progress_all'],
					'progress_point'=>$value['progress_point'],
					'level'=>$value['level']
				);

				$pos4++;
			}

			array_push($data_insert, $data_insert_multiple);
		}

		$this->db->insert_batch('leaderboard_result',$data_insert);
	}

	public function detail_kelas($kode_request)
	{
		$this->data['page_title']					= 'Detail Kelas - Pako Pintar';
		$this->data['menu_name']					= 'Approval';
		$this->data['request_tna']					= $this->app_model->get_list_tna_by_member1($this->data['sess_userdata_pakopintar']['npk']);

		$param2 = "";
		$param = "";

		$this->data['data_update'] = $this->app_model->get_detail_tna_report($kode_request);

		$this->data['kode_request'] = $kode_request;



		$this->load->view('admin/tna_act_report_edit_m', $this->data);
	}

}