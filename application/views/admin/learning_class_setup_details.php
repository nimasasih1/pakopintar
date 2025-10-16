<?php $this->load->view('admin/base/header');  ?>

<style type="text/css">
	.setting-sub-head {
		font-size: 14px !important;
		font-weight: bold !important;
		color: #6861CE !important;
	}

	ul.select2-results__options li:first-child {
		display: none;
	}

	.bg-class {
		/* background-color: #0ac !important;*/
		/*background-image: url('http://192.168.10.49/pakopintar2/uploads/class_cover/707172ed2c8add2284546bf5645csb975.jpg'); */
		/*background-size: cover; */
	}

	.animated.fadeIn {
		-webkit-transition: opacity 5s linear !important;
		-moz-transition: opacity 5s linear !important;
		-ms-transition: opacity 5s linear !important;
		-o-transition: opacity 5s linear !important;
		transition: opacity 5s linear !important;
	}
</style>

<div class="main-panel">
	<div class="container">
		<div class="panel-header bg-primary-gradient bg-class">
			<div class="page-inner py-5">
				<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row ">
					<div>
						<h2 class="text-light pb-2 fw-bold">(DEV) <?= $detail_kelas['class_name'] ?></h2>
						<h5 class="text-light opt-category7 mb-2">Created by <?= $detail_kelas['create_by_name'] ?></h5>
					</div>
					<div class="ml-md-auto py-2 py-md-0">
						<a href="#" class="btn btn-success btn-round">Kelas Aktif</a>
					</div>
				</div>
			</div>
		</div>
		<div class="page-inner mt--5">
			<form method="POST" enctype="multipart/form-data">
				<div class="row mt-2">
					<div class="col-md-9">
						<div class="card full-height">
							<div class="card-body">

								<?php $this->load->view('admin/base/learning_class_setup_menu_nav');  ?>


								<div class="form-group form-show-validation row">
									<label for="name" class="col-12 mt-sm-2 text-left setting-sub-head">Informasi Kelas</label>
									<label class="col-lg-12 text-muted">Pengaturan tentang informasi kelas, berikan deskripsi jelas dan singkat agar user mengetahui isi konten kelas</label>
								</div>

								<div class="form-group form-show-validation row">
									<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Nama Kelas</label>
									<div class="col-lg-6 col-md-9 col-sm-8">
										<input type="text" class="form-control" id="txt_nama_kelas" name="txt_nama_kelas" required value="<?= $detail_kelas['class_name'] ?>">
									</div>
								</div>

								<div class="form-group form-show-validation row">
									<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Deskripsi</label>
									<div class="col-lg-6 col-md-9 col-sm-8">
										<textarea class="form-control" required rows="5" name="txt_deskripsi"><?= $detail_kelas['description'] ?></textarea>
									</div>
								</div>

								<div class="form-group form-show-validation row">
									<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Konten kelas </label>
									<div class="col-lg-6 col-md-9 col-sm-8">
										<textarea class="form-control" rows="5" required name="txt_deskripsi2"><?= $detail_kelas['description2'] ?></textarea>
									</div>
								</div>


								<div class="form-group form-show-validation row">
									<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Batas waktu<br><span class="text-muted">(Hari)</span> </label>
									<div class="col-lg-2 col-md-9 col-sm-8">
										<input type="number" class="form-control" id="txt_limit" name="txt_limit">
									</div>
								</div>

								<div class="form-group form-show-validation row">
									<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Upload cover </label>
									<div class="col-lg-2 col-md-9 col-sm-8">
										<div class="input-file input-file-image">
											<a href="<?= base_url('uploads/class_cover/') . $detail_kelas['img'] ?>" class="btn btn-secondary btn-round btn-xs mt-2" download>
												<i class="fa fa-download"></i> Download gambar
											</a>
											<img class="img-upload-preview img-square" width="100" src="<?= base_url('uploads/class_cover/') . $detail_kelas['img'] ?>" alt="preview">
											<input type="file" class="form-control form-control-file" id="uploadImg" name="uploadImg" accept="image/*">
											<label for="uploadImg" class="btn btn-primary btn-round btn-xs"><i class="fa fa-upload"></i>
												Upload gambar
											</label>

										</div>
									</div>
								</div>

								<hr>

								<div class="form-group form-show-validation row mb-4">
									<label for="name" class="col-lg-12 col-md-12 col-sm-12 mt-sm-2 text-left setting-sub-head">Teknis Kelas</label>
									<label class="col-lg-12 text-muted">Pengaturan user mana saja yang dapat mengakses kelas</label>
								</div>


								<div class="form-group form-show-validation row">
									<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Departemen </label>
									<div class="col-lg-4 col-md-9 col-sm-8">
										<select class="form-control select" name="opt_dept">
											<option selected disabled>-</option>
											<?php foreach ($list_dept as $key => $value) { ?>
												<option value="<?= $value['id'] ?>" <?= $detail_kelas['dept'] == $value['id'] ? 'selected' : '' ?>><?= $value['nama_dept'] ?>
												</option>
											<?php } ?>
										</select>
									</div>
								</div>

								<div class="form-group form-show-validation row">
									<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Kelas wajib </label>
									<div class="col-lg-2 col-md-9 col-sm-8">
										<input type="checkbox" data-toggle="toggle" data-onstyle="primary" data-on="Ya" data-off="Tidak" name="cb_kelas_wajib" <?= $detail_kelas['kelas_wajib'] == 'Y' ? 'checked' : '' ?>>
									</div>
								</div>

								<div class="form-group form-show-validation row">
									<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Golongan </label>
									<div class="col-lg-8 col-md-9 col-sm-8">

										<nav>
											<ul class="nav nav-tabs" id="myTab" role="tablist">
												<li class="nav-item">
													<a class="nav-link" id="home-tab" data-toggle="tab" role="tab" aria-controls="home" aria-selected="true" style="pointer-events: none;">Golongan</a>
												</li>
												<li class="nav-item">
													<a class="nav-link active" id="home-tab" data-toggle="tab" href="#nav-gol-1" role="tab" aria-controls="home" aria-selected="true">1</a>
												</li>
												<li class="nav-item">
													<a class="nav-link" data-toggle="tab" href="#nav-gol-2" role="tab" aria-selected="true">2</a>
												</li>
												<li class="nav-item">
													<a class="nav-link" data-toggle="tab" href="#nav-gol-3" role="tab" aria-selected="true">3</a>
												</li>
												<li class="nav-item">
													<a class="nav-link" data-toggle="tab" href="#nav-gol-4" role="tab" aria-selected="true">4</a>
												</li>
												<li class="nav-item">
													<a class="nav-link" data-toggle="tab" href="#nav-gol-5" role="tab" aria-selected="true">5</a>
												</li>
												<li class="nav-item">
													<a class="nav-link" data-toggle="tab" href="#nav-gol-6" role="tab" aria-selected="true">6</a>
												</li>
												<li class="nav-item">
													<a class="nav-link" data-toggle="tab" href="#nav-gol-etc" role="tab" aria-selected="true">ETC</a>
												</li>
											</ul>
										</nav>

										<div class="tab-content">
											<div class="tab-pane fade show active" id="nav-gol-1" role="tabpanel" aria-labelledby="home-tab">
												<div class="row">

													<div class="col-md-6">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input  opt-all-gol" gol-target="opt-gol-1" type="checkbox" id="opt-all-gol-1">
																<span class="form-check-sign ">Semua Golongan 1</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-1" type="checkbox" name="opt-gol[]" value="1">
																<span class="form-check-sign">1</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-1" type="checkbox" name="opt-gol[]" value="1A">
																<span class="form-check-sign">1A</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-1" type="checkbox" name="opt-gol[]" value="1B">
																<span class="form-check-sign">1B</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-1" type="checkbox" name="opt-gol[]" value="1C">
																<span class="form-check-sign">1C</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-1" type="checkbox" name="opt-gol[]" value="1D">
																<span class="form-check-sign">1D</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-1" type="checkbox" name="opt-gol[]" value="1E">
																<span class="form-check-sign">1E</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-1" type="checkbox" name="opt-gol[]" value="1F">
																<span class="form-check-sign">1F</span>
															</label>
														</div>
													</div>


												</div>
											</div>
											<div class="tab-pane fade mb-5" id="nav-gol-2" role="tabpanel" aria-labelledby="home-tab">
												<div class="row">

													<div class="col-md-6">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input  opt-all-gol" gol-target="opt-gol-2" type="checkbox" id="opt-all-gol-2">
																<span class="form-check-sign ">Semua Golongan 2</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-2" type="checkbox" name="opt-gol[]" value="2A">
																<span class="form-check-sign">2A</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-2" type="checkbox" name="opt-gol[]" value="2B">
																<span class="form-check-sign">2B</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-2" type="checkbox" name="opt-gol[]" value="2C">
																<span class="form-check-sign">2C</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-2" type="checkbox" name="opt-gol[]" value="2D">
																<span class="form-check-sign">2D</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-2" type="checkbox" name="opt-gol[]" value="2E">
																<span class="form-check-sign">2E</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-2" type="checkbox" name="opt-gol[]" value="2F">
																<span class="form-check-sign">2F</span>
															</label>
														</div>
													</div>
												</div>

											</div>

											<div class="tab-pane fade " id="nav-gol-3" role="tabpanel" aria-labelledby="home-tab">
												<div class="row">

													<div class="col-md-6">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input  opt-all-gol" gol-target="opt-gol-3" type="checkbox" id="opt-all-gol-3">
																<span class="form-check-sign ">Semua Golongan 3</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-3" type="checkbox" name="opt-gol[]" value="3">
																<span class="form-check-sign">3</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-3" type="checkbox" name="opt-gol[]" value="3A">
																<span class="form-check-sign">3A</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-3" type="checkbox" name="opt-gol[]" value="3B">
																<span class="form-check-sign">3B</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-3" type="checkbox" name="opt-gol[]" value="3C">
																<span class="form-check-sign">3C</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-3" type="checkbox" name="opt-gol[]" value="3D">
																<span class="form-check-sign">3D</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-3" type="checkbox" name="opt-gol[]" value="3E">
																<span class="form-check-sign">3E</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-3" type="checkbox" name="opt-gol[]" value="3F">
																<span class="form-check-sign">3F</span>
															</label>
														</div>
													</div>
												</div>
											</div>


											<div class="tab-pane fade " id="nav-gol-4" role="tabpanel" aria-labelledby="home-tab">
												<div class="row">

													<div class="col-md-6">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input  opt-all-gol" gol-target="opt-gol-4" type="checkbox" id="opt-all-gol-4">
																<span class="form-check-sign ">Semua Golongan 4</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-4" type="checkbox" name="opt-gol[]" value="4">
																<span class="form-check-sign">4</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-4" type="checkbox" name="opt-gol[]" value="4A">
																<span class="form-check-sign">4A</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-4" type="checkbox" name="opt-gol[]" value="4B">
																<span class="form-check-sign">4B</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-4" type="checkbox" name="opt-gol[]" value="4C">
																<span class="form-check-sign">4C</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-4" type="checkbox" name="opt-gol[]" value="4D">
																<span class="form-check-sign">4D</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-4" type="checkbox" name="opt-gol[]" value="4E">
																<span class="form-check-sign">4E</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-4" type="checkbox" name="opt-gol[]" value="4F">
																<span class="form-check-sign">4F</span>
															</label>
														</div>
													</div>
												</div>
											</div>

											<div class="tab-pane fade " id="nav-gol-5" role="tabpanel" aria-labelledby="home-tab">
												<div class="row">

													<div class="col-md-6">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input  opt-all-gol" gol-target="opt-gol-5" type="checkbox" id="opt-all-gol-5">
																<span class="form-check-sign ">Semua Golongan 5</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">

													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-5" type="checkbox" name="opt-gol[]" value="5">
																<span class="form-check-sign">5</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-5" type="checkbox" name="opt-gol[]" value="5A">
																<span class="form-check-sign">5A</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-5" type="checkbox" name="opt-gol[]" value="5B">
																<span class="form-check-sign">5B</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-5" type="checkbox" name="opt-gol[]" value="5C">
																<span class="form-check-sign">5C</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-5" type="checkbox" name="opt-gol[]" value="5D">
																<span class="form-check-sign">5D</span>
															</label>
														</div>
													</div>
												</div>
											</div>

											<div class="tab-pane fade " id="nav-gol-6" role="tabpanel" aria-labelledby="home-tab">
												<div class="row">

													<div class="col-md-6">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-all-gol" gol-target="opt-gol-6" type="checkbox" id="opt-all-gol-6">
																<span class="form-check-sign">Semua Golongan 6</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">

													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-6" type="checkbox" name="opt-gol[]" value="6">
																<span class="form-check-sign">6</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-6" type="checkbox" name="opt-gol[]" value="6A">
																<span class="form-check-sign">6A</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-6" type="checkbox" name="opt-gol[]" value="6B">
																<span class="form-check-sign">6B</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-6" type="checkbox" name="opt-gol[]" value="6C">
																<span class="form-check-sign">6C</span>
															</label>
														</div>
													</div>
												</div>
											</div>

											<div class="tab-pane fade " id="nav-gol-etc" role="tabpanel" aria-labelledby="home-tab">

												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-etc" type="checkbox" name="opt-gol[]" value="PMDP">
																<span class="form-check-sign">PMDP</span>
															</label>
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-etc" type="checkbox" name="opt-gol[]" value="MAGANG">
																<span class="form-check-sign">Pemagangan HRD</span>
															</label>
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-etc" type="checkbox" name="opt-gol[]" value="MT_TIA">
																<span class="form-check-sign">MT TIA</span>
															</label>
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-etc" type="checkbox" name="opt-gol[]" value="SUBCON">
																<span class="form-check-sign">SUBCON</span>
															</label>
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-etc" type="checkbox" name="opt-gol[]" value="PAKOCLASS">
																<span class="form-check-sign">PAKOCLASS</span>
															</label>
														</div>
													</div>
												</div>
											</div>

										</div>

									</div>
								</div>

								<div class="form-group form-show-validation row">
									<label class="col-lg-3">Users</label>
									<div class="col-lg-5">
										<span class="text-danger text-sm">*Isi bidang ini jika kelas ini hanya untuk beberapa user dan bisa kosongkan opsi golongan dan dept.</span>
										<select id="select-custom-users" multiple class="form-control" name="opt-users[]">
											<?php foreach ($all_users as $all_users) { ?>
												<option selected value="<?= $all_users['npk'] ?>"><?= $all_users['NAME'] ?></option>
											<?php } ?>
										</select>
									</div>
								</div>

								<div class="form-group form-show-validation row">
									<label class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Trainer </label>
									<div class="col-lg-5 col-md-9 col-sm-8">
										<select id="select-trainer" multiple class="form-control" name="opt-trainer[]" required>
											<?php foreach ($all_trainer as $trainer) { ?>
												<option selected value="<?= $trainer['trainer'] ?>"><?= $trainer['name'] ?></option>
											<?php } ?>
										</select>
									</div>
								</div>

								<div class="form-group form-show-validation row">
									<label class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Kategori </label>
									<div class="col-lg-5 col-md-9 col-sm-8">
										<select id="select-category" class="form-control select" name="opt-category" required>
											<option selected disabled>-</option>
											<?php foreach ($list_kategori as $key => $value) { ?>
												<option value="<?= $value['id'] ?>" <?= $value['IS_SELECTED'] == 'Y' ? 'selected' : '' ?>>
													<?= $value['category_name'] ?>
												</option>
											<?php } ?>
										</select>
									</div>
								</div>

								<div class="form-group form-show-validation row">
									<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Aspek </label>
									<div class="col-lg-5 col-md-9 col-sm-8">
										<?php foreach ($list_aspek as $key => $value) { ?>
											<div class="form-check">
												<label class="form-check-label">
													<input class="form-check-input" type="checkbox" name="opt-aspek[]" value="<?= $value['id'] ?>" required <?= $value['IS_SELECTED'] == 'Y' ? 'checked' : '' ?>>
													<span class="form-check-sign"><?= $value['nama_aspek'] ?></span>
												</label>
											</div>
										<?php } ?>
									</div>
								</div>

								<hr>
								<div class="form-group form-show-validation row">
									<label for="name" class="col-lg-12 col-md-12 col-sm-12 mt-sm-2 text-left setting-sub-head">Pre /
										Postest</label>
									<label class="col-lg-12 text-muted">Pengaturan pada proses test</label>
								</div>


								<div class="form-group form-show-validation row">
									<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Nilai minimum </label>
									<div class="col-lg-2 col-md-9 col-sm-8">
										<input type="number" min="1" max="100" class="form-control" id="txt_min_nilai" name="txt_min_nilai" value="<?= $detail_kelas['quiz_minimum_score'] ?>" required>
									</div>
								</div>

								<div class="form-group form-show-validation row">
									<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Acak Soal </label>
									<div class="col-lg-2 col-md-9 col-sm-8">
										<input type="checkbox" data-toggle="toggle" data-onstyle="primary" data-on="Ya" data-off="Tidak" name="cb_acak" <?= $detail_kelas['acak_soal'] == 'Y' ? 'checked' : '' ?>>
									</div>
								</div>

								<hr>
								<div class="form-group form-show-validation row">
									<label for="name" class="col-lg-12 col-md-12 col-sm-12 mt-sm-2 text-left setting-sub-head">Publish</label>
									<label class="col-lg-12 text-muted">Kelola status kelas</label>
								</div>

								<div class="form-group form-show-validation row">
									<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Publish </label>
									<div class="col-lg-2 col-md-9 col-sm-8">
										<input type="checkbox" data-toggle="toggle" data-onstyle="primary" data-on="Ya" data-off="Tidak" name="cb_publish" <?= $detail_kelas['is_publish'] == 'Y' ? 'checked' : '' ?>>
									</div>
								</div>



							</div>
							<div class="card-footer">
								<div class="form-group form-show-validation row">
									<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left"></label>
									<div class="col-lg-3 col-md-9 col-sm-8">
										<input type="submit" class="btn btn-success btn-lg" value="Simpan" name="btn_simpan">
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>


