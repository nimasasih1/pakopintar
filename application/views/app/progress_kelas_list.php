
<?php $this->load->view('app/base/header');  ?>

<style type="text/css">
	.img-stat {
		
		height: 70px;
	}

	.child-class {
		display: block;
		width: 100%;
		height: 180px;
		overflow: hidden; 
		border-radius: 4px 4px 0px 0px;
		background-size: cover;
		background-position: center;
	}

	.child-class-title {
		padding: 10px;
		height: 35px;
		font-size: 15px;
		font-weight: bold;
		overflow: hidden;
		text-overflow: ellipsis;
		padding-bottom: 0px !important;
	}

	.child-class-mini-desc {
		padding: 10px;
		height: 40px;
		font-size: 11px;
		overflow: hidden;
		text-overflow: ellipsis;
		padding-bottom: 0px !important;
	}

	.card-child-class {
		padding: 0px !important;
	}
	.text-progress p {
		font-size: 10px;
	}

	.progress {
		/*margin-top: 5px;*/
	}

	.class-link,.class-link:hover {
		text-decoration: none !important;
		color: initial;
	}

	.tb-progress {
		font-size: 9px;
	}
</style>

<div class="main-panel">
<div style="height:10%;"></div>
	<div class="bg-primary2 pt-4 pb-5">
		<div class="container text-white py-2">
			<div class="d-flex align-items-center">
				<div class="mr-3">
					<h1 class="mb-3"><b>Progress Kelas</b></h1>
				</div>
			
			</div>
		</div>
	</div>


	
 
	<?php if(4>2) { ?>
	<div class="container mt--5">
		<div class="page-inner mt--3">
			
			<div class="row row-card-no-pd">
				<div class="col-sm-6 col-md-4">
					<div class="card card-stats card-round">
						<div class="card-body ">
							<div class="row">
								<div class="col-5 text-center">
									<img class="img-stat" src="<?= base_url() ?>/assets/img/ilustration/undraw_studying_s3l7.png">
								</div>
								<div class="col-7 col-stats">
									<div class="numbers">
										<p class="card-category">Kelas Aktif</p>
										<h4 class="card-title"><?= $count_progress['on_going_class'] ?></h4>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-sm-6 col-md-4">
					<div class="card card-stats card-round">
						<div class="card-body ">
							<div class="row">
								<div class="col-5 text-center">
									<img class="img-stat" src="<?= base_url() ?>/assets/img/ilustration/undraw_check_boxes_m3d0.png">
								</div>
								<div class="col-7 col-stats">
									<div class="numbers">
										<p class="card-category">Kelas Selesai</p>
										<h4 class="card-title"><?= $count_progress['finished_class'] ?></h4>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-sm-6 col-md-4">
					<div class="card card-stats card-round">
						<div class="card-body">
							<div class="row">
								<div class="col-5">
									<div class="col-5 text-center">
										<img class="img-stat" src="<?= base_url() ?>/assets/img/ilustration/undraw_certificate_343v.png">
									</div>
								</div>
								<div class="col-7 col-stats">
									<div class="numbers">
										<p class="card-category">Total Kelas</p>
										<h4 class="card-title"><?= $count_progress['total_class'] ?></h4>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>


			<div class="row mb-3">
				
				<div class="col-lg-12">
					<ul class="nav nav-pills nav-primary pull-right" style="background-color: #fff; padding: 0px;margin: 0px;">
						<li class="nav-item">
							<a class="nav-link " href="<?= base_url() ?>app/progress_kelas"><i class="fas fa-chalkboard-teacher mr-2"></i>Kelas Saya</a>
						</li>
						<li class="nav-item">
							<a class="nav-link active" href="#"><i class="fas fa-chart-bar mr-2"></i>Progress</a>
						</li>
						<li class="nav-item submenu">
							<a class="nav-link" href="<?= base_url() ?>app/suggestion"><i class="fas fa-star mr-2"></i>Rekomendasi <span class="badge badge-primary badge-pill">1</span></a>
						</li>
						
						
					</ul>
				</div>
				<!-- <div class="col-lg-3">
					<a href="#" class="btn btn-primary btn-border btn-block"><i class="fas fa-chart-line br-3"></i> Lihat Progress Keseluruhan</a>
				</div> -->
			</div>


			<div class="row">
				<div class="col-lg-12">
					<div class="card">	
						<div class="card-body">
							<table class="table table-bodered">
								<thead>
									<tr>
										<th>Nama Kelas</th>
										<th class="text-center">Progress</th>
										<th class="text-center">Nilai Pretest</th>
										<th class="text-center">Nilai Postest</th>
										<th class="text-center">Nilai Assignment</th>
										<th class="text-center">Mulai</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ($list_my_class as $key => $value) { ?>
									<tr>
										<td class="text-primary"><b><?= $value['class_name'] ?></b></td>
										<td class="text-center">
											<?php if($value['status'] == 2) { ?>
												<div class="progress">
	  												<div class="progress-bar tb-progress" role="progressbar" style="width: <?= $value['percentage'] ?>%;" aria-valuenow="<?= $value['percentage'] ?>" aria-valuemin="0" aria-valuemax="100"><?= $value['percentage'] ?>%</div>
												</div>
											<?php }else if($value['status'] == 4) { ?>
												<i class="fas fa-check-circle text-success"></i>
											<?php }else if($value['status'] == 1) { ?>
												Menunggu Approval
											<?php } ?>
										</td>
										<td class="text-center"><?= $value['nilai_pretest'] ?></td>
										<td class="text-center"><?= $value['nilai_posttest'] ?></td>
										<td class="text-center"><?= $value['nilai_assignment'] ?></td>
										<td class="text-center"><?php $value['creation_date'] ?></td>
									</tr>
									<?php 	} ?>
								</tbody>
							</table>
						</div>
					</div>	
				</div>
			</div>

			

			
			
			
		</div>
	</div>
	<?php } ?>
</div>


<?php $this->load->view('app/base/base_js');  ?>

</body>
</html>