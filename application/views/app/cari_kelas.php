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
	<?php if ($is_access != 'EXTERNAL') { ?>
		<form method="GET" id="frm_cari_kelas">
			<div class="bg-primary2 pt-4 pb-5">
				<div class="container text-white py-2">
					<div class="d-flex align-items-center">
						<div class="mr-3">
							<h1 class="mb-3"><b>Cari Kelas</b></h1>
							<h5 class="op-7 mb-3">Temukan kelas yang sesuai dengan minatmu </h5>
						</div>
					</div>
					<div class="row">
						<div class="col-lg-12">
							<div class="form-group">
								<div class="input-group">
									<input type="text" class="form-control" aria-label="Text input with dropdown button" style="font-size: 24px;" placeholder="Cari Nama Kelas, Kategori, Trainer" name="search" value="<?= $where_nama_kelas ?>">
									<div class="input-group-append">
										<button class="btn btn-warning" type="submit"><i class="fas fa-search mr-2"></i> CARI</button>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div style="background-color: #ecedee;">
				<div class="container" style="padding: 15px 30px;">
					<span class="ml-3">Cari berdasarkan</span>
					<div class="row">

						<!-- KATEGORI -->
						<div class="col-lg-3">
							<div class="form-group">
								<div class="select2-input">
									<select class="form-control form-control-lg" name="category">
										<option value="" <?= $where_category == '' ? 'selected' : '' ?>>Semua Kategori</option>
										<option value="1" <?= $where_category == 1 ? 'selected' : '' ?>>Basic Mentality</option>
										<option value="2" <?= $where_category == 2 ? 'selected' : '' ?>>Leadership</option>
										<option value="3" <?= $where_category == 3 ? 'selected' : '' ?>>Technical Skill</option>
										<option value="4" <?= $where_category == 4 ? 'selected' : '' ?>>Ekstrakurikuler</option>
									</select>
								</div>
							</div>
						</div>

						<!-- DEPARTEMEN -->
						<div class="col-lg-3">
							<div class="form-group">
								<div class="select2-input">
									<select name="basic" class="form-control form-control-lg">
										<option value="" <?= empty($where_dept) ? 'selected' : '' ?>>Semua Departemen</option>
										<?php foreach ($list_dept as $key => $value): ?>
											<?php
											$id = $value['id'];
											$nama_dept = $value['nama_dept'];
											$selected = ($where_dept == $id) ? 'selected' : '';
											?>
											<option value="<?= $id ?>" <?= $selected ?>><?= $nama_dept ?></option>
										<?php endforeach; ?>
									</select>
								</div>
							</div>
						</div>

						<!-- SKILL -->
						<div class="col-lg-3">
							<div class="form-group">
								<div class="select2-input">
									<select name="skill" class="form-control form-control-lg">
										<option value="" <?= empty($where_skill) ? 'selected' : '' ?>>Semua Skill</option>
										<option value="Knowledge" <?= $where_skill == 'Knowledge' ? 'selected' : '' ?>>Knowledge</option>
										<option value="Skill" <?= $where_skill == 'Skill' ? 'selected' : '' ?>>Skill</option>
										<option value="Attitude" <?= $where_skill == 'Attitude' ? 'selected' : '' ?>>Attitude</option>
									</select>
								</div>
							</div>
						</div>

						<!-- TRAINER -->
						<div class="col-lg-3">
							<div class="form-group">
								<div class="select2-input">
									<select name="trainer" class="form-control form-control-lg">
										<!-- Pilihan Semua (value kosong tapi dengan label yang jelas) -->
										<option value="" <?= ($where_trainer == '' || $where_trainer === null) ? 'selected' : '' ?>>
											Semua Trainer
										</option>

										<?php foreach ($list_trainer as $key => $value): ?>
											<?php
											$npk = $value['trainer'];
											$nama_trainer = $value['nama'];
											$selected = ($where_trainer == $npk) ? 'selected' : '';
											?>
											<option value="<?= $npk ?>" <?= $selected ?>><?= $nama_trainer ?></option>
										<?php endforeach; ?>
									</select>

								</div>
							</div>
						</div>

					</div>
				</div>
			</div>
		</form>
	<?php } ?>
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