
<?php $this->load->view('app/base/header');  ?>

<style type="text/css">
	.pilihan:hover {
		background-color: #74b9ff;
		cursor: pointer;
	}

	.wrapper-soal {
		/*display: none;*/
	}
</style>

<div class="main-panel">
<div style="height:10%;"></div>
	<div class="bg-primary2 pt-4 pb-5">
		<div class="container text-white py-2">
			<div class="d-flex align-items-center">
				
				<!-- <div class="ml-auto">
					<a href="#" class="btn btn-info btn-round">Manage</a>
				</div> -->
			</div>
		</div>
	</div>

	<div class="container mt--5">
		<div class="page-inner mt--3">
			
			<h1 class="text-white">FEED BACK</h1>

			

			<?php if ($is_feedback =='Y')  { ?>
			
				<div class="row">
					<div class="col-md-8 offset-md-2 mt-3">
						<div class="card">
							<div class="card-body">
								<div class="row">
									<div class="col-md-6 offset-md-3">
										<img src="<?= base_url('assets/img/test_success.png') ?>" style="width: 100%;">
									</div>
								</div>
								<center>
									
									<h1 style="font-weight: bold;font-size: 70px;">Thank you</h1>
									<h4 class="text-muted" style="margin-left: 10%;margin-right: 10%;"><b>Terima kasih sudah memberikan feed back pada kelas ini. Feed back dari kamu akan sangat membantu kami untuk menjadi lebih baik <i class="fas fa-heart text-danger"></i> </b></h4>
									
								</center>
							</div>
						</div>
					</div>
				</div>

			<?php }else{ ?>
				<form method="POST">
					<div class="card">
						<div class="card-header">
							Feed Back Materi
						</div>
						<div class="card-body">
							<div class="alert alert-warning" role="alert">
							  <p><b>Petunjuk Pengisian Feedback</b><br>Berikan nilai pada masing-masing pernyataan berikut :</p>
								1 = Buruk Sekali <br>
								2 = Buruk<br>
								3 = Baik<br>
								4 = Baik Sekali<br>
								5 = Istimewa
							</div>
							
							<div class="form-group">
							    <label>1. Apakah materi yang disampaikan dirasa cukup memenuhi kebutuhan anda di lapangan?</label>
							    <div class="form-check">
									<label class="form-radio-label">
										<input class="form-radio-input" type="radio" name="fb_materi_1" value="1"  required>
										<span class="form-radio-sign">1</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_materi_1" value="2" required>
										<span class="form-radio-sign">2</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_materi_1" value="3" required>
										<span class="form-radio-sign">3</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_materi_1" value="4" required>
										<span class="form-radio-sign">4</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_materi_1" value="5" required>
										<span class="form-radio-sign">5</span>
									</label>
								</div>
							</div>

							<div class="form-group">
							    <label>2. Menurut anda apakah materi yang disampaikan sudah sesuai dengan tujuan training?</label>
							    <div class="form-check">
									<label class="form-radio-label">
										<input class="form-radio-input" type="radio" name="fb_materi_2" value="1"  required>
										<span class="form-radio-sign">1</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_materi_2" value="2" required>
										<span class="form-radio-sign">2</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_materi_2" value="3" required>
										<span class="form-radio-sign">3</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_materi_2" value="4" required>
										<span class="form-radio-sign">4</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_materi_2" value="5" required>
										<span class="form-radio-sign">5</span>
									</label>
								</div>
							</div>

							<div class="form-group">
							    <label>3. Bagaimana pemahaman anda terhadap materi yang di sampaikan?</label>
							    <div class="form-check">
									<label class="form-radio-label">
										<input class="form-radio-input" type="radio" name="fb_materi_3" value="1"  required>
										<span class="form-radio-sign">1</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_materi_3" value="2" required>
										<span class="form-radio-sign">2</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_materi_3" value="3" required>
										<span class="form-radio-sign">3</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_materi_3" value="4" required>
										<span class="form-radio-sign">4</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_materi_3" value="5" required>
										<span class="form-radio-sign">5</span>
									</label>
								</div>
							</div>

							<div class="form-group">
							    <label>4. Apakah durasi waktu training sudah sesuai ?</label>
							    <div class="form-check">
									<label class="form-radio-label">
										<input class="form-radio-input" type="radio" name="fb_materi_4" value="1"  required>
										<span class="form-radio-sign">1</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_materi_4" value="2" required>
										<span class="form-radio-sign">2</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_materi_4" value="3" required>
										<span class="form-radio-sign">3</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_materi_4" value="4" required>
										<span class="form-radio-sign">4</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_materi_4" value="5" required>
										<span class="form-radio-sign">5</span>
									</label>
								</div>
							</div>

							<div class="form-group">
							    <label>5. Bagaimana pemahaman anda dengan materi secara keseluruhan?</label>
							    <div class="form-check">
									<label class="form-radio-label">
										<input class="form-radio-input" type="radio" name="fb_materi_5" value="1"  required>
										<span class="form-radio-sign">1</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_materi_5" value="2" required>
										<span class="form-radio-sign">2</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_materi_5" value="3" required>
										<span class="form-radio-sign">3</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_materi_5" value="4" required>
										<span class="form-radio-sign">4</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_materi_5" value="5" required>
										<span class="form-radio-sign">5</span>
									</label>
								</div>
							</div>

							<div class="form-group">
							    <label>6. Apakah anda menyukai materi training?</label>
							    <div class="form-check">
									<label class="form-radio-label">
										<input class="form-radio-input" type="radio" name="fb_materi_6" value="1"  required>
										<span class="form-radio-sign">1</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_materi_6" value="2" required>
										<span class="form-radio-sign">2</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_materi_6" value="3" required>
										<span class="form-radio-sign">3</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_materi_6" value="4" required>
										<span class="form-radio-sign">4</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_materi_6" value="5" required>
										<span class="form-radio-sign">5</span>
									</label>
								</div>
							</div>

							<div class="form-group">
							    <label>7. Berikan masukan untuk materi training</label>
							    <textarea class="form-control" rows="4" name="fb_materi_suggestion_1" required></textarea>
							</div>

						</div>
					</div>

					<div class="card">
						<div class="card-header">
							Feed Back Untuk Trainer
						</div>
						<div class="card-body">
							<div class="alert alert-warning" role="alert">
							  <p><b>Petunjuk Pengisian Feedback</b><br>Berikan nilai pada masing-masing pernyataan berikut :</p>
								1 = Buruk Sekali <br>
								2 = Buruk<br>
								3 = Baik<br>
								4 = Baik Sekali<br>
								5 = Istimewa
							</div>
							
							<div class="form-group">
							    <label>1. Bagaimana instruktur saat menyampaikan materi dan dalam memberikan tanggapan?</label>
							    <div class="form-check">
									<label class="form-radio-label">
										<input class="form-radio-input" type="radio" name="fb_trainer_1" value="1"  required>
										<span class="form-radio-sign">1</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_trainer_1" value="2" required>
										<span class="form-radio-sign">2</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_trainer_1" value="3" required>
										<span class="form-radio-sign">3</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_trainer_1" value="4" required>
										<span class="form-radio-sign">4</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_trainer_1" value="5" required>
										<span class="form-radio-sign">5</span>
									</label>
								</div>
							</div>

							<div class="form-group">
							    <label>2. Pengelolaan kelas</label>
							    <div class="form-check">
									<label class="form-radio-label">
										<input class="form-radio-input" type="radio" name="fb_trainer_2" value="1"  required>
										<span class="form-radio-sign">1</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_trainer_2" value="2" required>
										<span class="form-radio-sign">2</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_trainer_2" value="3" required>
										<span class="form-radio-sign">3</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_trainer_2" value="4" required> 
										<span class="form-radio-sign">4</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_trainer_2" value="5" required>
										<span class="form-radio-sign">5</span>
									</label>
								</div>
							</div>

							<div class="form-group">
							    <label>3. Apakah trainer menguasai materi?</label>
							    <div class="form-check">
									<label class="form-radio-label">
										<input class="form-radio-input" type="radio" name="fb_trainer_3" value="1"  required>
										<span class="form-radio-sign">1</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_trainer_3" value="2" required>
										<span class="form-radio-sign">2</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_trainer_3" value="3" required>
										<span class="form-radio-sign">3</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_trainer_3" value="4" required>
										<span class="form-radio-sign">4</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_trainer_3" value="5" required>
										<span class="form-radio-sign">5</span>
									</label>
								</div>
							</div>

							<div class="form-group">
							    <label>4. Apakah anda menyukai cara penyampaian trainer?</label>
							    <div class="form-check">
									<label class="form-radio-label">
										<input class="form-radio-input" type="radio" name="fb_trainer_4" value="1"  required>
										<span class="form-radio-sign">1</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_trainer_4" value="2" required>
										<span class="form-radio-sign">2</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_trainer_4" value="3" required>
										<span class="form-radio-sign">3</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_trainer_4" value="4" required>
										<span class="form-radio-sign">4</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_trainer_4" value="5" required>
										<span class="form-radio-sign">5</span>
									</label>
								</div>
							</div>
							
							<div class="form-group">
							    <label>5. Berikan masukan untuk materi trainer</label>
							    <textarea class="form-control" rows="4" name="fb_trainer_suggestion_1" required></textarea>
							</div>


						</div>
						
					</div>

					<div class="card">
						<div class="card-header">
							Feed Back Untuk Media Training
						</div>
						<div class="card-body">
							<div class="alert alert-warning" role="alert">
							  <p><b>Petunjuk Pengisian Feedback</b><br>Berikan nilai pada masing-masing pernyataan berikut :</p>
								1 = Buruk Sekali <br>
								2 = Buruk<br>
								3 = Baik<br>
								4 = Baik Sekali<br>
								5 = Istimewa
							</div>
							
							<div class="form-group">
							    <label>1. Apakah anda mengalami kesulitan dalam mencoba media training?</label>
							    <div class="form-check">
									<label class="form-radio-label">
										<input class="form-radio-input" type="radio" name="fb_media_1" value="1"  required>
										<span class="form-radio-sign">1</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_media_1" value="2" required>
										<span class="form-radio-sign">2</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_media_1" value="3" required>
										<span class="form-radio-sign">3</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_media_1" value="4" required>
										<span class="form-radio-sign">4</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_media_1" value="5" required>
										<span class="form-radio-sign">5</span>
									</label>
								</div>
							</div>

							<div class="form-group">
							    <label>2. Apakah media yang digunakan efektif untuk menyampaikan materi?</label>
							    <div class="form-check">
									<label class="form-radio-label">
										<input class="form-radio-input" type="radio" name="fb_media_2" value="1"  required>
										<span class="form-radio-sign">1</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_media_2" value="2" required>
										<span class="form-radio-sign">2</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_media_2" value="3" required>
										<span class="form-radio-sign">3</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_media_2" value="4" required>
										<span class="form-radio-sign">4</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_media_2" value="5" required>
										<span class="form-radio-sign">5</span>
									</label>
								</div>
							</div>

							<div class="form-group">
							    <label>3. Apakah media yang digunakan sudah sesuai?</label>
							    <div class="form-check">
									<label class="form-radio-label">
										<input class="form-radio-input" type="radio" name="fb_media_3" value="1"  required>
										<span class="form-radio-sign">1</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_media_3" value="2" required>
										<span class="form-radio-sign">2</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_media_3" value="3" required>
										<span class="form-radio-sign">3</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_media_3" value="4" required>
										<span class="form-radio-sign">4</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_media_3" value="5" required>
										<span class="form-radio-sign">5</span>
									</label>
								</div>
							</div>

							<div class="form-group">
							    <label>4. Apakah anda menyukai media pako pintar dan video training ini?</label>
							    <div class="form-check">
									<label class="form-radio-label">
										<input class="form-radio-input" type="radio" name="fb_media_4" value="1"  required>
										<span class="form-radio-sign">1</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_media_4" value="2" required>
										<span class="form-radio-sign">2</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_media_4" value="3" required>
										<span class="form-radio-sign">3</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_media_4" value="4" required>
										<span class="form-radio-sign">4</span>
									</label>
									<label class="form-radio-label ml-3">
										<input class="form-radio-input" type="radio" name="fb_media_4" value="5" required>
										<span class="form-radio-sign">5</span>
									</label>
								</div>
							</div>

							<div class="form-group">
							    <label>5. Berikan masukan untuk media training ini</label>
							    <textarea class="form-control" rows="4" name="fb_media_suggestion_1" required></textarea>
							</div>


						</div>
						<div class="card-footer">
							<center><input class="btn btn-primary" type="submit" name="Submit" value="Submit Feedback"></center>
						</div>
					</div>
				</form>
			<?php } ?>

		</div>
	</div>
</div>

<?php $this->load->view('app/base/base_js');  ?>
<script>
	$(document).ready(function(){
		<?php if($this->session->flashdata('success') != null){ ?>
			swal('Success','<?= $this->session->flashdata('success') ?>','success');
		<?php }elseif($this->session->flashdata('error') != null){ ?>
			swal('Error','<?= $this->session->flashdata('error') ?>','error');
		<?php } ?>
	});
</script>

</body>
</html>