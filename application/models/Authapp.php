<?php
class Authapp extends CI_Model
{
	public function check_source_role($param)
	{
		$result = $this->db->query("SELECT a.is_access FROM users a WHERE a.username = '$param'")->row();
		return $result;
	}

	public function auth_login_external($username, $password)
	{
		return $query = $this->db->query(
			"SELECT
				u.id,
				u.username,
				u.display_name,
				u.role role_id,
				u.role_type roles_type,
				u.npk,
				u.div div_id,
				u.dept dept_id,
				u.org_id,
				me.no_tlp phone_number,
				u.avatar,
				u.is_access,
				me.email email,
				me.dept dept_name,
				o.org_name,
				ur.id roles_id,
				ur.roles roles_name,
				u.allow_preform,
				me2.npk npk_kadept,
				me2.nama nama_kadept,
				me2.email email_kadept,
				me2.no_tlp no_tlp_kadept,
				u.trainer_npk,
				u.is_trainer,
				z.grade,
				z.KJ,
				z.POSITION_NAME,
				'' UNIT
			FROM users u
			LEFT JOIN master_dept d ON u.dept = d.id
			LEFT JOIN org o ON u.org_id = o.id
			LEFT JOIN user_roles ur ON u.role = ur.id 
			LEFT JOIN master_employee me ON u.npk = me.npk
			LEFT JOIN master_employee me2 ON me.head_dept = me2.npk
			LEFT JOIN euclid.masterdata z ON z.NPK = u.npk
			WHERE u.username='$username' 
			AND u.password='$password'
		"
		);
	}

	//cek nip dan password dosen
	function auth_login($username, $password)
	{
		$query = $this->db->query("
			SELECT
				u.id,
				u.username,
				u.display_name,
				u.role role_id,
				u.role_type roles_type,
				u.npk,
				u.div div_id,
				u.dept dept_id,
				u.org_id,
				u.is_access,
				me.no_tlp phone_number,
				u.avatar,
				me.email email,
				aa.POSITION_NAME dept_name,
				o.org_name,
				ur.id roles_id,
				aa.POSITION_NAME roles_name,
				u.allow_preform,
				aa.GRADE grade,
				u.trainer_npk,
				u.is_trainer,
				aa.UNIT,
				aa.KJ,
				aa.POSITION_NAME,
				mg.access
			FROM users u
			LEFT JOIN master_dept d ON u.dept = d.id
			LEFT JOIN org o ON u.org_id = o.id
			LEFT JOIN user_roles ur ON u.role = ur.id 
			LEFT JOIN master_employee me ON u.npk = me.npk
			LEFT JOIN pakopintar_prod.users db ON db.npk = u.npk
			LEFT JOIN euclid.masterdata aa ON aa.NPK = u.npk
			LEFT JOIN mapping_grade mg on mg.grade = aa.GRADE 
			WHERE db.npk='$username' 
			AND db.password='$password' 
			LIMIT 1
		");

		return $query;
	}

	function auth_login2($username)
	{
		return $this->db->query("
			SELECT
				u.id,
				u.username,
				u.display_name,
				u.role role_id,
				u.role_type roles_type,
				u.npk,
				u.div div_id,
				u.dept dept_id,
				u.org_id,
				me.no_tlp phone_number,
				u.avatar,
				u.is_access,
				me.email email,
				aa.POSITION_NAME dept_name,
				o.org_name,
				ur.id roles_id,
				aa.POSITION_NAME roles_name,
				u.allow_preform,
				aa.GRADE grade,
				u.trainer_npk,
				u.is_trainer,
				aa.UNIT,
				aa.KJ,
				aa.POSITION_NAME,
				mg.access
			FROM users u
			LEFT JOIN master_dept d ON u.dept = d.id
			LEFT JOIN org o ON u.org_id = o.id
			LEFT JOIN user_roles ur ON u.role = ur.id 
			LEFT JOIN master_employee me ON u.npk = me.npk
			LEFT JOIN pakopintar_prod.users db ON db.npk = u.npk
			LEFT JOIN euclid.masterdata aa ON aa.NPK = u.npk
			LEFT JOIN mapping_grade mg on mg.grade = aa.GRADE 
			WHERE u.username = '$username' LIMIT 1
		");
	}


	public function auth_login_pakoku($param)
	{
		return $this->db->query("
			SELECT
				u.id,
				u.username,
				u.display_name,
				u.role role_id,
				u.role_type roles_type,
				u.npk,
				u.div div_id,
				u.dept dept_id,
				u.org_id,
				me.no_tlp phone_number,
				u.avatar,
				me.email email,
				me.dept dept_name,
				o.org_name,
				ur.id roles_id,
				ur.roles roles_name,
				u.allow_preform,
				u.trainer_npk,
				u.is_trainer,
				z.GRADE grade,
				z.UNIT,
				z.KJ,
				z.POSITION_NAME,
				mg.access
			FROM users u
			LEFT JOIN master_dept d ON u.dept = d.id
			LEFT JOIN org o ON u.org_id = o.id
			LEFT JOIN user_roles ur ON u.role = ur.id 
			LEFT JOIN master_employee me ON u.npk = me.npk
			LEFT JOIN euclid.masterdata z ON z.NPK = u.npk
			LEFT JOIN mapping_grade mg on mg.grade = z.GRADE 
			WHERE username='$param'
		");
	}
}
