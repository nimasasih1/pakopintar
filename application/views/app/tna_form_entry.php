<?php
$roles_id 	= $_SESSION['sess_userdata_pakopintar']['roles_id'];
$roles_name	= $_SESSION['sess_userdata_pakopintar']['roles_name'];
?>

<?php $this->load->view('app/base/header');  ?>

<style type="text/css">

</style>

<div class="main-panel">
	<div style="height:8%;"></div>
	<div class="bg-primary2 pt-4 pb-5">
		<div class="container text-white py-2">
			<div class="d-flex align-items-center">
				<div class="mr-3">
					<h1 class="mb-3 mt-3">Form Permintaan Training</h1>
					<!-- <h5 class="op-7 mb-3">Temukan daftar kelas yang cocok sesuai dengan departemen dan kebutuhan kamu</h5> -->
				</div>
				<!-- <div class="ml-auto">
					<a href="#" class="btn btn-info btn-round">Manage</a>
				</div> -->
			</div>
		</div>
	</div>

	<div class="container mt--5">
		<div class="page-inner mt--3">

			<div class="card">
				<div class="card-body">

					<div class="row mt-4">
						<div class="col-md-8 mx-auto text-center">
							<span class="badge badge-primary badge-pill">Pengajuan</span>
							<h1 class="mt-0"><b>Form Permintaan Training</b></h1>
							<h5 class="mt-0"><b>PAKO GROUP</b></h5>
						</div>
					</div>

					<hr style="width:30%">

					<div class="row justify-content-center m-0">
						<div class="col-md-10">
							<h6 class="heading-small text-muted"><b>RENCANA MAN POWER</b></h6>
							<hr class="mt-2 mb-2">

							<div class="pl-5">
								<?php if (!$param) : ?>
									<form method="GET">
										<div class="form-group form-show-validation row ">
											<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">EMPLOYEE</label>
											<div class="col-lg-9 col-md-9 col-sm-8">
												<select id="select-trainer" class="form-control" name="employee" required>
													<option selected disabled=""></option>
												</select>
											</div>
										</div>
										<div class="form-group form-show-validation row ">
											<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">JENIS PENGEMBANGAN</label>
											<div class="col-lg-9 col-md-9 col-sm-8">
												<select class="form-control selectpicker" name="classtipe" required>
													<option value="">Pilih salah satu</option>
													<option value="1">TRAINING</option>
													<option value="2">REFRESHMENT</option>
													<option value="3">PROJECT</option>
													<option value="4">MENTORING</option>
													<option value="5">BENCHMARK</option>
												</select>
											</div>
										</div>
										<div class="row">
											<div class="col text-right mr-2 mt-2">
												<button type="submit" class="btn btn-primary">submit</button>
											</div>
										</div>
									</form>
								<?php endif; ?>
							</div>

							<?php if ($param) : ?>

								<div class="pl-5">
									<div class="form-group form-show-validation row ">
										<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">EMPLOYEE</label>
										<div class="col-lg-9 col-md-9 col-sm-8">
											<input class="form-control text-default" type="text" readonly value="<?= $employee->nama; ?>">
										</div>
									</div>
									<div class="form-group form-show-validation row ">
										<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">JENIS PENGEMBANGAN</label>
										<div class="col-lg-9 col-md-9 col-sm-8">
											<input class="form-control text-default" type="text" readonly value="<?= $training; ?>">
										</div>
									</div>
								</div>

								<div class="table-responsive mt-4">
									<div class="col text-right mr-2">
										<button class="btn btn-sm btn-primary" id="add"><i class="fa fa-plus"></i> <b>Tambah
												Training</b></button>
									</div>
									<table id="basic-datatables" class="display table table-striped table-hover" width="100%">
										<thead>
											<tr class="text-center">
												<th width="60%">Judul Training</th>
												<th width="35%">Agenda</th>
												<th width="5%"></th>
											</tr>
										</thead>
										<tbody>
											<?php foreach ($request_tna as $key => $value) : ?>
												<tr>
													<td>
														<?php
														if ($value['class_name'] == 'lainnya') {
															echo $value['other_class'];
														} else {
															echo $value['class_name'];
														}
														?>
													</td>
													<td><?= $value['start_date']; ?> s/d <?= $value['end_date']; ?></td>
													<td>
														<a href="<?= base_url('app/delete_request_tna/' . $param . '/' . $param2 . '/' . $value['id'] . '') ?>">
															<button class="btn btn-danger btn-sm"><span>&times;</span></button>
														</a>
													</td>
												</tr>
											<?php endforeach; ?>
										</tbody>
									</table>
								</div>
							<?php endif; ?>


						</div>
					</div>
				</div>

			</div>
		</div>
	</div>



	<div class="modal fade" id="add-tna" tabindex="-1" role="dialog" aria-labelledby="addUsers" aria-hidden="true">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">ADD TNA</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>

				<form action="<?php base_url('app/submit_request_tna'); ?>" method="POST">

					<input type="hidden" name="txt_npk" value="<?= $employee->npk; ?>">
					<input type="hidden" name="txt_nama" value="<?= $employee->nama; ?>">
					<input type="hidden" name="txt_training" value="<?= $training; ?>">
					<div class="modal-body">

						<div class="row justify-content-center m-0">

							<div class="col-md-12">

								<div class="row">
									<div class="col-6">
										<h6 class="heading-small text-muted"><b>INFORMASI TRAINING</b></h6>
									</div>
								</div>

								<hr class="mt-2 mb-2">

								<div class="pl-5">

									<div class="row">
										<div class="col-md-6">
											<div class="form-group">
												<label class="form-control-label text-default" for="input-country">KATEGORI</label>
												<select class="form-control categoryclass" name="txt_categoryclass" id="categoryclassmain">
													<option value="">Pilih salah satu</option>
													<option value="1">BASIC MENTALITY</option>
													<option value="2">LEADERSHIP</option>
													<option value="3">TECHNICAL SKILL</option>
												</select>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label class="form-control-label text-default" for="input-country">PROSES PENGEMBANGAN</label>
												<select class="form-control dev_process" name="txt_process" id="dev_process">
													<option value="">Pilih salah satu</option>
													<option value="INTERNAL">INTERNAL</option>
													<option value="EKSTERNAL">EKSTERNAL</option>
												</select>
											</div>
										</div>
										<!-- <div class="col-md-12">
											<div class="form-group">
												<label class="form-control-label text-default" for="input-address">JUDUL PENGEMBANGAN</label>
												<select class="form-control recomenclass" name="txt_classname" id="recomenclassmain">
												</select>
											</div>
											<div id="lainnya" style="display:none">
												<div class="form-group">
													<textarea class="form-control text-default" cols="30" rows="5" autocomplete="off" name="otherclass"></textarea>
												</div>
											</div>
										</div> -->
									</div>

									<div class="row">

										<div class="col-md-6">
											<div class="form-group">
												<label class="form-control-label text-default" for="exampleDatepicker">TANGGAL MULAI</label>
												<div class="input-group input-group-merge">
													<input class="form-control datepicker text-default" placeholder="Select date" name="start_date" autocomplete="off">
													<div class="input-group-append">
														<span class="input-group-text"><i class="fa fa-calendar"></i></span>
													</div>
												</div>
											</div>
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label class="form-control-label text-default" for="exampleDatepicker">TANGGAL SELESAI</label>
												<div class="input-group input-group-merge">
													<input class="form-control datepicker text-default" placeholder="Select date" name="end_date" autocomplete="off">
													<div class="input-group-append">
														<span class="input-group-text"><i class="fa fa-calendar"></i></span>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>

					</div>
					<div class="modal-footer border-0">
						<button type="submit" id="addRowButton" class="btn btn-primary">Ajukan</button>
						<button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
					</div>
				</form>

			</div>
		</div>
	</div>

	<?php $this->load->view('app/base/base_js');  ?>

	<script type="text/javascript">
		$('#tb-kelas').DataTable({});
		$('#basic-datatables').dataTable({
			lengthChange: false,
			searching: false
		});
	</script>

	<script type="text/javascript">
		$(function() {
			$('.datepicker').datepicker({
				format: "yyyy-mm",
				startView: "months",
				minViewMode: "months"
			});
		});
	</script>

	<script>
		$(document).ready(function() {
			$("#add").click(function() {
				$("#add-tna").modal();
				$('.datepicker').datepicker();
				$('.select-modal').select2({
					theme: "bootstrap",
				});
			});
		});
	</script>

	<!-- <script type="text/javascript">
		$(document).ready(function () {
			$('.categoryclass').on('change', function () {
				var key = $(this).val();
				var process = $("#process").val();
				console.log(process);
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('app/get_class') ?>",
					dataType: "JSON",
					data: {
						key: key
					},
					cache: false,
					success: function (data) {
						// console.log(data);
						var $recomenclass = $('.recomenclass');
						$recomenclass.empty();
            $recomenclass.append("<option value='-'>Pilih Salah satu</option>");
						for (var i = 0; i < data.length; i++) {
							$recomenclass.append("<option id='" + data[i].id + "' value='" + data[i].class_name + "'>" +
								data[i].class_name + "</option>");
						}
						$recomenclass.append("<option id='100' value='lainnya'>Lainnya</option>");
						$recomenclass.change();

					}
				});
			});
		})
	</script> -->


	<script type="text/javascript">
		$(document).ready(function() {
			$('.dev_process').on('change', function() {
				var param = $(this).val();
				var key = $(".categoryclass").val();
				console.log(param);
				console.log(key);
				$.ajax({
					type: "POST",
					url: "<?php echo base_url('app/get_class') ?>",
					dataType: "JSON",
					data: {
						key: key,
						param: param
					},
					cache: false,
					success: function(data) {
						// console.log(data);
						var $recomenclass = $('.recomenclass');
						$recomenclass.empty();
						$recomenclass.append("<option value='-'>Pilih Salah satu</option>");
						for (var i = 0; i < data.length; i++) {
							$recomenclass.append("<option id='" + data[i].id + "' value='" + data[i].class_name + "'>" +
								data[i].class_name + "</option>");
						}
						$recomenclass.append("<option id='100' value='lainnya'>Lainnya</option>");
						$recomenclass.change();
					}
				});
			});
		})
	</script>



	<script type="text/javascript">
		$(document).ready(function() {
			$('.recomenclass').on('change', function() {
				var key = $(this).val();
				console.log(key);

				if (key == "lainnya") {
					document.getElementById('lainnya').style.display = 'block';
				}

			});
		})
	</script>


	<script>
		$(document).ready(function() {
			// TRAINER
			$("#select-trainer").select2({
				tags: [],
				// multiple: true,
				// tokenSeparators: [',', ' '],
				minimumInputLength: 2,
				minimumResultsForSearch: 10,
				ajax: {
					url: "<?= base_url('admin/get_request_list_employee') ?>",
					dataType: "json",
					type: "GET",
					data: function(params) {

						var queryParameters = {
							nama: params.term
						}
						console.log(queryParameters);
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
		})
	</script>


	</body>

	</html>