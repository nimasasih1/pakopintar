<?php $this->load->view('app/base/header');  ?>

<style type="text/css">
	.select2-container--bootstrap .select2-selection {
		background-color: #ffffff;
		border: 1px solid #ebedf2;
		border-radius: 4px;
		color: inherit;
		font-size: 1.25rem;
		outline: 0;
		line-height: 1.5 !important;
	}

	.select2-container--bootstrap .select2-selection--single {
		height: 45px;
		line-height: 1.42857143;
		padding: .35rem 1rem;
	}
</style>

<div class="main-panel">
	<div class="container mt-5">
		<div class="page-inner">


			<div class="row">

				<div class="col-md-12">
					<div class="card text-left">
						<div class="card-body" style="background:  linear-gradient(
          rgba(0, 0, 0, 0.1), 
          rgba(0, 0, 0, 0.4)
        	),url('<?= base_url() ?>/assets/img/bg-class-2x.png');background-size: cover; ">
							<div class="row">
								<div class="col-md-9">
									<h1 class="text-white" style="text-shadow: 1px 1px 1px rgba(0,0,0,0.8);font-weight: bold;font-size: 2rem;">Kelas Rekomendasi</h1>
									<h5 class="text-white" style="text-shadow: 1px 1px 1px rgba(0,0,0,0.7);font-weight:bold;">Temukan kelas yang sudah kami siapkan khusus untuk kamu</h5>
								</div>
								<div class="col-md-3 ">
									<a class="btn btn-warning btn-lg mt-3 mb-3 btn-block" href="<?= base_url('app/suggestion') ?>" style="text-overflow: ellipsis;overflow-x: hidden;"><i class="fas fa-star"></i> Lihat Rekomendasi</a>
								</div>
							</div>
						</div>
					</div>

				</div>
				<div class="col-md-12">
					<?php foreach ($list_all_class as $key => $value) {
						// $p_url_class_name = strtolower(str_replace(' ', '-', $value['class_name']));

						$p_url_class_name = preg_replace("/[^A-Za-z0-9 ]/", '', $value['class_name']);
						$p_url_class_name = str_replace(' ', '-', $p_url_class_name);
						$p_url_class_name = strtolower($p_url_class_name);

					?>
						<div class="card">
							<div class="card-body">
								<div class="row">
									<div class="col-md-3">
										<div style="display: block;width: 230px;height: 150px;overflow: hidden; border-radius: 6px;background-image: url('<?= base_url('uploads/class_cover/') . $value['img']; ?>');background-size: cover;background-position: center;">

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
										<a class="btn btn-primary btn-block mb-5 mt-3" href="<?= base_url('app/view_kelas/') . $p_url_class_name . '/' . $value['id'] ?>">
											<span class="btn-label">
												<i class="fa fa-play"></i>
											</span>
											Lihat Kelas
										</a>
										<div class="h-100 my-auto">
											<form action="<?= base_url('app/enroll_class/1') ?>" method="POST">
												<input type="hidden" readonly class="form-control" name="hd_id_class" value="<?= $value['id'] ?>">
												<input type="submit" class="btn btn-secondary btn-block mt-5 " value="Ambil Kelas" name="btn_enroll">
											</form>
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
</div>



<!-- <div class="modal fade" id="modalwa" tabindex="-1" role="dialog" aria-labelledby="modalAddLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
	<div class="modal-dialog modal-md" role="document">
		<div class="modal-content">
			<form method="POST" action="<?= base_url('app/update_phone'); ?>">
				<div class="modal-body">

					<div class="form-group form-show-validation row">
						<div class="col-lg-12 col-md-9 col-sm-8">
							<h4 class="heading mt-4"><b>Hai, <?= $sess_userdata_pakopintar['display_name'] ?></b></h4>
							<p>Yuks, Lakukan konfirmasi nomor whatsapp untuk mendapatkan notifikasi</p>
							<input type="hidden" class="form-control" id="txt_npk" name="txt_npk"  value="<?= $sess_userdata_pakopintar['npk'] ?>">
							<input type="number" class="form-control" id="txt_phone" name="txt_phone" minlength="11" required placeholder="Masukan nomor whatsapp anda">
						</div>
					</div>					

				</div>
				<div class="modal-footer">
					<div class="row">
						<div class="col-md-12" style="text-align: right;">
							<button type="submit" class="btn btn-primary">SUBMIT DATA</button>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>  -->



<?php $this->load->view('app/base/base_js');  ?>

<script type="text/javascript">
	$('.select2-input select').select2({
		theme: "bootstrap"
	});

	$('.select2-input select').on("select2:selecting", function(e) {
		$(this).val(e.params.args.data.id);
		$('#frm_cari_kelas')[0].submit();
	});

	$('#btn_search').click(function(e) {
		$('#frm_cari_kelas')[0].submit();
	});
</script>

<script type="text/javascript">
	<?php if ($datamp->phone == null) : ?>
		$(document).ready(function() {
			$('#modalwa').modal('show');
		});
	<?php endif; ?>
</script>

</body>

</html>