</div>


</div>

<!--   Core JS Files   -->
<?php $this->load->view('admin/base/base_js');  ?>

<script type="text/javascript">
	$(document).ready(function() {
		$('#basic-datatables').DataTable({});

		$('#multi-filter-select').DataTable({
			"pageLength": 5,
			initComplete: function() {
				this.api().columns().every(function() {
					var column = this;
					var select = $('<select class="form-control"><option value=""></option></select>')
						.appendTo($(column.footer()).empty())
						.on('change', function() {
							var val = $.fn.dataTable.util.escapeRegex(
								$(this).val()
							);

							column
								.search(val ? '^' + val + '$' : '', true, false)
								.draw();
						});

					column.data().unique().sort().each(function(d, j) {
						select.append('<option value="' + d + '">' + d + '</option>')
					});
				});
			}
		});

		$('#add-row').DataTable({
			"pageLength": 5,
		});



		$('.select').select2({
			theme: "bootstrap"
		});


		// TRAINER
		$("#select-trainer").select2({
			tags: [],
			// multiple: true,
			// tokenSeparators: [',', ' '],
			minimumInputLength: 2,
			minimumResultsForSearch: 10,
			theme: 'bootstrap',
			ajax: {
				url: "<?= base_url('admin/get_request_list_employee') ?>",
				dataType: "JSON",
				type: "GET",
				data: function(params) {

					var queryParameters = {
						nama: params.term
					}
					// console.log(queryParameters);
					return queryParameters;
				},
				processResults: function(data) {
					return {
						results: $.map(data, function(item) {
							return {
								text: item.nama,
								// slug: item.nama,
								id: item.npk
							}
						})
					};
				}
			}
		});


		// USERS
		$("#select-custom-users").select2({
			tags: [],
			// multiple: true,
			// tokenSeparators: [',', ' '],
			minimumInputLength: 2,
			minimumResultsForSearch: 10,
			theme: 'bootstrap',
			ajax: {
				url: "<?= base_url('admin/get_request_list_employee') ?>",
				dataType: "JSON",
				type: "GET",
				data: function(params) {

					var queryParameters = {
						nama: params.term
					}
					// console.log(queryParameters);
					return queryParameters;
				},
				processResults: function(data) {
					return {
						results: $.map(data, function(item) {
							return {
								text: item.nama,
								// slug: item.nama,
								id: item.npk
							}
						})
					};
				}
			}
		});

		$(".opt-all-gol").change(function(e) {
			if (this.checked) {
				$('.' + $(this).attr('gol-target')).prop('checked', true);
			} else {
				$('.' + $(this).attr('gol-target')).prop('checked', false);

			}
		});

		$(".opt-gol").change(function(e) {
			if (this.checked) {
				// console.log();
			} else {
				$('#opt-all-gol-' + $(this).val().charAt(0)).prop('checked', false);
			}

			var n_cur_gol = 0;
			var n_checked_cur_gol = 0;
			$('.opt-gol-' + $(this).val().charAt(0)).each(function(cur) {
				n_cur_gol++;

				if (this.checked) {
					n_checked_cur_gol++;
				}
			});

			if (n_cur_gol == n_checked_cur_gol) {
				$('#opt-all-gol-' + $(this).val().charAt(0)).prop('checked', true);
			}

		});



	});
</script>

</body>

</html>