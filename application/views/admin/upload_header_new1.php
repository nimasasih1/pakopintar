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
		/*background-color: #0ac !important;*/
		/*background-image: url('http://192.168.10.49/pakopintar2/uploads/class_cover/707172ed2c8add2284546bf5645csb975.jpg'); */
		/*background-size: cover;*/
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

				</div>
			</div>
		</div>
		<div class="page-inner mt--5">
			<form method="POST" enctype="multipart/form-data">
				<div class="row mt-2">
					<div class="col-md-9">
						<div class="card full-height">
							<div class="card-body">
								<?php
								if ($alertnya != null && $alertnya == "true") {
								?>
									<div class="alert alert-success alert-dismissible fade show" role="alert">
										<strong>Berhasil!</strong> Header berhasil diupload
										<button type="button" class="close" data-dismiss="alert" aria-label="Close">
											<span aria-hidden="true">&times;</span>
										</button>
									</div>
								<?php
								} else if ($alertnya != null && $alertnya == "false") {
								?>
									<div class="alert alert-danger alert-dismissible fade show" role="alert">
										<strong>Error!</strong> Upload Header Gagal
										<button type="button" class="close" data-dismiss="alert" aria-label="Close">
											<span aria-hidden="true">&times;</span>
										</button>
									</div>
								<?php
								}
								?>
								<div class="form-group form-show-validation row">
									<label for="name" class="col-lg-12 col-md-12 col-sm-12 mt-sm-2 text-left setting-sub-head">
										Upload Header
									</label>
								</div>

								<div class="form-group form-show-validation row">
									<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Menu</label>
									<div class="col-lg-6 col-md-9 col-sm-8">
										<select class="form-control select" name="opt_menu" id="opt_menu" required>
											<option selected disabled value="">-</option>
											<option value="progress_kelas">Progress Kelas</option>
											<option value="rekomendasi_kelas">Rekomendasi Kelas</option>
										</select>
									</div>
								</div>

								<div class="form-group form-show-validation row">
									<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Upload Banner </label>
									<div class="col-lg-2 col-md-9 col-sm-8">
										<div class="input-file input-file-image">
											<img class="img-upload-preview img-square" width="100"
												src="#" onerror="this.onerror=null; this.src='<?= base_url() ?>uploads/banner/banner1.jpeg'" alt="preview">
											<input type="file" class="form-control form-control-file" id="uploadImg" name="uploadImg"
												accept="image/*" required="">
											<label for="uploadImg" class="btn btn-primary btn-round btn-xs"><i class="fa fa-upload"></i>
												Upload Banner</label>
										</div>
									</div>
								</div>

								<hr>
								<div class="form-group form-show-validation row">
									<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Golongan </label>
									<div class="col-lg-8 col-md-9 col-sm-8">
										<nav>

											<ul class="nav nav-tabs" id="myTab" role="tablist">
												<li class="nav-item">
													<a class="nav-link" id="home-tab" data-toggle="tab" role="tab" aria-controls="home"
														aria-selected="true" style="pointer-events: none;">Golongan</a>
												</li>
												<li class="nav-item"><a class="nav-link active" id="home-tab" data-toggle="tab"
														href="#nav-gol-1" role="tab" aria-controls="home" aria-selected="true">1</a></li>
												<li class="nav-item"><a class="nav-link " data-toggle="tab" href="#nav-gol-2" role="tab"
														aria-selected="true">2</a></li>
												<li class="nav-item"><a class="nav-link " data-toggle="tab" href="#nav-gol-3" role="tab"
														aria-selected="true">3</a></li>
												<li class="nav-item"><a class="nav-link " data-toggle="tab" href="#nav-gol-4" role="tab"
														aria-selected="true">4</a></li>
												<li class="nav-item"><a class="nav-link " data-toggle="tab" href="#nav-gol-5" role="tab"
														aria-selected="true">5</a></li>
												<li class="nav-item"><a class="nav-link " data-toggle="tab" href="#nav-gol-6" role="tab"
														aria-selected="true">6</a></li>
												<li class="nav-item"><a class="nav-link " data-toggle="tab" href="#nav-gol-etc" role="tab"
														aria-selected="true">ETC</a></li>
											</ul>

										</nav>

										<div class="tab-content">
											<div class="tab-pane fade show active" id="nav-gol-1" role="tabpanel" aria-labelledby="home-tab">
												<div class="row">

													<div class="col-md-6">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input  opt-all-gol" gol-target="opt-gol-1" type="checkbox"
																	id="opt-all-gol-1" checked="">
																<span class="form-check-sign ">Semua Golongan 1</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-1" type="checkbox" name="opt-gol[]" value="1"
																	checked="">
																<span class="form-check-sign">1</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-1" type="checkbox" name="opt-gol[]" value="1A"
																	checked="">
																<span class="form-check-sign">1A</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-1" type="checkbox" name="opt-gol[]" value="1B"
																	checked="">
																<span class="form-check-sign">1B</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-1" type="checkbox" name="opt-gol[]" value="1C"
																	checked="">
																<span class="form-check-sign">1C</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-1" type="checkbox" name="opt-gol[]" value="1D"
																	checked="">
																<span class="form-check-sign">1D</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-1" type="checkbox" name="opt-gol[]" value="1E"
																	checked="">
																<span class="form-check-sign">1E</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-1" type="checkbox" name="opt-gol[]" value="1F"
																	checked="">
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
																<input class="form-check-input  opt-all-gol" gol-target="opt-gol-2" type="checkbox"
																	id="opt-all-gol-2" checked="">
																<span class="form-check-sign ">Semua Golongan 2</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-2" type="checkbox" name="opt-gol[]" value="2A"
																	checked="">
																<span class="form-check-sign">2A</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-2" type="checkbox" name="opt-gol[]" value="2B"
																	checked="">
																<span class="form-check-sign">2B</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-2" type="checkbox" name="opt-gol[]" value="2C"
																	checked="">
																<span class="form-check-sign">2C</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-2" type="checkbox" name="opt-gol[]" value="2D"
																	checked="">
																<span class="form-check-sign">2D</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-2" type="checkbox" name="opt-gol[]" value="2E"
																	checked="">
																<span class="form-check-sign">2E</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-2" type="checkbox" name="opt-gol[]" value="2F"
																	checked="">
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
																<input class="form-check-input  opt-all-gol" gol-target="opt-gol-3" type="checkbox"
																	id="opt-all-gol-3" checked="">
																<span class="form-check-sign ">Semua Golongan 3</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-3" type="checkbox" name="opt-gol[]" value="3"
																	checked="">
																<span class="form-check-sign">3</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-3" type="checkbox" name="opt-gol[]" value="3A"
																	checked="">
																<span class="form-check-sign">3A</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-3" type="checkbox" name="opt-gol[]" value="3B"
																	checked="">
																<span class="form-check-sign">3B</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-3" type="checkbox" name="opt-gol[]" value="3C"
																	checked="">
																<span class="form-check-sign">3C</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-3" type="checkbox" name="opt-gol[]" value="3D"
																	checked="">
																<span class="form-check-sign">3D</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-3" type="checkbox" name="opt-gol[]" value="3E"
																	checked="">
																<span class="form-check-sign">3E</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-3" type="checkbox" name="opt-gol[]" value="3F"
																	checked="">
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
																<input class="form-check-input  opt-all-gol" gol-target="opt-gol-4" type="checkbox"
																	id="opt-all-gol-4" checked="">
																<span class="form-check-sign ">Semua Golongan 4</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-4" type="checkbox" name="opt-gol[]" value="4"
																	checked="">
																<span class="form-check-sign">4</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-4" type="checkbox" name="opt-gol[]" value="4A"
																	checked="">
																<span class="form-check-sign">4A</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-4" type="checkbox" name="opt-gol[]" value="4B"
																	checked="">
																<span class="form-check-sign">4B</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-4" type="checkbox" name="opt-gol[]" value="4C"
																	checked="">
																<span class="form-check-sign">4C</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-4" type="checkbox" name="opt-gol[]" value="4D"
																	checked="">
																<span class="form-check-sign">4D</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-4" type="checkbox" name="opt-gol[]" value="4E"
																	checked="">
																<span class="form-check-sign">4E</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-4" type="checkbox" name="opt-gol[]" value="4F"
																	checked="">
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
																<input class="form-check-input  opt-all-gol" gol-target="opt-gol-5" type="checkbox"
																	id="opt-all-gol-5" checked="">
																<span class="form-check-sign ">Semua Golongan 5</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">

													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-5" type="checkbox" name="opt-gol[]" value="5"
																	checked="">
																<span class="form-check-sign">5</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-5" type="checkbox" name="opt-gol[]" value="5A"
																	checked="">
																<span class="form-check-sign">5A</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-5" type="checkbox" name="opt-gol[]" value="5B"
																	checked="">
																<span class="form-check-sign">5B</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-5" type="checkbox" name="opt-gol[]" value="5C"
																	checked="">
																<span class="form-check-sign">5C</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-5" type="checkbox" name="opt-gol[]" value="5D"
																	checked="">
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
																<input class="form-check-input  opt-all-gol" gol-target="opt-gol-6" type="checkbox"
																	id="opt-all-gol-6" checked="">
																<span class="form-check-sign ">Semua Golongan 6</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">

													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-6" type="checkbox" name="opt-gol[]" value="6"
																	checked="">
																<span class="form-check-sign">6</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-6" type="checkbox" name="opt-gol[]" value="6A"
																	checked="">
																<span class="form-check-sign">6A</span>
															</label>
														</div>
													</div>
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-6" type="checkbox" name="opt-gol[]" value="6B"
																	checked="">
																<span class="form-check-sign">6B</span>
															</label>
														</div>
													</div>
												</div>
												<div class="row">
													<div class="col-md-4">
														<div class="form-check">
															<label class="form-check-label">
																<input class="form-check-input opt-gol opt-gol-6" type="checkbox" name="opt-gol[]" value="6C"
																	checked="">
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
																<input class="form-check-input opt-gol opt-gol-etc" type="checkbox" name="opt-gol[]" value="PMDP"
																	checked="">
																<span class="form-check-sign">PMDP</span>
															</label>
														</div>
													</div>
												</div>
											</div>

										</div>


										<!-- <div class="dropdown">
											<button class="btn  dropdown-toggle" type="button" id="btn_showGolongan" data-toggle="modal"
												data-target="#modalGolongan">
												Tampilkan golongan
											</button>
										</div> -->

									</div>
								</div>
							</div>
							<form method="post" action="<?= base_url('admin/upload_header_new') ?>" enctype="multipart/form-data">
								<!-- Input dan select kamu di sini -->

								<div class="card-footer">
									<div class="form-group form-show-validation row">
										<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left"></label>
										<div class="col-lg-3 col-md-9 col-sm-8">
											<input type="submit" class="btn btn-success btn-lg" value="Simpan" name="btn_simpan">
										</div>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>




