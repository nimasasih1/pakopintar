<?php $this->load->view('admin/base/header');  ?>

<style>
	.td-link {
		font-weight: bold;
		color: #0b0b0b;
	}

	.td-link:hover {
		color: #000;
	}

	.flex-container {
		display: flex;
		flex-direction: column;
		/* Mengatur tata letak vertikal */
	}

	.bold {
		font-weight: bold;
		/* Memberikan teks bold */
		margin-bottom: 5px;
		/* Menambahkan margin bawah */
	}
</style>

<div class="main-panel">
	<div class="container">
		<div class="page-inner">
			<div class="page-header">
				<h4 class="page-title text-primary">PAKO PINTAR</h4>
				<ul class="breadcrumbs">
					<li class="nav-home">
						<a href="<?= base_url() ?>">
							<i class="flaticon-home"></i>
						</a>
					</li>
					<li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="#">Report</a>
					</li>
					<li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="#">Resume Laporan</a>
					</li>
				</ul>
			</div>
			<div class="row">
				<div class="col-md-12">
					<div class="card">
						<form method="GET">
							<div class="card-header">
								<div class="row">

									<div class="col-lg-2">
										<div class="form-group">
											<label>Tahun</label>
											<div class="input-group">
												<select class="form-control select" name="opt_tahun">
													<option selected disabled value="">-</option>
													<?php $year = date('Y');
													for ($i = 2020; $i <= $year; $i++) : ?>
														<option value="<?= $i; ?>" <?php if ($tahun == $i) {
																					echo 'selected';
																				} ?>><?= $i; ?></option>
													<?php endfor ?>
												</select>
											</div>
										</div>
									</div>

									<div class="col-lg-2">
										<div class="form-group">

											<label>Semester</label>
											<div class="input-group">
												<select class="form-control select" name="opt_semester">
													<option selected disabled value="">-</option>
													<option value="1"> semester 1</option>
													<option value="2"> semester 2</option>
												</select>
											</div>
										</div>
									</div>

									<div class="col-md-4">
										<div class="form-group">
											<label>Plant</label>
											<div class="input-group">
												<select class="form-control select" name="opt_plant" id="opt_plant">
													<option selected value="">-</option>
													<?php foreach ($list_plant as $key => $value) { ?>
														<option value="<?= $value['SUBAREA_NAME'] ?>" <?= $plant == $value['SUBAREA_NAME'] ? 'selected' : null ?>>
															<?= $value['AREA'] . ' - (' . $value['SUBAREA_NAME'] . ')' ?>
														</option>
													<?php } ?>
												</select>
											</div>
										</div>
									</div>

									<div class="col-md-4">
										<div class="form-group">
											<label>Dept <span class="text-danger">*</span></label>
											<div class="input-group">
												<select class="form-control select" name="opt_dept" id="opt_dept">
													<option selected value="">-</option>
													<!-- Opsi unit akan diperbarui di sini -->
												</select>
											</div>
										</div>
									</div>

									<div class="col-md-2">
										<div class="form-group">
											<div class="input-group mt-4">
												<button type="submit" class="btn btn-rounded btn-primary">Show</button>
											</div>
										</div>
									</div>

								</div>
							</div>
							<?php echo form_close(); ?>
						</form>
						<div class="card-body">

							<div class="table-responsive">
								<table id="basic-datatables" class="table table-striped">
									<thead class="thead-light">
										<tr>
											<th class="font-weight-bold">NO</th>
											<th class="font-weight-bold">TAHUN</th>
											<th class="font-weight-bold">SEMESTER</th>
											<th class="font-weight-bold">PLANT</th>
											<th class="font-weight-bold">DEPT</th>
											<th class="font-weight-bold">NAMA</th>
											<th class="font-weight-bold">DETAIL</th>
										</tr>
									</thead>
									<tbody>
										<?php $no = 1;
										foreach ($list_peserta as $val) : ?>
											<tr>
												<td><span class="badge badge-primary"><?= $no++; ?></span></td>
												<td><?= $val['tahun'] ?></td>
												<td><?= $val['semester'] ?></td>
												<td><?= $val['SUBAREA_NAME'] ?></td>
												<td><?= $val['UNIT_NAME'] ?></td>
												<td><?= $val['nama_user'] ?></td>
												<!-- <td class="text-center"><?= isset($val['nilai_pretest']) ? '<i class="fas fa-star" style="color:yellow;"></i><br>' . $val['nilai_pretest'] : null ?></td> -->
												<td>
													<button class="btn btn-primary btn-sm" id="detailButton" data-id="<?= $val['user_id'] ?>" data-semester="<?= $val['semester'] ?>">Detail</button>
												</td>
											</tr>
										<?php endforeach ?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- detail -->

			<div class="row">
				<div class="col-md-12">
					<div class="card">
						<div class="card-body" id="detailContent" style="display: none;">
							<h3><strong>SEMESTER 1</strong></h3>
							<hr>
							<div class="table-responsive">
								<div class="flex-container" id="header">
									<span class="bold">Nama : </span>
									<span class="bold">Plant : </span>
									<span class="bold">Dept :</span>
									<span class="bold">Sub Gol : </span>
								</div> <br>
								<table id="basic-datatables1" class="table table-striped">
									<thead class="thead-light">
										<tr>
											<th class="font-weight-bold">Kurikulum</th>
											<th class="font-weight-bold">Jenis Training</th>
											<th class="font-weight-bold">Sub Training</th>
											<th class="font-weight-bold">Nama Training</th>
											<th class="font-weight-bold">Available (Waktu)</th>
											<th class="font-weight-bold">Penyelesiain</th>
											<th class="font-weight-bold">Nilai Knowlage</th>
											<th class="font-weight-bold">Nilai Skill(Project)</th>
											<th class="font-weight-bold">Nilai Attitude</th>
											<th class="font-weight-bold">Keterangan</th>
										</tr>
									</thead>
									<tbody>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>


		</div>
	</div>
