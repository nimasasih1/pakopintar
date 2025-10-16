
<?php $this->load->view('app/base/header');  ?>

<style type="text/css">
	tr.locked {
		opacity: .5;
		cursor: not-allowed;
	}
	tr.locked a {
		pointer-events: none;
	}

	.accordion .card > .card-header > .span-mode {
	    margin-left: auto;
	    margin-right: 10px;
	}

	.tb-accor-materi tr td:nth-child(2) {
		text-align: center;
	}

	.tb-accor-materi {
		margin-bottom: 0px;
	}

	.sub-header {
		-webkit-box-shadow: 2px 6px 15px 0px rgb(69 65 78 / 10%);
	    -moz-box-shadow: 2px 6px 15px 0px rgba(69, 65, 78, 0.1);
	    box-shadow: 2px 6px 15px 0px rgb(69 65 78 / 10%);
	    border: 0px;
	}
</style>

<div class="main-panel" >
	<div style="height:9%;"></div>
	<div class="bg-primary2">
		<div class="container text-white py-4">
			<div class="d-flexs align-items-centers">
				
				<div class="row">
					<div class=" col-lg-4">
						<div class="card">
							<div class="card-body p-3 text-center" style="padding: 0px !important;">
								<div style="display: block;width: 100%;height: 200px;overflow: hidden; border-radius: 6px;background-image: url('<?= base_url('uploads/class_cover/') . $detail_kelas['img'] ; ?>');background-size: cover;background-position: center;"></div>
							</div>
						</div>
					</div>
					<div class="col-lg-7" >
						<h1><?= $detail_kelas['class_name'] ?>	</h1>
						<h5><?= $detail_kelas['description'] ?></h5>
						<p>
							<?php
								foreach ($tag_aspek as $key => $value) {
									if ($value['id'] == 1) {
										echo "<span class='badge badge-warning mr-2'>".$value['nama_aspek']."</span>";
									}else if ($value['id'] == 2) {
										echo "<span class='badge badge-success mr-2'>".$value['nama_aspek']."</span>";
									}else if ($value['id'] == 3) {
										echo "<span class='badge badge-light mr-2'>".$value['nama_aspek']."</span>";
									}
								}
							?>
						</p>
						<h5 class="mt-3 "><i class="fas fa-users"></i> <?= $qty_enroll_class ?> Orang mengambil kelas ini</h5>
						<h2 style="color: #fff200;">
							<i class="fas fa-star"></i>
							<i class="fas fa-star"></i>
							<i class="fas fa-star"></i>
							<i class="fas fa-star"></i>
							<i class="fas fa-star"></i>

							<small style="color: #fff">(1 rating)</small>
						</h2>
						<p>
							<?php if(isset($enroll_detail)){

							 if ($enroll_detail['status'] == 1) { ?>
								Waiting Approval
							<?php } else if ($enroll_detail['status'] == 2 ) {?>
								<a href="<?= base_url('app/kelas/' . $enroll_id ) ?>" class="btn btn-lg btn-warning">Mulai Training</a>
							<?php } else if ($enroll_detail['status'] == 3) {?>
								<div class="progress">
								 	<div class="progress-bar" role="progressbar" style="width: 25%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">25%</div>
								</div>
							<?php } else if ($enroll_detail['status'] == 4) {?>
								finished
							<?php }

							} ?>
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="page-navs sub-header bg-white py-3 ">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-8">
					<div class="d-flex align-items-center">
						<div class="avatar-lg mr-3">
							<img src="http://<?=$_SERVER['HTTP_HOST']?>/foto_karyawan/<?=$detail_kelas['trainer']?>.png" onerror="this.onerror=null;this.src='<?= base_url() ?>/uploads/avatar/account.png';" alt="..." class="avatar-img rounded-circle">
						</div>
						<div>
							<h5 style="margin-bottom: 0px;"><b><a href="#"><?= $detail_kelas['nama_trainer'] ?></a></b></h5>
							<small class="text-muted">Trainer</small>
						</div>
					</div>
				</div>

			</div>
		</div>
	</div>
	
	<div class="container-fluid">
		<div class="page-inner" >
			<div class="row">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">Sylabus</div>
						<div class="card-body">
							<?= str_replace('
', '<br />', $detail_kelas['description2']) ?>
						</div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">Syarat Kelulusan</div>
						<div class="card-body">
							<div class="row">
								<div class="col-sm-6 col-lg-6">
									<div class="card p-3">
										<div class="d-flex align-items-center">
											<span class="stamp stamp-md bg-danger mr-3">
												<i class="fa fa-times"></i>
											</span>
											<div>
												<h5 class="mb-1"><b>Selesaikan Seluruh Materi</b></h5>
												<small class="text-muted">7 Video materi</small>
											</div>
										</div>
									</div>
								</div>

								<div class="col-sm-6 col-lg-6">
									<div class="card p-3">
										<div class="d-flex align-items-center">
											<span class="stamp stamp-md bg-danger mr-3">
												<i class="fa fa-times"></i>
											</span>
											<div>
												<h5 class="mb-1"><b>Selesaikan Post Test</b></h5>
												<small class="text-muted">Nilai minimum <b><?= $detail_kelas['quiz_minimum_score'] ?></b></small>
											</div>
										</div>
									</div>
								</div>
							</div>

							<div class="row">
								
								<div class="col-sm-6 col-lg-6">
									<div class="card p-3">
										<div class="d-flex align-items-center">
											<span class="stamp stamp-md bg-danger mr-3">
												<i class="fa fa-times"></i>
											</span>
											<div>
												<h5 class="mb-1"><b>Selesaikan Assignment</b></h5>
												<small class="text-muted">Upload file sesuai dengan assignment</small>
											</div>
										</div>
									</div>
								</div>

								<div class="col-sm-6 col-lg-6">
									<div class="card p-3">
										<div class="d-flex align-items-center">
											<span class="stamp stamp-md bg-danger mr-3">
												<i class="fa fa-times"></i>
											</span>
											<div>
												<h5 class="mb-1"><b>Berikan Feed Back</b></h5>
												<small class="text-muted">Tuliskan review rating kelas ini</small>
											</div>
										</div>
									</div>
								</div>
							</div>
							<!-- <div class="col-12 text-center">
								<?php if($check_enroll_class == 0){ ?>
									<form action="<?= base_url('app/enroll_class') ?>" method="POST">
										<input type="hidden" class="form-control" name="hd_id_class" value="<?=$id_class?>" required readonly>
										<input type="submit" class="btn btn-secondary mt-5 " value="Ambil Kelas" name="btn_enroll">
									</form>
								<?php }else{ ?>
									<button class="btn btn-md btn-secondary" disabled>Kelas Sudah Diambil</button>
								<?php } ?>
							</div> -->
						</div>
					</div>
				</div>
			</div>

		</div>
	</div>
</div>


<?php $this->load->view('app/base/base_js');  ?>

</body>
</html>