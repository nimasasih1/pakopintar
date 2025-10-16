<?php $this->load->view('app/base/header');  ?>

<div class="main-panel">
	<div style="height:10%;"></div>
	<div class="bg-primary2 pt-4 pb-5">
		<div class="container-fluid text-white">
			<div class="align-items-center">
				<div class="">
					<h1 class="mb-3"><b>Kelas Rekomendasi</b></h1>
					<h5 class="op-7 mb-3">Temukan daftar kelas yang cocok sesuai dengan departemen dan kebutuhan kamu</h5>
					<?php if ($banner_url != null) { ?>
						<img style="width: 100%;height: 100%;" src="<?= base_url() ?>/uploads/banner/<?= $banner_url ?>">
					<?php } ?>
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
				<div class="col-md-12">
					<?php foreach ($list_suggestion_class as $key => $value) { ?>
						<?php if (1 == 1) { ?>
							<div class="card">
								<div class="card-body">
									<div class="row">
										<div class="col-md-3">
											<!-- <div style="display: block;width: 250px;height: 150px;overflow: hidden; border-radius: 6px;background-image: url('<?= base_url('uploads/class_cover/') . $value['img']; ?>');background-size: cover;background-position: center;">
											</div> -->
											<img src="<?= base_url('uploads/class_cover/') . $value['img']; ?>" class="img-fluid" style="border-radius: 6px;" alt="">
										</div>
										<div class="col-md-6">
											<?php if ($value['kelas_wajib'] == 'Y') { ?>
												<span class="badge badge-primary">Kelas Wajib</span>
											<?php } ?>
											<h2><?= $value['class_name'] ?></h2>
											<span class="mr-3">By <b>HRD</b></span>
											<span>||</span>
											<span class="mr-3"><i class="fas fa-clock"></i> Durasi : <b><?= $value['limit_waktu'] . ' ' . $value['id'] ?> hari</b></span>
											<span class="text-muted" style="font-size: 12px;display: block;">
												<?= $value['description'] ?>
											</span>
										</div>
										<div class="col-md-3">
											<div class="h-100 my-auto">
												<form action="<?= base_url('app/enroll_class') ?>" method="POST">
													<input type="hidden" readonly class="form-control" name="hd_id_class" value="<?= $value['id'] ?>">
													<input type="submit" class="btn btn-secondary btn-block mt-5 " value="Ambil Kelas" name="btn_enroll">
												</form>
											</div>
										</div>
									</div>
								</div>
							</div>

						<?php } ?>
					<?php } ?>
				</div>
			</div>
		</div>
	</div>
</div>


<?php $this->load->view('app/base/base_js');  ?>

<script>
	$(document).ready(function() {
		<?php if ($this->session->flashdata('success') != null) { ?>
			swal("Kelas Diambil", "<?= $this->session->flashdata('success') ?>", "success");
		<?php } elseif ($this->session->flashdata('error') != null) { ?>
			swal("Terjadi Kesalahan", "<?= $this->session->flashdata('error') ?>", "error");
		<?php } ?>
	});
</script>

</body>

</html>