</div>
</div>


</div>

<!--   Core JS Files   -->
<?php $this->load->view('admin/base/base_js');  ?>


<script>
	$(document).ready(function() {
		$('#opt_plant').change(function() {
			var subarea = $(this).val();
			console.log('subarea : ', subarea);

			$.ajax({
				url: '<?= base_url('admin/get_unit') ?>',
				type: 'GET',
				data: {
					subarea: subarea
				},
				success: function(response) {
					console.log('ini data nya : ', response);
					var units = JSON.parse(response);
					var $opt_dept = $('#opt_dept');
					$opt_dept.empty();
					$opt_dept.append('<option selected value="">-</option>');

					units.forEach(function(unit) {
						// console.log('unit : ', unit);
						$opt_dept.append('<option value="' + unit.UNIT_NAME + '">' + unit.UNIT_NAME + '</option>');
					});
				}
			});
		});
	});


	$(document).ready(function() {
		$('#detailButton').on('click', function() {
			$('#detailContent').toggle();
			if ($('#detailContent').is(':visible')) {
				var user_id = $(this).data('id');
				var smt = $(this).data('semester');
				console.log('user_id : ', user_id);
				console.log('ini semester :', smt);
				$.ajax({
					url: '<?= base_url('admin/get_detail') ?>',
					type: 'GET',
					data: {
						user_id: user_id,
						semester: smt
					},
					dataType: 'json',
					success: function(data) {
						console.log('ini data nya : ', data);
						console.log('ini semester :', data.semester);
						var tbody = $('#basic-datatables1 tbody');
						tbody.empty();
						$.each(data, function(index, item) {
							var startDate = new Date(item.start_date);
							var endDate = new Date(item.end_date);
							var options = {
								year: 'numeric',
								month: 'short',
								day: 'numeric'
							};
							var formattedStartDate = startDate.toLocaleDateString('en-US', options);
							var formattedEndDate = endDate.toLocaleDateString('en-US', options);
							var status = item.is_feedback ? 'Selesai' : 'Belum Selesai';
							var row = '<tr>' +
								'<td>' + item.kurikulum + '</td>' +
								'<td>' + item.jenis_training + '</td>' +
								'<td>' + item.sub_training + '</td>' +
								'<td>' + item.nama_training + '</td>' +
								'<td>' + formattedStartDate + ' - ' + formattedEndDate + '</td>' +
								'<td>' + status + '</td>' +
								'<td>' + item.nilai_knowlage + '</td>' +
								'<td>' + item.nilai_skill + '</td>' +
								'<td>' + item.nilai_attitude + '</td>' +
								'<td>' + item.remaks + '</td>' +
								'</tr>';
							tbody.append(row);
						})

						$('#header').empty();
						$('#header').append('<span class="bold">Nama : ' + data[0].nama_user + '</span>');
						$('#header').append('<span class="bold">Plant : ' + data[0].SUBAREA_NAME + '</span>');
						$('#header').append('<span class="bold">Dept : ' + data[0].UNIT_NAME + '</span>');
						$('#header').append('<span class="bold">Sub Gol : ' + data[0].sub_gol + '</span>');
					}
				});
			}
		});
	});
</script>

<script type="text/javascript">
	$(document).ready(function() {
		$('#basic-datatables').DataTable({
			dom: 'Bfrtip',
			buttons: {
				buttons: [{
						extend: 'copy',
						className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
					},
					{
						extend: 'excel',
						className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
					},
					{
						extend: 'pdf',
						className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
					},
					{
						extend: 'print',
						className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
					},
					{
						extend: 'csv',
						className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
					}
				]
			}
		});

		$('#basic-datatables1').DataTable({
			dom: 'Bfrtip',
			buttons: {
				buttons: [{
						extend: 'copy',
						className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
					},
					{
						extend: 'excel',
						className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
					},
					{
						extend: 'pdf',
						className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
					},
					{
						extend: 'print',
						className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
					},
					{
						extend: 'csv',
						className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
					}
				]
			}
		});

		// $('#multi-filter-select').DataTable({
		// 	"pageLength": 5,
		// 	initComplete: function() {
		// 		this.api().columns().every(function() {
		// 			var column = this;
		// 			var select = $('<select class="form-control"><option value=""></option></select>')
		// 				.appendTo($(column.footer()).empty())
		// 				.on('change', function() {
		// 					var val = $.fn.dataTable.util.escapeRegex(
		// 						$(this).val()
		// 					);

		// 					column
		// 						.search(val ? '^' + val + '$' : '', true, false)
		// 						.draw();
		// 				});

		// 			column.data().unique().sort().each(function(d, j) {
		// 				select.append('<option value="' + d + '">' + d + '</option>')
		// 			});
		// 		});
		// 	}
		// });

		$('#add-row').DataTable({
			"pageLength": 5,
		});

		$('.datepicker').datetimepicker({
			format: 'YYYY-MM-DD',
		});

		$('.select').select2({
			theme: 'bootstrap'
		});

	});
</script>

</body>

</html>