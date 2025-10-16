
<?php $this->load->view('app/base/header');  ?>

<style type="text/css">
	
	.wrapper-soal {
		/*display: none;*/
	}

	#card_reupload {
		display: none;
	}
	.card {
        box-shadow: rgb(38, 57, 77) 0px 20px 30px -10px;
    }
</style>

<div class="main-panel">
<div style="height:7%;"></div>

	<div class="bg-primary2 pt-lg-4 pb-5">
		<div class="container text-white py-2">
			<div class="d-flex align-items-center">
				<!-- <div class="ml-auto">
					<a href="#" class="btn btn-info btn-round">Manage</a>
				</div> -->
			</div>
		</div>
	</div>

	<div class="container mt--5">
		<div class="page-inner mt--4">

			<center><h1 class="text-white mb-1">ASSIGNMENT</h1></center>
			<div class="row">
			<?php if($score_assignment['assignment_score'] == null){
				$n=1; foreach ($soal_assignment as $key => $value) { ?>
				<div class="col-lg-8 col-sm-12 col-md-12">
					<div class="row wrapper-soal" id="soal_1">
						<div class="col-md-12">

							<div class="card">
								<div class="card-header">Soal <b><?= $n ?></b></div>
								<div class="card-body">

									<div class="row">
										<div class="col-md-10 mb-3">
											<?php echo $value['kasus']; ?>
										</div>
									</div>
									
									<div class="row">
									<?php if ($value['soal_1'] != NULL) { ?>									
										<div class="col-sm-12 col-lg-12">
											<div class="card p-3 pilihan" kode_jawaban="A" no_soal="0" >
												<div class="d-flex align-items-center">
													<span class="stamp stamp-md bg-secondary mr-3">1</span>
													<div>
														<h5 class="mb-1"><?php echo $value['soal_1']; ?></h5>
													</div>
												</div>
											</div>
										</div>
									<?php } ?>
									<?php if ($value['soal_2'] != NULL) { ?>	
										<div class="col-sm-12 col-lg-12">
											<div class="card p-3 pilihan" kode_jawaban="B" no_soal="0" >
												<div class="d-flex align-items-center">
													<span class="stamp stamp-md bg-secondary mr-3">
														2
													</span>
													<div>
														<h5 class="mb-1"><?php echo $value['soal_2']; ?></h5>
													</div>
												</div>
											</div>
										</div>
									<?php } ?>

									</div>
								</div>
							</div>
						</div>
					</div>

					<?php $n++; } ?>
					<form method="post" enctype="multipart/form-data">

					<?php if (!isset($file_assignment)) { ?>

					<div class="card">
						<div class="card-body">
							Upload Jawaban <br>
							<input type="file" name="uplfile" class="form-control" accept=".pdf">
						</div>
						<div class="card-footer text-center">
							<center><input type="submit" class="btn btn-primary btn" name="Submit"></center>
						</div>
					</div>
					<?php }else{ ?>
					<div class="card card-stats card-warning card-round">
						<div class="card-body ">
							<div class="row">
								<div class="col-2">
									<div class="icon-big text-center">
										<i class="flaticon-success"></i>
									</div>
								</div>
								<div class="col-10 col-stats">
									File assignment sudah di submit. Silahkan kembali untuk melanjutkan ke Step Feedback ya.
								</div>
							</div>
						</div>
					</div>

					<div class="card" id="card_sukses">
						<div class="card-body">
							<div class="row">
								<div class="col-md-12 text-center">
									Belum yakin dengan jawaban kamu? Kamu bisa upload ulang jawaban assignment
									<center>
										<button type="button" class="btn btn-secondary btn-sm mt-3" id="btn_open_reupload">Reupload Jawaban</button>
									</center>

								</div>
							</div>
						</div>
					</div>

					<div class="card" id="card_reupload">
						<div class="card-body">
							Upload Ulang Jawaban <br>
							<input type="file" name="uplfile" class="form-control" accept=".pdf">
						</div>
						<div class="card-footer text-center">
							<center>
									<input type="submit" class="btn btn-primary btn" name="Submit" value="Upload">
									<button type="button" class="btn btn-secondary ml-2"  id="btn_close_reupload">Tutup</button>
							</center>
						</div>
					</div>
					<?php } ?>
					</form>
				</div>
				<div class="col-lg-4">
					<div class="card">
						<div class="card-header">
							<h3><i style="font-size: 30px !important;" class="fas fa-comments text-info"></i> <b>FORUM DISKUSI</b></h3>
							<small class="text-muted">Mulai Topik Diskusi <span class="text-primary"><i class="fas fa-arrow-down"></i></span></small>

							<div class="text-right">
								<a href='#modal-question' data-toggle="modal" class="btn btn-xs btn-primary"><i class="fas fa-comment-dots"></i> Ajukan Topik</a>
							</div>
						</div>
						<style>
							.text-sm{
								font-size: 9px !important;
							}
						</style>
						<div class="card-body">
							<div class="text-center mb-3">
								<span class="badge badge-primary">Riwayat Diskusi</span>
							</div>
							<hr width="50%">
							<?php foreach($list_discus as $com){ ?>
							<div class="row">
								<table style="table-layout: fixed !important; width: 100% !important">
									<tr>
										<td style="width: 30px !important;">
											<!-- <img class="avatar-img rounded-circle" style="width: 30px !important; height: 30px;" src="http://<?=$_SERVER['HTTP_HOST']?>/foto_karyawan/220163.png" onerror="this.onerror=null;this.src='<?= base_url() ?>/uploads/avatar/account.png';"> -->
											<img class="avatar-img rounded-circle" style="width: 30px !important; height: 30px;" src="http://<?=$_SERVER['HTTP_HOST']?>/foto_karyawan/<?=$com['npk']?>.png" onerror="this.onerror=null;this.src='<?= base_url() ?>/uploads/avatar/account.png';">
										</td>
										<td style="word-wrap: break-word !important;">
											<table>
												<tr>
													<td><small><b><?=$com['name'].$com['status']?></b></small></td>
												</tr>
												<tr>
													<td><span class="text-info text-sm"><?=$com['create_date']?></span></td>
												</tr>
												<tr>
													<td><span class="badge badge-success">Topik: <u><?= $com['topic'] ?></u></span></td>
												</tr>
											</table>
										</td>
										<td class="text-right">
											<button class="btn btn-sm btn-outline-primary btn-detail-comment" data-id="<?=$com['id']?>"><i class="fas fa-comments"></i> <?=$com['total_reply']?></button>
										</td>
									</tr>
								</table>
								<div class="ml-3">
									<p>"<?=$com['discus']?>"</p>
								</div>
							</div>
							<hr>
							<?php } ?>
							<!-- <small class="text-muted">Mulai Topik Diskusi <span class="text-primary"><i class="fas fa-arrow-down"></i></span></small>
							<div class="text-right">
								<a href='#modal-question' data-toggle="modal" class="btn btn-sm btn-primary"><i class="fas fa-comment-dots"></i> Ajukan Topik</a>
							</div> -->
						</div>
						<!-- <div class="card-footer">
						</div> -->
					</div>
				</div>
			<?php }else{ ?>
				<div class="col-12">
					<div class="card">
						<div class="card-body">
							<div class="row d-flex">
								<div class="col-lg-6 col-md-12 align-self-center">
									<div class="col-12 ml-auto mr-auto">
										<div class="col-12 text-center">
											<h5>Your score :</h5> <span class="badge badge-primary"><?= $score_assignment['assignment_score'] ?></span>
										</div>
										<img src="<?= base_url('assets/img/ilustration/undraw_project_completed_w0oq.png') ?>" alt="score" class="img-fluid">
									</div>
								</div>
								<div class="col-lg-6 col-md-12 align-self-center text-center">
									<div class="row">
										<div class="col-lg-6 mr-auto ml-auto">
											<div class="card">
												<img src="<?= base_url('assets/img/cover-file.jpg') ?>" alt="" class="card-img-top">
												<div class="card-body">
													<small><?= $score_assignment['name_files'] ?></small>
													<hr width="70%">
													<a class="btn btn-sm btn-rounded btn-primary" href="<?= base_url('app/download_assignment/'.$score_assignment['src_files']) ?>">Download</a>
													<br>
													<small class="text-muted" style="font-size:10px!important;">Download your file in here.</small>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-12">
									<p class="text-center text-lg">Feedback for your assignment from the trainer.</p>
									<hr width="70%">
									<!-- <textarea class="form-control" cols="30" rows="10" style="width: 100% !important;" readonly><?= $score_assignment['feedback'] ?></textarea> -->
									<h3 class="font-weight-bold text-center">" <?= $score_assignment['feedback'] ?> "</h3>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php } ?>

		</div>
	</div>
