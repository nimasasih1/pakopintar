
<?php $this->load->view('app/base/header');  ?>

<div class="main-panel">
<div style="height:10%;"></div>
	<div class="bg-primary2 pt-4 pb-5">
		<div class="container text-white py-2">
			<div class="d-flex align-items-center">
				<div class="mr-3">
					<h1 class="mb-3"><b>Kelas Saya</b></h1>
					<h5 class="op-7 mb-3">Lorem ipsum dolor sit amet, consectetur adipiscing elit, </h5>
				</div>
				<!-- <div class="ml-auto">
					<a href="#" class="btn btn-info btn-round">Manage</a>
				</div> -->
			</div>
		</div>
	</div>

	<div class="container mt--5">
		<div class="page-inner mt--3">
			<div class="row">
				
				
				<div class="col-6 col-sm-4 col-lg-4">
					<div class="card card-stats card-round">
						<div class="card-body ">
							<div class="row">
								<div class="col-5">
									<div class="icon-big text-center">
										<i class="flaticon-desk text-warning"></i>
									</div>
								</div>
								<div class="col-7 col-stats">
									<div class="numbers">
										<p class="card-category">Kelas Aktif</p>
										<h4 class="card-title">7</h4>
									</div>
								</div>
							</div>
						</div>
					</div>
					<!-- <div class="card">
						<div class="card-body p-3 text-center">
							
							<div class="h1 m-0"><i class="fas fa-chalkboard-teacher" style="color:#f1c40f;margin-right: 10px;"></i><b>3</b></div>
							<div class="text-muted mb-3">Kelas Aktif</div>
						</div>
					</div> -->
				</div>

				<div class="col-6 col-sm-4 col-lg-4">
					<div class="card card-stats card-round">
						<div class="card-body ">
							<div class="row">
								<div class="col-5">
									<div class="icon-big text-center">
										<i class="flaticon-idea text-success"></i>
									</div>
								</div>
								<div class="col-7 col-stats">
									<div class="numbers">
										<p class="card-category">Kelas Selesai</p>
										<h4 class="card-title">2</h4>
									</div>
								</div>
							</div>
						</div>
					</div>
					<!-- <div class="card">
						<div class="card-body p-3 text-center">
							
							<div class="h1 m-0"><i class="fas fa-clipboard-check" style="color:#2ecc71;margin-right: 10px;"></i><b>7</b></div>
							<div class="text-muted mb-3">Kelas Selesai</div>
						</div>
					</div> -->
				</div>

				<div class="col-6 col-sm-4 col-lg-4">
					<div class="card card-stats card-round">
						<div class="card-body ">
							<div class="row">
								<div class="col-5">
									<div class="icon-big text-center">
										<i class="flaticon-agenda text-primary"></i>
									</div>
								</div>
								<div class="col-7 col-stats">
									<div class="numbers">
										<p class="card-category">Total Kelas</p>
										<h4 class="card-title">7</h4>
									</div>
								</div>
							</div>
						</div>
					</div>
					<!-- <div class="card">
						<div class="card-body p-3 text-center">
							
							<div class="h1 m-0"><i class="fas fa-bookmark" style="color:#000;margin-right: 10px;"></i><b>15</b></div>
							<div class="text-muted mb-3">Total Kelas</div>
						</div>
					</div> -->
				</div>
				
			</div>
			
			<div class="row">
				<div class="col-md-12">
					<?php foreach ($list_my_class as $key => $value) { ?>
						<div class="card">
							<div class="card-body">
								<div class="row">
									<div class="col-md-3">
										<div style="display: block;width: 250px;height: 150px;overflow: hidden; border-radius: 6px;background-image: url('<?= base_url('uploads/class_cover/') . $value['img'] ; ?>');background-size: cover;background-position: center;">
											
										</div>
									</div>
									<div class="col-md-6">
										<h2><?= $value['class_name'] ?></h2>
										<span class="mr-3">By <b>HRD</b></span>
										<span class="mr-3"><i class="fas fa-clock"></i> Durasi : <b><?= $value['limit_waktu'] ?> hari</b></span>
										<span class="text-muted" style="font-size: 12px;display: block;">
											<?= $value['description'] ?>
										</span>
									</div>
									<div class="col-md-3">
										<?php if($value['status'] == 2) { ?>
											<a class="btn btn-secondary btn-block mb-5 mt-3" href="<?= base_url('app/class_d/') . $value['id'] ?>">
												<span class="btn-label">
													<i class="fa fa-play"></i>
												</span>
												Lanjutkan
											</a>

											<div class="progress progress-sm">
												<div class="progress-bar bg-success w-25" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
											</div>
											<div class="d-flex justify-content-between mt-2">
												<p class="text-muted mb-0">Progress</p>
												<p class="text-muted mb-0">25%</p>
											</div>
										<?php }else if ($value['status'] == 1) { ?>
											<a class="btn btn-black btn-block mb-5 mt-3" href="#" >
												
												Menunggu Approval
											</a>
										<?php } ?>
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


<?php $this->load->view('app/base/base_js');  ?>

</body>
</html>