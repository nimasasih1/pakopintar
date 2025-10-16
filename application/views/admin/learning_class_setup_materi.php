<?php $this->load->view('admin/base/header');  ?>

<?php

function formatSizeUnits($bytes)
{
	if ($bytes >= 1073741824) {
		$bytes = number_format($bytes / 1073741824, 2) . ' TB';
	} elseif ($bytes >= 1048576) {
		$bytes = number_format($bytes / 1048576, 2) . ' GB';
	} elseif ($bytes >= 1024) {
		$bytes = number_format($bytes / 1024, 2) . ' MB';
	} elseif ($bytes > 1) {
		$bytes = $bytes . ' KB';
	} elseif ($bytes == 1) {
		$bytes = $bytes . ' byte';
	} else {
		$bytes = '0 bytes';
	}

	return $bytes;
}

?>

<style type="text/css">
	.btn_del_vid {
		cursor: pointer;
	}
</style>

<div class="main-panel">
	<div class="container">
		<div class="panel-header bg-primary-gradient">
			<div class="page-inner py-5">
				<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
					<div>
						<h2 class="text-white pb-2 fw-bold"><?= $detail_kelas['class_name'] ?></h2>
						<h5 class="text-white op-7 mb-2">Created by <?= $detail_kelas['create_by_name'] ?></h5>
					</div>
					<div class="ml-md-auto py-2 py-md-0">
						<!-- <a href="#" class="btn btn-white btn-border btn-round mr-2">Manage</a> -->
						<a href="#" class="btn btn-success btn-round">Kelas Aktif</a>
					</div>
				</div>
			</div>
		</div>
		<div class="page-inner mt--5">
			<div class="row mt--2">
				<div class="col-md-10 col-xs-12">
					<div class="card full-height">
						<div class="card-body">

							<?php $this->load->view('admin/base/learning_class_setup_menu_nav');  ?>

							<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">

								<div class="ml-md-auto py-2 py-md-0">
									<!-- <a href="#" class="btn btn-outline-primary btn-round btn-sm"></a> -->
									<!-- <button class="btn btn-outline-primary btn-round btn-sm" data-toggle="modal" data-target="#modal_tipe_materi">
										<i class="fa fa-plus"></i> Tambahkan Materi
									</button> -->
									<button class="btn btn-outline-primary btn-round btn-sm" data-toggle="modal" data-target="#modal_add_pdf">
										<i class="fa fa-plus"></i> Materi PDF
									</button>
									<button class="btn btn-outline-primary btn-round btn-sm" data-toggle="modal" data-target="#addRowModal">
										<i class="fa fa-plus"></i> Materi Video
									</button>
								</div>
							</div>


							<?php $n = 1;
							foreach ($list_materi as $key => $value) { ?>

								<ul class="list-group list-group-bordered mt-3">

									<div class="card" style="border:1px solid #e3ebf6; box-shadow: none;">
										<div class="card-body">
											<div class="row">
												<div class="col-3" style="min-width: 200px;">
													<?php if ($value['jenis_materi'] == 'MAT1') { ?>
														<video id="video" class="video-js vjs-theme-fantasy" controls preload style="width: 200px;" muted data-setup='{ "fluid": true }' controlsList="nodownload" data-setup='{"autoplay": false}'>
															<source src="<?= base_url('uploads/materi/videos/') . $value['source'] ?>" type="video/mp4">
														</video>
													<?php } else if ($value['jenis_materi'] == 'MAT2') { ?>
														<div class="col-3 text-center mx-auto" style="min-width: 200px;">
															<div style="pointer-events: none;user-select: none;display: block;">
																<!-- <a href="<?= base_url('uploads/materi/') . $value['source'] ?>" target="_blank">
																	<img src="<?= base_url('assets/img/pdf.png') ?>" style="width: 100px;" alt="PDF Icon">
																</a> -->
																<embed src="<?= base_url('uploads/materi/') . $value['source'] ?>" type="application/pdf" style="width: 200px; height: 100px">
															</div>
														</div>
													<?php } ?>
												</div>
												<div class=" col-7" style="padding-left: 20px;">
													<h4 style="font-weight: bold"><?= $value['nama_materi'] ?></h4>
													<h6>Size : <?= formatSizeUnits($value['file_size']) ?></h6>
													<h6>Upload Date : <?= date('d-M-Y', strtotime($value['creation_date'])) ?> </h6>
												</div>
												<div class="col-2 text-center mx-auto">
													<div class="dropdown">
														<button class="btn btn-primary dropdown-toggle btn-sm" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Menu</button>
														<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
															<a class="dropdown-item" href="#">Ganti judul</a>
															<?= form_open() ?>
															<input type="hidden" name="vid_id" value="<?= $value['id'] ?>">

															<a class="dropdown-item btn_update_vid" data-id="<?= $value['id'] ?>" data-learn="<?= $value['id_learning_class'] ?>" data-name="<?= $value['nama_materi'] ?>">Ganti Video</a>

															<a class="dropdown-item" href="<?= base_url('uploads/materi/videos/') . $value['source'] ?>" download> Download Video</a>
															<a class="dropdown-item" href="<?= base_url('uploads/materi/') . $value['source'] ?>" download> Download PDF</a>

															<input type="submit" name="btn_del_vid" class="dropdown-item btn_del_vid" value="Delete">
															<?= form_close() ?>
														</div>
													</div>
												</div>
											</div>


										</div>
									</div>

								</ul>





							<?php } ?>

						</div>

					</div>
				</div>
			</div>
		</div>
	</div>


	<!-- Modal -->

	<div class="modal fade" id="modal_tipe_materi" tabindex="-1" role="dialog" aria-hidden="true" data-keyboard="false" data-backdrop="static">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header border-0">
					<h5 class="modal-title">
						BUAT MATERI
					</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>

				<div class="modal-body">
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<label for="exampleInputEmail1 col-md-3">Jenis Materi</label>
								<select class="form-control select" id="opt_jenis_materi" style="width: 100%;">
									<option value="MAT1">Video</option>
									<option value="MAT2">PDF</option>
								</select>
							</div>
						</div>
					</div>

				</div>
				<div class="row">
					<div class="col-md-12">
						<center>
							<button type="button" onClick="add_materi()" class="btn btn-primary mb-4" name="btn_jenis_materi" id="btn_jenis_materi">Pilih</button>
						</center>
					</div>
				</div>

			</div>
		</div>
	</div>

	<!-- modal upload video -->
	<div class="modal fade" id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true" data-keyboard="false" data-backdrop="static">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header border-0">
					<h5 class="modal-title">
						Materi
					</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn_close_modal_upload">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<form method="POST" enctype="multipart/form-data" id="frmUpload" action="<?= base_url('admin/upload_video/' . $id_class); ?>">
					<div class="modal-body">

						<div class="row">
							<div class="col-sm-12">
								<div class="form-group form-group-default">
									<label>Nama Materi</label>
									<input id="addName" name="nama_kelas" type="text" class="form-control" placeholder="Tuliskan nama materi" required>
								</div>

								<div class="form-group form-group-default">
									<label>Video</label>
									<input id="vid" name="vid" type="file" class="form-control" accept="video/mp4,video/x-m4v,video/*" required>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="text-right">
								<span id="ct_upspeed" class="pull-right"></span>
							</div>
							<div class="col-12 fade" id="wrap-progress">
								<div class="progress">
									<div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%" id="upl-progress-bar"></div>
								</div>
								<span id="pUploadProgress"></span>
							</div>
						</div>
					</div>
					<div class="modal-footer border-0">
						<button type="submit" class="btn btn-primary">Unggah Video</button>
						<!-- <input type="submit" class="btn btn-primary" value="Tambahkan" name="btn_add_materi"> -->
						<button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!--  modal materi pdf -->
	<div class="modal fade" id="modal_add_pdf" tabindex="-1" role="dialog" aria-hidden="true" data-keyboard="false" data-backdrop="static">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header border-0">
					<h5 class="modal-title">
						Buat Materi PDF
					</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn_close_modal_upload_pdf">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<!-- Upload video baru -->
				<form method="POST" enctype="multipart/form-data" id="frmUploadVideo" action="<?= base_url('admin/upload_video/' . $id_class); ?>">
					<div class="modal-body">

						<div class="row">
							<div class="col-sm-12">
								<div class="form-group form-group-default">
									<label>Nama Materi</label>
									<input id="addName" name="nama_kelas" type="text" class="form-control" placeholder="Tuliskan nama materi" required>
								</div>

								<div class="form-group form-group-default">
									<label>File PDF</label>
									<input id="pdf_file" name="pdf_file" type="file" class="form-control" accept="application/pdf" required>
								</div>
							</div>

						</div>
						<div class="row">
							<div class="text-right">
								<span id="ct_upspeed_pdf" class="pull-right"></span>
							</div>
							<div class="col-12 fade" id="wrap-progress_pdf">
								<div class="progress">
									<div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%" id="upl-progress-bar_pdf"></div>
								</div>
								<span id="pUploadProgress_pdf"></span>
							</div>
						</div>
					</div>
					<div class="modal-footer border-0">
						<input type="submit" class="btn btn-primary" value="Tambahkan" name="btn_add_materi_pdf">
						<button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- modal materi unggah video -->
	<div class="modal fade" id="updateRowModal" tabindex="-1" role="dialog" aria-hidden="true" data-keyboard="false" data-backdrop="static">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header border-0">
					<h5 class="modal-title">
						Update Materi
					</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn_close_modal_upload">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<!-- Update video -->
				<!-- Upload PDF -->
				<form method="POST" enctype="multipart/form-data" id="frmUploadPdf" action="<?= base_url('admin/upload_materi_pdf/' . $id_class); ?>">
					<div class="modal-body">
						<div class="row">
							<div class="col-sm-12">
								<div class="form-group form-group-default">
									<label>Nama Materi</label>
									<input id="idclass" name="idclass" type="hidden" class="form-control" placeholder="Tuliskan nama materi" required readonly>
									<input id="idlearn" name="idlearn" type="text" class="form-control" placeholder="Tuliskan nama materi" required readonly>
									<input id="nameclass" name="nameclass" type="text" class="form-control" placeholder="Tuliskan nama materi" required readonly>
								</div>
								<div class="form-group form-group-default">
									<label>Video</label>
									<input id="vid" name="vid" type="file" class="form-control" accept="video/mp4,video/x-m4v,video/*" required>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="text-right">
								<span id="ct_upspeed" class="pull-right"></span>
							</div>
							<div class="col-12 fade" id="wrap-progress">
								<div class="progress">
									<div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%" id="upl-progress-bar"></div>
								</div>
								<span id="pUploadProgress"></span>
							</div>
						</div>
					</div>
					<div class="modal-footer border-0">
						<input type="submit" class="btn btn-primary" value="Tambahkan" name="btn_add_materi">
						<button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
					</div>
				</form>
			</div>
		</div>
	</div>


	<!-- Modal Buat Materi PDF -->
	<div class="modal fade" id="modal_add_pdf" tabindex="-1" role="dialog" aria-hidden="true" data-keyboard="false" data-backdrop="static">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header border-0">
					<h5 class="modal-title">Buat Materi PDF</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn_close_modal_upload_pdf">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<form method="POST" enctype="multipart/form-data" id="frmUploadPDF" action="<?= base_url('admin/upload_video/' . $id_class); ?>">
					<div class="modal-body">
						<div class="row">
							<div class="col-sm-12">
								<div class="form-group form-group-default">
									<label>Nama Materi</label>
									<input id="addName" name="nama_kelas" type="text" class="form-control" placeholder="Tuliskan nama materi" required>
								</div>
								<div class="form-group form-group-default">
									<label>File PDF</label>
									<input id="pdf_file" name="pdf_file" type="file" class="form-control" accept="application/pdf" required>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="text-right">
								<span id="ct_upspeed_pdf" class="pull-right"></span>
							</div>
							<div class="col-12 fade" id="wrap-progress-pdf">
								<div class="progress">
									<div class="progress-bar progress-bar-striped progress-bar-animated"
										role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
										style="width: 0%" id="upl-progress-bar-pdf">
									</div>
								</div>
								<span id="pUploadProgress_pdf"></span>
							</div>
						</div>
					</div>
					<div class="modal-footer border-0">
						<input type="submit" class="btn btn-primary" value="Tambahkan" name="btn_add_materi_pdf">
						<button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
					</div>
				</form>
			</div>
		</div>
	</div>