</div>


<div class="modal fade" id="modal-question">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<!-- <div class="modal-header">
				<span class="text-muted"></span>
			</div> -->
			<div class="modal-body">
				<div class="row">
					<div class="col-lg-6 text-center">
						<span class="badge badge-primary">Silakan ajukan pertanyaan anda dsini ya.</span>
						<img src="<?=base_url()?>/assets/img/question.jpg" class="img-fluid">
					</div>
					<div class="col-lg-6">
						<form action="<?= base_url('app/submit_question/'.$enroll_id) ?>" method="POST">
							<div class="form-group">
								<label for="topic">Topic</label>
								<input type="text" class="form-control" required name="topic" placeholder=".... " autocomplete="off">
							</div>
							<div class="form-group">
								<label for="discus">Diskusi</label>
								<textarea name="discus" cols="30" rows="10" class="form-control" required autocomplete="off" placeholder=".... "></textarea>
							</div>
							<div class="text-right">
								<button type="submit" class="btn btn-sm btn-primary"><i class="far fa-paper-plane"></i></button>
								<button class="btn btn-sm btn-outline" data-dismiss="modal">X</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>


<div class="modal fade" id="modal-detail-dicus">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
			<div class="modal-body" id="isi-discus">
				....
			</div>
		</div>
	</div>
</div>


<?php $this->load->view('app/base/base_js');  ?>

<script>
	$('#btn_open_reupload').click(function(e){
		$('#card_reupload').css('display','block');
		$('#card_sukses').css('display','none');
	});

	$('#btn_close_reupload').click(function(e){
		$('#card_reupload').css('display','none');
		$('#card_sukses').css('display','block');
	});
</script>

<script>
	<?php if($this->session->flashdata('success')!=null){ ?>
		swal('Success','<?= $this->session->flashdata('success') ?>','success');
	<?php }elseif($this->session->flashdata('error')!=null){ ?>
		swal('Ups.','<?= $this->session->flashdata('error') ?>','error');
	<?php } ?>
</script>

<script>
	// setInterval(function(){
	// 	$.ajax({
	// 		url: "<?=base_url('app/ajax_check_submit')?>",
	// 		dataType: "JSON",
	// 		success: function(result){
	// 			console.log(result);
	// 		}
	// 	});
	// }, 1000);
</script>

<script>
	$('.btn-detail-comment').click(function(){
		var id_discus = $(this).attr('data-id');

		$('#modal-detail-dicus').modal('show');
		$('#isi-discus').load("<?= base_url('app/detail_discus_forum/') ?>"+id_discus);
	});
</script>
	
</body>
</html>