</div>



<!-- MODAL GOLONGAN -->
<div class="modal " id="modalGolongan" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header" style="padding-bottom: 0px;">
				<h5 class="modal-title" id="exampleModalLabel">

					<nav>

						<ul class="nav nav-tabs" id="myTab" role="tablist">
							<li class="nav-item">
								<a class="nav-link" id="home-tab" data-toggle="tab" role="tab" aria-controls="home" aria-selected="true"
									style="pointer-events: none;">Golongan</a>
							</li>
							<li class="nav-item"><a class="nav-link active" id="home-tab" data-toggle="tab" href="#nav-gol-1"
									role="tab" aria-controls="home" aria-selected="true">1</a></li>
							<li class="nav-item"><a class="nav-link " data-toggle="tab" href="#nav-gol-2" role="tab"
									aria-selected="true">2</a></li>
							<li class="nav-item"><a class="nav-link " data-toggle="tab" href="#nav-gol-3" role="tab"
									aria-selected="true">3</a></li>
							<li class="nav-item"><a class="nav-link " data-toggle="tab" href="#nav-gol-4" role="tab"
									aria-selected="true">4</a></li>
							<li class="nav-item"><a class="nav-link " data-toggle="tab" href="#nav-gol-5" role="tab"
									aria-selected="true">5</a></li>
							<li class="nav-item"><a class="nav-link " data-toggle="tab" href="#nav-gol-6" role="tab"
									aria-selected="true">6</a></li>
							<li class="nav-item"><a class="nav-link " data-toggle="tab" href="#nav-gol-etc" role="tab"
									aria-selected="true">ETC</a></li>

						</ul>


					</nav>
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<form action="<?= base_url('admin/setting_golongan_kelas') ?>" method="POST">
				<div class="modal-body">


					<div class="tab-content">
						<div class="tab-pane fade show active" id="nav-gol-1" role="tabpanel" aria-labelledby="home-tab">
							<div class="row">

								<div class="col-md-6">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input  opt-all-gol" gol-target="opt-gol-1" type="checkbox"
												id="opt-all-gol-1" checked="">
											<span class="form-check-sign ">Semua Golongan 1</span>
										</label>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-1" type="checkbox" name="opt-gol[]" value="1"
												checked="">
											<span class="form-check-sign">1</span>
										</label>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-1" type="checkbox" name="opt-gol[]" value="1A"
												checked="">
											<span class="form-check-sign">1A</span>
										</label>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-1" type="checkbox" name="opt-gol[]" value="1B"
												checked="">
											<span class="form-check-sign">1B</span>
										</label>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-1" type="checkbox" name="opt-gol[]" value="1C"
												checked="">
											<span class="form-check-sign">1C</span>
										</label>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-1" type="checkbox" name="opt-gol[]" value="1D"
												checked="">
											<span class="form-check-sign">1D</span>
										</label>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-1" type="checkbox" name="opt-gol[]" value="1E"
												checked="">
											<span class="form-check-sign">1E</span>
										</label>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-1" type="checkbox" name="opt-gol[]" value="1F"
												checked="">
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
											<input class="form-check-input  opt-all-gol" gol-target="opt-gol-2" type="checkbox"
												id="opt-all-gol-2" checked="">
											<span class="form-check-sign ">Semua Golongan 2</span>
										</label>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-2" type="checkbox" name="opt-gol[]" value="2A"
												checked="">
											<span class="form-check-sign">2A</span>
										</label>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-2" type="checkbox" name="opt-gol[]" value="2B"
												checked="">
											<span class="form-check-sign">2B</span>
										</label>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-2" type="checkbox" name="opt-gol[]" value="2C"
												checked="">
											<span class="form-check-sign">2C</span>
										</label>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-2" type="checkbox" name="opt-gol[]" value="2D"
												checked="">
											<span class="form-check-sign">2D</span>
										</label>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-2" type="checkbox" name="opt-gol[]" value="2E"
												checked="">
											<span class="form-check-sign">2E</span>
										</label>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-2" type="checkbox" name="opt-gol[]" value="2F"
												checked="">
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
											<input class="form-check-input  opt-all-gol" gol-target="opt-gol-3" type="checkbox"
												id="opt-all-gol-3" checked="">
											<span class="form-check-sign ">Semua Golongan 3</span>
										</label>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-3" type="checkbox" name="opt-gol[]" value="3"
												checked="">
											<span class="form-check-sign">3</span>
										</label>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-3" type="checkbox" name="opt-gol[]" value="3A"
												checked="">
											<span class="form-check-sign">3A</span>
										</label>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-3" type="checkbox" name="opt-gol[]" value="3B"
												checked="">
											<span class="form-check-sign">3B</span>
										</label>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-3" type="checkbox" name="opt-gol[]" value="3C"
												checked="">
											<span class="form-check-sign">3C</span>
										</label>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-3" type="checkbox" name="opt-gol[]" value="3D"
												checked="">
											<span class="form-check-sign">3D</span>
										</label>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-3" type="checkbox" name="opt-gol[]" value="3E"
												checked="">
											<span class="form-check-sign">3E</span>
										</label>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-3" type="checkbox" name="opt-gol[]" value="3F"
												checked="">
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
											<input class="form-check-input  opt-all-gol" gol-target="opt-gol-4" type="checkbox"
												id="opt-all-gol-4" checked="">
											<span class="form-check-sign ">Semua Golongan 4</span>
										</label>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-4" type="checkbox" name="opt-gol[]" value="4"
												checked="">
											<span class="form-check-sign">4</span>
										</label>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-4" type="checkbox" name="opt-gol[]" value="4A"
												checked="">
											<span class="form-check-sign">4A</span>
										</label>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-4" type="checkbox" name="opt-gol[]" value="4B"
												checked="">
											<span class="form-check-sign">4B</span>
										</label>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-4" type="checkbox" name="opt-gol[]" value="4C"
												checked="">
											<span class="form-check-sign">4C</span>
										</label>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-4" type="checkbox" name="opt-gol[]" value="4D"
												checked="">
											<span class="form-check-sign">4D</span>
										</label>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-4" type="checkbox" name="opt-gol[]" value="4E"
												checked="">
											<span class="form-check-sign">4E</span>
										</label>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-4" type="checkbox" name="opt-gol[]" value="4F"
												checked="">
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
											<input class="form-check-input  opt-all-gol" gol-target="opt-gol-5" type="checkbox"
												id="opt-all-gol-5" checked="">
											<span class="form-check-sign ">Semua Golongan 5</span>
										</label>
									</div>
								</div>
							</div>
							<div class="row">

								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-5" type="checkbox" name="opt-gol[]" value="5A"
												checked="">
											<span class="form-check-sign">5A</span>
										</label>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-5" type="checkbox" name="opt-gol[]" value="5B"
												checked="">
											<span class="form-check-sign">5B</span>
										</label>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-5" type="checkbox" name="opt-gol[]" value="5C"
												checked="">
											<span class="form-check-sign">5C</span>
										</label>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-5" type="checkbox" name="opt-gol[]" value="5D"
												checked="">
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
											<input class="form-check-input  opt-all-gol" gol-target="opt-gol-6" type="checkbox"
												id="opt-all-gol-6" checked="">
											<span class="form-check-sign ">Semua Golongan 6</span>
										</label>
									</div>
								</div>
							</div>
							<div class="row">

								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-6" type="checkbox" name="opt-gol[]" value="6A"
												checked="">
											<span class="form-check-sign">6A</span>
										</label>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-6" type="checkbox" name="opt-gol[]" value="6B"
												checked="">
											<span class="form-check-sign">6B</span>
										</label>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-4">
									<div class="form-check">
										<label class="form-check-label">
											<input class="form-check-input opt-gol opt-gol-6" type="checkbox" name="opt-gol[]" value="6C"
												checked="">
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
											<input class="form-check-input opt-gol opt-gol-etc" type="checkbox" name="opt-gol[]" value="PMDP"
												checked="">
											<span class="form-check-sign">PMDP</span>
										</label>
									</div>
								</div>
							</div>
						</div>

					</div>



				</div>
				<div class="modal-footer">
					<input type="submit" class="btn btn-primary" value="Simpan">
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