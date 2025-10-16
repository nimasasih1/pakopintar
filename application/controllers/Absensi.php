<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Absensi extends CI_Controller
{
     public function __construct()
     {
          parent::__construct();
          $this->load->helper('url');
          $this->load->model('admin_model');
          $this->load->model('app_model');
          $this->load->library('upload');
          $this->load->library('email');
          $this->load->library('excel');

          // if (empty($this->session->userdata('sess_userdata_pakopintar'))) {
          // 	redirect(base_url('auth/login'));
          // }
     }


     public function index()
     {
          $data['title'] = 'Absensi';
          // $data['all_data'] = json_encode($this->admin_model->get_all_data());
          $this->load->view('absen/absensi_v1', $data);
     }


     public function get_user_by_npk()
     {
          $npk = $this->input->post('npk');
          $data = $this->db->query("SELECT * FROM euclid.masterdata WHERE npk = '$npk' ")->row_array();
          echo json_encode($data);
     }

     public function get_training_by_jenis()
     {

          if ($this->input->is_ajax_request()) {
               $jenis = $this->input->post('jenis_training');

               // Bersihkan input untuk mencegah SQL Injection
               $jenis = $this->db->escape_str($jenis);
               $data = $this->db->query(" SELECT DISTINCT nama_training, start_date, end_date  FROM transaksi_class  WHERE jenis_training = '$jenis'")->result_array();
               echo json_encode($data);
          } else {
               show_error('No direct script access allowed');
          }
     }

     public function get_training_by_jenis_and_nama()
     {
          $nama_training = $this->input->post('nama_training');

          $nama_training = $this->db->escape_str($nama_training);
          $data = $this->db->query(" SELECT setup_id, npk, nama_user, start_date, end_date FROM transaksi_class WHERE nama_training = '$nama_training' ")->result_array();
          // Return the data as JSON
          echo json_encode($data);
     }


     public function submit_absensi2()
     {
          $today = date('Y-m-d');
          $id_training = $this->input->post('id_training');
          $lastday = $this->input->post('lastTrainingDay');
          // Data Feedback
          // media
          $mq1 = $this->input->post('media1');
          $mq2 = $this->input->post('media2');
          $mq3 = $this->input->post('media3');
          $mqs = $this->input->post('suggestion1');
          //trainer
          $tq1 = $this->input->post('trainer1');
          $tq2 = $this->input->post('trainer2');
          $tq3 = $this->input->post('trainer3');
          $tqs = $this->input->post('suggestion2');
          //materi
          $oq1 = $this->input->post('materi1');
          $oq2 = $this->input->post('materi2');
          $oq3 = $this->input->post('materi3');
          $oq4 = $this->input->post('materi4');
          $oqs1 = $this->input->post('suggestion3');
          $oqs2 = $this->input->post('suggestion4');
          //fasilitas
          $fq1 = $this->input->post('fasilitas1');
          $fq2 = $this->input->post('fasilitas2');
          $fq3 = $this->input->post('fasilitas3');
          $fq4 = $this->input->post('fasilitas4');
          $fq5 = $this->input->post('fasilitas5');
          $fqs = $this->input->post('suggestion5');
          // management program
          $mpq1 = $this->input->post('mp1');
          $mpq2 = $this->input->post('mp2');
          $mpq3 = $this->input->post('mp3');
          $mpqs = $this->input->post('suggestion6');
          // rata rata feedback
          $avg_feedback = ($mq1 + $mq2 + $mq3 + $tq1 + $tq2 + $tq3 + $oq1 + $oq2 + $oq3 + $oq4 + $fq1 + $fq2 + $fq3 + $fq4 + $fq5 + $mpq1 + $mpq2 + $mpq3) / 18;

          // Ambil data lain dari form
          $id_training = $this->input->post('id_training');
          $npk = $this->input->post('npk');
          $username = $this->input->post('username');
          $jenis_training = $this->input->post('jenis_training');
          $nama_training = $this->input->post('nama_training');
          $confirm = $this->input->post('confirm');
          $photo = $this->input->post('photo');

          if ($today != $lastday) {
               foreach ($username as $key => $value) {
                    // Periksa apakah sudah absen sebelumnya pada hari ini dan nama training yang sama
                    $check_absensi = $this->db->get_where('transaksi_absensi', array(
                         'npk' => $npk[$key],
                         'nama_training' => $nama_training,
                         'creation_date >=' => date('Y-m-d 00:00:00'),
                         'creation_date <=' => date('Y-m-d 23:59:59')
                    ))->row();

                    if (!$check_absensi) {
                         // Data untuk diinsert
                         $data = array(
                              'npk' => $npk[$key],
                              'id_training' => $id_training,
                              'nama_user' => $username[$key],
                              'jenis_training' => $jenis_training,
                              'nama_training' => $nama_training,
                              'konfirmasi' => $confirm[$key],
                              'dokumentasi' => $photo,
                              'creation_date' => date('Y-m-d H:i:s'),
                         );

                         // Simpan data ke database
                         $insert = $this->db->insert('transaksi_absensi', $data);
                         $absen_id = $this->db->insert_id();
                         if (!$insert) {
                              echo "Gagal insert data: " . print_r($data, true);
                         }
                    } else {
                         echo "<script>alert('Maaf, Anda sudah absen untuk training ini hari ini.');</script>";
                    }
               }


               if (!empty($_FILES['dokumentasi']['name'])) {
                    $config['upload_path'] = './uploads/attachment_dokuments/';
                    $config['allowed_types'] = '*';
                    $config['overwrite']          = true;
                    $config['upload_max_size'] = 2048;
                    //tentukan nama berdasarkan jenis training
                    if ($jenis_training == 'EKSTERNAL') {
                         $config['file_name'] = 'dok_ext' . date('Ymd');
                    } elseif ($jenis_training == 'INTERNAL') {
                         $config['file_name'] = 'dok_int' . date('Ymd');
                    } else {
                         $config['file_name'] = 'Undefined' . date('Ymd');
                    }
                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('dokumentasi')) {
                         $upload_data = $this->upload->data();
                         $file_data = array(
                              'id_training' => $id_training,
                              'absensi_id' => $absen_id,
                              'file_path' => $upload_data['file_name'],
                              'creation_date' => date('Y-m-d H:i:s')
                         );

                         $insert = $this->db->insert('transaksi_dokumentasi', $file_data);
                         $update = $this->db->query("UPDATE transaksi_class SET dokumentasi = '" . $upload_data['file_name'] . "' WHERE setup_id = '$id_training'");

                         if (!$insert) {
                              echo "Gagal insert data: " . print_r($data, true);
                         }
                    } else {
                         echo $this->upload->display_errors();
                    }
               }
          } elseif ($today == $lastday && $avg_feedback != 0) {
               foreach ($username as $key => $value) {
                    // Periksa apakah sudah absen sebelumnya pada hari ini dan nama training yang sama
                    $check_absensi = $this->db->get_where('transaksi_absensi', array(
                         'npk' => $npk[$key],
                         'nama_training' => $nama_training,
                         'creation_date >=' => date('Y-m-d 00:00:00'),
                         'creation_date <=' => date('Y-m-d 23:59:59')
                    ))->row();

                    if (!$check_absensi) {
                         // Data untuk diinsert
                         $data = array(
                              'npk' => $npk[$key],
                              'id_training' => $id_training,
                              'nama_user' => $username[$key],
                              'jenis_training' => $jenis_training,
                              'nama_training' => $nama_training,
                              'konfirmasi' => $confirm[$key],
                              'MQ1' => $mq1, 'MQ2' => $mq2, 'MQ3' => $mq3, 'MQS' => $mqs,
                              'TQ1' => $tq1, 'TQ2' => $tq2, 'TQ3' => $tq3, 'TQS' => $tqs,
                              'OQ1' => $oq1, 'OQ2' => $oq2, 'OQ3' => $oq3, 'OQ4' => $oq4, 'OQS1' => $oqs1, 'OQS2' => $oqs2,
                              'FQ1' => $fq1, 'FQ2' => $fq2, 'FQ3' => $fq3, 'FQ4' => $fq4, 'FQ5' => $fq5, 'FQS' => $fqs,
                              'MPQ1' => $mpq1, 'MPQ2' => $mpq2, 'MPQ3' => $mpq3, 'MPQS' => $mpqs,
                              'avg_feedback' => $avg_feedback,
                              'dokumentasi' => $photo,
                              'creation_date' => date('Y-m-d H:i:s'),
                         );

                         // Simpan data ke database
                         $insert = $this->db->insert('transaksi_absensi', $data);
                         $absen_id = $this->db->insert_id();
                         if (!$insert) {
                              echo "Gagal insert data: " . print_r($data, true);
                         }

                         if ($avg_feedback != 0) {
                              $this->db->query("UPDATE transaksi_class SET is_feedback = 'Y', date_feedback = NOW() WHERE setup_id = '$id_training'");
                         }
                    } else {
                         echo "<script>alert('Maaf, Anda sudah absen untuk training ini hari ini.');</script>";
                    }
               }

               if (!empty($_FILES['dokumentasi']['name'])) {
                    $config['upload_path'] = './uploads/attachment_dokuments/';
                    $config['allowed_types'] = '*';
                    $config['overwrite']          = true;
                    $config['upload_max_size'] = 2048;
                    //tentukan nama berdasarkan jenis training
                    if ($jenis_training == 'EKSTERNAL') {
                         $config['file_name'] = 'dok_ext_' . date('Ymd');
                    } elseif ($jenis_training == 'INTERNAL') {
                         $config['file_name'] = 'dok_int_' . date('Ymd');
                    } else {
                         $config['file_name'] = 'Undefined' . date('Ymd');
                    }
                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('dokumentasi')) {
                         $upload_data = $this->upload->data();
                         $file_data = array(
                              'id_training' => $id_training,
                              'absensi_id' => $absen_id,
                              'file_path' => $upload_data['file_name'],
                              'creation_date' => date('Y-m-d H:i:s')
                         );

                         $insert = $this->db->insert('transaksi_dokumentasi', $file_data);
                         $update = $this->db->query("UPDATE transaksi_class SET dokumentasi = '" . $upload_data['file_name'] . "' WHERE setup_id = '$id_training'");
                         if (!$insert) {
                              echo "Gagal insert data: " . print_r($data, true);
                         }
                    } else {
                         echo $this->upload->display_errors();
                    }
               }
          }

          if ($insert || $update) {
               echo "<script>alert('Berhasil insert data ke database');
               window.location.href='" . base_url('absensi') . "';</script>";
          } else {
               echo "<script>alert('BELUM ISI FEEDBACK!!');
               window.location.href='" . base_url('absensi') . "';</script>";
          }

          if ($update) {
               echo "<script>alert('Berhasil update data ke database');
               window.location.href='" . base_url('absensi') . "';</script>";
          } else {
               echo "<script>alert('GAGAL update data ke database');
               window.location.href='" . base_url('absensi') . "';</script>";
          }
     }
}
