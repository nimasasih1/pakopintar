
<?php $this->load->view('app/base/header');  ?>

<style type="text/css">
	
	.pilihan {
		margin: 0px;
	}
	.selectgroup-button {
		padding: 0px;
	}

	.selectgroup-input:checked + .selectgroup-button .pilihan {
		background-color: #c5dfff;
	}

	a.btn_next_soal.disabled {
		pointer-events: none;
		color:#757575 !important;
    	border: 1px solid #757575 !important;
    	opacity: .5 !important;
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
			<?php if ($nilai < 80) { ?>
				<div class="row">
					<div class="col-md-8 offset-md-2">
						<div class="card">
							<div class="card-body">
								<div class="row">
									<div class="col-md-6 offset-md-3">
										<img src="<?= base_url('assets/img/test_fail.png') ?>" style="width: 100%;">
									</div>
								</div>
								<center>
									<h4>Hasil Post Test</h4>
									<h1 style="font-weight: bold;font-size: 70px;"><?= $nilai ?></h1>
									<?php if ($status_test == 'POST TEST TRIAL #1') { ?>
										<h4 class="text-muted">Nilai kamu dibawah standar kelulusan untuk kelas ini<br> kamu mempunyai 1x kesempatan untuk mencoba lagi</h4>
									<?php }else if ($status_test == 'POST TEST PASSED') { ?>
										<h4 class="text-muted">Nilai kamu dibawah standar kelulusan untuk kelas ini</h4>
									<?php } ?>
									<div class="row ">
										<div class="col-md-12 text-center mt-3 mb-3">
											<a href="<?= $url_kelas ?>" class="btn btn-danger ">Kembali ke menu Kelas</a>
											<?php if ($count_test == 1):?>
												<a href="<?= base_url('app/posttest/'.$enroll_id.'') ?>" class="btn btn-primary ">Ulangi Test</a>
											<?php endif; ?>
										</div>
									</div>
								</center>
							</div>
						</div>
					</div>
				</div>
			<?php }else{ ?>
				<div class="row">
					<div class="col-md-8 offset-md-2">
						<div class="card">
							<div class="card-body">
								<div class="row">
									<div class="col-md-6 offset-md-3">
										<img src="<?= base_url('assets/img/test_success.png') ?>" style="width: 100%;">
									</div>
								</div>
								<center>
									<h4>Hasil Post Test</h4>
									<h1 style="font-weight: bold;font-size: 70px;"><?= $nilai ?></h1>
									<h4 class="text-muted"><b>SELAMAT!!!</b><br> kamu berhasil lulus Post Test</h4>
									<div class="row ">
										<div class="col-md-12 text-center mt-3 mb-3">
											<a href="<?= $url_kelas ?>" class="btn btn-success ">Kembali ke menu Kelas</a>
										</div>
									</div>
								</center>
							</div>
						</div>
					</div>
				</div>
				<?php } ?>
		</div>
	</div>
</div>


<?php $this->load->view('app/base/base_js');  ?>
<script type="text/javascript">

	

</script>

</body>
</html>