<?php
class Admin_model extends CI_Model
{
    public function dept()
    {
        $query = $this->db->query("SELECT * FROM dept")->result_array();
        return $query;
    }

    public function skill()
    {
        $query = $this->db->query("SELECT * FROM skill")->result_array();
        return $query;
    }

    public function check_user_login($npk)
    {
        $query = $this->db->query("SELECT * FROM users WHERE npk = '$npk'");
        return $query;
    }

    public function getDetailEmployee($npk = null)
    {
        return $this->db->query("SELECT * FROM euclid.masterdata a WHERE a.NPK = '$npk'")->row_array();
    }

    public function dashboard_nilai($year)
    {
        $query = $this->db->query("
            select a.class_category, b.category_name, round(AVG(a.quiz_minimum_score)) min_score,
            (
                select round(avg(aa.pretest_score))
                from enroll_progress aa
                join learning_class bb on aa.class_id = bb.id
                where bb.class_category = a.class_category
                and year(aa.start_date) = $year
                and aa.progress_name = 'PRETEST'
            ) pretest,
            (
                select round(avg(aa.posttest_score))
                from enroll_progress aa
                join learning_class bb on aa.class_id = bb.id
                where bb.class_category = a.class_category
                and year(aa.finish_date) = $year
                and aa.progress_name = 'POSTTEST'
            ) posttest
            from learning_class a
            join master_category b on a.class_category = b.id
            group by b.category_name
        ")->result_array();
        return $query;
    }

    public function dashboard_nilai_cat($year, $id)
    {
        $query = $this->db->query("
            select sq1.*, round((sq1.total / sq1.total_all)*100,2)koef
            from(
                select b.class_name,c.category_name,b.class_category, count(a.id) total,
                (
                    select count(aa.id)
                    from enroll_class aa
                    join learning_class bb on aa.id_class = bb.id
                    where year(aa.enroll_time) = $year
                    and bb.class_category = b.class_category
                )total_all
                from enroll_class a
                join learning_class b on a.id_class = b.id
                join master_category c on b.class_category = c.id
                where year(a.enroll_time) = $year
                group by a.id_class
            ) sq1
            order by sq1.class_category asc, round((sq1.total / sq1.total_all)*100,2) desc
        ")->result_array();
        return $query;
    }

    public function dashboard_nilai_cat_stacked($year, $id)
    {
        return $this->db->query("
                SELECT 
                    ps.progress_name,
                    pu.urutan,
                    ps.total_sudah,
                    ps.total_all,
                    ROUND((ps.total_sudah / ps.total_all) * 100, 2) AS koef
                FROM (
                    SELECT 
                        ep.progress_name,
                        COUNT(*) AS total_all,
                        COUNT(CASE WHEN ep.is_taken = 'Y' THEN 1 END) AS total_sudah
                    FROM enroll_progress ep
                    JOIN enroll_class ec ON ep.enroll_id = ec.id
                    JOIN learning_class lc ON ec.id_class = lc.id
                    WHERE lc.class_category = $id
                    AND year(ec.enroll_time) = $year
                    GROUP BY ep.progress_name
                ) ps
                JOIN (
                    SELECT 'PRETEST' AS progress_name, 1 AS urutan UNION ALL
                    SELECT 'POSTTEST', 2 UNION ALL
                    SELECT 'MATERI', 3 UNION ALL
                    SELECT 'FEED_BACK', 4 UNION ALL
                    SELECT 'ASSIGNMENT', 5
                ) pu ON ps.progress_name = pu.progress_name
                ORDER BY pu.urutan
            ")->result_array();
    }

    public function dashboard_nilai_cat_stacked_ori($year, $id)
    {
        return $this->db->query("
                select sq1.*, round((sq1.total_sudah / sq1.total_all)*100,2) koef
                from(
                    select a.progress_name,
                    case
                        when a.progress_name = 'ASSIGNMENT' then 5
                        when a.progress_name = 'FEED_BACK' then 4
                        when a.progress_name = 'MATERI' then 3
                        when a.progress_name = 'POSTTEST' then 2
                        when a.progress_name = 'PRETEST' then 1
                    end urutan,
                    (
                        select count(aa.id)
                        from enroll_progress aa
                        join enroll_class bb on aa.enroll_id = bb.id
                        join learning_class cc on bb.id_class = cc.id
                        where aa.progress_name = a.progress_name
                        and aa.is_taken = 'Y'
                        and cc.class_category = $id
                        and year(bb.enroll_time) = $year
                    ) total_sudah,
                    (
                        select count(aa.id)
                        from enroll_progress aa
                        join enroll_class bb on aa.enroll_id = bb.id
                        join learning_class cc on bb.id_class = cc.id
                        where year(bb.enroll_time) = $year
                        and cc.class_category = $id
                    ) total_all
                    from enroll_progress a
                    group by a.progress_name
                ) sq1
                order by sq1.urutan asc
            ")->result_array();
    }

    public function dashboard_feedback($year)
    {
        $query = $this->db->query("
            select a.feedback_category, 3.5 target,
            round((avg(case when a.q1 is not null then a.q1 else 0 end ) +
            avg(case when a.q2 is not null then a.q2 else 0 end ) +
            avg(case when a.q3 is not null then a.q3 else 0 end ) +
            avg(case when a.q4 is not null then a.q4 else 0 end ) +
            avg(case when a.q5 is not null then a.q5 else 0 end ) +
            avg(case when a.q6 is not null then a.q6 else 0 end ) +
            avg(case when a.q7 is not null then a.q7 else 0 end ) +
            avg(case when a.q8 is not null then a.q8 else 0 end ) +
            avg(case when a.q9 is not null then a.q9 else 0 end ) +
            avg(case when a.q10 is not null then a.q10 else 0 end ))/10,2) total
            from feed_back a
            where year(a.creation_date) = $year
            group by a.feedback_category
        ")->result_array();
        return $query;
    }

    public function dashboard_enrollment($year)
    {
        $query = $this->db->query("
            select sq1.gol, sq1.sudah_enroll, count(sq1.sudah_enroll) counter
            from(
                select a.npk, a.display_name,
                (
                    select 
                        case    
                            when count(aa.id) > 0 then 1
                            else 0
                        end
                    from enroll_class aa
                    where aa.id_user = a.id
                    and year(aa.enroll_time) = $year
                ) sudah_enroll,
                case
                    when b.GRADE like '%1%' then 1
                    when b.GRADE like '%2%' then 1
                    when b.GRADE like '%3%' then 1
                    when b.GRADE like '%4%' then 4
                    when b.GRADE like '%5%' then 5
                    when b.GRADE like '%6%' then 5
                    when b.GRADE like '%7%' then 5
                    when b.GRADE like '%8%' then 5
                end gol
                from users a
                join euclid.masterdata b on a.npk = b.npk
            ) sq1
            group by sq1.gol, sq1.sudah_enroll
        ")->result_array();
        return $query;
    }

    public function dashboard_enrollment_plant($year, $gol, $enroll)
    {
        $query = $this->db->query("
            select sq1.gol, sq1.sudah_enroll,sq1.plant, count(sq1.sudah_enroll) counter
            from(
                select a.npk, a.display_name,
                (
                    select 
                        case    
                            when count(aa.id) > 0 then 1
                            else 0
                        end
                    from enroll_class aa
                    where aa.id_user = a.id
                    and year(aa.enroll_time) = $year
                ) sudah_enroll,
                case
                    when b.GRADE like '%1%' then 1
                    when b.GRADE like '%2%' then 1
                    when b.GRADE like '%3%' then 1
                    when b.GRADE like '%4%' then 4
                    when b.GRADE like '%5%' then 5
                    when b.GRADE like '%6%' then 5
                    when b.GRADE like '%7%' then 5
                    when b.GRADE like '%8%' then 5
                end gol, c.plant
                from users a
                join euclid.masterdata b on a.npk = b.npk
                join master_employee c on a.username = c.npk
            ) sq1
            where sq1.gol = $gol
            and sq1.sudah_enroll = $enroll
            group by sq1.plant, sq1.gol, sq1.sudah_enroll
            order by sq1.gol asc, sq1.sudah_enroll asc
        ")->result_array();
        return $query;
    }

    public function dashboard_enrollment_plant_detail($year, $gol, $enroll, $plant)
    {
        $query = $this->db->query("
            select sq1.gol, sq1.sudah_enroll,sq1.plant,sq1.dept_old, count(sq1.sudah_enroll) counter
            from(
                select a.npk, a.display_name,
                (
                    select 
                        case    
                            when count(aa.id) > 0 then 1
                            else 0
                        end
                    from enroll_class aa
                    where aa.id_user = a.id
                    and year(aa.enroll_time) = $year
                ) sudah_enroll,
                case
                    when b.GRADE like '%1%' then 1
                    when b.GRADE like '%2%' then 1
                    when b.GRADE like '%3%' then 1
                    when b.GRADE like '%4%' then 4
                    when b.GRADE like '%5%' then 5
                    when b.GRADE like '%6%' then 5
                    when b.GRADE like '%7%' then 5
                    when b.GRADE like '%8%' then 5
                end gol, c.plant, c.dept_old
                from users a
                join euclid.masterdata b on a.npk = b.npk
                join master_employee c on a.username = c.npk
            ) sq1
            where sq1.gol = $gol
            and sq1.sudah_enroll = $enroll
            and sq1.plant = '$plant'
            group by sq1.plant,sq1.dept_old, sq1.gol, sq1.sudah_enroll
            order by sq1.gol asc, sq1.sudah_enroll asc
        ")->result_array();
        return $query;
    }

    public function dashboard_kelas_dibuka($year)
    {
        $query = $this->db->query("
            select aa.id_category, bb.category_name, aa.gol,
            (
                select count(sq1.golongan) golongan
                from(
                    select a.class_name, b.id categ_id, b.category_name, 
                    case
                        when c.golongan like '%1%' then 1
                        when c.golongan like '%2%' then 1
                        when c.golongan like '%3%' then 1
                        when c.golongan like '%4%' then 4
                        when c.golongan like '%5%' then 5
                        when c.golongan like '%6%' then 5
                        when c.golongan like '%7%' then 5
                        when c.golongan like '%8%' then 5
                        else c.golongan
                    end golongan
                    from learning_class a
                    join master_category b on a.class_category = b.id
                    join map_kelas_golongan c on a.id = c.id_class
                    where year(creation_date) = $year
                ) sq1
                where sq1.categ_id = aa.id_category
                and sq1.golongan = aa.gol
                group by sq1.category_name, sq1.golongan
            ) total
            from dashboard_kelas_dibuka aa
            join master_category bb on aa.id_category = bb.id
        ")->result_array();

        $query = $this->db->query("
            select sq1a.*, count(sq1a.class_name) total
            from(
                select sq1.gol, sq1.category_name, sq1.class_name
                from(
                    select 
                        b.class_category,a.id_class, e.category_name,b.class_name, d.GRADE, 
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
                group by sq1.gol, sq1.category_name, sq1.class_name
            ) sq1a
            group by sq1a.gol, sq1a.category_name
        ")->result_array();
        return $query;
    }

    public function get_data_kelas($id = null)
    {
        if ($id === null) {
            $query = $this->db->query("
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
                GROUP BY  lc.class_name, lc.class_category, mc.category_name, lc.dept, md.nama_dept, lc.skill, lc.trainer
                ORDER BY lc.id DESC 
            ")->result_array();
        } else {
            $query = $this->db->query("
                    SELECT 
                        a.* ,
                        u.display_name create_by_name,
                        u.role,
                        (select nama from master_employee where npk = a.trainer limit 1) trainer_name
                    FROM learning_class a,
                        users u,
                        master_employee me
                    where a.id = '$id' 
                    and a.created_by = u.id
                    ORDER BY a.id DESC  
                    limit 1
            ")->row_array();
        }
        return $query;
    }


    public function get_all_soal_by_id($id)
    {
        $query = $this->db->query("
                SELECT 
                    *
                FROM soal
                where id_learning_class = '$id'
            ")->result_array();

        return $query;
    }


    public function get_all_soal($id, $pSoal = '')
    {
        $query = $this->db->query("
                SELECT 
                    *
                FROM soal
                where id_learning_class = '$id'
                and jenis_soal like '%$pSoal%'
            ")->result_array();

        return $query;
    }

    public function insertdata($data, $table)
    {
        $this->db->insert($table, $data);
        return $this->db->affected_rows() > 0;
    }

    public function updatedata($id, $data, $table)
    {
        $this->db->where($id);
        $this->db->update($table, $data);

        return $this->db->affected_rows() > 0;
    }

    public function deletedata($id, $table)
    {
        $this->db->where($id);
        $this->db->delete($table);
        return true;
    }

    public function get_data_skill($id)
    {
        $query  = $this->db->query("SELECT * FROM skill where id_dept = '$id'")->result_array();
        return $query;
    }
    public function get_data_topic($dept, $skill)
    {
        $query  = $this->db->query("SELECT a.id_topic,a.id_dept,a.id_skill,a.topic,a.create_by,a.created_date, COUNT(b.id_soal) AS total 
                                    FROM topic_soal AS a
                                    LEFT JOIN soal AS b ON b.id_topic = a.id_topic 
                                    WHERE id_dept = '$dept' AND id_skill = '$skill'
                                    GROUP BY a.id_topic
                                    ORDER BY a.created_date DESC ")->result_array();
        return $query;
    }
    public function get_data_topic_ass($dept, $skill)
    {
        $query  = $this->db->query("SELECT a.id_topic_ass,a.id_dept,a.id_skill,a.topic_ass,a.create_by,a.created_date, COUNT(b.id_ass) AS total 
                                    FROM topic_assignment AS a
                                    LEFT JOIN assignment AS b ON b.id_topic_ass = a.id_topic_ass 
                                    WHERE id_dept = '$dept' AND id_skill = '$skill'
                                    GROUP BY a.id_topic_ass
                                    ORDER BY a.created_date DESC ")->result_array();
        return $query;
    }
    public function get_data_soal($id)
    {
        $query  = $this->db->query("SELECT * FROM soal where id_topic = '$id' ORDER BY created_date ASC")->result_array();
        return $query;
    }
    public function get_data_assignment($id)
    {
        $query  = $this->db->query("SELECT * FROM assignment where id_topic_ass = '$id' ORDER BY created_date ASC")->result_array();
        return $query;
    }
    public function get_assignment_by_id($id)
    {
        $query  = $this->db->query("SELECT * FROM assignment where id_ass = '$id'")->row();
        return $query;
    }
    // get table all 
    public function get_table_data($table)
    {
        $query = $this->db->get($table);
        $this->db->order_by('created_date', 'DESC');
        return $query;
    }

    public function get_dash1_resume_nilai_general()
    {
        $qry = $this->db->query("
            SELECT
                mc.id,
                mc.category_name,
                70 min_pretest_score,
                round(coalesce(avg(pre.score),0)) avg_pretest,
                COUNT(pre.score) qty_pretest,
                70 min_pretest_score,
                round(coalesce(avg(pos.score),0)) avg_posttest,
                COUNT(pos.score) qty_posttest
                
            FROM master_category mc
            LEFT JOIN learning_class lc ON mc.id = lc.class_category AND lc.is_publish = 'Y'
            LEFT JOIN enroll_class ec ON lc.id = ec.id_class
            LEFT JOIN activity_test pre ON ec.id = pre.enroll_id AND pre.test_type = 'PRETEST'
            LEFT JOIN activity_test pos ON ec.id = pos.enroll_id AND pos.test_type = 'POST TEST'
            WHERE 1=1
            GROUP BY mc.id, mc.category_name
            having qty_pretest > 0
        ")->result_array();

        $labels     = array();
        $nilai_min  = array();
        $pretest    = array();
        $posttest   = array();



        foreach ($qry as $key => $value) {


            array_push($labels, $value['category_name']);
            array_push($nilai_min, $value['min_pretest_score']);
            array_push($pretest, $value['avg_pretest']);
            array_push($posttest, $value['avg_posttest']);
        }

        return array(
            'labels'    => $labels,
            'nilai_min' => $nilai_min,
            'pretest'   => $pretest,
            'posttest'  => $posttest
        );
    }

    public function get_dash1_resume_nilai_by_cat($p_cat)
    {
        $qry = $this->db->query("
            SELECT
                lc.class_name,
                70 min_pretest_score,
                round(coalesce(avg(pre.score),0)) avg_pretest,
                COUNT(pre.score) qty_pretest,
                70 min_pretest_score,
                round(coalesce(avg(pos.score),0)) avg_posttest,
                COUNT(pos.score) qty_posttest
                
            FROM master_category mc
            LEFT JOIN learning_class lc ON mc.id = lc.class_category AND lc.is_publish = 'Y'
            LEFT JOIN enroll_class ec ON lc.id = ec.id_class
            LEFT JOIN activity_test pre ON ec.id = pre.enroll_id AND pre.test_type = 'PRETEST'
            LEFT JOIN activity_test pos ON ec.id = pos.enroll_id AND pos.test_type = 'POST TEST'
            WHERE 1=1
            AND mc.id = $p_cat
            GROUP BY lc.class_name
            -- having qty_pretest > 0
        ")->result_array();

        $labels     = array();
        $nilai_min  = array();
        $pretest    = array();
        $posttest   = array();



        foreach ($qry as $key => $value) {


            array_push($labels, $value['class_name']);
            array_push($nilai_min, $value['min_pretest_score']);
            array_push($pretest, $value['avg_pretest']);
            array_push($posttest, $value['avg_posttest']);
        }

        return array(
            'labels'    => $labels,
            'nilai_min' => $nilai_min,
            'pretest'   => $pretest,
            'posttest'  => $posttest
        );
    }


    public function get_dash1_progress_training_by_cat($p_cat)
    {
        // $qry = $this->db->query("
        //     SELECT
        //         (CASE
        //             WHEN ep.progress_name = 'PRETEST' AND ep.is_taken = 'N' THEN 'ENROLLED'
        //             WHEN ep.progress_name = 'PRETEST' AND ep.is_taken = 'Y' THEN 'PRETEST'
        //             WHEN ep.progress_name = 'MATERI' AND ep.is_taken = 'Y' THEN 'MATERI'
        //             WHEN ep.progress_name = 'POSTTEST' AND ep.is_taken = 'N' THEN 'POSTTEST'
        //             WHEN ep.progress_name = 'POSTTEST' AND ep.is_taken = 'Y' THEN 'ASSIGNMENT'
        //             WHEN ep.progress_name = 'ASSIGNMENT' AND ep.is_taken = 'Y' THEN 'FEED_BACK'
        //             WHEN ep.progress_name = 'FEED_BACK' AND ep.is_taken = 'Y' THEN 'SELESAI'
        //         END) current_progress,
        //         COUNT(ep.enroll_id) qty
        //     FROM enroll_progress ep
        //     WHERE ep.id IN (
        //         SELECT
        //             MAX(ep1.id) id
        //         FROM enroll_progress ep1
        //         LEFT JOIN learning_class lc ON ep1.class_id = lc.id
        //         WHERE ep1.is_taken = 'Y'
        //         OR (ep1.progress_name = 'PRETEST' AND ep1.is_taken = 'N')
        //         AND lc.class_category = $p_cat
        //         GROUP BY ep1.npk, ep1.enroll_id
        //     )
        //     GROUP BY 
        //     (CASE
        //         WHEN ep.progress_name = 'PRETEST' AND ep.is_taken = 'N' THEN 'ENROLLED'
        //         WHEN ep.progress_name = 'PRETEST' AND ep.is_taken = 'Y' THEN 'PRETEST'
        //         WHEN ep.progress_name = 'MATERI' AND ep.is_taken = 'Y' THEN 'MATERI'
        //         WHEN ep.progress_name = 'POSTTEST' AND ep.is_taken = 'N' THEN 'POSTTEST'
        //         WHEN ep.progress_name = 'POSTTEST' AND ep.is_taken = 'Y' THEN 'ASSIGNMENT'
        //         WHEN ep.progress_name = 'ASSIGNMENT' AND ep.is_taken = 'Y' THEN 'FEED_BACK'
        //         WHEN ep.progress_name = 'FEED_BACK' AND ep.is_taken = 'Y' THEN 'SELESAI'
        //     END)
        //     ORDER BY qty desc
        // ")->result_array();

        $qry    = $this->db->query("
                    SELECT 
                    sp.id,
                    sq1.current_progress,
                    (
                        CASE 
                            WHEN sq1.current_progress = 'ENROLLED' THEN COUNT(sq1.current_progress) 
                            WHEN sq1.current_progress = 'PRETEST' THEN COUNT(sq1.current_progress) 
                            WHEN sq1.current_progress = 'MATERI' THEN COUNT(sq1.current_progress) 
                            WHEN sq1.current_progress = 'POSTTEST' THEN COUNT(sq1.current_progress) 
                            WHEN sq1.current_progress = 'ASSIGNMENT' THEN COUNT(sq1.current_progress) 
                            WHEN sq1.current_progress = 'FEEDBACK' THEN COUNT(sq1.current_progress) 
                            WHEN sq1.current_progress = 'DONE' THEN COUNT(sq1.current_progress) 
                            ELSE 0
                        END
                    ) qty
                    FROM 
                    (
                        SELECT
                        ep.*,
                        (CASE
                            WHEN ep.progress_name = 'PRETEST' AND ep.is_taken = 'N' THEN 'ENROLLED'
                            WHEN ep.progress_name = 'PRETEST' AND ep.is_taken = 'Y' THEN 'PRETEST'
                            WHEN ep.progress_name = 'MATERI' AND ep.is_taken = 'Y' THEN 'MATERI'
                            WHEN ep.progress_name = 'POSTTEST' AND ep.is_taken = 'N' THEN 'POSTTEST'
                            WHEN ep.progress_name = 'POSTTEST' AND ep.is_taken = 'Y' THEN 'ASSIGNMENT'
                            WHEN ep.progress_name = 'ASSIGNMENT' AND ep.is_taken = 'Y' THEN 'FEEDBACK'
                            WHEN ep.progress_name = 'FEED_BACK' AND ep.is_taken = 'Y' THEN 'DONE'
                        END) current_progress
                        FROM enroll_progress ep
                        LEFT JOIN learning_class lc ON ep.class_id = lc.id AND lc.class_name <> ''
                        WHERE lc.class_category = '$p_cat' OR (ep.progress_name = 'PRETEST' AND ep.is_taken = 'N')
                        GROUP BY ep.npk, ep.class_id, ep.progress_name
                    ) sq1
                    LEFT JOIN step_progress sp ON sp.name_progress = sq1.current_progress
                    WHERE sq1.current_progress <> ''
                    GROUP BY sq1.current_progress
                    ORDER BY sp.id ASC        
                ")->result_array();

        $tmp_label = array();
        $tmp_qty = array();

        foreach ($qry as $key => $value) {
            array_push($tmp_label, $value['current_progress']);
            array_push($tmp_qty, $value['qty']);
        }

        return array(
            'labels'    => $tmp_label,
            'qty'       => $tmp_qty
        );
    }

    public function get_dash1_qty_enroll_by_cat($p_cat)
    {
        $qry = $this->db->query("
            SELECT
                lc.class_name,
                COUNT(ec.id) qty
            FROM enroll_class ec
            LEFT JOIN learning_class lc ON ec.id_class = lc.id AND lc.class_category = $p_cat
            WHERE lc.class_name <> ''
            GROUP BY lc.class_name
            ORDER BY qty desc
            LIMIT 5
        ")->result_array();


        $tmp_label = array();
        $tmp_qty = array();

        foreach ($qry as $key => $value) {
            array_push($tmp_label, $value['class_name']);
            array_push($tmp_qty, $value['qty']);
        }

        return array(
            'labels'    => $tmp_label,
            'qty'       => $tmp_qty
        );
    }

    public function get_dash1_fav_trainer()
    {
        return $qry = $this->db->query("
             SELECT
                u.display_name,
                u.trainer_npk,
                u.avatar,
                COUNT(ec.id) qty_enroll,
                COUNT(distinct lc.id) qty_kelas
            FROM users u
            LEFT JOIN learning_class lc ON u.trainer_npk = lc.trainer AND lc.is_publish = 'Y'
            LEFT JOIN enroll_class ec ON lc.id = ec.id_class
            WHERE u.role = 5
            GROUP BY u.display_name, u.trainer_npk,u.avatar
            ORDER BY qty_enroll desc
            limit 4
        ")->result_array();
    }

    public function get_dash1_feedback_general()
    {
        $qry = $this->db->query("
            SELECT
                feedback_category,
                COALESCE(AVG(q1),0) avg_q1,
                COALESCE(AVG(q2),0) avg_q2,
                COALESCE(AVG(q3),0) avg_q3,
                COALESCE(AVG(q4),0) avg_q4,
                COALESCE(AVG(q5),0) avg_q5,
                ROUND((CASE WHEN feedback_category = 'MATERI' THEN
                            (COALESCE(AVG(q1),0) + COALESCE(AVG(q1),0) + COALESCE(AVG(q1),0) + COALESCE(AVG(q1),0) + COALESCE(AVG(q1),0)) / 5
                        WHEN feedback_category = 'MEDIA' THEN
                            (COALESCE(AVG(q1),0) + COALESCE(AVG(q1),0) + COALESCE(AVG(q1),0) ) / 3
                        WHEN feedback_category = 'TRAINER' THEN
                            (COALESCE(AVG(q1),0) + COALESCE(AVG(q1),0) + COALESCE(AVG(q1),0) ) / 3
                END),1) avg
            FROM feed_back fb
            GROUP BY feedback_category
        ")->result_array();



        $labels     = array();
        $n_target   = array();
        $avg        = array();

        foreach ($qry as $key => $value) {


            array_push($labels, $value['feedback_category']);
            array_push($n_target, 3.5);
            array_push($avg, $value['avg']);
        }

        return array(
            'labels'    => $labels,
            'n_target'  => $n_target,
            'avg'       => $avg
        );
    }

    public function get_dash1_feedback_by_cat($p_cat)
    {
        $qry = $this->db->query("
            SELECT
                feedback_category,
                COALESCE(AVG(q1),0) avg_q1,
                COALESCE(AVG(q2),0) avg_q2,
                COALESCE(AVG(q3),0) avg_q3,
                COALESCE(AVG(q4),0) avg_q4,
                COALESCE(AVG(q5),0) avg_q5,
                ROUND((CASE WHEN feedback_category = 'MATERI' THEN
                            (COALESCE(AVG(q1),0) + COALESCE(AVG(q1),0) + COALESCE(AVG(q1),0) + COALESCE(AVG(q1),0) + COALESCE(AVG(q1),0)) / 5
                        WHEN feedback_category = 'MEDIA' THEN
                            (COALESCE(AVG(q1),0) + COALESCE(AVG(q1),0) + COALESCE(AVG(q1),0) ) / 3
                        WHEN feedback_category = 'TRAINER' THEN
                            (COALESCE(AVG(q1),0) + COALESCE(AVG(q1),0) + COALESCE(AVG(q1),0) ) / 3
                END),1) avg
            FROM feed_back fb
            LEFT JOIN learning_class lc ON fb.class_id = lc.id 
            WHERE lc.class_category = $p_cat
            GROUP BY feedback_category
        ")->result_array();



        $labels     = array();
        $n_target   = array();
        $avg        = array();

        foreach ($qry as $key => $value) {


            array_push($labels, $value['feedback_category']);
            array_push($n_target, 3.5);
            array_push($avg, $value['avg']);
        }

        return array(
            'labels'    => $labels,
            'n_target'  => $n_target,
            'avg'       => $avg
        );
    }

    public function get_all_trainee()
    {
        return $this->db->query("
                SELECT u.npk NPK, u.display_name NAME, a.AREA, a.UNIT_NAME, u.is_trainer, 
                    b.apv1, b.apv2, b.apv3
                FROM users u
                LEFT JOIN euclid.masterdata a ON a.NPK = u.npk
                LEFT JOIN v_so_approval b ON b.NPK = a.NPK
                -- WHERE u.role = 4
                GROUP BY u.npk
            ")->result_array();
    }

    public function get_all_trainer()
    {
        return $this->db->query("
            select
                u.npk,
                me.nama as trainer_name
            from
                users u
            join master_employee me on
                u.npk = me.npk
            where
                u.is_trainer = 'Y'
                and u.npk is not null
                and me.nama is not null
            order by
                me.nama

        ")->result_array();
    }

    // public function get_all_trainer()
    // {
    //     return $this->db->query("
    //         SELECT
    //             me.nama,
    //             me.npk,
    //             me.plant,
    //             me.dept_old,
    //             me.dept,
    //             me.head_dept npk_kadept,
    //             kadept.nama nama_kadept,
    //             me.kdiv npk_kadiv,
    //             me.dic npk_dic,
    //             u.is_trainer,
    //             (SELECT nama FROM master_employee WHERE npk = me.dic) nama_dic
    //         FROM users u
    //         JOIN master_employee me ON u.npk = me.npk 
    //         JOIN master_employee kadept ON me.head_dept = kadept.npk 
    //         WHERE 1=1
    //             AND u.is_trainer = 'Y'
    //             AND u.npk IS NOT NULL
    //             AND me.nama IS NOT NULL
    //             AND u.role = 4 
    //             ORDER by me.nama ASC
    //     ")->result_array();
    // }

    // public function get_all_employee($npk = null)
    // {
    //     if ($npk == null) {
    //         return $this->db->query("
    //             SELECT
    //                 me.nama,
    //                 me.npk,
    //                 me.plant,
    //                 me.dept_old,
    //                 me.dept,
    //                 me.head_dept npk_kadept,
    //                 kadept.nama nama_kadept,
    //                 me.kdiv npk_kadiv,
    //                 me.dic npk_dic,
    //                 u.is_trainer,
    //                 (SELECT nama FROM master_employee WHERE npk = me.dic) nama_dic
    //             FROM users u
    //             LEFT JOIN master_employee me ON u.npk = me.npk 
    //             LEFT JOIN master_employee kadept ON me.head_dept = kadept.npk 
    //             WHERE 1=1
    //             AND u.npk IS NOT NULL
    //             AND me.nama IS NOT NULL
    //             ORDER by me.nama ASC
    //         ")->result_array();
    //     } else {
    //         return $this->db->query("
    //             SELECT
    //                 me.nama,
    //                 me.npk,
    //                 me.plant,
    //                 me.dept_old,
    //                 me.dept,
    //                 me.head_dept npk_kadept,
    //                 kadept.nama nama_kadept,
    //                 me.kdiv npk_kadiv,
    //                 me.dic npk_dic,
    //                 u.is_trainer,
    //                 (SELECT nama FROM master_employee WHERE npk = me.dic) nama_dic
    //             FROM users u
    //             LEFT JOIN master_employee me ON u.npk = me.npk 
    //             LEFT JOIN master_employee kadept ON me.head_dept = kadept.npk 
    //             WHERE me.npk = $npk
    //             ORDER by me.nama ASC
    //         ")->result_array();
    //     }
    // }

    public function get_all_kdapet()
    {
        return $this->db->query("
            SELECT
                me.npk,
                u.display_name nama
            FROM users u
            LEFT JOIN master_employee me ON u.npk = me.npk 
            WHERE 1=1
            AND u.role = 3 
            ORDER by me.nama ASC
        ")->result_array();
    }

    public function get_all_kdiv()
    {
        return $this->db->query("
            select *
            from(
                SELECT
                    me.npk,
                    u.display_name nama
                FROM users u
                LEFT JOIN master_employee me ON u.npk = me.npk 
                WHERE 1=1
                AND (u.role = 3 AND u.role_type = 'KDIV') 
                OR (u.role = 6 AND u.role_type = 'KDIV')
                union all
                SELECT
                    me.npk,
                    me.nama
                FROM users u
                LEFT JOIN master_employee me ON u.npk = me.npk 
                WHERE 1=1
                AND u.role = 6
            ) aa
        ")->result_array();
    }


    public function get_all_dic()
    {
        return $this->db->query("
            SELECT
                me.nama,
                me.npk
            FROM users u
            LEFT JOIN master_employee me ON u.npk = me.npk 
            WHERE 1=1
            AND u.role = 6
            ORDER by me.nama ASC
        ")->result_array();
    }


    public function dash1_general_enrollment()
    {
        $qry = $this->db->query("
            SELECT
                SUM(q1.sudah_enroll) sudah_enroll,
                SUM(q1.belum_enroll) belum_enroll
            FROM (
            SELECT
                u.role,
                me.npk,
                me.nama,
                (CASE WHEN COUNT(ec.id_class) > 0 THEN 1 ELSE 0 END) sudah_enroll,
                (CASE WHEN COUNT(ec.id_class) = 0 THEN 1 ELSE 0 END) belum_enroll
            FROM users u
            LEFT JOIN master_employee me ON u.npk = me.npk
            LEFT JOIN enroll_class ec ON u.id = ec.id_user
            WHERE u.role = 4
            GROUP BY me.npk
            HAVING me.npk IS NOT NULL ) q1
            -- AND me.grade LIKE '4%'
        ")->row_array();

        return array(
            'total'         => (int)$qry['sudah_enroll'] + $qry['belum_enroll'],
            'sudah_enroll'  => (int)$qry['sudah_enroll'],
            'belum_enroll'  => (int)$qry['belum_enroll']
        );
    }

    public function dash1_persebaran_mp_per_plant()
    {
        $qry = $this->db->query("
            SELECT
                SUM(q1.sudah_enroll) sudah_enroll,
                SUM(CASE WHEN q1.plant = 'OFFICE' then q1.sudah_enroll ELSE 0 END) OFFICE,
                SUM(CASE WHEN q1.plant = 'INKO' then q1.sudah_enroll ELSE 0 END) INKO,
                SUM(CASE WHEN q1.plant = 'PAKO 2W' then q1.sudah_enroll ELSE 0 END) PAKO_2W,
                SUM(CASE WHEN q1.plant = 'PAKO 4W' then q1.sudah_enroll ELSE 0 END) PAKO_4W
            FROM (
            SELECT
                u.role,
                me.npk,
                me.nama,
                me.plant,
                (CASE WHEN COUNT(ec.id_class) > 0 THEN 1 ELSE 0 END) sudah_enroll,
                COUNT(1) jumlah_mp
            FROM users u
            LEFT JOIN master_employee me ON u.npk = me.npk
            LEFT JOIN enroll_class ec ON u.id = ec.id_user
            WHERE u.role = 4
            GROUP BY me.npk
            HAVING me.npk IS NOT NULL ) q1
        ")->row_array();

        return array(
            'sudah_enroll'          => (int)$qry['sudah_enroll'],
            'OFFICE'                => (int)$qry['OFFICE'],
            'INKO'                  => (int)$qry['INKO'],
            'PAKO_2W'               => (int)$qry['PAKO_2W'],
            'PAKO_4W'               => (int)$qry['PAKO_4W'],
            'enroll_qty_actual_arr'            =>  (int)$qry['OFFICE'] . "," . (int)$qry['INKO'] .  "," . (int)$qry['PAKO_2W'] . "," . (int)$qry['PAKO_4W'],
            'enroll_percent_actual_arr'    => array(
                round((int)$qry['OFFICE'] / (int)$qry['sudah_enroll'] * 100, 2),
                round((int)$qry['INKO'] / (int)$qry['sudah_enroll'] * 100, 2),
                round((int)$qry['PAKO_2W'] / (int)$qry['sudah_enroll'] * 100, 2),
                round((int)$qry['PAKO_4W'] / (int)$qry['sudah_enroll'] * 100, 2)
            ),
            'enroll_qty_arrz'    => array(
                (int)$qry['OFFICE'],
                (int)$qry['INKO'],
                (int)$qry['PAKO_2W'],
                (int)$qry['PAKO_4W']
            )
        );
    }

    public function dash1_enroll_by_cat()
    {

        $q_tot = $this->db->query("
            SELECT
                COUNT(ec.id) qty_total
            FROM users u
            LEFT JOIN master_employee me ON u.npk = me.npk
            LEFT JOIN enroll_class ec ON u.id = ec.id_user
            LEFT JOIN learning_class lc ON ec.id_class = lc.id
            LEFT JOIN master_category mc ON lc.class_category = mc.id
            WHERE u.role = 4
        ")->row()->qty_total;

        $qty = $this->db->query("
            
            SELECT
                sq1.category_name,
                sq1.qty,
                round((sq1.qty / $q_tot * 100),2) prosentase
            FROM
            (
                SELECT
                    mc.category_name,
                    COUNT(ec.id) qty
                FROM users u
                LEFT JOIN master_employee me ON u.npk = me.npk
                LEFT JOIN enroll_class ec ON u.id = ec.id_user
                LEFT JOIN learning_class lc ON ec.id_class = lc.id
                LEFT JOIN master_category mc ON lc.class_category = mc.id
                WHERE u.role = 4
                GROUP BY mc.category_name
                HAVING mc.category_name IS NOT null
            ) sq1
        ")->result_array();

        $ar_label       = array();
        $ar_qty         = array();
        $ar_prosentase  = array();

        foreach ($qty as $key => $value) {
            array_push($ar_label, $value['category_name']);
            array_push($ar_qty, $value['qty']);
            array_push($ar_prosentase, $value['prosentase']);
        }

        return array(
            'label'         => $ar_label,
            'qty'           => $ar_qty,
            'prosentase'    => $ar_prosentase
        );
    }

    public function get_sum_persebaran_enroll_mp_tiap_plant()
    {
        $qry = $this->db->query("
            SELECT
                me.plant,
                COUNT(DISTINCT ec.id_user) sudah_enroll,
                COUNT(distinct me.npk) jumlah_mp,
                ROUND(COUNT(DISTINCT ec.id_user) / COUNT(distinct me.npk) * 100 ,2  ) prosentase
                
            FROM users u
            LEFT JOIN master_employee me ON u.npk = me.npk
            LEFT JOIN enroll_class ec ON u.id = ec.id_user
            WHERE u.role = 4
            GROUP BY me.plant
            HAVING me.plant IS NOT null
            ORDER BY prosentase desc
        ")->result_array();

        $ar_plant           = array();
        $ar_sudah_enroll    = array();
        $ar_jumlah_mp       = array();
        $ar_prosentase      = array();

        foreach ($qry as $key => $value) {
            array_push($ar_plant, $value['plant']);
            array_push($ar_sudah_enroll, $value['sudah_enroll']);
            array_push($ar_jumlah_mp, $value['jumlah_mp']);
            array_push($ar_prosentase, $value['prosentase']);
        }

        $ar_tmp = array(
            'plant'         => $ar_plant,
            'sudah_enroll'  => $ar_sudah_enroll,
            'jumlah_mp'     => $ar_jumlah_mp,
            'prosentase'    => $ar_prosentase
        );

        return $ar_tmp;
    }

    public function get_sum_qty_enrolled_by_plant($p_plant)
    {

        $total_enroll = $this->db->query("
            SELECT
                COUNT(ec.id) total_enroll
            FROM users u
            LEFT JOIN master_employee me ON u.npk = me.npk
            LEFT JOIN enroll_class ec ON u.id = ec.id_user
            WHERE u.role = 4
            AND me.plant = '$p_plant'
        ")->row()->total_enroll;

        $qry = $this->db->query("
            SELECT
                sq1.plant,
                sq1.id_dept,
                LEFT(sq1.dept,100) dept,
                sq1.enrolled_class,
                round((sq1.enrolled_class / $total_enroll * 100),2) prosentase,
                (
                    SELECT
                        COUNT(u.npk)
                    FROM users u
                    LEFT JOIN master_employee me ON u.npk = me.npk
                    WHERE u.role = 4
                    AND me.plant = '$p_plant'
                    AND me.id_dept = sq1.id_dept
                ) jumlah_mp
            FROM (
                SELECT
                    me.plant,
                    me.id_dept,
                    me.dept,
                    COUNT(ec.id) enrolled_class
                FROM users u
                LEFT JOIN master_employee me ON u.npk = me.npk
                LEFT JOIN enroll_class ec ON u.id = ec.id_user
                WHERE u.role = 4
                AND me.plant = '$p_plant'
                GROUP BY me.plant, me.dept, me.id_dept
                ORDER BY enrolled_class desc
            ) sq1
        ")->result_array();

        $class_active = $this->db->query("
                        SELECT COUNT(*) total FROM learning_class WHERE is_publish = 'Y'
                        ")->row();

        $ar_label_dept          = array();
        $ar_id_dept             = array();
        $ar_qty_mp              = array();
        $ar_qty_enroll          = array();
        $ar_prosentase_enroll   = array();



        foreach ($qry as $key => $value) {
            array_push($ar_label_dept, $value['dept']);
            array_push($ar_id_dept, $value['id_dept']);
            array_push($ar_qty_enroll, $value['enrolled_class']);
            array_push($ar_qty_mp, $value['jumlah_mp']);
            array_push($ar_prosentase_enroll, $value['prosentase']);
        }

        return array(
            'label'             => $ar_label_dept,
            'id_dept'           => $ar_id_dept,
            'qty_mp'            => $ar_qty_mp,
            'qty_enroll'        => $ar_qty_enroll,
            'prosentase_enroll' => $ar_prosentase_enroll,
            'active_class'      => $class_active->total,
        );
    }

    public function get_enroll_mp_by_dept($p_dept)
    {
        return $this->db->query("
            SELECT
                me.nama,
                me.npk,
                me.dept,
                me.id_dept,
                COUNT(ec.id) jumlah_enroll
            FROM users u
            LEFT JOIN master_employee me ON u.npk = me.npk
            LEFT JOIN enroll_class ec ON u.id = ec.id_user
            WHERE u.role = 4
            AND me.id_dept = $p_dept
            GROUP BY me.nama,me.npk,me.dept
            
        ")->result_array();
    }










    //  ADD ALI
    public function get_total_enroll_by_cat($cat)
    {
        $query  = $this->db->query("
                    SELECT 
                        lc.class_name, 
                        COUNT(ec.id) qty
                    FROM enroll_class ec 
                    LEFT JOIN learning_class lc ON lc.id = ec.id_class
                    AND lc.class_category ='$cat'
                    WHERE lc.class_name <> ''
                    GROUP BY lc.id
                    ORDER BY qty DESC
                    ")->result_array();

        $label = array();
        $qty = array();

        foreach ($query as $list) {
            array_push($label, "'" . $list['class_name'] . "'");
            array_push($qty, $list['qty']);
        }

        return array(
            'labels'    => $label,
            'qty'       => $qty
        );
    }

    public function get_enroll_progress_by_plant($cname)
    {
        $query  = $this->db->query("
                SELECT
                    me.id_area,
                    (CASE
                        WHEN ep.progress_name = 'PRETEST' AND ep.is_taken = 'N' THEN 'ENROLLED'
                        WHEN ep.progress_name = 'PRETEST' AND ep.is_taken = 'Y' THEN 'PRETEST'
                        WHEN ep.progress_name = 'MATERI' AND ep.is_taken = 'Y' THEN 'MATERI'
                        WHEN ep.progress_name = 'POSTTEST' AND ep.is_taken = 'N' THEN 'POSTTEST'
                        WHEN ep.progress_name = 'POSTTEST' AND ep.is_taken = 'Y' THEN 'ASSIGNMENT'
                        WHEN ep.progress_name = 'ASSIGNMENT' AND ep.is_taken = 'Y' THEN 'FEED_BACK'
                        WHEN ep.progress_name = 'FEED_BACK' AND ep.is_taken = 'Y' THEN 'SELESAI'
                    END) current_progress,
                    COUNT(ep.enroll_id) qty
                FROM enroll_progress ep
                LEFT JOIN master_employee me ON me.npk = ep.npk
                LEFT JOIN learning_class lc ON ep.class_id = lc.id
                WHERE ep.id IN (
                    SELECT
                        MAX(ep1.id) id
                    FROM enroll_progress ep1
                    LEFT JOIN learning_class lc ON ep1.class_id = lc.id
                    WHERE ep1.is_taken = 'Y'
                    OR (ep1.progress_name = 'PRETEST' AND ep1.is_taken = 'N')
                    AND lc.class_category = 1
                    GROUP BY ep1.npk, ep1.enroll_id
                )
                AND me.id_area IN (1,2,3,4)
                AND lc.class_name = '$cname'
                GROUP BY 
                me.id_area, current_progress
                ORDER BY me.id_area")->result_array();

        $pretest    = array();
        $materi     = array();
        $posttest   = array();
        $assignment = array();
        $feedback   = array();

        foreach ($query as $item) {
            if ($item['current_progress'] == 'PRETEST') {
                array_push($pretest, $item['qty']);
            }
            if ($item['current_progress'] == 'MATERI') {
                array_push($materi, $item['qty']);
            }
            if ($item['current_progress'] == 'POSTTEST') {
                array_push($posttest, $item['qty']);
            }
            if ($item['current_progress'] == 'ASSIGNMNT') {
                array_push($assignment, $item['qty']);
            }
            if ($item['current_progress'] == 'FEEDBACK') {
                array_push($feedback, $item['qty']);
            }
        }

        return array(
            'pretest'   => $pretest,
            'materi'    => $materi,
            'posttest'  => $posttest,
            'assignment' => $assignment,
            'feedback'  => $feedback
        );
    }

    public function get_enroll_by_plant($cname)
    {
        // $query  = $this->db->query("
        //         SELECT
        //             sq1.plant PLANT,
        //             SUM(sq1.pretest) PRETEST,
        //             SUM(sq1.materi) MATERI,
        //             SUM(sq1.posttest) POSTTEST,
        //             SUM(sq1.assignmnt) ASSIGNMNT,
        //             SUM(sq1.feedback) FEEDBACK,
        //             SUM(sq1.selesei) SELESEI
        //         FROM
        //         (
        //         SELECT
        //             me.npk, me.nama, me.plant, ep.progress_name, ep.is_taken,
        //             (CASE WHEN ep.progress_name = 'PRETEST' AND ep.is_taken = 'Y' THEN 1 ELSE 0 END) pretest,
        //             (CASE WHEN ep.progress_name = 'MATERI' AND ep.is_taken = 'Y' THEN 1 ELSE 0 END) materi,
        //             (CASE WHEN ep.progress_name = 'POSTTEST' AND ep.is_taken = 'N' THEN 1 ELSE 0 END) posttest,
        //             (CASE WHEN ep.progress_name = 'POSTTEST' AND ep.is_taken = 'Y' THEN 1 ELSE 0 END) assignmnt,
        //             (CASE WHEN ep.progress_name = 'ASSIGNMENT' AND ep.is_taken = 'Y' THEN 1 ELSE 0 END) feedback,
        //             (CASE WHEN ep.progress_name = 'FEED_BACK' AND ep.is_taken = 'Y' THEN 1 ELSE 0 END) selesei	
        //         FROM master_employee me
        //         LEFT JOIN enroll_progress ep ON ep.npk = me.npk
        //         LEFT JOIN learning_class lc ON lc.id = ep.class_id
        //         WHERE lc.class_category = 1 AND  ep.class_name = '$cname' AND me.id_area IN (1,2,3,4)
        //         ) sq1
        //         GROUP BY sq1.plant
        //         HAVING sq1.plant IS NOT NULL        
        //         ")->result_array();

        $query = $this->db->query("
            SELECT
                me.plant PLANT,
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
             -- AND me1.plant = 'PAKO 2W'
             GROUP BY ep1.npk, ep1.enroll_id
             )
             GROUP BY me.plant
             HAVING me.plant IS NOT null
            -- ORDER ordering asc qty DESC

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


    public function get_enroll_by_plant_dept($cname, $plant_name)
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
             AND me1.plant = '$plant_name'
             GROUP BY ep1.npk, ep1.enroll_id
             )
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

    public function get_mp_dept_enroll_progress($p_class, $p_plant, $p_dept)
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
                AND me1.plant = '$p_plant'
                AND REPLACE(me1.dept,'&','') LIKE '%$p_dept%'
                GROUP BY ep1.npk, ep1.enroll_id
             )
             HAVING me.plant IS NOT null
        ")->result_array();

        return $query;
    }

    public function list_nilai_mp($tahun, $plant, $training)
    {
        $training = !empty($training) ? $training : 0;
        // $plant = !empty($plant) ? "WHERE b.SUBAREA_NAME = '$plant'" : 'WHERE b.SUBAREA_NAME = b.SUBAREA_NAME';

        if ($plant == '') {
            return $this->db->query("
                    SELECT q1.enroll_time, q1.npk, q1.nama, q1.plant, q1.nama_dept, q1.class_name, q1.nilai_pretest, q1.nilai_posttest, q1.nilai_assignment, q1.progress_materi, q1.all_materi,
                        CONCAT(q1.progress_materi,'/',q1.all_materi) progress_materi,
                        IFNULL(qq.progress_name,'SELESAI') enroll_status,
                        ROUND(q1.score_feedback,1) score_feedback
                    FROM (
                            SELECT a.enroll_id, a.npk, b.NAME nama, b.SUBAREA_NAME plant, b.UNIT_NAME nama_dept, a.class_name, DATE(c.enroll_time) enroll_time,
                                MAX(a.pretest_score) nilai_pretest,
                                MAX(a.posttest_score) nilai_posttest,
                                MAX(a.assignment_score) nilai_assignment,
                                (SELECT COUNT(bb.progress_name) FROM enroll_progress bb WHERE bb.enroll_id = a.enroll_id AND bb.progress_name = 'MATERI' AND bb.is_taken = 'Y') progress_materi,
                                (SELECT COUNT(bb.progress_name) FROM enroll_progress bb WHERE bb.enroll_id = a.enroll_id AND bb.progress_name = 'MATERI') all_materi,
                                -- SUM(CASE WHEN a.progress_name = 'MATERI' AND a.is_taken = 'Y' THEN 1 ELSE 0 END) progress_materi,
                                -- SUM(CASE WHEN a.progress_name = 'MATERI' AND a.is_taken = 'Y' THEN 1 WHEN a.progress_name = 'MATERI' AND a.is_taken = 'N' THEN 0 WHEN a.progress_name <> 'MATERI' THEN 0 END) all_materi,
                                COUNT(CASE WHEN a.is_taken = 'Y' THEN 1 ELSE NULL END) progress_all,
                                COUNT(a.progress_name) all_progress,
                                SUM(d.count_score)/COUNT(d.count_score) score_feedback
                            FROM enroll_progress a
                            JOIN euclid.masterdata b ON b.NPK = a.npk
                            JOIN enroll_class c ON c.id = a.enroll_id
                            LEFT JOIN feed_back d ON d.enroll_id = a.enroll_id
                            WHERE YEAR(c.enroll_time) = '$tahun'
                            AND a.class_id = $training
                            GROUP BY a.enroll_id
                        )q1
                    LEFT JOIN v_current_steps qq ON qq.enroll_id = q1.enroll_id
                    ORDER BY q1.enroll_time DESC
            ")->result_array();
        } else {
            return $this->db->query("
                    SELECT q1.enroll_time, q1.npk, q1.nama, q1.plant, q1.nama_dept, q1.class_name, q1.nilai_pretest, q1.nilai_posttest, q1.nilai_assignment, q1.progress_materi, q1.all_materi,
                        CONCAT(q1.progress_materi,'/',q1.all_materi) progress_materi,
                        IFNULL(qq.progress_name,'SELESAI') enroll_status,
                        ROUND(q1.score_feedback,1) score_feedback
                    FROM (
                            SELECT a.enroll_id, a.npk, b.NAME nama, b.SUBAREA_NAME plant, b.UNIT_NAME nama_dept, a.class_name, DATE(c.enroll_time) enroll_time,
                                MAX(a.pretest_score) nilai_pretest,
                                MAX(a.posttest_score) nilai_posttest,
                                MAX(a.assignment_score) nilai_assignment,
                                (SELECT COUNT(bb.progress_name) FROM enroll_progress bb WHERE bb.enroll_id = a.enroll_id AND bb.progress_name = 'MATERI' AND bb.is_taken = 'Y') progress_materi,
                                (SELECT COUNT(bb.progress_name) FROM enroll_progress bb WHERE bb.enroll_id = a.enroll_id AND bb.progress_name = 'MATERI') all_materi,
                                -- SUM(CASE WHEN a.progress_name = 'MATERI' AND a.is_taken = 'Y' THEN 1 ELSE 0 END) progress_materi,
                                -- SUM(CASE WHEN a.progress_name = 'MATERI' AND a.is_taken = 'Y' THEN 1 WHEN a.progress_name = 'MATERI' AND a.is_taken = 'N' THEN 0 WHEN a.progress_name <> 'MATERI' THEN 0 END) all_materi,
                                COUNT(CASE WHEN a.is_taken = 'Y' THEN 1 ELSE NULL END) progress_all,
                                COUNT(a.progress_name) all_progress,
                                SUM(d.count_score)/COUNT(d.count_score) score_feedback
                            FROM enroll_progress a
                            JOIN euclid.masterdata b ON b.NPK = a.npk
                            JOIN enroll_class c ON c.id = a.enroll_id
                            LEFT JOIN feed_back d ON d.enroll_id = a.enroll_id
                            WHERE b.SUBAREA_NAME = '$plant'
                            AND YEAR(c.enroll_time) = '$tahun'
                            AND a.class_id = $training
                            GROUP BY a.enroll_id
                        )q1
                    LEFT JOIN v_current_steps qq ON qq.enroll_id = q1.enroll_id
                    ORDER BY q1.enroll_time DESC
            ")->result_array();
        }
    }

    public function get_apv_idp($status)
    {
        return $this->db->query("
            SELECT a.id, a.kode_request, GROUP_CONCAT(c.npk) npk, GROUP_CONCAT(c.nama) nama, 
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
            LEFT JOIN master_employee emp ON emp.npk = a.request_by
            WHERE a.status = $status
            group by a.kode_request
        ")->result_array();
    }

    public function get_apv_tna_hrd_step1()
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
                    (
                    CASE 
                        WHEN tna.status = 0 THEN 'Waiting Atasan 1'
                        WHEN tna.status = 2 THEN 'Waiting Atasan 2'
                        WHEN tna.status = 4 OR tna.status = 6 OR tna.status = 8 THEN 'Waiting HRD'
                        WHEN tna.status = 10 THEN 'Approved'
                    END
                    ) step_status
                FROM tna_request tna
                LEFT JOIN euclid.masterdata a ON a.NPK = tna.request_by
                WHERE tna.status = 4
                ORDER BY tna.id DESC
            ")->result_array();
    }

    public function get_report_tna_hrd()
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
                    (
                        CASE 
                            WHEN tna.status = 0 THEN 'Waiting Atasan 1'
                            WHEN tna.status = 2 THEN 'Waiting Atasan 2'
                            WHEN tna.status IN (4,6,8) THEN 'Waiting HRD'
                            WHEN tna.status = 10 THEN 'Approved'
                        END
                    ) step_status
                FROM tna_request tna
                LEFT JOIN euclid.masterdata a ON a.NPK = tna.request_by
                WHERE tna.status = 10
                ORDER BY start_date DESC
            ")->result_array();
    }

    public function get_resume_training($dept, $tahun, $plant)
    {
        return $this->db->query("SELECT YEAR(tr.creation_date) AS tahun, 
                                    tr.tgl_training, tr.nama_training, tre.npk, tre.nama,vme.SUBAREA_NAME, 
                                    tre.dept, tre.nilai_pretest, tre.nilai_posttest, tre.level_skill, tre.keterangan
                                FROM tna_report AS tr
                                INNER JOIN tna_report_employee AS tre ON tr.kode_transaksi = tre.kode_transaksi
                                INNER JOIN euclid.masterdata AS vme ON tre.nama = vme.NAME
                                WHERE YEAR(tr.creation_date) = $tahun 
                                    AND vme.SUBAREA_NAME = '$plant'
                                    AND tre.dept = '$dept'")->result_array();
    }

    public function get_report_tna_act($id)
    {
        if ($id == 'lap') {
            return $this->db->query("
                    SELECT 
                        tna.*, tnar.lampiran, a.NAME requester_name, a.UNIT_NAME requester_dept,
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
                        CASE 
                            WHEN tna.status = 0 THEN 'Waiting Atasan 1'
                            WHEN tna.status = 2 THEN 'Waiting Atasan 2'
                            WHEN tna.status = 4 OR tna.status = 6 OR tna.status = 8 THEN 'Waiting HRD'
                            WHEN tna.status = 10 THEN 'Approved'
                        END step_status,
                        case
                        when tnar.id IS NOT NULL then 
                            case
                                when tnar.`status` = 2 then 'Unduh Laporan'
                                ELSE 'Menunggu Persetujuan Ka. Dept. HRD'
                            END
                        ELSE 'Laporan Belum Dibuat'
                        END statusnya,
                        case
                        when tnar.id IS NOT NULL then tnar.status
                        ELSE 0
                        END status_id, tna.id id_tna
                    FROM tna_request tna 
                    LEFT JOIN users u ON u.npk = tna.request_by
                    LEFT JOIN euclid.masterdata a ON a.NPK = tna.request_by
                    LEFT JOIN tna_report tnar ON tna.kode_request = tnar.kode_request
                    WHERE tna.status = 10
                    and tnar.kode_transaksi is null
                    ORDER BY tna.id DESC
                ")->result_array();
        } elseif ($id == 'mon') {
            return $this->db->query("
                    SELECT q1.*
                    FROM (
                            SELECT tna.id, tnar.id id_tna, tnar.kode_transaksi, tna.kode_request,
                                CASE WHEN tna.class_name = 'lainnya' THEN tna.other_class END class_name, tna.start_date,
                                tnar.lampiran, a.NAME requester_name, a.UNIT_NAME requester_dept,
                            GROUP_CONCAT(aa.nama SEPARATOR '<br>') nama,
                            case
                                when tnar.`status` = 2 then 'Unduh Laporan'
                                ELSE 'Menunggu Persetujuan Ka. Dept. HRD'
                            END statusnya,
                            case
                                    when tnar.id IS NOT NULL then tnar.status
                                    ELSE 0
                            END status_id,
                            tna.type_process, tnar.tgl_training
                            FROM tna_request tna
                            LEFT JOIN users u ON u.npk = tna.request_by
                            LEFT JOIN euclid.masterdata a ON a.NPK = tna.request_by
                            JOIN tna_report tnar ON tna.kode_request = tnar.kode_request
                            JOIN tna_report_employee aa ON aa.kode_transaksi = tnar.kode_transaksi
                            WHERE tna.status = 10
                            GROUP BY tna.id
                            UNION ALL
                            SELECT a1.id, '-' id_tna, a1.kode_transaksi, a1.kode_request, a1.nama_training, DATE(a1.creation_date) start_date,
                                a1.lampiran, '-' requester_name, '-' requester_dept, GROUP_CONCAT(a2.nama SEPARATOR '<br>') nama,
                                case
                                when a1.`status` = 2 then 'Unduh Laporan'
                                ELSE 'Menunggu Persetujuan Ka. Dept. HRD'
                            END statusnya, 
                                    a1.status status_id,
                            '-' type_process,
                            a1.tgl_training
                            FROM tna_report a1
                            LEFT JOIN tna_report_employee a2 ON a2.kode_transaksi = a1.kode_transaksi
                            GROUP BY a1.id
                        )q1
                    ORDER BY q1.id DESC
                ")->result_array();
        }
    }

    public function get_report_tna_act_lap($where = null)
    {
        return $this->db->query("
            SELECT 
            tna.*,  tnar.lampiran,
            (
                select bb.nama
                from master_employee bb
                where bb.npk = tna.request_by
             ) requester_name,    (
                select bb.dept_old
                from master_employee bb
                where bb.npk = tna.request_by
             ) requester_dept,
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
                    WHEN tna.status = 4 OR tna.status = 6 OR tna.status = 8 THEN 'Waiting HRD Approval'
                    WHEN tna.status = 10 THEN 'Approved'
                END
            ) step_status,
            case
                when tnar.id IS NOT NULL then 
                    case
                        when tnar.`status` = 2 then 'Unduh Laporan'
                        ELSE 'Menunggu Persetujuan Ka. Dept. HRD'
                    END
                ELSE 'Laporan Belum Dibuat'
            END statusnya,
            case
                when tnar.id IS NOT NULL then tnar.status
                ELSE 0
            END status_id, tnar.id, tna.id id_tna
            FROM tna_request tna 
            LEFT join tna_report tnar ON tna.kode_request = tnar.kode_request
            WHERE tna.status = 10
            $where
            UNION ALL
            SELECT 
                a.id,a.kode_request, '-' request_by,'-' npk,'-' nama,NULL competence,'-' class_tipe,
                '-' class_category, '-' type_process, 'lainnya' class_name, a.nama_training other_class,
                '-' latar_belakang, '-'tujuan, '-'materi, a.lokasi lokasi, a.instruktur penyelenggara,a.instruktur trainer, 
                0 biaya, DATE(NOW()) start_date,DATE(NOW()) end_date,a.`status`, a.creation_date, NULL last_update_by_hrd,
                NULL double_approve, NULL lampiran, '-' requester_name,'-' requester_dept,
                (
                    SELECT REPLACE(GROUP_CONCAT(b.npk),',','<br>')
                    FROM tna_report_employee b
                    WHERE b.kode_transaksi = a.kode_transaksi
                ) npk,
                (
                    SELECT REPLACE(GROUP_CONCAT(b.nama),',','<br>')
                    FROM tna_report_employee b
                    WHERE b.kode_transaksi = a.kode_transaksi
                ) nama,
                10 step_status,
                        case
                            when a.id IS NOT NULL then 
                                case
                                    when a.`status` = 2 then 'Unduh Laporan'
                                    ELSE 'Menunggu Persetujuan Ka. Dept. HRD'
                                END
                            ELSE 'Laporan Belum Dibuat'
                        END statusnya,
                        case
                            when a.id IS NOT NULL then a.status
                            ELSE 0
                        END status_id, a.id, 0 tna_id
            FROM tna_report a
            WHERE a.kode_request = '-'
            where a.statusnya like 'Laporan Belum Dibuat'
            ORDER BY creation_date desc
        ")->result_array();
    }

    public function get_report_tna_app()
    {
        return $this->db->query("
            select sq1.*
            from(
                SELECT 
                tna.*,
                (
                    select bb.nama
                    from master_employee bb
                    where bb.npk = tna.request_by
                 ) requester_name,    (
                    select bb.dept_old
                    from master_employee bb
                    where bb.npk = tna.request_by
                 ) requester_dept,
                case
                    when tna.kode_request is null then tna.npk
                    else
                    (
                        select REPLACE(GROUP_CONCAT(bb.npk),',','<br>')
                        from tna_request_employee bb
                        where bb.kode_request = tna.kode_request
                    )
                end npk_group,
                case
                    when tna.kode_request is null then tna.nama
                    else
                    (
                        select REPLACE(GROUP_CONCAT(bb.nama),',','<br>')
                        from tna_request_employee bb
                        where bb.kode_request = tna.kode_request
                    )
                end nama_group,
                (
                    CASE 
                        WHEN tna.status = 0 THEN 'Waiting Div. Head Approval'
                        WHEN tna.status = 2 THEN 'Waiting DIC Approval'
                        WHEN tna.status = 4 OR tna.status = 6 OR tna.status = 8 THEN 'Waiting HRD Approval'
                        WHEN tna.status = 10 THEN 'Approved'
                    END
                ) step_status,
                case
                    when tnar.id IS NOT NULL then 
                        case
                            when tnar.`status` = 2 then 'Unduh Laporan'
                            ELSE 'Menunggu Persetujuan Ka. Dept. HRD'
                        END
                    ELSE 'Laporan Belum Dibuat'
                END statusnya,
                case
                    when tnar.id IS NOT NULL then tnar.status
                    ELSE 0
                END status_id
                FROM tna_request tna 
                LEFT join tna_report tnar ON tna.kode_request = tnar.kode_request
                WHERE tna.status = 10
            ) sq1
            join tna_report sq2 on sq1.kode_request = sq2.kode_request
            where sq2.status = 1
        ")->result_array();
    }

    public function export_data($id)
    {
        return $this->db->query("
            SELECT 
            tna.*,
            (
                CASE 
                    WHEN tna.status = 0 THEN 'WAITING DIVISION HEAD APPROVAL'
                    WHEN tna.status = 2 THEN 'WAITING DIRECTOR APPROVAL'
                    WHEN tna.status = 4 OR tna.status = 6 OR tna.status = 8 THEN 'WAITING HRD APPROVAL'
                    WHEN tna.status = 10 THEN 'APPROVED'
                END
            ) step_status,
            (
                select b.nama
                from master_employee b
                where b.npk = tna.request_by
            ) spv_name,
            (
                select b.nama
                from master_employee b
                where b.npk = tna.request_by
            ) kdept_name,
            (
                select 
                (
                    select c.nama
                    from master_employee c
                    where c.npk = b.kdiv
                )
                from master_employee b
                where b.npk = tna.request_by
            ) kdiv_name,
            (
                select 
                (
                    select c.nama
                    from master_employee c
                    where c.npk = b.dic
                )
                from master_employee b
                where b.npk = tna.request_by
            ) dic_name
            FROM tna_request tna 
            WHERE tna.id = $id
            order by tna.creation_date desc
        ")->result_array();
    }
    public function export_data_peserta($id)
    {
        return $this->db->query("
            select *
            from tna_request_employee a
            join master_employee b on a.npk = b.npk
            where a.kode_request = '$id'
            order by b.nama asc
        ")->result_array();
    }

    public function get_tna_monitoring()
    {
        return $this->db->query("
                SELECT 
                    tna.*, DATE(tna.creation_date) date_submit, a.NAME requester_name, a.UNIT_NAME requester_dept,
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
                        WHEN tna.status = 0 THEN 'Waiting Atasan 1'
                        WHEN tna.status = 2 THEN 'Waiting Atasan 2'
                        WHEN tna.status IN (4,6,8) THEN 'Waiting HRD'
                        WHEN tna.status = 10 THEN 'Approved'
                    END
                    ) step_status,
                    (
                        SELECT GROUP_CONCAT(aa.name)
                        FROM v_added_unit aa
                        WHERE aa.UNIT = CASE
                                            WHEN tna.status = 0 THEN b.LVL1
                                            WHEN tna.status = 2 THEN b.LVL2
                                        END
                    ) atasan
                FROM tna_request tna
                LEFT JOIN euclid.masterdata a ON a.NPK = tna.request_by
                LEFT JOIN v_approval b ON b.UNIT = a.UNIT
                WHERE tna.request_by IS NOT NULL
                ORDER BY tna.id DESC
            ")->result_array();
    }

    public function get_tna_monitoring_by_key($plant)
    {
        return $this->db->query("
            SELECT 
                tna.*, DATE(tna.creation_date) date_submit, a.NAME requester_name, a.UNIT_NAME requester_dept,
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
                    WHEN tna.status = 0 THEN 'Waiting Atasan 1'
                    WHEN tna.status = 2 THEN 'Waiting Atasan 2'
                    WHEN tna.status IN (4,6,8) THEN 'Waiting HRD'
                    WHEN tna.status = 10 THEN 'Approved'
                END
                ) step_status,
                (
                    SELECT GROUP_CONCAT(aa.name)
                    FROM v_added_unit aa
                    WHERE aa.UNIT = CASE
                                        WHEN tna.status = 0 THEN b.LVL1
                                        WHEN tna.status = 2 THEN b.LVL2
                                    END
                ) atasan
            FROM tna_request tna
            LEFT JOIN euclid.masterdata a ON a.NPK = tna.request_by
            LEFT JOIN v_approval b ON b.UNIT = a.UNIT
            WHERE a.SUBAREA_NAME = '$plant'
            ORDER BY tna.id DESC
        ")->result_array();
    }

    public function get_calendar_tna()
    {
        return $this->db->query("
            SELECT 
                tna.*
            FROM tna_request tna 
            WHERE tna.status = 10
        ")->result_array();
    }


    public function get_list_category()
    {
        return $this->db->query("
            SELECT 
                class_category listing
            FROM tna_request 
            GROUP BY class_category
        ")->result_array();
    }


    public function get_list_dept()
    {
        return $this->db->query("
            SELECT 
                dept_old listing
            FROM master_employee 
            GROUP BY dept_old
        ")->result_array();
    }


    public function get_list_plant()
    {
        return $this->db->query("
            SELECT CONCAT(a.AREA,' - (', a.SUBAREA_NAME,')') listing,
                a.SUBAREA_NAME value
            FROM euclid.masterdata a
            WHERE a.AREA IN ('INKO','PAKO')
            GROUP BY a.SUBAREA_NAME
        ")->result_array();
    }


    public function get_list_blasting()
    {
        return $this->db->query("
            SELECT c.npk, c.nama, c.no_tlp, a.*, COUNT(a.id_class) total_kelas FROM enroll_class a
            LEFT JOIN users b ON b.id = a.id_user
            LEFT JOIN master_employee c ON c.npk = b.npk
            WHERE a.status <> 4 AND c.npk IN ('180009','200014','210128','210131')
            GROUP BY a.id_user        
        ")->result_array();
    }


    public function list_monitoring_form()
    {
        return $this->db->query(
            "SELECT a.*, DATE(a.create_date) tgl, b.display_name pemohon,
                SUM(c.jml_peserta) jml_peserta, COUNT(c.id) jml_training,
                case 
                    when a.`status` = '1' then 'Waiting DIV'
                    when a.`status` = '2' then 'Approve DIV'
                    when a.status = '3' then 'Reject DIV'
                END status_form
            FROM form_kebutuhan_training a
            JOIN users b ON b.npk = a.npk
            JOIN form_kebutuhan_training_detail c ON c.code_txn = a.code_txn
            GROUP BY a.code_txn
            ORDER BY a.id DESC
        "
        )->result_array();
    }

    public function list_approval_form()
    {
        return $this->db->query(
            "SELECT c.id, b.jenis_training, c.judul_training, c.agenda, 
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
                    when a.status = 7 then 'Approve HRD Admin'
                    when a.status = 8 then 'Reject HRD Admin'
                    when a.status = 9 then 'Approve Dept HRD'
                    when a.status = 10 then 'Reject Dept HRD'
                    when a.status = 11 then 'Approve'
                    when a.status = 12 then 'Reject DIC HRD'
                    -- when a.status = 13 then 'Approve'
                END status_desc,
                a.id id_form
            FROM form_permintaan_training a
            JOIN form_kebutuhan_training b ON b.code_txn = a.code_txn
            JOIN form_kebutuhan_training_detail c ON c.id = a.id_form_detail
            WHERE a.`status` IN (4,5)
        "
        )->result_array();
    }

    public function list_permintaan_form()
    {
        return $this->db->query(
            "SELECT c.id, b.jenis_training, c.judul_training, c.agenda, 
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
                    when a.status = 7 then 'Approve HRD Admin'
                    when a.status = 8 then 'Reject HRD Admin'
                    when a.status = 9 then 'Approve Dept HRD'
                    when a.status = 10 then 'Reject Dept HRD'
                    when a.status = 11 then 'Approve'
                    when a.status = 12 then 'Reject DIC HRD'
                    -- when a.status = 13 then 'Approve'
                END status_desc
            FROM form_permintaan_training a
            JOIN form_kebutuhan_training b ON b.code_txn = a.code_txn
            JOIN form_kebutuhan_training_detail c ON c.id = a.id_form_detail
            ORDER BY a.id DESC
        "
        )->result_array();
    }

    public function get_pako_library()
    {
        return $this->db->query("SELECT * FROM pako_library")->result_array();
    }

    public function get_list_user()
    {
        return $this->db->query(
            "SELECT a.*, b.name
                    FROM mapping_user_library a
                    JOIN euclid.masterdata b ON b.NPK = a.npk
                    GROUP BY a.npk
                "
        )->result_array();
    }

    public function get_list_log_library($id_materi)
    {
        return $this->db->query(
            "SELECT a.*, b.*, c.name, c.unit_name dept, a.create_date time_seen
                    FROM log_user_library a
                    JOIN pako_library b ON b.id = a.id_materi
                    JOIN euclid.masterdata c ON c.NPK = a.npk
                    WHERE a.id_materi = $id_materi
                "
        )->result_array();
    }

    public function list_dept()
    {
        return $this->db->query("SELECT * FROM master_dept WHERE id <> 1")->result_array();
    }

    public function list_option_year()
    {
        return $this->db->query("SELECT YEAR(a.enroll_time) year FROM enroll_class a GROUP BY YEAR(a.enroll_time)")->result_array();
    }

    public function list_report_external($year, $class)
    {
        $class_id = !empty($class) ? $class : 'a.id_class';

        // return $this->db->query("
        //         SELECT q1.*, q2.nilai_pretest pretest, q2.nilai_posttest posttest, q2.nilai_assignment assignment
        //         FROM (
        //                 SELECT a.id, a.enroll_time , u.npk , u.display_name , a.id_class , b.class_name , d.nama_dept, pk.study
        //                 from pakopintar_prod.enroll_class a
        //                 join pakopintar_prod.learning_class b on b.id = a.id_class
        //                 join pakopintar_prod.users u on u.id = a.id_user
        //                 join pakopintar_prod.master_dept d on d.id = u.dept
        //                 LEFT JOIN employee_pakoclass pk ON pk.npk = u.npk
        //                 where u.is_access = 'EXTERNAL'
        //                 AND YEAR(a.enroll_time) = '$year'
        //             )q1
        //         JOIN
        //             (
        //                 SELECT
        //                 ep.enroll_id, ep.progress_name,
        //                 MAX(ep.pretest_score)  nilai_pretest,
        //                 MAX(ep.posttest_score)  nilai_posttest,
        //                 MAX(ep.assignment_score)  nilai_assignment
        //                 FROM enroll_progress ep
        //                 WHERE ep.progress_name IN ('PRETEST','POSTTEST','ASSIGNMENT')
        //                 GROUP BY ep.enroll_id
        //             ) q2
        //         ON q2.enroll_id = q1.id
        //     ")->result_array();

        return $this->db->query("
                SELECT q1.*, q2.nilai_pretest pretest, q2.nilai_posttest posttest, q2.nilai_assignment assignment,
                    q2.progress_materi, q2.all_materi, q2.clear_progress, q2.all_progress,
                    CONCAT(q2.progress_materi,'/',q2.all_materi) progress_materi,
                    IFNULL(q3.progress_name,'SELESAI') enroll_status,
                    ROUND((SUM(q4.count_score)/COUNT(q4.count_score)),1) score_feedback
                FROM (
                        SELECT a.id, a.enroll_time , u.npk , u.display_name , a.id_class , b.class_name , d.nama_dept, pk.study
                        FROM enroll_class a
                        JOIN learning_class b on b.id = a.id_class
                        JOIN users u on u.id = a.id_user 
                        JOIN master_dept d on d.id = u.dept
                        LEFT JOIN employee_pakoclass pk ON pk.npk = u.npk
                        WHERE u.is_access = 'EXTERNAL'
                        AND a.id_class = $class_id
                        AND YEAR(a.enroll_time) = '$year'
                    )q1
                JOIN
                (
                    SELECT
                        ep.enroll_id, ep.progress_name,
                        MAX(ep.pretest_score)  nilai_pretest,
                        MAX(ep.posttest_score)  nilai_posttest,
                        MAX(ep.assignment_score)  nilai_assignment,
                        SUM(CASE WHEN ep.progress_name = 'MATERI' AND ep.is_taken = 'Y' THEN 1 ELSE 0 END) progress_materi,
                        SUM(CASE WHEN ep.progress_name = 'MATERI' AND ep.is_taken = 'Y' THEN 1 WHEN ep.progress_name = 'MATERI' AND ep.is_taken = 'N' THEN 0 WHEN ep.progress_name <> 'MATERI' THEN 0 END) all_materi,
                            COUNT(CASE WHEN ep.is_taken = 'Y' THEN 1 ELSE NULL END) clear_progress,
                            COUNT(ep.progress_name) all_progress
                    FROM enroll_progress ep
                    GROUP BY ep.enroll_id
                ) q2 ON q2.enroll_id = q1.id
                LEFT JOIN v_current_steps q3 ON q3.enroll_id = q1.id
                LEFT JOIN feed_back q4 ON q4.enroll_id = q1.id
                GROUP BY q1.id
            ")->result_array();
    }

    public function get_all_trainer_this_class($id_class)
    {
        return $this->db->query("
                SELECT q1.trainer as npk, aa.display_name name
                FROM (
                        SELECT a.trainer
                        FROM learning_class a
                        WHERE a.id = $id_class
                        UNION ALL
                        SELECT b.npk
                        FROM setup_trainer_class b 
                        WHERE b.id_class = $id_class
                    )q1
                JOIN users aa ON aa.npk = q1.trainer
                GROUP BY q1.trainer
            ")->result_array();
    }

    public function list_sub_area()
    {
        return $this->db->query("SELECT a.* FROM euclid.masterdata a WHERE a.AREA <> 'PLDA' GROUP BY a.SUBAREA_NAME")->result_array();
    }


    public function kalender_json()
    {
        // $list_data = $this->get_list_tna2($param);
        $list_data = $this->db->query(" SELECT * 
								  FROM transaksi_class
								  ")->result_array();
        $v_arr = array();
        foreach ($list_data as $value) {
            $tmp = array(
                'title'         => $value['nama_training'],
                'start'         => $value['kurikulum'],
                'end'           => $value['sub_training'],
                'color'         => "#3646C9",
                'date'          => date('Y-m-d'),
                'textColor'     => '#fff',
                'description' => $value['sub_training']

            );
            array_push($v_arr, $tmp);
        }
        return json_encode($v_arr);
    }


    public function get_list_tna2()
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
            WHERE 
            tna.status >= 8 and tna.status != 99
            and year(tna.creation_date) >= 2023 and kode_request is not null 
        ")->result_array();
    }


    public function get_training_details($id_trx_class)
    {
        return $this->db->query("SELECT tc.*, b.semester FROM transaksi_class tc
        LEFT JOIN publish_class AS b ON tc.setup_id = b.id_publish
        WHERE tc.id_trx_class = '$id_trx_class'")->row_array();
    }

    public function update_training_details($id_trx_class, $data)
    {
        $this->db->where('id_trx_class', $id_trx_class);
        return $this->db->update('transaksi_class', $data);
    }

    public function get_publish_class_by_gol($p_gol)
    {
        // OPTION : 1-3, 4, 5

        $q_data = $this->db->query("
            SELECT 
                SQ1.category_name, 
                SQ1.group_golongan, 
                COUNT(1) qty
            FROM (
                SELECT
                    ac.class_name,
                    ac.category_name,
                    (CASE
                        WHEN kg.golongan LIKE '1%' OR kg.golongan LIKE '2%' OR kg.golongan LIKE '3%' THEN '1-3'
                        WHEN kg.golongan LIKE '4%' THEN '4'
                        WHEN kg.golongan LIKE '5%' OR kg.golongan LIKE '6%' THEN '5'
                    END) AS group_golongan
                FROM view_list_all_class ac
                LEFT JOIN map_kelas_golongan kg ON kg.id_class = ac.id
                GROUP BY 
                    ac.class_name,
                    ac.category_name,
                    (CASE
                        WHEN kg.golongan LIKE '1%' OR kg.golongan LIKE '2%' OR kg.golongan LIKE '3%' THEN '1-3'
                        WHEN kg.golongan LIKE '4%' THEN '4'
                        WHEN kg.golongan LIKE '5%' OR kg.golongan LIKE '6%' THEN '5'
                    END)
            ) SQ1
            WHERE SQ1.category_name IS NOT NULL 
                AND SQ1.group_golongan IS NOT NULL
                AND SQ1.group_golongan = '$p_gol'
            GROUP BY  
                SQ1.category_name, 
                SQ1.group_golongan
        ")->result_array();

        $data_label = array();
        $data_value = array();

        foreach ($q_data as $key => $value) {
            array_push($data_label, $value['category_name']);
            array_push($data_value, $value['qty']);
        }

        return array(
            'data_label' => "'" . implode("','", $data_label) . "'",
            'data_value' => implode(",", $data_value)
        );
    }

    public function get_enrollment_class_by_gol($p_gol)
    {
        // OPTION : 1-3, 4, 5

        $q_data = $this->db->query("
            SELECT
                sq2.category_name,
                sq2.group_golongan,
                SUM(enrolled) qty
            FROM (
            SELECT
                sq1.id,
                sq1.class_name,
                sq1.category_name,
                sq1.group_golongan,
                (SELECT COUNT(1) FROM enroll_class WHERE id_class = sq1.id ) enrolled

            FROM (
                SELECT
                    ac.id,
                    ac.class_name,
                    ac.category_name,
                    kg.golongan,
                    (CASE
                        WHEN kg.golongan LIKE '1%' OR kg.golongan LIKE '2%' OR kg.golongan LIKE '3%' THEN '1-3'
                        WHEN kg.golongan LIKE '4%' THEN '4'
                        WHEN kg.golongan LIKE '5%' OR kg.golongan LIKE '6%' THEN '5'
                    END)group_golongan
                FROM view_list_all_class ac
                LEFT JOIN map_kelas_golongan kg ON kg.id_class = ac.id

            ) sq1
            WHERE sq1.group_golongan = '$p_gol'
            GROUP BY 
                sq1.class_name,
                sq1.category_name,
                sq1.group_golongan ) sq2
            GROUP BY 
            sq2.category_name,
            sq2.group_golongan

        ")->result_array();

        $data_label = array();
        $data_value = array();

        foreach ($q_data as $key => $value) {
            array_push($data_label, $value['category_name']);
            array_push($data_value, $value['qty']);
        }

        return array(
            'data_label' => "'" . implode("','", $data_label) . "'",
            'data_value' => implode(",", $data_value)
        );
    }

    public function get_dojoHistory($month, $nama_plant, $nama_training)
    {
        return $this->db->query(
            "select ht.*, vmme.GRADE from history_training ht 
            left join euclid.masterdata vmme on ht.NPK = vmme.NPK
            WHERE ht.DATE_TIME_PENGAYAAN LIKE '$month%'
            and ht.plant = '$nama_plant'
            and ht.nama_training ='$nama_training'
            "
        )->result_array();
    }

    function get_data_package_materi($package_id)
    {
        return $this->db->query("
            select
                a.*,
                b.class_name,
                b.class_category,
                b.trainer,
                b.creation_date,
                b.is_publish
            from
                learning_package_detail a
            left join learning_class b on
                a.class_id = b.id
            where
                b.is_package = 'Y'
                and a.package_id = $package_id
        ")->result_array();
    }
    public function get_data_package($id = null)
    {
        if ($id === null) {
            $query = $this->db->query("
                SELECT 
                    a.id,
                    a.package_name,
                    c.display_name AS trainer_name,
                    a.created_date,
                    a.description,
                    a.dept,
                    a.trainer,
                    a.minimum_score,
                    COUNT(d.id) AS n_class
                FROM learning_package_hd a
                LEFT JOIN learning_package_detail b ON a.id = b.package_id
                LEFT JOIN learning_class d ON b.class_id = d.id AND d.is_package = 'Y'
                LEFT JOIN users c ON a.trainer = c.id
                GROUP BY 
                    a.id,
                    a.package_name,
                    c.display_name,
                    a.created_date,
                    a.description,
                    a.trainer,
                    a.dept,
                    a.minimum_score
                ORDER BY a.id
            ")->result_array();
        } else {
            $query = $this->db->query("
                    select
                        a.id,
                        a.package_name ,
                        c.display_name as trainer_name,
                        a.created_date,
                        a.description,
                        a.trainer,
                        a.dept,
                        a.minimum_score,
                        count(b.id) as n_class
                    from
                        learning_package_hd a
                    left join learning_package_detail b on
                        a.id = b.package_id
                    left join users c on
                        a.trainer = c.id
                    where
                        a.id = $id
                    group by
                        a.id,
                        a.package_name ,
                        c.display_name,
                        a.description,
                        a.trainer,
                        a.dept,
                        a.minimum_score,
                        a.created_date
                    order by
                        a.id
            ")->row_array();
        }
        return $query;
    }

    public function get_all_pdfs($search = null)
    {
        $this->db->select('*');
        $this->db->from('pdf_files');

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('judul', $search);
            $this->db->or_like('tags', $search);
            $this->db->group_end();
        }

        $this->db->order_by('created_at', 'DESC'); // urutkan dari terbaru
        return $this->db->get()->result();
    }


    public function insert_pdf($data)
    {
        return $this->db->insert('pdf_files', $data);
    }

    public function get_pdf_by_id($id)
    {
        return $this->db->get_where('pdf_files', ['id' => $id])->row();
    }

    public function update_views($id)
    {
        $this->db->set('views_count', 'views_count+1', FALSE);
        $this->db->where('id', $id);
        $this->db->update('pdf_files');
    }

    public function delete_pdf($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('pdf_files');
    }

    public function update_pdf($id, $data)
    {
        $this->db->where('id', $id);
        $this->db->update('pdf_files', $data);
    }

    public function search_pdf($keyword)
    {
        $this->db->like('judul', $keyword);
        $this->db->or_like('tags', $keyword);
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('pdf_files')->result();
    }

    public function get_all_glosa()
    {
        $this->db->distinct();
        $this->db->select('g.id_glosa, g.nama_glosarium, g.kata_kunci, g.detail_informasi, d.nama_dept AS dept_terkait, m.grade AS username_golongan, g.created_at');
        $this->db->from('glosa AS g');
        $this->db->join('master_dept AS d', 'g.dept_terkait = d.nama_dept', 'left');
        $this->db->join('euclid.masterdata AS m', 'g.username_golongan = m.grade', 'left');
        $this->db->order_by('g.id_glosa', 'DESC');
        return $this->db->get()->result();
    }

    // Ambil daftar department untuk dropdown
    public function get_departments()
    {
        return $this->db->get('master_dept')->result();
    }

    // Simpan data glosarium baru
    public function insert_glosa($data)
    {
        return $this->db->insert('glosa', $data);
    }

    public function getById($id_glosa)
    {
        return $this->db->get_where('glosa', ['id_glosa' => $id_glosa])->row();
    }

    public function delete($id_glosa)
    {
        return $this->db->delete('glosa', ['id_glosa' => $id_glosa]);
    }

    public function search_glosarium($keyword)
    {
        $this->db->like('nama_glosarium', $keyword);
        $this->db->or_like('kata_kunci', $keyword);
        $this->db->order_by('id_glosa', 'DESC');
        return $this->db->get('glosa')->result();
    }
}
