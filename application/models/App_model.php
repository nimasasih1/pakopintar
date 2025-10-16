<?php
class App_model extends CI_Model
{

	public function __construct()
	{
		parent::__construct();
		date_default_timezone_set("Asia/Bangkok");

		$this->sess 	= $this->session->userdata('sess_userdata_pakopintar');
	}

	public function getuserdata($npk)
	{
		return  $this->db->query("
				SELECT * FROM  
				mgg_personal AS a 
				LEFT JOIN area AS b ON b.id_area = a.id_area
				LEFT JOIN departement AS c ON c.id_dept = a.id_dept
				-- LEFT JOIN mgg_mentor AS d ON d.npk_mentor = a.npk_mentor
				-- LEFT JOIN karyawan AS e ON e.npk = d.npk_mentor
				WHERE a.npk = '$npk'")->row();
	}

	public function getmagang()
	{
		return $this->db->query("
						SELECT *, a.npk AS npk_magang FROM users AS a
						LEFT JOIN mgg_personal AS b ON b.npk = a.npk 
						LEFT JOIN departement AS c ON c.id_dept = b.id_dept
						LEFT JOIN karyawan AS d ON d.npk = b.npk_mentor
						WHERE a.auth = 3
						ORDER BY a.created_date DESC
					")->result_array();
	}


	public function getlistemp($npk = null)
	{
		if ($npk == null) {
			return $this->db->query("
						SELECT a.NPK, a.NAME, a.UNIT_NAME nama_dept
						FROM euclid.masterdata a
						WHERE a.TERMINATION IS NULL
					")->result_array();
		} else {
			return $this->db->query("
						SELECT a.NPK, a.NAME, a.UNIT_NAME nama_dept
						FROM euclid.masterdata a
						WHERE a.TERMINATION IS NULL
						AND a.NPK = '$npk'
					")->result_array();
		}
	}

	// public function getlistemp($npk = null)
	// {
	// 	if($npk == null){
	// 		$query	= $this->db->query("
	// 			SELECT a.*, b.dept_old nama_dept
	// 			FROM euclid.masterdata a
	// 			JOIN master_employee b ON a.NPK = b.npk
	// 		")->result_array();
	// 		return $query;
	// 	}else{
	// 		$query	= $this->db->query("
	// 			SELECT a.*, b.dept_old nama_dept
	// 			FROM euclid.masterdata a
	// 			JOIN master_employee b ON a.NPK = b.npk
	// 			where a.npk = '$npk'
	// 		")->result_array();
	// 		return $query;
	// 	}
	// }

	public function getmentor()
	{
		$query	= $this->db->query("SELECT * FROM mgg_mentor AS a
				LEFT JOIN karyawan AS b ON b.npk = a.npk_mentor ORDER BY a.created_date DESC")->result_array();
		return $query;
	}
	public function getarea()
	{
		$query	= $this->db->query("SELECT * FROM area ORDER BY id_area ASC")->result_array();
		return $query;
	}
	public function dept()
	{
		$query	= $this->db->query("SELECT * FROM departement  AS a LEFT JOIN area AS b ON b.id_area = a.id_area ORDER BY a.id_dept ASC")->result_array();
		return $query;
	}
	public function getdept($id)
	{
		$query	= $this->db->query("SELECT * FROM departement WHERE id_dept = '$id'")->row();
		return $query;
	}
	public function getcomp($id)
	{
		$query	= $this->db->query("SELECT * FROM competence WHERE id_dept = '$id'")->result_array();
		return $query;
	}
	public function getmpall()
	{
		$query	= $this->db->query("SELECT * FROM karyawan ORDER BY npk ASC")->result_array();
		return $query;
	}
	public function getmp()
	{
		$query	= $this->db->query("SELECT * FROM users WHERE auth = 3 ORDER BY npk ASC ")->result_array();
		return $query;
	}
	public function getusers($npk)
	{
		return $this->db->query("SELECT * FROM users WHERE npk='$npk'");
	}
	public function getemployee($npk)
	{
		return $this->db->query("SELECT * FROM karyawan WHERE npk='$npk'");
	}
	public function input_data($data, $table)
	{
		$this->db->insert($table, $data);
		return true;
	}
	public function update_data($id, $data, $table)
	{
		$this->db->where($id);
		$this->db->update($table, $data);
		return true;
	}

	public function delete_data($id, $table)
	{
		$this->db->where($id);
		$this->db->delete($table);
		return true;
	}

	public function get_progress_kelas($p_enroll)
	{
		$is_package = $this->db->query("
			select c.is_package
			from enroll_class b, learning_class c
			where  b.id_class = c.id 
			and b.id =  $p_enroll
		")->row()->is_package;

		if ($is_package == 'Y') {
			$this->db->query("update enroll_progress set is_taken = 'Y' where progress_name = 'ASSIGNMENT' and enroll_id =  $p_enroll  ");
			$this->db->query("update enroll_progress set assignment_submited = 'Y' where  enroll_id =  $p_enroll  ");
		}
		$qry = $this->db->query("
			select 
			ep.*
			from enroll_progress ep
			left join progress_num pn on pn.progress = ep.progress_name 
			where enroll_id = $p_enroll
			order by pn.num, ep.class_materi_name asc
		")->result_array();



		$tmp_ar 		= array();
		$prev_is_taken 	= 'Y';
		$n_cur_progress	= 0;

		foreach ($qry as $key => $value) {
			$cur = $value;

			if ($prev_is_taken == 'Y') {
				$cur['IS_LOCKED'] = 'N';
			} else {
				$cur['IS_LOCKED'] = 'Y';
				$n_cur_progress++;
			}

			if ($n_cur_progress == 1) {
				$tmp_ar[$key - 1]['CUR_PROGRESS'] = 'Y';
				$n_cur_progress++;
				$cur['CUR_PROGRESS'] = 'N';
			} else {
				$cur['CUR_PROGRESS'] = 'N';
			}

			array_push($tmp_ar, $cur);
			$prev_is_taken = $value['is_taken'];
		}

		return $tmp_ar;
	}

	public function get_class_materi_detail($p_enroll_id, $p_class_id, $p_materi_id, $id_user)
	{
		return $this->db->query("
					SELECT
						ec.id enroll_id,
						ec.id_user,
						cm.*
					FROM enroll_class ec,
					learning_class lc,
					class_materi cm
					WHERE ec.id_class = lc.id
					AND lc.id = cm.id_learning_class
					AND ec.id = $p_enroll_id
					AND cm.id_learning_class = $p_class_id
					and cm.id= $p_materi_id
					and ec.id_user = $id_user
				")->row();
	}

	public function monitoring_enroll_mp($unit)
	{
		return $this->db->query("
					SELECT s1.*, ROUND(s1.taken_y/s1.taken*100) progress
					FROM (
							SELECT b.npk, b.display_name, ep.class_name, c.UNIT_NAME, c.SUBAREA_NAME plant, COUNT(ep.is_taken)taken,
								COUNT(CASE WHEN ep.is_taken = 'Y' THEN 1 ELSE NULL END) taken_y,
								DATE(a.enroll_time) tgl_enroll
							FROM enroll_progress ep
							JOIN enroll_class a ON ep.enroll_id = a.id
							JOIN users b ON b.id = a.id_user
							JOIN euclid.masterdata c ON c.NPK = b.npk
							JOIN v_approval d ON d.UNIT = c.UNIT
							WHERE YEAR(a.enroll_time) = YEAR(NOW())
							AND (d.LVL1 = '$unit' OR d.LVL2 = '$unit' OR d.LVL3 = '$unit')
							GROUP BY b.display_name, ep.class_name
							ORDER BY b.id DESC
						)s1
				")->result_array();
	}

	public function suggestion_class()
	{
		$user_id = $this->sess['id'];
		$npk = $this->sess['npk'];
		$dept_id = $this->sess['dept_id'];
		$grade = $this->sess['grade'];

		if (!empty($grade)) {
			return $this->db->query("
					SELECT q1.*
					FROM (
							SELECT a.*, b.golongan
							FROM learning_class a 
							JOIN map_kelas_golongan b ON b.id_class = a.id
							WHERE a.id NOT IN (SELECT id_class FROM enroll_class WHERE id_user = $user_id and status != 99 )
							AND dept = 999
							AND is_publish = 'Y'
							AND b.golongan = '$grade'
							AND a.setup_id IS NULL
							GROUP BY a.id

							UNION ALL
							
							SELECT a.*, '' golongan
							FROM learning_class a
							JOIN map_users_class b ON b.id_class = a.id
							WHERE a.id NOT IN (SELECT id_class FROM enroll_class WHERE id_user = $user_id and status != 99 )
							AND a.is_publish = 'Y'
							AND b.npk = '$npk'
							AND a.setup_id IS NULL
						)q1
					ORDER BY q1.id DESC
				")->result_array();
		} else {

			return $this->db->query("
				SELECT
					lc.*
				FROM learning_class lc
				WHERE lc.id NOT IN (SELECT id_class FROM enroll_class WHERE id_user = $user_id and status !=99 )
				AND is_publish = 'Y'
				AND dept = $dept_id
				AND lc.setup_id IS NULL
			")->result_array();
		}
	}


	public function suggestion_class_private()
	{
		$user_id = $this->sess['id'];
		$npk = $this->sess['npk'];
		$dept_id = $this->sess['dept_id'];
		$grade = $this->sess['grade'];

		return $this->db->query("
			SELECT
				lc.*
			FROM learning_class lc
			WHERE lc.id NOT IN (SELECT id_class FROM enroll_class WHERE id_user = $user_id and status !=99 )
			AND is_publish = 'Y' and private_emp like '%$npk%'
			AND lc.setup_id IS NULL
		")->result_array();
	}


	public function leaderboard_gol4()
	{
		return $this->db->query(
			"SELECT qq.*,
				ROUND(qq.my_point/qq.nilai_100*100) progress,
				case
					when qq.my_point <= qq.nilai_50 then 'Bad'
					when qq.my_point > qq.nilai_50 AND qq.my_point <= qq.nilai_65 then 'Poor'
					when qq.my_point > qq.nilai_65 AND qq.my_point <= qq.nilai_80 then 'Good'
					when qq.my_point > qq.nilai_80 AND qq.my_point <= qq.nilai_90 then 'Best'
					when qq.my_point > qq.nilai_90 then 'Excellence'
				END 'rank'
			FROM (
					SELECT q1.*,
						ROUND(90/100*q1.nilai_100) nilai_90,
						ROUND(80/100*q1.nilai_100) nilai_80,
						ROUND(65/100*q1.nilai_100) nilai_65,
						ROUND(50/100*q1.nilai_100) nilai_50,
						SUM(q1.posttest_score)+SUM(IFNULL(q1.assignment_score,0)) my_point
					FROM (
							SELECT a.id_class, b.display_name nama, b.npk, d.UNIT_NAME dept,
								ROUND((40/100)*SUM(e.posttest_score)) posttest_score,
								ROUND((60/100)*SUM(e.assignment_score)) assignment_score,
								(SELECT COUNT(f.id_class) FROM schedule_class f WHERE f.gol = '4' AND f.user_id = b.id)*100 nilai_100
							FROM enroll_class a
							JOIN users b ON b.id = a.id_user
							JOIN euclid.masterdata d ON d.NPK = b.npk
							JOIN enroll_progress e ON e.enroll_id = a.id
							WHERE a.id_class IN (SELECT c.id_class FROM schedule_class c WHERE c.gol = 4)
							AND d.KJ = 'KJ4'
							AND e.progress_name IN ('POSTTEST','ASSIGNMENT')
							AND d.TERMINATION IS NULL
							GROUP BY a.id
						)q1
					WHERE q1.posttest_score IS NOT NULL
					GROUP BY q1.npk
				)qq
			ORDER BY qq.my_point DESC
			LIMIT 10
		"
		)->result_array();
	}

	public function leaderboard_gol4_me($npk)
	{
		return $query = $this->db->query(
			"SELECT qq.*,
				ROUND(qq.my_point/qq.nilai_100*100) progress,
				case
					when qq.my_point <= qq.nilai_50 then 'Bad'
					when qq.my_point > qq.nilai_50 AND qq.my_point <= qq.nilai_65 then 'Poor'
					when qq.my_point > qq.nilai_65 AND qq.my_point <= qq.nilai_80 then 'Good'
					when qq.my_point > qq.nilai_80 AND qq.my_point <= qq.nilai_90 then 'Best'
					when qq.my_point > qq.nilai_90 then 'Excellence'
				END 'rank'
			FROM (
					SELECT q1.*,
						ROUND(90/100*q1.nilai_100) nilai_90,
						ROUND(80/100*q1.nilai_100) nilai_80,
						ROUND(65/100*q1.nilai_100) nilai_65,
						ROUND(50/100*q1.nilai_100) nilai_50,
						SUM(q1.posttest_score)+SUM(IFNULL(q1.assignment_score,0)) my_point
					FROM (
							SELECT a.id_class, b.display_name nama, b.npk, d.UNIT_NAME dept,
								ROUND((40/100)*SUM(e.posttest_score)) posttest_score,
								ROUND((60/100)*SUM(e.assignment_score)) assignment_score,
								(SELECT COUNT(f.id_class) FROM schedule_class f WHERE f.gol = '4')*100 nilai_100
							FROM enroll_class a
							JOIN users b ON b.id = a.id_user
							JOIN euclid.masterdata d ON d.NPK = b.npk
							JOIN enroll_progress e ON e.enroll_id = a.id
							WHERE a.id_class IN (SELECT c.id_class FROM schedule_class c WHERE c.gol = 4)
							AND d.KJ = 'KJ4'
							AND e.progress_name IN ('POSTTEST','ASSIGNMENT')
							AND d.TERMINATION IS NULL
							GROUP BY a.id
						)q1
					WHERE q1.posttest_score IS NOT NULL
					AND q1.npk = '$npk'
					GROUP BY q1.npk
				)qq
			ORDER BY qq.my_point DESC
		"
		)->row_array();
	}

	public function leaderboard_gol4_rank()
	{
		return $query = $this->db->query("
			SELECT qq.*,
				ROUND(qq.my_point/qq.nilai_100*100) progress,
				case
					when qq.my_point <= qq.nilai_50 then 'Bad'
					when qq.my_point > qq.nilai_50 AND qq.my_point <= qq.nilai_65 then 'Poor'
					when qq.my_point > qq.nilai_65 AND qq.my_point <= qq.nilai_80 then 'Good'
					when qq.my_point > qq.nilai_80 AND qq.my_point <= qq.nilai_90 then 'Best'
					when qq.my_point > qq.nilai_90 then 'Excellence'
				END 'rank'
			FROM (
					SELECT q1.*,
						ROUND(90/100*q1.nilai_100) nilai_90,
						ROUND(80/100*q1.nilai_100) nilai_80,
						ROUND(65/100*q1.nilai_100) nilai_65,
						ROUND(50/100*q1.nilai_100) nilai_50,
						SUM(q1.posttest_score)+SUM(IFNULL(q1.assignment_score,0)) my_point
					FROM (
							SELECT a.id_class, b.display_name nama, b.npk, d.UNIT_NAME dept,
								ROUND((40/100)*SUM(e.posttest_score)) posttest_score,
								ROUND((60/100)*SUM(e.assignment_score)) assignment_score,
								(SELECT COUNT(f.id_class) FROM schedule_class f WHERE f.gol = '4')*100 nilai_100
							FROM enroll_class a
							JOIN users b ON b.id = a.id_user
							JOIN euclid.masterdata d ON d.NPK = b.npk
							JOIN enroll_progress e ON e.enroll_id = a.id
							WHERE a.id_class IN (SELECT c.id_class FROM schedule_class c WHERE c.gol = 4)
							AND d.KJ = 'KJ4'
							AND e.progress_name IN ('POSTTEST','ASSIGNMENT')
							AND d.TERMINATION IS NULL
							GROUP BY a.id
						)q1
					WHERE q1.posttest_score IS NOT NULL
					GROUP BY q1.npk
				)qq
			ORDER BY qq.my_point DESC
		")->result_array();
	}

	public function leaderboard_gol3()
	{
		return $this->db->query("
		SELECT qq.*,
				ROUND(qq.my_point/qq.nilai_100*100) progress,
				case
					when qq.my_point <= qq.nilai_50 then 'Bad'
					when qq.my_point > qq.nilai_50 AND qq.my_point <= qq.nilai_65 then 'Poor'
					when qq.my_point > qq.nilai_65 AND qq.my_point <= qq.nilai_80 then 'Good'
					when qq.my_point > qq.nilai_80 AND qq.my_point <= qq.nilai_90 then 'Best'
					when qq.my_point > qq.nilai_90 then 'Excellence'
				END 'rank'
			FROM (
					SELECT q1.*,
						ROUND(90/100*q1.nilai_100) nilai_90,
						ROUND(80/100*q1.nilai_100) nilai_80,
						ROUND(65/100*q1.nilai_100) nilai_65,
						ROUND(50/100*q1.nilai_100) nilai_50,
						SUM(q1.posttest_score)+SUM(IFNULL(q1.assignment_score,0)) my_point
					FROM (
							SELECT a.id_class, b.display_name nama, b.npk, d.UNIT_NAME dept,
								ROUND((40/100)*SUM(e.posttest_score)) posttest_score,
								ROUND((60/100)*SUM(e.assignment_score)) assignment_score,
								(SELECT COUNT(id_class) FROM schedule_class WHERE gol = '3' AND user_id = b.id)*100 nilai_100
							FROM enroll_class a
							JOIN users b ON b.id = a.id_user
							JOIN euclid.masterdata d ON d.NPK = b.npk
							JOIN enroll_progress e ON e.enroll_id = a.id
							WHERE a.id_class IN (SELECT id_class FROM schedule_class WHERE gol = 3)
							AND d.KJ = 'KJ3'
							AND e.progress_name IN ('POSTTEST','ASSIGNMENT')
							AND d.TERMINATION IS NULL
							GROUP BY a.id
						)q1
					WHERE q1.posttest_score IS NOT NULL
					GROUP BY q1.npk
				)qq
			ORDER BY qq.my_point DESC
			LIMIT 10
		")->result_array();
	}

	public function leaderboard_gol3_me($npk)
	{
		return $query = $this->db->query(
			"SELECT qq.*,
				ROUND(qq.my_point/qq.nilai_100*100) progress,
				case
					when qq.my_point <= qq.nilai_50 then 'Bad'
					when qq.my_point > qq.nilai_50 AND qq.my_point <= qq.nilai_65 then 'Poor'
					when qq.my_point > qq.nilai_65 AND qq.my_point <= qq.nilai_80 then 'Good'
					when qq.my_point > qq.nilai_80 AND qq.my_point <= qq.nilai_90 then 'Best'
					when qq.my_point > qq.nilai_90 then 'Excellence'
				END 'rank'
			FROM (
					SELECT q1.*,
						ROUND(90/100*q1.nilai_100) nilai_90,
						ROUND(80/100*q1.nilai_100) nilai_80,
						ROUND(65/100*q1.nilai_100) nilai_65,
						ROUND(50/100*q1.nilai_100) nilai_50,
						SUM(q1.posttest_score)+SUM(IFNULL(q1.assignment_score,0)) my_point
					FROM (
							SELECT a.id_class, b.display_name nama, b.npk, d.UNIT_NAME dept,
								ROUND((40/100)*SUM(e.posttest_score)) posttest_score,
								ROUND((60/100)*SUM(e.assignment_score)) assignment_score,
								(SELECT COUNT(f.id_class) FROM schedule_class f WHERE f.gol = 3)*100 nilai_100
							FROM enroll_class a
							JOIN users b ON b.id = a.id_user
							JOIN euclid.masterdata d ON d.NPK = b.npk
							JOIN enroll_progress e ON e.enroll_id = a.id
							WHERE a.id_class IN (SELECT c.id_class FROM schedule_class c WHERE c.gol = 3)
							AND d.KJ = 'KJ3'
							AND e.progress_name IN ('POSTTEST','ASSIGNMENT')
							AND d.TERMINATION IS NULL
							GROUP BY a.id
						)q1
					WHERE q1.posttest_score IS NOT NULL
					AND q1.npk = '$npk'
					GROUP BY q1.npk
				)qq
			ORDER BY qq.my_point DESC
		"
		)->row_array();
	}

	public function leaderboard_gol3_rank()
	{
		return $query = $this->db->query(
			"SELECT qq.*,
				ROUND(qq.my_point/qq.nilai_100*100) progress,
				case
					when qq.my_point <= qq.nilai_50 then 'Bad'
					when qq.my_point > qq.nilai_50 AND qq.my_point <= qq.nilai_65 then 'Poor'
					when qq.my_point > qq.nilai_65 AND qq.my_point <= qq.nilai_80 then 'Good'
					when qq.my_point > qq.nilai_80 AND qq.my_point <= qq.nilai_90 then 'Best'
					when qq.my_point > qq.nilai_90 then 'Excellence'
				END 'rank'
			FROM (
					SELECT q1.*,
						ROUND(90/100*q1.nilai_100) nilai_90,
						ROUND(80/100*q1.nilai_100) nilai_80,
						ROUND(65/100*q1.nilai_100) nilai_65,
						ROUND(50/100*q1.nilai_100) nilai_50,
						SUM(q1.posttest_score)+SUM(IFNULL(q1.assignment_score,0)) my_point
					FROM (
							SELECT a.id_class, b.display_name nama, b.npk, d.UNIT_NAME dept,
								ROUND((40/100)*SUM(e.posttest_score)) posttest_score,
								ROUND((60/100)*SUM(e.assignment_score)) assignment_score,
								(SELECT COUNT(f.id_class) FROM schedule_class f WHERE f.gol = 3)*100 nilai_100
							FROM enroll_class a
							JOIN users b ON b.id = a.id_user
							JOIN euclid.masterdata d ON d.NPK = b.npk
							JOIN enroll_progress e ON e.enroll_id = a.id
							WHERE a.id_class IN (SELECT c.id_class FROM schedule_class c WHERE c.gol = 3)
							AND d.KJ = 'KJ3'
							AND e.progress_name IN ('POSTTEST','ASSIGNMENT')
							AND d.TERMINATION IS NULL
							GROUP BY a.id
						)q1
					WHERE q1.posttest_score IS NOT NULL
					GROUP BY q1.npk
				)qq
			ORDER BY qq.my_point DESC
		"
		)->result_array();
	}

	public function leaderboard_gol12()
	{
		return $this->db->query("
		SELECT qq.*,
				ROUND(qq.my_point/qq.nilai_100*100) progress,
				case
					when qq.my_point <= qq.nilai_50 then 'Bad'
					when qq.my_point > qq.nilai_50 AND qq.my_point <= qq.nilai_65 then 'Poor'
					when qq.my_point > qq.nilai_65 AND qq.my_point <= qq.nilai_80 then 'Good'
					when qq.my_point > qq.nilai_80 AND qq.my_point <= qq.nilai_90 then 'Best'
					when qq.my_point > qq.nilai_90 then 'Excellence'
				END 'rank'
			FROM (
					SELECT q1.*,
						ROUND(90/100*q1.nilai_100) nilai_90,
						ROUND(80/100*q1.nilai_100) nilai_80,
						ROUND(65/100*q1.nilai_100) nilai_65,
						ROUND(50/100*q1.nilai_100) nilai_50,
						SUM(q1.posttest_score)+SUM(IFNULL(q1.assignment_score,0)) my_point
					FROM (
							SELECT a.id_class, b.display_name nama, b.npk, d.UNIT_NAME dept,
								ROUND((40/100)*SUM(e.posttest_score)) posttest_score,
								ROUND((60/100)*SUM(e.assignment_score)) assignment_score,
								(SELECT COUNT(id_class) FROM schedule_class WHERE gol IN (1,2) AND user_id = b.id)*100 nilai_100
							FROM enroll_class a
							JOIN users b ON b.id = a.id_user
							JOIN euclid.masterdata d ON d.NPK = b.npk
							JOIN enroll_progress e ON e.enroll_id = a.id
							WHERE a.id_class IN (SELECT id_class FROM schedule_class WHERE gol IN (1,2))
							AND d.KJ IN ('KJ1','KJ2')
							AND e.progress_name IN ('POSTTEST','ASSIGNMENT')
							AND d.TERMINATION IS NULL
							GROUP BY a.id
						)q1
					WHERE q1.posttest_score IS NOT NULL
					GROUP BY q1.npk
				)qq
			ORDER BY qq.my_point DESC
			LIMIT 10
		")->result_array();
	}

	public function leaderboard_gol12_me($npk)
	{
		return $query = $this->db->query(
			"SELECT qq.*,
				ROUND(qq.my_point/qq.nilai_100*100) progress,
				case
					when qq.my_point <= qq.nilai_50 then 'Bad'
					when qq.my_point > qq.nilai_50 AND qq.my_point <= qq.nilai_65 then 'Poor'
					when qq.my_point > qq.nilai_65 AND qq.my_point <= qq.nilai_80 then 'Good'
					when qq.my_point > qq.nilai_80 AND qq.my_point <= qq.nilai_90 then 'Best'
					when qq.my_point > qq.nilai_90 then 'Excellence'
				END 'rank'
			FROM (
					SELECT q1.*,
						ROUND(90/100*q1.nilai_100) nilai_90,
						ROUND(80/100*q1.nilai_100) nilai_80,
						ROUND(65/100*q1.nilai_100) nilai_65,
						ROUND(50/100*q1.nilai_100) nilai_50,
						SUM(q1.posttest_score)+SUM(IFNULL(q1.assignment_score,0)) my_point
					FROM (
							SELECT a.id_class, b.display_name nama, b.npk, d.UNIT_NAME dept,
								ROUND((40/100)*SUM(e.posttest_score)) posttest_score,
								ROUND((60/100)*SUM(e.assignment_score)) assignment_score,
								(SELECT COUNT(f.id_class) FROM schedule_class f WHERE f.gol = 12)*100 nilai_100
							FROM enroll_class a
							JOIN users b ON b.id = a.id_user
							JOIN euclid.masterdata d ON d.NPK = b.npk
							JOIN enroll_progress e ON e.enroll_id = a.id
							WHERE a.id_class IN (SELECT c.id_class FROM schedule_class c WHERE c.gol IN (1,2) )
							AND d.KJ IN ('KJ1','KJ2')
							AND e.progress_name IN ('POSTTEST','ASSIGNMENT')
							AND d.TERMINATION IS NULL
							GROUP BY a.id
						)q1
					WHERE q1.posttest_score IS NOT NULL
					AND q1.npk = '$npk'
					GROUP BY q1.npk
				)qq
			ORDER BY qq.my_point DESC
		"
		)->row_array();
	}

	public function leaderboard_gol12_rank()
	{
		return $query = $this->db->query(
			"SELECT qq.*,
				ROUND(qq.my_point/qq.nilai_100*100) progress,
				case
					when qq.my_point <= qq.nilai_50 then 'Bad'
					when qq.my_point > qq.nilai_50 AND qq.my_point <= qq.nilai_65 then 'Poor'
					when qq.my_point > qq.nilai_65 AND qq.my_point <= qq.nilai_80 then 'Good'
					when qq.my_point > qq.nilai_80 AND qq.my_point <= qq.nilai_90 then 'Best'
					when qq.my_point > qq.nilai_90 then 'Excellence'
				END 'rank'
			FROM (
					SELECT q1.*,
						ROUND(90/100*q1.nilai_100) nilai_90,
						ROUND(80/100*q1.nilai_100) nilai_80,
						ROUND(65/100*q1.nilai_100) nilai_65,
						ROUND(50/100*q1.nilai_100) nilai_50,
						SUM(q1.posttest_score)+SUM(IFNULL(q1.assignment_score,0)) my_point
					FROM (
							SELECT a.id_class, b.display_name nama, b.npk, d.UNIT_NAME dept,
								ROUND((40/100)*SUM(e.posttest_score)) posttest_score,
								ROUND((60/100)*SUM(e.assignment_score)) assignment_score,
								(SELECT COUNT(f.id_class) FROM schedule_class f WHERE f.gol = 12)*100 nilai_100
							FROM enroll_class a
							JOIN users b ON b.id = a.id_user
							JOIN euclid.masterdata d ON d.NPK = b.npk
							JOIN enroll_progress e ON e.enroll_id = a.id
							WHERE a.id_class IN (SELECT c.id_class FROM schedule_class c WHERE c.gol IN (1,2) )
							AND d.KJ IN ('KJ1','KJ2')
							AND e.progress_name IN ('POSTTEST','ASSIGNMENT')
							AND d.TERMINATION IS NULL
							GROUP BY a.id
						)q1
					WHERE q1.posttest_score IS NOT NULL
					GROUP BY q1.npk
				)qq
			ORDER BY qq.my_point DESC
		"
		)->result_array();
	}


	public function leaderboard_pmdp()
	{
		return $query = $this->db->query(
			"SELECT qq.*,
					ROUND(qq.my_point/qq.nilai_100*100) progress,
					CASE
						WHEN qq.my_point <= qq.nilai_50 THEN 'Bad'
						WHEN qq.my_point > qq.nilai_50 AND qq.my_point <= qq.nilai_65 THEN 'Poor'
						WHEN qq.my_point > qq.nilai_65 AND qq.my_point <= qq.nilai_80 THEN 'Good'
						WHEN qq.my_point > qq.nilai_80 AND qq.my_point <= qq.nilai_90 THEN 'Best'
						WHEN qq.my_point > qq.nilai_90 THEN 'Excellence'
					END `rank`
			 FROM (
					SELECT q1.*,
						ROUND(90/100*q1.nilai_100) nilai_90,
						ROUND(80/100*q1.nilai_100) nilai_80,
						ROUND(65/100*q1.nilai_100) nilai_65,
						ROUND(50/100*q1.nilai_100) nilai_50,
						SUM(q1.posttest_score)+SUM(IFNULL(q1.assignment_score,0)) my_point
					FROM (
						SELECT a.id_class, b.display_name nama, b.npk,
							ROUND((40/100)*SUM(e.posttest_score)) posttest_score,
							ROUND((60/100)*SUM(e.assignment_score)) assignment_score,
							(SELECT COUNT(c.id) FROM learning_class c WHERE c.dept = 991 AND c.is_publish = 'Y')*100 nilai_100
						FROM enroll_class a
						JOIN users b ON b.id = a.id_user
						JOIN enroll_progress e ON e.enroll_id = a.id
						WHERE a.id_class IN (SELECT c.id FROM learning_class c WHERE c.dept = 991 AND c.is_publish = 'Y')
						AND e.progress_name IN ('POSTTEST','ASSIGNMENT')
						AND b.dept = 991
						GROUP BY a.id
					) q1
					WHERE q1.posttest_score IS NOT NULL
					GROUP BY q1.npk
				) qq
			 ORDER BY qq.my_point DESC
			 LIMIT 10
		"
		)->result_array();
	}
	public function leaderboard_pmdp_2025()
	{
		return $query = $this->db->query(
			"SELECT qq.*,
					ROUND(qq.my_point/qq.nilai_100*100) progress,
					CASE
						WHEN qq.my_point <= qq.nilai_50 THEN 'Bad'
						WHEN qq.my_point > qq.nilai_50 AND qq.my_point <= qq.nilai_65 THEN 'Poor'
						WHEN qq.my_point > qq.nilai_65 AND qq.my_point <= qq.nilai_80 THEN 'Good'
						WHEN qq.my_point > qq.nilai_80 AND qq.my_point <= qq.nilai_90 THEN 'Best'
						WHEN qq.my_point > qq.nilai_90 THEN 'Excellence'
					END `rank`
			 FROM (
					SELECT q1.*,
						ROUND(90/100*q1.nilai_100) nilai_90,
						ROUND(80/100*q1.nilai_100) nilai_80,
						ROUND(65/100*q1.nilai_100) nilai_65,
						ROUND(50/100*q1.nilai_100) nilai_50,
						SUM(q1.posttest_score)+SUM(IFNULL(q1.assignment_score,0)) my_point
					FROM (
						SELECT a.id_class, b.display_name nama, b.npk,
							ROUND((40/100)*SUM(e.posttest_score)) posttest_score,
							ROUND((60/100)*SUM(e.assignment_score)) assignment_score,
							(SELECT COUNT(c.id) FROM learning_class c WHERE c.dept = 1007 AND c.is_publish = 'Y')*100 nilai_100
						FROM enroll_class a
						JOIN users b ON b.id = a.id_user
						JOIN enroll_progress e ON e.enroll_id = a.id
						WHERE a.id_class IN (SELECT c.id FROM learning_class c WHERE c.dept = 1007 AND c.is_publish = 'Y')
						AND e.progress_name IN ('POSTTEST','ASSIGNMENT')
						AND b.dept = 1007
						GROUP BY a.id
					) q1
					WHERE q1.posttest_score IS NOT NULL
					GROUP BY q1.npk
				) qq
			 ORDER BY qq.my_point DESC
			 LIMIT 10
		"
		)->result_array();
	}

	public function leaderboard_pmdp_me($npk)
	{
		return $query = $this->db->query(
			"SELECT qq.*,
					ROUND(qq.my_point/qq.nilai_100*100) progress,
					case
						when qq.my_point <= qq.nilai_50 then 'Bad'
						when qq.my_point > qq.nilai_50 AND qq.my_point <= qq.nilai_65 then 'Poor'
						when qq.my_point > qq.nilai_65 AND qq.my_point <= qq.nilai_80 then 'Good'
						when qq.my_point > qq.nilai_80 AND qq.my_point <= qq.nilai_90 then 'Best'
						when qq.my_point > qq.nilai_90 then 'Excellence'
					END 'rank'
				FROM (
						SELECT q1.*,
							ROUND(90/100*q1.nilai_100) nilai_90,
							ROUND(80/100*q1.nilai_100) nilai_80,
							ROUND(65/100*q1.nilai_100) nilai_65,
							ROUND(50/100*q1.nilai_100) nilai_50,
							SUM(q1.posttest_score)+SUM(IFNULL(q1.assignment_score,0)) my_point
						FROM (
								SELECT a.id_class, b.display_name nama, b.npk,
									ROUND((40/100)*SUM(e.posttest_score)) posttest_score,
									ROUND((60/100)*SUM(e.assignment_score)) assignment_score,
									(SELECT COUNT(c.id) FROM learning_class c WHERE c.dept = 991 AND c.is_publish = 'Y')*100 nilai_100
								FROM enroll_class a
								JOIN users b ON b.id = a.id_user
								JOIN enroll_progress e ON e.enroll_id = a.id
								WHERE a.id_class IN (SELECT c.id FROM learning_class c WHERE c.dept = 991 AND c.is_publish = 'Y')
								AND e.progress_name IN ('POSTTEST','ASSIGNMENT')
								AND b.dept = 991
								GROUP BY a.id
							)q1
						WHERE q1.posttest_score IS NOT NULL
						AND q1.npk = '$npk'
						GROUP BY q1.npk
					)qq
				ORDER BY qq.my_point DESC
			"
		)->row_array();
	}

	public function leaderboard_pmdp_me_2025($npk)
	{
		return $query = $this->db->query(
			"SELECT qq.*,
					ROUND(qq.my_point/qq.nilai_100*100) progress,
					case
						when qq.my_point <= qq.nilai_50 then 'Bad'
						when qq.my_point > qq.nilai_50 AND qq.my_point <= qq.nilai_65 then 'Poor'
						when qq.my_point > qq.nilai_65 AND qq.my_point <= qq.nilai_80 then 'Good'
						when qq.my_point > qq.nilai_80 AND qq.my_point <= qq.nilai_90 then 'Best'
						when qq.my_point > qq.nilai_90 then 'Excellence'
					END 'rank'
				FROM (
						SELECT q1.*,
							ROUND(90/100*q1.nilai_100) nilai_90,
							ROUND(80/100*q1.nilai_100) nilai_80,
							ROUND(65/100*q1.nilai_100) nilai_65,
							ROUND(50/100*q1.nilai_100) nilai_50,
							SUM(q1.posttest_score)+SUM(IFNULL(q1.assignment_score,0)) my_point
						FROM (
								SELECT a.id_class, b.display_name nama, b.npk,
									ROUND((40/100)*SUM(e.posttest_score)) posttest_score,
									ROUND((60/100)*SUM(e.assignment_score)) assignment_score,
									(SELECT COUNT(c.id) FROM learning_class c WHERE c.dept = 1007 AND c.is_publish = 'Y')*100 nilai_100
								FROM enroll_class a
								JOIN users b ON b.id = a.id_user
								JOIN enroll_progress e ON e.enroll_id = a.id
								WHERE a.id_class IN (SELECT c.id FROM learning_class c WHERE c.dept = 1007 AND c.is_publish = 'Y')
								AND e.progress_name IN ('POSTTEST','ASSIGNMENT')
								AND b.dept = 1007
								GROUP BY a.id
							)q1
						WHERE q1.posttest_score IS NOT NULL
						AND q1.npk = '$npk'
						GROUP BY q1.npk
					)qq
				ORDER BY qq.my_point DESC
			"
		)->row_array();
	}
	public function leaderboard_pmdp_rank()
	{
		return $query = $this->db->query(
			"SELECT qq.*,
				ROUND(qq.my_point/qq.nilai_100*100) progress,
				case
					when qq.my_point <= qq.nilai_50 then 'Bad'
					when qq.my_point > qq.nilai_50 AND qq.my_point <= qq.nilai_65 then 'Poor'
					when qq.my_point > qq.nilai_65 AND qq.my_point <= qq.nilai_80 then 'Good'
					when qq.my_point > qq.nilai_80 AND qq.my_point <= qq.nilai_90 then 'Best'
					when qq.my_point > qq.nilai_90 then 'Excellence'
				END 'rank'
			FROM (
					SELECT q1.*,
						ROUND(90/100*q1.nilai_100) nilai_90,
						ROUND(80/100*q1.nilai_100) nilai_80,
						ROUND(65/100*q1.nilai_100) nilai_65,
						ROUND(50/100*q1.nilai_100) nilai_50,
						SUM(q1.posttest_score)+SUM(IFNULL(q1.assignment_score,0)) my_point
					FROM (
							SELECT a.id_class, b.display_name nama, b.npk,
								ROUND((40/100)*SUM(e.posttest_score)) posttest_score,
								ROUND((60/100)*SUM(e.assignment_score)) assignment_score,
								(SELECT COUNT(c.id) FROM learning_class c WHERE c.dept = 991 AND c.is_publish = 'Y')*100 nilai_100
							FROM enroll_class a
							JOIN users b ON b.id = a.id_user
							JOIN enroll_progress e ON e.enroll_id = a.id
							WHERE a.id_class IN (SELECT c.id FROM learning_class c WHERE c.dept = 991 AND c.is_publish = 'Y' AND YEAR(c.creation_date) = YEAR(CURDATE()) )
							AND e.progress_name IN ('POSTTEST','ASSIGNMENT')
							AND b.dept = 991
							GROUP BY a.id
						)q1
					WHERE q1.posttest_score IS NOT NULL
					GROUP BY q1.npk
				)qq
			ORDER BY qq.my_point DESC
		"
		)->result_array();
	}

	public function leaderboard_pmdp_rank_2025()
	{
		return $query = $this->db->query(
			"SELECT qq.*,
				ROUND(qq.my_point/qq.nilai_100*100) progress,
				case
					when qq.my_point <= qq.nilai_50 then 'Bad'
					when qq.my_point > qq.nilai_50 AND qq.my_point <= qq.nilai_65 then 'Poor'
					when qq.my_point > qq.nilai_65 AND qq.my_point <= qq.nilai_80 then 'Good'
					when qq.my_point > qq.nilai_80 AND qq.my_point <= qq.nilai_90 then 'Best'
					when qq.my_point > qq.nilai_90 then 'Excellence'
				END 'rank'
			FROM (
					SELECT q1.*,
						ROUND(90/100*q1.nilai_100) nilai_90,
						ROUND(80/100*q1.nilai_100) nilai_80,
						ROUND(65/100*q1.nilai_100) nilai_65,
						ROUND(50/100*q1.nilai_100) nilai_50,
						SUM(q1.posttest_score)+SUM(IFNULL(q1.assignment_score,0)) my_point
					FROM (
							SELECT a.id_class, b.display_name nama, b.npk,
								ROUND((40/100)*SUM(e.posttest_score)) posttest_score,
								ROUND((60/100)*SUM(e.assignment_score)) assignment_score,
								(SELECT COUNT(c.id) FROM learning_class c WHERE c.dept = 1007 AND c.is_publish = 'Y')*100 nilai_100
							FROM enroll_class a
							JOIN users b ON b.id = a.id_user
							JOIN enroll_progress e ON e.enroll_id = a.id
							WHERE a.id_class IN (SELECT c.id FROM learning_class c WHERE c.dept = 1007 AND c.is_publish = 'Y' AND YEAR(c.creation_date) = YEAR(CURDATE()) )
							AND e.progress_name IN ('POSTTEST','ASSIGNMENT')
							AND b.dept = 1007
							GROUP BY a.id
						)q1
					WHERE q1.posttest_score IS NOT NULL
					GROUP BY q1.npk
				)qq
			ORDER BY qq.my_point DESC
		"
		)->result_array();
	}
	public function leaderboard_magang_rank()
	{
		return $query = $this->db->query(
			"SELECT qq.*,
				ROUND(qq.my_point/qq.nilai_100*100) progress,
				case
					when qq.my_point <= qq.nilai_50 then 'Bad'
					when qq.my_point > qq.nilai_50 AND qq.my_point <= qq.nilai_65 then 'Poor'
					when qq.my_point > qq.nilai_65 AND qq.my_point <= qq.nilai_80 then 'Good'
					when qq.my_point > qq.nilai_80 AND qq.my_point <= qq.nilai_90 then 'Best'
					when qq.my_point > qq.nilai_90 then 'Excellence'
				END 'rank'
			FROM (
					SELECT q1.*,
						ROUND(90/100*q1.nilai_100) nilai_90,
						ROUND(80/100*q1.nilai_100) nilai_80,
						ROUND(65/100*q1.nilai_100) nilai_65,
						ROUND(50/100*q1.nilai_100) nilai_50,
						SUM(q1.posttest_score)+SUM(IFNULL(q1.assignment_score,0)) my_point
					FROM (
							SELECT a.id_class, b.display_name nama, b.npk,
								ROUND((40/100)*SUM(e.posttest_score)) posttest_score,
								ROUND((60/100)*SUM(e.assignment_score)) assignment_score,
								(SELECT COUNT(c.id) FROM learning_class c WHERE c.dept = 923 AND c.is_publish = 'Y')*100 nilai_100
							FROM enroll_class a
							JOIN users b ON b.id = a.id_user
							JOIN enroll_progress e ON e.enroll_id = a.id
							WHERE a.id_class IN (SELECT c.id FROM learning_class c WHERE c.dept = 923 AND c.is_publish = 'Y' AND YEAR(c.creation_date) = YEAR(CURDATE()) )
							AND e.progress_name IN ('POSTTEST','ASSIGNMENT')
							AND b.dept = 923
							GROUP BY a.id
						)q1
					WHERE q1.posttest_score IS NOT NULL
					GROUP BY q1.npk
				)qq
			ORDER BY qq.my_point DESC
		"
		)->result_array();
	}

	public function leaderboard_intern_rank()
	{
		return $query = $this->db->query(
			"SELECT qq.*,
				ROUND(qq.my_point/qq.nilai_100*100) progress,
				case
					when qq.my_point <= qq.nilai_50 then 'Bad'
					when qq.my_point > qq.nilai_50 AND qq.my_point <= qq.nilai_65 then 'Poor'
					when qq.my_point > qq.nilai_65 AND qq.my_point <= qq.nilai_80 then 'Good'
					when qq.my_point > qq.nilai_80 AND qq.my_point <= qq.nilai_90 then 'Best'
					when qq.my_point > qq.nilai_90 then 'Excellence'
				END 'rank'
			FROM (
					SELECT q1.*,
						ROUND(90/100*q1.nilai_100) nilai_90,
						ROUND(80/100*q1.nilai_100) nilai_80,
						ROUND(65/100*q1.nilai_100) nilai_65,
						ROUND(50/100*q1.nilai_100) nilai_50,
						SUM(q1.posttest_score)+SUM(IFNULL(q1.assignment_score,0)) my_point
					FROM (
							SELECT a.id_class, b.display_name nama, b.npk,
								ROUND((40/100)*SUM(e.posttest_score)) posttest_score,
								ROUND((60/100)*SUM(e.assignment_score)) assignment_score,
								(SELECT COUNT(c.id) FROM learning_class c WHERE c.dept = 300 AND c.is_publish = 'Y')*100 nilai_100
							FROM enroll_class a
							JOIN users b ON b.id = a.id_user
							JOIN enroll_progress e ON e.enroll_id = a.id
							WHERE a.id_class IN (SELECT c.id FROM learning_class c WHERE c.dept = 300 AND c.is_publish = 'Y' AND YEAR(c.creation_date) = YEAR(CURDATE()) )
							AND e.progress_name IN ('POSTTEST','ASSIGNMENT')
							AND b.dept = 300
							GROUP BY a.id
						)q1
					WHERE q1.posttest_score IS NOT NULL
					GROUP BY q1.npk
				)qq
			ORDER BY qq.my_point DESC
		"
		)->result_array();
	}


	public function leaderboard_pclass_rank()
	{
		return $query = $this->db->query(
			"SELECT qq.*,
				ROUND(qq.my_point/qq.nilai_100*100) progress,
				case
					when qq.my_point <= qq.nilai_50 then 'Bad'
					when qq.my_point > qq.nilai_50 AND qq.my_point <= qq.nilai_65 then 'Poor'
					when qq.my_point > qq.nilai_65 AND qq.my_point <= qq.nilai_80 then 'Good'
					when qq.my_point > qq.nilai_80 AND qq.my_point <= qq.nilai_90 then 'Best'
					when qq.my_point > qq.nilai_90 then 'Excellence'
				END 'rank'
			FROM (
					SELECT q1.*,
						ROUND(90/100*q1.nilai_100) nilai_90,
						ROUND(80/100*q1.nilai_100) nilai_80,
						ROUND(65/100*q1.nilai_100) nilai_65,
						ROUND(50/100*q1.nilai_100) nilai_50,
						SUM(q1.posttest_score)+SUM(IFNULL(q1.assignment_score,0)) my_point
					FROM (
							SELECT a.id_class, b.display_name nama, b.npk,
								ROUND((40/100)*SUM(e.posttest_score)) posttest_score,
								ROUND((60/100)*SUM(e.assignment_score)) assignment_score,
								(SELECT COUNT(c.id) FROM learning_class c WHERE c.dept = 200 AND c.is_publish = 'Y')*100 nilai_100
							FROM enroll_class a
							JOIN users b ON b.id = a.id_user
							JOIN enroll_progress e ON e.enroll_id = a.id
							WHERE a.id_class IN (SELECT c.id FROM learning_class c WHERE c.dept = 200 AND c.is_publish = 'Y')
							AND e.progress_name IN ('POSTTEST','ASSIGNMENT')
							AND b.dept = 200
							GROUP BY a.id
						)q1
					WHERE q1.posttest_score IS NOT NULL
					GROUP BY q1.npk
				)qq
			ORDER BY qq.my_point DESC
		"
		)->result_array();
	}

	public function is_kelas_enroll_valid($p_enroll, $p_npk)
	{
		$q_cek = $this->db->query("
				SELECT
					COUNT(ec.id) qty
				FROM enroll_class ec,
				users u
				WHERE ec.id_user = u.id
				AND u.npk = '$p_npk'
				AND ec.id = $p_enroll
			")->row()->qty;

		return $q_cek == 0 ? false : true;
	}

	public function rating_class($class_id)
	{
		return $this->db->query("SELECT ROUND(AVG(ROUND(a.count_score,1)),1) score FROM feed_back a WHERE a.class_id = $class_id")->row();
	}

	public function get_progress_materi($p_enroll)
	{
		$data_materi = $this->db->query("
			SELECT
				*
			FROM enroll_progress ep
			WHERE ep.enroll_id = $p_enroll
			AND progress_name = 'MATERI' 
			ORDER BY id DESC
		")->result_array();


		$sum_materi = $this->db->query("
			SELECT
				COUNT(id) total_materi,
				SUM(CASE WHEN is_taken = 'Y' THEN 1 ELSE 0 END) viewed_materi
			FROM enroll_progress ep
			WHERE ep.enroll_id = $p_enroll
			AND progress_name = 'MATERI'
		")->row();

		return array(
			'data_materi'	=> $data_materi,
			'total_materi'	=> $sum_materi->total_materi,
			'viewed_materi'	=> $sum_materi->viewed_materi,
			'is_complete'	=> $sum_materi->total_materi == $sum_materi->viewed_materi ? true : false
		);
	}

	public function get_progress_posttest($p_enroll)
	{
		$data_test = $this->db->query("
			SELECT
				is_taken,
				posttest_score
			FROM enroll_progress ep
			WHERE ep.enroll_id = $p_enroll
			AND progress_name = 'POSTTEST'
		")->row();

		return array(
			'test_score'	=> $data_test->posttest_score,
			'is_complete'	=> $data_test->is_taken == 'Y' ? true : false
		);
	}

	public function get_progress_pengayaan($p_enroll)
	{
		$data_test = $this->db->query(
			"select is_taken, pengayaan_submited
			from enroll_progress ep
			where ep.enroll_id = $p_enroll
			and progress_name = 'PENGAYAAN'
			"
		)->row();

		return array(
			'pengayaan_submited'	=> $data_test->pengayaan_submited,
			'is_complete'			=> $data_test->is_taken == 'Y' ? true : false
		);
	}

	public function get_progress_assignment($p_enroll)
	{
		$data_test = $this->db->query("
			SELECT
				is_taken,
				assignment_submited,
				assignment_score,
				(CASE
					WHEN is_taken = 'N' and assignment_submited = 'N' THEN 'Upload file sesuai dengan assignment'
					WHEN is_taken = 'N' and assignment_submited = 'Y' THEN 'Menunggu penilaian Trainer'
					WHEN is_taken = 'Y' THEN 'Nilai kamu ' || assignment_score
				END)progress_msg
			FROM enroll_progress ep
			WHERE ep.enroll_id = $p_enroll
			AND progress_name = 'ASSIGNMENT'
		")->row();
		if (!empty($data_test)) {
			return array(
				'test_score'			=> $data_test->assignment_score,
				'assignment_submited'	=> $data_test->assignment_submited,
				'progress_msg'			=> $data_test->progress_msg,
				'is_complete'			=> $data_test->is_taken == 'Y' ? true : false
			);
		} else {
			return array(
				'test_score'			=> null,
				'assignment_submited'	=> 'Y',
				'progress_msg'			=> '',
				'is_complete'			=> 'Y'
			);
		}
	}

	public function get_progress_feedback($p_enroll)
	{
		$data_test = $this->db->query("
			SELECT
				is_taken
			FROM enroll_progress ep
			WHERE ep.enroll_id = $p_enroll
			AND progress_name = 'FEED_BACK'
		")->row();

		return array(
			'is_complete'	=> $data_test->is_taken == 'Y' ? true : false
		);
	}

	//-------------------------------------------------------------------------------------------- 
	public function updateprofile($data)
	{
		$npk 		= $data['npk'];
		$birthday	= $data['birthday'];
		$school		= $data['school'];
		$address	= $data['address'];
		$phone1		= $data['phone1'];
		$phone2		= $data['phone2'];

		$query 		= $this->db->query("
					UPDATE personal SET 
					birthday	= '$birthday',
					school		= '$school',
					address 	= '$address',
					phone1 		= '$phone1',
					phone2 		= '$phone2'
					WHERE npk = '$npk'");
		return true;
	}

	public function update_assess($npk, $comp, $dept, $data)
	{
		$act 		 = $data['total_act'];
		$discipline  = $data['discipline'];
		$cooperation = $data['cooperation'];
		$attitude 	 = $data['attitude'];
		$quality 	 = $data['quality'];
		$quantity 	 = $data['quantity'];
		$query 		= $this->db->query("
					UPDATE mgg_assessment SET 
					total_act	= '$act',
					discipline	= '$discipline',
					cooperation	= '$cooperation',
					attitude 	= '$attitude',
					quality 	= '$quality',
					quantity 	= '$quantity'
					WHERE npk = '$npk' AND id_dept = '$dept' AND id_comp = '$comp'");

		return true;
	}

	public function submitlogbook($data)
	{
		$npk 		= $data['npk'];
		$date		= $data['date'];
		$activity	= $data['name'];
		$exeprience	= $data['exper'];

		$query 		= $this->db->query("
					INSERT INTO activity (npk,activity,activity_date,experience)
					VALUES ('$npk','$activity','$date','$exeprience')");
		return true;
	}

	public function checkdept($data)
	{
		$npk 	= $data['npk'];
		$area 	= $data['id_area'];
		$dept 	= $data['id_dept'];

		$query 	= $this->db->query("SELECT * FROM mgg_dept WHERE npk = '$npk' AND id_area = '$area' AND id_dept = '$dept'");
		return $query;
	}

	public function logbooktoday($data)
	{
		$npk 		= $data['npk'];
		$date 		= $data['activity_date'];
		$comp 		= $data['comp'];
		$query		= $this->db->query("
					SELECT * FROM mgg_activity 
					WHERE npk = '$npk' AND activity_date = '$date' AND id_comp = '$comp'
					LIMIT 1");
		return $query;
	}
	public function getlogbook($dept, $comp)
	{
		$npk 		= $this->session->userdata('sessusr');
		$query		= $this->db->query("
					SELECT * FROM mgg_activity
					WHERE npk = '$npk' AND id_dept = '$dept' AND id_comp = '$comp'")->result_array();
		return $query;
	}
	public function getcompetence($id)
	{
		$query 		= $this->db->query("SELECT * FROM competence WHERE id_dept = '$id'")->result_array();
		return $query;
	}
	public function getcompetence2($dept, $comp)
	{
		$query 		= $this->db->query("SELECT * FROM competence WHERE id_dept = '$dept' AND id_comp = '$comp'")->row();
		return $query;
	}
	public function confrimdata($npk)
	{
		$query 		= $this->db->query("SELECT confirm FROM mgg_personal WHERE npk = '$npk'")->row();
		return $query;
	}
	public function magangbymentor($npk)
	{
		$query 		= $this->db->query("
					SELECT * FROM mgg_personal AS a
					LEFT JOIN departement AS b ON b.id_dept = a.id_dept 
					LEFT JOIN area AS c ON c.id_area = a.id_area
					WHERE npk_mentor = '$npk'")->result_array();
		return $query;
	}
	public function magangall()
	{
		$query 		= $this->db->query("
					SELECT * FROM mgg_personal AS a
					LEFT JOIN departement AS b ON b.id_dept = a.id_dept 
					LEFT JOIN users AS c ON c.npk = a.npk
					LEFT JOIN area AS d ON d.id_area = a.id_area
					ORDER BY c.created_date DESC")->result_array();
		return $query;
	}
	public function getactivity($npk_magang, $npk_mentor)
	{
		$query 		= $this->db->query("
					SELECT * FROM mgg_activity AS a
					LEFT JOIN mgg_personal AS b ON b.npk = a.npk 
					WHERE a.npk = '$npk_magang' 
					AND b.npk_mentor = '$npk_mentor'
					AND a.note IS NULL ")->result_array();
		return $query;
	}
	public function getactivity2($npk_magang)
	{
		$query 		= $this->db->query("
					SELECT * FROM mgg_activity AS a
					LEFT JOIN mgg_personal AS b ON b.npk = a.npk 
					WHERE a.npk = '$npk_magang'")->result_array();
		return $query;
	}
	public function assessmentactivity($id)
	{
		$query 		= $this->db->query("
					SELECT * FROM mgg_activity As a
					LEFT JOIN competence AS b ON b.id_comp = a.id_comp 
					LEFT JOIN mgg_personal AS c ON c.npk = a.npk
					WHERE id_act = '$id'")->row();
		return $query;
	}
	public function getassessmentactivity($npk)
	{
		$query 		= $this->db->query("
					SELECT * FROM mgg_activity As a
					LEFT JOIN competence AS b ON b.id_comp = a.id_comp 
					LEFT JOIN mgg_personal AS c ON c.npk = a.npk
					WHERE a.npk = '$npk'")->result_array();
		return $query;
	}
	public function getdeptcomp($npk)
	{
		$query 		= $this->db->query("
					SELECT * FROM mgg_dept AS a
					LEFT JOIN departement AS b ON b.id_dept = a.id_dept
					WHERE a.npk = '$npk'")->result_array();
		return $query;
	}
	public function getlistcomp($id_dept)
	{
		$query 		= $this->db->query("
					SELECT * FROM competence AS a
					WHERE a.id_dept = '$id_dept'")->result_array();
		return $query;
	}
	public function getlistdatacomp($npk)
	{
		$query 		= $this->db->query("
					SELECT * FROM mgg_activity AS a
					WHERE a.npk = '$npk'")->result_array();
		return $query;
	}
	public function getassess($npk, $id_dept)
	{
		$query 		= $this->db->query("
					SELECT * FROM mgg_assessment 
					WHERE npk = '$npk' AND id_dept = '$id_dept'")->result_array();
		return $query;
	}

	public function getdataassessment()
	{
		$query 		= $this->db->query("SELECT 
					npk,
					COUNT(total_act) AS activity,
					SUM(discipline) AS discipline,
					SUM(cooperation) AS cooperation,
					SUM(attitude) AS attitude,
					SUM(quality) AS quality,
					SUM(quantity) AS quantity
					FROM mgg_assessment GROUP BY npk")->result_array();
		return $query;
	}
	public function getdataemp($npk)
	{
		$query 		= $this->db->query("
					SELECT a.npk,a.name
					FROM mgg_personal AS a 
					-- LEFT JOIN mgg_assessment AS b ON b.npk = a.npk 
					WHERE a.npk_mentor = '$npk' ORDER BY a.npk DESC")->result_array();
		return $query;
	}
	public function getdataemp2()
	{
		$query 		= $this->db->query("
					SELECT a.npk,a.name
					FROM mgg_personal AS a
					ORDER BY a.npk DESC")->result_array();
		return $query;
	}
	public function gettotal()
	{
		$query		= $this->db->query("SELECT id_dept, COUNT(id_dept) as total FROM competence GROUP BY id_dept")->result_array();
		return $query;
	}
	public function totalact()
	{
		$query		= $this->db->query("SELECT npk, COUNT(id_act) AS total FROM mgg_activity GROUP BY npk")->result_array();
		return $query;
	}
	public function checkassess()
	{
		$query 		= $this->db->query("SELECT * FROM mgg_personal AS a 
										JOIN mgg_activity AS b ON b.npk = a.npk
										WHERE a.npk_mentor = 010190 AND comment_date IS NULL");
		return $query;
	}
	public function checkactivity()
	{
		$npk 		= $this->session->userdata('sessusr');
		$sysdate 	= date('Y-m-d');
		$query 		= $this->db->query("SELECT * FROM mgg_activity WHERE npk = '$npk' AND activity_date = '$sysdate'");
		return $query;
	}


	public function get_enroll_by_plant_dept($cname, $npk_kadept)
	{

		$query = $this->db->query("
            SELECT
                me.plant PLANT1,
                REPLACE(me.dept,'&','') PLANT,
                SUM(CASE WHEN ep.progress_name = 'PRETEST'  THEN 1 ELSE 0 END) PRETEST,
                SUM(CASE WHEN ep.progress_name = 'MATERI' AND ep.is_taken = 'Y' THEN 1 ELSE 0 END) MATERI,
                SUM(CASE WHEN ep.progress_name = 'POSTTEST' AND ep.is_taken = 'N' THEN 1 ELSE 0 END) POSTTEST,
                SUM(CASE WHEN ep.progress_name = 'POSTTEST' AND ep.is_taken = 'Y' THEN 1 ELSE 0 END) ASSIGNMNT,
                SUM(CASE WHEN ep.progress_name = 'ASSIGNMENT' AND ep.is_taken = 'Y' THEN 1 ELSE 0 END) FEEDBACK,
                SUM(CASE WHEN ep.progress_name = 'FEED_BACK' AND ep.is_taken = 'Y' THEN 1 ELSE 0 END) SELESEI
            FROM enroll_progress ep
            LEFT JOIN master_employee me ON ep.npk = me.npk
            WHERE ep.id IN (
            SELECT
                 MAX(ep1.id) id
             FROM enroll_progress ep1
             LEFT JOIN learning_class lc1 ON ep1.class_id = lc1.id
             LEFT JOIN master_employee me1 ON ep1.npk = me1.npk
             WHERE ( ep1.is_taken = 'Y'
             OR (ep1.progress_name = 'PRETEST' AND ep1.is_taken = 'N') )
            AND ep1.class_name = '$cname'
             
             GROUP BY ep1.npk, ep1.enroll_id
             )
             AND me.head_dept = '$npk_kadept'
             GROUP BY me.plant,me.dept
             HAVING me.plant IS NOT null

        ")->result_array();

		$plant          = array();
		$tidak_enroll   = array();
		$pretest        = array();
		$materi         = array();
		$posttest       = array();
		$assignment     = array();
		$feedback       = array();
		$selesei        = array();

		$prosentase_tidak_enroll    = array();
		$prosentase_pretest        = array();
		$prosentase_materi         = array();
		$prosentase_posttest       = array();
		$prosentase_assignment     = array();
		$prosentase_feedback       = array();
		$prosentase_selesei        = array();

		foreach ($query as $item) {
			array_push($plant, "'" . $item['PLANT'] . "'");
			array_push($tidak_enroll, 0);
			array_push($pretest, $item['PRETEST']);
			array_push($materi, $item['MATERI']);
			array_push($posttest, $item['POSTTEST']);
			array_push($assignment, $item['ASSIGNMNT']);
			array_push($feedback, $item['FEEDBACK']);
			array_push($selesei, $item['SELESEI']);

			$total_qty = $item['PRETEST'] + $item['MATERI'] + $item['POSTTEST'] + $item['ASSIGNMNT'] + $item['FEEDBACK'] + $item['SELESEI'];
			array_push($prosentase_tidak_enroll,    0  / $total_qty * 100);
			array_push($prosentase_pretest, round($item['PRETEST'] / $total_qty * 100, 2));
			array_push($prosentase_materi, round($item['MATERI']  / $total_qty * 100, 2));
			array_push($prosentase_posttest, round($item['POSTTEST'] / $total_qty * 100, 2));
			array_push($prosentase_assignment, round($item['ASSIGNMNT'] / $total_qty * 100, 2));
			array_push($prosentase_feedback, round($item['FEEDBACK']  / $total_qty * 100, 2));
			array_push($prosentase_selesei, round($item['SELESEI'] / $total_qty * 100, 2));
		}



		return array(
			'labels'        => $plant,
			'tidak_enroll'  => $prosentase_tidak_enroll,
			'pretest'       => $prosentase_pretest,
			'materi'        => $prosentase_materi,
			'posttest'      => $prosentase_posttest,
			'assignment'    => $prosentase_assignment,
			'feedback'      => $prosentase_feedback,
			'selesai'       => $prosentase_selesei,
		);
	}

	public function get_mp_dept_enroll_progress($p_class, $p_dept)
	{
		$query = $this->db->query("
            SELECT
                me.plant,
                me.dept,
                me.nama,
                me.npk,
                (CASE
                     WHEN ep.progress_name = 'PRETEST' AND ep.is_taken = 'N' THEN 'ENROLLED'
                     WHEN ep.progress_name = 'PRETEST' AND ep.is_taken = 'Y' THEN 'PRETEST'
                     WHEN ep.progress_name = 'MATERI' AND ep.is_taken = 'Y' THEN 'MATERI'
                     WHEN ep.progress_name = 'POSTTEST' AND ep.is_taken = 'N' THEN 'POSTTEST'
                     WHEN ep.progress_name = 'POSTTEST' AND ep.is_taken = 'Y' THEN 'ASSIGNMENT'
                     WHEN ep.progress_name = 'ASSIGNMENT' AND ep.is_taken = 'Y' THEN 'FEED_BACK'
                     WHEN ep.progress_name = 'FEED_BACK' AND ep.is_taken = 'Y' THEN 'SELESAI'
                 END) progress_name,
                ep.class_name,
                ec.enroll_time
            FROM enroll_progress ep
            LEFT JOIN master_employee me ON ep.npk = me.npk
            LEFT JOIN enroll_class ec ON ep.enroll_id = ec.id
            WHERE ep.id IN (
            SELECT
                 MAX(ep1.id) id
             FROM enroll_progress ep1
             LEFT JOIN learning_class lc1 ON ep1.class_id = lc1.id
             LEFT JOIN master_employee me1 ON ep1.npk = me1.npk
             WHERE ( ep1.is_taken = 'Y'
             OR (ep1.progress_name = 'PRETEST' AND ep1.is_taken = 'N') )
            AND ep1.class_name = '$p_class'
             
             AND REPLACE(me1.dept,'&','') LIKE '%$p_dept%'
             GROUP BY ep1.npk, ep1.enroll_id
             )
             HAVING me.plant IS NOT null
        ")->result_array();

		return $query;
	}

	public function get_list_tna($npk)
	{
		return $this->db->query("
				SELECT 
				tna.*,
				(
					CASE 
						WHEN tna.status = 0 THEN 'Waiting Div. Head Approval'
						WHEN tna.status = 2 THEN 'Waiting DIC Approval'
						WHEN tna.status = 4 THEN 'Waiting HRD Admin approval'
						WHEN tna.status = 6 THEN 'Waiting HRD Dept. Head approval'
						
						WHEN tna.status = 8 THEN 'Waiting HRD DIC approval'
						WHEN tna.status = 10 THEN 'Approved'
					END
				) step_status
				FROM tna_request tna 
				WHERE tna.request_by = '$npk' 
			")->result_array();
	}

	public function get_list_tna1($npk)
	{
		return $this->db->query("
					SELECT 
					tna.*,
					CASE 
						WHEN tna.status = 0 THEN 'Waiting Atasan 1'
						WHEN tna.status = 1 THEN 'Reject Atasan 1'
						WHEN tna.status = 2 THEN 'Waiting Atasan 2'
						WHEN tna.status = 3 THEN 'Reject Atasan 2'
						WHEN tna.status = 4 THEN 'Waiting HRD Admin'
						WHEN tna.status = 5 THEN 'Reject HRD Admin'
						WHEN tna.status = 10 THEN 'Approved'
					END step_status,
					CASE 
						WHEN tna.status = 0 THEN v1.name
						WHEN tna.status = 2 THEN v2.name
						WHEN tna.status = 4 THEN 'PEBRY ADI PRAKOSO'
						WHEN tna.status = 10 THEN 'Approved'
					END current_apv,
					me.nama AS requester_name,
					md.UNIT_NAME AS requester_dept,
					CASE
						WHEN tna.kode_request IS NULL THEN tna.npk
						ELSE GROUP_CONCAT(DISTINCT tre.npk SEPARATOR '<br>')
					END npk,
					CASE
						WHEN tna.kode_request IS NULL THEN tna.nama
						ELSE GROUP_CONCAT(DISTINCT tre.nama SEPARATOR '<br>')
					END nama,
					COUNT(tre.npk) AS counter
				FROM tna_request tna
				JOIN euclid.masterdata md ON md.NPK = tna.request_by
				JOIN v_approval va ON va.UNIT = md.UNIT
				LEFT JOIN master_employee me ON me.npk = tna.request_by
				LEFT JOIN v_added_unit v1 ON v1.UNIT = va.LVL1
				LEFT JOIN v_added_unit v2 ON v2.UNIT = va.LVL2
				LEFT JOIN tna_request_employee tre ON tre.kode_request = tna.kode_request
				WHERE tna.request_by = '$npk'
				AND tna.status != 99
				GROUP BY tna.id
				ORDER BY tna.id DESC;
			")->result_array();
	}

	public function get_list_tna1_ori($npk)
	{
		return $this->db->query("
					select 
						aa.*,
						CASE 
							WHEN aa.status = 0 THEN (SELECT CONCAT(z.name) FROM v_added_unit z WHERE z.UNIT = aa.LVL1)
							WHEN aa.status = 2 THEN (SELECT CONCAT(z.name) FROM v_added_unit z WHERE z.UNIT = aa.LVL2)
							WHEN aa.status = 4 THEN 'PEBRY ADI PRAKOSO' 
							WHEN aa.status = 10 THEN 'Approved'
						END current_apv,
						(
							select bb.nama
							from master_employee bb
							where bb.npk = aa.request_by
						) requester_name,
						(
							select bb.UNIT_NAME
							from euclid.masterdata bb
							where bb.npk = aa.request_by
						) requester_dept,
						CASE
							when aa.kode_request is null then aa.npk
							else
								(
									select REPLACE(GROUP_CONCAT(bb.npk),',','<br>')
									from tna_request_employee bb
									where bb.kode_request = aa.kode_request
								)
						end npk,
						case
							when aa.kode_request is null then aa.nama
							else
								(
									select REPLACE(GROUP_CONCAT(bb.nama),',','<br>')
									from tna_request_employee bb
									where bb.kode_request = aa.kode_request
								)
						end nama
					from(
						SELECT  
							tna.*,
							(
								CASE 
									WHEN tna.status = 0 THEN 'Waiting Atasan 1'
									WHEN tna.status = 1 THEN 'Reject Atasan 1'
									WHEN tna.status = 2 THEN 'Waiting Atasan 2'
									WHEN tna.status = 3 THEN 'Reject Atasan 2'
									WHEN tna.status = 4 THEN 'Waiting HRD Admin'
									WHEN tna.status = 5 THEN 'Reject HRD Admin'
									WHEN tna.status = 10 THEN 'Approved'
								END
							) step_status,
							(
								select count(b.npk)
								from tna_request_employee b
								where b.kode_request = tna.kode_request
							)counter,
							aa.LVL1, aa.LVL2
						FROM tna_request tna
						JOIN euclid.masterdata a ON a.NPK = tna.request_by
						JOIN v_approval aa ON aa.UNIT = a.UNIT
						WHERE tna.request_by = '$npk'
						and tna.status !=99
					) aa 
					ORDER BY aa.id DESC
			")->result_array();
	}


	public function kalender_json($param)
	{
		// $list_data = $this->get_list_tna2($param);
		$list_data = $this->db->query(" SELECT * 
								  FROM transaksi_class
								  where npk = '$param'
								  ")->result_array();
		$v_arr = array();
		foreach ($list_data as $key => $value) {
			$tmp = array(
				'title' 		=> $value['nama_training'],
				'start'		=> $value['kurikulum'],
				'end'		=> $value['jenis_training'],
				'color'		=> "#3646C9",
				'date'		=> date('Y-m-d'),
				'textColor'	=> '#fff'
			);
			array_push($v_arr, $tmp);
		}
		return json_encode($v_arr);
	}


	public function get_list_tna2($npk)
	{
		return $this->db->query("
				SELECT  
					tna.*,
					case 
						when tna.other_class != '' then tna.other_class 
						else tna.class_name 
					end tna_description,
					(
						CASE 
							WHEN tna.status = 0 THEN 'Waiting Atasan 1'
							WHEN tna.status = 1 THEN 'Reject Atasan 1'
							WHEN tna.status = 2 THEN 'Waiting Atasan 2'
							WHEN tna.status = 3 THEN 'Reject Atasan 2'
							WHEN tna.status = 4 THEN 'Waiting HRD Admin'
							WHEN tna.status = 5 THEN 'Reject HRD Admin'
							WHEN tna.status = 6 THEN 'Waiting HRD Dept. Head'
							WHEN tna.status = 7 THEN 'Reject HRD Dept. Head'
							WHEN tna.status = 8 THEN 'Waiting HRD DIC'
							WHEN tna.status = 9 THEN 'Reject HRD DIC'
							WHEN tna.status = 10 THEN 'Approved'
						END
					) step_status
				FROM tna_request tna
				JOIN euclid.masterdata a ON a.NPK = tna.request_by
				JOIN v_approval aa ON aa.UNIT = a.UNIT
				WHERE tna.request_by = '$npk'
				and tna.status >= 8 and tna.status != 99
				and year(tna.creation_date) >= 2023 and kode_request is not null 
			")->result_array();
	}



	public function get_list_tna_by_member($requester, $member)
	{
		return $this->db->query(" 
				SELECT 
				tna.*,
				(
					CASE 
						WHEN tna.status = 0 THEN 'Waiting Div. Head Approval'
						WHEN tna.status = 2 THEN 'Waiting DIC Approval'
						WHEN tna.status = 4 THEN 'Waiting HRD Admin approval'
						WHEN tna.status = 6 THEN 'Waiting HRD Dept. Head approval'
						WHEN tna.status = 8 THEN 'Waiting HRD DIC approval'
						WHEN tna.status = 10 THEN 'Approved'
					END
				) step_status
				FROM tna_request tna 
				WHERE tna.request_by = '$requester' 
					AND tna.npk = '$member'
			")->result_array();
	}

	public function get_list_tna_by_member1($requester)
	{
		return $this->db->query("
				SELECT 
				tna.*,
				case
					when tna.kode_request is not null then tna.npk
					else
					(
						select bb.npk
						from tna_request_employee bb
						where bb.kode_request = tna.kode_request
					)
				end npk,				
				case
					when tna.kode_request is not null then tna.nama
					else
					(
						select bb.nama
						from tna_request_employee bb
						where bb.kode_request = tna.kode_request
					)
				end nama,
				(
					CASE 
						WHEN tna.status = 0 THEN 'Waiting Div. Head Approval'
						WHEN tna.status = 2 THEN 'Waiting DIC Approval'
						WHEN tna.status = 4 THEN 'Waiting HRD Admin approval'
						WHEN tna.status = 6 THEN 'Waiting HRD Dept. Head approval'
						WHEN tna.status = 8 THEN 'Waiting HRD DIC approval'
						WHEN tna.status = 10 THEN 'Approved'
					END
				) step_status
				FROM tna_request tna 
				WHERE tna.request_by = '$requester' 
			")->result_array();
	}

	public function get_apv_tna_hrd_step1($npk)
	{
		return $this->db->query("
				SELECT 
				tna.*,
				(
					CASE 
						WHEN tna.status = 0 THEN 'Waiting Div. Head Approval'
						WHEN tna.status = 2 THEN 'Waiting DIC Approval'
						WHEN tna.status = 4 THEN 'Waiting HRD Admin approval'
						WHEN tna.status = 6 THEN 'Waiting HRD Dept. Head approval'
						WHEN tna.status = 8 THEN 'Waiting HRD DIC approval'
						WHEN tna.status = 10 THEN 'Approved'
					END
				) step_status
				FROM tna_request tna 
				WHERE tna.status = 4
			")->result_array();
	}


	public function get_apv_tna($npk)
	{
		return $this->db->query("
					SELECT 
						tna.*,
						(
							select bb.nama
							from master_employee bb
							where bb.npk = tna.request_by
						) requester_name,
						(
							select bb.UNIT_NAME
							from euclid.masterdata bb
							where bb.NPK = tna.request_by
						) requester_dept,
						date(tna.start_date) start_date2,
						date(tna.end_date) end_date2,
						case
							when tna.kode_request is null then tna.npk
							else
							(
								select REPLACE(GROUP_CONCAT(bb.npk),',','<br>')
								from tna_request_employee bb
								where bb.kode_request = tna.kode_request
							)
						end npk,				
						case
							when tna.kode_request is null then tna.nama
							else
							(
								select REPLACE(GROUP_CONCAT(bb.nama),',','<br>')
								from tna_request_employee bb
								where bb.kode_request = tna.kode_request
							)
						end nama,
						(
							CASE 
								WHEN tna.status = 0 THEN 'Waiting Div. Head Approval'
								WHEN tna.status = 2 THEN 'Waiting DIC Approval'
								WHEN tna.status = 4 THEN 'Waiting HRD Admin approval'
								WHEN tna.status = 6 THEN 'Waiting HRD Dept. Head approval'
								WHEN tna.status = 8 THEN 'Waiting HRD DIC approval'
								WHEN tna.status = 10 THEN 'Approved'
							END
						) step_status
					FROM tna_request tna
					JOIN euclid.masterdata a ON a.NPK = tna.request_by
					JOIN v_approval b ON b.UNIT = a.UNIT
					JOIN v_added_unit c ON c.UNIT = CASE WHEN tna.status = 0 THEN b.LVL1 WHEN tna.status = 2 THEN b.LVL2 END
					WHERE tna.status IN (0,2)
					AND c.NPK = '$npk'
					ORDER BY tna.id DESC
			")->result_array();

		// return $this->db->query("
		// 	SELECT 
		// 		tna.*,
		// 		(
		// 			select bb.nama
		// 			from master_employee bb
		// 			where bb.npk = tna.request_by
		// 		) requester_name,
		// 		(
		// 			select bb.UNIT_NAME
		// 			from euclid.masterdata bb
		// 			where bb.NPK = tna.request_by
		// 		) requester_dept,
		// 		date(tna.start_date) start_date2,
		// 		date(tna.end_date) end_date2,
		// 		case
		// 			when tna.kode_request is null then tna.npk
		// 			else
		// 			(
		// 				select REPLACE(GROUP_CONCAT(bb.npk),',','<br>')
		// 				from tna_request_employee bb
		// 				where bb.kode_request = tna.kode_request
		// 			)
		// 		end npk,				
		// 		case
		// 			when tna.kode_request is null then tna.nama
		// 			else
		// 			(
		// 				select REPLACE(GROUP_CONCAT(bb.nama),',','<br>')
		// 				from tna_request_employee bb
		// 				where bb.kode_request = tna.kode_request
		// 			)
		// 		end nama,
		// 		(
		// 			CASE 
		// 				WHEN tna.status = 0 THEN 'Waiting Div. Head Approval'
		// 				WHEN tna.status = 2 THEN 'Waiting DIC Approval'
		// 				WHEN tna.status = 4 THEN 'Waiting HRD Admin approval'
		// 				WHEN tna.status = 6 THEN 'Waiting HRD Dept. Head approval'
		// 				WHEN tna.status = 8 THEN 'Waiting HRD DIC approval'
		// 				WHEN tna.status = 10 THEN 'Approved'
		// 			END
		// 		) step_status,
		// 		emp.kdiv, emp.dic
		// 	FROM tna_request tna
		// 	LEFT JOIN master_employee emp ON emp.npk = tna.request_by
		// 	WHERE (tna.status = 0 AND emp.kdiv = '$npk') OR (tna.status = 2 AND emp.dic =  '$npk')
		// ")->result_array();
	}

	public function get_detail_tna1($key)
	{
		return $this->db->query("
						select a.*, 
							GROUP_CONCAT(b.nama) nama_karyawan,
							GROUP_CONCAT(b.npk) npk_karyawan,
							GROUP_CONCAT(IFNULL(c.dept_old,'-')) dept_old,
							case
								when b.nama is null then a.nama
								else GROUP_CONCAT(b.nama)
							end nama_karyawan,
							date_format(a.start_date,'%M %Y') tglmulai,
							d.lokasi
							-- date_format(a.end_date,'%M %Y') tglselesai
						from tna_request a 
						left join tna_request_employee b on a.kode_request = b.kode_request
						LEFT JOIN master_employee c ON b.npk = c.npk
						LEFT JOIN tna_report d ON a.kode_request = d.kode_request
						WHERE a.id = $key
					")->row();
	}

	public function get_detail_tna_report($key)
	{
		return $this->db->query("
				SELECT a.*, 
					#GROUP_CONCAT(b.nama) nama_karyawan,
					GROUP_CONCAT(b.npk) npk_karyawan,
					GROUP_CONCAT(IFNULL(c.dept_old,'-')) dept_old,
					case
						when b.nama is null then a.nama
						else GROUP_CONCAT(b.nama)
					end nama_karyawan,
					case
						when d.`file` is null then '-'
						else GROUP_CONCAT(d.`file`)
					end dokumentasi,
					case
					when b.nilai_pretest is null then '-'
					else GROUP_CONCAT(b.nilai_pretest)
				end pretest,
					case
					when b.nilai_posttest is null then '-'
					else GROUP_CONCAT(b.nilai_posttest)
				end postest,
					case
					when b.level_skill is null then '-'
					else GROUP_CONCAT(b.level_skill)
				end level_skill,
					case
					when b.keterangan is null then '-'
					else GROUP_CONCAT(b.keterangan)
				end keterangan
				FROM tna_report a 
				left join tna_report_employee b ON a.kode_transaksi = b.kode_transaksi
				LEFT JOIN master_employee c ON b.npk = c.npk
				LEFT JOIN tna_report_dokumentasi d ON d.kode_transaksi = a.kode_transaksi
				WHERE a.id = $key
			")->row();
	}

	public function get_detail_idp1($key)
	{
		return $this->db->query("
				select a.id, a.kode_request, GROUP_CONCAT(c.npk) npk, GROUP_CONCAT(c.nama) nama, 
				a.start_date, a.end_date,
				case
					when a.start_date = a.end_date 
						then date_format(a.start_date,'%M %Y')
					when year(a.start_date) = year(a.end_date) and month(a.start_date) = month(a.end_date)
						then concat(date_format(a.start_date,'%e'),concat(' - '),date_format(a.end_date,'%e %M %Y'))
					when year(a.start_date) = year(a.end_date)
						then concat(date_format(a.start_date,'%e %M'),concat(' - '),date_format(a.end_date,'%e %M %Y'))
					else 
						concat(date_format(a.start_date,'%e %M %Y'),concat(' - '),date_format(a.end_date,'%e %M %Y'))
				end period,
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
				where a.id = $key
				group by a.kode_request
			")->row();
	}

	public function get_detail_tna($key)
	{
		return $this->db->query("
				SELECT 
					tna.*, emp.kdiv, emp.dic
				FROM tna_request tna 
				LEFT JOIN master_employee emp ON emp.npk = tna.request_by
				WHERE tna.id = '$key'
			")->row();
	}


	// public function get_data_emp($key)
	// {
	// 	return $this->db->query("
	// 		SELECT * FROM master_employee where npk = '$key'
	// 	")->row();
	// }

	public function get_all_emp()
	{
		return $this->db->query("
				SELECT * FROM master_employee
			")->row();
	}

	public function get_data_class($key)
	{
		return $this->db->query("
					SELECT * FROM learning_class 
					WHERE class_category = '$key'
					AND class_name NOT LIKE '%PMDP%'
				")->result_array();
	}

	public function get_data_class_external($key)
	{
		return $this->db->query("
					SELECT * FROM tna_catalog
					WHERE class_category = '$key'
					AND class_name NOT LIKE '%PMDP%'
				")->result_array();
	}

	public function get_apv_tna_hrd($emp)
	{
		return $this->db->query("
					SELECT
						tna.*, a.NAME requester_name, a.UNIT_NAME requester_dept,
						case
							when tna.kode_request is null then tna.npk
							else
							(
								select REPLACE(GROUP_CONCAT(bb.npk),',','<br>')
								from tna_request_employee bb
								where bb.kode_request = tna.kode_request
							)
						end npk,
						case
							when tna.kode_request is null then tna.nama
							else
							(
								select REPLACE(GROUP_CONCAT(bb.nama),',','<br>')
								from tna_request_employee bb
								where bb.kode_request = tna.kode_request
							)
						end nama,
						date(tna.start_date) start_date2,
						date(tna.end_date) end_date2,
						(
							CASE
								WHEN tna.status = 0 THEN 'Waiting Atasan 1'
								WHEN tna.status = 2 THEN 'Waiting Atasan 2'
								WHEN tna.status = 4 THEN 'Waiting HRD Admin'
								WHEN tna.status = 6 THEN 'Waiting HRD Dept. Head'
								WHEN tna.status = 8 THEN 'Waiting HRD DIC'
								WHEN tna.status = 10 THEN 'Approved'
							END
						) step_status
					FROM tna_request tna
					JOIN euclid.masterdata a ON a.NPK = tna.request_by
					JOIN v_approval b ON b.UNIT = a.UNIT
					JOIN v_added_unit c ON c.UNIT = CASE WHEN tna.status = 0 THEN b.LVL1 WHEN tna.status = 2 THEN b.LVL2 END
					WHERE tna.status IN (0,2)
					AND c.NPK = '$emp'
					
					UNION ALL
					SELECT 
						tna.*,
						emp.NAME requester_name, emp.UNIT_NAME requester_dept,
						case
							when tna.kode_request is null then tna.npk
							else
							(
								select REPLACE(GROUP_CONCAT(bb.npk),',','<br>')
								from tna_request_employee bb
								where bb.kode_request = tna.kode_request
							)
						end npk,
						case
							when tna.kode_request is null then tna.nama
							else
							(
								select REPLACE(GROUP_CONCAT(bb.nama),',','<br>')
								from tna_request_employee bb
								where bb.kode_request = tna.kode_request
							)
						end nama,
						date(tna.start_date) start_date2,
						date(tna.end_date) end_date2,
						(
							CASE 
								WHEN tna.status = 0 THEN 'Waiting Atasan 1'
								WHEN tna.status = 2 THEN 'Waiting Atasan 2'
								WHEN tna.status = 4 OR tna.status = 6 OR tna.status = 8 THEN 'Waiting HRD'
								WHEN tna.status = 10 THEN 'Approved by HRD'
							END
						) step_status
					FROM tna_request tna
					JOIN euclid.masterdata emp ON emp.NPK = tna.request_by
					where tna.status = 6
				")->result_array();
	}

	public function get_apv_tna_hrd1($emp)
	{
		return $this->db->query("
					SELECT 
						tna.*, a.NAME requester_name, a.UNIT_NAME requester_dept,
						case
							when tna.kode_request is null then tna.npk
							else
							(
								select REPLACE(GROUP_CONCAT(bb.npk),',','<br>')
								from tna_request_employee bb
								where bb.kode_request = tna.kode_request
							)
						end npk,				
						case
							when tna.kode_request is null then tna.nama
							else
							(
								select REPLACE(GROUP_CONCAT(bb.nama),',','<br>')
								from tna_request_employee bb
								where bb.kode_request = tna.kode_request
							)
						end nama,
						date(tna.start_date) start_date2,
						date(tna.end_date) end_date2,
						(
							CASE 
								WHEN tna.status = 0 THEN 'Waiting Atasan 1'
								WHEN tna.status = 2 THEN 'Waiting Atasan 2'
								WHEN tna.status = 4 THEN 'Waiting HRD Admin'
								WHEN tna.status = 6 THEN 'Waiting HRD Dept. Head'
								WHEN tna.status = 8 THEN 'Waiting HRD DIC'
								WHEN tna.status = 10 THEN 'Approved'
							END
						) step_status
					FROM tna_request tna
					JOIN euclid.masterdata a ON a.NPK = tna.request_by
					JOIN v_approval b ON b.UNIT = a.UNIT
					JOIN v_added_unit c ON c.UNIT = CASE WHEN tna.status = 0 THEN b.LVL1 WHEN tna.status = 2 THEN b.LVL2 END
					WHERE tna.status IN (0,2)
					AND c.NPK = '$emp'
					
					UNION ALL
					SELECT 
						tna.*, 
						emp.NAME requester_name, emp.UNIT_NAME requester_dept,
						case
							when tna.kode_request is null then tna.npk
							else
							(
								select REPLACE(GROUP_CONCAT(bb.npk),',','<br>')
								from tna_request_employee bb
								where bb.kode_request = tna.kode_request
							)
						end npk,
						case
							when tna.kode_request is null then tna.nama
							else
							(
								select REPLACE(GROUP_CONCAT(bb.nama),',','<br>')
								from tna_request_employee bb
								where bb.kode_request = tna.kode_request
							)
						end nama,
						date(tna.start_date) start_date2,
						date(tna.end_date) end_date2,
						(
							CASE 
								WHEN tna.status = 0 THEN 'Waiting Atasan 1'
								WHEN tna.status = 2 THEN 'Waiting Atasan 2'
								WHEN tna.status = 4 OR tna.status = 6 OR tna.status = 8 THEN 'Waiting HRD'
								WHEN tna.status = 10 THEN 'Approved by HRD'
							END
						) step_status
					FROM tna_request tna
					JOIN euclid.masterdata emp ON emp.NPK = tna.request_by
					where tna.status = 8
        		")->result_array();
	}

	public function get_apv_idp($where)
	{
		return $this->db->query("
          	select a.id, a.kode_request, GROUP_CONCAT(c.npk) npk, GROUP_CONCAT(c.nama) nama, 
			a.start_date, a.end_date,
			case
				when a.start_date = a.end_date 
					then date_format(a.start_date,'%M %Y')
				when year(a.start_date) = year(a.end_date) and month(a.start_date) = month(a.end_date)
					then concat(date_format(a.start_date,'%e'),concat(' - '),date_format(a.end_date,'%e %M %Y'))
				when year(a.start_date) = year(a.end_date)
					then concat(date_format(a.start_date,'%e %M'),concat(' - '),date_format(a.end_date,'%e %M %Y'))
				else 
					concat(date_format(a.start_date,'%e %M %Y'),concat(' - '),date_format(a.end_date,'%e %M %Y'))
			end period,
			(
				select group_concat(b.name)
				from idp_request_competency b
				where b.kode_request = a.kode_request
			) competency,
			case
				when a.status = 0 then 'Waiting Div. Head'
				when a.status = 2 then 'Waiting DIC'
				when a.status = 4 then 'Waiting HRD Admin'
				when a.status = 6 then 'Waiting HRD Dept. Head'
				when a.status = 8 then 'Waiting HRD DIC'
				when a.status = 10 then 'Approved'
			end status
			from idp_request a
			join idp_request_employee c on a.kode_request = c.kode_request
			LEFT JOIN master_employee emp ON emp.npk = a.request_by
			$where
			group by a.kode_request
        ")->result_array();
	}

	public function get_approval_idp($where)
	{
		return $this->db->query("
          	select a.id, a.kode_request, GROUP_CONCAT(c.npk) npk, GROUP_CONCAT(c.nama) nama, 
			a.start_date, a.end_date,
			case
				when a.start_date = a.end_date 
					then date_format(a.start_date,'%M %Y')
				when year(a.start_date) = year(a.end_date) and month(a.start_date) = month(a.end_date)
					then concat(date_format(a.start_date,'%e'),concat(' - '),date_format(a.end_date,'%e %M %Y'))
				when year(a.start_date) = year(a.end_date)
					then concat(date_format(a.start_date,'%e %M'),concat(' - '),date_format(a.end_date,'%e %M %Y'))
				else 
					concat(date_format(a.start_date,'%e %M %Y'),concat(' - '),date_format(a.end_date,'%e %M %Y'))
			end period,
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
			LEFT JOIN master_employee emp ON emp.npk = a.request_by
			$where
			group by a.kode_request
        ")->result_array();
	}

	public function get_apv_idp_hr($npk)
	{
		return $this->db->query("
          	select a.id, a.kode_request, GROUP_CONCAT(c.npk) npk, GROUP_CONCAT(c.nama) nama, 
			a.start_date, a.end_date,
			case
				when a.start_date = a.end_date 
					then date_format(a.start_date,'%M %Y')
				when year(a.start_date) = year(a.end_date) and month(a.start_date) = month(a.end_date)
					then concat(date_format(a.start_date,'%e'),concat(' - '),date_format(a.end_date,'%e %M %Y'))
				when year(a.start_date) = year(a.end_date)
					then concat(date_format(a.start_date,'%e %M'),concat(' - '),date_format(a.end_date,'%e %M %Y'))
				else 
					concat(date_format(a.start_date,'%e %M %Y'),concat(' - '),date_format(a.end_date,'%e %M %Y'))
			end period,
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
			LEFT JOIN master_employee emp ON emp.npk = a.request_by
			where (a.status = 0 AND emp.kdiv = '$npk') 
				OR (a.status = 2 AND emp.dic = '$npk')
				OR (a.status = 8)
			group by a.kode_request
        ")->result_array();
	}

	public function header_form($code_txn)
	{
		return $this->db->query(
			"SELECT a.*, b.nama,
				(SELECT c.UNIT_NAME
				FROM euclid.masterdata c
				WHERE c.npk = b.npk) dept,
				(SELECT c.SUBAREA_NAME
				FROM euclid.masterdata c
				WHERE c.npk = b.npk) divisi,
				year(a.create_date) tahun,
				b.kdiv,
				b.dic,
				(select z.NAME from euclid.masterdata z where z.NPK = b.kdiv) kdiv_name
			FROM form_kebutuhan_training a
			JOIN master_employee b ON b.npk = a.npk
			WHERE a.code_txn = '$code_txn'
		"
		)->row_array();
	}

	public function get_detail_form($code_txn)
	{
		return $this->db->query(
			"SELECT a.*, DATE_FORMAT(STR_TO_DATE(a.agenda,'%Y-%m'), '%M %Y')bulan,
				(SELECT b.id
				FROM form_permintaan_training b
				WHERE b.id_form_detail = a.id) form_training
			FROM form_kebutuhan_training_detail a
			WHERE a.code_txn = '$code_txn'"
		)->result_array();
	}


	public function data_detail_form($id)
	{
		return $this->db->query(
			"SELECT 
				f.jenis_training, 
				a.agenda,
				(
					SELECT GROUP_CONCAT('- ', ms.NAME,' (', ms.NPK ,') ' SEPARATOR '<br>')
					FROM form_kebutuhan_training_users d
					JOIN euclid.masterdata ms ON ms.NPK = d.npk
					WHERE d.id_form = a.id
					ORDER BY d.no ASC
				) peserta,
				(
					SELECT z.UNIT_NAME
					FROM euclid.masterdata z
					WHERE z.NPK = f.npk
				) unit_name,
				b.jenis_pelatihan,
				b.latar_belakang,
				b.tujuan,
				b.materi, 
				b.tempat, 
				b.penyelenggara,
				b.instruktur,
				b.biaya,
				(
					select g.NAME
					from euclid.masterdata g
					where g.NPK = f.npk
				) user,
				case 
					when b.status > 1 then CONCAT((SELECT cc.NAME FROM master_employee dd JOIN euclid.masterdata cc ON cc.NPK = dd.kdiv WHERE dd.npk = f.npk),' - Ka.Div')
				END kdiv_user,
				case 
					when b.status >= 4 then CONCAT((SELECT cc.NAME FROM master_employee dd JOIN euclid.masterdata cc ON cc.NPK = dd.dic WHERE dd.npk = f.npk),' - DIC')
				END dic_user,
				case
					when b.status >= 8 then CONCAT((SELECT z.NAME FROM euclid.masterdata z WHERE z.NPK = '100340'),' - Ka.Dept HRD')
				END dept_hrd,
				case
					when b.status >= 10 then CONCAT((SELECT z.NAME FROM euclid.masterdata z WHERE z.NPK = '090002'),' - Ka.Div HRD')
				END dic_hrd
			FROM form_kebutuhan_training_detail a
			JOIN form_permintaan_training b ON b.id_form_detail = a.id
			JOIN form_kebutuhan_training f ON f.code_txn = a.code_txn
			WHERE a.id = $id
		"
		)->row_array();
	}


	public function list_approval_form()
	{
		$npk = $this->session->userdata['sess_userdata_pakopintar']['npk'];
		return $this->db->query(
			"SELECT *
			FROM (
					SELECT c.id, b.jenis_training, c.judul_training, c.agenda, 
					(SELECT COUNT(d.npk) 
					FROM form_kebutuhan_training_users d
					WHERE d.id_form = c.id) peserta,
					DATE(a.create_date) tgl_pembuatan,
					a.status,
					case
						when a.status = 1 then 'Waiting DIV' -- user
						when a.status = 2 then 'Approve DIV / Waiting DIC'
						when a.status = 3 then 'Reject DIV'
						when a.status = 4 then 'Approve DIV' -- waiting hrd admin
						when a.status = 5 then 'Approve DIC'
						when a.status = 6 then 'Reject DIC'
						when a.status = 7 then 'Approve HRD'
						when a.status = 8 then 'Reject HRD'
						when a.status = 9 then 'Approve Dept HRD'
						when a.status = 10 then 'Reject Dept HRD'
						when a.status = 11 then 'Approve' -- clear
						when a.status = 12 then 'Reject DIC HRD'
						-- when a.status = 13 then 'Approve'
					END status_desc,
					a.id id_form,
					case 
						when a.status = 1 then (SELECT g.kdiv FROM pakopintar_prod.master_employee g WHERE g.npk = b.npk)
						when a.status = 2 then (SELECT g.dic FROM pakopintar_prod.master_employee g WHERE g.npk = b.npk)
						when a.status = 7 then '100340'
						when a.status = 9 then '090002'
					END curent_apv
				FROM form_permintaan_training a
				JOIN form_kebutuhan_training b ON b.code_txn = a.code_txn
				JOIN form_kebutuhan_training_detail c ON c.id = a.id_form_detail
				-- WHERE a.`status` IN (1,2)
			)q1 
		WHERE q1.curent_apv = '$npk'
        "
		)->result_array();
	}

	public function get_pako_library($npk)
	{
		return $this->db->query(
			"SELECT a.*
					FROM pako_library a
					JOIN mapping_user_library b ON b.id_materi = a.id
					WHERE b.npk = '$npk'
				"
		)->result_array();
	}

	public function detail_materi_library($id_materi)
	{
		return $this->db->query("SELECT * FROM pako_library a WHERE a.id = $id_materi")->row();
	}

	public function check_employee_pakoclass($npk)
	{
		return $this->db->query("SELECT * FROM employee_pakoclass a WHERE a.npk = '$npk'");
	}


	public function list_discus_class($class_id)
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
					WHERE a.id_class = $class_id
					ORDER BY a.create_date DESC
				")->result_array();
	}

	public function header_discus($id)
	{
		return $this->db->query("SELECT * FROM discusion_forum a WHERE a.id = $id")->row_array();
	}

	public function check_propertise_class($class_id, $user_id)
	{
		return $this->db->query("SELECT a.*, CURDATE() date_now FROM schedule_class a WHERE a.id_class = $class_id AND a.user_id = $user_id")->row_array();
	}

	public function detail_mail_($id_notif)
	{
		$cek = $this->db->query("SELECT * FROM email_notification a WHERE a.id = $id_notif")->row();

		if ($cek->mail_type == 'FPT') { // Form Permintaan Training
			return $this->db->query("
						SELECT a.*, d.name, e.mail
						FROM email_notification a
						JOIN euclid.masterdata b ON b.NPK = a.npk
						LEFT JOIN v_approval c ON c.UNIT = b.UNIT
						LEFT JOIN v_added_unit d ON d.UNIT = CASE WHEN a.`status` = '0' THEN c.LVL1 WHEN a.`status` = '2' THEN c.LVL2 END
						LEFT JOIN pakopintar_prod.master_mail e ON e.npk = d.NPK
						WHERE a.id = $id_notif
					")->result_array();
		} elseif ($cek->mail_type == 'APC') { // Approval Kelas

		} elseif ($cek->mail_type == 'LAT') { // Laporan Aktivitas Training

		} elseif ($cek->mail_type == 'AR') { // Assessment Request
			return $this->db->query("
						SELECT a.*, d.name, e.mail
						FROM email_notification a
						JOIN euclid.masterdata b ON b.NPK = a.npk
						LEFT JOIN v_approval c ON c.UNIT = b.UNIT
						LEFT JOIN v_added_unit d ON d.UNIT = CASE WHEN a.`status` = '0' THEN c.LVL1 WHEN a.`status` = '2' THEN c.LVL2 WHEN a.`status` = '4' THEN c.LVL3 END
						LEFT JOIN pakopintar_prod.master_mail e ON e.npk = d.NPK
						WHERE a.id = $id_notif
					")->result_array();
		}
	}

	public function list_request_assessment($npk)
	{
		return $this->db->query("
				SELECT a.code_txn, b.NPK, b.NAME, b.UNIT_NAME, DATE(a.create_date) create_date,
					GROUP_CONCAT('- ',a.name SEPARATOR '<br>') employee,
					CASE
						WHEN a.status_txn IS NULL THEN 'Checking HRD'
						WHEN a.status_txn = 0 THEN 'Waiting Atasan 1'
						WHEN a.status_txn = 2 THEN 'Waiting Atasan 2'
						WHEN a.status_txn = 4 THEN 'Waiting Atasan 3'
						WHEN a.status_txn = 6 THEN 'Waiting Ka.Dept HRD'
						WHEN a.status_txn = 8 THEN 'Waiting Ka.Div HRD'
						WHEN a.status_txn = 10 THEN 'Waiting HRD DIC'
						WHEN a.status_txn = 12 THEN 'Approve'
						ELSE 'Reject'
					END desc_status,
					(
						SELECT GROUP_CONCAT(aa.name)
						FROM v_added_unit aa
						WHERE aa.UNIT = CASE WHEN a.status_txn = 0 THEN c.LVL1 WHEN a.status_txn = 2 THEN c.LVL2 WHEN a.status_txn = '4' THEN c.LVL3 END
					) apv
				FROM assessment_request a
				JOIN euclid.masterdata b ON b.NPK = a.create_by
				JOIN v_approval c ON c.UNIT = b.UNIT
				-- LEFT JOIN v_added_unit d ON d.UNIT = CASE WHEN a.status_txn = 0 THEN c.LVL1 WHEN a.status_txn = 2 THEN c.LVL2 WHEN a.status_txn = '4' THEN c.LVL3 END
				WHERE a.create_by = '$npk'
				GROUP BY a.code_txn
				ORDER BY a.id DESC
			")->result_array();
	}

	public function list_manage_assessment($unit)
	{
		if ($unit == 'STMO') {
			return $this->db->query("
						SELECT a.code_txn, b.NPK, b.NAME, b.UNIT_NAME, DATE(a.create_date) create_date, a.status_txn,
							GROUP_CONCAT('- ',a.name SEPARATOR '<br>') employee,
							CASE
								WHEN a.status_txn IS NULL THEN 'Checking HRD'
								WHEN a.status_txn = 0 THEN 'Waiting Atasan 1'
								WHEN a.status_txn = 2 THEN 'Waiting Atasan 2'
								WHEN a.status_txn = 4 THEN 'Waiting Atasan 3'
								WHEN a.status_txn = 6 THEN 'Waiting Ka.Dept HRD'
								WHEN a.status_txn = 8 THEN 'Waiting Ka.Div HRD'
								WHEN a.status_txn = 10 THEN 'Waiting HRD DIC'
								WHEN a.status_txn = 12 THEN 'Approve'
								ELSE 'Reject'
							END desc_status,
							(
								SELECT GROUP_CONCAT(aa.name)
								FROM v_added_unit aa
								WHERE aa.UNIT = CASE WHEN a.status_txn = 0 THEN c.LVL1 WHEN a.status_txn = 2 THEN c.LVL2 WHEN a.status_txn = '4' THEN c.LVL3 END
							) apv
						FROM assessment_request a
						JOIN euclid.masterdata b ON b.NPK = a.create_by
						JOIN v_approval c ON c.UNIT = b.UNIT
						WHERE a.status_txn IS NULL OR (a.flag IS NULL AND a.status_txn = '12')
						GROUP BY a.code_txn
					")->result_array();
		} elseif ($unit == 'UTMO') {
			return $this->db->query("
						SELECT a.code_txn, b.NPK, b.NAME, b.UNIT_NAME, DATE(a.create_date) create_date, a.status_txn,
							GROUP_CONCAT('- ',a.name SEPARATOR '<br>') employee,
							CASE
								WHEN a.status_txn IS NULL THEN 'Checking HRD'
								WHEN a.status_txn = 0 THEN 'Waiting Atasan 1'
								WHEN a.status_txn = 2 THEN 'Waiting Atasan 2'
								WHEN a.status_txn = 4 THEN 'Waiting Atasan 3'
								WHEN a.status_txn = 6 THEN 'Waiting Ka.Dept HRD'
								WHEN a.status_txn = 8 THEN 'Waiting Ka.Div HRD'
								WHEN a.status_txn = 10 THEN 'Waiting HRD DIC'
								WHEN a.status_txn = 12 THEN 'Approve'
								ELSE 'Reject'
							END desc_status,
							(
								SELECT GROUP_CONCAT(aa.name)
								FROM v_added_unit aa
								WHERE aa.UNIT = CASE WHEN a.status_txn = 0 THEN c.LVL1 WHEN a.status_txn = 2 THEN c.LVL2 WHEN a.status_txn = '4' THEN c.LVL3 END
							) apv
						FROM assessment_request a
						JOIN euclid.masterdata b ON b.NPK = a.create_by
						JOIN v_approval c ON c.UNIT = b.UNIT
						WHERE a.status_txn = '12'
						AND (a.nilai IS NULL OR a.nilai = '')
						AND ifnull(a.status_hrd,a.status_user) <> 'N'
						GROUP BY a.code_txn
					")->result_array();
		}
	}

	public function list_monitoring_ass()
	{
		return $this->db->query("
					SELECT a.code_txn, b.NPK, b.NAME, b.UNIT_NAME, DATE(a.create_date) create_date, a.status_txn,
						GROUP_CONCAT('- ',a.name SEPARATOR '<br>') employee,
						CASE
							WHEN a.status_txn IS NULL THEN 'Checking HRD'
							WHEN a.status_txn = 0 THEN 'Waiting Atasan 1'
							WHEN a.status_txn = 2 THEN 'Waiting Atasan 2'
							WHEN a.status_txn = 4 THEN 'Waiting Atasan 3'
							WHEN a.status_txn = 6 THEN 'Waiting Ka.Dept HRD'
							WHEN a.status_txn = 8 THEN 'Waiting Ka.Div HRD'
							WHEN a.status_txn = 10 THEN 'Waiting HRD DIC'
							WHEN a.status_txn = 12 THEN 'Approve'
							ELSE 'Reject'
						END desc_status,
						(
							SELECT GROUP_CONCAT(aa.name)
							FROM v_added_unit aa
							WHERE aa.UNIT = CASE 
													WHEN a.status_txn = 0 THEN c.LVL1 
													WHEN a.status_txn = 2 THEN c.LVL2 
													WHEN a.status_txn = '4' THEN c.LVL3
													WHEN a.status_txn = '6' THEN 'THRO'
													WHEN a.status_txn = '8' THEN 'VHRO'
													WHEN a.status_txn = '10' THEN 'DIC4'
												END
						) apv
					FROM assessment_request a
					JOIN euclid.masterdata b ON b.NPK = a.create_by
					JOIN v_approval c ON c.UNIT = b.UNIT
					GROUP BY a.code_txn
					ORDER BY a.id DESC
				")->result_array();
	}

	public function list_user_assess_req($npk, $unit)
	{
		if ($unit == 'STMO' || $unit == 'THRO') {
			return $this->db->query("
					SELECT a.*
					FROM euclid.masterdata a
					LEFT JOIN assessment_request b ON b.npk = a.NPK
					WHERE a.TERMINATION IS NULL
					AND a.KJ NOT IN ('KJ6','KJ7')
					AND (b.end_date IS NULL OR DATE_ADD(b.end_date, INTERVAL 3 YEAR) < NOW())
					GROUP BY a.NPK
					ORDER BY a.NAME
				")->result_array();
		} else {
			return $this->db->query("
					SELECT c.*
					FROM euclid.masterdata a
					LEFT JOIN v_approval b ON b.LVL1 = a.UNIT OR b.LVL2 = a.UNIT OR b.LVL3 = a.UNIT
					LEFT JOIN euclid.masterdata c ON c.UNIT = b.UNIT
					LEFT JOIN assessment_request d ON d.npk = c.NPK
					WHERE a.NPK = '$npk'
					AND c.TERMINATION IS NULL
					AND 
						CASE
							WHEN a.KJ = 'KJ4' THEN c.KJ IN ('KJ1','KJ2')
							WHEN a.KJ = 'KJ5' THEN c.KJ IN ('KJ1','KJ2','KJ3')
							WHEN a.KJ = 'KJ6' THEN c.KJ IN ('KJ3','KJ4')
							WHEN a.KJ = 'KJ7' THEN c.KJ = 'KJ5'
						END
					AND (d.end_date IS NULL OR DATE_ADD(d.end_date, INTERVAL 3 YEAR) < NOW())
					GROUP BY c.NPK
					ORDER BY c.NAME
				")->result_array();
		}
	}

	public function detail_manage_assessment($code_txn)
	{
		return $this->db->query("
				SELECT a.*, b.NAME requester, b.UNIT_NAME, YEAR(a.create_date) period,
					IFNULL(a.status_user, a.status_hrd) curr_status,
					IFNULL(a.desc_user, a.desc_hrd) curr_desc,
					CASE
						WHEN a.status_hrd = 'N' AND a.status_user IS NULL THEN '(Reject HRD)'
						WHEN a.status_hrd IS NULL AND a.status_user = 'N' THEN '(Reject User)'
					END curr_status_type
				FROM assessment_request a
				JOIN euclid.masterdata b ON b.NPK = a.create_by
				WHERE MD5(a.code_txn) = '$code_txn'
			")->result_array();
	}

	public function list_grade_employee()
	{
		return $this->db->query("SELECT a.GRADE FROM euclid.masterdata a WHERE a.TERMINATION IS NULL GROUP BY a.GRADE ORDER BY a.GRADE")->result_array();
	}

	public function list_apv_assessment($npk)
	{
		return $this->db->query("
				SELECT q1.*,
					CASE
						WHEN q1.status_txn = 0 THEN CASE WHEN bb.KJ = 'KJ7' THEN '6' ELSE '2' END
						WHEN q1.status_txn = 2 THEN CASE WHEN bb.KJ = 'KJ7' THEN '6' ELSE '4' END
						WHEN q1.status_txn = 4 THEN '6'
						WHEN q1.status_txn = 6 THEN CASE WHEN bb.KJ = 'KJ7' THEN '12' ELSE '8' END
						WHEN q1.status_txn = 8 THEN CASE WHEN bb.KJ = 'KJ7' THEN '12' ELSE '10' END
						WHEN q1.status_txn = 10 THEN '12'
					END next_apv
				FROM (
						SELECT a.code_txn, b.NPK, b.NAME, b.UNIT_NAME, DATE(a.create_date) create_date, a.status_txn,
							GROUP_CONCAT('- ',a.name SEPARATOR '<br>') employee,
							CASE
								WHEN a.status_txn IS NULL THEN 'Checking HRD'
								WHEN a.status_txn = 0 THEN 'Waiting Atasan 1'
								WHEN a.status_txn = 2 THEN 'Waiting Atasan 2'
								WHEN a.status_txn = 4 THEN 'Waiting Atasan 3'
								WHEN a.status_txn = 6 THEN 'Waiting Ka.Dept HRD'
								WHEN a.status_txn = 8 THEN 'Waiting Ka.Div HRD'
								WHEN a.status_txn = 10 THEN 'Waiting HRD DIC'
								WHEN a.status_txn = 12 THEN 'Approve'
								ELSE 'Reject'
							END desc_status,
							CASE 
								WHEN a.status_txn = '0' THEN c.LVL1 
								WHEN a.status_txn = '2' THEN c.LVL2 
								WHEN a.status_txn = '4' THEN c.LVL3
								WHEN a.status_txn = '6' THEN 'THRO'
								WHEN a.status_txn = '8' THEN 'VHRO'
								WHEN a.status_txn = '10' THEN 'DIC4'
							END apv
						FROM assessment_request a
						JOIN euclid.masterdata b ON b.NPK = a.create_by
						JOIN v_approval c ON c.UNIT = b.UNIT
						GROUP BY a.code_txn
						ORDER BY a.id DESC
					)q1
				LEFT JOIN v_added_unit aa ON aa.UNIT = q1.apv
				JOIN euclid.masterdata bb ON bb.NPK = '$npk'
				WHERE aa.NPK = '$npk'
			")->result_array();
	}

	public function detail_apv_assessment($code_txn, $npk)
	{
		return $this->db->query("
				SELECT a.*, b.NAME requester, b.UNIT_NAME, YEAR(a.create_date) period, b.KJ,
					CASE 
						WHEN b.KJ = 'KJ4' THEN 'Ka.Dept'
						WHEN b.KJ = 'KJ5' THEN 'Ka.Div'
						ELSE 'DIC'
					END atasan1,
					CASE 
						WHEN b.KJ = 'KJ4' THEN 'Ka.Div'
						WHEN b.KJ = 'KJ5' THEN 'DIC'
					END atasan2,
					CASE 
						WHEN b.KJ = 'KJ4' THEN 'DIC'
					END atasan3,
					CASE
						WHEN a.status_txn = 0 THEN CASE WHEN c.KJ = 'KJ7' THEN '6' ELSE '2' END
						WHEN a.status_txn = 2 THEN CASE WHEN c.KJ = 'KJ7' THEN '6' ELSE '4' END
						WHEN a.status_txn = 4 THEN '6'
						WHEN a.status_txn = 6 THEN CASE WHEN c.KJ = 'KJ7' THEN '12' ELSE '8' END
						WHEN a.status_txn = 8 THEN CASE WHEN c.KJ = 'KJ7' THEN '12' ELSE '10' END
						WHEN a.status_txn = 10 THEN '12'
					END next_apv,
					IFNULL(a.status_user, a.status_hrd) curr_status,
					IFNULL(a.desc_user, a.desc_hrd) curr_desc,
					CASE
						WHEN a.status_hrd = 'N' AND a.status_user IS NULL THEN '(Reject HRD)'
						WHEN a.status_hrd IS NULL AND a.status_user = 'N' THEN '(Reject User)'
					END curr_status_type
				FROM assessment_request a
				JOIN euclid.masterdata b ON b.NPK = a.create_by
				JOIN euclid.masterdata c ON c.NPK = '$npk'
				WHERE MD5(a.code_txn) = '$code_txn'
			")->result_array();
	}

	public function get_listTraining($current_grade)
	{
		return $this->db->query("SELECT xx.kurikulum, xx.sub_training, xx.nama_training, xx.sub_gol
							FROM setup_class xx
							WHERE xx.sub_gol = '$current_grade'
							")->result_array();
	}

	public function get_listSmt($current_grade, $npk)
	{
		return $this->db->query("SELECT 
					sc.kurikulum, sc.jenis_training, sc.sub_training, sc.nama_training, sc.sub_gol,
					pc.semester, pc.is_hold, pc.enroll_id, pc.id_publish,
					xx.start_date, xx.end_date, xx.status,
						(
        SELECT ht.DATE_TIME_PENGAYAAN 
        FROM history_training ht 
        WHERE ht.NPK = '$npk' 
        ORDER BY ht.DATE_TIME_PENGAYAAN DESC 
        LIMIT 1
    ) AS dojo_old
					FROM setup_class sc
					JOIN publish_class AS pc ON sc.id_trainings = pc.setup_id
					LEFT JOIN transaksi_class AS xx ON pc.id_publish = xx.setup_id AND xx.npk = $npk
					WHERE sc.sub_gol = '$current_grade' 
					-- AND (pc.status IS NULL OR pc.status = 1)
					")->result_array();
	}

	public function get_list_package()
	{
		$dept_id = $this->sess['dept_id'];
		return $this->db->query("
			select * from learning_package_hd where dept = $dept_id	
		")->result_array();
	}
	public function get_list_package_class()
	{
		$user_id = $this->sess['id'];
		return $this->db->query("
			select
				d.id as enroll_id,
				b.package_id,
				b.class_id ,
				c.class_name,
				f.progress_name ,
				f.class_materi_name ,
				f.class_materi_id,
				coalesce(f.is_taken,'N') as is_taken
			from
				learning_package_detail b,
				learning_class c,
				enroll_class d 
				left join enroll_progress f on d.id = f.enroll_id
			where
				b.class_id = c.id
				and d.id_class = c.id
				and d.id_user = $user_id
		")->result_array();
	}

	public function get_class_name_by_enroll($enroll_id)
	{
		return $this->db->query("
			select
				b.class_name,
				sum(case when c.is_taken = 'Y' then 0 else 1 end) as is_finished
			from
							enroll_class a,
							learning_class b,
							enroll_progress c
			where
							a.id_class = b.id
				and a.id = c.enroll_id
				and a.id_class = c.class_id
				and b.id = c.class_id
				and a.id_class = $enroll_id
		")->row_array();
	}

	public function get_progress_package($package_id)
	{
		return $this->db->query("
			select distinct package_id from assignment where package_id = $package_id
		")->result_array();
	}

	public function get_asg_package($package_id)
	{
		return $this->db->query(
			"SELECT a.*,
					(
						SELECT b.file_name
						FROM assignment_files b 
						WHERE b.enroll_id = a.id
						and b.is_package = 'Y'
						LIMIT 1
					) src_files,
					(
						SELECT b.client_name
						FROM assignment_files b 
						WHERE b.enroll_id = a.id
						and b.is_package = 'Y'
						LIMIT 1
					) name_files,
					(
						SELECT c.feedback
						FROM assignment_score c 
						WHERE c.class_id = a.id
						and c.is_package = 'Y'
						LIMIT 1
					) feedback,
					(
						SELECT c.final_score 
						FROM assignment_score c 
						WHERE c.class_id = a.id
						and c.is_package = 'Y'
						LIMIT 1
					) assignment_score
				FROM learning_package_hd a
				WHERE a.id = $package_id
				GROUP BY a.id
			"
		)->row_array();
	}

	public function get_upload_asg($package_id)
	{
		return $this->db->query("
				select * from assignment_files where is_package = 'Y' and enroll_id = $package_id
			")->row_array();
	}

	public function getWorkPassport($npk)
	{
		$this->db->select('
        me.NPK, 
        me.GRADE, 
        u.display_name, 
        r.roles, 
        d.nama_dept
    ');
		$this->db->from('master_employee me');
		$this->db->join('users u', 'me.NPK = u.npk', 'inner');
		$this->db->join('user_roles r', 'u.id = r.id', 'inner');  // sesuaikan kolom id ini jika beda
		$this->db->join('master_dept d', 'me.id_dept= d.id', 'inner');
		$this->db->where('me.NPK', $npk);

		$query = $this->db->get();
		return $query->result_array();
	}

	public function get_all_pdfs_user()
	{
		$this->db->where('visibility', 'public');
		$this->db->order_by('created_at', 'ASC'); // lama ke baru
		return $this->db->get('pdf_files')->result();
		return $this->db->order_by('created_at', 'DESC')->get('pdf_files')->result();
	}

	// Ambil PDF berdasarkan ID
	public function get_pdf_by_id($id)
	{
		return $this->db->get_where('pdf_files', ['id' => $id])->row();

		foreach ($pdf_files as $pdf) {
			$pdf->comments = $this->db
				->select('c.id, c.post_id, c.user_id, c.isi_komentar, c.tanggal_komentar, c.likes, u.username, u.foto')
				->from('comments c')
				->join('users u', 'c.user_id = u.id', 'left')
				->where('c.post_id', $pdf->id)
				->order_by('c.tanggal_komentar', 'ASC')
				->get()
				->result();
		}
	}

	// Update jumlah views
	public function update_views($id)
	{
		$this->db->set('views_count', 'views_count+1', FALSE);
		$this->db->where('id', $id);
		$this->db->update('pdf_files');
	}

	public function get_comments_by_pdf($pdf_id)
	{
		$this->db->select('c.*, u.username, u.display_name, u.foto');
		$this->db->from('pdf_comments c');
		$this->db->join('users u', 'u.id = c.user_id', 'left');
		$this->db->where('c.pdf_id', $pdf_id);
		$this->db->order_by('c.created_at', 'ASC');
		$comments = $this->db->get()->result();

		// pisahkan komentar utama dan balasan
		$result = [];
		foreach ($comments as $c) {
			if ($c->parent_id == null) {
				$c->replies = [];
				$result[$c->id] = $c;
			}
		}

		foreach ($comments as $r) {
			if ($r->parent_id != null && isset($result[$r->parent_id])) {
				$result[$r->parent_id]->replies[] = $r;
			}
		}

		return $result;
	}

	public function insert_comment($data)
	{
		$this->db->insert('pdf_comments', $data);
		return $this->db->insert_id();
	}

	public function get_replies($parent_id)
	{
		$this->db->select('c.*, u.display_name, u.foto');
		$this->db->from('comments c');
		$this->db->join('users u', 'c.id_user = u.id', 'left');
		$this->db->where('c.parent_id', $parent_id);
		$this->db->order_by('c.tanggal_komentar', 'ASC');
		return $this->db->get()->result();
	}

	// Tambah komentar utama
	public function add_comment($pdf_id, $user_id, $isi_komentar)
	{
		$data = [
			'post_id' => $pdf_id,
			'id_user' => $user_id,
			'isi_komentar' => $isi_komentar,
			'parent_id' => null,
			'tanggal_komentar' => date('Y-m-d H:i:s')
		];
		$this->db->insert('comments', $data);
		return $this->db->insert_id();
	}

	// Tambah reply
	public function add_reply($pdf_id, $parent_id, $user_id, $isi_komentar)
	{
		$data = [
			'post_id' => $pdf_id,
			'id_user' => $user_id,
			'isi_komentar' => $isi_komentar,
			'parent_id' => $parent_id,
			'tanggal_komentar' => date('Y-m-d H:i:s')
		];
		$this->db->insert('comments', $data);
		return $this->db->insert_id();
	}

	// Toggle like komentar
	public function toggle_like($comment_id)
	{
		$this->db->set('likes', 'likes+1', FALSE);
		$this->db->where('id', $comment_id);
		$this->db->update('comments');

		return $this->db->get_where('comments', ['id' => $comment_id])->row()->likes;
	}

	public function search_pdfs($keyword)
	{
		$keyword = trim($keyword);
		$this->db->like('judul', $keyword);
		$this->db->or_like('tags', $keyword); // LIKE ini sudah mencakup tag yang ada
		$this->db->order_by('created_at', 'DESC');
		return $this->db->get('pdf_files')->result();
	}

	public function get_all_glosa()
	{
		$this->db->order_by('id_glosa', 'DESC');
		$query = $this->db->get('glosa');
		return $query->result(); // kembalikan array objek
	}

	// Optional: fungsi search glosarium (kalau nanti ingin search di app)
	public function search_glosarium($keyword)
	{
		$this->db->like('nama_glosarium', $keyword);
		$this->db->or_like('kata_kunci', $keyword);
		$this->db->order_by('id_glosa', 'DESC');
		$query = $this->db->get('glosa');
		return $query->result();
	}

	// Ambil daftar departemen
	public function get_departments()
	{
		return $this->db->get('master_dept')->result();
	}
}