</div>







</div>

<!--   Core JS Files   -->
<?php $this->load->view('admin/base/base_js');  ?>


<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
<script>
	$('#frmUpload').on('submit', function(e) {
		e.preventDefault();

		var formData = new FormData(this);
		var uploadProgress = $('#upl-progress-bar');
		var wrapProgress = $('#wrap-progress');
		var pUploadProgress = $('#pUploadProgress');

		wrapProgress.removeClass('fade');

		$.ajax({
			url: $(this).attr('action'), // pastikan url diarahkan ke fungsi upload_materi
			type: 'POST',
			data: formData,
			contentType: false,
			processData: false,
			dataType: 'json',
			xhr: function() {
				var xhr = new XMLHttpRequest();
				xhr.upload.addEventListener('progress', function(e) {
					if (e.lengthComputable) {
						var percentComplete = (e.loaded / e.total) * 100;
						uploadProgress.css('width', percentComplete + '%');
						pUploadProgress.text('Upload Progress: ' + percentComplete.toFixed(2) + '%');
					}
				}, false);
				return xhr;
			},
			success: function(response) {
				if (response.error) {
					Swal.fire({
						icon: 'error',
						title: 'Upload failed!',
						html: `${response.error}`,
						showConfirmButton: true
					}).then(() => {
						window.location.reload();
					});
				} else {
					Swal.fire({
						icon: 'success',
						title: 'Upload successful!',
						text: 'Your file has been uploaded successfully.',
						showConfirmButton: true
					}).then(() => {
						// Redirect ke halaman learning_class_setup setelah sukses upload
						window.location.href = 'https://pakopintar.test/learning_class_setup';
					});
				}
				wrapProgress.addClass('fade');
				uploadProgress.css('width', '0%');
				pUploadProgress.text('');
			}
		});
	});

	$('#frmUpload1').on('submit', function(e) {
		e.preventDefault();

		var formData = new FormData(this);
		var uploadProgress = $('#upl-progress-bar');
		var wrapProgress = $('#wrap-progress');
		var pUploadProgress = $('#pUploadProgress');

		wrapProgress.removeClass('fade');

		$.ajax({
			url: $(this).attr('action'), // pastikan url diarahkan ke fungsi upload_materi
			type: 'POST',
			data: formData,
			contentType: false,
			processData: false,
			dataType: 'json',
			xhr: function() {
				var xhr = new XMLHttpRequest();
				xhr.upload.addEventListener('progress', function(e) {
					if (e.lengthComputable) {
						var percentComplete = (e.loaded / e.total) * 100;
						uploadProgress.css('width', percentComplete + '%');
						pUploadProgress.text('Upload Progress: ' + percentComplete.toFixed(2) + '%');
					}
				}, false);
				return xhr;
			},
			success: function(response) {
				if (response.error) {
					Swal.fire({
						icon: 'error',
						title: 'Upload failed!',
						html: `${response.error}`,
						showConfirmButton: true
					}).then(() => {
						window.location.reload();
					});
				} else {
					Swal.fire({
						icon: 'success',
						title: 'Upload successful!',
						text: 'Your file has been uploaded successfully.',
						showConfirmButton: true
					}).then(() => {
						// Redirect ke halaman learning_class_setup setelah sukses upload
						window.location.href = 'https://pakopintar.test/learning_class_setup';
					});
				}
				wrapProgress.addClass('fade');
				uploadProgress.css('width', '0%');
				pUploadProgress.text('');
			}
		});
	});

	function add_materi() {

		var val = $('#opt_jenis_materi').val();
		$('#modal_tipe_materi').modal('hide');
		// $('#addRowModal').modal('show');
		// alert(val);
		// $('#btn_jenis_materi').click(function(e){
		// if (val == 'MAT2') {
		// Swal.fire({
		//   title: 'Oops...',
		//   html: 'Fitur ini akan tersedia dalam waktu dekat &#128541'
		// });
		// 	$('#modal_tipe_materi').modal('hide');
		// 	$('#modal_add_pdf').modal('show');
		// }else{

		// 	$('#modal_tipe_materi').modal('hide');
		// 	$('#addRowModal').modal('show');
		// }
		// alert('asd');
		// });
	}
</script>

</body>

</html>