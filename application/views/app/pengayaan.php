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
			</div>
		</div>
	</div>

	<div class="container mt--5">
		<div class="page-inner mt--4">

			<center>
				<h1 class="text-white mb-1">PENGAYAAN</h1>
			</center>

			<form action="" method="POST">
				<div class="row">
					<div class="col-md-12">
						<div class="card">
							<div class="card-header"></div>
							<div class="card-body">
								<div class="row">
									<div class="col-sm-12 col-lg-12">
										<div class="card p-3">
											<center>
												<h5 class="text-center btn btn-warning btn-rounded text-dark"><b>Apakah sudah melakukan pengayaan?</b></h5>
											</center>
										</div>
									</div>
								</div>
								<?php if(empty($dtl_pengayaan)) { ?>
									<div class="row">
										<div class="col-sm-6 col-lg-6">
											<div class="card p-3">
												<div class="d-flex align-items-center">
													<div>
														<h5 class="mb-1"><b>Tanggal Pelaksanaan Pengayaan</b></h5>
														<input type="date" class="form-control" name="tanggal_pengayaan" required>
													</div>
												</div>
											</div>
										</div>


										<div class="col-sm-6 col-lg-6">
											<div class="card p-3">
												<div class="d-flex align-items-center">
													<div>
														<h5 class="mb-1"><b>Jam Pelaksanaan Pengayaan</b></h5>
														<input type="time" class="form-control" name="jam_pengayaan" required>
													</div>
												</div>
											</div>
										</div>
									</div>

									<div class="row">
										<div class="col-sm-12 col-lg-12">
											<div class="card p-3">
												<button class="btn btn-primary btn-rounded text-white">SUBMIT</button>
											</div>
										</div>
									</div>
								<?php }else{ ?>
									<div class="row">
										<div class="col-sm-6 col-lg-6">
											<div class="card p-3">
												<div class="d-flex align-items-center">
													<div>
														<h5 class="mb-1"><b>Tanggal Pelaksanaan Pengayaan</b></h5>
														<?= $dtl_pengayaan ?>
													</div>
												</div>
											</div>
										</div>
									</div>
								<?php } ?>
							</div>
						</div>
					</div>
				</div>
			</form>


		</div>
	</div>
</div>


<?php $this->load->view('app/base/base_js');  ?>
<script>
	<?php if ($this->session->flashdata('success') != null) { ?>
		swal('Success', '<?= $this->session->flashdata('success') ?>', 'success');
	<?php } elseif ($this->session->flashdata('error') != null) { ?>
		swal('Ups.', '<?= $this->session->flashdata('error') ?>', 'error');
	<?php } ?>
</script>
</body>

</html>