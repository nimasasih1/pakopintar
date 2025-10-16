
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
</style>

<div class="main-panel">
<div style="height:9%;"></div>
	<div class="bg-primary2 pt-4 pb-5">
		<div class="container text-white py-2">
			<div class="d-flex align-items-center">
				<div class="mr-3">
					<h1 class="mb-3"><b>Progress Assessment</b></h1>
				</div>
			
			</div>
		</div>
	</div>


	

	<?php if(4>2) { ?>
	<div class="container mt--5">
		<div class="page-inner mt--3">

			<?php  
				if($banner_url != null){
			?>
				<div class="row py-3 card-round">
					<div class="col-sm-12 col-md-12">
						<!-- <img style="width: 100%;height: 100%;"  src="<?= base_url() ?>/uploads/banner/<?=$banner_url?>"> -->
					</div>
				</div>
			<?php
				}
			?>
			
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
										<p class="card-category">Assessment Aktif</p>
										<h4 class="card-title" id="kelas_aktif">0</h4>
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
										<p class="card-category">Assessment Selesai</p>
										<h4 class="card-title" id="kelas_selesai">0</h4>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-lg-12 mb-3">
					<h3 class="text-muted">Assessment Aktif</h3>
				</div>
			</div>
			<br>
			<div class="row">
				<?php  
					$ongoing = 0;
					foreach ($list_my_class as $key => $value) {
						if($value['jenis_kelas']=="ON GOING"){
							$ongoing++;
				?>
				<div class="col-md-3">
					<a class="class-link" href="#">
						<div class="card">
							<div class="card-body card-child-class">
								<!-- <div class="child-class" style="background-image: url('<?= base_url('uploads/class_cover/') . $value['img'] ; ?>');"></div> -->
								<div class="child-class-title"><?= $value['competency_name'] ?></div>
								<div class="child-class-mini-desc"></div>
								<div class="row mb-3" style="padding: 10px; padding-bottom: 0px;">
									<div class="col-md-12 text-center">
										<a class="btn btn-primary btn-sm btn-block" href="<?=base_url('app/idp_test/').$value['id']?>" >Kerjakan Soal</a>
									</div>
								</div>
							</div>
						</div>
					</a>
				</div>
				<?php
						}
					}
				?>
			</div>	
			<hr>
			<div class="row">
				<div class="col-lg-12 mb-3">
					<h3 class="text-muted">Assessment Yang Akan Datang</h3>
				</div>
			</div>
			<br>
			<div class="row">
				<?php  
					$incoming = 0;
					foreach ($list_my_class as $key => $value) {
						if($value['jenis_kelas']=="INCOMING"){
							$incoming++;
				?>
				<div class="col-md-3">
					<div class="card">
						<div class="card-body card-child-class">
							<!-- <div class="child-class" style="background-image: url('<?= base_url('uploads/class_cover/') . $value['img'] ; ?>');"></div> -->
							<div class="child-class-title"><?= $value['competency_name'] ?></div>
							<div class="child-class-mini-desc"></div>
							<div class="row mb-3" style="padding: 10px; padding-bottom: 0px;">
								<div class="col-md-12 text-center">
									<button class="btn btn-black btn-sm btn-block" disabled="">Dimulai dalam: <?=$value['sisa_hari']?> Hari</button>
								</div>
							</div>
						</div>
					</div>
				</div>
				<?php
						}
					}
				?>
			</div>	
			<hr>
			<div class="row">
				<div class="col-lg-12 mb-3">
					<h3 class="text-muted">Assessment  Selesai</h3>
				</div>
			</div>
			<br>
			<div class="row">
				<?php  
					$history = 0;
					foreach ($list_my_class as $key => $value) {
						if($value['jenis_kelas']=="SELESAI"){
							$history++;
				?>
				<div class="col-md-3">
					<div class="card">
						<div class="card-body card-child-class">
							<!-- <div class="child-class" style="background-image: url('<?= base_url('uploads/class_cover/') . $value['img'] ; ?>');"></div> -->
							<div class="child-class-title"><?= $value['competency_name'] ?></div>
							<div class="child-class-mini-desc"></div>
							<div class="row mb-3" style="padding: 10px; padding-bottom: 0px;">
								<div class="col-md-12 text-center">
									<button class="btn btn-black btn-sm btn-block" disabled="">Score: <?=$value['score']?></button>
								</div>
							</div>
						</div>
					</div>
				</div>
				<?php
						}
					}
				?>
			</div>			
			<hr>
		</div>
	</div>
	<?php } ?>
</div>


<?php $this->load->view('app/base/base_js');  ?>
<script type="text/javascript">
	$('#kelas_aktif').html(<?=$ongoing?>);
	$('#kelas_selesai').html(<?=$history?>);
	$('#kelas_akan_datang').html(<?=$incoming?>);
</script>
</body>
</html>