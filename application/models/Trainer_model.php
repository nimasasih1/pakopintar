<?php
class Trainer_model extends CI_Model
{
	//cek nip dan password dosen

	public function muy_class_nav_stats($npk)
	{
		$need_to_check = $this->db->query("
			SELECT
				COUNT(ep.enroll_id) qty
			FROM enroll_progress ep,
			learning_class lc,
			master_employee me
			WHERE 
			me.npk = ep.npk
			AND ep.progress_name = 'ASSIGNMENT'
			AND ep.assignment_submited = 'Y'
			AND ep.is_taken = 'N'
			AND ep.class_id = lc.id
			AND lc.trainer = '$npk'
		")->row()->qty;

		$qty_kelas = $this->db->query("
			SELECT
				count(id) qty
			FROM learning_class lc
			WHERE lc.trainer = '$npk'
			AND lc.is_publish = 'Y'
		")->row()->qty;

		$qty_enroll = $this->db->query("
			SELECT
				COUNT(1) qty
			FROM enroll_class ec,
			learning_class lc
			WHERE ec.id_class = lc.id
			AND lc.trainer = '$npk'
		")->row()->qty;

		return array(
			'qty_kelas'		=> $qty_kelas,
			'qty_enroll'	=> $qty_enroll,
			'need_to_check'	=> $need_to_check
		);
	}

	public function need_to_view_assignment_count($npk)
	{
		return $this->db->query("
					SELECT
						COUNT(ep.enroll_id) qty
					FROM enroll_progress ep,
					learning_class lc
					WHERE ep.progress_name = 'ASSIGNMENT'
					AND ep.assignment_submited = 'Y'
					AND ep.is_taken = 'N'
					AND ep.class_id = lc.id
					AND lc.trainer = '$npk'
				")->row()->qty;
	}

	 public function get_trainer($kode_request)
    {
        return $this->db->query("SELECT * FROM trainer_table WHERE kode_request = ?", [$kode_request])->result();
    }

	public function get_trainer_class($npk)
	{
		if ($this->session->userdata['sess_userdata_pakopintar']['dept_id'] == 200) { // DEPT PAKO CLASS
			return $this->db->query("
						SELECT 
							a.id,
							a.class_name,
							e.study,
							(
								SELECT COUNT(aa.id)
								FROM enroll_progress aa
								LEFT JOIN employee_pakoclass bb ON bb.npk = aa.npk
								JOIN users cc ON cc.npk = aa.npk
								WHERE aa.class_id = a.id
								AND aa.progress_name = 'ASSIGNMENT' 
								AND aa.assignment_submited = 'Y' 
								AND aa.assignment_score IS NULL 
								AND aa.is_taken = 'Y'
								AND CASE WHEN cc.dept = 200 then bb.study = e.study END -- dept pako class
							) qty
						FROM learning_class a
						LEFT JOIN setup_trainer_class d ON d.id_class = a.id
						LEFT JOIN employee_pakoclass e ON '$npk' = e.npk
						WHERE (a.trainer = '$npk' OR d.npk = '$npk')
						AND a.is_publish = 'Y'
						GROUP BY a.id
					")->result_array();
		} else {
			return $this->db->query("
						SELECT 
							a.id,
							a.class_name,
							(
								SELECT COUNT(aa.id)
								FROM enroll_progress aa
								JOIN users cc ON cc.npk = aa.npk
								WHERE aa.class_id = a.id
								AND aa.progress_name = 'ASSIGNMENT' 
								AND aa.assignment_submited = 'Y' 
								AND aa.assignment_score IS NULL 
								AND aa.is_taken = 'Y'
							) qty,
							 'N' as is_package
						FROM learning_class a
						LEFT JOIN setup_trainer_class d ON d.id_class = a.id
						WHERE (a.trainer = '$npk' OR d.npk = '$npk')
						AND a.is_publish = 'Y'
						union all
						select
							a.id,
							concat('PACKAGE ', a.package_name) as class_name,
							(
							select
								count(u.id)
							from
								users u,
								assignment_files c
								left join assignment_score d on c.enroll_id = d.enroll_id and c.is_package = d.is_package 
							where
								u.npk = c.npk
								and c.is_package = 'Y'
								and c.class_id = a.id
								and u.dept = a.dept
								and d.final_score is null) as qty,
							'Y' as is_package
						from
							learning_package_hd a
						where 
							a.trainer = '$npk'
					")->result_array();
		}
	}

	public function list_assignment_by_class($p_class_id, $npk_trainer)
	{
		return $this->db->query("
					SELECT
						c.npk,
						b.npk,
						c.display_name nama,
						b.class_id,
						b.class_name,
						b.start_date,
						b.enroll_id,
						af.submited_date,
						aa.UNIT_NAME dept
					FROM learning_class a
					LEFT JOIN enroll_progress b ON b.class_id = a.id
					LEFT JOIN users c ON c.npk = b.npk
					LEFT JOIN assignment_files af ON af.enroll_id = b.enroll_id
					LEFT JOIN euclid.masterdata aa ON aa.NPK = c.npk
					WHERE a.id = '$p_class_id'
					AND a.trainer = '$npk_trainer'
					AND b.progress_name = 'ASSIGNMENT'
					AND b.assignment_submited = 'Y'
					AND b.assignment_score IS NULL
					AND b.is_taken = 'Y'
			")->result_array();
	}
	public function list_assignment_by_package($p_class_id)
	{
		return $this->db->query("
					select
						b.username as npk,
						b.display_name as nama,
						a.id as class_id,
						a.package_name as class_name,
						a.created_date as start_date,
						c.enroll_id,
						c.submited_date,
						aa.UNIT_NAME as dept
					from
						learning_package_hd a
					left join users b on
						a.dept = b.dept
					left join assignment_files c on
						c.is_package = 'Y'
						and c.class_id = a.id
						and b.id = c.id_user
					left join euclid.masterdata aa on
						aa.NPK = c.npk
					where a.id = $p_class_id
						and c.enroll_id is not null
			")->result_array();
	}

	public function list_assignment_done($npk)
	{
		if ($this->session->userdata['sess_userdata_pakopintar']['dept_id'] == 200) { // DEPT PAKO CLASS
			return $this->db->query("
						SELECT a.id, a.class_name, a.trainer, cc.study,
							(
								SELECT COUNT(b.id)
								FROM enroll_progress b
								JOIN users d ON d.npk= b.npk
								LEFT JOIN employee_pakoclass c ON c.npk = d.npk
								WHERE b.progress_name = 'ASSIGNMENT'
								AND b.assignment_score IS NOT NULL
								AND b.class_id = a.id
								AND CASE WHEN d.dept = 200 then c.study = cc.study END -- dept pako class
							) qty_ass
						FROM learning_class a
						LEFT JOIN setup_trainer_class bb ON bb.id_class = a.id
						LEFT JOIN employee_pakoclass cc ON cc.npk = '$npk'
						WHERE (a.trainer = '$npk' OR bb.npk = '$npk')
						AND a.is_publish = 'Y'
						GROUP BY a.id
					")->result_array();
		} else {
			return $this->db->query("
					SELECT a.id, a.class_name, a.trainer,
						(
							SELECT COUNT(b.id)
							FROM enroll_progress b
							JOIN users d ON d.npk= b.npk
							WHERE b.progress_name = 'ASSIGNMENT'
							AND b.assignment_score IS NOT NULL
							AND b.class_id = a.id
						) qty_ass,
					'N' as is_package
					FROM learning_class a
					LEFT JOIN setup_trainer_class bb ON bb.id_class = a.id
					WHERE (a.trainer = '$npk' OR bb.npk = '$npk')
					AND a.is_publish = 'Y'
					GROUP BY a.id
					union all 
					select
						a.id,
						concat('PACKAGE ', a.package_name) as class_name,
						a.trainer,
						(
						select
							count(u.id)
						from
							users u,
							assignment_score c
							left join assignment_score d on c.enroll_id = d.enroll_id and c.is_package = d.is_package 
						where
							u.npk = c.npk
							and c.is_package = 'Y'
							and c.class_id = a.id
							and u.dept = a.dept
							and d.final_score is not null ) as qty_ass,
						'Y' as is_package
					from
						learning_package_hd a
					where
						a.trainer = '$npk'
				")->result_array();
		}
	}

	public function list_assignment_by_pako_class($p_class_id, $npk_trainer)
	{
		// STUDY GURU PER SEKOLAH
		$study = $this->db->query("
							select *
							from pakopintar_prod.employee_pakoclass a
							where a.npk = '$npk_trainer'
						")->row()->study;

		return $this->db->query("
				SELECT 
					c.npk,
					c.nama,
					c.dept,
					b.class_id,
					b.class_name,
					b.start_date,
					b.enroll_id,
					af.submited_date,
					bb.study 
				FROM pakopintar_prod.learning_class a
				LEFT JOIN pakopintar_prod.enroll_progress b ON b.class_id = a.id 
				LEFT JOIN pakopintar_prod.master_employee c ON c.npk = b.npk
				LEFT JOIN pakopintar_prod.assignment_files af ON af.enroll_id = b.enroll_id
				left join pakopintar_prod.setup_trainer_class aa on aa.id_class = a.id
				join pakopintar_prod.employee_pakoclass bb on bb.npk = c.npk
				WHERE c.npk IS NOT NULL
				AND a.id = $p_class_id
				AND (aa.npk = '$npk_trainer' or a.trainer = '$npk_trainer')
				AND b.progress_name = 'ASSIGNMENT'
				AND b.assignment_submited = 'Y' 
				AND b.assignment_score IS null
				and bb.study = '$study'
				AND b.is_taken = 'Y'
				GROUP BY c.npk
			")->result_array();
	}

	public function list_done_assignment($p_class_id, $npk_trainer,$is_package)
	{
		if ($this->session->userdata['sess_userdata_pakopintar']['dept_id'] == 200) { // DEPT PAKO CLASS

			// STUDY GURU PER SEKOLAH
			$study = $this->db->query("
								select *
								from pakopintar_prod.employee_pakoclass a
								where a.npk = '$npk_trainer'
							")->row()->study;

			return $this->db->query("
					SELECT a.*, b.display_name, d.study 
					FROM enroll_progress a
					JOIN users b ON b.npk = a.npk
					JOIN learning_class c ON c.id = a.class_id
					LEFT JOIN setup_trainer_class e ON e.id_class = c.id
					JOIN employee_pakoclass d ON d.npk = b.npk
					WHERE a.class_id = $p_class_id
					AND (c.trainer = '$npk_trainer' OR e.npk = '$npk_trainer')
					AND a.progress_name = 'ASSIGNMENT'
					AND a.assignment_score IS NOT NULL
					AND d.study = '$study'
				")->result_array();
		} else {
			if(!empty($is_package)){
				return $this->db->query("
					select
						b.npk,
						a.package_name as class_name,
						c.display_name,
						d.UNIT_NAME as dept,
						b.final_score as assignment_score,
						b.creation_date as finish_date,
						b.enroll_id,
						b.class_id
					from
						learning_package_hd a
					left join assignment_score b on
						a.id = b.class_id
						and is_package = 'Y'
					left join users c on
						b.npk = c.npk
					left join euclid.masterdata d on
						c.npk = d.NPK
					where
						a.trainer = '$npk_trainer'
						and a.id = $p_class_id
				")->result_array();
			}else{
				return $this->db->query("
						SELECT a.npk, b.display_name, aa.UNIT_NAME dept, a.assignment_score, a.finish_date, a.enroll_id, a.class_id
						FROM enroll_progress a
						JOIN users b ON b.npk = a.npk
						JOIN learning_class c ON c.id = a.class_id
						LEFT JOIN setup_trainer_class e ON e.id_class = c.id
						JOIN euclid.masterdata aa ON aa.NPK = b.npk
						WHERE a.class_id = $p_class_id
						AND (c.trainer = '$npk_trainer' OR e.npk = '$npk_trainer')
						AND a.progress_name = 'ASSIGNMENT'
						AND a.assignment_score IS NOT NULL
					")->result_array();
			}
		}
	}

	public function list_question_user($id_class)
	{
		return $this->db->query("
						SELECT a.*,
							(
								SELECT COUNT(b.id)
								FROM discusion_forum_detail b 
								WHERE b.id_discus = a.id
							) total_reply,
							case
								when b.trainer = a.npk then ' - <span class='" . "'badge badge-warning'" . "'>Trainer</span>'
							END status
						FROM discusion_forum a
						JOIN learning_class b ON b.id = a.id_class
						WHERE a.id_class = $id_class
				")->result_array();
	}
}
